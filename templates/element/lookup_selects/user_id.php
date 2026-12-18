<?php
/**
 * @var \App\View\AppView $this
 * @var \CakeDC\Users\Model\Entity\User|null $selectedUser
 */

$userLabel = $selectedUser
    ? implode(', ', array_filter([
        trim(($selectedUser->first_name ?? '') . ' ' . ($selectedUser->last_name ?? '')),
        $selectedUser->email,
    ]))
    : '';
$userOptions = $selectedUser ? [$selectedUser->id => $userLabel] : [];
?>
<div class="uk-margin">
    <label class="uk-form-label" for="user-id-select"><?= __('User') ?></label>
    <div class="uk-form-controls">
        <?= $this->Form->select('user_id', $userOptions, [
            'id' => 'user-id-select',
            'value' => $selectedUser?->id,
            'required' => true,
            'placeholder' => __('Select User'),
            'data-lookup-url' => $this->Url->build([
                'plugin' => 'BusinessUsers',
                'prefix' => 'Admin',
                'controller' => 'UserLookups',
                'action' => 'lookup',
            ]),
            'data-label-fields' => 'first_name,last_name,email',
            'data-lookup-paginated' => true,
        ]) ?>
        <?= $this->Form->error('user_id') ?>
    </div>
</div>