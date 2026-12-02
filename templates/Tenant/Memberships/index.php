<?= $this->element('platform_account', ['workspace' => false, 'csrf' => $this->getRequest()->getAttribute('csrfToken'), 'base' => $base]) ?>
<?= $this->element('Uikit.page_header', ['title' => __('Tenant memberships')]) ?>
<div class="datalist-table">
    <div class="uk-overflow-auto">
        <table class="uk-table uk-table-small uk-table-divider">
            <thead><tr><th><?= __('Email') ?></th><th><?= __('Status') ?></th></tr></thead>
            <tbody>
                <?php foreach ($memberships as $membership): ?>
                    <tr><td><?= h($membership->email) ?></td><td><?= h($membership->status) ?></td></tr>
                <?php endforeach; ?>
                <?php if (count($memberships) === 0): ?>
                    <tr><td colspan="2"><?= __('No records found.') ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php if ($memberships->hasPrevPage()) : ?>
    <a href="?page=<?= $memberships->currentPage() - 1 ?>&amp;limit=<?= $memberships->perPage() ?>"><?= h(__('Previous')) ?></a>
<?php endif; ?>
<?php if ($memberships->hasNextPage()) : ?>
    <a href="?page=<?= $memberships->currentPage() + 1 ?>&amp;limit=<?= $memberships->perPage() ?>"><?= h(__('Next')) ?></a>
<?php endif; ?>
