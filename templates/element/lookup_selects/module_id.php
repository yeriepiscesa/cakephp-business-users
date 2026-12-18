<?php
/**
 * @var \App\View\AppView $this
 * @var \BusinessUsers\Model\Entity\Module|null $selectedModule
 */

$moduleLabel = $selectedModule
    ? implode(', ', array_filter([$selectedModule->name, $selectedModule->code]))
    : '';
$moduleOptions = $selectedModule ? [$selectedModule->id => $moduleLabel] : [];
?>
<div class="uk-margin">
    <label class="uk-form-label" for="business-users-module-id-select"><?= __('Module') ?></label>
    <div class="uk-form-controls">
        <?= $this->Form->select('business_users_module_id', $moduleOptions, [
            'id' => 'business-users-module-id-select',
            'value' => $selectedModule?->id,
            'required' => true,
            'placeholder' => __('Select Module'),
            'data-lookup-url' => $this->Url->build([
                'plugin' => 'BusinessUsers',
                'prefix' => 'Admin',
                'controller' => 'Modules',
                'action' => 'lookup',
            ]),
            'data-label-fields' => 'name,code',
            'data-lookup-paginated' => true,
        ]) ?>
        <?= $this->Form->error('business_users_module_id') ?>
    </div>
</div>