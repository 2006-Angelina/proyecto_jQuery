-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-10-2025 a las 06:56:27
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
-- Base de datos: `galeria_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuadros`
--

CREATE TABLE `cuadros` (
  `id_cuadro` int(12) UNSIGNED NOT NULL,
  `id_pintor` int(12) UNSIGNED NOT NULL,
  `id_estado` int(12) UNSIGNED NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `anio` year(4) DEFAULT NULL,
  `tecnica` varchar(100) DEFAULT NULL,
  `dimensiones` varchar(100) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cuadros`
--

INSERT INTO `cuadros` (`id_cuadro`, `id_pintor`, `id_estado`, `titulo`, `anio`, `tecnica`, `dimensiones`, `descripcion`, `precio`, `fecha_creacion`) VALUES
(1, 3, 1, 'Capibaras', '2007', 'Oleo', '10x15cm', 'Animalitos', 100.00, '2025-10-08 15:22:58'),
(2, 3, 2, 'Arroz', '2009', 'Oleo', '35x35cm', 'Cebolla y aceite', 48888.00, '2025-10-08 15:22:58'),
(3, 3, 1, 'Avena', '2008', 'Arroz y leche.', '23x40', 'lo q es saludable, es saludable', 99999999.99, '2025-10-08 16:51:41'),
(9, 3, 1, 'hhSJ', '0000', 'Arroz y leche ', '23x40', 'dwdfwsa', 12222.00, '2025-10-15 03:07:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados_cuadros`
--

CREATE TABLE `estados_cuadros` (
  `id_estado_cuadros` int(12) UNSIGNED NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estados_cuadros`
--

INSERT INTO `estados_cuadros` (`id_estado_cuadros`, `nombre`, `descripcion`) VALUES
(1, 'Disponible', 'Ningun usuario-cliente ha adquirido esta obra, aun sigue en venta'),
(2, 'No disponible', 'Ya ha sido adquirida por un usuario-cliente'),
(4, 'Mafe', 'mafecita');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(12) UNSIGNED NOT NULL,
  `nombre_rol` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`, `descripcion`) VALUES
(1, 'Administradore', 'Tiene acceso total al sistema, puede realizar todas las funcionalidades\r\n'),
(3, 'Pintor', 'Puede subir, modificar y eliminar sus propias obras.'),
(6, 'Cliente', 'Puede visualizar y adquirir obras en la galería'),
(10, 'Clienteeee', 'mm'),
(12, 'ttpps', 'dwwwwww'),
(14, 'Milo', 'oekof'),
(15, 'q', 'edjwsdj'),
(16, 'mmmm', 'eeer'),
(17, 'jdijw', 'efed');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(12) UNSIGNED NOT NULL,
  `id_rol` int(12) NOT NULL,
  `nombre_usuario` varchar(30) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `password` varchar(10) NOT NULL,
  `fecha_creacion` timestamp NULL DEFAULT NULL,
  `ultima_conexion` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_rol`, `nombre_usuario`, `email`, `telefono`, `password`, `fecha_creacion`, `ultima_conexion`) VALUES
(1, 1, 'Pruebaa', 'prueba@gmail.com', '3116716865', '123', '2025-10-07 15:38:45', '2025-10-15 04:52:30'),
(2, 1, 'Mafe', 'mafe_gar@gmail.com', '3225422416', '123', '2025-10-07 21:36:42', '2025-10-08 17:48:07'),
(3, 3, 'Mafecita', 'mafecita@gmail.com', '3514454898', '123', '2025-10-07 23:39:19', '2025-10-08 17:11:59'),
(35, 11, 'pruebaaa', 'aws@gmail.com', '3149737371', '1', '2025-10-08 20:11:04', NULL),
(77, 16, 'suerte', 'suerte@gmail.com', '1220909309', '123', '2025-10-15 04:17:43', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cuadros`
--
ALTER TABLE `cuadros`
  ADD PRIMARY KEY (`id_cuadro`),
  ADD KEY `fk_cuadro_pintor` (`id_pintor`),
  ADD KEY `fk_cuadro_estado` (`id_estado`);

--
-- Indices de la tabla `estados_cuadros`
--
ALTER TABLE `estados_cuadros`
  ADD PRIMARY KEY (`id_estado_cuadros`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`email`),
  ADD UNIQUE KEY `telefono` (`telefono`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cuadros`
--
ALTER TABLE `cuadros`
  MODIFY `id_cuadro` int(12) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `estados_cuadros`
--
ALTER TABLE `estados_cuadros`
  MODIFY `id_estado_cuadros` int(12) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(12) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(12) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cuadros`
--
ALTER TABLE `cuadros`
  ADD CONSTRAINT `fk_cuadro_estado` FOREIGN KEY (`id_estado`) REFERENCES `estados_cuadros` (`id_estado_cuadros`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cuadro_pintor` FOREIGN KEY (`id_pintor`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
