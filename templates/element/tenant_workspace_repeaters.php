<?php
/**
 * @var \App\View\AppView $this
 * @var \BusinessUsers\Model\Entity\Tenant $tenant
 * @var array<string, list<int|string>> $workspaceDeletions
 */
$this->Form->unlockField('groups');
$this->Form->unlockField('roles');
$this->Form->unlockField('groups_deleted');
$this->Form->unlockField('roles_deleted');
$fields = ['id', 'name', 'code', 'description', 'is_active', 'is_default', 'sort_order', 'level'];
$defaults = [
    'name' => '',
    'code' => '',
    'description' => '',
    'is_active' => true,
    'is_default' => false,
    'sort_order' => 0,
    'level' => 10,
];

foreach (['groups' => __('Groups'), 'roles' => __('Roles')] as $association => $heading):
    $isRole = $association === 'roles';
    $rows = [];
    foreach ($tenant->get($association) ?? [] as $entity) {
        $row = $entity->extract(array_values(array_intersect($fields, $entity->getVisible())));
        $row['_errors'] = $entity->getErrors();
        $rows[] = $row;
    }
    $this->start('tenantRepeaterFields');
    ?>
    <div class="uk-card uk-card-default uk-padding-small" @invalid.capture="item.expanded = true; $nextTick(() => $event.target.focus())">
        <div class="uk-flex uk-flex-between uk-flex-middle uk-grid-small" uk-grid>
            <div class="uk-width-expand">
                <a href="#" class="uk-link-reset" @click.prevent="toggle(item)" @keydown.space.prevent="toggle(item)" :aria-expanded="item.expanded.toString()" :aria-controls="`<?= h($association) ?>-details-${item.key}`">
                    <span uk-icon="icon: chevron-down" aria-hidden="true"></span>
                    <span x-text="item.data.name || <?= h(json_encode($isRole ? __('New role') : __('New group'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)) ?>"></span>
                </a>
            </div>
            <div>
                <button type="button" class="uk-icon-button uk-text-danger uikit-repeater-delete" aria-label="<?= h($isRole ? __('Delete role') : __('Delete group')) ?>" title="<?= h($isRole ? __('Delete role') : __('Delete group')) ?>" @click="if (!item.data.id) { remove(item) } else { UIkit.modal.confirm(<?= h(json_encode(__('Delete this item? Its related assignments will also be removed when you save the tenant.'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)) ?>).then(() => remove(item), () => {}) }">
                    <span uk-icon="icon: trash; ratio: 0.8" aria-hidden="true"></span>
                </button>
            </div>
        </div>
        <div x-show="item.expanded" :id="`<?= h($association) ?>-details-${item.key}`" class="uk-margin-small-top">
        <input type="hidden" :name="`<?= h($association) ?>[${index}][id]`" :value="item.data.id || ''">
        <div class="uk-grid-small" uk-grid>
            <?php foreach (['name' => __('Name'), 'code' => __('Code')] as $field => $label): ?>
            <div class="uk-width-1-3@m">
                <label class="uk-form-label" :for="`<?= h($association . '-' . $field) ?>-${item.key}`"><?= h($label) ?></label>
                <input class="uk-input" required maxlength="<?= $field === 'name' ? 150 : 100 ?>" :id="`<?= h($association . '-' . $field) ?>-${item.key}`" :name="`<?= h($association) ?>[${index}][<?= h($field) ?>]`" x-model="item.data.<?= h($field) ?>">
            </div>
            <?php endforeach; ?>
            <?php if ($isRole): ?>
            <div class="uk-width-1-3@m">
                <label class="uk-form-label" :for="`roles-level-${item.key}`"><?= h(__('Level')) ?></label>
                <input class="uk-input" type="number" required :id="`roles-level-${item.key}`" :name="`roles[${index}][level]`" x-model="item.data.level">
            </div>
            <?php endif; ?>
            <div class="uk-width-1-3@m">
                <label class="uk-form-label" :for="`<?= h($association) ?>-sort-${item.key}`"><?= h(__('Sort order')) ?></label>
                <input class="uk-input" type="number" required :id="`<?= h($association) ?>-sort-${item.key}`" :name="`<?= h($association) ?>[${index}][sort_order]`" x-model="item.data.sort_order">
            </div>
            <div class="uk-width-1-1">
                <label class="uk-form-label" :for="`<?= h($association) ?>-description-${item.key}`"><?= h(__('Description')) ?></label>
                <textarea class="uk-textarea" rows="2" :id="`<?= h($association) ?>-description-${item.key}`" :name="`<?= h($association) ?>[${index}][description]`" x-model="item.data.description"></textarea>
            </div>
            <?php foreach (['is_active' => __('Active'), 'is_default' => __('Default')] as $field => $label): ?>
            <div>
                <input type="hidden" :name="`<?= h($association) ?>[${index}][<?= h($field) ?>]`" :value="item.data.<?= h($field) ?> ? '1' : '0'">
                <label><input class="uk-checkbox uk-margin-small-right" type="checkbox" x-model="item.data.<?= h($field) ?>"> <?= h($label) ?></label>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="uk-text-danger uk-margin-small-top" role="alert" x-show="item.data._errors && Object.keys(item.data._errors).length">
            <?= h(__('Please check this item. Its name and code must be valid and its code unique within the tenant.')) ?>
        </div>
        </div>
    </div>
    <?php
    $this->end();
    $markup = $this->fetch('tenantRepeaterFields');
    $this->assign('tenantRepeaterFields', '');
    ?>
    <section class="uk-margin-medium-top" aria-label="<?= h($heading) ?>">
        <?= $this->element('Uikit.repeater', [
            'items' => $rows,
            'defaults' => $defaults,
            'itemTemplate' => $markup,
            'heading' => $heading,
            'expanded' => false,
            'collapseControls' => true,
            'removedName' => $association . '_deleted',
            'removedIds' => $workspaceDeletions[$isRole ? 'Roles' : 'Groups'] ?? [],
            'addLabel' => $isRole ? __('Add role') : __('Add group'),
        ]) ?>
    </section>
<?php endforeach; ?>
<noscript><p class="uk-text-danger"><?= h(__('JavaScript is required to edit groups and roles.')) ?></p></noscript>
