import Chart from 'chart.js/auto';

const canvas = document.querySelector('[data-harvest-chart]');

if (canvas instanceof HTMLCanvasElement) {
    const sourceRows = JSON.parse(canvas.dataset.chart ?? '[]');
    const monthlyRows = (rows) => {
        const buckets = new Map();

        rows.forEach((row) => {
            const key = row.iso ? row.iso.slice(0, 7) : row.date;
            const bucket = buckets.get(key);

            if (bucket) {
                bucket.bags += row.bags;
                bucket.transactions += row.transactions;
                bucket.total_amount += row.total_amount;

                return;
            }

            buckets.set(key, {
                label: row.date.replace(/^\d+\s+/, ''),
                bags: row.bags,
                transactions: row.transactions,
                total_amount: row.total_amount,
            });
        });

        return [...buckets.values()];
    };
    const chartRows = sourceRows.length > 62 ? monthlyRows(sourceRows) : sourceRows.map((row) => ({ ...row, label: row.date }));
    const token = (name) => getComputedStyle(canvas).getPropertyValue(name).trim();
    const fontFamily = token('--font-sidebar') || 'Inter, sans-serif';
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
            labels: chartRows.map((row) => row.label),
            datasets: [
                {
                    label: 'Karung',
                    data: chartRows.map((row) => row.bags),
                    yAxisID: 'bags',
                    backgroundColor: token('--color-admin-ink'),
                    borderColor: token('--color-admin-ink'),
                    hoverBackgroundColor: hoverGradient,
                    hoverBorderColor: token('--color-admin-blue'),
                    borderWidth: 0,
                    borderRadius: 4,
                    maxBarThickness: 9,
                },
                {
                    label: 'Transaksi',
                    data: chartRows.map((row) => row.transactions),
                    yAxisID: 'transactions',
                    backgroundColor: token('--color-admin-cyan'),
                    borderColor: token('--color-admin-cyan'),
                    hoverBackgroundColor: hoverGradient,
                    hoverBorderColor: token('--color-admin-cyan'),
                    borderWidth: 0,
                    borderRadius: 4,
                    maxBarThickness: 9,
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
                        callback: (_, index) => (chartRows[index]?.label ?? '').replace(/ \d{4}$/, ''),
                        color: token('--color-admin-muted'),
                        font: { family: fontFamily, size: 10 },
                    },
                },
                bags: {
                    beginAtZero: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Karung',
                        color: token('--color-admin-muted'),
                        font: { family: fontFamily, size: 10 },
                    },
                    grid: {
                        color: token('--color-admin-line'),
                    },
                    ticks: {
                        precision: 0,
                        color: token('--color-admin-muted'),
                        font: { family: fontFamily, size: 10 },
                    },
                },
                transactions: {
                    beginAtZero: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Transaksi',
                        color: token('--color-admin-muted'),
                        font: { family: fontFamily, size: 10 },
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                    ticks: {
                        precision: 0,
                        color: token('--color-admin-muted'),
                        font: { family: fontFamily, size: 10 },
                    },
                },
            },
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    backgroundColor: token('--color-admin-ink'),
                    titleFont: { family: fontFamily, size: 11 },
                    bodyFont: { family: fontFamily, size: 11 },
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        title: (items) => chartRows[items[0]?.dataIndex]?.label ?? '',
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
