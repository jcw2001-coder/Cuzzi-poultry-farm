-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 16, 2026 at 01:10 PM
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
-- Database: `cuzzi_poultry`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `total_amount`, `created_at`, `updated_at`) VALUES
(1, 3, 0.00, '2026-01-08 07:28:00', '2026-01-08 07:28:00'),
(2, 4, 0.00, '2026-01-08 08:43:26', '2026-01-08 08:43:26');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `unit` varchar(20) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mpesa_transactions`
--

CREATE TABLE `mpesa_transactions` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `checkout_request_id` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `mpesa_receipt` varchar(50) DEFAULT NULL,
  `status` enum('pending','completed','failed') DEFAULT 'pending',
  `error_message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `completed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `payment_method` enum('mpesa','cash') DEFAULT 'mpesa',
  `total_amount` decimal(10,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `delivery_date` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `shipping_street` varchar(200) NOT NULL,
  `shipping_city` varchar(100) NOT NULL,
  `shipping_county` varchar(100) NOT NULL,
  `shipping_postal_code` varchar(20) DEFAULT NULL,
  `shipping_phone` varchar(15) NOT NULL,
  `mpesa_transaction_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `unit` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `category` enum('chicken','eggs','feeds','feeders') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `unit` varchar(20) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT 'no-image.jpg',
  `featured` tinyint(1) DEFAULT 0,
  `active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `category`, `price`, `unit`, `stock`, `image`, `featured`, `active`, `created_at`) VALUES
(2, 'Kienyeji Chicken - Live', 'Indigenous free-range chickens known for their tasty meat.', 'chicken', 650.00, 'piece', 30, 'no-image.jpg', 1, 1, '2026-01-08 06:59:07'),
(3, 'Broiler Chicken - Dressed', 'Cleaned and dressed broiler chickens ready for cooking.', 'chicken', 550.00, 'piece', 25, 'no-image.jpg', 0, 1, '2026-01-08 06:59:07'),
(4, 'Chicken Thighs - Pack', 'Fresh chicken thighs, perfect for grilling and frying.', 'chicken', 320.00, 'kg', 40, 'no-image.jpg', 0, 1, '2026-01-08 06:59:07'),
(5, 'Chicken Breasts - Pack', 'Premium chicken breasts, lean and protein-rich.', 'chicken', 450.00, 'kg', 35, 'no-image.jpg', 0, 1, '2026-01-08 06:59:07'),
(6, 'White Eggs - Tray', 'Fresh white eggs from healthy layers, rich in protein.', 'eggs', 280.00, 'dozen', 100, 'no-image.jpg', 1, 1, '2026-01-08 06:59:07'),
(7, 'Brown Eggs - Tray', 'Nutritious brown eggs from free-range chickens.', 'eggs', 320.00, '0', 80, 'assets/images/products/1768565294_eggs.PNG', 1, 1, '2026-01-08 06:59:07'),
(8, 'Kienyeji Eggs - Tray', 'Traditional indigenous eggs with rich yellow yolks.', 'eggs', 380.00, 'dozen', 60, 'no-image.jpg', 0, 1, '2026-01-08 06:59:07'),
(9, 'Quail Eggs - Pack', 'Nutritious quail eggs, perfect for healthy diets.', 'eggs', 150.00, 'dozen', 40, 'no-image.jpg', 0, 1, '2026-01-08 06:59:07'),
(10, 'Broiler Starter Mash', 'High-quality starter feed for broiler chicks (0-4 weeks).', 'feeds', 2800.00, 'bag', 25, 'no-image.jpg', 0, 1, '2026-01-08 06:59:07'),
(11, 'Broiler Finisher Pellets', 'Nutrient-rich finisher feed for broiler chickens (5-8 weeks).', 'feeds', 4600.00, '0', 20, 'assets/images/products/1768546276_finisher pellets.PNG', 0, 1, '2026-01-08 06:59:07'),
(12, 'Layer Mash', 'Balanced feed for laying hens to ensure optimal egg production.', 'feeds', 2400.00, 'bag', 30, 'no-image.jpg', 0, 1, '2026-01-08 06:59:07'),
(13, 'Kienyeji Feed', 'Specialized feed for indigenous chicken breeds.', 'feeds', 2200.00, 'bag', 15, 'no-image.jpg', 0, 1, '2026-01-08 06:59:07'),
(14, 'Chicken Feeder - 5kg', 'Durable plastic feeder for 5kg capacity, suitable for small flocks.', 'feeders', 450.00, 'piece', 20, 'no-image.jpg', 0, 1, '2026-01-08 06:59:07'),
(15, 'Chicken Waterer - 3L', 'Automatic waterer with 3-liter capacity, ensures clean water supply.', 'feeders', 380.00, 'piece', 25, 'no-image.jpg', 0, 1, '2026-01-08 06:59:07'),
(16, 'Egg Tray - 30 Eggs', 'Plastic egg tray for safe storage and transport of 30 eggs.', 'feeders', 120.00, 'piece', 100, 'no-image.jpg', 0, 1, '2026-01-08 06:59:07'),
(17, 'Heat Lamp - 250W', 'Infrared heat lamp for brooding chicks, provides consistent warmth.', 'feeders', 850.00, 'piece', 15, 'no-image.jpg', 0, 1, '2026-01-08 06:59:07'),
(18, 'Thermometer - Digital', 'Digital thermometer for monitoring brooder temperature.', 'feeders', 650.00, 'piece', 30, 'no-image.jpg', 0, 1, '2026-01-08 06:59:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `address_street` varchar(200) DEFAULT NULL,
  `address_city` varchar(100) DEFAULT NULL,
  `address_county` varchar(100) DEFAULT NULL,
  `address_postal_code` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `role`, `address_street`, `address_city`, `address_county`, `address_postal_code`, `created_at`) VALUES
(1, 'Admin User', 'admin@cuzzi.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '254712345678', 'admin', '123 Farm Road', 'Nairobi', 'Nairobi', '00100', '2026-01-08 06:59:06'),
(2, 'John Customer', 'customer@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '254723456789', 'customer', '456 Customer Street', 'Nairobi', 'Nairobi', '00100', '2026-01-08 06:59:07'),
(3, 'Emmanuel Juma', 'juma@gmail.com', '$2y$10$t2AnBcGwF6a/1XsYwNpl8O/mtsHFamS3NpA7VU/QjyT8syw4horYW', '254714442880', 'customer', '192, Luanda', 'Luanda', 'VIHIGA', '50307', '2026-01-08 07:27:08'),
(4, 'chitwa', 'chitwa@gmail.com', '$2y$10$.iffxfH817Elh1xo7m2Gv.b3REEdxHbj0Y9JZteojY35en4Yd/lui', '254706468271', 'admin', '', '', '', '', '2026-01-08 08:37:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `mpesa_transactions`
--
ALTER TABLE `mpesa_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_checkout_request` (`checkout_request_id`),
  ADD KEY `idx_order` (`order_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mpesa_transactions`
--
ALTER TABLE `mpesa_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `cart` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
