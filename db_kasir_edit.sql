-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 04, 2025 at 04:55 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kasir`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jual`
--

CREATE TABLE `tbl_jual` (
  `id_jual` int(11) NOT NULL,
  `no_faktur` varchar(15) DEFAULT NULL,
  `tgl_jual` date DEFAULT NULL,
  `jam` time DEFAULT NULL,
  `grand_total` int(11) DEFAULT NULL,
  `diskon` int(11) DEFAULT 0,
  `total_setelah_diskon` int(11) DEFAULT 0,
  `dibayar` int(11) DEFAULT NULL,
  `kembalian` int(11) DEFAULT NULL,
  `id_user` int(2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT NULL,
  `midtrans_transaction_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_jual`
--

INSERT INTO `tbl_jual` (`id_jual`, `no_faktur`, `tgl_jual`, `jam`, `grand_total`, `diskon`, `total_setelah_diskon`, `dibayar`, `kembalian`, `id_user`, `payment_method`, `payment_status`, `midtrans_transaction_id`) VALUES
(65, '202506290001', '2025-06-29', '13:41:51', 60000, 2500, 57500, 57500, 0, 1, 'cash', NULL, NULL),
(66, '202506290002', '2025-06-29', '13:43:10', 25000, 0, 25000, 25000, 0, 2, 'cash', NULL, NULL),
(67, '202506290003', '2025-06-29', '13:43:57', 25500, 2250, 23250, 25000, 1750, 2, 'cash', NULL, NULL),
(68, '202506290004', '2025-06-29', '13:44:26', 350000, 25000, 325000, 350000, 25000, 2, 'cash', NULL, NULL),
(69, '202506290005', '2025-06-29', '13:45:07', 350000, 0, 350000, 350000, 0, 2, 'cash', NULL, NULL),
(70, '202506290006', '2025-06-29', '13:45:33', 127500, 7500, 120000, 200000, 80000, 2, 'cash', NULL, NULL),
(71, '202506290007', '2025-06-29', '13:46:26', 595000, 35000, 560000, 560000, 0, 2, 'midtrans', NULL, NULL),
(72, '202506300001', '2025-06-30', '21:16:24', 20000, 0, 20000, 20000, 0, 1, 'cash', NULL, NULL),
(73, '202506300002', '2025-06-30', '21:17:40', 20000, 0, 20000, 20000, 0, 1, 'cash', NULL, NULL),
(74, '202506300003', '2025-06-30', '21:19:32', 60000, 5000, 55000, 55000, 0, 1, 'midtrans', NULL, NULL),
(76, '202507050001', '2025-07-05', '07:57:05', 255000, 5500, 249500, 250000, 500, 1, 'cash', NULL, NULL),
(77, '202507050002', '2025-07-05', '07:58:36', 153000, 5000, 148000, 148000, 0, 1, 'midtrans', NULL, NULL),
(78, '202511040001', '2025-11-04', '21:32:12', 105000, 0, 105000, 110000, 5000, 1, 'cash', NULL, NULL),
(79, '202511040002', '2025-11-04', '21:32:46', 52000, 0, 52000, 52000, 0, 1, 'cash', NULL, NULL),
(80, '202511040003', '2025-11-04', '21:33:39', 24000, 0, 24000, 24000, 0, 1, 'midtrans', NULL, NULL),
(81, '202511040004', '2025-11-04', '21:45:19', 26000, 0, 26000, 30000, 4000, 1, 'cash', 'paid', NULL),
(82, '202511040005', '2025-11-04', '22:10:54', 16000, 0, 16000, 20000, 4000, 2, 'cash', 'paid', NULL),
(83, '202511040006', '2025-11-04', '22:49:08', 480000, 0, 480000, 500000, 20000, 1, 'cash', 'paid', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kategori`
--

CREATE TABLE `tbl_kategori` (
  `id_kategori` int(2) NOT NULL,
  `nama_kategori` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_kategori`
--

INSERT INTO `tbl_kategori` (`id_kategori`, `nama_kategori`) VALUES
(2, 'Makanan'),
(3, 'Bumbu Tabur'),
(4, 'Bumbu Rempah');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_produk`
--

CREATE TABLE `tbl_produk` (
  `id_produk` int(11) NOT NULL,
  `kode_produk` varchar(25) DEFAULT NULL,
  `nama_produk` varchar(150) DEFAULT NULL,
  `id_kategori` int(2) DEFAULT NULL,
  `id_satuan` int(2) DEFAULT NULL,
  `harga_beli` int(11) DEFAULT NULL,
  `harga_jual` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_produk`
--

INSERT INTO `tbl_produk` (`id_produk`, `kode_produk`, `nama_produk`, `id_kategori`, `id_satuan`, `harga_beli`, `harga_jual`, `stok`) VALUES
(1, '111', 'Rasa Cabe Bubuk Pedas', 3, 6, 22000, 26000, 26),
(2, '222', 'Kunyit Bubuk', 4, 6, 20000, 24000, 33),
(5, '114', 'Lada Hitam Bubuk', 4, 6, 20000, 25000, 38),
(7, '115', 'Rosemary Bubuk', 4, 6, 40000, 43000, 25),
(8, '110', 'Basil Bubuk', 4, 6, 30000, 35000, 17),
(9, '112', 'Biji Selasih', 2, 6, 26000, 30000, 20),
(10, '113', 'Bay Leaves Bubuk', 4, 6, 40000, 42000, 20),
(11, '116', 'Wijen Putih', 2, 6, 26000, 30000, 23),
(12, '117', 'Kacang Mede Pecah', 2, 6, 36000, 40000, 10),
(13, '118', 'Paprika Bubuk', 4, 5, 70000, 74000, 21),
(14, '119', 'Rasa Balado Bubuk', 3, 6, 20000, 24000, 21),
(15, '220', 'Pala Bubuk', 4, 6, 35000, 37800, 18),
(16, '221', 'Ngo Hiong Bubuk', 4, 6, 27000, 30000, 20),
(17, '223', 'Kunir Bubuk', 4, 6, 24000, 27000, 20),
(18, '224', 'Rasa Jagung Bakar Bubuk', 3, 6, 23000, 25000, 24),
(19, '225', 'Rasa Barbekiu Bubuk', 3, 6, 27000, 30000, 20),
(20, '226', 'Oregane Bubuk', 4, 6, 30000, 33000, 10),
(21, '227', 'Rasa Pedas Manis Bubuk', 3, 6, 25000, 28000, 35),
(22, '228', 'Rasa Keju Bubuk', 3, 6, 22000, 25000, 40),
(23, '229', 'Parsley ', 4, 6, 50000, 53000, 11),
(24, '230', 'Abon Sapi', 2, 1, 16000, 18000, 20),
(25, '231', 'Abon Ayamn', 2, 1, 14000, 16000, 21);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rinci_jual`
--

CREATE TABLE `tbl_rinci_jual` (
  `id_rinci` int(11) NOT NULL,
  `no_faktur` varchar(15) DEFAULT NULL,
  `kode_produk` varchar(25) DEFAULT NULL,
  `modal` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `total_harga` int(11) DEFAULT NULL,
  `untung` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rinci_jual`
--

INSERT INTO `tbl_rinci_jual` (`id_rinci`, `no_faktur`, `kode_produk`, `modal`, `harga`, `qty`, `total_harga`, `untung`) VALUES
(57, '202506050002', '113', 20000, 35000, 14, 490000, 210000),
(58, '202506050003', '111', 15000, 25000, 2, 50000, 20000),
(59, '202506050004', '222', 10000, 20000, 9, 180000, 90000),
(60, '202506050005', '111', 15000, 25000, 1, 25000, 10000),
(61, '202506050005', '222', 10000, 20000, 2, 40000, 20000),
(62, '202506050006', '222', 10000, 20000, 1, 20000, 10000),
(63, '202506050006', '113', 20000, 35000, 2, 70000, 30000),
(64, '202506050007', '111', 15000, 25000, 3, 75000, 30000),
(65, '202506050007', '113', 20000, 35000, 3, 105000, 45000),
(66, '202506140001', '113', 20000, 35000, 10, 350000, 150000),
(67, '202506200001', '111', 15000, 25000, 2, 50000, 20000),
(68, '202506220001', '111', 15000, 25000, 5, 125000, 50000),
(69, '202506220002', '222', 10000, 20000, 7, 140000, 70000),
(70, '202506230001', '111', 15000, 25000, 1, 25000, 10000),
(71, '202506230001', '222', 10000, 20000, 10, 200000, 100000),
(72, '202506230002', '222', 10000, 20000, 10, 200000, 100000),
(73, '202506230003', '222', 10000, 20000, 10, 200000, 100000),
(74, '202506230003', '114', 15000, 25500, 1, 25500, 10500),
(75, '202506230004', '113', 20000, 35000, 10, 350000, 150000),
(76, '202506230004', '114', 15000, 25500, 10, 255000, 105000),
(77, '202506230005', '222', 10000, 20000, 5, 100000, 50000),
(78, '202506240001', '222', 10000, 20000, 1, 20000, 10000),
(79, '202506240001', '114', 15000, 25500, 11, 280500, 115500),
(80, '202506240002', '114', 15000, 25500, 10, 255000, 105000),
(81, '202506240003', '113', 20000, 35000, 10, 350000, 150000),
(82, '202506240004', '113', 20000, 35000, 10, 350000, 150000),
(83, '202506270001', '113', 20000, 35000, 10, 350000, 150000),
(84, '202506270002', '113', 20000, 35000, 10, 350000, 150000),
(85, '202506270003', '111', 15000, 25000, 10, 250000, 100000),
(86, '202506270004', '111', 15000, 25000, 6, 150000, 60000),
(93, '202506290001', '111', 15000, 25000, 1, 25000, 10000),
(94, '202506290001', '113', 20000, 35000, 1, 35000, 15000),
(95, '202506290002', '111', 15000, 25000, 1, 25000, 10000),
(96, '202506290003', '114', 15000, 25500, 1, 25500, 10500),
(97, '202506290004', '113', 20000, 35000, 10, 350000, 150000),
(98, '202506290005', '113', 20000, 35000, 10, 350000, 150000),
(99, '202506290006', '114', 15000, 25500, 5, 127500, 52500),
(100, '202506290007', '113', 20000, 35000, 17, 595000, 255000),
(101, '202506300001', '222', 10000, 20000, 1, 20000, 10000),
(102, '202506300002', '222', 10000, 20000, 1, 20000, 10000),
(103, '202506300003', '111', 15000, 25000, 1, 25000, 10000),
(104, '202506300003', '113', 20000, 35000, 1, 35000, 15000),
(106, '202507020001', '114', 15000, 25500, 7, 178500, 73500),
(107, '202507050001', '114', 15000, 25500, 10, 255000, 105000),
(108, '202507050002', '114', 15000, 25500, 6, 153000, 63000),
(109, '202511040001', '110', 30000, 35000, 3, 105000, 15000),
(110, '202511040002', '111', 22000, 26000, 2, 52000, 8000),
(111, '202511040003', '222', 20000, 24000, 1, 24000, 4000),
(112, '202511040004', '114', 20000, 25000, 2, 50000, 10000),
(113, '202511040004', '111', 22000, 26000, 1, 26000, 4000),
(114, '202511040004', '222', 20000, 24000, 1, 24000, 4000),
(115, '202511040004', '111', 22000, 26000, 1, 26000, 4000),
(116, '202511040005', '231', 14000, 16000, 1, 16000, 2000),
(117, '202511040006', '222', 20000, 24000, 20, 480000, 80000);

--
-- Triggers `tbl_rinci_jual`
--
DELIMITER $$
CREATE TRIGGER `t_rinci_jual` AFTER INSERT ON `tbl_rinci_jual` FOR EACH ROW BEGIN
	UPDATE tbl_produk SET stok = stok - NEW.qty
    WHERE kode_produk = NEW.kode_produk;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_satuan`
--

CREATE TABLE `tbl_satuan` (
  `id_satuan` int(2) NOT NULL,
  `nama_satuan` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_satuan`
--

INSERT INTO `tbl_satuan` (`id_satuan`, `nama_satuan`) VALUES
(1, 'PCS'),
(2, 'BOX'),
(5, '1 KG'),
(6, '100 Gram');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_setting`
--

CREATE TABLE `tbl_setting` (
  `id` int(1) NOT NULL,
  `nama_toko` varchar(25) DEFAULT NULL,
  `slogan` varchar(50) DEFAULT NULL,
  `alamat` varchar(200) DEFAULT NULL,
  `no_telpon` varchar(18) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_setting`
--

INSERT INTO `tbl_setting` (`id`, `nama_toko`, `slogan`, `alamat`, `no_telpon`, `deskripsi`) VALUES
(1, 'Yutakachi Berkah', 'Toko Serba Bubuk dapur', 'Jl. Selokan Mataram km.5 ruko no.3 ', '081326587', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int(2) NOT NULL,
  `nama_user` varchar(25) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(200) NOT NULL,
  `level` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `nama_user`, `email`, `password`, `level`) VALUES
(1, 'Admin', 'admin@gmail.com', 'd033e22ae348aeb5660fc2140aec35850c4da997', 1),
(2, 'Josh', 'user@gmail.com', 'e45ed40f34005e1636649ab18bbd16ada02cb251', 2),
(3, 'Elis', 'elis@gmail.com', 'd9363aaeda17b1a2034329749636309f171d0259', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_jual`
--
ALTER TABLE `tbl_jual`
  ADD PRIMARY KEY (`id_jual`);

--
-- Indexes for table `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `tbl_produk`
--
ALTER TABLE `tbl_produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `fk_produk_kategori` (`id_kategori`);

--
-- Indexes for table `tbl_rinci_jual`
--
ALTER TABLE `tbl_rinci_jual`
  ADD PRIMARY KEY (`id_rinci`);

--
-- Indexes for table `tbl_satuan`
--
ALTER TABLE `tbl_satuan`
  ADD PRIMARY KEY (`id_satuan`);

--
-- Indexes for table `tbl_setting`
--
ALTER TABLE `tbl_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_jual`
--
ALTER TABLE `tbl_jual`
  MODIFY `id_jual` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  MODIFY `id_kategori` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_produk`
--
ALTER TABLE `tbl_produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_rinci_jual`
--
ALTER TABLE `tbl_rinci_jual`
  MODIFY `id_rinci` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT for table `tbl_satuan`
--
ALTER TABLE `tbl_satuan`
  MODIFY `id_satuan` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_produk`
--
ALTER TABLE `tbl_produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `tbl_kategori` (`id_kategori`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
