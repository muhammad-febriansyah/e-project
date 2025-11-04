-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 05 Nov 2025 pada 06.22
-- Versi server: 11.4.8-MariaDB-cll-lve
-- Versi PHP: 8.4.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `alvg4394_project`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1762298547),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1762298547;', 1762298547),
('laravel-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6', 'i:1;', 1761714651),
('laravel-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6:timer', 'i:1761714651;', 1761714651),
('laravel-cache-livewire-rate-limiter:3167577bfd715f9d155f6cebeb2c61f39e55ebc2', 'i:1;', 1762298496),
('laravel-cache-livewire-rate-limiter:3167577bfd715f9d155f6cebeb2c61f39e55ebc2:timer', 'i:1762298496;', 1762298496),
('laravel-cache-livewire-rate-limiter:8737334eff3b3e01515953dcc8a499cdef473043', 'i:1;', 1761724393),
('laravel-cache-livewire-rate-limiter:8737334eff3b3e01515953dcc8a499cdef473043:timer', 'i:1761724393;', 1761724393),
('laravel-cache-livewire-rate-limiter:acad3a0e190b4acd7172a41ba89366a5095f1657', 'i:1;', 1761791934),
('laravel-cache-livewire-rate-limiter:acad3a0e190b4acd7172a41ba89366a5095f1657:timer', 'i:1761791934;', 1761791934),
('laravel-cache-livewire-rate-limiter:f085d2ac1251a80a23a3174bb1d9588fc8a1fe8a', 'i:1;', 1761805955),
('laravel-cache-livewire-rate-limiter:f085d2ac1251a80a23a3174bb1d9588fc8a1fe8a:timer', 'i:1761805955;', 1761805955);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `nik` varchar(255) DEFAULT NULL,
  `ktp_file` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('aktif','tidak') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `employees`
--

INSERT INTO `employees` (`id`, `name`, `nik`, `ktp_file`, `phone`, `email`, `photo`, `address`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Reed Santos', '1231312321321313', 'karyawan/ktp/01K89K4YDSFB8WRGNWSQY29ADC.png', '081295916567', 'Reed@gmail.com', 'karyawan/foto/01K89K4YDTAS13GABQVFHDN2J9.png', 'KEL. PABUARAN MEKAR Gg.H.SAMID RT.7 RW.4KAB. BOGOR, CIBINONG, JAWA BARAT, ID,', 'aktif', '2025-10-23 15:31:06', '2025-10-28 22:49:07'),
(2, 'Fuguh', '1231413134', NULL, '02835138013', 'adfa@mail.com', NULL, 'asvaervaer', 'aktif', '2025-10-28 22:49:32', '2025-10-28 22:49:32'),
(3, 'Kelvin Candra Pranata', '3201150907060007', 'karyawan/ktp/01K8W2173TPRAEAK2YFR4P7TG5.jpg', '089514981567', 'kpranata83@gmail.com', NULL, 'JAGALEMPENI RT 003 RW 002 KEL. JAGALEMPENI KEC. WANASARI', 'aktif', '2025-10-30 19:37:32', '2025-10-30 19:37:32'),
(4, 'Enjang', '3204330101950038', 'karyawan/ktp/01K8W25F9SK85CB64QFRC0R8HW.jpg', '082126262414', 'ap0155427@gmail.com', NULL, 'KP RANCAWAAS RT 002 RW 009 KEL. SUKAMUKTI KEC. MAJALAYA', 'aktif', '2025-10-30 19:39:52', '2025-10-30 19:39:52'),
(5, 'Endi', '3204340304870021', 'karyawan/ktp/01K8W29XWA8VN3XEG75PEZAPF7.jpg', '08577970189', 'endithea09@gmail.com', NULL, 'JAGALEMPENI RT 003 RW 002 KEL. JAGALEMPENI KEC. WANASARI', 'aktif', '2025-10-30 19:42:18', '2025-10-30 19:42:18'),
(6, 'Aan Supriadi', '3204331710970004', 'karyawan/ktp/01K8W2DS1V0QK3S4W4PT9BZVET.jpg', '083127013033', 'supriadiaan956@gmail.com', NULL, 'KP. NAMICALUNG RT 002 RW 005 KEL. BOJONG KEC. MAJALAYA', 'aktif', '2025-10-30 19:44:24', '2025-10-30 19:44:24'),
(7, 'Daryono', '3210230512800001', 'karyawan/ktp/01K8W2HG6B2RG5JPE062C203BM.jpg', '083190591164', 'dominica8585@gmail.com', NULL, 'BLOK CIBALI RT 002 RW 003 KEL. KONDANGMEKAR KEC. CINGAMBUL', 'aktif', '2025-10-30 19:46:26', '2025-10-30 19:46:26'),
(8, 'Azwan Fahrozi', '1809062004820201', 'karyawan/ktp/01K8W3NA4DVDD9BGPC0E1ZZCK7.jpg', '082236960920', 'farelpratama120993@gmail.com', NULL, 'BAWANG INDUK RT 001 RW 001 KEL. BAWANG KEC. PUNDUH PIDADA', 'aktif', '2025-10-30 20:05:59', '2025-10-30 20:05:59'),
(9, 'Bambang. S', '3201012006660010', 'karyawan/ktp/01K8W3VKETEK8BF182MTRDDE7V.jpg', '085890177921', 'akubambang124@gmail.com', NULL, 'JL. SWADAYA, PONDOK RAJEG RT 002 RW 001 KEL. PONODK RAJEG KEC. CIBINONG', 'aktif', '2025-10-30 20:09:25', '2025-10-30 20:09:25'),
(10, 'Muhammad Zulvi', '3205021006050006', 'karyawan/ktp/01K8W4T7RYZYK1T1QZ084HJVXC.jpg', '085797230078', 'zlvnzlvn515@gmail.com', NULL, 'KP. PALEDANG RT 002 RW 005 KEL. SUCI KALER KEC. KARANGPAWITAN', 'aktif', '2025-10-30 20:26:09', '2025-10-30 20:26:09'),
(11, 'M. Hunzali', '3216101412740003', 'karyawan/ktp/01K8W54DPRC30FKK16D2FQ21FW.jpg', '087727886068', 'hunzali1174@gmail.com', NULL, 'PERUMAHAN SUKARAYA INDAH BLOK C. 12/11 RT 005 RT 007 KEL. SUKARAYA KEC. KARANG BAHAGIA', 'aktif', '2025-10-30 20:31:43', '2025-10-30 20:31:43'),
(12, 'Agi Saepuloh', '3202196103980001', 'karyawan/ktp/01K8W5BHSXPW9WZVQP47WZQDF6.jpeg', '081413235324', 'agiaprilpratama04@gmail.com', NULL, 'KP. CIMANGGU RT 004 RW 002 KEL. KABANDUNGAN KEC. KABANDUNGAN', 'aktif', '2025-10-30 20:35:37', '2025-10-30 20:35:37'),
(13, 'Andika Pratama', '3204150501050007', 'karyawan/ktp/01K8W5MNMFC3TSVZV51J2S0KNR.jpg', '083131351564', 'dikatozeven@gmail.com', NULL, 'KP. SINDANGSARI RT 002 RW 003 KEL. SUKAMANAH KEC. PANGALENGAN', 'aktif', '2025-10-30 20:40:35', '2025-10-30 20:40:35'),
(14, 'Sandi Rustandi', '3204151410010003', 'karyawan/ktp/01K8W5SMC3PV3WHFQXZ3S93YAF.jpg', '083172842732', 'rustandisandi874@gmail.com', NULL, 'KP. PUNCAK RAYA RT 004 RW 001 KEL. MARGALUYU KEC. PANGALENGAN', 'aktif', '2025-10-30 20:43:18', '2025-10-30 20:43:18'),
(15, 'Kaman Dani', '3212022010070004', 'karyawan/ktp/01K8W62NQB54X4K1YV9N0S3HE3.jpg', '083821444571', 'nanangvanovano@gmail.com', NULL, 'BLOK BOJONGRAONG RT 002 RW 001 KEL. TANJUNGKERTA KEC. KROYA', 'aktif', '2025-10-30 20:46:23', '2025-10-30 20:48:14'),
(16, 'Ahmad Saikhoni', '1807022606940005', NULL, '087725227472', 'ahmadsaikhoni08@gmail.com', NULL, 'DUSUN IV KEBON KELAPA RT 020 RW 009 KEL. LABUHAN MARINGAI KEC. LABUHAN MARINGGAI', 'aktif', '2025-10-30 20:56:33', '2025-10-30 20:56:33'),
(17, 'Hasan', '3210161501850061', 'karyawan/ktp/01K8W84A107G9C70JM7CPXXNR3.jpg', '083149614291', 'Hasanudin.alfauzan.03102012@gmail.com', NULL, 'BLOK GANDA MAKMUR RT 003 RW 004 KEL. GANDAWESI KEC. LIGUNG', 'aktif', '2025-10-30 21:24:05', '2025-10-30 21:24:05'),
(18, 'Aping', '3202350605900005', 'karyawan/ktp/01K8W88886RV7JGWNP1M48161D.jpg', '083151636771', 'apingalbiansyah@gmail.com', NULL, 'KP. LIMBANGAN RT 001 RW 005 KEL. BENGOY KEC. CIREUNGHAS', 'aktif', '2025-10-30 21:26:14', '2025-10-30 21:26:14'),
(19, 'Andri', '3171030502780004', 'karyawan/ktp/01K8W8BVB1TVFCZTFKW816Y493.jpg', '085718925568', 'Azammujtahud@gmail.com', NULL, 'KABUNDERAN RT 005 RW 002 KEL. KABUNDERAN KEC. KARANGANYAR', 'aktif', '2025-10-30 21:28:12', '2025-10-30 21:28:12'),
(20, 'Putra', NULL, NULL, '085891747604', 'pratamaputra7322@gmail.com', NULL, NULL, 'aktif', '2025-10-30 21:29:08', '2025-10-30 21:29:08'),
(21, 'M. Agus Widodo', '1807120308940001', 'karyawan/ktp/01K8WR3W54J7J40VY7WBXHCTHV.jpg', '085609348026', 'keongagus30@gmail.com', NULL, 'DUSUN RT 002 RW 001  KEL. GUNDANG ANOM KEC. SEKAMPUNG UDIK', 'aktif', '2025-10-31 02:03:28', '2025-10-31 02:03:28'),
(22, 'Sutarno', '3305032502900001', 'karyawan/ktp/01K8WR7SQD640DGVRNJ9K6WTY9.jpg', '081297770550', 'enopuring449@gmail.com', NULL, 'DK KEMINDAN RT 001 RW 004 KEL. KEDAMENWETAN KEC. PURING', 'aktif', '2025-10-31 02:05:37', '2025-10-31 02:05:37'),
(23, 'Tri Hartanto', '3307042801000005', 'karyawan/ktp/01K8WRB4302TNGZHTVH9S7JYAG.jpg', '085314681013', 'triotong4263@gmail.com', NULL, 'KRENGSENG RT 003 RW 001 KEL. GRUGU KEC. KALIWIRO', 'aktif', '2025-10-31 02:07:25', '2025-10-31 02:07:25'),
(24, 'Muhammad Rifai', '3216062909940021', 'karyawan/ktp/01K8WREE7XHCY1YW733NDJQCTD.jpg', '081315659294', 'mr2054778@gmail.com', NULL, 'USUNG RT 000 RW 000 KEL. RUMFAKAR KEC. KIAN DARAT', 'aktif', '2025-10-31 02:09:14', '2025-10-31 02:09:14'),
(25, 'Latif Choirul Ahsan', '3401022503810002', 'karyawan/ktp/01K8WRJFMK14X2C3TJNSSGBFQ2.jpg', '08886768500', 'latifhasan@gmail.com', NULL, 'KARANGKOLOM KEL. WUKINSAR KEC. IMODIKI', 'aktif', '2025-10-31 02:11:27', '2025-10-31 02:11:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `employee_project`
--

CREATE TABLE `employee_project` (
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `employee_project`
--

INSERT INTO `employee_project` (`employee_id`, `project_id`) VALUES
(19, 12),
(20, 12),
(15, 13),
(16, 13),
(17, 14),
(18, 14),
(11, 15),
(12, 15),
(13, 16),
(14, 16),
(21, 17),
(22, 17),
(23, 17),
(24, 17),
(25, 17),
(3, 18),
(4, 18),
(5, 18),
(6, 18),
(7, 18),
(8, 18),
(9, 18),
(10, 18);

-- --------------------------------------------------------

--
-- Struktur dari tabel `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `expense_name` varchar(255) NOT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `quantity` decimal(10,2) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `unit_price` decimal(15,2) DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `expense_date` date NOT NULL,
  `vendor_name` varchar(255) DEFAULT NULL,
  `receipt_number` varchar(100) DEFAULT NULL,
  `payment_method` enum('cash','transfer','credit_card','check') NOT NULL DEFAULT 'transfer',
  `status` enum('pending','approved','paid','rejected') NOT NULL DEFAULT 'pending',
  `file_path` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `expenses`
--

INSERT INTO `expenses` (`id`, `project_id`, `category_id`, `expense_name`, `item_name`, `description`, `quantity`, `unit`, `unit_price`, `amount`, `expense_date`, `vendor_name`, `receipt_number`, `payment_method`, `status`, `file_path`, `notes`, `created_at`, `updated_at`) VALUES
(118, 12, 12, 'Lalamove', 'Lalamove', 'lalamove', 1.00, NULL, 50000.00, 50000.00, '2025-11-03', 'Lalamove', NULL, 'transfer', 'approved', NULL, NULL, '2025-11-03 20:15:11', '2025-11-03 20:15:11'),
(119, 14, 11, 'Bon Pekerja', 'Bon Pekerja', 'bon', 1.00, NULL, 500000.00, 500000.00, '2025-10-17', NULL, NULL, 'transfer', 'approved', NULL, NULL, '2025-11-03 20:19:06', '2025-11-03 20:19:06'),
(120, 14, 11, 'Bon Warung', 'Bon Warung', 'bon', 1.00, NULL, 2044500.00, 2044500.00, '2025-10-28', NULL, NULL, 'transfer', 'approved', NULL, NULL, '2025-11-03 20:19:47', '2025-11-03 20:19:47'),
(121, 14, 10, 'Alat', 'Alat', 'alat', 1.00, NULL, 50000.00, 50000.00, '2025-10-16', NULL, NULL, 'transfer', 'approved', NULL, NULL, '2025-11-03 20:20:36', '2025-11-03 20:20:36'),
(122, 15, 12, 'Transport', 'Transport', 'transport', 1.00, NULL, 100000.00, 100000.00, '2025-10-16', NULL, NULL, 'transfer', 'approved', NULL, NULL, '2025-11-03 20:22:35', '2025-11-03 20:22:35'),
(123, 15, 11, 'Sisa gaji pekerja', 'Sisa gaji pekerja', 'sisa', 1.00, NULL, 540750.00, 540750.00, '2025-10-27', NULL, NULL, 'transfer', 'approved', NULL, NULL, '2025-11-03 20:23:48', '2025-11-03 20:23:48'),
(124, 15, 11, 'Bon pekerja', 'Bon pekerja', 'bon', 1.00, NULL, 100000.00, 100000.00, '2025-10-17', NULL, NULL, 'transfer', 'approved', NULL, NULL, '2025-11-03 20:24:34', '2025-11-03 20:24:34'),
(125, 16, 10, 'Steping', 'Steping', 'steping', 1.00, NULL, 100000.00, 100000.00, '2025-11-04', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96EDZVNPQVT9YSFS2E78S3A.jpg', NULL, '2025-11-03 20:26:38', '2025-11-03 20:26:38'),
(126, 17, 10, 'Alat', 'Alat', 'alat', 1.00, NULL, 1270500.00, 1270500.00, '2025-10-23', 'Tokopedia', NULL, 'transfer', 'approved', 'expense-files/01K96EJEZ6VFX5NT3GTHSWHNHM.jpg', NULL, '2025-11-03 20:29:05', '2025-11-03 20:29:05'),
(127, 17, 10, 'Alat', 'Alat', 'alat', 1.00, NULL, 480000.00, 480000.00, '2025-10-23', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96EMCWN3CSM6KHR01JA6H1J.jpg', NULL, '2025-11-03 20:30:08', '2025-11-03 20:30:08'),
(128, 17, 10, 'Alat', 'Alat', 'alat', 1.00, NULL, 152000.00, 152000.00, '2025-11-04', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96EN6DMMJF2CQA7HGX28XJA.jpg', NULL, '2025-11-03 20:30:34', '2025-11-03 20:30:34'),
(129, 17, 10, 'Alat', 'Alat', 'alat', 1.00, NULL, 1950014.00, 1950014.00, '2025-10-23', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96EP6JB485687347H56Z657.jpg', NULL, '2025-11-03 20:31:07', '2025-11-03 20:31:07'),
(130, 17, 10, 'Bor Holsow', 'Bor Holsow', 'bor', 1.00, NULL, 169698.00, 169698.00, '2025-11-01', 'Tokopedia', NULL, 'transfer', 'approved', 'expense-files/01K96EQXPTKYSGDCKM2K0JEWK6.jpg', NULL, '2025-11-03 20:32:03', '2025-11-03 20:32:03'),
(131, 17, 10, 'Coring', 'Coring', 'coring', 1.00, NULL, 1050000.00, 1050000.00, '2025-10-30', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96ETYAJSX14P37P6JNCNESQ.jpg', NULL, '2025-11-03 20:33:42', '2025-11-03 20:33:42'),
(132, 17, 9, 'Dynabolt', 'Dynabolt', 'dynabolt', 1.00, NULL, 476000.00, 476000.00, '2025-10-31', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96EX2PRFAZJ9TTNSZY3K3BN.jpg', NULL, '2025-11-03 20:34:52', '2025-11-03 20:34:52'),
(133, 17, 9, 'Dynabolt', 'Dynabolt', 'dynabolt', 1.00, NULL, 357000.00, 357000.00, '2025-10-25', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96EYGZ8Y1499VTRDGY40T4A.jpg', NULL, '2025-11-03 20:35:40', '2025-11-03 20:35:40'),
(134, 17, 12, 'Ganti oli dan ban kijang', 'Ganti oli dan ban kijang', 'ganti', 1.00, NULL, 930000.00, 930000.00, '2025-10-25', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96F02YSKPDQN7PHWQAZAH17.jpg', NULL, '2025-11-03 20:36:31', '2025-11-03 20:36:31'),
(135, 17, 12, 'Kas', 'Kas', 'kas', 1.00, NULL, 500000.00, 500000.00, '2025-10-31', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96F21Z1YDM3SNPGD3X66915.jpg', NULL, '2025-11-03 20:37:35', '2025-11-03 20:37:35'),
(136, 17, 11, 'Kontrakan', 'Kontrakan', 'kontrakan', 1.00, NULL, 900000.00, 900000.00, '2025-10-30', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96F3PF6AJVRAEPNRJW94C14.jpg', NULL, '2025-11-03 20:38:29', '2025-11-03 20:38:29'),
(137, 17, 12, 'Lalamove UNP', 'Lalamove UNP', 'lalamove', 1.00, NULL, 100000.00, 100000.00, '2025-10-25', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96F6D8T8BRVMQ079V00TQWJ.jpg', NULL, '2025-11-03 20:39:58', '2025-11-03 20:39:58'),
(138, 17, 12, 'Lalamove UNP (2)', 'Lalamove UNP (2)', 'lalamove', 1.00, NULL, 125000.00, 125000.00, '2025-10-25', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96F9K9HZ4EHFGQ3P0CX7V7N.jpg', NULL, '2025-11-03 20:41:43', '2025-11-03 20:41:43'),
(139, 17, 9, 'Lampu', 'Lampu', 'lampu', 1.00, NULL, 488000.00, 488000.00, '2025-10-27', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96FBJMW0F3Z1F7DV8555AB8.jpg', NULL, '2025-11-03 20:42:47', '2025-11-03 20:42:47'),
(140, 17, 9, 'MCB', 'MCB', 'mcb', 1.00, NULL, 319000.00, 319000.00, '2025-10-23', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96FEH2R0VPZN0G7NKD43MR0.jpg', NULL, '2025-11-03 20:44:24', '2025-11-03 20:44:24'),
(141, 17, 9, 'Pertalite dan kuas', 'Pertalite dan kuas', 'pertalite', 1.00, NULL, 142000.00, 142000.00, '2025-10-27', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96FHE7TFW1N7R5YP0JES5BE.jpg', NULL, '2025-11-03 20:46:00', '2025-11-03 20:46:00'),
(142, 17, 9, 'Pipa', 'Pipa', 'pipa', 1.00, NULL, 135642999.00, 135642999.00, '2025-10-31', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96FKABA0PJVFMJP2X4QMHJW.jpg', NULL, '2025-11-03 20:47:01', '2025-11-03 20:47:01'),
(143, 17, 10, 'Terpal, Helm dan Rompi', 'Terpal, Helm dan Rompi', 'terpal', 1.00, NULL, 385000.00, 385000.00, '2025-10-25', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96FNE1JMSABC72HHJ8SG2S6.jpg', NULL, '2025-11-03 20:48:10', '2025-11-03 20:48:10'),
(144, 17, 12, 'Tiki bor', 'Tiki bor', 'tiki', 1.00, NULL, 48000.00, 48000.00, '2025-10-27', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96FQ99CR9H20J04HK694R3X.jpg', NULL, '2025-11-03 20:49:11', '2025-11-03 20:49:11'),
(145, 17, 9, 'Tiner dan cat', 'Tiner dan cat', 'tiner', 1.00, NULL, 2097000.00, 2097000.00, '2025-10-24', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96FT239XT13VN18YVT5QT44.jpg', NULL, '2025-11-03 20:50:42', '2025-11-03 20:50:42'),
(146, 17, 12, 'Transport dan Bon', 'Transport dan Bon', 'transport', 1.00, NULL, 3000000.00, 3000000.00, '2025-10-26', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96FW07PX5ZKWK7B0GB0MWC1.jpg', NULL, '2025-11-03 20:51:46', '2025-11-03 20:51:46'),
(147, 17, 9, 'Ubolt', 'Ubolt', 'ubolt', 1.00, NULL, 400000.00, 400000.00, '2025-10-27', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96FY7V3F19P3VZYMZ8XGRRF.jpg', NULL, '2025-11-03 20:52:59', '2025-11-03 20:52:59'),
(148, 17, 9, 'UNP', 'UNP', 'unp', 1.00, NULL, 4531500.00, 4531500.00, '2025-10-29', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96G0NDEGHDW048ECPA8X3B6.jpg', NULL, '2025-11-03 20:54:18', '2025-11-03 20:54:18'),
(149, 17, 9, 'UNP (2)', 'UNP (2)', 'unp', 1.00, NULL, 3950000.00, 3950000.00, '2025-10-25', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96G1ZSZY453WTNNMNPGA5TT.jpg', NULL, '2025-11-03 20:55:02', '2025-11-03 20:55:02'),
(150, 17, 9, 'Dynaset', 'Dynaset', 'dynaset', 1.00, NULL, 287100.00, 287100.00, '2025-10-23', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96G3S6159WA2WH1EMWANXFJ.jpg', NULL, '2025-11-03 20:56:01', '2025-11-03 20:56:01'),
(151, 17, 9, 'Dynaset', 'Dynaset', 'dynaset', 1.00, NULL, 289000.00, 289000.00, '2025-10-23', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96G573DJRHZKB7XJ0B3QX8A.jpg', NULL, '2025-11-03 20:56:48', '2025-11-03 20:56:48'),
(152, 17, 9, 'Longdrat', 'Longdrat', 'longdrat', 1.00, NULL, 220000.00, 220000.00, '2025-10-25', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96G6S4V70CEQ3PXK904Y8FH.jpg', NULL, '2025-11-03 20:57:39', '2025-11-03 20:57:39'),
(153, 17, 9, 'Longdrat (2)', 'Longdrat (2)', 'longdrat', 1.00, NULL, 815000.00, 815000.00, '2025-10-23', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96G89CMNNZ8Z1F1YBE1M3MB.jpg', NULL, '2025-11-03 20:58:28', '2025-11-03 20:58:28'),
(154, 17, 12, 'Oli Pak Budi', 'Oli Pak Budi', 'oli', 1.00, NULL, 400000.00, 400000.00, '2025-10-23', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96GAR2WFKB00JK17FGS04V8.jpg', NULL, '2025-11-03 20:59:49', '2025-11-03 20:59:49'),
(155, 18, 11, 'Kontrakan', 'Kontrakan', 'kontrakan', 1.00, NULL, 1000000.00, 1000000.00, '2025-10-27', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96GETBV6EDTDC9314H9PJSY.jpg', NULL, '2025-11-03 21:02:02', '2025-11-03 21:02:02'),
(156, 18, 11, 'Mess', 'Mess', 'mess', 1.00, NULL, 1400000.00, 1400000.00, '2025-10-31', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96GGA81BCTDHKX5QSRC104N.jpg', NULL, '2025-11-03 21:02:51', '2025-11-03 21:02:51'),
(157, 18, 11, 'Gaji Pak Arie S', 'Gaji Pak Arie S', 'gaji', 1.00, NULL, 1484615.00, 1484615.00, '2025-11-01', NULL, NULL, 'transfer', 'approved', NULL, NULL, '2025-11-03 21:03:47', '2025-11-03 21:03:47'),
(158, 18, 12, 'KAS', 'KAS', 'kas', 1.00, NULL, 300000.00, 300000.00, '2025-10-27', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96GKPQNYCRYCFDAYQVXEAB8.jpg', NULL, '2025-11-03 21:04:42', '2025-11-03 21:04:42'),
(159, 18, 10, 'ATK', 'ATK', 'atk', 1.00, NULL, 69000.00, 69000.00, '2025-10-29', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96GNQ7BPYR2A1DK58WFYWCZ.jpg', NULL, '2025-11-03 21:05:48', '2025-11-03 21:05:48'),
(160, 18, 12, 'Konusmsi dan crane', 'Konusmsi dan crane', 'konsumsi', 1.00, NULL, 200000.00, 200000.00, '2025-11-04', NULL, NULL, 'transfer', 'approved', 'expense-files/01K96GQAGHWW394MXBQMW9BR66.jpg', NULL, '2025-11-03 21:06:41', '2025-11-03 21:06:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `expense_categories`
--

INSERT INTO `expense_categories` (`id`, `category_name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Material Bangunan', 'Pembelian material seperti semen, pasir, batu, besi, dll', '2025-10-15 04:06:23', '2025-10-15 04:06:23'),
(2, 'Tenaga Kerja', 'Upah tukang, mandor, dan pekerja lapangan', '2025-10-15 04:06:23', '2025-10-15 04:06:23'),
(3, 'Peralatan & Sewa', 'Sewa alat berat, scaffolding, concrete pump, dll', '2025-10-15 04:06:23', '2025-10-15 04:06:23'),
(4, 'Transportasi', 'Biaya pengiriman material dan transportasi', '2025-10-15 04:06:23', '2025-10-15 04:06:23'),
(5, 'Listrik & Air', 'Biaya utilitas untuk proyek', '2025-10-15 04:06:23', '2025-10-15 04:06:23'),
(6, 'Administrasi', 'Biaya perizinan, dokumentasi, dan administrasi', '2025-10-15 04:06:23', '2025-10-15 04:06:23'),
(7, 'Subkontraktor', 'Pembayaran ke subkontraktor khusus', '2025-10-15 04:06:23', '2025-10-15 04:06:23'),
(8, 'Konsumsi', 'Makan dan minum untuk pekerja', '2025-10-15 04:06:23', '2025-10-15 04:06:23'),
(9, 'Material', 'Pembelian material bangunan seperti semen, pasir, batu, besi, dll', '2025-10-16 23:27:31', '2025-10-16 23:27:31'),
(10, 'Alat Kerja', 'Pembelian dan sewa alat kerja, alat berat, scaffolding, concrete pump, dll', '2025-10-16 23:27:31', '2025-10-16 23:27:31'),
(11, 'Upah Pekerja', 'Upah tukang, mandor, dan pekerja lapangan', '2025-10-16 23:27:31', '2025-10-16 23:27:31'),
(12, 'Operasional', 'Biaya operasional seperti transportasi, listrik, air, konsumsi, dll', '2025-10-16 23:27:31', '2025-10-16 23:27:31'),
(13, 'Tambahan', 'Biaya tambahan lainnya seperti administrasi, perizinan, dokumentasi, dll', '2025-10-16 23:27:31', '2025-10-16 23:27:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `exports`
--

CREATE TABLE `exports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `exporter` varchar(255) NOT NULL,
  `total_rows` int(11) NOT NULL DEFAULT 0,
  `processed_rows` int(11) NOT NULL DEFAULT 0,
  `successful_rows` int(11) NOT NULL DEFAULT 0,
  `file_disk` varchar(255) NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `exports`
--

INSERT INTO `exports` (`id`, `user_id`, `exporter`, `total_rows`, `processed_rows`, `successful_rows`, `file_disk`, `file_name`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'App\\Filament\\Exports\\IncomeExporter', 39, 39, 39, 'local', 'pemasukan-2025-10-17-150928', '2025-10-18 02:29:30', '2025-10-17 08:09:28', '2025-10-18 02:29:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `export_rows`
--

CREATE TABLE `export_rows` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `export_id` bigint(20) UNSIGNED NOT NULL,
  `data` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_import_rows`
--

CREATE TABLE `failed_import_rows` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `data` varchar(255) NOT NULL,
  `validation_error` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `failed_jobs`
--

INSERT INTO `failed_jobs` (`id`, `uuid`, `connection`, `queue`, `payload`, `exception`, `failed_at`) VALUES
(1, '2a1b4bbc-3dfc-4e7f-b557-15f93f7c2339', 'database', 'default', '{\"uuid\":\"2a1b4bbc-3dfc-4e7f-b557-15f93f7c2339\",\"displayName\":\"Filament\\\\Notifications\\\\DatabaseNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:1;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"Filament\\\\Notifications\\\\DatabaseNotification\\\":2:{s:4:\\\"data\\\";a:11:{s:7:\\\"actions\\\";a:1:{i:0;a:22:{s:4:\\\"name\\\";s:13:\\\"download_xlsx\\\";s:5:\\\"color\\\";N;s:5:\\\"event\\\";N;s:9:\\\"eventData\\\";a:0:{}s:17:\\\"dispatchDirection\\\";b:0;s:19:\\\"dispatchToComponent\\\";N;s:15:\\\"extraAttributes\\\";a:0:{}s:4:\\\"icon\\\";N;s:12:\\\"iconPosition\\\";E:42:\\\"Filament\\\\Support\\\\Enums\\\\IconPosition:Before\\\";s:8:\\\"iconSize\\\";N;s:10:\\\"isOutlined\\\";b:0;s:10:\\\"isDisabled\\\";b:0;s:5:\\\"label\\\";s:11:\\\"Unduh .xlsx\\\";s:11:\\\"shouldClose\\\";b:0;s:16:\\\"shouldMarkAsRead\\\";b:1;s:18:\\\"shouldMarkAsUnread\\\";b:0;s:21:\\\"shouldOpenUrlInNewTab\\\";b:1;s:15:\\\"shouldPostToUrl\\\";b:0;s:4:\\\"size\\\";E:33:\\\"Filament\\\\Support\\\\Enums\\\\Size:Small\\\";s:7:\\\"tooltip\\\";N;s:3:\\\"url\\\";s:129:\\\"\\/filament\\/exports\\/1\\/download?authGuard=web&format=xlsx&signature=2ccff86e3bf4a2fd5da0965bbeef389c52fef42f126db4b0fcc742a37b3f5f3d\\\";s:4:\\\"view\\\";s:25:\\\"filament::components.link\\\";}}s:4:\\\"body\\\";s:53:\\\"Export pemasukan selesai! 39 data berhasil di-export.\\\";s:5:\\\"color\\\";N;s:8:\\\"duration\\\";s:10:\\\"persistent\\\";s:4:\\\"icon\\\";s:23:\\\"heroicon-o-check-circle\\\";s:9:\\\"iconColor\\\";s:7:\\\"success\\\";s:6:\\\"status\\\";s:7:\\\"success\\\";s:5:\\\"title\\\";s:14:\\\"Ekspor selesai\\\";s:4:\\\"view\\\";N;s:8:\\\"viewData\\\";a:0:{}s:6:\\\"format\\\";s:8:\\\"filament\\\";}s:2:\\\"id\\\";s:36:\\\"d04b7c2c-4a4f-4b84-ba30-d93a91118e01\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\"},\"createdAt\":1760779770,\"delay\":null}', 'PDOException: SQLSTATE[42S02]: Base table or view not found: 1146 Table \'e_project.notifications\' doesn\'t exist in /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/MySqlConnection.php:47\nStack trace:\n#0 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/MySqlConnection.php(47): PDO->prepare(\'insert into `no...\')\n#1 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Connection.php(811): Illuminate\\Database\\MySqlConnection->Illuminate\\Database\\{closure}(\'insert into `no...\', Array)\n#2 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Connection.php(778): Illuminate\\Database\\Connection->runQueryCallback(\'insert into `no...\', Array, Object(Closure))\n#3 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/MySqlConnection.php(42): Illuminate\\Database\\Connection->run(\'insert into `no...\', Array, Object(Closure))\n#4 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Query/Builder.php(3804): Illuminate\\Database\\MySqlConnection->insert(\'insert into `no...\', Array)\n#5 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Builder.php(2235): Illuminate\\Database\\Query\\Builder->insert(Array)\n#6 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php(1412): Illuminate\\Database\\Eloquent\\Builder->__call(\'insert\', Array)\n#7 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php(1240): Illuminate\\Database\\Eloquent\\Model->performInsert(Object(Illuminate\\Database\\Eloquent\\Builder))\n#8 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Relations/HasOneOrMany.php(370): Illuminate\\Database\\Eloquent\\Model->save()\n#9 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Support/helpers.php(390): Illuminate\\Database\\Eloquent\\Relations\\HasOneOrMany->Illuminate\\Database\\Eloquent\\Relations\\{closure}(Object(Illuminate\\Notifications\\DatabaseNotification))\n#10 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Relations/HasOneOrMany.php(367): tap(Object(Illuminate\\Notifications\\DatabaseNotification), Object(Closure))\n#11 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Notifications/Channels/DatabaseChannel.php(19): Illuminate\\Database\\Eloquent\\Relations\\HasOneOrMany->create(Array)\n#12 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Notifications/NotificationSender.php(163): Illuminate\\Notifications\\Channels\\DatabaseChannel->send(Object(App\\Models\\User), Object(Filament\\Notifications\\DatabaseNotification))\n#13 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Notifications/NotificationSender.php(118): Illuminate\\Notifications\\NotificationSender->sendToNotifiable(Object(App\\Models\\User), \'946dbb8d-4086-4...\', Object(Filament\\Notifications\\DatabaseNotification), \'database\')\n#14 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Support/Traits/Localizable.php(19): Illuminate\\Notifications\\NotificationSender->Illuminate\\Notifications\\{closure}()\n#15 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Notifications/NotificationSender.php(113): Illuminate\\Notifications\\NotificationSender->withLocale(NULL, Object(Closure))\n#16 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Notifications/ChannelManager.php(54): Illuminate\\Notifications\\NotificationSender->sendNow(Object(Illuminate\\Database\\Eloquent\\Collection), Object(Filament\\Notifications\\DatabaseNotification), Array)\n#17 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Notifications/SendQueuedNotifications.php(118): Illuminate\\Notifications\\ChannelManager->sendNow(Object(Illuminate\\Database\\Eloquent\\Collection), Object(Filament\\Notifications\\DatabaseNotification), Array)\n#18 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(36): Illuminate\\Notifications\\SendQueuedNotifications->handle(Object(Illuminate\\Notifications\\ChannelManager))\n#19 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/Util.php(43): Illuminate\\Container\\BoundMethod::Illuminate\\Container\\{closure}()\n#20 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#21 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#22 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/Container.php(836): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#23 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Bus/Dispatcher.php(129): Illuminate\\Container\\Container->call(Array)\n#24 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(180): Illuminate\\Bus\\Dispatcher->Illuminate\\Bus\\{closure}(Object(Illuminate\\Notifications\\SendQueuedNotifications))\n#25 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(Illuminate\\Notifications\\SendQueuedNotifications))\n#26 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Bus/Dispatcher.php(133): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#27 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(134): Illuminate\\Bus\\Dispatcher->dispatchNow(Object(Illuminate\\Notifications\\SendQueuedNotifications), false)\n#28 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->Illuminate\\Queue\\{closure}(Object(Illuminate\\Notifications\\SendQueuedNotifications))\n#29 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(Illuminate\\Notifications\\SendQueuedNotifications))\n#30 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(127): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#31 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(68): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Notifications\\SendQueuedNotifications))\n#32 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/Jobs/Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Array)\n#33 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/Worker.php(451): Illuminate\\Queue\\Jobs\\Job->fire()\n#34 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/Worker.php(401): Illuminate\\Queue\\Worker->process(\'database\', Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Queue\\WorkerOptions))\n#35 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/Worker.php(344): Illuminate\\Queue\\Worker->runJob(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), \'database\', Object(Illuminate\\Queue\\WorkerOptions))\n#36 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/Console/WorkCommand.php(148): Illuminate\\Queue\\Worker->runNextJob(\'database\', \'default\', Object(Illuminate\\Queue\\WorkerOptions))\n#37 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/Console/WorkCommand.php(131): Illuminate\\Queue\\Console\\WorkCommand->runWorker(\'database\', \'default\')\n#38 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()\n#39 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/Util.php(43): Illuminate\\Container\\BoundMethod::Illuminate\\Container\\{closure}()\n#40 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#41 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#42 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/Container.php(836): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#43 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Console/Command.php(211): Illuminate\\Container\\Container->call(Array)\n#44 /Applications/laravel/e-project/vendor/symfony/console/Command/Command.php(318): Illuminate\\Console\\Command->execute(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#45 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Console/Command.php(180): Symfony\\Component\\Console\\Command\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#46 /Applications/laravel/e-project/vendor/symfony/console/Application.php(1110): Illuminate\\Console\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#47 /Applications/laravel/e-project/vendor/symfony/console/Application.php(359): Symfony\\Component\\Console\\Application->doRunCommand(Object(Illuminate\\Queue\\Console\\WorkCommand), Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#48 /Applications/laravel/e-project/vendor/symfony/console/Application.php(194): Symfony\\Component\\Console\\Application->doRun(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#49 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Foundation/Console/Kernel.php(197): Symfony\\Component\\Console\\Application->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#50 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Foundation/Application.php(1235): Illuminate\\Foundation\\Console\\Kernel->handle(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#51 /Applications/laravel/e-project/artisan(16): Illuminate\\Foundation\\Application->handleCommand(Object(Symfony\\Component\\Console\\Input\\ArgvInput))\n#52 {main}\n\nNext Illuminate\\Database\\QueryException: SQLSTATE[42S02]: Base table or view not found: 1146 Table \'e_project.notifications\' doesn\'t exist (Connection: mysql, SQL: insert into `notifications` (`id`, `type`, `data`, `read_at`, `notifiable_id`, `notifiable_type`, `updated_at`, `created_at`) values (d04b7c2c-4a4f-4b84-ba30-d93a91118e01, Filament\\Notifications\\DatabaseNotification, {\"actions\":[{\"name\":\"download_xlsx\",\"color\":null,\"event\":null,\"eventData\":[],\"dispatchDirection\":false,\"dispatchToComponent\":null,\"extraAttributes\":[],\"icon\":null,\"iconPosition\":\"before\",\"iconSize\":null,\"isOutlined\":false,\"isDisabled\":false,\"label\":\"Unduh .xlsx\",\"shouldClose\":false,\"shouldMarkAsRead\":true,\"shouldMarkAsUnread\":false,\"shouldOpenUrlInNewTab\":true,\"shouldPostToUrl\":false,\"size\":\"sm\",\"tooltip\":null,\"url\":\"\\/filament\\/exports\\/1\\/download?authGuard=web&format=xlsx&signature=2ccff86e3bf4a2fd5da0965bbeef389c52fef42f126db4b0fcc742a37b3f5f3d\",\"view\":\"filament::components.link\"}],\"body\":\"Export pemasukan selesai! 39 data berhasil di-export.\",\"color\":null,\"duration\":\"persistent\",\"icon\":\"heroicon-o-check-circle\",\"iconColor\":\"success\",\"status\":\"success\",\"title\":\"Ekspor selesai\",\"view\":null,\"viewData\":[],\"format\":\"filament\"}, ?, 1, App\\Models\\User, 2025-10-18 09:29:30, 2025-10-18 09:29:30)) in /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Connection.php:824\nStack trace:\n#0 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Connection.php(778): Illuminate\\Database\\Connection->runQueryCallback(\'insert into `no...\', Array, Object(Closure))\n#1 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/MySqlConnection.php(42): Illuminate\\Database\\Connection->run(\'insert into `no...\', Array, Object(Closure))\n#2 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Query/Builder.php(3804): Illuminate\\Database\\MySqlConnection->insert(\'insert into `no...\', Array)\n#3 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Builder.php(2235): Illuminate\\Database\\Query\\Builder->insert(Array)\n#4 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php(1412): Illuminate\\Database\\Eloquent\\Builder->__call(\'insert\', Array)\n#5 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php(1240): Illuminate\\Database\\Eloquent\\Model->performInsert(Object(Illuminate\\Database\\Eloquent\\Builder))\n#6 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Relations/HasOneOrMany.php(370): Illuminate\\Database\\Eloquent\\Model->save()\n#7 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Support/helpers.php(390): Illuminate\\Database\\Eloquent\\Relations\\HasOneOrMany->Illuminate\\Database\\Eloquent\\Relations\\{closure}(Object(Illuminate\\Notifications\\DatabaseNotification))\n#8 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Relations/HasOneOrMany.php(367): tap(Object(Illuminate\\Notifications\\DatabaseNotification), Object(Closure))\n#9 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Notifications/Channels/DatabaseChannel.php(19): Illuminate\\Database\\Eloquent\\Relations\\HasOneOrMany->create(Array)\n#10 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Notifications/NotificationSender.php(163): Illuminate\\Notifications\\Channels\\DatabaseChannel->send(Object(App\\Models\\User), Object(Filament\\Notifications\\DatabaseNotification))\n#11 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Notifications/NotificationSender.php(118): Illuminate\\Notifications\\NotificationSender->sendToNotifiable(Object(App\\Models\\User), \'946dbb8d-4086-4...\', Object(Filament\\Notifications\\DatabaseNotification), \'database\')\n#12 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Support/Traits/Localizable.php(19): Illuminate\\Notifications\\NotificationSender->Illuminate\\Notifications\\{closure}()\n#13 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Notifications/NotificationSender.php(113): Illuminate\\Notifications\\NotificationSender->withLocale(NULL, Object(Closure))\n#14 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Notifications/ChannelManager.php(54): Illuminate\\Notifications\\NotificationSender->sendNow(Object(Illuminate\\Database\\Eloquent\\Collection), Object(Filament\\Notifications\\DatabaseNotification), Array)\n#15 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Notifications/SendQueuedNotifications.php(118): Illuminate\\Notifications\\ChannelManager->sendNow(Object(Illuminate\\Database\\Eloquent\\Collection), Object(Filament\\Notifications\\DatabaseNotification), Array)\n#16 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(36): Illuminate\\Notifications\\SendQueuedNotifications->handle(Object(Illuminate\\Notifications\\ChannelManager))\n#17 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/Util.php(43): Illuminate\\Container\\BoundMethod::Illuminate\\Container\\{closure}()\n#18 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#19 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#20 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/Container.php(836): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#21 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Bus/Dispatcher.php(129): Illuminate\\Container\\Container->call(Array)\n#22 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(180): Illuminate\\Bus\\Dispatcher->Illuminate\\Bus\\{closure}(Object(Illuminate\\Notifications\\SendQueuedNotifications))\n#23 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(Illuminate\\Notifications\\SendQueuedNotifications))\n#24 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Bus/Dispatcher.php(133): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#25 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(134): Illuminate\\Bus\\Dispatcher->dispatchNow(Object(Illuminate\\Notifications\\SendQueuedNotifications), false)\n#26 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->Illuminate\\Queue\\{closure}(Object(Illuminate\\Notifications\\SendQueuedNotifications))\n#27 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(Illuminate\\Notifications\\SendQueuedNotifications))\n#28 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(127): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#29 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(68): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Notifications\\SendQueuedNotifications))\n#30 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/Jobs/Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Array)\n#31 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/Worker.php(451): Illuminate\\Queue\\Jobs\\Job->fire()\n#32 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/Worker.php(401): Illuminate\\Queue\\Worker->process(\'database\', Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Queue\\WorkerOptions))\n#33 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/Worker.php(344): Illuminate\\Queue\\Worker->runJob(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), \'database\', Object(Illuminate\\Queue\\WorkerOptions))\n#34 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/Console/WorkCommand.php(148): Illuminate\\Queue\\Worker->runNextJob(\'database\', \'default\', Object(Illuminate\\Queue\\WorkerOptions))\n#35 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Queue/Console/WorkCommand.php(131): Illuminate\\Queue\\Console\\WorkCommand->runWorker(\'database\', \'default\')\n#36 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()\n#37 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/Util.php(43): Illuminate\\Container\\BoundMethod::Illuminate\\Container\\{closure}()\n#38 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#39 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#40 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Container/Container.php(836): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#41 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Console/Command.php(211): Illuminate\\Container\\Container->call(Array)\n#42 /Applications/laravel/e-project/vendor/symfony/console/Command/Command.php(318): Illuminate\\Console\\Command->execute(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#43 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Console/Command.php(180): Symfony\\Component\\Console\\Command\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#44 /Applications/laravel/e-project/vendor/symfony/console/Application.php(1110): Illuminate\\Console\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#45 /Applications/laravel/e-project/vendor/symfony/console/Application.php(359): Symfony\\Component\\Console\\Application->doRunCommand(Object(Illuminate\\Queue\\Console\\WorkCommand), Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#46 /Applications/laravel/e-project/vendor/symfony/console/Application.php(194): Symfony\\Component\\Console\\Application->doRun(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#47 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Foundation/Console/Kernel.php(197): Symfony\\Component\\Console\\Application->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#48 /Applications/laravel/e-project/vendor/laravel/framework/src/Illuminate/Foundation/Application.php(1235): Illuminate\\Foundation\\Console\\Kernel->handle(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#49 /Applications/laravel/e-project/artisan(16): Illuminate\\Foundation\\Application->handleCommand(Object(Symfony\\Component\\Console\\Input\\ArgvInput))\n#50 {main}', '2025-10-18 02:29:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `incomes`
--

CREATE TABLE `incomes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('progress','pencairan') DEFAULT 'progress',
  `item_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `quantity` decimal(10,2) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `unit_price` decimal(15,2) DEFAULT NULL,
  `amount` decimal(15,2) DEFAULT NULL,
  `income_date` date DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `income_source` varchar(255) DEFAULT NULL,
  `status` enum('pending','received') NOT NULL DEFAULT 'received',
  `file_path` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `income_disbursements`
--

CREATE TABLE `income_disbursements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit` varchar(50) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `income_date` date NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `income_source` varchar(255) DEFAULT NULL,
  `status` enum('pending','received') NOT NULL DEFAULT 'received',
  `file_path` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `income_progresses`
--

CREATE TABLE `income_progresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit` varchar(50) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `income_date` date NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `income_source` varchar(255) DEFAULT NULL,
  `status` enum('pending','received') NOT NULL DEFAULT 'received',
  `file_path` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `job_batches`
--

INSERT INTO `job_batches` (`id`, `name`, `total_jobs`, `pending_jobs`, `failed_jobs`, `failed_job_ids`, `options`, `cancelled_at`, `created_at`, `finished_at`) VALUES
('a022cfe1-c45a-4f08-97bb-d10b5eb3f027', '', 2, 0, 0, '[]', 'a:2:{s:13:\"allowFailures\";b:1;s:7:\"finally\";a:1:{i:0;O:47:\"Laravel\\SerializableClosure\\SerializableClosure\":1:{s:12:\"serializable\";O:46:\"Laravel\\SerializableClosure\\Serializers\\Signed\":2:{s:12:\"serializable\";s:6805:\"O:46:\"Laravel\\SerializableClosure\\Serializers\\Native\":5:{s:3:\"use\";a:1:{s:4:\"next\";O:44:\"Filament\\Actions\\Exports\\Jobs\\CreateXlsxFile\":6:{s:11:\"\0*\0exporter\";O:35:\"App\\Filament\\Exports\\IncomeExporter\":3:{s:9:\"\0*\0export\";O:38:\"Filament\\Actions\\Exports\\Models\\Export\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";N;s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:1;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:7:\"user_id\";i:1;s:8:\"exporter\";s:35:\"App\\Filament\\Exports\\IncomeExporter\";s:10:\"total_rows\";i:39;s:9:\"file_disk\";s:5:\"local\";s:10:\"updated_at\";s:19:\"2025-10-17 15:09:28\";s:10:\"created_at\";s:19:\"2025-10-17 15:09:28\";s:2:\"id\";i:1;s:9:\"file_name\";s:27:\"pemasukan-2025-10-17-150928\";}s:11:\"\0*\0original\";a:8:{s:7:\"user_id\";i:1;s:8:\"exporter\";s:35:\"App\\Filament\\Exports\\IncomeExporter\";s:10:\"total_rows\";i:39;s:9:\"file_disk\";s:5:\"local\";s:10:\"updated_at\";s:19:\"2025-10-17 15:09:28\";s:10:\"created_at\";s:19:\"2025-10-17 15:09:28\";s:2:\"id\";i:1;s:9:\"file_name\";s:27:\"pemasukan-2025-10-17-150928\";}s:10:\"\0*\0changes\";a:1:{s:9:\"file_name\";s:27:\"pemasukan-2025-10-17-150928\";}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:4:{s:12:\"completed_at\";s:9:\"timestamp\";s:14:\"processed_rows\";s:7:\"integer\";s:10:\"total_rows\";s:7:\"integer\";s:15:\"successful_rows\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}s:12:\"\0*\0columnMap\";a:13:{s:20:\"project.project_name\";s:6:\"Proyek\";s:20:\"project.project_code\";s:11:\"Kode Proyek\";s:9:\"item_name\";s:9:\"Nama Item\";s:11:\"description\";s:9:\"Deskripsi\";s:13:\"income_source\";s:16:\"Sumber Pemasukan\";s:8:\"quantity\";s:9:\"Kuantitas\";s:4:\"unit\";s:6:\"Satuan\";s:10:\"unit_price\";s:12:\"Harga Satuan\";s:6:\"amount\";s:5:\"Total\";s:11:\"income_date\";s:17:\"Tanggal Pemasukan\";s:14:\"payment_method\";s:17:\"Metode Pembayaran\";s:6:\"status\";s:6:\"Status\";s:5:\"notes\";s:7:\"Catatan\";}s:10:\"\0*\0options\";a:0:{}}s:9:\"\0*\0export\";O:45:\"Illuminate\\Contracts\\Database\\ModelIdentifier\":5:{s:5:\"class\";s:38:\"Filament\\Actions\\Exports\\Models\\Export\";s:2:\"id\";i:1;s:9:\"relations\";a:0:{}s:10:\"connection\";s:5:\"mysql\";s:15:\"collectionClass\";N;}s:12:\"\0*\0columnMap\";a:13:{s:20:\"project.project_name\";s:6:\"Proyek\";s:20:\"project.project_code\";s:11:\"Kode Proyek\";s:9:\"item_name\";s:9:\"Nama Item\";s:11:\"description\";s:9:\"Deskripsi\";s:13:\"income_source\";s:16:\"Sumber Pemasukan\";s:8:\"quantity\";s:9:\"Kuantitas\";s:4:\"unit\";s:6:\"Satuan\";s:10:\"unit_price\";s:12:\"Harga Satuan\";s:6:\"amount\";s:5:\"Total\";s:11:\"income_date\";s:17:\"Tanggal Pemasukan\";s:14:\"payment_method\";s:17:\"Metode Pembayaran\";s:6:\"status\";s:6:\"Status\";s:5:\"notes\";s:7:\"Catatan\";}s:10:\"\0*\0options\";a:0:{}s:7:\"chained\";a:1:{i:0;s:3184:\"O:46:\"Filament\\Actions\\Exports\\Jobs\\ExportCompletion\":6:{s:11:\"\0*\0exporter\";O:35:\"App\\Filament\\Exports\\IncomeExporter\":3:{s:9:\"\0*\0export\";O:38:\"Filament\\Actions\\Exports\\Models\\Export\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";N;s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:1;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:7:\"user_id\";i:1;s:8:\"exporter\";s:35:\"App\\Filament\\Exports\\IncomeExporter\";s:10:\"total_rows\";i:39;s:9:\"file_disk\";s:5:\"local\";s:10:\"updated_at\";s:19:\"2025-10-17 15:09:28\";s:10:\"created_at\";s:19:\"2025-10-17 15:09:28\";s:2:\"id\";i:1;s:9:\"file_name\";s:27:\"pemasukan-2025-10-17-150928\";}s:11:\"\0*\0original\";a:8:{s:7:\"user_id\";i:1;s:8:\"exporter\";s:35:\"App\\Filament\\Exports\\IncomeExporter\";s:10:\"total_rows\";i:39;s:9:\"file_disk\";s:5:\"local\";s:10:\"updated_at\";s:19:\"2025-10-17 15:09:28\";s:10:\"created_at\";s:19:\"2025-10-17 15:09:28\";s:2:\"id\";i:1;s:9:\"file_name\";s:27:\"pemasukan-2025-10-17-150928\";}s:10:\"\0*\0changes\";a:1:{s:9:\"file_name\";s:27:\"pemasukan-2025-10-17-150928\";}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:4:{s:12:\"completed_at\";s:9:\"timestamp\";s:14:\"processed_rows\";s:7:\"integer\";s:10:\"total_rows\";s:7:\"integer\";s:15:\"successful_rows\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}s:12:\"\0*\0columnMap\";a:13:{s:20:\"project.project_name\";s:6:\"Proyek\";s:20:\"project.project_code\";s:11:\"Kode Proyek\";s:9:\"item_name\";s:9:\"Nama Item\";s:11:\"description\";s:9:\"Deskripsi\";s:13:\"income_source\";s:16:\"Sumber Pemasukan\";s:8:\"quantity\";s:9:\"Kuantitas\";s:4:\"unit\";s:6:\"Satuan\";s:10:\"unit_price\";s:12:\"Harga Satuan\";s:6:\"amount\";s:5:\"Total\";s:11:\"income_date\";s:17:\"Tanggal Pemasukan\";s:14:\"payment_method\";s:17:\"Metode Pembayaran\";s:6:\"status\";s:6:\"Status\";s:5:\"notes\";s:7:\"Catatan\";}s:10:\"\0*\0options\";a:0:{}}s:9:\"\0*\0export\";O:45:\"Illuminate\\Contracts\\Database\\ModelIdentifier\":5:{s:5:\"class\";s:38:\"Filament\\Actions\\Exports\\Models\\Export\";s:2:\"id\";i:1;s:9:\"relations\";a:0:{}s:10:\"connection\";s:5:\"mysql\";s:15:\"collectionClass\";N;}s:12:\"\0*\0columnMap\";a:13:{s:20:\"project.project_name\";s:6:\"Proyek\";s:20:\"project.project_code\";s:11:\"Kode Proyek\";s:9:\"item_name\";s:9:\"Nama Item\";s:11:\"description\";s:9:\"Deskripsi\";s:13:\"income_source\";s:16:\"Sumber Pemasukan\";s:8:\"quantity\";s:9:\"Kuantitas\";s:4:\"unit\";s:6:\"Satuan\";s:10:\"unit_price\";s:12:\"Harga Satuan\";s:6:\"amount\";s:5:\"Total\";s:11:\"income_date\";s:17:\"Tanggal Pemasukan\";s:14:\"payment_method\";s:17:\"Metode Pembayaran\";s:6:\"status\";s:6:\"Status\";s:5:\"notes\";s:7:\"Catatan\";}s:10:\"\0*\0formats\";a:1:{i:0;E:48:\"Filament\\Actions\\Exports\\Enums\\ExportFormat:Xlsx\";}s:10:\"\0*\0options\";a:0:{}s:12:\"\0*\0authGuard\";s:3:\"web\";}\";}s:19:\"chainCatchCallbacks\";a:0:{}}}s:8:\"function\";s:266:\"function (\\Illuminate\\Bus\\Batch $batch) use ($next) {\n                if (! $batch->cancelled()) {\n                    \\Illuminate\\Container\\Container::getInstance()->make(\\Illuminate\\Contracts\\Bus\\Dispatcher::class)->dispatch($next);\n                }\n            }\";s:5:\"scope\";s:27:\"Illuminate\\Bus\\ChainedBatch\";s:4:\"this\";N;s:4:\"self\";s:32:\"00000000000009990000000000000000\";}\";s:4:\"hash\";s:44:\"/jdYPPkNRHVmPwTRP7kaWHqEQAVjHbV6pVZOJw+Eb1I=\";}}}}', NULL, 1760713770, 1760779769);

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_01_03_162235_create_settings_table', 1),
(5, '2025_10_15_083725_create_projects_table', 1),
(6, '2025_10_15_084049_create_payment_terms_table', 1),
(7, '2025_10_15_084128_create_expense_categories_table', 1),
(8, '2025_10_15_084156_create_expenses_table', 1),
(9, '2025_10_15_084236_create_project_details_table', 1),
(10, '2025_10_15_084311_create_project_profit_losses_table', 1),
(11, '2025_10_17_062604_add_file_path_to_expenses_table', 2),
(12, '2025_10_17_062827_add_project_detail_fields_to_expenses_table', 3),
(13, '2025_10_17_063129_create_incomes_table', 4),
(14, '2025_10_17_133531_add_income_source_to_incomes_table', 5),
(15, '2025_10_17_144904_add_role_to_users_table', 6),
(16, '2025_10_17_150713_create_exports_table', 7),
(17, '2025_10_17_150750_create_failed_import_rows_table', 8),
(18, '2025_10_17_150751_create_export_rows_table', 9),
(19, '2025_10_18_092120_add_processed_rows_to_exports_table', 10),
(20, '2025_10_20_000001_add_bidang_to_projects_table', 11),
(21, '2025_10_20_000002_add_type_to_incomes_table', 12),
(22, '2025_10_20_000003_create_employees_table', 13),
(23, '2025_10_27_000004_create_employee_project_table', 14),
(24, '2025_10_27_000005_create_income_progresses_table', 15),
(25, '2025_10_27_000006_create_income_disbursements_table', 16);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `payment_terms`
--

CREATE TABLE `payment_terms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `term_number` int(11) NOT NULL,
  `term_name` varchar(100) NOT NULL,
  `percentage` decimal(5,2) DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `due_date` date DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `status` enum('pending','partial','paid','overdue') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_code` varchar(50) NOT NULL,
  `project_name` varchar(255) NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `bidang` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `duration_days` int(11) NOT NULL,
  `total_value` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('draft','active','on_hold','completed','cancelled') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `projects`
--

INSERT INTO `projects` (`id`, `project_code`, `project_name`, `client_name`, `bidang`, `description`, `start_date`, `end_date`, `duration_days`, `total_value`, `status`, `created_at`, `updated_at`) VALUES
(12, 'ATN-005', 'Sedayu', 'PT. Berkat Pratama Mandiri', 'MEP', 'Elektrikal', '2023-12-15', '2026-12-15', 365, 100000000.00, 'active', '2025-11-03 01:37:31', '2025-11-03 01:37:31'),
(13, 'ATN-006', 'Rawabuaya', 'PT. Berkah Mandiri Perfasatama', 'MEP', 'Elektrikal', '2023-04-01', '2026-04-01', 365, 100000000.00, 'active', '2025-11-03 01:40:38', '2025-11-03 01:40:38'),
(14, 'ATN-007', 'BSD', 'PT. Rajawali Konstruksi', 'MEP', 'Elektrikal', '2024-11-01', '2026-11-01', 365, 100000000.00, 'active', '2025-11-03 01:42:09', '2025-11-03 01:42:09'),
(15, 'ATN-001', 'Proyek Rumah Bintaro', 'PT. Faracon', 'MEP', 'Elektrikal', '2025-10-01', '2025-12-30', 180, 200000000.00, 'active', '2025-11-03 02:11:37', '2025-11-03 02:11:37'),
(16, 'ATN-002', 'Proyek Rumah Kebayoran', 'PT. Nafcon', 'MEP', 'Elektrikal', '2025-11-01', '2025-12-30', 90, 330000000.00, 'active', '2025-11-03 02:13:11', '2025-11-03 02:13:11'),
(17, 'ATN-003', 'BRIN Jogja', 'CV. Positip lima', 'Springkler', 'Instalasi springkler', '2025-10-15', '2025-12-30', 180, 1500000000.00, 'active', '2025-11-03 02:14:34', '2025-11-03 02:14:34'),
(18, 'ATN-004', 'JIEXPO Kemayoran', 'PT. Berca Buana Sakti', 'Plumbing', 'Instalasi plumbing', '2025-10-30', '2026-12-30', 120, 2850000000.00, 'active', '2025-11-03 02:16:23', '2025-11-03 02:16:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_details`
--

CREATE TABLE `project_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit` varchar(50) DEFAULT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_profit_losses`
--

CREATE TABLE `project_profit_losses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `total_revenue` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_expenses` decimal(15,2) NOT NULL DEFAULT 0.00,
  `gross_profit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `profit_margin` decimal(5,2) NOT NULL DEFAULT 0.00,
  `calculated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `project_profit_losses`
--

INSERT INTO `project_profit_losses` (`id`, `project_id`, `total_revenue`, `total_expenses`, `gross_profit`, `profit_margin`, `calculated_at`, `created_at`, `updated_at`) VALUES
(12, 12, 0.00, 50000.00, -50000.00, 0.00, '2025-11-03 20:15:11', '2025-11-03 20:15:11', '2025-11-03 20:15:11'),
(13, 14, 0.00, 2594500.00, -2594500.00, 0.00, '2025-11-03 20:20:36', '2025-11-03 20:19:06', '2025-11-03 20:20:36'),
(14, 15, 0.00, 740750.00, -740750.00, 0.00, '2025-11-03 20:24:34', '2025-11-03 20:22:35', '2025-11-03 20:24:34'),
(15, 16, 0.00, 100000.00, -100000.00, 0.00, '2025-11-03 20:26:38', '2025-11-03 20:26:38', '2025-11-03 20:26:38'),
(16, 17, 0.00, 161474811.00, -161474811.00, 0.00, '2025-11-03 20:59:49', '2025-11-03 20:29:05', '2025-11-03 20:59:49'),
(17, 18, 0.00, 4453615.00, -4453615.00, 0.00, '2025-11-03 21:06:41', '2025-11-03 21:02:02', '2025-11-03 21:06:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('2LShFiREhUqd3FbA0XF52uWwl4fkeA6UgAU2PDSn', NULL, '167.71.90.70', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36, Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicEFzOFpUOVNxQng5OWppdTBxV0pBeERUVkdCTU5yWHJOT3BHVjJvWCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vYWx2YXRyaXN0YW4ud2ViLmlkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1762259157),
('2Tkl0qh9mhupM9YOFety8tovAmdvOHLlp95zUeB5', 1, '180.252.115.173', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoiWGRGeWZHYkN6ZkR1NFB0R1JIVjh0cGxXMW90M2NnejNwc1dFcml3cCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDE6Imh0dHBzOi8vYWx2YXRyaXN0YW4ud2ViLmlkL2FkbWluL3Byb2plY3RzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2MDoiJDJ5JDEyJEVwT1E1b1RucTlaTGJBdW5odlBKRWUwU05WS0VlaHJtOGcvcnRLNS5tenRvd3BOQU1DQnA2IjtzOjY6InRhYmxlcyI7YTo3OntzOjQwOiJiMWQ2ZmMzNDM5NzkxZGM3NjA4YWUxMjNhZjA0OGQ1Zl9jb2x1bW5zIjthOjEwOntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MjoiTm8iO3M6NToibGFiZWwiO3M6MjoiTm8iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEyOiJwcm9qZWN0X2NvZGUiO3M6NToibGFiZWwiO3M6NDoiS29kZSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjI7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTI6InByb2plY3RfbmFtZSI7czo1OiJsYWJlbCI7czo2OiJQcm95ZWsiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjExOiJjbGllbnRfbmFtZSI7czo1OiJsYWJlbCI7czo1OiJLbGllbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjQ7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NjoiYmlkYW5nIjtzOjU6ImxhYmVsIjtzOjY6IkJpZGFuZyI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjA7fWk6NTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMToidG90YWxfdmFsdWUiO3M6NToibGFiZWwiO3M6MTM6Ik5pbGFpIEtvbnRyYWsiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo2O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjY6InN0YXR1cyI7czo1OiJsYWJlbCI7czo2OiJTdGF0dXMiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo3O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJzdGFydF9kYXRlIjtzOjU6ImxhYmVsIjtzOjU6Ik11bGFpIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6ODthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo4OiJlbmRfZGF0ZSI7czo1OiJsYWJlbCI7czo3OiJTZWxlc2FpIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6OTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoiY3JlYXRlZF9hdCI7czo1OiJsYWJlbCI7czo2OiJEaWJ1YXQiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjowO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjoxO319czo0MDoiNzdjMWE0YjAyMjlmOTE2NzE2Njc3YTgxZDFkNWE1MWZfY29sdW1ucyI7YTo2OntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MjoiTm8iO3M6NToibGFiZWwiO3M6MjoiTm8iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjk6Iml0ZW1fbmFtZSI7czo1OiJsYWJlbCI7czoxNDoiSXRlbSBQZWtlcmphYW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjg6InF1YW50aXR5IjtzOjU6ImxhYmVsIjtzOjM6IlF0eSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NDoidW5pdCI7czo1OiJsYWJlbCI7czo2OiJTYXR1YW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo0O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJ1bml0X3ByaWNlIjtzOjU6ImxhYmVsIjtzOjEyOiJIYXJnYSBTYXR1YW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo1O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjExOiJ0b3RhbF9wcmljZSI7czo1OiJsYWJlbCI7czo1OiJUb3RhbCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO319czo0MDoiYTBhNzY3YjI5OWJhMzAxNGEyZDgxOWE5NDQyZmRmY2ZfY29sdW1ucyI7YToxMDp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjI6Ik5vIjtzOjU6ImxhYmVsIjtzOjI6Ik5vIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo5OiJpdGVtX25hbWUiO3M6NToibGFiZWwiO3M6OToiTmFtYSBJdGVtIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo4OiJxdWFudGl0eSI7czo1OiJsYWJlbCI7czozOiJRdHkiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjQ6InVuaXQiO3M6NToibGFiZWwiO3M6NjoiU2F0dWFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoidW5pdF9wcmljZSI7czo1OiJsYWJlbCI7czoxMjoiSGFyZ2EgU2F0dWFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo2OiJhbW91bnQiO3M6NToibGFiZWwiO3M6NToiVG90YWwiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo2O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEyOiJleHBlbnNlX2RhdGUiO3M6NToibGFiZWwiO3M6NzoiVGFuZ2dhbCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjc7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTE6InZlbmRvcl9uYW1lIjtzOjU6ImxhYmVsIjtzOjY6IlZlbmRvciI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjA7fWk6ODthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNDoicGF5bWVudF9tZXRob2QiO3M6NToibGFiZWwiO3M6NjoiTWV0b2RlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9aTo5O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjY6InN0YXR1cyI7czo1OiJsYWJlbCI7czo2OiJTdGF0dXMiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9fXM6NDA6IjQ4ZTY0NTZlMWFhOGZkMjRkMTk4NDExODU3ZmFiZTc2X2NvbHVtbnMiO2E6MTA6e2k6MDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoyOiJObyI7czo1OiJsYWJlbCI7czoyOiJObyI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjE7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6OToiaXRlbV9uYW1lIjtzOjU6ImxhYmVsIjtzOjk6Ik5hbWEgSXRlbSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjI7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6ODoicXVhbnRpdHkiO3M6NToibGFiZWwiO3M6MzoiUXR5IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo0OiJ1bml0IjtzOjU6ImxhYmVsIjtzOjY6IlNhdHVhbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjQ7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6InVuaXRfcHJpY2UiO3M6NToibGFiZWwiO3M6MTI6IkhhcmdhIFNhdHVhbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjU7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NjoiYW1vdW50IjtzOjU6ImxhYmVsIjtzOjU6IlRvdGFsIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMjoiZXhwZW5zZV9kYXRlIjtzOjU6ImxhYmVsIjtzOjc6IlRhbmdnYWwiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo3O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjExOiJ2ZW5kb3JfbmFtZSI7czo1OiJsYWJlbCI7czo2OiJWZW5kb3IiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjowO31pOjg7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTQ6InBheW1lbnRfbWV0aG9kIjtzOjU6ImxhYmVsIjtzOjY6Ik1ldG9kZSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjA7fWk6OTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo2OiJzdGF0dXMiO3M6NToibGFiZWwiO3M6NjoiU3RhdHVzIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fX1zOjQwOiJiNTU4ZTIyYWM5MWYwOWYxOWIzNmUxNTJjYzRjNWMwOF9jb2x1bW5zIjthOjEwOntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MjoiTm8iO3M6NToibGFiZWwiO3M6MjoiTm8iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjk6Iml0ZW1fbmFtZSI7czo1OiJsYWJlbCI7czo5OiJOYW1hIEl0ZW0iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjg6InF1YW50aXR5IjtzOjU6ImxhYmVsIjtzOjM6IlF0eSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NDoidW5pdCI7czo1OiJsYWJlbCI7czo2OiJTYXR1YW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo0O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJ1bml0X3ByaWNlIjtzOjU6ImxhYmVsIjtzOjEyOiJIYXJnYSBTYXR1YW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo1O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjY6ImFtb3VudCI7czo1OiJsYWJlbCI7czo1OiJUb3RhbCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjY7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTI6ImV4cGVuc2VfZGF0ZSI7czo1OiJsYWJlbCI7czo3OiJUYW5nZ2FsIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMToidmVuZG9yX25hbWUiO3M6NToibGFiZWwiO3M6NjoiVmVuZG9yIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9aTo4O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjE0OiJwYXltZW50X21ldGhvZCI7czo1OiJsYWJlbCI7czo2OiJNZXRvZGUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjowO31pOjk7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6Njoic3RhdHVzIjtzOjU6ImxhYmVsIjtzOjY6IlN0YXR1cyI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO319czo0MDoiNjYxNmU3MTUxMWZmZmY2OTUxY2JlNzVhZjhkMDkxYThfY29sdW1ucyI7YToxMDp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjI6Ik5vIjtzOjU6ImxhYmVsIjtzOjI6Ik5vIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo5OiJpdGVtX25hbWUiO3M6NToibGFiZWwiO3M6OToiTmFtYSBJdGVtIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo4OiJxdWFudGl0eSI7czo1OiJsYWJlbCI7czozOiJRdHkiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjQ6InVuaXQiO3M6NToibGFiZWwiO3M6NjoiU2F0dWFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoidW5pdF9wcmljZSI7czo1OiJsYWJlbCI7czoxMjoiSGFyZ2EgU2F0dWFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo2OiJhbW91bnQiO3M6NToibGFiZWwiO3M6NToiVG90YWwiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo2O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEyOiJleHBlbnNlX2RhdGUiO3M6NToibGFiZWwiO3M6NzoiVGFuZ2dhbCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjc7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTE6InZlbmRvcl9uYW1lIjtzOjU6ImxhYmVsIjtzOjY6IlZlbmRvciI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjA7fWk6ODthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNDoicGF5bWVudF9tZXRob2QiO3M6NToibGFiZWwiO3M6NjoiTWV0b2RlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9aTo5O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjY6InN0YXR1cyI7czo1OiJsYWJlbCI7czo2OiJTdGF0dXMiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9fXM6NDA6ImFmZmZlNGMzYjIyOTJlZTY0YTljNzgyY2NjMDFkYTliX2NvbHVtbnMiO2E6MTA6e2k6MDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoyOiJObyI7czo1OiJsYWJlbCI7czoyOiJObyI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjE7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MjA6InByb2plY3QucHJvamVjdF9jb2RlIjtzOjU6ImxhYmVsIjtzOjQ6IktvZGUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjIwOiJwcm9qZWN0LnByb2plY3RfbmFtZSI7czo1OiJsYWJlbCI7czoxMToiTmFtYSBQcm95ZWsiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjE5OiJwcm9qZWN0LmNsaWVudF9uYW1lIjtzOjU6ImxhYmVsIjtzOjU6IktsaWVuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9aTo0O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjE0OiJwcm9qZWN0LnN0YXR1cyI7czo1OiJsYWJlbCI7czo2OiJTdGF0dXMiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo1O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEzOiJ0b3RhbF9yZXZlbnVlIjtzOjU6ImxhYmVsIjtzOjEwOiJQZW5kYXBhdGFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNDoidG90YWxfZXhwZW5zZXMiO3M6NToibGFiZWwiO3M6MTE6IlBlbmdlbHVhcmFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMjoiZ3Jvc3NfcHJvZml0IjtzOjU6ImxhYmVsIjtzOjEwOiJMYWJhIEtvdG9yIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6ODthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMzoicHJvZml0X21hcmdpbiI7czo1OiJsYWJlbCI7czo2OiJNYXJnaW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo5O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEzOiJjYWxjdWxhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjg6IkRpaGl0dW5nIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9fX1zOjg6ImZpbGFtZW50IjthOjA6e319', 1762246871),
('4Fj6z0rPpWt1Lp3vcXpSFcG7cncjNAEKzQArHdwg', NULL, '103.247.9.9', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicEJxVzdoeVEwV2hwd1hpM0VhTVkzV0VmOENkVklWd0F5S1gxYjV0TiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly9hbHZhdHJpc3Rhbi53ZWIuaWQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1762287980),
('9pxO688UafSwjnb3DH4eylMEAJVtjWSsX7SUgRaX', NULL, '210.64.24.100', 'Python/3.13 aiohttp/3.12.13', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVHZsQk5YdDR0OWVWNzVGbm8yTmVZM2NxWFNlblZKemJKVmNjWWlibSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vYWx2YXRyaXN0YW4ud2ViLmlkL2FkbWluL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1762277629),
('BV89wfS73N4kRD1K6sSztdoF6AhuTiimHnkko1An', NULL, '2602:80d:1006::77', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiME1FcGdmU3pGeWZsZzh5TTBieW1ZS3E5c2ZWZlFQOGhEVFdjZWxtYyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly9hbHZhdHJpc3Rhbi53ZWIuaWQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1762252007),
('hLOoHX62dZ6X0wXX83KAGKOlas5EbA8egDVJCkpZ', NULL, '47.101.213.154', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.107 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN28xWVVqSHpqTWt5eWE0SFg4aUN6c3BTd1N2bGxNVW4zc0lsN0JRWSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly9hbHZhdHJpc3Rhbi53ZWIuaWQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1762264053),
('J2OoXyR4hnTkAcmFOQbQIgGFb686sgkotSSjTi3w', NULL, '47.101.132.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.107 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVXFQZm9rbW5qUFFNNWtQR01vUDFMcFZ4S3dWb0NBNHFTWTk1Q0M0eCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly9hbHZhdHJpc3Rhbi53ZWIuaWQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1762264053),
('JHHHzxBVp0Dtz0PExccbd5X5LqR8fvBn1AXuflGr', 1, '182.2.164.32', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoiNjRva21DcDVMMXdGMFd0ZlJEcVE1dGZ6RFd1MzRQeHR2Yk5veHhsWCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vYWx2YXRyaXN0YW4ud2ViLmlkL2FkbWluL3Byb2plY3RzLzEyL2VkaXQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjYwOiIkMnkkMTIkRXBPUTVvVG5xOVpMYkF1bmh2UEpFZTBTTlZLRWVocm04Zy9ydEs1Lm16dG93cE5BTUNCcDYiO3M6NjoidGFibGVzIjthOjM6e3M6NDA6ImU2NDQ4MzNmNGU0ZTA4NzEyMzE1ZGE3MWIzM2ZhY2QyX2NvbHVtbnMiO2E6ODp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjI6Ik5vIjtzOjU6ImxhYmVsIjtzOjI6Ik5vIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo0OiJuYW1lIjtzOjU6ImxhYmVsIjtzOjQ6Ik5hbWEiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6ImVtYWlsIjtzOjU6ImxhYmVsIjtzOjU6IkVtYWlsIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo0OiJyb2xlIjtzOjU6ImxhYmVsIjtzOjQ6IlJvbGUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo0O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6InBob25lIjtzOjU6ImxhYmVsIjtzOjc6IlRlbGVwb24iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo1O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjc6ImFkZHJlc3MiO3M6NToibGFiZWwiO3M6NjoiQWxhbWF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9aTo2O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJjcmVhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjY6IkRpYnVhdCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fWk6NzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoidXBkYXRlZF9hdCI7czo1OiJsYWJlbCI7czoxMDoiRGlwZXJiYXJ1aSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fX1zOjQwOiJiMWQ2ZmMzNDM5NzkxZGM3NjA4YWUxMjNhZjA0OGQ1Zl9jb2x1bW5zIjthOjEwOntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MjoiTm8iO3M6NToibGFiZWwiO3M6MjoiTm8iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEyOiJwcm9qZWN0X2NvZGUiO3M6NToibGFiZWwiO3M6NDoiS29kZSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjI7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTI6InByb2plY3RfbmFtZSI7czo1OiJsYWJlbCI7czo2OiJQcm95ZWsiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjExOiJjbGllbnRfbmFtZSI7czo1OiJsYWJlbCI7czo1OiJLbGllbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjQ7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NjoiYmlkYW5nIjtzOjU6ImxhYmVsIjtzOjY6IkJpZGFuZyI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjA7fWk6NTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMToidG90YWxfdmFsdWUiO3M6NToibGFiZWwiO3M6MTM6Ik5pbGFpIEtvbnRyYWsiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo2O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjY6InN0YXR1cyI7czo1OiJsYWJlbCI7czo2OiJTdGF0dXMiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo3O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJzdGFydF9kYXRlIjtzOjU6ImxhYmVsIjtzOjU6Ik11bGFpIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6ODthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo4OiJlbmRfZGF0ZSI7czo1OiJsYWJlbCI7czo3OiJTZWxlc2FpIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6OTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoiY3JlYXRlZF9hdCI7czo1OiJsYWJlbCI7czo2OiJEaWJ1YXQiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjowO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjoxO319czo0MDoiNzdjMWE0YjAyMjlmOTE2NzE2Njc3YTgxZDFkNWE1MWZfY29sdW1ucyI7YTo2OntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MjoiTm8iO3M6NToibGFiZWwiO3M6MjoiTm8iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjk6Iml0ZW1fbmFtZSI7czo1OiJsYWJlbCI7czoxNDoiSXRlbSBQZWtlcmphYW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjg6InF1YW50aXR5IjtzOjU6ImxhYmVsIjtzOjM6IlF0eSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NDoidW5pdCI7czo1OiJsYWJlbCI7czo2OiJTYXR1YW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo0O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJ1bml0X3ByaWNlIjtzOjU6ImxhYmVsIjtzOjEyOiJIYXJnYSBTYXR1YW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo1O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjExOiJ0b3RhbF9wcmljZSI7czo1OiJsYWJlbCI7czo1OiJUb3RhbCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO319fXM6ODoiZmlsYW1lbnQiO2E6MDp7fX0=', 1762298504),
('kFCHv69ezcVnQnNoLhXjIGquHg8KNG5lLMSuNTd5', NULL, '2602:80d:1006::77', 'Mozilla/5.0 (compatible; CensysInspect/1.1; +https://about.censys.io/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicHZqMUtreE85UmJuYlhBUnZzdTN2clpacHh1MjhmQ2xxYzllWWN1YiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vWzIwMDE6ZGYwOjI3YjozOjo1OjgyYWJdIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1762252003),
('LGy2KP5M1M6dOreVeGO8mm94uL1wN8hLCkxUws6w', NULL, '161.35.180.46', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOGJLNnE5NU1WVlNhMm92TkIza0wzcEY3R1JiTENSOTM3TEw0SFh4UCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vYWx2YXRyaXN0YW4ud2ViLmlkL2FkbWluL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1762280905),
('OazDtUL82Hr7R01YYK2e2xsNgeTsfXMAku7tCUEf', NULL, '167.71.90.70', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36, Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSlRFV2FhOUNmTEl4cEw4NFREMU9JYXVic2lSdEYzaTR0czYxMlp0TCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vYWx2YXRyaXN0YW4ud2ViLmlkL2FkbWluL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1762259158),
('XKeXVYdqLpBuSFrpZbftsRyQzURYz3xTx0b5lFKi', NULL, '103.247.9.9', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYVVaVVdhdDROUFU1aEFwYkZkRUY1bmFGMFJ3TVBjb2ltcWFqNDdqciI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly9hbHZhdHJpc3Rhbi53ZWIuaWQvYWRtaW4vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1762287980),
('xzUiDjWjfYkSbm5kE3I7ySvT9XytKWQnqTE1O46I', NULL, '47.251.74.38', 'Go-http-client/1.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU2pHaEF6aUNuTEpSNVIzOUI1RHlWSzkwUmRsZWZqblhLUGkzbVk1cyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vYWx2YXRyaXN0YW4ud2ViLmlkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1762257831),
('yTzRUOqSv96TOTvLYeP3s3v9z8VFteMXf6sAMy5u', NULL, '47.251.74.38', 'Go-http-client/1.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid3BxUUdqQjFwZmhRTEZocUxNQnE0MTc5eDU2Qlk3cUFDUWFCRGFFNSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vYWx2YXRyaXN0YW4ud2ViLmlkL2FkbWluL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1762257832);

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `site_name` varchar(255) DEFAULT NULL,
  `keyword` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `site_name`, `keyword`, `email`, `address`, `phone`, `description`, `logo`, `created_at`, `updated_at`) VALUES
(1, 'E-project', 'manajemen proyek, e-project', 'admin@e-project.test', 'Jl. Contoh No. 1, Jakarta', '081295916567', 'Dashboard internal untuk memantau proyek dan keuangan.', 'settings/01K98JSTF9K9FF41J2W4DVCBSE.png', '2025-10-15 04:02:41', '2025-11-04 16:21:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `phone`, `address`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@admin.com', 'admin', NULL, '$2y$12$EpOQ5oTnq9ZLbAunhvPJEe0SNVKEehrm8g/rtK5.mztowpNAMCBp6', '081295916567', 'Indonesia', 'uJIEoj7qUIrOKmobqlIiCESCPRnNM0pACQcXNoJi4JSToULwPl1d6JrHnvgJ', '2025-10-15 04:03:42', '2025-10-17 08:04:04'),
(3, 'Karyawan', 'Karyawan@gmail.com', 'user', NULL, '$2y$12$q6qv9WAMO420Rm/S3QoE9.vnWH7hfXEHlJjne8GWXCWyARhX2XZ0O', '081295916567', 'Jambi\nBogor', NULL, '2025-10-18 02:41:33', '2025-10-28 22:50:25');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employees_status_index` (`status`);

--
-- Indeks untuk tabel `employee_project`
--
ALTER TABLE `employee_project`
  ADD UNIQUE KEY `employee_project_unique` (`employee_id`,`project_id`),
  ADD KEY `employee_project_project_id_foreign` (`project_id`);

--
-- Indeks untuk tabel `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expenses_project_id_index` (`project_id`),
  ADD KEY `expenses_category_id_index` (`category_id`),
  ADD KEY `expenses_expense_date_index` (`expense_date`);

--
-- Indeks untuk tabel `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `exports`
--
ALTER TABLE `exports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exports_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `export_rows`
--
ALTER TABLE `export_rows`
  ADD PRIMARY KEY (`id`),
  ADD KEY `export_rows_export_id_foreign` (`export_id`);

--
-- Indeks untuk tabel `failed_import_rows`
--
ALTER TABLE `failed_import_rows`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `incomes`
--
ALTER TABLE `incomes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `incomes_project_id_index` (`project_id`),
  ADD KEY `incomes_income_date_index` (`income_date`),
  ADD KEY `incomes_type_index` (`type`);

--
-- Indeks untuk tabel `income_disbursements`
--
ALTER TABLE `income_disbursements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `income_disbursements_project_id_index` (`project_id`),
  ADD KEY `income_disbursements_income_date_index` (`income_date`),
  ADD KEY `income_disbursements_status_index` (`status`);

--
-- Indeks untuk tabel `income_progresses`
--
ALTER TABLE `income_progresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `income_progresses_project_id_index` (`project_id`),
  ADD KEY `income_progresses_income_date_index` (`income_date`),
  ADD KEY `income_progresses_status_index` (`status`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `payment_terms`
--
ALTER TABLE `payment_terms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_terms_project_id_index` (`project_id`),
  ADD KEY `payment_terms_status_index` (`status`);

--
-- Indeks untuk tabel `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `projects_project_code_unique` (`project_code`),
  ADD KEY `projects_status_index` (`status`),
  ADD KEY `projects_start_date_end_date_index` (`start_date`,`end_date`);

--
-- Indeks untuk tabel `project_details`
--
ALTER TABLE `project_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_details_project_id_index` (`project_id`);

--
-- Indeks untuk tabel `project_profit_losses`
--
ALTER TABLE `project_profit_losses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_profit_losses_project_id_index` (`project_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=161;

--
-- AUTO_INCREMENT untuk tabel `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `exports`
--
ALTER TABLE `exports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `export_rows`
--
ALTER TABLE `export_rows`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_import_rows`
--
ALTER TABLE `failed_import_rows`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `incomes`
--
ALTER TABLE `incomes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `income_disbursements`
--
ALTER TABLE `income_disbursements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `income_progresses`
--
ALTER TABLE `income_progresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `payment_terms`
--
ALTER TABLE `payment_terms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `project_details`
--
ALTER TABLE `project_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT untuk tabel `project_profit_losses`
--
ALTER TABLE `project_profit_losses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `employee_project`
--
ALTER TABLE `employee_project`
  ADD CONSTRAINT `employee_project_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employee_project_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `expense_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `expenses_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `exports`
--
ALTER TABLE `exports`
  ADD CONSTRAINT `exports_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `export_rows`
--
ALTER TABLE `export_rows`
  ADD CONSTRAINT `export_rows_export_id_foreign` FOREIGN KEY (`export_id`) REFERENCES `exports` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `incomes`
--
ALTER TABLE `incomes`
  ADD CONSTRAINT `incomes_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `income_disbursements`
--
ALTER TABLE `income_disbursements`
  ADD CONSTRAINT `income_disbursements_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `income_progresses`
--
ALTER TABLE `income_progresses`
  ADD CONSTRAINT `income_progresses_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `payment_terms`
--
ALTER TABLE `payment_terms`
  ADD CONSTRAINT `payment_terms_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `project_details`
--
ALTER TABLE `project_details`
  ADD CONSTRAINT `project_details_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `project_profit_losses`
--
ALTER TABLE `project_profit_losses`
  ADD CONSTRAINT `project_profit_losses_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
