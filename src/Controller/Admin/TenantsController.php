<?php
declare(strict_types=1);

namespace BusinessUsers\Controller\Admin;

use BusinessUsers\Controller\CrudController;
use Cake\Event\EventInterface;
use Cake\Http\Exception\BadRequestException;

class TenantsController extends CrudController
{
    protected ?string $defaultTable = 'BusinessUsers.Tenants';

    protected int $limitPerLookup = 50;

    public function initialize(): void
    {
        parent::initialize();
        $this->Crud->action('Lookup')->setConfig('findMethod', 'lookup');
        $this->lookupView = 'tom_select';
    }

    public function add()
    {
        $this->configureWorkspaceForm(null);

        return $this->Crud->execute();
    }

    public function edit($id = null)
    {
        $this->configureWorkspaceForm($id);
        $this->Crud->on('beforeFind', function (EventInterface $event): void {
            $event->getSubject()->query->contain(['Groups', 'Roles']);
        });

        return $this->Crud->execute();
    }

    /** Restrict association IDs and accepted fields before CRUD marshals request data. */
    private function configureWorkspaceForm($tenantId): void
    {
        $this->Crud->action()->setConfig('saveOptions', [
            'associated' => ['Groups', 'Roles'],
            'fields' => ['name', 'code', 'status', 'description', 'settings', 'groups', 'roles'],
        ]);
        $this->Crud->action()->setConfig('saveMethod', 'saveWorkspace');
        if (!$this->request->is(['post', 'put', 'patch'])) {
            return;
        }

        $data = $this->request->getData();
        $deletions = [];
        foreach (['groups' => 'Groups', 'roles' => 'Roles'] as $key => $alias) {
            if (!isset($data[$key])) {
                $data[$key] = [];
            }
            if (!is_array($data[$key])) {
                throw new BadRequestException(__('Invalid repeater data.'));
            }
            $allowed = ['id', 'name', 'code', 'description', 'is_active', 'is_default', 'sort_order'];
            if ($key === 'roles') {
                $allowed[] = 'level';
            }
            $ids = [];
            $rows = [];
            foreach ($data[$key] as $row) {
                if (!is_array($row)) {
                    throw new BadRequestException(__('Invalid repeater data.'));
                }
                $row = array_intersect_key($row, array_flip($allowed));
                if (isset($row['id']) && $row['id'] !== '') {
                    if (!$tenantId || !is_scalar($row['id']) || !ctype_digit((string)$row['id']) || in_array((string)$row['id'], $ids, true)) {
                        throw new BadRequestException(__('Invalid repeater item.'));
                    }
                    $ids[] = (string)$row['id'];
                } else {
                    unset($row['id']);
                }
                $rows[] = $row;
            }
            $deleted = $data[$key . '_deleted'] ?? [];
            if (!is_array($deleted)) {
                throw new BadRequestException(__('Invalid repeater item.'));
            }
            foreach ($deleted as $id) {
                if (!$tenantId || !is_scalar($id) || !ctype_digit((string)$id) || (int)$id < 1 || in_array((string)$id, $ids, true)) {
                    throw new BadRequestException(__('Invalid repeater item.'));
                }
                $ids[] = (string)$id;
            }
            if ($ids) {
                $table = $this->fetchTable('BusinessUsers.' . $alias);
                $count = $table->find()->where(['id IN' => $ids, 'business_users_tenant_id' => $tenantId])->count();
                if ($count !== count($ids)) {
                    throw new BadRequestException(__('Invalid repeater item.'));
                }
            }
            $deletions[$alias] = $deleted;
            $data[$key] = $rows;
        }
        $data = array_intersect_key($data, array_flip([
            'name', 'code', 'status', 'description', 'settings', 'groups', 'roles', '_uikit_form_redirect',
        ]));
        $this->set('workspaceDeletions', $deletions);
        $this->Crud->on('beforeSave', function (EventInterface $event) use ($deletions): void {
            $event->getSubject()->entity->set('_workspace_deletions', $deletions);
        });
        $this->setRequest($this->request->withParsedBody($data));
    }

    public function view($id = null)
    {
        $this->Crud->on('beforeFind', function (\Cake\Event\EventInterface $event): void {
            $event->getSubject()->query->contain(['Groups', 'Roles', 'TenantUsers']);
        });

        return $this->Crud->execute();
    }
}
