<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 10px; /* Mengurangi margin agar lebih memanfaatkan ruang */
        }
        .container {
            width: 100%; /* Menggunakan lebar penuh */
            padding: 0 20px; /* Menambahkan padding untuk ruang di sisi */
            box-sizing: border-box; /* Memastikan padding tidak menambah lebar total */
        }
        h1 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 10px;
        }
        .subtitle {
            text-align: center;
            font-size: 16px;
            color: #666;
            margin-bottom: 10px;
        }
        .company-info {
            text-align: center;
            margin-bottom: 20px;
        }
        .company-info strong {
            display: block;
            font-size: 14px;
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .btn-print {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-print:hover {
            background-color: #218838;
        }
        @media print {
            body {
                margin: 0; /* Menghapus margin saat cetak */
            }
            .container {
                padding: 0; /* Menghapus padding saat cetak */
            }
            .btn-print {
                display: none;
            }
            table {
                font-size: 12px; /* Mengurangi ukuran font untuk cetak agar lebih rapi */
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?= $judul ?></h1>
        <div class="subtitle">Dicetak pada: <?= date('d-m-Y') ?></div>
        <div class="company-info">
            <strong class="text-primary"><?= $web['slogan']?></strong>
            <strong><?= $web['alamat']?></strong>
            <strong><?= $web['no_telpon']?></strong>
        </div>
        
        <div class="row">
            <?php if ($page) {
                echo view($page);
            } ?>
        </div>

        <button class="btn-print" onclick="window.print()">Cetak Laporan</button>
    </div>

    <script>
        // Otomatis membuka dialog print saat halaman dibuka (opsional)
        window.onload = function() {
            // window.print(); // Uncomment ini jika ingin print otomatis
        };
    </script>
</body>
</html>