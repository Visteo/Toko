<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelPenjualan extends Model
{
    public function NoFaktur()
    {
        $tgl = date('Ymd');
        $query = $this->db->query("SELECT MAX(RIGHT(no_faktur,4)) as no_urut from tbl_jual where DATE(tgl_jual)='$tgl'");
        $hasil = $query->getRowArray();
        if ($hasil['no_urut'] > 0) {
            $tmp = $hasil['no_urut'] + 1;
            $kd = sprintf("%04s", $tmp);
        } else {
            $kd = "0001";
        }
        $no_urut = date('Ymd') . $kd;
        return $no_urut;
    }

    public function getProdukByKode($kode_produk)
    {
        return $this->db->table('tbl_produk')
            ->join('tbl_kategori', 'tbl_kategori.id_kategori = tbl_produk.id_kategori', 'left')
            ->join('tbl_satuan', 'tbl_satuan.id_satuan = tbl_produk.id_satuan', 'left')
            ->select('tbl_produk.*, tbl_kategori.nama_kategori, tbl_satuan.nama_satuan')
            ->where('kode_produk', $kode_produk)
            ->get()
            ->getRowArray();
    }

    public function getAllProducts()
    {
        return $this->db->table('tbl_produk')
            ->join('tbl_kategori', 'tbl_kategori.id_kategori = tbl_produk.id_kategori', 'left')
            ->join('tbl_satuan', 'tbl_satuan.id_satuan = tbl_produk.id_satuan', 'left')
            ->select('tbl_produk.*, tbl_kategori.nama_kategori, tbl_satuan.nama_satuan')
            ->get()
            ->getResultArray();
    }

    public function InsertJual($data)
    {
        try {
            $result = $this->db->table('tbl_jual')->insert($data);
            if ($result) {
                log_message('debug', 'Berhasil menyimpan transaksi ke tbl_jual: ' . json_encode($data));
                return true;
            } else {
                log_message('error', 'Gagal menyimpan transaksi ke tbl_jual: ' . json_encode($data));
                return false;
            }
        } catch (\Exception $e) {
            log_message('error', 'Exception saat menyimpan transaksi ke tbl_jual: ' . $e->getMessage());
            return false;
        }
    }

    public function InsertRinciJual($data)
    {
        try {
            $result = $this->db->table('tbl_rinci_jual')->insert($data);
            if ($result) {
                log_message('debug', 'Berhasil menyimpan rincian transaksi ke tbl_rinci_jual: ' . json_encode($data));
                return true;
            } else {
                log_message('error', 'Gagal menyimpan rincian transaksi ke tbl_rinci_jual: ' . json_encode($data));
                return false;
            }
        } catch (\Exception $e) {
            log_message('error', 'Exception saat menyimpan rincian transaksi ke tbl_rinci_jual: ' . $e->getMessage());
            return false;
        }
    }

    public function getRiwayatTransaksi($tanggal = null, $bulan = null)
    {
        $builder = $this->db->table('tbl_jual')
            ->join('tbl_user', 'tbl_user.id_user = tbl_jual.id_user', 'left')
            ->select('tbl_jual.*, tbl_user.nama_user')
            ->orderBy('tbl_jual.tgl_jual', 'DESC')
            ->orderBy('tbl_jual.jam', 'DESC');

        // Ubah logika filter dari tahun ke tanggal (hari)
        if ($tanggal && $bulan) {
            $builder->where('DAY(tbl_jual.tgl_jual)', $tanggal); // Filter berdasarkan tanggal (hari)
            $builder->where('MONTH(tbl_jual.tgl_jual)', $bulan); // Filter berdasarkan bulan
        } elseif ($bulan) {
            // Jika hanya bulan yang dipilih (semua tanggal di bulan tersebut, di semua tahun)
            $builder->where('MONTH(tbl_jual.tgl_jual)', $bulan);
        } elseif ($tanggal) {
            // Jika hanya tanggal (hari) yang dipilih (tanggal tersebut, di semua bulan dan tahun)
            $builder->where('DAY(tbl_jual.tgl_jual)', $tanggal);
        }

        $transaksi = $builder->get()->getResultArray();

        // Loop untuk mengambil detail (tidak ada perubahan di sini)
        foreach ($transaksi as &$trx) {
            $trx['detail'] = $this->db->table('tbl_rinci_jual')
                ->join('tbl_produk', 'tbl_produk.kode_produk = tbl_rinci_jual.kode_produk', 'left')
                ->select('tbl_rinci_jual.*, tbl_produk.nama_produk')
                ->where('tbl_rinci_jual.no_faktur', $trx['no_faktur'])
                ->get()
                ->getResultArray();
        }
        return $transaksi;
    }

    public function getDataStruk($no_faktur)
    {
        $transaksi = $this->db->table('tbl_jual')
            ->join('tbl_user', 'tbl_user.id_user = tbl_jual.id_user', 'left')
            ->join('tbl_setting', 'tbl_setting.id = 1', 'left')
            ->select('tbl_jual.*, tbl_user.nama_user, tbl_setting.nama_toko, tbl_setting.slogan, tbl_setting.alamat, tbl_setting.no_telpon')
            ->where('tbl_jual.no_faktur', $no_faktur)
            ->get()
            ->getRowArray();

        if (!$transaksi) {
            return null;
        }

        $transaksi['detail'] = $this->db->table('tbl_rinci_jual')
            ->join('tbl_produk', 'tbl_produk.kode_produk = tbl_rinci_jual.kode_produk', 'left')
            ->select('tbl_rinci_jual.kode_produk, tbl_rinci_jual.harga, tbl_rinci_jual.qty, tbl_rinci_jual.total_harga, tbl_produk.nama_produk')
            ->where('tbl_rinci_jual.no_faktur', $no_faktur)
            ->get()
            ->getResultArray();

        return $transaksi;
    }

    // Metode baru untuk mendukung Midtrans
    public function getTransaksiByNoFaktur($no_faktur)
    {
        return $this->db->table('tbl_jual')
            ->where('no_faktur', $no_faktur)
            ->get()
            ->getRowArray();
    }

    public function updateTransaksi($no_faktur, $data)
    {
        try {
            $result = $this->db->table('tbl_jual')
                ->where('no_faktur', $no_faktur)
                ->update($data);
            if ($result) {
                log_message('debug', 'Berhasil memperbarui transaksi di tbl_jual: ' . json_encode($data));
                return true;
            } else {
                log_message('error', 'Gagal memperbarui transaksi di tbl_jual: ' . json_encode($data));
                return false;
            }
        } catch (\Exception $e) {
            log_message('error', 'Exception saat memperbarui transaksi di tbl_jual: ' . $e->getMessage());
            return false;
        }
    }
}