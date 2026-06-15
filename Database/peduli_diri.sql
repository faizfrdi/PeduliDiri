-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2023 at 05:18 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `peduli_diri`
--

-- --------------------------------------------------------

--
-- Table structure for table `penduduk`
--

CREATE TABLE `penduduk` (
  `nik` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_telp` varchar(15) NOT NULL,
  `jabatan` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `penduduk`
--

INSERT INTO `penduduk` (`nik`, `nama_lengkap`, `tgl_lahir`, `email`, `no_telp`, `jabatan`) VALUES
('12873982742424', 'faiz firdi naya pria', '2004-02-09', 'faizfirdinayapria@gma.com', '085781035631', 'admin'),
('3306124403910301', 'ariq rafiandi haznov', '2003-07-01', 'ariqrafiandi@gmail.com', '081212257898', 'admin'),
('33061244039103031', 'muhammad bayu ujin', '2003-07-02', 'bayu@gmail.com', '081212257891', 'penduduk'),
('3306124403910305', 'muhammad bagus', '2001-03-24', 'bagus@gmail.com', '081212257894', 'penduduk'),
('3306124403910307', 'muhammad bima', '2002-03-23', 'bima@gmail.com', '081212257896', 'penduduk'),
('3306124403910308', 'muhammad udin', '2004-03-16', 'udin@gmail.com', '081212257897', 'penduduk'),
('3306124403910309', 'muhammad andi', '2005-03-02', 'andi@gmail.com', '081212257898', 'penduduk'),
('3306124403910312', 'muhammad abayu ', '2004-03-25', 'abayu@gmail.com', '081212257830', 'penduduk'),
('3306124403910314', 'muhammad bayu agan', '2003-05-01', 'abayu@gmail.com', '0812122578343', 'penduduk'),
('3306124403910316', 'muhammad agung bayu', '2002-03-21', 'agung@gmail.com', '081212257895', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `perjalanan`
--

CREATE TABLE `perjalanan` (
  `id_perjalanan` int(11) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `suhu_tubuh` int(11) NOT NULL,
  `nik` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `perjalanan`
--

INSERT INTO `perjalanan` (`id_perjalanan`, `lokasi`, `tanggal`, `waktu`, `suhu_tubuh`, `nik`) VALUES
(1, 'jakarta', '2022-03-24', '02:02:00', 35, '3306124403910301'),
(2, 'jakarta', '2022-03-24', '03:26:00', 35, '3306124403910304'),
(3, 'jakarta', '2022-03-24', '04:56:00', 37, '3306124403910301'),
(4, 'jakarta', '2022-03-25', '07:54:00', 35, '3306124403910301'),
(5, 'Taman Kota', '2022-03-25', '09:28:00', 38, '3306124403910301'),
(6, 'Taman Mini', '2022-03-25', '09:28:00', 38, '3306124403910301'),
(7, 'aeon mall', '2022-03-25', '09:35:00', 36, '3306124403910301'),
(8, 'Taman Kota', '2022-03-25', '10:39:00', 36, '3306124403910301'),
(9, 'Jakarta', '2022-10-05', '13:36:00', 36, '3306124403910307');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `penduduk`
--
ALTER TABLE `penduduk`
  ADD PRIMARY KEY (`nik`);

--
-- Indexes for table `perjalanan`
--
ALTER TABLE `perjalanan`
  ADD PRIMARY KEY (`id_perjalanan`),
  ADD KEY `nik` (`nik`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `perjalanan`
--
ALTER TABLE `perjalanan`
  MODIFY `id_perjalanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;