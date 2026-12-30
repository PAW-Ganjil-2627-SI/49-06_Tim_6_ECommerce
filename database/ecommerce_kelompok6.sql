-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Waktu pembuatan: 30 Des 2026 pada 01.57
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
-- Database: `ecommerce_kelompok6`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `brands`
--

INSERT INTO `brands` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Nusantara Wear', 'Merek pakaian kasual lokal.', '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(2, 'Urban Style', 'Merek fashion modern.', '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(3, 'TechPro', 'Merek aksesoris dan perlengkapan teknologi.', '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(4, 'HomeLiving', 'Merek perlengkapan rumah tangga.', '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(5, 'Sportiva', 'Merek perlengkapan olahraga.', '2026-11-22 23:51:28', '2026-11-22 23:51:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `couriers`
--

CREATE TABLE `couriers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(20) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `couriers`
--

INSERT INTO `couriers` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'SiCepat', 'SCP', 'SCP Hebar', 1, '2026-12-01 23:58:26', '2026-12-01 23:58:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customer_addresses`
--

CREATE TABLE `customer_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(100) NOT NULL,
  `recipient_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `province` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `district` varchar(255) NOT NULL,
  `postal_code` varchar(10) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `customer_addresses`
--

INSERT INTO `customer_addresses` (`id`, `user_id`, `label`, `recipient_name`, `phone`, `address`, `province`, `city`, `district`, `postal_code`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 1, 'Rumah', 'Pelanggan Percobaan', '081234567890', 'Jl. Telekomunikasi No. 1', 'Jawa Barat', 'Bandung', 'Dayeuhkolot', '40257', 1, '2026-11-23 00:42:34', '2026-11-23 00:43:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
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
(4, '2026_11_23_060445_add_role_to_users_table', 2),
(5, '2026_11_23_063045_create_brands_table', 3),
(6, '2026_11_23_063052_create_products_table', 3),
(7, '2026_11_23_063057_create_product_variants_table', 3),
(8, '2026_11_23_071242_create_customer_addresses_table', 4),
(9, '2026_11_23_075005_create_couriers_table', 5),
(10, '2026_11_23_075012_create_shipping_services_table', 5),
(11, '2026_11_23_075023_create_shipping_zones_table', 5),
(12, '2026_11_23_075031_create_shipping_rates_table', 5),
(13, '2026_11_23_081707_create_vouchers_table', 6),
(14, '2026_12_29_160417_add_voucher_id_to_products_table', 7);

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
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `weight_gram` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `length_cm` decimal(10,2) DEFAULT NULL,
  `width_cm` decimal(10,2) DEFAULT NULL,
  `height_cm` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `voucher_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `brand_id`, `name`, `category`, `description`, `weight_gram`, `length_cm`, `width_cm`, `height_cm`, `image`, `is_active`, `created_at`, `updated_at`, `voucher_id`) VALUES
(1, 1, 'Kaos Polos Premium', 'Pakaian', 'Kaos polos berbahan cotton combed yang nyaman digunakan sehari-hari.', 250, 30.00, 25.00, 3.00, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800', 1, '2026-11-22 23:51:28', '2026-11-23 00:11:33', NULL),
(2, 1, 'Kemeja Casual Pria', 'Pakaian', 'Kemeja casual dengan desain sederhana untuk kegiatan sehari-hari.', 350, 35.00, 28.00, 4.00, 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800', 1, '2026-11-22 23:51:28', '2026-11-22 23:51:28', NULL),
(3, 2, 'Hoodie Basic', 'Pakaian', 'Hoodie basic berbahan fleece dengan desain minimalis.', 650, 35.00, 30.00, 8.00, 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=800', 1, '2026-11-22 23:51:28', '2026-11-22 23:51:28', NULL),
(4, 2, 'Celana Chino', 'Pakaian', 'Celana chino dengan potongan regular fit.', 500, 32.00, 25.00, 5.00, 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=800', 1, '2026-11-22 23:51:28', '2026-11-22 23:51:28', NULL),
(5, 3, 'Wireless Mouse', 'Elektronik', 'Mouse wireless dengan koneksi USB receiver dan desain ergonomis.', 120, 12.00, 7.00, 4.00, 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=800', 1, '2026-11-22 23:51:28', '2026-11-22 23:51:28', NULL),
(6, 3, 'Keyboard Mechanical', 'Elektronik', 'Keyboard mechanical dengan desain compact untuk kebutuhan kerja dan gaming.', 750, 36.00, 13.00, 4.00, 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800', 1, '2026-11-22 23:51:28', '2026-11-22 23:51:28', NULL),
(7, 4, 'Botol Minum Stainless', 'Perlengkapan Rumah', 'Botol minum stainless steel dengan kapasitas 500 ml.', 300, 8.00, 8.00, 23.00, 'https://www.chillys.com/cdn/shop/files/20_B750SSSTL_RS.png?v=1749820739&width=1200', 1, '2026-11-22 23:51:28', '2026-11-22 23:51:28', NULL),
(8, 4, 'Lampu Meja Minimalis', 'Perlengkapan Rumah', 'Lampu meja minimalis untuk belajar dan bekerja.', 600, 18.00, 18.00, 35.00, 'https://amoslighting.co.uk/cdn/shop/files/843b84696e0f676a88c70d7f3d0f6ac5344c0aca.jpg?v=1759229738&width=1214', 1, '2026-11-22 23:51:28', '2026-11-22 23:51:28', NULL),
(9, 5, 'Sepatu Running', 'Olahraga', 'Sepatu running ringan untuk aktivitas olahraga.', 700, 32.00, 22.00, 12.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800', 1, '2026-11-22 23:51:28', '2026-11-22 23:51:28', NULL),
(10, 5, 'Tas Olahraga', 'Olahraga', 'Tas olahraga dengan kompartemen utama dan ruang penyimpanan tambahan.', 450, 45.00, 25.00, 25.00, 'https://contents.mediadecathlon.com/p2492729/1cr1/k%2405b6cc0fbd6616661c6d8ef726f4552a/maleta-de-deporte-kipsta-academique-55-litros-azul-marino.jpg?f=3000x0&format=auto', 1, '2026-11-22 23:51:28', '2026-11-22 23:51:28', NULL),
(11, 1, 'Kaos Oversize', 'Pakaian', 'Kaos oversize dengan potongan modern dan bahan cotton yang nyaman digunakan sehari-hari.', 280, 32.00, 28.00, 3.00, 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-12-29 10:10:15', 1),
(12, 1, 'Celana Jeans Pria', 'Pakaian', 'Celana jeans pria dengan desain kasual dan bahan denim berkualitas.', 550, 35.00, 28.00, 5.00, 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(13, 2, 'Jaket Denim', 'Pakaian', 'Jaket denim dengan desain klasik yang cocok untuk berbagai gaya.', 700, 38.00, 30.00, 6.00, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(14, 2, 'Sweater Rajut', 'Pakaian', 'Sweater rajut dengan tekstur lembut untuk aktivitas sehari-hari.', 450, 34.00, 28.00, 5.00, 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(15, 1, 'Kemeja Flanel', 'Pakaian', 'Kemeja flanel bermotif kotak dengan tampilan kasual.', 400, 36.00, 29.00, 4.00, 'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(16, 2, 'Sepatu Sneakers Casual', 'Pakaian', 'Sepatu sneakers kasual dengan desain minimalis untuk penggunaan harian.', 800, 33.00, 22.00, 12.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(17, 3, 'Headphone Wireless', 'Elektronik', 'Headphone wireless dengan desain ergonomis untuk mendengarkan musik.', 250, 20.00, 18.00, 8.00, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(18, 3, 'Smartwatch Digital', 'Elektronik', 'Jam tangan pintar dengan tampilan digital dan desain modern.', 180, 12.00, 8.00, 5.00, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(19, 3, 'Smartphone', 'Elektronik', 'Smartphone dengan desain layar modern untuk kebutuhan komunikasi dan hiburan.', 200, 16.00, 8.00, 2.00, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(20, 3, 'Laptop Notebook', 'Elektronik', 'Laptop notebook untuk menunjang pekerjaan, belajar, dan produktivitas.', 1800, 36.00, 25.00, 2.00, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(21, 3, 'Speaker Bluetooth', 'Elektronik', 'Speaker portabel dengan konektivitas Bluetooth untuk memutar musik.', 500, 18.00, 8.00, 8.00, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(22, 3, 'Kamera Digital', 'Elektronik', 'Kamera digital untuk mengabadikan foto dan video.', 650, 14.00, 10.00, 8.00, 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(23, 4, 'Tumbler Stainless', 'Perlengkapan Rumah', 'Tumbler stainless steel untuk menjaga suhu minuman saat bepergian.', 350, 8.00, 8.00, 22.00, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(24, 4, 'Jam Dinding Minimalis', 'Perlengkapan Rumah', 'Jam dinding dengan desain minimalis untuk dekorasi ruangan.', 450, 25.00, 25.00, 5.00, 'https://images.unsplash.com/photo-1563861826100-9cb868fdbe1c?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(25, 4, 'Bantal Sofa', 'Perlengkapan Rumah', 'Bantal dekorasi sofa dengan bahan lembut dan nyaman.', 400, 40.00, 40.00, 12.00, 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(26, 4, 'Rak Penyimpanan', 'Perlengkapan Rumah', 'Rak penyimpanan minimalis untuk merapikan barang di rumah.', 2500, 60.00, 30.00, 90.00, 'https://images.unsplash.com/photo-1594620302200-9a762244a156?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(27, 4, 'Lampu Tidur', 'Perlengkapan Rumah', 'Lampu tidur dengan desain sederhana untuk menciptakan suasana nyaman.', 500, 15.00, 15.00, 25.00, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(28, 4, 'Set Peralatan Makan', 'Perlengkapan Rumah', 'Set peralatan makan untuk kebutuhan sehari-hari di rumah.', 900, 30.00, 25.00, 8.00, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(29, 4, 'Tas Penyimpanan', 'Perlengkapan Rumah', 'Tas penyimpanan serbaguna untuk menyimpan berbagai perlengkapan.', 350, 35.00, 25.00, 10.00, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(30, 4, 'Karpet Ruangan', 'Perlengkapan Rumah', 'Karpet ruangan dengan tampilan sederhana untuk mempercantik interior.', 1800, 120.00, 80.00, 5.00, 'https://images.unsplash.com/photo-1600166898405-da9535204843?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(31, 5, 'Sepatu Training', 'Olahraga', 'Sepatu training untuk menunjang aktivitas olahraga dan latihan kebugaran.', 750, 32.00, 22.00, 12.00, 'https://images.unsplash.com/photo-1539185441755-769473a23570?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(32, 5, 'Tas Gym', 'Olahraga', 'Tas gym dengan ruang penyimpanan luas untuk perlengkapan olahraga.', 600, 48.00, 28.00, 25.00, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(33, 5, 'Matras Yoga', 'Olahraga', 'Matras yoga dengan permukaan nyaman untuk latihan peregangan dan kebugaran.', 900, 180.00, 60.00, 5.00, 'https://images.unsplash.com/photo-1603988363607-e1e4a66962c0?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(34, 5, 'Dumbbell', 'Olahraga', 'Dumbbell untuk latihan kekuatan otot di rumah maupun pusat kebugaran.', 2000, 30.00, 12.00, 12.00, 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(35, 5, 'Bola Sepak', 'Olahraga', 'Bola sepak untuk latihan dan permainan sepak bola.', 450, 22.00, 22.00, 22.00, 'https://images.unsplash.com/photo-1614632537423-1e6c2e7e0e9e?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(36, 5, 'Jersey Olahraga', 'Olahraga', 'Jersey olahraga dengan bahan ringan dan nyaman menyerap keringat.', 180, 32.00, 26.00, 2.00, 'https://images.unsplash.com/photo-1523398002811-999ca8dec234?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(37, 5, 'Botol Minum Olahraga', 'Olahraga', 'Botol minum praktis untuk menemani aktivitas olahraga.', 250, 8.00, 8.00, 24.00, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(38, 5, 'Skipping Rope', 'Olahraga', 'Tali skipping untuk latihan kardio dan meningkatkan kebugaran tubuh.', 200, 20.00, 15.00, 5.00, 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(39, 5, 'Sarung Tangan Gym', 'Olahraga', 'Sarung tangan gym untuk membantu melindungi telapak tangan saat latihan.', 120, 15.00, 12.00, 3.00, 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL),
(40, 5, 'Running Waist Bag', 'Olahraga', 'Tas pinggang ringan untuk membawa barang kecil ketika berlari.', 150, 25.00, 10.00, 5.00, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&auto=format&fit=crop', 1, '2026-11-23 09:08:16', '2026-11-23 09:08:16', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `sku` varchar(255) NOT NULL,
  `color` varchar(255) DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `sku`, `color`, `size`, `price`, `stock`, `created_at`, `updated_at`) VALUES
(1, 1, 'NP-KP-HIT-M', 'Hitam', 'M', 85000.00, 25, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(2, 1, 'NP-KP-PUT-L', 'Putih', 'L', 85000.00, 20, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(3, 2, 'NP-KC-NAV-M', 'Navy', 'M', 145000.00, 12, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(4, 2, 'NP-KC-KRE-L', 'Krem', 'L', 145000.00, 15, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(5, 3, 'US-HB-GRY-M', 'Abu-abu', 'M', 185000.00, 10, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(6, 3, 'US-HB-BLK-L', 'Hitam', 'L', 185000.00, 8, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(7, 4, 'US-CC-KHA-30', 'Khaki', '30', 175000.00, 14, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(8, 4, 'US-CC-BLK-32', 'Hitam', '32', 175000.00, 11, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(9, 5, 'TP-WM-BLK', 'Hitam', NULL, 95000.00, 30, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(10, 5, 'TP-WM-WHT', 'Putih', NULL, 95000.00, 22, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(11, 6, 'TP-KM-BLK', 'Hitam', '87 Keys', 325000.00, 9, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(12, 6, 'TP-KM-WHT', 'Putih', '87 Keys', 325000.00, 7, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(13, 7, 'HL-BS-BLK', 'Hitam', '500 ml', 75000.00, 18, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(14, 7, 'HL-BS-SLV', 'Silver', '500 ml', 75000.00, 20, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(15, 8, 'HL-LM-WHT', 'Putih', NULL, 120000.00, 13, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(16, 8, 'HL-LM-BLK', 'Hitam', NULL, 120000.00, 10, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(17, 9, 'SP-SR-BLK-40', 'Hitam', '40', 275000.00, 6, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(18, 9, 'SP-SR-BLU-42', 'Biru', '42', 275000.00, 8, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(19, 10, 'SP-TO-BLK', 'Hitam', 'Medium', 135000.00, 16, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(20, 10, 'SP-TO-NAV', 'Navy', 'Medium', 135000.00, 12, '2026-11-22 23:51:28', '2026-11-22 23:51:28'),
(21, 11, 'DUMMY-0011', 'Hitam', 'L', 85000.00, 97, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(22, 12, 'DUMMY-0012', 'Hitam', 'L', 185000.00, 23, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(23, 13, 'DUMMY-0013', 'Hitam', 'L', 225000.00, 30, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(24, 14, 'DUMMY-0014', 'Hitam', 'L', 165000.00, 37, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(25, 15, 'DUMMY-0015', 'Hitam', 'L', 135000.00, 44, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(26, 16, 'DUMMY-0016', 'Hitam', 'L', 100000.00, 51, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(27, 17, 'DUMMY-0017', 'Hitam', NULL, 225000.00, 58, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(28, 18, 'DUMMY-0018', 'Hitam', NULL, 325000.00, 65, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(29, 19, 'DUMMY-0019', 'Hitam', NULL, 2500000.00, 72, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(30, 20, 'DUMMY-0020', 'Hitam', NULL, 7500000.00, 79, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(31, 21, 'DUMMY-0021', 'Hitam', NULL, 175000.00, 86, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(32, 22, 'DUMMY-0022', 'Hitam', NULL, 3500000.00, 93, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(33, 23, 'DUMMY-0023', 'Putih', NULL, 85000.00, 100, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(34, 24, 'DUMMY-0024', 'Putih', NULL, 110000.00, 26, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(35, 25, 'DUMMY-0025', 'Putih', NULL, 65000.00, 33, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(36, 26, 'DUMMY-0026', 'Putih', NULL, 275000.00, 40, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(37, 27, 'DUMMY-0027', 'Putih', NULL, 95000.00, 47, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(38, 28, 'DUMMY-0028', 'Putih', NULL, 150000.00, 54, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(39, 29, 'DUMMY-0029', 'Putih', NULL, 55000.00, 61, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(40, 30, 'DUMMY-0030', 'Putih', NULL, 225000.00, 68, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(41, 31, 'DUMMY-0031', 'Hitam', NULL, 285000.00, 75, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(42, 32, 'DUMMY-0032', 'Hitam', NULL, 175000.00, 82, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(43, 33, 'DUMMY-0033', 'Hitam', NULL, 125000.00, 89, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(44, 34, 'DUMMY-0034', 'Hitam', NULL, 150000.00, 96, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(45, 35, 'DUMMY-0035', 'Hitam', NULL, 135000.00, 22, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(46, 36, 'DUMMY-0036', 'Hitam', NULL, 95000.00, 29, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(47, 37, 'DUMMY-0037', 'Hitam', NULL, 75000.00, 36, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(48, 38, 'DUMMY-0038', 'Hitam', NULL, 45000.00, 43, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(49, 39, 'DUMMY-0039', 'Hitam', NULL, 55000.00, 50, '2026-11-23 09:10:36', '2026-11-23 09:10:36'),
(50, 40, 'DUMMY-0040', 'Hitam', NULL, 65000.00, 57, '2026-11-23 09:10:36', '2026-11-23 09:10:36');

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
('4gWbZI9KkkZRmL3kBYTmOtu3pUYpunCHnaqXoGaJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.151.1 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'eyJfdG9rZW4iOiJuT05GbGRrTXhGeXVaNkY2NVBNazQ5SUdyWHZJbEhsT3BYOW5YVUhPIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1798560545),
('QdQRbAHYlthnIunUx0kMMerw724BHLNtojxBNL4T', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJzbE9iSXBWdWFieFlBRGhyQkZkRnI2QkdQVjlwbncxV1VlWEd3VGtNIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2N1c3RvbWVyXC9wcm9kdWN0c1wvMTEiLCJyb3V0ZSI6ImN1c3RvbWVyLnByb2R1Y3RzLnNob3cifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiN2JmNTBkNTY0MmM5MzYyYTI1NWFkNTIyMzVjNmM5MTQyMDE1NmVlZjkzZTdiODBmMjVmZTYyMjVjOTQ3OGFiNCJ9', 1798564293);

-- --------------------------------------------------------

--
-- Struktur dari tabel `shipping_rates`
--

CREATE TABLE `shipping_rates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `shipping_service_id` bigint(20) UNSIGNED NOT NULL,
  `shipping_zone_id` bigint(20) UNSIGNED NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `estimated_days` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `shipping_rates`
--

INSERT INTO `shipping_rates` (`id`, `shipping_service_id`, `shipping_zone_id`, `price`, `estimated_days`, `created_at`, `updated_at`) VALUES
(2, 2, 2, 13000.00, 3, '2026-12-02 00:00:03', '2026-12-02 00:00:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `shipping_services`
--

CREATE TABLE `shipping_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `courier_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(30) NOT NULL,
  `description` text DEFAULT NULL,
  `estimated_days` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `shipping_services`
--

INSERT INTO `shipping_services` (`id`, `courier_id`, `name`, `code`, `description`, `estimated_days`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 2, 'Premium', 'PRM', 'Premium oke', 2, 1, '2026-12-01 23:59:08', '2026-12-01 23:59:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `shipping_zones`
--

CREATE TABLE `shipping_zones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `province` varchar(255) NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `shipping_zones`
--

INSERT INTO `shipping_zones` (`id`, `name`, `province`, `city`, `postal_code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Bandung Raya', 'Jawa Barat', 'Bandung', '40257', 'Wilayah pengiriman Bandung dan sekitarnya', 1, '2026-11-23 01:11:39', '2026-11-23 01:11:39'),
(2, 'Jakarta Raya', 'DKI JAKARTA', 'Jakpus', '123', 'Jakpus oke', 1, '2026-12-01 23:59:47', '2026-12-01 23:59:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'pelanggan',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Customer Setia', 'pelanggan@test.com', NULL, '$2y$12$2Mum56T8uaLagVCO7uPzQeZaKNQzWwxUwtqalF2f5KUO59v1Bh/M2', 'pelanggan', NULL, '2026-11-22 23:22:50', '2026-12-12 21:57:40'),
(2, 'Administrator', 'admin@tokoonline.com', NULL, '$2y$12$dFFbV9r1te0G2AiX5IdsDuOz3dCkVhE.uluo4AjyuOJNvFElAVI2y', 'admin', NULL, '2026-11-22 23:24:39', '2026-11-22 23:24:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `vouchers`
--

CREATE TABLE `vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL,
  `discount_value` decimal(12,2) NOT NULL,
  `min_purchase` decimal(12,2) NOT NULL DEFAULT 0.00,
  `max_discount` decimal(12,2) DEFAULT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `usage_limit` int(10) UNSIGNED DEFAULT NULL,
  `usage_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `vouchers`
--

INSERT INTO `vouchers` (`id`, `name`, `code`, `description`, `discount_type`, `discount_value`, `min_purchase`, `max_discount`, `starts_at`, `ends_at`, `usage_limit`, `usage_count`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Promo Awal Bulan', 'HEMAT10', 'Dapatkan diskon 10% untuk pembelian produk dengan minimal transaksi Rp100.000.', 'percentage', 10.00, 100000.00, 25000.00, '2026-11-23 08:00:00', '2026-12-31 23:59:59', 100, 0, 1, '2026-11-23 01:25:15', '2026-12-29 10:11:12'),
(2, 'audit12', 'AUDITHEBAT10', 'hemat puas mantap', 'percentage', 15.00, 100000.00, 20000.00, '2026-12-01 14:02:00', '2026-12-12 14:02:00', 10, 0, 1, '2026-12-02 00:03:15', '2026-12-02 00:03:50'),
(3, 'Rabu', 'RABU10', 'bismillah gampang', 'percentage', 10.00, 100000.00, 20000.00, '2026-12-01 17:08:00', '2026-12-17 17:08:00', NULL, 0, 1, '2026-12-02 03:08:28', '2026-12-02 03:08:28');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_name_unique` (`name`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `couriers`
--
ALTER TABLE `couriers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `couriers_name_unique` (`name`),
  ADD UNIQUE KEY `couriers_code_unique` (`code`);

--
-- Indeks untuk tabel `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_addresses_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_brand_id_foreign` (`brand_id`),
  ADD KEY `products_voucher_id_foreign` (`voucher_id`);

--
-- Indeks untuk tabel `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_variants_sku_unique` (`sku`),
  ADD KEY `product_variants_product_id_foreign` (`product_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `shipping_rates`
--
ALTER TABLE `shipping_rates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `shipping_rates_shipping_service_id_shipping_zone_id_unique` (`shipping_service_id`,`shipping_zone_id`),
  ADD KEY `shipping_rates_shipping_zone_id_foreign` (`shipping_zone_id`);

--
-- Indeks untuk tabel `shipping_services`
--
ALTER TABLE `shipping_services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `shipping_services_courier_id_code_unique` (`courier_id`,`code`);

--
-- Indeks untuk tabel `shipping_zones`
--
ALTER TABLE `shipping_zones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shipping_zones_province_city_index` (`province`,`city`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indeks untuk tabel `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vouchers_code_unique` (`code`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `couriers`
--
ALTER TABLE `couriers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `customer_addresses`
--
ALTER TABLE `customer_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT untuk tabel `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT untuk tabel `shipping_rates`
--
ALTER TABLE `shipping_rates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `shipping_services`
--
ALTER TABLE `shipping_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `shipping_zones`
--
ALTER TABLE `shipping_zones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD CONSTRAINT `customer_addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `shipping_rates`
--
ALTER TABLE `shipping_rates`
  ADD CONSTRAINT `shipping_rates_shipping_service_id_foreign` FOREIGN KEY (`shipping_service_id`) REFERENCES `shipping_services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `shipping_rates_shipping_zone_id_foreign` FOREIGN KEY (`shipping_zone_id`) REFERENCES `shipping_zones` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `shipping_services`
--
ALTER TABLE `shipping_services`
  ADD CONSTRAINT `shipping_services_courier_id_foreign` FOREIGN KEY (`courier_id`) REFERENCES `couriers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
