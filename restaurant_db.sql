-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versi server:                 8.4.3 - MySQL Community Server - GPL
-- OS Server:                    Win64
-- HeidiSQL Versi:               12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Membuang struktur basisdata untuk restaurant_db
CREATE DATABASE IF NOT EXISTS `restaurant_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `restaurant_db`;

-- membuang struktur untuk table restaurant_db.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id_category` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) NOT NULL,
  PRIMARY KEY (`id_category`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Membuang data untuk tabel restaurant_db.categories: ~2 rows (lebih kurang)
INSERT INTO `categories` (`id_category`, `category_name`) VALUES
	(1, 'Makanan'),
	(2, 'Minuman');

-- membuang struktur untuk table restaurant_db.menus
CREATE TABLE IF NOT EXISTS `menus` (
  `id_menu` int NOT NULL AUTO_INCREMENT,
  `id_category` int NOT NULL,
  `menu_name` varchar(100) NOT NULL,
  `description` text,
  `price` decimal(12,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_menu`),
  KEY `fk_menu_category` (`id_category`),
  CONSTRAINT `fk_menu_category` FOREIGN KEY (`id_category`) REFERENCES `categories` (`id_category`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `menus_chk_1` CHECK ((`price` >= 0)),
  CONSTRAINT `menus_chk_2` CHECK ((`stock` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Membuang data untuk tabel restaurant_db.menus: ~5 rows (lebih kurang)
INSERT INTO `menus` (`id_menu`, `id_category`, `menu_name`, `description`, `price`, `stock`, `created_at`) VALUES
	(1, 1, 'Nasi Goreng Spesial', 'Nasi goreng dengan telur', 27000.00, 24, '2026-11-28 07:15:54'),
	(2, 1, 'Mie Goreng', 'Mie goreng spesial', 20000.00, 25, '2026-11-28 07:15:54'),
	(3, 1, 'Ayam Bakar', 'Ayam bakar sambal', 30000.00, 17, '2026-11-28 07:15:54'),
	(4, 2, 'Es Teh', 'Teh manis dingin', 5000.00, 44, '2026-11-28 07:15:54'),
	(5, 2, 'Jus Jeruk', 'Jus jeruk segar', 12000.00, 30, '2026-11-28 07:15:54');

-- membuang struktur untuk table restaurant_db.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id_order` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `order_code` varchar(30) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `total_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_order`),
  UNIQUE KEY `order_code` (`order_code`),
  KEY `fk_order_user` (`id_user`),
  CONSTRAINT `fk_order_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `orders_chk_1` CHECK ((`total_amount` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Membuang data untuk tabel restaurant_db.orders: ~3 rows (lebih kurang)
INSERT INTO `orders` (`id_order`, `id_user`, `order_code`, `customer_name`, `total_amount`, `status`, `created_at`) VALUES
	(1, 2, 'ORD-20261128075418-AA610B', 'budi', 90000.00, 'completed', '2026-11-28 07:54:18'),
	(2, 2, 'ORD-20261128081012-8273EE', 'budi', 90000.00, 'completed', '2026-11-28 08:10:12'),
	(3, 2, 'ORD-20261128105938-785F6C', 'budi', 90000.00, 'completed', '2026-11-28 10:59:38');

-- membuang struktur untuk table restaurant_db.order_details
CREATE TABLE IF NOT EXISTS `order_details` (
  `id_detail` int NOT NULL AUTO_INCREMENT,
  `id_order` int NOT NULL,
  `id_menu` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `fk_detail_order` (`id_order`),
  KEY `fk_detail_menu` (`id_menu`),
  CONSTRAINT `fk_detail_menu` FOREIGN KEY (`id_menu`) REFERENCES `menus` (`id_menu`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_order` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `order_details_chk_1` CHECK ((`quantity` > 0)),
  CONSTRAINT `order_details_chk_2` CHECK ((`price` >= 0)),
  CONSTRAINT `order_details_chk_3` CHECK ((`subtotal` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Membuang data untuk tabel restaurant_db.order_details: ~8 rows (lebih kurang)
INSERT INTO `order_details` (`id_detail`, `id_order`, `id_menu`, `quantity`, `price`, `subtotal`) VALUES
	(1, 1, 1, 2, 25000.00, 50000.00),
	(2, 1, 3, 1, 30000.00, 30000.00),
	(3, 1, 4, 2, 5000.00, 10000.00),
	(4, 2, 1, 2, 25000.00, 50000.00),
	(5, 2, 3, 1, 30000.00, 30000.00),
	(6, 2, 4, 2, 5000.00, 10000.00),
	(7, 3, 1, 2, 25000.00, 50000.00),
	(8, 3, 3, 1, 30000.00, 30000.00),
	(9, 3, 4, 2, 5000.00, 10000.00);

-- membuang struktur untuk table restaurant_db.payments
CREATE TABLE IF NOT EXISTS `payments` (
  `id_payment` int NOT NULL AUTO_INCREMENT,
  `id_order` int NOT NULL,
  `payment_method` enum('cash','transfer','qris') NOT NULL,
  `amount_paid` decimal(12,2) NOT NULL,
  `change_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `payment_status` enum('paid','refunded') NOT NULL DEFAULT 'paid',
  `paid_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_payment`),
  UNIQUE KEY `id_order` (`id_order`),
  CONSTRAINT `fk_payment_order` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `payments_chk_1` CHECK ((`amount_paid` >= 0)),
  CONSTRAINT `payments_chk_2` CHECK ((`change_amount` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Membuang data untuk tabel restaurant_db.payments: ~2 rows (lebih kurang)
INSERT INTO `payments` (`id_payment`, `id_order`, `payment_method`, `amount_paid`, `change_amount`, `payment_status`, `paid_at`) VALUES
	(1, 1, 'cash', 100000.00, 10000.00, 'paid', '2026-11-28 08:04:16'),
	(2, 2, 'cash', 100000.00, 10000.00, 'paid', '2026-11-28 08:11:23'),
	(3, 3, 'cash', 100000.00, 10000.00, 'paid', '2026-11-28 11:00:01');

-- membuang struktur untuk table restaurant_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','cashier') NOT NULL DEFAULT 'cashier',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Membuang data untuk tabel restaurant_db.users: ~2 rows (lebih kurang)
INSERT INTO `users` (`id_user`, `full_name`, `username`, `password`, `role`, `created_at`) VALUES
	(1, 'Administrator', 'admin', '$2y$10$sEVChjhDFXAZmd8E.toFV./BCULNJJtcJfXDAmjtMjnULwe1zCXUu', 'admin', '2026-11-28 07:28:24'),
	(2, 'Kasir Restoran', 'cashier', '$2y$10$YtB7tNoUfUuBb3eEjFu0s.3j8s0yjhQy3eviQLqPhSWRDsyXVh1Ta', 'cashier', '2026-11-28 07:28:24');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
