import Chart from 'chart.js/auto';

export function mount(canvas) {
    const series = JSON.parse(canvas.dataset.series);
    const donut = canvas.dataset.chart === 'doughnut';
    new Chart(canvas, {
        type: canvas.dataset.chart,
        data: {
            labels: Object.keys(series),
            datasets: [{
                label: 'Peminjaman',
                data: Object.values(series),
                backgroundColor: donut ? ['#d97706', '#16a34a', '#dc2626', '#ea580c', '#64748b'] : Object.keys(series).map((_, index, months) => index === months.length - 1 ? '#2563eb' : '#bfdbfe'),
                borderRadius: donut ? 0 : 5,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: donut, position: 'bottom' } },
            ...(donut ? {} : { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }),
        },
    });
}
