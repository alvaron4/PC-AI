-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 05:40 AM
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
-- Database: `ai_slop_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `carrito`
--

CREATE TABLE `carrito` (
  `id` int(10) UNSIGNED NOT NULL,
  `session_id` varchar(128) NOT NULL,
  `producto_id` int(10) UNSIGNED NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `productos`
--

CREATE TABLE `productos` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `precio` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `categoria`, `precio`) VALUES
(1, 'AMD Ryzen 5 5600', '6 n?cleos, 12 hilos y gran rendimiento para jugar y trabajar.', 'Componentes', 1899.00),
(2, 'NVIDIA GeForce RTX 4060', 'Gr?ficos fluidos y tecnolog?as de ?ltima generaci?n para tu PC.', 'Componentes', 6299.00),
(3, 'Corsair Vengeance 16 GB', 'Memoria DDR4 de 3200 MHz para mejorar la respuesta del sistema.', 'Componentes', 749.00),
(4, 'Redragon Kumara K552', 'Teclado mec?nico compacto con iluminaci?n para tu escritorio.', 'Perif?ricos', 899.00),
(5, 'Logitech G203', 'Mouse ligero con sensor preciso y seis botones programables.', 'Perif?ricos', 599.00),
(6, 'HyperX Cloud Stinger', 'Aud?fonos c?modos con micr?fono abatible para tus partidas.', 'Perif?ricos', 1099.00),
(7, 'Mousepad Gamer XL', 'Superficie amplia con base antideslizante para teclado y mouse.', 'Accesorios', 349.00),
(8, 'Hub USB 3.0 de 4 puertos', 'Conecta tus dispositivos con un hub compacto y pr?ctico.', 'Accesorios', 279.00),
(9, 'Soporte para aud?fonos', 'Mant?n tus aud?fonos organizados y al alcance en tu escritorio.', 'Accesorios', 199.00),
(10, 'PC Gamer de entrada', 'Ryzen 5 5600G, 16 GB de RAM y SSD de 500 GB.', 'PCs armadas', 8999.00),
(11, 'PC Gamer avanzada', 'Ryzen 5 5600, RTX 4060, 16 GB de RAM y SSD de 1 TB.', 'PCs armadas', 18999.00),
(12, 'PC compacta para oficina', 'Equipo equilibrado con Ryzen 5, 16 GB de RAM y SSD de 500 GB.', 'PCs armadas', 7499.00),
(13, 'ASUS TUF RX 6600', 'Tarjeta gr?fica de 8 GB para gaming en 1080p.', 'Componentes', 4799.00),
(14, 'MSI B550M PRO VDH', 'Tarjeta madre compatible con procesadores AMD Ryzen.', 'Componentes', 2299.00),
(15, 'Samsung 980 SSD 1 TB', 'Unidad s?lida NVMe para cargar juegos y programas r?pido.', 'Componentes', 1699.00),
(16, 'Logitech G435', 'Aud?fonos gaming inal?mbricos con micr?fono integrado.', 'Perif?ricos', 1499.00),
(17, 'Razer BlackWidow V4', 'Teclado mec?nico con iluminaci?n RGB personalizable.', 'Perif?ricos', 2799.00),
(18, 'Razer DeathAdder Essential', 'Mouse gaming ergon?mico con sensor ?ptico preciso.', 'Perif?ricos', 699.00),
(19, 'Cable HDMI 4K', 'Cable de 2 metros compatible con video y audio de alta calidad.', 'Accesorios', 149.00),
(20, 'Webcam Logitech C920', 'C?mara Full HD para clases, reuniones y transmisiones.', 'Accesorios', 1399.00),
(21, 'Base refrigerante para laptop', 'Base con ventiladores para mantener una temperatura estable.', 'Accesorios', 399.00),
(22, 'PC Gamer 1080p', 'Ryzen 5, RX 6600, 16 GB de RAM y SSD de 1 TB.', 'PCs armadas', 14999.00),
(23, 'PC Gamer profesional', 'Intel Core i5, RTX 4060 Ti, 32 GB de RAM y SSD de 1 TB.', 'PCs armadas', 24999.00),
(24, 'PC compacta para estudio', 'Procesador r?pido, 16 GB de RAM y SSD para tareas escolares.', 'PCs armadas', 9499.00);

-- --------------------------------------------------------

--
-- Table structure for table `ventas`
--

CREATE TABLE `ventas` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre_cliente` varchar(150) NOT NULL,
  `producto_id` int(10) UNSIGNED NOT NULL,
  `nombre_producto` varchar(150) NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


--
-- Indexes for dumped tables
--

--
-- Indexes for table `carrito`
--
ALTER TABLE `carrito`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carrito_session_producto` (`session_id`,`producto_id`),
  ADD KEY `fk_carrito_producto` (`producto_id`);

--
-- Indexes for table `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ventas_producto` (`producto_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carrito`
--
ALTER TABLE `carrito`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carrito`
--
ALTER TABLE `carrito`
  ADD CONSTRAINT `fk_carrito_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `fk_ventas_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
