-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Jun 2025 pada 15.51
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
-- Database: `monitoring`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_referensi_warga`
--

CREATE TABLE `data_referensi_warga` (
  `id` int(11) NOT NULL,
  `no` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `jumlah_tanggungan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_referensi_warga`
--

INSERT INTO `data_referensi_warga` (`id`, `no`, `nama_lengkap`, `nik`, `alamat`, `jumlah_tanggungan`) VALUES
(2, '1', 'EJAH', '1403094203570000', 'JL. RANGAU KM. 10', 3),
(3, '2', 'ANDI', '1403132808880000', 'JL. RANAGU KM.10', 4),
(4, '3', 'JIRAN', '1403090203930000', 'JL. RANAGU KM.10', 2),
(5, '4', 'YUNUS HARMEIN', '1220050301940000', 'JL. RANGAU KM. 10', 3),
(6, '5', 'ARIS', '1403091309590000', 'JL. RANGAU LAMA', 3),
(7, '6', 'MUSLIM', '1403090502760000', 'JL. RANGAU LAMA', 4),
(8, '7', 'SUDIRMAN. LBS', '1403097012703350', 'JL. RANGAU LAMA', 3),
(9, '8', 'HERYADI', '1403092405855910', 'JL. SIAK KHALIFAH MUDO', 6),
(10, '10', 'JUMINO', '1403091809560000', 'JL. PIPA AIR BERSIH', 3),
(11, '11', 'SYAMSUARNI', '1403133112528700', 'JL. BELADING', 3),
(12, '12', 'RONNI', '1403092010780000', 'JL. PROYEK PKMT', 2),
(13, '13', 'KITAL', '1403091007600000', 'JL.PROYEK PKMT', 3),
(14, '14', 'NINA', '1403094107650010', 'JL. PROYEK PKMT', 4),
(15, '15', 'MUDIN', '1403092010640000', 'JL. BELADING', 3),
(16, '16', 'NASIRUDDIN', '1406060608780000', 'JL. RANGAU LAMA BELADING', 3),
(17, '17', 'SARAH BR. PURBA', '1403096805450010', 'JL. SIMPANG LIMA', 1),
(18, '18', 'MISNI', '1403097112620010', 'JL. SIMPANG LIMA', 1),
(19, '19', 'SULIANTO', '1403090602930000', 'JL. SIMPANG LIMA', 6),
(20, '20', 'SARINA SITUMORANG', '1210014712610000', 'JL. SIMPANG LIMA', 1),
(21, '21', 'ROSNIDA', '1403097012700000', 'JL. SIMPANG LIMA', 2),
(22, '22', 'NASARUDDIN', '1403090709630000', 'JL.  BARU CPI', 2),
(23, '23', 'SUPARMI', '1403095203580000', 'JL. SIMPANG LIMA', 2),
(24, '24', 'NUR HALIMAH', '1403094711033120', 'JL. SIMPANG LIMA', 2),
(25, '25', 'NUR HOLILAH', '1403095503610000', 'JL. SIMPANG LIMA', 1),
(26, '26', 'LEGINA', '1403094707770000', 'JL. PERLADANGAN', 4),
(27, '27', 'SUKATNO', '1403093112570000', 'JL. PIPA AIR BERSIH', 3),
(28, '28', 'JEFRI', '1403011104876110', 'JL.SAKO JAMBAI', 4),
(29, '29', 'PARIADI', '1403090711630000', 'JL. RANGAU KM. 15 KUD', 3),
(30, '30', 'SUPARLAN', '1403092805957290', 'JL. RANGAU KM.15 KUD', 4),
(31, '31', 'SUKAT', '1403092012610000', 'JL. RANGAU KM. 15 KUD', 2),
(32, '32', 'JAMILAH', '1403096112710010', 'JL. RANGAU KM. 15 KUD', 1),
(33, '33', 'MARIKAM', '1403097112500020', 'JL. RANGAU KM. 15 KUD', 1),
(34, '34', 'PAINTEN', '1209284309860000', 'JL. SABAR KUD', 3),
(35, '35', 'MUHAMMAD SYAFA\'AT', '1403090101727830', 'JL. RANGAU KM. 15 KUD', 3),
(36, '36', 'TEGUH SUMARSONO', '1403093112850010', 'JL. RANGAU KM. 15 KUD', 6),
(37, '37', 'SARMINA', '1403095509580000', 'JL. RANGAU KM. 15 KUD', 2),
(38, '38', 'TARMI', '1403094706660000', 'JL. RANGAU KM. 15 KUD', 1),
(39, '39', 'MARIANA', '1116044511560000', 'JL. RANGAU KM. 15 ', 3),
(40, '40', 'ACHLINCA OLIVINDO', '1401040711930000', 'JL. RANGAU KM. 15 KUD', 3),
(41, '41', 'ARIS', '1403131302710000', 'JL. RANGAU KM. 15', 2),
(42, '42', 'WARMIN', '1403160102520000', 'JL. RANGAU KM. 15', 1),
(43, '43', 'AKMAILIS', '1403094505500000', 'JL. RANGAU KM. 15', 1),
(44, '44', 'HALIMAH', '1219076703830000', 'JL. RANGAU KM. 15 KUD', 6),
(45, '45', 'RUSMA WATI', '1407036611630000', 'JL. RANGAU KM. 16', 2),
(46, '46', 'ALI JAPAR', '1403090907700000', 'JL. RANGAU KM. 16', 6),
(47, '47', 'IDA', '1403094705760000', 'JL. BARU CPI', 3),
(48, '48', 'SANIYAM', '1403094103640000', 'JL. BARU CPI', 1),
(49, '49', 'A. SAFARUDDIN', '1403132303820000', 'JL. BARU CPI', 5),
(50, '50', 'JAMALIYAH', '1407014410650000', 'JL. BARU CPI', 1),
(51, '51', 'NURSIAH', '1403095011520000', 'JL. RANGAU KM. 16', 1),
(52, '52', 'PONIYEM', '1408107012540000', 'JL. JURONG', 1),
(53, '53', 'DARNIAH', '1403094508510000', 'JL. RANGAU KM. 18', 1),
(54, '54', 'JURIAH BR. HASIBUAN', '1403166111840000', 'JL. SIMPANG JURONG ', 4),
(55, '55', 'JUMINO', '1403090107790000', 'JL. JURONG JEMBATAN II', 5),
(56, '56', 'ANGGA SYAHPUTRA', '1403162906990000', 'JL. JURONG JEMBATAN II', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `penyaluran`
--

CREATE TABLE `penyaluran` (
  `id` int(11) NOT NULL,
  `no` varchar(20) DEFAULT NULL,
  `warga_id` int(11) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `jenis_bantuan` varchar(100) DEFAULT NULL,
  `tanggal_penyaluran` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `no` varchar(20) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','warga') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `no`, `username`, `password`, `role`) VALUES
(1, 'U001', 'admin', '0192023a7bbd73250516f069df18b500', 'admin'),
(2, 'U002', 'petugas', '570c396b3fc856eceb8aa7357f32af1a', 'petugas'),
(4, NULL, 'ejah12', '0b719fc3027b6d54b75875f3329a4bea', 'warga');

-- --------------------------------------------------------

--
-- Struktur dari tabel `warga`
--

CREATE TABLE `warga` (
  `id` int(11) NOT NULL,
  `no` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `jumlah_tanggungan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `data_referensi_warga`
--
ALTER TABLE `data_referensi_warga`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `penyaluran`
--
ALTER TABLE `penyaluran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `warga_id` (`warga_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `warga`
--
ALTER TABLE `warga`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `data_referensi_warga`
--
ALTER TABLE `data_referensi_warga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT untuk tabel `penyaluran`
--
ALTER TABLE `penyaluran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `warga`
--
ALTER TABLE `warga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `penyaluran`
--
ALTER TABLE `penyaluran`
  ADD CONSTRAINT `penyaluran_ibfk_1` FOREIGN KEY (`warga_id`) REFERENCES `warga` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `warga`
--
ALTER TABLE `warga`
  ADD CONSTRAINT `warga_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
