-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 28, 2024 at 02:58 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_personal`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `username` varchar(25) NOT NULL,
  `produk_id` int NOT NULL,
  `jumlah` int NOT NULL,
  `total` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `username`, `produk_id`, `jumlah`, `total`) VALUES
(355, 'use', 2, 1, 100000);

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `produk_id` int NOT NULL,
  `nama_barang` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `stock` int NOT NULL,
  `harga` decimal(10,0) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `kategori_id` int DEFAULT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`produk_id`, `nama_barang`, `stock`, `harga`, `tanggal_masuk`, `gambar`, `kategori_id`, `deskripsi`) VALUES
(1, 'ZIFRIEND Sea Salt Theme Keyboard Keycap Set', 43, '100000', '2024-11-26', '../uploads/1.jpg', 38, 'READY STOCK !!!!\r\n.\r\nWENAX M STARTER KIT\r\n*100% Authentic By Geek Vape\r\n.\r\nFeatures\r\nWenax M Powerbank\r\nBattery Capacity: 2500mAh\r\nSmart Prompt: LED & Vibration\r\nCharging Specification: Type-C 5V 2A\r\nOutput Specification: Type-C 5V 1A\r\nDimensions: 93.5*34*22mm\r\n.\r\nWenax M Device :\r\nPod Capacity: 2ml\r\nBattery Capacity: 400mAh\r\nPod Resistance Supported: 0.8/1.2\r\nOutput Voltage: 3.2-4.2V\r\nOutput Power: 16W Max\r\nDimensions: 16*78mm (Pod Excluded)\r\n.\r\nIncludes :\r\n1X Geekvape Wenax M Device\r\n1X Geekvape Wenax M Power Bank\r\n1X Geekvape Wenax M 0.8ohm Pod Cartridge\r\n1X Geekvape Wenax M 1.2ohm Pod Cartridge\r\n10X Geekvape Filter Drip Tip\r\n1X Type-C Charging Cable\r\n1X Manual\r\n\r\n.\r\nHarap konfirmasi terlebih dahulu untuk ketersediaan stock barang ,, jika tidak dan \r\nstock nya kosong. akan kami kirimkan barang random.\r\n.\r\nTerima kasih,\r\nVAPEHAN VAPE STORE'),
(2, 'pava', 9, '100000', '2024-11-26', '../uploads/2.jpg', 39, 'sdf'),
(3, 'trml', 78, '100000', '2024-11-26', '../uploads/3.jpg', 40, 'asd'),
(4, 'foom', 100, '100000', '2024-11-26', '../uploads/12.jpg', 44, 'jk'),
(5, 'american winter', 0, '100000', '2024-11-26', '../uploads/tree_light_dark_82372_1366x768.jpg', 41, 'cxv'),
(6, 'dead rabbit', 0, '100000', '2024-11-26', '../uploads/1123432.jpg', 48, 'cxz'),
(7, 'oxva', 0, '100000', '2024-11-27', '../uploads/artist_waves_colorful_129158_1366x768.jpg', 36, 'sad'),
(8, 'ursa', 1, '100000', '2024-11-27', '../uploads/astronaut_ring_neon_156673_1366x768.jpg', 45, 'sadas'),
(9, 'Oxva', 2, '100000', '2024-11-28', '../uploads/bicycle_trees_art_131605_1366x768.jpg', 46, 'sads'),
(10, 'pava', 5, '100000', '2024-11-28', '../uploads/chair_field_grass_flowers_minimalism_108419_1366x768.jpg', 41, 'casc'),
(11, 'trml', 3, '100000', '2024-11-28', '../uploads/clay-banks-hwLAI5lRhdM-unsplash.jpg', 47, 'cvx'),
(12, 'Mechanical Keyboard Mechanical Keyboard Mecha', 2, '100000', '2024-12-02', '../uploads/lin-mei-NYyCqdBOKwc-unsplash.jpg', 47, 'Keycap Details:\r\nType: PBT Mechanical Keyboard Keycaps\r\nNumber Of Keys: 136 Keys\r\nHeight: XDA Height\r\nProcess: PBT Sublimation\r\nProduct Weight: 0.36KG, Complete Package About 450g\r\nPacking: Box\r\nAdaptation: Most Mechanical Keyboards Such As 61/87/96/98/104/108\r\nThe Whole Set Of About 136 Keys\r\nKeycap Details:\r\nType: PBT Mechanical Keyboard Keycaps\r\nNumber Of Keys: 136 Keys\r\nHeight: XDA Height\r\nProcess: PBT Sublimation\r\nProduct Weight: 0.36KG, Complete Package About 450g\r\nPacking: Box\r\nAdaptation: Most Mechanical Keyboards Such As 61/87/96/98/104/108\r\nThe Whole Set Of About 136 Keys'),
(13, 'sad', 0, '100000', '2024-12-04', '../uploads/minimalism_cat_tree_74174_1366x768.jpg', 39, 'asd'),
(14, 'Oxva', 0, '100000', '2024-12-04', '../uploads/moon_tree_photoshop_127367_1366x768.jpg', 38, 'sad'),
(15, 'Oxva', 0, '100000', '2024-12-04', '../uploads/puddle_reflection_dark_156523_1366x768.jpg', 38, 'asd'),
(16, 'as', 0, '100000', '2024-12-04', '../uploads/river_bridge_sunset_139750_1366x768.jpg', 36, 'sad'),
(17, 'sss', 0, '100000', '2024-12-04', '../uploads/5104.jpg', 36, 'as'),
(18, 'Mechanical Keyboard ', 90, '100000', '2024-12-26', '../uploads/1123432.jpg', 48, 'kjhkjjjjjjjjj'),
(19, 'Mechanical Keyboard ', 85, '100000', '2024-12-26', '../uploads/artist_waves_colorful_129158_1366x768.jpg', 43, 'nmk');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int NOT NULL,
  `nama_kategori` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`) VALUES
(36, 'Saltnic'),
(38, 'Freebase'),
(39, 'Mod'),
(40, 'Pod'),
(41, 'RDA'),
(42, 'RTA'),
(43, 'Catridge'),
(44, 'AIO'),
(45, 'cotton'),
(46, 'lanyard'),
(47, 'coil'),
(48, 'charger'),
(49, 'battery'),
(50, 'as'),
(51, 'jkk');

-- --------------------------------------------------------

--
-- Table structure for table `klien`
--

CREATE TABLE `klien` (
  `id` int NOT NULL,
  `nama` varchar(300) NOT NULL,
  `alamat` text NOT NULL,
  `total` int NOT NULL,
  `order_id` varchar(30) NOT NULL,
  `email` text NOT NULL,
  `telp` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `klien`
--

INSERT INTO `klien` (`id`, `nama`, `alamat`, `total`, `order_id`, `email`, `telp`) VALUES
(147, 'sads', 'ss', 200000, '676b98fd285ce', 'sda@gmail.com', '0851566732'),
(148, 'asd', 'ss', 200000, '676b99b0a873d', 'sda@gmail.com', '0851566732'),
(149, 'asd', 'sd', 200000, '676b9b3838069', 'asd@gmail.com', '0851566732'),
(150, 'sds', 'ss', 200000, '676b9d01a1acc', 'sda@gmail.com', '0851566732'),
(151, 'asd', 'ss', 200000, '676b9e5f5c8a8', 'sda@gmail.com', '0851566732'),
(152, 'asd', 'ss', 600000, '676cedb1a8529', 'sda@gmail.com', '0851566732'),
(153, 'asd', 'ss', 300000, '676cedd00df8c', 'sda@gmail.com', '0851566732'),
(154, 'sds', 'ss', 400000, '676cede8e6445', 'sda@gmail.com', '0851566732'),
(155, 'asd', 'ss', 100000, '676cedfb25817', 'sda@gmail.com', '0851566732'),
(156, 'asd', 'ss', 200000, '676ceef4a959e', 'sda@gmail.com', '0851566732'),
(157, 'sds', 'cc', 100000, '676cefb654f2b', 'steady@gmail.com', '0851566732'),
(158, 'asd', 's', 200000, '676cefff3e4bb', 'sda@gmail.com', '0851566732'),
(159, 'asd', 'a', 100000, '676cf05442455', 'sda@gmail.com', '0851566732'),
(160, 'asd', 's', 100000, '676cf09769ff2', 'sda@gmail.com', '0851566732'),
(161, 'asd', 'dddsds', 100000, '676cf101c0d21', 'asd@gmail.com', '0851566732'),
(162, 'asd', 'ss', 100000, '676cf15b920ea', 'sda@gmail.com', '0851566732'),
(163, 'asd', 'sas', 100000, '676cf19c6b07c', 'user@gmail.com', '0851566732'),
(164, 'asd', 'as', 100000, '676cf1c345c14', 'sda@gmail.com', '0851566732'),
(165, 'asd', 'sa', 100000, '676cf209cfd1d', 'sda@gmail.com', '0851566732'),
(166, 'asd', 'saaa', 100000, '676cf22615b50', 'asd@gmail.com', '0851566732'),
(167, 'asd', 'sas', 100000, '1924074543', 'sda@gmail.com', '0851566732'),
(168, 'asd', 'vdv', 100000, '1841637770', 'asd@gmail.com', '0851566732'),
(169, 'sads', 'a', 200000, '1601176997', 'asd@gmail.com', '0851566732'),
(170, 'asd', 'as', 100000, '156814696', 'user@gmail.com', '0851566732'),
(171, 'asd', 'sad', 100000, '1729874802', 'user@gmail.com', '0851566732'),
(172, 'asd', 'sad', 100000, '676cf51395e54', 'user@gmail.com', '0851566732'),
(173, 'asd', 'aa', 100000, 'ORD-676cf8e5cf3415.76039158', 'asd@gmail.com', '0851566732'),
(174, 'asd', 'asa', 100000, '676cf908ccfd5', 'vvv@gmail.com', '0851566732'),
(175, 'asd', 'asdas', 100000, '676cfa53b7b28', 'sda@gmail.com', '0851566732'),
(176, 'asd', 'asda', 100000, '676cfbc03aa12', 'user@gmail.com', '0851566732'),
(177, 'asd', 'asda', 100000, '676cfbd5651ce', 'yyy@gmail.com', '0851566732'),
(178, 'asd', 'asda', 200000, '676cfc0278db3', 'vvv@gmail.com', '0851566732'),
(179, 'asd', 'asda', 200000, '676cfc2c2f3bc', 'sda@gmail.com', '0851566732'),
(180, 'vv', 'asda', 400000, '676cfc5b5791c', 'vvv@gmail.com', '0851566732'),
(181, 'asd', 'asda', 900000, '676cfc873aae2', 'asd@gmail.com', '0851566732'),
(182, 'asd', 'sad', 100000, '676cfed22edf6', 'vvv@gmail.com', '0851566732'),
(183, 'asd', 'asd', 100000, '676cff0fd0ce6', 'sda@gmail.com', '0851566732'),
(184, 'asd', 'sada', 100000, '676e0d4e4b39b', 'sda@gmail.com', '0851566732'),
(185, 'asd', 'sada', 300000, '676e104d02599', 'yyy@gmail.com', '0851566732'),
(186, 'asd', 'sada', 800000, '676e1086f2b1e', 'yyy@gmail.com', '0851566732'),
(187, 'asd', 'sac', 500000, '676f68260ba09', 'yyy@gmail.com', '0851566732'),
(188, 'asd', 'vsds', 1200000, '676f686cac87f', 'sda@gmail.com', '0851566732');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `username` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','user') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `telp` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `role`, `email`, `telp`, `alamat`) VALUES
(14, 'user', '$2y$10$TClYYZZtH.ANESJvOSbleOqyGUYZMfCSIf3U9zSMblFqjH/QG5BzW', 'user', '', '0', ''),
(15, 'admin', '$2y$10$nCX.a6qQ5qqqHnJOoJlLp.RpxbRuoZjSAEeMaUbEcfc7//WqQE6GW', 'admin', 'tokyokaneki1998@gmail.com', '08126371232', ''),
(42, 'use', '$2y$10$fYRDkqukvkPYopC4KjoJgOLWNeq1upRxLVcAlgXAj8uhHtAt8o/vG', 'user', 'steady@gmail.com', '0851566732', ''),
(45, 'sda', '$2y$10$Hd1ijS8hV3C1UsZuH5zIq.EwimZh9ySSPgnPfx1GWizSpr3dxTBoC', 'user', 'sda@gmail.com', 'asd', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_produk` (`produk_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`produk_id`),
  ADD KEY `fk_kategori` (`kategori_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `klien`
--
ALTER TABLE `klien`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=356;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `produk_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `klien`
--
ALTER TABLE `klien`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=189;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `inventory` (`produk_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `fk_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
