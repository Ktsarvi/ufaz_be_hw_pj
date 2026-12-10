<header class="page-heading">
    <div><h1>Reports</h1><p>Date filters use each task’s creation date.</p></div>
</header>

<?php require __DIR__ . '/filters.php'; ?>

<section class="report-summary" aria-label="Report summary">
    <div class="panel metric"><span>Matching tasks</span><strong><?= e($summary['total']) ?></strong></div>
    <div class="panel metric"><span>Completed</span><strong><?= e($summary['completed']) ?></strong></div>
    <div class="panel metric">
        <span>Completion rate</span>
        <strong><?= $completionRate === null ? '—' : e((string) $completionRate) . '%' ?></strong>
        <small>Completed divided by all matching tasks</small>
    </div>
</section>

<?php if ($summary['total'] === 0): ?>
    <p class="panel empty-state">No tasks match the current report filters.</p>
<?php else: ?>
    <div class="chart-grid">
        <?php foreach ($charts as $type => $chart): ?>
            <section class="panel chart-panel" aria-labelledby="chart-title-<?= e($type) ?>">
                <h2 id="chart-title-<?= e($type) ?>"><?= e($chart['title']) ?></h2>
                <div class="chart-canvas" hidden>
                    <canvas role="img" aria-label="<?= e($chart['title']) ?>. The same values are shown in the table below."
                        data-series="<?= e(json_encode($chart['rows'], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE)) ?>"
                        data-kind="<?= e($type) ?>"></canvas>
                </div>
                <details class="chart-data" open>
                    <summary>Data table</summary>
                    <table>
                        <caption class="visually-hidden"><?= e($chart['title']) ?></caption>
                        <thead><tr><th scope="col"><?= e(ucfirst($type)) ?></th><th scope="col">Tasks</th></tr></thead>
                        <tbody>
                            <?php foreach ($chart['rows'] as $row): ?>
                                <tr><th scope="row"><?= e($row['label']) ?></th><td><?= e($row['count']) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </details>
            </section>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
