-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-06-2022 a las 05:09:11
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
-- Estructura de tabla para la tabla `oportunidades`
--

CREATE TABLE `oportunidades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `clientes_id` bigint(20) UNSIGNED NOT NULL,
  `contactos_id` bigint(20) UNSIGNED NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `monedas_id` bigint(20) UNSIGNED NOT NULL,
  `formas_pago_id` bigint(20) UNSIGNED NOT NULL,
  `numero` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estados_id` bigint(20) UNSIGNED NOT NULL,
  `secuencia` int(11) DEFAULT NULL,
  `state` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `oportunidades`
--

INSERT INTO `oportunidades` (`id`, `clientes_id`, `contactos_id`, `descripcion`, `monedas_id`, `formas_pago_id`, `numero`, `estados_id`, `secuencia`, `state`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1080, 2, 3, 'Hola que tal', 1, 4, 'OP-200000', 1, 2, 1, 1, NULL, '2022-06-14 05:19:33', '2022-06-14 05:27:40');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `oportunidades`
--
ALTER TABLE `oportunidades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oportunidades_clientes_id_index` (`clientes_id`),
  ADD KEY `oportunidades_contactos_id_index` (`contactos_id`),
  ADD KEY `oportunidades_monedas_id_index` (`monedas_id`),
  ADD KEY `oportunidades_formas_pago_id_index` (`formas_pago_id`),
  ADD KEY `oportunidades_estados_id_index` (`estados_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `oportunidades`
--
ALTER TABLE `oportunidades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1081;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `oportunidades`
--
ALTER TABLE `oportunidades`
  ADD CONSTRAINT `oportunidades_clientes_id_foreign` FOREIGN KEY (`clientes_id`) REFERENCES `empresas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `oportunidades_contactos_id_foreign` FOREIGN KEY (`contactos_id`) REFERENCES `personas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `oportunidades_estados_id_foreign` FOREIGN KEY (`estados_id`) REFERENCES `estados` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `oportunidades_formas_pago_id_foreign` FOREIGN KEY (`formas_pago_id`) REFERENCES `formas_pago` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `oportunidades_monedas_id_foreign` FOREIGN KEY (`monedas_id`) REFERENCES `monedas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
