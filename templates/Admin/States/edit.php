<?php
/**
 * @var \App\View\AppView $this
 * @var \BusinessUsers\Model\Entity\State $state
 */

$this->set('devScripts', ['resources/js/admin/lookup-select.js']);
$this->set('prodScripts', ['admin/lookup-select.js']);

$this->element('Uikit.page_header', ['title' => __('Edit State')]);

?>

<?= $this->Form->create($state, ['class' => 'uk-form-stacked']) ?>
    <?= $this->element('BusinessUsers.States/form_fields', ['selectedCountry' => $state->country ?? null]) ?>

    <?= $this->element('Uikit.crud_buttons', [
        'type' => 'form',
        'entity' => $state,
        'options' => [
            'returnUrl' => $returnUrl ?? ['action' => 'index'],
            'showDelete' => true,
            'showNew' => true,
        ],
    ]) ?>
<?= $this->Form->end() ?>
