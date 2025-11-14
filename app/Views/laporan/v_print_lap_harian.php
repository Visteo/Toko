<div class="col-sm-12">
    <div class="card shadow mb-4">
        <div class="card-body">
            <h1 class="h3 mb-0 text-gray-800 text-center"><strong><?= $judul ?></strong></h1>
            <div class="row mb-3">
                <div class="col-12">
                    <b>Tanggal :</b> <?= $tgl ?>
                </div>
            </div>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr class="text-center">
                        <th style="width: 5%;">NO</th>
                        <th style="width: 15%;">Barcode/Kode</th>
                        <th style="width: 20%;">Nama Produk</th>
                        <th style="width: 15%;">Harga Beli</th>
                        <th style="width: 15%;">Harga Jual</th>
                        <th style="width: 5%;">QTY</th>
                        <th style="width: 15%;">Total Harga</th>
                        <th style="width: 15%;">Total Untung</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $grandtotal = [];
                    $granduntung = [];
                    foreach ($dataharian as $key => $value) { 
                        $grandtotal[] = $value['total_harga'];
                        $granduntung[] = $value['untung'];
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= $value['kode_produk'] ?></td>
                            <td><?= $value['nama_produk'] ?></td>
                            <td class="text-right">Rp <?= number_format($value['modal'], 0, ',', '.') ?></td>
                            <td class="text-right">Rp <?= number_format($value['harga'], 0, ',', '.') ?></td>
                            <td class="text-center"><?= $value['qty'] ?></td>
                            <td class="text-right">Rp <?= number_format($value['total_harga'], 0, ',', '.') ?></td>
                            <td class="text-right" style="padding-right: 15px;">Rp <?= number_format($value['untung'], 0, ',', '.') ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr class="text-center bg-gray-600 text-white">
                        <td colspan="6">
                            <h5 class="m-0">Grand Total</h5>
                        </td>
                        <td class="text-right bg-gray-600 text-white">
                            Rp <?= $dataharian == null ? '0' : number_format(array_sum($grandtotal), 0, ',', '.') ?>
                        </td>
                        <td class="text-right bg-gray-600 text-white" style="padding-right: 15px;">
                            Rp <?= $dataharian == null ? '0' : number_format(array_sum($granduntung), 0, ',', '.') ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>