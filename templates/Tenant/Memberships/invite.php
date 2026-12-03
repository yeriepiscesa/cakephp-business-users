<?php
$request = $this->getRequest();
echo $this->element('platform_account', [
    'base' => $base, 'csrf' => $request->getAttribute('csrfToken'), 'workspace' => false,
]);
echo $this->element('Uikit.page_header', ['title' => __('Invite member'), 'formWidth' => '1/2']);
if (!empty($invalidEmail)) : ?>
    <p class="uk-alert-danger uk-padding-small" role="alert"><?= h(__('Enter a valid email address.')) ?></p>
<?php endif; ?>
<?php if (isset($code)) : ?>
    <p><?= h(__('Share this code and the acceptance page privately with the invitee. The code expires in 24 hours.')) ?></p>
    <?= $this->Form->control('invitation_code', [
        'label' => __('Invitation code'), 'type' => 'textarea', 'value' => $code, 'readonly' => true,
    ]) ?>
    <p><?= $this->Html->link(__('Accept invitation'), $base . '/users/accept') ?></p>
<?php endif; ?>
<?= $this->Form->create(null, ['url' => $request->getUri()->getPath(), 'class' => 'uk-form-stacked']) ?>
<?= $this->Form->control('email', ['label' => __('Email'), 'type' => 'email', 'required' => true, 'maxlength' => 255]) ?>
<?= $this->Form->button(__('Create invitation'), ['class' => 'uk-button uk-button-primary']) ?>
<?= $this->Form->end() ?>
