-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 22, 2026 at 01:27 PM
-- Server version: 8.4.7
-- PHP Version: 8.4.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `myshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(6, 'Baju', 'Koleksi pakaian atasan: kaos, kemeja, jaket, dan sweater', '2026-08-21 19:03:52', '2026-08-21 19:03:52'),
(7, 'Celana', 'Celana panjang, pendek, jeans, dan chino untuk berbagai gaya', '2026-08-21 19:04:12', '2026-08-21 19:04:12'),
(8, 'Sepatu', 'Sepatu casual, sport, dan formal untuk pria dan wanita', '2026-08-21 19:04:33', '2026-08-21 19:04:33'),
(9, 'Aksesoris', 'Topi, tas, dompet, ikat pinggang, dan pelengkap gaya lainnya', '2026-08-21 19:04:50', '2026-08-21 19:04:50'),
(10, 'Elektronik', 'Gadget dan aksesoris elektronik kebutuhan sehari-hari', '2026-08-21 19:05:25', '2026-08-21 19:05:25'),
(11, 'Peralatan Rumah', 'Perlengkapan dan peralatan rumah tangga', '2026-08-21 19:05:43', '2026-08-21 19:05:43'),
(12, 'Olahraga', 'Perlengkapan dan pakaian untuk aktivitas olahraga', '2026-08-21 19:06:01', '2026-08-21 19:06:01'),
(13, 'Kesehatan & Kecantikan', 'Produk perawatan diri dan kecantikan', '2026-08-21 19:06:22', '2026-08-21 19:06:29');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2024_01_01_000001_create_users_table', 1),
(2, '2024_01_01_000002_create_categories_table', 1),
(3, '2024_01_01_000003_create_products_table', 1),
(4, '2024_01_01_000004_create_profile_table', 1),
(5, '2024_01_01_000005_create_transactions_table', 1),
(6, '2024_01_01_000006_add_demo_fields_to_profile_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int NOT NULL,
  `stock` int NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_category_id_foreign` (`category_id`)
) ENGINE=MyISAM AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `image`, `description`, `price`, `stock`, `category_id`, `created_at`, `updated_at`) VALUES
(2, 'Kaos Combed 24s Hitam', 'products/2d6oWHWrbdcLIvzNJkI1RQFMRLvqnlBy1NZle4z4.jpg', 'bahan yang nyaman dan pas dibadan', 85000, 70, 6, '2026-08-21 19:11:39', '2026-08-21 19:18:09'),
(3, 'Kaos Combed 24s Putih', 'products/tSsuLbWrV1SeqkmwreJ9aiyOuFf0cvU2fwOJbWF6.jpg', 'Varian warna putih dari kaos combed 24s, bahan tebal namun tetap nyaman dan tidak mudah melar setelah dicuci berulang kali.', 85000, 50, 6, '2026-08-21 19:13:30', '2026-08-21 19:13:30'),
(4, 'Kemeja Flanel Kotak', 'products/05otwSpdeK3swZDx8AiYd2e632yvyUmoTJT5OEeT.jpg', 'Kemeja flanel motif kotak-kotak klasik, cocok dipakai langsung atau sebagai outer, memberi kesan santai namun tetap rapi.', 135000, 30, 6, '2026-08-21 19:15:02', '2026-08-21 19:18:48'),
(5, 'Jaket Bomber Navy', 'products/bGLrmnrX3EwuCPnXQpO2IURUYZM3Sk1Opb4EVKjc.jpg', 'Jaket bomber warna navy dengan bahan tebal dan hangat, dilengkapi resleting berkualitas serta jahitan rapi di setiap sisinya.', 350000, 25, 6, '2026-08-21 19:16:11', '2026-08-21 19:19:14'),
(6, 'Sweater Rajut Krem', 'products/NXvkXQ7xyXgb6LG9DlySDFJkDevtPiNireDEMk2i.jpg', 'Sweater rajut warna krem yang hangat dan lembut, cocok dipakai saat cuaca dingin atau untuk gaya kasual sehari-hari.', 200000, 8, 6, '2026-08-21 19:17:21', '2026-08-21 19:17:21'),
(7, 'Celana Jeans Slimfit', 'products/aOi1NdaH6GPmuSNX1qUeYs4HLq3o681WRdC14vGJ.webp', 'Celana jeans model slimfit yang pas di badan, bahan denim berkualitas dengan sedikit stretch agar nyaman digunakan seharian.', 150000, 70, 7, '2026-08-21 19:24:13', '2026-08-21 19:24:13'),
(8, 'Celana Chino Cokelat', 'products/GwTlSRPNSAxyi6DA1KUhuAhlbxmRnvVPdX9HPJ8R.webp', 'Celana chino warna cokelat yang serbaguna, cocok dipakai untuk acara formal maupun santai, bahan adem dan tidak mudah kusut.', 145000, 20, 7, '2026-08-21 19:28:03', '2026-08-21 19:28:03'),
(9, 'Celana Cargo Hitam', 'products/sYXH89H1r6dSOLdatzawJr3nKqGW763nSLipLvTD.jpg', 'Celana cargo dengan banyak kantong fungsional, bahan tebal dan tahan lama, cocok untuk aktivitas outdoor maupun sehari-hari.', 180000, 5, 7, '2026-08-21 19:29:38', '2026-08-21 19:29:38'),
(10, 'Sepatu Sneakers Putih', 'products/RmvBPO2comQZGfDG7JQOOeFRsWZ7l7g5Drwwouva.jpg', 'Sepatu sneakers warna putih dengan desain minimalis, ringan dipakai dan cocok dipadukan dengan berbagai jenis outfit.', 175000, 15, 8, '2026-08-21 19:30:58', '2026-08-21 19:30:58'),
(11, 'Sepatu Slip-On Hitam', 'products/XeGgv61p0mAmI3Ass7RZEr9WdT5aGP0QZgAK1O6h.jpg', 'Sepatu slip-on tanpa tali yang praktis dipakai, sol empuk dan ringan, cocok untuk aktivitas santai maupun kerja.', 200000, 10, 8, '2026-08-21 19:32:39', '2026-08-21 19:32:39'),
(12, 'Sepatu Boots Cokelat', 'products/tM80Z465ERAe5ajROhXv7VzvsAFfLgiv8Als6QP3.jpg', 'Sepatu boots warna cokelat dengan bahan kulit sintetis premium, memberi kesan maskulin dan tahan lama dipakai.', 245000, 29, 8, '2026-08-21 19:34:14', '2026-08-21 20:29:34'),
(13, 'Topi Baseball Cap', 'products/MvlQU2RhBlvJNYsodU0s9zcFTvwU8Zniw39Fynee.jpg', 'Topi baseball dengan desain simpel dan strap belakang yang bisa disesuaikan, cocok untuk melengkapi gaya kasual harian.', 45000, 30, 9, '2026-08-21 19:41:13', '2026-08-21 20:28:58'),
(14, 'Tas Selempang Canvas', 'products/2PU3SjDMfHYffXw6bXTc9xsw9Na6AbUijDRXvwSG.jpg', 'Tas selempang berbahan canvas tebal, muat untuk barang-barang penting harian, dilengkapi tali yang bisa diatur panjangnya.', 95000, 20, 9, '2026-08-21 19:42:13', '2026-08-21 20:28:29'),
(15, 'Dompet Kulit Sintetis', 'products/vZQ3mLWh4P8tPB05DXBKv2Eq15Mp7jZzVaZK3XYa.jpg', 'Dompet berbahan kulit sintetis dengan banyak slot kartu, desain simpel dan tipis sehingga mudah dibawa ke mana saja.', 65000, 22, 9, '2026-08-21 19:43:31', '2026-08-21 19:43:31'),
(16, 'Ikat Pinggang Kulit', 'products/Goij7BHrNxkzNzLlJQ8hKZf6CmrjkBjLv8p5htpc.jpg', 'Ikat pinggang berbahan kulit dengan gesper logam kokoh, cocok melengkapi tampilan formal maupun kasual.', 130000, 35, 9, '2026-08-21 19:44:45', '2026-08-21 19:44:45'),
(17, 'Earphone Bluetooth', 'products/aUQfPPzwWswUWMdp7dU1OsLTqR8Ol162qBB2A0wA.jpg', 'Earphone nirkabel dengan koneksi Bluetooth stabil, suara jernih, dan baterai tahan lama untuk pemakaian sehari-hari.', 500000, 13, 10, '2026-08-21 19:46:21', '2026-08-21 20:27:00'),
(18, 'Powerbank 10000mAh', 'products/IlNVgzm7FZBKDJlY0Q0GCFvhGFdp7SIDZnaUvDnO.webp', 'Powerbank kapasitas 10000mAh, ringkas dibawa bepergian, dilengkapi fitur fast charging untuk mengisi daya lebih cepat.', 399000, 25, 10, '2026-08-21 19:47:54', '2026-08-21 19:47:54'),
(19, 'Case Handphone Universal', 'products/IQlqY79o0pUbEyPmaF4btbNmDY1WlVKu9NhFroYM.webp', 'Case pelindung handphone berbahan silikon lentur, melindungi dari benturan dan goresan tanpa menambah beban berlebih.', 40000, 35, 9, '2026-08-21 19:49:16', '2026-08-21 19:49:16'),
(20, 'Setrika Listrik Mini', 'products/8CAaIiELeGygTuJmqkyFVLfFTh78EHJijZvqYLbs.jpg', 'Setrika listrik ukuran mini yang ringan dan hemat daya, cocok untuk kebutuhan rumah tangga maupun dibawa saat bepergian.', 120000, 10, 11, '2026-08-21 19:52:02', '2026-08-21 19:52:02'),
(21, 'Rak Sepatu Lipat', 'products/IwE9mtGCy7txY3xgmPm3sQ8HczeAVhGlVXr8PiMj.jpg', 'Rak sepatu dengan desain lipat yang hemat tempat, mudah dipasang dan cukup kuat menampung banyak pasang sepatu.', 140000, 18, 11, '2026-08-21 19:53:21', '2026-08-21 19:53:21'),
(22, 'Matras Yoga', 'products/cFUmhSdabOgVyE6Mk6gmGtHpigo1KvHLfWT9iOq8.jpg', 'Matras yoga anti-slip dengan ketebalan pas, nyaman digunakan untuk yoga, peregangan, maupun olahraga lantai lainnya.', 65000, 10, 12, '2026-08-21 19:55:06', '2026-08-21 19:55:06'),
(23, 'Botol Minum Olahraga', 'products/DvQAedTOmtwjJsAabMMYPkJhN1IoF0B3mXmdPcIL.jpg', 'Botol minum dengan bahan food grade dan desain ergonomis, cocok dibawa saat berolahraga atau aktivitas luar ruangan.', 120000, 15, 12, '2026-08-21 19:56:42', '2026-08-21 19:56:42'),
(24, 'Sarung Tangan Gym', 'products/Bwfdh4UATI4sTApmBX5p1qqtsj4V40SVr406CEjv.webp', 'Sarung tangan olahraga dengan bantalan empuk di telapak tangan, melindungi tangan saat mengangkat beban di gym.', 50000, 19, 12, '2026-08-21 19:57:44', '2026-08-21 20:26:13'),
(25, 'Hand Sanitizer 250ml', 'products/GQihPPBnh0wy9MefELDWiK20cWiSHGlIQCgiUSSp.jpg', 'Hand sanitizer ukuran 250ml dengan formula lembut di kulit, efektif membersihkan tangan tanpa membuat kering.', 55000, 15, 13, '2026-08-21 19:59:12', '2026-08-21 20:25:33'),
(26, 'Masker Wajah Charcoal', 'products/e71wCkvCEKlXqzvLQXmRksYSmr3YxpgmDHYYVLkk.png', 'Masker wajah berbahan dasar charcoal yang membantu mengangkat kotoran dan minyak berlebih pada wajah.', 80000, 70, 13, '2026-08-21 20:00:22', '2026-08-21 20:00:22');

-- --------------------------------------------------------

--
-- Table structure for table `profile`
--

DROP TABLE IF EXISTS `profile`;
CREATE TABLE IF NOT EXISTS `profile` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `age` int NOT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('Male','Female','Other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationality` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `languages` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `profile_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `profile`
--

INSERT INTO `profile` (`id`, `age`, `bio`, `user_id`, `first_name`, `last_name`, `gender`, `nationality`, `languages`, `created_at`, `updated_at`) VALUES
(1, 20, 'hai aku rudy', 3, NULL, NULL, NULL, NULL, NULL, '2026-08-20 16:11:06', '2026-08-20 16:11:06'),
(2, 18, 'halo aku ami dari bandung', 4, 'amy yyyyy', 'amiiii', 'Female', 'Indonesian', '[\"Bahasa Indonesia\"]', '2026-08-21 18:32:48', '2026-08-21 18:48:02'),
(3, 38, 'Leader yang baik hati', 1, 'bambang', 'ardi', 'Male', 'Indonesian', '[\"Bahasa Indonesia\", \"English\"]', '2026-08-21 19:20:33', '2026-08-21 19:20:33'),
(4, 18, 'saya adalah ardi si karyawan', 6, 'ardi', 'galdi', 'Male', 'Indonesian', '[\"Bahasa Indonesia\", \"English\"]', '2026-08-21 20:24:03', '2026-08-21 20:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('nJ4kY75h3kFTxG0rwxR5v8RAMBv3ENWqWj1TaRQi', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJlUWozQmlqUlh1aXVEbVZ4d0Y1a3ZCZ2pvV2RmUlpGSm1ZbVBoalRrIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1787369420),
('C18oqN2wLErERlqsYlk0pIntsBl3Sm0Vpx6GGDo2', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJCNmxCQks1UkN5Tm53RDE3QWozZWZxUGg5bExuMkVJdEpIYmdremt3IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3RyYW5zYWN0aW9uXC9jcmVhdGU/cHJvZHVjdF9pZD0yNiIsInJvdXRlIjoidHJhbnNhY3Rpb24uY3JlYXRlIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==', 1787402767);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
CREATE TABLE IF NOT EXISTS `transactions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` enum('in','out') COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transactions_product_id_foreign` (`product_id`),
  KEY `transactions_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `product_id`, `user_id`, `type`, `amount`, `notes`, `created_at`, `updated_at`) VALUES
(8, 24, 6, 'out', 1, 'Sample untuk konten', '2026-08-21 20:26:13', '2026-08-21 20:26:13'),
(7, 25, 6, 'out', 20, 'Pesanan grosir', '2026-08-21 20:25:33', '2026-08-21 20:25:33'),
(4, 2, 1, 'in', 20, 'Restock dari supplier', '2026-08-21 19:18:09', '2026-08-21 19:18:09'),
(5, 4, 1, 'out', 5, 'Penjualan online', '2026-08-21 19:18:48', '2026-08-21 19:18:48'),
(6, 5, 1, 'in', 10, 'Restock akhir bulan', '2026-08-21 19:19:14', '2026-08-21 19:19:14'),
(9, 17, 6, 'out', 5, 'Penjualan online', '2026-08-21 20:27:00', '2026-08-21 20:27:00'),
(10, 14, 7, 'in', 8, 'Retur pelanggan', '2026-08-21 20:28:29', '2026-08-21 20:28:29'),
(11, 13, 7, 'out', 10, 'Pesanan grosir', '2026-08-21 20:28:58', '2026-08-21 20:28:58'),
(12, 12, 7, 'in', 25, 'Restock dari supplier', '2026-08-21 20:29:34', '2026-08-21 20:29:34');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('staff','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Investory', 'admin@investory.test', NULL, '$2y$12$iOFnBANE/xw0zaZPgS1IEeNq5fqAgdxUgAHhrdhGHraRXsSeqlqCO', 'admin', 'THuLj06LW2WzJwoUbvTqYhRG1in2sQlErwDf2qeOk7Hh1hwnBG9DL9xMPnXy', '2026-08-20 16:04:16', '2026-08-20 16:04:16'),
(2, 'Staff Investory', 'staff@investory.test', NULL, '$2y$12$APRgxTBQ/vqpxJcS5xdkb.EfrGnA7anRYgNElUI2RoFWChSMLgOJS', 'staff', NULL, '2026-08-20 16:04:16', '2026-08-20 16:04:16'),
(7, 'Dion', 'DIon@gmail.com', NULL, '$2y$12$cGOnGr4Jlm7rhGUFZXqaReBxlJb9G12doYaGah.IttbAI2G.gJwRu', 'staff', NULL, '2026-08-21 20:27:47', '2026-08-21 20:27:47'),
(6, 'Staff', 'staff@gmail.com', NULL, '$2y$12$jSJ8l9fnruDFGjymHKFiYOR2PYGLaDZCaQOsYOg2zwwVBnva1RVke', 'staff', NULL, '2026-08-21 20:22:52', '2026-08-21 20:22:52');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
