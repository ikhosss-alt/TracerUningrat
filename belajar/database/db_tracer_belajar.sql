-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Bulan Mei 2026 pada 20.46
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
-- Database: `db_tracer_belajar`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `aturan_pakar`
--

CREATE TABLE `aturan_pakar` (
  `id_aturan` int(11) NOT NULL,
  `prodi` varchar(50) NOT NULL,
  `keyword` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `aturan_pakar`
--

INSERT INTO `aturan_pakar` (`id_aturan`, `prodi`, `keyword`) VALUES
(1, 'Ilmu Komputer', 'programmer,it,developer,jaringan,web,data,koding,administrator,teknisi,software,hardware,system'),
(2, 'PGSD', 'guru,pengajar,pendidik,tutor,wali kelas,tentor,instruktur,sd,sekolah,madrasah'),
(3, 'Ilmu Hukum', 'advokat,pengacara,jaksa,hakim,legal,notaris,konsultan,hukum,panitera,polisi,kontrak'),
(4, 'Manajemen', 'manajer,admin,kasir,teller,marketing,hrd,pemasaran,operasional,supervisor,bisnis'),
(5, 'Akuntansi', 'akuntan,keuangan,auditor,pembukuan,kasir,teller,pajak,finance,budgeting');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tracer_kuesioner`
--

CREATE TABLE `tracer_kuesioner` (
  `id_kuesioner` int(11) NOT NULL,
  `nim` varchar(50) NOT NULL,
  `nama_alumni` varchar(100) NOT NULL,
  `prodi` varchar(50) NOT NULL,
  `status_kerja` varchar(50) NOT NULL,
  `tempat_kerja` varchar(100) DEFAULT '-',
  `jabatan` varchar(100) DEFAULT '-',
  `deskripsi_kerja` text DEFAULT NULL,
  `kesesuaian_bidang` varchar(50) DEFAULT 'Belum Dianalisis',
  `hasil_pakar` text DEFAULT '-',
  `tanggal_isi` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tracer_kuesioner`
--

INSERT INTO `tracer_kuesioner` (`id_kuesioner`, `nim`, `nama_alumni`, `prodi`, `status_kerja`, `tempat_kerja`, `jabatan`, `deskripsi_kerja`, `kesesuaian_bidang`, `hasil_pakar`, `tanggal_isi`) VALUES
(1, '121023552012022035', 'RISKI SANDI LETSOIN', 'Ilmu Komputer', 'Belum Bekerja', '-', '-', 'Belum memiliki deskripsi pekerjaan harian.', 'Tidak Sesuai', 'Sistem menyimpulkan data tidak terikat dengan keselarasan bursa kerja karena status alumni saat ini adalah: Belum Bekerja.', '2026-05-16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','alumni') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'Administrator Pusat', 'admin'),
(24, '121023552012022035', '2632529d6c17500f409de8ff68aa9107', 'RISKI SANDI LETSOIN', 'alumni'),
(25, '121023552012022049', '', 'ZAHRA ZIMA RENHORAN', 'alumni'),
(26, '121023552012022007', '', 'FATHU RAHMAN RENHOAT', 'alumni'),
(27, '121023552012022006', '', 'SALSABILA H. MARWA RENWARIN', 'alumni'),
(28, '121023552012022027', '', 'FARHAN ALI MIRZANY RAHARENG', 'alumni'),
(29, '121023552012022018', '', 'ISYADI SETHER', 'alumni'),
(30, '121023552012022012', '', 'FATHA DWI HANAFI TAMHER', 'alumni'),
(31, '121023552012022011', '', 'ZUHUYATI RAHARUSUN', 'alumni'),
(32, '121023552012022003', '', 'NURFASA FAKAUBUN', 'alumni'),
(33, '121023552012022032', '', 'SISTI RENIWURYAAN', 'alumni'),
(34, '121023552012022019', '', 'REZA EFFENDI', 'alumni'),
(35, '121023552012022009', '', 'MUZAKIR FAKAUBUN', 'alumni'),
(36, '121023552012022015', '', 'DEWI MASKURIA LIE KATMAS', 'alumni'),
(37, '121023552012022005', '', 'ASAHI RAHAYAAN', 'alumni'),
(38, '121023552012022022', '', 'MELL ACHMAD DIDI KOEDOEBOEN', 'alumni'),
(39, '121023552012022020', '', 'FIKAR JOHAN ABDULLAH', 'alumni'),
(40, '1210235500022049', '', 'MUHAMAD ZEIN TUKLOY', 'alumni'),
(41, '121023552012022021', '', 'DWI PARAMITHA SEPTIANI', 'alumni'),
(42, '121023552012022002', '', 'M. RAMLY NGILITUBUN', 'alumni'),
(43, '121023552012022013', '', 'WIWIN FATIKA BANYAL', 'alumni'),
(44, '121023552012022016', '', 'RICARD MARSCHELLIO AP RAHANRA', 'alumni');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `aturan_pakar`
--
ALTER TABLE `aturan_pakar`
  ADD PRIMARY KEY (`id_aturan`);

--
-- Indeks untuk tabel `tracer_kuesioner`
--
ALTER TABLE `tracer_kuesioner`
  ADD PRIMARY KEY (`id_kuesioner`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `aturan_pakar`
--
ALTER TABLE `aturan_pakar`
  MODIFY `id_aturan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `tracer_kuesioner`
--
ALTER TABLE `tracer_kuesioner`
  MODIFY `id_kuesioner` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
