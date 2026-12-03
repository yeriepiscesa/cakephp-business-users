<?php
declare(strict_types=1);

namespace BusinessUsers\Controller\Tenant;

use BusinessUsers\Authorization\TenantContext;
use BusinessUsers\Authorization\TenantDelegation;
use BusinessUsers\Authorization\TenantInvitation;
use BusinessUsers\Controller\AppController;
use Cake\Core\Configure;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\ConflictException;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;

final class MembershipsController extends AppController
{
    /** List only memberships in the authorized host tenant. */
    public function index(): void
    {
        $request = $this->getRequest();
        $request->allowMethod(['get']);
        $context = TenantContext::fromRequest($request);
        if ($context === null || TenantDelegation::targets($context) === null) {
            throw new ForbiddenException();
        }
        $query = $this->fetchTable('BusinessUsers.TenantUsers')->find()
            ->select(['TenantUsers.id', 'TenantUsers.status', 'TenantUsers.is_owner', 'email' => 'Users.email'])
            ->innerJoinWith('Users')
            ->where(['TenantUsers.business_users_tenant_id' => $context->tenantId])
            ->orderByAsc('TenantUsers.id');
        $this->set('memberships', $this->paginate($query, ['sortableFields' => []]));
        $bindings = Configure::read('Platform.tenantDelegation')[$context->tenantId];
        $this->set([
            'manageMemberships' => TenantDelegation::allows($context, 'memberships'),
            'reviewedMemberships' => array_column($bindings, 'membership'),
        ]);
    }

    /** Issue an invitation for an existing account upon proof of its current credentials. */
    public function invite(): void
    {
        $actor = $this->administrator();
        $request = $this->getRequest();
        $request->allowMethod(['get', 'post']);
        if (!$request->is('post')) {
            return;
        }
        $data = $request->getData();
        unset($data['_csrfToken']);
        if (array_keys($data) !== ['email'] || !is_string($data['email'])) {
            throw new BadRequestException();
        }
        if (strlen($data['email']) > 255 || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $this->set('invalidEmail', true);
            $this->setResponse($this->getResponse()->withStatus(422));

            return;
        }
        $this->set([
            'code' => TenantInvitation::issue($actor, $data['email']),
            'auditChanges' => ['operation' => 'invite'],
        ]);
    }

    /** Revoke a membership while retaining the global account and its historical assignments. */
    public function revoke(string $id): Response
    {
        $actor = $this->administrator();
        $request = $this->getRequest();
        $request->allowMethod(['post']);
        $data = $request->getData();
        unset($data['_csrfToken']);
        if ($data !== []) {
            throw new BadRequestException();
        }
        $table = $this->fetchTable('BusinessUsers.TenantUsers');
        $member = $table->find()->where(['id' => $id, 'business_users_tenant_id' => $actor->tenantId])
            ->epilog('FOR UPDATE')->first() ?? throw new NotFoundException();
        $delegates = Configure::read('Platform.tenantDelegation')[$actor->tenantId];
        if ($member->get('is_owner') || isset($delegates[$member->get('user_id')])) {
            throw new ForbiddenException();
        }
        if ($member->get('status') !== 'active') {
            throw new ConflictException();
        }
        $table->saveOrFail($member->set(['status' => 'inactive', 'modified_by' => $actor->userId]));
        $this->set('auditChanges', ['membership' => $member->get('id'), 'before' => 'active', 'after' => 'inactive']);

        return $this->getResponse()->withStatus(303)
            ->withHeader('Location', $this->viewBuilder()->getVar('base') . '/users');
    }

    /** Require the explicitly reviewed membership operation. */
    private function administrator(): TenantContext
    {
        $actor = TenantContext::fromRequest($this->getRequest());
        if ($actor === null || !TenantDelegation::allows($actor, 'memberships')) {
            throw new ForbiddenException();
        }

        return $actor;
    }
}
