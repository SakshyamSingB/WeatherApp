-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2024 at 12:24 AM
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
-- Database: `prototype2`
--

-- --------------------------------------------------------

--
-- Table structure for table `weather`
--

CREATE TABLE `weather` (
  `descrip` varchar(20) NOT NULL,
  `city` varchar(20) NOT NULL,
  `temperature` float NOT NULL,
  `humidity` float NOT NULL,
  `pressure` float NOT NULL,
  `wind` float NOT NULL,
  `winddirection` float NOT NULL,
  `weathericon` varchar(50) NOT NULL,
  `timezone` varchar(40) NOT NULL,
  `t` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `weather`
--

INSERT INTO `weather` (`descrip`, `city`, `temperature`, `humidity`, `pressure`, `wind`, `winddirection`, `weathericon`, `timezone`, `t`) VALUES
('scattered clouds', 'tansen', 291.07, 22, 1007, 2.64, 358, '03n', '20700', 476206.37722222),
('few clouds', 'kathmandu', 291.27, 45, 1013, 1.54, 80, '02n', '20700', 476206.39361111),
('smoke', 'mumbai', 304.14, 48, 1007, 1.54, 340, '50n', '19800', 476206.39555556),
('haze', 'delhi', 300.2, 44, 1006, 1.03, 60, '50n', '19800', 476206.39694444),
('few clouds', 'sydney', 288.25, 89, 1024, 4.12, 310, '02d', '36000', 476206.39805556),
('clear sky', 'new york', 295.15, 62, 1018, 4.63, 190, '01d', '-14400', 476206.39944444);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
