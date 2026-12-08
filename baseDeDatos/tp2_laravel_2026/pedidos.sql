-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.4.3 - MySQL Community Server - GPL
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

-- Volcando datos para la tabla tp2_laravel_2026.pedidos: ~6 rows (aproximadamente)
INSERT INTO `pedidos` (`id_pedido`, `id_usuario`, `fecha_pedido`, `precio_total`, `id_estado_pedido`, `created_at`, `updated_at`) VALUES
	(2, 2, '2026-11-29 20:06:56', 44500.00, 2, NULL, NULL),
	(3, 2, '2026-11-30 16:41:23', 43900.00, 1, NULL, NULL),
	(4, 2, '2026-11-30 16:44:09', 43900.00, 1, NULL, NULL),
	(5, 2, '2026-11-30 17:13:25', 25900.00, 1, NULL, NULL),
	(6, 2, '2026-11-30 18:31:37', 50000.00, 1, NULL, NULL),
	(7, 2, '2026-11-30 18:36:01', 113700.00, 1, NULL, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
