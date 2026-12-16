<?php
echo $this->element('platform_account', [
    'base' => $base, 'csrf' => $this->getRequest()->getAttribute('csrfToken'), 'workspace' => false,
]);
echo $this->element('Uikit.page_header', [
    'title' => $title,
    'actions' => $canEdit ? [[
        'label' => __('Add'), 'url' => $base . '/' . $area . '/add', 'class' => 'uk-button uk-button-primary',
    ]] : [],
]);
?>
<div class="datalist-table">
    <div class="uk-overflow-auto">
        <table class="uk-table uk-table-small uk-table-divider">
            <thead>
                <tr><th><?= h(__('Name')) ?></th><th><?= h(__('Description')) ?></th></tr>
            </thead>
            <tbody>
                <?php foreach ($records as $record) : ?>
                    <tr>
                        <td><?= $canEdit
                            ? $this->Html->link($record->get('name'), $base . '/' . $area . '/' . $record->get('id') . '/edit')
                            : h($record->get('name')) ?></td>
                        <td><?= h($record->get('description')) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (count($records) === 0) : ?>
                    <tr><td colspan="2"><?= h(__('No records found.')) ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->element('BusinessUsers.tenant_pagination', ['results' => $records]) ?>
