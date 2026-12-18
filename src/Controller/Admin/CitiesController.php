<?php
declare(strict_types=1);

namespace BusinessUsers\Controller\Admin;

use BusinessUsers\Controller\CrudController;
use BusinessUsers\Model\Entity\City;
use BusinessUsers\Model\Entity\Country;
use BusinessUsers\Model\Entity\State;
use Cake\Event\EventInterface;
use Crud\Event\Subject;

class CitiesController extends CrudController
{
    protected ?string $defaultTable = 'BusinessUsers.Cities';

    protected array $paginate = ['limit' => 25];

    public function initialize(): void
    {
        parent::initialize();
        $this->Crud->action('Lookup')->setConfig('findMethod', 'lookup');
        $this->lookupView = 'tom_select';

        $request = $this->getRequest();
        if (in_array($request->getParam('action'), ['add', 'edit'], true) && !$request->getParam('_ext')) {
            $this->Crud->on('beforeRender', function (EventInterface $event) use ($request): void {
                $subject = $event->getSubject();
                assert($subject instanceof Subject);
                $city = $subject->get('entity');
                assert($city instanceof City);
                $state = $city->get('state');
                $country = $state?->country;

                if (!$request->is('get')) {
                    $countryId = filter_var($request->getData('country_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                    $stateId = filter_var($request->getData('state_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                    $country = $countryId
                        ? $this->fetchTable('BusinessUsers.Countries')->find()->where(['id' => $countryId])->first()
                        : null;
                    $state = $country && $stateId
                        ? $this->fetchTable('BusinessUsers.States')->find()
                            ->where(['id' => $stateId, 'country_id' => $countryId])->first()
                        : null;
                }

                $this->set(['selectedCountry' => $country, 'selectedState' => $state]);
            });
        }
    }

    public function index()
    {
        $this->Crud->on('beforePaginate', function (EventInterface $event): void {
            $event->getSubject()->query->contain(['States' => ['Countries']]);
            $countryIds = array_filter((array)$this->request->getQuery('country_id'), static fn($id) => is_scalar($id) && ctype_digit((string)$id) && (int)$id > 0);
            $countries = [];
            if ($countryIds) {
                foreach ($this->fetchTable('BusinessUsers.Countries')->find()
                    ->where(['Countries.id IN' => array_values($countryIds)]) as $country) {
                    assert($country instanceof Country);
                    $countries[$country->id] = implode(', ', array_filter([$country->nicename, $country->iso]));
                }
            }
            $stateIds = array_filter((array)$this->request->getQuery('state_id'), static fn($id) => is_scalar($id) && ctype_digit((string)$id) && (int)$id > 0);
            $states = [];
            if ($stateIds) {
                foreach ($this->fetchTable('BusinessUsers.States')->find()->contain(['Countries'])
                    ->where(['States.id IN' => array_values($stateIds)]) as $state) {
                    assert($state instanceof State);
                    $states[$state->id] = implode(', ', array_filter([
                        $state->name,
                        $state->country?->nicename,
                        $state->country?->iso,
                    ]));
                }
            }
            $this->set(['selectedCountries' => $countries, 'selectedStates' => $states]);
        });

        return $this->Crud->execute();
    }

    public function view($id = null)
    {
        $this->Crud->on('beforeFind', function (EventInterface $event): void {
            $event->getSubject()->query->contain(['States' => ['Countries']]);
        });

        return $this->Crud->execute();
    }

    public function edit($id = null)
    {
        $this->Crud->on('beforeFind', function (EventInterface $event): void {
            $event->getSubject()->query->contain(['States' => ['Countries']]);
        });

        return $this->Crud->execute();
    }
}
