-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 15, 2024 at 06:37 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kukustudent`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `fullname` varchar(252) NOT NULL,
  `email` varchar(55) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `fullname`, `email`) VALUES
(1, 'kk', 'kk', 'kk', 'kutu@gmail.com'),
(2, 'sonal', '11', 'nn', 'sonal@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tbdepartment`
--

CREATE TABLE `tbdepartment` (
  `id` int(11) NOT NULL,
  `department` varchar(255) NOT NULL,
  `shorform` varchar(255) NOT NULL,
  `code` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbdepartment`
--

INSERT INTO `tbdepartment` (`id`, `department`, `shorform`, `code`) VALUES
(1, 'Select your department.......', 'Select your department.......', '00'),
(779, 'Bachelor of Computer Applications', 'BCA', '01'),
(780, 'Bachelor of Arts', 'BA', '02'),
(781, 'Bachelor of Business Administration.', 'BBA', '03'),
(782, 'Bachelor of Commerce', 'BCOM', '05'),
(783, 'Master of Arts', 'MA', '06'),
(784, 'Master of Arts', 'MA', '06'),
(785, 'Master of Commerce', 'MCOM', '08'),
(786, 'Master of Science', 'MSC', '10'),
(787, '', '', ''),
(788, 'phd', 'phd', '015');

-- --------------------------------------------------------

--
-- Table structure for table `tbleave`
--

CREATE TABLE `tbleave` (
  `id` int(11) NOT NULL,
  `leavetype` varchar(255) NOT NULL,
  `todate` varchar(255) NOT NULL,
  `fromedate` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbleave`
--

INSERT INTO `tbleave` (`id`, `leavetype`, `todate`, `fromedate`, `description`) VALUES
(1, 'bbb', 'bbb', 'bbb', 'bbb'),
(11, ' Medical Leave', '2024-03-12', '2024-03-23', 'Providedt'),
(45, ' Casual Leave', '2024-03-07', '2024-03-21', 'ukiuhjkji'),
(46, ' Medical Leave', '0057-04-05', '0005-05-07', '41'),
(47, ' Casual Leave', '2024-03-15', '2024-03-15', 'nothing'),
(48, ' Personal Time Off', '2024-03-05', '2024-03-09', 'personal');

-- --------------------------------------------------------

--
-- Table structure for table `tbleavetype`
--

CREATE TABLE `tbleavetype` (
  `id` int(11) NOT NULL,
  `leavetype` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbleavetype`
--

INSERT INTO `tbleavetype` (`id`, `leavetype`, `description`) VALUES
(1, 'Click here to select any.....', 'Click here to select any.....'),
(10, 'Casual Leave', 'Provided for urgent or unforeseen matters to the student'),
(11, 'Medical Leave', 'Related to Health Problems of students '),
(12, 'Personal Time Off', 'To manage some private matters'),
(13, 'Self-Quarantine Leave', 'Related to COVID-19 issues'),
(14, 'Voting Leave', 'For official election day'),
(15, 'Bereavement Leave', 'Grieve their loss of losing loved ones');

-- --------------------------------------------------------

--
-- Table structure for table `tbstudent`
--

CREATE TABLE `tbstudent` (
  `id` int(11) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `emailid` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `dob` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `phonenumbers` char(11) NOT NULL,
  `password` varchar(100) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbstudent`
--

INSERT INTO `tbstudent` (`id`, `firstname`, `lastname`, `emailid`, `gender`, `dob`, `department`, `address`, `city`, `country`, `phonenumbers`, `password`, `status`) VALUES
(1, 'krutagna', 'solanki', 'krutagna@gmail.com', 'female', '01-06-2004', 'bca', 'umba', 'veraval', 'india', '9895182347', '123', 0),
(2, ' mital', 'nandaniya', 'mital@gmail.com', 'Female', ' 2004-04-03 ', 'Bachelor of Arts', 'padodar', ' keshod ', 'india', ' 9895486578', '456 ', 0),
(3, 'bansi', 'solanki', 'bansi@gmail.com', 'femail', '27-03-2004', 'bcom', 'khidhar', 'talala', 'india', '4569871236', '789', 0),
(5, 'anju', 'chavda', 'anju@gmail.com', 'female', '12-6-2004', 'bca', 'khbhaliya', 'dvarka', 'india', '854712369', '22', 0),
(11, 'mital', 'nandaniya', 'mital@gmail.com', 'female', '3-4-204', 'ba', 'umba', 'keshod', 'india', '9874563123', '15', 0),
(45, 'sonal', 'ahir', 'sonalahir@gmail.com', 'female', '10/01/1990', 'bca', 'jnd', 'jnd', 'india', '789654123', '12', 1),
(185, ' j', '', '', '', '  ', 'Bachelor of Computer Applications', '', '  ', '', '', ' ', 0),
(186, ' ', '', '', '', '  ', '', '', '  ', '', '', ' ', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbdepartment`
--
ALTER TABLE `tbdepartment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbleave`
--
ALTER TABLE `tbleave`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbleavetype`
--
ALTER TABLE `tbleavetype`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbstudent`
--
ALTER TABLE `tbstudent`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbdepartment`
--
ALTER TABLE `tbdepartment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=789;

--
-- AUTO_INCREMENT for table `tbleave`
--
ALTER TABLE `tbleave`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `tbleavetype`
--
ALTER TABLE `tbleavetype`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbstudent`
--
ALTER TABLE `tbstudent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=187;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
