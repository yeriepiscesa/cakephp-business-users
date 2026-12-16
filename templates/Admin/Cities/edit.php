<?php
/**
 * @var \App\View\AppView $this
 * @var \BusinessUsers\Model\Entity\City $city
 */

$this->set('devScripts', ['resources/js/admin/lookup-select.js']);
$this->set('prodScripts', ['admin/lookup-select.js']);

$this->assign('title', __('Edit City'));
?>

<?= $this->Form->create($city, ['class' => 'uk-form-stacked']) ?>
    <?= $this->element('BusinessUsers.city_location_fields') ?>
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

    <?= $this->element('crud_buttons', [
        'type' => 'form',
        'entity' => $city,
        'options' => [
            'returnUrl' => $returnUrl,
            'showDelete' => true,
            'showNew' => true,
        ],
    ]) ?>
<?= $this->Form->end() ?>
