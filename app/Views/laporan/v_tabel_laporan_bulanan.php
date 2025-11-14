<div class="col-sm-12">
    <div class="card shadow mb-4">
        <div class="card-body">
            <!-- Bagian Informasi Toko -->
            <div class="container text-center">
                <h1><strong>Toko Yutakachi Berkah</strong></h1>
                <div class="company-info">
                    <strong class="text-primary"><?= esc($web['slogan']) ?></strong><br>
                    <strong><?= esc($web['alamat']) ?></strong><br>
                    <strong><?= esc($web['no_telpon']) ?></strong>
                </div>
            </div>
            <hr>
            <h1 class="h3 mb-0 text-gray-800 text-center"><strong><?= $judul ?></strong></h1>
            <div class="row mt-4">
                <div class="col-sm-12">
                    <span style="margin-right: 20px;"><b>Bulan:</b> <?= $bulan ?></span>
                    <span><b>Tahun:</b> <?= $tahun ?></span>
                </div>
                <div class="col-sm-12 mt-1">
                    <table class="table table-bordered table-striped table-spacing">
                        <tr class="text-center">
                            <th>NO</th>
                            <th>Tanggal</th>
                            <th>Harga</th>
                            <th>Untung</th>
                        </tr>
                        <?php if (empty($databulanan)) { ?>
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada data untuk periode ini.</td>
                            </tr>
                        <?php } else { ?>
                            <?php $no = 1;
                            $grandtotal = [];
                            $granduntung = [];
                            foreach ($databulanan as $key => $value) { 
                                $grandtotal[] = $value['total_harga'];
                                $granduntung[] = $value['untung'];
                            ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center"><?= $value['tgl_jual'] ?></td>
                                    <td class="text-right">Rp. <?= number_format($value['total_harga'], 0) ?></td>
                                    <td class="text-right">Rp. <?= number_format($value['untung'], 0) ?></td>
                                </tr>
                            <?php } ?>
                            <tr class="text-center bg-gray-600 text-white">
                                <td colspan="2">
                                    <h5>Grand Total</h5>
                                </td>
                                <td class="text-right">
                                    Rp. <?= number_format(array_sum($grandtotal), 0) ?>
                                </td>
                                <td class="text-right">
                                    Rp. <?= number_format(array_sum($granduntung), 0) ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table-spacing th, .table-spacing td {
        padding: 12px 15px; /* Memberikan padding lebih besar pada sel tabel */
    }
    .table-spacing {
        margin-top: 20px; /* Jarak antara teks Bulan/Tahun dan tabel */
    }
    .container.text-center {
        margin-bottom: 30px; /* Jarak antara informasi toko dan header laporan */
    }
    h1.h3 {
        margin-bottom: 30px; /* Jarak antara header laporan dan teks Bulan/Tahun */
    }
</style>