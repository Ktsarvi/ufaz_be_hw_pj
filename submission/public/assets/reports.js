'use strict';

if (typeof Chart === 'function') {
    const theme = getComputedStyle(document.documentElement);
    const ink = theme.getPropertyValue('--chart-ink').trim();
    const grid = theme.getPropertyValue('--chart-grid').trim();
    const seriesColor = theme.getPropertyValue('--chart-series').trim();
    const statusColors = ['progress', 'pending', 'completed', 'cancelled']
        .map(tone => theme.getPropertyValue('--status-' + tone).trim());
    const mono = 'Consolas, ui-monospace, monospace';

    Chart.defaults.color = ink;
    Chart.defaults.font.family = theme.fontFamily;
    Chart.defaults.font.size = 14;

    document.querySelectorAll('canvas[data-series]').forEach((canvas) => {
        const series = JSON.parse(canvas.dataset.series);
        const isStatus = canvas.dataset.kind === 'status';
        const parent = canvas.parentElement;
        parent.hidden = false;
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: series.map((row) => row.label),
                datasets: [{
                    label: 'Tasks',
                    data: series.map((row) => row.count),
                    backgroundColor: series.map(row => isStatus ? statusColors[row.id - 1] || seriesColor : seriesColor),
                    borderRadius: 3,
                    maxBarThickness: isStatus ? 24 : 16,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: grid },
                        border: { color: grid },
                        ticks: { precision: 0, maxTicksLimit: 6, font: { family: mono, size: 13 } },
                    },
                    y: { grid: { display: false }, border: { color: grid }, ticks: { padding: 8 } },
                },
            },
        });
        const dataTable = parent.nextElementSibling;
        dataTable.open = false;
    });
}
