-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 08, 2026 at 12:41 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `company_profile`
--

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `name`, `logo`, `created_at`, `updated_at`) VALUES
(2, 'Pertamina', 'clients/6a260d021925f_1780878594.jpg', '2026-06-08 00:29:54', '2026-06-08 00:29:54'),
(3, 'Cat', 'clients/6a260d1bd7fb0_1780878619.png', '2026-06-08 00:30:19', '2026-06-08 00:30:19'),
(4, 'Kementrian Perhubungan', 'clients/6a260d293aa70_1780878633.jpg', '2026-06-08 00:30:33', '2026-06-08 00:30:33'),
(5, 'Elnusa', 'clients/6a260d30bbd79_1780878640.png', '2026-06-08 00:30:40', '2026-06-08 00:30:40'),
(6, 'EMP', 'clients/6a260d39ca508_1780878649.jpg', '2026-06-08 00:30:49', '2026-06-08 00:30:49'),
(7, 'Halliburton', 'clients/6a260d41d131c_1780878657.png', '2026-06-08 00:30:57', '2026-06-08 00:30:57'),
(8, 'Pelindo III', 'clients/6a260d4b7106d_1780878667.jpg', '2026-06-08 00:31:07', '2026-06-08 00:31:07'),
(9, 'PJB', 'clients/6a260d556c609_1780878677.png', '2026-06-08 00:31:17', '2026-06-08 00:31:17'),
(10, 'PLN P', 'clients/6a260d5d24c0f_1780878685.jpg', '2026-06-08 00:31:25', '2026-06-08 00:31:25'),
(11, 'PP', 'clients/6a260d6520aec_1780878693.png', '2026-06-08 00:31:33', '2026-06-08 00:31:33'),
(12, 'PSN', 'clients/6a260d6c7eb23_1780878700.jpg', '2026-06-08 00:31:40', '2026-06-08 00:31:40'),
(13, 'PTPTN XI', 'clients/6a260d751fb25_1780878709.jpg', '2026-06-08 00:31:49', '2026-06-08 00:31:49'),
(14, 'PTPN X', 'clients/6a260d7e839ae_1780878718.jpg', '2026-06-08 00:31:58', '2026-06-08 00:31:58');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int NOT NULL,
  `address` text,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `maps_embed` text,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `address`, `phone`, `email`, `maps_embed`, `updated_at`) VALUES
(1, 'Komplek Ruko Palem Ganda Asri, No 10. Jl Meruyung Raya,          Meruyung, Limo, Kota Depok, Jawa Barat, 16514', '+62 812 1100 9385', 'ipung@cakrawalamandiri.com', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.363491847235!2d106.69934317481137!3d-6.3469555620956415!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e59f0f2bc7fd%3A0x6fbb330e8c5787fd!2sJl.%20Raya%20Puspitek%20No.10a%2C%20Bakti%20Jaya%2C%20Kec.%20Setu%2C%20Kota%20Tangerang%20Selatan%2C%20Banten%2015315!5e0!3m2!1sid!2sid!4v1780878980516!5m2!1sid!2sid\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', '2026-06-08 00:36:41');

-- --------------------------------------------------------

--
-- Table structure for table `hero`
--

CREATE TABLE `hero` (
  `id` int NOT NULL,
  `company_name` varchar(100) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `background_image` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `hero`
--

INSERT INTO `hero` (`id`, `company_name`, `tagline`, `logo`, `background_image`, `updated_at`) VALUES
(1, 'PT CAKRAWALA INDONESIA MANDIRI', 'General Trading, Construction and Electrical', 'hero/6a26054d5cd65_1780876621.png', 'hero/6a26054d5d84e_1780876621.jpeg', '2026-06-07 23:59:00');

-- --------------------------------------------------------

--
-- Table structure for table `kata_pengantar`
--

CREATE TABLE `kata_pengantar` (
  `id` int NOT NULL,
  `description` text,
  `quote` text,
  `image` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kata_pengantar`
--

INSERT INTO `kata_pengantar` (`id`, `description`, `quote`, `image`, `updated_at`) VALUES
(1, '<p class=\"ql-align-justify\"><strong>PT. CIM (Cakrawala Indonesia Mandiri) adalah perusahaan swasta yang didirikan pada 2014 dan bergerak dalam bidang Service dan general trading untuk beberapa sektor industri seperti Konstruksi dan Electrical, berlokasi di Jl. Meruyung Raya, Ruko Komplek Palem Ganda Asri no 10, Limo, Kota Depok, Jawa Barat. PT. CIM selalu menekankan pada aspek profesional, berorientasi pada kualitas dan ketepatan waktu dalam pelayanan kebutuhan costumer.</strong></p><p class=\"ql-align-justify\"><strong>&nbsp;</strong></p><p class=\"ql-align-justify\"><strong>Dengan berdasar pada motto perusahaan kami, “The Right Partner For Your Business”, PT. CIM selalu berusaha memberikan pelayan yang terbaik untuk semua costumer, bukan hanya sebagai supplier, kami berusaha menjadi Partner&nbsp;terbaik dalam bisnis anda.</strong></p><p class=\"ql-align-justify\"><strong>&nbsp;</strong></p><p class=\"ql-align-justify\"><strong>&nbsp;</strong></p><p><br></p>', 'Pelayanan terbaik dapat dicapai oleh PT. Cakrawala Indonesia Mandiri, dengan dukungan seluruh sumber daya perusahaan yang professional, dan penerapan manajemen efektif-eﬁsien.', 'kata-pengantar/6a26072cd6ab5_1780877100.png', '2026-06-08 00:05:00');

-- --------------------------------------------------------

--
-- Table structure for table `misi`
--

CREATE TABLE `misi` (
  `id` int NOT NULL,
  `content` text NOT NULL,
  `sort_order` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `misi`
--

INSERT INTO `misi` (`id`, `content`, `sort_order`, `created_at`, `updated_at`) VALUES
(6, 'Memberikan effisiensi dalam pengadaan barang kebutuhan operasional', 2, '2026-06-08 00:06:54', '2026-06-08 00:07:04'),
(7, 'Memberikan solusi dan team yang handal, solid dalam setiap project', 3, '2026-06-08 00:07:10', '2026-06-08 00:07:10'),
(8, 'Memberikan layanan yang tepat mulai dari pengadaan, service hingga delivery', 4, '2026-06-08 00:07:18', '2026-06-08 00:07:18'),
(9, 'Dengan jaringan yang luas, kemampuan searching yang handal dan tim yang solid, siap untuk bersaing dengan pola bisnis modern', 5, '2026-06-08 00:07:25', '2026-06-08 00:07:25');

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(2, 'Gedung', '', '2026-06-08 00:09:43', '2026-06-08 00:10:14'),
(3, 'Kantor', '', '2026-06-08 00:10:21', '2026-06-08 00:10:21'),
(4, 'Irigasi', '', '2026-06-08 00:10:29', '2026-06-08 00:10:29'),
(5, 'Gudang', '', '2026-06-08 00:10:33', '2026-06-08 00:10:33'),
(6, 'Hydrant', '', '2026-06-08 00:10:41', '2026-06-08 00:10:41'),
(7, 'Fire Alarm System', '', '2026-06-08 00:10:50', '2026-06-08 00:10:50');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `category_id`, `image`, `created_at`, `updated_at`) VALUES
(2, 3, 'products/6a2608a67e32a_1780877478.jpeg', '2026-06-08 00:11:18', '2026-06-08 00:11:18'),
(3, 7, 'products/6a2608e63f479_1780877542.jpeg', '2026-06-08 00:12:22', '2026-06-08 00:12:22'),
(4, 6, 'products/6a2608fa78fb5_1780877562.jpeg', '2026-06-08 00:12:42', '2026-06-08 00:12:42'),
(5, 5, 'products/6a260901abd19_1780877569.jpeg', '2026-06-08 00:12:49', '2026-06-08 00:12:49'),
(6, 4, 'products/6a2609073c47e_1780877575.jpeg', '2026-06-08 00:12:55', '2026-06-08 00:12:55'),
(7, 2, 'products/6a26090eddd74_1780877582.jpeg', '2026-06-08 00:13:02', '2026-06-08 00:13:02');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int NOT NULL,
  `project_name` varchar(200) NOT NULL,
  `client` varchar(100) DEFAULT NULL,
  `description` text,
  `year` year DEFAULT NULL,
  `status` enum('selesai','on_progress') DEFAULT 'selesai',
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `project_name`, `client`, `description`, `year`, `status`, `image`, `created_at`, `updated_at`) VALUES
(4, 'PT. PERTAMINA EP', 'PT. PERTAMINA EP', '0', '2026', 'selesai', '', '2026-06-08 00:15:19', '2026-06-08 00:15:19'),
(5, 'PT. VISI MULTI ARTHA', 'PT. VISI MULTI ARTHA', '0', '2026', 'selesai', '', '2026-06-08 00:15:53', '2026-06-08 00:16:02'),
(6, 'PT. Halliburton Indonesia', 'PT. Halliburton Indonesia', '0', '2026', 'selesai', '', '2026-06-08 00:17:04', '2026-06-08 00:17:04'),
(7, 'PT. PP (Persero)', 'PT. PP (Persero)', '0', '2026', 'selesai', '', '2026-06-08 00:17:50', '2026-06-08 00:17:50'),
(8, 'PT. PLN PUSHARLIS', 'PT. PLN PUSHARLIS', '0', '2026', 'selesai', '', '2026-06-08 00:18:26', '2026-06-08 00:18:26'),
(9, 'PT. PLN (Persero) UIT JBT (Jawa Bagian Tengah)', 'PT. PLN (Persero) UIT JBT (Jawa Bagian Tengah)', '0', '2024', 'on_progress', '', '2026-06-08 00:19:09', '2026-06-08 00:20:16'),
(10, 'PT. PLN (Persero) UIT JBTB (Jawa Bagian Timur dan Bali)', 'PT. PLN (Persero) UIT JBTB (Jawa Bagian Timur dan Bali)', '0', '2024', 'on_progress', '', '2026-06-08 00:19:44', '2026-06-08 00:20:03'),
(11, 'PT. PLN (Persero) UIT JBB (Jawa Bagian Barat)', 'PT. PLN (Persero) UIT JBB (Jawa Bagian Barat)', '0', '2024', 'on_progress', '', '2026-06-08 00:21:35', '2026-06-08 00:21:35'),
(12, 'PT. Pasifik Satelit Nusantara', 'PT. Pasifik Satelit Nusantara', '0', '2024', 'selesai', '', '2026-06-08 00:22:30', '2026-06-08 00:22:30'),
(13, 'PT. Pelabuhan Indonesia (Persero) Regional 3', 'PT. Pelabuhan Indonesia (Persero) Regional 3', '0', '2026', 'selesai', '', '2026-06-08 00:23:47', '2026-06-08 00:23:47'),
(14, 'PT. Perkebunan Nusantara XI', 'PT. Perkebunan Nusantara XI', '0', '2026', 'selesai', '', '2026-06-08 00:24:21', '2026-06-08 00:24:21'),
(15, 'PT. Perkebunan Nusantara X', 'PT. Perkebunan Nusantara X', '0', '2026', 'selesai', '', '2026-06-08 00:25:58', '2026-06-08 00:25:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('aktif','tidak') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `status`, `created_at`, `updated_at`) VALUES
(3, 'Administrator', 'admin@company.com', '$2y$10$Hhy/sBBGLFc0HBBIiofyGuT9ZJNO7rhz0jof3J8.jw.ELkaf9L0ua', 'aktif', '2026-05-22 08:37:34', '2026-05-22 08:37:34'),
(4, 'Nando', 'nando@gmail.com', '$2y$10$.ob9VRxmh3GkSFT8ShLA6OANjRbUQIHK0z8Kf7alSK7Ma8gb1gyiK', 'aktif', '2026-06-08 00:39:14', '2026-06-08 00:39:14');

-- --------------------------------------------------------

--
-- Table structure for table `visi`
--

CREATE TABLE `visi` (
  `id` int NOT NULL,
  `content` text NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `visi`
--

INSERT INTO `visi` (`id`, `content`, `updated_at`) VALUES
(1, 'PT. CIM memiliki visi sebagai perusahaan yang selalu mengutamakan profesionalitas, kualitas dan ketepatan waktu dalam pelayanan kebutuhan costumer', '2026-06-08 00:07:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero`
--
ALTER TABLE `hero`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kata_pengantar`
--
ALTER TABLE `kata_pengantar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `misi`
--
ALTER TABLE `misi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `visi`
--
ALTER TABLE `visi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hero`
--
ALTER TABLE `hero`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kata_pengantar`
--
ALTER TABLE `kata_pengantar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `misi`
--
ALTER TABLE `misi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `visi`
--
ALTER TABLE `visi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `product_categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
