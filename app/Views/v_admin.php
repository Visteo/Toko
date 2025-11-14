<!-- Begin Page Content -->

<div class="container-fluid">

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
</div>

<!-- Kartu Dashboard -->
<div class="row">
    <!-- Pendapatan Harian -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xl font-weight-bold text-primary text-uppercase mb-1">
                            Pendapatan Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            Rp <?= number_format(isset($p_hari_ini['total_harga']) ? $p_hari_ini['total_harga'] : 0, 0) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pendapatan Bulanan -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xl font-weight-bold text-primary text-uppercase mb-1">
                            Pendapatan Bulan Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            Rp <?= number_format(isset($p_bulan_ini['total_harga']) ? $p_bulan_ini['total_harga'] : 0, 0) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pendapatan Tahunan -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xl font-weight-bold text-primary text-uppercase mb-1">
                            Pendapatan Tahun Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            Rp <?= number_format(isset($p_tahun_ini['total_harga']) ? $p_tahun_ini['total_harga'] : 0, 0) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Produk</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($jml_produk) ? $jml_produk : 0 ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Kategori</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($jml_kategori) ? $jml_kategori : 0 ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-list-ul fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Satuan
                        </div>
                        <div class="row no-gutters align-items-center">
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?= isset($jml_satuan) ? $jml_satuan : 0 ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-list fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Requests Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            User</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($jml_user) ? $jml_user : 0 ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Pendapatan Bulanan -->
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Grafik Pendapatan Bulanan</h6>
        </div>
        <div class="card-body">
            <canvas id="monthlyRevenueChart"></canvas>
        </div>
    </div>
</div>

<!-- --- START OF NEW CODE --- -->
<!-- Grafik Perbandingan Tiap Bulan dalam Setahun -->
<div class="container-fluid mt-5">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Grafik Perbandingan Pendapatan Tiap Bulan (Dalam 1 Tahun)</h6>
        </div>
        <div class="card-body">
            <canvas id="allMonthlyRevenueChart"></canvas>
        </div>
    </div>
</div>

<!-- Grafik Perbandingan Tiap Tahun -->
<div class="container-fluid mt-5">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Grafik Perbandingan Pendapatan Tiap Tahun</h6>
        </div>
        <div class="card-body">
            <canvas id="yearlyRevenueChart"></canvas>
        </div>
    </div>
</div>
<!-- --- END OF NEW CODE --- -->

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Fungsi untuk format Rupiah
    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Ambil data dari PHP
    const grafikData = <?php echo json_encode($grafik ?? []); ?>;

    // Proses data untuk grafik
    const labels = grafikData.length > 0 ? grafikData.map(item => item.tgl_jual) : [];
    const data = grafikData.length > 0 ? grafikData.map(item => parseFloat(item.total_harga || 0)) : [];

    // Konfigurasi grafik
    const ctx = document.getElementById('monthlyRevenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: data,
                backgroundColor: '#4e73df',
                borderColor: '#4e73df',
                borderWidth: 2,
                fill: false,
                pointBackgroundColor: '#4e73df',
                pointBorderColor: '#4e73df',
                pointRadius: 4
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return formatRupiah(value);
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += formatRupiah(context.parsed.y);
                            return label;
                        }
                    }
                }
            }
        }
    });

    // --- START OF NEW CODE ---

    // Grafik Perbandingan Tiap Bulan dalam Setahun
    const grafikBulananData = <?php echo json_encode($grafik_bulanan ?? []); ?>;
    const bulanLabels = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    const bulanData = Array(12).fill(0); // Inisialisasi array dengan 0

    // Mengisi data pendapatan ke bulan yang sesuai
    grafikBulananData.forEach(item => {
        const bulanIndex = parseInt(item.bulan) - 1;
        if (bulanIndex >= 0 && bulanIndex < 12) {
            bulanData[bulanIndex] = parseFloat(item.total_harga || 0);
        }
    });

    const allMonthlyCtx = document.getElementById('allMonthlyRevenueChart').getContext('2d');
    new Chart(allMonthlyCtx, {
        type: 'bar',
        data: {
            labels: bulanLabels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: bulanData,
                backgroundColor: 'rgba(78, 114, 223, 0.8)',
                borderColor: 'rgba(78, 114, 223, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return formatRupiah(value);
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += formatRupiah(context.parsed.y);
                            return label;
                        }
                    }
                }
            }
        }
    });

    // Grafik Perbandingan Tiap Tahun
    const grafikTahunanData = <?php echo json_encode($grafik_tahunan ?? []); ?>;
    const tahunLabels = grafikTahunanData.length > 0 ? grafikTahunanData.map(item => item.tahun) : [];
    const tahunData = grafikTahunanData.length > 0 ? grafikTahunanData.map(item => parseFloat(item.total_harga || 0)) : [];

    const yearlyCtx = document.getElementById('yearlyRevenueChart').getContext('2d');
    new Chart(yearlyCtx, {
        type: 'line',
        data: {
            labels: tahunLabels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: tahunData,
                backgroundColor: 'rgba(255, 99, 132, 0.8)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 2,
                fill: false,
                pointBackgroundColor: 'rgba(255, 99, 132, 1)',
                pointBorderColor: '#fff',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return formatRupiah(value);
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += formatRupiah(context.parsed.y);
                            return label;
                        }
                    }
                }
            }
        }
    });

    // --- END OF NEW CODE ---
</script>

</div>
<!-- /.container-fluid -->