-- Database Schema for SIPOS (Sistem Informasi Posisi Berkas Perkara)
-- Created according to tech_doc.md specifications

USE sipos_db;

-- Table: users (User/Employee Management)
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','pegawai') NOT NULL DEFAULT 'pegawai',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Table: master_tahap_proses (Process Stage Master Data)
CREATE TABLE IF NOT EXISTS `master_tahap_proses` (
  `id_tahap` int(11) NOT NULL AUTO_INCREMENT,
  `nama_tahap` varchar(100) NOT NULL,
  `urutan` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tahap`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Table: master_jenis_berkas (File Type Master Data)
CREATE TABLE IF NOT EXISTS `master_jenis_berkas` (
  `id_jenis` int(11) NOT NULL AUTO_INCREMENT,
  `nama_jenis` varchar(100) NOT NULL,
  `keterangan` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_jenis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Table: berkas_perkara (Main Case File Data)
CREATE TABLE IF NOT EXISTS `berkas_perkara` (
  `id_berkas` int(11) NOT NULL AUTO_INCREMENT,
  `nomor_perkara` varchar(50) NOT NULL,
  `id_jenis` int(11) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `posisi_user_id` int(11) NOT NULL,
  `posisi_tahap_id` int(11) NOT NULL,
  `status_berkas` enum('aktif','selesai','ditunda') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_berkas`),
  UNIQUE KEY `nomor_perkara` (`nomor_perkara`),
  KEY `fk_berkas_jenis` (`id_jenis`),
  KEY `fk_berkas_user` (`posisi_user_id`),
  KEY `fk_berkas_tahap` (`posisi_tahap_id`),
  CONSTRAINT `fk_berkas_jenis` FOREIGN KEY (`id_jenis`) REFERENCES `master_jenis_berkas` (`id_jenis`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_berkas_user` FOREIGN KEY (`posisi_user_id`) REFERENCES `users` (`id_user`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_berkas_tahap` FOREIGN KEY (`posisi_tahap_id`) REFERENCES `master_tahap_proses` (`id_tahap`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Table: tracking_riwayat (File Movement History)
CREATE TABLE IF NOT EXISTS `tracking_riwayat` (
  `id_riwayat` int(11) NOT NULL AUTO_INCREMENT,
  `id_berkas` int(11) NOT NULL,
  `id_tahap_proses` int(11) NOT NULL,
  `user_bertanggung_jawab` int(11) NOT NULL,
  `user_penyerah` int(11) DEFAULT NULL,
  `waktu_serah_terima` datetime NOT NULL,
  `catatan` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_riwayat`),
  KEY `fk_riwayat_berkas` (`id_berkas`),
  KEY `fk_riwayat_tahap` (`id_tahap_proses`),
  KEY `fk_riwayat_penerima` (`user_bertanggung_jawab`),
  KEY `fk_riwayat_penyerah` (`user_penyerah`),
  CONSTRAINT `fk_riwayat_berkas` FOREIGN KEY (`id_berkas`) REFERENCES `berkas_perkara` (`id_berkas`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_riwayat_tahap` FOREIGN KEY (`id_tahap_proses`) REFERENCES `master_tahap_proses` (`id_tahap`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_riwayat_penerima` FOREIGN KEY (`user_bertanggung_jawab`) REFERENCES `users` (`id_user`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_riwayat_penyerah` FOREIGN KEY (`user_penyerah`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`username`, `password`, `nama_lengkap`, `role`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin');

-- Insert default process stages
INSERT INTO `master_tahap_proses` (`nama_tahap`, `urutan`) VALUES
('Pendaftaran', 1),
('Pemeriksaan Berkas', 2),
('Penetapan Sidang', 3),
('Sidang Pertama', 4),
('Sidang Lanjutan', 5),
('Putusan', 6),
('Minutasi', 7),
('Arsip', 8);

-- Insert default file types
INSERT INTO `master_jenis_berkas` (`nama_jenis`, `keterangan`) VALUES
('Gugatan Cerai', 'Perkara gugatan perceraian'),
('Permohonan Cerai', 'Perkara permohonan perceraian'),
('Permohonan Waris', 'Perkara pembagian warisan'),
('Permohonan Dispensasi Nikah', 'Perkara dispensasi usia nikah'),
('Gugatan Wali Adhal', 'Perkara penunjukan wali'),
('Permohonan Itsbat Nikah', 'Perkara pengesahan nikah'),
('Permohonan Asal Usul Anak', 'Perkara penetapan asal usul anak');
