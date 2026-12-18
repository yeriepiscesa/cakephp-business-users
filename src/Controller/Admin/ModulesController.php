<?php
declare(strict_types=1);

namespace BusinessUsers\Controller\Admin;

use BusinessUsers\Controller\CrudController;

class ModulesController extends CrudController
{
    protected ?string $defaultTable = 'BusinessUsers.Modules';

    protected int $limitPerLookup = 50;

    public function initialize(): void
    {
        parent::initialize();
        $this->Crud->action('Lookup')->setConfig('findMethod', 'lookup');
        $this->lookupView = 'tom_select';
    }

    public function view($id = null)
    {
        $this->Crud->on('beforeFind', function (\Cake\Event\EventInterface $event): void {
            $event->getSubject()->query->contain(['Permissions']);
        });

        return $this->Crud->execute();
    }
}
