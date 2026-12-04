import Chart from 'chart.js/auto';

const canvas = document.querySelector('[data-harvest-chart]');

if (canvas instanceof HTMLCanvasElement) {
    const chartRows = JSON.parse(canvas.dataset.chart ?? '[]');
    const token = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    const hoverGradient = (context) => {
        const { chart } = context;
        const { chartArea } = chart;

        if (!chartArea) {
            return token('--color-admin-blue');
        }

        const gradient = chart.ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);

        gradient.addColorStop(0, token('--color-admin-cyan'));
        gradient.addColorStop(1, token('--color-admin-blue'));

        return gradient;
    };
    const rupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    });
    const number = new Intl.NumberFormat('id-ID');

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: chartRows.map((row) => row.date),
            datasets: [
                {
                    label: 'Karung',
                    data: chartRows.map((row) => row.bags),
                    yAxisID: 'bags',
                    backgroundColor: token('--color-admin-bar'),
                    borderColor: token('--color-admin-bar'),
                    hoverBackgroundColor: hoverGradient,
                    hoverBorderColor: token('--color-admin-blue'),
                    borderWidth: 1,
                    borderRadius: 3,
                    maxBarThickness: 8,
                },
                {
                    label: 'Transaksi',
                    data: chartRows.map((row) => row.transactions),
                    yAxisID: 'transactions',
                    backgroundColor: token('--color-admin-bar-alt'),
                    borderColor: token('--color-admin-bar-alt'),
                    hoverBackgroundColor: hoverGradient,
                    hoverBorderColor: token('--color-admin-cyan'),
                    borderWidth: 1,
                    borderRadius: 3,
                    maxBarThickness: 8,
                },
            ],
        },
        options: {
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                x: {
                    grid: {
                        display: false,
                    },
                    ticks: {
                        autoSkip: true,
                        maxTicksLimit: 12,
                        maxRotation: 0,
                        callback: (_, index) => chartRows[index]?.date.replace(/ \d{4}$/, '') ?? '',
                        color: token('--color-admin-muted'),
                    },
                },
                bags: {
                    beginAtZero: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Karung',
                        color: token('--color-admin-muted'),
                    },
                    grid: {
                        color: token('--color-admin-line'),
                    },
                    ticks: {
                        precision: 0,
                        color: token('--color-admin-muted'),
                    },
                },
                transactions: {
                    beginAtZero: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Transaksi',
                        color: token('--color-admin-muted'),
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                    ticks: {
                        precision: 0,
                        color: token('--color-admin-muted'),
                    },
                },
            },
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    callbacks: {
                        title: (items) => chartRows[items[0]?.dataIndex]?.date ?? '',
                        label: (context) => `${context.dataset.label}: ${number.format(context.parsed.y)}`,
                        afterBody: (items) => {
                            const row = chartRows[items[0]?.dataIndex];

                            return row ? [`Total tagihan: ${rupiah.format(row.total_amount)}`] : [];
                        },
                    },
                },
            },
        },
    });
}
