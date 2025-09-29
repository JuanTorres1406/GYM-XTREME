-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-09-2025 a las 07:27:39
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
-- Base de datos: `gym`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `apellido` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `tipo_documento` enum('CC','TI','PET','PPT','Pasaporte') DEFAULT NULL,
  `numero_documento` bigint(20) DEFAULT NULL,
  `estado` enum('Activo','Inactivo') DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `apellido`, `email`, `tipo_documento`, `numero_documento`, `estado`) VALUES
(1, 'tutun', 'saul', 'tutun@gmail.com', 'TI', 123312412, 'Activo'),
(2, 'maicol', 'Quimbayo', 'maicol@gmail.com', 'CC', 102448951, 'Activo'),
(4, 'juan', 'Cardozo', 'juantorrescardozo14@gmail.com', 'TI', 123123214, 'Activo'),
(5, 'Isabella', 'Torres', 'torresisabella255@gmail.com', 'CC', 123214124, 'Activo'),
(6, 'Ivonchis', 'Guachiman', 'lorenagacharna762@gmail.com', 'CC', 213124214124, 'Activo'),
(7, 'insano palas', 'palas', 'insano255@gmail.com', NULL, NULL, 'Activo'),
(8, 'asdaasd', 'sadasdas', 'insano55@gmail.com', NULL, NULL, 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id_compras` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario`
--

CREATE TABLE `inventario` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id_pago` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_subscripcion` int(11) NOT NULL,
  `metodo_pago` varchar(30) NOT NULL,
  `fecha_pago` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`id_pago`, `id_cliente`, `id_subscripcion`, `metodo_pago`, `fecha_pago`) VALUES
(1, 1, 3, 'efectivo', '2025-09-20'),
(2, 2, 4, 'efectivo', '2025-09-22'),
(5, 4, 7, 'efectivo', '2025-09-27'),
(6, 4, 8, 'efectivo', '2025-09-27'),
(7, 4, 9, 'efectivo', '2025-09-27'),
(8, 4, 10, 'efectivo', '2025-09-27'),
(9, 4, 11, 'efectivo', '2025-09-27'),
(10, 4, 12, 'efectivo', '2025-09-27'),
(11, 4, 13, 'efectivo', '2025-09-27'),
(12, 4, 14, 'efectivo', '2025-09-27'),
(13, 4, 15, 'efectivo', '2025-09-27'),
(14, 5, 16, 'efectivo', '2025-09-27'),
(15, 5, 17, 'efectivo', '2025-09-27'),
(16, 5, 18, 'efectivo', '2025-09-27'),
(17, 5, 19, 'efectivo', '2025-09-27'),
(18, 5, 20, 'efectivo', '2025-09-27'),
(19, 6, 21, 'efectivo', '2025-09-28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `suscripciones`
--

CREATE TABLE `suscripciones` (
  `id_subscripcion` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `tipo_plan` varchar(30) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `estado` varchar(20) DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `suscripciones`
--

INSERT INTO `suscripciones` (`id_subscripcion`, `id_cliente`, `tipo_plan`, `fecha_inicio`, `fecha_fin`, `estado`) VALUES
(1, 1, 'comun', '2025-09-21', '2025-09-22', 'Inactivo'),
(2, 1, 'comun', '2025-09-21', '2025-09-22', 'Inactivo'),
(3, 1, 'comun', '2025-09-21', '2025-09-22', 'Activo'),
(4, 2, 'comun', '2025-09-22', '2025-09-23', 'Activo'),
(7, 4, 'comun', '2025-09-27', '2025-09-28', 'Activo'),
(8, 4, 'comun', '2025-09-27', '2025-09-28', 'Activo'),
(9, 4, 'comun', '2025-09-27', '2025-09-28', 'Activo'),
(10, 4, 'comun', '2025-09-27', '2025-09-28', 'Activo'),
(11, 4, 'comun', '2025-09-27', '2025-09-28', 'Activo'),
(12, 4, 'comun', '2025-09-27', '2025-09-28', 'Activo'),
(13, 4, 'comun', '2025-09-27', '2025-09-28', 'Activo'),
(14, 4, 'comun', '2025-09-27', '2025-09-28', 'Activo'),
(15, 4, 'comun', '2025-09-28', '2025-09-29', 'Activo'),
(16, 5, 'comun', '2025-09-28', '2025-09-29', 'Activo'),
(17, 5, 'comun', '2025-09-28', '2025-09-29', 'Activo'),
(18, 5, 'comun', '2025-09-28', '2025-09-29', 'Activo'),
(19, 5, 'comun', '2025-09-28', '2025-09-29', 'Activo'),
(20, 5, 'basico', '2025-09-28', '2025-10-28', 'Activo'),
(21, 6, 'premium', '2025-09-29', '2026-03-29', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_Usuarios` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `telefono` bigint(20) NOT NULL,
  `Email` varchar(30) NOT NULL,
  `rol` enum('admin','cliente') NOT NULL DEFAULT 'cliente',
  `Contraseña` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_Usuarios`, `nombre`, `telefono`, `Email`, `rol`, `Contraseña`, `foto`) VALUES
(17, NULL, 3258558525, 'administrador999@gymxtreme.com', 'cliente', '$2y$10$2aGczd2TqS1AZi3ZnYq9nOMhnEqMYijyhPKP2Oh5oMwgXiJOidS9m', 'default.png'),
(18, NULL, 31145677, 'prueba@gmail.com', 'cliente', '$2y$10$x6EFzPGlDq1alJ2quXwAre30NJF420x1e3rUPv4SStAvJDTaU/AEK', 'default.png'),
(19, NULL, 21346546, 'calva@gmail.com', 'cliente', '$2y$10$snUFlfXqy4Gm2bI2/Ob/qOhopmtuxhTYUtB7ttBy1GghQ27buywTm', 'default.png'),
(20, NULL, 123214345654, 'calvo@gmail.com', 'cliente', '$2y$10$qNSjtliRnI.zc28wH4PFP.nSzkHChwxzb97LAn.MYBcBOiILf8Eti', 'default.png'),
(21, 'insano palas', 324567543, 'insano@gmail.com', 'cliente', '$2y$10$Ome7FMge3XobS.W7fcUc5eBSqLtyKf4IRvJeqEZi/UxRpREkJQUUm', 'default.png'),
(25, 'tun sahur', 321456, 'tun@gmail.com', 'cliente', '$2y$10$0HgHZbm5D14K4ztDery9puzGJ.hCK0OTv38p/.x2xHQ4A4kUxzVnG', 'default.png'),
(26, 'parrur pepe', 123675, 'insano12@gmail.com', 'cliente', '$2y$10$1N9dUh96p2Agx2B8iIbsaeywDwp8EOvKRG5ipinUDmO7ZZdk3PUYO', 'default.png'),
(27, 'tutun', 12454774, 'tutun@gmail.com', 'cliente', '$2y$10$Ciw48413D4VXfg8vd6EyZOGzPzoy1q/qI0vnLI4piZ19LjXP.H3RC', 'default.png'),
(28, 'palas', 2132141514, 'admin2@gymxtreme.com', 'admin', '$2y$10$vunW.pZ8w9jVC4/tUuow4eGlQ1qCEs5wrbchPlgU4P4w7OxZepEWu', 'default.png'),
(29, 'maicol', 3124312515, 'maicol@gmail.com', 'cliente', '$2y$10$sCWKHTsf36vqhGYQUP6cP.3KimSSBgI3MULabDAHfYCP2G2e82DJi', 'default.png'),
(31, 'juan', 3118976329, 'juantorrescardozo14@gmail.com', 'cliente', '$2y$10$xLE8ncrazW4J..4E75QZWu3gSfjnntzHVgOnzQWbsOcIJS6ZoZoDy', 'default.png'),
(32, 'Isabella', 21345413412, 'torresisabella255@gmail.com', 'cliente', '$2y$10$nJbflsfHxhd0ig5CK/07ROZeNYeOUZDxOHz/d5nCx4UoQhtxXW7Gq', 'default.png'),
(33, 'Ivonchis', 13232312412, 'lorenagacharna762@gmail.com', 'cliente', '$2y$10$utVJ6PFDUANnCBsZtANTxOOyDm71pPr30xz1tQHi5lB68qkgtUoKG', 'default.png'),
(34, 'insano palas', 214123412, 'insano255@gmail.com', 'cliente', '$2y$10$HnWs.QfCljgfJi9icVWCpubRApjkfFicju7NO9fhSnbC34v90ewKi', 'default.png'),
(35, 'asdaasd', 3213124124, 'insano55@gmail.com', 'cliente', '$2y$10$HpvZln10.tLUYo6r8MzIh.l1JShv4.RUx8E1PXE0UOeqODQ6k.16q', 'default.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `nombre_producto` varchar(30) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) DEFAULT NULL,
  `precio_total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `numero_documento` (`numero_documento`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id_compras`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `inventario`
--
ALTER TABLE `inventario`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_subscripcion` (`id_subscripcion`);

--
-- Indices de la tabla `suscripciones`
--
ALTER TABLE `suscripciones`
  ADD PRIMARY KEY (`id_subscripcion`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_Usuarios`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `id_producto` (`id_producto`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id_compras` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `inventario`
--
ALTER TABLE `inventario`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id_pago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `suscripciones`
--
ALTER TABLE `suscripciones`
  MODIFY `id_subscripcion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_Usuarios` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `inventario` (`id_producto`);

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `pagos_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `pagos_ibfk_2` FOREIGN KEY (`id_subscripcion`) REFERENCES `suscripciones` (`id_subscripcion`);

--
-- Filtros para la tabla `suscripciones`
--
ALTER TABLE `suscripciones`
  ADD CONSTRAINT `suscripciones_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `inventario` (`id_producto`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
