-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 04, 2025 at 02:33 PM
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
  `no_faktur` varchar(15) NOT NULL,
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
(65, '202506290001', '2025-06-29', '13:41:51', 60000, 2500, 57500, 57500, 0, 1, 'cash', 'paid', NULL),
(66, '202506290002', '2025-06-29', '13:43:10', 25000, 0, 25000, 25000, 0, 2, 'cash', 'paid', NULL),
(67, '202506290003', '2025-06-29', '13:43:57', 25500, 2250, 23250, 25000, 1750, 2, 'cash', 'paid', NULL),
(68, '202506290004', '2025-06-29', '13:44:26', 350000, 25000, 325000, 350000, 25000, 2, 'cash', 'paid', NULL),
(69, '202506290005', '2025-06-29', '13:45:07', 350000, 0, 350000, 350000, 0, 2, 'cash', 'paid', NULL),
(70, '202506290006', '2025-06-29', '13:45:33', 127500, 7500, 120000, 200000, 80000, 2, 'cash', 'paid', NULL),
(71, '202506290007', '2025-06-29', '13:46:26', 595000, 35000, 560000, 560000, 0, 2, 'midtrans', 'pending', NULL),
(72, '202506300001', '2025-06-30', '21:16:24', 20000, 0, 20000, 20000, 0, 1, 'cash', 'paid', NULL),
(73, '202506300002', '2025-06-30', '21:17:40', 20000, 0, 20000, 20000, 0, 1, 'cash', 'paid', NULL),
(74, '202506300003', '2025-06-30', '21:19:32', 60000, 5000, 55000, 55000, 0, 1, 'midtrans', 'pending', NULL),
(75, '202507020001', '2025-07-02', '12:40:10', 528500, 8500, 520000, 520000, 0, 2, 'midtrans', 'pending', NULL),
(76, '202507020002', '2025-07-02', '20:35:09', 250000, 5500, 244500, 244500, 0, 1, 'midtrans', 'pending', NULL),
(77, '202507020003', '2025-07-02', '21:06:04', 175000, 0, 175000, 175000, 0, 1, 'cash', 'paid', NULL),
(78, '202507050001', '2025-07-05', '07:52:13', 200000, 2500, 197500, 197500, 0, 1, 'midtrans', 'pending', NULL),
(79, '202507050002', '2025-07-05', '08:10:59', 25000, 0, 25000, 25000, 0, 1, 'cash', 'paid', NULL),
(80, '202507050003', '2025-07-05', '08:11:51', 25500, 0, 25500, 25500, 0, 1, 'midtrans', 'pending', NULL),
(81, '202507230001', '2025-07-23', '10:02:48', 250000, 25000, 225000, 225000, 0, 1, 'midtrans', 'pending', NULL),
(82, '202509170001', '2025-09-17', '08:25:57', 120000, 2000, 118000, 200000, 82000, 1, 'cash', 'paid', NULL),
(87, '202510010001', '2025-10-01', '22:43:50', 25000, 0, 25000, 25000, 0, 1, 'midtrans', 'pending', NULL),
(88, '202510040001', '2025-10-04', '22:56:12', 200000, 0, 200000, 200000, 0, 2, 'midtrans', 'pending', NULL),
(89, '202510040002', '2025-10-04', '23:18:08', 2475000, 0, 2475000, 2500000, 25000, 1, 'cash', 'paid', NULL),
(90, '202510180001', '2025-10-18', '22:37:58', 100000, 0, 100000, 100000, 0, 1, 'cash', 'paid', NULL),
(91, '202510280001', '2025-10-28', '11:23:38', 80000, 2500, 77500, 77500, 0, 2, 'midtrans', 'pending', NULL),
(92, '202510280002', '2025-10-28', '13:20:24', 60000, 0, 60000, 60000, 0, 2, 'midtrans', 'pending', NULL),
(93, '202510280003', '2025-10-28', '13:23:15', 25000, 0, 25000, 25000, 0, 2, 'midtrans', 'pending', NULL),
(94, '202510280004', '2025-10-28', '13:29:47', 50000, 2500, 47500, 47500, 0, 2, 'midtrans', 'pending', NULL),
(95, '202510280005', '2025-10-28', '13:59:44', 75000, 0, 75000, 75000, 0, 2, 'cash', 'paid', NULL),
(96, '202510290001', '2025-10-29', '10:22:43', 40000, 0, 40000, 40000, 0, 1, 'cash', 'paid', NULL),
(97, '202511020001', '2025-11-02', '10:32:53', 40000, 0, 40000, 40000, 0, 1, 'cash', 'paid', NULL);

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
(3, 'Bumbu Makanan'),
(4, 'Bumbu Dapur');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_produk`
--

CREATE TABLE `tbl_produk` (
  `id_produk` int(11) NOT NULL,
  `kode_produk` varchar(25) NOT NULL,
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
(1, '111', 'Bubuk Merica', 4, 1, 15000, 25000, 0),
(2, '222', 'Bubuk Barbeque', 3, 1, 10000, 20000, 14),
(5, '114', 'Bubuk Lada', 4, 1, 15000, 25500, 40);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rinci_jual`
--

CREATE TABLE `tbl_rinci_jual` (
  `id_rinci` int(11) NOT NULL,
  `no_faktur` varchar(15) NOT NULL,
  `kode_produk` varchar(25) NOT NULL,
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
(105, '202507020001', '113', 20000, 35000, 10, 350000, 150000),
(106, '202507020001', '114', 15000, 25500, 7, 178500, 73500),
(107, '202507020002', '111', 15000, 25000, 10, 250000, 100000),
(108, '202507020003', '113', 20000, 35000, 5, 175000, 75000),
(109, '202507050001', '111', 15000, 25000, 8, 200000, 80000),
(110, '202507050002', '111', 15000, 25000, 1, 25000, 10000),
(111, '202507050003', '114', 15000, 25500, 1, 25500, 10500),
(112, '202507230001', '111', 15000, 25000, 10, 250000, 100000),
(113, '202509170001', '222', 10000, 20000, 6, 120000, 60000),
(118, '202510010001', '111', 15000, 25000, 1, 25000, 10000),
(119, '202510040001', '222', 10000, 20000, 10, 200000, 100000),
(120, '202510040002', '111', 15000, 25000, 99, 2475000, 990000),
(121, '202510180001', '222', 10000, 20000, 5, 100000, 50000),
(122, '202510280001', '222', 10000, 20000, 4, 80000, 40000),
(123, '202510280002', '222', 10000, 20000, 3, 60000, 30000),
(124, '202510280003', '111', 15000, 25000, 1, 25000, 10000),
(125, '202510280004', '111', 15000, 25000, 2, 50000, 20000),
(126, '202510280005', '111', 15000, 25000, 3, 75000, 30000),
(127, '202510290001', '222', 10000, 20000, 2, 40000, 20000),
(128, '202511020001', '222', 10000, 20000, 2, 40000, 20000);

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
(3, 'Lusin'),
(7, 'Bungkus');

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
(2, 'Josh', 'user@gmail.com', '95c946bf622ef93b0a211cd0fd028dfdfcf7e39e', 2),
(3, 'Elis', 'elis@gmail.com', 'd9363aaeda17b1a2034329749636309f171d0259', 1),
(6, 'Teo', 'teo@gmail.com', '40ac85433376c301ec79fef93745f521b08f0c01', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_jual`
--
ALTER TABLE `tbl_jual`
  ADD PRIMARY KEY (`id_jual`),
  ADD UNIQUE KEY `uk_no_faktur` (`no_faktur`),
  ADD KEY `fk_jual_user` (`id_user`);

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
  ADD UNIQUE KEY `uk_produk_kode` (`kode_produk`),
  ADD UNIQUE KEY `uk_kode_produk` (`kode_produk`),
  ADD KEY `fk_produk_kategori` (`id_kategori`),
  ADD KEY `fk_produk_satuan` (`id_satuan`);

--
-- Indexes for table `tbl_rinci_jual`
--
ALTER TABLE `tbl_rinci_jual`
  ADD PRIMARY KEY (`id_rinci`),
  ADD KEY `idx_rinci_faktur` (`no_faktur`),
  ADD KEY `idx_rinci_produk` (`kode_produk`);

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
  MODIFY `id_jual` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT for table `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  MODIFY `id_kategori` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_produk`
--
ALTER TABLE `tbl_produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_rinci_jual`
--
ALTER TABLE `tbl_rinci_jual`
  MODIFY `id_rinci` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- AUTO_INCREMENT for table `tbl_satuan`
--
ALTER TABLE `tbl_satuan`
  MODIFY `id_satuan` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_jual`
--
ALTER TABLE `tbl_jual`
  ADD CONSTRAINT `fk_jual_user` FOREIGN KEY (`id_user`) REFERENCES `tbl_user` (`id_user`),
  ADD CONSTRAINT `tbl_jual_ibfk_1` FOREIGN KEY (`no_faktur`) REFERENCES `tbl_rinci_jual` (`no_faktur`);

--
-- Constraints for table `tbl_produk`
--
ALTER TABLE `tbl_produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `tbl_kategori` (`id_kategori`),
  ADD CONSTRAINT `fk_produk_satuan` FOREIGN KEY (`id_satuan`) REFERENCES `tbl_satuan` (`id_satuan`),
  ADD CONSTRAINT `tbl_produk_ibfk_1` FOREIGN KEY (`kode_produk`) REFERENCES `tbl_rinci_jual` (`kode_produk`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
