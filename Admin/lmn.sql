-- phpMyAdmin SQL Dump
-- version 4.2.11
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Feb 08, 2017 at 03:53 PM
-- Server version: 5.6.21
-- PHP Version: 5.6.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `lmn`
--

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE IF NOT EXISTS `event` (
`eid` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `msg` varchar(500) NOT NULL,
  `photo` varchar(100) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`eid`, `title`, `msg`, `photo`, `date`) VALUES
(1, 'Quiz Compitition', 'Held at CPI', '10414881_741687375986520_8148591057871046584_n.jpg', '1996-03-02');

-- --------------------------------------------------------

--
-- Table structure for table `fac_reg`
--

CREATE TABLE IF NOT EXISTS `fac_reg` (
`fid` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` bigint(10) NOT NULL,
  `date` date NOT NULL,
  `qual` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `skills` varchar(100) NOT NULL,
  `photo` varchar(200) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `fac_reg`
--

INSERT INTO `fac_reg` (`fid`, `name`, `email`, `contact`, `date`, `qual`, `address`, `city`, `state`, `skills`, `photo`, `password`) VALUES
(8, 'Saleha Mansuri', 'saleha123@gmail.com', 9898421626, '0000-00-00', 'bca,bsc.it,msc.it', 'fatehwadi', 'Ahmedabad', 'Gujarat', 'c,c++,html,php,.net', 'WP_Ironman-2560x1440_00000.jpg', 'salu123'),
(9, 'Ayaz Mansuri', 'ayaz123@gmail.com', 1234567890, '0000-00-00', 'bca,msc.it,msc.it', 'Fatehwadi', 'Ahmedabad', 'Gujarat', 'c,javascript,.net,python', 'WP_Cracked_Clown-2560x1440_00000.jpg', 'Ayaz123'),
(10, 'Khushnuma Mansuri', 'khusu@gmail.com', 4567891230, '0000-00-00', 'bca,bsc.it,b.tech', 'Sarkhej', 'Ahmedabad', 'maharashtra', 'c,php,python', 'WP_Mystic_Master-2560x1440_00000.jpg', 'khushu123'),
(11, 'Shaikh Aasif', 'aasif123@gmail.com', 8238535496, '1996-07-11', 'bca,mca', 'Sonal Cinema', 'Surat', 'Up', 'c,javascript,.net,python', 'WP_Gothams_Champion-2560x1440_00000.jpg', 'Aasif123');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE IF NOT EXISTS `feedback` (
`fb_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `msg` varchar(500) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`fb_id`, `title`, `msg`, `date`) VALUES
(1, 'akfhasklfhalf ', 'asfhalksf alsf ', '1996-07-11'),
(2, 'Improved', 'Improve karoo bhaiii!!!', '2017-12-01');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE IF NOT EXISTS `login` (
`aid` int(11) NOT NULL,
  `unm` varchar(50) NOT NULL,
  `pass` varchar(20) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`aid`, `unm`, `pass`) VALUES
(1, 'Anzer Mansuri', 'ajju123'),
(2, 'Parvez Memon', 'memon123'),
(3, 'Yatri Rathod', 'rathod123'),
(4, 'Dhara Patel', 'patel123'),
(5, 'Madhuri Mhavarkar', 'madhu123'),
(6, 'Geeta ', 'geet123');

-- --------------------------------------------------------

--
-- Table structure for table `material`
--

CREATE TABLE IF NOT EXISTS `material` (
`mid` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `des` varchar(500) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `material`
--

INSERT INTO `material` (`mid`, `title`, `des`) VALUES
(1, 'Anzer Mansuri', 'My name is anzer mansuri');

-- --------------------------------------------------------

--
-- Table structure for table `notice`
--

CREATE TABLE IF NOT EXISTS `notice` (
`nid` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `msg` varchar(500) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `notice`
--

INSERT INTO `notice` (`nid`, `title`, `msg`, `date`) VALUES
(1, 'Quiz Compitition', 'Quiz Compitition', '2016-07-02'),
(2, 'Fee Payment', 'The last date of pay the fees is 14th of Feb 2017', '2016-02-08');

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

CREATE TABLE IF NOT EXISTS `question` (
`qid` int(11) NOT NULL,
  `des` varchar(500) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`qid`, `des`, `date`) VALUES
(1, 'What is php ?', '2016-02-08'),
(2, 'What is php ?', '2016-02-08'),
(3, 'What is php ?', '2016-02-08');

-- --------------------------------------------------------

--
-- Table structure for table `stu_reg`
--

CREATE TABLE IF NOT EXISTS `stu_reg` (
`sid` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` bigint(10) NOT NULL,
  `date` date NOT NULL,
  `en_no` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(20) NOT NULL,
  `state` varchar(50) NOT NULL,
  `sem` varchar(10) NOT NULL,
  `photo` varchar(200) NOT NULL,
  `about` text NOT NULL,
  `pass` varchar(20) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stu_reg`
--

INSERT INTO `stu_reg` (`sid`, `name`, `email`, `contact`, `date`, `en_no`, `address`, `city`, `state`, `sem`, `photo`, `about`, `pass`) VALUES
(3, 'madhuri', 'madhu123@gmail.com', 7894561230, '0000-00-00', 'ABC123456AS', 'Hatkeshwar', 'Adalaj', 'Bihar', 'sem 2', 'WP_Last_Son-2560x1440_00000.jpg', 'Simple popatt', 'madhu123'),
(4, 'Krutika Gohel', 'gohelkruti123@gmail.com', 1234567890, '2016-11-06', 'ABC12345678AH', 'maninagar', 'Ahmedabad', 'Gujarat', 'sem 5', 'IMG_20170203_174812.jpg', 'I like to live quite', 'krutika123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `event`
--
ALTER TABLE `event`
 ADD PRIMARY KEY (`eid`);

--
-- Indexes for table `fac_reg`
--
ALTER TABLE `fac_reg`
 ADD PRIMARY KEY (`fid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
 ADD PRIMARY KEY (`fb_id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
 ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `material`
--
ALTER TABLE `material`
 ADD PRIMARY KEY (`mid`);

--
-- Indexes for table `notice`
--
ALTER TABLE `notice`
 ADD PRIMARY KEY (`nid`);

--
-- Indexes for table `question`
--
ALTER TABLE `question`
 ADD PRIMARY KEY (`qid`);

--
-- Indexes for table `stu_reg`
--
ALTER TABLE `stu_reg`
 ADD PRIMARY KEY (`sid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
MODIFY `eid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `fac_reg`
--
ALTER TABLE `fac_reg`
MODIFY `fid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=12;
--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
MODIFY `fb_id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
MODIFY `aid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `material`
--
ALTER TABLE `material`
MODIFY `mid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `notice`
--
ALTER TABLE `notice`
MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
MODIFY `qid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `stu_reg`
--
ALTER TABLE `stu_reg`
MODIFY `sid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
