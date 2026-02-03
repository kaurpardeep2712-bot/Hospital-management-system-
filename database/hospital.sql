-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 01, 2025 at 06:53 AM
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
-- Database: `hospital`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `username` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `password`) VALUES
('admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(4) NOT NULL,
  `fullName` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` text NOT NULL,
  `department` text NOT NULL,
  `doctor` varchar(50) NOT NULL,
  `appointmentDate` text NOT NULL,
  `timeSlot` varchar(50) NOT NULL,
  `policy` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `fullName`, `email`, `phone`, `department`, `doctor`, `appointmentDate`, `timeSlot`, `policy`) VALUES
(1, 'sunaina', 'sunaina@gmail.com', '7782882729', 'neurology', 'Naina', '2025-04-29', '12am - 1am', '1'),
(2, 'Sunaina Bhatoy', 'dd@gmail.com', '08725805881', 'orthopedics', 'Naina', '2025-04-25', '8am - 9am', '1'),
(3, 'adada', 'aditisharma@gmail.com', '07782882729', 'cardiology', 'aditi', '2025-03-26', '8am - 9am', '1');

-- --------------------------------------------------------

--
-- Table structure for table `contact_queries`
--

CREATE TABLE `contact_queries` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `id` int(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `createpassword` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`id`, `email`, `createpassword`) VALUES
(1, 'naina@gmail.com', '1234'),
(2, 'sunita@gmail.com', '1234'),
(3, 'aditi.sharma110802@g', 'xadeeti'),
(4, 'aditisharma@gmail.com', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_detail`
--

CREATE TABLE `doctor_detail` (
  `id` int(50) NOT NULL,
  `doctorname` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` int(50) NOT NULL,
  `dob` varchar(20) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `qualification` varchar(20) NOT NULL,
  `specialization` varchar(20) NOT NULL,
  `experience` varchar(20) NOT NULL,
  `doctorimage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_detail`
--

INSERT INTO `doctor_detail` (`id`, `doctorname`, `email`, `phone`, `dob`, `gender`, `qualification`, `specialization`, `experience`, `doctorimage`) VALUES
(1, 'Naina', 'naina@gmail.com', 5433246, '2025-04-29', 'Female', 'masters', 'neurology', '3', 'p10.jpg'),
(2, 'aditi', 'aditi.sharma110802@g', 2147483647, '2002-08-11', 'Female', 'ba', 'nothing', '0', 'before2.png'),
(3, 'aditi', 'aditisharma@gmail.co', 2147483647, '2002-08-11', 'Female', 'ba', 'nothing', '0', 'before2.png'),
(4, 'aditi', 'aditisharma@gmail.com', 2147483647, '2025-05-24', 'Female', 'B.Tech computer scie', 'neurology', '2', 'after2.png');

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `id` int(50) NOT NULL,
  `username` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`id`, `username`, `email`, `password`) VALUES
(1, 'sunaina', 'sunaina@gmail.com', '1234'),
(3, 'sunaina', 'sunainabhatoy782@gma', 'sunaina'),
(4, 'sunaina', 'sunainabhatoy782@gmail.com', 's');

-- --------------------------------------------------------

--
-- Table structure for table `patient_detail`
--

CREATE TABLE `patient_detail` (
  `id` int(11) NOT NULL,
  `patientname` varchar(100) NOT NULL,
  `fathername` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `bloodgroup` varchar(5) DEFAULT NULL,
  `services` varchar(100) DEFAULT NULL,
  `allergies` varchar(100) DEFAULT NULL,
  `patientImage` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_detail`
--

INSERT INTO `patient_detail` (`id`, `patientname`, `fathername`, `age`, `email`, `phone`, `address`, `bloodgroup`, `services`, `allergies`, `patientImage`, `created_at`, `image`) VALUES
(1, 'Sunaina', 'surinder singh', 23, 'sunaina@gmail.com', '9876543210', '#10573, St no.5 , Indra colony, Rahon road', 'AB+', 'Emergency', 'None', NULL, '2025-04-25 10:24:38', 'p7.jpg'),
(2, 'Sunaina', 'surinder singh', 22, 'dd@gmail.com', '08725805881', '#10573, St no.5 , Indra colony, Rahon road', 'A+', 'Pathology Test', 'Seafood', NULL, '2025-04-30 11:47:36', 'patient_68120dd8029956.02425983.png'),
(3, 'Sunaina', 'surinder singh', 22, 'sunainabhatoy782@gmail.com', '08725805881', '#10573, St no.5 , Indra colony, Rahon road', 'AB+', 'Pathology Test', 'Seafood', NULL, '2025-04-30 12:19:01', 'patient_68121534f25b62.93493017.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_queries`
--
ALTER TABLE `contact_queries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_detail`
--
ALTER TABLE `doctor_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patient_detail`
--
ALTER TABLE `patient_detail`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact_queries`
--
ALTER TABLE `contact_queries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `doctor_detail`
--
ALTER TABLE `doctor_detail`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `patient_detail`
--
ALTER TABLE `patient_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
