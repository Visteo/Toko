<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Toko - Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="<?=base_url('sbadmin')?>/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="<?=base_url('sbadmin')?>/css/sb-admin-2.min.css" rel="stylesheet">
    <!-- Custom styles for this page -->
    <link href="<?=base_url('sbadmin')?>/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?=base_url('autoNumeric')?>/src/AutoNumeric.js"></script>
</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?=base_url('admin')?>">
                <div class="sidebar-brand-icon rotate-n-15">
                    <!-- <i class="fas fa-laugh-wink"></i> -->
                </div>
                <div class="sidebar-brand-text mx-3">Toko</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item <?= $menu == 'dashboard' ? 'active' : '' ?>">
                <a class="nav-link" href="<?=base_url('admin')?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('penjualan')?>">
                    <i class="fas fa-fw fa-cash-register"></i>
                    <span>Penjualan</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed <?= $menu == 'masterdata' ? 'active' : '' ?>" href="#" data-toggle="collapse" data-target="#collapseOne"
                    aria-expanded="<?= $menu == 'masterdata' ? 'true' : 'false' ?>" aria-controls="collapseOne">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Master Data</span>
                </a>
                <div id="collapseOne" class="collapse <?= $menu == 'masterdata' ? 'show' : '' ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item <?= isset($submenu) && $submenu == 'produk' ? 'active' : '' ?>" href="<?=base_url('produk')?>">Produk</a>
                        <a class="collapse-item <?= isset($submenu) && $submenu == 'kategori' ? 'active' : '' ?>" href="<?=base_url('kategori')?>">Kategori</a>
                        <a class="collapse-item <?= isset($submenu) && $submenu == 'satuan' ? 'active' : '' ?>" href="<?=base_url('satuan')?>">Satuan</a>
                        <a class="collapse-item <?= isset($submenu) && $submenu == 'user' ? 'active' : '' ?>" href="<?=base_url('user')?>">User</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed <?= $menu == 'laporan' ? 'active' : '' ?>" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="<?= $menu == 'laporan' ? 'true' : 'false' ?>" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-file-alt"></i>
                    <span>Laporan</span>
                </a>
                <div id="collapseTwo" class="collapse <?= $menu == 'laporan' ? 'show' : '' ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item <?= isset($submenu) && $submenu == 'laporanHarian' ? 'active' : '' ?>" href="<?=base_url('laporan/laporanHarian')?>">Laporan Harian</a>
                        <a class="collapse-item <?= isset($submenu) && $submenu == 'laporanBulanan' ? 'active' : '' ?>" href="<?=base_url('laporan/laporanBulanan')?>">Laporan Bulanan</a>
                        <a class="collapse-item <?= isset($submenu) && $submenu == 'laporanTahunan' ? 'active' : '' ?>" href="<?=base_url('laporan/laporanTahunan')?>">Laporan Tahunan</a>
                    </div>
                </div>
            </li>

            <li class="nav-item <?= $menu == 'setting' ? 'active' : '' ?>">
                <a class="nav-link" href="<?=base_url('/admin/setting')?>">
                    <i class="fas fa-fw fa-cogs"></i>
                    <span>Setting</span>
                </a>
            </li>
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <!-- End of Sidebar -->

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
                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <?= session()->get('nama_user') ?? 'User' ?>
                                </span>
                                <img class="img-profile rounded-circle"
                                    src="<?=base_url('sbadmin')?>/img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Content Row -->
                    <div class="row">
                        <!-- Isi Konten -->
                        <?php 
                            if ($page){
                                echo view($page);
                            }
                        ?>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright © Your Website 2025</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Logout</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin logout dari aplikasi?
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <form action="<?= base_url('home/logout') ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-primary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<!-- Bootstrap core JavaScript-->
<script src="<?=base_url('sbadmin')?>/vendor/jquery/jquery.min.js"></script>
<script src="<?=base_url('sbadmin')?>/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Core plugin JavaScript-->
<script src="<?=base_url('sbadmin')?>/vendor/jquery-easing/jquery.easing.min.js"></script>
<!-- Custom scripts for all pages-->
<script src="<?=base_url('sbadmin')?>/js/sb-admin-2.min.js"></script>
<!-- Page level plugins -->
<script src="<?=base_url('sbadmin')?>/vendor/chart.js/Chart.min.js"></script>
<!-- Page level custom scripts -->
<script src="<?=base_url('sbadmin')?>/js/demo/chart-area-demo.js"></script>
<script src="<?=base_url('sbadmin')?>/js/demo/chart-pie-demo.js"></script>
<!-- Page level plugins -->
<script src="<?=base_url('sbadmin')?>/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="<?=base_url('sbadmin')?>/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<!-- Page level custom scripts -->
<script src="<?=base_url('sbadmin')?>/js/demo/datatables-demo.js"></script>