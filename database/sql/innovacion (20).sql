-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-07-2025 a las 19:56:05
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
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial677` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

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
  `datos_anteriores` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'TRIAL' CHECK (json_valid(`datos_anteriores`)),
  `datos_nuevos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'TRIAL' CHECK (json_valid(`datos_nuevos`)),
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargo_administrativo`
--

CREATE TABLE `cargo_administrativo` (
  `id_cargo` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `id_facultad` int(11) NOT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `id_areas` int(11) DEFAULT NULL COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_proyecto`
--

CREATE TABLE `estado_proyecto` (
  `id_estado_proyecto` int(11) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(30) NOT NULL COMMENT 'TRIAL',
  `descripcion` longtext DEFAULT NULL COMMENT 'TRIAL',
  `color_hex` varchar(7) DEFAULT NULL COMMENT 'TRIAL',
  `requiere_revision` tinyint(1) DEFAULT 0 COMMENT 'TRIAL',
  `orden` int(11) NOT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `integrante`
--

CREATE TABLE `integrante` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_persona` int(11) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `integrantes`
--

CREATE TABLE `integrantes` (
  `id_integrante` bigint(20) NOT NULL COMMENT 'TRIAL',
  `id_persona` int(11) UNSIGNED DEFAULT NULL,
  `proyecto_id` bigint(20) NOT NULL COMMENT 'TRIAL',
  `dni` varchar(20) NOT NULL COMMENT 'TRIAL',
  `nombre` varchar(255) NOT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `vinculo` varchar(255) DEFAULT NULL COMMENT 'TRIAL',
  `trial684` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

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
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `modelo` varchar(255) NOT NULL,
  `columnas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`columnas`)),
  `filtros` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`filtros`)),
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `es_publico` tinyint(1) NOT NULL DEFAULT 0,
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
-- Estructura de tabla para la tabla `spin_off`
--

CREATE TABLE `spin_off` (
  `id` int(11) NOT NULL COMMENT 'TRIAL',
  `proyecto_id` int(11) NOT NULL COMMENT 'TRIAL',
  `proyecto_convertido_spin_off` tinyint(1) DEFAULT 0 COMMENT 'TRIAL',
  `detalle_spin_off` longtext DEFAULT NULL COMMENT 'TRIAL',
  `nombre_spin_off` varchar(200) DEFAULT NULL COMMENT 'TRIAL',
  `fecha_conversion` date DEFAULT NULL COMMENT 'TRIAL',
  `estado_spin_off` varchar(50) DEFAULT 'en_evaluacion' COMMENT 'TRIAL',
  `ruc_spin_off` varchar(20) DEFAULT NULL COMMENT 'TRIAL',
  `representante_legal` varchar(200) DEFAULT NULL COMMENT 'TRIAL',
  `sector_economico` varchar(100) DEFAULT NULL COMMENT 'TRIAL',
  `descripcion_negocio` longtext DEFAULT NULL COMMENT 'TRIAL',
  `capital_inicial` decimal(12,2) DEFAULT NULL COMMENT 'TRIAL',
  `numero_socios` int(11) DEFAULT 0 COMMENT 'TRIAL',
  `porcentaje_universidad` decimal(5,2) DEFAULT NULL COMMENT 'TRIAL',
  `activo` tinyint(1) DEFAULT 1 COMMENT 'TRIAL',
  `created_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `updated_at` datetime DEFAULT current_timestamp() COMMENT 'TRIAL',
  `trial687` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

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
  `trial681` char(1) DEFAULT NULL COMMENT 'TRIAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='TRIAL';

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
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `actividad_cati`
--
ALTER TABLE `actividad_cati`
  ADD PRIMARY KEY (`id_actividad`),
  ADD KEY `actividad_cati_id_responsable_fkey` (`id_responsable`);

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
-- Indices de la tabla `persona`
--
ALTER TABLE `persona`
  ADD PRIMARY KEY (`id_persona`),
  ADD KEY `persona_id_genero_fkey` (`id_genero`),
  ADD KEY `persona_id_tipo_doc_person_fkey` (`id_tipo_doc_person`),
  ADD KEY `persona_id_tipo_persona_fkey` (`id_tipo_persona`);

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
  ADD KEY `fk_proyecto_linea_investigacion` (`id_sublinea_investigacion`) USING BTREE;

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
-- Indices de la tabla `spin_off`
--
ALTER TABLE `spin_off`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_spin_off_proyecto` (`proyecto_id`);

--
-- Indices de la tabla `sub_linea_investigacion`
--
ALTER TABLE `sub_linea_investigacion`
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
-- AUTO_INCREMENT de la tabla `administrativo`
--
ALTER TABLE `administrativo`
  MODIFY `id_administrativo` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `aer`
--
ALTER TABLE `aer`
  MODIFY `id_aer` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `areas`
--
ALTER TABLE `areas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `area_investigacion`
--
ALTER TABLE `area_investigacion`
  MODIFY `id_area` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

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
  MODIFY `id_cargo` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `cargo_administrativo`
--
ALTER TABLE `cargo_administrativo`
  MODIFY `id_cargo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `categoria_indicador`
--
ALTER TABLE `categoria_indicador`
  MODIFY `id_categoria_indicador` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_escuela` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `estado_proyecto`
--
ALTER TABLE `estado_proyecto`
  MODIFY `id_estado_proyecto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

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
-- AUTO_INCREMENT de la tabla `evaluacion_transferencia`
--
ALTER TABLE `evaluacion_transferencia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `evento`
--
ALTER TABLE `evento`
  MODIFY `id_evento` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `externo_empresa`
--
ALTER TABLE `externo_empresa`
  MODIFY `id_externo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `facultad`
--
ALTER TABLE `facultad`
  MODIFY `id_facultad` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `fases_ditt`
--
ALTER TABLE `fases_ditt`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `genero`
--
ALTER TABLE `genero`
  MODIFY `id_genero` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_institucion_colaboradora` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `integrante`
--
ALTER TABLE `integrante`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `integrantes`
--
ALTER TABLE `integrantes`
  MODIFY `id_integrante` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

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
  MODIFY `id_linea_investigacion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id_notificacion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `ods`
--
ALTER TABLE `ods`
  MODIFY `id_ods` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `oer`
--
ALTER TABLE `oer`
  MODIFY `id_oer` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `oficina`
--
ALTER TABLE `oficina`
  MODIFY `id_oficina` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `oficina_dep`
--
ALTER TABLE `oficina_dep`
  MODIFY `id_oficina` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pago_indecopi`
--
ALTER TABLE `pago_indecopi`
  MODIFY `id_pago` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `pais`
--
ALTER TABLE `pais`
  MODIFY `id_pais` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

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
-- AUTO_INCREMENT de la tabla `persona`
--
ALTER TABLE `persona`
  MODIFY `id_persona` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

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
  MODIFY `id_proyecto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `proyectos_subvencionados`
--
ALTER TABLE `proyectos_subvencionados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT de la tabla `resolucion_indecopi`
--
ALTER TABLE `resolucion_indecopi`
  MODIFY `id_resolucion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `resumen_proyecto`
--
ALTER TABLE `resumen_proyecto`
  MODIFY `id_resumen` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `rol_permiso`
--
ALTER TABLE `rol_permiso`
  MODIFY `id_rol_permiso` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `rol_proyecto`
--
ALTER TABLE `rol_proyecto`
  MODIFY `id_rol_proyecto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `rol_usuario`
--
ALTER TABLE `rol_usuario`
  MODIFY `id_rol_usuario` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `semillero`
--
ALTER TABLE `semillero`
  MODIFY `id_semillero` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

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
  MODIFY `id_situacion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `solicitud_pi`
--
ALTER TABLE `solicitud_pi`
  MODIFY `id_solicitud_pi` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `spin_off`
--
ALTER TABLE `spin_off`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `sub_linea_investigacion`
--
ALTER TABLE `sub_linea_investigacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `tipo_colaboracion`
--
ALTER TABLE `tipo_colaboracion`
  MODIFY `id_tipo_colaboracion` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `tipo_docum`
--
ALTER TABLE `tipo_docum`
  MODIFY `id_tipo_docum` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `tipo_doc_person`
--
ALTER TABLE `tipo_doc_person`
  MODIFY `id_tipo_doc_person` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `tipo_evento`
--
ALTER TABLE `tipo_evento`
  MODIFY `id_tipo_evento` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `tipo_persona`
--
ALTER TABLE `tipo_persona`
  MODIFY `id_tipo_persona` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `tipo_proyecto`
--
ALTER TABLE `tipo_proyecto`
  MODIFY `id_tipo_proyecto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `tipo_unidads`
--
ALTER TABLE `tipo_unidads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `transferencia_tecnologica`
--
ALTER TABLE `transferencia_tecnologica`
  MODIFY `id_transferencia` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `trl`
--
ALTER TABLE `trl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `unidad_administrativas`
--
ALTER TABLE `unidad_administrativas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `unidad_medida`
--
ALTER TABLE `unidad_medida`
  MODIFY `id_unidad_medida` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT COMMENT 'TRIAL';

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
-- Filtros para la tabla `actividad_cati`
--
ALTER TABLE `actividad_cati`
  ADD CONSTRAINT `actividad_cati_id_responsable_fkey` FOREIGN KEY (`id_responsable`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `administrativo`
--
ALTER TABLE `administrativo`
  ADD CONSTRAINT `administrativo_id_oficina_foreign` FOREIGN KEY (`id_oficina`) REFERENCES `oficina_dep` (`id_oficina`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `aer`
--
ALTER TABLE `aer`
  ADD CONSTRAINT `fk_aer_oer` FOREIGN KEY (`oer_id`) REFERENCES `oer` (`id_oer`) ON DELETE NO ACTION ON UPDATE NO ACTION;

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
  ADD CONSTRAINT `auditoria_proyecto_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `auditoria_proyecto_id_usuario_fkey` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `colaboracion`
--
ALTER TABLE `colaboracion`
  ADD CONSTRAINT `colaboracion_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_colaboracion_persona` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `colaboraciones`
--
ALTER TABLE `colaboraciones`
  ADD CONSTRAINT `fk_colaboraciones_proyecto` FOREIGN KEY (`proyecto_id`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `comentarios_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `consultoria_asesoramiento`
--
ALTER TABLE `consultoria_asesoramiento`
  ADD CONSTRAINT `fk_consultoria_proyecto` FOREIGN KEY (`proyecto_id`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `convenio`
--
ALTER TABLE `convenio`
  ADD CONSTRAINT `convenio_id_documento_fkey` FOREIGN KEY (`id_documento`) REFERENCES `documento` (`id_documento`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `convenio_id_responsable_interno_fkey` FOREIGN KEY (`id_responsable_interno`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `criterio_evaluacion`
--
ALTER TABLE `criterio_evaluacion`
  ADD CONSTRAINT `criterio_evaluacion_id_evento_fkey` FOREIGN KEY (`id_evento`) REFERENCES `evento` (`id_evento`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `cumplimiento`
--
ALTER TABLE `cumplimiento`
  ADD CONSTRAINT `cumplimiento_ibfk_1` FOREIGN KEY (`id_proyecto_subvencionado`) REFERENCES `proyectos_subvencionados` (`id_proyecto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `detalle_evaluacion`
--
ALTER TABLE `detalle_evaluacion`
  ADD CONSTRAINT `detalle_evaluacion_id_criterio_evaluacion_fkey` FOREIGN KEY (`id_criterio_evaluacion`) REFERENCES `criterio_evaluacion` (`id_criterio_evaluacion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `detalle_evaluacion_id_evaluacion_fkey` FOREIGN KEY (`id_evaluacion`) REFERENCES `evaluacion` (`id_evaluacion`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `docente_escuela`
--
ALTER TABLE `docente_escuela`
  ADD CONSTRAINT `docente_escuela_id_escuela_fkey` FOREIGN KEY (`id_escuela`) REFERENCES `escuela` (`id_escuela`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `documento`
--
ALTER TABLE `documento`
  ADD CONSTRAINT `documento_id_persona_subio_fkey` FOREIGN KEY (`id_persona_subio`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `documento_id_tipo_docum_fkey` FOREIGN KEY (`id_tipo_docum`) REFERENCES `tipo_docum` (`id_tipo_docum`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `escuela`
--
ALTER TABLE `escuela`
  ADD CONSTRAINT `escuela_id_areas_fkey` FOREIGN KEY (`id_areas`) REFERENCES `areas` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `escuela_id_facultad_fkey` FOREIGN KEY (`id_facultad`) REFERENCES `facultad` (`id_facultad`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD CONSTRAINT `estudiante_id_escuela_fkey` FOREIGN KEY (`id_escuela`) REFERENCES `escuela` (`id_escuela`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `estudiante_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `evaluacion`
--
ALTER TABLE `evaluacion`
  ADD CONSTRAINT `evaluacion_id_jurado_proyecto_fkey` FOREIGN KEY (`id_jurado_proyecto`) REFERENCES `jurado_proyecto` (`id_jurado_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `evaluacion_transferencia`
--
ALTER TABLE `evaluacion_transferencia`
  ADD CONSTRAINT `fk_evaluacion_transferencia_proyecto` FOREIGN KEY (`proyecto_id`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `evento`
--
ALTER TABLE `evento`
  ADD CONSTRAINT `evento_id_responsable_fkey` FOREIGN KEY (`id_responsable`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `evento_id_tipo_evento_fkey` FOREIGN KEY (`id_tipo_evento`) REFERENCES `tipo_evento` (`id_tipo_evento`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `externo_empresa`
--
ALTER TABLE `externo_empresa`
  ADD CONSTRAINT `externo_empresa_ibfk_1` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`);

--
-- Filtros para la tabla `impacto`
--
ALTER TABLE `impacto`
  ADD CONSTRAINT `impacto_id_ods_fkey` FOREIGN KEY (`id_ods`) REFERENCES `ods` (`id_ods`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `impacto_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `indicador`
--
ALTER TABLE `indicador`
  ADD CONSTRAINT `indicador_id_categoria_indicador_fkey` FOREIGN KEY (`id_categoria_indicador`) REFERENCES `categoria_indicador` (`id_categoria_indicador`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `indicador_id_unidad_medida_fkey` FOREIGN KEY (`id_unidad_medida`) REFERENCES `unidad_medida` (`id_unidad_medida`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `inscripcion`
--
ALTER TABLE `inscripcion`
  ADD CONSTRAINT `inscripcion_id_evento_fkey` FOREIGN KEY (`id_evento`) REFERENCES `evento` (`id_evento`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `inscripcion_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `institucion`
--
ALTER TABLE `institucion`
  ADD CONSTRAINT `institucion_id_pais_fkey` FOREIGN KEY (`id_pais`) REFERENCES `pais` (`id_pais`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `instituciones_colaboradoras`
--
ALTER TABLE `instituciones_colaboradoras`
  ADD CONSTRAINT `instituciones_colaboradoras_ibfk_1` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `institucion_colaboradora`
--
ALTER TABLE `institucion_colaboradora`
  ADD CONSTRAINT `fk_ic_vinculacion` FOREIGN KEY (`id_vinculacion`) REFERENCES `vinculacion` (`id_vinculacion`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `jurado_proyecto`
--
ALTER TABLE `jurado_proyecto`
  ADD CONSTRAINT `jurado_proyecto_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `jurado_proyecto_id_proyecto_evento_fkey` FOREIGN KEY (`id_proyecto_evento`) REFERENCES `proyecto_evento` (`id_proyecto_evento`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `linea_investigacion`
--
ALTER TABLE `linea_investigacion`
  ADD CONSTRAINT `linea_investigacion_id_facultad_fkey` FOREIGN KEY (`id_facultad`) REFERENCES `facultad` (`id_facultad`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_id_usuario_fkey` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `medicion_indicador`
--
ALTER TABLE `medicion_indicador`
  ADD CONSTRAINT `medicion_indicador_id_indicador_fkey` FOREIGN KEY (`id_indicador`) REFERENCES `indicador` (`id_indicador`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `medicion_indicador_id_periodo_fkey` FOREIGN KEY (`id_periodo`) REFERENCES `periodo` (`id_periodo`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `medicion_indicador_id_usuario_registro_fkey` FOREIGN KEY (`id_usuario_registro`) REFERENCES `usuario` (`id_usuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `medicion_proyecto_indicador`
--
ALTER TABLE `medicion_proyecto_indicador`
  ADD CONSTRAINT `medicion_proyecto_indicador_id_periodo_fkey` FOREIGN KEY (`id_periodo`) REFERENCES `periodo` (`id_periodo`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `medicion_proyecto_indicador_id_proyecto_indicador_fkey` FOREIGN KEY (`id_proyecto_indicador`) REFERENCES `proyecto_indicador` (`id_proyecto_indicador`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `medicion_proyecto_indicador_id_usuario_registro_fkey` FOREIGN KEY (`id_usuario_registro`) REFERENCES `usuario` (`id_usuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `notificaciones_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `oficina`
--
ALTER TABLE `oficina`
  ADD CONSTRAINT `oficina_id_jefe_fkey` FOREIGN KEY (`id_jefe`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `pago_indecopi`
--
ALTER TABLE `pago_indecopi`
  ADD CONSTRAINT `pago_indecopi_id_solicitud_pi_fkey` FOREIGN KEY (`id_solicitud_pi`) REFERENCES `solicitud_pi` (`id_solicitud_pi`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `persona`
--
ALTER TABLE `persona`
  ADD CONSTRAINT `persona_id_genero_fkey` FOREIGN KEY (`id_genero`) REFERENCES `genero` (`id_genero`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `persona_id_tipo_doc_person_fkey` FOREIGN KEY (`id_tipo_doc_person`) REFERENCES `tipo_doc_person` (`id_tipo_doc_person`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `persona_id_tipo_persona_fkey` FOREIGN KEY (`id_tipo_persona`) REFERENCES `tipo_persona` (`id_tipo_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `postulacion_concurso`
--
ALTER TABLE `postulacion_concurso`
  ADD CONSTRAINT `fk_postulacion_proyecto` FOREIGN KEY (`proyecto_id`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE CASCADE;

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
-- Filtros para la tabla `proyecto_aer`
--
ALTER TABLE `proyecto_aer`
  ADD CONSTRAINT `proyecto_aer_id_aer_fkey` FOREIGN KEY (`id_aer`) REFERENCES `aer` (`id_aer`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `proyecto_aer_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `proyecto_convenio`
--
ALTER TABLE `proyecto_convenio`
  ADD CONSTRAINT `proyecto_convenio_id_convenio_fkey` FOREIGN KEY (`id_convenio`) REFERENCES `convenio` (`id_convenio`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `proyecto_convenio_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `proyecto_estudiante`
--
ALTER TABLE `proyecto_estudiante`
  ADD CONSTRAINT `proyecto_estudiante_id_estudiante_fkey` FOREIGN KEY (`id_estudiante`) REFERENCES `estudiante` (`id_estudiante`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `proyecto_estudiante_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `proyecto_estudiante_id_rol_proyecto_fkey` FOREIGN KEY (`id_rol_proyecto`) REFERENCES `rol_proyecto` (`id_rol_proyecto`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `proyecto_evento`
--
ALTER TABLE `proyecto_evento`
  ADD CONSTRAINT `proyecto_evento_id_evento_fkey` FOREIGN KEY (`id_evento`) REFERENCES `evento` (`id_evento`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `proyecto_evento_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `proyecto_evento_id_situacion_fkey` FOREIGN KEY (`id_situacion`) REFERENCES `situacion` (`id_situacion`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `proyecto_indicador`
--
ALTER TABLE `proyecto_indicador`
  ADD CONSTRAINT `proyecto_indicador_id_indicador_fkey` FOREIGN KEY (`id_indicador`) REFERENCES `indicador` (`id_indicador`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `proyecto_indicador_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `proyecto_linea`
--
ALTER TABLE `proyecto_linea`
  ADD CONSTRAINT `proyecto_linea_id_linea_investigacion_fkey` FOREIGN KEY (`id_linea_investigacion`) REFERENCES `linea_investigacion` (`id_linea_investigacion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `proyecto_linea_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `resolucion_indecopi`
--
ALTER TABLE `resolucion_indecopi`
  ADD CONSTRAINT `resolucion_indecopi_id_solicitud_pi_fkey` FOREIGN KEY (`id_solicitud_pi`) REFERENCES `solicitud_pi` (`id_solicitud_pi`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `resumen_proyecto`
--
ALTER TABLE `resumen_proyecto`
  ADD CONSTRAINT `resumen_proyecto_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `rol_permiso`
--
ALTER TABLE `rol_permiso`
  ADD CONSTRAINT `rol_permiso_id_permiso_fkey` FOREIGN KEY (`id_permiso`) REFERENCES `permisos` (`id_permiso`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `rol_permiso_id_rol_usuario_fkey` FOREIGN KEY (`id_rol_usuario`) REFERENCES `rol_usuario` (`id_rol_usuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `semillero`
--
ALTER TABLE `semillero`
  ADD CONSTRAINT `semillero_id_coordinador_fkey` FOREIGN KEY (`id_coordinador`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `semillero_id_documento_constitucion_fkey` FOREIGN KEY (`id_documento_constitucion`) REFERENCES `documento` (`id_documento`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `semillero_integrante`
--
ALTER TABLE `semillero_integrante`
  ADD CONSTRAINT `semillero_integrante_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `semillero_integrante_id_rol_proyecto_fkey` FOREIGN KEY (`id_rol_proyecto`) REFERENCES `rol_proyecto` (`id_rol_proyecto`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `semillero_integrante_id_semillero_fkey` FOREIGN KEY (`id_semillero`) REFERENCES `semillero` (`id_semillero`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `semillero_proyecto`
--
ALTER TABLE `semillero_proyecto`
  ADD CONSTRAINT `semillero_proyecto_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `semillero_proyecto_id_semillero_fkey` FOREIGN KEY (`id_semillero`) REFERENCES `semillero` (`id_semillero`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `solicitud_pi`
--
ALTER TABLE `solicitud_pi`
  ADD CONSTRAINT `solicitud_pi_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE SET NULL ON UPDATE NO ACTION,
  ADD CONSTRAINT `solicitud_pi_id_representante_fkey` FOREIGN KEY (`id_representante`) REFERENCES `persona` (`id_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `spin_off`
--
ALTER TABLE `spin_off`
  ADD CONSTRAINT `fk_spin_off_proyecto` FOREIGN KEY (`proyecto_id`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `transferencia_tecnologica`
--
ALTER TABLE `transferencia_tecnologica`
  ADD CONSTRAINT `transferencia_tecnologica_id_proyecto_fkey` FOREIGN KEY (`id_proyecto`) REFERENCES `proyecto` (`id_proyecto`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `unidad_administrativas`
--
ALTER TABLE `unidad_administrativas`
  ADD CONSTRAINT `unidad_administrativas_id_tipo_unidad_foreign` FOREIGN KEY (`id_tipo_unidad`) REFERENCES `tipo_unidads` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_id_persona_fkey` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `usuario_id_rol_usuario_fkey` FOREIGN KEY (`id_rol_usuario`) REFERENCES `rol_usuario` (`id_rol_usuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `version_documento`
--
ALTER TABLE `version_documento`
  ADD CONSTRAINT `version_documento_id_documento_fkey` FOREIGN KEY (`id_documento`) REFERENCES `documento` (`id_documento`) ON DELETE CASCADE ON UPDATE NO ACTION;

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
