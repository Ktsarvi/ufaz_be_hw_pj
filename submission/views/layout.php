<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · Task Manager</title>
    <link rel="stylesheet" href="assets/styles.css">
    <?php if ($template === 'reports'): ?>
        <script src="assets/chart.umd.min.js" defer></script>
        <script src="assets/reports.js" defer></script>
    <?php endif; ?>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <div class="shell">
        <aside class="sidebar">
            <a class="brand" href="<?= e(href('dashboard')) ?>">
                <span class="brand-mark" aria-hidden="true">✓</span>
                <span>Task Manager</span>
            </a>
            <nav aria-label="Main navigation">
                <a href="<?= e(href('dashboard')) ?>"<?= $template === 'dashboard' ? ' aria-current="page"' : '' ?>>Dashboard</a>
                <a href="<?= e(href('reports')) ?>"<?= $template === 'reports' ? ' aria-current="page"' : '' ?>>Reports</a>
                <a href="<?= e(href('labels')) ?>"<?= $template === 'labels' ? ' aria-current="page"' : '' ?>>Categories &amp; tags</a>
            </nav>
        </aside>
        <main class="main" id="main">
            <?php if ($notice !== ''): ?>
                <p class="notice" role="status"><?= e($notice) ?></p>
            <?php endif; ?>
            <?php require __DIR__ . '/' . $template . '.php'; ?>
        </main>
    </div>
</body>
</html>
