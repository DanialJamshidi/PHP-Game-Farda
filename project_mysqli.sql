-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 10, 2025 at 08:47 PM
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
-- Database: `project_mysqli`
--

-- --------------------------------------------------------

--
-- Table structure for table `kalatb`
--

CREATE TABLE `kalatb` (
  `codekala` varchar(30) NOT NULL COMMENT 'کد کالا',
  `namekala` varchar(30) NOT NULL COMMENT 'نام کالا',
  `pricekala` varchar(30) NOT NULL COMMENT 'قیمت کالا',
  `commentkala` varchar(30) NOT NULL COMMENT 'توضیحات',
  `picturekala` varchar(30) NOT NULL COMMENT 'عکس'
) ENGINE=MyISAM DEFAULT CHARSET=utf16 COLLATE=utf16_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ordertb`
--

CREATE TABLE `ordertb` (
  `codef` int(10) NOT NULL,
  `codecostomer` varchar(30) NOT NULL,
  `fnamecostomer` varchar(30) NOT NULL,
  `lnamecostomer` varchar(30) NOT NULL,
  `addresscostomer` varchar(30) NOT NULL,
  `phonecostomer` varchar(30) NOT NULL,
  `codeprocostomer` varchar(30) NOT NULL,
  `nameprocostomer` varchar(30) NOT NULL,
  `priceprocostomer` tinyint(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `userstb`
--

CREATE TABLE `userstb` (
  `code` varchar(10) NOT NULL COMMENT 'کد',
  `fname` varchar(30) NOT NULL COMMENT 'نام',
  `lname` varchar(30) NOT NULL COMMENT 'نام خانوادگی',
  `username` varchar(30) NOT NULL COMMENT 'نام کاربری',
  `password` varchar(10) NOT NULL COMMENT 'کلمه عبور',
  `email` varchar(80) NOT NULL COMMENT 'پست الکترونیکی',
  `type` tinyint(1) NOT NULL COMMENT 'نوع کاربر'
) ENGINE=MyISAM DEFAULT CHARSET=utf16 COLLATE=utf16_persian_ci;

--
-- Dumping data for table `userstb`
--

INSERT INTO `userstb` (`code`, `fname`, `lname`, `username`, `password`, `email`, `type`) VALUES
('1', 'danial', 'jamshidi', 'danial', 'danial', 'danialjamshidi8877@gmail.com', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kalatb`
--
ALTER TABLE `kalatb`
  ADD PRIMARY KEY (`codekala`);

--
-- Indexes for table `ordertb`
--
ALTER TABLE `ordertb`
  ADD PRIMARY KEY (`codef`);

--
-- Indexes for table `userstb`
--
ALTER TABLE `userstb`
  ADD PRIMARY KEY (`code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ordertb`
--
ALTER TABLE `ordertb`
  MODIFY `codef` int(10) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
