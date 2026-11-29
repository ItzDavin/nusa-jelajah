-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 29, 2026 at 09:49 AM
-- Server version: 8.4.3
-- PHP Version: 8.5.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_nusajelajah`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_booking`
--

CREATE TABLE `tb_booking` (
  `id_booking` int NOT NULL,
  `id_user` int NOT NULL,
  `id_paket` int DEFAULT NULL,
  `id_destinasi` int DEFAULT NULL,
  `tgl_berangkat` date NOT NULL,
  `jumlah_orang` int NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_destinasi`
--

CREATE TABLE `tb_destinasi` (
  `id_destinasi` int NOT NULL,
  `id_kategori` int NOT NULL,
  `nama_destinasi` varchar(100) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `deskripsi` text,
  `harga` decimal(12,2) NOT NULL,
  `rating` decimal(2,1) DEFAULT '4.5',
  `gambar` varchar(255) DEFAULT NULL,
  `is_populer` tinyint(1) DEFAULT '0',
  `is_rekomendasi` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_destinasi`
--

INSERT INTO `tb_destinasi` (`id_destinasi`, `id_kategori`, `nama_destinasi`, `lokasi`, `deskripsi`, `harga`, `rating`, `gambar`, `is_populer`, `is_rekomendasi`) VALUES
(1, 1, 'Desa Adat Ratenggaro', 'Sumba, NTT', 'Desa adat dengan rumah panggung tinggi.', 300000.00, 4.6, 'ratenggaro.png', 0, 0),
(2, 1, 'Istana Tirta Gangga', 'Karangasem, Bali', 'Istana air peninggalan Raja Karangasem.', 75000.00, 4.7, 'gangga.png', 0, 0),
(3, 1, 'Museum Ullen Sentalu', 'Sleman, Yogyakarta', 'Museum budaya Jawa dan batik.', 100000.00, 4.8, 'sentalu.png', 0, 0),
(4, 1, 'Desa Penglipuran', 'Bangli, Bali', 'Desa terbersih di dunia.', 50000.00, 4.8, 'penglipuran.png', 0, 0),
(5, 1, 'Taman Mini Indonesia Indah', 'Jakarta Timur', 'Miniatur budaya 33 provinsi.', 25000.00, 4.5, 'indah.png', 0, 0),
(6, 2, 'Gunung Bromo', 'Jawa Timur', 'Gunung paling terkenal dengan sunrise-nya.', 750000.00, 4.9, 'bromo.png', 1, 0),
(7, 2, 'Gunung Krakatau', 'Selat Sunda', 'Gunung berapi di tengah laut.', 900000.00, 4.7, 'krakatau.png', 0, 0),
(8, 2, 'Gunung Rinjani', 'Lombok, NTB', 'Gunung tertinggi kedua di Indonesia.', 1500000.00, 4.9, 'rinjani.png', 0, 0),
(9, 2, 'Gunung Jayawijaya', 'Papua', 'Puncak tertinggi dengan salju abadi.', 5000000.00, 4.9, 'jayawijaya.png', 0, 0),
(10, 2, 'Gunung Semeru', 'Jawa Timur', 'Gunung tertinggi di Pulau Jawa.', 800000.00, 4.8, 'semeru.png', 0, 0),
(11, 2, 'Gunung Kerinci', 'Jambi', 'Gunung berapi tertinggi di Indonesia.', 700000.00, 4.7, 'kerinci.png', 0, 0),
(12, 3, 'Komodo National Park', 'NTT', 'Rumah komodo dan pantai pink.', 1800000.00, 4.9, 'komodo.png', 0, 0),
(13, 3, 'Pulau Belitung', 'Bangka Belitung', 'Pantai dengan batu granit raksasa.', 900000.00, 4.7, 'belitung.png', 0, 0),
(14, 3, 'Bunaken', 'Sulawesi Utara', 'Surga diving dengan terumbu karang.', 1200000.00, 4.8, 'bunaken.png', 0, 0),
(15, 3, 'Pantai Batu Panjang', 'Rupat, Riau', 'Pantai pasir putih terpanjang.', 150000.00, 4.5, 'batu-panjang.png', 0, 0),
(16, 3, 'Pink Beach', 'Labuan Bajo, NTT', 'Pantai pasir pink yang langka.', 600000.00, 4.8, 'pink.png', 0, 0),
(17, 3, 'Pantai Nihiwatu', 'Sumba, NTT', 'Pantai terbaik untuk surfing.', 1000000.00, 4.8, 'nihiwatu.png', 0, 0),
(18, 4, 'Danau Toba', 'Sumatera Utara', 'Danau vulkanik terbesar di dunia.', 1200000.00, 4.8, 'toba.png', 1, 0),
(19, 4, 'The Twin Lake', 'Bali', 'Danau kembar Buyan dan Tamblingan.', 100000.00, 4.6, 'twin.png', 0, 0),
(20, 4, 'Danau Talang', 'Sumatera Barat', 'Danau di kaki Gunung Talang.', 80000.00, 4.5, 'talang.png', 0, 0),
(21, 4, 'Danau Laguna', 'Sulawesi', 'Danau dengan air jernih dikelilingi hutan.', 120000.00, 4.6, 'laguna.png', 0, 0),
(22, 5, 'Pulau Weh', 'Aceh', 'Pulau dengan air super jernih.', 2000000.00, 4.8, 'weh.png', 0, 0),
(23, 5, 'Pulau Belitung', 'Bangka Belitung', 'Pulau dengan pantai granit.', 900000.00, 4.7, 'belitung.png', 0, 0),
(24, 5, 'Pulau Komodo', 'NTT', 'Pulau habitat asli komodo.', 1800000.00, 4.9, 'komodo.png', 0, 0),
(25, 5, 'Mentawai', 'Sumatera Barat', 'Kepulauan terbaik untuk surfing.', 2500000.00, 4.8, 'mentawai.png', 0, 0),
(26, 5, 'Wae Rebo', 'Flores, NTT', 'Desa di atas awan.', 500000.00, 4.9, 'wae.png', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_kategori`
--

CREATE TABLE `tb_kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_kategori`
--

INSERT INTO `tb_kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Budaya'),
(2, 'Gunung'),
(3, 'Pantai'),
(4, 'Danau'),
(5, 'Alam');

-- --------------------------------------------------------

--
-- Table structure for table `tb_paket`
--

CREATE TABLE `tb_paket` (
  `id_paket` int NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `durasi` varchar(50) NOT NULL,
  `kategori_paket` varchar(50) DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `deskripsi` text,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_paket`
--

INSERT INTO `tb_paket` (`id_paket`, `nama_paket`, `durasi`, `kategori_paket`, `harga`, `deskripsi`, `gambar`) VALUES
(1, 'Paket 2 Hari 1 Malam', '2 Hari 1 Malam', 'Pantai', 1200000.00, 'Paket singkat liburan pantai.', 'Picture1.png'),
(2, 'Paket 3 Hari 2 Malam (Keluarga)', '3 Hari 2 Malam', 'Keluarga', 3500000.00, 'Paket keluarga lengkap.', 'Picture2.png'),
(3, 'Paket 1 Hari', '1 Hari', 'Petualangan', 500000.00, 'Paket one day trip.', 'Picture3.png'),
(4, 'Paket 4 Hari 3 Malam', '4 Hari 3 Malam', 'Petualangan', 4500000.00, 'Paket explore 4 hari.', 'Picture4.png'),
(5, 'Paket 1 Hari', '1 Hari', 'Budaya', 400000.00, 'Paket wisata budaya 1 hari.', 'Picture5.png'),
(6, 'Paket 3 Hari 2 Malam', '3 Hari 2 Malam', 'Alam', 2800000.00, 'Paket explore alam 3 hari.', 'Picture6.png'),
(7, 'Paket 3 Hari 2 Malam (Keluarga)', '3 Hari 2 Malam', 'Keluarga', 3200000.00, 'Paket keluarga kedua.', 'Picture7.png'),
(8, 'Paket 1 Hari 2 Malam', '1 Hari 2 Malam', 'Gunung', 1500000.00, 'Paket hiking gunung.', 'Picture8.png'),
(9, 'Paket 1 Hari', '1 Hari', 'Danau', 600000.00, 'Paket keliling danau 1 hari.', 'Picture9.png');

-- --------------------------------------------------------

--
-- Table structure for table `tb_review`
--

CREATE TABLE `tb_review` (
  `id_review` int NOT NULL,
  `id_user` int NOT NULL,
  `id_destinasi` int NOT NULL,
  `rating` int DEFAULT NULL,
  `komentar` text
) ;

--
-- Dumping data for table `tb_review`
--

INSERT INTO `tb_review` (`id_review`, `id_user`, `id_destinasi`, `rating`, `komentar`) VALUES
(1, 4, 8, 5, 'Hi'),
(2, 4, 6, 1, 'Jelek banget');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int NOT NULL,
  `nama_user` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `status` enum('aktif','banned') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama_user`, `email`, `password`, `role`, `status`) VALUES
(1, 'Admin Nusa', 'admin@nusajelajah.id', '$2y$12$jXbHRPIZSRahJZLu7V/nUeLZRA/kCQUXwi4w.QGZysLQ30.YSxePq', 'admin', 'aktif'),
(4, 'Itz Davin', 'thedavin69@gmail.com', '$2y$12$tAEdhQiZgjIlVIK6AdJYAezVhWKmxEsS13WDtMkqy/26lvjz3t8yG', 'user', 'aktif');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_booking`
--
ALTER TABLE `tb_booking`
  ADD PRIMARY KEY (`id_booking`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_paket` (`id_paket`),
  ADD KEY `id_destinasi` (`id_destinasi`);

--
-- Indexes for table `tb_destinasi`
--
ALTER TABLE `tb_destinasi`
  ADD PRIMARY KEY (`id_destinasi`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `tb_kategori`
--
ALTER TABLE `tb_kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `tb_paket`
--
ALTER TABLE `tb_paket`
  ADD PRIMARY KEY (`id_paket`);

--
-- Indexes for table `tb_review`
--
ALTER TABLE `tb_review`
  ADD PRIMARY KEY (`id_review`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_destinasi` (`id_destinasi`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_booking`
--
ALTER TABLE `tb_booking`
  MODIFY `id_booking` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_destinasi`
--
ALTER TABLE `tb_destinasi`
  MODIFY `id_destinasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tb_kategori`
--
ALTER TABLE `tb_kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_paket`
--
ALTER TABLE `tb_paket`
  MODIFY `id_paket` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tb_review`
--
ALTER TABLE `tb_review`
  MODIFY `id_review` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_booking`
--
ALTER TABLE `tb_booking`
  ADD CONSTRAINT `tb_booking_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`),
  ADD CONSTRAINT `tb_booking_ibfk_2` FOREIGN KEY (`id_paket`) REFERENCES `tb_paket` (`id_paket`),
  ADD CONSTRAINT `tb_booking_ibfk_3` FOREIGN KEY (`id_destinasi`) REFERENCES `tb_destinasi` (`id_destinasi`);

--
-- Constraints for table `tb_destinasi`
--
ALTER TABLE `tb_destinasi`
  ADD CONSTRAINT `tb_destinasi_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `tb_kategori` (`id_kategori`);

--
-- Constraints for table `tb_review`
--
ALTER TABLE `tb_review`
  ADD CONSTRAINT `tb_review_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`),
  ADD CONSTRAINT `tb_review_ibfk_2` FOREIGN KEY (`id_destinasi`) REFERENCES `tb_destinasi` (`id_destinasi`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
