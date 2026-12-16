<?php
/**
 * @var \App\View\AppView $this
 * @var \BusinessUsers\Model\Entity\Country|null $selectedCountry
 * @var \BusinessUsers\Model\Entity\State|null $selectedState
 */
?>
<?= $this->element('BusinessUsers.city_location_fields', [
    'selectedCountry' => $selectedCountry,
    'selectedState' => $selectedState,
]) ?>
<div class="uk-margin">
    <label class="uk-form-label" for="name"><?= __('Name') ?></label>
    <div class="uk-form-controls">
        <?= $this->Form->control('name', ['label' => false, 'class' => 'uk-input']) ?>
    </div>
</div>
<div class="uk-margin">
    <label class="uk-form-label" for="latitude"><?= __('Latitude') ?></label>
    <div class="uk-form-controls">
        <?= $this->Form->control('latitude', ['label' => false, 'class' => 'uk-input']) ?>
    </div>
</div>
<div class="uk-margin">
    <label class="uk-form-label" for="longitude"><?= __('Longitude') ?></label>
    <div class="uk-form-controls">
        <?= $this->Form->control('longitude', ['label' => false, 'class' => 'uk-input']) ?>
    </div>
</div>
