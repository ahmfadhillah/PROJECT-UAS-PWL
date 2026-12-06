import Chart from 'chart.js/auto';

// Warna tema Coco Petshop
const warna = {
    kuning: '#fbb003',
    ungu: '#b98bc0',
    oranye: '#f0963a',
    ungutua: '#5b3a66',
    abu: '#e7d6ea',
};

// Supaya grafik mengisi tinggi kotaknya
Chart.defaults.maintainAspectRatio = false;
Chart.defaults.font.family = "'Nunito', ui-sans-serif, system-ui, sans-serif";
Chart.defaults.font.size = 13;
Chart.defaults.color = warna.ungutua;

const grafik = [];

const elBulanan = document.getElementById('chartBulanan');
const elLayanan = document.getElementById('chartLayanan');

// Grafik garis: tren booking per bulan
if (elBulanan && window.chartBulanan) {
    grafik.push(new Chart(elBulanan, {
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
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ` ${ctx.parsed.y} booking`,
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: 'rgba(91, 58, 102, 0.10)' },
                },
                x: {
                    grid: { color: 'rgba(91, 58, 102, 0.06)' },
                },
            },
        },
    }));
}

// Grafik donat: distribusi layanan
if (elLayanan && window.chartLayanan) {
    const nilai = window.chartLayanan.data;
    const total = nilai.reduce((a, b) => a + b, 0);
    const kosong = total === 0;
    const warnaIrisan = [warna.kuning, warna.ungu, warna.oranye];

    grafik.push(new Chart(elLayanan, {
        type: 'doughnut',
        data: {
            labels: kosong ? ['Belum ada data booking'] : window.chartLayanan.labels,
            datasets: [{
                data: kosong ? [1] : nilai,
                backgroundColor: kosong ? [warna.abu] : warnaIrisan,
                borderColor: '#ffffff',
                borderWidth: 3,
            }],
        },
        options: {
            plugins: {
                tooltip: {
                    enabled: !kosong,
                    callbacks: {
                        label: (ctx) => {
                            const persen = total ? Math.round((ctx.parsed / total) * 100) : 0;
                            return ` ${ctx.parsed} booking (${persen}%)`;
                        },
                    },
                },
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 16,
                        generateLabels(chart) {
                            if (kosong) {
                                return [{
                                    text: 'Belum ada data booking',
                                    fillStyle: warna.abu,
                                    strokeStyle: warna.abu,
                                    fontColor: warna.ungutua,
                                    index: 0,
                                }];
                            }

                            return chart.data.labels.map((label, i) => {
                                const persen = Math.round((nilai[i] / total) * 100);
                                return {
                                    text: `${label}: ${nilai[i]} (${persen}%)`,
                                    fillStyle: warnaIrisan[i],
                                    strokeStyle: warnaIrisan[i],
                                    fontColor: warna.ungutua,
                                    hidden: !chart.getDataVisibility(i),
                                    index: i,
                                };
                            });
                        },
                    },
                },
            },
        },
    }));
}

// Gambar ulang setelah font Nunito selesai dimuat
if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(() => grafik.forEach((g) => g.update()));
}


// Animasi angka naik (count-up) pada kartu dashboard
const angkaKartu = document.querySelectorAll('[data-count]');
const kurangGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

angkaKartu.forEach((el) => {
    const target = Number(el.dataset.count) || 0;
    const awalan = el.dataset.prefix || '';
    const tampil = (n) => awalan + Math.round(n).toLocaleString('id-ID');

    if (kurangGerak || target === 0) {
        el.textContent = tampil(target);
        return;
    }

    const durasi = 1000;
    const mulai = performance.now();
    el.textContent = tampil(0);

    const langkah = (sekarang) => {
        const p = Math.min((sekarang - mulai) / durasi, 1);
        const mudah = 1 - Math.pow(1 - p, 3);
        el.textContent = tampil(target * mudah);
        if (p < 1) requestAnimationFrame(langkah);
    };
    requestAnimationFrame(langkah);
});