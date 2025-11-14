<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

$routes = Services::routes();

if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(true);
$routes->set404Override();
$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */
$routes->get('/', 'Home::index');

// Admin Routes
$routes->group('admin', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('setting', 'Admin::Setting');
    $routes->post('update-setting', 'Admin::postUpdateSetting');
    $routes->get('users', 'User::index');
    $routes->get('users/(:num)', 'User::show/$1');
    $routes->post('users', 'User::create');
    $routes->put('users/(:num)', 'User::update/$1');
    $routes->delete('users/(:num)', 'User::delete/$1');
});

// Home Routes
$routes->resource('home', ['controller' => 'Home']);
$routes->post('home/cek-login', 'Home::postCekLogin');
$routes->post('home/logout', 'Home::postLogout');

// Penjualan Routes
$routes->get('penjualan/clearCart', 'Penjualan::clearCart');
$routes->get('penjualan/getAllProducts', 'Penjualan::getAllProducts');
$routes->post('penjualan/cariProduk', 'Penjualan::cariProduk');
$routes->post('penjualan/postInsertCart', 'Penjualan::postInsertCart');
$routes->post('penjualan/removeCart', 'Penjualan::removeCart');
$routes->post('penjualan/simpan-transaksi', 'Penjualan::postSimpanTransaksi');
$routes->get('penjualan/riwayat-transaksi', 'Penjualan::getRiwayatTransaksi');
$routes->get('penjualan/printStruk/(:segment)', 'Penjualan::printStruk/$1');
$routes->post('penjualan/createMidtransTransaction', 'Penjualan::createMidtransTransaction');
$routes->resource('penjualan', ['controller' => 'Penjualan']);

// Produk Routes
$routes->resource('produk', ['controller' => 'Produk']);
$routes->post('produk/insert-data', 'Produk::postInsertData');
$routes->post('produk/update-data/(:num)', 'Produk::postUpdateData/$1');
$routes->post('produk/delete-data/(:num)', 'Produk::postDeleteData/$1');

// User Routes
$routes->resource('user', ['controller' => 'User']);
$routes->post('user/insert-data', 'User::postInsertData');
$routes->post('user/update-data/(:num)', 'User::postUpdateData/$1');
$routes->post('user/delete-data/(:num)', 'User::postDeleteData/$1');

// Satuan Routes
$routes->resource('satuan', ['controller' => 'Satuan']);
$routes->post('satuan/update-data/(:num)', 'Satuan::postUpdateData/$1');
$routes->post('satuan/delete-data/(:num)', 'Satuan::postDeleteData/$1');
$routes->post('satuan/insert-data', 'Satuan::postInsertData');

// Kategori Routes
$routes->resource('kategori', ['controller' => 'Kategori']);
$routes->post('kategori/update-data/(:num)', 'Kategori::postUpdateData/$1');
$routes->post('kategori/delete-data/(:num)', 'Kategori::postDeleteData/$1');
$routes->post('kategori/insert-data', 'Kategori::postInsertData');

// Laporan Routes
$routes->get('laporan/printDataProduk', 'Laporan::printDataProduk');
$routes->get('laporan/laporanHarian', 'Laporan::laporanHarian');
$routes->get('laporan/laporanBulanan', 'Laporan::laporanBulanan');
$routes->get('laporan/laporanTahunan', 'Laporan::laporanTahunan');
$routes->post('laporan/viewLaporanHarian', 'Laporan::viewLaporanHarian');
$routes->post('laporan/viewLaporanBulanan', 'Laporan::viewLaporanBulanan');
$routes->post('laporan/viewLaporanTahunan', 'Laporan::viewLaporanTahunan');
$routes->get('laporan/printLaporanHarian/(:segment)', 'Laporan::printLaporanHarian/$1');
$routes->get('laporan/printLaporanBulanan/(:num)/(:num)', 'Laporan::printLaporanBulanan/$1/$2');
$routes->get('laporan/printLaporanTahunan/(:num)', 'Laporan::printLaporanTahunan/$1');

// Dashboard Route with Auth Filter
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

/*
 * --------------------------------------------------------------------
 * CLI Routes
 * --------------------------------------------------------------------
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}