<?php
$request = $this->getRequest();
echo $this->element('platform_account', [
    'base' => $base, 'csrf' => $request->getAttribute('csrfToken'), 'workspace' => false,
]);
echo $this->element('Uikit.page_header', ['title' => $title, 'formWidth' => '1/2']);
?>
<?php if (!empty($links)) : ?>
    <ul class="uk-list uk-list-divider">
        <?php foreach ($links as $path => $label) : ?>
            <li><?= $this->Html->link($label, $base . $path) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php if ($canEdit) : ?>
    <?= $this->Form->create($entity, ['type' => 'post', 'url' => $request->getUri()->getPath(), 'class' => 'uk-form-stacked']) ?>
    <?= $this->Form->hidden('revision', ['value' => $revision]) ?>
    <?= $this->Form->control('name', ['label' => __('Name')]) ?>
    <?= $this->Form->control('description', ['type' => 'textarea', 'label' => __('Description')]) ?>
    <?= $this->element('Uikit.crud_buttons', ['type' => 'form', 'entity' => $entity, 'options' => [
        'showDelete' => false, 'cancelUrl' => $base . $cancel,
    ]]) ?>
    <?= $this->Form->end() ?>
<?php else : ?>
    <h2><?= h($entity->get('name')) ?></h2>
    <p><?= h($entity->get('description')) ?></p>
<?php endif; ?>
