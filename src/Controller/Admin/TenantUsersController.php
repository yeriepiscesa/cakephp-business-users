<?php
declare(strict_types=1);

namespace BusinessUsers\Controller\Admin;

use BusinessUsers\Controller\CrudController;
use BusinessUsers\Model\Entity\TenantUser;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Event\EventInterface;
use CakeDC\Users\Model\Entity\User;
use Crud\Event\Subject;

class TenantUsersController extends CrudController
{
    protected ?string $defaultTable = 'BusinessUsers.TenantUsers';

    public function initialize(): void
    {
        parent::initialize();

        $request = $this->getRequest();
        if (in_array($request->getParam('action'), ['add', 'edit'], true) && !$request->getParam('_ext')) {
            $this->Crud->on('beforeRender', function (EventInterface $event) use ($request): void {
                $subject = $event->getSubject();
                assert($subject instanceof Subject);
                $tenantUser = $subject->get('entity');
                assert($tenantUser instanceof TenantUser);
                $tenant = $tenantUser->tenant;
                $user = $tenantUser->user;

                if (!$request->is('get')) {
                    $tenantId = filter_var(
                        $request->getData('business_users_tenant_id'),
                        FILTER_VALIDATE_INT,
                        ['options' => ['min_range' => 1]],
                    );
                    $tenant = $tenantId
                        ? $this->fetchTable('BusinessUsers.Tenants')->find()->where(['id' => $tenantId])->first()
                        : null;

                    $userId = $request->getData('user_id');
                    if (is_string($userId) && $userId !== '') {
                        try {
                            $user = $this->fetchTable('Users')->get($userId);
                            assert($user instanceof User);
                        } catch (RecordNotFoundException) {
                            $user = null;
                        }
                    } else {
                        $user = null;
                    }
                }

                $this->set(['selectedTenant' => $tenant, 'selectedUser' => $user]);
            });
        }
    }

    public function index()
    {
        $this->Crud->on('beforePaginate', function (EventInterface $event): void {
            $event->getSubject()->query->contain(['Tenants']);
        });

        return $this->Crud->execute();
    }

    public function view($id = null)
    {
        $this->Crud->on('beforeFind', function (EventInterface $event): void {
            $event->getSubject()->query->contain(['Tenants', 'TenantUserRoles', 'GroupMembers']);
        });

        return $this->Crud->execute();
    }

    public function edit($id = null)
    {
        $this->Crud->on('beforeFind', function (EventInterface $event): void {
            $event->getSubject()->query->contain(['Tenants', 'Users']);
        });

        return $this->Crud->execute();
    }
}