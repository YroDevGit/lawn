-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.32-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.7.0.6850
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for lawn
CREATE DATABASE IF NOT EXISTS `lawn` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `lawn`;

-- Dumping structure for table lawn.booking
CREATE TABLE IF NOT EXISTS `booking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(50) DEFAULT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `d_name` varchar(50) DEFAULT NULL,
  `burial_date` date DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `plot` varchar(50) DEFAULT NULL,
  `grave` varchar(50) DEFAULT NULL,
  `payment_status` int(11) DEFAULT 0,
  `date_created` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table lawn.booking: ~2 rows (approximately)
INSERT INTO `booking` (`id`, `fullname`, `contact`, `address`, `d_name`, `burial_date`, `status`, `plot`, `grave`, `payment_status`, `date_created`) VALUES
	(2, 'Tyrone Malocon Malocon', '0909128773', 'PASIGPASIG', 'Abc', '2025-09-27', 1, '1', 'B3', 0, '2025-09-27 05:53:54'),
	(3, 'Tyrone Malocon Malocon', '0909128773', 'PASIGPASIG', 'Abc', '2025-09-27', 1, '2', 'B4', 0, '2025-09-28 02:41:17');

-- Dumping structure for table lawn.grave
CREATE TABLE IF NOT EXISTS `grave` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `plot_id` int(11) DEFAULT NULL,
  `grave_id` varchar(50) DEFAULT NULL,
  `grave` varchar(50) DEFAULT NULL,
  `phase` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `code` varchar(50) DEFAULT NULL,
  `service` int(11) DEFAULT NULL,
  `price` float DEFAULT NULL,
  `dp` float DEFAULT NULL,
  `longitude` varchar(200) NOT NULL,
  `latitude` varchar(200) NOT NULL,
  `date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table lawn.grave: ~3 rows (approximately)
INSERT INTO `grave` (`id`, `plot_id`, `grave_id`, `grave`, `phase`, `status`, `code`, `service`, `price`, `dp`, `longitude`, `latitude`, `date_added`) VALUES
	(8, 1, 'B4', 'B4', 3, 1, 'P*1*B4', 1, 33500, 7591, '34', '122.945045', '2025-11-03 04:08:05'),
	(9, 1, 'B3', 'B3', 3, 1, 'P*1*B3', 3, 40500, 9169, '122.945045', '122.945045', '2025-11-03 04:22:55'),
	(10, 2, 'B4', 'B4', 3, 1, 'P*2*B4', 1, 33500, 7591, '', '', '2025-11-03 03:57:47');

-- Dumping structure for table lawn.lawn_pricelist
CREATE TABLE IF NOT EXISTS `lawn_pricelist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lawntype_id` varchar(120) NOT NULL,
  `type` varchar(255) NOT NULL,
  `lot_price` decimal(10,2) NOT NULL,
  `perpetual_care` decimal(10,2) NOT NULL,
  `total_payment` decimal(10,2) NOT NULL,
  `down_payment` decimal(10,2) NOT NULL,
  `one_year` decimal(10,2) NOT NULL,
  `two_years` decimal(10,2) NOT NULL,
  `three_years` decimal(10,2) NOT NULL,
  `four_years` decimal(10,2) NOT NULL,
  `five_years` decimal(10,2) NOT NULL,
  `pricelist_year` varchar(60) NOT NULL,
  `phase_number` varchar(60) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table lawn.lawn_pricelist: ~4 rows (approximately)
INSERT INTO `lawn_pricelist` (`id`, `lawntype_id`, `type`, `lot_price`, `perpetual_care`, `total_payment`, `down_payment`, `one_year`, `two_years`, `three_years`, `four_years`, `five_years`, `pricelist_year`, `phase_number`) VALUES
	(1, '1regular2024', 'Regular', 33500.00, 4455.00, 37955.00, 7591.00, 3036.00, 1771.00, 1350.00, 1139.00, 1012.00, '2024', '3'),
	(2, '2premium2024', 'Premium', 36500.00, 4900.00, 41400.00, 8280.00, 3312.00, 1932.00, 1472.00, 1242.00, 1104.00, '2024', '3'),
	(3, '3specialpremium2024', 'Special Premium', 40500.00, 5346.00, 45846.00, 9169.00, 3668.00, 2140.00, 1630.00, 1376.00, 1223.00, '2024', '3'),
	(4, '4gardencourt2024', 'Garden Court (30SQM)', 600000.00, 60000.00, 660000.00, 132000.00, 52800.00, 30800.00, 23467.00, 19800.00, 17600.00, '2024', '3');

-- Dumping structure for table lawn.phase3
CREATE TABLE IF NOT EXISTS `phase3` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `num` varchar(50) DEFAULT NULL,
  `plot` varchar(50) DEFAULT NULL,
  `latitude` varchar(50) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table lawn.phase3: ~2 rows (approximately)
INSERT INTO `phase3` (`id`, `num`, `plot`, `latitude`, `longitude`, `status`, `date_added`) VALUES
	(14, '1', '1', '122.945045', '10.174067', 1, '2025-09-27 05:07:33'),
	(15, '2', '2', NULL, NULL, 1, '2025-09-28 02:26:56');

-- Dumping structure for table lawn.services
CREATE TABLE IF NOT EXISTS `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `servicename` varchar(100) DEFAULT NULL,
  `description` varchar(200) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table lawn.services: ~1 rows (approximately)
INSERT INTO `services` (`id`, `servicename`, `description`, `status`, `date_added`) VALUES
	(1, 'Service 1', 'Desc', 1, '2025-09-27 10:44:18');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
