<?php
/**
 * @var \App\View\AppView $this
 * @var \BusinessUsers\Model\Entity\TenantUser $tenantUser
 * @var \BusinessUsers\Model\Entity\Tenant|null $selectedTenant
 * @var \CakeDC\Users\Model\Entity\User|null $selectedUser
 */

$this->set('devScripts', ['resources/js/admin/lookup-select.js']);
$this->set('prodScripts', ['admin/lookup-select.js']);

$this->element('Uikit.page_header', ['title' => __('Edit Tenant User')]);
?>

<?= $this->Form->create($tenantUser, ['class' => 'uk-form-stacked']) ?>
<div class="uk-grid-small" uk-grid>
        <div class="uk-width-1-2@m">
            <?= $this->element('BusinessUsers.lookup_selects/tenant_id', ['selectedTenant' => $selectedTenant ?? $tenantUser->tenant ?? null]) ?>
        </div>
        <div class="uk-width-1-2@m">
            <?= $this->element('BusinessUsers.lookup_selects/user_id', ['selectedUser' => $selectedUser ?? $tenantUser->user ?? null]) ?>
        </div>
        <div class="uk-width-1-2@m">
            <div class="uk-margin">
                <label class="uk-form-label"><?= __('Status') ?></label>
                <div class="uk-form-controls">
                    <?= $this->Form->control('status', [
                        'type' => 'select',
                        'label' => false,
                        'class' => 'uk-select',
                        'options' => ['active' => __('Active'), 'inactive' => __('Inactive'), 'suspended' => __('Suspended')],
                    ]) ?>
                </div>
            </div>
        </div>
        <div class="uk-width-1-2@m">
            <div class="uk-margin">
                <label class="uk-form-label"><?= __('Joined') ?></label>
                <div class="uk-form-controls">
                    <?= $this->Form->control('joined', ['type' => 'datetime-local', 'label' => false, 'class' => 'uk-input']) ?>
                </div>
            </div>
        </div>
        <div class="uk-width-1-1">
            <div class="uk-margin">
                <?= $this->element('Uikit.checkbox', ['field' => 'is_owner', 'label' => __('Tenant owner')]) ?>
            </div>
        </div>
        <div class="uk-width-1-1">
            <div class="uk-margin">
                <label class="uk-form-label"><?= __('Metadata') ?> <span class="uk-text-muted"><?= __('(JSON)') ?></span></label>
                <div class="uk-form-controls">
                    <?= $this->Form->control('metadata', ['type' => 'textarea', 'label' => false, 'class' => 'uk-textarea', 'rows' => 3]) ?>
                </div>
            </div>
        </div>
    </div>

    <?= $this->element('Uikit.crud_buttons', ['type' => 'form', 'entity' => $tenantUser, 'options' => ['showDelete' => true]]) ?>
<?= $this->Form->end() ?>
