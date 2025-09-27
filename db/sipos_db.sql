-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 27, 2025 at 11:26 AM
-- Server version: 10.4.6-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sipos_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `berkas_perkara`
--

CREATE TABLE `berkas_perkara` (
  `id_berkas` int(11) NOT NULL,
  `nomor_perkara` varchar(50) NOT NULL COMMENT 'Nomor perkara unik',
  `id_jenis` int(11) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `posisi_user_id` int(11) NOT NULL COMMENT 'Pegawai yang sedang bertanggung jawab saat ini',
  `posisi_tahap_id` int(11) NOT NULL COMMENT 'Tahap proses berkas saat ini',
  `status_berkas` enum('aktif','selesai','ditunda') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `master_jenis_berkas`
--

CREATE TABLE `master_jenis_berkas` (
  `id_jenis` int(11) NOT NULL,
  `nama_jenis` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `master_tahap_proses`
--

CREATE TABLE `master_tahap_proses` (
  `id_tahap` int(11) NOT NULL,
  `nama_tahap` varchar(100) NOT NULL,
  `urutan` int(11) NOT NULL COMMENT 'Urutan flow proses'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tracking_riwayat`
--

CREATE TABLE `tracking_riwayat` (
  `id_riwayat` int(11) NOT NULL,
  `id_berkas` int(11) NOT NULL,
  `id_tahap_proses` int(11) NOT NULL,
  `user_bertanggung_jawab` int(11) NOT NULL COMMENT 'Pegawai yang menerima berkas di tahap ini',
  `user_penyerah` int(11) DEFAULT NULL COMMENT 'Pegawai yang menyerahkan berkas (NULL untuk tahap awal)',
  `waktu_serah_terima` datetime NOT NULL DEFAULT current_timestamp(),
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL COMMENT 'NIP atau Username untuk login',
  `password` varchar(255) NOT NULL COMMENT 'Password ter-hash',
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','pegawai') NOT NULL DEFAULT 'pegawai',
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`, `is_active`) VALUES
(1, 'admin', '$2y$10$TbEHEeton0NYWy0DMHfgTONB.2CdR9lWu.2E3cU3MlQG3xLG78Xfy', 'Administrator', 'admin', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berkas_perkara`
--
ALTER TABLE `berkas_perkara`
  ADD PRIMARY KEY (`id_berkas`),
  ADD UNIQUE KEY `nomor_perkara` (`nomor_perkara`),
  ADD KEY `id_jenis` (`id_jenis`),
  ADD KEY `posisi_user_id` (`posisi_user_id`),
  ADD KEY `posisi_tahap_id` (`posisi_tahap_id`);

--
-- Indexes for table `master_jenis_berkas`
--
ALTER TABLE `master_jenis_berkas`
  ADD PRIMARY KEY (`id_jenis`),
  ADD UNIQUE KEY `nama_jenis` (`nama_jenis`);

--
-- Indexes for table `master_tahap_proses`
--
ALTER TABLE `master_tahap_proses`
  ADD PRIMARY KEY (`id_tahap`),
  ADD UNIQUE KEY `urutan` (`urutan`);

--
-- Indexes for table `tracking_riwayat`
--
ALTER TABLE `tracking_riwayat`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `id_berkas` (`id_berkas`),
  ADD KEY `id_tahap_proses` (`id_tahap_proses`),
  ADD KEY `user_bertanggung_jawab` (`user_bertanggung_jawab`),
  ADD KEY `user_penyerah` (`user_penyerah`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berkas_perkara`
--
ALTER TABLE `berkas_perkara`
  MODIFY `id_berkas` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `master_jenis_berkas`
--
ALTER TABLE `master_jenis_berkas`
  MODIFY `id_jenis` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `master_tahap_proses`
--
ALTER TABLE `master_tahap_proses`
  MODIFY `id_tahap` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tracking_riwayat`
--
ALTER TABLE `tracking_riwayat`
  MODIFY `id_riwayat` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `berkas_perkara`
--
ALTER TABLE `berkas_perkara`
  ADD CONSTRAINT `berkas_perkara_ibfk_1` FOREIGN KEY (`id_jenis`) REFERENCES `master_jenis_berkas` (`id_jenis`) ON UPDATE CASCADE,
  ADD CONSTRAINT `berkas_perkara_ibfk_2` FOREIGN KEY (`posisi_user_id`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE,
  ADD CONSTRAINT `berkas_perkara_ibfk_3` FOREIGN KEY (`posisi_tahap_id`) REFERENCES `master_tahap_proses` (`id_tahap`) ON UPDATE CASCADE;

--
-- Constraints for table `tracking_riwayat`
--
ALTER TABLE `tracking_riwayat`
  ADD CONSTRAINT `tracking_riwayat_ibfk_1` FOREIGN KEY (`id_berkas`) REFERENCES `berkas_perkara` (`id_berkas`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tracking_riwayat_ibfk_2` FOREIGN KEY (`id_tahap_proses`) REFERENCES `master_tahap_proses` (`id_tahap`) ON UPDATE CASCADE,
  ADD CONSTRAINT `tracking_riwayat_ibfk_3` FOREIGN KEY (`user_bertanggung_jawab`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE,
  ADD CONSTRAINT `tracking_riwayat_ibfk_4` FOREIGN KEY (`user_penyerah`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
