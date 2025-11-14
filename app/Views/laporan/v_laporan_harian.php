<div class="container-fluid">
<!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $judul ?></h1>
    </div>

    <!-- Units List Card -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Laporan Harian</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-5">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Tanggal :</label>
                                <div class="col-10 input-group"> 
                                    <input type="date" name="tgl" id="tgl" class="form-control">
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
                </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="Tabel">
            </div>
        </div>
    </div>
</div>

<script>
    function viewTabelLaporan()
    {
        let tgl = $('#tgl').val();
        if (tgl == "") {
            Swal.fire('Tanggal Belum Dipilih !!');
        } else {
            $.ajax({
                type: "POST",
                url: "<?= base_url('laporan/viewLaporanHarian') ?>",
                data: {
                    tgl: tgl,
                },
                dataType: "JSON",
                success: function(response) {
                    if (response.data) {
                        $('.Tabel ').html(response.data)
                    }
                }
            });
        }
    }

    function printLaporan()
    {
        let tgl = $('#tgl').val();
        if (tgl == "") {
            Swal.fire('Tanggal Belum Dipilih !!');
        } else {
            NewWin = window.open('<?= base_url('laporan/printLaporanHarian') ?>/' + tgl, 'NewWin', 'toolbar=no, width=1500,height=800,scrollbars=yes');
        }
    }
</script>