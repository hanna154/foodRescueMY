-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2026 at 03:32 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `foodrescue_my`
--

-- --------------------------------------------------------

--
-- Table structure for table `food_listings`
--

CREATE TABLE `food_listings` (
  `id` int(11) NOT NULL,
  `merchant_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `category` enum('Meals','Bakery','Groceries','Beverages') DEFAULT 'Meals',
  `description` text DEFAULT NULL,
  `original_price` decimal(10,2) NOT NULL,
  `discounted_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `weight_kg` decimal(6,2) NOT NULL DEFAULT 0.50,
  `pickup_start` time NOT NULL,
  `pickup_end` time NOT NULL,
  `expiry_date` date NOT NULL,
  `image_url` varchar(255) DEFAULT 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600',
  `status` enum('available','sold_out','expired') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_listings`
--

INSERT INTO `food_listings` (`id`, `merchant_id`, `title`, `category`, `description`, `original_price`, `discounted_price`, `quantity`, `weight_kg`, `pickup_start`, `pickup_end`, `expiry_date`, `image_url`, `status`, `created_at`) VALUES
(1, 1, 'Nasi Ayam Penyet Surplus Box', 'Meals', 'Freshly cooked afternoon batch with sambal, tempeh, and soup. Packed warm before closing.', 10.00, 4.50, 5, 0.65, '17:00:00', '19:30:00', '2026-12-08', 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=600', 'available', '2026-12-08 06:35:24'),
(2, 1, 'Mixed Economy Rice (3 Dishes)', 'Meals', 'Steamed white rice with braised chicken, stir-fried cabbage, and egg.', 8.50, 3.80, 10, 0.55, '17:30:00', '20:00:00', '2026-12-08', 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=600', 'available', '2026-12-08 06:35:24'),
(3, 2, 'Assorted Artisan Pastry Mystery Bag', 'Bakery', 'Contains 4 end-of-day buns: chicken floss, red bean, croissant, and garlic cheese.', 16.00, 6.50, 4, 0.70, '18:00:00', '20:30:00', '2026-12-08', 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=600', 'available', '2026-12-08 06:35:24'),
(4, 2, 'Iced Matcha Latte & Sandwich Combo', 'Beverages', 'Surplus chilled matcha latte paired with an egg mayo wholemeal sandwich.', 12.00, 5.00, 5, 0.50, '16:30:00', '19:00:00', '2026-12-08', 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=600', 'available', '2026-12-08 06:35:24'),
(6, 7, 'tomyam ayam', 'Meals', 'tomyam', 8.50, 5.00, 9, 0.50, '17:00:00', '19:30:00', '2026-12-15', 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600', 'available', '2026-12-15 14:21:21');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_code` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `total_saved` decimal(10,2) NOT NULL,
  `co2_saved_kg` decimal(8,2) NOT NULL,
  `payment_method` varchar(50) DEFAULT 'FPX Online Banking (Sandbox)',
  `status` enum('Reserved','Picked Up','Cancelled') DEFAULT 'Reserved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `total_amount`, `total_saved`, `co2_saved_kg`, `payment_method`, `status`, `created_at`) VALUES
(1, 'FR-A223AB', 4, 3.80, 4.70, 1.38, 'FPX Online Banking (Maybank2u / CIMB Sandbox)', 'Reserved', '2026-12-08 07:51:38'),
(2, 'FR-BC21A5', 4, 9.00, 11.00, 3.25, 'FPX Online Banking (Maybank2u / CIMB Sandbox)', 'Reserved', '2026-12-08 07:52:43'),
(3, 'FR-7D380D', 4, 11.50, 16.50, 3.00, 'DuitNow QR (Sandbox)', 'Reserved', '2026-12-09 00:35:35'),
(4, 'FR-A00704', 4, 4.50, 5.50, 1.63, 'FPX Online Banking (Maybank2u / CIMB Sandbox)', 'Reserved', '2026-12-15 08:32:42'),
(5, 'FR-D40151', 8, 3.80, 4.70, 1.38, 'FPX Online Banking (Maybank2u / CIMB Sandbox)', 'Reserved', '2026-12-15 13:58:53'),
(6, 'FR-12BB89', 8, 5.00, 3.50, 1.25, 'FPX Online Banking (Maybank2u / CIMB Sandbox)', 'Reserved', '2026-12-15 14:22:41');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `food_id`, `quantity`, `unit_price`) VALUES
(1, 1, 2, 1, 3.80),
(2, 2, 1, 2, 4.50),
(3, 3, 3, 1, 6.50),
(4, 3, 4, 1, 5.00),
(5, 4, 1, 1, 4.50),
(6, 5, 2, 1, 3.80),
(7, 6, 6, 1, 5.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('consumer','merchant','owner') DEFAULT 'consumer',
  `business_name` varchar(150) DEFAULT NULL,
  `location_lat` decimal(10,7) DEFAULT 1.8586000,
  `location_lng` decimal(10,7) DEFAULT 103.0856000,
  `address` varchar(255) DEFAULT 'Parit Raja, Batu Pahat, Johor',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `business_name`, `location_lat`, `location_lng`, `address`, `created_at`) VALUES
(1, 'Ahmad Zulkifli', 'merchant@foodrescue.my', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'merchant', 'Kafeteria Arked Siswa UTHM', 1.8586000, 103.0856000, 'Arked Siswa, Parit Raja, Johor', '2026-12-08 06:35:24'),
(2, 'Lim Wei Jie', 'bakery@foodrescue.my', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'merchant', 'Roti & Kopi Artisan Parit Raja', 1.8642000, 103.0791000, 'Jalan Besar, Parit Raja, Johor', '2026-12-08 06:35:24'),
(3, 'Nurul Aina', 'student@foodrescue.my', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'consumer', NULL, 1.8590000, 103.0860000, 'Kolej Kediaman Tun Fatimah', '2026-12-08 06:35:24'),
(4, 'HANA KHALILAH BINTI ISMAIL', 'hanaismail154@gmail.com', '$2y$10$vuu/Hng.op2ziQ37qdmHueoQ3ePZvYu.1T8/XoNKKJ2b4fNZjnLra', 'consumer', NULL, 1.8586000, 103.0856000, 'Parit Raja, Johor', '2026-12-08 06:56:48'),
(5, 'System Owner', 'owner@foodrescue.my', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'owner', NULL, 1.8586000, 103.0856000, 'HQ FoodRescue MY, Parit Raja', '2026-12-09 01:09:53'),
(7, 'Khalilah', 'kellyyeayy@gmail.com', '$2y$10$AWAaktPoQ9oTpUcVJhyjiO8NPiuQdBkdTzmzw4DATLh7sCD6jSeN2', 'merchant', 'polimas_03ddt22f1027', 1.8586000, 103.0856000, 'jitra, kedah', '2026-12-15 07:31:49'),
(8, 'yana', 'yana123@gmail.com', '$2y$10$aZsN/ETOjbYayN2zhmU3NOLgAi7.R.PvBL2rSboikFfk/RMMTdL96', 'consumer', NULL, 1.8586000, 103.0856000, 'Parit Raja, Johor', '2026-12-15 13:58:19');

-- --------------------------------------------------------

--
-- Table structure for table `waste_logs`
--

CREATE TABLE `waste_logs` (
  `id` int(11) NOT NULL,
  `merchant_id` int(11) NOT NULL,
  `log_date` date NOT NULL,
  `rescued_kg` decimal(8,2) NOT NULL,
  `unsold_waste_kg` decimal(8,2) NOT NULL,
  `revenue_recovered` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `waste_logs`
--

INSERT INTO `waste_logs` (`id`, `merchant_id`, `log_date`, `rescued_kg`, `unsold_waste_kg`, `revenue_recovered`) VALUES
(1, 1, '2026-12-02', 12.50, 4.20, 115.00),
(2, 1, '2026-12-03', 15.00, 3.80, 142.50),
(3, 1, '2026-12-04', 14.20, 3.10, 130.00),
(4, 1, '2026-12-05', 18.40, 2.50, 168.00),
(5, 1, '2026-12-06', 21.00, 2.00, 195.50),
(6, 1, '2026-12-07', 23.50, 1.50, 218.00),
(7, 1, '2026-12-08', 19.80, 1.20, 184.00),
(8, 1, '2026-12-15', 1.20, 0.00, 8.30),
(9, 2, '2026-12-09', 1.20, 0.00, 11.50),
(10, 7, '2026-12-15', 0.50, 0.00, 5.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `food_listings`
--
ALTER TABLE `food_listings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `merchant_id` (`merchant_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `food_id` (`food_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `waste_logs`
--
ALTER TABLE `waste_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `merchant_id` (`merchant_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `food_listings`
--
ALTER TABLE `food_listings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `waste_logs`
--
ALTER TABLE `waste_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `food_listings`
--
ALTER TABLE `food_listings`
  ADD CONSTRAINT `food_listings_ibfk_1` FOREIGN KEY (`merchant_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `food_listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `waste_logs`
--
ALTER TABLE `waste_logs`
  ADD CONSTRAINT `waste_logs_ibfk_1` FOREIGN KEY (`merchant_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
