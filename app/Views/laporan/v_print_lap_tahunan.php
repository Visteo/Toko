<h1 class="h3 mb-0 text-gray-800 text-center"><strong><?= $judul ?></strong></h1>
<div class="row mt-4">
    <div class="col-sm-12">
        <span><b>Tahun:</b> <?= $tahun ?></span>
    </div>
    <div class="col-sm-12 mt-1">
        <table class="table table-bordered table-striped table-spacing">
            <tr class="text-center">
                <th>NO</th>
                <th>Bulan</th>
                <th>Harga</th>
                <th>Untung</th>
            </tr>
            <?php if (empty($datatahunan)) { ?>
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data untuk periode ini.</td>
                </tr>
            <?php } else { ?>
                <?php $no = 1;
                $grandtotal = [];
                $granduntung = [];
                foreach ($datatahunan as $key => $value) { 
                    $grandtotal[] = $value['total_harga'];
                    $granduntung[] = $value['untung'];
                ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center"><?= $value['bulan'] ?></td>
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