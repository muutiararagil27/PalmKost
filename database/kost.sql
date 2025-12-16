-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 12, 2025 at 05:27 PM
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
-- Database: `kost`
--

-- --------------------------------------------------------

--
-- Table structure for table `kamars`
--

CREATE TABLE `kamars` (
  `idkamar` int(11) NOT NULL,
  `namakamar` varchar(50) NOT NULL,
  `status` enum('Kosong','Terisi') NOT NULL,
  `idpenghuni` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kamars`
--

INSERT INTO `kamars` (`idkamar`, `namakamar`, `status`, `idpenghuni`) VALUES
(1, 'kamar 1', 'Terisi', NULL),
(2, 'kamar 2', 'Terisi', NULL),
(3, 'Kamar 3', 'Kosong', NULL),
(4, 'Kamar 4', 'Terisi', NULL),
(5, 'Kamar 5', 'Kosong', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `note`
--

CREATE TABLE `note` (
  `idnote` int(11) NOT NULL,
  `idpenghuni` int(11) NOT NULL,
  `idkamar` int(11) NOT NULL,
  `aktivitas` enum('Masuk','Keluar') NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `penghunii`
--

CREATE TABLE `penghunii` (
  `idpenghuni` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nohp` varchar(20) NOT NULL,
  `tglmasuk` date NOT NULL,
  `tglkeluar` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penghunii`
--

INSERT INTO `penghunii` (`idpenghuni`, `nama`, `nohp`, `tglmasuk`, `tglkeluar`) VALUES
(1, 'Zahra', '0815', '2025-11-02', NULL),
(2, 'Mutiara', '0838', '2025-11-02', NULL),
(3, 'Aulia', '0858', '2025-09-02', NULL),
(4, 'Syaqilla', '0815', '2025-09-10', NULL),
(5, 'Syifa', '0813', '2025-08-02', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `iduser` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`iduser`, `username`, `password`) VALUES
(1, 'admin', '1234');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kamars`
--
ALTER TABLE `kamars`
  ADD PRIMARY KEY (`idkamar`),
  ADD KEY `idpenghuni` (`idpenghuni`);

--
-- Indexes for table `note`
--
ALTER TABLE `note`
  ADD PRIMARY KEY (`idnote`),
  ADD KEY `idpenghuni` (`idpenghuni`,`idkamar`),
  ADD KEY `idkamar` (`idkamar`);

--
-- Indexes for table `penghunii`
--
ALTER TABLE `penghunii`
  ADD PRIMARY KEY (`idpenghuni`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`iduser`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kamars`
--
ALTER TABLE `kamars`
  MODIFY `idkamar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `note`
--
ALTER TABLE `note`
  MODIFY `idnote` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `penghunii`
--
ALTER TABLE `penghunii`
  MODIFY `idpenghuni` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `iduser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kamars`
--
ALTER TABLE `kamars`
  ADD CONSTRAINT `kamars_ibfk_1` FOREIGN KEY (`idpenghuni`) REFERENCES `penghunii` (`idpenghuni`);

--
-- Constraints for table `note`
--
ALTER TABLE `note`
  ADD CONSTRAINT `note_ibfk_1` FOREIGN KEY (`idkamar`) REFERENCES `kamars` (`idkamar`),
  ADD CONSTRAINT `note_ibfk_2` FOREIGN KEY (`idpenghuni`) REFERENCES `penghunii` (`idpenghuni`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
