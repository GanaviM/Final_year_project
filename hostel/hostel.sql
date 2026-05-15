-- phpMyAdmin SQL Dump
-- version 4.7.9
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 23, 2022 at 06:39 PM
-- Server version: 10.1.31-MariaDB
-- PHP Version: 7.2.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hostel`
--

-- --------------------------------------------------------

--
-- Table structure for table `alogin`
--

CREATE TABLE `alogin` (
  `id` int(11) NOT NULL,
  `usn` varchar(20) NOT NULL,
  `psw` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `alogin`
--

INSERT INTO `alogin` (`id`, `usn`, `psw`) VALUES
(1, 'admin', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `comp`
--

CREATE TABLE `comp` (
  `id` int(20) NOT NULL,
  `cdate` date NOT NULL,
  `sid` int(20) NOT NULL,
  `sname` varchar(20) NOT NULL,
  `reason` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `comp`
--

INSERT INTO `comp` (`id`, `cdate`, `sid`, `sname`, `reason`, `status`) VALUES
(1, '2022-06-18', 2001, 'Nisarga', 'Not light problem in evening.', 'Solved'),
(7, '2022-06-06', 2001, 'Nisarga', 'water problem', 'Solved'),
(9, '2022-06-21', 2007, 'Anu', 'leaking of taps', 'fun is working'),
(10, '2022-06-21', 2007, 'Anu', 'Fan is not working', 'fun is working');

-- --------------------------------------------------------

--
-- Table structure for table `food`
--

CREATE TABLE `food` (
  `id` int(20) NOT NULL,
  `days` varchar(20) NOT NULL,
  `fdate` date NOT NULL,
  `breakfast` varchar(50) NOT NULL,
  `lanuch` varchar(50) NOT NULL,
  `dinner` varchar(50) NOT NULL,
  `noofstud` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `food`
--

INSERT INTO `food` (`id`, `days`, `fdate`, `breakfast`, `lanuch`, `dinner`, `noofstud`) VALUES
(1, 'Sunday', '2022-06-22', 'idlli and sambar, Coffee and milk', 'chapathi ,rice,and rasam', 'chapathi, grains salad,rice and sambar', 125),
(2, 'Monday', '2022-06-23', 'veg  pulav, Coffee and milk', 'rice and rasam, vegetables salad', 'Chapathi , dal rice Veg Samber', 125),
(4, 'Tuesday', '2022-06-24', 'tomato bath, Coffee and milk', 'Rice samber happala', 'rice sambar pakoda', 125),
(5, 'Wednesday', '2022-06-25', 'uppma,Coffee and milk', 'rice and rasam, vegetables salad', 'chapathi rice rasam and paysa', 125),
(6, 'Thursday', '2022-06-26', 'puliogre, Coffee and milk', 'rice sambar pakoda', 'gee rice and curry', 125),
(7, 'Friday', '2022-06-27', 'dose ,Coffee and milk', 'chapathi, grains salad,rice and sambar', 'Chapathi with rice', 125),
(9, 'Satday', '2022-06-28', 'idlli and sambar, Coffee and milk', 'chapathi ,rice,and rasam', 'chapathi, grains salad,rice and sambar', 125);

-- --------------------------------------------------------

--
-- Table structure for table `memo`
--

CREATE TABLE `memo` (
  `id` int(20) NOT NULL,
  `date` date NOT NULL,
  `reson` varchar(100) NOT NULL,
  `look` varchar(20) NOT NULL,
  `status` varchar(100) NOT NULL DEFAULT 'Waiting'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `memo`
--

INSERT INTO `memo` (`id`, `date`, `reson`, `look`, `status`) VALUES
(3, '2022-06-21', 'Pay remaining Fees', '2007', 'Checked'),
(6, '2022-06-22', 'Pay remaining Fees', '2007', 'Checked');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `id` int(20) NOT NULL,
  `bill_no` int(20) NOT NULL,
  `date` date NOT NULL,
  `sid` varchar(20) NOT NULL,
  `sname` varchar(50) NOT NULL,
  `amt` int(50) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Amt Recived'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`id`, `bill_no`, `date`, `sid`, `sname`, `amt`, `status`) VALUES
(1, 15001, '2022-04-06', '2004', 'Ashwini M S', 3500, 'Amt Recived'),
(2, 15002, '2022-04-14', '2006', 'Chandini', 3500, 'Amt Recived'),
(3, 15003, '2022-05-12', '2004', 'Ashwini M S', 3500, 'Amt Recived'),
(4, 15004, '2022-06-09', '2004', 'Ashwini M S', 3500, 'Amt Recived'),
(5, 15005, '2022-05-26', '2006', 'Chandini ', 3500, 'Amt Recived'),
(12, 15006, '2022-06-21', '2007', 'sname', 3500, 'Amt Recived'),
(13, 15007, '2022-06-28', '2001', 'sname', 3500, 'Amt Recived');

-- --------------------------------------------------------

--
-- Table structure for table `stud`
--

CREATE TABLE `stud` (
  `id` int(20) NOT NULL,
  `sid` int(20) NOT NULL,
  `admin` varchar(20) NOT NULL,
  `firstName` varchar(25) NOT NULL,
  `lastName` varchar(20) NOT NULL,
  `email` varchar(25) NOT NULL,
  `ph` varchar(10) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `psw` int(20) NOT NULL,
  `address` varchar(25) NOT NULL,
  `usnid` varchar(25) NOT NULL,
  `rno` int(20) NOT NULL,
  `dname` varchar(25) NOT NULL,
  `deposit` int(25) NOT NULL,
  `pic` varchar(52) NOT NULL,
  `Status` varchar(20) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stud`
--

INSERT INTO `stud` (`id`, `sid`, `admin`, `firstName`, `lastName`, `email`, `ph`, `gender`, `psw`, `address`, `usnid`, `rno`, `dname`, `deposit`, `pic`, `Status`) VALUES
(1, 2001, '2020-04-21', 'Nisarga ', 'M P', 'hinnugowdamp@gmail.com', '9876543429', 'Female', 2001, 'gandasi', '4MC20IS030', 3, 'CS   2 year', 5000, 'images/Nisarga.jpeg', 'Active'),
(2, 2002, '2020-05-11', 'Shourabha', 'P', 'psourabha2002@gmail.com', '8904776353', 'Female', 2002, 'holenarsipura', '4MC20EE086', 3, 'EEE 2year', 4555, 'images/Sourabha.jpg', 'Active'),
(3, 2003, '2022-05-12', 'Uthpala', 'T H', 'uthpalath7@gmail.com', '9874528652', 'Female', 2003, 'turuvekere', '4MC20LDS06', 4, 'MTech 2 year', 5000, 'images/Uthpala.jpeg', 'Active'),
(4, 2004, '2018-06-19', 'Ashwini', 'M S', 'aswanims147@gmail.com', '9844113118', 'Female', 2004, 'Gardiner', '4MC18IS006', 3, 'ISE 4 Year', 5000, 'images/Ashwini.jpg', 'Active'),
(5, 2005, '2019-06-19', 'Dhanya', 'M S', 'yogidhanyamshetty@gmail.c', '8073187872', 'Female', 2005, 'sakleshpur', '4MC19CS042', 5, 'CS 3 year', 5000, 'images/Dhanya.jpeg', 'Active'),
(6, 2006, '2019-06-19', 'Chandini', 'K P', 'chandinigowda2001@gmail.c', '9845263589', 'Female', 2006, 'Puttur', '4MC19EC015', 3, 'EC 3 year', 5000, 'images/Chandini.jpeg', 'Active'),
(12, 2007, '2022-06-02', 'Anu', 'H R', 'anuhr@gmail.com', '8548809970', 'Female', 2007, 'Vidyanagar, Mysore', '4MC18CS012', 1, 'CS, 4 year', 3500, 'images/Ankitha.jpg', 'Active'),
(13, 2008, '2022-06-22', 'Rani123456', 'Kumari', 'rani@gmail.com', '9845856359', 'Female', 2008, 'RC Road 1 st stage Hassan', 'mce20ec526', 4, 'CS Dep 8 sem', 5000, 'images/no.jpg', 'Active'),
(14, 2009, '2022-07-10', 'Santhi', 'Kumari', 'Santhigowda@gmail.com', '9845726012', 'Female', 2009, 'Santha Nagar 2 MAin Hassa', '4MC19CS090', 5, 'Computer Science', 3500, 'images/4454.jpg', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `stud_leave`
--

CREATE TABLE `stud_leave` (
  `id` int(20) NOT NULL,
  `sid` varchar(20) NOT NULL,
  `sname` varchar(20) NOT NULL,
  `ldate` date NOT NULL,
  `start` date DEFAULT NULL,
  `end` date DEFAULT NULL,
  `reason` char(100) DEFAULT NULL,
  `status` char(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stud_leave`
--

INSERT INTO `stud_leave` (`id`, `sid`, `sname`, `ldate`, `start`, `end`, `reason`, `status`) VALUES
(1, '2007', 'Anu H R', '2022-05-20', '2022-06-22', '2022-06-24', 'Going to home', 'Pending'),
(3, '2007', 'Anu H R', '2022-06-14', '2022-06-15', '2022-06-17', 'Going to home', 'Approved'),
(4, '2001', 'Nisarga  M P', '2022-06-26', '2022-06-27', '2022-06-28', 'Fever going Home', 'Approved'),
(5, '2002', 'Shourabha P', '2022-06-26', '2022-06-28', '2022-06-30', 'Go to Marrage', 'Approved');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alogin`
--
ALTER TABLE `alogin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comp`
--
ALTER TABLE `comp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food`
--
ALTER TABLE `food`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `memo`
--
ALTER TABLE `memo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stud`
--
ALTER TABLE `stud`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stud_leave`
--
ALTER TABLE `stud_leave`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alogin`
--
ALTER TABLE `alogin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `comp`
--
ALTER TABLE `comp`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `food`
--
ALTER TABLE `food`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `memo`
--
ALTER TABLE `memo`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `stud`
--
ALTER TABLE `stud`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `stud_leave`
--
ALTER TABLE `stud_leave`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
