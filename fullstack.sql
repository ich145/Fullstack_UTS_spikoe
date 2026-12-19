-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 02:51 AM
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
-- Database: `fullstack`
--

-- --------------------------------------------------------

--
-- Table structure for table `jawaban`
--

CREATE TABLE `jawaban` (
  `idjawaban` int(11) NOT NULL,
  `idsoal` int(11) NOT NULL,
  `isi_jawaban` text NOT NULL,
  `benarkah` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jawaban`
--

INSERT INTO `jawaban` (`idjawaban`, `idsoal`, `isi_jawaban`, `benarkah`) VALUES
(1, 1, 'Bandung', 1),
(2, 1, 'Jakarta', 0),
(3, 1, 'Surabaya', 0),
(4, 1, 'Semarang', 0),
(5, 2, '3', 1),
(6, 2, '4', 0),
(7, 2, '5', 0),
(8, 2, '6', 0),
(9, 3, 'Mars', 1),
(10, 3, 'Venus', 0),
(11, 3, 'Jupiter', 0),
(12, 3, 'Saturnus', 0),
(13, 4, 'Paus Biru', 1),
(14, 4, 'Gajah', 0),
(15, 4, 'Jerapah', 0),
(16, 4, 'Hiu Paus', 0),
(17, 5, 'Thomas Alva Edison', 1),
(18, 5, 'Nikola Tesla', 0),
(19, 5, 'Alexander Graham Bell', 0),
(20, 5, 'Albert Einstein', 0),
(21, 6, 'Jawa Tengah', 1),
(22, 6, 'Jawa Timur', 0),
(23, 6, 'D.I. Yogyakarta', 0),
(24, 6, 'Jawa Barat', 0),
(25, 7, 'Oksigen', 1),
(26, 7, 'Karbondioksida', 0),
(27, 7, 'Nitrogen', 0),
(28, 7, 'Helium', 0),
(29, 8, 'Indonesia Raya', 1),
(30, 8, 'Maju Tak Gentar', 0),
(31, 8, 'Satu Nusa Satu Bangsa', 0),
(32, 8, 'Hari Merdeka', 0),
(33, 9, 'Jantung', 1),
(34, 9, 'Paru-paru', 0),
(35, 9, 'Hati', 0),
(36, 9, 'Ginjal', 0),
(37, 10, 'Yen', 1),
(38, 10, 'Won', 0),
(39, 10, 'Yuan', 0),
(40, 10, 'Ringgit', 0);

-- --------------------------------------------------------

--
-- Table structure for table `soal`
--

CREATE TABLE `soal` (
  `idsoal` int(11) NOT NULL,
  `nomor` int(11) NOT NULL,
  `pertanyaan` text NOT NULL,
  `halaman_ke` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `soal`
--

INSERT INTO `soal` (`idsoal`, `nomor`, `pertanyaan`, `halaman_ke`) VALUES
(1, 1, 'Apa ibu kota dari provinsi Jawa Barat?', 1),
(2, 2, 'Berapa jumlah sisi yang dimiliki oleh sebuah segitiga?', 1),
(3, 3, 'Planet manakah yang dikenal sebagai Planet Merah?', 1),
(4, 4, 'Hewan apakah yang merupakan mamalia terbesar di bumi?', 1),
(5, 5, 'Siapa penemu lampu pijar yang terkenal?', 2),
(6, 6, 'Candi Borobudur terletak di provinsi...', 2),
(7, 7, 'Gas apa yang dibutuhkan manusia untuk bernapas?', 2),
(8, 8, 'Apa lagu kebangsaan negara Indonesia?', 2),
(9, 9, 'Organ tubuh manusia yang berfungsi memompa darah adalah...', 3),
(10, 10, 'Mata uang resmi dari negara Jepang adalah...', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jawaban`
--
ALTER TABLE `jawaban`
  ADD PRIMARY KEY (`idjawaban`),
  ADD KEY `idsoal` (`idsoal`);

--
-- Indexes for table `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`idsoal`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jawaban`
--
ALTER TABLE `jawaban`
  MODIFY `idjawaban` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `idsoal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jawaban`
--
ALTER TABLE `jawaban`
  ADD CONSTRAINT `jawaban_ibfk_1` FOREIGN KEY (`idsoal`) REFERENCES `soal` (`idsoal`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
