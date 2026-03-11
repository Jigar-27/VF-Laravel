-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Oct 17, 2023 at 12:27 PM
-- Server version: 5.7.39
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `cust_goods`
--

CREATE TABLE `cust_goods` (
  `id` int(11) NOT NULL,
  `u_id` int(11) NOT NULL,
  `good` varchar(25) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` varchar(200) NOT NULL,
  `date` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `cust_goods`
--

INSERT INTO `cust_goods` (`id`, `u_id`, `good`, `price`, `quantity`, `date`) VALUES
(1, 3, 'dori', 50, '100', '2023-10-13'),
(2, 4, 'seq', 100, '500', '2023-10-13');

-- --------------------------------------------------------

--
-- Table structure for table `emp_salary`
--

CREATE TABLE `emp_salary` (
  `id` int(11) NOT NULL,
  `u_id` int(11) NOT NULL,
  `work` int(11) NOT NULL,
  `salary` int(11) NOT NULL,
  `date` varchar(25) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `emp_salary`
--

INSERT INTO `emp_salary` (`id`, `u_id`, `work`, `salary`, `date`) VALUES
(1, 2, 10, 700, '2023-10-13');

-- --------------------------------------------------------

--
-- Table structure for table `suppliement`
--

CREATE TABLE `suppliement` (
  `id` int(11) NOT NULL,
  `u_id` int(11) NOT NULL,
  `good` varchar(25) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` varchar(200) NOT NULL,
  `date` varchar(25) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `suppliement`
--

INSERT INTO `suppliement` (`id`, `u_id`, `good`, `price`, `quantity`, `date`) VALUES
(6, 5, 'dori', 100, '100', '2023-10-13');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `u_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` int(11) NOT NULL,
  `role` varchar(25) NOT NULL COMMENT '1=admin,  2=employee, 3=customer, 4=workpartner, 5=supplier'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`u_id`, `name`, `email`, `password`, `role`) VALUES
(1, 'jigar', 'jigarjoshi@gmail.com', 123456, '1'),
(2, 'pavan', 'pavan@gmail.com', 123456, '2'),
(3, 'harshul', 'harshul@gmail.com', 123456, '3'),
(4, 'hitesh', 'hitesh@gmail.com', 123456, '3'),
(5, 'haresh', 'haresh@gmail.com', 123456, '5'),
(6, 'sunil', 'sunil@gmail.com', 123456, '4');

-- --------------------------------------------------------

--
-- Table structure for table `wp_goods`
--

CREATE TABLE `wp_goods` (
  `id` int(11) NOT NULL,
  `u_id` int(11) NOT NULL,
  `good` varchar(25) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` varchar(200) NOT NULL,
  `date` varchar(25) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `wp_goods`
--

INSERT INTO `wp_goods` (`id`, `u_id`, `good`, `price`, `quantity`, `date`) VALUES
(3, 6, 'dori', 100, '100', '2023-10-13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cust_goods`
--
ALTER TABLE `cust_goods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emp_salary`
--
ALTER TABLE `emp_salary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliement`
--
ALTER TABLE `suppliement`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`u_id`);

--
-- Indexes for table `wp_goods`
--
ALTER TABLE `wp_goods`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cust_goods`
--
ALTER TABLE `cust_goods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `emp_salary`
--
ALTER TABLE `emp_salary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `suppliement`
--
ALTER TABLE `suppliement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `u_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `wp_goods`
--
ALTER TABLE `wp_goods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
