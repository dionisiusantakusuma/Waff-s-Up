-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 12:53 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12 

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rwsleklu_dbWaff`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_12_05_134916_create_stok_table', 2),
(6, '2025_12_05_144445_create_orders_table', 3),
(7, '2025_12_07_191857_add_status_and_estimation_to_orders_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `kode_order` varchar(255) NOT NULL,
  `total_item` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `estimasi_menit` int(11) NOT NULL DEFAULT 20
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `kode_order`, `total_item`, `total_harga`, `status`, `payment`, `created_at`, `updated_at`, `estimasi_menit`) VALUES
(31, 2, 'INV-1765356757XKA0E', 4, 128, 'pending', NULL, '2025-12-10 01:52:37', '2025-12-10 01:52:37', 20),
(32, 6, 'INV-1765356847YCFCG', 4, 128, 'confirmed', 'payment/fIrSXOLCJMJSMkROfHXSRY4ZX65isFRferrjRjOg.jpg', '2025-12-10 01:54:07', '2025-12-10 02:41:52', 20);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `stok_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `stok_id`, `qty`, `harga`, `created_at`, `updated_at`) VALUES
(45, 31, 14, 4, 32, '2025-12-10 01:52:37', '2025-12-10 01:52:37'),
(46, 32, 14, 4, 32, '2025-12-10 01:54:07', '2025-12-10 01:54:07');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stok`
--

CREATE TABLE `stok` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `gambar` varchar(255) DEFAULT NULL,
  `harga` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stok`
--

INSERT INTO `stok` (`id`, `nama`, `deskripsi`, `stok`, `gambar`, `harga`, `created_at`, `updated_at`) VALUES
(4, 'Shimmering Choco', NULL, 100, 'menu/5eatZ7xHiVKpDnh6EbRzJxQKyx9sY9fVz75cEryx.png', 45.00, '2025-12-08 23:00:14', '2025-12-08 23:03:11'),
(5, 'Oreo Tiramisu Supreme', NULL, 100, 'menu/7Jh0LseHlWqd0Go10F1xVu7PBfKKmJ1Byu3lRvnK.png', 45.00, '2025-12-08 23:03:43', '2025-12-08 23:03:43'),
(6, 'Muscat Bliss', NULL, 100, 'menu/Ii4Chl4vx3axIAVCqkKCdiA69V7dI3WFfyCCfegK.png', 45.00, '2025-12-08 23:20:38', '2025-12-08 23:20:38'),
(7, 'Creamy Berry Lychee', NULL, 100, 'menu/uAAjF5FRh3lmc11t652unArDXZbGfAAw3SKr8Kjt.png', 45.00, '2025-12-08 23:21:37', '2025-12-08 23:21:37'),
(8, 'Mentai Waffle', NULL, 100, 'menu/rIjwNuk3uiMr0CdtJHWaIAyjzsab9OeOP2W03dGt.png', 35.00, '2025-12-08 23:40:30', '2025-12-08 23:40:57'),
(9, 'Bolognese Waffle', NULL, 99, 'menu/VydKeAt4qNRcFSifNxA3nqKpGjQbNCsHPZLrjmDC.png', 35.00, '2025-12-08 23:41:46', '2025-12-09 06:19:53'),
(10, 'Mushroom Waffle', NULL, 98, 'menu/T60IkNufsc3OtzChOdqNYXIJvAtFcKBlxshGjl1m.png', 35.00, '2025-12-08 23:42:11', '2025-12-09 06:20:01'),
(11, 'Choco Waffle', NULL, 98, 'menu/XnN5Gs4xJRnSLq6fNvETMyDjQCLjive6X0gEQrQq.png', 20.00, '2025-12-08 23:45:06', '2025-12-09 06:20:01'),
(12, 'Strawberry Waffle', NULL, 95, 'menu/UKl9obBDcY9oAAbNPz5p2Y9zgVlvJsWrvngee0GR.png', 20.00, '2025-12-08 23:46:15', '2025-12-09 06:20:01'),
(13, 'Dimsum Original', NULL, 98, 'menu/TKgcbXhgPT18XMH0QSSyta44thhvhz1pVAur9Gmv.png', 30.00, '2025-12-08 23:47:24', '2025-12-09 05:04:50'),
(14, 'Dimsum Mentai', NULL, 92, 'menu/nAXjXr61AKS7bkaqgirDC3bv5VjCanBuI3e5BctV.png', 32.00, '2025-12-08 23:48:13', '2025-12-10 01:54:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(15) NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'dio', '12345678', '$2y$10$ckENQhv/Jt4JjFNMPz6Hku0qB823UCTto9AJkP02YdeJLvjBLu4Ne', 'user', NULL, '2025-12-05 06:40:44', '2025-12-05 06:40:44'),
(2, 'D', '10', '$2y$10$Tvf7AgPlzQ.8FjbX/8wh0u6LEjrqgwlq6HV2YsHd0tctm9XFrskaW', 'user', NULL, '2025-12-08 22:28:17', '2025-12-08 22:28:17'),
(3, 'admin', 'admin', '$2y$10$XtDoHE1/dig9OMY/I7nDxO7.2VVNZMnPK/f7K.7SO1eoxywZJIpsi', 'admin', NULL, '2025-12-09 00:03:04', '2025-12-09 00:03:04'),
(6, 'Dionisius', '082137045350', '$2y$10$94n7iIkySGQJk/cDuWP4Uured6OjI6V7/3W9hFetonWo63Qvwubie', 'user', NULL, '2025-12-09 05:04:06', '2025-12-09 05:04:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_kode_order_unique` (`kode_order`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `stok`
--
ALTER TABLE `stok`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stok`
--
ALTER TABLE `stok`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
