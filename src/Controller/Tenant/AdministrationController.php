<?php
declare(strict_types=1);

namespace BusinessUsers\Controller\Tenant;

use BusinessUsers\Authorization\TenantContext;
use BusinessUsers\Authorization\TenantDelegation;
use BusinessUsers\Controller\AppController;
use Cake\Datasource\EntityInterface;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\ConflictException;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\ORM\Table;
use Cake\Utility\Text;

final class AdministrationController extends AppController
{
    /** Show the tenant profile and its scoped administration links. */
    public function organization(): ?Response
    {
        $actor = $this->actor();
        $table = $this->fetchTable('BusinessUsers.Tenants');
        $tenant = $table->get($actor->tenantId);
        $this->set([
            'title' => __('Organization'), 'entity' => $tenant,
            'canEdit' => TenantDelegation::allows($actor, 'profile'),
            'links' => [
                '/users' => __('Tenant memberships'), '/groups' => __('Groups'),
                '/roles' => __('Roles'), '/modules' => __('Module eligibility'),
            ],
            'cancel' => '/organization',
        ]);

        return $this->metadata($table, $tenant, ['name', 'description']);
    }

    /** List or edit the group and role catalog. Capability changes use the bounded writer. */
    public function catalog(?string $id = null): ?Response
    {
        $actor = $this->actor();
        $request = $this->getRequest();
        $area = $request->getParam('tenantOperation');
        $table = match ($area) {
            'groups' => $this->fetchTable('TenantGroups', ['className' => 'BusinessUsers.Groups']),
            'roles' => $this->fetchTable('BusinessUsers.Roles'),
            default => throw new NotFoundException(),
        };
        $scope = ['business_users_tenant_id' => $actor->tenantId];
        $title = $area === 'groups' ? __('Groups') : __('Roles');
        $canEdit = TenantDelegation::allows($actor, $area);
        $this->set([
            'title' => $title, 'canEdit' => $canEdit, 'area' => $area, 'cancel' => '/' . $area,
        ]);
        if ($request->getParam('mode') === 'index') {
            $this->set('records', $this->paginate(
                $table->find()->where($scope)->orderByAsc('id'),
                ['sortableFields' => []],
            ));

            return null;
        }
        if (!$canEdit) {
            throw new ForbiddenException();
        }
        $entity = $id === null
            ? $table->newEmptyEntity()->set($scope + ['code' => Text::uuid(), 'created_by' => $actor->userId])
            : ($table->find()->where($scope + ['id' => $id])->first() ?? throw new NotFoundException());
        $this->set('entity', $entity);
        $this->viewBuilder()->setTemplate('organization');

        return $this->metadata($table, $entity, ['name', 'description']);
    }

    /** Save display metadata only. Reuse table validators and canonical ownership. */
    private function metadata(Table $table, EntityInterface $entity, array $fields): ?Response
    {
        $request = $this->getRequest();
        $request->allowMethod(['get', 'post']);
        $revision = $entity->isNew() ? 'new' : hash('sha256', serialize($entity->extract($fields)));
        $this->set(['fields' => $fields, 'revision' => $revision]);
        if (!$request->is('post')) {
            return null;
        }
        $actor = $this->actor();
        if (!TenantDelegation::allows($actor, $request->getParam('tenantOperation'))) {
            throw new ForbiddenException();
        }
        $data = $request->getData();
        unset($data['_csrfToken']);
        if (array_diff_key($data, array_flip([...$fields, 'revision'])) || count($data) !== count($fields) + 1) {
            throw new BadRequestException();
        }
        if ($data['revision'] !== $revision) {
            throw new ConflictException();
        }
        $allowed = $fields;
        if ($entity->isNew()) {
            $owned = ['code', 'business_users_tenant_id', 'created_by'];
            $data += $entity->extract($owned);
            $allowed = [...$fields, ...$owned];
        }
        $table->patchEntity($entity, $data, ['fields' => $allowed, 'associated' => []]);
        $entity->set('modified_by', $actor->userId);
        if (!$table->save($entity, ['associated' => []])) {
            $this->setResponse($this->getResponse()->withStatus(422));

            return null;
        }
        $this->set('auditChanges', [
            'resource' => $entity->get('id'), 'fields' => $fields,
            'before' => $revision, 'after' => hash('sha256', serialize($entity->extract($fields))),
        ]);

        return $this->getResponse()->withStatus(303)->withHeader('Location', $this->viewBuilder()->getVar('base')
            . $this->viewBuilder()->getVar('cancel'));
    }

    /** Require reviewed membership before loading tenant administration data. */
    private function actor(): TenantContext
    {
        $actor = TenantContext::fromRequest($this->getRequest());
        if ($actor === null || !TenantDelegation::canReadAdministration($actor)) {
            throw new ForbiddenException();
        }

        return $actor;
    }
}
