<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ModelPenjualan;
use Midtrans\Config;
use Midtrans\Notification;

class Penjualan extends BaseController
{
    protected $ModelPenjualan;
    protected $midtransConfig;

    public function __construct()
    {
        $this->ModelPenjualan = new ModelPenjualan();
        $this->midtransConfig = new \Config\Midtrans();

        // Inisialisasi konfigurasi Midtrans secara global
        Config::$serverKey = $this->midtransConfig->serverKey;
        Config::$clientKey = $this->midtransConfig->clientKey;
        Config::$isProduction = $this->midtransConfig->isProduction;
        Config::$isSanitized = $this->midtransConfig->isSanitized;
        Config::$is3ds = $this->midtransConfig->is3ds;
    }

    public function index()
    {
        $cart = \Config\Services::cart();
        $products = $this->ModelPenjualan->getAllProducts();
        $grand_total = $cart->total();
        $cart_contents = $cart->contents();

        // Debugging untuk memastikan grand_total dan isi keranjang
        log_message('debug', 'Grand Total dari cart: ' . $grand_total);
        log_message('debug', 'Jumlah item di keranjang: ' . count($cart_contents));

        $data = [
            'judul' => 'Penjualan',
            'no_faktur' => $this->ModelPenjualan->NoFaktur(),
            'cart' => $cart_contents,
            'grand_total' => $grand_total,
            'diskon' => session()->get('diskon') ?? 0,
            'products' => $products
        ];
        return view('v_penjualan', $data);
    }

    public function cariProduk()
    {
        $kode_produk = $this->request->getPost('kode_produk');
        $produk = $this->ModelPenjualan->getProdukByKode($kode_produk);
        if ($produk) {
            $response = [
                'status' => 'success',
                'data' => [
                    'kode_produk' => $produk['kode_produk'],
                    'nama_produk' => $produk['nama_produk'],
                    'nama_kategori' => $produk['nama_kategori'],
                    'nama_satuan' => $produk['nama_satuan'],
                    'harga_jual' => $produk['harga_jual'],
                    'harga_beli' => $produk['harga_beli'],
                ]
            ];
        } else {
            $response = [
                'status' => 'error',
                'message' => 'Produk tidak ditemukan'
            ];
        }
        return $this->response->setJSON($response);
    }

    public function getAllProducts()
    {
        $products = $this->ModelPenjualan->getAllProducts();
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $products
        ]);
    }

    public function postInsertCart()
    {
        $cart = \Config\Services::cart();
        $kode_produk = $this->request->getPost('kode_produk');
        $qty = $this->request->getPost('qty');
        $harga_jual = $this->request->getPost('harga_jual');
        $harga_beli = $this->request->getPost('harga_beli');
        $nama_produk = $this->request->getPost('nama_produk');
        $nama_kategori = $this->request->getPost('nama_kategori');
        $nama_satuan = $this->request->getPost('nama_satuan');
        $diskon = $this->request->getPost('diskon') ?? 0;

        if (!$kode_produk || !$qty || !$harga_jual || !$nama_produk) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data produk tidak lengkap'
            ]);
        }

        // Simpan diskon ke session
        session()->set('diskon', $diskon);

        $cart->insert([
            'id'      => $kode_produk,
            'qty'     => $qty,
            'price'   => $harga_jual,
            'name'    => $nama_produk,
            'options' => [
                'nama_kategori' => $nama_kategori,
                'nama_satuan' => $nama_satuan,
                'modal' => $harga_beli,
            ]
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Produk berhasil ditambahkan ke keranjang'
        ]);
    }

    public function removeCart()
    {
        $cart = \Config\Services::cart();
        $rowid = $this->request->getPost('rowid');

        if ($rowid) {
            $cart->remove($rowid);
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Produk berhasil dihapus dari keranjang'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Row ID tidak valid'
            ]);
        }
    }

    public function clearCart()
    {
        $cart = \Config\Services::cart();
        $cart->destroy();
        session()->remove('diskon');
        session()->setFlashdata('success', 'Keranjang dan diskon telah dihapus.');
        return redirect()->to(base_url('penjualan'));
    }

    public function viewCart()
    {
        $cart = \Config\Services::cart();
        $data = $cart->contents();
        dd($data);
    }

    public function postSimpanTransaksi()
    {
        $cart = \Config\Services::cart();
        $produk = $cart->contents();
        $no_faktur = $this->request->getPost('no_faktur');
        $dibayar = $this->request->getPost('dibayar');
        $kembalian = $this->request->getPost('kembalian');
        $diskon = $this->request->getPost('diskon') ?? 0;
        $payment_method = $this->request->getPost('payment_method') ?? 'cash';

        // Logging untuk debugging
        log_message('debug', 'Dibayar: ' . $dibayar);
        log_message('debug', 'Kembalian: ' . $kembalian);
        log_message('debug', 'No Faktur: ' . $no_faktur);
        log_message('debug', 'Diskon: ' . $diskon);
        log_message('debug', 'Payment Method: ' . $payment_method);

        // Validasi keranjang
        if (empty($produk)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Keranjang kosong, tidak ada transaksi untuk disimpan.'
            ]);
        }

        // Hitung total setelah diskon
        $grand_total = $cart->total();
        $total_setelah_diskon = max(0, $grand_total - $diskon);

        // Validasi diskon
        if ($diskon < 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Diskon tidak valid.'
            ]);
        }

        // Validasi jumlah dibayar untuk pembayaran tunai
        if ($payment_method == 'cash' && $dibayar < $total_setelah_diskon) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Jumlah dibayar kurang dari total setelah diskon.'
            ]);
        }

        // Simpan detail transaksi (rinci jual)
        foreach ($produk as $key => $value) {
            $data = [
                'no_faktur' => $no_faktur,
                'kode_produk' => $value['id'],
                'harga' => $value['price'],
                'modal' => $value['options']['modal'],
                'qty' => $value['qty'],
                'total_harga' => $value['subtotal'],
                'untung' => ($value['price'] - $value['options']['modal']) * $value['qty']
            ];
            $this->ModelPenjualan->InsertRinciJual($data);
        }

        // Simpan transaksi utama
        $data = [
            'no_faktur' => $no_faktur,
            'tgl_jual' => date('Y-m-d'),
            'jam' => date('H:i:s'),
            'grand_total' => $grand_total,
            'diskon' => $diskon,
            'total_setelah_diskon' => $total_setelah_diskon,
            'dibayar' => $payment_method == 'cash' ? $dibayar : $total_setelah_diskon,
            'kembalian' => $payment_method == 'cash' ? $kembalian : 0,
            'id_user' => session()->get('id_user'),
            'payment_method' => $payment_method,
            'payment_status' => $payment_method == 'cash' ? 'paid' : 'pending',
        ];
        $this->ModelPenjualan->InsertJual($data);

        // Hapus keranjang dan diskon
        $cart->destroy();
        session()->remove('diskon');

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Transaksi berhasil disimpan',
            'no_faktur' => $no_faktur
        ]);
    }

    public function getRiwayatTransaksi()
    {
        $tanggal = $this->request->getGet('tanggal');
        $bulan = $this->request->getGet('bulan');

        $transaksi = $this->ModelPenjualan->getRiwayatTransaksi($tanggal, $bulan);
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $transaksi
        ]);
    }

    public function printStruk($no_faktur)
    {
        $dataStruk = $this->ModelPenjualan->getDataStruk($no_faktur);
        if (!$dataStruk) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Transaksi dengan nomor faktur ' . $no_faktur . ' tidak ditemukan');
        }

        $data = [
            'judul' => 'Struk Pembayaran',
            'struk' => $dataStruk,
            'web' => [
                'nama_toko' => $dataStruk['nama_toko'],
                'slogan' => $dataStruk['slogan'],
                'alamat' => $dataStruk['alamat'],
                'no_telpon' => $dataStruk['no_telpon']
            ]
        ];
        return view('v_print_struk', $data);
    }

    public function createMidtransTransaction()
    {
        // ---------- Ambil data dari AJAX ----------
        $no_faktur     = $this->request->getPost('no_faktur');
        $grand_total   = (int) ($this->request->getPost('grand_total') ?? 0);
        $diskon        = (int) ($this->request->getPost('diskon') ?? 0);
        $amount_to_pay = (int) ($this->request->getPost('amount_to_pay') ?? 0);

        log_message('debug', "createMidtransTransaction => no_faktur={$no_faktur}, grand_total={$grand_total}, diskon={$diskon}, amount_to_pay={$amount_to_pay}");

        // ---------- Validasi ----------
        if (!$no_faktur || $amount_to_pay <= 0) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Data transaksi tidak valid',
            ]);
        }

        $gross_amount = $amount_to_pay;   // sudah dipotong diskon!

        // ---------- Data customer ----------
        $user = session()->get();
        $customer_details = [
            'first_name' => $user['nama_user'] ?? 'Pelanggan',
            'email'      => $user['email'] ?? 'pelanggan@example.com',
            'phone'      => $user['phone'] ?? '081234567890',
        ];

        // ---------- Item details ----------
        $cart          = \Config\Services::cart();
        $produk        = $cart->contents();
        $item_details  = [];
        $subtotal_item = 0;

        foreach ($produk as $item) {
            $priceInt  = (int) $item['price'];
            $qtyInt    = (int) $item['qty'];
            $item_details[] = [
                'id'       => $item['id'],
                'price'    => $priceInt,
                'quantity' => $qtyInt,
                'name'     => $item['name'],
            ];
            $subtotal_item += $priceInt * $qtyInt;
        }

        // ---------- Tambahkan baris Diskon (jika ada) ----------
        if ($diskon > 0) {
            $item_details[] = [
                'id'       => 'DISKON',
                'price'    => -$diskon, // harga minus!
                'quantity' => 1,
                'name'     => 'Diskon',
            ];
            $subtotal_item -= $diskon;
        }

        // ---------- Sinkronisasi subtotal & gross_amount ----------
        if ($subtotal_item !== $gross_amount) {
            // Kesalahan penjumlahan; log & kembalikan error supaya tidak ditolak Midtrans
            log_message('error', "Subtotal item_details ({$subtotal_item}) tidak sama dengan gross_amount ({$gross_amount})");
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Subtotal item tidak sesuai. Coba ulangi.',
            ]);
        }

        // ====   Jika TIDAK perlu item_details, cukup comment 3 baris di bawah   ====
        // ====   $item_details = []; dan hapus key 'item_details' di array $transaction_data  ====
        // ===========================================================================
        
        // ---------- Susun data transaksi ----------
        $transaction_details = [
            'order_id'     => $no_faktur,
            'gross_amount' => $gross_amount,
        ];

        $transaction_data = [
            'transaction_details' => $transaction_details,
            'item_details'        => $item_details,
            'customer_details'    => $customer_details,
            'callbacks' => [
                'finish' => base_url('penjualan/postSimpanTransaksi'),
            ],
        ];

        // ---------- Ambil Snap Token ----------
        try {
            $snapToken = \Midtrans\Snap::getSnapToken($transaction_data);

            return $this->response->setJSON([
                'status'    => 'success',
                'snapToken' => $snapToken,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Gagal membuat Snap Token: ' . $e->getMessage());
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal memproses pembayaran: ' . $e->getMessage(),
            ]);
        }
    }

    public function handleMidtransNotification()
    {
        try {
            $notif = new Notification();
            $transaction_status = $notif->transaction_status;
            $order_id = $notif->order_id;
            $gross_amount = $notif->gross_amount;
            $payment_type = $notif->payment_type;
            $transaction_id = $notif->transaction_id;

            $transaksi = $this->ModelPenjualan->getTransaksiByNoFaktur($order_id);

            if (!$transaksi) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Transaksi tidak ditemukan'
                ]);
            }

            if (in_array($transaction_status, ['capture', 'settlement'])) {
                $data = [
                    'payment_method' => $payment_type,
                    'payment_status' => 'paid',
                    'midtrans_transaction_id' => $transaction_id,
                ];
                $this->ModelPenjualan->updateTransaksi($order_id, $data);
                $cart = \Config\Services::cart();
                $cart->destroy();
                session()->remove('diskon');
            } elseif ($transaction_status == 'pending') {
                $data = [
                    'payment_method' => $payment_type,
                    'payment_status' => 'pending',
                    'midtrans_transaction_id' => $transaction_id,
                ];
                $this->ModelPenjualan->updateTransaksi($order_id, $data);
            } elseif (in_array($transaction_status, ['deny', 'expire', 'cancel'])) {
                $data = [
                    'payment_method' => $payment_type,
                    'payment_status' => 'failed',
                    'midtrans_transaction_id' => $transaction_id,
                ];
                $this->ModelPenjualan->updateTransaksi($order_id, $data);
            }

            return $this->response->setJSON(['status' => 'success']);
        } catch (\Exception $e) {
            log_message('error', 'Gagal menangani notifikasi Midtrans: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal memproses notifikasi: ' . $e->getMessage()
            ]);
        }
    }
}