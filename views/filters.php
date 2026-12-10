<section class="panel filters-panel" aria-labelledby="filters-heading">
    <h2 id="filters-heading">Filters</h2>
    <?php if ($filters->errors !== []): ?>
        <div class="validation" role="alert">
            <ul><?php foreach ($filters->errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>
    <form method="get" action="index.php">
        <?php if ($isReport): ?><input type="hidden" name="page" value="reports"><?php endif; ?>
        <div class="filter-grid<?= $isReport ? '' : ' dashboard-filters' ?>">
            <?php if (!$isReport): ?>
                <label class="field search-field">Search tasks
                    <input type="search" name="q" value="<?= e($filters->values['q']) ?>" placeholder="Title or description" maxlength="100">
                </label>
            <?php endif; ?>
            <?php foreach (['category', 'status', 'priority'] as $type): ?>
                <?php $selected = $filters->values[$type] ?? ''; ?>
                <label class="field"><?= e(ucfirst($type)) ?>
                    <select name="<?= e($type) ?>">
                        <option value="">All <?= e(['category' => 'categories', 'status' => 'statuses', 'priority' => 'priorities'][$type]) ?></option>
                        <?php foreach ($catalog->all($type) as $item): ?>
                            <option value="<?= e($item->id) ?>"<?= $selected === $item->id ? ' selected' : '' ?>><?= e($item->label) ?></option>
                        <?php endforeach; ?>
                        <option value="none"<?= $selected === 'none' ? ' selected' : '' ?>>Unassigned</option>
                    </select>
                </label>
            <?php endforeach; ?>
            <label class="field">Created from
                <input type="date" name="from" value="<?= validDate($filters->values['from']) ? e($filters->values['from']) : '' ?>">
            </label>
            <label class="field">Created through
                <input type="date" name="to" value="<?= validDate($filters->values['to']) ? e($filters->values['to']) : '' ?>">
            </label>
            <?php if (!$isReport): ?>
                <label class="field">Sort by
                    <select name="sort">
                        <?php foreach (TaskFilters::SORTS as $value => $label): ?>
                            <option value="<?= e($value) ?>"<?= $filters->values['sort'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif; ?>
        </div>
        <div class="actions filter-actions">
            <button class="button" type="submit">Apply filters</button>
            <a class="link" href="<?= e(href($isReport ? 'reports' : 'dashboard')) ?>">Reset filters</a>
        </div>
    </form>
</section>
