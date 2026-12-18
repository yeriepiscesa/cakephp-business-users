<?php
declare(strict_types=1);

namespace BusinessUsers\Controller\Admin;

use BusinessUsers\Controller\CrudController;
use BusinessUsers\Model\Entity\Group;
use Cake\Event\EventInterface;
use Crud\Event\Subject;

class GroupsController extends CrudController
{
    protected ?string $defaultTable = 'BusinessUsers.Groups';

    public function initialize(): void
    {
        parent::initialize();

        $request = $this->getRequest();
        if (in_array($request->getParam('action'), ['add', 'edit'], true) && !$request->getParam('_ext')) {
            $this->Crud->on('beforeRender', function (EventInterface $event) use ($request): void {
                $subject = $event->getSubject();
                assert($subject instanceof Subject);
                $group = $subject->get('entity');
                assert($group instanceof Group);
                $tenant = $group->tenant;

                if (!$request->is('get')) {
                    $tenantId = filter_var(
                        $request->getData('business_users_tenant_id'),
                        FILTER_VALIDATE_INT,
                        ['options' => ['min_range' => 1]],
                    );
                    $tenant = $tenantId
                        ? $this->fetchTable('BusinessUsers.Tenants')->find()->where(['id' => $tenantId])->first()
                        : null;
                }

                $this->set('selectedTenant', $tenant);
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

    public function edit($id = null)
    {
        $this->Crud->on('beforeFind', function (EventInterface $event): void {
            $event->getSubject()->query->contain(['Tenants']);
        });

        return $this->Crud->execute();
    }
}