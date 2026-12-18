<?php
declare(strict_types=1);

namespace BusinessUsers\Controller\Admin;

use BusinessUsers\Controller\CrudController;
use BusinessUsers\Model\Entity\Permission;
use Cake\Event\EventInterface;
use Crud\Event\Subject;

class PermissionsController extends CrudController
{
    protected ?string $defaultTable = 'BusinessUsers.Permissions';

    public function initialize(): void
    {
        parent::initialize();

        $request = $this->getRequest();
        if (in_array($request->getParam('action'), ['add', 'edit'], true) && !$request->getParam('_ext')) {
            $this->Crud->on('beforeRender', function (EventInterface $event) use ($request): void {
                $subject = $event->getSubject();
                assert($subject instanceof Subject);
                $permission = $subject->get('entity');
                assert($permission instanceof Permission);
                $module = $permission->module;

                if (!$request->is('get')) {
                    $moduleId = filter_var(
                        $request->getData('business_users_module_id'),
                        FILTER_VALIDATE_INT,
                        ['options' => ['min_range' => 1]],
                    );
                    $module = $moduleId
                        ? $this->fetchTable('BusinessUsers.Modules')->find()->where(['id' => $moduleId])->first()
                        : null;
                }

                $this->set('selectedModule', $module);
            });
        }
    }

    public function index()
    {
        $this->Crud->on('beforePaginate', function (EventInterface $event): void {
            $event->getSubject()->query->contain(['Modules']);
        });

        return $this->Crud->execute();
    }

    public function edit($id = null)
    {
        $this->Crud->on('beforeFind', function (EventInterface $event): void {
            $event->getSubject()->query->contain(['Modules']);
        });

        return $this->Crud->execute();
    }
}