-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-06-2022 a las 05:07:11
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
(1, 'Alexandra Aguilar', '917578144', 'sistemas@gyvperu.com', NULL, '$2y$10$/b4.etsA2skBaX1AGkScfeqd2JE42n7lFzoARRSftVccNl6HKOVfi', NULL, NULL, 'x89KRCqIEhNZVYjJUyhVk1aA8kTXZBgFgqaCI8oDYjTUM7jGuW5crqJZPKcv', NULL, NULL, 1, 1, 1, NULL, '2022-05-06 02:25:33', NULL),
(2, 'Yanira Gutti', NULL, 'ventas1@gyvperu.com', NULL, '$2y$10$/b4.etsA2skBaX1AGkScfeqd2JE42n7lFzoARRSftVccNl6HKOVfi', NULL, NULL, NULL, NULL, NULL, 2, 1, 1, NULL, '2022-06-14 03:29:37', NULL),
(3, 'Juana Mendoza', NULL, 'ventas2@gyvperu.com', NULL, '$2y$10$/b4.etsA2skBaX1AGkScfeqd2JE42n7lFzoARRSftVccNl6HKOVfi', NULL, NULL, NULL, NULL, NULL, 2, 1, 1, NULL, '2022-06-14 03:31:30', NULL),
(4, 'Gonzalo Gutti', NULL, 'logistica@gyvperu.com', NULL, '$2y$10$/b4.etsA2skBaX1AGkScfeqd2JE42n7lFzoARRSftVccNl6HKOVfi', NULL, NULL, NULL, NULL, NULL, 3, 1, 1, NULL, '2022-06-14 03:32:18', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_tipos_usuarios_id_index` (`tipos_usuarios_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_tipos_usuarios_id_foreign` FOREIGN KEY (`tipos_usuarios_id`) REFERENCES `tipos_usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
