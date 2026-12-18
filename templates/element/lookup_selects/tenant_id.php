<?php
/**
 * @var \App\View\AppView $this
 * @var \BusinessUsers\Model\Entity\Tenant|null $selectedTenant
 */

$tenantLabel = $selectedTenant
    ? implode(', ', array_filter([$selectedTenant->name, $selectedTenant->code]))
    : '';
$tenantOptions = $selectedTenant ? [$selectedTenant->id => $tenantLabel] : [];
?>
<div class="uk-margin">
    <label class="uk-form-label" for="business-users-tenant-id-select"><?= __('Tenant') ?></label>
    <div class="uk-form-controls">
        <?= $this->Form->select('business_users_tenant_id', $tenantOptions, [
            'id' => 'business-users-tenant-id-select',
            'value' => $selectedTenant?->id,
            'required' => true,
            'placeholder' => __('Select Tenant'),
            'data-lookup-url' => $this->Url->build([
                'plugin' => 'BusinessUsers',
                'prefix' => 'Admin',
                'controller' => 'Tenants',
                'action' => 'lookup',
            ]),
            'data-label-fields' => 'name,code',
            'data-lookup-paginated' => true,
        ]) ?>
        <?= $this->Form->error('business_users_tenant_id') ?>
    </div>
</div>