<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelAdmin extends Model
{
    public function DetailData()
    {
        return $this->db->table('tbl_setting')
            ->where('id', '1')
            ->get()->getRowArray();
    }

    public function UpdateData($data)
    {
        $this->db->table('tbl_setting')
            ->where('id', $data['id'])
            ->update($data);
    }

    public function Grafik($bulan = null, $tahun = null)
    {
        if ($bulan === null) {
            $bulan = date('m');
        }
        if ($tahun === null) {
            $tahun = date('Y');
        }
        return $this->db->table('tbl_rinci_jual')
            ->join('tbl_jual', 'tbl_jual.no_faktur=tbl_rinci_jual.no_faktur')
            ->where('month(tbl_jual.tgl_jual)', $bulan)
            ->where('year(tbl_jual.tgl_jual)', $tahun)
            ->select('tbl_jual.tgl_jual')
            ->groupBy('tbl_jual.tgl_jual')
            ->selectSum('tbl_rinci_jual.total_harga')
            ->selectSum('tbl_rinci_jual.untung')
            ->get()->getResultArray();
    }

    public function PendapatanHariIni()
    {
        return $this->db->table('tbl_rinci_jual')
            ->join('tbl_jual', 'tbl_jual.no_faktur=tbl_rinci_jual.no_faktur')
            ->where('tbl_jual.tgl_jual', date('Y-m-d'))
            ->groupBy('tbl_jual.tgl_jual')
            ->selectSum('tbl_rinci_jual.total_harga')
            ->get()->getRowArray();
    }

    public function PendapatanBulanIni()
    {
        return $this->db->table('tbl_rinci_jual')
            ->join('tbl_jual', 'tbl_jual.no_faktur=tbl_rinci_jual.no_faktur')
            ->where('month(tbl_jual.tgl_jual)', date('m'))
            ->where('year(tbl_jual.tgl_jual)', date('Y'))
            ->groupBy('month(tbl_jual.tgl_jual)')
            ->selectSum('tbl_rinci_jual.total_harga')
            ->get()->getRowArray();
    }

    public function PendapatanTahunIni()
    {
        return $this->db->table('tbl_rinci_jual')
            ->join('tbl_jual', 'tbl_jual.no_faktur=tbl_rinci_jual.no_faktur')
            ->where('year(tbl_jual.tgl_jual)', date('Y'))
            ->groupBy('year(tbl_jual.tgl_jual)')
            ->selectSum('tbl_rinci_jual.total_harga')
            ->get()->getRowArray();
    }

    public function JumlahProduk()
    {
        return $this->db->table('tbl_produk')->countAll();
    }

    public function JumlahKategori()
    {
        return $this->db->table('tbl_kategori')->countAll();
    }

    public function JumlahSatuan()
    {
        return $this->db->table('tbl_satuan')->countAll();
    }

    public function JumlahUser()
    {
        return $this->db->table('tbl_user')->countAll();
    }

    public function GrafikBulanan()
    {
        return $this->db->table('tbl_rinci_jual')
            ->select('MONTH(tbl_jual.tgl_jual) as bulan, SUM(tbl_rinci_jual.total_harga) as total_harga')
            ->join('tbl_jual', 'tbl_jual.no_faktur=tbl_rinci_jual.no_faktur')
            ->where('YEAR(tbl_jual.tgl_jual)', date('Y'))
            ->groupBy('MONTH(tbl_jual.tgl_jual)')
            ->get()->getResultArray();
    }

    public function GrafikTahunan()
    {
        return $this->db->table('tbl_rinci_jual')
            ->select('YEAR(tbl_jual.tgl_jual) as tahun, SUM(tbl_rinci_jual.total_harga) as total_harga')
            ->join('tbl_jual', 'tbl_jual.no_faktur=tbl_rinci_jual.no_faktur')
            ->groupBy('YEAR(tbl_jual.tgl_jual)')
            ->orderBy('YEAR(tbl_jual.tgl_jual)', 'asc')
            ->get()->getResultArray();
    }
}
