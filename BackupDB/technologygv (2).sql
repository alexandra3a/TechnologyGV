-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 09-05-2023 a las 00:33:34
-- Versión del servidor: 10.4.24-MariaDB
-- Versión de PHP: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `technologygv`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cotizaciones`
--

CREATE TABLE `cotizaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `oportunidades_id` bigint(20) UNSIGNED NOT NULL,
  `descripcion` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tiempos_validez_id` bigint(20) UNSIGNED DEFAULT NULL,
  `numero` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estados_id` bigint(20) UNSIGNED DEFAULT NULL,
  `secuencia` int(11) DEFAULT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cotizaciones`
--

INSERT INTO `cotizaciones` (`id`, `oportunidades_id`, `descripcion`, `tiempos_validez_id`, `numero`, `estados_id`, `secuencia`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(2785, 2785, 'VARIOS', 1, 'CT-300000', 1, 3, 1, 2, NULL, '2023-05-03 18:04:29', '2023-05-03 18:04:29'),
(2786, 2786, 'SUMINISTROS', 1, 'CT-400000', 1, 4, 1, 2, NULL, '2023-05-04 18:05:44', '2023-05-04 18:05:44'),
(2787, 2787, 'VARIOS', 1, 'CT-500000', 1, 5, 1, 2, NULL, '2023-05-04 18:08:01', '2023-05-04 18:08:01'),
(3100, 3100, 'VARIOS', 1, 'CT-600000', 1, 6, 1, 2, NULL, '2023-05-04 20:16:47', '2023-05-04 22:09:45'),
(3101, 3101, 'VARIOS', 1, 'CT-700000', 1, 7, 1, 2, NULL, '2023-05-04 20:33:05', '2023-05-04 22:09:33'),
(3102, 3102, 'VARIOS', 1, 'CT-800000', 1, 8, 1, 2, NULL, '2023-05-04 21:01:54', '2023-05-04 22:09:23'),
(3103, 3103, 'PROYECTOR', 1, 'CT-900000', 1, 9, 1, 2, NULL, '2023-05-04 21:21:17', '2023-05-04 22:09:02'),
(3104, 3104, 'RAC para monitor', 1, 'CT-100000', 1, 10, 1, 2, NULL, '2023-05-04 21:24:23', '2023-05-04 22:08:50'),
(3105, 3105, 'RAC para monitor', 1, 'CT-110000', 1, 11, 1, 2, NULL, '2023-05-04 22:04:11', '2023-05-04 22:04:11'),
(3106, 3106, 'BATERIA PARA LAPTOP', 1, 'CT-120000', 1, 12, 1, 2, NULL, '2023-05-04 22:13:36', '2023-05-04 22:13:36'),
(3107, 3107, 'BATERIA PARA LAPTOP COMPATIBLE', 1, 'CT-130000', 1, 13, 1, 2, NULL, '2023-05-04 22:47:00', '2023-05-04 22:47:00'),
(3108, 3108, 'VARIOS', 1, 'CT-140000', 1, 14, 1, 2, NULL, '2023-05-04 23:33:01', '2023-05-04 23:33:01'),
(3109, 3109, 'VARIOS', 1, 'CT-150000', 1, 15, 1, 2, NULL, '2023-05-05 14:18:59', '2023-05-06 14:46:55'),
(3110, 3110, 'VARIOS', 1, 'CT-160000', 1, 16, 1, 3, NULL, '2023-05-05 14:44:01', '2023-05-05 14:44:01'),
(3111, 3111, 'VARIOS', 1, 'CT-170000', 1, 17, 1, 3, NULL, '2023-05-05 15:24:55', '2023-05-05 15:24:55'),
(3112, 3112, 'VARIOS', 1, 'CT-180000', 1, 18, 1, 3, NULL, '2023-05-05 15:40:02', '2023-05-05 15:40:02'),
(3113, 3113, 'VARIOS', 1, 'CT-190000', 1, 19, 1, 3, NULL, '2023-05-05 15:43:58', '2023-05-05 15:43:58'),
(3114, 3114, 'AURICULARES MICROSOFT', 1, 'CT-200000', 1, 20, 1, 2, NULL, '2023-05-05 16:53:28', '2023-05-05 16:53:28'),
(3115, 3115, 'DISCO SSD 500gb', 1, 'CT-210000', 1, 21, 1, 3, NULL, '2023-05-05 17:46:09', '2023-05-05 17:46:09'),
(3116, 3116, 'PARLANTE', 1, 'CT-220000', 1, 22, 1, 3, NULL, '2023-05-05 19:17:19', '2023-05-05 19:17:19'),
(3117, 3117, 'AURICULAR BLUETOOTH MICROSOFT', 1, 'CT-230000', 1, 23, 1, 2, NULL, '2023-05-05 19:17:23', '2023-05-05 19:17:23'),
(3118, 3118, 'TV 43\"', 1, 'CT-240000', 1, 24, 1, 3, NULL, '2023-05-05 20:24:02', '2023-05-05 20:24:02'),
(3119, 3119, 'TV 43\"', 1, 'CT-250000', 1, 25, 1, 3, NULL, '2023-05-05 20:25:24', '2023-05-05 20:25:24'),
(3120, 3120, 'TV 43\"', 1, 'CT-260000', 1, 26, 1, 3, NULL, '2023-05-05 20:47:00', '2023-05-05 20:47:00'),
(3121, 3121, 'TV UHD 43\"', 1, 'CT-270000', 1, 27, 1, 3, NULL, '2023-05-05 21:03:43', '2023-05-05 21:03:43'),
(3122, 3122, 'TV UHD 43\"', 1, 'CT-280000', 1, 28, 1, 3, NULL, '2023-05-05 21:06:29', '2023-05-05 21:06:29'),
(3123, 3123, 'MINI PC HP CORE I5', 1, 'CT-290000', 1, 29, 1, 2, NULL, '2023-05-05 21:58:37', '2023-05-05 22:16:10'),
(3124, 3124, 'MINI PC HP', 1, 'CT-300000', 1, 30, 1, 2, NULL, '2023-05-05 22:04:47', '2023-05-05 23:01:54'),
(3125, 3125, 'MINI PC HP', 1, 'CT-310000', 1, 31, 1, 2, NULL, '2023-05-05 22:19:07', '2023-05-05 22:19:07'),
(3126, 3126, 'MINI PC HP CORE I5', 1, 'CT-320000', 1, 32, 1, 2, NULL, '2023-05-05 22:21:21', '2023-05-05 22:21:21'),
(3127, 3127, 'MINI PC HP CORE I5', 1, 'CT-330000', 1, 33, 1, 2, NULL, '2023-05-05 22:25:39', '2023-05-05 22:25:39'),
(3128, 3128, 'MINI PC HP CORE I7', 1, 'CT-340000', 1, 34, 1, 2, NULL, '2023-05-05 23:36:04', '2023-05-05 23:36:04'),
(3129, 3129, 'SUMINISTROS', 1, 'CT-350000', 1, 35, 1, 2, NULL, '2023-05-06 00:01:01', '2023-05-06 00:01:01'),
(3130, 3130, 'MINI PC HP CORE I5 - 3 años de Garantia', 1, 'CT-360000', 1, 36, 1, 2, NULL, '2023-05-06 13:41:31', '2023-05-06 13:43:24'),
(3131, 3131, 'MINI PC HP CORE I5', 1, 'CT-370000', 1, 37, 1, 2, NULL, '2023-05-06 13:45:46', '2023-05-06 13:49:59'),
(3132, 3132, 'MINI PC HP CORE I5', 1, 'CT-380000', 1, 38, 1, 2, NULL, '2023-05-06 14:06:54', '2023-05-06 14:06:54'),
(3133, 3133, 'MINI PC HP CORE I5 - 3 años de Garantia', 1, 'CT-390000', 1, 39, 1, 2, NULL, '2023-05-06 14:11:24', '2023-05-06 14:11:24'),
(3134, 3134, 'MINI PC HP CORE I5 - 3 años de Garantia', 1, 'CT-400000', 1, 40, 1, 2, NULL, '2023-05-06 14:11:34', '2023-05-06 14:11:34'),
(3135, 3135, 'auricular y cámara web', 1, 'CT-410000', 1, 41, 1, 3, NULL, '2023-05-08 15:26:10', '2023-05-08 15:26:10'),
(3136, 3136, 'servicio técnico', 1, 'CT-420000', 1, 42, 1, 3, NULL, '2023-05-08 16:00:42', '2023-05-08 16:00:42'),
(3137, 3137, 'MINI PC HP CORE I5 - 3 años de Garantia', 1, 'CT-430000', 1, 43, 1, 2, NULL, '2023-05-08 18:18:12', '2023-05-08 18:18:12'),
(3138, 3138, 'IMPRESORA XEROX', 1, 'CT-440000', 1, 44, 1, 2, NULL, '2023-05-08 18:34:06', '2023-05-08 18:34:06'),
(3139, 3139, 'JABRA SPEAK', 1, 'CT-450000', 1, 45, 1, 2, NULL, '2023-05-08 21:36:56', '2023-05-08 21:36:56'),
(3140, 3140, 'JABRA SPEAK', 1, 'CT-460000', 1, 46, 1, 2, NULL, '2023-05-08 21:37:54', '2023-05-08 21:37:54'),
(3141, 3141, 'JABRA SPEAK', 1, 'CT-470000', 1, 47, 1, 2, NULL, '2023-05-08 21:39:21', '2023-05-08 21:39:21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cotizaciones_productos`
--

CREATE TABLE `cotizaciones_productos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cotizaciones_id` bigint(20) UNSIGNED NOT NULL,
  `productos_id` bigint(20) UNSIGNED NOT NULL,
  `descripcion_producto` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proveedores_id` bigint(20) UNSIGNED DEFAULT NULL,
  `stock` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `costo` double DEFAULT NULL,
  `margen_ganancia` double DEFAULT NULL,
  `precio` double DEFAULT NULL,
  `importe_subtotal` double DEFAULT NULL,
  `importe_igv` double DEFAULT NULL,
  `importe_total` double DEFAULT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cotizaciones_productos`
--

INSERT INTO `cotizaciones_productos` (`id`, `cotizaciones_id`, `productos_id`, `descripcion_producto`, `proveedores_id`, `stock`, `cantidad`, `costo`, `margen_ganancia`, `precio`, `importe_subtotal`, `importe_igv`, `importe_total`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 2785, 6, 'UVC-G4 Doorbell Pro-US', NULL, 'ILIMITADO', 5, 2, 3, 2.06, 10.3, 1.85, 12.15, 1, 2, NULL, '2023-05-03 18:04:45', '2023-05-03 18:05:02'),
(2, 2785, 1, 'Prueba', NULL, '4 UNIDADES', 3, 5, 1.63, 5.08, 15.24, 2.74, 17.98, 1, 2, NULL, '2023-05-03 18:09:15', '2023-05-03 18:09:36'),
(3, 2787, 7, 'Teclado Logitech K120, USB, Español, Silencioso. Producto en Caja, Funcionalidad Estandar.', NULL, 'stock', 2, 7.2, 25.7, 9.05, 18.1, 3.26, 21.36, 1, 2, NULL, '2023-05-04 18:08:06', '2023-05-04 18:10:00'),
(4, 3100, 12, 'Parlante portátil 12 TREVELY WT-1222 bluetooh 300W + trípode', NULL, '5 días', 1, 114.52, 9.5, 125.4, 125.4, 22.57, 147.97, 1, 3, NULL, '2023-05-04 20:16:57', '2023-05-04 20:20:14'),
(5, 3100, 13, 'Ecran Trípode Fibra de Vidrio 100\" 2.03x1.52m', NULL, 'stock', 1, 105.36, 10, 115.9, 115.9, 20.86, 136.76, 1, 3, NULL, '2023-05-04 20:17:06', '2023-05-04 20:21:35'),
(6, 3101, 7, 'Teclado Logitech K120, USB, Español, Silencioso. Producto en Caja, Funcionalidad Estandar.', NULL, 'stock', 2, 27.78, 26, 35, 70, 12.6, 82.6, 1, 3, NULL, '2023-05-04 20:34:39', '2023-05-04 20:39:29'),
(7, 3101, 15, 'Teclado Microsoft Wired 600, USB, Español, Negro,Multimedia, Antiderrame', NULL, 'stock', 2, 37.96, 17.5, 44.6, 89.2, 16.06, 105.26, 1, 3, NULL, '2023-05-04 20:35:05', '2023-05-04 20:41:04'),
(8, 3101, 8, 'Hub Teraware USB 4 puertos, 3 x USB 2.0, 1 x UDB 3.0', NULL, 'stock', 1, 33.8, 20.4, 40.7, 40.7, 7.33, 48.03, 1, 3, NULL, '2023-05-04 20:35:37', '2023-05-04 20:45:33'),
(9, 3101, 17, 'Estabilizador 1000VA CDP R2CU-AVR1008i 8-T/4pt- USB', NULL, 'stock', 1, 59.56, 19.2, 71, 71, 12.78, 83.78, 1, 3, NULL, '2023-05-04 20:35:52', '2023-05-04 20:50:36'),
(10, 3102, 18, 'MacBook Pro 13 con Chip M2 (2022) 512GB - Gris Espacia', NULL, 'stock', 1, 1877.91, 8.2, 2031.9, 2031.9, 365.74, 2397.64, 1, 3, NULL, '2023-05-04 21:02:12', '2023-05-04 21:05:58'),
(11, 3103, 19, 'Proyector DLP ViewSonic PS600W Enfoque corto - 3D Ready - 16:10 - 1280 x 800 - Frontal, De Techo - 720p - 5000Hora(s) Normal Mode - 15000Hora(s) Economy Mode - WXGA - 22,000:1 - 3500lm - HDMI - USB', NULL, 'stock', 1, 536.61, 9.2, 585.98, 585.98, 105.48, 691.46, 1, 3, NULL, '2023-05-04 21:21:27', '2023-05-04 21:22:26'),
(12, 3104, 20, 'Soporte de escritorio para monitor 13 a 32 Pulg con Gas Spring', NULL, 'stock', 1, 43.52, 10.3, 48, 48, 8.64, 56.64, 1, 3, NULL, '2023-05-04 21:24:38', '2023-05-04 21:25:43'),
(13, 3105, 20, 'Soporte de escritorio para monitor 13 a 32 Pulg con Gas Spring', NULL, 'stock', 1, 43.52, 10.3, 48, 48, 8.64, 56.64, 1, 2, NULL, '2023-05-04 22:04:12', '2023-05-04 22:05:09'),
(15, 3106, 21, 'BATTERY 04 CELDAS PARA LATITUDE 5480 5490.', NULL, 'stock', 1, 480, 10, 528, 528, 95.04, 623.04, 1, 2, NULL, '2023-05-04 22:13:41', '2023-05-04 22:14:53'),
(16, 3107, 22, 'BATTERY 04 CELDAS PARA LATITUDE 5480 5490. - Compatible', NULL, 'stock', 1, 363.97, 9.9, 400, 400, 72, 472, 1, 2, NULL, '2023-05-04 22:47:06', '2023-05-04 22:54:18'),
(17, 3108, 11, 'LOGI DOCK', NULL, '45 dias', 2, 490.4, 9.4, 536.5, 1073, 193.14, 1266.14, 1, 2, NULL, '2023-05-04 23:33:10', '2023-05-04 23:36:29'),
(18, 3108, 23, 'CAMARA ULTRA-WIDE - PANACAST Jabra, GRADOS ANGULO DE VISION 180°', NULL, 'stock', 1, 550.46, 9, 600, 600, 108, 708, 1, 2, NULL, '2023-05-04 23:33:46', '2023-05-04 23:38:17'),
(19, 3108, 24, 'Dual HDL300 audio conferencing system, Black, for spaces up to 30\'x50\' - Nureva- DUAL-HDL300-B', NULL, '20 dias', 1, 9499.95, 8.45, 10302.7, 10302.7, 1854.49, 12157.19, 1, 2, NULL, '2023-05-04 23:33:57', '2023-05-04 23:41:03'),
(20, 3108, 25, 'Meeting Owl 3 (Next Gen) 360-Degree, 1080p HD Smart Video Conf erence Camera, Microphone, and Speaker (Automatic Speaker Focus & Smart Zooming)', NULL, '20 dias', 1, 1469.24, 8.9, 1600, 1600, 288, 1888, 1, 2, NULL, '2023-05-04 23:34:03', '2023-05-04 23:42:34'),
(21, 3109, 18, 'MacBook Pro 13 con Chip M2 (2022) 512GB - Gris Espacia', NULL, 'stock', 1, 1648.98, 10, 1813.88, 1813.88, 326.5, 2140.38, 1, 3, NULL, '2023-05-05 14:18:59', '2023-05-05 14:23:39'),
(22, 3110, 26, 'Cartucho de Tinta HP 664XL Tricolor Original', NULL, 'stock', 3, 26.28, 9.6, 28.8, 86.4, 15.55, 101.95, 1, 3, NULL, '2023-05-05 14:44:25', '2023-05-05 14:50:20'),
(23, 3110, 27, 'Cartucho de Tinta HP 664XL Negro Original', NULL, 'stock', 3, 27.57, 9.55, 30.2, 90.6, 16.31, 106.91, 1, 3, NULL, '2023-05-05 14:44:37', '2023-05-05 14:51:13'),
(24, 3110, 28, 'Cartucho de Tóner HP 78A Negro LaserJet Original', NULL, 'stock', 1, 78.79, 9.6, 86.35, 86.35, 15.54, 101.89, 1, 3, NULL, '2023-05-05 14:44:58', '2023-05-05 14:51:33'),
(25, 3110, 29, 'Cartucho de cinta Epson,negro, para Impresora', NULL, 'stock', 1, 4.2, 42.9, 6, 6, 1.08, 7.08, 1, 3, NULL, '2023-05-05 14:45:13', '2023-05-05 14:52:49'),
(26, 3111, 26, 'Cartucho de Tinta HP 664XL Tricolor Original', NULL, 'stock', 3, 98.54, 9.6, 108, 324, 58.32, 382.32, 1, 3, NULL, '2023-05-05 15:24:55', '2023-05-05 15:30:06'),
(27, 3111, 27, 'Cartucho de Tinta HP 664XL Negro Original', NULL, 'stock', 3, 102.1, 10.68, 113, 339, 61.02, 400.02, 1, 3, NULL, '2023-05-05 15:24:55', '2023-05-05 15:33:03'),
(28, 3111, 28, 'Cartucho de Tóner HP 78A Negro LaserJet Original', NULL, 'stock', 1, 291.52, 10.8, 323, 323, 58.14, 381.14, 1, 3, NULL, '2023-05-05 15:24:55', '2023-05-05 15:36:25'),
(29, 3111, 29, 'Cartucho de cinta Epson,negro, para Impresora', NULL, 'null', 1, 15.71, 43.2, 22.5, 22.5, 4.05, 26.55, 1, 3, NULL, '2023-05-05 15:24:55', '2023-05-05 15:37:38'),
(32, 3112, 28, 'Cartucho de Tóner HP 78A Negro LaserJet Original', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 3, NULL, '2023-05-05 15:40:02', '2023-05-05 15:40:02'),
(33, 3112, 29, 'Cartucho de cinta Epson,negro, para Impresora', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 3, NULL, '2023-05-05 15:40:02', '2023-05-05 15:40:02'),
(36, 3113, 30, 'TONER HP 78A COMPATIBLE', NULL, 'stock', 1, 38.1, 57.48, 60, 60, 10.8, 70.8, 1, 3, NULL, '2023-05-05 15:44:24', '2023-05-05 15:59:56'),
(38, 3114, 32, 'Headset Microsoft Modern USB con microfono con cancelacion de ruido, USB Tipo-A.', NULL, 'stock', 5, 107.92, 34.36, 145, 725, 130.5, 855.5, 1, 2, NULL, '2023-05-05 17:00:36', '2023-05-05 17:05:17'),
(39, 3115, 33, 'Unidad de Estado Solido Kingston A400, 480GB, SATA 6Gb/s, 2.5\", 7mm.', NULL, 'stock', 1, 24.73, 15.24, 28.5, 28.5, 5.13, 33.63, 1, 3, NULL, '2023-05-05 17:47:29', '2023-05-05 17:52:18'),
(40, 3115, 34, 'Unidad de Estado Solido HP S700, 500GB, SATA 6.0 Gb/s, 2.5\", 7mm.', NULL, 'stock', 1, 25, 12, 28, 28, 5.04, 33.04, 1, 3, NULL, '2023-05-05 17:48:41', '2023-05-05 17:52:26'),
(41, 3115, 35, 'Unidad en estado solido Kingston KC600, 512GB, SATA 6.0 Gbps, 2.5\", 7mm.', NULL, 'stock', 1, 45.6, 12.94, 51.5, 51.5, 9.27, 60.77, 1, 3, NULL, '2023-05-05 17:49:17', '2023-05-05 17:52:58'),
(42, 3115, 36, 'Unidad en estado solido Western Digital Blue SA510, 500GB, SATA 6Gb/s, 2.5\", 7mm.', NULL, 'stock', 1, 49.7, 12.68, 56, 56, 10.08, 66.08, 1, 3, NULL, '2023-05-05 17:49:40', '2023-05-05 17:53:19'),
(43, 3117, 38, 'Headset Microsoft Modern Wireless, Bluetooth, con receptor USB (Dongle)', NULL, 'stock', 5, 225.94, 6, 239.5, 1197.5, 215.55, 1413.05, 1, 2, NULL, '2023-05-05 19:17:27', '2023-05-05 19:18:27'),
(44, 3116, 37, 'Parlante Portátil Profesional Maxtron MX 121 incluye 2 Micròfono UHF', NULL, 'stock', 1, 157.8, 9, 172, 172, 30.96, 202.96, 1, 3, NULL, '2023-05-05 19:17:53', '2023-05-05 19:25:15'),
(45, 3119, 40, 'Televisor LG LED FHD Smart 43\"', NULL, 'stock', 1, 1016.33, 10.2, 1120, 1120, 201.6, 1321.6, 1, 3, NULL, '2023-05-05 20:25:48', '2023-05-05 20:31:55'),
(46, 3120, 40, 'Televisor LG LED FHD Smart 43\"', NULL, 'stock', 1, 847.46, 13.87, 965, 965, 173.7, 1138.7, 1, 3, NULL, '2023-05-05 20:47:00', '2023-05-05 20:48:29'),
(48, 3122, 41, 'Televisor LG Smart UHD 43\" ThinQ AI', NULL, 'stock', 1, 1017.7, 13, 1150, 1150, 207, 1357, 1, 3, NULL, '2023-05-05 21:06:47', '2023-05-05 21:13:28'),
(52, 3124, 43, 'Prodesk 400 G9 MINI i7-12700T 8GB 512GB Wifi 6 2x2 Win 11 Pro 1-1-1', NULL, '90 dias', 10, 860, 11.16, 955.98, 9559.8, 1720.76, 11280.56, 1, 3, NULL, '2023-05-05 22:04:56', '2023-05-05 22:08:30'),
(53, 3124, 44, 'ACCESORIO HP Vesa Doble HP Desktop Mini', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 3, NULL, '2023-05-05 22:06:57', '2023-05-05 22:06:57'),
(54, 3123, 45, 'HP Pro Mini 400 G9 - Intel Core i5 12a Gen i5-12500T Hexa-core (6 Core) 2GHz - 8GB RAM DDR4 SDRAM - 512GB M.2 PCI Express NVMe SSD - Mini PC - Intel Q670 Chip - Windows 11 Pro - Intel DDR4 SDRAM - Español Teclado - IEEE 802.11ax - 90W - Garantia: 1 año', NULL, 'stock', 3, 712, 12.36, 800, 2400, 432, 2832, 1, 2, NULL, '2023-05-05 22:14:21', '2023-05-05 22:15:44'),
(56, 3125, 43, 'Prodesk 400 G9 MINI i7-12700T 8GB 512GB Wifi 6 2x2 Win 11 Pro 1-1-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-05 22:19:07', '2023-05-05 22:19:07'),
(57, 3125, 44, 'ACCESORIO HP Vesa Doble HP Desktop Mini', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-05 22:19:07', '2023-05-05 22:19:07'),
(58, 3125, 45, 'HP Pro Mini 400 G9 - Intel Core i5 12a Gen i5-12500T Hexa-core (6 Core) 2GHz - 8GB RAM DDR4 SDRAM - 512GB M.2 PCI Express NVMe SSD - Mini PC - Intel Q670 Chip - Windows 11 Pro - Intel DDR4 SDRAM - Español Teclado - IEEE 802.11ax - 90W - Garantia: 1 año', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-05 22:19:19', '2023-05-05 22:19:19'),
(59, 3126, 45, 'HP Pro Mini 400 G9 - Intel Core i5 12a Gen i5-12500T Hexa-core (6 Core) 2GHz - 8GB RAM DDR4 SDRAM - 512GB M.2 PCI Express NVMe SSD - Mini PC - Intel Q670 Chip - Windows 11 Pro - Intel DDR4 SDRAM - Español Teclado - IEEE 802.11ax - 90W - Garantia: 1 año', NULL, 'STOCK', 3, 737.18, 9.2, 805, 2415, 434.7, 2849.7, 1, 2, NULL, '2023-05-05 22:21:26', '2023-05-05 22:22:14'),
(60, 3126, 44, 'ACCESORIO HP Vesa Doble HP Desktop Mini', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-05 22:22:20', '2023-05-05 22:22:20'),
(61, 3127, 46, 'HP Pro Mini 400 G9 - Intel Core i5 12a Gen i5-12500T Hexa-core (6 Core) 2GHz - 8GB RAM DDR4 SDRAM - 512GB M.2 PCI Express NVMe SSD - Mini PC - Intel Q670 Chip - Windows 11 Pro - Intel DDR4 SDRAM - Español Teclado - IEEE 802.11ax - 90W - Garantia: 3 años', NULL, 'stock', 3, 757.2, 9.06, 825.8, 2477.4, 445.93, 2923.33, 1, 2, NULL, '2023-05-05 22:25:44', '2023-05-05 22:35:47'),
(62, 3127, 44, 'ACCESORIO HP Vesa Doble HP Desktop Mini', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-05 22:25:48', '2023-05-05 22:25:48'),
(63, 3128, 47, 'Prodesk 400 G9 MINI i7-12700T 8GB 512GB Wifi 6 2x2 Win 11 Pro 1-1-1 - Garantia: 3 años', NULL, '90 dias', 10, 898, 9.22, 980.8, 9808, 1765.44, 11573.44, 1, 2, NULL, '2023-05-05 23:36:08', '2023-05-05 23:37:47'),
(64, 3128, 44, 'ACCESORIO HP Vesa Doble HP Desktop Mini', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-05 23:36:15', '2023-05-05 23:36:15'),
(65, 3129, 51, 'Botella de tinta EPSON T504220-AL, color Cyan, contenido 70ml.', NULL, 'stock', 3, 7.58, 13.46, 8.6, 25.8, 4.64, 30.44, 1, 2, NULL, '2023-05-06 00:04:13', '2023-05-06 00:05:43'),
(66, 3129, 50, 'Botella de tinta EPSON T504320-AL, color Magenta, contenido 70ml.', NULL, 'stock', 3, 7.58, 13.46, 8.6, 25.8, 4.64, 30.44, 1, 2, NULL, '2023-05-06 00:04:21', '2023-05-06 00:05:56'),
(67, 3129, 49, 'Botella de tinta EPSON T504420-AL, color amarillo, contenido 70ml.', NULL, 'stock', 3, 7.58, 13.46, 8.6, 25.8, 4.64, 30.44, 1, 2, NULL, '2023-05-06 00:04:24', '2023-05-06 00:06:06'),
(68, 3129, 52, 'Botella de tinta EPSON T504120-AL, color negro, contenido 127ml, para impresoras EPSON L4160.', NULL, 'stock', 2, 8.12, 13.3, 9.2, 18.4, 3.31, 21.71, 1, 2, NULL, '2023-05-06 00:04:29', '2023-05-06 00:06:56'),
(69, 3129, 53, 'TINTA HP L0S71AL (954XL) BLACK 2,000 PGS', NULL, 'stock', 1, 43.3, 14.32, 49.5, 49.5, 8.91, 58.41, 1, 2, NULL, '2023-05-06 00:04:39', '2023-05-06 00:07:41'),
(70, 3129, 48, 'Cinta EPSON para impresora FX-890', NULL, 'stock', 10, 6.48, 15.74, 7.5, 75, 13.5, 88.5, 1, 2, NULL, '2023-05-06 00:04:44', '2023-05-06 00:08:55'),
(71, 3130, 46, 'HP Pro Mini 400 G9 - Intel Core i5 12a Gen i5-12500T Hexa-core (6 Core) 2GHz - 8GB RAM DDR4 SDRAM - 512GB M.2 PCI Express NVMe SSD - Mini PC - Intel Q670 Chip - Windows 11 Pro - Intel DDR4 SDRAM - Español Teclado - IEEE 802.11ax - 90W - Garantia: 3 años', NULL, 'stock', 3, 757.2, 9.06, 825.8, 2477.4, 445.93, 2923.33, 1, 2, NULL, '2023-05-06 13:41:31', '2023-05-06 13:42:30'),
(72, 3130, 44, 'ACCESORIO HP Vesa Doble HP Desktop Mini', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-06 13:41:31', '2023-05-06 13:41:31'),
(73, 3130, 54, 'Licenciamiento Virtual (ESD) Microsoft Office Home and Business 2021', NULL, 'stock', 3, 174.75, 9.87, 192, 576, 103.68, 679.68, 1, 2, NULL, '2023-05-06 13:41:38', '2023-05-06 13:42:59'),
(74, 3131, 45, 'HP Pro Mini 400 G9 - Intel Core i5 12a Gen i5-12500T Hexa-core (6 Core) 2GHz - 8GB RAM DDR4 SDRAM - 512GB M.2 PCI Express NVMe SSD - Mini PC - Intel Q670 Chip - Windows 11 Pro - Intel DDR4 SDRAM - Español Teclado - IEEE 802.11ax - 90W - Garantia: 1 año', NULL, 'stock', 3, 737.18, 9.2, 805, 2415, 434.7, 2849.7, 1, 2, NULL, '2023-05-06 13:45:46', '2023-05-06 13:46:44'),
(75, 3131, 44, 'ACCESORIO HP Vesa Doble HP Desktop Mini', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-06 13:45:46', '2023-05-06 13:45:46'),
(76, 3131, 54, 'Licenciamiento Virtual (ESD) Microsoft Office Home and Business 2021', NULL, 'stock', 3, 174.75, 9.87, 192, 576, 103.68, 679.68, 1, 2, NULL, '2023-05-06 13:46:03', '2023-05-06 13:47:48'),
(77, 3132, 45, 'HP Pro Mini 400 G9 - Intel Core i5 12a Gen i5-12500T Hexa-core (6 Core) 2GHz - 8GB RAM DDR4 SDRAM - 512GB M.2 PCI Express NVMe SSD - Mini PC - Intel Q670 Chip - Windows 11 Pro - Intel DDR4 SDRAM - Español Teclado - IEEE 802.11ax - 90W - Garantia: 1 año', NULL, 'stock', 3, 711.14, 9.12, 776, 2328, 419.04, 2747.04, 1, 2, NULL, '2023-05-06 14:06:54', '2023-05-06 14:09:54'),
(79, 3132, 54, 'Licenciamiento Virtual (ESD) Microsoft Office Home and Business 2021', NULL, 'stock', 3, 174.75, 9.87, 192, 576, 103.68, 679.68, 1, 2, NULL, '2023-05-06 14:06:54', '2023-05-06 14:09:29'),
(80, 3133, 46, 'HP Pro Mini 400 G9 - Intel Core i5 12a Gen i5-12500T Hexa-core (6 Core) 2GHz - 8GB RAM DDR4 SDRAM - 512GB M.2 PCI Express NVMe SSD - Mini PC - Intel Q670 Chip - Windows 11 Pro - Intel DDR4 SDRAM - Español Teclado - IEEE 802.11ax - 90W - Garantia: 3 años', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-06 14:11:24', '2023-05-06 14:11:24'),
(81, 3133, 44, 'ACCESORIO HP Vesa Doble HP Desktop Mini', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-06 14:11:24', '2023-05-06 14:11:24'),
(82, 3133, 54, 'Licenciamiento Virtual (ESD) Microsoft Office Home and Business 2021', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-06 14:11:24', '2023-05-06 14:11:24'),
(83, 3134, 46, 'HP Pro Mini 400 G9 - Intel Core i5 12a Gen i5-12500T Hexa-core (6 Core) 2GHz - 8GB RAM DDR4 SDRAM - 512GB M.2 PCI Express NVMe SSD - Mini PC - Intel Q670 Chip - Windows 11 Pro - Intel DDR4 SDRAM - Español Teclado - IEEE 802.11ax - 90W - Garantia: 3 años', NULL, 'stock', 3, 732.04, 9.01, 798, 2394, 430.92, 2824.92, 1, 2, NULL, '2023-05-06 14:11:34', '2023-05-06 14:14:52'),
(85, 3134, 54, 'Licenciamiento Virtual (ESD) Microsoft Office Home and Business 2021', NULL, 'stock', 3, 174.75, 9.87, 192, 576, 103.68, 679.68, 1, 2, NULL, '2023-05-06 14:11:34', '2023-05-06 14:14:06'),
(86, 3135, 32, 'Headset Microsoft Modern USB con microfono con cancelacion de ruido, USB Tipo-A.', NULL, 'stock', 1, 28.39, 9.2, 31, 31, 5.58, 36.58, 1, 3, NULL, '2023-05-08 15:26:20', '2023-05-08 15:30:46'),
(87, 3135, 55, 'LIFECAM HD-3000 FOR BUSINESS', NULL, 'stock', 1, 19.8, 11.11, 22, 22, 3.96, 25.96, 1, 3, NULL, '2023-05-08 15:26:39', '2023-05-08 15:32:46'),
(88, 3136, 56, 'Servicio de revision y diagnostico para laptop - En laboratorio', NULL, 'stock', 1, 17, 47.06, 25, 25, 4.5, 29.5, 1, 3, NULL, '2023-05-08 16:00:54', '2023-05-08 16:01:38'),
(89, 3137, 46, 'HP Pro Mini 400 G9 - Intel Core i5 12a Gen i5-12500T Hexa-core (6 Core) 2GHz - 8GB RAM DDR4 SDRAM - 512GB M.2 PCI Express NVMe SSD - Mini PC - Intel Q670 Chip - Windows 11 Pro - Intel DDR4 SDRAM - Español Teclado - IEEE 802.11ax - 90W - Garantia: 3 años', NULL, '3', 3, 710, 6.1, 753.31, 2259.93, 406.79, 2666.72, 1, 2, NULL, '2023-05-08 18:18:12', '2023-05-08 18:25:55'),
(91, 3137, 58, 'Care Pack 3Y HP', NULL, '3', 3, 20, 8.02, 21.6, 64.8, 11.66, 76.46, 1, 2, NULL, '2023-05-08 18:18:21', '2023-05-08 18:26:16'),
(92, 3137, 54, 'Licenciamiento Virtual (ESD) Microsoft Office Home and Business 2021', NULL, '3', 3, 173, 7.16, 185.39, 556.17, 100.11, 656.28, 1, 2, NULL, '2023-05-08 18:18:33', '2023-05-08 18:28:27'),
(94, 3138, 57, 'Xerox Impresora Láser Multifunción Xerox B315 Inalámbrico - Monocromo - Copiadora/Fax/Impresora/Escáner - 42 ppm de impresión monocolor - 600 x 600 dpi Impresión - Dúplex impresión Automático - Hasta 80000 páginas al mes - Color De Superficie Plana Escáner - 600 - Monocromo Fax - Fast Ethernet Ethernet - LAN inalámbrica - Apple AirPrint, Servicio de impresión Mopria, Chromebook, Wi-Fi Direct - USB', NULL, '1', 3, 385.5, 6.185, 409.34, 1228.02, 221.04, 1449.06, 1, 2, NULL, '2023-05-08 18:37:25', '2023-05-08 18:40:44'),
(95, 3141, 59, 'ALTAVOZ PORTATIL JABRA SPEAK 510 MS SPEAKERPHONE, USB / BLUETOOTH (PHS002W)', NULL, 'stock', 1, 143.84, 9.15, 157, 157, 28.26, 185.26, 1, 2, NULL, '2023-05-08 21:39:29', '2023-05-08 21:42:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresas`
--

CREATE TABLE `empresas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `razon_social` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ruc_dni` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `celular` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipos_empresas_id` bigint(20) UNSIGNED NOT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `empresas`
--

INSERT INTO `empresas` (`id`, `razon_social`, `ruc_dni`, `direccion`, `correo`, `celular`, `telefono`, `tipos_empresas_id`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'ninguno', '0000000', '-', '-', '-', '-', 1, 1, 1, NULL, NULL, NULL),
(2, 'Prueba', '00000000000', 'Prueba test', 'test@gyvperu.com', '000000000', '000000', 2, 1, 1, 2, '2022-05-14 03:28:05', '2023-03-21 01:40:06'),
(3, 'PINTURAS DEL PERU S.A.', '20603526962', 'CAR.CHILLON TRAPICHE LOTE. 69 URB. LOS HUERTOS DE TUNGASUCA LIMA - LIMA - CARABAYLLO', 'contabilidadcompras@anypsa.pe', '956732495', NULL, 2, 1, 3, NULL, '2023-05-02 14:31:05', '2023-05-02 14:31:05'),
(4, 'CAYMAN S.A.C.', '20380456444', 'AV. SAN LUIS NRO. 1950 DPTO. 601 URB. SAN BORJA LIMA - LIMA - SAN BORJA', 'fpinedo@cayman.com.pe', '955606879', NULL, 2, 1, 3, NULL, '2023-05-02 14:34:35', '2023-05-02 14:34:35'),
(5, 'MINERA SHUNTUR S.A.C.', '20509512869', 'AV. ARGENTINA NRO. 3655 INT. 201 URB. PARQUE INDUSTRIAL PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', 'logistica@minerashuntur.com', '3736969 int 110', NULL, 2, 1, 3, NULL, '2023-05-02 14:36:56', '2023-05-02 14:36:56'),
(6, 'COCA-COLA SERVICIOS DE PERU S.A', '20415932376', 'AV. REPÚBLICA DE PANAMÁ NRO. 4050 URB. LIMATAMBO (LOS NEGOCIOS 490) LIMA - LIMA - SURQUILLO', 'facturacion1@coca-cola.com', '4114228', NULL, 2, 1, 3, NULL, '2023-05-02 14:40:04', '2023-05-02 14:40:04'),
(7, 'AIR PRODUCTS PERU S.A.', '20382072023', 'AV. JORGE BASADRE NRO. 233 INT. 201 (A 1 CDRA DE JAVIER PRADO) LIMA - LIMA - SAN ISIDRO', 'PROVEEPE@airproducts.com', '983505580', NULL, 2, 1, 3, NULL, '2023-05-02 14:44:27', '2023-05-02 14:44:27'),
(8, 'PROYECTOS Y CONTROL S.A.C', '20344640492', 'AV. JAVIER PRADO NRO. 309 INT. 2 LIMA - LIMA - SAN ISIDRO', 'contabilidad@procont.com.pe', '942069311', NULL, 2, 1, 3, NULL, '2023-05-02 14:46:57', '2023-05-02 14:46:57'),
(9, 'CORPORACION CAYMAN S.A.C.', '20493190611', 'AV. LA MARINA NRO. 1125 (FRENTE A LA BASE NAVAL -RECLUTAMIENTO) LORETO - MAYNAS - PUNCHANA', 'fpinedo@cayman.com.pe', '955606879', NULL, 2, 1, 3, NULL, '2023-05-02 14:49:01', '2023-05-02 14:49:01'),
(10, 'CORPORACION ORDOñEZ CONTRATISTAS GENERALES S.A.C.', '20503578485', 'AV. LAS PALMERAS NRO. 262 URB. CAMACHO (FRENTE AL COLEGIO ROOSEVELT) LIMA - LIMA - LA MOLINA', 'coordinador2@construyegroup.com', '961790127', NULL, 2, 1, 3, NULL, '2023-05-02 14:55:22', '2023-05-02 14:55:22'),
(11, 'INTEGRA RETAIL S.A.C.', '20605475273', 'AV. MANUEL OLGUIN NRO. 771 INT. 1204 LIMA - LIMA - SANTIAGO DE SURCO', 'lizeth.talledo@integraretail.pe', '941101573', NULL, 2, 1, 3, NULL, '2023-05-02 14:59:49', '2023-05-02 14:59:49'),
(12, 'PRUNI S.A.C.', '20602184065', 'AV. NICOLAS AYLLON NRO. 2925 INT. 16A LIMA - LIMA - EL AGUSTINO', 'ovillayzan@pruni.pe', '991685417', NULL, 2, 1, 3, NULL, '2023-05-02 15:02:19', '2023-05-02 15:02:19'),
(13, 'FENIX POWER PERU S.A.', '20509514641', 'AV. ANTONIO MIRÓ QUESADA NRO. 425 INT. 1203 LIMA - LIMA - MAGDALENA DEL MAR', 'Facturas@fenix.com.pe', '7071000  Anexo: 1014', NULL, 2, 1, 3, NULL, '2023-05-02 15:04:21', '2023-05-02 15:04:21'),
(14, 'IDENTIBIO S.A.C.', '20544804741', 'AV. LOS CONQUISTADORES NRO. 1041 INT. 201 URB. SANTA CRUZ LIMA - LIMA - SAN ISIDRO', 'roberto.olazaval@iafisgroup.com', '2210823', NULL, 2, 1, 3, NULL, '2023-05-02 15:08:54', '2023-05-02 15:08:54'),
(15, 'DL INTEGRAL SAC', '20537253411', 'JR. MONTE CAOBA NRO. 156 URB. PROLONGACION BENAVIDES LIMA - LIMA - SANTIAGO DE SURCO', 'lizeth.talledo@integraretail.pe', '941101573', NULL, 2, 1, 3, NULL, '2023-05-02 15:12:10', '2023-05-02 15:12:10'),
(16, 'A JAIME ROJAS REPRESENTACIONES GRLES S.A.', '20102032951', 'JR. GARCIA Y GARCIA NRO. 870 URB. FUNDO TEJADA LIMA - LIMA - BARRANCO', 'ppfura@ajaimerojas.com', '017056511', NULL, 2, 1, 3, NULL, '2023-05-02 15:14:23', '2023-05-02 15:14:23'),
(17, 'GLOBAL YAKU CONSULTORES S.A.C.', '20600716221', 'CAL.BOLIVAR 439 - 441A NRO. 439 URB. LEURO LIMA - LIMA - MIRAFLORES', 'alfredo.huamani@globalyaku.com', '942071997', NULL, 2, 1, 3, NULL, '2023-05-02 15:16:24', '2023-05-02 15:16:24'),
(18, 'CLAM TRANSPORTES S.A.C.', '20493138881', 'AV. ARGENTINA NRO. 3655 INT. 202 URB. PARQUE INDUSTRIAL PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', 'logistica@minerashuntur.com', '3736969 int 110', NULL, 2, 1, 3, NULL, '2023-05-02 15:20:11', '2023-05-02 15:20:11'),
(19, 'QUIMPAC S.A.', '20330791501', 'AV. NESTOR GAMBETTA NRO. 8583 PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', 'dcubas@quimpac.com.pe', '919460807', NULL, 2, 1, 3, NULL, '2023-05-02 15:27:29', '2023-05-02 15:27:29'),
(20, 'CHARLOTTE S.A.', '20101152724', 'AV. JORGE CHAVEZ NRO. 1287 URB. SAN PEDRITO LIMA - LIMA - SANTIAGO DE SURCO', 'jenny.cruz@charlotte.com.pe', '981431842', NULL, 2, 1, 3, NULL, '2023-05-02 15:30:28', '2023-05-02 15:30:28'),
(21, 'GRUPO SANTA ELENA S.A.', '20155261570', 'AV. MANUEL OLGUIN NRO. 325 INT. 703 URB. LOS GRANADOS LIMA - LIMA - SANTIAGO DE SURCO', 'clopez@santaelena.com.pe', '977847093', NULL, 2, 1, 3, NULL, '2023-05-02 15:35:20', '2023-05-02 15:35:20'),
(22, 'ENEL GENERACION PERU S.A.A.', '20330791412', 'PASEO DEL BOSQUE NRO. 500 URB. CHACARILLA DEL ESTANQUE LIMA - LIMA - SAN BORJA', 'ppachas@edelnor.com.pe', '978515461', NULL, 2, 1, 3, NULL, '2023-05-02 15:37:09', '2023-05-02 15:37:09'),
(23, 'SIMED PERU S.A.C.', '20553853355', 'AV. MIROQUESADA-EX JUAN DE ALIAGA NRO. 427 INT. 1801 URB. SAN FELIPE (INT 1801-1802-1803-1804-1805) LIMA - LIMA - MAGDALENA DEL MAR', 'kyupa@simedcorp.com', '933309216', NULL, 2, 1, 3, NULL, '2023-05-02 15:38:35', '2023-05-02 15:38:35'),
(24, 'LIBRERIAS CRISOL S.A.C.', '20501457869', 'AV. EL DERBY NRO. 254 INT. 2002 URB. EL DERBY DE MONTERRICO LIMA - LIMA - SANTIAGO DE SURCO', 'luis.chacaltana@crisol.com.pe', '989067762', NULL, 2, 1, 3, NULL, '2023-05-02 15:40:08', '2023-05-02 15:40:08'),
(25, 'LOTERIAS DEL PERU S.A.C.', '20517099181', 'JR. LEON DE LA FUENTE NRO. 252 LIMA - LIMA - MAGDALENA DEL MAR', 'vrojas@gamingperu.com', '989013906', NULL, 2, 1, 3, NULL, '2023-05-02 15:44:37', '2023-05-02 15:44:37'),
(26, 'FIBRAS INDUSTRIALES S A', '20100028850', 'AV. MATERIALES NRO. 2475 P.J. PRIMERO DE SETIEMBRE LIMA - LIMA - LIMA', 'njump@fisanet.com.pe', '981057821', NULL, 2, 1, 3, NULL, '2023-05-02 15:46:08', '2023-05-02 15:46:08'),
(27, 'CERAMICA LIMA S.A.', '20101026001', 'CAL.AMADOR MERINO REYNA NRO. 198 URB. JARDIN LIMA - LIMA - SAN ISIDRO', 'ereguera@celima.com.pe', '993597126', NULL, 2, 1, 3, NULL, '2023-05-02 15:47:58', '2023-05-02 15:47:58'),
(28, 'HUAYNA S.A.C.', '20523879490', 'AV. SANTA CRUZ NRO. 331 URB. CHACARILLA SANTA CRUZ EL ALAMO LIMA - LIMA - MIRAFLORES', 'acardenas@huayna.com.pe', '986232148', NULL, 2, 1, 3, NULL, '2023-05-02 15:50:15', '2023-05-02 15:50:15'),
(29, 'BIDDLE INC S.A.C.', '20296637697', 'CAL.RICARDO J. ANGULO RAMIREZ NRO. 713 URB. CORPAC LIMA - LIMA - SAN ISIDRO', 'compras@biddle.pe', '945078562', NULL, 2, 1, 3, NULL, '2023-05-02 15:54:41', '2023-05-02 15:54:41'),
(30, 'MASTERCOL S.A.', '20512217533', 'AV. LOS FRUTALES NRO. 211 URB. FUNDO MONTERRICO GRANDE LIMA - LIMA - ATE', 'ezamalloa@mastercol.pe', '969924532', NULL, 2, 1, 3, NULL, '2023-05-02 15:55:52', '2023-05-02 15:55:52'),
(31, 'MONTANA S.A.', '20100182263', 'AV. JAVIER PRADO ESTE NRO. 6210 INT. 401 URB. LA RIVIERA DE MONTERRICO II ETAPA LIMA - LIMA - LA MOLINA', 'jrodrigueza@corpmontana.com', '950062842', NULL, 2, 1, 3, NULL, '2023-05-02 15:58:08', '2023-05-02 15:58:08'),
(32, 'MEBOL SAC', '20293583626', 'AV. EL DERBY NRO. 254 INT. 1703 URB. EL DERBY (CRUZE AV EL DERBY CON MANUEL OLGUIN) LIMA - LIMA - SANTIAGO DE SURCO', 'recepcion2@industriasalimentarias.pe', '922421870', NULL, 2, 1, 3, NULL, '2023-05-02 16:00:54', '2023-05-02 16:00:54'),
(33, 'HILANDERIA DE ALGODON PERUANO S.A.', '20418108151', 'AV. AV. LAS LOMAS NRO. 801 Z.I. ZARATE (ESQUINA CON AV. LURIGANCHO 1277) LIMA - LIMA - SAN JUAN DE LURIGANCHO', 'almacen_qyc@hialpesa.com', '3192030 int 3116', NULL, 2, 1, 3, NULL, '2023-05-02 16:04:21', '2023-05-02 16:04:21'),
(34, 'IMAX INT\'L S.A.C.', '20518903960', 'CAL.SAN PATRICIO NRO. 550 URB. VILLA MARINA LIMA - LIMA - CHORRILLOS', 'martinmorales@ziyaz.com', '981118790', NULL, 2, 1, 3, NULL, '2023-05-02 16:06:38', '2023-05-02 16:06:38'),
(35, 'ZETA GAS ANDINO S.A.', '20262254268', 'AV. NESTOR GAMBETA MZA. MI LOTE. SN FND. EX FUNDO OQUENDO PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - VENTANILLA', 'comprasperu2@grupozeta.com.pe', '981883514', NULL, 2, 1, 3, NULL, '2023-05-02 16:09:19', '2023-05-02 16:09:19'),
(36, 'PRODUCTOS ROCHE Q.F.S.A.', '20100177341', 'CAL.DIONISIO DERTEANO NRO. 144 INT. REF. URB. SANTA ANA (OFICINA 1301A) LIMA - LIMA - SAN ISIDRO', 'florisa.lopez@roche.com', '016188888', NULL, 2, 1, 3, NULL, '2023-05-02 16:11:25', '2023-05-02 16:11:25'),
(37, 'SIEMENS ENERGY SOCIEDAD ANONIMA CERRADA', '20303180720', 'AV. DOMINGO ORUE NRO. 971 LIMA - LIMA - SURQUILLO', 'manolo.herrera@siemens.com', '997505318', NULL, 2, 1, 3, NULL, '2023-05-02 16:14:47', '2023-05-02 16:14:47'),
(38, 'INDUSTRIAS DEL ENVASE S.A.', '20100004322', 'AV. ELMER FAUCETT NRO. 4766 FND. BOCANEGRA (BASE AEREA O GRUPO 8) PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', 'dguillermo@envase.com.pe', '998186328', NULL, 2, 1, 3, NULL, '2023-05-02 16:16:16', '2023-05-02 16:16:16'),
(39, 'CORPAG SERVICES PERU S.R.L.', '20601267811', 'AV. SANTO TORIBIO NRO. 173 DPTO. 1633 URB. EL ROSARIO - VIA CENTRAL 125 TORRE REAL 8 PISO 16 LIMA - LIMA - SAN ISIDRO', 'Gianmarco@corpag.com', '944663849', NULL, 2, 1, 3, NULL, '2023-05-02 16:18:47', '2023-05-02 16:18:47'),
(40, 'HERSIL S.A. LABORATORIOS INDUSTRIALES FARMACEUTICOS', '20100060150', 'AV. LOS FRUTALES NRO. 220 URB. FDO MONTERRICO GRANDE O LIMA - LIMA - ATE', 'chuapalla@hersil.com.pe', '940983591', NULL, 2, 1, 3, NULL, '2023-05-02 16:20:35', '2023-05-02 16:20:35'),
(41, 'MANUFACTURA DE METALES Y ALUMINIO RECORD', '20100074371', 'AV. LOS FRUTALES NRO. 298 Z.I. FUNDO MONTERRICO OESTE-A LIMA - LIMA - ATE', 'EBorda@record.com.pe', '998091089', NULL, 2, 1, 3, NULL, '2023-05-02 16:22:00', '2023-05-02 16:22:00'),
(42, 'GEODIS PERU S.A', '20330286874', 'AV. ELMER FAUCETT NRO. 2823 INT. 310 (INTERIOR 310-311 LIMA CARGO CITY CALLAO) PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', 'logistica@camporsal.com.pe', '965218155', NULL, 2, 1, 3, NULL, '2023-05-02 16:28:32', '2023-05-02 16:28:32'),
(43, 'MAPFRE PERU COMPAÑIA DE SEGUROS Y REASEGUROS', '20418896915', 'AV. 28 DE JULIO NRO. 873 (--) LIMA - LIMA - MIRAFLORES', 'mtrigoso@mapfreperu.com', '979661540', NULL, 2, 1, 3, NULL, '2023-05-02 16:32:10', '2023-05-02 16:32:10'),
(44, 'MANUFACTURAS KUKULI S.A.C', '20507590323', 'CAL.GERONA NRO. 199 URB. HIGUERETA (ALT.CDRA 45 AV.AVIACION) LIMA - LIMA - SANTIAGO DE SURCO', 'jperales@incubadorasdelperu.com', '941382095', NULL, 2, 1, 3, NULL, '2023-05-02 16:34:23', '2023-05-02 16:34:23'),
(45, '4 LIFE RESEARCH PERU S.R.L.', '20513397039', 'AV. DEL EJERCITO NRO. 250 INT. 303 LIMA - LIMA - MIRAFLORES', 'patriciab@4life.com', '7306310', NULL, 2, 1, 3, NULL, '2023-05-02 16:35:40', '2023-05-02 16:35:40'),
(46, 'ENCODE SOLUTIONS SOCIEDAD ANONIMA CERRADA', '20505335903', 'AV. MELGAREJO NRO. 648 (ALT. BANCO DE CREDITO) LIMA - LIMA - LA MOLINA', 'edwin.murakami@encode-solutions.com', '993545076', NULL, 2, 1, 3, NULL, '2023-05-02 16:38:03', '2023-05-02 16:38:03'),
(47, 'CONSORCIO COSAPI - ICSK', '20603672985', 'JR. AMADOR MERINO REYNA NRO. 281 INT. 801 LIMA - LIMA - SAN ISIDRO', 'proveedores@icsk.com', '0000', NULL, 2, 1, 3, NULL, '2023-05-02 16:41:51', '2023-05-02 16:41:51'),
(48, 'ZICSA CONTRATISTAS GENERALES S.A.', '20100313899', 'JR. BOLOGNESI NRO. 125 INT. 203 MIRAFLORES (ALTURA CDRA.6 AV. JOSE PARDO) LIMA - LIMA - MIRAFLORES', 'chinostroza@zicsa.com', '999086572', NULL, 2, 1, 3, NULL, '2023-05-02 16:44:07', '2023-05-02 16:44:07'),
(49, 'AGROAURORA SOCIEDAD ANONIMA CERRADA - AGROAURORA S.A.C.', '20600180631', 'AV. PARQUE FABRICA NRO. S/N (OFICINAS DE LA EMPRESA CASA GRANDE) LA LIBERTAD - ASCOPE - CASA GRANDE', 'luis.coronado@azucarperu.com.pe', '949569489', NULL, 2, 1, 3, NULL, '2023-05-02 16:46:00', '2023-05-02 16:46:00'),
(51, 'VULCO PERU S.A.', '20106740004', 'AV. SEPARADORA INDUSTRIAL NRO. 2201 URB. VULCANO LIMA - LIMA - ATE', 'vanessa.larios@mail.weir', '932235818', NULL, 2, 1, 3, NULL, '2023-05-02 16:49:19', '2023-05-02 16:49:19'),
(52, 'FLSMIDTH S.A.C.', '20505675836', 'AV. JUAN DE ARONA NRO. 755 INT. 916 (OFICINA 916 - 9NO PISO) LIMA - LIMA - SAN ISIDRO', 'ITSupport01@flsmidth.com', '969335845', NULL, 2, 1, 3, NULL, '2023-05-02 16:54:18', '2023-05-02 16:54:18'),
(53, 'E & P TECNOLOGIA DEL PERU S.A.C.', '20556875287', 'CAL.LUIS FELIPE VILLARAN NRO. 132 URB. JARDIN LIMA - LIMA - SAN ISIDRO', 'ingenieria2@epdelperu.com', '949924380', NULL, 2, 1, 3, NULL, '2023-05-02 16:57:38', '2023-05-02 16:57:38'),
(54, 'PERU FORUS S.A.', '20514811271', 'CAL.AMADOR MERINO REYNA NRO. 267 INT. 1101 (EDIFICIO PARQUE PLAZA - PISO 11) LIMA - LIMA - SAN ISIDRO', 'avidalon@forusperu.com', '994673879', NULL, 2, 1, 3, NULL, '2023-05-02 16:59:30', '2023-05-02 16:59:30'),
(55, 'BOUBY S.A.C', '20471254305', 'AV. LA MAR NRO. 267 COO. DE VIV. 27 DE ABRIL (A UNA CDRA DEL OVALO STA ANITA) LIMA - LIMA - ATE', 'gfernandez@bouby.com.pe', '949702747', NULL, 2, 1, 3, NULL, '2023-05-02 17:01:42', '2023-05-02 17:01:42'),
(56, 'EL CLAN EAFC S.A.', '20601752426', 'AV. PASEO DE LA REPUBLICA NRO. 1577 URB. BALCONCILLO LIMA - LIMA - LA VICTORIA', 'hsalazar@elclan.pe', '996836310', NULL, 2, 1, 3, NULL, '2023-05-02 17:19:35', '2023-05-02 17:19:35'),
(57, 'DOKA PERU S.A.C.', '20547373350', 'NRO. S/N FND. HUARANGAL (CARRETERA EXPLOSIVOS-AV MARTIR OLAYA) LIMA - LIMA - LURIN', 'karla.ortiz@doka.com', '7480400 int 400', NULL, 2, 1, 3, NULL, '2023-05-02 17:21:24', '2023-05-02 17:21:24'),
(58, 'PANELES NAPSA S.R.L.', '20378726876', 'AV. PASEO DE LA REPUBLICA NRO. 5895 INT. 1101 (PISO 11) LIMA - LIMA - MIRAFLORES', 'rosa.gomez@clearchannel.com.pe', '998174430', NULL, 2, 1, 3, NULL, '2023-05-02 17:22:59', '2023-05-02 17:22:59'),
(59, 'TRIZCON S.A.C.', '20600503503', 'CAL.RICARDO ANGULO NRO. 724 INT. 103 URB. CORPAC LIMA - LIMA - SAN ISIDRO', 'marco.s@trizcon.com', '951853004', NULL, 2, 1, 3, NULL, '2023-05-02 17:26:39', '2023-05-02 17:26:39'),
(60, 'AUREN SA', '20339982369', 'CAL.SANTA TERESA NRO. 171 URB. LOS SAUCES LIMA - LIMA - ATE', 'jorge.castro@auren.com.pe', '934050540', NULL, 2, 1, 3, NULL, '2023-05-03 14:07:50', '2023-05-03 14:07:50'),
(61, 'WESTFALIA KINDERDORF ASOCIACION PERUANA', '20138079148', 'CAL.A NRO. MZ D INT. LT14 GRUPO VILLA LIBERTAD (ALT DE LA EMBAJADA DE E.E.U.U.) LIMA - LIMA - SANTIAGO DE SURCO', 'sergio.seclen@westfaliafruit.com', '960417450', NULL, 2, 1, 3, NULL, '2023-05-03 14:14:21', '2023-05-03 14:14:21'),
(62, 'ROBOCON SERVICIOS S.A.C.', NULL, 'CAL.OLLANTAYTAMBO MZA. M LOTE. 12 (ESPALDA DEL GRIFO PRIMAX DE HUAYLAS) LIMA - LIMA - CHORRILLOS', 'jhojan.quispe@robocon.pe', '949509050', NULL, 2, 1, 3, NULL, '2023-05-03 14:16:45', '2023-05-03 14:16:45'),
(63, 'AGENCIA DE LOS ESTADOS UNIDOS PARA EL DESARROLLO INTERNACION', '20503799902', 'AV. LA ENCALADA NRO. S/N (CUADRA 17 EMBAJADA DE ESTADOS UNIDOS) LIMA - LIMA - SANTIAGO DE SURCO', 'jmorales@proyectofid.org', '953313802', NULL, 2, 1, 3, NULL, '2023-05-03 14:20:50', '2023-05-03 14:20:50'),
(64, 'TOTALENERGIES MARKETING PERU S.A.', '20546880169', 'AV. VICTOR ANDRES BELAUNDE NRO. 147 INT. 602 URB. EL ROSARIO (TORRE REAL UNO) LIMA - LIMA - SAN ISIDRO', 'antonio.moreno@totalenergy.com', '958828652', NULL, 2, 1, 3, NULL, '2023-05-03 14:23:46', '2023-05-03 14:23:46'),
(65, 'CENTRO INTERNACIONAL DE LA PAPA', '20142582725', 'AV. LA MOLINA NRO. 1895 ESTACION EXPERIMENTAL (FRENTE A LA UNALM) LIMA - LIMA - LA MOLINA', 'j.caja@cgiar.org', '988101315', NULL, 2, 1, 3, NULL, '2023-05-03 14:25:37', '2023-05-03 14:25:37'),
(66, 'DP WORLD CALLAO S.R.L.', '20513462388', 'AV. MANCO CAPAC NRO. 113 PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', 'gina.palacios@dpworldcallao.com.pe', '2066426 Anexo 6425', NULL, 2, 1, 3, NULL, '2023-05-03 14:31:32', '2023-05-03 14:31:32'),
(67, 'PETREX SA', '20103744211', 'AV. REPUBLICA DE PANAMA NRO. 3050 (FRENTE AL EDIFICIO DEL BANCO CONTINENTAL) LIMA - LIMA - SAN ISIDRO', 'pilar.ecos@petrex.com.pe', '221 5050 Ext. 2293', NULL, 2, 1, 3, NULL, '2023-05-03 14:35:02', '2023-05-03 14:35:02'),
(68, 'DP WORLD LOGISTICS S.R.L.', '20100010217', 'AV. ARGENTINA NRO. 2085 URB. PLAYA RIMAC PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', 'sanny.delgado@dpworld.com', '6142800  Ext. 3260', NULL, 2, 1, 3, NULL, '2023-05-03 14:39:09', '2023-05-03 14:39:09'),
(69, 'BASF PERUANA S A', '20100006376', 'AV. OSCAR R BENAVIDES NRO. 5915 Z.I. PQUE INTERNACION PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', 'marco.bustinza@basf.com', '993573550', NULL, 2, 1, 3, NULL, '2023-05-03 14:40:29', '2023-05-03 14:40:29'),
(70, 'INCHCAPE MOTORS PERU SA', '20380130336', 'AV. EL POLO NRO. 1117 URB. LA ARBOLEDA (CRUCE AV.EL POLO CON AV. EL CORTIJO) LIMA - LIMA - SANTIAGO DE SURCO', 'sayuri.hayashi@inchcape.pe', '986695838', NULL, 2, 1, 3, NULL, '2023-05-03 14:43:04', '2023-05-03 14:43:04'),
(71, 'TECHINT S.A.C.', '20433763221', 'MZA. A LOTE. 1Y2 RES. LOTIZACIÓN SAN JOSÉ DE PEDREGAL ICA - CHINCHA - ALTO LARAN', 'ereyes@techint.com.pe', '2135555 - int 3558', NULL, 2, 1, 3, NULL, '2023-05-03 14:46:28', '2023-05-03 14:46:28'),
(72, 'BOEHRINGER INGELHEIM PERU S.A.C', '20523163320', 'AV. CANAVAL Y MOREYRA NRO. 480 URB. LIMATAMBO (PISO 20) LIMA - LIMA - SAN ISIDRO', 'franco.kemper@boehringer-ingelheim.com', '412-5033 Ext. +51', NULL, 2, 1, 3, NULL, '2023-05-03 14:48:03', '2023-05-03 14:48:03'),
(73, 'REPRESENTACIONES MARTIN S.A.C', '20306637305', 'PQ. INDUSTRIAL NRO. K-2 INT. 11 PARCELA II (ENTRE AV.PACHACUTEC Y J.VELASCO ALVARADO) LIMA - LIMA - VILLA EL SALVADOR', 'asistente.suministros@martin.com.pe', '2171300 ANEXO: 9204', NULL, 2, 1, 3, NULL, '2023-05-03 14:51:45', '2023-05-03 14:51:45'),
(74, 'EMUSA PERU S.A.C.', '20536733419', 'JR. PACTO ANDINO NRO. 124 URB. LA VILLA LIMA - LIMA - CHORRILLOS', 'whuamaliano@emusa.com.pe', '016176700', NULL, 2, 1, 3, NULL, '2023-05-03 14:53:12', '2023-05-03 14:53:12'),
(75, 'CORP.DE VIDRIOS Y ALUMINIOS CORRALES SAC', '20433661495', 'PROLONG.LUNA PIZARRO NRO. 1581 LIMA - LIMA - LA VICTORIA', 'compras1@corporacioncorrales.com.pe', '6195600', NULL, 2, 1, 3, NULL, '2023-05-03 15:00:22', '2023-05-03 15:00:22'),
(76, 'UNIMAR S.A.', '20100412447', 'AV. NESTOR GAMBETA NRO. 5349 PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', 'mjaramillo@unimar.com.pe', '6136500 anexo 253', NULL, 2, 1, 3, NULL, '2023-05-03 15:03:22', '2023-05-03 15:03:22'),
(77, 'LIMA GOLF CLUB', '20143547788', 'AV. CAMINO REAL NRO. 770 LIMA - LIMA - SAN ISIDRO', 'jcarrion@limagolfclub.org.pe', '2777090 Anexo 251', NULL, 2, 1, 3, NULL, '2023-05-03 15:04:40', '2023-05-03 15:04:40'),
(78, 'ECOLAB PERU HOLDINGS S.R.L.', '20510274009', 'CAL.SANTA ISABEL NRO. 326 URB. ARMENDARIZ LIMA - LIMA - MIRAFLORES', 'Carlos.Bacigalupo@ecolab.com', '959041705', NULL, 2, 1, 3, NULL, '2023-05-03 15:06:18', '2023-05-03 15:06:18'),
(79, 'GLOBOKAS PERU S.A.', '20515849531', 'AV. EL DERBY NRO. 250 URB. EL DERBY DE MONTERRICO (PISO 6) LIMA - LIMA - SANTIAGO DE SURCO', 'compras@globokas.com', '994376273', NULL, 2, 1, 3, NULL, '2023-05-03 15:07:40', '2023-05-03 15:07:40'),
(80, 'CHEMIFABRIK PERU SOCIEDAD ANONIMA CERRADA', '20252814036', 'CAL.GILBERTO ESPINOZA NRO. 120 (CRUCE AV. CENTRAL / AV. EVITAMIENTO) LIMA - LIMA - SANTA ANITA', 'warren.valenzuela@chemifabrik.com.pe', '946073108', NULL, 2, 1, 3, NULL, '2023-05-03 15:08:54', '2023-05-03 15:08:54'),
(81, 'MACROCONSULT S.A.', '20101025617', 'AV. SANTA CRUZ NRO. 830 INT. 202 URB. CHACARILLA SANTA CRUZ EL ROSARIO LIMA - LIMA - MIRAFLORES', 'soporteti@macroconsult.pe', '203 9800 (233)', NULL, 2, 1, 3, NULL, '2023-05-03 15:10:23', '2023-05-03 15:10:23'),
(82, 'BOMBONERIA DI PERUGIA S.A.C.', '20126426870', 'AV. LA PAZ NRO. 2350 URB. MIRAMAR LIMA - LIMA - SAN MIGUEL', 'soporteti@diperugia.com.pe', '947059233', NULL, 2, 1, 3, NULL, '2023-05-03 15:11:44', '2023-05-03 15:11:44'),
(83, 'MABE PERU S.A.', '20293670600', 'CAL.LOS ANTARES NRO. 320 DPTO. 701 URB. LA ALBORADA (CENTRO EMPR. EL NUEVO TRIGAL TORRE A) LIMA - LIMA - SANTIAGO DE SURCO', 'caroll.burgos@mabe.com.pe', NULL, NULL, 2, 1, 3, NULL, '2023-05-03 15:14:04', '2023-05-03 15:14:04'),
(84, 'BLACK SHEEP PERU S.A.C.', '20519478511', 'AV. MARISCAL JOSE DE LA MAR NRO. 1263 URB. SANTA CRUZ (PISO 2, OFICINA 203) LIMA - LIMA - MIRAFLORES', 'soporteti@blacksheep.com.pe', '4401813 - ANEX 122', NULL, 2, 1, 3, NULL, '2023-05-03 15:16:20', '2023-05-03 15:16:20'),
(85, 'CERTISAT S.A.C.', '20605758623', 'AV. CANAVAL Y MOREYRA NRO. 452 (PISO 3) LIMA - LIMA - SAN ISIDRO', 'ctipiciano@certicom.com.pe', '6124900 - 134', NULL, 2, 1, 3, NULL, '2023-05-03 15:18:09', '2023-05-03 15:18:09'),
(86, 'ARDILES S.A.C.', '20136836545', 'AV. SANTA MARIA NRO. 230 URB. LA AURORA (ALT.CLINICA SAN JUAN DE DIOS) LIMA - LIMA - ATE', 'jhon.mucha@ardilesimport.com', '3190660 anexo 405', NULL, 2, 1, 3, NULL, '2023-05-03 15:21:34', '2023-05-03 15:21:34'),
(87, 'CENTRO DE INFORMACION Y EDUCACION PARA LA PREVENCION DEL ABUSO DE DROGAS - CEDRO', '20159927190', 'CAL.ENRIQUE PALACIOS NRO. 335 INT. 501 LIMA - LIMA - MIRAFLORES', 'MMunante@cedro.org.pe', '988475253', NULL, 2, 1, 3, NULL, '2023-05-03 15:25:38', '2023-05-03 15:25:38'),
(88, 'OVOSUR S.A.', '20344506842', 'AV. ALAMEDA LOS HORIZONTES MZA. N-1 LOTE. 7 URB. LOS HUERTOS DE VILLA (ESQUINA ALAMEDA DONA JULIA Y DON EMILIO) LIMA - LIMA - CHORRILLOS', 'eduardo.aquino@grupoalimenta.com', '2543371', NULL, 2, 1, 3, NULL, '2023-05-03 15:27:06', '2023-05-03 15:27:06'),
(89, 'CESEL S.A.', '20101064191', 'AV. J GALVEZ BARRENECHEA NRO. 646 URB. CORPAC (OVALO QUIÑONES, NUMERACIÓN 634-646) LIMA - LIMA - SAN ISIDRO', 'jdiazr@cesel.com.pe', '7055000 Anexo. 5184', NULL, 2, 1, 3, NULL, '2023-05-03 15:29:22', '2023-05-03 15:29:22'),
(90, 'CERTICOM S.A.C.', '20293093297', 'AV. CANAVAL Y MOREYRA NRO. 452 INT. PS 5 URB. CORPAC LIMA - LIMA - SAN ISIDRO', 'ctipiciano@certicom.com.pe', '6124900 - 134', NULL, 2, 1, 3, NULL, '2023-05-03 15:30:52', '2023-05-03 15:30:52'),
(91, 'TEMA LITOCLEAN S.A.C.', '20521268191', 'AV. JOSE GALVEZ BARRENECHEA NRO. 566 URB. CORPAC (OF. 501) LIMA - LIMA - SAN ISIDRO', 'jsantacruz@tema.com.pe', '2231122 Anexo 225', NULL, 2, 1, 3, NULL, '2023-05-03 15:34:19', '2023-05-03 15:34:19'),
(92, 'COTTON EXPRESS PERU S.A.C.-COEXPE S.A.C.', '20513879700', 'JR. PUNKARI NRO. 1649 URB. MANGOMARCA BAJA LIMA - LIMA - SAN JUAN DE LURIGANCHO', 'sistemas@oslocompany.com.pe', '3919160 int 117', NULL, 2, 1, 3, NULL, '2023-05-03 15:37:43', '2023-05-03 15:37:43'),
(93, 'NUEVO MUNDO LIMA HOTEL S.A.C.', '20538129616', 'AV. FELIPE PARDO Y ALIAGA NRO. 330 URB. CHACARILLA SANTA CRUZ LIMA - LIMA - SAN ISIDRO', 'compras@nmlimahotel.com', '6121000', NULL, 2, 1, 3, NULL, '2023-05-03 15:46:03', '2023-05-03 15:46:03'),
(94, 'PUBLICIS ASOCIADOS S.A.C', '20100335604', 'CAL.LOS EUCALIPTOS NRO. 245 LIMA - LIMA - SAN ISIDRO', NULL, '2155500', NULL, 2, 1, 3, NULL, '2023-05-03 15:48:13', '2023-05-03 15:48:13'),
(95, 'SHAHUINDO S.A.C.', '20505792042', 'AV. LA FLORESTA NRO. 497 INT. 103 URB. CHACARILLA DEL ESTANQUE (EDIFICIO PARQUE LAS LOMAS 1 PISO) LIMA - LIMA - SAN BORJA', 'juan.cruz@shahuindo.pe', '956281932', NULL, 2, 1, 3, NULL, '2023-05-03 15:51:32', '2023-05-03 15:51:32'),
(96, 'YARA PERU S.R.L.', '20100193117', 'JR. MONTERROSA NRO. 271 DPTO. 902 (CHACARILLA DEL ESTANQUE) LIMA - LIMA - SANTIAGO DE SURCO', 'raul.alpiste@yara.com', '989022414', NULL, 2, 1, 3, NULL, '2023-05-03 16:02:37', '2023-05-03 16:02:37'),
(97, 'VIPLASTIC PERU S.A.', '20100166730', 'JR. ISIDRO BONIFAZ NRO. 385 Z.I. PANAMERICANA NORTE LIMA - LIMA - INDEPENDENCIA', 'compras_02@viplastic', '6134300  ANEX 120', NULL, 2, 1, 3, NULL, '2023-05-03 16:05:09', '2023-05-03 16:05:09'),
(98, 'UNIMAQ S.A.', '20100027021', 'CAL.SANTA INES NRO. 270 Z.I. SANTA ROSA (ALT.CUADRA 19 AV. EVITAMIENTO) LIMA - LIMA - ATE', 'jose.miranda@unimaq.com.pe', '973850194', NULL, 2, 1, 3, NULL, '2023-05-03 16:06:19', '2023-05-03 16:06:19'),
(99, 'TIGRE PERU - TUBOS Y CONEXIONES S.A.', '20100145902', 'CA.2 MZA. A LOTE. 01 LOTIZ.INDUST.EL LUCUMO (PTE.ARICA KM41 IZQ.ANT.PANAM.SUR) LIMA - LIMA - LURIN', 'alexei.ludena@tigre.com', '4106730', NULL, 2, 1, 3, NULL, '2023-05-03 16:15:52', '2023-05-03 16:15:52'),
(100, 'THINK NETWORKS PERU S.A.C.', '20524531861', 'CAL.DOÑA VIRGINIA NRO. 170 URB. LOS ROSALES LIMA - LIMA - SANTIAGO DE SURCO', 'marcela.papuico@thinknetworks.pe', '6190800 int 804', NULL, 2, 1, 3, NULL, '2023-05-03 16:18:04', '2023-05-03 16:18:04'),
(101, 'THE SAFE STORAGE COMPANY S.A.', '20492447626', 'AV. CAMINO REAL NRO. 140 URB. EL ROSARIO LIMA - LIMA - SAN ISIDRO', 'contacto@thesafestorage.pe', '945461112', NULL, 2, 1, 3, NULL, '2023-05-03 16:23:49', '2023-05-03 16:23:49'),
(102, 'SIKA PERU S.A.C.', '20254305066', 'MZA. B LOTE. 6 HABILITACION INDUSTRIAL EL LUCUMO (PARCELA 1) LIMA - LIMA - LURIN', 'mena.gerardo@pe.sika.com', '6186060  int 260', NULL, 2, 1, 3, NULL, '2023-05-03 16:29:52', '2023-05-03 16:29:52'),
(103, 'PREMIUM MEDICAL E.I.R.L.', '20210456831', 'CAL.RICARDO ANGULO RAMIREZ NRO. 743A URB. CORPAC LIMA - LIMA - SAN ISIDRO', 'nicolas.ramirez@premiummedical.pe', '2268175', NULL, 2, 1, 3, NULL, '2023-05-03 16:32:15', '2023-05-03 16:32:15'),
(104, 'PHILIPS PERUANA S.A.', '20100102090', 'AV. PASEO DE LA REPUBLICA NRO. 3147 DPTO. 6TO INT. 601 LIMA - LIMA - SAN ISIDRO', 'giuliana.ojeda@philips.com', '6106200', NULL, 2, 1, 3, NULL, '2023-05-03 16:35:16', '2023-05-03 16:35:16'),
(105, 'PEARSON EDUCACION DE PERU S.A.', '20502875648', 'CAL.LOS HALCONES NRO. 275 URB. LIMATAMBO LIMA - LIMA - SURQUILLO', NULL, '4372010', NULL, 2, 1, 3, NULL, '2023-05-03 16:36:44', '2023-05-03 16:36:44'),
(106, 'MINERA LAYTARUMA S.A.', '20125959483', 'JR. TIZIANO NRO. 301 URB. SAN BORJA (A 3 CDRAS DEL CINE AVIACION) LIMA - LIMA - SAN BORJA', 'recepcionlima@laytaruma.com.pe', '2254111', NULL, 2, 1, 3, NULL, '2023-05-03 16:38:10', '2023-05-03 16:38:10'),
(107, 'MB TEXTILES SOCIEDAD ANONIMA CERRADA - MB TEXTILES S.A.C.', '20296897338', 'AV. EL DERBY NRO. 121 URB. EL DERBY DE MONTERRICO LIMA - LIMA - SANTIAGO DE SURCO', 'atenorio@michellebelau.com.pe', '7022777 INT 130', NULL, 2, 1, 3, NULL, '2023-05-03 16:39:57', '2023-05-03 16:39:57'),
(108, 'MARSH REHDER S.A. CORREDORES DE SEGUROS', '20100126193', 'CAL.LAS ORQUIDEAS NRO. 675 URB. JARDIN (PISO 12) LIMA - LIMA - SAN ISIDRO', 'carlos.delossantos@mmc.com', '6041000 // 1610', NULL, 2, 1, 3, NULL, '2023-05-03 16:41:19', '2023-05-03 16:41:19'),
(109, 'MACHU PICCHU FOODS S.A.C.', '20500985322', 'AV. CÁDIZ NRO. 206 INT. 208 URB. COUNTRY CLUB LIMA - LIMA - SAN ISIDRO', 'renzo.ugaz@mpf.com.pe', '940144837', NULL, 2, 1, 3, NULL, '2023-05-03 16:42:31', '2023-05-03 16:42:31'),
(110, 'LLAMA GAS S A', '20100366747', 'AV. EL POLO NRO. 397 (PISO 3 Y 4 ESQ. JR.EMANCIPACION 103 -107) LIMA - LIMA - SANTIAGO DE SURCO', 'logistica3@grupollamagas.pe', '954022293', NULL, 2, 1, 3, NULL, '2023-05-03 16:44:20', '2023-05-03 16:44:20'),
(111, 'LABORATORIO HOFARM S.A.C.', '20340530064', 'AV. LOS FRUTALES NRO. 245 FND. FUNDO MONTERRICO GRANDE LIMA - LIMA - ATE', 'alberto.carrasco@hofarm.com', '957625647', NULL, 2, 1, 3, NULL, '2023-05-03 16:46:35', '2023-05-03 16:46:35'),
(112, 'GRUPO CORILL SOCIEDAD TITULIZADORA S.A.', '20379806768', 'CAL.MONTEROSA NRO. 256 URB. CHACARILLA DEL ESTANQUE (PISO 12) LIMA - LIMA - SANTIAGO DE SURCO', 'soporte@grupocoril.com', '993585967', NULL, 2, 1, 3, NULL, '2023-05-03 16:48:10', '2023-05-03 16:48:10'),
(113, 'G.W. YICHANG & CIA S.A.', '20100030838', 'JR. CARLOS NEUHAUS RIZO PATRON NRO. 125 URB. CORPAC (ALT CDRA 10 AV GALVEZ BARRENECHEA) LIMA - LIMA - SAN ISIDRO', 'jorge_gutierrez@yichang.com.pe', '6112868', NULL, 2, 1, 3, NULL, '2023-05-03 16:49:53', '2023-05-03 16:49:53'),
(114, 'EXXONMOBIL DEL PERU S.R.L.', '20259880603', 'AV. JORGE BASADRE GROHMANN NRO. 347 INT. 1005 (EDIFICIO PATIO CENTRIC) LIMA - LIMA - SAN ISIDRO', NULL, '2212520', NULL, 2, 1, 3, NULL, '2023-05-03 16:52:41', '2023-05-03 16:52:41'),
(115, 'DICOMSA S.A.', '20108475081', 'CAL.ENRIQUE DE HORNE NRO. 180 URB. LOS FICUS (EVITAMIENTO ALTURA PUENTE AZUL) LIMA - LIMA - SANTA ANITA', 'logistica@dicomsaperu.com', '994135910', NULL, 2, 1, 3, NULL, '2023-05-03 16:54:56', '2023-05-03 16:54:56'),
(116, 'CORPORACION SUDAMERICANA DE ACEROS ESPECIALES S.A.C. - CORPSAE S.A.C.', '20603426780', 'AV. MARISCAL OSCAR R. BENAVIDES NRO. 1244 URB. LIMA INDUSTRIAL LIMA - LIMA - LIMA', 'kalvarez@corpsae.com', '6513854', NULL, 2, 1, 3, NULL, '2023-05-03 16:58:42', '2023-05-03 16:58:42'),
(117, 'CORPORACION DE INDUSTRIAS PLASTICAS S A', '20100654025', 'AV. LOS FRUTALES NRO. 419 URB. EL ARTESANO LIMA - LIMA - ATE', NULL, '313-4200 // 4317', NULL, 2, 1, 3, NULL, '2023-05-03 17:00:06', '2023-05-03 17:00:06'),
(118, 'COMERCIAL DEL ACERO S.A', '20100020361', 'AV. ARGENTINA NRO. 2051 LIMA - LIMA - LIMA', 'gmariluz@comasa.com.pe', '989251260', NULL, 2, 1, 3, NULL, '2023-05-03 17:02:39', '2023-05-03 17:02:39'),
(119, 'CICSA PERU S.A.C.', '20512780114', 'CAL.AMADOR MERINO REYNA NRO. 267 (OFIC. 501) LIMA - LIMA - SAN ISIDRO', 'c.jimenezh@condumex.com.mx', '6166500 // 2125', NULL, 2, 1, 3, NULL, '2023-05-03 17:05:32', '2023-05-03 17:05:32'),
(120, 'BERLEGAL S.A.C.', '20535838730', 'AV. CAMINO REAL NRO. 390 INT. 801 TORRE CENTRAL LIMA - LIMA - SAN ISIDRO', 'roxanalinares@berlegal.com', '2225252', NULL, 2, 1, 3, NULL, '2023-05-03 17:07:05', '2023-05-03 17:07:05'),
(121, 'AUTOMATION SERVICE SAC', '20505167415', 'CAL.COPERNICO NRO. 217 URB. PERSHING (ALT CDRA 14 AV MARINA) LIMA - LIMA - SAN MIGUEL', 'rony.carpio@assac.com.pe', '989204078', NULL, 2, 1, 3, NULL, '2023-05-03 17:08:41', '2023-05-03 17:08:41'),
(122, 'AGRICOLA CERRO PRIETO S.A.', '20461642706', 'CAL.DEAN VALDIVIA NRO. 111 INT. 601 LIMA - LIMA - SAN ISIDRO', 'eespinoza@agricolacerroprieto.com', '6193900 // 3921', NULL, 2, 1, 3, NULL, '2023-05-03 17:09:53', '2023-05-03 17:09:53'),
(123, 'ADMINISTRADORA JOCKEY PLAZA SHOPPING CENTER S.A.', '20306841506', 'AV. JAVIER PRADO ESTE NRO. 4200 URB. FUNDO MONTERRICO CHICO LIMA - LIMA - SANTIAGO DE SURCO', 'durcia@jockeysalud.com.pe', '949269275', NULL, 2, 1, 3, NULL, '2023-05-03 17:11:42', '2023-05-03 17:11:42'),
(124, 'BOYLES BROS DIAMANTINA S A', '20100060311', 'AV. SANTA ANA NRO. 180 URB. SANTA ANGELICA LIMA - LIMA - ATE', 'soliva@boyles.com.pe', '326-0494 anexo 2139', NULL, 2, 1, 3, NULL, '2023-05-03 17:15:54', '2023-05-03 17:15:54'),
(125, 'CEMENTOS PACASMAYO S.A.A.', '20419387658', 'CAL.LA COLONIA NRO. 150 URB. EL VIVERO LIMA - LIMA - SANTIAGO DE SURCO', 'ppalomino@cpsaa.com.pe', '3176000 // 988346604', NULL, 2, 1, 3, NULL, '2023-05-03 17:17:20', '2023-05-03 17:17:20'),
(126, 'CIA. MINERA PODEROSA S.A.', '20137025354', 'AV. LA FLORESTA NRO. 497 INT. 501 URB. CHACARILLA DEL ESTANQUE LIMA - LIMA - SAN BORJA', 'jmedinau@poderosa.com.pe', '6172727 // 4161', NULL, 2, 1, 3, NULL, '2023-05-03 17:20:55', '2023-05-03 17:20:55'),
(127, 'CLINICA SAN PABLO S.A.C.', '20107463705', 'CAL.LA CONQUISTA NRO. 145 URB. EL DERBY (CON AV EL POLO NRO 780) LIMA - LIMA - SANTIAGO DE SURCO', 'compraslogistica3@sanpablo.com.pe', '610-3333 opcion 2 y luego 5', NULL, 2, 1, 3, NULL, '2023-05-03 17:22:55', '2023-05-03 17:22:55'),
(128, 'CORI PUNO S.A.C.', '20406339361', 'AV. JAVIER PRADO ESTE NRO. 3580 INT. 7 URB. JACARANDA (ESQUINA CON JIRON CRANE 102 PISO 7) LIMA - LIMA - SAN BORJA', 'jmerca@coripuno.com.pe', '6181000  // 1055', NULL, 2, 1, 3, NULL, '2023-05-03 17:28:47', '2023-05-03 17:28:47'),
(129, 'GLENCORE PERU S.A.C.', '20524489300', 'PJ. LOS DELFINES NRO. 159 URB. LAS GARDENIAS (PISO 2 ALTURA CDRA. 51 AV. BENAVIDES) LIMA - LIMA - SANTIAGO DE SURCO', NULL, '211-2900 / anexo 7009', NULL, 2, 1, 3, NULL, '2023-05-03 17:39:02', '2023-05-03 17:39:02'),
(130, 'GRUNENTHAL PERUANA S A', '20100091543', 'CAL.DE LAS LETRAS NRO. 261 RES. LAS TORRES DE SAN BORJA LIMA - LIMA - SAN BORJA', 'rita.cordova@grunenthal.com', '998123928', NULL, 2, 1, 3, NULL, '2023-05-03 19:18:04', '2023-05-03 19:18:04'),
(131, 'HILANDERIA DE ALGODON PERUANO S.A.', '20418108151', 'AV. AV. LAS LOMAS NRO. 801 Z.I. ZARATE (ESQUINA CON AV. LURIGANCHO 1277) LIMA - LIMA - SAN JUAN DE LURIGANCHO', 'jeca@hialpesa.com', '946596351', NULL, 2, 1, 3, NULL, '2023-05-03 19:23:36', '2023-05-03 19:23:36'),
(132, 'IMPLEMENTOS PERU S.A.C.', '20510673710', 'AV. REPUBLICA DE ARGENTINA NRO. 4090 URB. TARAPACA PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', 'christian.torres@implementos.com.pe', '955263183', NULL, 2, 1, 3, NULL, '2023-05-03 19:28:32', '2023-05-03 19:28:32'),
(133, 'INCOT S.A.C. CONTRATISTAS GENERALES', '20101029442', 'AV. LOS FRESNOS MZA. M LOTE. 06 URB. LOTIZACION RUSTICA HUERTAS DE VILLENA (A ESPALDA DE LA ESTACION DE SERV LURIN) LIMA - LIMA - LURIN', 'hgarcia@incot.com.pe', '349-3838 /40', NULL, 2, 1, 3, NULL, '2023-05-03 19:43:54', '2023-05-03 19:43:54'),
(134, 'INDUSTRIAS NETTALCO S.A.', '20100064571', 'CAL.CINCO NRO. 115 Z.I. VULCANO LIMA - LIMA - ATE', 'mhumareda@nettalco.com.pe', '3480267 // 239', NULL, 2, 1, 3, NULL, '2023-05-03 19:50:36', '2023-05-03 19:50:36'),
(135, 'INKAS BERRIES S.A.C.', '20520866630', 'JR. TOMAS RAMSEY NRO. 930 INT. 1111 (ENTRE LA CUADRA 5 Y 6 AV JUAN DE ALIAGA) LIMA - LIMA - MAGDALENA DEL MAR', NULL, '4421355', NULL, 2, 1, 3, NULL, '2023-05-03 20:01:31', '2023-05-03 20:01:31'),
(136, 'INVERSIONES MARTINEZ & CHIHUANTITO S.A.C.', '20424580237', 'AV. CHILLON LOTE. 88 INT. 1 LOT. CHACRACERRO (COLEGIO ESPECIAL NOGUSHI PROPIO) LIMA - LIMA - COMAS', 'rbartra@cdamartinez.pe', '933039615', NULL, 2, 1, 3, NULL, '2023-05-03 20:04:07', '2023-05-03 20:04:07'),
(137, 'J.C.B. ESTRUCTURAS EIRL', '20516259516', 'AV. CHORRILLOS NRO. 388 URB. COSTA SUR LIMA - LIMA - CHORRILLOS', 'nmancilla@jcbestructuras.com', '2515414', NULL, 2, 1, 3, NULL, '2023-05-03 20:05:46', '2023-05-03 20:05:46'),
(138, 'J.C.B. ESTRUCTURAS EIRL', '20516259516', 'AV. CHORRILLOS NRO. 388 URB. COSTA SUR LIMA - LIMA - CHORRILLOS', 'nmancilla@jcbestructuras.com', '2515414', NULL, 2, 1, 3, NULL, '2023-05-03 20:07:05', '2023-05-03 20:07:05'),
(139, 'LABORATORIOS AC FARMA S.A.', '20347268683', 'CAL.LOS HORNOS NRO. 110 URB. INDUSTRIAL VULCANO (CDRA 4 AV SANTA FELICIA) LIMA - LIMA - ATE', 'sistemas@acfarma.com', '6184900 // 210', NULL, 2, 1, 3, NULL, '2023-05-03 20:10:01', '2023-05-03 20:10:01'),
(140, 'MANPOWER PROFESSIONAL SERVICES S.A.', '20329545459', 'CAL.MONTEROSA NRO. 233 URB. CHACARILLA DEL ESTANQUE (PISO 11) LIMA - LIMA - SANTIAGO DE SURCO', 'iris.huamancha@manpowergroup.pe', '012125454', NULL, 2, 1, 3, NULL, '2023-05-03 20:13:41', '2023-05-03 20:13:41'),
(141, 'METALPREN S A', '20100166811', 'AV. MINERALES NRO. 310 URB. INDUSTRIAL WIESE LIMA - LIMA - LIMA', 'feproveedores@metalpren.com', '946285149', NULL, 2, 1, 3, NULL, '2023-05-03 20:17:18', '2023-05-03 20:17:18'),
(142, 'RENA WARE DEL PERU S A', '20100131863', 'AV. JORGE BASADRE NRO. 152 LIMA - LIMA - SAN ISIDRO', 'manu147205@gmail.com', '6166969  ANEXO 1124', NULL, 2, 1, 3, NULL, '2023-05-03 20:24:23', '2023-05-03 20:24:23'),
(143, 'TEJIDOS SAN JACINTO SA', '20381379648', 'AV. COLECTORA INDUSTRIAL NRO. 162 (-172) LIMA - LIMA - SANTA ANITA', 'maria.rutti@sanjacinto.com.pe', '998130210', NULL, 2, 1, 3, NULL, '2023-05-03 20:26:55', '2023-05-03 20:26:55'),
(144, 'SUDAMERICANA DE FIBRAS S.A.', '20330791684', 'AV. CORONEL NESTOR GAMBETTA NRO. 6815 PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', 'ltaira@sdef.com', '2055555 anexo 641', NULL, 2, 1, 3, NULL, '2023-05-03 20:28:18', '2023-05-03 20:28:18'),
(145, 'SCHARFF LOGISTICA INTEGRADA S.A.', '20463958590', 'CAL.LOS CEDROS NRO. 143 FND. BOCANEGRA (ALT. CUADRA 48 ELMER FAUCETT) PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', NULL, '517-1600 // 5171650', NULL, 2, 1, 3, NULL, '2023-05-03 20:31:05', '2023-05-03 20:31:05'),
(146, 'SCANIA DEL PERU S.A.', '20101363008', '----AUTOPISTA RAMIRO PRIALE KM. 7.5 URB. LA CAPITANA (SANTA MARIA DE HUACHIPA) LIMA - LIMA - LURIGANCHO', 'spedam@scania.com', '948451047', NULL, 2, 1, 3, NULL, '2023-05-03 20:32:21', '2023-05-03 20:32:21'),
(147, 'SALFA PERU S.A.', '20515248880', 'AV. EL DERBY NRO. 055 URB. LIMA POLO AND HUNT CLUB (TORRE 3, OFICINA 607) LIMA - LIMA - SANTIAGO DE SURCO', 'rchuquisana@hvcontratistas.com.pe', NULL, NULL, 2, 1, 3, NULL, '2023-05-03 20:35:52', '2023-05-03 20:35:52'),
(148, 'REDONDOS S.A.', '20221084684', 'AV. LOS CONQUISTADORES NRO. 1118 INT. 501 LIMA - LIMA - SAN ISIDRO', 'lsilva@redondos.com.pe', '981328263', NULL, 2, 1, 3, NULL, '2023-05-03 20:41:16', '2023-05-03 20:41:16'),
(149, 'MOTOREX S A', '20101461786', 'AV. ARGENTINA NRO. 2989 Z.I. LIMA INDUSTRIAL LIMA - LIMA - LIMA', 'kperez@motorex.com.pe', NULL, NULL, 2, 1, 3, NULL, '2023-05-03 20:46:19', '2023-05-03 20:46:19'),
(150, 'MOLITALIA S.A', '20100035121', 'AV. VENEZUELA NRO. 2850 URB. ELIO (PUERTAS 3040,3046) LIMA - LIMA - LIMA', NULL, '5136262', NULL, 2, 1, 3, NULL, '2023-05-03 20:48:04', '2023-05-03 20:48:04'),
(151, 'MINERA BOROO MISQUICHILCA S.A.', '20209133394', 'AV. MANUEL OLGUIN NRO. 325 (PISO 12) LIMA - LIMA - SANTIAGO DE SURCO', 'esalazar@barrick.com', '612-4100 // 4174/ 4001', NULL, 2, 1, 3, NULL, '2023-05-03 20:49:40', '2023-05-03 20:49:40'),
(152, 'MEDIFARMA S A', '20100018625', 'JR. ECUADOR NRO. 787 (ALT CUADRA 10 AV ARGENTINA) LIMA - LIMA - LIMA', NULL, '998168454', NULL, 2, 1, 3, NULL, '2023-05-03 20:51:16', '2023-05-03 20:51:16'),
(153, 'MC LAREN S.A.C.', '20347721779', 'JR. LAS CANTUARIAS NRO. 341 LIMA - LIMA - MIRAFLORES', 'milagros.saavedra@sixt.com.pe', '959197187', NULL, 2, 1, 3, NULL, '2023-05-03 20:52:25', '2023-05-03 20:52:25'),
(154, 'CARGO SERVICES MAVICH S.A.C.', '20601548322', 'MZA. C LOTE. 1 C.P. SAN JUAN ATE - VITARTE (ALT PARADERO RADIOBAK) LIMA - LIMA - ATE', 'administracion@mavicch.com.pe', '3886725 / 20', NULL, 2, 1, 3, NULL, '2023-05-03 20:53:59', '2023-05-03 20:53:59'),
(155, 'LIMA GAS S A', '20100007348', 'CAL.BERNINI NRO. 149 (PISO 4) LIMA - LIMA - SAN BORJA', 'danae.benavides@limagas.com', '945246923', NULL, 2, 1, 3, NULL, '2023-05-03 21:00:14', '2023-05-03 21:00:14'),
(156, 'LATAM AIRLINES PERU S.A.', '20341841357', 'AV. SANTA CRUZ NRO. 381 (PISO 6 OFICINAS CORPORATIVAS) LIMA - LIMA - MIRAFLORES', 'bryan.acosta@latam.com', '2138300 // 74057', NULL, 2, 1, 3, NULL, '2023-05-03 21:03:44', '2023-05-03 21:03:44'),
(157, 'INVERSIONES CENTENARIO S.A.A.', '20101045995', 'AV. VICTOR ANDRES BELAUNDE NRO. 147 EDIF. REAL CUATRO PISO 7 (VIA PRINCIPAL 102) LIMA - LIMA - SAN ISIDRO', 'Jcamachor@centenario.com.pe', '989001672', NULL, 2, 1, 3, NULL, '2023-05-03 21:07:18', '2023-05-03 21:07:18'),
(158, 'INKA CROPS S.A.', '20291939083', 'AV. EL SANTUARIO NRO. 1127 URB. ZARATE LIMA - LIMA - SAN JUAN DE LURIGANCHO', NULL, '6145820', NULL, 2, 1, 3, NULL, '2023-05-03 21:18:37', '2023-05-03 21:18:37'),
(159, 'HV CONTRATISTAS S.A', '20100318696', 'AV. EL DERBY NRO. 055 INT. 507 URB. LIMA POLO AND HUNT CLUB (TORRE 3) LIMA - LIMA - SANTIAGO DE SURCO', 'rchuquisana@hvcontratistas.com.pe', '7127100', NULL, 2, 1, 3, NULL, '2023-05-03 21:25:19', '2023-05-03 21:25:19'),
(160, 'GTD PERU S.A.', '20600703723', 'AV. LA ENCALADA NRO. 1257 INT. 1201 URB. LAS ALAMEDAS LIMA - LIMA - SANTIAGO DE SURCO', NULL, '7431950', NULL, 2, 1, 3, NULL, '2023-05-03 21:32:01', '2023-05-03 21:32:01'),
(161, 'GRIM - GRUPO INMOBILIARIO S.A', '20472176367', 'AV. EMILIO CAVENECIA NRO. 175 INT. 12 (UNA CDRA OVALO GUTIERREZ) LIMA - LIMA - SAN ISIDRO', 'dalia@grim.com.pe', '4409377', NULL, 2, 1, 3, NULL, '2023-05-03 21:34:54', '2023-05-03 21:34:54'),
(162, 'ELI LILLY INTERAMERICA INC SUCURSAL PER', '20100137128', 'CAL.LAS BEGONIAS NRO. 441 RES. SAN ISIDRO (PISO 11 OFICINA 1101 A) LIMA - LIMA - SAN ISIDRO', 'valdivia_junior@network.lilly.com', '989047309', NULL, 2, 1, 3, NULL, '2023-05-03 21:38:05', '2023-05-03 21:38:05'),
(163, 'ECOLOGIA Y TECNOLOGIA AMBIENTAL S.A.C.', '20109453057', 'AV. PETIT THOUARS NRO. 4957 INT. 501 (PISO 5) LIMA - LIMA - MIRAFLORES', 'alvaro.ventura@ecotec.com.pe', '2135600  // 5214', NULL, 2, 1, 3, NULL, '2023-05-03 21:40:34', '2023-05-03 21:40:34'),
(164, 'DONALDSON PERU S.A.C.', '20556478792', 'AV. ALFREDO BENAVIDES NRO. 1242 URB. SAN ANTONIO (DEPOSITO 11) LIMA - LIMA - MIRAFLORES', NULL, '6341700', NULL, 2, 1, 3, NULL, '2023-05-03 21:43:58', '2023-05-03 21:43:58'),
(165, 'DEPOSITOS Y VENTAS S.A.', '20100014476', 'JR. VICTOR A BELAUNDE NRO. 901 (ALT CDRA. 57 DE LA AV.ARGENTINA-CALLAO-3) PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CARMEN DE LA LEGUA REYNOSO', 'JMURGA@DEPOVENT.COM.PE', '955345146', NULL, 2, 1, 3, NULL, '2023-05-03 21:45:34', '2023-05-03 21:45:34'),
(166, 'CORPORACION WAMA S.A.C.', '20374343964', 'AV. ABANCAY NRO. 186 URB. BARRIOS ALTOS LIMA - LIMA - LIMA', NULL, '3193030', NULL, 2, 1, 3, NULL, '2023-05-03 21:49:20', '2023-05-03 21:49:20'),
(167, 'CORPORACION UNIVERSAL S.A.C.', '20479381390', 'AV. GUARDIA CIVIL NRO. 674 URB. LA CAMPIÑA ZONA CUATRO LIMA - LIMA - CHORRILLOS', NULL, '6514072', NULL, 2, 1, 3, NULL, '2023-05-03 21:54:53', '2023-05-03 21:54:53'),
(168, 'CONSTRUCCIONES E INVERSIONES ALPAMA S.A.', '20101022944', 'AV. EL SANTUARIO NRO. 1130 URB. ZARATE LIMA - LIMA - SAN JUAN DE LURIGANCHO', 'sistemas@alpama.com.pe', '3764466 // 149', NULL, 2, 1, 3, NULL, '2023-05-03 21:56:12', '2023-05-03 21:56:12'),
(169, 'BODEGAS Y VIÑEDOS TABERNERO S.A.C.', '20104505784', 'AV. 28 DE JULIO NRO. 753 DPTO. 302 URB. OCHARAN LIMA - LIMA - MIRAFLORES', 'ggutierrez@tabernero.com', '4442311', NULL, 2, 1, 3, NULL, '2023-05-03 22:00:06', '2023-05-03 22:00:06'),
(170, 'BLACK & DECKER DEL PERU S.A.', '20266596805', 'AV. CIRCUNVALACION DEL CLUB GOLF LOS INCAS NRO. 152 URB. GOLF LOS INCAS (NO. 152-154 OF.601) LIMA - LIMA - SANTIAGO DE SURCO', 'rosalinda.negron@sbdinc.com', '6144242', NULL, 2, 1, 3, NULL, '2023-05-04 14:05:46', '2023-05-04 14:05:46'),
(171, 'BEAR CREEK MINING S.A.C.', '20519387043', 'AV. LOS CONQUISTADORES NRO. 1144 URB. SANTA CRUZ (PISO 6) LIMA - LIMA - SAN ISIDRO', 'drios@bearcreekmining.com', '7116400', NULL, 2, 1, 3, NULL, '2023-05-04 14:06:59', '2023-05-04 14:06:59'),
(172, 'BARCINO S.A.C.', '20100101956', 'JR. ÓSCAR AVILÉS NRO. 195 INT. 401 URB. CORPAC (EX CALLE 25) LIMA - LIMA - SAN ISIDRO', 'rcabello@administroperu.com', '999047728', NULL, 2, 1, 3, NULL, '2023-05-04 14:08:55', '2023-05-04 14:08:55'),
(173, 'B. BRAUN MEDICAL PERU S.A.', '20377339461', 'AV. SEPARADORA INDUSTRIAL NRO. 887 URB. MIGUEL GRAU (ESQ AV STA ROSA / SEPARADORA INDUSTRIAL) LIMA - LIMA - ATE', 'juancarlos.paima@bbraun.com', '981447214', NULL, 2, 1, 3, NULL, '2023-05-04 14:10:01', '2023-05-04 14:10:01'),
(174, 'AEROPUERTOS DEL PERU S.A.', '20514513172', 'JR. DOMENICO MORELLI NRO. 110 INT. 501 (OF.501 QUINTO PISO - LA RAMBLA) LIMA - LIMA - SAN BORJA', 'anthony.ortiz@adp.com.pe', '5133800 anexo 53873', NULL, 2, 1, 3, NULL, '2023-05-04 14:11:21', '2023-05-04 14:11:21'),
(175, 'AGROVET MARKET S.A.', '20250406941', 'AV. CANADA NRO. 3792 INT. 3798 URB. VILLA JARDIN LIMA - LIMA - SAN LUIS', 'ventas@agrovetmarket.com', '2300300', NULL, 2, 1, 3, NULL, '2023-05-04 14:12:22', '2023-05-04 14:12:22'),
(176, 'ECOANDINO S.A.C.', '20419184111', 'CAL.LOS TAPICEROS NRO. 117 URB. LOTIZACION INDUSTRIAL EL ARTESANO LIMA - LIMA - ATE', 'silvia.samaniego@ecoandino.com', '2823736 // 120', NULL, 2, 1, 3, NULL, '2023-05-04 14:13:33', '2023-05-04 14:13:33'),
(177, 'ENOTRIA  S.A', '20100117526', 'AV. NICOLAS AYLLON NRO. 2890 FND. VASQUEZ (CARR.CENTRAL KM.0 ESQ.VIA EVITAMIENTO) LIMA - LIMA - ATE', NULL, '3171600', NULL, 2, 1, 3, NULL, '2023-05-04 14:14:58', '2023-05-04 14:14:58'),
(178, 'INCACEL MOVIL S.A.', '20392709194', 'CAL.VICTOR MAURTUA NRO. 153 URB. SANTA ISABEL LIMA - LIMA - SAN ISIDRO', NULL, '4800711  / 112', NULL, 2, 1, 3, NULL, '2023-05-04 14:16:49', '2023-05-04 14:16:49'),
(179, 'INDUSTRIAS ALIMENTICIAS CUSCO S.A.', '20114759733', 'AV. SAN LUIS NRO. 890 URB. LAS MORAS LIMA - LIMA - SAN LUIS', 'pbringas@e-incasur.com', NULL, NULL, 2, 1, 3, NULL, '2023-05-04 14:19:42', '2023-05-04 14:19:42'),
(180, 'JORPLAST S..R.LTDA.', '20206106621', 'CAL.LOS CIPRESES MZA. H LOTE. 1 URB. SEMIRUSTICA CHILLON LIMA - LIMA - PUENTE PIEDRA', 'logistica@jorplast.com', '998972064', NULL, 2, 1, 3, NULL, '2023-05-04 14:22:21', '2023-05-04 14:22:21'),
(181, 'QUIKRETE PERU S.A.', '20340774362', 'AV. TOMAS MARSANO NRO. 2813 INT. 407 (ALT.OVALO HIGUERETA/OF.407) LIMA - LIMA - SANTIAGO DE SURCO', NULL, '4484748', NULL, 2, 1, 3, NULL, '2023-05-04 14:24:27', '2023-05-04 14:24:27'),
(182, 'QUIMICOS GOICOCHEA S.A.C.', '20211040352', 'AV. CORONEL NESTOR GAMBETTA NRO. 150 URB. INDUSTRIAL LA CHALACA (ALT. OVALO CENTENARIO (CRUCE ARGENTINA)) PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', NULL, '6144412 // 150', NULL, 2, 1, 3, NULL, '2023-05-04 14:47:10', '2023-05-04 14:47:10'),
(183, 'QUICK RENT A CAR S.A.', '20250857013', 'JR. BOLOGNESI NRO. 125 DPTO. 1103 LIMA - LIMA - MIRAFLORES', 'facturacion.contabilidad@quicksa.pe', '994609393', NULL, 2, 1, 3, NULL, '2023-05-04 14:48:18', '2023-05-04 14:48:18'),
(184, 'QUEST CAPITAL GROUP SOCIEDAD ANONIMA CERRADA', '20600044088', 'AV. AV. PETIT THOUARS NRO. 2656 DPTO. C (PISO 3) LIMA - LIMA - LINCE', NULL, 'sin número', NULL, 2, 1, 3, NULL, '2023-05-04 14:49:37', '2023-05-04 14:49:37'),
(185, 'QUADREM PERU S.A.C.', '20506039542', 'AV. PARDO Y ALIAGA NRO. 699 DPTO. 4 (ESQUINA CON CAMINO REAL) LIMA - LIMA - SAN ISIDRO', NULL, '2046800', NULL, 2, 1, 3, NULL, '2023-05-04 15:15:17', '2023-05-04 15:15:17'),
(186, 'ROSEN PERU S.A.', '20258886420', 'AV. EL SOL MZA. -- LOTE. 04 Z.I. ASOC.AGROPEC.VILLA RICA (ENTRE LOS ALMACENES DE SAGA Y RIPLEY) LIMA - LIMA - VILLA EL SALVADOR', 'yasmin.ayauca@rosen-corp.com', '982971000', NULL, 2, 1, 3, NULL, '2023-05-04 15:40:28', '2023-05-04 15:40:28'),
(187, 'QUALITY PRODUCTS S.A.C.', '20608856481', 'AV. GENERAL CORDOVA NRO. 1145 URB. SANTA CRUZ LIMA - LIMA - MIRAFLORES', 'compras@qualityproducts.com.pe', '4223447', NULL, 2, 1, 3, NULL, '2023-05-04 16:20:46', '2023-05-04 16:20:46'),
(188, 'PVC GERFOR PERU S.A.C', '20524501521', 'CAL.5 MZA. C LOTE. 8 URB. LAS PRADERAS DE LURIN LIMA - LIMA - LURIN', 'julio.briceno@gerfor.com', '6402929', NULL, 2, 1, 3, NULL, '2023-05-04 16:22:16', '2023-05-04 16:22:16'),
(189, 'PURE PERU SOCIEDAD ANONIMA CERRADA', '20527146136', 'AV. DEL EJERCITO NRO. 250 DPTO. 703 URB. SANTA CRUZ (A 2 CUADRAS DEL ULTIMO OVALO DE PARDO) LIMA - LIMA - MIRAFLORES', NULL, '2417537', NULL, 2, 1, 3, NULL, '2023-05-04 16:23:24', '2023-05-04 16:23:24'),
(190, 'PURATOS PERU S.A.', '20100058503', 'AV. INDUSTRIAL NRO. SN URB. PRADERAS DE LURIN (SUBLT 32-33 ESQUINA CALLE F) LIMA - LIMA - LURIN', NULL, '4379394', NULL, 2, 1, 3, NULL, '2023-05-04 16:24:24', '2023-05-04 16:24:24'),
(191, 'SAMSON CONTROLS S.A.', '20535550477', 'AV. LOS GORRIONES NRO. 130 URB. PARCELACIÓN LA CAMPIÑA LIMA - LIMA - CHORRILLOS', 'jmaldonado@samson.pe', '982510789', NULL, 2, 1, 3, NULL, '2023-05-04 16:25:56', '2023-05-04 16:25:56'),
(192, 'PUNTO VISUAL SA', '20306838386', 'CAL.ICARO NRO. 121 Z.I. LA CAMPIñA (ALT.2DA ENT.MATELLINI) LIMA - LIMA - CHORRILLOS', NULL, 'sin número', NULL, 2, 1, 3, NULL, '2023-05-04 16:27:18', '2023-05-04 16:27:18'),
(193, 'COSTOS S.A.C.', '20255391179', 'AV. SAN BORJA SUR NRO. 754 URB. SAN BORJA SUR LIMA - LIMA - SAN BORJA', 'sistemas@costosperu.com', '2247112', NULL, 2, 1, 3, NULL, '2023-05-04 16:30:27', '2023-05-04 16:30:27'),
(194, 'COSTAMAR TRAVEL CRUISE & TOURS S.A.C.', '20126339632', 'AV. JOSE PARDO NRO. 513 (ESQUINA CON CALLE GENERAL RECAVARREN) LIMA - LIMA - MIRAFLORES', NULL, '4217071', NULL, 2, 1, 3, NULL, '2023-05-04 16:31:58', '2023-05-04 16:31:58'),
(195, 'COSTA DEL SOL S A', '20231843460', 'AV. SALAVERRY NRO. 3060 LIMA - LIMA - MAGDALENA DEL MAR', NULL, '7112000', NULL, 2, 1, 3, NULL, '2023-05-04 16:33:47', '2023-05-04 16:33:47'),
(196, 'COSMOS AGENCIA MARITIMA SAC', '20100010136', 'JR. MARISCAL MILLER NRO. 450 INT. 901 PROV. CONST. DEL CALLAO - PROV. CONST. DEL CALLAO - CALLAO', 'gbellido@cosmos.com.pe', '7144444', NULL, 2, 1, 3, NULL, '2023-05-04 16:34:54', '2023-05-04 16:34:54'),
(197, 'CORREDORES DE SEGUROS FALABELLA S.A.C.', '20509608467', 'CAL.CARPACCIO NRO. 250 (PISO 4) LIMA - LIMA - SAN BORJA', 'proveedorescsf@falabella.com.pe', '6187000', NULL, 2, 1, 3, NULL, '2023-05-04 16:35:52', '2023-05-04 16:35:52'),
(198, 'CORPORATION INTHERPHARMA SOCIEDAD ANONIMA CERRADA', '20515774182', 'AV. COPACABANA NRO. 219 (ALTURA DEL OVALO PUENTE PIEDRA) LIMA - LIMA - PUENTE PIEDRA', NULL, '6194949', NULL, 2, 1, 3, NULL, '2023-05-04 16:36:50', '2023-05-04 16:36:50'),
(199, 'CORPORATE INTERNATIONAL PARTNERS SAC', '20563302080', 'AV. MARISCAL LA MAR NRO. 1120 INT. 101 LIMA - LIMA - MIRAFLORES', 'josecarlos@mundovacaciones.com.pe', '5613030', NULL, 2, 1, 3, NULL, '2023-05-04 16:38:02', '2023-05-04 16:38:02'),
(200, 'CORPORACION WAMA S.A.C.', '20374343964', 'AV. ABANCAY NRO. 186 URB. BARRIOS ALTOS LIMA - LIMA - LIMA', NULL, '3193030', NULL, 2, 1, 3, NULL, '2023-05-04 16:39:15', '2023-05-04 16:39:15'),
(201, 'CORPORACION VISTA ALEGRE S.A.C.', '20492574067', 'AV. NICOLAS AYLLON NRO. 4706 FND. VISTA ALEGRE (ALT. PARADERO VISTA ALEGRE) LIMA - LIMA - ATE', 'wmarin@grupomandujano.com', NULL, NULL, 2, 1, 3, NULL, '2023-05-04 16:40:11', '2023-05-04 16:40:11'),
(202, 'ECOLAB PERU HOLDINGS S.R.L.', '20510274009', 'CAL.SANTA ISABEL NRO. 326 URB. ARMENDARIZ LIMA - LIMA - MIRAFLORES', 'uan.Tordoya@ecolab.com', '969450508', NULL, 2, 1, 3, NULL, '2023-05-04 20:00:27', '2023-05-04 20:00:27'),
(203, 'MEDIFARMA S A', '20100018625', 'JR. ECUADOR NRO. 787 (ALT CUADRA 10 AV ARGENTINA) LIMA - LIMA - LIMA', 'ygaonaa@medifarma.com.pe', '995394594', NULL, 2, 1, 3, NULL, '2023-05-04 20:57:34', '2023-05-04 20:57:34'),
(204, 'GLASSTEMPCORR S.A.C.', '20562978471', 'AV. MEXICO NRO. 421 P.J. MATUTE LIMA - LIMA - LA VICTORIA', 'soporte@glasstempcorr.com.pe', '936259842', NULL, 2, 1, 3, NULL, '2023-05-04 21:10:34', '2023-05-04 21:10:34'),
(205, 'MACROGESTIÓN S.A.', '20253014556', 'Av. Santa Cruz N° 830,. Oficina 201, Miraflores', 'soporteti@macroconsult.pe', NULL, '203 9800', 2, 1, 2, NULL, '2023-05-04 22:03:19', '2023-05-04 22:03:19'),
(206, 'D & G MULTISERVICIOS TRADE E.I.R.L.', '20608328026', 'CAL.JULIO VICTOR AGUIRRE NRO. 493 URB. PAMPLONA BAJA LIMA - LIMA - SAN JUAN DE MIRAFLORES', NULL, NULL, NULL, 2, 1, 3, NULL, '2023-05-05 14:29:50', '2023-05-05 14:29:50');
INSERT INTO `empresas` (`id`, `razon_social`, `ruc_dni`, `direccion`, `correo`, `celular`, `telefono`, `tipos_empresas_id`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(207, 'LABORATORIOS SMA.SAC', '20100898242', 'CAL.RENE DESCARTES NRO. 391 URB. SANTA RAQUEL 2DA ETAPA (ENTRE SEPARADORA INDUSTRIAL Y HUAROCHIRI) LIMA - LIMA - ATE', 'oscar.condor@smasac.com', '2066900', NULL, 2, 1, 3, NULL, '2023-05-05 17:32:00', '2023-05-05 17:32:00'),
(208, 'ATRACCIONES CONEY ISLAND S.A.C', '20306713923', 'AV. AVENIDA LARCO NRO. 1301 DPTO. 1701 TORRE PARQUE MAR (FRENTE A LARCO MAR) LIMA - LIMA - MIRAFLORES', 'lcondor@coneyparkperu.com', NULL, 'null', 2, 1, 3, 3, '2023-05-05 20:08:38', '2023-05-05 20:10:24'),
(209, 'HUAYNA S.A.C.', '20523879490', 'AV. SANTA CRUZ NRO. 331 URB. CHACARILLA SANTA CRUZ EL ALAMO LIMA - LIMA - MIRAFLORES', NULL, '986232148', NULL, 2, 1, 3, NULL, '2023-05-08 15:05:47', '2023-05-08 15:05:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados`
--

CREATE TABLE `estados` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `estado` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estados`
--

INSERT INTO `estados` (`id`, `estado`, `color`, `descripcion`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Registrado', '', 'Registrado', 1, 1, NULL, NULL, NULL),
(2, 'Listo', '', 'Listo', 1, 1, NULL, NULL, NULL),
(3, 'Enviado', '', 'Enviado', 1, 1, NULL, NULL, NULL),
(4, 'En Proceso', '', 'En Proceso', 1, 1, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formas_pago`
--

CREATE TABLE `formas_pago` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `forma_pago` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abreviatura` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `formas_pago`
--

INSERT INTO `formas_pago` (`id`, `forma_pago`, `abreviatura`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Contado', 'CON', 1, 1, NULL, '2022-06-14 03:28:45', NULL),
(2, 'Crédito', 'CRE', 1, 1, NULL, '2022-06-14 03:22:32', NULL),
(3, 'Factura a 07 días', 'F07', 1, 1, NULL, '2022-06-14 03:23:07', NULL),
(4, 'Factura a 15 días', 'F15', 1, 1, NULL, '2022-06-14 03:23:33', NULL),
(5, 'Factura a 30 días', 'F30', 1, 1, NULL, '2022-06-14 03:25:45', NULL),
(6, 'Factura a 45 días', 'F45', 1, 1, NULL, '2022-06-14 03:25:45', NULL),
(7, 'Factura a 60 días', 'F60', 1, 1, NULL, '2022-06-14 03:27:58', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marcas`
--

CREATE TABLE `marcas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `marca` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `marcas`
--

INSERT INTO `marcas` (`id`, `marca`, `descripcion`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Generica', 'Generica', 1, 1, NULL, '2022-05-12 01:28:54', '2022-05-12 01:28:54');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_04_09_000000_create_tipos_usuarios', 1),
(2, '2014_10_12_000000_create_users_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(5, '2019_08_19_000000_create_failed_jobs_table', 1),
(6, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(7, '2020_05_21_100000_create_teams_table', 1),
(8, '2020_05_21_200000_create_team_user_table', 1),
(9, '2020_05_21_300000_create_team_invitations_table', 1),
(10, '2022_01_19_002427_create_sessions_table', 1),
(11, '2022_04_09_204547_create_tipos_empresas', 1),
(12, '2022_04_09_205201_create_roles', 1),
(13, '2022_04_09_205358_create_empresas', 1),
(14, '2022_04_09_211907_create_personas', 1),
(15, '2022_04_09_221058_create_personas_roles', 1),
(16, '2022_04_09_222331_create_marcas', 1),
(17, '2022_04_09_222520_create_monedas', 1),
(18, '2022_04_09_222750_create_unidades_medidas', 1),
(19, '2022_04_09_223017_create_productos', 1),
(20, '2022_04_09_223941_create_estados', 1),
(21, '2022_04_09_224752_create_formas_pago', 1),
(22, '2022_04_09_224918_create_oportunidades', 1),
(23, '2022_04_09_225458_create_tiempos_validez', 1),
(24, '2022_04_09_225909_create_cotizaciones', 1),
(25, '2022_04_10_083727_create_cotizaciones_productos', 1),
(26, '2022_04_14_123117_create_sexo', 1),
(27, '2022_05_09_222952_create_jobs_table', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `monedas`
--

CREATE TABLE `monedas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `moneda` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `simbolo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `monedas`
--

INSERT INTO `monedas` (`id`, `moneda`, `simbolo`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Dólares', '$', 1, 1, NULL, '2022-05-14 18:59:39', NULL),
(2, 'Soles', 'S/.', 1, 1, NULL, '2023-03-18 18:04:57', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `oportunidades`
--

CREATE TABLE `oportunidades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `clientes_id` bigint(20) UNSIGNED NOT NULL,
  `contactos_id` bigint(20) UNSIGNED NOT NULL,
  `ejecutiva_ventas_id` int(11) NOT NULL,
  `descripcion` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `monedas_id` bigint(20) UNSIGNED NOT NULL,
  `formas_pago_id` bigint(20) UNSIGNED NOT NULL,
  `numero` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estados_id` bigint(20) UNSIGNED DEFAULT NULL,
  `secuencia` int(11) DEFAULT NULL,
  `monto_total` float DEFAULT NULL,
  `monto_subtotal` float DEFAULT NULL,
  `monto_igv` float DEFAULT NULL,
  `test` int(11) DEFAULT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `oportunidades`
--

INSERT INTO `oportunidades` (`id`, `clientes_id`, `contactos_id`, `ejecutiva_ventas_id`, `descripcion`, `monedas_id`, `formas_pago_id`, `numero`, `estados_id`, `secuencia`, `monto_total`, `monto_subtotal`, `monto_igv`, `test`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(2785, 2, 1, 2, 'VARIOS', 2, 1, 'OP-300000', 1, 3, 30.13, 25.54, 4.59, NULL, 1, 2, NULL, '2023-05-03 18:04:29', '2023-05-03 18:09:32'),
(2786, 2, 1, 2, 'SUMINISTROS', 1, 3, 'OP-400000', 1, 4, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-04 18:05:44', '2023-05-04 18:05:44'),
(2787, 186, 3, 2, 'VARIOS', 1, 5, 'OP-500000', 3, 5, 21.36, 18.1, 3.26, NULL, 1, 2, NULL, '2023-05-04 18:08:01', '2023-05-04 22:09:56'),
(3100, 202, 26, 2, 'VARIOS', 1, 6, 'OP-600000', 3, 6, 284.73, 241.3, 43.43, NULL, 1, 3, NULL, '2023-05-04 20:16:47', '2023-05-04 22:09:45'),
(3101, 186, 3, 2, 'VARIOS', 2, 5, 'OP-700000', 3, 7, 319.67, 270.9, 48.77, NULL, 1, 3, NULL, '2023-05-04 20:33:05', '2023-05-04 22:09:33'),
(3102, 203, 28, 3, 'VARIOS', 1, 5, 'OP-800000', 3, 8, 2397.64, 2031.9, 365.74, NULL, 1, 3, NULL, '2023-05-04 21:01:54', '2023-05-04 22:09:23'),
(3103, 204, 29, 2, 'PROYECTOR', 1, 5, 'OP-900000', 3, 9, 691.46, 585.98, 105.48, NULL, 1, 3, NULL, '2023-05-04 21:21:17', '2023-05-04 22:09:02'),
(3104, 81, 2, 2, 'RAC para monitor', 1, 5, 'OP-100000', 3, 10, 56.64, 48, 8.64, NULL, 1, 3, NULL, '2023-05-04 21:24:23', '2023-05-04 22:08:50'),
(3105, 205, 34, 2, 'RAC para monitor', 1, 5, 'OP-110000', 3, 11, 56.64, 48, 8.64, NULL, 1, 2, NULL, '2023-05-04 22:04:11', '2023-05-04 22:08:32'),
(3106, 91, 35, 2, 'BATERIA PARA LAPTOP', 2, 1, 'OP-120000', 3, 12, 623.04, 528, 95.04, NULL, 1, 2, NULL, '2023-05-04 22:13:36', '2023-05-04 22:15:37'),
(3107, 91, 35, 2, 'BATERIA PARA LAPTOP COMPATIBLE', 2, 1, 'OP-130000', 3, 13, 472, 400, 72, NULL, 1, 2, NULL, '2023-05-04 22:47:00', '2023-05-04 22:57:28'),
(3108, 72, 30, 2, 'VARIOS', 1, 5, 'OP-140000', 3, 14, 16019.3, 13575.7, 2443.63, NULL, 1, 2, NULL, '2023-05-04 23:33:01', '2023-05-04 23:44:29'),
(3109, 203, 28, 3, 'VARIOS', 1, 5, 'OP-150000', 3, 15, 2140.38, 1813.88, 326.5, NULL, 1, 3, NULL, '2023-05-05 14:18:59', '2023-05-06 14:46:55'),
(3110, 206, 36, 3, 'VARIOS', 1, 5, 'OP-160000', 1, 16, 317.83, 269.35, 48.48, NULL, 1, 3, NULL, '2023-05-05 14:44:01', '2023-05-05 14:52:49'),
(3111, 206, 36, 3, 'VARIOS', 2, 5, 'OP-170000', 1, 17, 1190.03, 1008.5, 181.53, NULL, 1, 3, NULL, '2023-05-05 15:24:55', '2023-05-05 15:37:49'),
(3112, 206, 36, 3, 'VARIOS', 2, 5, 'OP-180000', 1, 18, 0, 0, 0, NULL, 1, 3, NULL, '2023-05-05 15:40:02', '2023-05-05 15:40:13'),
(3113, 206, 36, 3, 'VARIOS', 2, 5, 'OP-190000', 1, 19, 70.8, 60, 10.8, NULL, 1, 3, NULL, '2023-05-05 15:43:58', '2023-05-05 15:59:56'),
(3114, 91, 35, 2, 'AURICULARES MICROSOFT', 2, 1, 'OP-200000', 3, 20, 855.5, 725, 130.5, NULL, 1, 2, NULL, '2023-05-05 16:53:28', '2023-05-05 17:12:29'),
(3115, 207, 37, 2, 'DISCO SSD 500gb', 1, 6, 'OP-210000', 1, 21, 193.52, 164, 29.52, NULL, 1, 3, NULL, '2023-05-05 17:46:09', '2023-05-05 17:53:19'),
(3116, 202, 26, 2, 'PARLANTE', 1, 6, 'OP-220000', 1, 22, 202.96, 172, 30.96, NULL, 1, 3, NULL, '2023-05-05 19:17:19', '2023-05-05 19:25:15'),
(3117, 91, 35, 2, 'AURICULAR BLUETOOTH MICROSOFT', 2, 1, 'OP-230000', 3, 23, 1413.05, 1197.5, 215.55, NULL, 1, 2, NULL, '2023-05-05 19:17:23', '2023-05-05 19:26:07'),
(3118, 208, 39, 2, 'TV 43\"', 2, 5, 'OP-240000', 1, 24, NULL, NULL, NULL, NULL, 1, 3, NULL, '2023-05-05 20:24:02', '2023-05-05 20:24:02'),
(3119, 208, 39, 2, 'TV 43\"', 2, 5, 'OP-250000', 1, 25, 1321.6, 1120, 201.6, NULL, 1, 3, NULL, '2023-05-05 20:25:24', '2023-05-05 20:31:55'),
(3121, 208, 39, 2, 'TV UHD 43\"', 2, 5, 'OP-270000', 1, 27, NULL, NULL, NULL, NULL, 1, 3, NULL, '2023-05-05 21:03:43', '2023-05-05 21:03:43'),
(3122, 208, 39, 2, 'TV UHD 43\"', 2, 5, 'OP-280000', 1, 28, 1357, 1150, 207, NULL, 1, 3, NULL, '2023-05-05 21:06:29', '2023-05-05 21:13:28'),
(3124, 3, 5, 2, 'MINI PC HP', 1, 5, 'OP-300000', 3, 30, 11280.6, 9559.8, 1720.76, NULL, 1, 3, NULL, '2023-05-05 22:04:47', '2023-05-05 23:01:54'),
(3126, 3, 5, 2, 'MINI PC HP CORE I5', 1, 5, 'OP-320000', 3, 32, 2849.7, 2415, 434.7, NULL, 1, 2, NULL, '2023-05-05 22:21:21', '2023-05-05 22:25:03'),
(3127, 3, 5, 2, 'MINI PC HP CORE I5', 1, 5, 'OP-330000', 1, 33, 2923.33, 2477.4, 445.93, NULL, 1, 2, NULL, '2023-05-05 22:25:39', '2023-05-05 22:35:47'),
(3128, 3, 5, 2, 'MINI PC HP CORE I7', 1, 5, 'OP-340000', 3, 34, 11573.4, 9808, 1765.44, NULL, 1, 2, NULL, '2023-05-05 23:36:04', '2023-05-05 23:38:13'),
(3129, 77, 43, 2, 'SUMINISTROS', 1, 4, 'OP-350000', 1, 35, 259.94, 220.3, 39.64, NULL, 1, 2, NULL, '2023-05-06 00:01:01', '2023-05-06 00:08:55'),
(3130, 3, 5, 2, 'MINI PC HP CORE I5 - 3 años de Garantia', 1, 5, 'OP-360000', 1, 36, 3603.01, 3053.4, 549.61, NULL, 1, 2, NULL, '2023-05-06 13:41:31', '2023-05-06 13:43:24'),
(3131, 3, 5, 2, 'MINI PC HP CORE I5', 1, 5, 'OP-370000', 3, 37, 3529.38, 2991, 538.38, NULL, 1, 2, NULL, '2023-05-06 13:45:46', '2023-05-06 13:49:59'),
(3132, 3, 5, 2, 'MINI PC HP CORE I5', 1, 5, 'OP-380000', 3, 38, 3426.72, 2904, 522.72, NULL, 1, 2, NULL, '2023-05-06 14:06:54', '2023-05-06 14:10:32'),
(3133, 3, 5, 2, 'MINI PC HP CORE I5 - 3 años de Garantia', 1, 5, 'OP-390000', 1, 39, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-06 14:11:24', '2023-05-06 14:11:24'),
(3134, 3, 5, 2, 'MINI PC HP CORE I5 - 3 años de Garantia', 1, 5, 'OP-400000', 3, 40, 3504.6, 2970, 534.6, NULL, 1, 2, NULL, '2023-05-06 14:11:34', '2023-05-06 14:17:08'),
(3135, 209, 44, 3, 'auricular y cámara web', 1, 7, 'OP-410000', 1, 41, 62.54, 53, 9.54, NULL, 1, 3, NULL, '2023-05-08 15:26:10', '2023-05-08 15:32:46'),
(3136, 73, 45, 2, 'servicio técnico', 1, 5, 'OP-420000', 1, 42, 29.5, 25, 4.5, NULL, 1, 3, NULL, '2023-05-08 16:00:42', '2023-05-08 16:01:38'),
(3137, 3, 5, 2, 'MINI PC HP CORE I5 - 3 años de Garantia', 1, 5, 'OP-430000', 3, 43, 3399.46, 2880.9, 518.56, NULL, 1, 2, NULL, '2023-05-08 18:18:12', '2023-05-08 18:37:39'),
(3138, 3, 5, 2, 'IMPRESORA XEROX', 1, 5, 'OP-440000', 1, 44, 1449.06, 1228.02, 221.04, NULL, 1, 2, NULL, '2023-05-08 18:34:06', '2023-05-08 18:40:44'),
(3139, 4, 6, 2, 'JABRA SPEAK', 1, 5, 'OP-450000', 1, 45, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-08 21:36:56', '2023-05-08 21:36:56'),
(3140, 4, 6, 2, 'JABRA SPEAK', 1, 5, 'OP-460000', 1, 46, NULL, NULL, NULL, NULL, 1, 2, NULL, '2023-05-08 21:37:54', '2023-05-08 21:37:54'),
(3141, 4, 6, 2, 'JABRA SPEAK', 1, 5, 'OP-470000', 1, 47, 185.26, 157, 28.26, NULL, 1, 2, NULL, '2023-05-08 21:39:21', '2023-05-08 21:42:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('ventas1@gyvperu.com', '$2y$10$L6zaXuuWcip6pNRRKCOPWuKl5bFe.bg8fTWhF0Ogr2cvehHxiiCMC', '2023-05-04 22:39:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personas`
--

CREATE TABLE `personas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombres` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sexo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `celular` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `empresas_id` bigint(20) UNSIGNED NOT NULL,
  `cargo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `personas`
--

INSERT INTO `personas` (`id`, `nombres`, `apellidos`, `sexo`, `correo`, `telefono`, `celular`, `empresas_id`, `cargo`, `foto`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'ALEXANDRA CAROLINA', 'AGUILAR AGUILAR', NULL, 'sistemas@gyvperu.com', '0000000', '0000000', 2, 'SISTEMAS', NULL, 1, 1, NULL, '2022-06-14 04:20:53', '2022-06-14 04:20:53'),
(2, 'Edwin', 'Estrada Freitas', NULL, 'soporteti@macroconsult.pe', NULL, '946 996 974', 81, 'Sistemas', NULL, 1, 2, NULL, '2023-05-03 17:53:59', '2023-05-03 17:53:59'),
(3, 'Yessica Yasmin', 'Ayauca Palacios', NULL, 'yasmin.ayauca@rosen-corp.com', NULL, '982971000', 186, 'COMPRAS', NULL, 1, 3, NULL, '2023-05-04 15:41:41', '2023-05-04 15:41:41'),
(4, 'Evelin Rocio', 'Machaca Cordova', NULL, 'contabilidadcompras@anypsa.pe', '6139090 //1501', NULL, 3, 'contabilidad', NULL, 1, 3, NULL, '2023-05-04 16:46:36', '2023-05-04 16:46:36'),
(5, 'Carlos', 'Rios Enciso', NULL, 'soporteti2@anypsa.pe', NULL, '956732495', 3, 'sistemas', NULL, 1, 3, NULL, '2023-05-04 16:50:14', '2023-05-04 16:50:14'),
(6, 'Anji', 'Palacios De la Rosa', NULL, 'apalacios@cayman.com.pe', NULL, '987592988', 4, 'Analista de Compras', NULL, 1, 3, NULL, '2023-05-04 16:54:35', '2023-05-04 16:54:35'),
(7, 'Luis Enrique', 'Cceccaño Salazar', NULL, 'lcceccano@cayman.com.pe', NULL, '985103820', 4, 'Asistente de Logistica', NULL, 1, 3, NULL, '2023-05-04 16:57:04', '2023-05-04 16:57:04'),
(8, 'Jorge Luis', 'Velarde Buendia', NULL, 'supcompras@minerashuntur.com', NULL, '968250804', 5, 'Asistente de Logistica', NULL, 1, 3, NULL, '2023-05-04 17:00:35', '2023-05-04 17:00:35'),
(9, 'Manuel', 'Manuel Balvin', NULL, 'helperu@coca-cola.com', NULL, '993500228', 6, 'compras', NULL, 1, 3, NULL, '2023-05-04 17:02:10', '2023-05-04 17:02:10'),
(10, 'Luis Miguel', 'Agipe Gonzales', NULL, 'logistica1@procont.com.pe', NULL, '923420810', 8, 'Logistica', NULL, 1, 3, NULL, '2023-05-04 17:07:26', '2023-05-04 17:07:26'),
(11, 'Luis Enrique', 'Cceccaño Salazar', NULL, 'lcceccano@cayman.com.pe', NULL, '985103820', 9, 'Asistente de Logistica', NULL, 1, 3, NULL, '2023-05-04 17:08:51', '2023-05-04 17:08:51'),
(12, 'Lizeth', 'Talledo Chumbe', NULL, 'lizeth.talledo@integraretail.pe', NULL, '941101573', 11, 'jefe de administración', NULL, 1, 3, NULL, '2023-05-04 17:12:04', '2023-05-04 17:12:04'),
(13, 'Claudia', 'Rios Lopez', NULL, 'claudia.rios@integraretail.pe', NULL, '941259186', 11, 'Analista de Administra', NULL, 1, 3, NULL, '2023-05-04 17:14:45', '2023-05-04 17:14:45'),
(14, 'Orlando', 'Villayzán Robles', NULL, 'ovillayzan@pruni.pe', NULL, '991685417', 12, 'jefe de sistemas', NULL, 1, 3, NULL, '2023-05-04 17:17:00', '2023-05-04 17:17:00'),
(15, 'Roberto Carlos', 'Olazaval Márquez', NULL, 'roberto.olazaval@iafisgroup.com', NULL, '934681355', 14, 'Asistente administrativo Contable', NULL, 1, 3, NULL, '2023-05-04 17:21:40', '2023-05-04 17:21:40'),
(16, 'Jorge Luis', 'Velarde Buendia', NULL, 'supcompras@minerashuntur.com', NULL, '968250804', 18, 'Asistente de Logistica', NULL, 1, 3, NULL, '2023-05-04 17:23:26', '2023-05-04 17:23:26'),
(17, 'Damiela', 'Cubas Marreros', NULL, 'dcubas@quimpac.com.pe', NULL, '919460807', 19, 'Planeamiento y Logistica', NULL, 1, 3, NULL, '2023-05-04 17:25:23', '2023-05-04 17:25:23'),
(18, 'Cindy', 'Lopez Yactayo', NULL, 'clopez@santaelena.com.pe', NULL, '977847093', 21, 'Asistente de sistemas', NULL, 1, 3, NULL, '2023-05-04 17:29:11', '2023-05-04 17:29:11'),
(19, 'Ivan', 'Gutierrez', NULL, 'ivan.gutierrez@crisol.com.pe', NULL, '965407532', 24, 'Asistente de compras', NULL, 1, 3, NULL, '2023-05-04 17:31:34', '2023-05-04 17:31:34'),
(20, 'Victor', 'Rojas Roque', NULL, 'vrojas@gamingperu.com', NULL, '989013906', 25, 'Jefe de Sistemas', NULL, 1, 3, NULL, '2023-05-04 17:37:30', '2023-05-04 17:37:30'),
(21, 'Amparo', 'Cardenas Risco', NULL, 'acardenas@huayna.com.pe', NULL, '986232148', 28, 'Coordinadora de Logistica', NULL, 1, 3, NULL, '2023-05-04 17:39:57', '2023-05-04 17:39:57'),
(22, 'Billy', 'Camacho Goyés', NULL, 'bcamacho@biddle.pe', NULL, '945078562', 29, 'Jefe de sistemas y Comunicaciones', NULL, 1, 3, NULL, '2023-05-04 17:42:04', '2023-05-04 17:42:04'),
(23, 'Jorge', 'Benites', NULL, 'jbenites@mastercol.pe', NULL, '969924532', 30, 'Local Purchasing Coordinador', NULL, 1, 3, NULL, '2023-05-04 17:46:00', '2023-05-04 17:46:00'),
(24, 'Jennifer', 'Rodriguez', NULL, 'jrodrigueza@corpmontana.com', NULL, '950062842', 31, 'Analista de Soporte', NULL, 1, 3, NULL, '2023-05-04 17:48:22', '2023-05-04 17:48:22'),
(25, 'Edgar', 'Marchena', NULL, 'compras2@industrias.alimentarias.pe', NULL, '922421870', 32, 'Asistente de compras', NULL, 1, 3, NULL, '2023-05-04 17:59:33', '2023-05-04 17:59:33'),
(26, 'Juan Cesar', 'Tordoya Bocanegra', NULL, 'juan.tordoya@ecolab.com', NULL, '969450508', 202, 'sistemas', NULL, 1, 3, NULL, '2023-05-04 20:12:03', '2023-05-04 20:12:03'),
(27, 'Juan Cesar', 'Tordoya Bocanegra', NULL, 'juan.tordoya@ecolab.com', NULL, '969450508', 202, 'sistemas', NULL, 1, 3, NULL, '2023-05-04 20:15:29', '2023-05-04 20:15:29'),
(28, 'Yhan', 'Gaona', NULL, 'ygaonaa@medifarma.com.pe', NULL, '995394594', 203, 'sistemas', NULL, 1, 3, NULL, '2023-05-04 20:58:42', '2023-05-04 20:58:42'),
(29, 'TONY', 'COTRINA LÓPEZ', NULL, 'soporte@glasstempcorr.com.pe', NULL, '936259842', 204, 'servicio tecnico', NULL, 1, 3, NULL, '2023-05-04 21:12:15', '2023-05-04 21:12:15'),
(30, 'Franco', 'Kemper Monroe', NULL, 'franco.kemper.ext@boehringer-ingelheim.com', '412-5033 Ext. 51', NULL, 72, 'sistemas', NULL, 1, 3, NULL, '2023-05-04 21:35:01', '2023-05-04 21:35:01'),
(31, 'JEAN MARCO', 'CHANGALLAN', NULL, 'Almacen_qyc@hialpesa.com', NULL, '944379633', 33, 'Logistica', NULL, 1, 3, NULL, '2023-05-04 21:43:07', '2023-05-04 21:43:07'),
(32, 'Martin', 'Morales Pineiros', NULL, 'martinmorales@ziyaz.com', NULL, NULL, 34, 'sistemas', NULL, 1, 3, NULL, '2023-05-04 21:44:45', '2023-05-04 21:44:45'),
(33, 'Jhojan', 'Quispe J.', NULL, 'jhojan.quispe@robocon.pe', NULL, '949509050', 62, 'sistemas', NULL, 1, 3, NULL, '2023-05-04 21:49:33', '2023-05-04 21:49:33'),
(34, 'Edwin', 'Estrada Freitas', NULL, 'soporteti@macroconsult.pe', NULL, '946996974', 205, 'Sistemas', NULL, 1, 2, NULL, '2023-05-04 22:03:49', '2023-05-04 22:03:49'),
(35, 'Angela', 'Suazo', NULL, 'asuazo@tema.com.pe', NULL, '981456215', 91, 'Compras', NULL, 1, 2, NULL, '2023-05-04 22:12:28', '2023-05-04 22:12:28'),
(36, 'Cristina', 'Gómez Bellido', NULL, NULL, NULL, NULL, 206, 'compras', NULL, 1, 3, NULL, '2023-05-05 14:30:37', '2023-05-05 14:30:37'),
(37, 'OSCAR', 'CONDOR', NULL, 'oscar.condor@smasac.com', NULL, '2066900', 207, 'SISTEMAS', NULL, 1, 3, NULL, '2023-05-05 17:33:39', '2023-05-05 17:33:39'),
(38, 'Victor', 'Astacio', NULL, NULL, NULL, NULL, 39, 'sistemas', NULL, 1, 3, NULL, '2023-05-05 19:34:02', '2023-05-05 19:34:02'),
(39, 'Luis', 'Condor Vasquez', NULL, 'lcondor@coneyparkperu.com', NULL, NULL, 208, 'SISTEMAS', NULL, 1, 3, NULL, '2023-05-05 20:11:32', '2023-05-05 20:11:32'),
(40, 'Alberto', 'Morales', NULL, 'jmorales@proyectofid.org', NULL, '953313802', 63, 'sistemas', NULL, 1, 3, NULL, '2023-05-05 20:41:05', '2023-05-05 20:41:05'),
(41, 'SOPHIA', 'PALACIOS', NULL, 'gina.palacios@dpworld.com', NULL, '950865954', 66, 'COMPRAS', NULL, 1, 3, NULL, '2023-05-05 20:46:37', '2023-05-05 20:46:37'),
(42, 'RUBÍ', 'RIVERA', NULL, 'rubi.rivera@dpworld.com', NULL, '920483423', 68, 'COMPRAS', NULL, 1, 3, NULL, '2023-05-05 20:55:00', '2023-05-05 20:55:00'),
(43, 'VICTOR', 'AMES', NULL, 'vames@limagolfclub.org.pe', NULL, '981 374 179', 77, 'COMPRAS', NULL, 1, 2, NULL, '2023-05-05 23:55:35', '2023-05-05 23:55:35'),
(44, 'Guillermo', 'Huayna', NULL, NULL, NULL, '986232148', 209, 'SISTEMAS', NULL, 1, 3, NULL, '2023-05-08 15:06:44', '2023-05-08 15:06:44'),
(45, 'MARIA DEL PILAR', 'HUAMANI GALLEGOS', NULL, 'asistente.suministros@martin.com.pe', NULL, '998856785', 73, 'sistemas', NULL, 1, 3, NULL, '2023-05-08 15:53:57', '2023-05-08 15:53:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personas_roles`
--

CREATE TABLE `personas_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `personas_id` bigint(20) UNSIGNED NOT NULL,
  `roles_id` bigint(20) UNSIGNED NOT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `numero_parte` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `producto` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unidades_medidas_id` bigint(20) UNSIGNED NOT NULL,
  `marcas_id` bigint(20) UNSIGNED NOT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `numero_parte`, `producto`, `descripcion`, `unidades_medidas_id`, `marcas_id`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, '#000000', 'Prueba', 'prueba test', 1, 1, 1, 1, 2, '2022-05-13 01:27:16', '2023-03-21 01:25:08'),
(6, NULL, 'UVC-G4 Doorbell Pro-US', 'Ubiquiti', 1, 1, 1, 2, NULL, '2023-05-03 17:54:37', '2023-05-03 17:54:37'),
(7, '920-004422', 'Teclado Logitech K120, USB, Español, Silencioso. Producto en Caja, Funcionalidad Estandar.', 'LOGITECH', 1, 1, 1, 3, NULL, '2023-05-04 15:42:55', '2023-05-04 15:42:55'),
(8, NULL, 'Hub Teraware USB 4 puertos, 3 x USB 2.0, 1 x UDB 3.0', 'TERAWARE', 1, 1, 1, 3, NULL, '2023-05-04 15:43:22', '2023-05-04 15:43:22'),
(9, NULL, 'Estabilizador de corriente Chicago Digital Power 8 tomas, 1000VA/400W', 'CDP', 1, 1, 1, 3, NULL, '2023-05-04 15:45:08', '2023-05-04 15:45:08'),
(10, '92573', 'Kit Teclado y Mouse inalámbrico Logitech MK270, Receptor USB, Negro, 2.4GHz.', 'LOGITECH', 1, 1, 1, 3, NULL, '2023-05-04 19:22:17', '2023-05-04 19:22:17'),
(11, NULL, 'LOGI DOCK', 'LOGITECH', 1, 1, 1, 3, NULL, '2023-05-04 19:37:58', '2023-05-04 19:37:58'),
(12, NULL, 'Parlante portátil 12 TREVELY WT-1222 bluetooh 300W + trípode', 'TREVELY WT', 1, 1, 1, 3, NULL, '2023-05-04 19:55:47', '2023-05-04 19:55:47'),
(13, NULL, 'Ecran Trípode Fibra de Vidrio 100\" 2.03x1.52m', 'EVISION', 1, 1, 1, 3, NULL, '2023-05-04 20:02:42', '2023-05-04 20:02:42'),
(14, '920-004422', 'Teclado Logitech K120, USB, Español, Silencioso. Funcionalidad Estandar', 'LOGITECH', 1, 1, 1, 3, NULL, '2023-05-04 20:27:48', '2023-05-04 20:27:48'),
(15, 'ANB-00004', 'Teclado Microsoft Wired 600, USB, Español, Negro,Multimedia, Antiderrame', 'Microsoft', 1, 1, 1, 3, NULL, '2023-05-04 20:28:50', '2023-05-04 20:28:50'),
(16, NULL, 'Hub Teraware USB 4 puertos, 3 x USB 2.0, 1 x UDB 3.0', 'Teraware', 1, 1, 1, 3, NULL, '2023-05-04 20:29:25', '2023-05-04 20:29:25'),
(17, 'AVR1008i', 'Estabilizador 1000VA CDP R2CU-AVR1008i 8-T/4pt- USB', 'CDP', 1, 1, 1, 3, NULL, '2023-05-04 20:30:57', '2023-05-04 20:30:57'),
(18, 'MNEJ3E/A', 'MacBook Pro 13 con Chip M2 (2022) 512GB - Gris Espacia', 'apple', 1, 1, 1, 3, NULL, '2023-05-04 21:00:32', '2023-05-04 21:00:32'),
(19, 'PS600W', 'Proyector DLP ViewSonic PS600W Enfoque corto - 3D Ready - 16:10 - 1280 x 800 - Frontal, De Techo - 720p - 5000Hora(s) Normal Mode - 15000Hora(s) Economy Mode - WXGA - 22,000:1 - 3500lm - HDMI - USB', 'Viewsonic', 1, 1, 1, 2, NULL, '2023-05-04 21:03:18', '2023-05-04 21:03:18'),
(20, 'M80B', 'Soporte de escritorio para monitor 13 a 32 Pulg con Gas Spring', NULL, 1, 1, 1, 2, NULL, '2023-05-04 21:11:24', '2023-05-04 21:11:24'),
(21, 'GJKNX CON 68Wh', 'BATTERY 04 CELDAS PARA LATITUDE 5480 5490.', 'DELL', 1, 1, 1, 2, NULL, '2023-05-04 22:13:08', '2023-05-04 22:13:08'),
(22, NULL, 'BATTERY 04 CELDAS PARA LATITUDE 5480 5490. - Compatible', 'COMPATIBLE', 1, 1, 1, 2, NULL, '2023-05-04 22:44:41', '2023-05-04 22:44:41'),
(23, '8100-119', 'CAMARA ULTRA-WIDE - PANACAST Jabra, GRADOS ANGULO DE VISION 180°', 'Jabra', 1, 1, 1, 2, NULL, '2023-05-04 23:21:48', '2023-05-04 23:21:48'),
(24, 'DUAL-HDL300-B', 'Dual HDL300 audio conferencing system, Black, for spaces up to 30\'x50\' - Nureva- DUAL-HDL300-B', 'NUREVA', 1, 1, 1, 2, NULL, '2023-05-04 23:26:08', '2023-05-04 23:26:08'),
(25, NULL, 'Meeting Owl 3 (Next Gen) 360-Degree, 1080p HD Smart Video Conf erence Camera, Microphone, and Speaker (Automatic Speaker Focus & Smart Zooming)', 'MeetingOw', 1, 1, 1, 2, NULL, '2023-05-04 23:32:12', '2023-05-04 23:32:12'),
(26, 'F6V30AL', 'Cartucho de Tinta HP 664XL Tricolor Original', 'HP', 1, 1, 1, 3, NULL, '2023-05-05 14:34:26', '2023-05-05 14:34:26'),
(27, 'F6V31AL', 'Cartucho de Tinta HP 664XL Negro Original', 'HP', 1, 1, 1, 3, NULL, '2023-05-05 14:35:56', '2023-05-05 14:35:56'),
(28, 'CE278A', 'Cartucho de Tóner HP 78A Negro LaserJet Original', 'HP', 1, 1, 1, 3, NULL, '2023-05-05 14:38:13', '2023-05-05 14:38:13'),
(29, 'S015631', 'Cartucho de cinta Epson,negro, para Impresora', 'EPSON', 1, 1, 1, 3, NULL, '2023-05-05 14:40:05', '2023-05-05 14:40:05'),
(30, NULL, 'TONER HP 78A COMPATIBLE', 'HP', 1, 1, 1, 3, NULL, '2023-05-05 15:41:27', '2023-05-05 15:41:27'),
(31, NULL, 'Cinta para impresora Epson LX350 COMPATIBLE', 'EPSON', 1, 1, 1, 3, NULL, '2023-05-05 15:42:20', '2023-05-05 15:42:20'),
(32, '6ID-00012', 'Headset Microsoft Modern USB con microfono con cancelacion de ruido, USB Tipo-A.', 'Microsoft', 1, 1, 1, 2, NULL, '2023-05-05 16:56:42', '2023-05-05 16:56:42'),
(33, 'SA400S37/480G', 'Unidad de Estado Solido Kingston A400, 480GB, SATA 6Gb/s, 2.5\", 7mm.', 'KINGSTON', 1, 1, 1, 3, NULL, '2023-05-05 17:42:24', '2023-05-05 17:42:24'),
(34, '2DP99AA#', 'Unidad de Estado Solido HP S700, 500GB, SATA 6.0 Gb/s, 2.5\", 7mm.', 'HP', 1, 1, 1, 3, NULL, '2023-05-05 17:43:25', '2023-05-05 17:43:25'),
(35, 'SKC600/512G', 'Unidad en estado solido Kingston KC600, 512GB, SATA 6.0 Gbps, 2.5\", 7mm.', 'KINGSTON', 1, 1, 1, 3, NULL, '2023-05-05 17:44:13', '2023-05-05 17:44:13'),
(36, 'WDS500G3B0A', 'Unidad en estado solido Western Digital Blue SA510, 500GB, SATA 6Gb/s, 2.5\", 7mm.', 'WESTERN DIGITAL', 1, 1, 1, 3, NULL, '2023-05-05 17:44:54', '2023-05-05 17:44:54'),
(37, NULL, 'Parlante Portátil Profesional Maxtron MX 121 incluye 2 Micròfono UHF', 'Maxtron', 1, 1, 1, 3, NULL, '2023-05-05 19:14:44', '2023-05-05 19:14:44'),
(38, '8JR-00002', 'Headset Microsoft Modern Wireless, Bluetooth, con receptor USB (Dongle)', 'Microsoft', 1, 1, 1, 2, NULL, '2023-05-05 19:16:30', '2023-05-05 19:16:30'),
(39, '32LQ630B', 'Televisor LG LED HD ThinQ AI 32\" 32LQ630B', 'LG', 1, 1, 1, 3, NULL, '2023-05-05 20:06:18', '2023-05-05 20:06:18'),
(40, '43LM6370PSB', 'Televisor LG LED FHD Smart 43\"', 'LG', 1, 1, 1, 3, NULL, '2023-05-05 20:24:51', '2023-05-05 20:24:51'),
(41, '43UQ7500PSF', 'Televisor LG Smart UHD 43\" ThinQ AI', 'LG', 1, 1, 1, 3, NULL, '2023-05-05 21:06:13', '2023-05-05 21:06:13'),
(42, '6J3A0LT#ABM', 'HP PRODESK 400 G9 DM I5-12500T 8GB 512GB SSD WIN 11 PRO 1Y', 'HP', 1, 1, 1, 3, NULL, '2023-05-05 21:40:35', '2023-05-05 21:40:35'),
(43, '7Z733LT#ABM', 'Prodesk 400 G9 MINI i7-12700T 8GB 512GB Wifi 6 2x2 Win 11 Pro 1-1-1', 'HP', 1, 1, 1, 3, 3, '2023-05-05 21:52:42', '2023-05-05 22:03:49'),
(44, '13L67AA', 'ACCESORIO HP Vesa Doble HP Desktop Mini', 'HP', 1, 1, 1, 3, NULL, '2023-05-05 21:53:16', '2023-05-05 21:53:16'),
(45, '6J3A0LT#ABM', 'HP Pro Mini 400 G9 - Intel Core i5 12a Gen i5-12500T Hexa-core (6 Core) 2GHz - 8GB RAM DDR4 SDRAM - 512GB M.2 PCI Express NVMe SSD - Mini PC - Intel Q670 Chip - Windows 11 Pro - Intel DDR4 SDRAM - Español Teclado - IEEE 802.11ax - 90W - Garantia: 1 año', 'HP', 1, 1, 1, 2, 2, '2023-05-05 21:56:18', '2023-05-05 22:05:21'),
(46, '6J3A0LT#ABM - U10N3E', 'HP Pro Mini 400 G9 - Intel Core i5 12a Gen i5-12500T Hexa-core (6 Core) 2GHz - 8GB RAM DDR4 SDRAM - 512GB M.2 PCI Express NVMe SSD - Mini PC - Intel Q670 Chip - Windows 11 Pro - Intel DDR4 SDRAM - Español Teclado - IEEE 802.11ax - 90W - Garantia: 3 años', 'HP', 1, 1, 1, 2, NULL, '2023-05-05 22:13:41', '2023-05-05 22:13:41'),
(47, '7Z733LT#ABM - U10N3E', 'Prodesk 400 G9 MINI i7-12700T 8GB 512GB Wifi 6 2x2 Win 11 Pro 1-1-1 - Garantia: 3 años', 'HP', 1, 1, 1, 2, NULL, '2023-05-05 23:35:13', '2023-05-05 23:35:13'),
(48, 'S015329', 'Cinta EPSON para impresora FX-890', 'Epson', 1, 1, 1, 2, NULL, '2023-05-06 00:01:41', '2023-05-06 00:01:41'),
(49, 'T504420-AL', 'Botella de tinta EPSON T504420-AL, color amarillo, contenido 70ml.', 'Epson', 1, 1, 1, 2, NULL, '2023-05-06 00:02:00', '2023-05-06 00:02:00'),
(50, 'T504320-AL', 'Botella de tinta EPSON T504320-AL, color Magenta, contenido 70ml.', 'Epson', 1, 1, 1, 2, NULL, '2023-05-06 00:02:20', '2023-05-06 00:02:20'),
(51, 'T504220-AL', 'Botella de tinta EPSON T504220-AL, color Cyan, contenido 70ml.', 'Epson', 1, 1, 1, 2, NULL, '2023-05-06 00:02:41', '2023-05-06 00:02:41'),
(52, 'T504120-AL', 'Botella de tinta EPSON T504120-AL, color negro, contenido 127ml, para impresoras EPSON L4160.', 'Epson', 1, 1, 1, 2, NULL, '2023-05-06 00:03:18', '2023-05-06 00:03:18'),
(53, 'L0S71AL', 'TINTA HP L0S71AL (954XL) BLACK 2,000 PGS', 'HP', 1, 1, 1, 2, NULL, '2023-05-06 00:03:50', '2023-05-06 00:03:50'),
(54, 'T5D-03487', 'Licenciamiento Virtual (ESD) Microsoft Office Home and Business 2021', 'Microsoft', 1, 1, 1, 2, NULL, '2023-05-06 13:40:38', '2023-05-06 13:40:38'),
(55, 'T4H-00002', 'LIFECAM HD-3000 FOR BUSINESS', 'Microsoft', 1, 1, 1, 3, NULL, '2023-05-08 15:12:42', '2023-05-08 15:12:42'),
(56, NULL, 'Servicio de revision y diagnostico para laptop - En laboratorio', NULL, 1, 1, 1, 3, NULL, '2023-05-08 15:50:33', '2023-05-08 15:50:33'),
(57, 'B315V_DNI', 'Xerox Impresora Láser Multifunción Xerox B315 Inalámbrico - Monocromo - Copiadora/Fax/Impresora/Escáner - 42 ppm de impresión monocolor - 600 x 600 dpi Impresión - Dúplex impresión Automático - Hasta 80000 páginas al mes - Color De Superficie Plana Escáner - 600 - Monocromo Fax - Fast Ethernet Ethernet - LAN inalámbrica - Apple AirPrint, Servicio de impresión Mopria, Chromebook, Wi-Fi Direct - USB', 'Xerox', 1, 1, 1, 3, 2, '2023-05-08 18:13:26', '2023-05-08 18:37:17'),
(58, 'U10N3E', 'Care Pack 3Y HP', 'HP', 1, 1, 1, 3, NULL, '2023-05-08 18:14:03', '2023-05-08 18:14:03'),
(59, '7510-109', 'ALTAVOZ PORTATIL JABRA SPEAK 510 MS SPEAKERPHONE, USB / BLUETOOTH (PHS002W)', 'JABRA', 1, 1, 1, 2, NULL, '2023-05-08 21:38:52', '2023-05-08 21:38:52'),
(60, 'T544420-AL', 'Botella de tinta EPSON T544420-AL, color Amarillo, contenido 65ml.', 'EPSON', 1, 1, 1, 2, NULL, '2023-05-08 22:06:52', '2023-05-08 22:06:52'),
(61, 'T544220-AL', 'Botella de tinta EPSON T544220-AL, color Cian, contenido 65ml.', 'EPSON', 1, 1, 1, 2, NULL, '2023-05-08 22:07:32', '2023-05-08 22:07:32'),
(62, 'T544120-AL', 'Botella de tinta EPSON T544120-AL, color Negro, contenido 65ml.', 'EPSON', 1, 1, 1, 2, NULL, '2023-05-08 22:08:04', '2023-05-08 22:08:04'),
(63, 'T544320-AL', 'Botella de tinta EPSON T544320-AL, color magenta, contenido 65ml.', 'EPSON', 1, 1, 1, 2, NULL, '2023-05-08 22:08:36', '2023-05-08 22:08:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rol` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clave_rol` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secuencia` int(11) NOT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `secuencia`
--

CREATE TABLE `secuencia` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(250) NOT NULL,
  `secuencia` int(11) NOT NULL,
  `state` int(11) NOT NULL,
  `created_by` bigint(20) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_by` bigint(20) NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `secuencia`
--

INSERT INTO `secuencia` (`id`, `descripcion`, `secuencia`, `state`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
(1, 'Oportunidades', 48, 1, 1, '2022-05-22 04:29:29', 1, '2023-05-08 16:39:21'),
(2, 'Cotizaciones', 1, 1, 1, '2022-05-22 04:29:29', 1, '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('6mcVLwNiFJu0G1dQv0yaEW5f1Hvw0YRHoPE0qFgI', 2, '192.168.0.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/113.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoidGVmYTNKV2dWcXFmS1YzbGNlSGdwQ0ltTWlidGt2M3VwQVVNVm9qdCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjMxOiJodHRwOi8vMTkyLjE2OC4wLjM6ODUvUHJvZHVjdG9zIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2MDoiJDJ5JDEwJC9iNC5ldHNBMnNrQmFYMUFHa1NjZmVxZDJKRTQybjdsRnpvQVJSU2Z0VmNjTmw2SEtPVmZpIjtzOjIxOiJwYXNzd29yZF9oYXNoX3NhbmN0dW0iO3M6NjA6IiQyeSQxMCQvYjQuZXRzQTJza0JhWDFBR2tTY2ZlcWQySkU0Mm43bEZ6b0FSUlNmdFZjY05sNkhLT1ZmaSI7fQ==', 1683583716);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sexo`
--

CREATE TABLE `sexo` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sexo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abreviado` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` tinyint(1) NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `teams`
--

CREATE TABLE `teams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `personal_team` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `team_invitations`
--

CREATE TABLE `team_invitations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `team_id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `team_user`
--

CREATE TABLE `team_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `team_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tiempos_validez`
--

CREATE TABLE `tiempos_validez` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tiempo_validez` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `abreviatura` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tiempos_validez`
--

INSERT INTO `tiempos_validez` (`id`, `tiempo_validez`, `descripcion`, `abreviatura`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, '5', '5 días', '5D', 1, 1, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_empresas`
--

CREATE TABLE `tipos_empresas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipos_empresas`
--

INSERT INTO `tipos_empresas` (`id`, `tipo`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Proveedores', 1, 1, NULL, '2022-05-14 02:35:55', NULL),
(2, 'Clientes', 1, 1, NULL, '2022-05-14 02:35:55', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_usuarios`
--

CREATE TABLE `tipos_usuarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipos_usuarios`
--

INSERT INTO `tipos_usuarios` (`id`, `tipo`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Administradora', 1, 1, NULL, '2022-05-06 01:11:41', NULL),
(2, 'Vendedora', 1, 1, NULL, '2022-06-14 03:31:44', NULL),
(3, 'Logística', 1, 1, NULL, '2022-06-14 03:31:51', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidades_medidas`
--

CREATE TABLE `unidades_medidas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `unidad_medida` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abreviatura` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `unidades_medidas`
--

INSERT INTO `unidades_medidas` (`id`, `unidad_medida`, `abreviatura`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'unidad', 'UND', 1, 1, 1, '2022-05-12 05:26:23', '2022-05-13 01:52:35'),
(4, 'centímetro', 'CM', 1, 1, NULL, '2022-05-12 05:33:32', '2022-05-12 05:33:32');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `celular` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipos_usuarios_id` bigint(20) UNSIGNED NOT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `celular`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `remember_token`, `current_team_id`, `profile_photo_path`, `tipos_usuarios_id`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Alexandra Aguilar', '917578144', 'sistemas@gyvperu.com', NULL, '$2y$10$/b4.etsA2skBaX1AGkScfeqd2JE42n7lFzoARRSftVccNl6HKOVfi', NULL, NULL, NULL, NULL, NULL, 1, 1, 1, NULL, '2023-03-18 17:57:16', NULL),
(2, 'Yanira Gutti', '990047627', 'ventas1@gyvperu.com', NULL, '$2y$10$/b4.etsA2skBaX1AGkScfeqd2JE42n7lFzoARRSftVccNl6HKOVfi', NULL, NULL, 'oU9I5XM5ynbUXQ1b36HmACwO8EWDw6VKzJgV5WYcTUTwDvSM4p17ddrZmt3c', NULL, NULL, 2, 1, 1, NULL, '2023-03-18 17:57:16', NULL),
(3, 'Bettina Mendoza', '992309260', 'ventas2@gyvperu.com', NULL, '$2y$10$/b4.etsA2skBaX1AGkScfeqd2JE42n7lFzoARRSftVccNl6HKOVfi', NULL, NULL, 'HF3VTbiCpOiRTqPH3vlN9Et4j44Kpk54JScvkkLHuVbCuL0tRcV3B1ba2sk8', NULL, NULL, 2, 1, 1, NULL, '2023-03-18 17:57:16', NULL),
(4, 'Patricia Larios Salazar', '987302886', 'ventas3@gyvperu.com', NULL, '$2y$10$/b4.etsA2skBaX1AGkScfeqd2JE42n7lFzoARRSftVccNl6HKOVfi', NULL, NULL, 'SzRh2lTWki6TvBqY8piJteWEZ07T7vuiS0eQVnj2Nx6T6a0SKfXw2seA346y', NULL, NULL, 2, 1, 1, NULL, '2023-03-18 18:34:21', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cotizaciones`
--
ALTER TABLE `cotizaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cotizaciones_productos`
--
ALTER TABLE `cotizaciones_productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `empresas`
--
ALTER TABLE `empresas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `estados`
--
ALTER TABLE `estados`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `formas_pago`
--
ALTER TABLE `formas_pago`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `marcas`
--
ALTER TABLE `marcas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `monedas`
--
ALTER TABLE `monedas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `oportunidades`
--
ALTER TABLE `oportunidades`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `personas`
--
ALTER TABLE `personas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `personas_roles`
--
ALTER TABLE `personas_roles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `secuencia`
--
ALTER TABLE `secuencia`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `sexo`
--
ALTER TABLE `sexo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tiempos_validez`
--
ALTER TABLE `tiempos_validez`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipos_empresas`
--
ALTER TABLE `tipos_empresas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipos_usuarios`
--
ALTER TABLE `tipos_usuarios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `unidades_medidas`
--
ALTER TABLE `unidades_medidas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cotizaciones`
--
ALTER TABLE `cotizaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3142;

--
-- AUTO_INCREMENT de la tabla `cotizaciones_productos`
--
ALTER TABLE `cotizaciones_productos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT de la tabla `empresas`
--
ALTER TABLE `empresas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=210;

--
-- AUTO_INCREMENT de la tabla `estados`
--
ALTER TABLE `estados`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `formas_pago`
--
ALTER TABLE `formas_pago`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `marcas`
--
ALTER TABLE `marcas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `monedas`
--
ALTER TABLE `monedas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `oportunidades`
--
ALTER TABLE `oportunidades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3142;

--
-- AUTO_INCREMENT de la tabla `personas`
--
ALTER TABLE `personas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT de la tabla `personas_roles`
--
ALTER TABLE `personas_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `secuencia`
--
ALTER TABLE `secuencia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `sexo`
--
ALTER TABLE `sexo`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tiempos_validez`
--
ALTER TABLE `tiempos_validez`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `tipos_empresas`
--
ALTER TABLE `tipos_empresas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tipos_usuarios`
--
ALTER TABLE `tipos_usuarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `unidades_medidas`
--
ALTER TABLE `unidades_medidas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
