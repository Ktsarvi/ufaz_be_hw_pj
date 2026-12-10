<header class="page-heading">
    <div>
        <a class="link back-link" href="<?= e($task === null ? href('dashboard') : href('view', ['id' => $task->id])) ?>"><?= $task === null ? 'Dashboard' : 'Task details' ?></a>
        <h1><?= e($title) ?></h1>
    </div>
</header>

<section class="panel form-panel" aria-label="Task form">
    <?php if ($errors !== []): ?>
        <p class="validation" role="alert">Check the highlighted fields and submit again.</p>
    <?php endif; ?>
    <form method="post" action="<?= e($task === null ? href('new') : href('edit', ['id' => $task->id])) ?>">
        <input type="hidden" name="csrf" value="<?= e($token) ?>">
        <input type="hidden" name="action" value="save-task">
        <div class="form-grid">
            <div class="field full">
                <label for="task-title">Title <span class="required-label">Required</span></label>
                <input id="task-title" name="title" value="<?= e($values['title']) ?>" maxlength="100" required<?= isset($errors['title']) ? ' aria-invalid="true" aria-describedby="error-title"' : '' ?>>
                <?php if (isset($errors['title'])): ?><small class="field-error" id="error-title"><?= e($errors['title']) ?></small><?php endif; ?>
            </div>
            <div class="field full">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" maxlength="5000"<?= isset($errors['description']) ? ' aria-invalid="true" aria-describedby="error-description"' : '' ?>><?= e($values['description']) ?></textarea>
                <?php if (isset($errors['description'])): ?><small class="field-error" id="error-description"><?= e($errors['description']) ?></small><?php endif; ?>
            </div>
            <?php foreach (['category', 'priority', 'status', 'impact', 'effort'] as $type): ?>
                <?php $required = in_array($type, ['category', 'priority', 'status'], true); ?>
                <div class="field">
                    <label for="task-<?= e($type) ?>"><?= e(ucfirst($type)) ?><?php if ($required): ?> <span class="required-label">Required</span><?php endif; ?></label>
                    <select id="task-<?= e($type) ?>" name="<?= e($type) ?>"<?= $required ? ' required' : '' ?><?= isset($errors[$type]) ? ' aria-invalid="true" aria-describedby="error-' . e($type) . '"' : '' ?>>
                        <option value=""<?= $required ? ' disabled' : '' ?><?= $values[$type] === '' ? ' selected' : '' ?>><?= $required ? 'Choose a ' . e($type) : 'Unassigned' ?></option>
                        <?php foreach ($catalog->all($type) as $item): ?>
                            <option value="<?= e($item->id) ?>"<?= $values[$type] === $item->id ? ' selected' : '' ?>><?= e($item->label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors[$type])): ?><small class="field-error" id="error-<?= e($type) ?>"><?= e($errors[$type]) ?></small><?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div class="field">
                <label for="due-date">Due date</label>
                <input id="due-date" type="date" name="dueDate" value="<?= validDate($values['dueDate']) ? e($values['dueDate']) : '' ?>"<?= isset($errors['dueDate']) ? ' aria-invalid="true" aria-describedby="error-due-date"' : '' ?>>
                <?php if (isset($errors['dueDate'])): ?><small class="field-error" id="error-due-date"><?= e($errors['dueDate']) ?></small><?php endif; ?>
            </div>
        </div>
        <fieldset class="tag-field"<?= isset($errors['tags']) ? ' aria-describedby="error-tags"' : '' ?>>
            <legend>Tags</legend>
            <?php if (isset($errors['tags'])): ?><small class="field-error" id="error-tags"><?= e($errors['tags']) ?></small><?php endif; ?>
            <div class="tag-options">
                <?php foreach ($catalog->all('tag') as $tag): ?>
                    <label class="tag-option">
                        <input type="checkbox" name="tags[]" value="<?= e($tag->id) ?>"<?= in_array($tag->id, $values['tags'], true) ? ' checked' : '' ?>>
                        <?= e($tag->label) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <div class="actions form-actions">
            <button class="button primary" type="submit"><?= $task === null ? 'Create task' : 'Save changes' ?></button>
            <a class="link" href="<?= e($task === null ? href('dashboard') : href('view', ['id' => $task->id])) ?>">Cancel</a>
        </div>
    </form>
</section>
