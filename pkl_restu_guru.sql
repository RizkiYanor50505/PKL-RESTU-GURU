-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 26 Des 2026 pada 06.45
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pkl_restu_guru`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `adv_klien`
--

DROP TABLE IF EXISTS `adv_klien`;
CREATE TABLE `adv_klien` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_klien` varchar(255) NOT NULL,
  `kategori_klien` enum('perusahaan','perorangan') NOT NULL,
  `nama_pic` varchar(255) DEFAULT NULL,
  `no_wa` varchar(25) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `npwp` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `adv_klien`
--

INSERT INTO `adv_klien` (`id`, `nama_klien`, `kategori_klien`, `nama_pic`, `no_wa`, `email`, `alamat`, `npwp`, `created_at`, `updated_at`) VALUES
(9, 'HYUNDAI', 'perusahaan', NULL, '-', NULL, NULL, NULL, '2026-11-22 05:11:12', '2026-11-22 05:11:12'),
(10, 'Ciputra', 'perusahaan', NULL, '-', NULL, NULL, NULL, '2026-11-22 05:11:12', '2026-11-22 05:11:12'),
(11, 'Pt. Cita Citra Lestari', 'perusahaan', NULL, '-', NULL, NULL, NULL, '2026-11-22 05:11:12', '2026-11-22 05:11:12'),
(12, 'Bizpark', 'perusahaan', NULL, '-', NULL, NULL, NULL, '2026-11-22 05:11:12', '2026-11-22 05:11:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `adv_kontrak_sewa`
--

DROP TABLE IF EXISTS `adv_kontrak_sewa`;
CREATE TABLE `adv_kontrak_sewa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titik_reklame_id` bigint(20) UNSIGNED NOT NULL,
  `klien_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `no_penawaran` varchar(60) NOT NULL,
  `no_kontrak` varchar(60) DEFAULT NULL,
  `tgl_penawaran` date NOT NULL,
  `tgl_acc` date DEFAULT NULL,
  `tgl_mulai` date DEFAULT NULL,
  `tgl_berakhir` date DEFAULT NULL,
  `tgl_tayang_mulai` date DEFAULT NULL,
  `tgl_tayang_berakhir` date DEFAULT NULL,
  `durasi_bulan` tinyint(3) UNSIGNED DEFAULT NULL,
  `harga_penawaran` decimal(15,2) NOT NULL DEFAULT 0.00,
  `nilai_kontrak` decimal(15,2) NOT NULL DEFAULT 0.00,
  `materi_iklan` text DEFAULT NULL,
  `tgl_pemasangan` date DEFAULT NULL,
  `file_berita_acara` varchar(255) DEFAULT NULL,
  `file_penawaran` varchar(255) DEFAULT NULL,
  `file_kontrak` varchar(255) DEFAULT NULL,
  `status_kontrak` enum('penawaran','acc','aktif','selesai','batal') NOT NULL DEFAULT 'penawaran',
  `status_perpanjangan` enum('belum_konfirmasi','diperpanjang','tidak_diperpanjang') NOT NULL DEFAULT 'belum_konfirmasi',
  `status_materi` enum('belum_pasang','terpasang','perlu_dicopot','sudah_dicopot') NOT NULL DEFAULT 'belum_pasang',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `adv_kontrak_sewa`
--

INSERT INTO `adv_kontrak_sewa` (`id`, `titik_reklame_id`, `klien_id`, `user_id`, `no_penawaran`, `no_kontrak`, `tgl_penawaran`, `tgl_acc`, `tgl_mulai`, `tgl_berakhir`, `tgl_tayang_mulai`, `tgl_tayang_berakhir`, `durasi_bulan`, `harga_penawaran`, `nilai_kontrak`, `materi_iklan`, `tgl_pemasangan`, `file_berita_acara`, `file_penawaran`, `file_kontrak`, `status_kontrak`, `status_perpanjangan`, `status_materi`, `catatan`, `created_at`, `updated_at`) VALUES
(17, 47, 9, 1, 'IMP-RGP-INT-01', NULL, '2026-10-26', '2026-10-26', '2026-10-26', '2027-01-25', '2026-10-26', '2027-01-25', 3, 0.00, 0.00, 'HYUNDAI', '2026-10-26', NULL, NULL, NULL, 'aktif', 'belum_konfirmasi', 'terpasang', 'Diimpor otomatis dari spreadsheet daftar baliho.', '2026-11-22 05:11:12', '2026-11-22 05:11:12'),
(18, 51, 10, 1, 'IMP-RGP-INT-05', NULL, '2026-08-01', '2026-08-01', '2026-08-01', '2027-01-01', '2026-08-01', '2027-01-01', 5, 0.00, 0.00, 'Ciputra', '2026-08-01', NULL, NULL, NULL, 'aktif', 'belum_konfirmasi', 'terpasang', 'Diimpor otomatis dari spreadsheet daftar baliho.', '2026-11-22 05:11:12', '2026-11-22 05:11:12'),
(19, 53, 10, 1, 'IMP-RGP-INT-07', NULL, '2026-08-01', '2026-08-01', '2026-08-01', '2027-01-01', '2026-08-01', '2027-01-01', 5, 0.00, 0.00, 'Ciputra', '2026-08-01', NULL, NULL, NULL, 'aktif', 'belum_konfirmasi', 'terpasang', 'Diimpor otomatis dari spreadsheet daftar baliho.', '2026-11-22 05:11:12', '2026-11-22 05:11:12'),
(20, 54, 10, 1, 'IMP-RGP-INT-08', NULL, '2026-08-01', '2026-08-01', '2026-08-01', '2027-01-01', '2026-08-01', '2027-01-01', 5, 0.00, 0.00, 'Ciputra', '2026-08-01', NULL, NULL, NULL, 'aktif', 'belum_konfirmasi', 'terpasang', 'Diimpor otomatis dari spreadsheet daftar baliho.', '2026-11-22 05:11:12', '2026-11-22 05:11:12'),
(21, 66, 11, 1, 'IMP-RGP-MTR-02', NULL, '2024-07-18', '2024-07-18', '2024-07-18', '2024-10-18', '2024-07-18', '2024-10-18', 3, 0.00, 0.00, 'Pt. Cita Citra Lestari', '2024-07-18', NULL, NULL, NULL, 'aktif', 'belum_konfirmasi', 'terpasang', 'Diimpor otomatis dari spreadsheet daftar baliho.', '2026-11-22 05:11:12', '2026-11-22 05:11:12'),
(22, 67, 11, 1, 'IMP-RGP-MTR-03', NULL, '2024-07-18', '2024-07-18', '2024-07-18', '2025-01-18', '2024-07-18', '2025-01-18', 6, 0.00, 0.00, 'Pt. Cita Citra Lestari', '2024-07-18', NULL, NULL, NULL, 'aktif', 'belum_konfirmasi', 'terpasang', 'Diimpor otomatis dari spreadsheet daftar baliho.', '2026-11-22 05:11:12', '2026-11-22 05:11:12'),
(23, 68, 12, 1, 'IMP-RGP-MTR-04', NULL, '2024-07-18', '2024-07-18', '2024-07-18', '2025-01-18', '2024-07-18', '2025-01-18', 6, 0.00, 0.00, 'Bizpark', '2024-07-18', NULL, NULL, NULL, 'aktif', 'belum_konfirmasi', 'terpasang', 'Diimpor otomatis dari spreadsheet daftar baliho.', '2026-11-22 05:11:12', '2026-11-22 05:11:12'),
(24, 69, 11, 1, 'IMP-RGP-MTR-05', NULL, '2024-07-18', '2024-07-18', '2024-07-18', '2024-10-18', '2024-07-18', '2024-10-18', 3, 0.00, 0.00, 'Pt. Cita Citra Lestari', '2024-07-18', NULL, NULL, NULL, 'aktif', 'belum_konfirmasi', 'terpasang', 'Diimpor otomatis dari spreadsheet daftar baliho.', '2026-11-22 05:11:12', '2026-11-22 05:11:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `adv_pembayaran`
--

DROP TABLE IF EXISTS `adv_pembayaran`;
CREATE TABLE `adv_pembayaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kontrak_sewa_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tgl_bayar` date NOT NULL,
  `jumlah_bayar` decimal(15,2) NOT NULL,
  `jenis_pembayaran` enum('bayar_awal','dp','pelunasan','tagihan_perusahaan') NOT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `adv_revisual`
--

DROP TABLE IF EXISTS `adv_revisual`;
CREATE TABLE `adv_revisual` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kontrak_sewa_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `urutan` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `materi_iklan` varchar(255) NOT NULL,
  `tgl_tayang_mulai` date NOT NULL,
  `tgl_tayang_berakhir` date DEFAULT NULL,
  `foto_terpasang` varchar(255) DEFAULT NULL,
  `biaya_revisual` decimal(15,2) NOT NULL DEFAULT 0.00,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `adv_titik_reklame`
--

DROP TABLE IF EXISTS `adv_titik_reklame`;
CREATE TABLE `adv_titik_reklame` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_titik` varchar(30) NOT NULL,
  `kategori_space` enum('internal','mitra') NOT NULL DEFAULT 'internal',
  `wilayah` varchar(100) NOT NULL,
  `alamat_lokasi` text NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `google_maps_url` varchar(255) DEFAULT NULL,
  `ukuran` varchar(50) NOT NULL,
  `spesifikasi_lampu` varchar(100) DEFAULT NULL,
  `foto_papan` varchar(255) DEFAULT NULL,
  `status_titik` enum('Tersedia','Tersewa','Maintenance') NOT NULL DEFAULT 'Tersedia',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `adv_titik_reklame`
--

INSERT INTO `adv_titik_reklame` (`id`, `kode_titik`, `kategori_space`, `wilayah`, `alamat_lokasi`, `latitude`, `longitude`, `google_maps_url`, `ukuran`, `spesifikasi_lampu`, `foto_papan`, `status_titik`, `keterangan`, `created_at`, `updated_at`) VALUES
(47, 'RGP-INT-01', 'internal', 'Kab. Banjar (Martapura)', 'Jl. A. Yani Km. 38,7 Martapura, Kab. Banjar - SMPN 1 Martapura (Arah BJB ke Hulu Sungai)', -3.41931990, 114.85029760, 'https://maps.app.goo.gl/2nK5xmTbJMA4gYrTA', '10 x 5 Meter', 'Lampu Sorot', 'penyewaanreklame/titik/MliWayUXR0BYzsrTb5adZ3aPOgO8RMeToKkUgMfU.jpg', 'Tersewa', 'Materi: HYUNDAI | Periode Sewa: 26/10/2026 s/d 25/1/2027', '2026-11-22 05:11:12', '2026-12-25 21:29:03'),
(48, 'RGP-INT-02', 'internal', 'Kab. Banjar (Martapura)', 'Jl. A. Yani Km. 38,7 Martapura, Kab. Banjar - SMPN 1 Martapura (Arah Hulu Sungai ke BJB)', -3.41898170, 114.85034420, 'https://maps.app.goo.gl/d3NmSoMcE7ez8LQV6', '10 x 5 Meter', 'Lampu Sorot', 'penyewaanreklame/titik/unwrw62dhH7EJ3Oc6Ilq0rX7FfyoGTqBnSMTRpBw.jpg', 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 21:28:39'),
(49, 'RGP-INT-03', 'internal', 'Kab. Banjar (Martapura)', 'Jl. A. Yani Km. 37,5 Sungai Paring, Martapura, Kab. Banjar', -3.42761110, 114.84932460, 'https://maps.app.goo.gl/HbMtyVuwPQ6vgAWE6', '4 x 6 Meter', 'Tanpa Lampu', NULL, 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 19:33:56'),
(50, 'RGP-INT-04', 'internal', 'Kab. Banjar (Martapura)', 'Jl. A. Yani Km. 38,7 Sungai Sipai, Kec. Martapura, Kab. Banjar (MTS Antasari)', -3.41880040, 114.85032270, 'https://maps.app.goo.gl/A1AqyvRjFj1bDPy88', '4 x 6 Meter', 'Tanpa Lampu', NULL, 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 19:37:44'),
(51, 'RGP-INT-05', 'internal', 'Kab. Banjar (Martapura)', 'Jl. A. Yani Km. 39,5 Cindai Alus, Martapura, Kabupaten Banjar (Dekat Pasar Martapura)', -3.41413730, 114.84973810, 'https://maps.app.goo.gl/LdZzDJVpyGpaKVjm6', '4 x 6 Meter', 'Tanpa Lampu', NULL, 'Tersewa', 'Materi: Ciputra | Periode Sewa: 1/8/2026 s/d 1/1/2027', '2026-11-22 05:11:12', '2026-12-25 19:40:03'),
(52, 'RGP-INT-06', 'internal', 'Banjarbaru', 'Jl. A. Yani Km. 32 Loktabat Utara, Landasan Ulin, Banjarbaru (Masjid Hj. Nuriyah)', -3.44621720, 114.80786960, 'https://maps.app.goo.gl/cCHHwg4te8NqJpoT6', '4 x 6 Meter', 'Tanpa Lampu', 'penyewaanreklame/titik/I2Xb1z2MYJOVtwgipibIXz2HIfD7QdwdwqTkpoDg.jpg', 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 21:37:01'),
(53, 'RGP-INT-07', 'internal', 'Banjarbaru', 'Jl. A. Yani Km. 31 Guntung Payung, Kec. Landasan Ulin, Kota Banjarbaru (Simpang Brimob)', -3.44807260, 114.80431400, 'https://maps.app.goo.gl/V4fWhf8MCzBDET6B9', '4 x 6 Meter', 'Tanpa Lampu', NULL, 'Tersewa', 'Materi: Ciputra | Periode Sewa: 1/8/2026 s/d 1/1/2027', '2026-11-22 05:11:12', '2026-12-25 19:45:42'),
(54, 'RGP-INT-08', 'internal', 'Banjarbaru', 'Jl. A. Yani Km. 29, Guntung Manggis, Kec. Landasan Ulin, Banjarbaru (Depan Gacoan)', -3.44885790, 114.78766630, 'https://maps.app.goo.gl/C9ezcu3ftRdbCKMX6', '4 x 6 Meter', 'Tanpa Lampu', NULL, 'Tersewa', 'Materi: Ciputra | Periode Sewa: 1/8/2026 s/d 1/1/2027', '2026-11-22 05:11:12', '2026-12-25 19:53:09'),
(55, 'RGP-INT-09', 'internal', 'Banjarbaru', 'Jl. A. Yani Km. 21, Landasan Ulin Bar., Kec. Liang Anggang, Kota Banjarbaru (Tahu Sumedang)', -3.44423030, 114.70963630, 'https://maps.app.goo.gl/SdS47jCYDLRmFNBj7', '4 x 6 Meter', 'Tanpa Lampu', NULL, 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 21:32:33'),
(56, 'RGP-INT-10', 'internal', 'Banjarbaru', 'Jl. A. Yani Km. 32,5 Loktabat Utara, Banjarbaru - Depan POM (Arah Banjarmasin)', -3.44689940, 114.80658640, 'https://maps.app.goo.gl/rwhKhzaLJ4Ue7VkXA', '4 x 6 Meter', 'Tanpa Lampu', 'penyewaanreklame/titik/5oZfrEVKtIsIiVP0NThKYkLLMsYdrv9VhD3FgbY7.jpg', 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 21:34:43'),
(57, 'RGP-INT-11', 'internal', 'Banjarbaru', 'Jl. A. Yani Km. 32,5 Loktabat Utara, Banjarbaru - Depan POM (Arah Banjarbaru)', -3.44697530, 114.80628240, 'https://maps.app.goo.gl/RbS5SMR57poun8ow5', '4 x 6 Meter', 'Tanpa Lampu', 'penyewaanreklame/titik/0377irs3b4spoFM4kDE6gFvTQwunpHmymCfRGKp3.jpg', 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 21:33:21'),
(58, 'RGP-INT-12', 'internal', 'Banjarbaru', 'Jl. A. Yani Km. 20 Liang Anggang, Banjarbaru - RG Liang Anggang (Arah Banjarbaru)', -3.44483580, 114.70229370, 'https://maps.app.goo.gl/cAt2eC2aUCtbYaG69', '4 x 6 Meter', 'Tanpa Lampu', NULL, 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 20:14:36'),
(59, 'RGP-INT-13', 'internal', 'Banjarbaru', 'Jl. A. Yani Km. 20 Liang Anggang, Banjarbaru - RG Liang Anggang (Arah Banjarmasin)', -3.44479690, 114.70265880, 'https://maps.app.goo.gl/V4nPDEDk49nZCh1f8', '4 x 6 Meter', 'Tanpa Lampu', NULL, 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 20:17:31'),
(60, 'RGP-INT-14', 'internal', 'Banjarbaru', 'Jl. A. Yani Km. 20 Liang Anggang, Banjarbaru - Bundaran Bak', -3.44582610, 114.69992700, 'https://maps.app.goo.gl/zpho1YBq8bRnCyoa7', '4 x 6 Meter', 'Tanpa Lampu', 'penyewaanreklame/titik/288FFUerx1B6qtuQzK1wPYo1ULMghoeDcnP6tIk9.jpg', 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 21:12:57'),
(61, 'RGP-INT-15', 'internal', 'Kab. Banjar (Gambut)', 'Jl. A. Yani Km. 17 Gambut, Kab. Banjar - Tugu 17 Mei - (Arah Banjarbaru)', -3.42594200, 114.68497850, 'https://maps.app.goo.gl/ohnynrFfd4mArGCR7', '4 x 6 Meter', 'Tanpa Lampu', 'penyewaanreklame/titik/Jl7ZuUyRCxD4yLU6U3VF0mNNfjkwUQ2EdRvr6feP.jpg', 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 21:27:33'),
(62, 'RGP-INT-16', 'internal', 'Kab. Banjar (Gambut)', 'Jl. A. Yani Km. 17 Gambut, Kab. Banjar - Tugu 17 Mei - (Arah Banjarmasin)', -3.42648100, 114.68457420, 'https://maps.app.goo.gl/XRFbGdgj8B9AA8FU9', '4 x 6 Meter', 'Tanpa Lampu', 'penyewaanreklame/titik/0gLOl2V9Pch8ldoCMLc02xvAwWubgwH7vnQmjfCi.jpg', 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 21:27:20'),
(63, 'RGP-INT-17', 'internal', 'Banjarmasin', 'Jl. A. Yani Km. 2 Sungai Baru, Banjarmasin (RG Banjarmasin)', -3.32348480, 114.59951920, 'https://maps.app.goo.gl/4P4u5SW4iQP6UjqM8', '10 x 4 Meter', 'Lampu Sorot', NULL, 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 20:30:32'),
(64, 'RGP-INT-18', 'internal', 'Kab. Tapin', 'Jl. Jenderal Sudirman, Rantau Kiwa, Kab. Tapin (By Pass)', -2.92533680, 115.17046140, 'https://maps.app.goo.gl/YUHkEsDiE39Yu7gs7', '4 x 6 Meter', 'Tanpa Lampu', NULL, 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 20:32:17'),
(65, 'RGP-MTR-01', 'mitra', 'Kab. Banjar (Gambut)', 'Jl. A. Yani Km. 14 Kayu Bawang, Gambut, Kab. Banjar (SPBU Gambut)', -3.40398940, 114.66791030, 'https://maps.app.goo.gl/AAjLuSxdhV9s2gkk7', '10 x 5 Meter', 'Tanpa Lampu', NULL, 'Tersedia', NULL, '2026-11-22 05:11:12', '2026-12-25 20:34:33'),
(66, 'RGP-MTR-02', 'mitra', 'Kab. Tanah Laut', 'Jl. Kemakmuran, Pelaihari, Kab. Tanah Laut (Samping Bank Kalsel)', -3.80235620, 114.76812610, 'https://maps.app.goo.gl/abEL2TQN4niyF7Sd7', '4 x 6 Meter', 'Tanpa Lampu', NULL, 'Tersewa', 'Materi: Pt. Cita Citra Lestari | Periode Sewa: 18/07/2024 s/d 18/10/2024', '2026-11-22 05:11:12', '2026-12-25 20:38:19'),
(67, 'RGP-MTR-03', 'mitra', 'Banjarmasin', 'Jl. Bridgen Hasan Basri, Sungai Miai, Banjarmasin - Bundaran Kayu Tangi', -3.28925700, 114.58947880, 'https://maps.app.goo.gl/wE4Zf5ToexWGs4jE6', '4 x 6 Meter', 'Tanpa Lampu', NULL, 'Tersewa', 'Materi: Pt. Cita Citra Lestari | Periode Sewa: 18/07/2024 s/d 18/01/2025', '2026-11-22 05:11:12', '2026-12-25 21:01:22'),
(68, 'RGP-MTR-04', 'mitra', 'Kab. Tanah Bumbu', 'Jl. Raya Batulicin, No. 10 Kec. Batulicin, Kab. Tanah Bumbu (Depan Plasa Telkom)', -3.44786720, 116.00212880, 'https://maps.app.goo.gl/o2wR3m3w6D1qCtHX7', '4 x 6 Meter', 'Tanpa Lampu', NULL, 'Tersewa', 'Materi: Bizpark | Periode Sewa: 18/07/2024 s/d 18/01/2025', '2026-11-22 05:11:12', '2026-12-25 21:04:30'),
(69, 'RGP-MTR-05', 'mitra', 'Kab. Balangan', 'Jl. A. Yani, Kec. Batu Mandi, Kab. Balangan', NULL, NULL, NULL, '4 x 6 Meter', 'Tanpa Lampu', NULL, 'Tersewa', 'Materi: Pt. Cita Citra Lestari | Periode Sewa: 18/07/2024 s/d 18/10/2024', '2026-11-22 05:11:12', '2026-11-22 05:11:12');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `adv_klien`
--
ALTER TABLE `adv_klien`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `adv_kontrak_sewa`
--
ALTER TABLE `adv_kontrak_sewa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `adv_kontrak_sewa_no_kontrak_unique` (`no_kontrak`),
  ADD KEY `adv_kontrak_sewa_titik_reklame_id_foreign` (`titik_reklame_id`),
  ADD KEY `adv_kontrak_sewa_klien_id_foreign` (`klien_id`),
  ADD KEY `adv_kontrak_sewa_user_id_foreign` (`user_id`),
  ADD KEY `adv_kontrak_sewa_no_penawaran_index` (`no_penawaran`);

--
-- Indeks untuk tabel `adv_pembayaran`
--
ALTER TABLE `adv_pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `adv_pembayaran_kontrak_sewa_id_foreign` (`kontrak_sewa_id`),
  ADD KEY `adv_pembayaran_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `adv_revisual`
--
ALTER TABLE `adv_revisual`
  ADD PRIMARY KEY (`id`),
  ADD KEY `adv_revisual_kontrak_sewa_id_foreign` (`kontrak_sewa_id`),
  ADD KEY `adv_revisual_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `adv_titik_reklame`
--
ALTER TABLE `adv_titik_reklame`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `adv_titik_reklame_kode_titik_unique` (`kode_titik`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `adv_klien`
--
ALTER TABLE `adv_klien`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `adv_kontrak_sewa`
--
ALTER TABLE `adv_kontrak_sewa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `adv_pembayaran`
--
ALTER TABLE `adv_pembayaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `adv_revisual`
--
ALTER TABLE `adv_revisual`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `adv_titik_reklame`
--
ALTER TABLE `adv_titik_reklame`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `adv_kontrak_sewa`
--
ALTER TABLE `adv_kontrak_sewa`
  ADD CONSTRAINT `adv_kontrak_sewa_klien_id_foreign` FOREIGN KEY (`klien_id`) REFERENCES `adv_klien` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `adv_kontrak_sewa_titik_reklame_id_foreign` FOREIGN KEY (`titik_reklame_id`) REFERENCES `adv_titik_reklame` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `adv_kontrak_sewa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `adv_pembayaran`
--
ALTER TABLE `adv_pembayaran`
  ADD CONSTRAINT `adv_pembayaran_kontrak_sewa_id_foreign` FOREIGN KEY (`kontrak_sewa_id`) REFERENCES `adv_kontrak_sewa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `adv_pembayaran_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `adv_revisual`
--
ALTER TABLE `adv_revisual`
  ADD CONSTRAINT `adv_revisual_kontrak_sewa_id_foreign` FOREIGN KEY (`kontrak_sewa_id`) REFERENCES `adv_kontrak_sewa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `adv_revisual_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
