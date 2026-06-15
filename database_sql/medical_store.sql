-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 15, 2026 at 01:05 PM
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
-- Database: `medical_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `discounts`
--

CREATE TABLE `discounts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `value` decimal(10,2) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discounts`
--

INSERT INTO `discounts` (`id`, `name`, `type`, `value`, `status`, `created_at`) VALUES
(1, 'No Discount', 'percentage', 0.00, 1, '2026-06-11 11:42:31'),
(2, 'Summer Sale 10%', 'percentage', 10.00, 1, '2026-06-11 11:42:31'),
(3, 'Senior Citizen 5%', 'percentage', 5.00, 1, '2026-06-11 11:42:31'),
(4, 'Flat Rs.50 Off', 'fixed', 50.00, 1, '2026-06-11 11:42:31'),
(5, '20% Discount', 'percentage', 20.00, 1, '2026-06-11 11:46:50');

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `id` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `stock` varchar(100) DEFAULT '0',
  `expiry_date` date NOT NULL,
  `company` varchar(200) NOT NULL,
  `description` varchar(200) NOT NULL,
  `image` varchar(500) NOT NULL,
  `date_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`id`, `name`, `category`, `price`, `stock`, `expiry_date`, `company`, `description`, `image`, `date_time`) VALUES
(1, 'panadol', 'pain reliever', '460', '100', '2026-12-31', 'paracetamol', 'Panadol is a widely used over-the-counter medication containing paracetamol (or acetaminophen).', 'panadol.webp', '2026-06-08 23:15:23'),
(2, 'Citiflex 550mg', 'pain reliever', '360', '5', '2027-02-24', 'Naproxen', 'Citiflex 550mg Tablet – Naproxen 550mg – 20 Tablets | Synflex Alternative | Pain Relief Medicine ', '1781517155_Citiflex 550mg.jpg', '2026-06-15 14:52:35');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `grand_total` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `discount_id` int(11) DEFAULT NULL,
  `sale_date` datetime NOT NULL,
  `discount_percent` decimal(5,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `customer_name`, `customer_phone`, `subtotal`, `discount`, `grand_total`, `payment_method`, `discount_id`, `sale_date`, `discount_percent`) VALUES
(10, 'umar memon', '03153251488', 1360.00, 272.00, 1088.00, 'Cash', 5, '2026-06-11 16:44:16', 20.00),
(11, 'ammar ali', '03252627657', 4040.00, 808.00, 3232.00, 'Cash', 5, '2026-06-11 17:08:29', 20.00),
(12, 'khubaib', '03456732123', 16200.00, 3240.00, 12960.00, 'Cash', 5, '2026-06-15 15:07:19', 20.00);

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_percent` decimal(10,2) DEFAULT 0.00,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `total_after_discount` decimal(10,2) GENERATED ALWAYS AS (`total` - `discount_amount`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`id`, `sale_id`, `medicine_id`, `quantity`, `price`, `discount_percent`, `discount_amount`, `total`) VALUES
(13, 11, 1, 34, 40.00, 0.00, 0.00, 1360.00),
(14, 11, 1, 67, 40.00, 0.00, 0.00, 2680.00),
(15, 10, 1, 34, 40.00, 0.00, 0.00, 1360.00),
(16, 12, 2, 45, 360.00, 0.00, 0.00, 16200.00);

-- --------------------------------------------------------

--
-- Table structure for table `sign_up`
--

CREATE TABLE `sign_up` (
  `id` int(10) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `date_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sign_up`
--

INSERT INTO `sign_up` (`id`, `full_name`, `email`, `password`, `date_time`) VALUES
(2, 'Muhammad umar Memon', 'umar806@gmail.com', '$2y$10$rdZUZzQr0XLuk3NzXw2uWeiUahMeWNU4u1K2m4hTy90tnxABEHSuW', '2026-06-07 22:49:19'),
(3, 'ahmed', 'ahmed@gmail.com', '$2y$10$NdR48/BREcf94dQJPwFB.OTwSEYvx9Tw7mLiXsg6i7EW73yZqvFfu', '2026-06-07 22:53:11'),
(4, 'ali', 'ali@gmail.com', '$2y$10$lRPuyb0NXgOZqlXBdQzbe.346OmcuPgfL6fdIWL0M43hDMvJNSExa', '2026-06-07 23:03:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `discounts`
--
ALTER TABLE `discounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `discount_id` (`discount_id`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `medicine_id` (`medicine_id`);

--
-- Indexes for table `sign_up`
--
ALTER TABLE `sign_up`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `discounts`
--
ALTER TABLE `discounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `sign_up`
--
ALTER TABLE `sign_up`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`discount_id`) REFERENCES `discounts` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `sale_items_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sale_items_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
