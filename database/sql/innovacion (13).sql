-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-07-2025 a las 03:55:13
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `innovacion`
--
CREATE DATABASE IF NOT EXISTS `innovacion` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `innovacion`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `institucion_colaboradora`
--

DROP TABLE IF EXISTS `institucion_colaboradora`;
CREATE TABLE `institucion_colaboradora` (
  `id_institucion_colaboradora` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_vinculacion` bigint(20) NOT NULL COMMENT 'TRIAL',
  `tipo` varchar(20) NOT NULL COMMENT 'TRIAL',
  `nombre_institucion` varchar(255) NOT NULL COMMENT 'TRIAL',
  `nombre_representante` varchar(255) DEFAULT NULL COMMENT 'TRIAL',
  `correo_representante` varchar(255) DEFAULT NULL,
  `dni_representante` varchar(15) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `cargo_representante` varchar(255) DEFAULT NULL COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `integrante`
--

DROP TABLE IF EXISTS `integrante`;
CREATE TABLE `integrante` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyecto`
--

DROP TABLE IF EXISTS `proyecto`;
CREATE TABLE `proyecto` (
  `id_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `codigo` varchar(20) NOT NULL COMMENT 'TRIAL',
  `titulo` varchar(200) NOT NULL COMMENT 'TRIAL',
  `nombre_comercial` varchar(200) DEFAULT NULL COMMENT 'TRIAL',
  `descripcion` longtext NOT NULL COMMENT 'TRIAL',
  `resumen_ejecutivo` longtext DEFAULT NULL COMMENT 'TRIAL',
  `fecha_inicio` date NOT NULL COMMENT 'TRIAL',
  `fecha_fin` date DEFAULT NULL COMMENT 'TRIAL',
  `presupuesto` decimal(18,2) DEFAULT 0.00 COMMENT 'TRIAL',
  `id_estado_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `id_tipo_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `id_asesor` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `id_escuela` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `id_sublinea_investigacion` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `id_trl` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `nro_celular` varchar(20) DEFAULT NULL COMMENT 'TRIAL',
  `correo` varchar(255) DEFAULT NULL COMMENT 'TRIAL',
  `id_linea_investigacion` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `id_fase` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `proyecto`
--

INSERT INTO `proyecto` (`id_proyecto`, `codigo`, `titulo`, `nombre_comercial`, `descripcion`, `resumen_ejecutivo`, `fecha_inicio`, `fecha_fin`, `presupuesto`, `id_estado_proyecto`, `id_tipo_proyecto`, `id_asesor`, `id_escuela`, `id_sublinea_investigacion`, `created_at`, `updated_at`, `activo`, `id_trl`, `nro_celular`, `correo`, `id_linea_investigacion`, `id_fase`, `trial681`) VALUES
(39, 'PROY-0039', 'fsdfgsdfg', 'sdfg', 'sdfghndfgsdfñkjgdfñlkjgñdl jfdlskjg sñdlfgjsdñfljgsdf jgjgdfsjlkgdfjdlk', 'PROBLEMA:\nsdfghndfgsdfñkjgdfñlkjgñdl jfdlskjg sñdlfgjsdñfljgsdf jgjgdfsjlkgdfjdlk\n\nBENEFICIARIO DIRECTO:\nsdfghndfgsdfñkjgdfñlkjgñdl jfdlskjg sñdlfgjsdñfljgsdf jgjgdfsjlkgdfjdlk\n\nSOLUCIÓN PROPUESTA:\nsdfghndfgsdfñkjgdfñlkjgñdl jfdlskjg sñdlfgjsdñfljgsdf jgjgdfsjlkgdfjdlk', '2025-06-06', '2026-05-06', 400.00, 1, 7, NULL, 19, NULL, '2025-06-24 10:36:33', '2025-06-24 10:36:33', 1, 7, NULL, NULL, 199, 1, NULL),
(40, 'PROY-0040', 'safadsf', 'dfgsdf', 'dsfgdfsg', 'PROBLEMA:\ndsgsdfgf\n\nBENEFICIARIO DIRECTO:\ndsfgsd\n\nSOLUCIÓN PROPUESTA:\ndfgdsfg', '2025-06-11', '2025-08-22', 4000.00, 1, 2, NULL, 25, NULL, '2025-06-30 14:11:15', '2025-06-30 14:11:15', 1, 3, NULL, NULL, 223, NULL, NULL),
(41, 'PROY-0041', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:12:16', '2025-06-30 14:12:16', 1, 4, NULL, NULL, 217, NULL, NULL),
(42, 'PROY-0042', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:12:54', '2025-06-30 14:12:54', 1, 4, NULL, NULL, 208, NULL, NULL),
(43, 'PROY-0043', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:13:33', '2025-06-30 14:13:33', 1, 4, NULL, NULL, 217, NULL, NULL),
(44, 'PROY-0044', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:13:45', '2025-06-30 14:13:45', 1, 4, NULL, NULL, 203, NULL, NULL),
(45, 'PROY-0045', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:14:06', '2025-06-30 14:14:06', 1, 4, NULL, NULL, 222, NULL, NULL),
(46, 'PROY-0046', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:14:26', '2025-06-30 14:14:26', 1, 4, NULL, NULL, 222, NULL, NULL),
(47, 'PROY-0047', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:14:35', '2025-06-30 14:14:35', 1, 4, NULL, NULL, 220, NULL, NULL),
(48, 'PROY-0048', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:14:46', '2025-06-30 14:14:46', 1, 4, NULL, NULL, 202, NULL, NULL),
(49, 'PROY-0049', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:14:56', '2025-06-30 14:14:56', 1, 4, NULL, NULL, 205, NULL, NULL),
(50, 'PROY-0050', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:15:12', '2025-06-30 14:15:12', 1, 4, NULL, NULL, 208, NULL, NULL),
(51, 'PROY-0051', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:15:40', '2025-06-30 14:15:40', 1, 4, NULL, NULL, 207, NULL, NULL),
(52, 'PROY-0052', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:15:58', '2025-06-30 14:15:58', 1, 4, NULL, NULL, 198, NULL, NULL),
(53, 'PROY-0053', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:16:16', '2025-06-30 14:16:16', 1, 4, NULL, NULL, 198, NULL, NULL),
(54, 'PROY-0054', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:16:29', '2025-06-30 14:16:29', 1, 4, NULL, NULL, 217, NULL, NULL),
(55, 'PROY-0055', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:16:45', '2025-06-30 14:16:45', 1, 4, NULL, NULL, 209, NULL, NULL),
(56, 'PROY-0056', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:17:01', '2025-06-30 14:17:01', 1, 4, NULL, NULL, 200, NULL, NULL),
(57, 'PROY-0057', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:17:16', '2025-06-30 14:17:16', 1, 4, NULL, NULL, 206, NULL, NULL),
(58, 'PROY-0058', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:18:18', '2025-07-01 17:23:27', 0, 4, NULL, NULL, 202, NULL, NULL),
(59, 'PROY-0059', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:19:16', '2025-06-30 14:19:16', 1, 4, NULL, NULL, 199, NULL, NULL),
(60, 'PROY-0060', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:19:28', '2025-06-30 14:19:28', 1, 4, NULL, NULL, 200, NULL, NULL),
(61, 'PROY-0061', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:19:46', '2025-06-30 14:19:46', 1, 4, NULL, NULL, 206, NULL, NULL),
(62, 'PROY-0062', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:20:02', '2025-06-30 14:20:02', 1, 4, NULL, NULL, 212, NULL, NULL),
(63, 'PROY-0063', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:20:34', '2025-06-30 14:20:34', 1, 4, NULL, NULL, 206, NULL, NULL),
(64, 'PROY-0064', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:22:17', '2025-06-30 14:22:17', 1, 4, NULL, NULL, 204, NULL, NULL),
(65, 'PROY-0065', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:22:33', '2025-07-01 17:25:46', 0, 4, NULL, NULL, 201, NULL, NULL),
(66, 'PROY-0066', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:23:13', '2025-07-01 17:25:37', 0, 4, NULL, NULL, 206, NULL, NULL),
(67, 'PROY-0067', 'sadfsadf', 'dsfadsf', 'dsfgdfs', 'PROBLEMA:\ndfsgdfsgdfs\n\nBENEFICIARIO DIRECTO:\ndfsgdfsg\n\nSOLUCIÓN PROPUESTA:\ndfsgds', '2025-06-11', '2025-10-11', 89879.00, 1, 3, NULL, 25, NULL, '2025-06-30 14:23:24', '2025-07-01 17:23:16', 0, 4, NULL, NULL, 216, NULL, NULL),
(68, 'PROY-0068', 'sdfasfds', NULL, 'sdfg', 'PROBLEMA:\ndgsdgf\n\nBENEFICIARIO DIRECTO:\ndsfgdfs\n\nSOLUCIÓN PROPUESTA:\ndsfgfs', '2025-07-09', '2025-10-16', 565.00, 1, 5, NULL, 3, NULL, '2025-07-01 18:02:27', '2025-07-01 18:02:27', 1, 6, NULL, NULL, 203, NULL, NULL),
(69, 'PROY-0069', 'sgfsdgdf', 'asdfasdfds', 'gfjgfhjgh', 'PROBLEMA:\ngfhjgfhj\n\nBENEFICIARIO DIRECTO:\nfghjhgfj\n\nSOLUCIÓN PROPUESTA:\nfghjgfhj', '2025-06-18', '2025-09-18', 4000.00, 1, 5, NULL, 20, NULL, '2025-07-03 23:03:56', '2025-07-03 23:03:56', 1, 3, NULL, NULL, 198, NULL, NULL),
(70, 'PROY-0070', 'asdf', 'dsfdsa', 'asdfasdfasd', 'PROBLEMA:\nasadfsadsfasfda\n\nBENEFICIARIO DIRECTO:\nfdsaadfsfads\n\nSOLUCIÓN PROPUESTA:\nasdfsadfdsaf', '2025-06-17', '2025-09-11', 4000.00, 1, 2, NULL, 14, NULL, '2025-07-08 22:43:44', '2025-07-08 22:43:44', 1, 6, NULL, NULL, 223, NULL, NULL),
(81, 'PROY-0071', '99999999', NULL, '99999999', '99999999', '2025-06-17', '2025-10-10', 99999999.00, 1, 2, NULL, NULL, 292, '2025-07-10 00:44:17', '2025-07-10 00:44:17', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(82, 'PROY-0072', '99999999', NULL, '99999999', '99999999', '2025-07-02', '2025-09-18', 99999999.00, 1, 2, NULL, NULL, 273, '2025-07-10 01:10:33', '2025-07-10 01:10:33', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(83, 'PROY-0073', 'sdfgsdgf', NULL, '99999999', '99999999', '2025-06-02', '2025-09-07', 99999999.00, 1, 3, NULL, NULL, 235, '2025-07-10 01:18:22', '2025-07-10 01:18:22', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(84, 'PROY-0074', '99999999', '99999999', '99999999', '99999999', '2025-07-02', '2025-09-13', 99999999.00, 1, 1, NULL, NULL, 171, '2025-07-10 01:26:04', '2025-07-10 01:26:04', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(85, 'PROY-0075', '8888888', '8888888', '8888888', '8888888', '2025-07-01', '2025-07-24', 8888888.00, 1, 1, NULL, NULL, 289, '2025-07-10 01:30:27', '2025-07-10 01:30:27', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(87, 'PROY-0076', '11111111', '11111111', '', '', '2025-07-02', '2025-08-08', 11111111.00, 1, 3, NULL, NULL, 246, '2025-07-10 01:45:46', '2025-07-10 01:45:46', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(88, 'PROY-0077', '44444444', '44444444', '444444444444444444444444', '44444444444444444444444444444444', '2025-07-03', '2025-09-25', 44444444.00, 1, 2, NULL, NULL, 214, '2025-07-10 02:20:07', '2025-07-10 02:20:07', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(89, 'PROY-0078', 'asdfadsffa', 'asdf', 'asdfadsfads', 'dsaffds', '2025-09-11', '2025-09-03', 32434.00, 1, 2, NULL, NULL, 243, '2025-07-10 02:23:24', '2025-07-10 02:23:24', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(90, 'PROY-0079', 'asdfadsf', 'adsfads', 'asdfasdsadf', 'sadfasdf', '2025-06-12', '2025-08-15', 465.00, 1, 3, NULL, NULL, 289, '2025-07-10 02:25:40', '2025-07-10 02:25:40', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(91, 'PROY-0080', 'dafgdfsg', 'sdfgdgfsdgf', '', '', '2025-07-04', '2025-10-01', 45645654.00, 1, 5, NULL, NULL, 249, '2025-07-10 14:08:39', '2025-07-10 14:08:39', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(92, 'PROY-0081', 'ddgfhhgfd', 'dfghfgh', 'dfghdfgh', 'dgfhdgfh', '2025-07-03', '2025-08-14', 766565.00, 1, 2, NULL, NULL, 243, '2025-07-10 14:14:45', '2025-07-10 14:14:45', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(93, 'PROY-0082', '77777777', '77777777', '77777777', '77777777', '2025-07-03', '2025-09-12', 77777777.00, 1, 2, NULL, NULL, NULL, '2025-07-10 21:59:49', '2025-07-10 21:59:49', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(94, 'PROY-0083', '66666666', '66666666', '66666666', '66666666', '2025-06-11', '2025-09-19', 66666666.00, 1, 2, NULL, NULL, NULL, '2025-07-10 22:00:49', '2025-07-10 22:00:49', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(95, 'PROY-0095', '11111111', '11111111', 'dfgdsgdsfgdfgdsfgdfsgdgdfgsdfg', 'PROBLEMA:\nadsfasdfdsgdf\n\nBENEFICIARIO DIRECTO:\ndsgdfgdfgdf\n\nSOLUCIÓN PROPUESTA:\ndsgdfgdfdsfdfsgdgfs', '2025-06-30', '2025-08-08', 533443.00, 1, 2, NULL, 21, 290, '2025-07-10 22:19:50', '2025-07-10 22:19:50', 1, 4, NULL, NULL, NULL, NULL, NULL),
(97, 'PROY-0096', 'sadfsadf', 'gsdfgsdf', 'dgfdsgdf', 'PROBLEMA:\ndsfgdfsg\n\nBENEFICIARIO DIRECTO:\nsdfgsdf\n\nSOLUCIÓN PROPUESTA:\ndsfgdfsg', '2025-07-04', '2025-09-18', 53445.00, 1, 2, NULL, 21, 237, '2025-07-10 22:26:00', '2025-07-10 22:26:00', 1, 2, NULL, NULL, NULL, NULL, NULL),
(99, 'PROY-0098', 'asfadsf', NULL, 'asdf', 'PROBLEMA:\nasdfadsf\n\nBENEFICIARIO DIRECTO:\nasdf\n\nSOLUCIÓN PROPUESTA:\nasdf', '2025-07-03', '2025-09-25', 34453.00, 1, 3, NULL, 21, 234, '2025-07-10 22:48:21', '2025-07-10 22:48:21', 1, 2, NULL, NULL, NULL, NULL, NULL),
(100, 'PROY-0100', 'sadfsadf', 'asdfasdfds', 'dsfg', 'PROBLEMA:\ndsgfdsfg\n\nBENEFICIARIO DIRECTO:\ndgfg\n\nSOLUCIÓN PROPUESTA:\ndsfgdfs', '2025-07-02', '2025-08-28', 45453.00, 1, 3, NULL, 20, 273, '2025-07-10 22:49:38', '2025-07-10 22:49:38', 1, 3, NULL, NULL, NULL, NULL, NULL),
(101, 'PROY-0101', 'gdfsgdfsgdfsg', 'dsfggdf', 'dfsgdfsgdf', 'dfsgsdfg', '2025-07-03', '2025-08-21', 6456.00, 1, 2, NULL, NULL, NULL, '2025-07-10 22:51:55', '2025-07-10 22:51:55', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(104, 'PROY-0102', 'sdfgdsf', 'asdfasdfds', 'asfadsf', 'PROBLEMA:\nasfdsfads\n\nBENEFICIARIO DIRECTO:\ndsafasdfds\n\nSOLUCIÓN PROPUESTA:\nasdfadsfd', '2025-07-03', '2025-08-22', 6465.00, 1, 2, NULL, 28, 222, '2025-07-10 23:11:02', '2025-07-10 23:11:02', 1, 3, NULL, NULL, NULL, NULL, NULL),
(105, 'PROY-0105', 'BORRAR', 'BORRAR', 'BORRAR', 'PROBLEMA:\nBORRAR\n\nBENEFICIARIO DIRECTO:\nBORRAR\n\nSOLUCIÓN PROPUESTA:\nBORRAR', '2025-07-04', '2025-08-09', 345.00, 1, 3, NULL, 21, 272, '2025-07-10 23:13:33', '2025-07-10 23:13:33', 1, 4, NULL, NULL, NULL, NULL, NULL),
(106, 'PROY-0106', 'asfadsf', 'asdfasdfds', 'DSFGDGF', 'PROBLEMA:\nDDFSDSFG\n\nBENEFICIARIO DIRECTO:\nDSFGDGFS\n\nSOLUCIÓN PROPUESTA:\nDSFGDFS', '2025-07-03', '2025-09-26', 4334.00, 1, 2, NULL, 28, 234, '2025-07-10 23:19:43', '2025-07-10 23:19:43', 1, 2, NULL, NULL, NULL, NULL, NULL),
(107, 'PROY-0107', 'nombre', 'nombre comercial', 'decripcion', 'decripcion', '2025-07-01', '2025-09-27', 54.00, 1, 1, NULL, 19, 241, '2025-07-10 23:32:09', '2025-07-10 23:32:09', 1, 1, NULL, NULL, NULL, NULL, NULL),
(108, 'PROY-0108', 'nombre', 'comercial', 'descripcion', 'ejecutivo', '2025-06-30', '2025-08-06', 65.00, 1, 1, NULL, NULL, NULL, '2025-07-10 23:34:58', '2025-07-10 23:34:58', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(109, 'PROY-0109', 'asdfadsf', 'asdf', 'asdf', 'asdf', '2025-07-03', '2025-07-31', 34.00, 1, 3, NULL, NULL, 188, '2025-07-10 23:46:20', '2025-07-10 23:46:20', 1, 2, NULL, NULL, NULL, 2, NULL),
(110, 'PROY-0110', 'asdf', 'dfkjadflñgjdsflkgjñlskj', 'asdf', 'asdf', '2025-07-03', '2025-09-26', 454.00, 1, 2, NULL, 20, 244, '2025-07-11 00:26:47', '2025-07-11 00:26:47', 1, 3, NULL, NULL, NULL, 1, NULL),
(111, 'PROY-0111', 'asdfadfs', 'asdf', 'dsfg', 'dsfgs', '2025-07-03', '2025-08-08', 6545.00, 1, 2, NULL, NULL, 243, '2025-07-11 00:31:41', '2025-07-11 00:31:41', 1, 2, NULL, NULL, NULL, 1, NULL),
(112, 'PROY-0112', 'dfgssdfg', 'dsfgdfsg', 'sdfg', 'dsfg', '2025-07-04', '2025-08-08', 45654.00, 1, 2, NULL, NULL, 242, '2025-07-11 01:15:51', '2025-07-11 01:15:51', 1, 3, NULL, NULL, NULL, 1, NULL),
(113, 'PROY-0113', 'sdfgdgfs', 'dsgfdfg', 'sdf gsdfg sdfg sdf gdfsg sdfg', 'dfsgsdgf', '2025-07-08', '2025-07-25', 65745465.00, 1, 3, NULL, NULL, 289, '2025-07-11 02:06:48', '2025-07-12 01:36:50', 0, 3, NULL, NULL, NULL, 2, NULL),
(114, 'PROY-0114', 'dsfgdsfgdfs', NULL, 'sdfgdf', 'sdfgdf', '2025-07-01', '2025-10-01', 4445.00, 1, 3, NULL, 22, 273, '2025-07-11 02:08:44', '2025-07-11 02:08:44', 1, 3, NULL, NULL, NULL, 5, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resumen_proyecto`
--

DROP TABLE IF EXISTS `resumen_proyecto`;
CREATE TABLE `resumen_proyecto` (
  `id_resumen` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `problema` longtext NOT NULL COMMENT 'TRIAL',
  `beneficiario` longtext NOT NULL COMMENT 'TRIAL',
  `solucion_propuesta` longtext NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `resumen_proyecto`
--

INSERT INTO `resumen_proyecto` (`id_resumen`, `id_proyecto`, `problema`, `beneficiario`, `solucion_propuesta`, `created_at`, `updated_at`, `activo`, `trial687`) VALUES
(1, 87, '', '', '', '2025-07-10 01:45:46', '2025-07-10 01:45:46', 1, NULL),
(2, 88, '44444444444444444444444444444444', '444444444444444444444444', '444444444444444444444444', '2025-07-10 02:20:07', '2025-07-10 02:20:07', 1, NULL),
(3, 89, 'asdfads', 'asdfads', 'asdfas', '2025-07-10 02:23:24', '2025-07-10 02:23:24', 1, NULL),
(4, 90, 'adsf', 'asdfasd', 'asdfasdf', '2025-07-10 02:25:40', '2025-07-10 02:25:40', 1, NULL),
(5, 91, '', '', '', '2025-07-10 14:08:39', '2025-07-10 14:08:39', 1, NULL),
(6, 92, 'dgfhdhgfgfdh', 'fgdhfdhg', 'dfgh', '2025-07-10 14:14:45', '2025-07-10 14:14:45', 1, NULL),
(7, 93, '77777777', '77777777', '77777777', '2025-07-10 21:59:49', '2025-07-10 21:59:49', 1, NULL),
(8, 94, '66666666', '66666666', '66666666', '2025-07-10 22:00:49', '2025-07-10 22:00:49', 1, NULL),
(9, 97, 'dsfgdfsg', 'sdfgsdf', 'dsfgdfsg', '2025-07-10 22:26:00', '2025-07-10 22:26:00', 1, NULL),
(10, 99, 'asdfadsf', 'asdf', 'asdf', '2025-07-10 22:48:21', '2025-07-10 22:48:21', 1, NULL),
(11, 100, 'dsgfdsfg', 'dgfg', 'dsfgdfs', '2025-07-10 22:49:38', '2025-07-10 22:49:38', 1, NULL),
(12, 101, 'sdfasd', 'dsgdsf', 'dfsgds', '2025-07-10 22:51:55', '2025-07-10 22:51:55', 1, NULL),
(15, 104, 'asfdsfads', 'dsafasdfds', 'asdfadsfd', '2025-07-10 23:11:02', '2025-07-10 23:11:02', 1, NULL),
(16, 105, 'BORRAR', 'BORRAR', 'BORRAR', '2025-07-10 23:13:33', '2025-07-10 23:13:33', 1, NULL),
(17, 106, 'DDFSDSFG', 'DSFGDGFS', 'DSFGDFS', '2025-07-10 23:19:43', '2025-07-10 23:19:43', 1, NULL),
(18, 107, 'problemas', 'beneficiario', 'solucion', '2025-07-10 23:32:09', '2025-07-10 23:32:09', 1, NULL),
(19, 108, 'problema', 'beneficiario', 'solucion', '2025-07-10 23:34:58', '2025-07-10 23:34:58', 1, NULL),
(20, 109, 'asdf', 'asdf', 'asdf', '2025-07-10 23:46:20', '2025-07-10 23:46:20', 1, NULL),
(21, 110, 'asdf', 'asdf', 'asdf', '2025-07-11 00:26:47', '2025-07-11 00:26:47', 1, NULL),
(22, 111, 'dsfg', 'dsfg', 'dsfg', '2025-07-11 00:31:41', '2025-07-11 00:31:41', 1, NULL),
(23, 112, 'dsfg', 'sdfg', 'dfg', '2025-07-11 01:15:51', '2025-07-11 01:15:51', 1, NULL),
(24, 113, 'sdfgsdf', 'sdfgsdf gsdfgdfsgsdfvd', 'dfgdfsvdfs gd f', '2025-07-11 02:06:48', '2025-07-11 02:06:48', 1, NULL),
(25, 114, 'sdgdfs', 'sdfg', 'dsfg', '2025-07-11 02:08:44', '2025-07-11 02:08:44', 1, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vinculacion`
--

DROP TABLE IF EXISTS `vinculacion`;
CREATE TABLE `vinculacion` (
  `id_vinculacion` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` bigint(20) NOT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vinculacion_ods`
--

DROP TABLE IF EXISTS `vinculacion_ods`;
CREATE TABLE `vinculacion_ods` (
  `id_vinculacion_ods` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_vinculacion` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_ods` bigint(20) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vinculacion_oer`
--

DROP TABLE IF EXISTS `vinculacion_oer`;
CREATE TABLE `vinculacion_oer` (
  `id_vinculacion_oer` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_vinculacion` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_oer` bigint(20) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vinculacion_oer_aer`
--

DROP TABLE IF EXISTS `vinculacion_oer_aer`;
CREATE TABLE `vinculacion_oer_aer` (
  `id_vinculacion_oer_aer` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_vinculacion_oer` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_aer` bigint(20) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `institucion_colaboradora`
--
ALTER TABLE `institucion_colaboradora`
  ADD PRIMARY KEY (`id_institucion_colaboradora`),
  ADD KEY `fk_ic_vinculacion` (`id_vinculacion`);

--
-- Indices de la tabla `integrante`
--
ALTER TABLE `integrante`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `proyecto`
--
ALTER TABLE `proyecto`
  ADD PRIMARY KEY (`id_proyecto`),
  ADD UNIQUE KEY `proyecto_codigo_key` (`codigo`),
  ADD KEY `idx_proyecto_activo` (`activo`),
  ADD KEY `idx_proyecto_estado` (`id_estado_proyecto`),
  ADD KEY `idx_proyecto_fecha_inicio` (`fecha_inicio`),
  ADD KEY `fk_proyecto_fase` (`id_fase`),
  ADD KEY `fk_proyecto_trl` (`id_trl`),
  ADD KEY `proyecto_id_asesor_fkey` (`id_asesor`),
  ADD KEY `proyecto_id_escuela_fkey` (`id_escuela`),
  ADD KEY `proyecto_id_tipo_proyecto_fkey` (`id_tipo_proyecto`),
  ADD KEY `fk_proyecto_linea_investigacion` (`id_sublinea_investigacion`) USING BTREE;

--
-- Indices de la tabla `resumen_proyecto`
--
ALTER TABLE `resumen_proyecto`
  ADD PRIMARY KEY (`id_resumen`),
  ADD UNIQUE KEY `resumen_proyecto_id_proyecto_key` (`id_proyecto`);

--
-- Indices de la tabla `vinculacion`
--
ALTER TABLE `vinculacion`
  ADD PRIMARY KEY (`id_vinculacion`);

--
-- Indices de la tabla `vinculacion_ods`
--
ALTER TABLE `vinculacion_ods`
  ADD PRIMARY KEY (`id_vinculacion_ods`),
  ADD KEY `fk_vods_vinculacion` (`id_vinculacion`);

--
-- Indices de la tabla `vinculacion_oer`
--
ALTER TABLE `vinculacion_oer`
  ADD PRIMARY KEY (`id_vinculacion_oer`),
  ADD KEY `fk_voer_vinculacion` (`id_vinculacion`);

--
-- Indices de la tabla `vinculacion_oer_aer`
--
ALTER TABLE `vinculacion_oer_aer`
  ADD PRIMARY KEY (`id_vinculacion_oer_aer`),
  ADD KEY `fk_voeraer_voer` (`id_vinculacion_oer`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `institucion_colaboradora`
--
ALTER TABLE `institucion_colaboradora`
  MODIFY `id_institucion_colaboradora` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `integrante`
--
ALTER TABLE `integrante`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `proyecto`
--
ALTER TABLE `proyecto`
  MODIFY `id_proyecto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT de la tabla `resumen_proyecto`
--
ALTER TABLE `resumen_proyecto`
  MODIFY `id_resumen` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `vinculacion`
--
ALTER TABLE `vinculacion`
  MODIFY `id_vinculacion` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `vinculacion_ods`
--
ALTER TABLE `vinculacion_ods`
  MODIFY `id_vinculacion_ods` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `vinculacion_oer`
--
ALTER TABLE `vinculacion_oer`
  MODIFY `id_vinculacion_oer` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `vinculacion_oer_aer`
--
ALTER TABLE `vinculacion_oer_aer`
  MODIFY `id_vinculacion_oer_aer` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `institucion_colaboradora`
--
ALTER TABLE `institucion_colaboradora`
  ADD CONSTRAINT `fk_ic_vinculacion` FOREIGN KEY (`id_vinculacion`) REFERENCES `vinculacion` (`id_vinculacion`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `proyecto`
--
ALTER TABLE `proyecto`
  ADD CONSTRAINT `fk_proyecto_fase` FOREIGN KEY (`id_fase`) REFERENCES `fases_ditt` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_proyecto_trl` FOREIGN KEY (`id_trl`) REFERENCES `trl` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `proyecto_id_asesor_fkey` FOREIGN KEY (`id_asesor`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `proyecto_id_escuela_fkey` FOREIGN KEY (`id_escuela`) REFERENCES `escuela` (`id_escuela`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `proyecto_id_estado_proyecto_fkey` FOREIGN KEY (`id_estado_proyecto`) REFERENCES `estado_proyecto` (`id_estado_proyecto`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `proyecto_id_tipo_proyecto_fkey` FOREIGN KEY (`id_tipo_proyecto`) REFERENCES `tipo_proyecto` (`id_tipo_proyecto`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `resumen_proyecto`
--
ALTER TABLE `resumen_proyecto`
  ADD CONSTRAINT `resumen_proyecto_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `vinculacion_ods`
--
ALTER TABLE `vinculacion_ods`
  ADD CONSTRAINT `fk_vods_vinculacion` FOREIGN KEY (`id_vinculacion`) REFERENCES `vinculacion` (`id_vinculacion`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `vinculacion_oer`
--
ALTER TABLE `vinculacion_oer`
  ADD CONSTRAINT `fk_voer_vinculacion` FOREIGN KEY (`id_vinculacion`) REFERENCES `vinculacion` (`id_vinculacion`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `vinculacion_oer_aer`
--
ALTER TABLE `vinculacion_oer_aer`
  ADD CONSTRAINT `fk_voeraer_voer` FOREIGN KEY (`id_vinculacion_oer`) REFERENCES `vinculacion_oer` (`id_vinculacion_oer`) ON DELETE CASCADE ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
