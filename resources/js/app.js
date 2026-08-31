import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import { Chart, BarController, BarElement, CategoryScale, LinearScale, Tooltip } from 'chart.js';

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip);

const MONTH_LABELS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

window.Alpine = Alpine;

Alpine.data('newsChart', (counts) => ({
    chart: null,
    init(canvas) {
        this.chart = new Chart(canvas, {
            type: 'bar',
            data: {
                labels: MONTH_LABELS,
                datasets: [{
                    label: 'Berita Diupload',
                    data: counts,
                    backgroundColor: '#6366f1',
                    borderRadius: 4,
                }],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            },
        });
    },
}));

Alpine.plugin(collapse);
Alpine.start();
