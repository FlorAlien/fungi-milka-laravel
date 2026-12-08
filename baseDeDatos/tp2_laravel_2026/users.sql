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

-- Volcando datos para la tabla tp2_laravel_2026.users: ~4 rows (aproximadamente)
INSERT INTO `users` (`id`, `name`, `name_complete`, `direccion`, `telefono`, `email`, `email_verified_at`, `password`, `id_rol`, `id_estado_usuario`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'AdminJuan', 'Administrador', 'Santa Fe 1112', '1160189882', 'admin@tienda.com', NULL, '$2y$12$g8ejGrI143Cdx6VH/5ZrTOzFSWcsVTljm9FZAn7y6tCyaiH7MxhLa', 1, 1, NULL, '2026-11-29 17:08:02', '2026-11-30 07:29:49'),
	(2, 'CarlaCliente', 'Carla Nombrefalsonandez', 'Calle Falsa 123', '1155550000', 'cliente@tienda.com', NULL, '$2y$12$jTjLtxjcFXUu55zEu6sx4uFBInein9MIyj/y9qeZ39YdcAW/q5Fn6', 2, 1, NULL, '2026-11-29 17:08:02', '2026-11-30 22:29:14'),
	(5, 'Ddsd3434', 'Rosario Florencia Urcullo', 'wedds sssss', '3434343434', 'rosario.urcullo@davinci.edu.ar', NULL, '$2y$12$N63umCVU5J4dfXK.o/fIvuCRhqJRxOQfpkxEWS2gNPS9lv.06241y', 2, 1, NULL, '2026-11-30 21:10:23', '2026-11-30 21:10:23'),
	(6, 'Fsdasd33', 'Rosario Florencia Urcullo', 'adsssssssssss wqwqwq', '1111111111', 'rosario.urcullo@davinci.edu.sar', NULL, '$2y$12$9IZomajx1HP2xhEs1r/d7Og7m8ZNDSKKwltIDuSrfOHwkOaiBhsxG', 1, 1, NULL, '2026-11-30 21:18:34', '2026-11-30 21:18:34');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
