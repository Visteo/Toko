<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
    <thead>
        <tr class="text-center">
            <th width="50px">No</th>
            <th>Kode/Barcode</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Satuan</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
        </tr>
    </thead>   
    <tbody>
        <?php 
        $no = 1;
        $lowStockProducts = [];
        $outOfStockProducts = [];
        foreach ($produk as $key => $value) {
            // Kumpulkan produk dengan stok menipis (≤ 5) atau habis (0)
            if ($value['stok'] == 0) {
                $outOfStockProducts[] = $value['nama_produk'];
            } elseif ($value['stok'] <= 5) {
                $lowStockProducts[] = $value['nama_produk'];
            }
        ?>
            <tr class="<?= $value['stok'] == 0 ? 'text-danger' : ($value['stok'] <= 5 ? 'text-warning' : '') ?>">
                <td class="text-center"><?= $no++ ?></td>
                <td class="text-center"><?= $value['kode_produk'] ?></td>
                <td><?= $value['nama_produk'] ?></td>
                <td class="text-center"><?= $value['nama_kategori'] ?></td>
                <td class="text-center"><?= $value['nama_satuan'] ?></td>
                <td class="text-right">Rp. <?= number_format($value['harga_beli'], 0)?></td>
                <td class="text-right">Rp. <?= number_format($value['harga_jual'], 0)?></td>
                <td class="text-center"><?= $value['stok'] ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>