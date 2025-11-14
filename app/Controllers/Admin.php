<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ModelAdmin;

class Admin extends BaseController
{
    protected $ModelAdmin;

    public function __construct()
    {
        $this->ModelAdmin = new ModelAdmin();
    }

    public function index()
    {
        $bulan = $this->request->getGet('bulan') ?? date('m'); // Ambil bulan dari query atau default ke bulan saat ini
        $data = [
            'judul' => 'Dashboard',
            'subjudul' => 'Admin',
            'menu' => 'dashboard',
            'submenu' => '',
            'page' => 'v_admin',
            'grafik' => $this->ModelAdmin->Grafik($bulan, date('Y')),
            'p_hari_ini' => $this->ModelAdmin->PendapatanHariIni(),
            'p_bulan_ini' => $this->ModelAdmin->PendapatanBulanIni(),
            'p_tahun_ini' => $this->ModelAdmin->PendapatanTahunIni(),
            'jml_produk' => $this->ModelAdmin->JumlahProduk(),
            'jml_kategori' => $this->ModelAdmin->JumlahKategori(),
            'jml_satuan' => $this->ModelAdmin->JumlahSatuan(),
            'jml_user' => $this->ModelAdmin->JumlahUser(),
            'bulan_list' => [
                '1' => 'Januari',
                '2' => 'Februari',
                '3' => 'Maret',
                '4' => 'April',
                '5' => 'Mei',
                '6' => 'Juni',
                '7' => 'Juli',
                '8' => 'Agustus',
                '9' => 'September',
                '10' => 'Oktober',
                '11' => 'November',
                '12' => 'Desember'
            ],
            'bulan_selected' => $bulan,

            'grafik_bulanan' => $this->ModelAdmin->GrafikBulanan(),
            'grafik_tahunan' => $this->ModelAdmin->GrafikTahunan(),
        ];
        return view('v_template', $data);
    }

    public function getGrafikData()
    {
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = date('Y');
        $grafik = $this->ModelAdmin->Grafik($bulan, $tahun);
        return $this->response->setJSON($grafik);
    }

    public function Setting()
    {
        $data = [
            'judul' => 'Setting',
            'subjudul' => 'Setting',
            'menu' => 'setting',
            'submenu' => '',
            'page' => 'v_setting',
            'setting' => $this->ModelAdmin->DetailData(),
        ];
        return view('v_template', $data);
    }

    public function postUpdateSetting()
    {
        $data = [
            'id' => '1',
            'nama_toko' => $this->request->getPost('nama_toko'),
            'slogan' => $this->request->getPost('slogan'),
            'alamat' => $this->request->getPost('alamat'),
            'no_telpon' => $this->request->getPost('no_telpon'),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ];
        $this->ModelAdmin->UpdateData($data);
        session()->setFlashdata('pesan', 'Data Berhasil Di Update');
        return redirect()->to('admin/setting');
    }

    public function cek()
    {
        $this->ModelAdmin->PendapatanHariIni();
    }
}
