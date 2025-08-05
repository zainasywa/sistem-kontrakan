-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 30 Jun 2025 pada 08.57
-- Versi server: 10.3.39-MariaDB-cll-lve
-- Versi PHP: 8.1.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `punyatop_kontrakan_baba`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_pembayaran`
--

CREATE TABLE `log_pembayaran` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `jumlah_bayar` int(11) NOT NULL,
  `catatan` text DEFAULT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `periode_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `log_pembayaran`
--

INSERT INTO `log_pembayaran` (`id`, `user_id`, `jumlah_bayar`, `catatan`, `tanggal`, `periode_id`) VALUES
(1, 14, 500000, '', '2025-05-03 20:26:10', NULL),
(2, 14, 390000, '', '2025-05-04 06:36:10', NULL),
(3, 14, 10000, '', '2025-05-04 06:51:26', NULL),
(4, 15, 50000, '', '2025-05-04 07:16:06', NULL),
(5, 15, 880000, '', '2025-05-04 07:39:52', NULL),
(6, 15, 980000, '', '2025-05-04 13:19:07', NULL),
(29, 25, 1, '', '2025-06-29 22:37:34', NULL),
(17, 27, 50000, '', '2025-06-29 19:17:41', NULL),
(28, 31, 4999999, '', '2025-06-29 22:35:15', NULL),
(27, 31, 1, '', '2025-06-29 22:23:57', NULL),
(21, 25, 50000, '', '2025-06-29 21:47:05', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `periode_sewa`
--

CREATE TABLE `periode_sewa` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `periode_ke` int(11) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_akhir` date DEFAULT NULL,
  `tagihan` int(11) DEFAULT NULL,
  `denda` int(11) DEFAULT 0,
  `total_bayar` int(11) DEFAULT 0,
  `status` enum('lunas','belum lunas') NOT NULL DEFAULT 'belum lunas',
  `tanggal_jatuh_tempo` date DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `sisa_tagihan` int(11) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `periode_sewa`
--

INSERT INTO `periode_sewa` (`id`, `user_id`, `periode_ke`, `tanggal_mulai`, `tanggal_akhir`, `tagihan`, `denda`, `total_bayar`, `status`, `tanggal_jatuh_tempo`, `updated_at`, `sisa_tagihan`) VALUES
(7, 27, 1, '2025-06-29', '2025-07-29', 5040000, 40000, 50000, 'belum lunas', '2025-06-25', '2025-06-29 15:44:19', 4990000),
(9, 25, 1, '2025-06-21', '2025-07-21', 1000000, 0, 50001, 'belum lunas', '2025-08-25', '2025-06-29 15:37:34', 949999),
(38, 31, 1, '2025-06-29', '2025-07-29', 5000000, 0, 5000000, 'lunas', '2025-07-27', '2025-06-29 15:49:39', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_sewa`
--

CREATE TABLE `riwayat_sewa` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nomor_kamar` varchar(10) NOT NULL,
  `harga_bulanan` int(11) NOT NULL,
  `tanggal_masuk` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `riwayat_sewa`
--

INSERT INTO `riwayat_sewa` (`id`, `user_id`, `nomor_kamar`, `harga_bulanan`, `tanggal_masuk`) VALUES
(1, 12, '1', 980000, '2025-04-27'),
(12, 22, '5a', 5000000, '2025-06-03'),
(21, 31, '15', 5000000, '2025-06-29'),
(9, 0, '1', 980000, '2025-05-11'),
(15, 25, '3c', 1000000, '2025-05-29'),
(17, 27, '10', 5000000, '2025-05-26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','penyewa') DEFAULT 'penyewa'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`) VALUES
(1, 'Baba', 'baba', '$2y$10$WOObocKt3v3KrHgtiL5ANu3kSaJxxfAFck.1aPy4eocbe9EnepgSi', 'admin'),
(27, 'qwer', 'qwer', '$2y$10$f19Cd9Zdaf/N0pMqraSAceW.I8no64jArPVStNoZjrMtOfItAaI72', 'penyewa'),
(31, 'testing', 'testing', '$2y$10$l90bGnFfdQZoRKON/0lucOeWGtzp5W4xldMllDrKvM9dm6R/0T/mi', 'penyewa'),
(22, 'testing2', 'testing2', '$2y$10$Lwb.FfKN3clYeBPRSjBV7.mGIHyreSo82vF36i/1fx88tfloKmCcK', 'penyewa'),
(25, 'ath', 'ath', '$2y$10$HMooOG93Fax0SnZL8B.yGO6gItEFE/xIxfvoNDhFn6Li4fKwZYKDu', 'penyewa');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `log_pembayaran`
--
ALTER TABLE `log_pembayaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `periode_sewa`
--
ALTER TABLE `periode_sewa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `riwayat_sewa`
--
ALTER TABLE `riwayat_sewa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `log_pembayaran`
--
ALTER TABLE `log_pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `periode_sewa`
--
ALTER TABLE `periode_sewa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `riwayat_sewa`
--
ALTER TABLE `riwayat_sewa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
