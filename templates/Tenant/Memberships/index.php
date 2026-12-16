<?= $this->element('platform_account', ['workspace' => false, 'csrf' => $this->getRequest()->getAttribute('csrfToken'), 'base' => $base]) ?>
<?= $this->element('Uikit.page_header', [
    'title' => __('Tenant memberships'),
    'actions' => $manageMemberships ? [[
        'label' => __('Invite member'), 'url' => $base . '/users/invite', 'class' => 'uk-button uk-button-primary',
    ]] : [],
]) ?>
<div class="datalist-table">
    <div class="uk-overflow-auto">
        <table class="uk-table uk-table-small uk-table-divider">
            <thead><tr><th><?= __('Email') ?></th><th><?= __('Status') ?></th>
                <?php if ($manageMemberships) : ?><th><?= h(__('Actions')) ?></th><?php endif; ?>
            </tr></thead>
            <tbody>
                <?php foreach ($memberships as $membership): ?>
                    <tr><td><?= h($membership->email) ?></td><td><?= h($membership->status) ?></td>
                        <?php if ($manageMemberships) : ?>
                            <td><?php if (!$membership->is_owner && $membership->status === 'active'
                                && !in_array($membership->id, $reviewedMemberships, true)) : ?>
                                <?= $this->Form->postLink(__('Revoke membership'), $base . '/users/' . $membership->id . '/revoke', [
                                    'confirm' => __('Revoke membership for {0}?', $membership->email),
                                    'class' => 'uk-button uk-button-danger uk-button-small',
                                ]) ?>
                            <?php endif; ?></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                <?php if (count($memberships) === 0): ?>
                    <tr><td colspan="<?= $manageMemberships ? 3 : 2 ?>"><?= __('No records found.') ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->element('BusinessUsers.tenant_pagination', ['results' => $memberships]) ?>
