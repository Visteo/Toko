<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 80mm;
            margin: 0;
            padding: 5mm;
            font-size: 12px;
            line-height: 1.2;
        }
        .container {
            width: 100%;
            text-align: center;
        }
        .header {
            margin-bottom: 10px;
        }
        .header h1 {
            font-size: 14px;
            margin: 0;
            font-weight: bold;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        th, td {
            padding: 2px;
            text-align: left;
        }
        th {
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .total-section {
            margin-top: 5px;
            font-size: 10px;
        }
        .total-section p {
            margin: 2px 0;
        }
        .footer {
            margin-top: 10px;
            font-size: 10px;
            text-align: center;
        }
        .btn-print {
            display: block;
            margin: 10px auto;
            padding: 5px 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }
        @media print {
            .btn-print {
                display: none;
            }
            body {
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><?= esc($web['nama_toko']) ?></h1>
            <p><?= esc($web['slogan']) ?></p>
            <p><?= esc($web['alamat']) ?></p>
            <p>Telp: <?= esc($web['no_telpon']) ?></p>
        </div>
        <div class="divider"></div>
        <p>No Faktur: <?= esc($struk['no_faktur']) ?></p>
        <p>Tanggal: <?= date('d-m-Y', strtotime($struk['tgl_jual'])) ?> <?= $struk['jam'] ?></p>
        <p>Kasir: <?= esc($struk['nama_user'] ?? '-') ?></p>
        <div class="divider"></div>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($struk['detail'] as $item): ?>
                    <tr>
                        <td><?= esc($item['nama_produk']) ?></td>
                        <td class="text-right"><?= $item['qty'] ?></td>
                        <td class="text-right">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($item['total_harga'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="divider"></div>
        <div class="total-section">
            <p class="text-right">Total: Rp <?= number_format($struk['grand_total'], 0, ',', '.') ?></p>
            <?php if ($struk['diskon'] > 0): ?>
                <p class="text-right">Diskon: Rp <?= number_format($struk['diskon'], 0, ',', '.') ?></p>
                <p class="text-right">Total Setelah Diskon: Rp <?= number_format($struk['total_setelah_diskon'], 0, ',', '.') ?></p>
            <?php endif; ?>
            <p class="text-right">Dibayar: Rp <?= number_format($struk['dibayar'], 0, ',', '.') ?></p>
            <p class="text-right">Kembalian: Rp <?= number_format($struk['kembalian'], 0, ',', '.') ?></p>
        </div>
        <div class="divider"></div>
        <div class="footer">
            <p>Terima Kasih atas Pembelian Anda!</p>
            <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
        </div>
        <button class="btn-print" onclick="window.print()">Cetak Struk</button>
    </div>
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>