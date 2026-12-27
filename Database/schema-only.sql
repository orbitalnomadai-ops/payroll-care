-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 08, 2024 at 09:04 PM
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
-- Database: `payrollcare_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `basicsalaryinfo`
--

CREATE TABLE `basicsalaryinfo` (
  `salID` int(11) NOT NULL,
  `grade` varchar(100) NOT NULL,
  `workingDays` int(100) NOT NULL,
  `workingRate` int(100) NOT NULL,
  `hourlyPayment` int(100) NOT NULL,
  `totalWH` int(100) NOT NULL,
  `basicSalary` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
--

-- --------------------------------------------------------

--
-- Table structure for table `bonusinfo`
--

CREATE TABLE `bonusinfo` (
  `bonID` int(11) NOT NULL,
  `bonusType` varchar(100) NOT NULL,
  `amount` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
--

-- --------------------------------------------------------

--
-- Table structure for table `deductioninfo`
--

CREATE TABLE `deductioninfo` (
  `dedID` int(11) NOT NULL,
  `deductionTypes` varchar(100) NOT NULL,
  `rate` double(65,10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
--

-- --------------------------------------------------------

--
-- Table structure for table `employeesinfo`
--

CREATE TABLE `employeesinfo` (
  `empID` int(100) NOT NULL,
  `emp_code` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `emp_type` varchar(100) NOT NULL,
  `grade` varchar(100) NOT NULL,
  `experience` int(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
--

-- --------------------------------------------------------

--
-- Table structure for table `hrminfo`
--

CREATE TABLE `hrminfo` (
  `hrmId` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
--

-- --------------------------------------------------------

--
-- Table structure for table `salaryinfo`
--

CREATE TABLE `salaryinfo` (
  `id` int(255) NOT NULL,
  `empCode` varchar(100) NOT NULL,
  `empName` varchar(100) NOT NULL,
  `salaryMonth` varchar(100) NOT NULL,
  `weeklyOvertime` int(10) NOT NULL,
  `hourlyPayment` int(100) NOT NULL,
  `basicSalary` int(100) NOT NULL,
  `overAmount` int(100) NOT NULL,
  `totalEarnings` int(100) NOT NULL,
  `taxAmount` int(100) NOT NULL,
  `insAmount` int(100) NOT NULL,
  `sanAmount` int(100) NOT NULL,
  `totalDeductions` int(100) NOT NULL,
  `netAmount` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
--

-- --------------------------------------------------------

--
-- Table structure for table `sanctionsinfo`
--

CREATE TABLE `sanctionsinfo` (
  `sanID` int(11) NOT NULL,
  `emp_code` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `description` varchar(255) NOT NULL,
  `amount` int(100) NOT NULL,
  `sanctionMonthYear` varchar(100) NOT NULL,
  `status` varchar(11) NOT NULL,
  `empID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
--

-- --------------------------------------------------------

--
-- Table structure for table `saved_sessions`
--

CREATE TABLE `saved_sessions` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `session_data` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `basicsalaryinfo`
--
ALTER TABLE `basicsalaryinfo`
  ADD PRIMARY KEY (`salID`),
  ADD UNIQUE KEY `uq_basicsalaryinfo_grade` (`grade`);

--
-- Indexes for table `bonusinfo`
--
ALTER TABLE `bonusinfo`
  ADD PRIMARY KEY (`bonID`);

--
-- Indexes for table `deductioninfo`
--
ALTER TABLE `deductioninfo`
  ADD PRIMARY KEY (`dedID`),
  ADD UNIQUE KEY `uq_deductioninfo_type` (`deductionTypes`);

--
-- Indexes for table `employeesinfo`
--
ALTER TABLE `employeesinfo`
  ADD PRIMARY KEY (`empID`),
  ADD UNIQUE KEY `uq_employeesinfo_code` (`emp_code`),
  ADD UNIQUE KEY `uq_employeesinfo_email` (`email`);

--
-- Indexes for table `hrminfo`
--
ALTER TABLE `hrminfo`
  ADD PRIMARY KEY (`hrmId`),
  ADD UNIQUE KEY `uq_hrminfo_email` (`email`);

--
-- Indexes for table `salaryinfo`
--
ALTER TABLE `salaryinfo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_salaryinfo_employee_month` (`empCode`, `salaryMonth`);

--
-- Indexes for table `sanctionsinfo`
--
ALTER TABLE `sanctionsinfo`
  ADD PRIMARY KEY (`sanID`),
  ADD UNIQUE KEY `empID` (`empID`);

--
-- Indexes for table `saved_sessions`
--
ALTER TABLE `saved_sessions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `basicsalaryinfo`
--
ALTER TABLE `basicsalaryinfo`
  MODIFY `salID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `bonusinfo`
--
ALTER TABLE `bonusinfo`
  MODIFY `bonID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `deductioninfo`
--
ALTER TABLE `deductioninfo`
  MODIFY `dedID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `employeesinfo`
--
ALTER TABLE `employeesinfo`
  MODIFY `empID` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `hrminfo`
--
ALTER TABLE `hrminfo`
  MODIFY `hrmId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `salaryinfo`
--
ALTER TABLE `salaryinfo`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `sanctionsinfo`
--
ALTER TABLE `sanctionsinfo`
  MODIFY `sanID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `saved_sessions`
--
ALTER TABLE `saved_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
