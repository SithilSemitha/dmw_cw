-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 05, 2025 at 07:41 AM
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
-- Database: `school`
--

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `LType` varchar(255) NOT NULL,
  `LUsername` varchar(255) NOT NULL,
  `LPassword` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `LType`, `LUsername`, `LPassword`) VALUES
(1, 'Student', 'thiz@gmail.com', '123'),
(2, 'Student', 'thiz@gmail.com', '123'),
(3, 'Teacher', 'kaveen@gmail.com', '123'),
(4, 'Student', 'kaveen@gmail.com', '123'),
(5, 'Student', 'kaveen@gmail.com', '123'),
(6, 'Student', 'kaveen@gmail.com', '123'),
(7, 'Student', 'kaveen@gmail.com', '123'),
(8, 'Student', 'kv@gmail.com', '222'),
(9, 'Teacher', 'vihnga@gmail.com', '222'),
(10, 'Student', 'kaveen@gmail.com', '3333'),
(11, 'Student', 'vihnga@gmail.com', '123'),
(12, 'Signup Type', '', ''),
(13, 'Signup Type', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `pid` int(50) NOT NULL,
  `studentid` int(50) NOT NULL,
  `StudentName` varchar(255) NOT NULL,
  `StudentEmail` varchar(255) NOT NULL,
  `PDate` date NOT NULL,
  `Fees` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`pid`, `studentid`, `StudentName`, `StudentEmail`, `PDate`, `Fees`) VALUES
(1, 2, 'thiz', 'sithilsemithad@gmail.com', '2025-02-26', 3000),
(2, 2, 'thiz', 'sithilsemithad@gmail.com', '2025-02-26', 3000),
(3, 2, 'rush', 'sithilsemithad@gmail.com', '2025-02-17', 3000);

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `sid` int(10) NOT NULL,
  `SName` varchar(255) NOT NULL,
  `SAge` int(50) NOT NULL,
  `SAddress` varchar(255) NOT NULL,
  `SEmail` varchar(255) NOT NULL,
  `SMobile` int(10) NOT NULL,
  `SGender` varchar(255) NOT NULL,
  `SBirthDate` date NOT NULL,
  `SFatherName` varchar(255) NOT NULL,
  `SFatherMobile` int(10) NOT NULL,
  `SMotherName` varchar(255) NOT NULL,
  `SMotherMobile` int(10) NOT NULL,
  `SDate` date NOT NULL,
  `login_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`sid`, `SName`, `SAge`, `SAddress`, `SEmail`, `SMobile`, `SGender`, `SBirthDate`, `SFatherName`, `SFatherMobile`, `SMotherName`, `SMotherMobile`, `SDate`, `login_id`) VALUES
(2, 'rush', 18, 'colombo', 'sithilsemithad@gmail.com', 719497347, 'Male', '2025-02-27', 'Amil Udanaka', 719189797, 'Nayomi De Silva', 718206850, '2025-02-17', 1),
(3, 'Sithil', 20, 'colombo', 'sithil@gmail.com', 719497347, 'Male', '2025-02-27', 'Amil Udanaka', 719189797, 'Nayomi De Silva', 718206850, '2025-02-12', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`pid`),
  ADD KEY `student_id_fk` (`studentid`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`sid`),
  ADD KEY `login_id_fk` (`login_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `pid` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `sid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`studentid`) REFERENCES `student` (`sid`);

--
-- Constraints for table `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `student_ibfk_1` FOREIGN KEY (`login_id`) REFERENCES `login` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
