-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Agu 2025 pada 11.33
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dapur`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `idDetailPesanan` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`idDetailPesanan`, `pesanan_id`, `menu_id`, `qty`, `subtotal`) VALUES
(29, 78, 13, 2, 18000.00),
(30, 78, 11, 5, 100000.00),
(31, 78, 2, 2, 40000.00),
(32, 78, 6, 1, 122000.00),
(33, 79, 11, 1, 20000.00),
(34, 79, 13, 2, 18000.00),
(35, 80, 6, 1, 122000.00),
(36, 81, 13, 1, 9000.00),
(37, 81, 2, 1, 20000.00),
(38, 82, 11, 1, 20000.00),
(39, 83, 11, 2, 40000.00),
(40, 83, 6, 1, 12000.00),
(41, 84, 13, 1, 9000.00),
(42, 85, 2, 1, 20000.00),
(43, 85, 13, 3, 27000.00),
(44, 85, 11, 1, 20000.00),
(45, 85, 14, 4, 136000.00),
(46, 87, 13, 1, 9000.00),
(47, 87, 11, 1, 20000.00),
(48, 87, 6, 2, 24000.00),
(49, 87, 14, 1, 34000.00),
(50, 87, 4, 1, 23000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `meja`
--

CREATE TABLE `meja` (
  `idMeja` int(11) NOT NULL,
  `nomorMeja` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `meja`
--

INSERT INTO `meja` (`idMeja`, `nomorMeja`) VALUES
(1, '01'),
(2, '03'),
(3, '05'),
(4, '07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `idMenu` int(11) NOT NULL,
  `namaMenu` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `jumlah_stok` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `kategori` enum('makanan','minuman','cemilan') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`idMenu`, `namaMenu`, `deskripsi`, `foto`, `harga`, `jumlah_stok`, `kategori`) VALUES
(2, 'Ikan Bakar', 'Ikan bakar Sedap', '20250614082730_resep-gurame-bakar-bumbu-kecap-cabe_43.jpeg', 20000.00, 17, 'makanan'),
(4, 'Brownies Coklat', 'Brownies Coklat Mantap', '20250614083342_Brownies.jpg', 23000.00, 19, 'cemilan'),
(6, 'Es Coklat', 'Es coklat sedap', '20250614083105_Es Coklat.jpg', 12000.00, 25, 'minuman'),
(11, 'ayam geprek', 'Ayam Geprek dengan sambal matah', '20250614082659_ayam geprek.jpg', 20000.00, 16, 'makanan'),
(13, 'Ayam Bakar', 'Ayam Bakar dengan bumbu kecap sedap', '20250614082458_resep-ayam-bakar-pedas-manis-1_43.jpeg', 9000.00, 15, 'makanan'),
(14, 'Jus Mangga', 'Jus Mangga', '20250614083033_Jus Mangga.jpg', 34000.00, 5, 'minuman');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `idPesanan` int(11) NOT NULL,
  `waktuPesan` datetime NOT NULL DEFAULT current_timestamp(),
  `catatanKhusus` text DEFAULT NULL,
  `status` enum('draft','Diterima','Dimasak','Siap','Diantar') NOT NULL DEFAULT 'Diterima',
  `status_pembayaran` enum('Belum Bayar','Lunas') NOT NULL DEFAULT 'Belum Bayar',
  `totalHarga` decimal(10,2) NOT NULL DEFAULT 0.00,
  `meja_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`idPesanan`, `waktuPesan`, `catatanKhusus`, `status`, `status_pembayaran`, `totalHarga`, `meja_id`, `user_id`, `session_id`) VALUES
(1, '2025-06-13 20:30:35', NULL, 'Siap', 'Lunas', 27000.00, 4, NULL, NULL),
(2, '2025-06-13 20:30:35', NULL, 'Dimasak', 'Lunas', 33000.00, 2, NULL, NULL),
(3, '2025-06-13 20:30:35', NULL, 'Dimasak', 'Lunas', 15000.00, 3, NULL, NULL),
(78, '2025-06-14 12:24:52', NULL, 'Dimasak', 'Lunas', 280000.00, 1, 4, NULL),
(79, '2025-06-14 12:27:16', NULL, 'Dimasak', 'Lunas', 38000.00, 2, 4, NULL),
(80, '2025-06-14 12:35:22', NULL, 'Dimasak', 'Lunas', 122000.00, 4, 4, NULL),
(81, '2025-06-14 13:04:57', NULL, 'Siap', 'Lunas', 29000.00, 2, 4, NULL),
(82, '2025-06-14 13:08:37', NULL, 'Dimasak', 'Lunas', 20000.00, 3, 4, NULL),
(83, '2025-06-14 13:55:30', NULL, 'Diterima', 'Lunas', 52000.00, 2, 4, NULL),
(84, '2025-06-14 14:01:01', NULL, 'Diterima', 'Lunas', 9000.00, 2, 4, NULL),
(85, '2025-06-19 23:48:03', NULL, 'Dimasak', 'Lunas', 203000.00, 1, NULL, NULL),
(87, '2025-08-11 16:27:22', NULL, 'Diterima', 'Lunas', 110000.00, 1, 7, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kasir','kitchen') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(4, 'dihiyakatana', 'dhiyakatana@gmail.com', '$2y$10$RudzENoHaUzshrv.zWhi/earjKirrauMSanj1wFNWAz5Ve.uFU14O', 'admin'),
(5, 'kim', 'adsdsd@gmail.com', '$2y$10$x6LDnmRPLVSbByB0BnE6f.eoaFBXkSwbhtqfIrS5ANblWC7ahKGdC', 'kitchen'),
(6, 'didi', 'asdadd@gmaail.com', '$2y$10$YOZGDz/o5FHj6z6Zx.VuIOYVv9iTr34xuWH0k4qgKZTQhQGyRbPGO', 'kasir'),
(7, 'dul', 'dulgaha@gmail.com', '$2y$10$JTiHeOgz9AwK5zoVCWe9.upR409tK2O6CoJ72oerAWN9Wsbslgz/i', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`idDetailPesanan`),
  ADD KEY `fk_detail_pesanan` (`pesanan_id`),
  ADD KEY `fk_detail_menu` (`menu_id`);

--
-- Indeks untuk tabel `meja`
--
ALTER TABLE `meja`
  ADD PRIMARY KEY (`idMeja`),
  ADD UNIQUE KEY `nomorMeja` (`nomorMeja`);

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`idMenu`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`idPesanan`),
  ADD KEY `fk_pesanan_meja` (`meja_id`),
  ADD KEY `fk_pesanan_users` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `idDetailPesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `meja`
--
ALTER TABLE `meja`
  MODIFY `idMeja` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `idMenu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `idPesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `fk_detail_menu` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`idMenu`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`idPesanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_meja` FOREIGN KEY (`meja_id`) REFERENCES `meja` (`idMeja`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pesanan_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
