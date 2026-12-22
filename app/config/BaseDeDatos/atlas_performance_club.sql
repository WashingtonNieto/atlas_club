-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 11:31 PM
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
-- Database: `atlas_performance_club`
--

-- --------------------------------------------------------

--
-- Table structure for table `actividades`
--

CREATE TABLE `actividades` (
  `id` int(10) UNSIGNED NOT NULL,
  `servicio_id` int(10) UNSIGNED DEFAULT NULL,
  `nombre` varchar(60) NOT NULL,
  `puntos_asistencia` int(10) UNSIGNED DEFAULT 10,
  `estado` enum('activo','inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `actividades`
--

INSERT INTO `actividades` (`id`, `servicio_id`, `nombre`, `puntos_asistencia`, `estado`) VALUES
(1, 1, 'Gimnasio', 10, 'activo'),
(2, 2, 'Box', 15, 'activo'),
(3, 3, 'Entrenamiento Personalizado', 20, 'activo'),
(4, 2, 'Clase Grupal', 12, 'activo'),
(5, NULL, 'Evento Deportivo', 30, 'activo');

-- --------------------------------------------------------

--
-- Table structure for table `afiliados`
--

CREATE TABLE `afiliados` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `codigo_afiliado` varchar(20) NOT NULL,
  `qr_token` varchar(64) NOT NULL,
  `documento_tipo` enum('CC','TI','CE','PAS') DEFAULT 'CC',
  `documento_numero` varchar(30) NOT NULL,
  `nombres` varchar(80) NOT NULL,
  `apellidos` varchar(80) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `telefono` varchar(25) DEFAULT NULL,
  `contacto_emergencia` varchar(100) DEFAULT NULL,
  `telefono_emergencia` varchar(25) DEFAULT NULL,
  `foto_url` varchar(255) DEFAULT NULL,
  `fecha_inscripcion` date NOT NULL,
  `estado` enum('activo','inactivo','suspendido') DEFAULT 'activo',
  `entrenamientos_totales` int(10) UNSIGNED DEFAULT 0,
  `racha_actual` int(10) UNSIGNED DEFAULT 0,
  `racha_maxima` int(10) UNSIGNED DEFAULT 0,
  `meta_semanal_dias` tinyint(3) UNSIGNED DEFAULT 4,
  `puntos_totales` int(10) UNSIGNED DEFAULT 0,
  `rango_actual_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `afiliados`
--

INSERT INTO `afiliados` (`id`, `usuario_id`, `codigo_afiliado`, `qr_token`, `documento_tipo`, `documento_numero`, `nombres`, `apellidos`, `fecha_nacimiento`, `telefono`, `contacto_emergencia`, `telefono_emergencia`, `foto_url`, `fecha_inscripcion`, `estado`, `entrenamientos_totales`, `racha_actual`, `racha_maxima`, `meta_semanal_dias`, `puntos_totales`, `rango_actual_id`, `created_at`, `updated_at`) VALUES
(1, NULL, 'AFI-000001', 'ff22e81a909c89a181430f5398df93001865222c7a88b3cb2586410d08aab5ed', 'CC', '39572457', 'Eileen', 'Rodriguez', '1976-06-27', '3138931406', 'Washington Nieto', '3133163023', NULL, '2026-12-20', 'activo', 1, 0, 0, 4, 60, NULL, '2026-12-20 20:34:50', '2026-12-20 21:42:55');

-- --------------------------------------------------------

--
-- Table structure for table `afiliado_logros`
--

CREATE TABLE `afiliado_logros` (
  `id` int(10) UNSIGNED NOT NULL,
  `afiliado_id` int(10) UNSIGNED NOT NULL,
  `logro_id` int(10) UNSIGNED NOT NULL,
  `fecha_otorgado` datetime NOT NULL DEFAULT current_timestamp(),
  `motivo` varchar(200) DEFAULT NULL,
  `camiseta_entregada` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `afiliado_logros`
--

INSERT INTO `afiliado_logros` (`id`, `afiliado_id`, `logro_id`, `fecha_otorgado`, `motivo`, `camiseta_entregada`) VALUES
(1, 1, 1, '2026-12-20 16:42:55', 'Desempeño y disciplina', 0);

-- --------------------------------------------------------

--
-- Table structure for table `asistencias`
--

CREATE TABLE `asistencias` (
  `id` int(10) UNSIGNED NOT NULL,
  `afiliado_id` int(10) UNSIGNED NOT NULL,
  `membresia_id` int(10) UNSIGNED DEFAULT NULL,
  `actividad_id` int(10) UNSIGNED NOT NULL,
  `registrado_por_usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `fecha_hora_ingreso` datetime NOT NULL DEFAULT current_timestamp(),
  `metodo_registro` enum('qr','barras','manual') DEFAULT 'qr',
  `observaciones` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `asistencias`
--

INSERT INTO `asistencias` (`id`, `afiliado_id`, `membresia_id`, `actividad_id`, `registrado_por_usuario_id`, `fecha_hora_ingreso`, `metodo_registro`, `observaciones`) VALUES
(1, 1, 1, 1, 1, '2026-12-20 16:17:56', 'qr', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ejercicios`
--

CREATE TABLE `ejercicios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `grupo_muscular` varchar(60) NOT NULL,
  `dificultad` enum('principiante','intermedio','avanzado') DEFAULT 'intermedio',
  `descripcion` text DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `entrenadores`
--

CREATE TABLE `entrenadores` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `documento_numero` varchar(30) NOT NULL,
  `nombres` varchar(80) NOT NULL,
  `apellidos` varchar(80) NOT NULL,
  `telefono` varchar(25) DEFAULT NULL,
  `especialidades` varchar(255) DEFAULT NULL,
  `biografia` text DEFAULT NULL,
  `foto_url` varchar(255) DEFAULT NULL,
  `horario_base` varchar(150) DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `entrenador_afiliado`
--

CREATE TABLE `entrenador_afiliado` (
  `id` int(10) UNSIGNED NOT NULL,
  `entrenador_id` int(10) UNSIGNED NOT NULL,
  `afiliado_id` int(10) UNSIGNED NOT NULL,
  `fecha_asignacion` date NOT NULL,
  `fecha_fin` date DEFAULT NULL,
  `estado` enum('activo','finalizado') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `entrenamientos`
--

CREATE TABLE `entrenamientos` (
  `id` int(10) UNSIGNED NOT NULL,
  `afiliado_id` int(10) UNSIGNED NOT NULL,
  `asistencia_id` int(10) UNSIGNED DEFAULT NULL,
  `rutina_id` int(10) UNSIGNED DEFAULT NULL,
  `fecha_hora` datetime NOT NULL DEFAULT current_timestamp(),
  `duracion_minutos` smallint(5) UNSIGNED DEFAULT NULL,
  `calorias_estimadas` smallint(5) UNSIGNED DEFAULT NULL,
  `notas_resultado` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `eventos`
--

CREATE TABLE `eventos` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `tipo` enum('campeonato_box','competencia_interna','evento_comunidad') NOT NULL,
  `descripcion` text DEFAULT NULL,
  `reglas` text DEFAULT NULL,
  `fecha_inicio` datetime NOT NULL,
  `fecha_fin` datetime NOT NULL,
  `estado` enum('inscripciones','en_curso','finalizado','cancelado') DEFAULT 'inscripciones'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inscripciones_eventos`
--

CREATE TABLE `inscripciones_eventos` (
  `id` int(10) UNSIGNED NOT NULL,
  `evento_id` int(10) UNSIGNED NOT NULL,
  `afiliado_id` int(10) UNSIGNED NOT NULL,
  `categoria` varchar(60) DEFAULT NULL,
  `fecha_inscripcion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `logros`
--

CREATE TABLE `logros` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `categoria` enum('constancia','disciplina','superacion','comunidad','competencia','fidelidad') NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `puntos_recompensa` int(10) UNSIGNED DEFAULT 50,
  `criterio_valor` int(10) UNSIGNED DEFAULT NULL,
  `icono` varchar(100) DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `logros`
--

INSERT INTO `logros` (`id`, `nombre`, `categoria`, `descripcion`, `puntos_recompensa`, `criterio_valor`, `icono`, `estado`) VALUES
(1, 'Primer Paso', 'constancia', 'Completar 20 entrenamientos acumulados', 50, 20, NULL, 'activo'),
(2, 'Racha Imparable', 'disciplina', 'Cumplir tu meta semanal durante 30 días', 100, 30, NULL, 'activo'),
(3, 'Meta Cumplida', 'superacion', 'Alcanzar un objetivo personal registrado por el entrenador', 120, 1, NULL, 'activo'),
(4, 'Espíritu Atlas', 'comunidad', 'Participar en un evento o reto comunitario del club', 80, 1, NULL, 'activo'),
(5, 'Podio Interno', 'competencia', 'Obtener podio en un campeonato del club', 200, 1, NULL, 'activo'),
(6, 'Un Año Juntos', 'fidelidad', 'Cumplir 12 meses de afiliación activa', 150, 12, NULL, 'activo');

-- --------------------------------------------------------

--
-- Table structure for table `mantenimientos`
--

CREATE TABLE `mantenimientos` (
  `id` int(10) UNSIGNED NOT NULL,
  `maquina_id` int(10) UNSIGNED NOT NULL,
  `tipo` enum('preventivo','correctivo') NOT NULL,
  `fecha_mantenimiento` date NOT NULL,
  `descripcion` text NOT NULL,
  `costo` decimal(10,2) DEFAULT 0.00,
  `proximo_mantenimiento` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `maquinas`
--

CREATE TABLE `maquinas` (
  `id` int(10) UNSIGNED NOT NULL,
  `codigo_activo` varchar(30) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `area` enum('Gimnasio','Box','Cardio','Peso Libre') DEFAULT 'Gimnasio',
  `marca_modelo` varchar(100) DEFAULT NULL,
  `fecha_compra` date DEFAULT NULL,
  `estado` enum('operativa','mantenimiento','fuera_servicio') DEFAULT 'operativa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `membresias`
--

CREATE TABLE `membresias` (
  `id` int(10) UNSIGNED NOT NULL,
  `afiliado_id` int(10) UNSIGNED NOT NULL,
  `plan_id` int(10) UNSIGNED NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_vencimiento` date NOT NULL,
  `sesiones_restantes` int(10) UNSIGNED DEFAULT NULL,
  `estado` enum('activa','vencida','suspendida','cancelada') DEFAULT 'activa',
  `observaciones` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `membresias`
--

INSERT INTO `membresias` (`id`, `afiliado_id`, `plan_id`, `fecha_inicio`, `fecha_vencimiento`, `sesiones_restantes`, `estado`, `observaciones`, `created_at`) VALUES
(1, 1, 1, '2026-12-20', '2027-01-19', NULL, 'activa', NULL, '2026-12-20 20:43:50');

-- --------------------------------------------------------

--
-- Table structure for table `nutricion_planes`
--

CREATE TABLE `nutricion_planes` (
  `id` int(10) UNSIGNED NOT NULL,
  `afiliado_id` int(10) UNSIGNED NOT NULL,
  `profesional_usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `objetivo_nutricional` varchar(150) NOT NULL,
  `recomendaciones` text NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_revision` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nutricion_planes`
--

INSERT INTO `nutricion_planes` (`id`, `afiliado_id`, `profesional_usuario_id`, `objetivo_nutricional`, `recomendaciones`, `fecha_inicio`, `fecha_revision`, `created_at`) VALUES
(1, 1, 1, 'Afirmación muscular', 'dieta, resistencia y consumo de proteina', '2026-12-20', NULL, '2026-12-20 22:23:47');

-- --------------------------------------------------------

--
-- Table structure for table `pagos`
--

CREATE TABLE `pagos` (
  `id` int(10) UNSIGNED NOT NULL,
  `membresia_id` int(10) UNSIGNED NOT NULL,
  `afiliado_id` int(10) UNSIGNED NOT NULL,
  `registrado_por_usuario_id` int(10) UNSIGNED NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `metodo_pago` enum('efectivo','transferencia','tarjeta','nequi_daviplata','otro') NOT NULL,
  `referencia_comprobante` varchar(100) DEFAULT NULL,
  `comprobante_url` varchar(255) DEFAULT NULL,
  `fecha_pago` datetime NOT NULL DEFAULT current_timestamp(),
  `observaciones` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pagos`
--

INSERT INTO `pagos` (`id`, `membresia_id`, `afiliado_id`, `registrado_por_usuario_id`, `monto`, `metodo_pago`, `referencia_comprobante`, `comprobante_url`, `fecha_pago`, `observaciones`) VALUES
(1, 1, 1, 1, 120000.00, 'efectivo', NULL, NULL, '2026-12-20 15:43:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `planes`
--

CREATE TABLE `planes` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `tipo_duracion` enum('dias','sesiones') NOT NULL DEFAULT 'dias',
  `duracion_valor` int(10) UNSIGNED NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `planes`
--

INSERT INTO `planes` (`id`, `nombre`, `descripcion`, `tipo_duracion`, `duracion_valor`, `precio`, `estado`, `created_at`) VALUES
(1, 'Plan Gimnasio Mensual', 'Acceso ilimitado a zona de gimnasio por 30 días', 'dias', 30, 120000.00, 'activo', '2026-12-20 18:12:04'),
(2, 'Plan Box Mensual', 'Acceso ilimitado a clases de Box por 30 días', 'dias', 30, 140000.00, 'activo', '2026-12-20 18:12:04'),
(3, 'Plan Combinado Full', 'Acceso ilimitado a Gimnasio y Box por 30 días', 'dias', 30, 180000.00, 'activo', '2026-12-20 18:12:04'),
(4, 'Tiquetera 12 Sesiones', '12 ingresos flexibles para Gimnasio o Box', 'sesiones', 12, 110000.00, 'activo', '2026-12-20 18:12:04'),
(5, 'Entrenamiento Personalizado 12', '12 sesiones guiadas con entrenador personal', 'sesiones', 12, 350000.00, 'activo', '2026-12-20 18:12:04');

-- --------------------------------------------------------

--
-- Table structure for table `plan_servicios`
--

CREATE TABLE `plan_servicios` (
  `plan_id` int(10) UNSIGNED NOT NULL,
  `servicio_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plan_servicios`
--

INSERT INTO `plan_servicios` (`plan_id`, `servicio_id`) VALUES
(1, 1),
(2, 2),
(3, 1),
(3, 2),
(4, 1),
(4, 2),
(5, 1),
(5, 3);

-- --------------------------------------------------------

--
-- Table structure for table `rangos`
--

CREATE TABLE `rangos` (
  `id` int(10) UNSIGNED NOT NULL,
  `orden_nivel` tinyint(3) UNSIGNED NOT NULL,
  `nombre` varchar(40) NOT NULL,
  `entrenamientos_requeridos` int(10) UNSIGNED NOT NULL,
  `incluye_camiseta` tinyint(1) DEFAULT 1,
  `color_hex` varchar(7) DEFAULT '#6c757d',
  `icono` varchar(100) DEFAULT NULL,
  `descripcion` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rangos`
--

INSERT INTO `rangos` (`id`, `orden_nivel`, `nombre`, `entrenamientos_requeridos`, `incluye_camiseta`, `color_hex`, `icono`, `descripcion`) VALUES
(1, 1, 'Madera', 20, 1, '#8D6E63', NULL, 'Inicio del camino deportivo en Atlas Performance Club'),
(2, 2, 'Plata', 50, 1, '#9E9E9E', NULL, 'Constancia consolidada'),
(3, 3, 'Oro', 100, 1, '#FFB300', NULL, 'Compromiso de alto nivel'),
(4, 4, 'Platino', 200, 1, '#00ACC1', NULL, 'Disciplina sobresaliente'),
(5, 5, 'Diamante', 350, 1, '#3949AB', NULL, 'Atleta referente del club'),
(6, 6, 'Leyenda', 500, 1, '#212121', NULL, 'Máximo escalafón histórico de Atlas');

-- --------------------------------------------------------

--
-- Table structure for table `resultados_eventos`
--

CREATE TABLE `resultados_eventos` (
  `id` int(10) UNSIGNED NOT NULL,
  `evento_id` int(10) UNSIGNED NOT NULL,
  `afiliado_id` int(10) UNSIGNED NOT NULL,
  `posicion` int(10) UNSIGNED DEFAULT NULL,
  `puntaje_o_marca` varchar(60) DEFAULT NULL,
  `premio_reconocimiento` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `retos`
--

CREATE TABLE `retos` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo` enum('individual','grupal','mensual','constancia') NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `meta_descripcion` varchar(150) DEFAULT NULL,
  `puntos_premio` int(10) UNSIGNED DEFAULT 100,
  `estado` enum('proximo','activo','finalizado') DEFAULT 'proximo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reto_participantes`
--

CREATE TABLE `reto_participantes` (
  `id` int(10) UNSIGNED NOT NULL,
  `reto_id` int(10) UNSIGNED NOT NULL,
  `afiliado_id` int(10) UNSIGNED NOT NULL,
  `progreso_actual` decimal(8,2) DEFAULT 0.00,
  `completado` tinyint(1) DEFAULT 0,
  `fecha_inscripcion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `nombre`, `descripcion`, `created_at`) VALUES
(1, 'Administrador', 'Acceso total al sistema y configuración', '2026-12-20 18:12:04'),
(2, 'Recepcionista', 'Gestión de inscripciones, pagos y control QR', '2026-12-20 18:12:04'),
(3, 'Entrenador', 'Gestión de alumnos asignados, rutinas y seguimiento', '2026-12-20 18:12:04'),
(4, 'Afiliado', 'Acceso al portal deportivo móvil y gamificación', '2026-12-20 18:12:04');

-- --------------------------------------------------------

--
-- Table structure for table `rutinas`
--

CREATE TABLE `rutinas` (
  `id` int(10) UNSIGNED NOT NULL,
  `afiliado_id` int(10) UNSIGNED NOT NULL,
  `entrenador_id` int(10) UNSIGNED DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `nivel` enum('principiante','intermedio','avanzado') DEFAULT 'intermedio',
  `objetivo` varchar(150) DEFAULT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date DEFAULT NULL,
  `estado` enum('activa','completada','archivada') DEFAULT 'activa',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rutinas`
--

INSERT INTO `rutinas` (`id`, `afiliado_id`, `entrenador_id`, `nombre`, `nivel`, `objetivo`, `fecha_inicio`, `fecha_fin`, `estado`, `created_at`) VALUES
(1, 1, NULL, 'Fuerza y resistencia', 'principiante', 'Hipertrofia y resistencia', '2026-12-20', NULL, 'activa', '2026-12-20 21:35:39');

-- --------------------------------------------------------

--
-- Table structure for table `rutina_detalles`
--

CREATE TABLE `rutina_detalles` (
  `id` int(10) UNSIGNED NOT NULL,
  `rutina_id` int(10) UNSIGNED NOT NULL,
  `ejercicio_id` int(10) UNSIGNED NOT NULL,
  `dia_semana` enum('Lunes','Martes','Miercoles','Jueves','Viernes','Sabado','Domingo','Libre') DEFAULT 'Libre',
  `series` tinyint(3) UNSIGNED NOT NULL DEFAULT 3,
  `repeticiones` varchar(30) NOT NULL DEFAULT '10-12',
  `descanso_segundos` smallint(5) UNSIGNED DEFAULT 60,
  `notas` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `servicios`
--

CREATE TABLE `servicios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(200) DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `servicios`
--

INSERT INTO `servicios` (`id`, `nombre`, `descripcion`, `estado`) VALUES
(1, 'Gimnasio', 'Acceso a zona de musculación, máquinas y cardio', 'activo'),
(2, 'Box', 'Acceso a clases dirigidas de entrenamiento funcional y CrossFit', 'activo'),
(3, 'Personalizado', 'Acompañamiento 1 a 1 con entrenador certificado', 'activo');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `rol_id` int(10) UNSIGNED NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `estado` enum('activo','inactivo','bloqueado') DEFAULT 'activo',
  `ultimo_acceso` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `rol_id`, `email`, `password_hash`, `estado`, `ultimo_acceso`, `created_at`, `updated_at`) VALUES
(1, 1, 'admin@atlasclub.com', '$2y$10$6BlV5Jfs8jGm96DGILzT6uENRh.JcHJULJxWOCK26fZBH.mfXNG0m', 'activo', '2026-12-20 16:28:46', '2026-12-20 18:12:04', '2026-12-20 21:28:46'),
(2, 4, 'washington79289@gmail.com', '$2y$10$6BlV5Jfs8jGm96DGILzT6uENRh.JcHJULJxWOCK26fZBH.mfXNG0m', 'activo', NULL, '2026-12-20 20:13:56', '2026-12-20 20:13:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `actividades`
--
ALTER TABLE `actividades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `servicio_id` (`servicio_id`);

--
-- Indexes for table `afiliados`
--
ALTER TABLE `afiliados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo_afiliado` (`codigo_afiliado`),
  ADD UNIQUE KEY `qr_token` (`qr_token`),
  ADD UNIQUE KEY `documento_numero` (`documento_numero`),
  ADD UNIQUE KEY `usuario_id` (`usuario_id`),
  ADD KEY `fk_afiliado_rango` (`rango_actual_id`);

--
-- Indexes for table `afiliado_logros`
--
ALTER TABLE `afiliado_logros`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_afiliado_logro` (`afiliado_id`,`logro_id`),
  ADD KEY `logro_id` (`logro_id`);

--
-- Indexes for table `asistencias`
--
ALTER TABLE `asistencias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_asistencia_antirebote` (`afiliado_id`,`fecha_hora_ingreso`),
  ADD KEY `membresia_id` (`membresia_id`),
  ADD KEY `actividad_id` (`actividad_id`),
  ADD KEY `registrado_por_usuario_id` (`registrado_por_usuario_id`);

--
-- Indexes for table `ejercicios`
--
ALTER TABLE `ejercicios`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `entrenadores`
--
ALTER TABLE `entrenadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario_id` (`usuario_id`),
  ADD UNIQUE KEY `documento_numero` (`documento_numero`);

--
-- Indexes for table `entrenador_afiliado`
--
ALTER TABLE `entrenador_afiliado`
  ADD PRIMARY KEY (`id`),
  ADD KEY `entrenador_id` (`entrenador_id`),
  ADD KEY `afiliado_id` (`afiliado_id`);

--
-- Indexes for table `entrenamientos`
--
ALTER TABLE `entrenamientos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `afiliado_id` (`afiliado_id`),
  ADD KEY `asistencia_id` (`asistencia_id`),
  ADD KEY `rutina_id` (`rutina_id`);

--
-- Indexes for table `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inscripciones_eventos`
--
ALTER TABLE `inscripciones_eventos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_evento_afiliado` (`evento_id`,`afiliado_id`),
  ADD KEY `afiliado_id` (`afiliado_id`);

--
-- Indexes for table `logros`
--
ALTER TABLE `logros`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `maquina_id` (`maquina_id`);

--
-- Indexes for table `maquinas`
--
ALTER TABLE `maquinas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo_activo` (`codigo_activo`);

--
-- Indexes for table `membresias`
--
ALTER TABLE `membresias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_membresia_afiliado_estado` (`afiliado_id`,`estado`,`fecha_vencimiento`),
  ADD KEY `plan_id` (`plan_id`);

--
-- Indexes for table `nutricion_planes`
--
ALTER TABLE `nutricion_planes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `afiliado_id` (`afiliado_id`),
  ADD KEY `profesional_usuario_id` (`profesional_usuario_id`);

--
-- Indexes for table `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `membresia_id` (`membresia_id`),
  ADD KEY `afiliado_id` (`afiliado_id`),
  ADD KEY `registrado_por_usuario_id` (`registrado_por_usuario_id`);

--
-- Indexes for table `planes`
--
ALTER TABLE `planes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plan_servicios`
--
ALTER TABLE `plan_servicios`
  ADD PRIMARY KEY (`plan_id`,`servicio_id`),
  ADD KEY `servicio_id` (`servicio_id`);

--
-- Indexes for table `rangos`
--
ALTER TABLE `rangos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orden_nivel` (`orden_nivel`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indexes for table `resultados_eventos`
--
ALTER TABLE `resultados_eventos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `evento_id` (`evento_id`),
  ADD KEY `afiliado_id` (`afiliado_id`);

--
-- Indexes for table `retos`
--
ALTER TABLE `retos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reto_participantes`
--
ALTER TABLE `reto_participantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_reto_afiliado` (`reto_id`,`afiliado_id`),
  ADD KEY `afiliado_id` (`afiliado_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indexes for table `rutinas`
--
ALTER TABLE `rutinas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `afiliado_id` (`afiliado_id`),
  ADD KEY `entrenador_id` (`entrenador_id`);

--
-- Indexes for table `rutina_detalles`
--
ALTER TABLE `rutina_detalles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rutina_id` (`rutina_id`),
  ADD KEY `ejercicio_id` (`ejercicio_id`);

--
-- Indexes for table `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `rol_id` (`rol_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `actividades`
--
ALTER TABLE `actividades`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `afiliados`
--
ALTER TABLE `afiliados`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `afiliado_logros`
--
ALTER TABLE `afiliado_logros`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `asistencias`
--
ALTER TABLE `asistencias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ejercicios`
--
ALTER TABLE `ejercicios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `entrenadores`
--
ALTER TABLE `entrenadores`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `entrenador_afiliado`
--
ALTER TABLE `entrenador_afiliado`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `entrenamientos`
--
ALTER TABLE `entrenamientos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inscripciones_eventos`
--
ALTER TABLE `inscripciones_eventos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `logros`
--
ALTER TABLE `logros`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mantenimientos`
--
ALTER TABLE `mantenimientos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `maquinas`
--
ALTER TABLE `maquinas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `membresias`
--
ALTER TABLE `membresias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `nutricion_planes`
--
ALTER TABLE `nutricion_planes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `planes`
--
ALTER TABLE `planes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rangos`
--
ALTER TABLE `rangos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `resultados_eventos`
--
ALTER TABLE `resultados_eventos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `retos`
--
ALTER TABLE `retos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reto_participantes`
--
ALTER TABLE `reto_participantes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `rutinas`
--
ALTER TABLE `rutinas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rutina_detalles`
--
ALTER TABLE `rutina_detalles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `actividades`
--
ALTER TABLE `actividades`
  ADD CONSTRAINT `actividades_ibfk_1` FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `afiliados`
--
ALTER TABLE `afiliados`
  ADD CONSTRAINT `afiliados_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_afiliado_rango` FOREIGN KEY (`rango_actual_id`) REFERENCES `rangos` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `afiliado_logros`
--
ALTER TABLE `afiliado_logros`
  ADD CONSTRAINT `afiliado_logros_ibfk_1` FOREIGN KEY (`afiliado_id`) REFERENCES `afiliados` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `afiliado_logros_ibfk_2` FOREIGN KEY (`logro_id`) REFERENCES `logros` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `asistencias`
--
ALTER TABLE `asistencias`
  ADD CONSTRAINT `asistencias_ibfk_1` FOREIGN KEY (`afiliado_id`) REFERENCES `afiliados` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asistencias_ibfk_2` FOREIGN KEY (`membresia_id`) REFERENCES `membresias` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `asistencias_ibfk_3` FOREIGN KEY (`actividad_id`) REFERENCES `actividades` (`id`),
  ADD CONSTRAINT `asistencias_ibfk_4` FOREIGN KEY (`registrado_por_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `entrenadores`
--
ALTER TABLE `entrenadores`
  ADD CONSTRAINT `entrenadores_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `entrenador_afiliado`
--
ALTER TABLE `entrenador_afiliado`
  ADD CONSTRAINT `entrenador_afiliado_ibfk_1` FOREIGN KEY (`entrenador_id`) REFERENCES `entrenadores` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `entrenador_afiliado_ibfk_2` FOREIGN KEY (`afiliado_id`) REFERENCES `afiliados` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `entrenamientos`
--
ALTER TABLE `entrenamientos`
  ADD CONSTRAINT `entrenamientos_ibfk_1` FOREIGN KEY (`afiliado_id`) REFERENCES `afiliados` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `entrenamientos_ibfk_2` FOREIGN KEY (`asistencia_id`) REFERENCES `asistencias` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `entrenamientos_ibfk_3` FOREIGN KEY (`rutina_id`) REFERENCES `rutinas` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `inscripciones_eventos`
--
ALTER TABLE `inscripciones_eventos`
  ADD CONSTRAINT `inscripciones_eventos_ibfk_1` FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inscripciones_eventos_ibfk_2` FOREIGN KEY (`afiliado_id`) REFERENCES `afiliados` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD CONSTRAINT `mantenimientos_ibfk_1` FOREIGN KEY (`maquina_id`) REFERENCES `maquinas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `membresias`
--
ALTER TABLE `membresias`
  ADD CONSTRAINT `membresias_ibfk_1` FOREIGN KEY (`afiliado_id`) REFERENCES `afiliados` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `membresias_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `planes` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `nutricion_planes`
--
ALTER TABLE `nutricion_planes`
  ADD CONSTRAINT `nutricion_planes_ibfk_1` FOREIGN KEY (`afiliado_id`) REFERENCES `afiliados` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nutricion_planes_ibfk_2` FOREIGN KEY (`profesional_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `pagos_ibfk_1` FOREIGN KEY (`membresia_id`) REFERENCES `membresias` (`id`),
  ADD CONSTRAINT `pagos_ibfk_2` FOREIGN KEY (`afiliado_id`) REFERENCES `afiliados` (`id`),
  ADD CONSTRAINT `pagos_ibfk_3` FOREIGN KEY (`registrado_por_usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Constraints for table `plan_servicios`
--
ALTER TABLE `plan_servicios`
  ADD CONSTRAINT `plan_servicios_ibfk_1` FOREIGN KEY (`plan_id`) REFERENCES `planes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `plan_servicios_ibfk_2` FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `resultados_eventos`
--
ALTER TABLE `resultados_eventos`
  ADD CONSTRAINT `resultados_eventos_ibfk_1` FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `resultados_eventos_ibfk_2` FOREIGN KEY (`afiliado_id`) REFERENCES `afiliados` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reto_participantes`
--
ALTER TABLE `reto_participantes`
  ADD CONSTRAINT `reto_participantes_ibfk_1` FOREIGN KEY (`reto_id`) REFERENCES `retos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reto_participantes_ibfk_2` FOREIGN KEY (`afiliado_id`) REFERENCES `afiliados` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rutinas`
--
ALTER TABLE `rutinas`
  ADD CONSTRAINT `rutinas_ibfk_1` FOREIGN KEY (`afiliado_id`) REFERENCES `afiliados` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rutinas_ibfk_2` FOREIGN KEY (`entrenador_id`) REFERENCES `entrenadores` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `rutina_detalles`
--
ALTER TABLE `rutina_detalles`
  ADD CONSTRAINT `rutina_detalles_ibfk_1` FOREIGN KEY (`rutina_id`) REFERENCES `rutinas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rutina_detalles_ibfk_2` FOREIGN KEY (`ejercicio_id`) REFERENCES `ejercicios` (`id`);

--
-- Constraints for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
