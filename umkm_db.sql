-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2026 at 04:37 PM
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
-- Database: `umkm_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `admin_name` varchar(50) DEFAULT NULL,
  `action` varchar(100) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `admin_name`, `action`, `details`, `created_at`) VALUES
(1, 'System', 'Dashboard diakses', 'Halaman dashboard admin dibuka', '2026-05-18 05:27:57'),
(2, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 05:28:34'),
(3, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 05:28:36'),
(4, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 05:28:36'),
(5, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 05:28:38'),
(6, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 05:31:16'),
(7, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 05:33:34'),
(8, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 05:36:32'),
(9, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 05:37:48'),
(10, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 05:38:26'),
(11, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:03:49'),
(12, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:11:05'),
(13, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:14:04'),
(14, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:14:10'),
(15, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:15:30'),
(16, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:21:25'),
(17, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:21:48'),
(18, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:24:03'),
(19, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:24:54'),
(20, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:26:31'),
(21, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:32:49'),
(22, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:43:20'),
(23, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:43:39'),
(24, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:43:39'),
(25, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:43:39'),
(26, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:43:58'),
(27, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:43:58'),
(28, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:43:59'),
(29, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:01'),
(30, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:02'),
(31, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:45'),
(32, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:47'),
(33, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:47'),
(34, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:47'),
(35, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:48'),
(36, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:48'),
(37, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:48'),
(38, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:48'),
(39, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:48'),
(40, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:49'),
(41, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:49'),
(42, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:49'),
(43, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:50'),
(44, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:50'),
(45, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:50'),
(46, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:51'),
(47, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:44:58'),
(48, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:45:52'),
(49, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:45:53'),
(50, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 15:46:01'),
(51, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 16:03:22'),
(52, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 16:03:24'),
(53, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-18 16:03:30'),
(54, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 06:41:35'),
(55, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 06:42:05'),
(56, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 06:42:32'),
(57, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 06:46:50'),
(58, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 06:47:09'),
(59, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 06:48:04'),
(60, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 06:51:00'),
(61, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 06:54:08'),
(62, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 06:58:11'),
(63, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 06:58:22'),
(64, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 06:59:59'),
(65, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 07:00:02'),
(66, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 07:05:33'),
(67, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 07:05:36'),
(68, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 07:05:37'),
(69, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 07:07:30'),
(70, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 07:07:31'),
(71, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 07:09:36'),
(72, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 07:11:19'),
(73, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 07:18:02'),
(74, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 07:29:40'),
(75, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 07:31:02'),
(76, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 07:33:19'),
(77, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-19 07:33:20'),
(78, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-20 12:41:06'),
(79, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-20 12:41:37'),
(80, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 14:59:48'),
(81, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:00:06'),
(82, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:00:15'),
(83, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:00:18'),
(84, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:00:28'),
(85, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:00:41'),
(86, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:01:01'),
(87, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:01:24'),
(88, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:01:41'),
(89, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:02:03'),
(90, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:02:23'),
(91, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:02:44'),
(92, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:02:50'),
(93, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:02:52'),
(94, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:02:58'),
(95, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:03:54'),
(96, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:04:08'),
(97, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-24 15:05:53'),
(98, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-25 02:36:41'),
(99, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-28 04:01:54'),
(100, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-28 04:02:05'),
(101, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-28 04:02:15'),
(102, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-28 04:02:20'),
(103, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-28 04:02:36'),
(104, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-28 04:02:40'),
(105, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-28 14:31:55'),
(106, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-28 14:32:53'),
(107, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-28 14:32:55'),
(108, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-28 14:33:07'),
(109, 'admin', 'Dashboard diakses', 'Melihat halaman dashboard', '2026-05-28 14:33:16');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Batik Parang', '2026-05-18 05:30:46'),
(2, 'Batik Kawung', '2026-05-18 05:30:46'),
(3, 'Batik Mega Mendung', '2026-05-18 05:30:46'),
(4, 'Batik Keraton', '2026-05-18 05:30:46'),
(5, 'Batik Pesisir', '2026-05-18 05:30:46');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `description`, `image`, `stock`, `created_at`, `category_id`) VALUES
(4, 'baju batik sunda', 2000000.00, 'baju batik khas sunda', '1779028891_6a09d39b44392.jpg', 50, '2026-05-17 14:41:31', NULL),
(5, 'baju batik jawa barat', 1500000.00, 'baju batik khas jawa barat', '1779028941_6a09d3cd67865.jpg', 75, '2026-05-17 14:42:21', NULL),
(6, 'baju batik wanita', 3000000.00, 'baju batik mega mendung', '1779029022_6a09d41e045dd.jpg', 80, '2026-05-17 14:43:42', NULL),
(7, 'baju bati jawa tengan', 2500000.00, 'baju batik khas jawa tengah', '1779031779_6a09dee347121.jpg', 40, '2026-05-17 15:29:39', NULL),
(8, 'batik khusus wanita', 4000000.00, 'baju batik khas jogja', '1779031836_6a09df1c9a244.jpg', 90, '2026-05-17 15:30:36', NULL),
(12, 'baju batik fasion modern wanita', 2500000.00, 'baju batik khas indonesia untuk wanita', '1779081004_6a0a9f2ca3546.jpg', 100, '2026-05-18 05:10:04', NULL),
(13, 'baju batik mega mendung', 3000000.00, 'batik khas jawa barat', '1779117974_6a0b2f969e52d.jpg', 125, '2026-05-18 15:26:14', 3),
(14, 'baju batik parang', 4000000.00, 'baju batik khas indonesia', '1779118070_6a0b2ff6d7d01.jpg', 75, '2026-05-18 15:27:50', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','buyer') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'admin', '2026-05-17 14:14:51'),
(2, 'buyer1', '40e868c2d8064888a2a3365a63a84d58', 'buyer', '2026-05-17 14:14:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
