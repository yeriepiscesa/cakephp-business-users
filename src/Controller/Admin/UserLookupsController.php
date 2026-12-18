<?php
declare(strict_types=1);

namespace BusinessUsers\Controller\Admin;

use BusinessUsers\Controller\CrudController;

/**
 * JSON lookup for CakeDC users used by Tom Select on tenant membership forms.
 */
class UserLookupsController extends CrudController
{
    protected ?string $defaultTable = 'Users';

    protected int $limitPerLookup = 50;

    /** @var array<int, string> */
    protected array $actions = [
        'Crud.Lookup',
    ];

    public function initialize(): void
    {
        parent::initialize();
        $this->Crud->action('Lookup')->setConfig('findMethod', 'lookup');
        $this->lookupView = 'tom_select';
    }
}