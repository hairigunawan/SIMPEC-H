import Chart from 'chart.js/auto';

const canvas = document.querySelector('[data-supervisor-chart]');

if (canvas instanceof HTMLCanvasElement) {
    const rows = JSON.parse(canvas.dataset.chart ?? '[]');
    const token = (name) => getComputedStyle(canvas).getPropertyValue(name).trim();
    const fontFamily = token('--font-sidebar') || 'Inter, sans-serif';
    const number = new Intl.NumberFormat('id-ID');

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: rows.map((row) => row.label),
            datasets: [
                {
                    label: 'Karung',
                    data: rows.map((row) => row.bags),
                    backgroundColor: rows.map((row) => (row.current ? token('--color-admin-ink') : token('--color-admin-cyan'))),
                    hoverBackgroundColor: token('--color-admin-ink'),
                    borderWidth: 0,
                    borderRadius: 4,
                    borderSkipped: false,
                    maxBarThickness: 28,
                },
            ],
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    backgroundColor: token('--color-admin-ink'),
                    titleFont: { family: fontFamily, size: 11 },
                    bodyFont: { family: fontFamily, size: 11 },
                    displayColors: false,
                    callbacks: {
                        label: (context) => `${number.format(context.parsed.y)} karung`,
                    },
                },
            },
            scales: {
                x: {
                    grid: {
                        display: false,
                    },
                    ticks: {
                        color: token('--color-admin-muted'),
                        font: { family: fontFamily, size: 10 },
                        maxRotation: 0,
                    },
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: token('--color-admin-muted'),
                        font: { family: fontFamily, size: 10 },
                    },
                    grid: {
                        color: token('--color-admin-line'),
                    },
                },
            },
        },
    });
}
