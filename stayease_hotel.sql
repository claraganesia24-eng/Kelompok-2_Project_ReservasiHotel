-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2026 at 04:27 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `stayease_hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `kamar`
--

CREATE TABLE `kamar` (
  `id` int(11) UNSIGNED NOT NULL,
  `nomor_kamar` varchar(20) NOT NULL,
  `tipe_kamar` varchar(50) NOT NULL,
  `harga` int(11) UNSIGNED NOT NULL,
  `kapasitas` int(11) UNSIGNED NOT NULL DEFAULT 2,
  `status` enum('Tersedia','Terisi','Perawatan') NOT NULL DEFAULT 'Tersedia',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kamar`
--

INSERT INTO `kamar` (`id`, `nomor_kamar`, `tipe_kamar`, `harga`, `kapasitas`, `status`, `created_at`, `updated_at`) VALUES
(1, '101', 'Standard', 250000, 2, 'Tersedia', '2026-12-29 12:24:32', '2026-12-29 12:24:32'),
(2, '102', 'Deluxe', 400000, 2, 'Tersedia', '2026-12-29 12:24:32', '2026-12-29 12:24:32'),
(3, '103', 'Suite', 650000, 4, 'Perawatan', '2026-12-29 12:24:32', '2026-12-29 12:24:32'),
(4, '104', 'Deluxe', 400000, 2, 'Tersedia', '2026-12-29 12:24:32', '2026-12-29 12:24:32');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-01-01-000001', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1798547071, 1),
(2, '2026-01-01-000002', 'App\\Database\\Migrations\\CreateKamarTable', 'default', 'App', 1798547071, 1),
(3, '2026-01-01-000003', 'App\\Database\\Migrations\\CreateTamuTable', 'default', 'App', 1798547071, 1),
(4, '2026-01-01-000004', 'App\\Database\\Migrations\\CreateReservasiTable', 'default', 'App', 1798547071, 1);

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id` int(11) UNSIGNED NOT NULL,
  `kode_reservasi` varchar(30) NOT NULL,
  `tamu_id` int(11) UNSIGNED NOT NULL,
  `kamar_id` int(11) UNSIGNED NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `total_harga` int(11) UNSIGNED NOT NULL,
  `status` enum('Menunggu','Dikonfirmasi','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id`, `kode_reservasi`, `tamu_id`, `kamar_id`, `check_in`, `check_out`, `total_harga`, `status`, `created_at`, `updated_at`) VALUES
(1, 'RSV-001', 1, 1, '2026-12-25', '2026-12-27', 500000, 'Dikonfirmasi', '2026-12-29 12:24:32', '2026-12-29 12:24:32'),
(2, 'RSV-002', 2, 2, '2026-12-26', '2026-12-28', 800000, 'Menunggu', '2026-12-29 12:24:32', '2026-12-29 12:24:32'),
(3, 'RSV-003', 3, 3, '2026-12-28', '2026-12-30', 1300000, 'Selesai', '2026-12-29 12:24:32', '2026-12-29 12:24:32');

-- --------------------------------------------------------

--
-- Table structure for table `tamu`
--

CREATE TABLE `tamu` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_telepon` varchar(25) NOT NULL,
  `email` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tamu`
--

INSERT INTO `tamu` (`id`, `nama`, `no_telepon`, `email`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'Andi Pratama', '081234567890', 'andi@gmail.com', 'Samarinda', '2026-12-29 12:24:32', '2026-12-29 12:24:32'),
(2, 'Siti Rahma', '082345678901', 'siti@gmail.com', 'Bontang', '2026-12-29 12:24:32', '2026-12-29 12:24:32'),
(3, 'Budi Santoso', '085678901234', 'budi@gmail.com', 'Balikpapan', '2026-12-29 12:24:32', '2026-12-29 12:24:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas') NOT NULL DEFAULT 'petugas',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', '$2y$12$8/3QFY4kc41mml4SDHaRXuF1MUXsoIGa1v/NUxeMLuBvGZbkH1BCW', 'admin', 'aktif', '2026-12-29 12:24:32', '2026-12-29 12:24:32'),
(2, 'al', 'alman', '$2y$12$kIBd0I.no57kH2L1UkQvQuPWtfH7iG59KuJfbwJH4YbChjqq1oSSa', 'petugas', 'aktif', '2026-12-30 02:57:48', '2026-12-30 02:57:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_kamar` (`nomor_kamar`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_reservasi` (`kode_reservasi`),
  ADD KEY `reservasi_tamu_id_foreign` (`tamu_id`),
  ADD KEY `reservasi_kamar_id_foreign` (`kamar_id`);

--
-- Indexes for table `tamu`
--
ALTER TABLE `tamu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tamu`
--
ALTER TABLE `tamu`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `reservasi_kamar_id_foreign` FOREIGN KEY (`kamar_id`) REFERENCES `kamar` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `reservasi_tamu_id_foreign` FOREIGN KEY (`tamu_id`) REFERENCES `tamu` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
