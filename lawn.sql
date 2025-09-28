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
  `date_added` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table lawn.grave: ~3 rows (approximately)
INSERT INTO `grave` (`id`, `plot_id`, `grave_id`, `grave`, `phase`, `status`, `code`, `service`, `price`, `dp`, `date_added`) VALUES
	(8, 1, 'B4', 'B4', 3, 1, 'P*1*B4', 1, 500, 200, '2025-09-27 05:52:26'),
	(9, 1, 'B3', 'B3', 3, 1, 'P*1*B3', 1, 1000, 299, '2025-09-27 07:41:05'),
	(10, 2, 'B4', 'B4', 3, 1, 'P*2*B4', 1, 1000, 299, '2025-09-28 02:27:13');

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

-- Dumping data for table lawn.services: ~0 rows (approximately)
INSERT INTO `services` (`id`, `servicename`, `description`, `status`, `date_added`) VALUES
	(1, 'Service 1', 'Desc', 1, '2025-09-27 10:44:18');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
