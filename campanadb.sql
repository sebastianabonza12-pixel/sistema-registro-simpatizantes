-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-02-2026 a las 23:10:47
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
-- Base de datos: `campanadb`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `simpatizantes`
--

CREATE TABLE `simpatizantes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(120) NOT NULL,
  `colonia` varchar(100) DEFAULT NULL,
  `clave_elector` varchar(20) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `estado` varchar(100) DEFAULT NULL,
  `municipio` varchar(100) DEFAULT NULL,
  `seccion` varchar(10) DEFAULT NULL,
  `localidad` varchar(100) DEFAULT NULL,
  `comunidad` varchar(100) DEFAULT NULL,
  `distrito` varchar(20) DEFAULT NULL,
  `fecha_registro` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `simpatizantes`
--

INSERT INTO `simpatizantes` (`id`, `nombre`, `apellidos`, `colonia`, `clave_elector`, `telefono`, `estado`, `municipio`, `seccion`, `localidad`, `comunidad`, `distrito`, `fecha_registro`) VALUES
(1, 'Juan', 'Perez', 'San Agustin', 'AMDHAH182N3I', '1234567890', 'Guerrero', 'Acapulco de Juarez', '101', 'El Quemado', 'Casas Palenque', '7', '2026-02-07'),
(2, 'Ana Lilia', 'Vizairo Mariche', 'La laja', 'smahri2910', '744501580', 'Guerrero', 'Acapulco', '1', 'De Juárez', 'San Agustín', 'IV', '2026-02-08'),
(3, 'Jorge ', 'Abonza de Jesús ', 'San Agustín ', '371014', '7441031017', 'Guerrero ', 'Acapulco de Juárez', '321', 'El Quemado', 'Casas San Luis ', '7', '2026-02-08'),
(4, 'Miguel Rojas', 'Garcia', 'Roma', 'AMSNJ21Y78j', '74461772394', 'Japon', 'Manacos', '12', 'Queretaro', 'Nana', '43', '2026-02-11');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `simpatizantes`
--
ALTER TABLE `simpatizantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_clave_elector` (`clave_elector`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `simpatizantes`
--
ALTER TABLE `simpatizantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
