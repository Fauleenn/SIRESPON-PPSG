-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 07:51 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sirespon`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `jadwal_id` int(10) UNSIGNED NOT NULL,
  `tanggal_absensi` date NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id`, `admin_id`, `jadwal_id`, `tanggal_absensi`, `created_at`) VALUES
(1, 1, 20, '2026-12-14', '2026-12-19 00:15:19');

-- --------------------------------------------------------

--
-- Table structure for table `data_santri`
--

CREATE TABLE `data_santri` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `pendaftaran_id` int(10) UNSIGNED NOT NULL,
  `nomor_induk_santri` varchar(30) NOT NULL,
  `tanggal_diterima` date NOT NULL,
  `status_aktif` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_santri`
--

INSERT INTO `data_santri` (`id`, `user_id`, `pendaftaran_id`, `nomor_induk_santri`, `tanggal_diterima`, `status_aktif`) VALUES
(1, 3, 2, 'SRS20260002', '2026-12-18', 'Aktif'),
(2, 2, 1, 'SRS20260001', '2026-12-18', 'Aktif'),
(3, 5, 4, 'SRS20260004', '2026-12-18', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `detail_absensi`
--

CREATE TABLE `detail_absensi` (
  `id` int(10) UNSIGNED NOT NULL,
  `absensi_id` int(10) UNSIGNED NOT NULL,
  `santri_id` int(10) UNSIGNED NOT NULL,
  `status_kehadiran` enum('Hadir','Izin','Sakit','Alfa') NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_absensi`
--

INSERT INTO `detail_absensi` (`id`, `absensi_id`, `santri_id`, `status_kehadiran`, `keterangan`) VALUES
(1, 1, 3, 'Hadir', ''),
(2, 1, 2, 'Hadir', ''),
(3, 1, 1, 'Hadir', '');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_kegiatan`
--

CREATE TABLE `jadwal_kegiatan` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `nama_kegiatan` varchar(150) NOT NULL,
  `nama_pengajar` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `lokasi` varchar(150) DEFAULT NULL,
  `sasaran` enum('Semua','Mukim','Kalong') NOT NULL DEFAULT 'Semua',
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal_kegiatan`
--

INSERT INTO `jadwal_kegiatan` (`id`, `admin_id`, `nama_kegiatan`, `nama_pengajar`, `deskripsi`, `hari`, `jam_mulai`, `jam_selesai`, `lokasi`, `sasaran`, `status`) VALUES
(20, 1, 'Ngaji kitab kuning: Taisirul Kholaq', 'Ustadz Imron Hamzah, M.Si', '', 'Senin', '20:00:00', '21:00:00', 'Aula - Lantai 1', 'Semua', 'Aktif'),
(21, 1, 'Ngaji Qur\'an: Tadarus & Hapalan Surat Pendek', 'Ustadzah Irma Rohmati, A.Md', '', 'Selasa', '19:30:00', '21:00:00', 'Aula - Lantai 1', 'Semua', 'Aktif'),
(22, 1, 'Ngaji Kitab Hadits: Lubabul Hadits', 'Ustadz Zaenal Ali', '', 'Rabu', '19:30:00', '20:30:00', 'Aula - Lantai 1', 'Semua', 'Aktif'),
(23, 1, 'Rutinan: Tahlil & Ziaroh Maqbaroh', 'Pengurus PonPes', 'Rutinan ini tidak bersifat wajib bagi para santri kalong.', 'Kamis', '18:10:00', '18:20:00', 'Maqom Almagfurlah Romo K.H. Drs. Muhammad Rohidin, M.Si', 'Semua', 'Aktif'),
(24, 1, 'Ngaji kitab kuning: Safinah An-najah', 'Ustadz Kholid Abdurrahman', '', 'Jumat', '19:30:00', '20:30:00', 'Aula - Lantai 1', 'Semua', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `nim` varchar(30) NOT NULL,
  `perguruan_tinggi` varchar(150) NOT NULL,
  `fakultas` varchar(150) NOT NULL,
  `prodi` varchar(150) NOT NULL,
  `semester` varchar(14) NOT NULL,
  `jenis_santri` enum('mukim','kalong') NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `kabupaten_kota` varchar(100) NOT NULL,
  `provinsi` varchar(100) NOT NULL,
  `kode_pos` varchar(10) NOT NULL,
  `nama_ayah` varchar(150) DEFAULT NULL,
  `nama_ibu` varchar(150) DEFAULT NULL,
  `no_wa_orang_tua` varchar(20) DEFAULT NULL,
  `status_pendaftaran` enum('Menunggu Verifikasi','Diterima','Ditolak','Perlu Perbaikan') NOT NULL DEFAULT 'Menunggu Verifikasi',
  `catatan_admin` text DEFAULT NULL,
  `tanggal_daftar` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id`, `user_id`, `nim`, `perguruan_tinggi`, `fakultas`, `prodi`, `semester`, `jenis_santri`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `kecamatan`, `kabupaten_kota`, `provinsi`, `kode_pos`, `nama_ayah`, `nama_ibu`, `no_wa_orang_tua`, `status_pendaftaran`, `catatan_admin`, `tanggal_daftar`) VALUES
(1, 2, '254110601166', 'UIN SAIZU', 'Saintek', 'S1 Informatika', '1', 'mukim', 'Laki-laki', 'Tolitoli', '2007-02-19', 'Dusun Wonodadi, Desa Kayulompa.', 'Basidondo', 'Tolitoli', 'Sulawesi Tengah', '94552', 'Ayah', 'Ibu', '0811457060', 'Diterima', '', '2026-12-18 03:47:34'),
(2, 3, '243110601166', 'UIN SAIZU', 'Saintek', 'S1 Informatika', '5', 'mukim', 'Laki-laki', 'Ajibarang', '2006-01-01', 'Ajibarang', 'Ajibarang', 'Ajibarang', 'Jawa Tengah', '53333', 'Bapak', 'Mama', '0882', 'Diterima', '', '2026-12-18 04:03:44'),
(3, 4, '254110601100', 'UIN SAIZU', 'Saintek', 'S1 Informatika', '3', 'kalong', 'Laki-laki', 'Magelang', '2008-01-18', 'Purbalingga', 'Purbalingga', 'Purbalingga', 'Jawa Tengah', '53333', 'Bapak', 'Mama', '0882', 'Menunggu Verifikasi', NULL, '2026-12-18 08:40:51'),
(4, 5, '244110601100', 'UIN SAIZU', 'Saintek', 'S1 Informatika', '2', 'kalong', 'Laki-laki', 'Ajibarang', '2026-12-18', 'cilacap', 'cilacap', 'cilacap', 'Jawa Tengah', '53333', 'Ayah', 'Ibu', '08123456', 'Diterima', '', '2026-12-18 10:20:52'),
(5, 6, '254110601100', 'UIN SAIZU', 'SAINTEK', 'S1 INFORMATIKA', '3', 'kalong', 'Laki-laki', 'Banyumas', '2026-12-19', 'Banyumas', 'Banyumas', 'Banyumas', 'Jawa Tengah', '53333', 'Bapak', 'Ibu', '0882', 'Ditolak', 'Full Bang', '2026-12-19 03:43:58');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_pengaturan` varchar(100) NOT NULL,
  `nilai_pengaturan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama_pengaturan`, `nilai_pengaturan`) VALUES
(1, 'link_grup_whatsapp', 'https://chat.whatsapp.com/JWsw55TBcaj9Z8NsmeMYYk'),
(2, 'status_psb', 'Ditutup'),
(3, 'nomor_wa_spp', '6285641543537');

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `tanggal_publikasi` datetime DEFAULT current_timestamp(),
  `status` enum('Draft','Publikasi') NOT NULL DEFAULT 'Draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `admin_id`, `judul`, `isi`, `tanggal_publikasi`, `status`) VALUES
(1, 1, 'Besok Libur!', 'Karena telah UAS jadi diliburkan mengikuti kegiatan akademik kampus.', '2026-12-18 21:03:31', 'Draft'),
(2, 1, 'Besok Deadline!', 'Besok Tugas Akhir sudah harus segera diselesaikan sebelum jam 18.00!', '2026-12-18 21:06:44', 'Publikasi');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `email`, `password`, `telepon`, `role`, `created_at`) VALUES
(1, 'Admin Sirespon PPSG', 'admin@ppsg.com', '$2y$12$v/8fbHFOkQn.hOed3ZqrTunJWRMA2ejuQCTFtKb6Ep7VMZt0Ap2nm', '082271637250', 'admin', '2026-12-18 03:11:07'),
(2, 'Muhammad Ulinnuha Alwafa', 'al.wafa.6890@gmail.com', '$2y$12$DsqIyuaMDQTX6nFUXnk.cOgJzJLVqMGKWteqh1xlI0OaEBYU6oUBS', '082271637250', 'user', '2026-12-18 03:42:19'),
(3, 'Muhammad Zulfi', 'zulfi@ppsg.com', '$2y$12$vypk7u.g2gnAZNCfOonaaehjC72dJwVg0qHsWERdHVGahUgNItbwC', '0882', 'user', '2026-12-18 03:57:08'),
(4, 'Dwicky Agustio R.K.', 'dwicky@gmail.com', '$2y$12$61MW4aEZlWgCx4AHTXhu.uhWQcFqNCQzZmuL8uikkGxM8Nj48rC.u', '088234567890', 'user', '2026-12-18 08:26:20'),
(5, 'Arkan Naufal Fathoni', 'arkan@gmail.com', '$2y$12$R.EbMBDHsf.jCO4F96jTqucQXM1yqM3QIwEbBlwmQPm.psonf88TS', '085166444601', 'user', '2026-12-18 10:17:29'),
(6, 'Aziz zufar falih', 'zufar@gmail.com', '$2y$12$zrcY.h9jWCDd6rxZvtm1yeB0hpdkaNCR1PzGixHWukWdayKitvRQG', '0882', 'user', '2026-12-19 03:37:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jadwal_id` (`jadwal_id`,`tanggal_absensi`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `data_santri`
--
ALTER TABLE `data_santri`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `pendaftaran_id` (`pendaftaran_id`),
  ADD UNIQUE KEY `nomor_induk_santri` (`nomor_induk_santri`);

--
-- Indexes for table `detail_absensi`
--
ALTER TABLE `detail_absensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `absensi_id` (`absensi_id`,`santri_id`),
  ADD KEY `santri_id` (`santri_id`);

--
-- Indexes for table `jadwal_kegiatan`
--
ALTER TABLE `jadwal_kegiatan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_pengaturan` (`nama_pengaturan`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `data_santri`
--
ALTER TABLE `data_santri`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `detail_absensi`
--
ALTER TABLE `detail_absensi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jadwal_kegiatan`
--
ALTER TABLE `jadwal_kegiatan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `absensi_ibfk_2` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal_kegiatan` (`id`);

--
-- Constraints for table `data_santri`
--
ALTER TABLE `data_santri`
  ADD CONSTRAINT `data_santri_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `data_santri_ibfk_2` FOREIGN KEY (`pendaftaran_id`) REFERENCES `pendaftaran` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `detail_absensi`
--
ALTER TABLE `detail_absensi`
  ADD CONSTRAINT `detail_absensi_ibfk_1` FOREIGN KEY (`absensi_id`) REFERENCES `absensi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_absensi_ibfk_2` FOREIGN KEY (`santri_id`) REFERENCES `data_santri` (`id`);

--
-- Constraints for table `jadwal_kegiatan`
--
ALTER TABLE `jadwal_kegiatan`
  ADD CONSTRAINT `jadwal_kegiatan_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `pendaftaran_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD CONSTRAINT `pengumuman_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
