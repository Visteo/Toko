<h1 class="h3 mb-0 text-gray-800 text-center"><strong><?= $judul ?></strong></h1>

<div class="text-center mt-3 mb-4">
    <span style="margin-right: 20px;"><b>Bulan:</b> <?= $bulan ?></span>
    <span><b>Tahun:</b> <?= $tahun ?></span>
</div>

<!-- Ringkasan Penjualan Bulanan -->
<?php if (!empty($ringkasan)) : ?>
<div style="border:1px solid #17a2b8; background:#e9f7fa; padding:15px; margin-bottom:20px;">
    <h6 class="font-weight-bold mb-2"><i class="fas fa-chart-line"></i> Ringkasan Penjualan Bulan Ini</h6>
    <p class="mb-1">Jumlah Barang Terjual: <strong><?= $ringkasan['total_barang_terjual'] ?></strong> pcs</p>
    <p class="mb-0">Produk Paling Laku: <strong><?= $ringkasan['produk_terlaris'] ?></strong></p>
</div>
<?php endif; ?>

<!-- Tabel Laporan Bulanan -->
<div class="row mt-4">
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
                    <td colspan="2"><h5>Grand Total</h5></td>
                    <td class="text-right">Rp. <?= number_format(array_sum($grandtotal), 0) ?></td>
                    <td class="text-right">Rp. <?= number_format(array_sum($granduntung), 0) ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

<script>
    window.print();
</script>
