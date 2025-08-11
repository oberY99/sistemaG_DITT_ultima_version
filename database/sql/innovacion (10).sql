-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-08-2025 a las 03:49:37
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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actividad_cati`
--

CREATE TABLE `actividad_cati` (
  `id_actividad` int(11) NOT NULL COMMENT 'TRIAL',
  `tipo_actividad` varchar(20) NOT NULL COMMENT 'TRIAL',
  `fecha` date NOT NULL COMMENT 'TRIAL',
  `cantidad_personas` int(11) DEFAULT 0 COMMENT 'TRIAL',
  `id_responsable` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actividad_formativa`
--

CREATE TABLE `actividad_formativa` (
  `id_actividad_formativa` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `tipo` varchar(50) NOT NULL DEFAULT 'Taller',
  `modalidad` varchar(50) NOT NULL DEFAULT 'Presencial',
  `fecha` date DEFAULT NULL,
  `duracion_horas` int(11) DEFAULT NULL,
  `cupos` int(11) DEFAULT NULL,
  `estado` varchar(50) NOT NULL DEFAULT 'Programado',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `actividad_formativa`
--

INSERT INTO `actividad_formativa` (`id_actividad_formativa`, `codigo`, `nombre`, `descripcion`, `tipo`, `modalidad`, `fecha`, `duracion_horas`, `cupos`, `estado`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'ACT-2025-001', 'Webinar: Tendencias en IA 2025', 'Conferencia sobre las últimas tendencias en inteligencia artificial y su aplicación en la investigación universitaria.', 'Webinar', 'Virtual', '2025-08-16', 2, 100, 'Programado', 1, '2025-08-10 01:13:25', '2025-08-10 01:13:25'),
(2, 'ACT-2025-002', 'Taller: Prototipado Rápido con Arduino', 'Sesión práctica de desarrollo de prototipos electrónicos usando Arduino y sensores.', 'Taller', 'Presencial', '2025-08-23', 4, 20, 'Programado', 1, '2025-08-10 01:13:25', '2025-08-10 01:13:25'),
(3, 'ACT-2025-003', 'Seminario: Registro de Marcas en el Perú', 'Procedimientos y requisitos para el registro de marcas ante INDECOPI.', 'Seminario', 'Presencial', '2025-08-30', 3, 50, 'Programado', 1, '2025-08-10 01:13:25', '2025-08-10 01:13:25'),
(4, 'ACT-2025-004', 'Mesa Redonda: Casos Exitosos de Transferencia', 'Experiencias de investigadores que han logrado transferir exitosamente sus tecnologías al mercado.', 'Mesa Redonda', 'Híbrido', '2025-09-06', 3, 60, 'Programado', 1, '2025-08-10 01:13:25', '2025-08-10 01:13:25'),
(5, 'ACT-2025-005', 'Workshop: Pitch para Inversionistas', 'Técnicas para presentar proyectos tecnológicos ante potenciales inversionistas y socios estratégicos.', 'Workshop', 'Presencial', '2025-09-20', 6, 25, 'Programado', 1, '2025-08-10 01:13:25', '2025-08-10 01:13:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actividad_inscripcion`
--

CREATE TABLE `actividad_inscripcion` (
  `id_actividad_inscripcion` bigint(20) UNSIGNED NOT NULL,
  `id_actividad_formativa` bigint(20) UNSIGNED NOT NULL,
  `id_persona` bigint(20) UNSIGNED DEFAULT NULL,
  `dni` varchar(12) DEFAULT NULL,
  `nombre` varchar(255) DEFAULT NULL,
  `correo` varchar(255) DEFAULT NULL,
  `estado` varchar(50) NOT NULL DEFAULT 'Inscrito',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administrativo`
--

CREATE TABLE `administrativo` (
  `id_administrativo` int(11) NOT NULL COMMENT 'TRIAL',
  `id_persona` int(11) NOT NULL COMMENT 'TRIAL',
  `id_oficina` int(11) NOT NULL COMMENT 'TRIAL',
  `id_cargo` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `administrativo`
--

INSERT INTO `administrativo` (`id_administrativo`, `id_persona`, `id_oficina`, `id_cargo`, `created_at`, `updated_at`, `activo`, `trial677`) VALUES
(3, 7226, 35, 2, '2025-06-24 10:18:56', '2025-06-24 10:18:56', 1, NULL),
(4, 7230, 20, 5, '2025-06-24 10:28:28', '2025-06-24 10:28:28', 1, NULL),
(5, 7233, 1, 5, '2025-06-24 10:31:21', '2025-06-24 10:31:21', 1, NULL),
(6, 7236, 29, 4, '2025-07-22 21:12:35', '2025-07-22 21:12:35', 1, NULL),
(7, 1, 11, 4, '2025-07-22 21:14:42', '2025-07-22 21:14:42', 1, NULL),
(8, 7237, 26, 4, '2025-07-22 21:26:15', '2025-07-22 21:26:15', 1, NULL),
(9, 7238, 57, 3, '2025-07-22 21:32:16', '2025-07-22 21:32:16', 1, NULL),
(10, 7239, 26, 2, '2025-07-22 21:34:46', '2025-07-22 21:34:46', 1, NULL),
(11, 7240, 20, 3, '2025-07-22 21:38:01', '2025-07-22 21:38:01', 1, NULL),
(12, 7241, 35, 3, '2025-07-22 21:43:01', '2025-07-22 21:43:01', 1, NULL),
(13, 7242, 20, 3, '2025-07-22 21:49:34', '2025-07-22 21:49:34', 1, NULL),
(14, 7243, 26, 4, '2025-07-22 21:52:05', '2025-07-22 21:52:05', 1, NULL),
(15, 7244, 26, 4, '2025-07-22 21:54:27', '2025-07-22 21:54:27', 1, NULL),
(16, 7245, 35, 3, '2025-07-22 22:02:33', '2025-07-22 22:02:33', 1, NULL),
(17, 7246, 20, 3, '2025-07-22 22:04:25', '2025-07-22 22:04:25', 1, NULL),
(18, 7247, 55, 4, '2025-07-22 22:49:35', '2025-07-22 22:49:35', 1, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `aer`
--

CREATE TABLE `aer` (
  `id_aer` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(100) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `oer_id` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `aer`
--

INSERT INTO `aer` (`id_aer`, `nombre`, `descripcion`, `created_at`, `updated_at`, `activo`, `oer_id`, `trial677`) VALUES
(1, 'AER.01.01', 'Ampliar el acceso oportuno y de calidad a servicios de salud.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 1, 'T'),
(2, 'AER.01.02', 'Mejorar el acceso a los servicios de salud de las gestantes y mujeres en edad fértil.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 1, 'T'),
(3, 'AER.01.03', 'Disminuir la incidencia de enfermedades en la primera infancia.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 1, 'T'),
(4, 'AER.02.01', 'Ampliar el acceso oportuno y de calidad a servicios educativos.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 2, 'T'),
(5, 'AER.02.02', 'Fortalecer la calidad docente de la educación básica regular urbano, rural y bilingües.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 2, 'T'),
(6, 'AER.02.03', 'Mejorar la calidad pedagógica en un contexto andino amazónico.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 2, 'T'),
(7, 'AER.03.01', 'Mejorar la atención oportuna a la población vulnerable.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 3, 'T'),
(8, 'AER.03.02', 'Promover la participación ciudadana de pueblos indígenas.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 3, 'T'),
(9, 'AER.04.01', 'Ampliar la cobertura de servicios básicos.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 4, 'T'),
(10, 'AER.04.02', 'Incrementar la cobertura de energía eléctrica urbana y rural.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 4, 'T'),
(11, 'AER.05.01', 'Incrementar la productividad sostenible de las cadenas productivas.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 5, 'T'),
(12, 'AER.05.02', 'Incrementar la productividad hidrobiológica en el departamento.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 5, 'T'),
(13, 'AER.05.03', 'Impulsar el desarrollo de la oferta exportable.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 5, 'T'),
(14, 'AER.05.04', 'Mejorar la calidad de la oferta turística.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 5, 'T'),
(15, 'AER.05.05', 'Promover mecanismos de economías verdes sostenibles.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 5, 'T'),
(16, 'AER.05.06', 'Promover las condiciones adecuadas para el empleo decente.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 5, 'T'),
(17, 'AER.05.07', 'Impulsar la competitividad de las MYPES.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 5, 'T'),
(18, 'AER.05.08', 'Impulsar la innovación tecnológica (I+D+i) en el departamento.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 5, 'T'),
(19, 'AER.05.09', 'Mejorar las condiciones de la red vial vecinal y departamental.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 5, 'T'),
(20, 'AER.05.10', 'Incrementar la conectividad aeroportuaria y terminales portuarios fluviales en el departamento.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 5, 'T'),
(21, 'AER.05.11', 'Promover el acceso al servicio de internet en las localidades rurales.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 5, 'T'),
(22, 'AER.06.01', 'Reducir la deforestación de bosques.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 6, 'T'),
(23, 'AER.06.02', 'Promover la recuperación de ecosistemas degradados.', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 6, 'T'),
(24, 'AER.06.03', 'Fortalecer adecuadamente el sistema de áreas de conservación natural', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 6, 'T'),
(25, 'AER.06.04', 'Aprovechar sosteniblemente los servicios ecosistémicos y la producción forestal', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 6, 'T'),
(26, 'AER.06.05', 'Fortalecer el sistema de gestión ambiental', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 6, 'T'),
(27, 'AER.06.06', 'Ampliar la cobertura de recolección y tratamiento de residuos sólidos', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 6, 'T'),
(28, 'AER.06.07', 'Mejorar la gestión integrada de recursos hídricos', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 6, 'T'),
(29, 'AER.07.01', 'Fortalecer la gestión del riesgo de desastres', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 7, 'T'),
(30, 'AER.07.02', 'Fortalecer el componente prospectivo de la gestión del riesgo de desastres', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 7, 'T'),
(31, 'AER.07.03', 'Fortalecer el componente correctivo de la gestión del riesgo de desastres', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 7, 'T'),
(32, 'AER.07.04', 'Fortalecer el componente reactivo de la gestión del riesgo de desastres', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 7, 'T'),
(33, 'AER.08.01', 'Fortalecer la capacidad de gestión de los gobiernos subnacionales', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 8, 'T'),
(34, 'AER.08.02', 'Mejorar la gestión integrada territorial', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 8, 'T'),
(35, 'AER.09.01', 'Ampliar mecanismos adecuados de seguridad ciudadana', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 9, 'T'),
(36, 'AER.09.02', 'Fortalecer alianzas participativas de seguridad ciudadana', '2025-06-09 17:01:10', '2025-06-09 17:01:10', 0, 9, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `aer_oer`
--

CREATE TABLE `aer_oer` (
  `id_oer` int(11) NOT NULL,
  `id_aer` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `areas`
--

CREATE TABLE `areas` (
  `id` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(100) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `orden` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `areas`
--

INSERT INTO `areas` (`id`, `nombre`, `descripcion`, `activo`, `orden`, `created_at`, `updated_at`, `trial677`) VALUES
(1, 'CIENCIAS DE LA SALUD', 'Área académica dedicada a la formación de profesionales en el campo de la salud humana, incluyendo medicina, enfermería, odontología, obstetricia y psicología', 1, 1, '2025-05-27 09:12:33', '2025-05-27 09:12:33', 'T'),
(2, 'CIENCIAS DE LA EDUCACIÓN, HUMANIDADES Y SOCIALES', 'Área académica que abarca la formación docente, ciencias humanas y sociales, incluyendo educación, filosofía, literatura, ciencias de la comunicación, derecho y sociología', 1, 1, '2025-05-27 09:12:33', '2025-05-27 09:12:33', 'T'),
(3, 'INGENIERÍA', 'Área académica enfocada en la formación de ingenieros en diversas especialidades como arquitectura, ingeniería civil, de sistemas e industrial', 1, 1, '2025-05-27 09:12:33', '2025-05-27 09:12:33', 'T'),
(4, 'CIENCIAS ECONÓMICAS EMPRESARIALES', 'Área académica dedicada a la formación en ciencias económicas y empresariales, incluyendo administración, economía, contabilidad, finanzas y turismo', 1, 1, '2025-05-27 09:12:33', '2025-05-27 09:12:33', 'T'),
(5, 'CIENCIA, AMBIENTE Y DESARROLLO PRODUCTIVO', 'Área académica orientada a la investigación y formación en ciencias aplicadas al ambiente y desarrollo productivo, incluyendo ingeniería agronómica, agroindustrial y medicina veterinaria', 1, 1, '2025-05-27 09:12:33', '2025-05-27 09:12:33', 'T'),
(6, 'Innovación', 'Área de Innovación', 1, 1, '2025-08-07 17:39:53', '2025-08-07 17:39:53', NULL),
(7, 'Transferencia Tecnológica', 'Área de Transferencia Tecnológica', 1, 2, '2025-08-07 17:39:53', '2025-08-07 17:39:53', NULL),
(8, 'Propiedad Intelectual', 'Área de Propiedad Intelectual', 1, 3, '2025-08-07 17:39:53', '2025-08-07 17:39:53', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `area_investigacion`
--

CREATE TABLE `area_investigacion` (
  `id_area` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(50) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `area_investigacion`
--

INSERT INTO `area_investigacion` (`id_area`, `nombre`, `descripcion`, `activo`, `trial677`) VALUES
(1, 'Ciencias Naturales', 'Estudio de fenomenos naturales', 1, 'T'),
(2, 'Ingenieria de Tecnologia', 'Desarrollo de soluciones tecnológicas', 1, 'T'),
(3, 'Ciencias Sociales', 'Investigación en salud y medicina', 1, 'T'),
(4, 'Ciencias de la Salud', 'Investigación en salud y medicina', 1, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asesor`
--

CREATE TABLE `asesor` (
  `asesor_id` int(11) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `id_persona` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `id_institucion` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `id_colaboracion` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT NULL COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT NULL COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria_proyecto`
--

CREATE TABLE `auditoria_proyecto` (
  `id_auditoria` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `tipo_evento` varchar(10) NOT NULL COMMENT 'TRIAL',
  `id_usuario` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `datos_anteriores` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'TRIAL',
  `datos_nuevos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL COMMENT 'TRIAL',
  `value` longtext NOT NULL COMMENT 'TRIAL',
  `expiration` int(11) NOT NULL COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL COMMENT 'TRIAL',
  `owner` varchar(255) NOT NULL COMMENT 'TRIAL',
  `expiration` int(11) NOT NULL COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargo`
--

CREATE TABLE `cargo` (
  `id_cargo` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre_cargo` varchar(50) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `nivel_jerarquico` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `cargo`
--

INSERT INTO `cargo` (`id_cargo`, `nombre_cargo`, `descripcion`, `nivel_jerarquico`, `activo`, `trial677`) VALUES
(1, 'Director', 'Lidera una unidad organizativa', 1, 1, 'T'),
(2, 'Coordinador', 'Coordina proyectos o actividades', 2, 1, 'T'),
(3, 'Analista', 'Analiza datos o procesos', 3, 1, 'T'),
(4, 'Asistente', 'Apoyo en tareas administrativas', 4, 1, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargo_administrativo`
--

CREATE TABLE `cargo_administrativo` (
  `id_cargo` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cargo_administrativo`
--

INSERT INTO `cargo_administrativo` (`id_cargo`, `nombre`) VALUES
(5, 'Asistente'),
(3, 'Coordinador'),
(1, 'Encargado'),
(2, 'Jefe'),
(4, 'Secretario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria_indicador`
--

CREATE TABLE `categoria_indicador` (
  `id_categoria_indicador` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre_categoria` varchar(50) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `codigo` varchar(10) DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `categoria_indicador`
--

INSERT INTO `categoria_indicador` (`id_categoria_indicador`, `nombre_categoria`, `descripcion`, `codigo`, `activo`, `trial681`) VALUES
(1, 'Productividad', 'Resultados de proyectos', 'PROD', 1, 'T'),
(2, 'Impacto', 'Impacto social o económico', 'IMP', 1, 'T'),
(3, 'Eficiencia', 'Optimización de recursos', 'EFI', 1, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `colaboracion`
--

CREATE TABLE `colaboracion` (
  `id_colaboracion` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre_instituciones_privadas` longtext DEFAULT NULL COMMENT 'TRIAL',
  `representante_instituciones_privadas` varchar(255) DEFAULT NULL COMMENT 'TRIAL',
  `nombre_instituciones_publicas` longtext DEFAULT NULL COMMENT 'TRIAL',
  `representante_instituciones_publicas` varchar(255) DEFAULT NULL COMMENT 'TRIAL',
  `nombre_instituciones_sin_fines_lucro` longtext DEFAULT NULL COMMENT 'TRIAL',
  `representante_instituciones_sin_fines_lucro` varchar(255) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `id_persona` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `colaboraciones`
--

CREATE TABLE `colaboraciones` (
  `id` int(11) NOT NULL COMMENT 'TRIAL',
  `proyecto_id` int(11) NOT NULL COMMENT 'TRIAL',
  `titulo_acuerdos_colaboracion` varchar(400) DEFAULT NULL COMMENT 'TRIAL',
  `tipo_acuerdo_colaboracion` varchar(200) DEFAULT NULL COMMENT 'TRIAL',
  `fecha_acuerdo` date DEFAULT NULL COMMENT 'TRIAL',
  `estado_colaboracion` varchar(50) DEFAULT 'activa' COMMENT 'TRIAL',
  `descripcion_colaboracion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios`
--

CREATE TABLE `comentarios` (
  `id_comentario` int(11) NOT NULL COMMENT 'TRIAL',
  `id_entidad` int(11) NOT NULL COMMENT 'TRIAL',
  `tipo_entidad` varchar(50) NOT NULL COMMENT 'TRIAL',
  `id_persona` int(11) NOT NULL COMMENT 'TRIAL',
  `comentario` longtext NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultoria_asesoramiento`
--

CREATE TABLE `consultoria_asesoramiento` (
  `id` int(11) NOT NULL COMMENT 'TRIAL',
  `proyecto_id` int(11) NOT NULL COMMENT 'TRIAL',
  `consultoria_asesoramiento` longtext DEFAULT NULL COMMENT 'TRIAL',
  `tipo_consultoria` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `cliente_empresa` varchar(200) DEFAULT NULL COMMENT 'TRIAL',
  `valor_consultoria` decimal(10,2) DEFAULT NULL COMMENT 'TRIAL',
  `estado_consultoria` varchar(50) DEFAULT 'pendiente' COMMENT 'TRIAL',
  `fecha_consultoria` date DEFAULT NULL COMMENT 'TRIAL',
  `duracion_consultoria` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `resultados_obtenidos` longtext DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contratos_transferencia`
--

CREATE TABLE `contratos_transferencia` (
  `id` int(11) NOT NULL,
  `id_transferencia` int(11) NOT NULL,
  `id_tipo_contrato` int(11) DEFAULT NULL,
  `numero_contrato` varchar(50) DEFAULT NULL,
  `objeto_contrato` text DEFAULT NULL,
  `fecha_firma` date DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `valor_economico` decimal(12,2) DEFAULT 0.00,
  `condiciones_pago` text DEFAULT NULL,
  `confidencialidad` text DEFAULT NULL,
  `id_documento_adjunto` int(11) DEFAULT NULL,
  `estado` enum('Borrador','Firmado','Vigente','Finalizado','Cancelado') DEFAULT 'Borrador',
  `creado_por` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Contratos asociados a una transferencia tecnológica.';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `convenio`
--

CREATE TABLE `convenio` (
  `id_convenio` int(11) NOT NULL COMMENT 'TRIAL',
  `codigo` varchar(20) NOT NULL COMMENT 'TRIAL',
  `nombre_entidad` varchar(100) NOT NULL COMMENT 'TRIAL',
  `tipo_entidad` varchar(12) DEFAULT NULL COMMENT 'TRIAL',
  `tipo_convenio` varchar(12) NOT NULL COMMENT 'TRIAL',
  `fecha_inicio` date NOT NULL COMMENT 'TRIAL',
  `fecha_fin` date DEFAULT NULL COMMENT 'TRIAL',
  `objetivos` longtext DEFAULT NULL COMMENT 'TRIAL',
  `contacto_nombre` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `contacto_email` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `contacto_telefono` varchar(20) DEFAULT NULL COMMENT 'TRIAL',
  `estado` varchar(14) NOT NULL COMMENT 'TRIAL',
  `id_responsable_interno` int(11) NOT NULL COMMENT 'TRIAL',
  `id_documento` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `criterio_evaluacion`
--

CREATE TABLE `criterio_evaluacion` (
  `id_criterio_evaluacion` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(100) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `puntaje_maximo` decimal(5,2) NOT NULL COMMENT 'TRIAL',
  `ponderacion` decimal(5,2) DEFAULT 1.00 COMMENT 'TRIAL',
  `orden` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `id_evento` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cumplimiento`
--

CREATE TABLE `cumplimiento` (
  `id` int(11) NOT NULL,
  `id_proyecto_subvencionado` varchar(50) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` enum('Pendiente','En Progreso','Completado','Retrasado') DEFAULT 'Pendiente',
  `prioridad` enum('Baja','Media','Alta','Crítica') DEFAULT 'Media',
  `fecha_inicio` date DEFAULT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `fecha_completado` date DEFAULT NULL,
  `porcentaje_avance` decimal(5,2) DEFAULT 0.00,
  `observaciones` text DEFAULT NULL,
  `riesgos_identificados` text DEFAULT NULL,
  `acciones_correctivas` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cumplimiento`
--

INSERT INTO `cumplimiento` (`id`, `id_proyecto_subvencionado`, `titulo`, `descripcion`, `estado`, `prioridad`, `fecha_inicio`, `fecha_vencimiento`, `fecha_completado`, `porcentaje_avance`, `observaciones`, `riesgos_identificados`, `acciones_correctivas`, `created_at`, `updated_at`) VALUES
(2, '143', 'CONCUROS 5G 2025', NULL, 'En Progreso', 'Media', '2025-08-03', '2025-08-12', NULL, 2.00, NULL, NULL, NULL, '2025-08-08 21:06:01', '2025-08-08 21:06:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `curso`
--

CREATE TABLE `curso` (
  `id_curso` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `modalidad` varchar(50) NOT NULL DEFAULT 'Presencial',
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `duracion_horas` int(11) DEFAULT NULL,
  `cupos` int(11) DEFAULT NULL,
  `estado` varchar(50) NOT NULL DEFAULT 'Programado',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `curso`
--

INSERT INTO `curso` (`id_curso`, `codigo`, `nombre`, `descripcion`, `modalidad`, `fecha_inicio`, `fecha_fin`, `duracion_horas`, `cupos`, `estado`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'CUR-2025-001', 'Design Thinking para Innovación', 'Metodología centrada en el usuario para el desarrollo de soluciones innovadoras. Incluye técnicas de empatía, definición, ideación, prototipado y testeo.', 'Presencial', '2025-08-23', '2025-09-06', 40, 25, 'Programado', 1, '2025-08-10 01:10:57', '2025-08-10 01:10:57'),
(2, 'CUR-2025-002', 'Metodologías Ágiles para Proyectos de Innovación', 'Scrum, Kanban y Lean Startup aplicados a proyectos de investigación e innovación tecnológica.', 'Virtual', '2025-08-30', '2025-09-13', 32, 30, 'Programado', 1, '2025-08-10 01:10:57', '2025-08-10 01:10:57'),
(3, 'CUR-2025-003', 'Validación de Modelos de Negocio', 'Canvas de modelo de negocio, validación de hipótesis y desarrollo de propuestas de valor sostenibles.', 'Híbrido', '2025-09-09', '2025-09-23', 24, 20, 'Programado', 1, '2025-08-10 01:10:57', '2025-08-10 01:10:57'),
(4, 'CUR-2025-004', 'Fundamentos de Propiedad Intelectual', 'Introducción a patentes, marcas, derechos de autor y secretos comerciales. Marco legal nacional e internacional.', 'Presencial', '2025-08-16', '2025-08-23', 20, 40, 'Programado', 1, '2025-08-10 01:10:57', '2025-08-10 01:10:57'),
(5, 'CUR-2025-005', 'Redacción de Divulgaciones de Invención (DOI)', 'Taller práctico para redactar divulgaciones técnicas y evaluaciones de patentabilidad.', 'Presencial', '2025-09-06', '2025-09-13', 16, 15, 'Programado', 1, '2025-08-10 01:10:57', '2025-08-10 01:10:57'),
(6, 'CUR-2025-006', 'Búsqueda y Análisis de Patentes', 'Herramientas y técnicas para búsquedas de estado del arte, análisis de patentabilidad y vigilancia tecnológica.', 'Virtual', '2025-09-20', '2025-09-27', 12, 35, 'Programado', 1, '2025-08-10 01:10:57', '2025-08-10 01:10:57'),
(7, 'CUR-2025-007', 'Design Thinking para Innovación', 'Metodología centrada en el usuario para el desarrollo de soluciones innovadoras. Incluye técnicas de empatía, definición, ideación, prototipado y testeo.', 'Presencial', '2025-08-23', '2025-09-06', 40, 25, 'Programado', 1, '2025-08-10 01:13:25', '2025-08-10 01:13:25'),
(8, 'CUR-2025-008', 'Metodologías Ágiles para Proyectos de Innovación', 'Scrum, Kanban y Lean Startup aplicados a proyectos de investigación e innovación tecnológica.', 'Virtual', '2025-08-30', '2025-09-13', 32, 30, 'Programado', 1, '2025-08-10 01:13:25', '2025-08-10 01:13:25'),
(9, 'CUR-2025-009', 'Validación de Modelos de Negocio', 'Canvas de modelo de negocio, validación de hipótesis y desarrollo de propuestas de valor sostenibles.', 'Híbrido', '2025-09-09', '2025-09-23', 24, 20, 'Programado', 1, '2025-08-10 01:13:25', '2025-08-10 01:13:25'),
(10, 'CUR-2025-010', 'Fundamentos de Propiedad Intelectual', 'Introducción a patentes, marcas, derechos de autor y secretos comerciales. Marco legal nacional e internacional.', 'Presencial', '2025-08-16', '2025-08-23', 20, 40, 'Programado', 1, '2025-08-10 01:13:25', '2025-08-10 01:13:25'),
(11, 'CUR-2025-011', 'Redacción de Divulgaciones de Invención (DOI)', 'Taller práctico para redactar divulgaciones técnicas y evaluaciones de patentabilidad.', 'Presencial', '2025-09-06', '2025-09-13', 16, 15, 'Programado', 1, '2025-08-10 01:13:25', '2025-08-10 01:13:25'),
(12, 'CUR-2025-012', 'Búsqueda y Análisis de Patentes', 'Herramientas y técnicas para búsquedas de estado del arte, análisis de patentabilidad y vigilancia tecnológica.', 'Virtual', '2025-09-20', '2025-09-27', 12, 35, 'Programado', 1, '2025-08-10 01:13:25', '2025-08-10 01:13:25'),
(13, 'CUR-2025-013', 'Negociación de Licencias Tecnológicas', 'Estrategias y técnicas para la negociación efectiva de contratos de licencia y transferencia de tecnología.', 'Presencial', '2025-09-13', '2025-09-20', 18, 20, 'Programado', 1, '2025-08-10 01:13:25', '2025-08-10 01:13:25'),
(14, 'CUR-2025-014', 'Creación y Gestión de Spin-Offs', 'Desde la idea hasta la empresa: constitución legal, financiación, gestión y escalamiento de spin-offs universitarios.', 'Híbrido', '2025-10-04', '2025-10-25', 36, 15, 'Programado', 1, '2025-08-10 01:13:25', '2025-08-10 01:13:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `curso_inscripcion`
--

CREATE TABLE `curso_inscripcion` (
  `id_curso_inscripcion` bigint(20) UNSIGNED NOT NULL,
  `id_curso` bigint(20) UNSIGNED NOT NULL,
  `id_persona` bigint(20) UNSIGNED DEFAULT NULL,
  `dni` varchar(12) DEFAULT NULL,
  `nombre` varchar(255) DEFAULT NULL,
  `correo` varchar(255) DEFAULT NULL,
  `estado` varchar(50) NOT NULL DEFAULT 'Inscrito',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_evaluacion`
--

CREATE TABLE `detalle_evaluacion` (
  `id_detalle_evaluacion` int(11) NOT NULL COMMENT 'TRIAL',
  `id_evaluacion` int(11) NOT NULL COMMENT 'TRIAL',
  `id_criterio_evaluacion` int(11) NOT NULL COMMENT 'TRIAL',
  `puntaje` decimal(5,2) NOT NULL COMMENT 'TRIAL',
  `comentario` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `docente_escuela`
--

CREATE TABLE `docente_escuela` (
  `id_docente_escuela` int(11) NOT NULL COMMENT 'TRIAL',
  `id_escuela` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `id_persona` int(11) NOT NULL COMMENT 'TRIAL',
  `correo_inst` varchar(50) DEFAULT NULL COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documento`
--

CREATE TABLE `documento` (
  `id_documento` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(100) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `url_archivo` varchar(255) NOT NULL COMMENT 'TRIAL',
  `tamano_kb` bigint(20) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `id_persona_subio` int(11) NOT NULL COMMENT 'TRIAL',
  `id_tipo_docum` int(11) NOT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `escuela`
--

CREATE TABLE `escuela` (
  `id_escuela` int(11) NOT NULL COMMENT 'TRIAL',
  `codigo` varchar(10) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(100) NOT NULL COMMENT 'TRIAL',
  `abreviatura` varchar(10) DEFAULT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `id_director` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `id_facultad` int(11) NOT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `id_areas` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `escuela`
--

INSERT INTO `escuela` (`id_escuela`, `codigo`, `nombre`, `abreviatura`, `descripcion`, `id_director`, `created_at`, `updated_at`, `id_facultad`, `activo`, `id_areas`, `trial681`) VALUES
(3, 'P18', 'Enfermería', 'ENF', 'Escuela Profesional de Enfermería', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 16, 1, 1, 'T'),
(4, 'P23', 'Medicina Humana', 'MH', 'Escuela Profesional de Medicina Humana', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 6, 1, 1, 'T'),
(5, 'P24', 'Odontología', 'ODO', 'Escuela Profesional de Odontología', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 6, 1, 1, 'T'),
(6, 'P26', 'Obstetricia', 'OBS', 'Escuela Profesional de Obstetricia', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 10, 1, 1, 'T'),
(7, 'P27', 'Psicología', 'PSI', 'Escuela Profesional de Psicología', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 9, 1, 1, 'T'),
(8, 'P06', 'Educación Física', 'EF', 'Escuela Profesional de Educación Física', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 14, 1, 2, 'T'),
(9, 'P07', 'Educación Inicial', 'EI', 'Escuela Profesional de Educación Inicial', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 14, 1, 2, 'T'),
(10, 'P08', 'Educación Primaria', 'EP', 'Escuela Profesional de Educación Primaria', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 14, 1, 2, 'T'),
(11, 'P09', 'Biología, Química y Ciencias del Ambiente', 'BQCA', 'Escuela Profesional de Biología, Química y Ciencias del Ambiente', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 2, 1, 5, 'T'),
(12, 'P10', 'Ciencias Histórico Sociales y Geográficas', 'CHSG', 'Escuela Profesional de Ciencias Histórico Sociales y Geográficas', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 14, 1, 2, 'T'),
(13, 'P11', 'Filosofía, Psicología y Ciencias Sociales', 'FPCS', 'Escuela Profesional de Filosofía, Psicología y Ciencias Sociales', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 14, 1, 2, 'T'),
(14, 'P12', 'Lengua y Literatura', 'LL', 'Escuela Profesional de Lengua y Literatura', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 14, 1, 2, 'T'),
(15, 'P13', 'Matemática y Física', 'MF', 'Escuela Profesional de Matemática y Física', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 2, 1, 5, 'T'),
(16, 'P15', 'Ciencias de la Comunicación Social', 'CCS', 'Escuela Profesional de Ciencias de la Comunicación Social', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 4, 1, 2, 'T'),
(17, 'P16', 'Sociología', 'SOC', 'Escuela Profesional de Sociología', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 4, 1, 2, 'T'),
(18, 'P17', 'Derecho y Ciencias Políticas', 'DCP', 'Escuela Profesional de Derecho y Ciencias Políticas', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 12, 1, 2, 'T'),
(19, 'P19', 'Arquitectura', 'ARQ', 'Escuela Profesional de Arquitectura', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 13, 1, 3, 'T'),
(20, 'P20', 'Ingeniería Civil', 'IC', 'Escuela Profesional de Ingeniería Civil', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 13, 1, 3, 'T'),
(21, 'P21', 'Ingeniería de Sistemas', 'IS', 'Escuela Profesional de Ingeniería de Sistemas', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 11, 1, 3, 'T'),
(22, 'P22', 'Ingeniería Industrial', 'II', 'Escuela Profesional de Ingeniería Industrial', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 11, 1, 3, 'T'),
(23, 'P01', 'Ciencias Administrativas', 'CA', 'Escuela Profesional de Ciencias Administrativas', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 3, 1, 4, 'T'),
(24, 'P02', 'Turismo y Hotelería', 'TH', 'Escuela Profesional de Turismo y Hotelería', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 3, 1, 4, 'T'),
(25, 'P05', 'Ciencias Contables y Financieras', 'CCF', 'Escuela Profesional de Ciencias Contables y Financieras', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 15, 1, 4, 'T'),
(26, 'P14', 'Economía', 'ECO', 'Escuela Profesional de Economía', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 7, 1, 4, 'T'),
(27, 'P03', 'Ingeniería Agronómica', 'IA', 'Escuela Profesional de Ingeniería Agronómica', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 5, 1, 3, 'T'),
(28, 'P04', 'Ingeniería Agroindustrial', 'IAI', 'Escuela Profesional de Ingeniería Agroindustrial', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 5, 1, 3, 'T'),
(29, 'P25', 'Medicina Veterinaria', 'MV', 'Escuela Profesional de Medicina Veterinaria', NULL, '2025-05-27 09:12:33', '2025-06-10 10:51:36', 8, 1, 1, 'T'),
(30, 'EIS', 'Escuela de Ingeniería de Sistemas e Informática', 'EIS', 'Escuela Profesional de Ingeniería de Sistemas e Informática', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(31, 'EII', 'Escuela de Ingeniería Industrial', 'EII', 'Escuela Profesional de Ingeniería Industrial', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(32, 'EIC', 'Escuela de Ingeniería Civil', 'EIC', 'Escuela Profesional de Ingeniería Civil', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(33, 'EIE', 'Escuela de Ingeniería Electrónica', 'EIE', 'Escuela Profesional de Ingeniería Electrónica', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(34, 'EAR', 'Escuela de Arquitectura', 'EAR', 'Escuela Profesional de Arquitectura', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(35, 'EAD', 'Escuela de Administración', 'EAD', 'Escuela Profesional de Administración', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(36, 'ECO', 'Escuela de Contabilidad', 'ECO', 'Escuela Profesional de Contabilidad', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(37, 'EEC', 'Escuela de Economía', 'EEC', 'Escuela Profesional de Economía', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(38, 'EDE', 'Escuela de Derecho', 'EDE', 'Escuela Profesional de Derecho', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(39, 'EPS', 'Escuela de Psicología', 'EPS', 'Escuela Profesional de Psicología', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(40, 'EED', 'Escuela de Educación', 'EED', 'Escuela Profesional de Educación', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(41, 'EEN', 'Escuela de Enfermería', 'EEN', 'Escuela Profesional de Enfermería', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(42, 'EME', 'Escuela de Medicina', 'EME', 'Escuela Profesional de Medicina', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(43, 'EOD', 'Escuela de Odontología', 'EOD', 'Escuela Profesional de Odontología', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL),
(44, 'EAG', 'Escuela de Agronomía', 'EAG', 'Escuela Profesional de Agronomía', NULL, '2025-08-07 17:39:53', '2025-08-07 17:39:53', 1, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados_desarrollo`
--

CREATE TABLE `estados_desarrollo` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estados_desarrollo`
--

INSERT INTO `estados_desarrollo` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Idea', '2025-08-07 08:43:04', '2025-08-07 08:43:04'),
(2, 'Prototipo', '2025-08-07 08:43:04', '2025-08-07 08:43:04'),
(3, 'Producto', '2025-08-07 08:43:04', '2025-08-07 08:43:04'),
(4, 'Comercialización', '2025-08-07 08:43:04', '2025-08-07 08:43:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados_spin_off`
--

CREATE TABLE `estados_spin_off` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `orden` int(11) NOT NULL DEFAULT 0,
  `color_badge` varchar(255) NOT NULL DEFAULT 'secondary',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estados_spin_off`
--

INSERT INTO `estados_spin_off` (`id`, `nombre`, `descripcion`, `orden`, `color_badge`, `created_at`, `updated_at`) VALUES
(1, 'Idea', 'Fase inicial de concepción del modelo de negocio.', 1, 'light text-dark', '2025-08-07 09:44:33', '2025-08-07 09:44:33'),
(2, 'Prototipo', 'Desarrollo de un producto mínimo viable (MVP).', 2, 'info', '2025-08-07 09:44:33', '2025-08-07 09:44:33'),
(3, 'Validación', 'Validación del producto y modelo de negocio en el mercado.', 3, 'primary', '2025-08-07 09:44:33', '2025-08-07 09:44:33'),
(4, 'Constitución', 'Proceso de formalización legal de la empresa.', 4, 'warning text-dark', '2025-08-07 09:44:33', '2025-08-07 09:44:33'),
(5, 'Operación', 'La empresa está operando y generando ventas iniciales.', 5, 'success', '2025-08-07 09:44:33', '2025-08-07 09:44:33'),
(6, 'Escalamiento', 'Crecimiento acelerado en mercado y operaciones.', 6, 'purple', '2025-08-07 09:44:33', '2025-08-07 09:44:33'),
(7, 'Consolidado', 'Empresa madura con posición estable en el mercado.', 7, 'dark', '2025-08-07 09:44:33', '2025-08-07 09:44:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados_transferencia`
--

CREATE TABLE `estados_transferencia` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estados_transferencia`
--

INSERT INTO `estados_transferencia` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Borrador', '2025-08-07 08:43:04', '2025-08-07 08:43:04'),
(2, 'En Revisión', '2025-08-07 08:43:04', '2025-08-07 08:43:04'),
(3, 'Aprobada', '2025-08-07 08:43:04', '2025-08-07 08:43:04'),
(4, 'Activa', '2025-08-07 08:43:04', '2025-08-07 08:43:04'),
(5, 'Finalizada', '2025-08-07 08:43:04', '2025-08-07 08:43:04'),
(6, 'Cancelada', '2025-08-07 08:43:04', '2025-08-07 08:43:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_proyecto`
--

CREATE TABLE `estado_proyecto` (
  `id_estado_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(30) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `color` varchar(20) DEFAULT NULL,
  `color_hex` varchar(7) DEFAULT NULL COMMENT 'TRIAL',
  `requiere_revision` tinyint(1) DEFAULT 0 COMMENT 'TRIAL',
  `orden` int(11) NOT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `estado_proyecto`
--

INSERT INTO `estado_proyecto` (`id_estado_proyecto`, `nombre`, `descripcion`, `color`, `color_hex`, `requiere_revision`, `orden`, `activo`, `trial681`, `created_at`, `updated_at`) VALUES
(1, 'Iniciado', 'Proyecto recién creado', NULL, '#00FF00', 0, 1, 1, 'T', NULL, NULL),
(2, 'En Progreso', 'Proyecto en desarrollo', NULL, '#FFFF00', 0, 2, 1, 'T', NULL, NULL),
(3, 'En Revisión', 'Proyecto bajo evaluación', NULL, '#FF0000', 1, 3, 1, 'T', NULL, NULL),
(4, 'Finalizado', 'Proyecto completado exitosamente', '#28a745', '#0000FF', 0, 4, 1, 'T', '2025-08-07 22:39:53', '2025-08-07 22:39:53'),
(5, 'En Planificación', 'Proyecto en etapa de planificación inicial', '#ffc107', NULL, 0, 1, 1, NULL, '2025-08-07 22:39:53', '2025-08-07 22:39:53'),
(6, 'En Desarrollo', 'Proyecto en fase de desarrollo', '#007bff', NULL, 0, 2, 1, NULL, '2025-08-07 22:39:53', '2025-08-07 22:39:53'),
(7, 'En Pruebas', 'Proyecto en fase de pruebas y validación', '#fd7e14', NULL, 0, 3, 1, NULL, '2025-08-07 22:39:53', '2025-08-07 22:39:53'),
(8, 'Suspendido', 'Proyecto temporalmente suspendido', '#6c757d', NULL, 0, 5, 1, NULL, '2025-08-07 22:39:53', '2025-08-07 22:39:53'),
(9, 'Cancelado', 'Proyecto cancelado', '#dc3545', NULL, 0, 6, 1, NULL, '2025-08-07 22:39:53', '2025-08-07 22:39:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiante`
--

CREATE TABLE `estudiante` (
  `id_estudiante` int(11) NOT NULL COMMENT 'TRIAL',
  `codigo` char(10) NOT NULL COMMENT 'TRIAL',
  `id_persona` int(11) NOT NULL COMMENT 'TRIAL',
  `id_escuela` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `estado` varchar(10) DEFAULT 'Activo' COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `correo_inst` varchar(50) DEFAULT NULL COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluacion`
--

CREATE TABLE `evaluacion` (
  `id_evaluacion` int(11) NOT NULL COMMENT 'TRIAL',
  `id_jurado_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `puntaje_total` decimal(5,2) DEFAULT NULL COMMENT 'TRIAL',
  `observaciones` longtext DEFAULT NULL COMMENT 'TRIAL',
  `estado` varchar(10) DEFAULT 'Pendiente' COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `tipo_evaluacion` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluaciones_trl`
--

CREATE TABLE `evaluaciones_trl` (
  `id_evaluacion_trl` bigint(20) UNSIGNED NOT NULL,
  `id_transferencia` bigint(20) UNSIGNED NOT NULL,
  `nivel_trl_anterior` int(11) DEFAULT NULL,
  `nivel_trl_actual` int(11) NOT NULL,
  `fecha_evaluacion` date NOT NULL,
  `evaluado_por` bigint(20) UNSIGNED NOT NULL,
  `justificacion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `evidencias` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `observaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recomendaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proxima_evaluacion` date DEFAULT NULL,
  `aprobado` tinyint(1) NOT NULL DEFAULT 0,
  `aprobado_por` bigint(20) UNSIGNED DEFAULT NULL,
  `fecha_aprobacion` datetime DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `trial677` char(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluacion_transferencia`
--

CREATE TABLE `evaluacion_transferencia` (
  `id` int(11) NOT NULL COMMENT 'TRIAL',
  `proyecto_id` int(11) NOT NULL COMMENT 'TRIAL',
  `evaluacion_potencial_transferencia_tecnologica` longtext DEFAULT NULL COMMENT 'TRIAL',
  `evaluacion_nivel_transferencia_tecnologica` longtext DEFAULT NULL COMMENT 'TRIAL',
  `evaluacion_potencial_patente` longtext DEFAULT NULL COMMENT 'TRIAL',
  `tipo_evaluacion` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evento`
--

CREATE TABLE `evento` (
  `id_evento` int(11) NOT NULL COMMENT 'TRIAL',
  `codigo` varchar(10) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(100) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `fecha_inicio` datetime NOT NULL COMMENT 'TRIAL',
  `fecha_fin` datetime NOT NULL COMMENT 'TRIAL',
  `ubicacion` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `cupo_max` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `inscritos_actual` int(11) DEFAULT 0 COMMENT 'TRIAL',
  `id_tipo_evento` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `url_imagen` varchar(255) DEFAULT NULL COMMENT 'TRIAL',
  `id_responsable` int(11) NOT NULL COMMENT 'TRIAL',
  `estado` varchar(12) DEFAULT 'Programado' COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `evento`
--

INSERT INTO `evento` (`id_evento`, `codigo`, `nombre`, `descripcion`, `fecha_inicio`, `fecha_fin`, `ubicacion`, `cupo_max`, `inscritos_actual`, `id_tipo_evento`, `url_imagen`, `id_responsable`, `estado`, `created_at`, `updated_at`, `trial681`) VALUES
(1, 'E001', 'Feria de Innovación 2025', 'Descripción', '2025-06-01 09:00:00', '2025-06-03 18:00:00', 'Lugar', 100, 0, 1, 'http://example.com/imagen.jpg', 1, 'Programado', '2025-05-27 09:14:08', '2025-05-27 09:14:08', 'T'),
(2, 'E002', 'Congreso Académico 2025', 'Descripción', '2025-07-01 09:00:00', '2025-07-02 18:00:00', 'Lugar', 200, 0, 2, 'http://example.com/imagen.jpg', 2, 'Programado', '2025-05-27 09:14:08', '2025-05-27 09:14:08', 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `externo_empresa`
--

CREATE TABLE `externo_empresa` (
  `id_externo` int(11) NOT NULL,
  `id_persona` int(11) NOT NULL,
  `institucion` varchar(100) NOT NULL,
  `cargo` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facultad`
--

CREATE TABLE `facultad` (
  `id_facultad` int(11) NOT NULL COMMENT 'TRIAL',
  `codigo` varchar(10) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(100) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `facultad`
--

INSERT INTO `facultad` (`id_facultad`, `codigo`, `nombre`, `descripcion`, `created_at`, `updated_at`, `activo`, `trial677`) VALUES
(1, 'F001', 'Facultad de Ingeniería', 'Facultad de Ingeniería', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(2, 'F002', 'Facultad de Ciencias', 'Facultad de Ciencias', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(3, 'F003', 'Facultad de Ciencias Administrativas y Turismo', 'Formar líderes responsables en ciencias administrativas y turismo con excelencia académica en investigación formativa', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(4, 'F004', 'Facultad de Ciencias Sociales', 'Generar y difundir conocimiento científico, tecnológico y humanístico, formando profesionales e investigadores líderes', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(5, 'F005', 'Facultad de Ciencias Agrarias', 'Formar ingenieros agrónomos y agroindustriales innovadores, emprendedores en ciencia, con enfoque integral', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(6, 'F006', 'Facultad de Medicina', 'Somos una facultad que genera y difunde conocimiento científico, tecnológico y humanístico en medicina humana y odontología', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(7, 'F007', 'Facultad de Economía', 'Somos una comunidad académica en proceso de acreditación. dedicada a la generación de conocimientos', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(8, 'F008', 'Facultad de Medicina Veterinaria y Zootecnia', 'Formar profesionales médicos veterinarios competitivos, con principios y valores humanísticos', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(9, 'F009', 'Facultad de Psicología', 'Formamos psicólogos, incorporando estrategias actualizadas con bases científica', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(10, 'F010', 'Facultad de Obstetricia', 'Brindar formación científica y humanística a los estudiantes de obstetricia con valores éticos', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(11, 'F011', 'Facultad de Ingeniería Industrial, de Sistemas y Mecatrónica', 'Somos una facultad de ingeniería industrial, de sistemas y mecatrónica, formadora de profesionales con alta competencia', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(12, 'F012', 'Facultad de Derecho y Ciencias Políticas', 'Brindar formación profesional científica, tecnológica, humanística, ética', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(13, 'F013', 'Facultad de Ingeniería Civil y Arquitectura', 'Formar profesionales científicos, tecnológicos y humanistas en los estudiantes de ingeniería civil encargada de proyectar', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(14, 'F014', 'Facultad de Ciencias de la Educación', 'Somos una facultad formadora de profesionales de calidad en la educación, generadora', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(15, 'F015', 'Facultad de Ciencias Contables y Financieras', 'Generar y difundir conocimientos científicos, tecnológicos, humanístico y brindar formación profesional', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T'),
(16, 'F016', 'Facultad de Enfermería', 'Somos una facultad formadora de profesionales de enfermería competitivos en el cuidad humano de la persona', '2025-05-27 09:12:13', '2025-05-27 09:12:13', 1, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) NOT NULL COMMENT 'TRIAL',
  `uuid` varchar(255) NOT NULL COMMENT 'TRIAL',
  `connection` longtext NOT NULL COMMENT 'TRIAL',
  `queue` longtext NOT NULL COMMENT 'TRIAL',
  `payload` longtext NOT NULL COMMENT 'TRIAL',
  `exception` longtext NOT NULL COMMENT 'TRIAL',
  `failed_at` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fases_ditt`
--

CREATE TABLE `fases_ditt` (
  `id` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(255) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT NULL COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT NULL COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `fases_ditt`
--

INSERT INTO `fases_ditt` (`id`, `nombre`, `descripcion`, `created_at`, `updated_at`, `trial677`) VALUES
(1, 'Innovación', 'Unidad de innovación', '2025-06-18 17:15:07', '2025-06-18 17:15:07', 'T'),
(2, 'Transferencia', 'Unidad de transferencia', '2025-06-18 17:15:07', '2025-06-18 17:15:07', 'T'),
(3, 'Propiedad intelectual', 'Unidad de propiedad intelectual', '2025-06-18 17:15:07', '2025-06-18 17:15:07', 'T'),
(4, 'Incubadora', 'Dirección de incubadora de empresas', '2025-06-18 17:15:07', '2025-06-18 17:15:07', 'T'),
(5, 'Investigación', 'Dirección de investigación', '2025-06-18 17:15:07', '2025-06-18 17:15:07', 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `genero`
--

CREATE TABLE `genero` (
  `id_genero` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(20) NOT NULL COMMENT 'TRIAL',
  `abreviatura` char(1) NOT NULL COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `genero`
--

INSERT INTO `genero` (`id_genero`, `nombre`, `abreviatura`, `trial677`) VALUES
(1, 'Masculino', 'M', 'T'),
(2, 'Femenino', 'F', 'T'),
(3, 'Otro', 'O', 'T'),
(4, 'No seleccionado', 'N', 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `impacto`
--

CREATE TABLE `impacto` (
  `id_impacto` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `descripcion_impacto` longtext NOT NULL COMMENT 'TRIAL',
  `id_ods` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `indicador`
--

CREATE TABLE `indicador` (
  `id_indicador` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre_indicador` varchar(100) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `id_unidad_medida` int(11) NOT NULL COMMENT 'TRIAL',
  `formula_calculo` longtext DEFAULT NULL COMMENT 'TRIAL',
  `meta_anual` decimal(10,2) DEFAULT NULL COMMENT 'TRIAL',
  `frecuencia_medicion` varchar(10) NOT NULL COMMENT 'TRIAL',
  `id_categoria_indicador` int(11) NOT NULL COMMENT 'TRIAL',
  `es_kpi` tinyint(1) DEFAULT 0 COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `informes`
--

CREATE TABLE `informes` (
  `id` int(11) NOT NULL,
  `id_cumplimiento` int(11) DEFAULT NULL,
  `id_proyecto` varchar(50) NOT NULL,
  `mes` varchar(20) NOT NULL,
  `informes_tecnicos` text DEFAULT NULL,
  `informes_financieros` text DEFAULT NULL,
  `responsable` varchar(255) DEFAULT NULL,
  `gasto` decimal(15,2) DEFAULT 0.00,
  `estado` enum('Borrador','En Progreso','Listo','Enviado','Aprobado','Rechazado') DEFAULT 'Borrador',
  `comentarios` text DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha_informe` date DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_modificacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `enlace_drive_principal` varchar(500) DEFAULT NULL,
  `documentos_anexos` text DEFAULT NULL,
  `carpeta_drive` varchar(500) DEFAULT NULL,
  `id_documento_drive` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `informes`
--

INSERT INTO `informes` (`id`, `id_cumplimiento`, `id_proyecto`, `mes`, `informes_tecnicos`, `informes_financieros`, `responsable`, `gasto`, `estado`, `comentarios`, `observaciones`, `fecha_informe`, `fecha_creacion`, `fecha_modificacion`, `enlace_drive_principal`, `documentos_anexos`, `carpeta_drive`, `id_documento_drive`) VALUES
(1, 2, '143', 'ENERO', 'documentos/informes/informe_2025-08-08_b6563592-2faa-4d94-9f97-0b45e0ba7074/tecnico/tecnico_1754687211_b6563592-2faa-4d94-9f97-0b45e0ba7074.pdf', 'documentos/informes/informe_2025-08-08_b6563592-2faa-4d94-9f97-0b45e0ba7074/financiero/financiero_1754687211_b6563592-2faa-4d94-9f97-0b45e0ba7074.pdf', 'alvaro', 500.00, 'Listo', 'DSDAS', NULL, '2025-08-08', '2025-08-08 21:06:51', '2025-08-08 21:06:51', NULL, NULL, 'documentos/informes/informe_2025-08-08_b6563592-2faa-4d94-9f97-0b45e0ba7074', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripcion`
--

CREATE TABLE `inscripcion` (
  `id_inscripcion` int(11) NOT NULL COMMENT 'TRIAL',
  `id_evento` int(11) NOT NULL COMMENT 'TRIAL',
  `id_persona` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `estado` varchar(10) DEFAULT 'Pendiente' COMMENT 'TRIAL',
  `asistio` tinyint(1) DEFAULT NULL COMMENT 'TRIAL',
  `comentarios` longtext DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `institucion`
--

CREATE TABLE `institucion` (
  `id_institucion` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(100) NOT NULL COMMENT 'TRIAL',
  `id_pais` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `tipo_institucion` varchar(12) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `representante` varchar(255) DEFAULT NULL COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `instituciones_colaboradoras`
--

CREATE TABLE `instituciones_colaboradoras` (
  `id_institucion` int(11) NOT NULL,
  `id_proyecto` int(11) NOT NULL,
  `tipo_institucion` varchar(50) NOT NULL,
  `nombre_institucion` varchar(255) NOT NULL,
  `nombre_representante` varchar(255) NOT NULL,
  `cargo_representante` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `institucion_colaboradora`
--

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

--
-- Volcado de datos para la tabla `institucion_colaboradora`
--

INSERT INTO `institucion_colaboradora` (`id_institucion_colaboradora`, `id_vinculacion`, `tipo`, `nombre_institucion`, `nombre_representante`, `correo_representante`, `dni_representante`, `created_at`, `updated_at`, `cargo_representante`, `trial684`) VALUES
(98, 47, 'Pública', 'PROYECTO 01', 'PROYECTO 01', 'PROYECTO_01@ASDF.ASDF', '32165498', '2025-07-17 14:55:17', '2025-07-17 14:55:17', 'PROYECTO 01', NULL),
(99, 48, 'Privada', 'PROYECTO_02', 'PROYECTO_02', 'PROYECTO_02@SDFG.SDFG', '43567896', '2025-07-17 14:57:21', '2025-07-17 14:57:21', 'PROYECTO_02', NULL),
(100, 49, 'Sin fines de lucro', 'PROYECTO_03', 'PROYECTO_03', 'PROYECTO_03@SDFG.SDFG', '43576574', '2025-07-17 14:59:08', '2025-07-17 14:59:08', 'PROYECTO_03', NULL),
(101, 50, 'Privada', 'PROYECTO_04', 'PROYECTO_04', 'PROYECTO_04@SDFG.SDFG', '34576487', '2025-07-17 15:01:05', '2025-07-17 15:01:05', 'PROYECTO_04', NULL),
(102, 51, 'Pública', 'PROYECTO_05', 'PROYECTO_05', 'PROYECTO_05@SDFG.SDGF', '40453543', '2025-07-17 15:03:17', '2025-07-17 15:03:17', 'PROYECTO_05', NULL),
(104, 52, 'Pública', 'HOLA', 'asdfsadf', 'asdfas.asdf@sdfg.dsfg', '71326548', '2025-08-01 21:56:07', '2025-08-01 21:56:07', 'asdfasdf', NULL),
(105, 53, 'Pública', 'abc', 'abc', 'abc.abc@dfgh.dfgh', '71023644', '2025-08-04 23:33:04', '2025-08-04 23:33:04', 'abc', NULL),
(106, 54, 'publica', 'dsfgdsfg', 'dsfgdsfg', 'dfgh.dfgh@dfgh.dfgh', '32165487', '2025-08-05 17:04:36', '2025-08-05 17:04:36', 'sdfgsdfg', NULL),
(107, 55, 'publica', 'Municipalidad de Huallmish', '...', NULL, NULL, '2025-08-08 15:18:13', '2025-08-08 15:18:13', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `integrante`
--

CREATE TABLE `integrante` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_persona` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `integrantes`
--

CREATE TABLE `integrantes` (
  `id_integrante` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_persona` int(10) UNSIGNED DEFAULT NULL,
  `proyecto_id` bigint(20) NOT NULL COMMENT 'TRIAL',
  `dni` varchar(20) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(255) NOT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `vinculo` varchar(255) DEFAULT NULL COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `integrantes`
--

INSERT INTO `integrantes` (`id_integrante`, `id_persona`, `proyecto_id`, `dni`, `nombre`, `activo`, `created_at`, `updated_at`, `vinculo`, `trial684`) VALUES
(161, 6736, 141, '22487475', 'MAQUE PONCE Mary Luisa', 1, '2025-07-17 14:55:17', '2025-07-17 14:55:17', 'Colaborador', NULL),
(162, 1, 141, '71061148', 'Ober', 1, '2025-07-17 14:55:17', '2025-07-17 14:55:17', 'Estudiante', NULL),
(163, 6748, 142, '16642964', 'APAESTEGUI LIVAQUE ROSEL', 1, '2025-07-17 14:57:21', '2025-07-17 14:57:21', 'Colaborador', NULL),
(164, 6751, 142, '22423226', 'MAQUERA LUPACA David Alcides', 1, '2025-07-17 14:57:21', '2025-07-17 14:57:21', 'Estudiante', NULL),
(165, 6770, 143, '22669203', 'ECHEVARRIA RODRIGUEZ Haiber Policarpo', 1, '2025-07-17 14:59:08', '2025-07-17 14:59:08', 'Investigador', NULL),
(166, 6777, 143, '40739162', 'VIGILIO VILLEGAS JUBERT', 1, '2025-07-17 14:59:08', '2025-07-17 14:59:08', 'Responsable Técnico', NULL),
(167, 6797, 144, '22514721', 'LOZANO DAVILA Reiter', 1, '2025-07-17 15:01:05', '2025-07-17 15:01:05', 'Investigador', NULL),
(168, 6806, 144, '22515074', 'PRADO JUSCAMAITA Justina Isabel', 1, '2025-07-17 15:01:05', '2025-07-17 15:01:05', 'Responsable Técnico', NULL),
(169, 6811, 145, '22521641', 'CORDOVA FACUNDO CARLOS ENRIQUE', 1, '2025-07-17 15:03:17', '2025-07-17 15:03:17', 'Investigador', NULL),
(170, 6812, 145, '22422525', 'ARANCIAGA CAMPOS HOLGER ALEX', 1, '2025-07-17 15:03:17', '2025-07-17 15:03:17', 'Investigador Principal', NULL),
(171, 6751, 146, '22423226', 'MAQUERA LUPACA David Alcides', 1, '2025-08-01 21:55:42', '2025-08-01 21:56:07', 'Colaborador', NULL),
(172, 6777, 146, '40739162', 'VIGILIO VILLEGAS JUBERT', 1, '2025-08-01 21:55:42', '2025-08-01 21:56:07', 'Colaborador', NULL),
(173, 6777, 147, '40739162', 'VIGILIO VILLEGAS JUBERT', 1, '2025-08-04 23:33:04', '2025-08-04 23:33:04', 'Investigador', NULL),
(174, NULL, 148, '71061148', 'Ober', 1, '2025-08-05 17:04:09', '2025-08-05 17:04:09', 'Estudiante', NULL),
(175, 7011, 149, '46317406', 'ORIZANO PONCE EVA', 1, '2025-08-08 15:15:58', '2025-08-08 15:15:58', 'Docente', NULL),
(176, 7266, 150, '46866848', 'BRAVO ROMAINA JOANA MILAGROS', 1, '2025-08-08 17:28:46', '2025-08-08 17:28:46', 'Docente', NULL),
(177, 278, 151, '72112653', 'DAZA LORENZO CAMILA YORAM', 1, '2025-08-08 17:38:31', '2025-08-08 17:38:31', 'Estudiante', NULL),
(178, 364, 152, '72173826', 'SALINAS CALZADA FRANCIS ANGELO', 1, '2025-08-08 18:00:57', '2025-08-08 18:00:57', 'Estudiante', NULL),
(179, 6882, 153, '40040333', 'VILLANUEVA TIBURCIO JUAN EDSON', 1, '2025-08-08 18:06:07', '2025-08-08 18:06:07', 'Docente', NULL),
(180, 7270, 154, '73479204', 'Dair Thomas Flores Espinoza', 1, '2025-08-08 19:50:42', '2025-08-08 19:50:42', 'Docente', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) NOT NULL COMMENT 'TRIAL',
  `queue` varchar(255) NOT NULL COMMENT 'TRIAL',
  `payload` longtext NOT NULL COMMENT 'TRIAL',
  `attempts` smallint(6) NOT NULL COMMENT 'TRIAL',
  `reserved_at` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `available_at` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` int(11) NOT NULL COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL COMMENT 'TRIAL',
  `name` varchar(255) NOT NULL COMMENT 'TRIAL',
  `total_jobs` int(11) NOT NULL COMMENT 'TRIAL',
  `pending_jobs` int(11) NOT NULL COMMENT 'TRIAL',
  `failed_jobs` int(11) NOT NULL COMMENT 'TRIAL',
  `failed_job_ids` longtext NOT NULL COMMENT 'TRIAL',
  `options` longtext DEFAULT NULL COMMENT 'TRIAL',
  `cancelled_at` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` int(11) NOT NULL COMMENT 'TRIAL',
  `finished_at` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jurado_proyecto`
--

CREATE TABLE `jurado_proyecto` (
  `id_jurado_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto_evento` int(11) NOT NULL COMMENT 'TRIAL',
  `id_persona` int(11) NOT NULL COMMENT 'TRIAL',
  `es_presidente` tinyint(1) DEFAULT 0 COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `comentarios` longtext DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `laravel_system_tables`
--

CREATE TABLE `laravel_system_tables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lineas_investigacion`
--

CREATE TABLE `lineas_investigacion` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `linea_investigacion`
--

CREATE TABLE `linea_investigacion` (
  `id_linea_investigacion` int(11) NOT NULL COMMENT 'TRIAL',
  `codigo` varchar(10) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(250) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `id_facultad` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `linea_investigacion`
--

INSERT INTO `linea_investigacion` (`id_linea_investigacion`, `codigo`, `nombre`, `descripcion`, `id_facultad`, `created_at`, `updated_at`, `trial677`) VALUES
(198, 'CS-CE', 'Ciencias de la Educación', 'Investigación en procesos educativos, formación docente y gestión pedagógica', 14, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(199, 'CS-GE', 'Geografía social, geografía económica', 'Estudios de patrimonio cultural, turismo y ordenamiento territorial', 4, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(200, 'CS-EN', 'Economía y Negocios', 'Investigación en gestión empresarial, finanzas y desarrollo económico', 7, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(201, 'CS-PS', 'Psicología', 'Estudios del comportamiento humano y desarrollo psicológico', 9, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(202, 'CS-CP', 'Ciencias políticas', 'Investigación en gestión pública y relaciones internacionales', 12, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(203, 'CS-DR', 'Derecho', 'Estudios jurídicos y sociales del derecho', 12, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(204, 'CS-CM', 'Comunicación, medios de comunicación', 'Investigación en comunicación y medios', 4, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(205, 'CS-SO', 'Sociología', 'Estudios sociológicos y desarrollo social', 4, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(206, 'CN-TA', 'Ciencias de la tierra y ciencias ambientales', 'Investigación ambiental y desarrollo sostenible', 1, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(207, 'CN-BI', 'Biología', 'Estudios biológicos y ecológicos', 6, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(208, 'CA-AS', 'Agricultura, silvicultura, pesquería', 'Sistemas productivos agropecuarios', 5, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(209, 'CA-AN', 'Ciencia animal, ciencia de productos lácteos', 'Producción y sanidad animal', 5, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(210, 'CA-AI', 'Ingeniería agroindustrial', 'Procesos agroindustriales y tecnología alimentaria', 5, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(211, 'CA-VE', 'Ciencias veterinarias', 'Medicina y sanidad veterinaria', 8, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(212, 'CM-CS', 'Ciencias de la salud', 'Gestión sanitaria y salud pública', 6, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(213, 'CM-MB', 'Medicina básica', 'Investigación médica básica', 6, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(214, 'CM-MC', 'Medicina clínica', 'Práctica clínica especializada', 6, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(215, 'CM-TB', 'Tecnologías y biotecnologías médicas', 'Tecnología médica y biomateriales', 6, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(216, 'IT-IA', 'Ingeniería ambiental', 'Tecnologías ambientales y sostenibilidad', 1, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(217, 'IT-BT', 'Biotecnología', 'Biotecnología industrial y agrícola', 1, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(218, 'IT-II', 'Ingeniería Industrial', 'Procesos industriales y gestión de operaciones', 11, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(219, 'IT-IS', 'Ingeniería de Sistemas', 'Sistemas de información y telecomunicaciones', 11, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(220, 'IT-IC', 'Ingeniería civil', 'Infraestructura y construcción', 13, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(221, 'IT-IQ', 'Ingeniería química', 'Procesos químicos industriales', 1, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(222, 'HU-HA', 'Historia, arqueología', 'Estudios históricos y arqueológicos', 10, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T'),
(223, 'HU-AR', 'Arquitectura', 'Diseño arquitectónico y urbanismo', 13, '2025-06-23 15:21:33', '2025-06-23 15:21:33', 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `logs`
--

CREATE TABLE `logs` (
  `id_log` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `accion` varchar(50) NOT NULL COMMENT 'TRIAL',
  `id_usuario` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `detalles` longtext DEFAULT NULL COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medicion_indicador`
--

CREATE TABLE `medicion_indicador` (
  `id_medicion` int(11) NOT NULL COMMENT 'TRIAL',
  `id_indicador` int(11) NOT NULL COMMENT 'TRIAL',
  `valor` decimal(10,2) NOT NULL COMMENT 'TRIAL',
  `id_periodo` int(11) NOT NULL COMMENT 'TRIAL',
  `id_usuario_registro` int(11) NOT NULL COMMENT 'TRIAL',
  `comentarios` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medicion_proyecto_indicador`
--

CREATE TABLE `medicion_proyecto_indicador` (
  `id_medicion_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto_indicador` int(11) NOT NULL COMMENT 'TRIAL',
  `valor` decimal(10,2) NOT NULL COMMENT 'TRIAL',
  `id_periodo` int(11) NOT NULL COMMENT 'TRIAL',
  `id_usuario_registro` int(11) NOT NULL COMMENT 'TRIAL',
  `comentarios` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(11) NOT NULL COMMENT 'TRIAL',
  `migration` varchar(255) NOT NULL COMMENT 'TRIAL',
  `batch` int(11) NOT NULL COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`, `trial684`) VALUES
(1, '0001_01_01_000000_create_users_table', 1, 'T'),
(2, '0001_01_01_000001_create_cache_table', 1, 'T'),
(3, '0001_01_01_000002_create_jobs_table', 1, 'T'),
(4, '2025_06_17_135827_add_cargo_representante_to_institucion_colaboradora_table', 2, 'T'),
(5, '2025_06_24_000003_check_estudiante_table', 3, NULL),
(6, '0001_01_01_000003_create_sessions_table', 4, NULL),
(7, '2025_05_26_142641_create_usuarios_table', 4, NULL),
(8, '2025_05_27_143337_create_laravel_system_tables', 4, NULL),
(9, '2025_05_27_143340_create_notifications_table', 4, NULL),
(10, '2025_05_27_143343_create_laravel_system_tables', 5, NULL),
(11, '2025_05_28_151605_create_integrante_table', 5, NULL),
(12, '2025_05_28_155827_create_integrante_table', 6, NULL),
(13, '2025_06_10_170352_create_lineas_investigacion_table', 6, NULL),
(14, '2025_06_10_170352_create_trl_table', 7, NULL),
(15, '2025_06_16_062336_create_vinculacion_table', 8, NULL),
(16, '2025_06_16_062337_create_vinculacion_oer_table', 9, NULL),
(17, '2025_06_16_062338_create_vinculacion_oer_aer_table', 10, NULL),
(18, '2025_06_16_062339_create_institucion_colaboradora_table', 11, NULL),
(19, '2025_06_16_062339_create_vinculacion_ods_table', 12, NULL),
(20, '2025_06_16_062557_create_institucion_colaboradora_table', 13, NULL),
(21, '2025_06_17_154000_add_activo_to_vinculacion_table', 13, NULL),
(22, '2025_06_23_165000_add_id_sublinea_investigacion_to_proyecto_table', 14, NULL),
(23, '2025_06_23_210400_create_cargo_table', 14, NULL),
(24, '2025_06_24_000000_create_docente_escuela_table', 14, NULL),
(25, '2025_06_24_025033_create_tipo_unidads_table', 14, NULL),
(26, '2025_06_24_025035_create_unidad_administrativas_table', 14, NULL),
(27, '2025_06_24_053135_create_docente_escuela_table', 14, NULL),
(28, '2025_06_24_053513_create_docente_escuela_table_new', 14, NULL),
(29, '2025_06_24_060428_add_cargo_to_docente_escuela_table', 14, NULL),
(30, '2025_06_24_080000_create_oficina_table', 14, NULL),
(31, '2025_06_24_100000_create_cargo_administrativo_table', 14, NULL),
(32, '2025_06_24_110000_update_administrativo_fk_oficina_dep', 14, NULL),
(33, '2025_06_26_000001_create_aer_oer_table', 15, NULL),
(34, '2025_07_01_143731_create_permission_tables', 16, NULL),
(35, '2025_07_09_221444_add_id_persona_to_integrantes_table', 16, NULL),
(36, '2025_07_11_023809_add_cascade_delete_to_presupuesto_table', 16, NULL),
(37, '2024_01_15_000004_create_niveles_trl_table', 17, NULL),
(38, '2025_07_11_130000_create_sub_linea_investigacion_table', 18, NULL),
(39, '2025_07_11_213700_add_id_persona_to_integrante_table', 18, NULL),
(40, '2025_07_12_001002_add_proyecto_foreign_key_to_institucion_colaboradora_table', 18, NULL),
(41, '2025_07_13_143927_ensure_id_persona_in_integrante_table', 19, NULL),
(42, '2025_07_24_fix_proyectos_subvencionados_id_proyecto', 20, NULL),
(43, '2025_08_06_000002_create_tipos_transferencia_table', 21, NULL),
(44, '2025_08_06_000003_create_sectores_aplicacion_table', 22, NULL),
(45, '2025_08_06_000005_create_niveles_trl_table', 23, NULL),
(46, '2025_08_06_000006_create_evaluaciones_trl_table', 24, NULL),
(47, '2025_08_06_050217_create_reporte_programado_table', 25, NULL),
(48, '2025_08_06_050525_create_reporte_metricas_table', 25, NULL),
(49, '2025_08_06_050922_create_transferencias_tecnologicas_table', 25, NULL),
(50, '2025_08_06_050923_create_evaluaciones_trl_table', 25, NULL),
(51, '2025_08_06_052314_create_spin_offs_table', 25, NULL),
(52, '2025_08_06_052846_create_contratos_transferencia_table', 25, NULL),
(53, '2025_08_07_022758_add_modalidad_to_transferencias_tecnologicas_table', 26, NULL),
(54, '2025_08_07_023005_add_modalidad_to_transferencias_tecnologicas_table', 26, NULL),
(55, '2025_08_07_025152_create_estado_desarrollos_table', 26, NULL),
(56, '2025_08_07_025224_create_tipo_propiedad_intelectuals_table', 26, NULL),
(57, '2025_08_07_025249_create_estado_transferencias_table', 26, NULL),
(58, '2025_08_07_025322_add_nivel_trl_to_transferencias_tecnologicas_table', 26, NULL),
(59, '2025_08_07_025531_refactor_enums_to_ids_in_transferencias_tecnologicas_table', 26, NULL),
(60, '2025_08_07_033126_add_modalidades_to_tipos_transferencia_table', 26, NULL),
(63, '2025_08_07_042629_create_estados_spin_off_table', 27, NULL),
(65, '2025_08_07_044548_refactor_estado_to_id_in_spin_offs_table', 28, NULL),
(66, '2025_08_07_162014_add_activo_to_areas_table', 29, NULL),
(67, '2025_08_07_163417_add_orden_to_areas_table', 30, NULL),
(68, '2025_08_07_172158_add_color_to_estado_proyecto_table', 31, NULL),
(69, '2025_08_07_172437_add_timestamps_to_estado_proyecto_table', 32, NULL),
(70, '2025_08_07_172706_add_timestamps_to_tipo_proyecto_table', 33, NULL),
(71, '2025_08_07_172935_add_id_director_to_escuela_table', 34, NULL),
(72, '2025_08_07_175707_add_area_tematica_id_to_poi_tareas_table', 35, NULL),
(73, '2025_08_09_000001_add_sector_industrial_to_spin_offs_table', 36, NULL),
(74, '2025_08_09_090300_create_curso_table', 37, NULL),
(75, '2025_08_09_090500_create_actividad_formativa_table', 38, NULL),
(76, '2025_08_09_090000_create_semillero_table', 39, NULL),
(77, '2025_08_09_090100_create_semillero_integrante_table', 39, NULL),
(78, '2025_08_09_090200_create_semillero_proyecto_table', 39, NULL),
(79, '2025_08_09_090400_create_curso_inscripcion_table', 39, NULL),
(80, '2025_08_09_090600_create_actividad_inscripcion_table', 39, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `niveles_trl`
--

CREATE TABLE `niveles_trl` (
  `id_nivel_trl` bigint(20) UNSIGNED NOT NULL,
  `nivel` int(11) NOT NULL COMMENT 'Nivel TRL del 1 al 9',
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `criterios_evaluacion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `indicadores_clave` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `ejemplos` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `niveles_trl`
--

INSERT INTO `niveles_trl` (`id_nivel_trl`, `nivel`, `nombre`, `descripcion`, `criterios_evaluacion`, `indicadores_clave`, `ejemplos`, `activo`, `created_at`, `updated_at`) VALUES
(1, 1, 'Principios básicos observados', 'Se han observado y reportado los principios físicos básicos.', 'Publicación científica de principios básicos. Identificación de aplicaciones potenciales.', '[\"publicaciones\",\"principios_identificados\"]', 'Investigación básica, publicaciones científicas, estudios teóricos.', 1, '2025-08-05 22:43:13', '2025-08-05 22:43:13'),
(2, 2, 'Concepto tecnológico formulado', 'Se ha formulado el concepto tecnológico y/o aplicación.', 'Concepto de aplicación formulado. Análisis de viabilidad inicial.', '[\"concepto_definido\",\"aplicaciones_identificadas\"]', 'Estudios de viabilidad, análisis conceptual, identificación de aplicaciones.', 1, '2025-08-05 22:43:13', '2025-08-05 22:43:13'),
(3, 3, 'Prueba de concepto analítica y experimental', 'Se ha establecido la prueba de concepto analítica y experimental de las funciones características.', 'Pruebas de laboratorio exitosas. Validación de funciones críticas.', '[\"pruebas_laboratorio\",\"funciones_validadas\"]', 'Experimentos de laboratorio, pruebas de concepto, validación de principios.', 1, '2025-08-05 22:43:13', '2025-08-05 22:43:13'),
(4, 4, 'Validación tecnológica en laboratorio', 'Los componentes básicos tecnológicos se integran para establecer que funcionarán juntos.', 'Integración exitosa de componentes. Funcionamiento conjunto demostrado.', '[\"componentes_integrados\",\"funcionamiento_conjunto\"]', 'Prototipos de laboratorio, integración de componentes, pruebas de sistema.', 1, '2025-08-05 22:43:13', '2025-08-05 22:43:13'),
(5, 5, 'Validación tecnológica en entorno relevante', 'Los componentes básicos tecnológicos se integran con elementos de soporte realistas.', 'Funcionamiento en condiciones similares al entorno real. Validación con usuarios.', '[\"entorno_simulado\",\"validacion_usuarios\"]', 'Prototipos en entorno simulado, pruebas con usuarios, validación externa.', 1, '2025-08-05 22:43:13', '2025-08-05 22:43:13'),
(6, 6, 'Demostración tecnológica en entorno relevante', 'Se ha demostrado un modelo representativo o prototipo del sistema en un entorno relevante.', 'Prototipo funcional demostrado. Rendimiento validado en condiciones reales.', '[\"prototipo_funcional\",\"rendimiento_validado\"]', 'Prototipos funcionales, demostraciones públicas, pruebas piloto.', 1, '2025-08-05 22:43:13', '2025-08-05 22:43:13'),
(7, 7, 'Demostración de prototipo en entorno operacional', 'Se ha demostrado un prototipo cerca o en el entorno operacional previsto.', 'Funcionamiento en entorno operacional real. Métricas de rendimiento alcanzadas.', '[\"entorno_operacional\",\"metricas_rendimiento\"]', 'Prototipos en entorno real, pruebas operacionales, validación de mercado.', 1, '2025-08-05 22:43:13', '2025-08-05 22:43:13'),
(8, 8, 'Sistema completo y calificado', 'La tecnología ha sido probada y demostrada en su forma final bajo las condiciones esperadas.', 'Sistema completo probado. Certificaciones obtenidas. Listo para comercialización.', '[\"sistema_completo\",\"certificaciones\",\"comercializacion\"]', 'Productos finales, certificaciones, sistemas comerciales.', 1, '2025-08-05 22:43:13', '2025-08-05 22:43:13'),
(9, 9, 'Sistema real probado en entorno operacional', 'La tecnología está en su forma final y ha sido probada bajo una amplia gama de condiciones.', 'Tecnología comercializada exitosamente. Adopción en el mercado.', '[\"comercializacion_exitosa\",\"adopcion_mercado\"]', 'Productos comerciales, tecnologías adoptadas, sistemas en operación.', 1, '2025-08-05 22:43:13', '2025-08-05 22:43:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id_notificacion` int(11) NOT NULL COMMENT 'TRIAL',
  `id_persona` int(11) NOT NULL COMMENT 'TRIAL',
  `mensaje` longtext NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `leida` tinyint(1) DEFAULT 0 COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ods`
--

CREATE TABLE `ods` (
  `id_ods` int(11) NOT NULL COMMENT 'TRIAL',
  `numero` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(100) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `ods`
--

INSERT INTO `ods` (`id_ods`, `numero`, `nombre`, `descripcion`, `trial684`) VALUES
(1, 4, 'Educación de Calidad', 'Garantizar educación inclusiva', 'T'),
(2, 9, 'Industria, Innovación e Infraestructura', 'Promover la innovación', 'T'),
(3, 13, 'Acción por el Clima', 'Combatir el cambio climático', 'T'),
(4, 1, 'Fin de la pobreza', 'Erradicar la pobreza en todas sus formas en todo el mundo', 'T'),
(5, 2, 'Hambre cero', 'Poner fin al hambre, lograr la seguridad alimentaria y la mejora de la nutrición', 'T'),
(6, 3, 'Salud y bienestar', 'Garantizar una vida sana y promover el bienestar para todos en todas las edades', 'T'),
(7, 5, 'Igualdad de género', 'Lograr la igualdad entre los géneros y empoderar a todas las mujeres y las niñas', 'T'),
(8, 6, 'Agua limpia y saneamiento', 'Garantizar la disponibilidad de agua y su gestión sostenible y el saneamiento para todos', 'T'),
(9, 7, 'Energía asequible y no contaminante', 'Garantizar el acceso a una energía asequible, segura, sostenible y moderna', 'T'),
(10, 8, 'Trabajo decente y crecimiento económico', 'Promover el crecimiento económico sostenido, inclusivo y sostenible', 'T'),
(11, 10, 'Reducción de las desigualdades', 'Reducir la desigualdad en y entre los países', 'T'),
(12, 11, 'Ciudades y comunidades sostenibles', 'Lograr que las ciudades y los asentamientos humanos sean inclusivos, seguros, resilientes y sostenibles', 'T'),
(13, 12, 'Producción y consumo responsables', 'Garantizar modalidades de consumo y producción sostenibles', 'T'),
(14, 14, 'Vida submarina', 'Conservar y utilizar en forma sostenible los océanos, los mares y los recursos marinos', 'T'),
(15, 15, 'Vida de ecosistemas terrestres', 'Proteger, restablecer y promover el uso sostenible de los ecosistemas terrestres', 'T'),
(16, 16, 'Paz, justicia e instituciones sólidas', 'Promover sociedades pacíficas e inclusivas para el desarrollo sostenible', 'T'),
(17, 17, 'Alianzas para lograr los objetivos', 'Fortalecer los medios de ejecución y revitalizar la alianza mundial para el desarrollo sostenible', 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `oer`
--

CREATE TABLE `oer` (
  `id_oer` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(255) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `oer`
--

INSERT INTO `oer` (`id_oer`, `nombre`, `descripcion`, `created_at`, `updated_at`, `activo`, `trial677`) VALUES
(1, 'OER.01', 'Mejorar la calidad de la salud.', '2025-06-09 16:56:07', '2025-06-09 16:56:07', 1, 'T'),
(2, 'OER.02', 'Mejorar la calidad de la educación.', '2025-06-09 16:56:07', '2025-06-09 16:56:07', 0, 'T'),
(3, 'OER.03', 'Mejorar la calidad de vida de la población vulnerable.', '2025-06-09 16:56:07', '2025-06-09 16:56:07', 0, 'T'),
(4, 'OER.04', 'Mejorar la habitabilidad de la población.', '2025-06-09 16:56:07', '2025-06-09 16:56:07', 1, 'T'),
(5, 'OER.05', 'Mejorar la competitividad regional.', '2025-06-09 16:56:07', '2025-06-09 16:56:07', 0, 'T'),
(6, 'OER.06', 'Mejorar la sostenibilidad ambiental del departamento.', '2025-06-09 16:56:07', '2025-06-09 16:56:07', 0, 'T'),
(7, 'OER.07', 'Reducir la vulnerabilidad ante riesgos de desastres', '2025-06-09 16:56:07', '2025-06-09 16:56:07', 0, 'T'),
(8, 'OER.08', 'Mejorar la gobernanza del departamento', '2025-06-09 16:56:07', '2025-06-09 16:56:07', 0, 'T'),
(9, 'OER.09', 'Mejorar la calidad de la seguridad ciudadana.', '2025-06-09 16:56:07', '2025-06-09 16:56:07', 0, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `oficina`
--

CREATE TABLE `oficina` (
  `id_oficina` int(11) NOT NULL COMMENT 'TRIAL',
  `codigo` varchar(10) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(100) NOT NULL COMMENT 'TRIAL',
  `ubicacion` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `telefono` varchar(20) DEFAULT NULL COMMENT 'TRIAL',
  `email` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `id_jefe` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `oficina_dep`
--

CREATE TABLE `oficina_dep` (
  `id_oficina` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `oficina_dep`
--

INSERT INTO `oficina_dep` (`id_oficina`, `nombre`) VALUES
(1, 'Asamblea Universitaria'),
(2, 'Comisión Permanente de Fiscalización'),
(54, 'Consejo de Facultad'),
(5, 'Consejo Universitario'),
(55, 'Decanato'),
(7, 'Defensoría Universitaria'),
(56, 'Departamento Académico'),
(10, 'Dirección de Admisión'),
(11, 'Dirección de Asuntos y Servicios Académicos'),
(17, 'Dirección de Bienestar Universitario'),
(24, 'Dirección de Incubadora de Empresas'),
(26, 'Dirección de Innovación y Transferencia Tecnológica'),
(29, 'Dirección de Investigación'),
(23, 'Dirección de Producción de Bienes y Servicios'),
(20, 'Dirección de Responsabilidad Social Universitaria'),
(35, 'Dirección General de Administración'),
(57, 'Escuela Profesional'),
(59, 'Jefatura de Investigación'),
(45, 'Oficina de Asesoría Jurídica'),
(53, 'Oficina de Comunicación e Imagen Institucional'),
(52, 'Oficina de Cooperación y Relaciones Internacionales'),
(51, 'Oficina de Gestión de la Calidad'),
(46, 'Oficina de Planificación y Presupuesto'),
(32, 'Oficina de Tecnologías de la Información'),
(3, 'Órgano de Control Institucional'),
(6, 'Rectorado'),
(42, 'Secretaría General'),
(4, 'Tribunal de Honor'),
(31, 'Unidad Central de Laboratorios de Investigación'),
(37, 'Unidad de Abastecimiento'),
(44, 'Unidad de Archivo Central'),
(14, 'Unidad de Biblioteca'),
(19, 'Unidad de Bienestar Social'),
(38, 'Unidad de Contabilidad'),
(16, 'Unidad de Deporte y Cultura'),
(15, 'Unidad de Educación a Distancia'),
(25, 'Unidad de Empresa de Gestión Universitaria'),
(30, 'Unidad de Gestión de Investigación'),
(13, 'Unidad de Gestión Pedagógica'),
(43, 'Unidad de Grados y Títulos'),
(33, 'Unidad de Mantenimiento y Soporte de Tecnologías de la Información'),
(47, 'Unidad de Planeamiento Estratégico'),
(58, 'Unidad de Posgrado'),
(48, 'Unidad de Presupuesto'),
(12, 'Unidad de Procesos Académicos'),
(27, 'Unidad de Propiedad Intelectual'),
(22, 'Unidad de Proyección Social-Extensión Universitaria'),
(49, 'Unidad de Racionalización'),
(36, 'Unidad de Recursos Humanos'),
(21, 'Unidad de Responsabilidad Social'),
(18, 'Unidad de Salud'),
(41, 'Unidad de Servicios Generales'),
(34, 'Unidad de Telecomunicaciones y Sistemas'),
(39, 'Unidad de Tesorería'),
(28, 'Unidad de Transferencia Tecnológica'),
(40, 'Unidad Ejecutora de Inversiones'),
(50, 'Unidad Formuladora'),
(8, 'Vicerrectorado Académico'),
(9, 'Vicerrectorado de Investigación');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pago_indecopi`
--

CREATE TABLE `pago_indecopi` (
  `id_pago` int(11) NOT NULL COMMENT 'TRIAL',
  `id_solicitud_pi` int(11) NOT NULL COMMENT 'TRIAL',
  `tipo_pago` varchar(15) NOT NULL COMMENT 'TRIAL',
  `monto` decimal(10,2) NOT NULL COMMENT 'TRIAL',
  `fecha_pago` date NOT NULL COMMENT 'TRIAL',
  `numero_baucher` varchar(50) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pais`
--

CREATE TABLE `pais` (
  `id_pais` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(50) NOT NULL COMMENT 'TRIAL',
  `codigo` varchar(3) DEFAULT NULL COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `pais`
--

INSERT INTO `pais` (`id_pais`, `nombre`, `codigo`, `trial684`) VALUES
(1, 'Perú', 'PER', 'T'),
(2, 'Chile', 'CHL', 'T'),
(3, 'Colombia', 'COL', 'T'),
(4, 'España', 'ESP', 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL COMMENT 'TRIAL',
  `token` varchar(255) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT NULL COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `periodo`
--

CREATE TABLE `periodo` (
  `id_periodo` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(10) NOT NULL COMMENT 'TRIAL',
  `anio` int(11) NOT NULL COMMENT 'TRIAL',
  `fecha_inicio` date NOT NULL COMMENT 'TRIAL',
  `fecha_fin` date NOT NULL COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permisos`
--

CREATE TABLE `permisos` (
  `id_permiso` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(50) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `persona`
--

CREATE TABLE `persona` (
  `id_persona` int(11) NOT NULL COMMENT 'TRIAL',
  `nombres` varchar(50) NOT NULL COMMENT 'TRIAL',
  `id_tipo_doc_person` int(11) NOT NULL COMMENT 'TRIAL',
  `nro_doc` varchar(20) NOT NULL COMMENT 'TRIAL',
  `correo` varchar(100) NOT NULL COMMENT 'TRIAL',
  `telefono` varchar(20) DEFAULT NULL COMMENT 'TRIAL',
  `direccion` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `fecha_nacimiento` date DEFAULT NULL COMMENT 'TRIAL',
  `id_genero` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `url_foto` varchar(200) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `id_tipo_persona` int(11) NOT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `poi_tareas`
--

CREATE TABLE `poi_tareas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `area_id` bigint(20) UNSIGNED NOT NULL,
  `area_tematica_id` bigint(20) UNSIGNED DEFAULT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `tarea_operativa_poi_2025` varchar(500) NOT NULL,
  `descripcion` text NOT NULL,
  `unidad_medida` varchar(100) NOT NULL,
  `meta_anual` decimal(10,2) NOT NULL,
  `resultado_actual` decimal(10,2) NOT NULL DEFAULT 0.00,
  `porcentaje_cumplimiento` decimal(5,2) NOT NULL DEFAULT 0.00,
  `propuesta_mejora_ajustes` text DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_limite` date DEFAULT NULL,
  `estado` enum('pendiente','en_progreso','completado','retrasado') NOT NULL DEFAULT 'pendiente',
  `prioridad` enum('baja','media','alta','critica') NOT NULL DEFAULT 'media',
  `observaciones` text DEFAULT NULL,
  `ultima_actualizacion` date DEFAULT NULL,
  `responsable_seguimiento_id` bigint(20) UNSIGNED DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `poi_tareas`
--

INSERT INTO `poi_tareas` (`id`, `area_id`, `area_tematica_id`, `usuario_id`, `tarea_operativa_poi_2025`, `descripcion`, `unidad_medida`, `meta_anual`, `resultado_actual`, `porcentaje_cumplimiento`, `propuesta_mejora_ajustes`, `fecha_inicio`, `fecha_limite`, `estado`, `prioridad`, `observaciones`, `ultima_actualizacion`, `responsable_seguimiento_id`, `activo`, `created_at`, `updated_at`) VALUES
(2, 6, 5, 2, 'Establecer alianzas estratégicas con el sector empresarial', 'Crear convenios y alianzas con empresas del sector privado para facilitar la transferencia de tecnología y conocimiento.', 'Convenios', 8.00, 3.00, 37.50, 'Se requiere acelerar el ritmo de ejecución para cumplir con los objetivos planteados en el POI 2025.', '2025-07-08', '2026-02-03', 'en_progreso', 'alta', 'Tarea creada para el seguimiento del POI 2025.', '2025-08-07', 5, 1, '2025-08-07 21:30:56', '2025-08-07 23:13:13'),
(3, 6, 1, 4, 'Desarrollar plataforma digital de gestión de proyectos', 'Crear una plataforma web para la gestión integral de proyectos de innovación, transferencia tecnológica y propiedad intelectual.', 'Módulos', 5.00, 2.00, 40.00, 'Se requiere acelerar el ritmo de ejecución para cumplir con los objetivos planteados en el POI 2025.', '2025-06-23', '2025-11-05', 'en_progreso', 'critica', 'Tarea creada para el seguimiento del POI 2025.', '2025-08-07', 5, 1, '2025-08-07 21:30:56', '2025-08-07 23:12:53'),
(4, 8, 1, 1, 'Registrar solicitudes de patentes institucionales', 'Gestionar el registro de patentes para las innovaciones desarrolladas por la comunidad universitaria.', 'Solicitudes', 12.00, 8.00, 66.67, 'Se requiere acelerar el ritmo de ejecución para cumplir con los objetivos planteados en el POI 2025.', '2025-05-09', '2025-10-06', 'en_progreso', 'media', 'Tarea creada para el seguimiento del POI 2025.', '2025-08-07', 5, 1, '2025-08-07 21:30:56', '2025-08-07 23:12:14'),
(5, 7, 4, 4, 'Organizar eventos de transferencia tecnológica', 'Planificar y ejecutar eventos para promover la transferencia de tecnología entre la universidad y el sector productivo.', 'Eventos', 6.00, 6.00, 100.00, 'Se requiere acelerar el ritmo de ejecución para cumplir con los objetivos planteados en el POI 2025.', '2025-04-09', '2025-09-06', 'completado', 'media', 'Tarea creada para el seguimiento del POI 2025.', '2025-08-07', 4, 1, '2025-08-07 21:30:56', '2025-08-07 23:11:54'),
(7, 6, 1, 2, 'Capacitar en redacción de propuestas de innovación', 'Desarrollar talleres para mejorar las habilidades de redacción de propuestas de proyectos de innovación.', 'Talleres', 4.00, 1.00, 25.00, 'Se requiere acelerar el ritmo de ejecución para cumplir con los objetivos planteados en el POI 2025.', '2025-08-22', '2026-02-23', 'pendiente', 'baja', 'Tarea creada para el seguimiento del POI 2025.', '2025-08-07', 2, 1, '2025-08-07 21:30:56', '2025-08-07 23:13:39'),
(8, 7, 2, 1, 'Implementar sistema de vigilancia tecnológica', 'Establecer un sistema para monitorear tendencias tecnológicas y oportunidades de mercado.', 'Reportes', 12.00, 1.00, 8.33, 'Se requiere acelerar el ritmo de ejecución para cumplir con los objetivos planteados en el POI 2025.', '2025-08-02', '2025-08-17', 'retrasado', 'critica', 'Tarea creada para el seguimiento del POI 2025.', '2025-08-07', 5, 1, '2025-08-07 21:30:56', '2025-08-07 23:11:45'),
(10, 6, 2, 1, 'Establecer alianzas estratégicas con el sector empresarial', 'Crear convenios y alianzas con empresas del sector privado para facilitar la transferencia de tecnología y conocimiento.', 'Convenios', 8.00, 3.00, 37.50, 'Se requiere acelerar el ritmo de ejecución para cumplir con los objetivos planteados en el POI 2025.', '2025-07-08', '2026-02-03', 'en_progreso', 'alta', 'Tarea creada para el seguimiento del POI 2025.', '2025-08-07', 3, 1, '2025-08-07 21:30:56', '2025-08-07 23:13:32'),
(11, 6, 2, 2, 'Desarrollar plataforma digital de gestión de proyectos', 'Crear una plataforma web para la gestión integral de proyectos de innovación, transferencia tecnológica y propiedad intelectual.', 'Módulos', 5.00, 2.00, 40.00, 'Se requiere acelerar el ritmo de ejecución para cumplir con los objetivos planteados en el POI 2025.', '2025-06-23', '2025-11-05', 'en_progreso', 'critica', 'Tarea creada para el seguimiento del POI 2025.', '2025-08-07', 5, 1, '2025-08-07 21:30:56', '2025-08-07 23:12:58'),
(12, 7, 2, 3, 'Registrar solicitudes de patentes institucionales', 'Gestionar el registro de patentes para las innovaciones desarrolladas por la comunidad universitaria.', 'Solicitudes', 12.00, 8.00, 66.67, 'Se requiere acelerar el ritmo de ejecución para cumplir con los objetivos planteados en el POI 2025.', '2025-05-09', '2025-10-06', 'en_progreso', 'media', 'Tarea creada para el seguimiento del POI 2025.', '2025-08-07', 5, 1, '2025-08-07 21:30:56', '2025-08-07 23:12:24'),
(13, 8, 2, 1, 'Organizar eventos de transferencia tecnológica', 'Planificar y ejecutar eventos para promover la transferencia de tecnología entre la universidad y el sector productivo.', 'Eventos', 6.00, 6.00, 100.00, 'Se requiere acelerar el ritmo de ejecución para cumplir con los objetivos planteados en el POI 2025.', '2025-04-09', '2025-09-06', 'completado', 'media', 'Tarea creada para el seguimiento del POI 2025.', '2025-08-07', 5, 1, '2025-08-07 21:30:56', '2025-08-07 23:12:05'),
(14, 6, 1, 4, 'Crear spin-offs universitarios', 'Facilitar la creación de empresas spin-off basadas en tecnologías desarrolladas en la universidad.', 'Spin-offs', 3.00, 1.00, 33.33, 'Se requiere acelerar el ritmo de ejecución para cumplir con los objetivos planteados en el POI 2025.', '2025-07-23', '2026-01-04', 'pendiente', 'alta', 'Tarea creada para el seguimiento del POI 2025.', '2025-08-07', 3, 1, '2025-08-07 21:30:56', '2025-08-07 23:13:05'),
(15, 6, 5, 2, 'Capacitar en redacción de propuestas de innovación', 'Desarrollar talleres para mejorar las habilidades de redacción de propuestas de proyectos de innovación.', 'Talleres', 4.00, 1.00, 25.00, 'Se requiere acelerar el ritmo de ejecución para cumplir con los objetivos planteados en el POI 2025.', '2025-08-22', '2026-02-23', 'pendiente', 'baja', 'Tarea creada para el seguimiento del POI 2025.', '2025-08-07', 1, 1, '2025-08-07 21:30:56', '2025-08-07 23:13:46'),
(17, 7, NULL, 1, 'asdfsafdsafsdads', 'asdfads fadsfadsf ads', 'PROYECTO', 10.00, 2.00, 20.00, 'gfhjg hjfhgjhg', '2025-07-30', '2025-11-22', 'pendiente', 'baja', 'fghdgfhdgfhgf', NULL, NULL, 1, '2025-08-07 23:03:58', '2025-08-07 23:03:58'),
(18, 7, 2, 1, 'asdfadsf', 'asdfads fdfds', 'PROYECTO', 10.00, 1.00, 10.00, 'dsfg dfsgdfsg dfs', '2025-07-29', '2025-10-09', 'pendiente', 'baja', 'dfgfds gdfsgdfsgfds g', NULL, NULL, 1, '2025-08-07 23:09:48', '2025-08-07 23:12:34'),
(19, 6, 1, 1, 'sdfgsdfgdfsg fd', 'dsfg dfs gdfsgdsg', 'PROYECTO', 10.00, 2.00, 20.00, 'dfg hdfg hdgfhdgf', '2025-07-10', '2025-09-12', 'en_progreso', 'baja', 'f dhdfsggfs', NULL, NULL, 1, '2025-08-07 23:19:15', '2025-08-07 23:19:15'),
(20, 7, 2, 1, 'asdfdfsasdf asf', 'asdf asdffsdfds', 'PROYECTO', 10.00, 2.00, 20.00, 'dsfgsdfgs dgfdgfs', '2025-07-31', '2025-10-24', 'en_progreso', 'baja', 'dsgf sdfgdf', NULL, NULL, 1, '2025-08-08 01:00:58', '2025-08-08 01:00:58'),
(21, 7, 5, 1, 'Registrar solicitudes de patentes institucionales', 'dafs jslfdjklñsdñdjkl', 'Talleres', 15.00, 2.00, 13.33, 'sd ñfladsfñ jkdfñjklfdsj l', '2025-05-21', '2026-01-15', 'pendiente', 'media', 'adf ljkfdjlksdl jk jlkf', NULL, NULL, 1, '2025-08-09 14:26:34', '2025-08-09 14:26:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `postulacion_concurso`
--

CREATE TABLE `postulacion_concurso` (
  `id` int(11) NOT NULL COMMENT 'TRIAL',
  `proyecto_id` int(11) NOT NULL COMMENT 'TRIAL',
  `tipo_postulacion` varchar(50) DEFAULT NULL COMMENT 'TRIAL',
  `nombre_programa_concurso` varchar(300) DEFAULT NULL COMMENT 'TRIAL',
  `logro_obtenido` longtext DEFAULT NULL COMMENT 'TRIAL',
  `periodo` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `premio_obtenido` varchar(300) DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presupuesto`
--

CREATE TABLE `presupuesto` (
  `id_presupuesto` bigint(20) UNSIGNED NOT NULL,
  `proyecto_id` bigint(20) UNSIGNED NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `monto` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyecto`
--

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
(141, 'PROY-0001', 'PROYECTO 01', 'PROYECTO 01', 'PROYECTO 01', 'PROYECTO 01', '2025-06-17', '2025-08-27', 4000.00, 1, 1, NULL, NULL, 171, '2025-07-17 14:55:17', '2025-07-17 14:55:17', 1, 4, NULL, NULL, NULL, 3, NULL),
(142, 'PROY-0002', 'PROYECTO 02', 'PROYECTO 02', 'PROYECTO 02', 'PROYECTO 02', '2025-07-01', '2025-09-26', 5600.00, 1, 2, NULL, NULL, 289, '2025-07-17 14:57:21', '2025-07-17 14:57:21', 1, 5, NULL, NULL, NULL, 4, NULL),
(143, 'PROY-0003', 'PROYECTO_03', 'PROYECTO_03', 'PROYECTO_03', 'PROYECTO_03', '2025-06-19', '2025-09-27', 7000.00, 1, 1, NULL, NULL, 284, '2025-07-17 14:59:08', '2025-07-17 14:59:08', 1, 4, NULL, NULL, NULL, 1, NULL),
(144, 'PROY-0004', 'PROYECTO_04', 'PROYECTO_04', 'PROYECTO_04', 'PROYECTO_04', '2025-06-09', '2025-09-24', 6000.00, 1, 7, NULL, NULL, 174, '2025-07-17 15:01:05', '2025-07-17 15:01:05', 1, 2, NULL, NULL, NULL, 3, NULL),
(145, 'PROY-0005', 'PROYECTO_05', 'PROYECTO_05', 'PROYECTO_05', 'PROYECTO_05', '2025-06-12', '2025-08-01', 4000.00, 1, 2, NULL, NULL, 173, '2025-07-17 15:03:17', '2025-07-17 15:03:17', 1, 6, NULL, NULL, NULL, 2, NULL),
(146, 'PROY-0006', 'hola', 'hola', 'HOLA 2', 'HOLA 2 ', '2025-06-06', '2026-06-05', 2002.00, 1, 2, NULL, NULL, 283, '2025-08-01 21:55:42', '2025-08-01 21:56:07', 1, 9, NULL, NULL, NULL, 1, NULL),
(147, 'PROY-0007', 'abc', 'abc', 'abc', 'abc', '2025-07-30', '2025-10-09', 4000.00, 1, 1, NULL, NULL, 250, '2025-08-04 23:33:04', '2025-08-04 23:33:04', 1, 9, NULL, NULL, NULL, 2, NULL),
(148, 'PROY-0148', 'sadfsadf', 'dfkjadflñgjdsflkgjñlskj', 'dsfgdfsgdfs', 'dsfgdfsgdfs', '2025-05-06', '2026-05-06', 400.00, 1, 6, NULL, 20, 248, '2025-08-05 17:04:09', '2025-08-05 17:04:09', 1, 7, NULL, NULL, NULL, 5, NULL),
(149, 'PROY-0149', 'MEJORA DE LAS CAPACIDADES DE VALOR AGREGADO EN RECURSOS  NATIVOS EN EL CENTRO POBLADO DE HUALLMISH DEL DISTRITO DE  CHURUBAMBA', NULL, 'El proyecto busca mejorar las capacidades de valor agregado en papas nativas en Huallmish mediante: (1) capacitación en técnicas de procesamiento, (2) talleres para elaborar pan, alfajores, néctar, snacks y vodka de papa, y (3) participación en ferias regionales. Se ejecuta de abril a noviembre de 2023 con charlas, prácticas en laboratorio y encuestas, involucrando a docentes, estudiantes, voluntarios y productores para fortalecer la cadena productiva y transferir conocimientos.', 'El proyecto busca mejorar las capacidades de valor agregado en papas nativas en Huallmish mediante: (1) capacitación en técnicas de procesamiento, (2) talleres para elaborar pan, alfajores, néctar, snacks y vodka de papa, y (3) participación en ferias regionales. Se ejecuta de abril a noviembre de 2023 con charlas, prácticas en laboratorio y encuestas, involucrando a docentes, estudiantes, voluntarios y productores para fortalecer la cadena productiva y transferir conocimientos.', '2023-01-01', '2023-12-12', 0.00, 1, 14, NULL, 28, 248, '2025-08-08 15:15:58', '2025-08-08 15:15:58', 1, 5, NULL, NULL, NULL, 2, NULL),
(150, 'PROY-0150', 'EXTRACCIÓN Y CUANTIFICACIÓN DE PROTEÍNAS EN ENZIMAS DE CUAJO DE BOVINO Y OVINO MEDIANTE ESPECTOFOTOMETRÍA USANDO EL MÉTODO LOWRY', NULL, 'El estudio determinó y comparó el contenido proteico de cuajos bovino y ovino mediante espectrofotometría con el método Lowry, estandarizando parámetros experimentales y elaborando una curva de calibración con BSA. Se acondicionaron muestras, se extrajeron enzimas y se cuantificaron proteínas, encontrando que el cuajo bovino presenta 7.8 veces más proteínas que el ovino, aportando datos clave para optimizar la industria quesera.', 'El estudio determinó y comparó el contenido proteico de cuajos bovino y ovino mediante espectrofotometría con el método Lowry, estandarizando parámetros experimentales y elaborando una curva de calibración con BSA. Se acondicionaron muestras, se extrajeron enzimas y se cuantificaron proteínas, encontrando que el cuajo bovino presenta 7.8 veces más proteínas que el ovino, aportando datos clave para optimizar la industria quesera.', '2023-01-01', '2025-01-01', 0.00, 1, 10, NULL, 28, 248, '2025-08-08 17:28:46', '2025-08-08 17:28:46', 1, 3, NULL, NULL, NULL, 2, NULL),
(151, 'PROY-0151', 'cerveza artesanal macerada con hojas de nogal (Juglans neotropica) y cáscaras de café (Coffea arabica),', 'MALLKI BEER', 'Mallki Beer desarrolla cerveza artesanal reemplazando hasta 90% del lúpulo por hojas de nogal andino y añadiendo cáscaras de café como saborizante natural. Objetivos: valorizar especies nativas, reducir dependencia de insumos importados y fomentar economía circular. Metodología: recolección responsable, secado, molienda, pelletizado y formulación piloto. Alcance: producción sostenible con impacto económico, social y ambiental replicable regionalmente.', 'Mallki Beer desarrolla cerveza artesanal reemplazando hasta 90% del lúpulo por hojas de nogal andino y añadiendo cáscaras de café como saborizante natural. Objetivos: valorizar especies nativas, reducir dependencia de insumos importados y fomentar economía circular. Metodología: recolección responsable, secado, molienda, pelletizado y formulación piloto. Alcance: producción sostenible con impacto económico, social y ambiental replicable regionalmente.', '2024-01-11', '2025-12-12', 0.00, 1, 7, NULL, 28, 248, '2025-08-08 17:38:31', '2025-08-08 17:38:31', 1, 5, NULL, NULL, NULL, 2, NULL),
(152, 'PROY-0152', 'Panel termoaislante', NULL, 'Se elaboran biomateriales rígidos y paneles termoaislantes usando fibra de cabuya tratada, combinada con cemento, melaza, almidón, fécula y cal. Objetivos: obtener materiales con resistencia mecánica y propiedades de aislamiento térmico. Metodología: extracción y preparación de fibras, formulación y moldeo, curado y pruebas de dureza, fracturabilidad, deflexión y transmitancia térmica. Alcance: aplicación en construcción sostenible y replicable en comunidades rurales.', 'Se elaboran biomateriales rígidos y paneles termoaislantes usando fibra de cabuya tratada, combinada con cemento, melaza, almidón, fécula y cal. Objetivos: obtener materiales con resistencia mecánica y propiedades de aislamiento térmico. Metodología: extracción y preparación de fibras, formulación y moldeo, curado y pruebas de dureza, fracturabilidad, deflexión y transmitancia térmica. Alcance: aplicación en construcción sostenible y replicable en comunidades rurales.', '2023-01-01', '2025-01-01', 0.00, 1, 7, NULL, 28, 249, '2025-08-08 18:00:57', '2025-08-08 18:00:57', 1, 4, NULL, NULL, NULL, 2, NULL),
(153, 'PROY-0153', 'Anefficient optical diffuser fabricated  from fungal mycelium', NULL, 'Se fabricó un difusor óptico usando micelio de T. atroviride cultivado sobre celofán, fijado y deshidratado para obtener una malla aleatoria de hifas rígidas (~6 µm). El objetivo fue crear un elemento difusor de fase eficiente y económico. Metodología: cultivo controlado, preparación del bioplate, caracterización óptica y modelado de difracción. Alcance: potencial uso en dispositivos fotónicos, captura de luz en celdas solares y caracterización morfológica de hongos.', 'Se fabricó un difusor óptico usando micelio de T. atroviride cultivado sobre celofán, fijado y deshidratado para obtener una malla aleatoria de hifas rígidas (~6 µm). El objetivo fue crear un elemento difusor de fase eficiente y económico. Metodología: cultivo controlado, preparación del bioplate, caracterización óptica y modelado de difracción. Alcance: potencial uso en dispositivos fotónicos, captura de luz en celdas solares y caracterización morfológica de hongos.', '2023-02-20', '2024-01-01', 0.00, 1, 10, NULL, 28, 248, '2025-08-08 18:06:07', '2025-08-08 18:06:07', 1, 3, NULL, NULL, NULL, 2, NULL),
(154, 'PROY-0154', 'EXTRACCIÓN Y CUANTIFICACIÓN DE PROTEÍNAS EN ENZIMAS DE CUAJO DE BOVINO Y OVINO MEDIANTE ESPECTOFOTOMETRÍA USANDO EL MÉTODO LOWRY', NULL, 'ggg', 'ggg', '2023-02-11', '2024-12-12', 0.00, 1, 5, NULL, 28, 248, '2025-08-08 19:50:42', '2025-08-08 19:50:42', 1, 3, NULL, NULL, NULL, 2, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyectos_subvencionados`
--

CREATE TABLE `proyectos_subvencionados` (
  `id` int(11) NOT NULL,
  `id_proyecto` varchar(50) NOT NULL,
  `nombre_subvencion` varchar(255) NOT NULL,
  `entidad_financiadora` varchar(255) DEFAULT NULL,
  `monto_subvencion` decimal(15,2) DEFAULT NULL,
  `fecha_inicio_subvencion` date DEFAULT NULL,
  `fecha_fin_subvencion` date DEFAULT NULL,
  `estado_subvencion` enum('Activo','Finalizado','Suspendido','Cancelado') DEFAULT 'Activo',
  `codigo_subvencion` varchar(100) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proyectos_subvencionados`
--

INSERT INTO `proyectos_subvencionados` (`id`, `id_proyecto`, `nombre_subvencion`, `entidad_financiadora`, `monto_subvencion`, `fecha_inicio_subvencion`, `fecha_fin_subvencion`, `estado_subvencion`, `codigo_subvencion`, `observaciones`, `created_at`, `updated_at`) VALUES
(2, '144', 'sdfgds', 'Direccion de innovacion  transferencia tecnologica', 45454.00, '2025-05-06', '2026-07-06', 'Activo', 'SUB-2025-001', 'dsfgggdfs', '2025-07-25 18:56:51', '2025-07-25 18:56:51'),
(3, '143', 'SUBVECION 5G CONCUNRSO', 'UNHEVAL-DITT', 42000.00, '2025-07-30', '2025-08-19', 'Activo', 'SUB-2025-002', '', '2025-08-08 21:05:38', '2025-08-08 21:05:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyecto_aer`
--

CREATE TABLE `proyecto_aer` (
  `id_proyecto_aer` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `id_aer` int(11) NOT NULL COMMENT 'TRIAL',
  `fecha_asignacion` date DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyecto_convenio`
--

CREATE TABLE `proyecto_convenio` (
  `id_proyecto_convenio` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `id_convenio` int(11) NOT NULL COMMENT 'TRIAL',
  `fecha_vinculacion` date DEFAULT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyecto_estudiante`
--

CREATE TABLE `proyecto_estudiante` (
  `id_proyecto_estudiante` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `id_estudiante` int(11) NOT NULL COMMENT 'TRIAL',
  `id_rol_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `fecha_inicio` date NOT NULL COMMENT 'TRIAL',
  `fecha_fin` date DEFAULT NULL COMMENT 'TRIAL',
  `horas_dedicadas` int(11) DEFAULT 0 COMMENT 'TRIAL',
  `comentarios` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyecto_evento`
--

CREATE TABLE `proyecto_evento` (
  `id_proyecto_evento` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `id_evento` int(11) NOT NULL COMMENT 'TRIAL',
  `id_situacion` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `puntaje` decimal(5,2) DEFAULT NULL COMMENT 'TRIAL',
  `puesto` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `comentarios` longtext DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyecto_indicador`
--

CREATE TABLE `proyecto_indicador` (
  `id_proyecto_indicador` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `id_indicador` int(11) NOT NULL COMMENT 'TRIAL',
  `meta_proyecto` decimal(10,2) DEFAULT NULL COMMENT 'TRIAL',
  `fecha_asignacion` date DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyecto_linea`
--

CREATE TABLE `proyecto_linea` (
  `id_proyecto_linea` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `id_linea_investigacion` int(11) NOT NULL COMMENT 'TRIAL',
  `fecha_asignacion` date DEFAULT NULL COMMENT 'TRIAL',
  `comentarios` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes`
--

CREATE TABLE `reportes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titulo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `modelo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `columnas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `filtros` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `es_publico` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reporte_metricas`
--

CREATE TABLE `reporte_metricas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `modelo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tiempo_ejecucion` decimal(10,2) NOT NULL,
  `memoria_utilizada` bigint(20) NOT NULL,
  `registros_procesados` int(11) NOT NULL,
  `consultas_ejecutadas` int(11) NOT NULL,
  `cache_hit` tinyint(1) NOT NULL DEFAULT 0,
  `filtros_aplicados` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `columnas_seleccionadas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reporte_programado`
--

CREATE TABLE `reporte_programado` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_reporte` bigint(20) UNSIGNED NOT NULL,
  `id_usuario` bigint(20) UNSIGNED NOT NULL,
  `frecuencia` enum('diario','semanal','mensual','trimestral','anual') NOT NULL,
  `formato` enum('excel','pdf','csv') NOT NULL DEFAULT 'excel',
  `enviar_email` tinyint(1) NOT NULL DEFAULT 0,
  `guardar_archivo` tinyint(1) NOT NULL DEFAULT 1,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `proxima_ejecucion` datetime NOT NULL,
  `ultima_ejecucion` datetime DEFAULT NULL,
  `ultimo_estado` enum('pendiente','exitoso','fallido') NOT NULL DEFAULT 'pendiente',
  `ultimo_error` text DEFAULT NULL,
  `total_ejecuciones` int(11) NOT NULL DEFAULT 0,
  `intentos_fallidos` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resolucion_indecopi`
--

CREATE TABLE `resolucion_indecopi` (
  `id_resolucion` int(11) NOT NULL COMMENT 'TRIAL',
  `id_solicitud_pi` int(11) NOT NULL COMMENT 'TRIAL',
  `numero_resolucion` varchar(50) NOT NULL COMMENT 'TRIAL',
  `fecha_resolucion` date NOT NULL COMMENT 'TRIAL',
  `tipo_resolucion` varchar(12) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resumen_proyecto`
--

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
(52, 141, 'PROYECTO 01', 'PROYECTO 01', 'PROYECTO 01', '2025-07-17 14:55:17', '2025-07-17 14:55:17', 1, NULL),
(53, 142, 'PROYECTO 02', 'PROYECTO 02', 'PROYECTO 02', '2025-07-17 14:57:21', '2025-07-17 14:57:21', 1, NULL),
(54, 143, 'PROYECTO_03', 'PROYECTO_03', 'PROYECTO_03', '2025-07-17 14:59:08', '2025-07-17 14:59:08', 1, NULL),
(55, 144, 'PROYECTO_04', 'PROYECTO_04', 'PROYECTO_04', '2025-07-17 15:01:05', '2025-07-17 15:01:05', 1, NULL),
(56, 145, 'PROYECTO_05', 'PROYECTO_05', 'PROYECTO_05', '2025-07-17 15:03:17', '2025-07-17 15:03:17', 1, NULL),
(57, 146, 'HOLA 2', 'HOLA 2', 'HOLA 2', '2025-08-01 21:55:42', '2025-08-01 21:56:07', 1, NULL),
(58, 147, 'abc', 'abc', 'abc', '2025-08-04 23:33:04', '2025-08-04 23:33:04', 1, NULL),
(59, 148, 'dsfgsdfg', 'sdfgdgfs', 'dsfgdfsfd', '2025-08-05 17:04:09', '2025-08-05 17:04:09', 1, NULL),
(60, 149, 'aja capacidad técnica y limitada valorización de las papas nativas en el centro poblado de Huallmish, lo que reduce las oportunidades de generar valor agregado y acceder a mejores mercados para los productores locales.', 'Productores de papa de la asociación “Los pioneros de Huallmish” y sus familias (incluidos hijos de productores).', 'Fortalecer las capacidades técnicas de los productores, brindar asistencia técnica para desarrollar derivados de papa nativa y promover su participación en ferias para difundir y comercializar estos productos.', '2025-08-08 15:15:58', '2025-08-08 15:15:58', 1, NULL),
(61, 150, 'Falta de datos precisos sobre el contenido proteico en cuajos de bovino y ovino, lo que dificulta estandarizar procesos y optimizar la producción de quesos.', 'Industria láctea, productores y tecnólogos de alimentos dedicados a la elaboración de quesos.', 'Aplicar el método de Lowry para determinar y comparar la concentración de proteínas en cuajos bovino y ovino, generando información para mejorar procesos y calidad del producto.', '2025-08-08 17:28:46', '2025-08-08 17:28:46', 1, NULL),
(62, 151, 'Pérdida del nogal andino por tala indiscriminada, dependencia total de lúpulo importado en cervezas artesanales y desaprovechamiento de cáscaras de café como residuo.', 'Recolectores de hojas de nogal, pequeños caficultores y consumidores de cerveza artesanal sostenible.', 'Reemplazar el lúpulo por hojas de nogal y saborizar con cáscaras de café, promoviendo insumos locales y economía circular.', '2025-08-08 17:38:31', '2025-08-08 17:38:31', 1, NULL),
(63, 152, 'Falta de materiales constructivos sostenibles y de bajo costo que aprovechen fibras naturales como la cabuya, con propiedades mecánicas y térmicas adecuadas.', 'Industrias de la construcción y comunidades rurales interesadas en soluciones ecoamigables.', 'Desarrollar biomateriales rígidos y paneles termoaislantes a partir de fibra de cabuya y aditivos naturales.', '2025-08-08 18:00:57', '2025-08-08 18:00:57', 1, NULL),
(64, 153, 'Escasez de materiales ópticos difusores eficientes y de bajo costo; los métodos actuales requieren procesos complejos y costosos.', 'Industria óptica, investigadores en fotónica, fabricantes de dispositivos solares y de imagen.', 'Desarrollar un difusor óptico eficiente a partir de micelio del hongo Trichoderma atroviride, usando su estructura filamentosa como plantilla biológica.', '2025-08-08 18:06:07', '2025-08-08 18:06:07', 1, NULL),
(65, 154, 'ggg', 'ggg', 'ggg', '2025-08-08 19:50:42', '2025-08-08 19:50:42', 1, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol_permiso`
--

CREATE TABLE `rol_permiso` (
  `id_rol_permiso` int(11) NOT NULL COMMENT 'TRIAL',
  `id_rol_usuario` int(11) NOT NULL COMMENT 'TRIAL',
  `id_permiso` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol_proyecto`
--

CREATE TABLE `rol_proyecto` (
  `id_rol_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre_rol` varchar(50) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `es_lider` tinyint(1) DEFAULT 0 COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `rol_proyecto`
--

INSERT INTO `rol_proyecto` (`id_rol_proyecto`, `nombre_rol`, `descripcion`, `es_lider`, `activo`, `trial684`) VALUES
(1, 'Líder de Proyecto', 'Responsable principal', 1, 1, 'T'),
(2, 'Investigador', 'Participa en la investigación', 0, 1, 'T'),
(3, 'Asesor', 'Proporciona orientación', 0, 1, 'T'),
(4, 'Colaborador', 'Apoya en tareas específicas', 0, 1, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol_usuario`
--

CREATE TABLE `rol_usuario` (
  `id_rol_usuario` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre_rol` varchar(50) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `nivel_permisos` int(11) DEFAULT 1 COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `rol_usuario`
--

INSERT INTO `rol_usuario` (`id_rol_usuario`, `nombre_rol`, `descripcion`, `nivel_permisos`, `activo`, `trial681`) VALUES
(1, 'Administrador', 'Acceso completo al sistema', 4, 1, 'T'),
(2, 'Coordinador', 'Gestión de proyectos y eventos', 3, 1, 'T'),
(3, 'Docente', 'Participación en proyectos', 2, 1, 'T'),
(4, 'Estudiante', 'Acceso limitado a funcionalidades', 1, 1, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sectores_aplicacion`
--

CREATE TABLE `sectores_aplicacion` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Sectores de aplicación industrial o social.';

--
-- Volcado de datos para la tabla `sectores_aplicacion`
--

INSERT INTO `sectores_aplicacion` (`id`, `nombre`, `descripcion`, `activo`) VALUES
(1, 'Salud y Biotecnología', NULL, 1),
(2, 'Agroindustria y Alimentación', NULL, 1),
(3, 'Tecnologías de la Información y Comunicación (TIC)', NULL, 1),
(4, 'Energía y Medio Ambiente', NULL, 1),
(5, 'Minería y Materiales', NULL, 1),
(6, 'Construcción e Infraestructura', NULL, 1),
(7, 'Educación', NULL, 1),
(8, 'Gobierno y Sector Público', NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `semillero`
--

CREATE TABLE `semillero` (
  `id_semillero` int(11) NOT NULL COMMENT 'TRIAL',
  `codigo` varchar(20) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(100) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `mision` longtext DEFAULT NULL COMMENT 'TRIAL',
  `vision` longtext DEFAULT NULL COMMENT 'TRIAL',
  `fecha_creacion` date NOT NULL COMMENT 'TRIAL',
  `email_contacto` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `id_coordinador` int(11) NOT NULL COMMENT 'TRIAL',
  `id_documento_constitucion` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `semillero`
--

INSERT INTO `semillero` (`id_semillero`, `codigo`, `nombre`, `descripcion`, `mision`, `vision`, `fecha_creacion`, `email_contacto`, `id_coordinador`, `id_documento_constitucion`, `created_at`, `updated_at`, `activo`, `trial687`) VALUES
(3, 'SEM-2025-0001', 'Inteligencia Artificial y Machine Learning', 'Semillero enfocado en el desarrollo de soluciones de IA para problemas locales.', 'Desarrollar investigación en IA', 'Ser referente en IA', '2024-12-01', 'ia@unheval.edu.pe', 1, 1, '2025-08-09 20:10:35', '2025-08-09 20:10:35', 1, NULL),
(4, 'SEM-2025-0002', 'Biotecnología Aplicada', 'Investigación en biotecnología para el desarrollo sostenible.', 'Desarrollar biotecnología', 'Ser referente en biotecnología', '2024-10-01', 'biotech@unheval.edu.pe', 1, 1, '2025-08-09 20:10:35', '2025-08-09 20:10:35', 1, NULL),
(5, 'SEM-2025-0003', 'Tecnologías Verdes y Energías Renovables', 'Desarrollo de tecnologías limpias y sistemas de energía renovable.', 'Desarrollar tecnologías verdes', 'Ser referente en energías renovables', '2025-01-15', 'green@unheval.edu.pe', 1, 1, '2025-08-09 20:10:35', '2025-08-09 20:10:35', 1, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `semillero_integrante`
--

CREATE TABLE `semillero_integrante` (
  `id_semillero_integrante` int(11) NOT NULL COMMENT 'TRIAL',
  `id_semillero` int(11) NOT NULL COMMENT 'TRIAL',
  `id_persona` int(11) NOT NULL COMMENT 'TRIAL',
  `id_rol_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `fecha_ingreso` date DEFAULT NULL COMMENT 'TRIAL',
  `fecha_salida` date DEFAULT NULL COMMENT 'TRIAL',
  `motivo_salida` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `semillero_proyecto`
--

CREATE TABLE `semillero_proyecto` (
  `id_semillero_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `id_semillero` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `fecha_asignacion` date DEFAULT NULL COMMENT 'TRIAL',
  `comentarios` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL COMMENT 'TRIAL',
  `user_id` bigint(20) DEFAULT NULL COMMENT 'TRIAL',
  `ip_address` varchar(45) DEFAULT NULL COMMENT 'TRIAL',
  `user_agent` longtext DEFAULT NULL COMMENT 'TRIAL',
  `payload` longtext NOT NULL COMMENT 'TRIAL',
  `last_activity` int(11) NOT NULL COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `situacion`
--

CREATE TABLE `situacion` (
  `id_situacion` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(30) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `situacion`
--

INSERT INTO `situacion` (`id_situacion`, `nombre`, `descripcion`, `activo`, `trial681`) VALUES
(1, 'Ganador', 'Obtuvo el primer lugar', 1, 'T'),
(2, 'Finalista', 'Seleccionado entre los mejores', 1, 'T'),
(3, 'Participante', 'Participó en el evento', 1, 'T'),
(4, 'No Calificado', 'No cumplió los criterios', 1, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud_pi`
--

CREATE TABLE `solicitud_pi` (
  `id_solicitud_pi` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `tipo_pi` varchar(20) NOT NULL COMMENT 'TRIAL',
  `estado` varchar(12) DEFAULT 'En Trámite' COMMENT 'TRIAL',
  `fecha_solicitud` date NOT NULL COMMENT 'TRIAL',
  `numero_expediente` varchar(50) DEFAULT NULL COMMENT 'TRIAL',
  `id_representante` int(11) NOT NULL COMMENT 'TRIAL',
  `observaciones` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `spin_offs`
--

CREATE TABLE `spin_offs` (
  `id` int(11) NOT NULL,
  `id_transferencia` int(11) NOT NULL,
  `nombre_empresa` varchar(255) NOT NULL,
  `ruc` varchar(11) DEFAULT NULL,
  `fecha_creacion` date DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `objetivos` text DEFAULT NULL,
  `id_lider_emprendedor` int(11) DEFAULT NULL COMMENT 'Referencia a la tabla persona',
  `creado_por` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `activo` tinyint(1) DEFAULT 1,
  `estado_spin_off_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sector_industrial` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Gestión de empresas de base tecnológica (Spin-Offs).';

--
-- Volcado de datos para la tabla `spin_offs`
--

INSERT INTO `spin_offs` (`id`, `id_transferencia`, `nombre_empresa`, `ruc`, `fecha_creacion`, `descripcion`, `objetivos`, `id_lider_emprendedor`, `creado_por`, `created_at`, `updated_at`, `activo`, `estado_spin_off_id`, `sector_industrial`) VALUES
(2, 4, 'dlñjk aflksjfñ jklsakj lfasdj kñfjñl kjñ lk', '10710611489', '2025-08-01', 'dsfgklj adjklkjñsdfgñglkj d', NULL, 7270, NULL, '2025-08-09 09:02:11', '2025-08-09 09:02:11', 1, 3, NULL),
(3, 1, 'sñld{fkg{dgñlkjdgñldkjg jk', '10710611480', '2025-07-28', 'dñi gshdñkfgfkgsd ksgñjldsgsdggsdkjñl sjl ñdfk', NULL, 6770, NULL, '2025-08-09 09:13:02', '2025-08-09 09:15:21', 1, 4, 'aklsd fñlasdfjaksdñfjlfs kj'),
(4, 5, 'sñld{fkg{dgñlkjdgñldkjg jkas asfdñl jl', '10710611410', '2025-05-06', 'sd jfjkñldafñjkfñkjldsf jkadfs jklsdñfl j', NULL, 6882, NULL, '2025-08-09 09:16:31', '2025-08-09 09:16:31', 1, 2, 'aljkfkljsñdfñfdsjk');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sub_linea_investigacion`
--

CREATE TABLE `sub_linea_investigacion` (
  `id` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(255) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `id_linea_investigacion` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `sub_linea_investigacion`
--

INSERT INTO `sub_linea_investigacion` (`id`, `nombre`, `descripcion`, `activo`, `id_linea_investigacion`, `created_at`, `updated_at`, `trial687`) VALUES
(162, 'Gestión curricular', 'Desarrollo y gestión de currículos educativos', 1, 198, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(163, 'Formación docente', 'Capacitación y desarrollo profesional docente', 1, 198, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(164, 'Gestión administrativa y pedagógica', 'Administración educativa y procesos pedagógicos', 1, 198, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(165, 'Políticas educativas', 'Análisis y desarrollo de políticas educativas', 1, 198, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(166, 'Gestión de contenidos disciplinares', 'Desarrollo de contenidos específicos por disciplina', 1, 198, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(167, 'Educación, cultura, valores y comunidad', 'Educación intercultural y valores comunitarios', 1, 198, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(168, 'Desarrollo infantil temprano', 'Educación inicial y desarrollo infantil', 1, 198, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(169, 'Oportunidades y resultados educativos de igual calidad', 'Equidad y calidad educativa', 1, 198, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(170, 'Epistemología educativa', 'Fundamentos teóricos de la educación', 1, 198, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(171, 'Patrimonio cultural y natural', 'Conservación y gestión del patrimonio', 1, 199, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(172, 'Alimentos, bebidas y gastronomía', 'Estudios gastronómicos y alimentarios', 1, 199, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(173, 'Turismo y comunidades', 'Desarrollo turístico comunitario', 1, 199, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(174, 'Interculturalidad', 'Estudios interculturales y diversidad', 1, 199, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(175, 'Planificación y ordenamiento del espacio turístico', 'Ordenamiento territorial turístico', 1, 199, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(176, 'Contabilidad', 'Sistemas y procesos contables', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(177, 'Auditoría y control interno', 'Sistemas de auditoría y control', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(178, 'Micro y pequeñas empresas', 'Desarrollo de MYPES', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(179, 'Costos evolutivos', 'Análisis y gestión de costos', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(180, 'Contabilidad y sus aplicaciones', 'Aplicaciones contables especializadas', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(181, 'Oferta-demanda de bienes servicios y regionales', 'Análisis de mercados regionales', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(182, 'Crecimiento y desarrollo económico local y regional', 'Desarrollo económico territorial', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(183, 'Potencialidades de exportación e importación de la economía regional', 'Comercio exterior regional', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(184, 'Gestión empresarial: gerencia estratégica, finanzas, operaciones y marketing', 'Gestión integral empresarial', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(185, 'Gestión pública: planeamiento estratégico y administración pública', 'Administración del sector público', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(186, 'Gestión pública y privada del turismo', 'Gestión turística integral', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(187, 'Análisis y planificación financiera', 'Planificación y análisis financiero', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(188, 'Mercados financieros', 'Análisis de mercados financieros', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(189, 'Auditoría contable y financiera y responsabilidad social', 'Auditoría y responsabilidad social empresarial', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(190, 'Gestión en nuevas tecnologías y riesgos empresariales', 'Tecnología y gestión de riesgos', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(191, 'Gestión empresarial y gobierno corporativo', 'Gobierno corporativo y gestión', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(192, 'Planificación operativa', 'Planificación de operaciones', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(193, 'Organización, legislación y práctica tributaria', 'Gestión tributaria empresarial', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(194, 'Gestión organizacional', 'Desarrollo organizacional', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(195, 'Ciencias económicas y sociales', 'Economía y sociedad', 1, 200, '2025-06-23 15:49:00', '2025-06-23 15:49:00', 'T'),
(196, 'Aprendizaje y convivencia democrática', 'Procesos de aprendizaje y convivencia', 1, 201, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(197, 'Desarrollo humano y salud psicológica', 'Desarrollo integral y bienestar psicológico', 1, 201, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(198, 'Promoción de rol psicológico y gestión del talento humano', 'Psicología organizacional y recursos humanos', 1, 201, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(199, 'Comportamiento de riesgo y violencia', 'Prevención de conductas de riesgo', 1, 201, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(200, 'Familia y poblaciones vulnerables', 'Psicología familiar y grupos vulnerables', 1, 201, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(201, 'Ciencia política y relaciones globales', 'Política internacional y relaciones globales', 1, 202, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(202, 'Gestión y administración pública', 'Administración del Estado', 1, 202, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(203, 'Gestión estratégica', 'Planificación estratégica gubernamental', 1, 202, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(204, 'Financiera', 'Finanzas públicas', 1, 202, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(205, 'Educación comercial', 'Educación en comercio y negocios', 1, 202, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(206, 'Teoría organizacional', 'Teorías de la organización pública', 1, 202, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(207, 'Gobernabilidad y democracia', 'Sistemas democráticos y gobernanza', 1, 202, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(208, 'Derecho privado', 'Legislación del derecho privado', 1, 203, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(209, 'Derecho público', 'Legislación del derecho público', 1, 203, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(210, 'Derecho, Estado y sociedad', 'Relaciones jurídicas Estado-sociedad', 1, 203, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(211, 'Ciencias jurídicas, políticas y sociales', 'Interdisciplinariedad jurídica', 1, 203, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(212, 'Derecho y Economía', 'Aspectos jurídicos de la economía', 1, 203, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(213, 'Criminología', 'Estudios criminológicos', 1, 203, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(214, 'Derecho comercial', 'Legislación comercial y empresarial', 1, 203, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(215, 'Derecho penal', 'Legislación penal y procesal penal', 1, 203, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(216, 'Protección de los derechos del niño, niña y adolescente', 'Derechos de la infancia y adolescencia', 1, 203, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(217, 'Factores de riesgo y de protección', 'Prevención y protección jurídica', 1, 203, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(218, 'Comunicología', 'Teorías de la comunicación', 1, 204, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(219, 'Comunicación para el desarrollo', 'Comunicación social y desarrollo', 1, 204, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(220, 'Comunicación periodística', 'Periodismo y medios informativos', 1, 204, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(221, 'Comunicación corporativa', 'Comunicación organizacional', 1, 204, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(222, 'Comunicación multimedial', 'Medios digitales y multimedia', 1, 204, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(223, 'Ciencias sociales', 'Comunicación y ciencias sociales', 1, 204, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(224, 'Educación ambiental', 'Comunicación ambiental', 1, 204, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(225, 'Gerencia social y responsabilidad social empresarial', 'Gestión social empresarial', 1, 205, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(226, 'Políticas Públicas y gerencia social', 'Gestión de políticas sociales', 1, 205, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(227, 'Resolución de conflictos sociales y relaciones comunitarias', 'Mediación y resolución de conflictos', 1, 205, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(228, 'Pobreza, desigualdad y equidad social', 'Estudios de desigualdad social', 1, 205, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(229, 'Gestión ambiental y desarrollo sostenible', 'Sostenibilidad y gestión ambiental', 1, 206, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(230, 'Investigación climática y meteorológica', 'Estudios climáticos y meteorológicos', 1, 206, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(231, 'Ciencias del medio ambiente', 'Investigación ambiental integral', 1, 206, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(232, 'Impacto ambiental de las actividades económicas', 'Evaluación de impacto ambiental', 1, 206, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(233, 'Recursos naturales renovables y no renovables', 'Gestión de recursos naturales', 1, 206, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(234, 'Biología y microbiología', 'Estudios biológicos y microbiológicos', 1, 207, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(235, 'Ecología', 'Estudios ecológicos y biodiversidad', 1, 207, '2025-06-23 15:49:01', '2025-06-23 15:49:01', 'T'),
(236, 'Sistemas agrosilvopastoriles', 'Sistemas integrados de producción agrícola, forestal y ganadera', 1, 208, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(237, 'Colección y conservación de germoplasma', 'Preservación de recursos genéticos vegetales', 1, 208, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(238, 'Sistemas agroforestales y agroecológicos', 'Prácticas sostenibles de producción agrícola y forestal', 1, 208, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(239, 'Manejo de plagas y enfermedades', 'Control y prevención de plagas en cultivos', 1, 208, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(240, 'Manejo Post cosecha', 'Técnicas y procesos posteriores a la cosecha', 1, 208, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(241, 'Ciencias del suelo', 'Estudio y manejo de suelos agrícolas', 1, 208, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(242, 'Sensores remotos y agricultura de precisión', 'Tecnologías de monitoreo remoto para agricultura', 1, 216, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(243, 'Biorremediación y biotecnologías de diagnóstico en la gestión ambiental', 'Técnicas biológicas para remediación ambiental', 1, 216, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(244, 'Sistemas de crianza, nutrición y alimentación animal', 'Manejo integral de sistemas de producción animal', 1, 209, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(245, 'Salud pública, sistemas de calidad de los alimentos e inocuidad alimentaria', 'Control de calidad e inocuidad en productos de origen animal', 1, 209, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(246, 'Diseño de prototipos, automatización, sensores', 'Desarrollo tecnológico para procesos agroindustriales', 1, 210, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(247, 'Gestión agroindustrial, desarrollo de mercados, gestión de residuos, innovación', 'Gestión integral de procesos agroindustriales', 1, 210, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(248, 'Ciencia y tecnología agroindustrial de los procesos alimentarios', 'Investigación en procesos alimentarios agroindustriales', 1, 210, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(249, 'Ciencia y tecnología agroindustrial de los procesos no alimentarios', 'Investigación en procesos no alimentarios agroindustriales', 1, 210, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(250, 'Diagnóstico, tratamiento, prevención y control de las enfermedades de los animales', 'Medicina veterinaria preventiva y curativa', 1, 211, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(251, 'Fisiología, biotecnología reproductiva y mejoramiento genético', 'Reproducción y genética animal', 1, 211, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(252, 'Medicina veterinaria', 'Práctica clínica veterinaria general', 1, 211, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(253, 'Inmunología y sanidad animal', 'Sistemas inmunológicos y salud animal', 1, 211, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(254, 'Ciencias del cuidado de la salud y servicios (administración de hospitales y financiamiento)', 'Gestión de servicios de salud', 1, 212, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(255, 'Gestión y administración de los servicios de salud', 'Administración sanitaria', 1, 212, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(256, 'Políticas de salud, Servicios de salud', 'Desarrollo de políticas sanitarias', 1, 212, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(257, 'Salud pública', 'Salud comunitaria y prevención', 1, 212, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(258, 'Gestión Sanitaria', 'Gestión de sistemas sanitarios', 1, 212, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(259, 'Epidemiología', 'Estudio de patrones de enfermedades', 1, 212, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(260, 'Ciencias socio biomédicas (planificación familiar, salud sexual, efectos políticos y sociales de la investigación biomédica)', 'Investigación biomédica y social', 1, 212, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(261, 'Salud sexual y reproductiva', 'Salud reproductiva y educación sexual', 1, 212, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(262, 'Ciencias del deporte y la aptitud física', 'Medicina deportiva y actividad física', 1, 212, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(263, 'Ética', 'Ética médica y bioética', 1, 212, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(264, 'Estudio de los daños a la salud regional y nacional', 'Epidemiología regional', 1, 212, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(265, 'Mejoramiento de los sistemas de salud y la educación médica', 'Desarrollo de sistemas educativos en salud', 1, 212, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(266, 'Patología', 'Estudio de enfermedades y sus causas', 1, 213, '2025-06-27 13:14:32', '2025-06-27 13:14:32', NULL),
(267, 'Obstetricia y ginecología', 'Salud reproductiva femenina', 1, 214, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(268, 'Odontología especializada', 'Especialidades odontológicas', 1, 214, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(269, 'Recursos tecnológicos para el cuidado de la salud', 'Tecnologías sanitarias', 1, 215, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(270, 'Biomateriales, bioprocesosy tecnologías relacionadas con la salud', 'Biomateriales para aplicaciones médicas', 1, 215, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(271, 'Investigación en Medicina natural', 'Medicina alternativa y natural', 1, 215, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(272, 'Biomateriales, polímeros, bioplásticos, biogeles', 'Desarrollo de materiales de origen biológico', 1, 217, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(273, 'Biotecnología agrícola', 'Aplicaciones biotecnológicas en agricultura', 1, 217, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(274, 'Fitomejoramiento', 'Mejoramiento genético de plantas', 1, 217, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(275, 'Ingeniería de operaciones', 'Optimización de procesos operativos', 1, 218, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(276, 'Procesos de manufactura', 'Tecnologías y métodos de producción', 1, 218, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(277, 'Sistema integrado de la calidad, seguridad y medio ambiente', 'Gestión integrada de calidad y seguridad', 1, 218, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(278, 'Innovación y Gestión estratégica de organizaciones', 'Estrategias de innovación organizacional', 1, 219, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(279, 'Sistemas de automatización y de control de procesos', 'Automatización y control industrial', 1, 219, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(280, 'Ingeniería de sistemas y comunicaciones', 'Diseño de sistemas y redes', 1, 219, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(281, 'Telecomunicaciones', 'Sistemas de comunicación a distancia', 1, 219, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(282, 'Hardware y arquitectura de computadores', 'Diseño de hardware y sistemas', 1, 219, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(283, 'Desarrollo, aplicación y gestión de TICs', 'Tecnologías de información y comunicación', 1, 219, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(284, 'Ingeniería civil e hidráulica', 'Construcción e ingeniería hidráulica', 1, 220, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(285, 'Ingeniería y tecnología de la construcción', 'Tecnologías constructivas', 1, 220, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(286, 'Ingeniería estructural y municipal', 'Estructuras y servicios municipales', 1, 220, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(287, 'Ingeniería vial y del transporte', 'Infraestructura vial y sistemas de transporte', 1, 220, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(288, 'Ingeniería de procesos', 'Diseño y optimización de procesos químicos', 1, 221, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(289, 'Historia', 'Investigación histórica general', 1, 222, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(290, 'Diseño arquitectónico', 'Diseño de edificaciones', 1, 223, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(291, 'Arquitectura y urbanismo', 'Planificación urbana y arquitectónica', 1, 223, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(292, 'Tecnología de materiales', 'Materiales de construcción', 1, 223, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL),
(293, 'Patrimonio arquitectónico', 'Conservación de patrimonio edificado', 1, 223, '2025-06-27 13:14:33', '2025-06-27 13:14:33', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_contrato`
--

CREATE TABLE `tipos_contrato` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Tipos de contrato para la transferencia tecnológica.';

--
-- Volcado de datos para la tabla `tipos_contrato`
--

INSERT INTO `tipos_contrato` (`id`, `nombre`, `descripcion`, `activo`) VALUES
(1, 'Contrato de Licencia', NULL, 1),
(2, 'Contrato de Confidencialidad', NULL, 1),
(3, 'Contrato de Colaboración', NULL, 1),
(4, 'Acuerdo de Transferencia de Material', NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_propiedad_intelectual`
--

CREATE TABLE `tipos_propiedad_intelectual` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipos_propiedad_intelectual`
--

INSERT INTO `tipos_propiedad_intelectual` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Sin Protección', '2025-08-07 08:43:04', '2025-08-07 08:43:04'),
(2, 'Patente', '2025-08-07 08:43:04', '2025-08-07 08:43:04'),
(3, 'Modelo de Utilidad', '2025-08-07 08:43:04', '2025-08-07 08:43:04'),
(4, 'Marca', '2025-08-07 08:43:04', '2025-08-07 08:43:04'),
(5, 'Copyright', '2025-08-07 08:43:04', '2025-08-07 08:43:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_transferencia`
--

CREATE TABLE `tipos_transferencia` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `modalidades` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `modalidad` enum('Comercial','No Comercial','Empresa de Base Tecnológica') NOT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipos_transferencia`
--

INSERT INTO `tipos_transferencia` (`id`, `nombre`, `modalidades`, `descripcion`, `modalidad`, `activo`) VALUES
(1, 'Comercial', '[\"Licencia\",\"Consultor\\u00eda\",\"Asesoramiento\"]', 'Transferencia orientada a generar ingresos mediante la aplicación de conocimiento y resultados de investigación en el sector productivo.', 'Comercial', 1),
(2, 'No Comercial', '[\"Acuerdos de colaboraci\\u00f3n\",\"Capacitaci\\u00f3n y formaci\\u00f3n\",\"Publicaciones y divulgaci\\u00f3n\"]', 'Transferencia que busca compartir y difundir el conocimiento universitario sin fines de lucro directo, con impacto social y formativo.', 'Comercial', 1),
(3, 'Generación de Empresas de Base Tecnológica', '[\"Spin-off\",\"Startups\"]', 'Transferencia que implica crear empresas para aplicar y comercializar innovaciones desarrolladas en la universidad.', 'Comercial', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_colaboracion`
--

CREATE TABLE `tipo_colaboracion` (
  `id_tipo_colaboracion` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(50) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `tipo_colaboracion`
--

INSERT INTO `tipo_colaboracion` (`id_tipo_colaboracion`, `nombre`, `descripcion`, `created_at`, `updated_at`, `activo`, `trial687`) VALUES
(1, 'Investigación Conjunta', 'Colaboración en proyectos', '2025-05-27 09:08:34', '2025-05-27 09:08:34', 1, 'T'),
(2, 'Intercambio Académico', 'Movilidad estudiantil o docente', '2025-05-27 09:08:34', '2025-05-27 09:08:34', 1, 'T'),
(3, 'Transferencia Tecnológica', 'Transferencia de conocimiento', '2025-05-27 09:08:34', '2025-05-27 09:08:34', 1, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_docum`
--

CREATE TABLE `tipo_docum` (
  `id_tipo_docum` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(50) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `extension_permitida` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `max_tamano_mb` int(11) DEFAULT 10 COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `tipo_docum`
--

INSERT INTO `tipo_docum` (`id_tipo_docum`, `nombre`, `descripcion`, `extension_permitida`, `max_tamano_mb`, `activo`, `trial681`) VALUES
(1, 'Informe Técnico', 'Resultados técnicos del proyecto', '.pdf,.docx', 10, 1, 'T'),
(2, 'Presentación', 'Diapositivas para exposiciones', '.pptx,.pdf', 15, 1, 'T'),
(3, 'Contrato', 'Documentos legales', '.pdf', 5, 1, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_doc_person`
--

CREATE TABLE `tipo_doc_person` (
  `id_tipo_doc_person` int(11) NOT NULL COMMENT 'TRIAL',
  `tipo` varchar(50) NOT NULL COMMENT 'TRIAL',
  `descripcion` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `tipo_doc_person`
--

INSERT INTO `tipo_doc_person` (`id_tipo_doc_person`, `tipo`, `descripcion`, `activo`, `trial677`) VALUES
(1, 'DNI', 'Documento Nacional de Identidad', 1, 'T'),
(2, 'CODIGO', 'Codigo de estudiante UNHEVAL', 1, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_evento`
--

CREATE TABLE `tipo_evento` (
  `id_tipo_evento` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(50) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `tipo_evento`
--

INSERT INTO `tipo_evento` (`id_tipo_evento`, `nombre`, `descripcion`, `activo`, `trial681`) VALUES
(1, 'Feria de Innovación', 'Presentación de proyectos innovadores', 1, 'T'),
(2, 'Congreso Académico', 'Compartir investigaciones', 1, 'T'),
(3, 'Hackathon', 'Competencia de desarrollo', 1, 'T'),
(4, 'Seminario', 'Sesión educativa', 1, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_persona`
--

CREATE TABLE `tipo_persona` (
  `id_tipo_persona` int(11) NOT NULL COMMENT 'TRIAL',
  `tipo` varchar(30) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `tipo_persona`
--

INSERT INTO `tipo_persona` (`id_tipo_persona`, `tipo`, `descripcion`, `activo`, `trial677`) VALUES
(1, 'Estudiante', 'Persona matriculada en un la UNHEVAL', 1, 'T'),
(2, 'Docente', 'Persona que imparte clases o investiga', 1, 'T'),
(3, 'Administrativo', 'Personal de soporte administrativo', 1, 'T'),
(4, 'Externo', 'Colaborador no vinculado directamente', 1, 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_proyecto`
--

CREATE TABLE `tipo_proyecto` (
  `id_tipo_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(50) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `requiere_fondos` tinyint(1) DEFAULT 0 COMMENT 'TRIAL',
  `requiere_comite` tinyint(1) DEFAULT 0 COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `tipo_proyecto`
--

INSERT INTO `tipo_proyecto` (`id_tipo_proyecto`, `nombre`, `descripcion`, `requiere_fondos`, `requiere_comite`, `activo`, `trial681`, `created_at`, `updated_at`) VALUES
(1, 'Proyecto de Tesis', 'Trabajo de grado', 1, 0, 1, 'T', NULL, NULL),
(2, 'Proyectos de Investigación Docente', 'Desarrollo de nuevos productos o servicios', 1, 1, 1, 'T', NULL, NULL),
(3, 'Proyectos de Semilleros de Investigación', 'Proyectos de Semilleros de Investigación', 0, 0, 1, 'T', NULL, NULL),
(5, 'Proyectos Especiales', 'Proyectos especiales de investigación e innovación', 0, 0, 1, 'T', NULL, NULL),
(6, 'Proyectos de Responsabilidad Social', 'Proyectos enfocados en responsabilidad social universitaria', 1, 1, 1, 'T', NULL, NULL),
(7, 'Proyectos del Curso Estudiante', 'Proyectos académicos desarrollados en el marco de cursos específicos', 0, 0, 1, 'T', NULL, NULL),
(8, 'Proyectos de Innovacion', 'Proyectos de Innovacion', 1, 1, 1, 'T', NULL, NULL),
(9, 'Investigación Aplicada', 'Proyectos de investigación con aplicación práctica', 0, 0, 1, NULL, '2025-08-07 22:39:53', '2025-08-07 22:39:53'),
(10, 'Desarrollo Tecnológico', 'Desarrollo de nuevas tecnologías o mejora de existentes', 0, 0, 1, NULL, '2025-08-07 22:39:53', '2025-08-07 22:39:53'),
(11, 'Innovación Social', 'Proyectos enfocados en resolver problemas sociales', 0, 0, 1, NULL, '2025-08-07 22:39:53', '2025-08-07 22:39:53'),
(12, 'Emprendimiento', 'Proyectos con potencial comercial o de negocio', 0, 0, 1, NULL, '2025-08-07 22:39:53', '2025-08-07 22:39:53'),
(13, 'Tesis', 'Proyectos de tesis de pregrado o posgrado', 0, 0, 1, NULL, '2025-08-07 22:39:53', '2025-08-07 22:39:53'),
(14, 'Extensión Universitaria', 'Proyectos de vinculación con la comunidad', 0, 0, 1, NULL, '2025-08-07 22:39:53', '2025-08-07 22:39:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_unidads`
--

CREATE TABLE `tipo_unidads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `transferencias_tecnologicas`
--

CREATE TABLE `transferencias_tecnologicas` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `resumen` text DEFAULT NULL,
  `antecedentes` text DEFAULT NULL,
  `problema_soluciona` text DEFAULT NULL,
  `descripcion_tecnologia` text DEFAULT NULL,
  `id_proyecto` int(11) DEFAULT NULL COMMENT 'Referencia a la tabla de proyectos',
  `id_investigador_principal` int(11) NOT NULL,
  `id_tipo_transferencia` int(11) DEFAULT NULL,
  `modalidad` varchar(255) DEFAULT NULL,
  `nivel_trl` int(11) DEFAULT NULL,
  `estado_desarrollo_id` bigint(20) UNSIGNED DEFAULT NULL,
  `propiedad_intelectual_id` bigint(20) UNSIGNED DEFAULT NULL,
  `estado_id` bigint(20) UNSIGNED DEFAULT NULL,
  `id_area_investigacion` int(11) DEFAULT NULL,
  `id_sector_aplicacion` int(11) DEFAULT NULL,
  `fecha_solicitud` date DEFAULT NULL,
  `fecha_aprobacion` date DEFAULT NULL,
  `creado_por` int(11) DEFAULT NULL COMMENT 'Referencia al usuario que crea el registro',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Tabla principal para la gestión de transferencias tecnológicas.';

--
-- Volcado de datos para la tabla `transferencias_tecnologicas`
--

INSERT INTO `transferencias_tecnologicas` (`id`, `titulo`, `resumen`, `antecedentes`, `problema_soluciona`, `descripcion_tecnologia`, `id_proyecto`, `id_investigador_principal`, `id_tipo_transferencia`, `modalidad`, `nivel_trl`, `estado_desarrollo_id`, `propiedad_intelectual_id`, `estado_id`, `id_area_investigacion`, `id_sector_aplicacion`, `fecha_solicitud`, `fecha_aprobacion`, `creado_por`, `created_at`, `updated_at`, `deleted_at`, `activo`) VALUES
(1, 'transferencia 2', 'ñldsk gjdlksfjgñdflkjgsdlfk j', 'dfg sdfgdsdg fgdsf  dg', 'dgfgsfd gfgg dgsdg', 'dfxg fgsddfgggds g d', 143, 6770, 3, 'Spin-off', 4, 2, 2, 2, NULL, 7, '2025-08-07', NULL, NULL, '2025-08-07 08:51:05', '2025-08-07 13:06:33', NULL, 1),
(2, 'sdfkljg sñldfkñ sdlfgjksdfg lkdsfgj', 'dlsfñkfjgñslkdjgsdñf glñdlksfkgj ds fñlkgsdñjlkj', 'ñlkdj fgskjgñdfkl', 'dsg dsgsd{ lgsdfljgsdñflkgjsñlk', 'ñlkrj gñdlsfk jsdñflkjk dgñdlfkjsgdñlkfdjs', 143, 6770, 1, 'Consultoría', 5, 1, 1, 1, NULL, 7, '2025-08-07', '2025-08-15', NULL, '2025-08-07 08:51:48', '2025-08-07 12:32:53', '2025-08-07 12:32:53', 1),
(3, 'transferencia 1', 'lk gjslsñdkj gñldkjf sñdflkj sdñfl kjd', 'dfskñlj gfdsñldkfgkfsdkjñlsjksdfkñ l', 'ljkdfñskfdjsñgkdfl jkgsdfñj klgdsñjl kgdj fkl', 'sdfñkl gsdflgkjsd kjlñsdfksfdj dfkjl', 143, 6777, 1, 'Licencias', 4, 1, 4, 2, NULL, 4, '2025-08-07', NULL, NULL, '2025-08-07 12:32:19', '2025-08-07 13:35:04', NULL, 1),
(4, 'ddddddddddddddddddddddddddddddddddddd', 'dddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd', 'dddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd', 'dddddddddddddddddddddddddddddddddddddddddddddddddddddd', 'ddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd', 154, 7270, 3, 'Spin-off', 3, 1, 3, 4, NULL, 8, '2025-08-08', NULL, NULL, '2025-08-08 20:14:47', '2025-08-08 20:14:47', NULL, 1),
(5, 'dkjfg ñdslgjdkñl', 'ñlkj gñsldkfjñdlkfgñl', 'sa djñkfld ñlfj fasñjk fsadñkljfañ skjldjkñasfjkñafsdkjñ ñakjlfss kjñfl', 'sa djñkfld ñlfj fasñjk fsadñkljfañ skjldjkñasfjkñafsdkjñ ñakjlfss kjñfl', 'sa djñkfld ñlfj fasñjk fsadñkljfañ skjldjkñasfjkñafsdkjñ ñakjlfss kjñfl', 153, 6882, 1, 'Licencias', 3, 2, 2, 3, NULL, 7, '2025-08-09', NULL, NULL, '2025-08-09 08:41:51', '2025-08-09 08:41:51', NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `transferencia_tecnologica`
--

CREATE TABLE `transferencia_tecnologica` (
  `id_transferencia` int(11) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `tipo_transferencia` varchar(20) NOT NULL COMMENT 'TRIAL',
  `fecha_inicio` date NOT NULL COMMENT 'TRIAL',
  `fecha_fin` date DEFAULT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `nivel_transferencia` varchar(5) DEFAULT 'Media' COMMENT 'TRIAL',
  `potencial_comercial` varchar(12) DEFAULT 'Mixto' COMMENT 'TRIAL',
  `trl` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `potencial_patente` tinyint(1) DEFAULT 0 COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `trl`
--

CREATE TABLE `trl` (
  `id` int(11) NOT NULL COMMENT 'TRIAL',
  `siglas` varchar(10) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext NOT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `trl`
--

INSERT INTO `trl` (`id`, `siglas`, `descripcion`, `activo`, `created_at`, `updated_at`, `trial677`) VALUES
(1, 'TRL 1', 'Idea inicial o concepto nuevo.', 1, '2025-06-09 15:20:47', '2025-06-09 15:20:47', 'T'),
(2, 'TRL 2', 'Se estudia cómo funcionaría.', 1, '2025-06-09 15:20:47', '2025-06-09 15:20:47', 'T'),
(3, 'TRL 3', 'Se prueba en laboratorio si es posible.', 1, '2025-06-09 15:20:47', '2025-06-09 15:20:47', 'T'),
(4, 'TRL 4', 'Prototipo básico funcional en pruebas.', 1, '2025-06-09 15:20:47', '2025-06-09 15:20:47', 'T'),
(5, 'TRL 5', 'Se prueba el prototipo en condiciones simuladas.', 1, '2025-06-09 15:20:47', '2025-06-09 15:20:47', 'T'),
(6, 'TRL 6', 'Prototipo más avanzado probado en campo limitado.', 1, '2025-06-09 15:20:47', '2025-06-09 15:20:47', 'T'),
(7, 'TRL 7', 'Se valida el sistema completo en un entorno real.', 1, '2025-06-09 15:20:47', '2025-06-09 15:20:47', 'T'),
(8, 'TRL 8', 'Listo para fabricarse y usarse de forma comercial.', 1, '2025-06-09 15:20:47', '2025-06-09 15:20:47', 'T'),
(9, 'TRL 9', 'Producto funcionando en el mundo real.', 1, '2025-06-09 15:20:47', '2025-06-09 15:20:47', 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidad_administrativas`
--

CREATE TABLE `unidad_administrativas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `id_tipo_unidad` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidad_medida`
--

CREATE TABLE `unidad_medida` (
  `id_unidad_medida` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(20) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `unidad_medida`
--

INSERT INTO `unidad_medida` (`id_unidad_medida`, `nombre`, `descripcion`, `trial684`) VALUES
(1, 'Porcentaje', 'Medida en porcentaje', 'T'),
(2, 'Unidades', 'Cantidad absoluta', 'T'),
(3, 'Horas', 'Tiempo dedicado', 'T'),
(4, 'Soles', 'Moneda peruana', 'T');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL COMMENT 'TRIAL',
  `id_persona` int(11) NOT NULL COMMENT 'TRIAL',
  `username` varchar(30) NOT NULL COMMENT 'TRIAL',
  `password_hash` varchar(255) NOT NULL COMMENT 'TRIAL',
  `id_rol_usuario` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `ultimo_acceso` datetime DEFAULT NULL COMMENT 'TRIAL',
  `intentos_fallidos` int(11) DEFAULT 0 COMMENT 'TRIAL',
  `estado` varchar(10) DEFAULT 'Pendiente' COMMENT 'TRIAL',
  `token_recuperacion` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `fecha_token` datetime DEFAULT NULL COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `id_persona`, `username`, `password_hash`, `id_rol_usuario`, `created_at`, `updated_at`, `ultimo_acceso`, `intentos_fallidos`, `estado`, `token_recuperacion`, `fecha_token`, `trial681`) VALUES
(1, 1, 'ober', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 1, '2025-05-27 09:11:53', '2025-06-04 10:14:10', '2025-06-04 15:14:10', 0, 'Activo', NULL, NULL, 'T'),
(2, 2, 'alvaro', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 2, '2025-05-27 09:11:53', '2025-05-27 11:18:27', NULL, 0, 'Activo', NULL, NULL, 'T'),
(3, 6736, '22487475', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, 'T'),
(4, 6737, '22514720', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, 'T'),
(5, 6738, '22514774', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, 'T'),
(6, 6739, '22409098', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, 'T'),
(7, 6740, '7869327', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, 'T'),
(8, 6741, '22512749', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, 'T'),
(9, 6742, '7633017', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, 'T'),
(10, 6743, '7559836', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, 'T'),
(11, 6744, '9857011', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, 'T'),
(12, 6745, '20719667', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, 'T'),
(13, 6746, '8313575', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(14, 6747, '22405065', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(15, 6748, '16642964', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(16, 6749, '22405502', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(17, 6750, '22428396', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(18, 6751, '22423226', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(19, 6752, '17817317', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(20, 6753, '22420141', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(21, 6754, '22422073', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(22, 6755, '22406474', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(23, 6756, '22475807', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(24, 6757, '22470932', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(25, 6758, '22412028', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(26, 6759, '22674143', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(27, 6760, '22432324', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(28, 6761, '22737894', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(29, 6762, '22640468', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(30, 6763, '22402848', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(31, 6764, '22487758', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(32, 6765, '22428875', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(33, 6766, '22418030', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(34, 6767, '22415868', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(35, 6768, '4025628', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(36, 6769, '22422313', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(37, 6770, '22669203', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(38, 6771, '22404169', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(39, 6772, '22420798', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(40, 6773, '22513450', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(41, 6774, '22428309', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(42, 6775, '20063064', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(43, 6776, '6728363', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(44, 6777, '40739162', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(45, 6778, '22411123', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(46, 6779, '22459224', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(47, 6780, '22408967', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(48, 6781, '22409783', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(49, 6782, '8879694', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(50, 6783, '7230761', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 3, '2025-06-27 10:27:32', '2025-06-27 10:27:32', NULL, 0, 'Activo', NULL, NULL, NULL),
(52, 7187, 'manuel', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 2, '2025-07-21 17:13:15', '2025-07-21 17:13:15', NULL, 0, 'Activo', NULL, NULL, NULL),
(53, 7188, 'dair', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 2, '2025-07-21 17:13:15', '2025-07-21 17:13:15', NULL, 0, 'Activo', NULL, NULL, NULL),
(54, 7190, 'diana', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 2, '2025-07-21 17:13:15', '2025-07-21 17:13:15', NULL, 0, 'Activo', NULL, NULL, NULL),
(55, 7191, 'ivet', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 2, '2025-07-21 17:13:15', '2025-07-21 17:13:15', NULL, 0, 'Activo', NULL, NULL, NULL),
(56, 7192, 'ronald', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 2, '2025-07-21 17:13:15', '2025-07-21 17:13:15', NULL, 0, 'Activo', NULL, NULL, NULL),
(57, 7193, 'betsy', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 2, '2025-07-21 17:13:15', '2025-07-21 17:13:15', NULL, 0, 'Activo', NULL, NULL, NULL),
(58, 7194, 'gabriela', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 2, '2025-07-21 17:13:15', '2025-07-21 17:13:15', NULL, 0, 'Activo', NULL, NULL, NULL),
(59, 7195, 'nerida', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 2, '2025-07-21 17:13:15', '2025-07-21 17:13:15', NULL, 0, 'Activo', NULL, NULL, NULL),
(60, 7196, 'alejandro', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 2, '2025-07-21 17:13:15', '2025-07-21 17:13:15', NULL, 0, 'Activo', NULL, NULL, NULL),
(61, 7197, 'ever', '$2y$12$KgJdYe5E3lHIhlRrL.UE/OTeAAHAeSKE6FFlwlRv4bG.q0J4bN/vy', 2, '2025-07-21 17:13:15', '2025-07-21 17:13:15', NULL, 0, 'Activo', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `version_documento`
--

CREATE TABLE `version_documento` (
  `id_version` int(11) NOT NULL COMMENT 'TRIAL',
  `id_documento` int(11) NOT NULL COMMENT 'TRIAL',
  `url_archivo` varchar(255) NOT NULL COMMENT 'TRIAL',
  `version` int(11) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vinculacion`
--

CREATE TABLE `vinculacion` (
  `id_vinculacion` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_proyecto` bigint(20) NOT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `vinculacion`
--

INSERT INTO `vinculacion` (`id_vinculacion`, `id_proyecto`, `activo`, `created_at`, `updated_at`, `trial684`) VALUES
(47, 141, 1, '2025-07-17 14:55:17', '2025-07-17 14:55:17', NULL),
(48, 142, 1, '2025-07-17 14:57:21', '2025-07-17 14:57:21', NULL),
(49, 143, 1, '2025-07-17 14:59:08', '2025-07-17 14:59:08', NULL),
(50, 144, 1, '2025-07-17 15:01:05', '2025-07-17 15:01:05', NULL),
(51, 145, 1, '2025-07-17 15:03:17', '2025-07-17 15:03:17', NULL),
(52, 146, 1, '2025-08-01 21:55:42', '2025-08-01 21:55:42', NULL),
(53, 147, 1, '2025-08-04 23:33:04', '2025-08-04 23:33:04', NULL),
(54, 148, 1, '2025-08-05 17:04:36', '2025-08-05 17:04:36', NULL),
(55, 149, 1, '2025-08-08 15:18:13', '2025-08-08 15:18:13', NULL),
(56, 150, 1, '2025-08-08 17:29:18', '2025-08-08 17:29:18', NULL),
(57, 151, 1, '2025-08-08 17:39:43', '2025-08-08 17:39:43', NULL),
(58, 152, 1, '2025-08-08 18:01:09', '2025-08-08 18:01:09', NULL),
(59, 153, 1, '2025-08-08 18:06:25', '2025-08-08 18:06:25', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vinculacion_ods`
--

CREATE TABLE `vinculacion_ods` (
  `id_vinculacion_ods` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_vinculacion` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_ods` bigint(20) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `vinculacion_ods`
--

INSERT INTO `vinculacion_ods` (`id_vinculacion_ods`, `id_vinculacion`, `id_ods`, `created_at`, `updated_at`, `trial687`) VALUES
(104, 47, 2, '2025-07-17 14:55:17', '2025-07-17 14:55:17', NULL),
(105, 47, 3, '2025-07-17 14:55:17', '2025-07-17 14:55:17', NULL),
(106, 48, 2, '2025-07-17 14:57:21', '2025-07-17 14:57:21', NULL),
(107, 49, 11, '2025-07-17 14:59:08', '2025-07-17 14:59:08', NULL),
(108, 49, 12, '2025-07-17 14:59:08', '2025-07-17 14:59:08', NULL),
(109, 50, 10, '2025-07-17 15:01:05', '2025-07-17 15:01:05', NULL),
(110, 50, 12, '2025-07-17 15:01:05', '2025-07-17 15:01:05', NULL),
(113, 52, 1, '2025-08-01 21:56:07', '2025-08-01 21:56:07', NULL),
(114, 52, 2, '2025-08-01 21:56:07', '2025-08-01 21:56:07', NULL),
(115, 53, 2, '2025-08-04 23:33:04', '2025-08-04 23:33:04', NULL),
(116, 53, 4, '2025-08-04 23:33:04', '2025-08-04 23:33:04', NULL),
(117, 54, 12, '2025-08-05 17:04:36', '2025-08-05 17:04:36', NULL),
(118, 55, 13, '2025-08-08 15:18:13', '2025-08-08 15:18:13', NULL),
(119, 56, 13, '2025-08-08 17:29:18', '2025-08-08 17:29:18', NULL),
(120, 57, 2, '2025-08-08 17:39:43', '2025-08-08 17:39:43', NULL),
(121, 58, 12, '2025-08-08 18:01:09', '2025-08-08 18:01:09', NULL),
(122, 59, 12, '2025-08-08 18:06:25', '2025-08-08 18:06:25', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vinculacion_oer`
--

CREATE TABLE `vinculacion_oer` (
  `id_vinculacion_oer` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_vinculacion` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_oer` bigint(20) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `vinculacion_oer`
--

INSERT INTO `vinculacion_oer` (`id_vinculacion_oer`, `id_vinculacion`, `id_oer`, `created_at`, `updated_at`, `trial687`) VALUES
(52, 47, 2, '2025-07-17 14:55:17', '2025-07-17 14:55:17', NULL),
(53, 48, 1, '2025-07-17 14:57:21', '2025-07-17 14:57:21', NULL),
(54, 49, 8, '2025-07-17 14:59:08', '2025-07-17 14:59:08', NULL),
(55, 50, 3, '2025-07-17 15:01:05', '2025-07-17 15:01:05', NULL),
(57, 52, 2, '2025-08-01 21:56:07', '2025-08-01 21:56:07', NULL),
(58, 53, 2, '2025-08-04 23:33:04', '2025-08-04 23:33:04', NULL),
(59, 53, 4, '2025-08-04 23:33:04', '2025-08-04 23:33:04', NULL),
(60, 54, 2, '2025-08-05 17:04:36', '2025-08-05 17:04:36', NULL),
(61, 55, 1, '2025-08-08 15:18:13', '2025-08-08 15:18:13', NULL),
(62, 56, 5, '2025-08-08 17:29:18', '2025-08-08 17:29:18', NULL),
(63, 57, 5, '2025-08-08 17:39:43', '2025-08-08 17:39:43', NULL),
(64, 58, 3, '2025-08-08 18:01:09', '2025-08-08 18:01:09', NULL),
(65, 59, 5, '2025-08-08 18:06:25', '2025-08-08 18:06:25', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vinculacion_oer_aer`
--

CREATE TABLE `vinculacion_oer_aer` (
  `id_vinculacion_oer_aer` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_vinculacion_oer` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_aer` bigint(20) NOT NULL COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

--
-- Volcado de datos para la tabla `vinculacion_oer_aer`
--

INSERT INTO `vinculacion_oer_aer` (`id_vinculacion_oer_aer`, `id_vinculacion_oer`, `id_aer`, `created_at`, `updated_at`, `trial687`) VALUES
(68, 52, 5, '2025-07-17 14:55:17', '2025-07-17 14:55:17', NULL),
(69, 53, 1, '2025-07-17 14:57:21', '2025-07-17 14:57:21', NULL),
(70, 53, 2, '2025-07-17 14:57:21', '2025-07-17 14:57:21', NULL),
(71, 53, 3, '2025-07-17 14:57:21', '2025-07-17 14:57:21', NULL),
(72, 54, 33, '2025-07-17 14:59:08', '2025-07-17 14:59:08', NULL),
(73, 55, 7, '2025-07-17 15:01:05', '2025-07-17 15:01:05', NULL),
(74, 55, 8, '2025-07-17 15:01:05', '2025-07-17 15:01:05', NULL),
(76, 57, 4, '2025-08-01 21:56:07', '2025-08-01 21:56:07', NULL),
(77, 58, 4, '2025-08-04 23:33:04', '2025-08-04 23:33:04', NULL),
(78, 58, 9, '2025-08-04 23:33:04', '2025-08-04 23:33:04', NULL),
(79, 58, 10, '2025-08-04 23:33:04', '2025-08-04 23:33:04', NULL),
(80, 59, 4, '2025-08-04 23:33:04', '2025-08-04 23:33:04', NULL),
(81, 59, 9, '2025-08-04 23:33:04', '2025-08-04 23:33:04', NULL),
(82, 59, 10, '2025-08-04 23:33:04', '2025-08-04 23:33:04', NULL),
(83, 60, 5, '2025-08-05 17:04:36', '2025-08-05 17:04:36', NULL),
(84, 61, 3, '2025-08-08 15:18:13', '2025-08-08 15:18:13', NULL),
(85, 62, 10, '2025-08-08 17:29:18', '2025-08-08 17:29:18', NULL),
(86, 63, 11, '2025-08-08 17:39:43', '2025-08-08 17:39:43', NULL),
(87, 64, 7, '2025-08-08 18:01:09', '2025-08-08 18:01:09', NULL),
(88, 65, 11, '2025-08-08 18:06:25', '2025-08-08 18:06:25', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `actividad_cati`
--
ALTER TABLE `actividad_cati`
  ADD PRIMARY KEY (`id_actividad`),
  ADD KEY `actividad_cati_id_responsable_fkey` (`id_responsable`);

--
-- Indices de la tabla `actividad_formativa`
--
ALTER TABLE `actividad_formativa`
  ADD PRIMARY KEY (`id_actividad_formativa`),
  ADD UNIQUE KEY `actividad_formativa_codigo_unique` (`codigo`);

--
-- Indices de la tabla `actividad_inscripcion`
--
ALTER TABLE `actividad_inscripcion`
  ADD PRIMARY KEY (`id_actividad_inscripcion`),
  ADD KEY `actividad_inscripcion_id_actividad_formativa_index` (`id_actividad_formativa`);

--
-- Indices de la tabla `administrativo`
--
ALTER TABLE `administrativo`
  ADD PRIMARY KEY (`id_administrativo`),
  ADD KEY `administrativo_id_persona_fkey` (`id_persona`),
  ADD KEY `administrativo_id_oficina_foreign` (`id_oficina`);

--
-- Indices de la tabla `aer`
--
ALTER TABLE `aer`
  ADD PRIMARY KEY (`id_aer`),
  ADD UNIQUE KEY `aer_nombre_key` (`nombre`),
  ADD KEY `idx_aer_oer_id` (`oer_id`);

--
-- Indices de la tabla `aer_oer`
--
ALTER TABLE `aer_oer`
  ADD PRIMARY KEY (`id_oer`,`id_aer`),
  ADD KEY `aer_oer_id_oer_index` (`id_oer`),
  ADD KEY `aer_oer_id_aer_index` (`id_aer`);

--
-- Indices de la tabla `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `area_investigacion`
--
ALTER TABLE `area_investigacion`
  ADD PRIMARY KEY (`id_area`),
  ADD UNIQUE KEY `area_investigacion_nombre_key` (`nombre`);

--
-- Indices de la tabla `asesor`
--
ALTER TABLE `asesor`
  ADD PRIMARY KEY (`asesor_id`),
  ADD KEY `idx_asesor_colaboracion` (`id_colaboracion`),
  ADD KEY `idx_asesor_persona` (`id_persona`);

--
-- Indices de la tabla `auditoria_proyecto`
--
ALTER TABLE `auditoria_proyecto`
  ADD PRIMARY KEY (`id_auditoria`),
  ADD KEY `auditoria_proyecto_id_proyecto_fkey` (`id_proyecto`),
  ADD KEY `auditoria_proyecto_id_usuario_fkey` (`id_usuario`);

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `cargo`
--
ALTER TABLE `cargo`
  ADD PRIMARY KEY (`id_cargo`),
  ADD UNIQUE KEY `cargo_nombre_cargo_key` (`nombre_cargo`);

--
-- Indices de la tabla `cargo_administrativo`
--
ALTER TABLE `cargo_administrativo`
  ADD PRIMARY KEY (`id_cargo`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `categoria_indicador`
--
ALTER TABLE `categoria_indicador`
  ADD PRIMARY KEY (`id_categoria_indicador`),
  ADD UNIQUE KEY `categoria_indicador_nombre_categoria_key` (`nombre_categoria`),
  ADD UNIQUE KEY `categoria_indicador_codigo_key` (`codigo`);

--
-- Indices de la tabla `colaboracion`
--
ALTER TABLE `colaboracion`
  ADD PRIMARY KEY (`id_colaboracion`),
  ADD KEY `idx_colaboracion_persona` (`id_persona`),
  ADD KEY `colaboracion_id_proyecto_fkey` (`id_proyecto`);

--
-- Indices de la tabla `colaboraciones`
--
ALTER TABLE `colaboraciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_colaboraciones_proyecto` (`proyecto_id`);

--
-- Indices de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id_comentario`),
  ADD KEY `comentarios_id_persona_fkey` (`id_persona`);

--
-- Indices de la tabla `consultoria_asesoramiento`
--
ALTER TABLE `consultoria_asesoramiento`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_consultoria_proyecto` (`proyecto_id`);

--
-- Indices de la tabla `contratos_transferencia`
--
ALTER TABLE `contratos_transferencia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_contrato_transferencia` (`id_transferencia`),
  ADD KEY `fk_contrato_tipo` (`id_tipo_contrato`),
  ADD KEY `fk_contrato_documento` (`id_documento_adjunto`);

--
-- Indices de la tabla `convenio`
--
ALTER TABLE `convenio`
  ADD PRIMARY KEY (`id_convenio`),
  ADD UNIQUE KEY `convenio_codigo_key` (`codigo`),
  ADD KEY `convenio_id_documento_fkey` (`id_documento`),
  ADD KEY `convenio_id_responsable_interno_fkey` (`id_responsable_interno`);

--
-- Indices de la tabla `criterio_evaluacion`
--
ALTER TABLE `criterio_evaluacion`
  ADD PRIMARY KEY (`id_criterio_evaluacion`),
  ADD KEY `criterio_evaluacion_id_evento_fkey` (`id_evento`);

--
-- Indices de la tabla `cumplimiento`
--
ALTER TABLE `cumplimiento`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cumplimiento_proyecto` (`id_proyecto_subvencionado`),
  ADD KEY `idx_cumplimiento_estado` (`estado`),
  ADD KEY `idx_cumplimiento_prioridad` (`prioridad`),
  ADD KEY `idx_cumplimiento_fechas` (`fecha_vencimiento`);

--
-- Indices de la tabla `curso`
--
ALTER TABLE `curso`
  ADD PRIMARY KEY (`id_curso`),
  ADD UNIQUE KEY `curso_codigo_unique` (`codigo`);

--
-- Indices de la tabla `curso_inscripcion`
--
ALTER TABLE `curso_inscripcion`
  ADD PRIMARY KEY (`id_curso_inscripcion`),
  ADD KEY `curso_inscripcion_id_curso_index` (`id_curso`);

--
-- Indices de la tabla `detalle_evaluacion`
--
ALTER TABLE `detalle_evaluacion`
  ADD PRIMARY KEY (`id_detalle_evaluacion`),
  ADD KEY `detalle_evaluacion_id_criterio_evaluacion_fkey` (`id_criterio_evaluacion`),
  ADD KEY `detalle_evaluacion_id_evaluacion_fkey` (`id_evaluacion`);

--
-- Indices de la tabla `docente_escuela`
--
ALTER TABLE `docente_escuela`
  ADD PRIMARY KEY (`id_docente_escuela`),
  ADD KEY `docente_escuela_id_escuela_fkey` (`id_escuela`);

--
-- Indices de la tabla `documento`
--
ALTER TABLE `documento`
  ADD PRIMARY KEY (`id_documento`),
  ADD KEY `documento_id_persona_subio_fkey` (`id_persona_subio`),
  ADD KEY `documento_id_tipo_docum_fkey` (`id_tipo_docum`);

--
-- Indices de la tabla `escuela`
--
ALTER TABLE `escuela`
  ADD PRIMARY KEY (`id_escuela`),
  ADD UNIQUE KEY `escuela_codigo_key` (`codigo`),
  ADD KEY `escuela_id_areas_fkey` (`id_areas`),
  ADD KEY `escuela_id_facultad_fkey` (`id_facultad`);

--
-- Indices de la tabla `estados_desarrollo`
--
ALTER TABLE `estados_desarrollo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `estados_desarrollo_nombre_unique` (`nombre`);

--
-- Indices de la tabla `estados_spin_off`
--
ALTER TABLE `estados_spin_off`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `estados_spin_off_nombre_unique` (`nombre`);

--
-- Indices de la tabla `estados_transferencia`
--
ALTER TABLE `estados_transferencia`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `estados_transferencia_nombre_unique` (`nombre`);

--
-- Indices de la tabla `estado_proyecto`
--
ALTER TABLE `estado_proyecto`
  ADD PRIMARY KEY (`id_estado_proyecto`),
  ADD UNIQUE KEY `estado_proyecto_nombre_key` (`nombre`);

--
-- Indices de la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD PRIMARY KEY (`id_estudiante`),
  ADD UNIQUE KEY `estudiante_codigo_key` (`codigo`),
  ADD KEY `estudiante_id_escuela_fkey` (`id_escuela`),
  ADD KEY `estudiante_id_persona_fkey` (`id_persona`);

--
-- Indices de la tabla `evaluacion`
--
ALTER TABLE `evaluacion`
  ADD PRIMARY KEY (`id_evaluacion`),
  ADD KEY `evaluacion_id_jurado_proyecto_fkey` (`id_jurado_proyecto`);

--
-- Indices de la tabla `evaluaciones_trl`
--
ALTER TABLE `evaluaciones_trl`
  ADD PRIMARY KEY (`id_evaluacion_trl`),
  ADD KEY `evaluaciones_trl_id_transferencia_fecha_evaluacion_index` (`id_transferencia`,`fecha_evaluacion`),
  ADD KEY `evaluaciones_trl_nivel_trl_actual_aprobado_index` (`nivel_trl_actual`,`aprobado`);

--
-- Indices de la tabla `evaluacion_transferencia`
--
ALTER TABLE `evaluacion_transferencia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_evaluacion_transferencia_proyecto` (`proyecto_id`);

--
-- Indices de la tabla `evento`
--
ALTER TABLE `evento`
  ADD PRIMARY KEY (`id_evento`),
  ADD UNIQUE KEY `evento_codigo_key` (`codigo`),
  ADD KEY `idx_evento_estado` (`estado`),
  ADD KEY `idx_evento_fecha_inicio` (`fecha_inicio`),
  ADD KEY `evento_id_responsable_fkey` (`id_responsable`),
  ADD KEY `evento_id_tipo_evento_fkey` (`id_tipo_evento`);

--
-- Indices de la tabla `externo_empresa`
--
ALTER TABLE `externo_empresa`
  ADD PRIMARY KEY (`id_externo`),
  ADD KEY `id_persona` (`id_persona`);

--
-- Indices de la tabla `facultad`
--
ALTER TABLE `facultad`
  ADD PRIMARY KEY (`id_facultad`),
  ADD UNIQUE KEY `facultad_codigo_key` (`codigo`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `fases_ditt`
--
ALTER TABLE `fases_ditt`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_area_innova_nombre` (`nombre`);

--
-- Indices de la tabla `genero`
--
ALTER TABLE `genero`
  ADD PRIMARY KEY (`id_genero`),
  ADD UNIQUE KEY `genero_abreviatura_key` (`abreviatura`),
  ADD UNIQUE KEY `genero_nombre_key` (`nombre`);

--
-- Indices de la tabla `impacto`
--
ALTER TABLE `impacto`
  ADD PRIMARY KEY (`id_impacto`),
  ADD KEY `impacto_id_ods_fkey` (`id_ods`),
  ADD KEY `impacto_id_proyecto_fkey` (`id_proyecto`);

--
-- Indices de la tabla `indicador`
--
ALTER TABLE `indicador`
  ADD PRIMARY KEY (`id_indicador`),
  ADD KEY `indicador_id_categoria_indicador_fkey` (`id_categoria_indicador`),
  ADD KEY `indicador_id_unidad_medida_fkey` (`id_unidad_medida`);

--
-- Indices de la tabla `informes`
--
ALTER TABLE `informes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `inscripcion`
--
ALTER TABLE `inscripcion`
  ADD PRIMARY KEY (`id_inscripcion`),
  ADD UNIQUE KEY `inscripcion_id_evento_id_persona_key` (`id_evento`,`id_persona`),
  ADD KEY `inscripcion_id_persona_fkey` (`id_persona`);

--
-- Indices de la tabla `institucion`
--
ALTER TABLE `institucion`
  ADD PRIMARY KEY (`id_institucion`),
  ADD UNIQUE KEY `institucion_nombre_key` (`nombre`),
  ADD KEY `idx_institucion_representante` (`representante`),
  ADD KEY `institucion_id_pais_fkey` (`id_pais`);

--
-- Indices de la tabla `instituciones_colaboradoras`
--
ALTER TABLE `instituciones_colaboradoras`
  ADD PRIMARY KEY (`id_institucion`),
  ADD KEY `id_proyecto` (`id_proyecto`);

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
-- Indices de la tabla `integrantes`
--
ALTER TABLE `integrantes`
  ADD PRIMARY KEY (`id_integrante`),
  ADD UNIQUE KEY `unique_dni_proyecto` (`dni`,`proyecto_id`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `jurado_proyecto`
--
ALTER TABLE `jurado_proyecto`
  ADD PRIMARY KEY (`id_jurado_proyecto`),
  ADD UNIQUE KEY `jurado_proyecto_id_proyecto_evento_id_persona_key` (`id_proyecto_evento`,`id_persona`),
  ADD KEY `jurado_proyecto_id_persona_fkey` (`id_persona`);

--
-- Indices de la tabla `laravel_system_tables`
--
ALTER TABLE `laravel_system_tables`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `lineas_investigacion`
--
ALTER TABLE `lineas_investigacion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `linea_investigacion`
--
ALTER TABLE `linea_investigacion`
  ADD PRIMARY KEY (`id_linea_investigacion`),
  ADD UNIQUE KEY `linea_investigacion_codigo_key` (`codigo`),
  ADD KEY `linea_investigacion_id_facultad_fkey` (`id_facultad`);

--
-- Indices de la tabla `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `logs_id_usuario_fkey` (`id_usuario`);

--
-- Indices de la tabla `medicion_indicador`
--
ALTER TABLE `medicion_indicador`
  ADD PRIMARY KEY (`id_medicion`),
  ADD KEY `medicion_indicador_id_indicador_fkey` (`id_indicador`),
  ADD KEY `medicion_indicador_id_periodo_fkey` (`id_periodo`),
  ADD KEY `medicion_indicador_id_usuario_registro_fkey` (`id_usuario_registro`);

--
-- Indices de la tabla `medicion_proyecto_indicador`
--
ALTER TABLE `medicion_proyecto_indicador`
  ADD PRIMARY KEY (`id_medicion_proyecto`),
  ADD KEY `medicion_proyecto_indicador_id_periodo_fkey` (`id_periodo`),
  ADD KEY `medicion_proyecto_indicador_id_proyecto_indicador_fkey` (`id_proyecto_indicador`),
  ADD KEY `medicion_proyecto_indicador_id_usuario_registro_fkey` (`id_usuario_registro`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indices de la tabla `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indices de la tabla `niveles_trl`
--
ALTER TABLE `niveles_trl`
  ADD PRIMARY KEY (`id_nivel_trl`),
  ADD UNIQUE KEY `niveles_trl_nivel_unique` (`nivel`),
  ADD KEY `niveles_trl_nivel_index` (`nivel`),
  ADD KEY `niveles_trl_activo_index` (`activo`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id_notificacion`),
  ADD KEY `notificaciones_id_persona_fkey` (`id_persona`);

--
-- Indices de la tabla `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indices de la tabla `ods`
--
ALTER TABLE `ods`
  ADD PRIMARY KEY (`id_ods`),
  ADD UNIQUE KEY `ods_numero_key` (`numero`);

--
-- Indices de la tabla `oer`
--
ALTER TABLE `oer`
  ADD PRIMARY KEY (`id_oer`);

--
-- Indices de la tabla `oficina`
--
ALTER TABLE `oficina`
  ADD PRIMARY KEY (`id_oficina`),
  ADD KEY `oficina_id_jefe_fkey` (`id_jefe`);

--
-- Indices de la tabla `oficina_dep`
--
ALTER TABLE `oficina_dep`
  ADD PRIMARY KEY (`id_oficina`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `pago_indecopi`
--
ALTER TABLE `pago_indecopi`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `pago_indecopi_id_solicitud_pi_fkey` (`id_solicitud_pi`);

--
-- Indices de la tabla `pais`
--
ALTER TABLE `pais`
  ADD PRIMARY KEY (`id_pais`),
  ADD UNIQUE KEY `pais_nombre_key` (`nombre`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `periodo`
--
ALTER TABLE `periodo`
  ADD PRIMARY KEY (`id_periodo`),
  ADD UNIQUE KEY `periodo_nombre_anio_key` (`nombre`,`anio`);

--
-- Indices de la tabla `permisos`
--
ALTER TABLE `permisos`
  ADD PRIMARY KEY (`id_permiso`),
  ADD UNIQUE KEY `permisos_nombre_key` (`nombre`);

--
-- Indices de la tabla `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indices de la tabla `persona`
--
ALTER TABLE `persona`
  ADD PRIMARY KEY (`id_persona`),
  ADD KEY `persona_id_genero_fkey` (`id_genero`),
  ADD KEY `persona_id_tipo_doc_person_fkey` (`id_tipo_doc_person`),
  ADD KEY `persona_id_tipo_persona_fkey` (`id_tipo_persona`),
  ADD KEY `idx_persona_nombres_activo` (`nombres`,`activo`),
  ADD KEY `idx_persona_doc_activo` (`nro_doc`,`activo`),
  ADD KEY `idx_persona_correo_activo` (`correo`,`activo`),
  ADD KEY `idx_persona_tipo_activo` (`id_tipo_persona`,`activo`);

--
-- Indices de la tabla `poi_tareas`
--
ALTER TABLE `poi_tareas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `postulacion_concurso`
--
ALTER TABLE `postulacion_concurso`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_postulacion_proyecto` (`proyecto_id`);

--
-- Indices de la tabla `presupuesto`
--
ALTER TABLE `presupuesto`
  ADD PRIMARY KEY (`id_presupuesto`);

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
  ADD KEY `fk_proyecto_linea_investigacion` (`id_sublinea_investigacion`) USING BTREE,
  ADD KEY `idx_proyecto_estado_activo` (`id_estado_proyecto`,`activo`),
  ADD KEY `idx_proyecto_escuela_activo` (`id_escuela`,`activo`),
  ADD KEY `idx_proyecto_fechas` (`fecha_inicio`,`fecha_fin`),
  ADD KEY `idx_proyecto_asesor_activo` (`id_asesor`,`activo`),
  ADD KEY `idx_proyecto_created_activo` (`created_at`,`activo`);

--
-- Indices de la tabla `proyectos_subvencionados`
--
ALTER TABLE `proyectos_subvencionados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_proyecto` (`id_proyecto`),
  ADD KEY `idx_proyecto_estado` (`estado_subvencion`),
  ADD KEY `idx_proyecto_fechas` (`fecha_inicio_subvencion`,`fecha_fin_subvencion`);

--
-- Indices de la tabla `proyecto_aer`
--
ALTER TABLE `proyecto_aer`
  ADD PRIMARY KEY (`id_proyecto_aer`),
  ADD UNIQUE KEY `proyecto_aer_id_proyecto_id_aer_key` (`id_proyecto`,`id_aer`),
  ADD KEY `proyecto_aer_id_aer_fkey` (`id_aer`);

--
-- Indices de la tabla `proyecto_convenio`
--
ALTER TABLE `proyecto_convenio`
  ADD PRIMARY KEY (`id_proyecto_convenio`),
  ADD UNIQUE KEY `proyecto_convenio_id_proyecto_id_convenio_key` (`id_proyecto`,`id_convenio`),
  ADD KEY `proyecto_convenio_id_convenio_fkey` (`id_convenio`);

--
-- Indices de la tabla `proyecto_estudiante`
--
ALTER TABLE `proyecto_estudiante`
  ADD PRIMARY KEY (`id_proyecto_estudiante`),
  ADD UNIQUE KEY `proyecto_estudiante_id_proyecto_id_estudiante_key` (`id_proyecto`,`id_estudiante`),
  ADD KEY `idx_proy_est_estudiante` (`id_estudiante`),
  ADD KEY `idx_proy_est_proyecto` (`id_proyecto`),
  ADD KEY `proyecto_estudiante_id_rol_proyecto_fkey` (`id_rol_proyecto`);

--
-- Indices de la tabla `proyecto_evento`
--
ALTER TABLE `proyecto_evento`
  ADD PRIMARY KEY (`id_proyecto_evento`),
  ADD UNIQUE KEY `proyecto_evento_id_proyecto_id_evento_key` (`id_proyecto`,`id_evento`),
  ADD KEY `proyecto_evento_id_evento_fkey` (`id_evento`),
  ADD KEY `proyecto_evento_id_situacion_fkey` (`id_situacion`);

--
-- Indices de la tabla `proyecto_indicador`
--
ALTER TABLE `proyecto_indicador`
  ADD PRIMARY KEY (`id_proyecto_indicador`),
  ADD UNIQUE KEY `proyecto_indicador_id_proyecto_id_indicador_key` (`id_proyecto`,`id_indicador`),
  ADD KEY `proyecto_indicador_id_indicador_fkey` (`id_indicador`);

--
-- Indices de la tabla `proyecto_linea`
--
ALTER TABLE `proyecto_linea`
  ADD PRIMARY KEY (`id_proyecto_linea`),
  ADD UNIQUE KEY `proyecto_linea_id_proyecto_id_linea_investigacion_key` (`id_proyecto`,`id_linea_investigacion`),
  ADD KEY `proyecto_linea_id_linea_investigacion_fkey` (`id_linea_investigacion`);

--
-- Indices de la tabla `reportes`
--
ALTER TABLE `reportes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `reporte_metricas`
--
ALTER TABLE `reporte_metricas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_metricas_usuario_fecha` (`usuario_id`,`created_at`),
  ADD KEY `idx_metricas_modelo_fecha` (`modelo`,`created_at`),
  ADD KEY `idx_metricas_tiempo_fecha` (`tiempo_ejecucion`,`created_at`),
  ADD KEY `idx_metricas_cache_fecha` (`cache_hit`,`created_at`),
  ADD KEY `idx_metricas_created` (`created_at`);

--
-- Indices de la tabla `reporte_programado`
--
ALTER TABLE `reporte_programado`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_reporte_prog_activo_proxima` (`activo`,`proxima_ejecucion`),
  ADD KEY `idx_reporte_prog_usuario_activo` (`id_usuario`,`activo`),
  ADD KEY `idx_reporte_prog_frecuencia_activo` (`frecuencia`,`activo`),
  ADD KEY `idx_reporte_prog_estado_ultima` (`ultimo_estado`,`ultima_ejecucion`);

--
-- Indices de la tabla `resolucion_indecopi`
--
ALTER TABLE `resolucion_indecopi`
  ADD PRIMARY KEY (`id_resolucion`),
  ADD KEY `resolucion_indecopi_id_solicitud_pi_fkey` (`id_solicitud_pi`);

--
-- Indices de la tabla `resumen_proyecto`
--
ALTER TABLE `resumen_proyecto`
  ADD PRIMARY KEY (`id_resumen`),
  ADD UNIQUE KEY `resumen_proyecto_id_proyecto_key` (`id_proyecto`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indices de la tabla `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indices de la tabla `rol_permiso`
--
ALTER TABLE `rol_permiso`
  ADD PRIMARY KEY (`id_rol_permiso`),
  ADD UNIQUE KEY `rol_permiso_id_rol_usuario_id_permiso_key` (`id_rol_usuario`,`id_permiso`),
  ADD KEY `rol_permiso_id_permiso_fkey` (`id_permiso`);

--
-- Indices de la tabla `rol_proyecto`
--
ALTER TABLE `rol_proyecto`
  ADD PRIMARY KEY (`id_rol_proyecto`),
  ADD UNIQUE KEY `rol_proyecto_nombre_rol_key` (`nombre_rol`);

--
-- Indices de la tabla `rol_usuario`
--
ALTER TABLE `rol_usuario`
  ADD PRIMARY KEY (`id_rol_usuario`),
  ADD UNIQUE KEY `rol_usuario_nombre_rol_key` (`nombre_rol`);

--
-- Indices de la tabla `sectores_aplicacion`
--
ALTER TABLE `sectores_aplicacion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `semillero`
--
ALTER TABLE `semillero`
  ADD PRIMARY KEY (`id_semillero`),
  ADD UNIQUE KEY `semillero_codigo_key` (`codigo`),
  ADD KEY `semillero_id_coordinador_fkey` (`id_coordinador`),
  ADD KEY `semillero_id_documento_constitucion_fkey` (`id_documento_constitucion`);

--
-- Indices de la tabla `semillero_integrante`
--
ALTER TABLE `semillero_integrante`
  ADD PRIMARY KEY (`id_semillero_integrante`),
  ADD KEY `semillero_integrante_id_persona_fkey` (`id_persona`),
  ADD KEY `semillero_integrante_id_rol_proyecto_fkey` (`id_rol_proyecto`),
  ADD KEY `semillero_integrante_id_semillero_fkey` (`id_semillero`);

--
-- Indices de la tabla `semillero_proyecto`
--
ALTER TABLE `semillero_proyecto`
  ADD PRIMARY KEY (`id_semillero_proyecto`),
  ADD UNIQUE KEY `semillero_proyecto_id_semillero_id_proyecto_key` (`id_semillero`,`id_proyecto`),
  ADD KEY `semillero_proyecto_id_proyecto_fkey` (`id_proyecto`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`),
  ADD KEY `sessions_user_id_index` (`user_id`);

--
-- Indices de la tabla `situacion`
--
ALTER TABLE `situacion`
  ADD PRIMARY KEY (`id_situacion`),
  ADD UNIQUE KEY `situacion_nombre_key` (`nombre`);

--
-- Indices de la tabla `solicitud_pi`
--
ALTER TABLE `solicitud_pi`
  ADD PRIMARY KEY (`id_solicitud_pi`),
  ADD KEY `solicitud_pi_id_proyecto_fkey` (`id_proyecto`),
  ADD KEY `solicitud_pi_id_representante_fkey` (`id_representante`);

--
-- Indices de la tabla `spin_offs`
--
ALTER TABLE `spin_offs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_spin_off_transferencia` (`id_transferencia`),
  ADD KEY `fk_spin_off_lider` (`id_lider_emprendedor`),
  ADD KEY `spin_offs_estado_spin_off_id_foreign` (`estado_spin_off_id`);

--
-- Indices de la tabla `sub_linea_investigacion`
--
ALTER TABLE `sub_linea_investigacion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipos_contrato`
--
ALTER TABLE `tipos_contrato`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipos_propiedad_intelectual`
--
ALTER TABLE `tipos_propiedad_intelectual`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tipos_propiedad_intelectual_nombre_unique` (`nombre`);

--
-- Indices de la tabla `tipos_transferencia`
--
ALTER TABLE `tipos_transferencia`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipo_colaboracion`
--
ALTER TABLE `tipo_colaboracion`
  ADD PRIMARY KEY (`id_tipo_colaboracion`),
  ADD UNIQUE KEY `tipo_colaboracion_nombre_key` (`nombre`);

--
-- Indices de la tabla `tipo_docum`
--
ALTER TABLE `tipo_docum`
  ADD PRIMARY KEY (`id_tipo_docum`),
  ADD UNIQUE KEY `tipo_docum_nombre_key` (`nombre`);

--
-- Indices de la tabla `tipo_doc_person`
--
ALTER TABLE `tipo_doc_person`
  ADD PRIMARY KEY (`id_tipo_doc_person`),
  ADD UNIQUE KEY `tipo_doc_person_tipo_key` (`tipo`);

--
-- Indices de la tabla `tipo_evento`
--
ALTER TABLE `tipo_evento`
  ADD PRIMARY KEY (`id_tipo_evento`),
  ADD UNIQUE KEY `tipo_evento_nombre_key` (`nombre`);

--
-- Indices de la tabla `tipo_persona`
--
ALTER TABLE `tipo_persona`
  ADD PRIMARY KEY (`id_tipo_persona`),
  ADD UNIQUE KEY `tipo_persona_tipo_key` (`tipo`);

--
-- Indices de la tabla `tipo_proyecto`
--
ALTER TABLE `tipo_proyecto`
  ADD PRIMARY KEY (`id_tipo_proyecto`),
  ADD UNIQUE KEY `tipo_proyecto_nombre_key` (`nombre`);

--
-- Indices de la tabla `tipo_unidads`
--
ALTER TABLE `tipo_unidads`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tipo_unidads_nombre_unique` (`nombre`);

--
-- Indices de la tabla `transferencias_tecnologicas`
--
ALTER TABLE `transferencias_tecnologicas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tt_proyecto` (`id_proyecto`),
  ADD KEY `fk_tt_tipo_transferencia` (`id_tipo_transferencia`),
  ADD KEY `fk_tt_area_investigacion` (`id_area_investigacion`),
  ADD KEY `fk_tt_sector_aplicacion` (`id_sector_aplicacion`),
  ADD KEY `fk_tt_investigador_idx` (`id_investigador_principal`),
  ADD KEY `transferencias_tecnologicas_estado_desarrollo_id_foreign` (`estado_desarrollo_id`),
  ADD KEY `transferencias_tecnologicas_propiedad_intelectual_id_foreign` (`propiedad_intelectual_id`),
  ADD KEY `transferencias_tecnologicas_estado_id_foreign` (`estado_id`);

--
-- Indices de la tabla `transferencia_tecnologica`
--
ALTER TABLE `transferencia_tecnologica`
  ADD PRIMARY KEY (`id_transferencia`),
  ADD KEY `transferencia_tecnologica_id_proyecto_fkey` (`id_proyecto`);

--
-- Indices de la tabla `trl`
--
ALTER TABLE `trl`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trl_siglas_key` (`siglas`);

--
-- Indices de la tabla `unidad_administrativas`
--
ALTER TABLE `unidad_administrativas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `unidad_administrativas_id_tipo_unidad_foreign` (`id_tipo_unidad`);

--
-- Indices de la tabla `unidad_medida`
--
ALTER TABLE `unidad_medida`
  ADD PRIMARY KEY (`id_unidad_medida`),
  ADD UNIQUE KEY `unidad_medida_nombre_key` (`nombre`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario_username_key` (`username`),
  ADD KEY `usuario_id_persona_fkey` (`id_persona`),
  ADD KEY `usuario_id_rol_usuario_fkey` (`id_rol_usuario`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `version_documento`
--
ALTER TABLE `version_documento`
  ADD PRIMARY KEY (`id_version`),
  ADD KEY `version_documento_id_documento_fkey` (`id_documento`);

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
-- AUTO_INCREMENT de la tabla `actividad_cati`
--
ALTER TABLE `actividad_cati`
  MODIFY `id_actividad` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `actividad_formativa`
--
ALTER TABLE `actividad_formativa`
  MODIFY `id_actividad_formativa` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `actividad_inscripcion`
--
ALTER TABLE `actividad_inscripcion`
  MODIFY `id_actividad_inscripcion` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `administrativo`
--
ALTER TABLE `administrativo`
  MODIFY `id_administrativo` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `aer`
--
ALTER TABLE `aer`
  MODIFY `id_aer` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de la tabla `areas`
--
ALTER TABLE `areas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `area_investigacion`
--
ALTER TABLE `area_investigacion`
  MODIFY `id_area` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `asesor`
--
ALTER TABLE `asesor`
  MODIFY `asesor_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `auditoria_proyecto`
--
ALTER TABLE `auditoria_proyecto`
  MODIFY `id_auditoria` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `cargo`
--
ALTER TABLE `cargo`
  MODIFY `id_cargo` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `cargo_administrativo`
--
ALTER TABLE `cargo_administrativo`
  MODIFY `id_cargo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `categoria_indicador`
--
ALTER TABLE `categoria_indicador`
  MODIFY `id_categoria_indicador` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `colaboracion`
--
ALTER TABLE `colaboracion`
  MODIFY `id_colaboracion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `colaboraciones`
--
ALTER TABLE `colaboraciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id_comentario` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `consultoria_asesoramiento`
--
ALTER TABLE `consultoria_asesoramiento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `contratos_transferencia`
--
ALTER TABLE `contratos_transferencia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `convenio`
--
ALTER TABLE `convenio`
  MODIFY `id_convenio` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `criterio_evaluacion`
--
ALTER TABLE `criterio_evaluacion`
  MODIFY `id_criterio_evaluacion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `cumplimiento`
--
ALTER TABLE `cumplimiento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `curso`
--
ALTER TABLE `curso`
  MODIFY `id_curso` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `curso_inscripcion`
--
ALTER TABLE `curso_inscripcion`
  MODIFY `id_curso_inscripcion` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `detalle_evaluacion`
--
ALTER TABLE `detalle_evaluacion`
  MODIFY `id_detalle_evaluacion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `docente_escuela`
--
ALTER TABLE `docente_escuela`
  MODIFY `id_docente_escuela` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `documento`
--
ALTER TABLE `documento`
  MODIFY `id_documento` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `escuela`
--
ALTER TABLE `escuela`
  MODIFY `id_escuela` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT de la tabla `estados_desarrollo`
--
ALTER TABLE `estados_desarrollo`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `estados_spin_off`
--
ALTER TABLE `estados_spin_off`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `estados_transferencia`
--
ALTER TABLE `estados_transferencia`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `estado_proyecto`
--
ALTER TABLE `estado_proyecto`
  MODIFY `id_estado_proyecto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `estudiante`
--
ALTER TABLE `estudiante`
  MODIFY `id_estudiante` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `evaluacion`
--
ALTER TABLE `evaluacion`
  MODIFY `id_evaluacion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `evaluaciones_trl`
--
ALTER TABLE `evaluaciones_trl`
  MODIFY `id_evaluacion_trl` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `evaluacion_transferencia`
--
ALTER TABLE `evaluacion_transferencia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `evento`
--
ALTER TABLE `evento`
  MODIFY `id_evento` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `externo_empresa`
--
ALTER TABLE `externo_empresa`
  MODIFY `id_externo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `facultad`
--
ALTER TABLE `facultad`
  MODIFY `id_facultad` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `fases_ditt`
--
ALTER TABLE `fases_ditt`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `genero`
--
ALTER TABLE `genero`
  MODIFY `id_genero` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `impacto`
--
ALTER TABLE `impacto`
  MODIFY `id_impacto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `indicador`
--
ALTER TABLE `indicador`
  MODIFY `id_indicador` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `informes`
--
ALTER TABLE `informes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `inscripcion`
--
ALTER TABLE `inscripcion`
  MODIFY `id_inscripcion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `institucion`
--
ALTER TABLE `institucion`
  MODIFY `id_institucion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `instituciones_colaboradoras`
--
ALTER TABLE `instituciones_colaboradoras`
  MODIFY `id_institucion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `institucion_colaboradora`
--
ALTER TABLE `institucion_colaboradora`
  MODIFY `id_institucion_colaboradora` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT de la tabla `integrante`
--
ALTER TABLE `integrante`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `integrantes`
--
ALTER TABLE `integrantes`
  MODIFY `id_integrante` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=181;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `jurado_proyecto`
--
ALTER TABLE `jurado_proyecto`
  MODIFY `id_jurado_proyecto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `laravel_system_tables`
--
ALTER TABLE `laravel_system_tables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `lineas_investigacion`
--
ALTER TABLE `lineas_investigacion`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `linea_investigacion`
--
ALTER TABLE `linea_investigacion`
  MODIFY `id_linea_investigacion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=224;

--
-- AUTO_INCREMENT de la tabla `logs`
--
ALTER TABLE `logs`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `medicion_indicador`
--
ALTER TABLE `medicion_indicador`
  MODIFY `id_medicion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `medicion_proyecto_indicador`
--
ALTER TABLE `medicion_proyecto_indicador`
  MODIFY `id_medicion_proyecto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT de la tabla `niveles_trl`
--
ALTER TABLE `niveles_trl`
  MODIFY `id_nivel_trl` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id_notificacion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `ods`
--
ALTER TABLE `ods`
  MODIFY `id_ods` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `oer`
--
ALTER TABLE `oer`
  MODIFY `id_oer` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `oficina`
--
ALTER TABLE `oficina`
  MODIFY `id_oficina` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `oficina_dep`
--
ALTER TABLE `oficina_dep`
  MODIFY `id_oficina` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT de la tabla `pago_indecopi`
--
ALTER TABLE `pago_indecopi`
  MODIFY `id_pago` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `pais`
--
ALTER TABLE `pais`
  MODIFY `id_pais` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `periodo`
--
ALTER TABLE `periodo`
  MODIFY `id_periodo` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `permisos`
--
ALTER TABLE `permisos`
  MODIFY `id_permiso` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `persona`
--
ALTER TABLE `persona`
  MODIFY `id_persona` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `poi_tareas`
--
ALTER TABLE `poi_tareas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `postulacion_concurso`
--
ALTER TABLE `postulacion_concurso`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `presupuesto`
--
ALTER TABLE `presupuesto`
  MODIFY `id_presupuesto` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `proyecto`
--
ALTER TABLE `proyecto`
  MODIFY `id_proyecto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT de la tabla `proyectos_subvencionados`
--
ALTER TABLE `proyectos_subvencionados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `proyecto_aer`
--
ALTER TABLE `proyecto_aer`
  MODIFY `id_proyecto_aer` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `proyecto_convenio`
--
ALTER TABLE `proyecto_convenio`
  MODIFY `id_proyecto_convenio` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `proyecto_estudiante`
--
ALTER TABLE `proyecto_estudiante`
  MODIFY `id_proyecto_estudiante` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `proyecto_evento`
--
ALTER TABLE `proyecto_evento`
  MODIFY `id_proyecto_evento` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `proyecto_indicador`
--
ALTER TABLE `proyecto_indicador`
  MODIFY `id_proyecto_indicador` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `proyecto_linea`
--
ALTER TABLE `proyecto_linea`
  MODIFY `id_proyecto_linea` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `reportes`
--
ALTER TABLE `reportes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `reporte_metricas`
--
ALTER TABLE `reporte_metricas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `reporte_programado`
--
ALTER TABLE `reporte_programado`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `resolucion_indecopi`
--
ALTER TABLE `resolucion_indecopi`
  MODIFY `id_resolucion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `resumen_proyecto`
--
ALTER TABLE `resumen_proyecto`
  MODIFY `id_resumen` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `rol_permiso`
--
ALTER TABLE `rol_permiso`
  MODIFY `id_rol_permiso` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `rol_proyecto`
--
ALTER TABLE `rol_proyecto`
  MODIFY `id_rol_proyecto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `rol_usuario`
--
ALTER TABLE `rol_usuario`
  MODIFY `id_rol_usuario` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `sectores_aplicacion`
--
ALTER TABLE `sectores_aplicacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `semillero`
--
ALTER TABLE `semillero`
  MODIFY `id_semillero` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `semillero_integrante`
--
ALTER TABLE `semillero_integrante`
  MODIFY `id_semillero_integrante` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `semillero_proyecto`
--
ALTER TABLE `semillero_proyecto`
  MODIFY `id_semillero_proyecto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `situacion`
--
ALTER TABLE `situacion`
  MODIFY `id_situacion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `solicitud_pi`
--
ALTER TABLE `solicitud_pi`
  MODIFY `id_solicitud_pi` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `spin_offs`
--
ALTER TABLE `spin_offs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `sub_linea_investigacion`
--
ALTER TABLE `sub_linea_investigacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=294;

--
-- AUTO_INCREMENT de la tabla `tipos_contrato`
--
ALTER TABLE `tipos_contrato`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tipos_propiedad_intelectual`
--
ALTER TABLE `tipos_propiedad_intelectual`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tipos_transferencia`
--
ALTER TABLE `tipos_transferencia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipo_colaboracion`
--
ALTER TABLE `tipo_colaboracion`
  MODIFY `id_tipo_colaboracion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipo_docum`
--
ALTER TABLE `tipo_docum`
  MODIFY `id_tipo_docum` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipo_doc_person`
--
ALTER TABLE `tipo_doc_person`
  MODIFY `id_tipo_doc_person` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tipo_evento`
--
ALTER TABLE `tipo_evento`
  MODIFY `id_tipo_evento` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tipo_persona`
--
ALTER TABLE `tipo_persona`
  MODIFY `id_tipo_persona` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `tipo_proyecto`
--
ALTER TABLE `tipo_proyecto`
  MODIFY `id_tipo_proyecto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `tipo_unidads`
--
ALTER TABLE `tipo_unidads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `transferencias_tecnologicas`
--
ALTER TABLE `transferencias_tecnologicas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `transferencia_tecnologica`
--
ALTER TABLE `transferencia_tecnologica`
  MODIFY `id_transferencia` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `trl`
--
ALTER TABLE `trl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `unidad_administrativas`
--
ALTER TABLE `unidad_administrativas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `unidad_medida`
--
ALTER TABLE `unidad_medida`
  MODIFY `id_unidad_medida` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `version_documento`
--
ALTER TABLE `version_documento`
  MODIFY `id_version` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `vinculacion`
--
ALTER TABLE `vinculacion`
  MODIFY `id_vinculacion` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT de la tabla `vinculacion_ods`
--
ALTER TABLE `vinculacion_ods`
  MODIFY `id_vinculacion_ods` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT de la tabla `vinculacion_oer`
--
ALTER TABLE `vinculacion_oer`
  MODIFY `id_vinculacion_oer` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT de la tabla `vinculacion_oer_aer`
--
ALTER TABLE `vinculacion_oer_aer`
  MODIFY `id_vinculacion_oer_aer` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL', AUTO_INCREMENT=89;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `actividad_cati`
--
ALTER TABLE `actividad_cati`
  ADD CONSTRAINT `actividad_cati_id_responsable_fkey` FOREIGN KEY (`id_responsable`) REFERENCES `persona` (`id_persona`);

--
-- Filtros para la tabla `actividad_inscripcion`
--
ALTER TABLE `actividad_inscripcion`
  ADD CONSTRAINT `actividad_inscripcion_id_actividad_formativa_foreign` FOREIGN KEY (`id_actividad_formativa`) REFERENCES `actividad_formativa` (`id_actividad_formativa`) ON DELETE CASCADE;

--
-- Filtros para la tabla `administrativo`
--
ALTER TABLE `administrativo`
  ADD CONSTRAINT `administrativo_id_oficina_foreign` FOREIGN KEY (`id_oficina`) REFERENCES `oficina_dep` (`id_oficina`);

--
-- Filtros para la tabla `aer`
--
ALTER TABLE `aer`
  ADD CONSTRAINT `fk_aer_oer` FOREIGN KEY (`oer_id`) REFERENCES `oer` (`id_oer`);

--
-- Filtros para la tabla `asesor`
--
ALTER TABLE `asesor`
  ADD CONSTRAINT `fk_asesor_colaboracion` FOREIGN KEY (`id_colaboracion`) REFERENCES `colaboracion` (`id_colaboracion`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asesor_persona` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `auditoria_proyecto`
--
ALTER TABLE `auditoria_proyecto`
  ADD CONSTRAINT `auditoria_proyecto_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE,
  ADD CONSTRAINT `auditoria_proyecto_id_usuario_fkey` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `colaboracion`
--
ALTER TABLE `colaboracion`
  ADD CONSTRAINT `colaboracion_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_colaboracion_persona` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`);

--
-- Filtros para la tabla `colaboraciones`
--
ALTER TABLE `colaboraciones`
  ADD CONSTRAINT `fk_colaboraciones_proyecto` FOREIGN KEY (`proyecto_id`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `comentarios_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`);

--
-- Filtros para la tabla `consultoria_asesoramiento`
--
ALTER TABLE `consultoria_asesoramiento`
  ADD CONSTRAINT `fk_consultoria_proyecto` FOREIGN KEY (`proyecto_id`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `contratos_transferencia`
--
ALTER TABLE `contratos_transferencia`
  ADD CONSTRAINT `fk_contrato_documento` FOREIGN KEY (`id_documento_adjunto`) REFERENCES `documento` (`id_documento`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_contrato_tipo` FOREIGN KEY (`id_tipo_contrato`) REFERENCES `tipos_contrato` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_contrato_transferencia` FOREIGN KEY (`id_transferencia`) REFERENCES `transferencias_tecnologicas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `convenio`
--
ALTER TABLE `convenio`
  ADD CONSTRAINT `convenio_id_documento_fkey` FOREIGN KEY (`id_documento`) REFERENCES `documento` (`id_documento`),
  ADD CONSTRAINT `convenio_id_responsable_interno_fkey` FOREIGN KEY (`id_responsable_interno`) REFERENCES `persona` (`id_persona`);

--
-- Filtros para la tabla `criterio_evaluacion`
--
ALTER TABLE `criterio_evaluacion`
  ADD CONSTRAINT `criterio_evaluacion_id_evento_fkey` FOREIGN KEY (`id_evento`) REFERENCES `evento` (`id_evento`);

--
-- Filtros para la tabla `cumplimiento`
--
ALTER TABLE `cumplimiento`
  ADD CONSTRAINT `cumplimiento_ibfk_1` FOREIGN KEY (`id_proyecto_subvencionado`) REFERENCES `proyectos_subvencionados` (`id_proyecto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `curso_inscripcion`
--
ALTER TABLE `curso_inscripcion`
  ADD CONSTRAINT `curso_inscripcion_id_curso_foreign` FOREIGN KEY (`id_curso`) REFERENCES `curso` (`id_curso`) ON DELETE CASCADE;

--
-- Filtros para la tabla `detalle_evaluacion`
--
ALTER TABLE `detalle_evaluacion`
  ADD CONSTRAINT `detalle_evaluacion_id_criterio_evaluacion_fkey` FOREIGN KEY (`id_criterio_evaluacion`) REFERENCES `criterio_evaluacion` (`id_criterio_evaluacion`),
  ADD CONSTRAINT `detalle_evaluacion_id_evaluacion_fkey` FOREIGN KEY (`id_evaluacion`) REFERENCES `evaluacion` (`id_evaluacion`) ON DELETE CASCADE;

--
-- Filtros para la tabla `docente_escuela`
--
ALTER TABLE `docente_escuela`
  ADD CONSTRAINT `docente_escuela_id_escuela_fkey` FOREIGN KEY (`id_escuela`) REFERENCES `escuela` (`id_escuela`);

--
-- Filtros para la tabla `documento`
--
ALTER TABLE `documento`
  ADD CONSTRAINT `documento_id_persona_subio_fkey` FOREIGN KEY (`id_persona_subio`) REFERENCES `persona` (`id_persona`),
  ADD CONSTRAINT `documento_id_tipo_docum_fkey` FOREIGN KEY (`id_tipo_docum`) REFERENCES `tipo_docum` (`id_tipo_docum`);

--
-- Filtros para la tabla `escuela`
--
ALTER TABLE `escuela`
  ADD CONSTRAINT `escuela_id_areas_fkey` FOREIGN KEY (`id_areas`) REFERENCES `areas` (`id`),
  ADD CONSTRAINT `escuela_id_facultad_fkey` FOREIGN KEY (`id_facultad`) REFERENCES `facultad` (`id_facultad`);

--
-- Filtros para la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD CONSTRAINT `estudiante_id_escuela_fkey` FOREIGN KEY (`id_escuela`) REFERENCES `escuela` (`id_escuela`),
  ADD CONSTRAINT `estudiante_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON DELETE CASCADE;

--
-- Filtros para la tabla `evaluacion`
--
ALTER TABLE `evaluacion`
  ADD CONSTRAINT `evaluacion_id_jurado_proyecto_fkey` FOREIGN KEY (`id_jurado_proyecto`) REFERENCES `jurado_proyecto` (`id_jurado_proyecto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `evaluacion_transferencia`
--
ALTER TABLE `evaluacion_transferencia`
  ADD CONSTRAINT `fk_evaluacion_transferencia_proyecto` FOREIGN KEY (`proyecto_id`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `evento`
--
ALTER TABLE `evento`
  ADD CONSTRAINT `evento_id_responsable_fkey` FOREIGN KEY (`id_responsable`) REFERENCES `persona` (`id_persona`),
  ADD CONSTRAINT `evento_id_tipo_evento_fkey` FOREIGN KEY (`id_tipo_evento`) REFERENCES `tipo_evento` (`id_tipo_evento`);

--
-- Filtros para la tabla `externo_empresa`
--
ALTER TABLE `externo_empresa`
  ADD CONSTRAINT `externo_empresa_ibfk_1` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`);

--
-- Filtros para la tabla `impacto`
--
ALTER TABLE `impacto`
  ADD CONSTRAINT `impacto_id_ods_fkey` FOREIGN KEY (`id_ods`) REFERENCES `ods` (`id_ods`),
  ADD CONSTRAINT `impacto_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `indicador`
--
ALTER TABLE `indicador`
  ADD CONSTRAINT `indicador_id_categoria_indicador_fkey` FOREIGN KEY (`id_categoria_indicador`) REFERENCES `categoria_indicador` (`id_categoria_indicador`),
  ADD CONSTRAINT `indicador_id_unidad_medida_fkey` FOREIGN KEY (`id_unidad_medida`) REFERENCES `unidad_medida` (`id_unidad_medida`);

--
-- Filtros para la tabla `inscripcion`
--
ALTER TABLE `inscripcion`
  ADD CONSTRAINT `inscripcion_id_evento_fkey` FOREIGN KEY (`id_evento`) REFERENCES `evento` (`id_evento`) ON DELETE CASCADE,
  ADD CONSTRAINT `inscripcion_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`);

--
-- Filtros para la tabla `institucion`
--
ALTER TABLE `institucion`
  ADD CONSTRAINT `institucion_id_pais_fkey` FOREIGN KEY (`id_pais`) REFERENCES `pais` (`id_pais`);

--
-- Filtros para la tabla `instituciones_colaboradoras`
--
ALTER TABLE `instituciones_colaboradoras`
  ADD CONSTRAINT `instituciones_colaboradoras_ibfk_1` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `institucion_colaboradora`
--
ALTER TABLE `institucion_colaboradora`
  ADD CONSTRAINT `fk_ic_vinculacion` FOREIGN KEY (`id_vinculacion`) REFERENCES `vinculacion` (`id_vinculacion`) ON DELETE CASCADE;

--
-- Filtros para la tabla `jurado_proyecto`
--
ALTER TABLE `jurado_proyecto`
  ADD CONSTRAINT `jurado_proyecto_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`),
  ADD CONSTRAINT `jurado_proyecto_id_proyecto_evento_fkey` FOREIGN KEY (`id_proyecto_evento`) REFERENCES `proyecto_evento` (`id_proyecto_evento`) ON DELETE CASCADE;

--
-- Filtros para la tabla `linea_investigacion`
--
ALTER TABLE `linea_investigacion`
  ADD CONSTRAINT `linea_investigacion_id_facultad_fkey` FOREIGN KEY (`id_facultad`) REFERENCES `facultad` (`id_facultad`);

--
-- Filtros para la tabla `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_id_usuario_fkey` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `medicion_indicador`
--
ALTER TABLE `medicion_indicador`
  ADD CONSTRAINT `medicion_indicador_id_indicador_fkey` FOREIGN KEY (`id_indicador`) REFERENCES `indicador` (`id_indicador`) ON DELETE CASCADE,
  ADD CONSTRAINT `medicion_indicador_id_periodo_fkey` FOREIGN KEY (`id_periodo`) REFERENCES `periodo` (`id_periodo`),
  ADD CONSTRAINT `medicion_indicador_id_usuario_registro_fkey` FOREIGN KEY (`id_usuario_registro`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `medicion_proyecto_indicador`
--
ALTER TABLE `medicion_proyecto_indicador`
  ADD CONSTRAINT `medicion_proyecto_indicador_id_periodo_fkey` FOREIGN KEY (`id_periodo`) REFERENCES `periodo` (`id_periodo`),
  ADD CONSTRAINT `medicion_proyecto_indicador_id_proyecto_indicador_fkey` FOREIGN KEY (`id_proyecto_indicador`) REFERENCES `proyecto_indicador` (`id_proyecto_indicador`) ON DELETE CASCADE,
  ADD CONSTRAINT `medicion_proyecto_indicador_id_usuario_registro_fkey` FOREIGN KEY (`id_usuario_registro`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `notificaciones_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`);

--
-- Filtros para la tabla `oficina`
--
ALTER TABLE `oficina`
  ADD CONSTRAINT `oficina_id_jefe_fkey` FOREIGN KEY (`id_jefe`) REFERENCES `persona` (`id_persona`);

--
-- Filtros para la tabla `pago_indecopi`
--
ALTER TABLE `pago_indecopi`
  ADD CONSTRAINT `pago_indecopi_id_solicitud_pi_fkey` FOREIGN KEY (`id_solicitud_pi`) REFERENCES `solicitud_pi` (`id_solicitud_pi`) ON DELETE CASCADE;

--
-- Filtros para la tabla `persona`
--
ALTER TABLE `persona`
  ADD CONSTRAINT `persona_id_genero_fkey` FOREIGN KEY (`id_genero`) REFERENCES `genero` (`id_genero`),
  ADD CONSTRAINT `persona_id_tipo_doc_person_fkey` FOREIGN KEY (`id_tipo_doc_person`) REFERENCES `tipo_doc_person` (`id_tipo_doc_person`),
  ADD CONSTRAINT `persona_id_tipo_persona_fkey` FOREIGN KEY (`id_tipo_persona`) REFERENCES `tipo_persona` (`id_tipo_persona`);

--
-- Filtros para la tabla `postulacion_concurso`
--
ALTER TABLE `postulacion_concurso`
  ADD CONSTRAINT `fk_postulacion_proyecto` FOREIGN KEY (`proyecto_id`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `proyecto`
--
ALTER TABLE `proyecto`
  ADD CONSTRAINT `fk_proyecto_fase` FOREIGN KEY (`id_fase`) REFERENCES `fases_ditt` (`id`),
  ADD CONSTRAINT `fk_proyecto_trl` FOREIGN KEY (`id_trl`) REFERENCES `trl` (`id`),
  ADD CONSTRAINT `proyecto_id_asesor_fkey` FOREIGN KEY (`id_asesor`) REFERENCES `persona` (`id_persona`),
  ADD CONSTRAINT `proyecto_id_escuela_fkey` FOREIGN KEY (`id_escuela`) REFERENCES `escuela` (`id_escuela`),
  ADD CONSTRAINT `proyecto_id_estado_proyecto_fkey` FOREIGN KEY (`id_estado_proyecto`) REFERENCES `estado_proyecto` (`id_estado_proyecto`),
  ADD CONSTRAINT `proyecto_id_tipo_proyecto_fkey` FOREIGN KEY (`id_tipo_proyecto`) REFERENCES `tipo_proyecto` (`id_tipo_proyecto`);

--
-- Filtros para la tabla `proyecto_aer`
--
ALTER TABLE `proyecto_aer`
  ADD CONSTRAINT `proyecto_aer_id_aer_fkey` FOREIGN KEY (`id_aer`) REFERENCES `aer` (`id_aer`) ON DELETE CASCADE,
  ADD CONSTRAINT `proyecto_aer_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `proyecto_convenio`
--
ALTER TABLE `proyecto_convenio`
  ADD CONSTRAINT `proyecto_convenio_id_convenio_fkey` FOREIGN KEY (`id_convenio`) REFERENCES `convenio` (`id_convenio`),
  ADD CONSTRAINT `proyecto_convenio_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `proyecto_estudiante`
--
ALTER TABLE `proyecto_estudiante`
  ADD CONSTRAINT `proyecto_estudiante_id_estudiante_fkey` FOREIGN KEY (`id_estudiante`) REFERENCES `estudiante` (`id_estudiante`),
  ADD CONSTRAINT `proyecto_estudiante_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE,
  ADD CONSTRAINT `proyecto_estudiante_id_rol_proyecto_fkey` FOREIGN KEY (`id_rol_proyecto`) REFERENCES `rol_proyecto` (`id_rol_proyecto`);

--
-- Filtros para la tabla `proyecto_evento`
--
ALTER TABLE `proyecto_evento`
  ADD CONSTRAINT `proyecto_evento_id_evento_fkey` FOREIGN KEY (`id_evento`) REFERENCES `evento` (`id_evento`) ON DELETE CASCADE,
  ADD CONSTRAINT `proyecto_evento_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE,
  ADD CONSTRAINT `proyecto_evento_id_situacion_fkey` FOREIGN KEY (`id_situacion`) REFERENCES `situacion` (`id_situacion`);

--
-- Filtros para la tabla `proyecto_indicador`
--
ALTER TABLE `proyecto_indicador`
  ADD CONSTRAINT `proyecto_indicador_id_indicador_fkey` FOREIGN KEY (`id_indicador`) REFERENCES `indicador` (`id_indicador`),
  ADD CONSTRAINT `proyecto_indicador_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `proyecto_linea`
--
ALTER TABLE `proyecto_linea`
  ADD CONSTRAINT `proyecto_linea_id_linea_investigacion_fkey` FOREIGN KEY (`id_linea_investigacion`) REFERENCES `linea_investigacion` (`id_linea_investigacion`),
  ADD CONSTRAINT `proyecto_linea_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `resolucion_indecopi`
--
ALTER TABLE `resolucion_indecopi`
  ADD CONSTRAINT `resolucion_indecopi_id_solicitud_pi_fkey` FOREIGN KEY (`id_solicitud_pi`) REFERENCES `solicitud_pi` (`id_solicitud_pi`) ON DELETE CASCADE;

--
-- Filtros para la tabla `resumen_proyecto`
--
ALTER TABLE `resumen_proyecto`
  ADD CONSTRAINT `resumen_proyecto_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `rol_permiso`
--
ALTER TABLE `rol_permiso`
  ADD CONSTRAINT `rol_permiso_id_permiso_fkey` FOREIGN KEY (`id_permiso`) REFERENCES `permisos` (`id_permiso`),
  ADD CONSTRAINT `rol_permiso_id_rol_usuario_fkey` FOREIGN KEY (`id_rol_usuario`) REFERENCES `rol_usuario` (`id_rol_usuario`);

--
-- Filtros para la tabla `semillero`
--
ALTER TABLE `semillero`
  ADD CONSTRAINT `semillero_id_coordinador_fkey` FOREIGN KEY (`id_coordinador`) REFERENCES `persona` (`id_persona`),
  ADD CONSTRAINT `semillero_id_documento_constitucion_fkey` FOREIGN KEY (`id_documento_constitucion`) REFERENCES `documento` (`id_documento`);

--
-- Filtros para la tabla `semillero_integrante`
--
ALTER TABLE `semillero_integrante`
  ADD CONSTRAINT `semillero_integrante_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`),
  ADD CONSTRAINT `semillero_integrante_id_rol_proyecto_fkey` FOREIGN KEY (`id_rol_proyecto`) REFERENCES `rol_proyecto` (`id_rol_proyecto`),
  ADD CONSTRAINT `semillero_integrante_id_semillero_fkey` FOREIGN KEY (`id_semillero`) REFERENCES `semillero` (`id_semillero`) ON DELETE CASCADE;

--
-- Filtros para la tabla `semillero_proyecto`
--
ALTER TABLE `semillero_proyecto`
  ADD CONSTRAINT `semillero_proyecto_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE,
  ADD CONSTRAINT `semillero_proyecto_id_semillero_fkey` FOREIGN KEY (`id_semillero`) REFERENCES `semillero` (`id_semillero`) ON DELETE CASCADE;

--
-- Filtros para la tabla `solicitud_pi`
--
ALTER TABLE `solicitud_pi`
  ADD CONSTRAINT `solicitud_pi_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE SET NULL,
  ADD CONSTRAINT `solicitud_pi_id_representante_fkey` FOREIGN KEY (`id_representante`) REFERENCES `persona` (`id_persona`);

--
-- Filtros para la tabla `spin_offs`
--
ALTER TABLE `spin_offs`
  ADD CONSTRAINT `fk_spin_off_lider` FOREIGN KEY (`id_lider_emprendedor`) REFERENCES `persona` (`id_persona`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_spin_off_transferencia` FOREIGN KEY (`id_transferencia`) REFERENCES `transferencias_tecnologicas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `spin_offs_estado_spin_off_id_foreign` FOREIGN KEY (`estado_spin_off_id`) REFERENCES `estados_spin_off` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `transferencias_tecnologicas`
--
ALTER TABLE `transferencias_tecnologicas`
  ADD CONSTRAINT `fk_tt_area_investigacion` FOREIGN KEY (`id_area_investigacion`) REFERENCES `area_investigacion` (`id_area`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tt_investigador` FOREIGN KEY (`id_investigador_principal`) REFERENCES `persona` (`id_persona`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_tt_proyecto` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tt_sector_aplicacion` FOREIGN KEY (`id_sector_aplicacion`) REFERENCES `sectores_aplicacion` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tt_tipo_transferencia` FOREIGN KEY (`id_tipo_transferencia`) REFERENCES `tipos_transferencia` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transferencias_tecnologicas_estado_desarrollo_id_foreign` FOREIGN KEY (`estado_desarrollo_id`) REFERENCES `estados_desarrollo` (`id`),
  ADD CONSTRAINT `transferencias_tecnologicas_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estados_transferencia` (`id`),
  ADD CONSTRAINT `transferencias_tecnologicas_propiedad_intelectual_id_foreign` FOREIGN KEY (`propiedad_intelectual_id`) REFERENCES `tipos_propiedad_intelectual` (`id`);

--
-- Filtros para la tabla `transferencia_tecnologica`
--
ALTER TABLE `transferencia_tecnologica`
  ADD CONSTRAINT `transferencia_tecnologica_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `unidad_administrativas`
--
ALTER TABLE `unidad_administrativas`
  ADD CONSTRAINT `unidad_administrativas_id_tipo_unidad_foreign` FOREIGN KEY (`id_tipo_unidad`) REFERENCES `tipo_unidads` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON DELETE CASCADE,
  ADD CONSTRAINT `usuario_id_rol_usuario_fkey` FOREIGN KEY (`id_rol_usuario`) REFERENCES `rol_usuario` (`id_rol_usuario`);

--
-- Filtros para la tabla `version_documento`
--
ALTER TABLE `version_documento`
  ADD CONSTRAINT `version_documento_id_documento_fkey` FOREIGN KEY (`id_documento`) REFERENCES `documento` (`id_documento`) ON DELETE CASCADE;

--
-- Filtros para la tabla `vinculacion_ods`
--
ALTER TABLE `vinculacion_ods`
  ADD CONSTRAINT `fk_vods_vinculacion` FOREIGN KEY (`id_vinculacion`) REFERENCES `vinculacion` (`id_vinculacion`) ON DELETE CASCADE;

--
-- Filtros para la tabla `vinculacion_oer`
--
ALTER TABLE `vinculacion_oer`
  ADD CONSTRAINT `fk_voer_vinculacion` FOREIGN KEY (`id_vinculacion`) REFERENCES `vinculacion` (`id_vinculacion`) ON DELETE CASCADE;

--
-- Filtros para la tabla `vinculacion_oer_aer`
--
ALTER TABLE `vinculacion_oer_aer`
  ADD CONSTRAINT `fk_voeraer_voer` FOREIGN KEY (`id_vinculacion_oer`) REFERENCES `vinculacion_oer` (`id_vinculacion_oer`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
