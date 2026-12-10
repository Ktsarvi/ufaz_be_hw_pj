<header class="page-heading">
    <div><h1>Categories and tags</h1><p>Organize tasks with one category and any number of tags.</p></div>
</header>
<div class="label-grid">
    <?php foreach (['category' => 'Categories', 'tag' => 'Tags'] as $kind => $heading): ?>
        <?php $error = ($type ?? '') === $kind ? $labelError : ''; ?>
        <section class="panel form-panel" aria-labelledby="heading-<?= e($kind) ?>">
            <h2 id="heading-<?= e($kind) ?>"><?= e($heading) ?></h2>
            <ul class="tags label-list">
                <?php foreach ($catalog->all($kind) as $item): ?><li><?= e($item->label) ?></li><?php endforeach; ?>
            </ul>
            <form method="post" action="<?= e(href('labels')) ?>">
                <input type="hidden" name="csrf" value="<?= e($token) ?>">
                <input type="hidden" name="action" value="add-label">
                <input type="hidden" name="type" value="<?= e($kind) ?>">
                <div class="field">
                    <label for="name-<?= e($kind) ?>"><?= e(ucfirst($kind)) ?> name</label>
                    <input id="name-<?= e($kind) ?>" name="name" maxlength="50" value="<?= e(($type ?? '') === $kind ? $name : '') ?>" required<?= $error !== '' ? ' aria-invalid="true" aria-describedby="error-' . e($kind) . '"' : '' ?>>
                    <?php if ($error !== ''): ?><small id="error-<?= e($kind) ?>" class="field-error" role="alert"><?= e($error) ?></small><?php endif; ?>
                </div>
                <button class="button form-actions" type="submit">Add <?= e($kind) ?></button>
            </form>
        </section>
    <?php endforeach; ?>
</div>
