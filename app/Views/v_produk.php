<div class="container-fluid">
<!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $judul ?> - <?= $subjudul ?></h1>
        <div>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#tambahProdukModal">
                <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Produk
            </a>
            <a href="<?= base_url('laporan/printDataProduk') ?>" class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm ml-2" target="_blank">
                <i class="fas fa-print fa-sm text-white-50"></i> Print
            </a>
        </div>
    </div>
    <!-- Units List Card -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Produk</h6>
                </div>
                <div class="card-body">
                    <?php 
                    if (session()->getFlashdata('pesan')) {
                        echo '<div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <h5><i class="icon fas fa-check"></i>';
                        echo session()->getFlashdata('pesan');
                        echo '<h5></div>';
                    }
                    ?>

                    <?php
                    $errors = session()->getFlashdata('errors');
                    if (!empty($errors)) { ?>
                        <div class="alert alert-danger alert-dismissible">
                            <h4>Periksa Lagi Entry Form!</h4>
                            <ul>
                                <?php foreach ($errors as $key => $error) { ?>
                                    <li><?= esc($error) ?></li>
                                <?php } ?>
                            </ul>
                        </div>
                    <?php } ?>

                    <div class="table-responsive">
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
                                    <th width="100px">Aksi</th>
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
                                        <td class="text-center">
                                            <button href="#" class="btn btn-sm btn-flat btn-primary mr-1" data-toggle="modal" data-target="#edit-data<?= $value['id_produk']?>"><i class="fas fa-edit"></i></button>
                                            <button href="#" class="btn btn-sm btn-flat btn-danger" data-toggle="modal" data-target="#delete-data<?= $value['id_produk']?>"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="tambahProdukModal" tabindex="-1" role="dialog" aria-labelledby="tambahProdukModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahProdukModalLabel">Tambah Produk Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <?php echo form_open('produk/insert-data')?>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">Kode Produk</label>
                    <input name="kode_produk" class="form-control" value="<?= old('kode_produk') ?>" placeholder="Masukkan kode produk" required>
                </div>
                <div class="form-group">
                    <label for="">Nama Produk</label>
                    <input name="nama_produk" class="form-control" value="<?= old('nama_produk') ?>" placeholder="Masukkan nama produk" required>
                </div>
                <div class="form-group">
                    <label for="">Kategori</label>
                    <select name="id_kategori" class="form-control">
                        <option value="">--Pilih Kategori--</option>
                        <?php foreach ($kategori as $key => $value) { ?>
                            <option value="<?= $value['id_kategori'] ?>"><?= $value['nama_kategori'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Satuan</label>
                    <select name="id_satuan" class="form-control">
                        <option value="">--Pilih Satuan--</option>
                        <?php foreach ($satuan as $key => $value) { ?>
                            <option value="<?= $value['id_satuan'] ?>"><?= $value['nama_satuan'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Harga Beli</label>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp.</span>
                        </div>
                        <input name="harga_beli" id="harga_beli" value="<?= old('harga_beli') ?>" class="form-control" placeholder="Masukkan harga beli" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="">Harga Jual</label>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp.</span>
                        </div>
                        <input name="harga_jual" id="harga_jual" value="<?= old('harga_jual') ?>" class="form-control" placeholder="Masukkan harga jual" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="">Stok</label>
                    <input name="stok" type="number" value="<?= old('stok') ?>" class="form-control" placeholder="Masukkan stok" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
            <?php echo form_close() ?>
        </div>
    </div>
</div>

<!-- Modal Edit Produk -->
<?php foreach ($produk as $key => $value) { ?>
    <div class="modal fade" id="edit-data<?= $value['id_produk']?>" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Produk</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <?php echo form_open('produk/update-data/' . $value['id_produk'])?>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Kode Produk</label>
                        <input name="kode_produk" class="form-control" value="<?= $value['kode_produk'] ?>" placeholder="Masukkan kode produk" readonly>
                    </div>
                    <div class="form-group">
                        <label for="">Nama Produk</label>
                        <input name="nama_produk" class="form-control" value="<?= $value['nama_produk'] ?>" placeholder="Masukkan nama produk" required>
                    </div>
                    <div class="form-group">
                        <label for="">Kategori</label>
                        <select name="id_kategori" class="form-control">
                            <option value="">--Pilih Kategori--</option>
                            <?php foreach ($kategori as $key => $k) { ?>
                                <option value="<?= $k['id_kategori'] ?>" <?= $value['id_kategori'] == $k['id_kategori'] ? 'Selected' : '' ?>><?= $k['nama_kategori'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Satuan</label>
                        <select name="id_satuan" class="form-control">
                            <option value="">--Pilih Satuan--</option>
                            <?php foreach ($satuan as $key => $s) { ?>
                                <option value="<?= $s['id_satuan'] ?>" <?= $value['id_satuan'] == $s['id_satuan'] ? 'Selected' : '' ?> ><?= $s['nama_satuan'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Harga Beli</label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp.</span>
                            </div>
                            <input name="harga_beli" id="harga_beli<?= $value['id_produk'] ?>" value="<?= $value['harga_beli'] ?>" class="form-control" placeholder="Masukkan harga beli" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="">Harga Jual</label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp.</span>
                            </div>
                            <input name="harga_jual" id="harga_jual<?= $value['id_produk'] ?>" value="<?= $value['harga_jual'] ?>" class="form-control" placeholder="Masukkan harga jual" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="">Stok</label>
                        <input name="stok" type="number" value="<?= $value['stok'] ?>" class="form-control" placeholder="Masukkan stok" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
                <?php echo form_close() ?>
            </div>
        </div>
    </div>
<?php } ?>

<!-- Modal Hapus Produk -->
<?php foreach ($produk as $key => $value) { ?>
    <div class="modal fade" id="delete-data<?= $value['id_produk']?>" tabindex="-1" role="dialog" aria-labelledby="deleteProdukModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteProdukModalLabel">Hapus Produk</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <?php echo form_open('produk/delete-data/' . $value['id_produk']) ?>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus produk <strong><?= $value['nama_produk'] ?></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
                <?php echo form_close() ?>
            </div>
        </div>
    </div>
<?php } ?>

<!-- Tambahkan SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // AutoNumeric untuk harga beli dan jual
    new AutoNumeric('#harga_beli', {
        decimalCharacter: ',', 
        digitGroupSeparator: '.', 
        decimalPlaces: 0, 
        currencySymbol: '', 
        unformatOnSubmit: true 
    });

    new AutoNumeric('#harga_jual', {
        decimalCharacter: ',', 
        digitGroupSeparator: '.', 
        decimalPlaces: 0, 
        currencySymbol: '', 
        unformatOnSubmit: true 
    });

    <?php foreach ($produk as $key => $value) { ?>
        new AutoNumeric('#harga_beli<?= $value['id_produk'] ?>', {
            decimalCharacter: ',', 
            digitGroupSeparator: '.', 
            decimalPlaces: 0, 
            currencySymbol: '', 
            unformatOnSubmit: true 
        });

        new AutoNumeric('#harga_jual<?= $value['id_produk'] ?>', {
            decimalCharacter: ',', 
            digitGroupSeparator: '.', 
            decimalPlaces: 0, 
            currencySymbol: '', 
            unformatOnSubmit: true 
        });
    <?php } ?>

    // Notifikasi untuk stok menipis dan habis
    window.onload = function() {
        const lowStockProducts = <?= json_encode($lowStockProducts) ?>;
        const outOfStockProducts = <?= json_encode($outOfStockProducts) ?>;

        if (outOfStockProducts.length > 0) {
            Swal.fire({
                icon: 'error',
                title: 'Stok Habis!',
                html: 'Produk berikut telah habis:<br><strong>' + outOfStockProducts.join(', ') + '</strong><br>Silakan isi ulang stok.',
                confirmButtonText: 'OK'
            });
        } else if (lowStockProducts.length > 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Stok Menipis!',
                html: 'Produk berikut memiliki stok rendah (≤ 5):<br><strong>' + lowStockProducts.join(', ') + '</strong><br>Harap periksa dan isi ulang stok.',
                confirmButtonText: 'OK'
            });
        }
    };
</script>