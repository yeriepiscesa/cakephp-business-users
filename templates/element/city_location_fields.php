<?php
/**
 * @var \App\View\AppView $this
 * @var \BusinessUsers\Model\Entity\Country|null $selectedCountry
 * @var \BusinessUsers\Model\Entity\State|null $selectedState
 */

$countryLabel = $selectedCountry
    ? implode(', ', array_filter([$selectedCountry->nicename, $selectedCountry->iso]))
    : '';
$countryOptions = $selectedCountry ? [$selectedCountry->id => $countryLabel] : [];

$stateLabel = $selectedState
    ? implode(', ', array_filter([
        $selectedState->name,
        $selectedState->country?->nicename,
        $selectedState->country?->iso,
    ]))
    : '';
$stateOptions = $selectedState ? [$selectedState->id => $stateLabel] : [];
?>
<div class="uk-margin">
    <label class="uk-form-label" for="country-id-select"><?= __('Country') ?></label>
    <div class="uk-form-controls">
        <?= $this->Form->select('country_id', $countryOptions, [
            'id' => 'country-id-select',
            'value' => $selectedCountry?->id,
            'required' => true,
            'placeholder' => __('Select Country'),
            'data-lookup-url' => $this->Url->build([
                'plugin' => 'BusinessUsers',
                'prefix' => 'Admin',
                'controller' => 'Countries',
                'action' => 'lookup',
            ]),
            'data-label-fields' => 'nicename,iso',
            'data-lookup-paginated' => true,
        ]) ?>
        <?= $this->Form->error('country_id') ?>
    </div>
</div>
<div class="uk-margin">
    <label class="uk-form-label" for="state-id-select"><?= __('State') ?></label>
    <div class="uk-form-controls">
        <?= $this->Form->select('state_id', $stateOptions, [
            'id' => 'state-id-select',
            'value' => $selectedState?->id,
            'required' => true,
            'placeholder' => __('Select State'),
            'data-lookup-url' => $this->Url->build([
                'plugin' => 'BusinessUsers',
                'prefix' => 'Admin',
                'controller' => 'States',
                'action' => 'lookup',
            ]),
            'data-label-fields' => 'name,country.nicename,country.iso',
            'data-lookup-paginated' => true,
            'data-lookup-parent' => 'country-id-select',
            'data-lookup-parent-param' => 'country_id',
        ]) ?>
        <?= $this->Form->error('state_id') ?>
    </div>
</div>