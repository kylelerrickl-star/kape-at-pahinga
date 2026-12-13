-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for kape_at_pahinga
CREATE DATABASE IF NOT EXISTS `kape_at_pahinga` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `kape_at_pahinga`;

-- Dumping structure for table kape_at_pahinga.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `customer_username` varchar(50) NOT NULL,
  `fulfillment_type` varchar(20) NOT NULL,
  `payment_method` varchar(30) NOT NULL DEFAULT 'Cash',
  `items_summary` text NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `fee` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(30) DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table kape_at_pahinga.orders: ~31 rows (approximately)
INSERT INTO `orders` (`id`, `user_id`, `customer_username`, `fulfillment_type`, `payment_method`, `items_summary`, `subtotal`, `fee`, `discount`, `total_amount`, `status`, `created_at`) VALUES
	(1, 3, 'sakura', 'pickup', 'Cash', '1x Spanish Latte (16oz, Iced), 1x Matcha Strawberry Latte (16oz, Iced)', 345.00, 35.00, 0.00, 380.00, 'Cancelled', '2026-12-10 07:33:49'),
	(2, 3, 'sakura', 'pickup', 'Cash', '1x Spanish Latte (16oz, Iced), 1x Hazelnut Latte (16oz, Iced)', 330.00, 35.00, 0.00, 365.00, 'Cancelled', '2026-12-10 07:33:57'),
	(3, 3, 'sakura', 'pickup', 'Cash', '1x Spanish Latte (16oz, Iced), 1x Matcha Strawberry Latte (16oz, Iced)', 345.00, 35.00, 0.00, 380.00, 'Pending', '2026-12-10 07:40:34'),
	(4, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced), 1x Hazelnut Latte (16oz, Iced)', 335.00, 35.00, 0.00, 370.00, 'Pending', '2026-12-10 07:40:40'),
	(5, 3, 'sakura', 'pickup', 'GCash', '1x Spanish Latte (16oz, Iced, 100% Sweet), 1x Hazelnut Latte (16oz, Iced, 100% Sweet)', 330.00, 35.00, 0.00, 365.00, 'Pending', '2026-12-10 07:54:34'),
	(6, 3, 'sakura', 'delivery', 'GCash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 65.00, 0.00, 235.00, 'Pending', '2026-12-10 07:54:53'),
	(7, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 35.00, 0.00, 205.00, 'Pending', '2026-12-10 07:57:09'),
	(8, 3, 'sakura', 'pickup', 'GCash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 35.00, 0.00, 205.00, 'Pending', '2026-12-10 07:58:10'),
	(9, 3, 'sakura', 'pickup', 'GCash', '3x Sakura Iced Tea (16oz, Iced, 100% Sweet)', 450.00, 35.00, 0.00, 485.00, 'Pending', '2026-12-10 07:58:20'),
	(10, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 35.00, 0.00, 205.00, 'Pending', '2026-12-10 07:59:09'),
	(11, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 35.00, 0.00, 205.00, 'Pending', '2026-12-10 08:01:14'),
	(12, 3, 'sakura', 'pickup', 'Cash', '3x Caramel Macchiato (16oz, Iced, 100% Sweet)', 510.00, 35.00, 0.00, 545.00, 'Pending', '2026-12-10 08:01:22'),
	(13, 3, 'sakura', 'pickup', 'Cash', '2x Hazelnut Latte (16oz, Iced, 100% Sweet)', 330.00, 35.00, 0.00, 365.00, 'Pending', '2026-12-10 08:01:41'),
	(14, 3, 'sakura', 'pickup', 'Cash', '2x Caramel Macchiato (16oz, Iced, 100% Sweet)', 340.00, 35.00, 0.00, 375.00, 'Pending', '2026-12-10 08:05:20'),
	(15, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 35.00, 0.00, 205.00, 'Pending', '2026-12-10 08:05:57'),
	(16, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 35.00, 0.00, 205.00, 'Pending', '2026-12-10 08:14:56'),
	(17, 3, 'sakura', 'pickup', 'Cash', '1x Hazelnut Latte (16oz, Iced, 100% Sweet), 1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 335.00, 35.00, 0.00, 370.00, 'Pending', '2026-12-10 08:15:04'),
	(18, 3, 'sakura', 'delivery', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet), 1x Hazelnut Latte (16oz, Iced, 100% Sweet)', 335.00, 65.00, 0.00, 400.00, 'Pending', '2026-12-10 08:15:19'),
	(19, 3, 'sakura', 'delivery', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet), 1x Sakura Iced Tea (16oz, Iced, 100% Sweet)', 320.00, 65.00, 0.00, 385.00, 'Pending', '2026-12-10 08:15:31'),
	(20, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 35.00, 17.00, 188.00, 'Pending', '2026-12-10 08:23:11'),
	(21, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 0.00, 0.00, 170.00, 'Pending', '2026-12-10 08:37:18'),
	(22, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 0.00, 0.00, 170.00, 'Pending', '2026-12-10 08:37:23'),
	(23, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet), 1x Hazelnut Latte (16oz, Iced, 100% Sweet)', 335.00, 0.00, 0.00, 335.00, 'Pending', '2026-12-10 08:37:26'),
	(24, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet), 1x Hazelnut Latte (16oz, Iced, 100% Sweet)', 335.00, 0.00, 0.00, 335.00, 'Pending', '2026-12-10 08:37:34'),
	(25, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 0.00, 0.00, 170.00, 'Pending', '2026-12-10 08:49:19'),
	(26, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 0.00, 0.00, 170.00, 'Pending', '2026-12-10 08:50:53'),
	(27, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 0.00, 0.00, 170.00, 'Cancelled', '2026-12-10 08:52:07'),
	(29, 3, 'sakura', 'pickup', 'Cash', '1x Caramel Macchiato (16oz, Iced, 100% Sweet)', 170.00, 0.00, 0.00, 170.00, 'Cancelled', '2026-12-10 09:00:44'),
	(34, 3, 'sakura', 'pickup', 'Cash', '1x Hazelnut Latte (16oz, Iced, 50% Sweet)', 165.00, 0.00, 16.50, 148.50, 'Completed', '2026-12-10 09:08:11'),
	(35, 3, 'sakura', 'delivery', 'Cash', '1x Spanish Latte (16oz, Iced, 100% Sweet)', 165.00, 50.00, 16.50, 198.50, 'Refunded', '2026-12-10 09:09:13'),
	(37, 3, 'sakura', 'pickup', 'Cash', '1x Spanish Latte (16oz, Iced, 100% Sweet)', 165.00, 0.00, 0.00, 165.00, 'Refunded', '2026-12-10 09:26:18');

-- Dumping structure for table kape_at_pahinga.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'staff',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `google_id` (`google_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table kape_at_pahinga.users: ~1 rows (approximately)
INSERT INTO `users` (`id`, `username`, `email`, `google_id`, `password`, `role`, `created_at`) VALUES
	(2, 'admin', NULL, NULL, '$2y$10$Wju9uoxrvzEzgcNEEKhyYuvN7L6lQ0kW0v5PkAHoQQS9rciqt0JcG', 'admin', '2026-12-10 04:37:37'),
	(3, 'sakura', NULL, NULL, '$2y$10$8VSGtUyJfQeTsPqjQsVQH.nv89RxDpoxREB41e4TqrswipAI63BMG', 'staff', '2026-12-10 06:28:12');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
