<header class="page-heading"><h1>Delete task</h1></header>
<section class="panel form-panel">
    <h2><?= e($task->displayTitle()) ?></h2>
    <p>Deleting this task permanently removes it from the dashboard and reports.</p>
    <form class="actions form-actions" method="post" action="<?= e(href('delete', ['id' => $task->id])) ?>">
        <input type="hidden" name="csrf" value="<?= e($token) ?>">
        <input type="hidden" name="action" value="delete-task">
        <button class="button destructive" type="submit">Delete task</button>
        <a class="link" href="<?= e(href('view', ['id' => $task->id])) ?>">Cancel</a>
    </form>
</section>
