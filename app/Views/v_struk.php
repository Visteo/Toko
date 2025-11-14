<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembelian</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.2;
            background-color: #f5f5f5;
            padding: 10px;
        }

        .struk-container {
            width: 302px; /* Lebar standar untuk thermal printer 80mm */
            background-color: white;
            margin: 0 auto;
            padding: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }

        .store-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .store-info {
            font-size: 10px;
            margin-bottom: 1px;
        }

        .transaction-info {
            margin-bottom: 8px;
            font-size: 10px;
        }

        .table-struk {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 8px;
        }

        .table-struk th, .table-struk td {
            border: 1px solid #000;
            padding: 3px;
            text-align: center;
        }

        .table-struk th {
            background-color: #e9ecef;
            font-weight: bold;
        }

        .table-struk td.text-left {
            text-align: left;
        }

        .table-struk td.text-right {
            text-align: right;
            padding-right: 5px;
        }

        .table-struk tfoot tr {
            background-color: #6c757d;
            color: white;
            font-weight: bold;
        }

        .error-message {
            color: red;
            text-align: center;
            font-size: 12px;
            margin: 10px 0;
        }

        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 10px;
            border-top: 1px dashed #000;
            padding-top: 8px;
        }

        .cut-line {
            text-align: center;
            margin: 10px 0;
            font-size: 10px;
        }

        @media print {
            body {
                background-color: white;
                padding: 0;
            }
            
            .struk-container {
                box-shadow: none;
                width: 100%;
                max-width: 302px;
            }
            
            .no-print {
                display: none !important;
            }
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            z-index: 1000;
        }

        .print-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="printStruk()">🖨️ Cetak Struk</button>
    
    <div class="struk-container">
        <?php if (empty($transaksi) || empty($detail_transaksi)): ?>
            <div class="error-message">
                Error: Data transaksi tidak ditemukan. Silakan cek nomor faktur.
            </div>
        <?php else: ?>
            <!-- Header Toko -->
            <div class="header">
                <div class="store-name">TOKO SERBAGUNA</div>
                <div class="store-info">Jl. Contoh No. 123, Yogyakarta</div>
                <div class="store-info">Telp: (0274) 123456</div>
            </div>

            <!-- Info Transaksi -->
            <div class="transaction-info">
                <strong>Struk Pembelian</strong><br>
                <strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($transaksi['tgl_jual'])) ?><br>
                <strong>No. Faktur:</strong> <?= esc($transaksi['no_faktur']) ?><br>
                <strong>Jam:</strong> <?= esc($transaksi['jam']) ?><br>
                <strong>Kasir:</strong> <?= esc($transaksi['nama_user'] ?? '-') ?>
            </div>

            <!-- Tabel Struk -->
            <table class="table-struk">
                <thead>
                    <tr>
                        <th style="width: 5%;">NO</th>
                        <th style="width: 15%;">Barcode/Kode</th>
                        <th style="width: 20%;">Nama Produk</th>
                        <th style="width: 15%;">Harga Beli</th>
                        <th style="width: 15%;">Harga Jual</th>
                        <th style="width: 5%;">QTY</th>
                        <th style="width: 15%;">Total Harga</th>
                        <th style="width: 15%;">Total Untung</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $grandtotal = 0;
                    $granduntung = 0;
                    foreach ($detail_transaksi as $item) { 
                        $grandtotal += $item['total_harga'];
                        $granduntung += $item['untung'];
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['kode_produk']) ?></td>
                            <td class="text-left"><?= esc($item['nama_produk']) ?></td>
                            <td class="text-right">Rp <?= number_format($item['modal'], 0, ',', '.') ?></td>
                            <td class="text-right">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                            <td><?= esc($item['qty']) ?></td>
                            <td class="text-right">Rp <?= number_format($item['total_harga'], 0, ',', '.') ?></td>
                            <td class="text-right">Rp <?= number_format($item['untung'], 0, ',', '.') ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6">Grand Total</td>
                        <td class="text-right">Rp <?= number_format($grandtotal, 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($granduntung, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>

            <!-- Payment Info -->
            <div class="transaction-info">
                <strong>Tunai:</strong> Rp <?= number_format($transaksi['dibayar'], 0, ',', '.') ?><br>
                <strong>Kembalian:</strong> Rp <?= number_format($transaksi['kembalian'], 0, ',', '.') ?>
            </div>

            <!-- Footer -->
            <div class="footer">
                <div>*** TERIMA KASIH ***</div>
                <div>Barang yang sudah dibeli</div>
                <div>tidak dapat dikembalikan</div>
                <div style="margin-top: 5px;">www.tokoserbaguna.com</div>
            </div>

            <div class="cut-line">
                - - - - - - - - - - - - - - - - - - - -
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Fungsi untuk mencetak struk
        function printStruk() {
            window.print();
        }

        // Auto print ketika halaman dimuat
        window.onload = function() {
            // Delay 1000ms untuk memastikan halaman selesai dimuat
            setTimeout(function() {
                printStruk();
            }, 1000);
        }

        // Tangani setelah pencetakan selesai atau dibatalkan
        window.onafterprint = function() {
            // Tidak langsung menutup tab, beri waktu untuk memastikan cetak selesai
            setTimeout(function() {
                window.close();
            }, 500);
        }

        // Deteksi jika print dialog dibatalkan
        window.matchMedia('print').addListener(function(mql) {
            if (!mql.matches) {
                console.log('Print dialog ditutup');
            }
        });
    </script>
</body>
</html>