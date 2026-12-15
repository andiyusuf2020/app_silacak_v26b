<?= $this->extend('template/layout') ?>

<?= $this->section('styles') ?>
<style>
    .chart-container {
        position: relative;
        width: 100%;
        height: 320px;
    }

    @media (max-width: 575.98px) {
        .chart-container {
            height: 260px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid py-3">
    <div class="card mb-4">
        <div class="card-header">
            <h2 class="h5 card-title mb-0">
                <i class="bi bi-graph-up me-2" aria-hidden="true"></i>
                Grafik Pendapatan dan Belanja <?= esc($tahunSelected) ?>
            </h2>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="chartRealisasiCombined" aria-label="Grafik realisasi pendapatan dan belanja bulanan"></canvas>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="h5 card-title mb-0">
                <i class="bi bi-bar-chart-fill me-2 text-primary" aria-hidden="true"></i>
                10 Capaian Realisasi Anggaran SKPD <?= esc(session()->get('namawilayah')) ?>
            </h2>
        </div>
        <div class="card-body">
            <div id="skpd-chart-error" class="alert alert-warning d-none" role="alert"></div>
            <div class="chart-container">
                <canvas id="skpdSummaryChart" aria-label="Grafik capaian realisasi anggaran SKPD"></canvas>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const combinedCanvas = document.getElementById('chartRealisasiCombined');
        const chartCombined = new Chart(combinedCanvas, {
            type: 'line',
            data: {
                labels: monthLabels,
                datasets: [{
                        label: 'Realisasi Pendapatan (%)',
                        data: Array(12).fill(0),
                        borderColor: '#198754',
                        backgroundColor: 'rgba(25, 135, 84, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Realisasi Belanja (%)',
                        data: Array(12).fill(0),
                        borderColor: '#dc3545',
                        backgroundColor: 'rgba(220, 53, 69, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: context => `${context.dataset.label}: ${context.parsed.y}%`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Persentase (%)'
                        },
                        ticks: {
                            callback: value => `${value}%`
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Bulan'
                        }
                    }
                }
            }
        });

        const initialTrend = <?= json_encode($trenBulanan, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        if (initialTrend && typeof initialTrend === 'object') {
            if (Array.isArray(initialTrend.pendapatan)) {
                chartCombined.data.datasets[0].data = initialTrend.pendapatan;
            }
            if (Array.isArray(initialTrend.belanja)) {
                chartCombined.data.datasets[1].data = initialTrend.belanja;
            }
            chartCombined.update();
        }

        const chartError = document.getElementById('skpd-chart-error');
        fetch('<?= base_url(esc($wilayah) . '/' . esc($groupuser) . '/getChartDataOpdRangking') ?>')
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Permintaan data grafik gagal (${response.status}).`);
                }
                return response.json();
            })
            .then(data => {
                if (!Array.isArray(data)) {
                    throw new TypeError('Format data grafik SKPD tidak valid.');
                }

                const canvas = document.getElementById('skpdSummaryChart');
                new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: data.map(item => item.NAMA_UNIT_SKPD),
                        datasets: [{
                                label: 'Capaian Anggaran (%)',
                                data: data.map(item => item.persen_capaian_anggaran),
                                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                                borderColor: 'rgba(13, 110, 253, 1)',
                                borderWidth: 1
                            },
                            {
                                label: 'Capaian Sub Rincian Objek (%)',
                                data: data.map(item => item.persen_capaian_sro),
                                backgroundColor: 'rgba(25, 135, 84, 0.7)',
                                borderColor: 'rgba(25, 135, 84, 1)',
                                borderWidth: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                ticks: {
                                    callback: value => `${value}%`
                                }
                            }
                        }
                    }
                });
            })
            .catch(error => {
                console.error('Gagal memuat grafik capaian SKPD:', error);
                chartError.textContent = 'Data grafik capaian SKPD belum dapat dimuat. Silakan muat ulang halaman.';
                chartError.classList.remove('d-none');
            });
    });
</script>
<?= $this->endSection() ?>
