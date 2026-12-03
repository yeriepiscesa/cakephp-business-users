<?php if ($results->hasPrevPage()) : ?>
    <a href="?page=<?= $results->currentPage() - 1 ?>&amp;limit=<?= $results->perPage() ?>"><?= h(__('Previous')) ?></a>
<?php endif; ?>
<?php if ($results->hasNextPage()) : ?>
    <a href="?page=<?= $results->currentPage() + 1 ?>&amp;limit=<?= $results->perPage() ?>"><?= h(__('Next')) ?></a>
<?php endif; ?>
