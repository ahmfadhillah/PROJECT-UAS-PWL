import Chart from 'chart.js/auto';

// Warna tema Coco Petshop
const warna = {
    kuning: '#fbb003',
    ungu: '#b98bc0',
    oranye: '#f0963a',
    ungutua: '#5b3a66',
};

// Supaya grafik mengisi tinggi kotaknya
Chart.defaults.maintainAspectRatio = false;
Chart.defaults.font.family = 'inherit';
Chart.defaults.color = '#5b3a66';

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
                borderColor: warna.kuning,
                backgroundColor: 'rgba(251, 176, 3, 0.15)',
                pointBackgroundColor: warna.oranye,
                pointBorderColor: warna.oranye,
                fill: true,
                tension: 0.3,
            }],
        },
        options: {
            plugins: { legend: { display: false } },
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
                backgroundColor: [warna.kuning, warna.ungu, warna.oranye],
                borderColor: '#ffffff',
                borderWidth: 3,
            }],
        },
        options: {
            plugins: { legend: { position: 'bottom' } },
        },
    });
}