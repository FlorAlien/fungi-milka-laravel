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

-- Volcando datos para la tabla tp2_laravel_2026.productos: ~13 rows (aproximadamente)
INSERT INTO `productos` (`id_producto`, `nombre_producto`, `stock`, `precio`, `descripcion_texto`, `edicion`, `destacado`, `id_categoria`, `id_estado_producto`, `created_at`, `updated_at`) VALUES
	(1, 'Melena de León - 60 Cápsulas', 45, 24500.00, 'Extracto puro de hongo Melena de León (Hericium erinaceus) en formato de 60 cápsulas vegetales. Ideal para potenciar la memoria, la concentración y el rendimiento cognitivo diario.', 'normal', 'si', 1, 1, '2026-11-29 17:09:39', '2026-11-29 22:26:18'),
	(2, 'Melena de León - 120 Cápsulas', 26, 43900.00, 'Presentación rendimiento doble de 120 cápsulas vegetales de Melena de León. Apoya la neurogénesis, la claridad mental y el enfoque sostenido durante 2 meses de toma continua.', 'normal', 'no', 1, 1, '2026-11-29 17:09:39', '2026-11-30 21:36:01'),
	(3, 'Cordyceps Enfoque y Energía - 60 Cápsulas', 33, 25900.00, 'Suplemento de 60 cápsulas de Cordyceps militaris. Combate la fatiga mental y física, mejora la oxigenación y brinda energía limpia sin nerviosismo ni caídas bruscas.', 'normal', 'no', 1, 1, '2026-11-29 17:09:39', '2026-11-30 21:36:01'),
	(4, 'Cola de Pavo Salud Digestiva - 60 Cápsulas', 40, 23800.00, 'Extracto concentrado de Cola de Pavo (Trametes versicolor) en 60 cápsulas. Rico en prebióticos naturales que fortalecen la microbiota intestinal, alivian la pesadez estomacal y refuerzan defensas.', 'normal', 'si', 2, 1, '2026-11-29 17:09:39', '2026-11-29 17:09:39'),
	(5, 'Chaga y Maitake Estómago - 120 Cápsulas', 24, 44500.00, 'Fórmula digestiva de 120 cápsulas con Chaga y Maitake. Contribuye a desinflamar la mucosa gástrica, equilibrar la flora intestinal y mejorar la digestión diaria.', 'normal', 'no', 2, 1, '2026-11-29 17:09:39', '2026-11-29 23:06:56'),
	(6, 'Tremella Piel Hidratada - 60 Cápsulas', 38, 26500.00, 'Conocido como el hongo de la belleza, Tremella fuciformis en 60 cápsulas ayuda a retener la humedad celular, aportar elasticidad y dar luminosidad natural a la piel desde adentro.', 'normal', 'si', 3, 1, '2026-11-29 17:09:39', '2026-11-29 17:09:39'),
	(7, 'Reishi Antioxidante Piel - 120 Cápsulas', 20, 46200.00, 'Edición especial de 120 cápsulas de Reishi (Ganoderma lucidum). Su alto poder antioxidante y adaptógeno reduce el estrés oxidativo, calma rojeces y favorece la regeneración cutánea.', 'limitada', 'no', 3, 1, '2026-11-29 17:09:39', '2026-11-29 17:09:39'),
	(8, 'Mix Mente y Calma (60 Melena + 60 Reishi)', 22, 45800.00, 'Combo funcional de 120 cápsulas totales (60 de Melena de León para el día + 60 de Reishi para la noche). Claridad mental durante tu jornada y descanso reparador sin estrés.', 'limitada', 'si', 4, 1, '2026-11-29 17:09:39', '2026-11-29 17:09:39'),
	(9, 'Mix Piel y Digestión (60 Tremella + 60 Cola de Pavo)', 28, 44900.00, 'Dúo sinérgico de 120 cápsulas totales (60 de Tremella + 60 de Cola de Pavo). Cuidado integral del eje intestino-piel para mejorar la microbiota y lucir una piel más sana e hidratada.', 'normal', 'no', 4, 1, '2026-11-29 17:09:39', '2026-11-29 17:09:39'),
	(10, 'Botella Térmica Acero Inoxidable 750ml', 18, 34900.00, 'Botella térmica de doble pared de acero inoxidable con cierre hermético antiderrame. Mantiene el agua fría hasta 24 horas y bebidas calientes hasta 12 horas, ideal para acompañar tus cápsulas.', 'limitada', 'si', 5, 1, '2026-11-29 17:09:39', '2026-11-29 17:09:39'),
	(11, 'Botella Hidratación Diaria 2 Litros', 26, 19500.00, 'Botella de gran capacidad de 2 litros con manija ergonómica, pico rebatible y marcas medidoras de consumo horario. Libre de BPA, perfecta para cumplir tu meta de hidratación diaria.', 'normal', 'no', 5, 1, '2026-11-29 17:09:39', '2026-11-29 17:09:39'),
	(12, 'Botella Clásica Resistente 1 Litro', 50, 14800.00, 'Botella liviana de uso diario fabricada en polímero Tritán de alta resistencia a golpes y caídas. Tapa a rosca con correa sujetadora, apta para mochila, gimnasio u oficina.', 'normal', 'no', 5, 1, '2026-11-29 17:09:39', '2026-11-29 17:09:39'),
	(15, 'Hongo Alucinogeno', 10, 50000.00, 'sdddddddddddd', 'limitada', 'no', 1, 1, '2026-11-30 21:23:26', '2026-11-30 21:31:37');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
