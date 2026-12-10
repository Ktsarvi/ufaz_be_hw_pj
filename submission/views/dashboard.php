<header class="page-heading">
    <div>
        <h1>Task dashboard</h1>
    </div>
    <a class="button primary" href="<?= e(href('new')) ?>">New task</a>
</header>

<section aria-labelledby="status-heading" class="status-section">
    <div class="section-heading">
        <h2 id="status-heading">Status overview</h2>
        <p><?= e($summary['overdue']) ?> overdue · <?= e($summary['upcoming']) ?> due in the next 7 days</p>
    </div>
    <div class="status-grid">
        <?php foreach ($statuses as $status): ?>
            <div class="panel status-card">
                <span class="status-label <?= e(Status::tone($status['id'])) ?>"><?= e($status['label']) ?></span>
                <strong><?= e($status['count']) ?></strong>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/filters.php'; ?>

<section class="panel table-panel" aria-labelledby="task-heading">
    <div class="section-heading table-heading">
        <div>
            <h2 id="task-heading">Tasks</h2>
            <p><?= e($summary['total']) ?> <?= $summary['total'] === 1 ? 'task' : 'tasks' ?><?= $filters->query() !== [] ? ' matching this view' : '' ?></p>
        </div>
        <?php if ($tasks !== []): ?>
            <a class="button secondary" href="<?= e(href('export', $filters->query())) ?>">Export CSV</a>
        <?php endif; ?>
    </div>
    <?php if ($tasks === []): ?>
        <div class="empty-state">
            <h3>No tasks to show</h3>
            <p><?= $filters->query() !== [] ? 'Adjust the filters to see more tasks.' : 'Add a task to get started.' ?></p>
        </div>
    <?php else: ?>
        <p class="table-hint" id="table-hint">Scroll the table to see status and actions.</p>
        <div class="table-wrap" role="region" aria-label="Task results" aria-describedby="table-hint" tabindex="0">
            <table class="task-table">
                <caption class="visually-hidden">Task results. Open a task title for its details.</caption>
                <thead>
                    <tr>
                        <th scope="col">Task</th>
                        <th scope="col">Category</th>
                        <th scope="col">Priority</th>
                        <th scope="col">Due date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $task): ?>
                        <?php $statusId = $task->lookupIds['status']; ?>
                        <tr>
                            <th scope="row">
                                <a class="task-title" href="<?= e(href('view', ['id' => $task->id])) ?>"><?= e($task->displayTitle()) ?></a>
                                <?php if ($task->tags !== []): ?>
                                    <ul class="tags" aria-label="Tags">
                                        <?php foreach ($task->tags as $tag): ?><li><?= e($tag) ?></li><?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </th>
                            <td><?= e($task->labels['category'] ?? '—') ?></td>
                            <td><span class="priority priority-<?= e($task->lookupIds['priority'] ?? 'none') ?>"><?= e($task->labels['priority'] ?? '—') ?></span></td>
                            <td class="date-cell">
                                <?= e(displayDate($task->dueDate)) ?>
                                <?php if ($task->isOverdue($today)): ?><span class="overdue">Overdue</span><?php endif; ?>
                            </td>
                            <td>
                                <form class="status-form" method="post" action="index.php">
                                    <input type="hidden" name="csrf" value="<?= e($token) ?>">
                                    <input type="hidden" name="action" value="update-status">
                                    <input type="hidden" name="id" value="<?= e($task->id) ?>">
                                    <?php foreach ($filters->query() as $key => $value): ?>
                                        <input type="hidden" name="return[<?= e($key) ?>]" value="<?= e($value) ?>">
                                    <?php endforeach; ?>
                                    <select name="status" class="status-select <?= e(Status::tone($statusId)) ?>" aria-label="Status for <?= e($task->displayTitle()) ?>" required>
                                        <option value="" disabled<?= $statusId === null ? ' selected' : '' ?>><?= $statusId === null ? 'Unassigned' : 'Choose status' ?></option>
                                        <?php foreach ($catalog->all('status') as $item): ?>
                                            <option value="<?= e($item->id) ?>"<?= $statusId === $item->id ? ' selected' : '' ?>><?= e($item->label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="button compact" aria-label="Save status for <?= e($task->displayTitle()) ?>">Save</button>
                                </form>
                            </td>
                            <td><a class="link" href="<?= e(href('edit', ['id' => $task->id])) ?>" aria-label="Edit <?= e($task->displayTitle()) ?>">Edit</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
