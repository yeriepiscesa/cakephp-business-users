<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $country
 */

$this->element('Uikit.page_header', ['title' => __('Edit Country')]);
?>

<?= $this->Form->create($country, ['class' => 'uk-form-stacked']) ?>
    <?= $this->element('BusinessUsers.Countries/form_fields') ?>

    <?= $this->element('Uikit.crud_buttons', [
        'type' => 'form',
        'entity' => $country,
        'options' => [
            'returnUrl' => $returnUrl ?? ['action' => 'index'],
            'showDelete' => true,
            'showNew' => true,
        ]
    ]) ?>
<?= $this->Form->end() ?>
