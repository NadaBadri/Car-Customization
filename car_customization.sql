-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 19, 2025 at 03:26 PM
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
-- Database: `car_customization`
--
CREATE DATABASE IF NOT EXISTS `car_customization` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `car_customization`;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`) VALUES
(1, 'Mercedes'),
(2, 'BMW'),
(3, 'Aston Martin'),
(4, 'Jaguar'),
(5, 'Bugatti'),
(6, 'Koenigsegg'),
(7, 'Bentley'),
(8, 'Maserati'),
(9, 'Rolls Royce'),
(10, 'Cadillac');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL,
  `status` enum('new','read','replied') DEFAULT 'new'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `created_at`, `status`) VALUES
(1, 'chocolate', 'houdabadri2004@gmail.com', 'mlkjhgfds', '2024-12-28 20:55:44', 'new'),
(2, 'houda', 'hitles@gmail.com', 'saludar', '2025-01-19 15:11:27', 'new');

-- --------------------------------------------------------

--
-- Table structure for table `models`
--

CREATE TABLE `models` (
  `id` int(11) NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `price` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `models`
--

INSERT INTO `models` (`id`, `brand_id`, `name`, `price`) VALUES
(1, 1, 'Maybach S-Class', 180000),
(2, 1, 'Benz S-Class', 110000),
(3, 1, 'AMG S63 E Performance', 170000),
(4, 1, 'Maybach GLS 600', 160000),
(5, 1, 'Benz G-Class', 140000),
(6, 1, 'Benz E-Class Coupé', 75000),
(7, 1, 'AMG GT 63 S 4-Door Coupé', 160000),
(8, 1, 'Benz CLS', 75000),
(9, 1, 'AMG SL', 140000),
(10, 1, 'Benz V-Class Van', 55000),
(11, 2, 'M5 CS', 140000),
(12, 2, 'M8 Competition Coupe', 130000),
(13, 2, '7 Series 760i xDrive', 160000),
(14, 2, 'X7 M60i', 120000),
(15, 2, '8 Series Gran Coupe M850i xDrive', 90000),
(16, 2, 'Alpina B7', 145000),
(17, 2, 'X5 M Competition', 120000),
(18, 2, 'M550i xDrive Sedan', 75000),
(19, 2, 'Z4 M40i Roadster', 65000),
(20, 2, '4 Series Coupe M440i xDrive', 55000),
(21, 3, 'DB11', 205000),
(22, 3, 'Vantage', 140000),
(23, 3, 'DBS Superleggera', 316000),
(24, 3, 'Rapide AMR', 240000),
(25, 3, 'V12 Vantage S', 130000),
(26, 3, 'Vanquish S', 300000),
(27, 3, 'DB9', 60000),
(28, 3, 'DB5', 190000),
(29, 3, 'One-77', 250000),
(30, 3, 'Lagonda Taraf', 600000),
(31, 4, 'F-Pace', 65000),
(32, 4, 'I-Pace', 70000),
(33, 4, 'XF', 55000),
(34, 4, 'XE', 55000),
(35, 4, 'F-Type', 75000),
(36, 4, 'XJ', 115000),
(37, 4, 'E-Pace', 45000),
(38, 4, 'S-Type', 85000),
(39, 4, 'XK', 90000),
(40, 4, 'XKR', 65000),
(41, 5, 'Chiron Super Sport 300+', 3900000),
(42, 5, 'Veyron 16.4 Super Sport', 3000000),
(43, 5, 'Divo', 5800000),
(44, 5, 'Centodieci', 9000000),
(45, 5, 'Chiron Pur Sport', 900),
(46, 5, 'Veyron 16.4 Grand Sport Vitesse', 2500000),
(47, 5, 'La Voiture Noire', 18000000),
(48, 5, 'Chiron Sport', 1500000),
(49, 5, 'EB110 Super Sport', 550),
(50, 5, 'Veyron 16.4', 2000000),
(51, 6, 'Jesko Absolut', 2000000),
(52, 6, 'Regera', 3000000),
(53, 6, 'Agera RS', 2000000),
(54, 6, 'Gemera', 1700000),
(55, 6, 'One:1', 2850000),
(56, 6, 'CCX', 1800000),
(57, 6, 'Regera RS', 2500000),
(58, 6, 'Agera R', 2000000),
(59, 6, 'CCX Edition', 2000000),
(60, 6, 'Trevita', 4800000),
(61, 7, 'Continental GT', 250000),
(62, 7, 'Continental GT Speed', 290000),
(63, 7, 'Flying Spur', 210000),
(64, 7, 'Bentayga', 220000),
(65, 7, 'Mulsanne', 335000),
(66, 7, 'Continental GT V8', 250000),
(67, 7, 'Flying Spur V8', 210000),
(68, 7, 'Brooklands', 240000),
(69, 7, 'Arnage', 200000),
(70, 7, 'Turbo R', 210000),
(71, 8, 'Quattroporte Trofeo', 125000),
(72, 8, 'Levante Trofeo', 155000),
(73, 8, 'Ghibli Trofeo', 105000),
(74, 8, 'MC20', 210000),
(75, 8, 'GranTurismo Trofeo', 150000),
(76, 8, 'GranCabrio Sport', 160000),
(77, 8, 'Quattroporte Modena', 100000),
(78, 8, 'Ghibli Modena', 80000),
(79, 8, 'GranTurismo MC Stradale', 175000),
(80, 8, 'Levante Modena S', 85000),
(81, 9, 'Boat Tail', 200000),
(82, 9, 'Phantom', 450000),
(83, 9, 'Cullinan', 350000),
(84, 9, 'Wraith', 350000),
(85, 9, 'Dawn', 350000),
(86, 9, 'Ghost', 350000),
(87, 9, 'Silver Shadow', 35000),
(88, 9, 'Silver Spur', 3000000),
(89, 9, 'Phantom Drophead Coupe', 400000),
(90, 9, 'Silver Seraph', 500000),
(91, 10, 'Escalade', 80000),
(92, 10, 'CT6', 75000),
(93, 10, 'V-Series CT4-V', 75000),
(94, 10, 'V-Series CT5-V', 50000),
(95, 10, 'XT5', 60000),
(96, 10, 'XTS', 55000),
(97, 10, 'ATS-V', 65000),
(98, 10, 'SRX', 90000),
(99, 10, 'Lyriq', 60000),
(100, 10, 'Eldorado', 100000);

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `id` int(11) NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `price` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`id`, `type`, `name`, `price`) VALUES
(1, 'color', 'Midnight Blue', 500),
(2, 'color', 'Pearl White', 700),
(3, 'color', 'Mica Black', 600),
(4, 'color', 'Champagne Gold', 750),
(5, 'color', 'Bespoke Silver', 650),
(6, 'material', 'leather', 2500),
(7, 'material', 'Alcantra', 2500),
(8, 'material', 'Fabric', 800),
(9, 'material', 'Vinyl', 1200),
(10, 'material', 'Mesh', 1000),
(11, 'glass', 'Laminated', 300),
(12, 'glass', 'Tempered', 200),
(13, 'glass', 'Tinted', 300),
(14, 'glass', 'Electrochromatic (Smart)', 400),
(15, 'glass', 'UV-Filtering', 350);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `model_id` int(11) DEFAULT NULL,
  `color_id` int(11) DEFAULT NULL,
  `material_id` int(11) DEFAULT NULL,
  `glass_id` int(11) DEFAULT NULL,
  `total_price` int(50) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `brand_id`, `model_id`, `color_id`, `material_id`, `glass_id`, `total_price`, `order_date`, `user_id`) VALUES
(7, 7, 63, 1, 8, 14, NULL, '2024-12-29 17:40:26', 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`) VALUES
(1, 'houda', 'badri', 'houdabadri2004@gmail.com', '$2y$10$z6qG8ipMeMyEjV9Qk6GW7O8FMvEg2kJ6uBqjYEcABBxGQgQW2c9iW'),
(2, 'nada', 'badri', 'nadabadri00@gmail.com', '$2y$10$gz3/aGSip71Vs6IOyDyuteW2AkRkHKrEGU4co7AtpwWIdKkX8icVm'),
(3, 'amina', 'mabrouk', 'amina@gmail.com', '$2y$10$JeLgrs0Yag.R2C4jP.x5uuV56l04oBW7/cWp9gAIvCI4H4SduLfeO');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `models`
--
ALTER TABLE `models`
  ADD PRIMARY KEY (`id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `brand_id` (`brand_id`),
  ADD KEY `model_id` (`model_id`),
  ADD KEY `color_id` (`color_id`),
  ADD KEY `material_id` (`material_id`),
  ADD KEY `glass_id` (`glass_id`),
  ADD KEY `fk_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `models`
--
ALTER TABLE `models`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `models`
--
ALTER TABLE `models`
  ADD CONSTRAINT `models_ibfk_1` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`model_id`) REFERENCES `models` (`id`),
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`color_id`) REFERENCES `options` (`id`),
  ADD CONSTRAINT `orders_ibfk_4` FOREIGN KEY (`material_id`) REFERENCES `options` (`id`),
  ADD CONSTRAINT `orders_ibfk_5` FOREIGN KEY (`glass_id`) REFERENCES `options` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
