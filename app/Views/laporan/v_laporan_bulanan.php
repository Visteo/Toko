<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $judul ?></h1>
    </div>

    <!-- Laporan Bulanan Card -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Laporan Bulanan</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>Bulan</label>
                                <select name="bulan" id="bulan" class="form-control">
                                    <option value="">--Bulan--</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-5">
                            <div class="form-group">
                                <label>Tahun</label>
                                <div class="col-10 input-group"> 
                                    <select name="tahun" id="tahun" class="form-control">
                                        <option value="">--Tahun--</option>
                                        <?php
                                        $tahun_sekarang = date('Y');
                                        $tahun_awal = $tahun_sekarang - 5;
                                        $tahun_akhir = $tahun_sekarang + 5;
                                        for ($tahun = $tahun_awal; $tahun <= $tahun_akhir; $tahun++) {
                                            echo "<option value='$tahun'>$tahun</option>";
                                        }
                                        ?>
                                    </select>
                                    <span class="input-group-append">
                                        <button onclick="viewTabelLaporan()" type="button" id="btn-cari" class="btn btn-primary btn-flat">
                                            <i class="fas fa-file-alt"></i> View Laporan 
                                        </button>
                                        <button onclick="printLaporan()" id="btn-clear" class="btn btn-success btn-flat">
                                            <i class="fas fa-print"></i> Print Laporan
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Penjualan Bulanan -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div id="ringkasan" class="alert alert-info" style="display:none;">
                                <h6 class="font-weight-bold mb-2">
                                    <i class="fas fa-chart-line"></i> Ringkasan Penjualan Bulan Ini
                                </h6>
                                <p class="mb-1">Jumlah Barang Terjual: <span id="total_barang">0</span> pcs</p>
                                <p class="mb-1">Produk Paling Laku: <span id="produk_terlaris">-</span></p>
                            </div>
                        </div>
                    </div>

                    <!-- Hasil Tabel Laporan -->
                    <div class="row mt-3">
                        <div class="col-sm-12">
                            <div class="Tabel"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function viewTabelLaporan() {
        let bulan = $('#bulan').val();
        let tahun = $('#tahun').val();

        if (bulan == "") {
            Swal.fire('Bulan Belum Dipilih !!');
        } else if (tahun == "") {
            Swal.fire('Tahun Belum Dipilih !!');
        } else {
            $.ajax({
                type: "POST",
                url: "<?= base_url('laporan/viewLaporanBulanan') ?>",
                data: {
                    bulan: bulan,
                    tahun: tahun,
                },
                dataType: "JSON",
                success: function(response) {
                    if (response.data) {
                        $('.Tabel').html(response.data);
                    }

                    if (response.ringkasan) {
                        $('#ringkasan').show();
                        $('#total_barang').text(response.ringkasan.total_barang_terjual);
                        $('#produk_terlaris').text(response.ringkasan.produk_terlaris);
                    } else {
                        $('#ringkasan').hide();
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Terjadi kesalahan saat mengambil data laporan!');
                    console.log(xhr.responseText);
                }
            });
        }
    }

    function printLaporan() {
        let bulan = $('#bulan').val();
        let tahun = $('#tahun').val();

        if (bulan == "") {
            Swal.fire('Bulan Belum Dipilih !!');
        } else if (tahun == "") {
            Swal.fire('Tahun Belum Dipilih !!');
        } else {
            NewWin = window.open('<?= base_url('laporan/printLaporanBulanan') ?>/' + bulan + '/' + tahun, 'NewWin', 'toolbar=no, width=1500,height=800,scrollbars=yes');
        }
    }

    function formatRupiah(angka) {
        if (!angka) return '0';
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
</script>
