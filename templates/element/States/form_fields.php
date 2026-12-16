<?php
/**
 * @var \App\View\AppView $this
 * @var \BusinessUsers\Model\Entity\Country|null $selectedCountry
 */

$countryOptions = $selectedCountry ? ['current' => [
    'value' => $selectedCountry->id,
    'text' => implode(', ', array_filter([$selectedCountry->nicename, $selectedCountry->iso])),
]] : [];
?>
<div class="uk-margin">
    <label class="uk-form-label" for="country-id-select"><?= __('Country') ?></label>
    <div class="uk-form-controls">
        <?= $this->Form->select('country_id', $countryOptions, [
            'id' => 'country-id-select',
            'placeholder' => __('Select Country'),
            'data-lookup-url' => $this->Url->build([
                'plugin' => 'BusinessUsers',
                'prefix' => 'Admin',
                'controller' => 'Countries',
                'action' => 'lookup',
            ]),
            'data-label-fields' => 'nicename,iso',
            'data-search-field' => 'nicename',
            'data-lookup-paginated' => true,
        ]) ?>
        <?= $this->Form->error('country_id') ?>
    </div>
</div>
<div class="uk-margin">
    <label class="uk-form-label" for="name"><?= __('Name') ?></label>
    <div class="uk-form-controls">
        <?= $this->Form->control('name', ['label' => false, 'class' => 'uk-input']) ?>
    </div>
</div>
<div class="uk-margin">
    <label class="uk-form-label" for="state_code"><?= __('State Code') ?></label>
    <div class="uk-form-controls">
        <?= $this->Form->control('state_code', ['label' => false, 'class' => 'uk-input']) ?>
    </div>
</div>
<div class="uk-margin">
    <label class="uk-form-label" for="longitude"><?= __('Longitude') ?></label>
    <div class="uk-form-controls">
        <?= $this->Form->control('longitude', ['label' => false, 'class' => 'uk-input']) ?>
    </div>
</div>
<div class="uk-margin">
    <label class="uk-form-label" for="latitude"><?= __('Latitude') ?></label>
    <div class="uk-form-controls">
        <?= $this->Form->control('latitude', ['label' => false, 'class' => 'uk-input']) ?>
    </div>
</div>
