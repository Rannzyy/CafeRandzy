-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Apr 2026 pada 15.31
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cafe_randijaya`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `role`) VALUES
(1, 'randi', 'randi7', 'admin'),
(2, 'randi kasir', 'kasir7', 'karyawan'),
(3, 'user', 'user7', 'pelanggan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_detail` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_menu` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `id_karyawan` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `agama` int(11) NOT NULL,
  `bagian` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `karyawan`
--

INSERT INTO `karyawan` (`id_karyawan`, `nama`, `alamat`, `gender`, `agama`, `bagian`) VALUES
(1, 'Arga', 'Jabung', 'P', 1, 'D'),
(2, 'Zaki', 'Kemiri', 'L', 1, 'C'),
(3, 'Nadhif', 'Cemorokandang', 'L', 1, 'B'),
(4, 'Akmal', 'malang', 'L', 1, 'C'),
(5, 'Andriana', 'Malang', 'P', 6, 'D'),
(6, 'Randi', 'Argosuko', 'L', 1, 'A');

-- --------------------------------------------------------

--
-- Struktur dari tabel `level`
--

CREATE TABLE `level` (
  `id_level` int(11) NOT NULL,
  `nama_level` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `level`
--

INSERT INTO `level` (`id_level`, `nama_level`) VALUES
(1, 'Admin'),
(2, 'Waiters');

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_stok`
--

CREATE TABLE `log_stok` (
  `id_log` int(11) NOT NULL,
  `id_bahan` int(11) NOT NULL,
  `jenis` enum('masuk','keluar') NOT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `masakan`
--

CREATE TABLE `masakan` (
  `id_menu` int(11) NOT NULL,
  `nama_masakan` varchar(50) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `status_masakan` varchar(50) DEFAULT NULL,
  `gambar` varchar(250) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `masakan`
--

INSERT INTO `masakan` (`id_menu`, `nama_masakan`, `harga`, `status_masakan`, `gambar`, `stok`) VALUES
(10, 'ayam geprek', 25000, 'tersedia', 'geprek.jpg', 75),
(12, 'Mie Ayam', 20000, 'tersedia', 'mie_ayam.jpg', 74),
(16, 'Kopi Gula Aren', 20000, 'tersedia', 'GULA-AREN-POINT.jpg', 95),
(18, 'Americano', 20000, '', 'Americano.jpg', 6),
(19, 'Bakso', 15000, 'tersedia', 'bakso.jpg', 4),
(20, 'Ramen', 20000, '', 'Ramen-f.jpg', 10),
(21, 'Sate', 25000, '', 'Sate.jpg', 10),
(22, 'Sushi', 35000, '', 'sushi.jpg', 10),
(23, 'Steak Daging ', 200000, '', '894a34a5923b017cc27ed028d1956fec.png', 10),
(25, 'Nasi Goreng Special', 15000, '', 'Nasi-Goreng-square-FS-57.jpg', 8),
(26, 'Mineral Water', 6000, '', 'mineral-water.jpeg', 8),
(27, 'Pecel Lele', 20000, '', 'resep_pecel_lele_1.jpg', 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_menu` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id`, `id_transaksi`, `id_menu`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(3, 10, 1, 2, 10000, 20000),
(4, 10, 2, 1, 15000, 15000),
(28, 61, 10, 3, 25000, 75000),
(29, 62, 12, 1, 20000, 20000),
(30, 62, 7, 1, 12000, 12000),
(31, 62, 10, 1, 25000, 25000),
(35, 64, 10, 1, 25000, 25000),
(36, 64, 12, 2, 20000, 40000),
(37, 64, 7, 2, 12000, 24000),
(38, 64, 9, 2, 15500, 31000),
(39, 64, 13, 1, 8000, 8000),
(40, 64, 6, 1, 20000, 20000),
(43, 66, 18, 1, 20000, 20000),
(44, 66, 10, 1, 25000, 25000),
(45, 66, 19, 2, 15000, 30000),
(46, 67, 10, 1, 25000, 25000),
(47, 67, 19, 1, 15000, 15000),
(48, 67, 18, 1, 20000, 20000),
(49, 67, 16, 1, 20000, 20000),
(50, 68, 18, 2, 20000, 40000),
(51, 68, 10, 1, 25000, 25000),
(52, 68, 19, 1, 15000, 15000),
(53, 69, 26, 1, 6000, 6000),
(54, 69, 19, 1, 15000, 15000),
(55, 69, 25, 1, 15000, 15000),
(56, 70, 26, 1, 6000, 6000),
(57, 70, 19, 1, 15000, 15000),
(58, 70, 25, 1, 15000, 15000),
(59, 70, 16, 1, 20000, 20000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_menu` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT current_timestamp(),
  `total` int(11) NOT NULL,
  `nama_konsumen` varchar(100) NOT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `total_harga` int(11) NOT NULL,
  `id_order` int(11) DEFAULT NULL,
  `status` varchar(11) NOT NULL,
  `total_items` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_user`, `id_menu`, `tanggal`, `total`, `nama_konsumen`, `jumlah`, `total_harga`, `id_order`, `status`, `total_items`) VALUES
(61, 37, NULL, '2025-05-29', 75000, 'arga', NULL, 0, NULL, 'Lunas', NULL),
(62, 25, NULL, '2025-05-29', 57000, 'nadhif', NULL, 0, NULL, 'Lunas', NULL),
(64, 25, NULL, '2025-05-29', 148000, 'darman', NULL, 0, NULL, 'Lunas', NULL),
(66, 24, NULL, '2025-06-06', 75000, 'Randy', NULL, 0, NULL, 'Lunas', NULL),
(67, 37, NULL, '2025-06-08', 80000, 'andra', NULL, 0, NULL, 'Lunas', NULL),
(68, 24, NULL, '2025-06-11', 80000, 'dika', NULL, 0, NULL, 'Lunas', NULL),
(69, 25, NULL, '2025-06-11', 36000, 'Dika', NULL, 0, NULL, 'Lunas', NULL),
(70, 24, NULL, '2025-06-11', 56000, 'Randi', NULL, 0, NULL, 'Lunas', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `id_level` int(50) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `nama_user` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `id_level`, `username`, `password`, `nama_user`) VALUES
(24, 2, 'Hanip', '123', 'Hanif Zaikal'),
(25, 2, 'japar', '122322', 'Fajar'),
(30, 2, 'Mandra', 'angel123', 'Rendra R'),
(37, 2, 'Kairi', 'Kairi12', 'Kairi Rasolmayo'),
(48, 2, 'Haqqur', NULL, 'Haqqi'),
(49, 2, 'Budi', NULL, 'Daniel Budianto');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_menu` (`id_menu`);

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id_karyawan`);

--
-- Indeks untuk tabel `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id_level`);

--
-- Indeks untuk tabel `log_stok`
--
ALTER TABLE `log_stok`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_bahan` (`id_bahan`);

--
-- Indeks untuk tabel `masakan`
--
ALTER TABLE `masakan`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_transaksi` (`id_transaksi`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id_karyawan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `level`
--
ALTER TABLE `level`
  MODIFY `id_level` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `log_stok`
--
ALTER TABLE `log_stok`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `masakan`
--
ALTER TABLE `masakan`
  MODIFY `id_menu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`),
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`id_menu`) REFERENCES `masakan` (`id_menu`);

--
-- Ketidakleluasaan untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
