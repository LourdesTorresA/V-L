-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-10-2025 a las 16:06:59
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `vel`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE `carrito` (
  `id_carrito` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`id_categoria`, `nombre`) VALUES
(1, 'Labiales'),
(2, 'Sombras'),
(3, 'Bases'),
(4, 'Correctores'),
(5, 'Tintas de labios'),
(6, 'Rubores');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medio`
--

CREATE TABLE `medio` (
  `id_medio` int(11) NOT NULL,
  `id_pago` int(11) DEFAULT NULL,
  `tipo_medio` varchar(50) NOT NULL,
  `tipo_tarjeta` varchar(50) DEFAULT NULL,
  `nro_tarjeta` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `medio`
--

INSERT INTO `medio` (`id_medio`, `id_pago`, `tipo_medio`, `tipo_tarjeta`, `nro_tarjeta`) VALUES
(1, 23, 'Tarjeta de crédito', NULL, NULL),
(2, 24, 'Tarjeta de crédito', NULL, NULL),
(3, 25, 'Tarjeta de crédito', NULL, '12345678'),
(4, 26, 'PayPal', NULL, NULL),
(5, 27, 'PayPal', NULL, NULL),
(6, 28, 'PayPal', NULL, NULL),
(7, 29, 'PayPal', NULL, NULL),
(8, 30, 'PayPal', NULL, NULL),
(9, 31, 'PayPal', NULL, NULL),
(10, 35, 'Tarjeta de crédito', 'Visa', '1234567890'),
(11, 36, 'PayPal', NULL, NULL),
(12, 37, 'PayPal', NULL, NULL),
(13, 38, 'Tarjeta de crédito', 'Visa', '93803749380329302'),
(14, 39, 'PayPal', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pago`
--

CREATE TABLE `pago` (
  `id_pago` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `estado` varchar(50) NOT NULL,
  `monto_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pago`
--

INSERT INTO `pago` (`id_pago`, `fecha`, `estado`, `monto_total`) VALUES
(1, '2025-09-30', 'Pendiente', 3000.00),
(2, '2025-09-30', 'Pendiente', 7700.00),
(3, '2025-09-30', 'Pendiente', 4500.00),
(4, '2025-09-30', 'Pendiente', 4500.00),
(5, '2025-09-30', 'Pendiente', 9200.00),
(6, '2025-09-30', 'Pendiente', 21600.00),
(7, '2025-09-30', 'Pendiente', 6000.00),
(8, '2025-10-01', 'Pendiente', 1500.00),
(9, '2025-10-01', 'Pendiente', 10700.00),
(10, '2025-10-01', 'Pendiente', 3000.00),
(11, '2025-10-01', 'Pendiente', 6000.00),
(12, '2025-10-01', 'Pendiente', 6000.00),
(14, '2025-10-01', 'Pendiente', 4500.00),
(16, '2025-10-01', 'Pendiente', 1500.00),
(17, '2025-10-01', 'Pendiente', 3200.00),
(18, '2025-10-01', 'Pendiente', 4500.00),
(19, '2025-10-05', 'Pendiente', 4500.00),
(23, '2025-10-06', 'Pendiente', 9000.00),
(24, '2025-10-06', 'Pendiente', 3200.00),
(25, '2025-10-06', 'Pendiente', 4500.00),
(26, '2025-10-06', 'Pendiente', 4500.00),
(27, '2025-10-12', 'Pendiente', 9000.00),
(28, '2025-10-12', 'Pendiente', 4500.00),
(29, '2025-10-12', 'Pendiente', 4500.00),
(30, '2025-10-12', 'Pendiente', 4500.00),
(31, '2025-10-13', 'Pendiente', 4500.00),
(35, '2025-10-14', 'Pendiente', 9111.00),
(36, '2025-10-14', 'Pendiente', 3750.00),
(37, '2025-10-19', 'Pendiente', 9111.00),
(38, '2025-10-19', 'Pendiente', 3750.00),
(39, '2025-10-22', 'Pendiente', 3400.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido`
--

CREATE TABLE `pedido` (
  `id_pedido` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `fecha_pedido` date NOT NULL,
  `estado` varchar(50) NOT NULL,
  `id_pago` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedido`
--

INSERT INTO `pedido` (`id_pedido`, `id_usuario`, `fecha_pedido`, `estado`, `id_pago`) VALUES
(1, NULL, '2025-09-30', 'En proceso', 1),
(2, 1, '2025-09-30', 'En proceso', 2),
(3, 1, '2025-09-30', 'En proceso', 3),
(4, 1, '2025-09-30', 'En proceso', 4),
(5, 2, '2025-09-30', 'En proceso', 5),
(6, 4, '2025-09-30', 'En proceso', 6),
(7, 4, '2025-09-30', 'En proceso', 7),
(8, 1, '2025-10-01', 'En proceso', 8),
(9, 5, '2025-10-01', 'En proceso', 9),
(10, NULL, '2025-10-01', 'En proceso', 10),
(11, NULL, '2025-10-01', 'En proceso', 11),
(12, NULL, '2025-10-01', 'En proceso', 12),
(14, NULL, '2025-10-01', 'En proceso', 14),
(16, 1, '2025-10-01', 'En proceso', 16),
(17, 1, '2025-10-01', 'En proceso', 17),
(18, 1, '2025-10-01', 'En proceso', 18),
(19, 1, '2025-10-05', 'En proceso', 19),
(20, 6, '2025-10-06', 'En proceso', 23),
(21, 6, '2025-10-06', 'En proceso', 24),
(22, 6, '2025-10-06', 'En proceso', 25),
(23, 1, '2025-10-06', 'En proceso', 26),
(24, 1, '2025-10-12', 'En proceso', 27),
(25, 1, '2025-10-12', 'En proceso', 28),
(26, 1, '2025-10-12', 'En proceso', 29),
(27, 1, '2025-10-12', 'En proceso', 30),
(28, NULL, '2025-10-13', 'Cancelado', 31),
(29, 9, '2025-10-14', 'Empaquetado', 35),
(30, 9, '2025-10-14', 'Empaquetado', 36),
(31, 12, '2025-10-19', 'En proceso', 37),
(32, 12, '2025-10-19', 'Entregado', 38),
(33, 1, '2025-10-22', 'En proceso', 39);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido_detalle`
--

CREATE TABLE `pedido_detalle` (
  `id_pedido` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedido_detalle`
--

INSERT INTO `pedido_detalle` (`id_pedido`, `id_producto`, `cantidad`, `precio`) VALUES
(1, 10, 2, 1500.00),
(2, 12, 1, 4500.00),
(3, 12, 1, 4500.00),
(4, 12, 1, 4500.00),
(5, 10, 1, 1500.00),
(5, 12, 1, 4500.00),
(6, 10, 2, 1500.00),
(6, 12, 2, 4500.00),
(7, 10, 1, 1500.00),
(7, 12, 1, 4500.00),
(8, 10, 1, 1500.00),
(9, 10, 2, 1500.00),
(9, 12, 1, 4500.00),
(10, 10, 2, 1500.00),
(11, 10, 4, 1500.00),
(12, 10, 1, 1500.00),
(12, 12, 1, 4500.00),
(14, 12, 1, 4500.00),
(16, 10, 1, 1500.00),
(18, 12, 1, 4500.00),
(19, 12, 1, 4500.00),
(20, 12, 2, 4500.00),
(22, 12, 1, 4500.00),
(23, 12, 1, 4500.00),
(24, 12, 2, 4500.00),
(25, 12, 1, 4500.00),
(26, 12, 1, 4500.00),
(27, 12, 1, 4500.00),
(28, 12, 1, 4500.00),
(29, 17, 1, 9111.00),
(30, 18, 1, 3750.00),
(31, 17, 1, 9111.00),
(32, 18, 1, 3750.00),
(33, 19, 1, 3400.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `id_producto` int(11) NOT NULL,
  `id_categoria` int(11) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `imagen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`id_producto`, `id_categoria`, `nombre`, `precio`, `stock`, `descripcion`, `imagen`) VALUES
(10, 1, 'Labial Mate', 1500.00, 10, 'Labial de larga duración acabado mate', 'labial.jpg'),
(12, 2, 'Paleta de Sombras', 4500.00, 278, 'Paleta de 12 colores intensos', 'sombra.png'),
(17, 4, 'Corrector Liquido', 9111.00, 38, 'Corrector liquido Resist de larga duracion.  - Todo tipo de piel - Larga duracion - Intransferible', 'corrector.png'),
(18, 5, 'Tinta de Labios', 3750.00, 28, 'Tinta de labios\r\nLarga duración\r\nIntransferible', 'tinta.png'),
(19, 6, 'Rubor', 3400.00, 19, 'Rubor\r\nColor Melocotón\r\nLarga duración', 'rubor.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `contrasenia` varchar(255) NOT NULL,
  `rol` enum('usuario','admin') NOT NULL DEFAULT 'usuario'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `apellido`, `email`, `contrasenia`, `rol`) VALUES
(1, 'Lourdes', '', 'luly.torres43@gmail.com', '$2y$10$LBA1CzBvfJvrAZok4vo0v.tjsjtdaq8keeAHYHnP0F70ACMQRVpeO', 'admin'),
(2, 'Maria Torres', '', 'mariat@gmail.com', '$2y$10$bBGHO.mGzQeEwIrdUTpCVuNQtT4QwtUYmnlE/qa2ImmK/1dIdUbbS', 'usuario'),
(4, 'lulu99', '', 'lulis@gmail.com', '$2y$10$Gzvk62n6iJYFuzGdXAUgked0ZvgDbNSdRiowHmnz/zlWma9CsMk3m', 'usuario'),
(5, 'llili89', '', 'liliyu@gmail.com', '$2y$10$Kq4NS99HSFeYwDLNOy2/u.nUfWYS8mP7U4v86/Cpvz4kgslBsV3jC', 'usuario'),
(6, 'lola', '', 'loli78@gmail.com', '$2y$10$EwDvzoLZ.zBuf46BOuKkCuy9ejJUAEGmwpkNVD4wYhWdf/xSuqK4y', 'usuario'),
(9, 'Milagros perez', '', 'milip@gmail.com', '$2y$10$IEpJBCBfImgUFAAj9hGZQ.icBwkmw1VCbuWeo0Fuy5asPKPMg6LNe', 'usuario'),
(10, 'Valentina Muños', '', 'valenlmunosb@gmail.com', '$2y$10$cVHtvkcOiB6jL8nRD5OoUOk3ac5egN2zYzdwv5zMju2VKC0741C86', 'admin'),
(11, 'Ramiro Reta', '', 'ramimreta@gmail.com', '$2y$10$sEtuVI5IWFZeuiThMXoQNevsqvmveCKz9hMTdOJ9aWKrpjSDQ1TGG', 'admin'),
(12, 'Natalia', '', 'nats@gmail.com', '$2y$10$vchSfE.gNBEnVeB5d2YCRea54uNsKygpaUMrbKj/GvSGjlgUwmbGK', 'usuario'),
(13, 'danim', '', 'danims@gmail.com', '$2y$10$YcwZQF1iWrxNoUshF4UTIuhMCsNXEThJngeNqfAOI34fVPI1JJHa6', 'usuario');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD PRIMARY KEY (`id_carrito`),
  ADD KEY `id_producto` (`id_producto`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `medio`
--
ALTER TABLE `medio`
  ADD PRIMARY KEY (`id_medio`),
  ADD KEY `id_pago` (`id_pago`);

--
-- Indices de la tabla `pago`
--
ALTER TABLE `pago`
  ADD PRIMARY KEY (`id_pago`);

--
-- Indices de la tabla `pedido`
--
ALTER TABLE `pedido`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_pago` (`id_pago`);

--
-- Indices de la tabla `pedido_detalle`
--
ALTER TABLE `pedido_detalle`
  ADD PRIMARY KEY (`id_pedido`,`id_producto`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `id_categoria` (`id_categoria`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carrito`
--
ALTER TABLE `carrito`
  MODIFY `id_carrito` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `categoria`
--
ALTER TABLE `categoria`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `medio`
--
ALTER TABLE `medio`
  MODIFY `id_medio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `pago`
--
ALTER TABLE `pago`
  MODIFY `id_pago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT de la tabla `pedido`
--
ALTER TABLE `pedido`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD CONSTRAINT `carrito_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`),
  ADD CONSTRAINT `carrito_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `medio`
--
ALTER TABLE `medio`
  ADD CONSTRAINT `medio_ibfk_1` FOREIGN KEY (`id_pago`) REFERENCES `pago` (`id_pago`);

--
-- Filtros para la tabla `pedido`
--
ALTER TABLE `pedido`
  ADD CONSTRAINT `pedido_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`),
  ADD CONSTRAINT `pedido_ibfk_2` FOREIGN KEY (`id_pago`) REFERENCES `pago` (`id_pago`);

--
-- Filtros para la tabla `pedido_detalle`
--
ALTER TABLE `pedido_detalle`
  ADD CONSTRAINT `pedido_detalle_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedido` (`id_pedido`),
  ADD CONSTRAINT `pedido_detalle_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`);

--
-- Filtros para la tabla `producto`
--
ALTER TABLE `producto`
  ADD CONSTRAINT `producto_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
