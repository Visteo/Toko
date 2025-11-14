<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ModelProduk;
use App\Models\ModelKategori;
use App\Models\ModelSatuan;
use App\Models\ModelAdmin;
use App\Models\ModelLaporan;

class Laporan extends BaseController
{

    protected $ModelProduk;
    protected $ModelKategori;
    protected $ModelSatuan;
    protected $ModelAdmin;
    protected $ModelLaporan;

    public function __construct()
    {
        $this->ModelProduk = new ModelProduk();
        $this->ModelKategori = new ModelKategori();
        $this->ModelSatuan = new ModelSatuan();
        $this->ModelAdmin = new ModelAdmin();
        $this->ModelLaporan = new ModelLaporan();
    }

    public function printDataProduk()
    {
        $data = [
            'judul' => 'Laporan Data Produk',
            'produk' => $this->ModelProduk->AllData(),
            'web' => $this->ModelAdmin->DetailData(),
            'kategori' => $this->ModelKategori->AllData(),
            'satuan' => $this->ModelSatuan->AllData(),
            'page' => 'laporan/v_print_lap_produk'
        ];
        return view('laporan/v_template_print_laporan', $data);
    }

    public function laporanHarian()
    {
         $data = [
            'judul' => 'Laporan',
            'subjudul' => 'Laporan Harian',
            'menu' => 'laporan',
            'submenu' => 'laporanHarian',
            'page' => 'laporan/v_laporan_harian',
            'web' => $this->ModelAdmin->DetailData(),
        ];
        return view('v_template', $data);
    }

    public function viewLaporanHarian()
    {
        $tgl = $this->request->getPost('tgl');
        $data = [
            'judul' => 'Laporan Harian Penjualan',
            'dataharian' => $this->ModelLaporan->DataHarian($tgl),
            'web' => $this->ModelAdmin->DetailData(),
            'tgl' => $tgl,
        ];

        $response = [
            'data' => view('laporan/v_tabel_laporan_harian', $data)
        ];

        echo json_encode($response);
        // echo dd($this->ModelLaporan->DataHarian($tgl));
    }

    public function printLaporanHarian($tgl)
    {
        $data = [
            'judul' => 'Laporan Harian Penjualan',
            'web' => $this->ModelAdmin->DetailData(),
            'kategori' => $this->ModelKategori->AllData(), // Opsional, jika diperlukan
            'satuan' => $this->ModelSatuan->AllData(),
            'page' => 'laporan/v_print_lap_harian',
            'dataharian' => $this->ModelLaporan->DataHarian($tgl),
            'tgl' => $tgl,
        ];
        return view('laporan/v_template_print_laporan', $data);
    }

    public function laporanBulanan()
    {
         $data = [
            'judul' => 'Laporan',
            'subjudul' => 'Laporan Bulanan',
            'menu' => 'laporan',
            'submenu' => 'laporanBulanan',
            'page' => 'laporan/v_laporan_bulanan',
            'web' => $this->ModelAdmin->DetailData(),
        ];
        return view('v_template', $data);
    }

    public function viewLaporanBulanan()
    {
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');

        $dataLaporan = $this->ModelLaporan->DataBulanan($bulan, $tahun);

        $total_penjualan = 0;
        $total_untung = 0;

        foreach ($dataLaporan as $row) {
            $total_penjualan += $row['total_harga'] ?? 0;
            $total_untung += $row['total_untung'] ?? 0;
        }

        // ambil data tambahan
        $total_barang_terjual = $this->ModelLaporan->getTotalBarangTerjual($bulan, $tahun);
        $produk_terlaris = $this->ModelLaporan->getProdukTerlaris($bulan, $tahun);

        $data = [
            'judul' => 'Laporan Bulanan Penjualan',
            'databulanan' => $dataLaporan,
            'web' => $this->ModelAdmin->DetailData(),
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $response = [
            'data' => view('laporan/v_tabel_laporan_bulanan', $data),
            'ringkasan' => [
                'total_penjualan' => $total_penjualan,
                'total_untung' => $total_untung,
                'total_barang_terjual' => $total_barang_terjual,
                'produk_terlaris' => $produk_terlaris ? $produk_terlaris->nama_produk : '-',
            ],
        ];

        echo json_encode($response);
    }

    public function printLaporanBulanan($bulan, $tahun)
    {
        // Ambil data laporan bulanan
        $databulanan = $this->ModelLaporan->DataBulanan($bulan, $tahun);

        // Ambil ringkasan (dari fungsi yang sudah ada)
        $total_barang_terjual = $this->ModelLaporan->getTotalBarangTerjual($bulan, $tahun);
        $produk_terlaris_obj = $this->ModelLaporan->getProdukTerlaris($bulan, $tahun);

        // Jika produk terlaris tidak ada (null), isi default '-'
        $produk_terlaris = $produk_terlaris_obj ? $produk_terlaris_obj->nama_produk : '-';

        $data = [
            'judul' => 'Laporan Bulanan Penjualan',
            'web' => $this->ModelAdmin->DetailData(),
            'kategori' => $this->ModelKategori->AllData(),
            'satuan' => $this->ModelSatuan->AllData(),
            'page' => 'laporan/v_print_lap_bulanan',
            'databulanan' => $databulanan,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'ringkasan' => [
                'total_barang_terjual' => $total_barang_terjual,
                'produk_terlaris' => $produk_terlaris
            ]
        ];

        return view('laporan/v_template_print_laporan', $data);
    }



    public function laporanTahunan()
    {
         $data = [
            'judul' => 'Laporan',
            'subjudul' => 'Laporan Tahunan',
            'menu' => 'laporan',
            'submenu' => 'laporanTahunan',
            'page' => 'laporan/v_laporan_tahunan',
            'web' => $this->ModelAdmin->DetailData(),
        ];
        return view('v_template', $data);
    }

    public function viewLaporanTahunan()
    {
        $tahun = $this->request->getPost('tahun');
        $data = [
            'judul' => 'Laporan Tahunan Penjualan',
            'datatahunan' => $this->ModelLaporan->DataTahunan($tahun),
            'web' => $this->ModelAdmin->DetailData(),
            'tahun' => $tahun,
        ];

        $response = [
            'data' => view('laporan/v_tabel_laporan_tahunan', $data)
        ];

        echo json_encode($response);
        
    }

    public function printLaporanTahunan($tahun)
    {
        $data = [
            'judul' => 'Laporan Tahunan Penjualan',
            'web' => $this->ModelAdmin->DetailData(),
            'kategori' => $this->ModelKategori->AllData(),
            'satuan' => $this->ModelSatuan->AllData(),
            'page' => 'laporan/v_print_lap_tahunan',
            'datatahunan' => $this->ModelLaporan->DataTahunan($tahun),
            'tahun' => $tahun,
        ];
        return view('laporan/v_template_print_laporan', $data);
    }
}
