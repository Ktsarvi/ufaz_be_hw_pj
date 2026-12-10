<header class="page-heading">
    <div>
        <a class="link back-link" href="<?= e(href('dashboard')) ?>">Dashboard</a>
        <h1><?= e($task->displayTitle()) ?></h1>
    </div>
    <a class="button primary" href="<?= e(href('edit', ['id' => $task->id])) ?>">Edit task</a>
</header>
<section class="panel form-panel detail-panel" aria-labelledby="detail-heading">
    <h2 id="detail-heading">Task details</h2>
    <?php if ($task->description !== ''): ?><p class="description"><?= e($task->description) ?></p><?php endif; ?>
    <dl class="detail-grid">
        <?php foreach ($task->labels as $type => $label): ?>
            <div>
                <dt><?= e(ucfirst($type)) ?></dt>
                <dd><?= e($label ?? 'Unassigned') ?></dd>
            </div>
        <?php endforeach; ?>
        <div><dt>Created</dt><dd><?= e(displayDate($task->createdDate)) ?></dd></div>
        <div><dt>Due</dt><dd><?= e(displayDate($task->dueDate)) ?><?php if ($task->isOverdue($today)): ?><span class="overdue">Overdue</span><?php endif; ?></dd></div>
        <div><dt>Tags</dt><dd><?= e($task->tags === [] ? 'None' : implode(', ', $task->tags)) ?></dd></div>
    </dl>
    <a class="button destructive-quiet" href="<?= e(href('delete', ['id' => $task->id])) ?>">Delete task</a>
</section>
