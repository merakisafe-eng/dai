-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 08:09 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sistema_registro`
--

-- --------------------------------------------------------

--
-- Table structure for table `configuracion`
--

CREATE TABLE `configuracion` (
  `id` int(11) NOT NULL,
  `clave` varchar(100) NOT NULL,
  `valor` text DEFAULT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `configuracion`
--

INSERT INTO `configuracion` (`id`, `clave`, `valor`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'login_max_intentos', '3', 'Número máximo de intentos de login permitidos', '2026-07-28 12:12:52', '2026-10-16 14:55:18'),
(2, 'login_bloqueo_minutos', '10', 'Minutos de bloqueo después de exceder intentos', '2026-07-28 12:12:52', '2026-10-16 14:55:18'),
(3, 'sesiones_max_activas', '1', 'Número máximo de sesiones activas por usuario', '2026-07-28 12:12:52', '2026-10-16 14:55:18'),
(4, 'password_min_length', '8', 'Longitud mínima de contraseña', '2026-07-28 12:12:52', '2026-10-16 14:55:18'),
(5, 'password_require_uppercase', '1', 'Requerir mayúscula (1=Si, 0=No)', '2026-07-28 12:12:52', '2026-10-16 14:55:18'),
(6, 'password_require_lowercase', '1', 'Requerir minúscula (1=Si, 0=No)', '2026-07-28 12:12:52', '2026-10-16 14:55:18'),
(7, 'password_require_number', '1', 'Requerir número (1=Si, 0=No)', '2026-07-28 12:12:52', '2026-10-16 14:55:18'),
(8, 'password_require_special', '1', 'Requerir carácter especial (1=Si, 0=No)', '2026-07-28 12:12:52', '2026-10-16 14:55:18'),
(9, 'sesion_tiempo_inactividad', '5', 'Tiempo de inactividad en minutos para cerrar sesión', '2026-07-28 12:12:52', '2026-10-16 14:55:18'),
(10, '2fa_obligatorio', '0', 'Obligar a todos los usuarios a usar 2FA (1=Si, 0=No)', '2026-07-28 12:12:52', '2026-10-16 14:55:18'),
(11, 'dias_por_vencer', '5', 'Días antes del vencimiento para alertar denuncias por vencer', '2026-09-21 15:40:27', '2026-10-16 14:55:18'),
(12, 'ficha_jefe_rol', 'jefe', 'Rol que aprueba las fichas de admisibilidad', '2026-10-14 15:01:24', '2026-10-14 15:01:24'),
(13, 'logo_header_informe', '', 'Ruta del logo del header para informes', '2026-10-14 15:01:24', '2026-10-14 15:01:24'),
(14, 'logo_footer_informe', '', 'Ruta del logo del footer para informes', '2026-10-14 15:01:24', '2026-10-14 15:01:24'),
(15, 'nombre_institucion', 'SRI', 'Nombre de la institución para informes', '2026-10-14 15:01:24', '2026-10-14 15:01:24'),
(16, 'texto_pie_informe', '', 'Texto que aparece al pie de los informes', '2026-10-14 15:01:24', '2026-10-14 15:01:24'),
(17, 'pdf_logo_header', 'uploads/config/pdf_logo_header_1792180518.jpg', 'Ruta del logo del header del PDF', '2026-10-15 16:33:52', '2026-10-16 14:55:18'),
(18, 'pdf_logo_footer', 'uploads/config/pdf_logo_footer_1792180518.jpg', 'Ruta del logo del footer del PDF', '2026-10-15 16:33:52', '2026-10-16 14:55:18'),
(19, 'pdf_nombre_institucion', 'Servicio de Rentas Internas', 'Nombre de la institución para el PDF', '2026-10-15 16:33:52', '2026-10-16 14:55:18'),
(20, 'pdf_texto_header', 'Departamento de Asuntps Internos', 'Texto del header', '2026-10-15 16:33:52', '2026-10-16 14:55:18'),
(21, 'pdf_texto_footer', 'Documento generado automáticamente', 'Texto del footer', '2026-10-15 16:33:52', '2026-10-16 14:55:18'),
(22, 'pdf_marca_agua_texto', 'CONFIDENCIAL', 'Texto de la marca de agua', '2026-10-15 16:33:52', '2026-10-15 16:33:52'),
(23, 'pdf_marca_agua_color', '#CCCCCC', 'Color de la marca de agua', '2026-10-15 16:33:52', '2026-10-15 16:33:52'),
(24, 'pdf_marca_agua_opacidad', '0.3', 'Opacidad (0.1 a 1.0)', '2026-10-15 16:33:52', '2026-10-15 16:33:52'),
(25, 'pdf_marca_agua_angulo', '-45', 'Ángulo en grados', '2026-10-15 16:33:52', '2026-10-15 16:33:52'),
(26, 'pdf_marca_agua_tamano', '80', 'Tamaño en px', '2026-10-15 16:33:52', '2026-10-15 16:33:52'),
(27, 'pdf_mostrar_numero_pagina', '1', 'Mostrar número de página (1=Sí, 0=No)', '2026-10-16 14:45:03', '2026-10-16 14:55:18'),
(28, 'pdf_marca_agua_default', 'CONFIDENCIAL', 'Texto por defecto de la marca de agua', '2026-10-16 14:45:03', '2026-10-16 14:55:18'),
(29, 'pdf_marca_agua_activa', '1', 'Activar marca de agua por defecto (1=Sí, 0=No)', '2026-10-16 14:45:03', '2026-10-16 14:55:18');

-- --------------------------------------------------------

--
-- Table structure for table `denuncias`
--

CREATE TABLE `denuncias` (
  `id` int(11) NOT NULL,
  `no_denuncia` varchar(20) NOT NULL,
  `canal_ingreso` enum('virtual','presencial','telefonico') NOT NULL,
  `notificacion` varchar(50) NOT NULL,
  `no_tramite` varchar(100) DEFAULT NULL,
  `fecha_denuncia` date NOT NULL,
  `texto_denuncia` text NOT NULL,
  `denuncia_clara` tinyint(1) NOT NULL DEFAULT 1,
  `gestion_necesaria` tinyint(1) DEFAULT NULL,
  `fecha_solicitud` date DEFAULT NULL,
  `fecha_fin_completar` date DEFAULT NULL,
  `informacion_solicitada` text DEFAULT NULL,
  `informacion_completa` text DEFAULT NULL,
  `cumple_requisitos` tinyint(1) NOT NULL DEFAULT 1,
  `no_admisible_motivo` text DEFAULT NULL,
  `fecha_ingreso_cin` date DEFAULT NULL,
  `anio` int(11) DEFAULT NULL,
  `mes` int(11) DEFAULT NULL,
  `dia` int(11) DEFAULT NULL,
  `fecha_maxima_atencion` date DEFAULT NULL,
  `fecha_real_atencion` date DEFAULT NULL,
  `dias_atencion` int(11) DEFAULT NULL,
  `admisible` tinyint(1) NOT NULL DEFAULT 0,
  `estado` enum('abierta','asignada','finalizada') DEFAULT 'abierta',
  `usuario_id` int(11) NOT NULL,
  `investigador_id` int(11) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `denuncias`
--

INSERT INTO `denuncias` (`id`, `no_denuncia`, `canal_ingreso`, `notificacion`, `no_tramite`, `fecha_denuncia`, `texto_denuncia`, `denuncia_clara`, `gestion_necesaria`, `fecha_solicitud`, `fecha_fin_completar`, `informacion_solicitada`, `informacion_completa`, `cumple_requisitos`, `no_admisible_motivo`, `fecha_ingreso_cin`, `anio`, `mes`, `dia`, `fecha_maxima_atencion`, `fecha_real_atencion`, `dias_atencion`, `admisible`, `estado`, `usuario_id`, `investigador_id`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'DADM-2026-0001', 'virtual', 'quipux', 'SRI-DGR-00012', '2026-09-01', 'JHGKJHgjdhdgsbdihkghrpjrejk', 1, NULL, '0000-00-00', NULL, '', '', 1, '', '2026-09-02', 2026, 9, 2, '2026-09-30', NULL, NULL, 1, 'abierta', 1, NULL, 1, '2026-09-21 15:50:40', '2026-09-21 15:50:40'),
(2, 'DADM-2026-0002', 'telefonico', 'cat', 'SRI-DGR-00013', '2026-09-21', 'asdfsaddfdsggdsfg', 1, NULL, '0000-00-00', NULL, '', '', 0, 'fgfdhfdghgfssshgfh', '2026-09-03', 2026, 9, 3, '2026-10-01', NULL, NULL, 0, 'abierta', 1, NULL, 1, '2026-09-21 16:04:32', '2026-09-21 16:32:43'),
(3, 'DADM-2026-0003', 'virtual', 'quipux', 'SRI-DGR-00014', '2026-09-21', 'gdsfdfhdfghfgh', 1, NULL, '0000-00-00', NULL, '', '', 1, '', '2026-09-21', 2026, 9, 21, '2026-10-19', NULL, NULL, 1, 'abierta', 1, NULL, 1, '2026-09-21 16:07:44', '2026-09-21 15:25:41'),
(4, 'DADM-2026-0004', 'virtual', 'sri_movil', 'SRI-DGR-00015', '2026-09-21', 'ffffffffffffffffffff', 1, NULL, '0000-00-00', NULL, '', '', 1, '', '2026-09-21', 2026, 9, 21, '2026-10-19', NULL, NULL, 1, 'abierta', 1, NULL, 1, '2026-09-21 11:16:14', '2026-09-21 15:25:45'),
(5, 'DADM-2026-0005', 'telefonico', 'cat', 'TRA-001', '2026-08-21', 'ASDDFSDGDFGFDGHHHGFHGFHGF', 1, NULL, '0000-00-00', NULL, '', '', 1, '', '2026-08-21', 2026, 8, 21, '2026-09-18', NULL, NULL, 1, 'abierta', 1, NULL, 1, '2026-09-21 16:42:15', '2026-09-21 16:43:11'),
(6, 'DADM-2026-0006', 'virtual', 'portal_web', 'TRA-005', '2026-09-23', 'dfghfdhgfghhfhgfhfhgfdhfdghghhfghfgh', 0, 1, '2026-09-23', '2026-10-03', 'necesito que complete esto ', '', 1, '', '2026-09-21', 2026, 9, 21, '2026-10-19', NULL, NULL, 0, 'asignada', 1, 5, 1, '2026-09-23 08:34:47', '2026-09-25 11:40:50');

-- --------------------------------------------------------

--
-- Table structure for table `denuncia_archivos`
--

CREATE TABLE `denuncia_archivos` (
  `id` int(11) NOT NULL,
  `denuncia_id` int(11) NOT NULL,
  `tipo_evidencia` enum('gestion_completar','no_admisible','otro') DEFAULT 'otro',
  `nombre_original` varchar(255) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `ruta` varchar(500) NOT NULL,
  `tipo_mime` varchar(100) DEFAULT NULL,
  `tamano` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `denuncia_fichas`
--

CREATE TABLE `denuncia_fichas` (
  `id` int(11) NOT NULL,
  `denuncia_id` int(11) NOT NULL,
  `estado_ficha` enum('borrador','completada','descargada','firmada','aprobada') DEFAULT 'borrador',
  `tipo_denuncia` enum('denuncia_administrativa','alerta_conducta_irregular') NOT NULL DEFAULT 'denuncia_administrativa',
  `fecha_posible_infraccion` date DEFAULT NULL,
  `fecha_tramite` date DEFAULT NULL,
  `resultado_analisis` enum('admisible','no_admisible') DEFAULT NULL,
  `detalle_denuncia` text DEFAULT NULL,
  `requisitos_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`requisitos_json`)),
  `tipo_infraccion` enum('penal','administrativo') DEFAULT NULL,
  `analisis_informacion` text DEFAULT NULL,
  `conclusion_analisis` text DEFAULT NULL,
  `resultado_admisibilidad` enum('admisible','no_admisible') DEFAULT NULL,
  `marca_agua_texto` varchar(100) DEFAULT NULL,
  `marca_agua_activa` tinyint(1) DEFAULT 1,
  `firma_servidor_usuario_id` int(11) DEFAULT NULL,
  `firma_servidor_fecha` datetime DEFAULT NULL,
  `firma_jefe_usuario_id` int(11) DEFAULT NULL,
  `firma_jefe_fecha` datetime DEFAULT NULL,
  `completada` tinyint(1) DEFAULT 0,
  `fecha_completada` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `denuncia_fichas`
--

INSERT INTO `denuncia_fichas` (`id`, `denuncia_id`, `estado_ficha`, `tipo_denuncia`, `fecha_posible_infraccion`, `fecha_tramite`, `resultado_analisis`, `detalle_denuncia`, `requisitos_json`, `tipo_infraccion`, `analisis_informacion`, `conclusion_analisis`, `resultado_admisibilidad`, `marca_agua_texto`, `marca_agua_activa`, `firma_servidor_usuario_id`, `firma_servidor_fecha`, `firma_jefe_usuario_id`, `firma_jefe_fecha`, `completada`, `fecha_completada`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
(1, 1, 'borrador', 'denuncia_administrativa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, 0, NULL, '2026-10-14 16:57:09', '2026-10-14 16:57:09', 1, NULL),
(2, 2, 'borrador', 'denuncia_administrativa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, 0, NULL, '2026-10-14 16:57:19', '2026-10-14 16:57:19', 1, NULL),
(3, 6, 'descargada', 'denuncia_administrativa', '2026-09-23', '2026-09-23', 'admisible', 'dfghfdhgfghhfhgfhfhgfdhfdghghhfghfghggfhgfjgfhjgjghjjfgjgghjjhg3333333', '{\"req_1\":{\"cumple\":true,\"detalle\":\"\",\"servidor\":{\"nombre\":\"prueba\",\"cargo\":\"prueba cargo\",\"jurisdiccion\":\"prueba jurisdccion\",\"departamento\":\"prueba departamento\",\"unidad\":\"prueba unidad\",\"tipo_vinculacion\":\"Nombramiento\",\"fecha_ingreso_sri\":\"2026-03-15\"}},\"req_2\":{\"cumple\":true,\"detalle\":\"ljhkljkl\"},\"req_3\":{\"cumple\":true,\"detalle\":\"ljkljk\"},\"req_4\":{\"cumple\":true,\"detalle\":\"lkjhl\"},\"req_5\":{\"cumple\":false,\"detalle\":\"\"},\"req_6\":{\"cumple\":true,\"detalle\":\"\",\"denunciante\":{\"nombre\":\"prueba denucinate\",\"cedula\":\"0802951921\",\"email\":\"gggg@gmail.com\",\"telefono\":\"0990537953\",\"direccion\":\"3333\"}},\"req_7\":{\"cumple\":true,\"detalle\":\"\",\"requerimiento\":{\"medio\":\"correo\",\"fecha_hora\":\"2026-10-01T10:41\",\"intentos\":\"2\",\"datos_adicionales\":\"fhghjjghjgjhg\"}}}', 'administrativo', 'hjhjhhjjhjgjhghjgj', 'gjhjhgjhgjgñkjñkllkñ135242ccccc', 'admisible', NULL, 1, NULL, NULL, NULL, NULL, 0, NULL, '2026-10-14 16:57:23', '2026-10-16 17:03:09', 1, 1),
(4, 4, 'borrador', 'denuncia_administrativa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, 0, NULL, '2026-10-15 14:31:55', '2026-10-15 14:31:55', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `denuncia_historial_estados`
--

CREATE TABLE `denuncia_historial_estados` (
  `id` int(11) NOT NULL,
  `denuncia_id` int(11) NOT NULL,
  `estado_anterior` varchar(20) DEFAULT NULL,
  `estado_nuevo` varchar(20) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `observacion` text DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `denuncia_historial_estados`
--

INSERT INTO `denuncia_historial_estados` (`id`, `denuncia_id`, `estado_anterior`, `estado_nuevo`, `usuario_id`, `observacion`, `fecha`) VALUES
(1, 6, 'abierta', 'asignada', 1, 'Asignada al investigador ID: 5', '2026-09-25 11:40:50');

-- --------------------------------------------------------

--
-- Table structure for table `denuncia_log`
--

CREATE TABLE `denuncia_log` (
  `id` int(11) NOT NULL,
  `denuncia_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `accion` varchar(100) NOT NULL,
  `campo_afectado` varchar(100) DEFAULT NULL,
  `valor_anterior` text DEFAULT NULL,
  `valor_nuevo` text DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `ip` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `denuncia_log`
--

INSERT INTO `denuncia_log` (`id`, `denuncia_id`, `usuario_id`, `accion`, `campo_afectado`, `valor_anterior`, `valor_nuevo`, `descripcion`, `ip`, `user_agent`, `fecha`) VALUES
(1, 4, 1, 'creacion', NULL, NULL, NULL, 'Se generó denuncia N° DADM-2026-0004 por el usuario admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 11:16:14'),
(2, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 11:16:14'),
(3, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 11:17:32'),
(4, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 11:17:53'),
(5, 3, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 11:18:01'),
(6, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 11:18:29'),
(7, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 11:25:09'),
(8, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 11:48:34'),
(9, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 12:12:38'),
(10, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 12:13:05'),
(11, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 12:13:50'),
(12, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 15:56:25'),
(13, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 15:57:56'),
(14, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 15:58:16'),
(15, 5, 1, 'creacion', NULL, NULL, NULL, 'Se generó denuncia N° DADM-2026-0005 por el usuario admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 16:42:15'),
(16, 5, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0005', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 16:42:15'),
(17, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-22 15:11:27'),
(18, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-22 17:01:30'),
(19, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-22 17:01:56'),
(20, 5, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0005', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-23 08:33:31'),
(21, 6, 1, 'creacion', NULL, NULL, NULL, 'Se generó denuncia N° DADM-2026-0006 por el usuario admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-23 08:34:47'),
(22, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-23 08:34:47'),
(23, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-23 16:14:36'),
(24, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-23 16:15:23'),
(25, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-24 08:26:10'),
(26, 5, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0005', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-24 16:58:09'),
(27, 6, 1, 'asignacion', 'investigador_id', NULL, '5', 'Asignada al investigador ID: 5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-25 11:40:50'),
(28, 6, 1, 'asignacion', NULL, NULL, NULL, 'Denuncia N° DADM-2026-0006 asignada al investigador investigador investigador', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-25 11:40:50'),
(29, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-25 11:40:50'),
(30, 1, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-25 11:45:45'),
(31, 3, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:15:39'),
(32, 1, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:16:14'),
(33, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:17:42'),
(34, 6, 5, 'visualizacion', NULL, NULL, NULL, 'Usuario investigador abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:39:42'),
(35, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:53:38'),
(36, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:00:59'),
(37, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:03:59'),
(38, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:05:18'),
(39, 6, 5, 'visualizacion', NULL, NULL, NULL, 'Usuario investigador abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:06:00'),
(45, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:33:13'),
(46, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:33:23'),
(47, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:33:42'),
(48, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:54:54'),
(49, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 16:56:25'),
(50, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 09:03:51'),
(51, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 10:23:36'),
(52, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 10:24:19'),
(53, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 11:29:11'),
(54, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 11:30:11'),
(55, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 11:30:45'),
(56, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 11:33:22'),
(57, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 11:33:31'),
(58, 2, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 11:37:50'),
(59, 2, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 11:38:10'),
(60, 6, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 14:31:20'),
(61, 4, 1, 'visualizacion', NULL, NULL, NULL, 'Usuario admin abrió documento de denuncia N° DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 14:33:29'),
(62, 6, 5, 'visualizacion', NULL, NULL, NULL, 'Usuario investigador abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-11-12 09:58:01'),
(63, 6, 5, 'visualizacion', NULL, NULL, NULL, 'Usuario investigador abrió documento de denuncia N° DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-11-12 09:58:07');

-- --------------------------------------------------------

--
-- Table structure for table `denuncia_secuencia`
--

CREATE TABLE `denuncia_secuencia` (
  `id` int(11) NOT NULL,
  `anio` int(11) NOT NULL,
  `ultimo_numero` int(11) DEFAULT 0,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `denuncia_secuencia`
--

INSERT INTO `denuncia_secuencia` (`id`, `anio`, `ultimo_numero`, `updated_at`) VALUES
(1, 2026, 6, '2026-09-23 08:34:47');

-- --------------------------------------------------------

--
-- Table structure for table `fichas_archivos`
--

CREATE TABLE `fichas_archivos` (
  `id` int(11) NOT NULL,
  `ficha_id` int(11) NOT NULL,
  `tipo` enum('pdf_generado','pdf_firmado') NOT NULL,
  `nombre_original` varchar(255) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `ruta` varchar(500) NOT NULL,
  `tamano` int(11) NOT NULL,
  `subido_por` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fichas_log`
--

CREATE TABLE `fichas_log` (
  `id` int(11) NOT NULL,
  `ficha_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `accion` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fichas_log`
--

INSERT INTO `fichas_log` (`id`, `ficha_id`, `usuario_id`, `accion`, `descripcion`, `ip`, `fecha`) VALUES
(1, 1, 1, 'creacion', 'Ficha de admisibilidad creada', '::1', '2026-10-14 16:57:09'),
(2, 1, 1, 'creacion', 'Ficha creada para denuncia DADM-2026-0001', '::1', '2026-10-14 16:57:09'),
(3, 2, 1, 'creacion', 'Ficha de admisibilidad creada', '::1', '2026-10-14 16:57:19'),
(4, 2, 1, 'creacion', 'Ficha creada para denuncia DADM-2026-0002', '::1', '2026-10-14 16:57:19'),
(5, 3, 1, 'creacion', 'Ficha de admisibilidad creada', '::1', '2026-10-14 16:57:23'),
(6, 3, 1, 'creacion', 'Ficha creada para denuncia DADM-2026-0006', '::1', '2026-10-14 16:57:23'),
(7, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 09:41:20'),
(8, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 09:41:20'),
(9, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:14:46'),
(10, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:14:46'),
(11, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:18:11'),
(12, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:18:11'),
(13, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:18:41'),
(14, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:18:41'),
(15, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:19:22'),
(16, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:19:22'),
(17, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:21:04'),
(18, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:21:04'),
(19, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:24:47'),
(20, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:24:47'),
(21, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:26:54'),
(22, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:26:54'),
(23, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:40:09'),
(24, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 10:40:09'),
(25, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 11:30:40'),
(26, 3, 1, 'guardar_borrador', 'Borrador guardado', '::1', '2026-10-15 11:30:40'),
(27, 4, 1, 'creacion', 'Ficha de admisibilidad creada', '::1', '2026-10-15 14:31:55'),
(28, 4, 1, 'creacion', 'Ficha creada para denuncia DADM-2026-0004', '::1', '2026-10-15 14:31:55'),
(29, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-15 14:33:38'),
(30, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-15 14:39:14'),
(31, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-15 16:16:41'),
(32, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-15 16:24:39'),
(33, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-15 16:32:22'),
(34, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-16 15:03:47'),
(35, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-16 15:08:41'),
(36, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-16 15:15:07'),
(37, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-16 15:24:06'),
(38, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-16 15:27:53'),
(39, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-16 15:28:30'),
(40, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-16 15:32:00'),
(41, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-16 15:32:23'),
(42, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-16 15:32:35'),
(43, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-16 15:35:40'),
(44, 3, 1, 'descargada', 'PDF descargado', '::1', '2026-10-16 17:03:09');

-- --------------------------------------------------------

--
-- Table structure for table `fichas_normativas`
--

CREATE TABLE `fichas_normativas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `articulo` varchar(200) NOT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fichas_normativas`
--

INSERT INTO `fichas_normativas` (`id`, `nombre`, `articulo`, `activo`, `created_at`) VALUES
(1, 'LOSEP', 'Artículos 22', 1, '2026-10-14 15:01:24'),
(2, 'LOSEP', 'Artículos 42', 1, '2026-10-14 15:01:24'),
(3, 'COIP', 'Artículos 285', 1, '2026-10-14 15:01:24'),
(4, 'COIP', 'Artículos 286', 1, '2026-10-14 15:01:24'),
(5, 'Código del Trabajo', 'Artículos 45', 1, '2026-10-14 15:01:24'),
(6, 'prueba', 'aRTI. PRUEBA', 1, '2026-10-14 16:46:53');

-- --------------------------------------------------------

--
-- Table structure for table `fichas_normativas_seleccionadas`
--

CREATE TABLE `fichas_normativas_seleccionadas` (
  `id` int(11) NOT NULL,
  `ficha_id` int(11) NOT NULL,
  `normativa_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fichas_normativas_seleccionadas`
--

INSERT INTO `fichas_normativas_seleccionadas` (`id`, `ficha_id`, `normativa_id`) VALUES
(19, 3, 5),
(20, 3, 3);

-- --------------------------------------------------------

--
-- Table structure for table `login_intentos`
--

CREATE TABLE `login_intentos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `ip` varchar(45) NOT NULL,
  `username` varchar(50) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_intentos`
--

INSERT INTO `login_intentos` (`id`, `usuario_id`, `ip`, `username`, `fecha`) VALUES
(3, NULL, '::1', 'adminqq', '2026-08-18 19:16:44');

-- --------------------------------------------------------

--
-- Table structure for table `logs_auditoria`
--

CREATE TABLE `logs_auditoria` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `accion` varchar(100) DEFAULT NULL,
  `modulo` varchar(50) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logs_auditoria`
--

INSERT INTO `logs_auditoria` (`id`, `usuario_id`, `accion`, `modulo`, `descripcion`, `ip`, `user_agent`, `fecha`) VALUES
(1, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 15:38:22'),
(2, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 15:38:28'),
(3, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 15:38:37'),
(4, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 15:38:40'),
(5, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 15:38:45'),
(6, 1, 'crear_usuario', 'usuarios', 'Usuario creado: prueba2 | Roles: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 15:40:09'),
(7, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 15:40:39'),
(8, 2, 'login', 'auth', 'Inicio de sesión exitoso: prueba', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 15:40:46'),
(9, 2, 'logout', 'auth', 'Cierre de sesión: prueba', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 15:41:14'),
(10, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 16:02:14'),
(11, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 16:50:01'),
(12, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 16:50:14'),
(13, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 16:56:51'),
(14, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-20 17:00:42'),
(15, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-21 07:58:30'),
(16, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:06:43'),
(17, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 3 | Roles: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:42:57'),
(18, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 3 | Roles: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:43:11'),
(19, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 2 | Roles: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:43:31'),
(20, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:43:39'),
(21, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: prueba', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:43:46'),
(22, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: prueba', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:43:56'),
(23, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:44:01'),
(24, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 2 | Roles: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:44:25'),
(25, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:44:29'),
(26, 2, 'login', 'auth', 'Inicio de sesión exitoso: prueba', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:44:40'),
(27, 2, 'logout', 'auth', 'Cierre de sesión: prueba', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:44:43'),
(28, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:44:51'),
(29, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 2 | Roles: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:44:59'),
(30, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:45:02'),
(31, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: prueba', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:45:15'),
(32, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:47:55'),
(33, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 2 | Roles: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:48:45'),
(34, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 2 | Roles: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:48:50'),
(35, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 3 | Roles: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:50:50'),
(36, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 1 | Roles: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:51:55'),
(37, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 1 | Roles: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:52:00'),
(38, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 3 | Roles: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:52:32'),
(39, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 2 | Roles: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:52:35'),
(40, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:53:16'),
(41, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 3 | Roles: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:53:54'),
(42, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:53:57'),
(43, 3, 'login', 'auth', 'Inicio de sesión exitoso: prueba2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:54:04'),
(44, 3, 'logout', 'auth', 'Cierre de sesión: prueba2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:54:34'),
(45, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 08:54:41'),
(46, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 13:23:25'),
(47, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 15:53:53'),
(48, 1, '2fa_habilitado', 'seguridad', 'Autenticación de dos factores habilitada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:14:27'),
(49, 1, '2fa_verificado', 'seguridad', 'Verificación 2FA exitosa', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:15:25'),
(50, 1, '2fa_verificado', 'seguridad', 'Verificación 2FA exitosa', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:15:37'),
(51, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:15:44'),
(52, 1, '2fa_pendiente', 'auth', 'Usuario necesita verificación 2FA: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:15:53'),
(53, 1, '2fa_pendiente', 'auth', 'Usuario necesita verificación 2FA: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:16:00'),
(54, 1, '2fa_pendiente', 'auth', 'Usuario necesita verificación 2FA: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:16:14'),
(55, 1, '2fa_habilitado', 'seguridad', 'Autenticación de dos factores habilitada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:16:51'),
(56, 1, '2fa_deshabilitado', 'seguridad', 'Autenticación de dos factores deshabilitada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:17:07'),
(57, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:55:30'),
(58, 1, '2fa_habilitado', 'seguridad', 'Autenticación de dos factores habilitada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:55:37'),
(59, 1, 'login_2fa_exitoso', 'auth', 'Inicio de sesión exitoso con 2FA: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:56:10'),
(60, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:56:22'),
(61, 1, '2fa_pendiente', 'auth', 'Usuario necesita verificación 2FA: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:56:29'),
(62, 1, '2fa_pendiente', 'auth', 'Usuario necesita verificación 2FA: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:59:17'),
(63, 1, 'login_2fa_exitoso', 'auth', 'Inicio de sesión exitoso con 2FA: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:59:35'),
(64, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 16:59:54'),
(65, 1, '2fa_pendiente', 'auth', 'Usuario necesita verificación 2FA: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 17:00:05'),
(66, 1, 'login_2fa_exitoso', 'auth', 'Inicio de sesión exitoso con 2FA: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 17:00:10'),
(67, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-22 17:01:17'),
(68, 1, '2fa_pendiente', 'auth', 'Usuario necesita verificación 2FA: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 16:57:39'),
(69, 1, 'login_2fa_exitoso', 'auth', 'Inicio de sesión exitoso con 2FA: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 16:57:54'),
(70, 1, '2fa_pendiente', 'auth', 'Usuario necesita verificación 2FA: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-24 08:30:35'),
(71, 1, 'login_2fa_exitoso', 'auth', 'Inicio de sesión exitoso con 2FA: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-24 08:30:51'),
(72, 1, '2fa_deshabilitado', 'seguridad', 'Autenticación de dos factores deshabilitada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-24 08:30:59'),
(73, 1, '2fa_habilitado', 'seguridad', 'Autenticación de dos factores habilitada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-24 08:31:15'),
(74, 1, '2fa_deshabilitado', 'seguridad', 'Autenticación de dos factores deshabilitada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-24 08:31:35'),
(75, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-24 08:31:52'),
(76, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-24 09:01:31'),
(77, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-24 09:15:08'),
(78, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-24 09:23:23'),
(79, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-24 10:29:45'),
(80, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-24 10:29:51'),
(81, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-28 08:13:45'),
(82, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-28 12:24:06'),
(83, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-28 12:25:36'),
(84, 1, 'configuracion_actualizada', 'configuracion', 'Configuración de seguridad actualizada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-28 12:31:07'),
(85, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-28 15:30:53'),
(86, 1, 'login_sesiones_limitadas', 'auth', 'Usuario admin excedió el límite de 3 sesiones activas', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-28 15:33:18'),
(87, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-28 15:33:18'),
(88, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-29 10:43:46'),
(89, 1, 'configuracion_actualizada', 'configuracion', 'Configuración de seguridad actualizada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-29 10:49:06'),
(90, 1, 'configuracion_actualizada', 'configuracion', 'Configuración de seguridad actualizada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-29 10:49:13'),
(91, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-31 15:17:17'),
(92, 1, 'configuracion_actualizada', 'configuracion', 'Configuración de seguridad actualizada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-31 15:18:59'),
(93, 1, 'login_sesiones_limitadas', 'auth', 'Usuario admin excedió el límite de 1 sesiones activas', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-08-03 12:37:48'),
(94, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-08-03 12:37:48'),
(95, 1, 'login_sesiones_limitadas', 'auth', 'Usuario admin excedió el límite de 1 sesiones activas', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-08-11 15:02:59'),
(96, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-08-11 15:03:00'),
(97, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-08-17 10:02:39'),
(98, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 10:42:59'),
(99, 1, 'configuracion_actualizada', 'configuracion', 'Configuración de seguridad actualizada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 10:47:56'),
(100, 1, 'configuracion_actualizada', 'configuracion', 'Configuración de seguridad actualizada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 10:55:59'),
(101, 1, 'configuracion_actualizada', 'configuracion', 'Configuración de seguridad actualizada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 11:12:26'),
(102, 1, 'configuracion_actualizada', 'configuracion', 'Configuración de seguridad actualizada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 11:12:31'),
(103, 1, 'configuracion_actualizada', 'configuracion', 'Configuración de seguridad actualizada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 11:12:36'),
(104, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 2 | Roles: 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 11:13:41'),
(105, 1, 'configuracion_actualizada', 'configuracion', 'Configuración de seguridad actualizada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 11:39:25'),
(106, 1, 'configuracion_actualizada', 'configuracion', 'Configuración de seguridad actualizada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 11:39:44'),
(107, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:18:52'),
(108, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:18:58'),
(109, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:19:47'),
(110, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:19:53'),
(111, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:26:36'),
(112, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:44:33'),
(113, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: qqqq desde IP: ::1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:44:39'),
(114, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:44:45'),
(115, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:44:50'),
(116, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:44:55'),
(117, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:45:03'),
(118, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:45:20'),
(119, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:45:24'),
(120, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:45:27'),
(121, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:45:32'),
(122, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:46:37'),
(123, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:51:30'),
(124, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:51:36'),
(125, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:51:41'),
(126, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:51:45'),
(127, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:51:48'),
(128, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:51:52'),
(129, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:52:02'),
(130, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:52:23'),
(131, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 12:52:28'),
(132, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 13:01:15'),
(133, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 13:01:21'),
(134, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 13:01:25'),
(135, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 13:01:30'),
(136, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 13:02:11'),
(137, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 13:02:21'),
(138, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 13:02:32'),
(139, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 14:16:35'),
(140, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 14:16:39'),
(141, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: adminqq desde IP: ::1 (Intento #0 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 14:16:44'),
(142, NULL, 'login_fallido', 'auth', 'Intento de login fallido para usuario: admin desde IP: ::1 (Intento #0 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 14:16:48'),
(143, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 14:17:07'),
(144, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 14:24:29'),
(145, NULL, 'login_fallido', 'auth', 'Intento fallido para admin (Intento #1 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 14:24:43'),
(146, NULL, 'login_fallido', 'auth', 'Intento fallido para admin (Intento #2 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 14:24:46'),
(147, NULL, 'login_fallido', 'auth', 'Intento fallido para admin (Intento #3 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 14:24:50'),
(148, NULL, 'login_bloqueado', 'auth', 'IP ::1 bloqueada por 10 minutos', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 14:24:53'),
(149, NULL, 'login_bloqueado', 'auth', 'IP ::1 bloqueada por 10 minutos', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 14:25:01'),
(150, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 15:25:00'),
(151, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 15:25:05'),
(152, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 15:25:11'),
(153, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-20 14:29:09'),
(154, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 12:04:14'),
(155, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 15:36:44'),
(156, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 3 | Roles: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 15:53:14'),
(157, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 3 | Roles: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 15:53:40'),
(158, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 2 | Roles: 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 15:54:02'),
(159, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 2 | Roles: 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 15:54:12'),
(160, 1, 'crear_usuario', 'usuarios', 'Usuario creado: jefe | Roles: 4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 15:55:55'),
(161, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 15:59:31'),
(162, 4, 'login', 'auth', 'Inicio de sesión exitoso: jefe', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 15:59:40'),
(163, 4, 'logout', 'auth', 'Cierre de sesión: jefe', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 16:02:08'),
(164, 2, 'login', 'auth', 'Inicio de sesión exitoso: supervisor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 16:02:16'),
(165, 2, 'logout', 'auth', 'Cierre de sesión: supervisor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 16:02:30'),
(166, 4, 'login', 'auth', 'Inicio de sesión exitoso: jefe', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 16:12:56'),
(167, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 16:30:43'),
(168, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 16:34:52'),
(169, 2, 'login', 'auth', 'Inicio de sesión exitoso: supervisor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 16:35:01'),
(170, 2, 'logout', 'auth', 'Cierre de sesión: supervisor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 16:35:25'),
(171, 4, 'login', 'auth', 'Inicio de sesión exitoso: jefe', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 16:36:05'),
(172, 4, 'logout', 'auth', 'Cierre de sesión: jefe', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 16:36:43'),
(173, 3, 'login', 'auth', 'Inicio de sesión exitoso: usuario', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 16:36:56'),
(174, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-10 16:57:18'),
(175, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 08:05:47'),
(176, 1, 'crear_denuncia', 'denuncias', 'Denuncia creada: DADM-2026-0004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 11:16:14'),
(177, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 12:12:16'),
(178, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 12:12:22'),
(179, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 14:19:48'),
(180, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 14:19:52'),
(181, 1, 'configuracion_actualizada', 'configuracion', 'Configuración de seguridad actualizada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 15:49:44'),
(182, 1, 'crear_usuario', 'usuarios', 'Usuario creado: investigador | Roles: 5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 15:56:07'),
(183, 1, 'crear_denuncia', 'denuncias', 'Denuncia creada: DADM-2026-0005', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 16:42:15'),
(184, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-22 07:55:16'),
(185, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-22 14:46:30'),
(186, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-23 07:48:50'),
(187, 1, 'crear_denuncia', 'denuncias', 'Denuncia creada: DADM-2026-0006', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-23 08:34:47'),
(188, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-23 16:14:08'),
(189, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-24 08:25:28'),
(190, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-24 16:57:30'),
(191, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-25 11:40:43'),
(192, 1, 'asignar_denuncia', 'denuncias', 'Denuncia DADM-2026-0006 asignada a investigador', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-25 11:40:50'),
(193, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:08:54'),
(194, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 5 | Roles: 5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:38:26'),
(195, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:38:30'),
(196, NULL, 'login_fallido', 'auth', 'Intento fallido para investigador (Intento #1 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:38:44'),
(197, NULL, 'login_fallido', 'auth', 'Intento fallido para investigador (Intento #2 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:38:56'),
(198, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:39:02'),
(199, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 5 | Roles: 5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:39:22'),
(200, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:39:29'),
(201, 5, 'login', 'auth', 'Inicio de sesión exitoso: investigador', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:39:32'),
(202, 5, 'logout', 'auth', 'Cierre de sesión: investigador', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:53:16'),
(203, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:53:22'),
(204, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:05:51'),
(205, 5, 'login', 'auth', 'Inicio de sesión exitoso: investigador', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:05:53'),
(206, 5, 'logout', 'auth', 'Cierre de sesión: investigador', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:08:32'),
(207, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:08:39'),
(208, 1, 'buscar_denuncias', 'denuncias', 'Búsqueda con filtros: {\"admisible\":\"1\",\"estado\":\"abierta\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:30:00'),
(209, 1, 'buscar_denuncias', 'denuncias', 'Búsqueda con filtros: {\"admisible\":\"0\",\"estado\":\"abierta\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:30:11'),
(210, 1, 'buscar_denuncias', 'denuncias', 'Búsqueda con filtros: {\"estado\":\"abierta\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:30:14'),
(211, 1, 'buscar_denuncias', 'denuncias', 'Búsqueda con filtros: {\"estado\":\"asignada\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:30:19'),
(212, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:30:25'),
(213, 5, 'login', 'auth', 'Inicio de sesión exitoso: investigador', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:30:26'),
(214, 5, 'logout', 'auth', 'Cierre de sesión: investigador', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:31:25'),
(215, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:31:37');
INSERT INTO `logs_auditoria` (`id`, `usuario_id`, `accion`, `modulo`, `descripcion`, `ip`, `user_agent`, `fecha`) VALUES
(216, 1, 'buscar_denuncias', 'denuncias', 'Búsqueda con filtros: {\"fecha_desde\":\"2026-08-01\",\"fecha_hasta\":\"2026-08-31\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:32:02'),
(217, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:33:52'),
(218, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:54:40'),
(219, 1, 'editar_usuario', 'usuarios', 'Usuario editado: ID 3 | Roles: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 12:07:44'),
(220, 1, 'logout', 'auth', 'Cierre de sesión: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 12:07:48'),
(221, 3, 'login', 'auth', 'Inicio de sesión exitoso: usuario', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 12:07:59'),
(222, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 14:09:27'),
(223, 1, 'crear_servidor', 'servidores', 'Servidor creado: Carlos Campaña Bone (0802951921)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 16:02:57'),
(224, 1, 'editar_servidor', 'servidores', 'Servidor editado: Carlos Campaña Bone (0802951921)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 16:03:16'),
(225, 1, 'editar_servidor', 'servidores', 'Servidor editado: Carlos Campaña Bone (0802951921)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 16:03:24'),
(226, 1, 'importar_servidores', 'servidores', 'Importación: 1 insertados, 0 actualizados', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 16:38:06'),
(227, 1, 'editar_normativa', 'normativas', 'Normativa editada: Código del Trabajo - Artículos 451', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 16:46:03'),
(228, 1, 'editar_normativa', 'normativas', 'Normativa editada: Código del Trabajo - Artículos 45', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 16:46:10'),
(229, 1, 'editar_normativa', 'normativas', 'Normativa editada: Código del Trabajo - Artículos 45', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 16:46:17'),
(230, 1, 'editar_normativa', 'normativas', 'Normativa editada: Código del Trabajo - Artículos 45', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 16:46:26'),
(231, 1, 'crear_normativa', 'normativas', 'Normativa creada: prueba - aRTI. PRUEBA', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 16:46:53'),
(232, 1, 'importar_servidores', 'servidores', 'Importación: 0 insertados, 1 actualizados', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 16:48:19'),
(233, 1, 'importar_servidores', 'servidores', 'Importación: 0 insertados, 1 actualizados', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 16:49:30'),
(234, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 08:04:34'),
(235, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 08:44:18'),
(236, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-16 14:52:13'),
(237, 1, 'configuracion_actualizada', 'configuracion', 'Configuración actualizada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-16 14:55:18'),
(238, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-19 11:55:03'),
(239, NULL, 'login_fallido', 'auth', 'Intento fallido para admin (Intento #1 de 3)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-29 15:51:11'),
(240, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-29 15:51:19'),
(241, 5, 'login', 'auth', 'Inicio de sesión exitoso: investigador', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-11-12 09:57:28'),
(242, 5, 'logout', 'auth', 'Cierre de sesión: investigador', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-11-12 10:01:53'),
(243, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-11-12 10:02:02'),
(244, 1, 'login', 'auth', 'Inicio de sesión exitoso: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-02 10:55:46');

-- --------------------------------------------------------

--
-- Table structure for table `permisos`
--

CREATE TABLE `permisos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `modulo` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permisos`
--

INSERT INTO `permisos` (`id`, `nombre`, `descripcion`, `modulo`, `created_at`) VALUES
(1, 'ver_usuarios', 'Ver listado de usuarios', 'usuarios', '2026-07-17 16:20:05'),
(2, 'crear_usuarios', 'Crear nuevos usuarios', 'usuarios', '2026-07-17 16:20:05'),
(3, 'editar_usuarios', 'Editar usuarios existentes', 'usuarios', '2026-07-17 16:20:05'),
(4, 'eliminar_usuarios', 'Eliminar usuarios', 'usuarios', '2026-07-17 16:20:05'),
(5, 'ver_roles', 'Ver listado de roles', 'roles', '2026-07-17 16:20:05'),
(6, 'crear_roles', 'Crear nuevos roles', 'roles', '2026-07-17 16:20:05'),
(7, 'editar_roles', 'Editar roles existentes', 'roles', '2026-07-17 16:20:05'),
(8, 'eliminar_roles', 'Eliminar roles', 'roles', '2026-07-17 16:20:05'),
(9, 'ver_logs', 'Ver logs de auditoría', 'logs', '2026-07-17 16:20:05'),
(10, 'ver_permisos', 'Ver gestión de permisos', 'permisos', '2026-07-17 16:20:05'),
(11, 'ver_dashboard', 'Ver dashboard', 'dashboard', '2026-08-24 16:10:52'),
(12, 'ver_configuracion', 'Ver configuración', 'configuracion', '2026-08-24 16:10:52'),
(13, 'editar_configuracion', 'Editar configuración', 'configuracion', '2026-08-24 16:10:52'),
(14, 'exportar_logs', 'Exportar logs', 'logs', '2026-08-24 16:10:52'),
(15, 'eliminar_logs', 'Eliminar logs', 'logs', '2026-08-24 16:10:52'),
(16, 'ver_denuncias', 'Ver listado de denuncias', 'denuncias', '2026-09-21 08:09:02'),
(17, 'crear_denuncias', 'Crear nuevas denuncias', 'denuncias', '2026-09-21 08:09:02'),
(18, 'editar_denuncias', 'Editar denuncias abiertas', 'denuncias', '2026-09-21 08:09:02'),
(19, 'asignar_denuncias', 'Asignar investigador a denuncias', 'denuncias', '2026-09-21 08:09:02'),
(20, 'cambiar_estado_denuncias', 'Cambiar estado de denuncias', 'denuncias', '2026-09-21 08:09:02'),
(21, 'ver_log_denuncias', 'Ver log de auditoría de denuncias', 'denuncias', '2026-09-21 08:09:02'),
(22, 'exportar_denuncias', 'Exportar denuncias a PDF/Excel', 'denuncias', '2026-09-21 08:09:02'),
(23, 'gestionar_evidencia', 'Subir/eliminar evidencias', 'denuncias', '2026-09-21 08:09:02'),
(24, 'ver_ficha_admisibilidad', 'Ver ficha de admisibilidad', 'fichas', '2026-10-14 15:01:24'),
(25, 'llenar_ficha_admisibilidad', 'Llenar/editar ficha de admisibilidad', 'fichas', '2026-10-14 15:01:24'),
(26, 'aprobar_ficha_admisibilidad', 'Aprobar y firmar ficha (Jefe)', 'fichas', '2026-10-14 15:01:24'),
(27, 'descargar_ficha_pdf', 'Descargar PDF de ficha', 'fichas', '2026-10-14 15:01:24'),
(28, 'subir_ficha_firmada', 'Subir PDF firmado', 'fichas', '2026-10-14 15:01:24'),
(29, 'revertir_rechazo', 'Revertir denuncia rechazada', 'fichas', '2026-10-14 15:01:24'),
(30, 'gestionar_servidores', 'Gestionar catálogo de servidores', 'fichas', '2026-10-14 15:01:24'),
(31, 'gestionar_normativas', 'Gestionar catálogo de normativas', 'fichas', '2026-10-14 15:01:24');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `nombre`, `descripcion`, `created_at`) VALUES
(1, 'admin', 'Administrador del sistema', '2026-07-17 16:20:05'),
(2, 'supervisor', 'Supervisor con permisos limitados', '2026-07-17 16:20:05'),
(3, 'usuario', 'Usuario estándar', '2026-07-17 16:20:05'),
(4, 'jefe', 'Jefe - Aprueba definitivamente', '2026-08-24 15:54:54'),
(5, 'investigador', 'Investigador - Gestiona y finaliza denuncias asignadas', '2026-09-21 08:08:43');

-- --------------------------------------------------------

--
-- Table structure for table `roles_permisos`
--

CREATE TABLE `roles_permisos` (
  `rol_id` int(11) NOT NULL,
  `permiso_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles_permisos`
--

INSERT INTO `roles_permisos` (`rol_id`, `permiso_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 12),
(1, 13),
(1, 16),
(1, 17),
(1, 18),
(1, 19),
(1, 20),
(1, 21),
(1, 22),
(1, 23),
(1, 24),
(1, 25),
(1, 26),
(1, 27),
(1, 28),
(1, 29),
(1, 30),
(1, 31),
(2, 1),
(2, 9),
(2, 16),
(2, 19),
(2, 20),
(2, 21),
(2, 22),
(2, 23),
(2, 24),
(2, 25),
(2, 27),
(2, 28),
(2, 29),
(3, 16),
(3, 17),
(3, 18),
(3, 23),
(3, 24),
(3, 25),
(3, 27),
(3, 28),
(4, 1),
(4, 5),
(4, 9),
(4, 16),
(4, 21),
(4, 22),
(4, 24),
(4, 25),
(4, 26),
(4, 27),
(4, 28),
(4, 29),
(5, 16),
(5, 20),
(5, 21),
(5, 23),
(5, 24);

-- --------------------------------------------------------

--
-- Table structure for table `servidores`
--

CREATE TABLE `servidores` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `cargo` varchar(200) DEFAULT NULL,
  `jurisdiccion` varchar(100) DEFAULT NULL,
  `departamento` varchar(200) DEFAULT NULL,
  `unidad` varchar(200) DEFAULT NULL,
  `tipo_vinculacion` varchar(100) DEFAULT NULL,
  `fecha_ingreso_sri` date DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `servidores`
--

INSERT INTO `servidores` (`id`, `cedula`, `nombre`, `cargo`, `jurisdiccion`, `departamento`, `unidad`, `tipo_vinculacion`, `fecha_ingreso_sri`, `activo`, `created_at`, `updated_at`) VALUES
(1, '0802951921', 'Carlos Campaña Bone', 'Espcialist', 'Jurisdcion', 'Departamento', 'Unidad', 'Nombramiento', '2026-03-01', 1, '2026-10-14 16:02:57', '2026-10-14 16:03:24'),
(2, '1718215912', 'prueba', 'prueba cargo', 'prueba jurisdccion', 'prueba departamento', 'prueba unidad', 'Nombramiento', '0000-00-00', 1, '2026-10-14 16:38:06', '2026-10-14 16:49:30');

-- --------------------------------------------------------

--
-- Table structure for table `sesiones_2fa`
--

CREATE TABLE `sesiones_2fa` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `codigo` varchar(6) DEFAULT NULL,
  `expira` datetime DEFAULT NULL,
  `usado` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sesiones_activas`
--

CREATE TABLE `sesiones_activas` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `fecha_inicio` datetime DEFAULT current_timestamp(),
  `ultima_actividad` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `activa` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sesiones_activas`
--

INSERT INTO `sesiones_activas` (`id`, `usuario_id`, `session_id`, `ip`, `user_agent`, `fecha_inicio`, `ultima_actividad`, `activa`) VALUES
(1, 1, 'edf7edc80a9597efd7b81183384f04c2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 13:02:32', '2026-08-18 14:16:35', 0),
(2, 1, '527d4100e86c45dcc51817e9355e5449', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 14:17:07', '2026-08-18 14:24:29', 0),
(3, 1, 'ced7766482bdd173809f2057bb7191df', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 15:25:00', '2026-08-18 15:25:05', 0),
(4, 1, 'df0c2f59785c80f4b83706a7d90b3959', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-18 15:25:11', '2026-08-20 14:29:09', 0),
(5, 1, '290caa555b277ab3972686b32869533c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-20 14:29:09', '2026-08-24 12:04:14', 0),
(6, 1, '2e5550d1b5f299fec914ef68e50e803f', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 12:04:14', '2026-08-24 15:36:44', 0),
(7, 1, '578eb3723cfa1c13db5c88ac103c9a3c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 15:36:44', '2026-08-24 15:59:31', 0),
(8, 4, 'bc809259ba4cfbed9b06fb4d4ad5cc0c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 15:59:40', '2026-08-24 16:02:08', 0),
(9, 2, '7026955be0025ebadfc12f6b274b7a8a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 16:02:16', '2026-08-24 16:02:30', 0),
(10, 4, '9e2a4dd7018887bd4b87a7c421f604ab', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-24 16:12:56', '2026-08-26 16:36:05', 0),
(11, 1, '0b09860cfcc7c1093cbe95e7257a98d7', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 16:30:43', '2026-08-26 16:34:52', 0),
(12, 2, '0595b136b456dce3fa76135712c98d6b', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 16:35:01', '2026-08-26 16:35:25', 0),
(13, 4, '656fe7e9b0e8adaf2d781e52d5e93fe0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 16:36:05', '2026-08-26 16:36:43', 0),
(14, 3, '0ede9d1ad0098b52a4f9d0ca294a1db4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-08-26 16:36:56', '2026-10-14 12:07:59', 0),
(15, 1, '4558c9ac8360baae99b0bd748c03a6c2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-10 16:57:18', '2026-09-21 08:05:47', 0),
(16, 1, '0eb87e1ca3330eb07a73c47ec8ba4d90', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 08:05:47', '2026-09-21 12:12:16', 0),
(17, 1, '098158ad8b9fec432edb2df2d2166655', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 12:12:22', '2026-09-21 14:19:48', 0),
(18, 1, '5cacc24393836d4fbf799eca9754d698', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-21 14:19:52', '2026-09-22 07:55:16', 0),
(19, 1, '5bda32d7708fa44e12ee90687af32900', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-22 07:55:16', '2026-09-22 14:46:30', 0),
(20, 1, '3c8e781ee0cbb87ecc574544faec74d2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-22 14:46:30', '2026-09-23 07:48:50', 0),
(21, 1, 'bfd42c54396322f747c69d17509a85c3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-23 07:48:50', '2026-09-23 16:14:08', 0),
(22, 1, '7db0b8ee53e97adeb08ab8c24521b187', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-23 16:14:08', '2026-09-24 08:25:28', 0),
(23, 1, 'c9e05237535efa33385cc92910c6b0b9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-24 08:25:28', '2026-09-24 16:57:30', 0),
(24, 1, '180b56de1f3baebc1ba0ae094bafe59e', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-24 16:57:30', '2026-09-25 11:40:43', 0),
(25, 1, 'b2147a691ccfd89eaf1f2ba4cddcce57', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36 Edg/151.0.0.0', '2026-09-25 11:40:43', '2026-10-14 10:08:54', 0),
(26, 1, 'f228d8ca6a021c46e073149bc1539e30', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:08:54', '2026-10-14 10:38:30', 0),
(27, 1, 'f76752f7f5941da3488e124d705557c6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:39:02', '2026-10-14 10:39:29', 0),
(28, 5, '31a1fdf43a2c1c7eee8df148a608799e', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:39:32', '2026-10-14 10:53:16', 0),
(29, 1, '17166dab39cb4a0600f8c14b5e179173', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 10:53:22', '2026-10-14 11:05:51', 0),
(30, 5, '4a84ea2e3ca4dac7457820e2b57b7b11', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:05:53', '2026-10-14 11:08:32', 0),
(31, 1, 'cc64c5cf4475f810635ae39e7ae5c0d0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:08:39', '2026-10-14 11:30:25', 0),
(32, 5, '278dfc88497e8f5e939f88028259cfd9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:30:26', '2026-10-14 11:31:25', 0),
(33, 1, '050b64d03bbc78a22bf1e5a26de40b5d', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:31:37', '2026-10-14 11:33:52', 0),
(34, 1, 'a770c626dd28fe0bda8ad9fb13ca550d', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 11:54:40', '2026-10-14 12:07:48', 0),
(35, 3, 'd86ac37958b09f094dff2cf44ef7ddc6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 12:07:59', '2026-10-14 12:07:59', 1),
(36, 1, 'ba49803ab86c1013dfac79be43cb8905', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-14 14:09:27', '2026-10-15 08:04:34', 0),
(37, 1, '19599cad4768f5c48e567ea1bdb59433', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 08:04:34', '2026-10-15 08:44:18', 0),
(38, 1, '4c8a6992f81061390741ac9cb8e5626b', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-15 08:44:18', '2026-10-16 14:52:13', 0),
(39, 1, '293077788220d0a06e4e29d87a695833', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-16 14:52:13', '2026-10-19 11:55:03', 0),
(40, 1, 'a6747fe279d6daa41a2b92227986200b', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-19 11:55:03', '2026-10-29 15:51:19', 0),
(41, 1, '4dbf4210c86254b8db754b34631633fd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-10-29 15:51:19', '2026-11-12 10:02:02', 0),
(42, 5, '3ff48c0ce8ed34fc3d5a13a50b1ea256', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-11-12 09:57:28', '2026-11-12 10:01:53', 0),
(43, 1, 'f354d80128566cc31304aa7a347d28e9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36 Edg/154.0.0.0', '2026-11-12 10:02:02', '2026-12-02 10:55:46', 0),
(44, 1, '7eb71a4d52428b712a01d7a9d9df8353', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-02 10:55:46', '2026-12-02 10:55:46', 1);

-- --------------------------------------------------------

--
-- Table structure for table `two_factor_backup_codes`
--

CREATE TABLE `two_factor_backup_codes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `code` varchar(100) NOT NULL,
  `usado` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `two_factor_backup_codes`
--

INSERT INTO `two_factor_backup_codes` (`id`, `usuario_id`, `code`, `usado`, `created_at`) VALUES
(31, 1, '$2y$10$6klC0Tb0LA9sjG5yUET8zOZtyyCOar.Ax8qU8dkWQ.JoS4UiTuTRq', 0, '2026-07-24 08:31:15'),
(32, 1, '$2y$10$jn9Xxn.0BkYhiamNvJNmg.cSMln/KfSB3QpEfhTFwvCOqEqxAsJ8C', 0, '2026-07-24 08:31:15'),
(33, 1, '$2y$10$HiZ5H.gVnEQmpvaXjmKvZ.624nxAWRpCvkP9v168v/mgU/wOy7Unm', 0, '2026-07-24 08:31:15'),
(34, 1, '$2y$10$SLEwtVO3O5nhgordY4BBsuXapjRqcOs3GMIcquNRLa16G48fhiKYa', 0, '2026-07-24 08:31:15'),
(35, 1, '$2y$10$i6.emj11TZaN0mzdQI/5GuDrzhX/.9q/useGGLiIB18VQNiDTUF9K', 0, '2026-07-24 08:31:15'),
(36, 1, '$2y$10$EuXGlf/I5x0hd1p/EpooUORW2yvIE5cm9OoZjaFbwozXDLztkZE96', 0, '2026-07-24 08:31:15'),
(37, 1, '$2y$10$eHT549YHOywxIWc22Y3AfOc9O3KnRRHDtGds/t8x2YQwvYYrWagm.', 0, '2026-07-24 08:31:15'),
(38, 1, '$2y$10$ls/hya/XqLj9F7ROzcg7mO70Umnm9ZGR6znhKevDc77FlOEcGsPHO', 0, '2026-07-24 08:31:15'),
(39, 1, '$2y$10$bYerrDuETaQY7heJCrgE6e519EzqX0Oz1batm4XVVehADLIpk6YvK', 0, '2026-07-24 08:31:15'),
(40, 1, '$2y$10$JakdlO090nU5kouanL5zsuiAz9SI6SQ773MCotJaTJuyENim8ZExO', 0, '2026-07-24 08:31:15');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `apellido` varchar(100) DEFAULT NULL,
  `two_factor_secret` varchar(255) DEFAULT NULL,
  `two_factor_enabled` tinyint(1) DEFAULT 0,
  `activo` tinyint(1) DEFAULT 1,
  `ultimo_login` datetime DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `fecha_actualizacion` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `two_factor_codes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `email`, `password_hash`, `nombre`, `apellido`, `two_factor_secret`, `two_factor_enabled`, `activo`, `ultimo_login`, `fecha_creacion`, `fecha_actualizacion`, `two_factor_codes`) VALUES
(1, 'admin', 'admin@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador', 'del Sistema', NULL, 0, 1, '2026-12-02 10:55:46', '2026-07-20 09:41:28', '2026-12-02 10:55:46', NULL),
(2, 'supervisor', 'supervisor@prueba.com', '$2y$10$PP6rlDgUNVhCOR0WDVH3Me1DjUUmyQ9fiLAaVj1cBlBTWxJ3M357m', 'supervisor', 'supervisor', NULL, 0, 1, '2026-08-26 21:35:01', '2026-07-20 20:21:08', '2026-08-26 21:35:01', NULL),
(3, 'usuario', 'prueba2@prueba.com', '$2y$10$KUEHsaD3M3GLuBHGnuG1leaxV2KGX/DoGt5XC5tlENpl.KP78ATUa', 'usuario', 'usuario', NULL, 0, 1, '2026-10-14 12:07:59', '2026-07-20 20:40:09', '2026-10-14 12:07:59', NULL),
(4, 'jefe', 'jefe@prueba.com', '$2y$10$oOL4qH.jsj8usC2Uq8foT.KiHICZpa3Ffjwyjon9QFkCA4EZ3I0Du', 'Jefe', 'Jefe', NULL, 0, 1, '2026-08-26 21:36:05', '2026-08-24 20:55:55', '2026-08-26 21:36:05', NULL),
(5, 'investigador', 'investigador@dai.com', '$2y$10$N261iVs6KY3pP83JmADOPOsiBAUsC/vGKPlGDAalbETFgua6ZMJ4y', 'investigador', 'investigador', NULL, 0, 1, '2026-11-12 09:57:28', '2026-09-21 15:56:07', '2026-11-12 09:57:28', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `usuarios_roles`
--

CREATE TABLE `usuarios_roles` (
  `usuario_id` int(11) NOT NULL,
  `rol_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios_roles`
--

INSERT INTO `usuarios_roles` (`usuario_id`, `rol_id`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `configuracion`
--
ALTER TABLE `configuracion`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indexes for table `denuncias`
--
ALTER TABLE `denuncias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_denuncia` (`no_denuncia`),
  ADD UNIQUE KEY `idx_no_tramite_unique` (`no_tramite`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `investigador_id` (`investigador_id`),
  ADD KEY `idx_no_denuncia` (`no_denuncia`),
  ADD KEY `idx_estado` (`estado`),
  ADD KEY `idx_admisible` (`admisible`),
  ADD KEY `idx_fecha_denuncia` (`fecha_denuncia`),
  ADD KEY `idx_canal` (`canal_ingreso`);

--
-- Indexes for table `denuncia_archivos`
--
ALTER TABLE `denuncia_archivos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `idx_denuncia` (`denuncia_id`);

--
-- Indexes for table `denuncia_fichas`
--
ALTER TABLE `denuncia_fichas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `denuncia_id` (`denuncia_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`),
  ADD KEY `firma_servidor_usuario_id` (`firma_servidor_usuario_id`),
  ADD KEY `firma_jefe_usuario_id` (`firma_jefe_usuario_id`),
  ADD KEY `idx_denuncia` (`denuncia_id`),
  ADD KEY `idx_estado` (`estado_ficha`);

--
-- Indexes for table `denuncia_historial_estados`
--
ALTER TABLE `denuncia_historial_estados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `idx_denuncia` (`denuncia_id`);

--
-- Indexes for table `denuncia_log`
--
ALTER TABLE `denuncia_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `idx_denuncia` (`denuncia_id`),
  ADD KEY `idx_fecha` (`fecha`);

--
-- Indexes for table `denuncia_secuencia`
--
ALTER TABLE `denuncia_secuencia`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `anio` (`anio`);

--
-- Indexes for table `fichas_archivos`
--
ALTER TABLE `fichas_archivos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subido_por` (`subido_por`),
  ADD KEY `idx_ficha` (`ficha_id`),
  ADD KEY `idx_tipo` (`tipo`);

--
-- Indexes for table `fichas_log`
--
ALTER TABLE `fichas_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `idx_ficha` (`ficha_id`);

--
-- Indexes for table `fichas_normativas`
--
ALTER TABLE `fichas_normativas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activo` (`activo`);

--
-- Indexes for table `fichas_normativas_seleccionadas`
--
ALTER TABLE `fichas_normativas_seleccionadas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `normativa_id` (`normativa_id`),
  ADD KEY `idx_ficha` (`ficha_id`);

--
-- Indexes for table `login_intentos`
--
ALTER TABLE `login_intentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ip` (`ip`),
  ADD KEY `idx_usuario` (`usuario_id`),
  ADD KEY `idx_fecha` (`fecha`);

--
-- Indexes for table `logs_auditoria`
--
ALTER TABLE `logs_auditoria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `permisos`
--
ALTER TABLE `permisos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indexes for table `roles_permisos`
--
ALTER TABLE `roles_permisos`
  ADD PRIMARY KEY (`rol_id`,`permiso_id`),
  ADD KEY `permiso_id` (`permiso_id`);

--
-- Indexes for table `servidores`
--
ALTER TABLE `servidores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cedula` (`cedula`),
  ADD KEY `idx_cedula` (`cedula`),
  ADD KEY `idx_nombre` (`nombre`),
  ADD KEY `idx_activo` (`activo`);

--
-- Indexes for table `sesiones_2fa`
--
ALTER TABLE `sesiones_2fa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `sesiones_activas`
--
ALTER TABLE `sesiones_activas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_session` (`session_id`),
  ADD KEY `idx_usuario_activa` (`usuario_id`,`activa`);

--
-- Indexes for table `two_factor_backup_codes`
--
ALTER TABLE `two_factor_backup_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `usuarios_roles`
--
ALTER TABLE `usuarios_roles`
  ADD PRIMARY KEY (`usuario_id`,`rol_id`),
  ADD KEY `rol_id` (`rol_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `configuracion`
--
ALTER TABLE `configuracion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `denuncias`
--
ALTER TABLE `denuncias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `denuncia_archivos`
--
ALTER TABLE `denuncia_archivos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `denuncia_fichas`
--
ALTER TABLE `denuncia_fichas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `denuncia_historial_estados`
--
ALTER TABLE `denuncia_historial_estados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `denuncia_log`
--
ALTER TABLE `denuncia_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `denuncia_secuencia`
--
ALTER TABLE `denuncia_secuencia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fichas_archivos`
--
ALTER TABLE `fichas_archivos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fichas_log`
--
ALTER TABLE `fichas_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `fichas_normativas`
--
ALTER TABLE `fichas_normativas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `fichas_normativas_seleccionadas`
--
ALTER TABLE `fichas_normativas_seleccionadas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `login_intentos`
--
ALTER TABLE `login_intentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `logs_auditoria`
--
ALTER TABLE `logs_auditoria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=245;

--
-- AUTO_INCREMENT for table `permisos`
--
ALTER TABLE `permisos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `servidores`
--
ALTER TABLE `servidores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sesiones_2fa`
--
ALTER TABLE `sesiones_2fa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sesiones_activas`
--
ALTER TABLE `sesiones_activas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `two_factor_backup_codes`
--
ALTER TABLE `two_factor_backup_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `denuncias`
--
ALTER TABLE `denuncias`
  ADD CONSTRAINT `denuncias_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `denuncias_ibfk_2` FOREIGN KEY (`investigador_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `denuncia_archivos`
--
ALTER TABLE `denuncia_archivos`
  ADD CONSTRAINT `denuncia_archivos_ibfk_1` FOREIGN KEY (`denuncia_id`) REFERENCES `denuncias` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `denuncia_archivos_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Constraints for table `denuncia_fichas`
--
ALTER TABLE `denuncia_fichas`
  ADD CONSTRAINT `denuncia_fichas_ibfk_1` FOREIGN KEY (`denuncia_id`) REFERENCES `denuncias` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `denuncia_fichas_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `denuncia_fichas_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `denuncia_fichas_ibfk_4` FOREIGN KEY (`firma_servidor_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `denuncia_fichas_ibfk_5` FOREIGN KEY (`firma_jefe_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `denuncia_historial_estados`
--
ALTER TABLE `denuncia_historial_estados`
  ADD CONSTRAINT `denuncia_historial_estados_ibfk_1` FOREIGN KEY (`denuncia_id`) REFERENCES `denuncias` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `denuncia_historial_estados_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Constraints for table `denuncia_log`
--
ALTER TABLE `denuncia_log`
  ADD CONSTRAINT `denuncia_log_ibfk_1` FOREIGN KEY (`denuncia_id`) REFERENCES `denuncias` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `denuncia_log_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Constraints for table `fichas_archivos`
--
ALTER TABLE `fichas_archivos`
  ADD CONSTRAINT `fichas_archivos_ibfk_1` FOREIGN KEY (`ficha_id`) REFERENCES `denuncia_fichas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fichas_archivos_ibfk_2` FOREIGN KEY (`subido_por`) REFERENCES `usuarios` (`id`);

--
-- Constraints for table `fichas_log`
--
ALTER TABLE `fichas_log`
  ADD CONSTRAINT `fichas_log_ibfk_1` FOREIGN KEY (`ficha_id`) REFERENCES `denuncia_fichas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fichas_log_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Constraints for table `fichas_normativas_seleccionadas`
--
ALTER TABLE `fichas_normativas_seleccionadas`
  ADD CONSTRAINT `fichas_normativas_seleccionadas_ibfk_1` FOREIGN KEY (`ficha_id`) REFERENCES `denuncia_fichas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fichas_normativas_seleccionadas_ibfk_2` FOREIGN KEY (`normativa_id`) REFERENCES `fichas_normativas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `logs_auditoria`
--
ALTER TABLE `logs_auditoria`
  ADD CONSTRAINT `logs_auditoria_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `roles_permisos`
--
ALTER TABLE `roles_permisos`
  ADD CONSTRAINT `roles_permisos_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `roles_permisos_ibfk_2` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sesiones_2fa`
--
ALTER TABLE `sesiones_2fa`
  ADD CONSTRAINT `sesiones_2fa_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sesiones_activas`
--
ALTER TABLE `sesiones_activas`
  ADD CONSTRAINT `sesiones_activas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `two_factor_backup_codes`
--
ALTER TABLE `two_factor_backup_codes`
  ADD CONSTRAINT `two_factor_backup_codes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `usuarios_roles`
--
ALTER TABLE `usuarios_roles`
  ADD CONSTRAINT `usuarios_roles_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `usuarios_roles_ibfk_2` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
