<?php
/**
 * @var \App\View\AppView $this
 * @var \BusinessUsers\Model\Entity\City $city
 * @var \BusinessUsers\Model\Entity\Country|null $selectedCountry
 * @var \BusinessUsers\Model\Entity\State|null $selectedState
 */

$this->set('devScripts', ['resources/js/admin/lookup-select.js']);
$this->set('prodScripts', ['admin/lookup-select.js']);

$this->element('Uikit.page_header', ['title' => __('Edit City')]);
?>

<?= $this->Form->create($city, ['class' => 'uk-form-stacked']) ?>
    <?= $this->element('BusinessUsers.Cities/form_fields', [
        'selectedCountry' => $selectedCountry,
        'selectedState' => $selectedState,
    ]) ?>

    <?= $this->element('Uikit.crud_buttons', [
        'type' => 'form',
        'entity' => $city,
        'options' => [
            'returnUrl' => $returnUrl ?? ['action' => 'index'],
            'showDelete' => true,
            'showNew' => true,
        ],
    ]) ?>
<?= $this->Form->end() ?>
