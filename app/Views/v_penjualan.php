<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Transaksi Penjualan</title>

    <!-- Custom fonts for this template-->
    <link href="<?=base_url('sbadmin')?>/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="<?=base_url('sbadmin')?>/css/sb-admin-2.min.css" rel="stylesheet">
    
    <!-- Bootstrap core JavaScript-->
    <script src="<?=base_url('sbadmin')?>/vendor/jquery/jquery.min.js"></script>
    <script src="<?=base_url('sbadmin')?>/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript-->
    <script src="<?=base_url('sbadmin')?>/vendor/jquery-easing/jquery.easing.min.js"></script>
    <!-- Custom scripts for all pages-->
    <script src="<?=base_url('sbadmin')?>/js/sb-admin-2.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- AutoNumeric -->
    <script src="<?=base_url('autoNumeric')?>/src/AutoNumeric.js"></script>
    <!-- Terbilang -->
    <script src="<?=base_url('terbilang')?>/terbilang.js"></script>
    <!-- Midtrans Snap.js -->
    <?php
    $midtransConfig = config('Midtrans');
    $clientKey = $midtransConfig->clientKey ?? 'SB-Mid-client-X_dwp_rIucUe-s_a';
    ?>
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= esc($clientKey) ?>"></script>
    <style>
    #riwayatTransaksiModal .modal-dialog {
        max-width: 95vw;
        width: 95vw;
        margin: 1rem auto;
    }
    #riwayatTransaksiModal .modal-body {
        padding: 1.5rem;
    }
    #riwayatTransaksiModal .table {
        width: 100%;
        min-width: 1200px;
        font-size: 0.9rem;
    }
    #riwayatTransaksiModal .table th,
    #riwayatTransaksiModal .table td {
        white-space: nowrap;
        padding: 0.75rem;
        vertical-align: middle;
    }
    #riwayatTransaksiModal .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    #riwayatTransaksiModal .form-group.row {
        align-items: flex-end;
    }
    #riwayatTransaksiModal .btn-primary {
        padding: 0.5rem 1rem;
    }
    </style>
</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <span class="brand-text font-weight-light"><i class="fas fa-shopping-cart mr-2" style="color: #0000FF;"></i><b>Transaksi Penjualan</b></span>
                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item">
                            <?php if (session()->get('level') == '1') { ?>
                                <a class="nav-link text-primary" href="<?= base_url('admin') ?>">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            <?php } else { ?>
                                <form action="<?= base_url('home/logout') ?>" method="post" style="display: inline;">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="nav-link text-primary border-0 bg-transparent" style="cursor: pointer;">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            <?php } ?>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->
                <div class="content">
                    <div class="row">
                        <div class="col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-2 d-flex flex-row align-items-center justify-content-between"></div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="form-group">
                                                <label><b>No Faktur</b></label>
                                                <label class="form-control form-control-lg text-danger"><b><?= $no_faktur ?></b></label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group">
                                                <label><b>Tanggal</b></label>
                                                <label class="form-control form-control-lg"><?= date('d M Y') ?></label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group">
                                                <label><b>Jam</b></label>
                                                <label id="real-time-clock" class="form-control form-control-lg"></label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group">
                                                <label><b>Kasir</b></label>
                                                <label class="form-control form-control-lg text-primary"><b><?= session()->get('nama_user') ?></b></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary"></h6>
                                </div>
                                <div class="card-body bg-dark text-right">
                                    <label class="display-4 text-success">Rp. <span id="grand-total-after-discount"><?= number_format($grand_total, 0) ?></span>.-</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="card shadow mb-4">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <form id="product-form" method="post" action="<?= base_url('penjualan/postInsertCart') ?>">
                                                <div class="row">
                                                    <div class="col-2 input-group">
                                                        <input name="kode_produk" id="kode_produk" class="form-control" placeholder="Kode Produk/Barcode" autocomplete="off">
                                                        <span class="input-group-append">
                                                            <button type="button" id="btn-cari" class="btn btn-primary btn-flat">
                                                                <i class="fas fa-search fa-sm"></i>
                                                            </button>
                                                            <button type="button" id="btn-clear" class="btn btn-danger btn-flat">
                                                                <i class="fas fa-times fa-sm"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                    <!-- Input Diskon -->
                                                    <div class="col-2">
                                                        <div class="input-group">
                                                            <input name="diskon" id="diskon" class="form-control" placeholder="Diskon (Rp)" autocomplete="off">
                                                            <div class="input-group-append">
                                                                <span class="input-group-text">Rp.</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <input name="nama_produk" id="nama_produk" class="form-control" placeholder="Nama Produk" readonly>
                                                    </div>
                                                    <div class="col-1">
                                                        <input name="nama_kategori" id="nama_kategori" class="form-control" placeholder="Kategori" readonly>
                                                    </div>
                                                    <div class="col-1">
                                                        <input name="nama_satuan" id="nama_satuan" class="form-control" placeholder="Satuan" readonly>
                                                    </div>
                                                    <div class="col-1">
                                                        <input name="harga_jual" id="harga_jual" class="form-control" placeholder="Harga" readonly>
                                                    </div>
                                                    <div class="col-1">
                                                        <input name="qty" id="qty" type="number" min="1" value="1" class="form-control text-center" placeholder="QTY">
                                                    </div>
                                                </div>
                                                <!-- Tombol untuk melihat daftar produk dan riwayat transaksi -->
                                                <div class="row mt-2">
                                                    <div class="col-2">
                                                        <button type="button" id="btn-lihat-produk" class="btn btn-info btn-flat" data-toggle="modal" data-target="#lihatProdukModal">
                                                            <i class="fas fa-list"></i> Lihat Daftar Produk
                                                        </button>
                                                    </div>
                                                    <div class="col-2">
                                                        <button type="button" id="btn-riwayat-transaksi" class="btn btn-secondary btn-flat" data-toggle="modal" data-target="#riwayatTransaksiModal">
                                                            <i class="fas fa-history"></i> Riwayat Transaksi
                                                        </button>
                                                    </div>
                                                    <!-- Input tersembunyi untuk harga_beli -->
                                                    <input type="hidden" name="harga_beli" id="harga_beli">
                                                    <input type="hidden" name="stok" id="stok">
                                                    <div class="col-2">
                                                        <button type="button" id="btn-add-to-cart" class="btn btn-flat btn-primary"><i class="fas fa-cart-plus"></i> Add</button>
                                                        <a href="<?= base_url('penjualan/clearCart') ?>" class="btn btn-flat btn-warning"><i class="fas fa-sync"></i> Clear</a>
                                                        <a class="btn btn-flat btn-success" data-toggle="modal" data-target="#pembayaran" onclick="Pembayaran()" ><i class="fas fa-cash-register"></i> Pembayaran</a>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="card shadow mb-4">
                                    <div class="card-body">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr class="text-center">
                                                    <th>Kode/Barcode</th>
                                                    <th>Nama Produk</th>
                                                    <th>Kategori</th>
                                                    <th>Harga Jual</th>
                                                    <th width="100px">Qty</th>
                                                    <th>Total Harga</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody id="cart-table-body">
                                                <?php if (empty($cart)): ?>
                                                    <tr><td colspan="7" class="text-center">Keranjang kosong</td></tr>
                                                <?php else: ?>
                                                    <?php foreach ($cart as $item): ?>
                                                        <tr>
                                                            <td><?= $item['id'] ?></td>
                                                            <td><?= $item['name'] ?></td>
                                                            <td><?= $item['options']['nama_kategori'] ?? '-' ?></td>
                                                            <td class="text-right">Rp. <?= number_format($item['price'], 0, ',', '.') ?>.-</td>
                                                            <td class="text-center"><?= $item['qty'] ?> <?= $item['options']['nama_satuan'] ?? '' ?></td>
                                                            <td class="text-right">Rp. <?= number_format($item['subtotal'], 0, ',', '.') ?>.-</td>
                                                            <td class="text-center">
                                                                <button class="btn btn-flat btn-danger btn-sm btn-hapus" data-rowid="<?= $item['rowid'] ?>">
                                                                    <i class="fa fa-times"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary"></h6>
                                </div>
                                <div class="card-body bg-dark text-center">
                                    <h1 class="text-warning text-success" id="terbilang"></h1>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <?php 
                            if (session()->getFlashdata('pesan')) {
                                echo '<div class="alert alert-success alert-dismissible>
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <i class="icon fas fa-check"></i>';
                                echo session()->getFlashdata('pesan');
                                echo '</div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk melihat daftar produk -->
    <div class="modal fade" id="lihatProdukModal" tabindex="-1" role="dialog" aria-labelledby="lihatProdukModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="lihatProdukModalLabel">Daftar Produk</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Input pencarian -->
                    <div class="form-group mb-3">
                        <input type="text" id="searchProduct" class="form-control" placeholder="Cari nama produk..." aria-label="Cari nama produk">
                    </div>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Kode/Barcode</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Satuan</th>
                                <th>Stok</th>
                                <th>Harga Jual</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="product-table-body">
                            <?php if (empty($products)): ?>
                                <tr><td colspan="7" class="text-center">Tidak ada produk</td></tr>
                            <?php else: ?>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><?= esc($product['kode_produk']) ?></td>
                                        <td><?= esc($product['nama_produk']) ?></td>
                                        <td><?= esc($product['nama_kategori'] ?? '-') ?></td>
                                        <td><?= esc($product['nama_satuan'] ?? '-') ?></td>
                                        <td class="text-center"><?= esc($product['stok'] ?? 0) ?></td>
                                        <td>Rp. <?= number_format($product['harga_jual'], 0, ',', '.') ?></td>
                                        <td>
                                            <button class="btn btn-success btn-sm btn-input-produk" 
                                                    data-kode="<?= esc($product['kode_produk']) ?>" 
                                                    data-nama="<?= esc($product['nama_produk']) ?>" 
                                                    data-kategori="<?= esc($product['nama_kategori'] ?? '-') ?>" 
                                                    data-satuan="<?= esc($product['nama_satuan'] ?? '-') ?>" 
                                                    data-harga="<?= esc($product['harga_jual']) ?>"
                                                    data-harga-beli="<?= esc($product['harga_beli'] ?? 0) ?>">
                                                Input
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk Pembayaran -->
    <div class="modal fade" id="pembayaran" tabindex="-1" role="dialog" aria-labelledby="pembayaranLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pembayaranLabel">Transaksi Pembayaran</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php echo form_open('penjualan/simpan-transaksi') ?>
                    <div class="form-group">
                        <label for="grand_total">Total Belanja</label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp.</span>
                            </div>
                            <input name="grand_total" id="grand_total" class="form-control form-control-lg text-right text-danger" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="dibayar">Dibayar</label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp.</span>
                            </div>
                            <input name="dibayar" id="dibayar" class="form-control form-control-lg text-right text-success" autocomplete="off">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="kembalian">Kembalian</label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp.</span>
                            </div>
                            <input name="kembalian" id="kembalian" class="form-control form-control-lg text-right text-primary" readonly>
                        </div>
                    </div>
                    <!-- Input tersembunyi untuk no_faktur dan diskon -->
                    <input type="hidden" name="no_faktur" id="no_faktur" value="<?= $no_faktur ?>">
                    <input type="hidden" name="diskon" id="diskon-hidden">
                    <input type="hidden" name="total_setelah_diskon" id="total_setelah_diskon">
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <div>
                        <button type="submit" class="btn btn-primary btn-flat" id="btn-simpan-transaksi"><i class="fas fa-save"></i> Tunai</button>
                        <button type="button" class="btn btn-info btn-flat" id="btn-midtrans-pay"><i class="fas fa-credit-card"></i> Cassless</button>
                        <button type="button" class="btn btn-success btn-flat" id="btn-cetak-struk" disabled><i class="fas fa-print"></i> Cetak Struk</button>
                    </div>
                    <?php echo form_close() ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk Riwayat Transaksi -->
    <div class="modal fade" id="riwayatTransaksiModal" tabindex="-1" role="dialog" aria-labelledby="riwayatTransaksiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="riwayatTransaksiModalLabel">Riwayat Transaksi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3 row">
                        <div class="col-md-3">
                            <label for="filter-tanggal">Filter Tanggal (Hari):</label>
                            <select id="filter-tanggal" class="form-control">
                                <option value="">Semua Tanggal</option>
                                <?php 
                                // Loop untuk tanggal 1 sampai 31
                                for ($tanggal = 1; $tanggal <= 31; $tanggal++): ?>
                                    <option value="<?= $tanggal ?>"><?= $tanggal ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filter-bulan">Filter Bulan:</label>
                            <select id="filter-bulan" class="form-control">
                                <option value="">Semua Bulan</option>
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Maret</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Juni</option>
                                <option value="7">Juli</option>
                                <option value="8">Agustus</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                        </div>
                        <div class="col-md-2 align-self-end">
                            <button type="button" id="btn-filter-transaksi" class="btn btn-primary">Filter</button>
                        </div>
                    </div>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No Faktur</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Kasir</th>
                                <th>Grand Total</th>
                                <th>Diskon</th>
                                <th>Total Setelah Diskon</th>
                                <th>Dibayar</th>
                                <th>Kembalian</th>
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody id="riwayat-transaksi-table-body">
                            <!-- Data akan diisi melalui JavaScript -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk Detail Transaksi -->
    <div class="modal fade" id="detailTransaksiModal" tabindex="-1" role="dialog" aria-labelledby="detailTransaksiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailTransaksiModalLabel">Detail Transaksi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Kode Produk</th>
                                <th>Nama Produk</th>
                                <th>Qty</th>
                                <th>Total Harga</th>
                            </tr>
                        </thead>
                        <tbody id="detail-transaksi-table-body">
                            <!-- Data akan diisi melalui JavaScript -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        // Inisialisasi AutoNumeric untuk input grand_total, dibayar, kembalian, dan diskon
        const grandTotalAutoNumeric = new AutoNumeric('#grand_total', {
            decimalCharacter: '.', 
            digitGroupSeparator: ',', 
            decimalPlaces: 0, 
            currencySymbol: '', 
            currencySymbolPlacement: AutoNumeric.options.currencySymbolPlacement.prefix, 
            unformatOnSubmit: true 
        });

        const dibayarAutoNumeric = new AutoNumeric('#dibayar', {
            decimalCharacter: '.', 
            digitGroupSeparator: ',', 
            decimalPlaces: 0, 
            currencySymbol: '', 
            currencySymbolPlacement: AutoNumeric.options.currencySymbolPlacement.prefix, 
            unformatOnSubmit: true 
        });

        const kembalianAutoNumeric = new AutoNumeric('#kembalian', {
            decimalCharacter: '.', 
            digitGroupSeparator: ',', 
            decimalPlaces: 0, 
            currencySymbol: '', 
            currencySymbolPlacement: AutoNumeric.options.currencySymbolPlacement.prefix, 
            allowDecimalPadding: false,
            negativePositiveSignPlacement: AutoNumeric.options.negativePositiveSignPlacement.left 
        });

        const diskonAutoNumeric = new AutoNumeric('#diskon', {
            decimalCharacter: '.', 
            digitGroupSeparator: ',', 
            decimalPlaces: 0, 
            currencySymbol: '', 
            currencySymbolPlacement: AutoNumeric.options.currencySymbolPlacement.prefix, 
            unformatOnSubmit: true 
        });

        new AutoNumeric('#harga_beli', {
            decimalCharacter: ',',
            digitGroupSeparator: '.',
            decimalPlaces: 0,
            currencySymbol: '',
            unformatOnSubmit: true
        });

        // Fokus ke kode_produk saat halaman dimuat
        $('#kode_produk').focus();

        // Tampilkan pesan flash jika ada
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                title: 'Sukses',
                text: 'Transaksi berhasil disimpan',
                icon: 'success',
                timer: 2000, 
                showConfirmButton: false 
            }).then(() => {
                location.reload();
            });
        <?php endif; ?>

        // Fungsi untuk memperbarui jam real-time
        function updateClock() {
            const options = {
                timeZone: 'Asia/Jakarta',
                hour12: false,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            const time = new Date().toLocaleTimeString('en-US', options);
            $('#real-time-clock').text(time);
        }

        // Perbarui jam setiap 1 detik
        setInterval(updateClock, 1000);
        updateClock();

        // Fungsi untuk memperbarui grand total dengan diskon
        function updateGrandTotal() {
            const grandTotal = <?= $grand_total ?>;
            let diskon = diskonAutoNumeric.getNumber() || 0;
            if (isNaN(diskon) || diskon < 0) {
                diskon = 0;
            }
            const totalSetelahDiskon = grandTotal - diskon;
            $('#grand-total-after-discount').text(totalSetelahDiskon.toLocaleString('id-ID'));
            grandTotalAutoNumeric.set(totalSetelahDiskon);
            $('#diskon-hidden').val(diskon);
            $('#total_setelah_diskon').val(totalSetelahDiskon);
            if (typeof terbilang === 'function') {
                let terbilangText = totalSetelahDiskon === 0 ? 'Nol' : terbilang(totalSetelahDiskon);
                document.getElementById('terbilang').innerHTML = terbilangText + ' Rupiah';
            } else {
                console.error('Fungsi terbilang tidak ditemukan.');
                document.getElementById('terbilang').innerHTML = 'Error: Fungsi terbilang tidak ditemukan';
            }
        }

        // Jalankan terbilang dan update grand total saat halaman dimuat
        $(window).on('load', function() {
            updateGrandTotal();
        });

        // Event untuk memperbarui grand total saat diskon berubah
        $('#diskon').on('input', function() {
            updateGrandTotal();
        });

        function cariProduk() {
            let kode_produk = $('#kode_produk').val();
            if (kode_produk === '') {
                Swal.fire('Error', 'Masukkan kode produk yang benar', 'error');
                return;
            }

            $.ajax({
                url: '<?= base_url('penjualan/cariProduk') ?>',
                type: 'POST',
                data: { 
                    kode_produk: kode_produk,
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#nama_produk').val(response.data.nama_produk);
                        $('#nama_kategori').val(response.data.nama_kategori);
                        $('#nama_satuan').val(response.data.nama_satuan);
                        $('#harga_jual').val(response.data.harga_jual);
                        $('#harga_beli').val(response.data.harga_beli);
                        $('#qty').focus();
                    } else {
                        Swal.fire('Error', response.message, 'error');
                        clearForm();
                        $('#kode_produk').focus();
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error AJAX: ', error);
                    Swal.fire('Error', 'Terjadi kesalahan saat mencari produk', 'error');
                    clearForm();
                    $('#kode_produk').focus();
                }
            });
        }

        function clearForm() {
            $('#kode_produk').val('');
            $('#nama_produk').val('');
            $('#nama_kategori').val('');
            $('#nama_satuan').val('');
            $('#harga_jual').val('');
            $('#harga_beli').val(''); // Pastikan ini juga di-clear
            $('#stok').val('');      // BARU: Clear stok
            $('#qty').val('1');
            $('#diskon').val('');
            $('#kode_produk').focus();
        }

        function tambahKeKeranjang() {
            let kode_produk = $('#kode_produk').val();
            let nama_produk = $('#nama_produk').val();
            let nama_kategori = $('#nama_kategori').val();
            let nama_satuan = $('#nama_satuan').val();
            let harga_jual = $('#harga_jual').val();
            let harga_beli = $('#harga_beli').val();
            
            let qtyInput = $('#qty').val().trim(); // Input QTY
            let diskon = diskonAutoNumeric.getNumber() || 0;
            
            // BARU: Ambil nilai STOK dari input hidden yang baru
            let stok = $('#stok').val();
            let stokProduk = parseInt(stok) || 0; // Pastikan stok adalah integer

            // --- START: VALIDASI KETAT QTY & STOK ---

            // 1. Validasi Kelengkapan Data Produk
            if (!kode_produk || !nama_produk || !nama_kategori || !nama_satuan || !harga_jual || !harga_beli) {
                Swal.fire('Error', 'Lengkapi data produk terlebih dahulu', 'error');
                return;
            }

            // 2. Validasi Qty: Harus Angka, Tidak Kosong, dan Tidak Koma
            if (qtyInput === '' || isNaN(parseFloat(qtyInput)) || !Number.isInteger(parseFloat(qtyInput))) {
                Swal.fire('Error', 'Jumlah Qty harus berupa bilangan bulat yang valid.', 'error');
                $('#qty').focus();
                return;
            }

            // Konversi Qty ke integer untuk perbandingan
            let qty = parseInt(qtyInput); 
            
            // 3. Qty Tidak Boleh Nol/Negatif
            if (qty <= 0) {
                Swal.fire('Error', 'Jumlah Qty harus lebih dari 0 dan tidak boleh negatif.', 'error');
                $('#qty').focus();
                return;
            }

            // 4. Cek Stok Habis
            if (stokProduk <= 0) {
                Swal.fire('Error', 'Stok produk ini sudah habis. Tidak dapat ditambahkan ke keranjang.', 'error');
                return;
            }

            // 5. Qty Tidak Boleh Melebihi Stok
            if (qty > stokProduk) {
                Swal.fire('Error', `Jumlah Qty (${qty}) melebihi Stok yang tersedia (${stokProduk}).`, 'error');
                $('#qty').focus();
                return;
            }
            
            // --- END: VALIDASI KETAT QTY & STOK ---
            
            // Proses AJAX (Kode AJAX tidak berubah, tapi sekarang variabel 'qty' sudah divalidasi)
            $.ajax({
                url: '<?= base_url('penjualan/postInsertCart') ?>',
                type: 'POST',
                data: {
                    kode_produk: kode_produk,
                    nama_produk: nama_produk,
                    nama_kategori: nama_kategori,
                    nama_satuan: nama_satuan,
                    harga_jual: harga_jual,
                    harga_beli: harga_beli,
                    qty: qty,
                    diskon: diskon,
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire('Sukses', 'Produk berhasil ditambahkan ke keranjang', 'success');
                        clearForm();
                        location.reload();
                    } else {
                        Swal.fire('Error', response.message || 'Gagal menambahkan ke keranjang', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error AJAX: ', error);
                    Swal.fire('Error', 'Terjadi kesalahan saat menambahkan ke keranjang', 'error');
                }
            });
        }

        function Pembayaran() {
            // Reset dan sinkronkan nilai
            dibayarAutoNumeric.set('');
            kembalianAutoNumeric.set('');
            $('#kembalian').removeClass('text-danger').addClass('text-primary');

            // Ambil nilai terbaru dari total setelah diskon
            const grandTotal = <?= $grand_total ?>;
            const diskon = diskonAutoNumeric.getNumber() || 0;
            let totalSetelahDiskon = parseFloat($('#total_setelah_diskon').val()) || (grandTotal - diskon);

            // Pastikan nilai tidak negatif atau NaN
            if (isNaN(totalSetelahDiskon) || totalSetelahDiskon < 0) {
                totalSetelahDiskon = grandTotal - diskon; // Fallback ke perhitungan manual
            }

            // Set nilai ke grandTotalAutoNumeric dan sinkronkan
            grandTotalAutoNumeric.set(totalSetelahDiskon);
            $('#diskon-hidden').val(diskon);
            $('#total_setelah_diskon').val(totalSetelahDiskon);

            // Debug untuk memastikan nilai
            console.log('Pembayaran - Grand Total Awal:', grandTotal);
            console.log('Pembayaran - Diskon:', diskon);
            console.log('Pembayaran - Total Setelah Diskon:', totalSetelahDiskon);

            // Fokus ke input pembayaran dan tampilkan modal
            $('#dibayar').focus();
            $('#pembayaran').modal('show');
            $('#btn-cetak-struk').prop('disabled', true);
        }

        function hitungKembalian() {
            const totalSetelahDiskon = grandTotalAutoNumeric.getNumber() || 0;
            let dibayar = dibayarAutoNumeric.getNumber();

            // Validasi input dibayar
            if (isNaN(dibayar) || dibayar < 0) {
                kembalianAutoNumeric.set('');
                $('#kembalian').removeClass('text-danger').addClass('text-primary');
                return;
            }

            // Hitung kembalian
            let kembalian = dibayar - totalSetelahDiskon;
            console.log('Total Setelah Diskon:', totalSetelahDiskon);
            console.log('Dibayar:', dibayar);
            console.log('Kembalian dihitung:', kembalian);
            kembalianAutoNumeric.set(kembalian);

            // Ubah warna kembalian jika negatif
            if (kembalian < 0) {
                $('#kembalian').addClass('text-danger').removeClass('text-primary');
            } else {
                $('#kembalian').addClass('text-primary').removeClass('text-danger');
            }
        }

        // Event untuk menghitung kembalian saat input dibayar berubah
        $('#dibayar').on('input', function() {
            hitungKembalian();
        });

        // Event saat modal pembayaran ditutup
        $('#pembayaran').on('hidden.bs.modal', function () {
            dibayarAutoNumeric.set('');
            kembalianAutoNumeric.set('');
            $('#kembalian').removeClass('text-danger').addClass('text-primary');
            $('#btn-cetak-struk').prop('disabled', true);
            $.ajax({
                url: '<?= base_url('penjualan/clearCart') ?>',
                type: 'GET',
                success: function() {
                    console.log('Keranjang dihapus saat modal ditutup');
                    location.reload();
                },
                error: function(xhr, status, error) {
                    console.log('Error AJAX clearCart: ', error);
                    Swal.fire('Error', 'Gagal menghapus keranjang', 'error');
                }
            });
        });

        $('#btn-cari').click(function(e) {
            e.preventDefault();
            cariProduk();
        });

        $('#btn-clear').click(function(e) {
            e.preventDefault();
            clearForm();
        });

        $('#btn-add-to-cart').click(function(e) {
            e.preventDefault();
            tambahKeKeranjang();
        });

        $('#qty').keypress(function(e) {
            if (e.which == 13) {
                e.preventDefault();
                tambahKeKeranjang();
            }
        });

        $('#kode_produk').keypress(function(e) {
            if (e.which == 13) {
                e.preventDefault();
                cariProduk();
            }
        });

        $('.btn-hapus').click(function() {
            let rowid = $(this).data('rowid');
            Swal.fire({
                title: 'Hapus Produk',
                text: 'Apakah Anda yakin ingin menghapus produk ini dari keranjang?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('penjualan/removeCart') ?>',
                        type: 'POST',
                        data: {
                            rowid: rowid,
                            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire('Terhapus', 'Produk telah dihapus dari keranjang', 'success');
                                location.reload();
                            } else {
                                Swal.fire('Error', response.message || 'Gagal menghapus dari keranjang', 'error');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.log('Error AJAX: ', error);
                            Swal.fire('Error', 'Terjadi kesalahan saat menghapus produk', 'error');
                        }
                    });
                }
            });
        });

        $(document).on('click', '.btn-input-produk', function() {
            let kode_produk = $(this).data('kode');
            // ...
            let harga_jual = $(this).data('harga');
            let harga_beli = $(this).data('harga-beli');
            // BARU: Ambil nilai stok
            let stok = $(this).closest('tr').find('td:eq(4)').text().trim(); // Asumsi kolom stok ada di <td> ke-5 (index 4) pada modal

            $('#kode_produk').val(kode_produk);
            // ...
            $('#harga_jual').val(harga_jual);
            $('#harga_beli').val(harga_beli);
            $('#stok').val(stok); // BARU: Isi nilai stok
            $('#qty').focus();

            $('#lihatProdukModal').modal('hide');
        });

        $('#searchProduct').on('keyup', function() {
            let value = $(this).val().toLowerCase();
            $('#product-table-body tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // Fungsi untuk menyimpan transaksi
        $('#btn-simpan-transaksi').click(function(e) {
            e.preventDefault();
            let dibayar = dibayarAutoNumeric.getNumber();
            let grandTotal = <?= $grand_total ?>;
            let diskon = diskonAutoNumeric.getNumber() || 0;
            let totalSetelahDiskon = grandTotal - diskon;
            let kembalian = dibayar - totalSetelahDiskon;
            let noFaktur = $('#no_faktur').val();

            console.log('Dibayar:', dibayar);
            console.log('Grand Total:', grandTotal);
            console.log('Diskon:', diskon);
            console.log('Total Setelah Diskon:', totalSetelahDiskon);
            console.log('Kembalian:', kembalian);
            console.log('No Faktur:', noFaktur);

            if (isNaN(dibayar) || dibayar < totalSetelahDiskon) {
                Swal.fire('Error', 'Jumlah dibayar tidak valid atau kurang dari total belanja', 'error');
                return;
            }

            $.ajax({
                url: '<?= base_url('penjualan/simpan-transaksi') ?>',
                type: 'POST',
                data: {
                    grand_total: grandTotal,
                    diskon: diskon,
                    total_setelah_diskon: totalSetelahDiskon,
                    dibayar: dibayar,
                    kembalian: kembalian,
                    no_faktur: noFaktur,
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Sukses',
                            text: 'Transaksi berhasil disimpan',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            $('#btn-cetak-struk').prop('disabled', false);
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Gagal menyimpan transaksi', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error AJAX simpan transaksi: ', error);
                    Swal.fire('Error', 'Terjadi kesalahan saat menyimpan transaksi', 'error');
                }
            });
        });

        // Fungsi untuk pembayaran Midtrans
        $('#btn-midtrans-pay').click(function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Memproses...', 
                text: 'Mohon tunggu', 
                allowOutsideClick: false, 
                showConfirmButton: false, 
                willOpen: () => Swal.showLoading()
            });

            let noFaktur = $('#no_faktur').val();
            let grandTotal = <?= json_encode($grand_total) ?> || 0;
            let diskon = diskonAutoNumeric.getNumber() || 0;
            // Ambil nilai total belanja dari input grand_total di modal pembayaran
            let amountToPay = grandTotalAutoNumeric.getNumber() || 0;

            // Validasi dan sinkronisasi nilai
            if (isNaN(amountToPay) || amountToPay <= 0) {
                amountToPay = grandTotal - diskon; // Fallback ke perhitungan manual
                grandTotalAutoNumeric.set(amountToPay); // Sinkronisasi ke input
            }

            // Debug untuk memastikan nilai
            console.log('Debug Midtrans:', { noFaktur, grandTotal, diskon, amountToPay });

            if (!noFaktur || amountToPay <= 0) {
                Swal.close();
                Swal.fire('Error', 'Data transaksi tidak valid', 'error');
                return;
            }

            $.ajax({
                url: '<?= base_url('penjualan/createMidtransTransaction') ?>',
                type: 'POST',
                data: { 
                    no_faktur: noFaktur, 
                    grand_total: grandTotal, 
                    diskon: diskon,
                    amount_to_pay: amountToPay, 
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>' 
                },
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    if (response.status === 'success' && response.snapToken) {
                        snap.pay(response.snapToken, {
                            onSuccess: function(result) {
                                $.ajax({
                                    url: '<?= base_url('penjualan/simpan-transaksi') ?>',
                                    type: 'POST',
                                    data: { 
                                        no_faktur: noFaktur, 
                                        grand_total: grandTotal, 
                                        diskon: diskon,
                                        total_setelah_diskon: amountToPay,
                                        dibayar: amountToPay, 
                                        kembalian: 0, 
                                        payment_method: 'midtrans', 
                                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>' 
                                    },
                                    dataType: 'json',
                                    success: function(res) {
                                        if (res.status === 'success') {
                                            Swal.fire({ 
                                                title: 'Sukses', 
                                                text: 'Pembayaran berhasil', 
                                                icon: 'success', 
                                                timer: 2000, 
                                                showConfirmButton: false 
                                            }).then(() => {
                                                $('#btn-cetak-struk').prop('disabled', false);
                                                $('#pembayaran').modal('hide');
                                                window.open('<?= base_url('penjualan/printStruk') ?>/' + noFaktur, 'StrukWindow', 'width=400,height=600,scrollbars=yes');
                                                location.reload();
                                            });
                                        } else {
                                            Swal.fire('Error', res.message || 'Gagal menyimpan transaksi', 'error');
                                        }
                                    },
                                    error: function(xhr, status, error) {
                                        console.log('Error AJAX simpan-midtrans: ', error, xhr.responseText);
                                        Swal.fire('Error', 'Gagal menyimpan transaksi', 'error');
                                    }
                                });
                            },
                            onPending: function(result) { Swal.fire('Menunggu', 'Pembayaran menunggu konfirmasi', 'info'); },
                            onError: function(result) { Swal.fire('Error', 'Pembayaran gagal', 'error'); },
                            onClose: function() { Swal.fire('Info', 'Jendela pembayaran ditutup', 'info'); }
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Gagal mendapatkan token Midtrans', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();
                    console.log('Error AJAX createMidtrans: ', error, xhr.responseText);
                    Swal.fire('Error', 'Terjadi kesalahan saat memproses pembayaran: ' + (xhr.responseJSON?.message || error), 'error');
                }
            });
        });

        // Fungsi untuk mencetak struk
        $('#btn-cetak-struk').click(function() {
            let noFaktur = $('#no_faktur').val();
            if (!noFaktur) {
                Swal.fire('Error', 'Nomor faktur tidak ditemukan', 'error');
                return;
            }
            window.open('<?= base_url('penjualan/printStruk') ?>/' + noFaktur, 'StrukWindow', 'width=400,height=600,scrollbars=yes');
            $.ajax({
                url: '<?= base_url('penjualan/clearCart') ?>',
                type: 'GET',
                success: function() {
                    console.log('Keranjang dihapus setelah cetak struk');
                    location.reload();
                },
                error: function(xhr, status, error) {
                    console.log('Error AJAX clearCart: ', error);
                    Swal.fire('Error', 'Gagal menghapus keranjang', 'error');
                }
            });
        });

        // Fungsi untuk mengambil dan menampilkan riwayat transaksi
        function loadRiwayatTransaksi(tanggal = '', bulan = '') {
            $.ajax({
                url: '<?= base_url('penjualan/riwayat-transaksi') ?>',
                type: 'GET',
                data: { tanggal: tanggal, bulan: bulan },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        let tbody = $('#riwayat-transaksi-table-body');
                        tbody.empty();
                        if (response.data.length === 0) {
                            tbody.append('<tr><td colspan="10" class="text-center">Tidak ada transaksi</td></tr>');
                            return;
                        }
                        response.data.forEach(function(trx) {
                            const optionsDate = {
                                timeZone: 'Asia/Jakarta',
                                day: '2-digit',
                                month: 'short',
                                year: 'numeric'
                            };
                            const optionsTime = {
                                timeZone: 'Asia/Jakarta',
                                hour12: false,
                                hour: '2-digit',
                                minute: '2-digit',
                                second: '2-digit'
                            };
                            const formattedDate = new Date(trx.tgl_jual).toLocaleDateString('id-ID', optionsDate);
                            const formattedTime = new Date(trx.tgl_jual + ' ' + trx.jam).toLocaleTimeString('id-ID', optionsTime);
                            const diskonDisplay = trx.diskon > 0 ? 'Rp. ' + parseInt(trx.diskon).toLocaleString('id-ID') : '-';

                            let row = `
                                <tr>
                                    <td>${trx.no_faktur}</td>
                                    <td>${formattedDate}</td>
                                    <td>${formattedTime}</td>
                                    <td>${trx.nama_user || '-'}</td>
                                    <td>Rp. ${parseInt(trx.grand_total).toLocaleString('id-ID')}</td>
                                    <td>${diskonDisplay}</td>
                                    <td>Rp. ${parseInt(trx.total_setelah_diskon).toLocaleString('id-ID')}</td>
                                    <td>Rp. ${parseInt(trx.dibayar).toLocaleString('id-ID')}</td>
                                    <td>Rp. ${parseInt(trx.kembalian).toLocaleString('id-ID')}</td>
                                    <td>
                                        <button class="btn btn-primary btn-sm btn-detail-transaksi" 
                                                data-detail='${JSON.stringify(trx.detail)}'>
                                            Detail
                                        </button>
                                    </td>
                                </tr>`;
                            tbody.append(row);
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Gagal mengambil riwayat transaksi', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error AJAX: ', error);
                    Swal.fire('Error', 'Terjadi kesalahan saat mengambil riwayat transaksi', 'error');
                }
            });
        }

        // Event untuk menampilkan detail transaksi
        $(document).on('click', '.btn-detail-transaksi', function() {
            let detail = $(this).data('detail');
            let tbody = $('#detail-transaksi-table-body');
            tbody.empty();
            if (!detail || detail.length === 0) {
                tbody.append('<tr><td colspan="4" class="text-center">Tidak ada detail transaksi</td></tr>');
            } else {
                detail.forEach(function(item) {
                    let row = `
                        <tr>
                            <td>${item.kode_produk || '-'}</td>
                            <td>${item.nama_produk || '-'}</td>
                            <td>${item.qty || 0}</td>
                            <td>Rp. ${parseInt(item.total_harga || 0).toLocaleString('id-ID')}</td>
                        </tr>`;
                    tbody.append(row);
                });
            }
            $('#detailTransaksiModal').modal('show');
        });

        // Event untuk membuka modal riwayat transaksi
        $('#btn-riwayat-transaksi').click(function() {
            const currentDate = new Date().getDate();
            const currentMonth = new Date().getMonth() + 1;
            $('#filter-tanggal').val(currentDate);
            $('#filter-bulan').val(currentMonth);
            loadRiwayatTransaksi(currentDate, currentMonth);
            $('#riwayatTransaksiModal').modal('show');
        });

        // Event untuk tombol filter
        $('#btn-filter-transaksi').click(function() {
            let tanggal = $('#filter-tanggal').val();
            let bulan = $('#filter-bulan').val();
            loadRiwayatTransaksi(tanggal, bulan);
        });
    });
    </script>
</body>
</html>