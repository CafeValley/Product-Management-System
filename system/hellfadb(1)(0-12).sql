-- phpMyAdmin SQL Dump
-- version 4.5.4.1deb2ubuntu2.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Apr 14, 2019 at 03:01 PM
-- Server version: 5.7.25-0ubuntu0.16.04.2
-- PHP Version: 7.0.33-0ubuntu0.16.04.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hellfadb`
--

-- --------------------------------------------------------

--
-- Table structure for table `accountp`
--

CREATE TABLE `accountp` (
  `id` bigint(50) NOT NULL,
  `accountname` varchar(255) NOT NULL,
  `accountroot` varchar(255) NOT NULL,
  `method` varchar(255) NOT NULL,
  `accountdesc` text NOT NULL,
  `accountamount` double(50,2) NOT NULL,
  `inorout` int(2) NOT NULL,
  `accountdate` datetime DEFAULT NULL,
  `user_namel` varchar(50) NOT NULL,
  `timedofa` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `manfactuer`
--

CREATE TABLE `manfactuer` (
  `id` bigint(50) NOT NULL,
  `manname` varchar(255) NOT NULL,
  `moblie` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `detalis` text NOT NULL,
  `user_namel` varchar(50) NOT NULL,
  `timedofa` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `manfactuerr`
--

CREATE TABLE `manfactuerr` (
  `id` bigint(50) NOT NULL,
  `idfrommanf` bigint(50) NOT NULL,
  `idfromtype` bigint(50) NOT NULL,
  `details` varchar(255) NOT NULL,
  `user_namel` varchar(50) NOT NULL,
  `timedofa` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `M_id` bigint(50) NOT NULL,
  `M_name` varchar(50) NOT NULL,
  `M_password` varchar(50) NOT NULL,
  `M_type` varchar(10) NOT NULL,
  `M_last_login` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`M_id`, `M_name`, `M_password`, `M_type`, `M_last_login`) VALUES
(1, 'admin', 'admin', 'Admin', '2019-04-14 14:52:19'),
(2, 'admin2', 'admin2', 'SprAdmin', '2019-04-14 15:01:06');

-- --------------------------------------------------------

--
-- Table structure for table `ordercount`
--

CREATE TABLE `ordercount` (
  `id` bigint(25) NOT NULL,
  `orderid` bigint(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `ordercount`
--

INSERT INTO `ordercount` (`id`, `orderid`) VALUES
(1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `orderdisanddate`
--

CREATE TABLE `orderdisanddate` (
  `id` bigint(50) NOT NULL,
  `orderid` bigint(50) NOT NULL,
  `orderdate` datetime NOT NULL,
  `orderdiscount` int(5) NOT NULL,
  `ordercutomername` varchar(100) CHARACTER SET utf8 NOT NULL,
  `user_namel` varchar(50) CHARACTER SET utf8 NOT NULL,
  `timedofa` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `productcategory`
--

CREATE TABLE `productcategory` (
  `id` bigint(50) NOT NULL,
  `cname` varchar(100) NOT NULL,
  `user_namel` varchar(50) NOT NULL,
  `timedofa` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `productcategory`
--

INSERT INTO `productcategory` (`id`, `cname`, `user_namel`, `timedofa`) VALUES
(1, 'هينو', '', '2019-04-13 22:51:07'),
(2, 'بدفورد', '', '2019-04-13 22:51:07'),
(3, 'تايوتا', '', '2019-04-13 22:51:07'),
(4, 'فلاتر', '', '2019-04-13 22:51:07'),
(5, 'بلالي', '', '2019-04-13 22:51:07'),
(6, 'أليات', '', '2019-04-13 22:51:07'),
(7, 'معدات ورش', '', '2019-04-13 22:51:07'),
(8, 'مسامير', '', '2019-04-13 22:51:07'),
(9, 'سيور', '', '2019-04-13 22:51:07'),
(10, 'زيوت و شحوم', '', '2019-04-13 22:51:07'),
(11, 'لساتك و انابيب', '', '2019-04-13 22:51:07'),
(12, 'بطاريات', '', '2019-04-13 22:51:07'),
(13, 'اسبيرات غربال', '', '2019-04-13 22:51:07'),
(14, 'نيسان ', '', '2019-04-13 22:51:07'),
(15, 'وابورات صيني', '', '2019-04-13 22:51:07');

-- --------------------------------------------------------

--
-- Table structure for table `productname`
--

CREATE TABLE `productname` (
  `id` bigint(50) NOT NULL,
  `pname` varchar(50) NOT NULL,
  `user_namel` varchar(50) NOT NULL,
  `timedofa` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `productname`
--

INSERT INTO `productname` (`id`, `pname`, `user_namel`, `timedofa`) VALUES
(1, 'وش راس', '', '2019-04-13 22:56:04'),
(2, 'fox 40', '', '2019-04-13 22:56:04');

-- --------------------------------------------------------

--
-- Table structure for table `productprice`
--

CREATE TABLE `productprice` (
  `id` bigint(50) NOT NULL,
  `idprod` bigint(50) NOT NULL,
  `pricein` double(50,2) NOT NULL,
  `pricetobesold` double(50,2) NOT NULL,
  `active` int(1) NOT NULL,
  `cataid` bigint(50) NOT NULL,
  `user_namel` varchar(50) NOT NULL,
  `timedofa` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `productprice`
--

INSERT INTO `productprice` (`id`, `idprod`, `pricein`, `pricetobesold`, `active`, `cataid`, `user_namel`, `timedofa`) VALUES
(5, 1, 200.00, 300.00, 1, 3, ' ', '2019-04-14 10:41:38'),
(6, 2, 100.00, 200.00, 1, 10, ' ', '2019-04-14 10:41:38');

-- --------------------------------------------------------

--
-- Table structure for table `productquantit`
--

CREATE TABLE `productquantit` (
  `id` bigint(50) NOT NULL,
  `idprod` bigint(50) NOT NULL,
  `numberin` bigint(50) NOT NULL,
  `cataid` bigint(50) NOT NULL,
  `user_namel` varchar(50) NOT NULL,
  `timedofa` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `productquantit`
--

INSERT INTO `productquantit` (`id`, `idprod`, `numberin`, `cataid`, `user_namel`, `timedofa`) VALUES
(1, 1, 47, 3, ' ', '2019-04-14 10:43:09'),
(2, 2, 50, 10, ' ', '2019-04-14 10:43:09');

-- --------------------------------------------------------

--
-- Table structure for table `productsells`
--

CREATE TABLE `productsells` (
  `id` bigint(50) NOT NULL,
  `idprod` bigint(50) NOT NULL,
  `cataid` bigint(50) NOT NULL,
  `pricesold` double(50,2) NOT NULL,
  `quntity` bigint(25) NOT NULL,
  `orderno` bigint(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `productsellstemp`
--

CREATE TABLE `productsellstemp` (
  `id` bigint(50) NOT NULL,
  `idprod` bigint(50) NOT NULL,
  `cataid` bigint(50) NOT NULL,
  `pricesold` double(50,2) NOT NULL,
  `datesold` datetime NOT NULL,
  `quntity` bigint(25) NOT NULL,
  `customername` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accountp`
--
ALTER TABLE `accountp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manfactuer`
--
ALTER TABLE `manfactuer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manfactuerr`
--
ALTER TABLE `manfactuerr`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`M_id`);

--
-- Indexes for table `ordercount`
--
ALTER TABLE `ordercount`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orderdisanddate`
--
ALTER TABLE `orderdisanddate`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `productcategory`
--
ALTER TABLE `productcategory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `productname`
--
ALTER TABLE `productname`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `productprice`
--
ALTER TABLE `productprice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `productquantit`
--
ALTER TABLE `productquantit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `productsells`
--
ALTER TABLE `productsells`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `productsellstemp`
--
ALTER TABLE `productsellstemp`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accountp`
--
ALTER TABLE `accountp`
  MODIFY `id` bigint(50) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `manfactuer`
--
ALTER TABLE `manfactuer`
  MODIFY `id` bigint(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `manfactuerr`
--
ALTER TABLE `manfactuerr`
  MODIFY `id` bigint(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `M_id` bigint(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `ordercount`
--
ALTER TABLE `ordercount`
  MODIFY `id` bigint(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `orderdisanddate`
--
ALTER TABLE `orderdisanddate`
  MODIFY `id` bigint(50) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `productcategory`
--
ALTER TABLE `productcategory`
  MODIFY `id` bigint(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
--
-- AUTO_INCREMENT for table `productname`
--
ALTER TABLE `productname`
  MODIFY `id` bigint(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `productprice`
--
ALTER TABLE `productprice`
  MODIFY `id` bigint(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `productquantit`
--
ALTER TABLE `productquantit`
  MODIFY `id` bigint(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `productsells`
--
ALTER TABLE `productsells`
  MODIFY `id` bigint(50) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `productsellstemp`
--
ALTER TABLE `productsellstemp`
  MODIFY `id` bigint(50) NOT NULL AUTO_INCREMENT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
