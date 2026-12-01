import Chart from 'chart.js/auto';

const elBulanan = document.getElementById('chartBulanan');
const elLayanan = document.getElementById('chartLayanan');

if (elBulanan && window.chartBulanan) {
    new Chart(elBulanan, {
        type: 'line',
        data: {
            labels: window.chartBulanan.labels,
            datasets: [{
                label: 'Jumlah Booking',
                data: window.chartBulanan.data,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                fill: true,
                tension: 0.3,
            }],
        },
    });
}

if (elLayanan && window.chartLayanan) {
    new Chart(elLayanan, {
        type: 'doughnut',
        data: {
            labels: window.chartLayanan.labels,
            datasets: [{
                data: window.chartLayanan.data,
                backgroundColor: ['#2563eb', '#10b981', '#f59e0b'],
            }],
        },
    });
}
