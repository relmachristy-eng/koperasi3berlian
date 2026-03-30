-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 19, 2026 at 01:26 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_itinx`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggotas`
--

CREATE TABLE `anggotas` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `nik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_daftar` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `anggotas`
--

INSERT INTO `anggotas` (`id`, `user_id`, `nik`, `alamat`, `no_hp`, `tanggal_daftar`, `created_at`, `updated_at`) VALUES
(1, 3, '1123456677754212', 'Marbali', '082251357795', '2026-03-08', '2026-03-08 06:35:12', '2026-03-08 06:35:12'),
(2, 4, '112345667774', 'Marbali', '082251357795', '2026-03-10', '2026-03-10 04:29:05', '2026-03-10 04:29:05'),
(3, 5, '817106865204', 'Kudamati', '085547312456', '2026-03-19', '2026-03-19 01:17:41', '2026-03-19 01:17:41');

-- --------------------------------------------------------

--
-- Table structure for table `angsurans`
--

CREATE TABLE `angsurans` (
  `id` bigint UNSIGNED NOT NULL,
  `pinjaman_id` bigint UNSIGNED NOT NULL,
  `jumlah_bayar` decimal(15,2) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `sisa_pinjaman` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `angsurans`
--

INSERT INTO `angsurans` (`id`, `pinjaman_id`, `jumlah_bayar`, `tanggal_bayar`, `sisa_pinjaman`, `created_at`, `updated_at`) VALUES
(1, 1, '2000000.00', '2026-03-24', '7200000.00', '2026-03-08 07:22:50', '2026-03-08 07:22:50');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_02_27_053920_create_anggotas_table', 1),
(6, '2026_02_27_054257_create_simpanans_table', 1),
(7, '2026_02_27_054304_create_pinjamans_table', 1),
(8, '2026_02_27_054323_create_angsurans_table', 1),
(9, '2026_02_27_054331_create_transaksis_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pinjamans`
--

CREATE TABLE `pinjamans` (
  `id` bigint UNSIGNED NOT NULL,
  `anggota_id` bigint UNSIGNED NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `bunga_persen` decimal(8,2) DEFAULT NULL,
  `jenis_pinjaman` enum('harian','bulanan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `lama_angsuran` int DEFAULT NULL,
  `total_bayar` decimal(15,2) DEFAULT NULL,
  `angsuran_per_bulan` decimal(15,2) DEFAULT NULL,
  `sisa_pinjaman` decimal(15,2) DEFAULT NULL,
  `total_terbayar` decimal(15,2) NOT NULL DEFAULT '0.00',
  `catatan_admin` text COLLATE utf8mb4_unicode_ci,
  `status` enum('menunggu','disetujui','ditolak','lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `tanggal_pengajuan` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pinjamans`
--

INSERT INTO `pinjamans` (`id`, `anggota_id`, `jumlah`, `bunga_persen`, `jenis_pinjaman`, `lama_angsuran`, `total_bayar`, `angsuran_per_bulan`, `sisa_pinjaman`, `total_terbayar`, `catatan_admin`, `status`, `tanggal_pengajuan`, `created_at`, `updated_at`) VALUES
(1, 1, '2000000.00', '120.00', 'bulanan', 3, '9200000.00', '3066666.67', '7200000.00', '2000000.00', 'ini', 'disetujui', '2026-03-08 06:35:56', '2026-03-08 06:35:56', '2026-03-08 07:22:50'),
(2, 2, '200000.00', '20.00', 'bulanan', 3, '320000.00', '106666.67', '320000.00', '0.00', 'jangan lua bayar e...', 'disetujui', '2026-03-10 04:29:58', '2026-03-10 04:29:58', '2026-03-10 04:36:16'),
(3, 3, '500000.00', '120.00', 'bulanan', 3, '2300000.00', '766666.67', '2300000.00', '0.00', 'Peminjaman harus di bayar sesuai waktu', 'disetujui', '2026-03-19 01:19:37', '2026-03-19 01:19:37', '2026-03-19 01:59:07'),
(4, 3, '1000000.00', '20.00', 'bulanan', 6, '2200000.00', '366666.67', '2200000.00', '0.00', NULL, 'disetujui', '2026-03-19 02:04:05', '2026-03-19 02:04:05', '2026-03-19 02:06:24');

-- --------------------------------------------------------

--
-- Table structure for table `simpanans`
--

CREATE TABLE `simpanans` (
  `id` bigint UNSIGNED NOT NULL,
  `anggota_id` bigint UNSIGNED NOT NULL,
  `jenis_simpanan` enum('pokok','wajib','sukarela') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `simpanans`
--

INSERT INTO `simpanans` (`id`, `anggota_id`, `jenis_simpanan`, `jumlah`, `tanggal`, `created_at`, `updated_at`) VALUES
(1, 1, 'pokok', '2000000.00', '2026-03-08', '2026-03-08 06:36:24', '2026-03-08 06:36:24'),
(2, 3, 'pokok', '1000000.00', '2026-03-19', '2026-03-19 01:24:25', '2026-03-19 01:24:25');

-- --------------------------------------------------------

--
-- Table structure for table `transaksis`
--

CREATE TABLE `transaksis` (
  `id` bigint UNSIGNED NOT NULL,
  `anggota_id` bigint UNSIGNED NOT NULL,
  `jenis_transaksi` enum('simpanan','pinjaman','angsuran') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksis`
--

INSERT INTO `transaksis` (`id`, `anggota_id`, `jenis_transaksi`, `jumlah`, `keterangan`, `tanggal`, `created_at`, `updated_at`) VALUES
(1, 1, 'simpanan', '2000000.00', 'Setoran simpanan pokok', '2026-03-08', '2026-03-08 06:36:24', '2026-03-08 06:36:24'),
(2, 1, 'pinjaman', '2000000.00', 'Pinjaman disetujui', '2026-03-08', '2026-03-08 06:37:58', '2026-03-08 06:37:58'),
(3, 1, 'pinjaman', '2000000.00', 'Pinjaman disetujui - Bunga 120%', '2026-03-08', '2026-03-08 07:21:48', '2026-03-08 07:21:48'),
(4, 1, 'angsuran', '2000000.00', 'Pembayaran angsuran pinjaman #1', '2026-03-24', '2026-03-08 07:22:50', '2026-03-08 07:22:50'),
(5, 2, 'pinjaman', '184000.00', 'Pencairan Pinjaman (Pokok Rp200.000 - Admin 8%)', '2026-03-10', '2026-03-10 04:36:16', '2026-03-10 04:36:16'),
(6, 3, 'simpanan', '1000000.00', 'Setoran simpanan pokok', '2026-03-19', '2026-03-19 01:24:25', '2026-03-19 01:24:25'),
(7, 3, 'pinjaman', '460000.00', 'Pencairan Pinjaman (Pokok Rp500.000 - Admin 8%)', '2026-03-19', '2026-03-19 01:59:07', '2026-03-19 01:59:07'),
(8, 3, 'pinjaman', '920000.00', 'Pencairan Pinjaman (Pokok Rp1.000.000 - Admin 8%)', '2026-03-19', '2026-03-19 02:06:24', '2026-03-19 02:06:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','anggota') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'anggota',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', 'admin@test.com', '$2y$12$ijrbDH605/KWljNY5GDJy.DQfCWyvLWkIh1xEHlMw7LZaJCuZiRYO', 'admin', '2026-03-08 06:34:22', '2026-03-08 06:34:22'),
(2, 'Anggota Test', 'anggota', 'anggota@test.com', '$2y$12$fqID8dfnRwHFxDNlbYTgCOsYPjqlo0txh05.deIWVCVF6wewcaz7m', 'anggota', '2026-03-08 06:34:23', '2026-03-08 06:34:23'),
(3, 'benino koupun', 'koupuninho@gmail.com', 'koupuninho@gmail.com', '$2y$12$p3by9y2h3Wtm6AjWeTNO2O5PklPh6K89qBf6snhXSWeaggxx70pYy', 'anggota', '2026-03-08 06:35:12', '2026-03-08 06:35:12'),
(4, 'yanti koupun', 'yanti22', 'yantigsprsz@gmail.com', '$2y$12$yBnofA9je1.fry0HRrlTmec3Why5hAlJ0eHlJ7mLi7GzjaHa.5K0S', 'anggota', '2026-03-10 04:29:05', '2026-03-10 04:29:05'),
(5, 'Marthin alex', 'Alex123', 'alex@gmail.com', '$2y$12$flKG580myTmlsbvi0EdsH.vuZ0xm9MWlp8LcLRyF1cSgxl.YHxOg6', 'anggota', '2026-03-19 01:17:41', '2026-03-19 01:17:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggotas`
--
ALTER TABLE `anggotas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `anggotas_nik_unique` (`nik`),
  ADD KEY `anggotas_user_id_foreign` (`user_id`);

--
-- Indexes for table `angsurans`
--
ALTER TABLE `angsurans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `angsurans_pinjaman_id_foreign` (`pinjaman_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `pinjamans`
--
ALTER TABLE `pinjamans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pinjamans_anggota_id_foreign` (`anggota_id`);

--
-- Indexes for table `simpanans`
--
ALTER TABLE `simpanans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `simpanans_anggota_id_foreign` (`anggota_id`);

--
-- Indexes for table `transaksis`
--
ALTER TABLE `transaksis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksis_anggota_id_foreign` (`anggota_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggotas`
--
ALTER TABLE `anggotas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `angsurans`
--
ALTER TABLE `angsurans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pinjamans`
--
ALTER TABLE `pinjamans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `simpanans`
--
ALTER TABLE `simpanans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transaksis`
--
ALTER TABLE `transaksis`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `anggotas`
--
ALTER TABLE `anggotas`
  ADD CONSTRAINT `anggotas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `angsurans`
--
ALTER TABLE `angsurans`
  ADD CONSTRAINT `angsurans_pinjaman_id_foreign` FOREIGN KEY (`pinjaman_id`) REFERENCES `pinjamans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pinjamans`
--
ALTER TABLE `pinjamans`
  ADD CONSTRAINT `pinjamans_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggotas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `simpanans`
--
ALTER TABLE `simpanans`
  ADD CONSTRAINT `simpanans_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggotas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transaksis`
--
ALTER TABLE `transaksis`
  ADD CONSTRAINT `transaksis_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggotas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
