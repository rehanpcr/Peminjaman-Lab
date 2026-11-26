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
                backgroundColor: donut ? ['#edae49', '#0c8179', '#bc5661', '#8873b8', '#698097'] : '#0c8179',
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
