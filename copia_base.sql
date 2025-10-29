-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         10.4.32-MariaDB - mariadb.org binary distribution
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para crud_db
CREATE DATABASE IF NOT EXISTS `crud_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `crud_db`;

-- Volcando estructura para tabla crud_db.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `edad` int(11) NOT NULL,
  `password` varchar(350) DEFAULT NULL,
  `fecha_creacion` timestamp NULL DEFAULT NULL,
  `ultima_conexion` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla crud_db.usuarios: ~9 rows (aproximadamente)
INSERT INTO `usuarios` (`id`, `nombre`, `email`, `edad`, `password`, `fecha_creacion`, `ultima_conexion`) VALUES
	(1, 'Pedro', 's@gmail.com', 1932, '123', '2025-09-10 13:02:38', '2025-10-01 14:22:15'),
	(2, 'David Valencia', 'shiftdv@gmail.com', 50, '321', NULL, NULL),
	(4, 'Zharick', 'camilo@gmail.com', 88, '789', NULL, NULL),
	(5, 'carlos', 'shiftdv@gmail.com', 15, NULL, NULL, NULL),
	(14, 'carlos', 'borguesalf.onso017@gmail.com', 44, NULL, '2025-09-24 16:15:13', NULL),
	(15, 'carlos', 'shiftdv@gmail.com', 15, NULL, '2025-09-24 16:15:47', NULL),
	(16, 'carlos valencia', 'shiftdv@gmail.com', 15, NULL, '2025-09-24 16:18:59', NULL),
	(17, 'aleja', 'aleja@gmail.com', 33, '1', '2025-09-24 16:41:45', NULL),
	(18, 'carlos', 's@gmail.com', 88, '11', '2025-09-24 16:46:04', NULL),
	(19, 'carlos', 's2@gmail.com', 88, '11', '2025-09-24 16:46:46', NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
