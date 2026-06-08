-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 29, 2020 at 08:27 AM
-- Server version: 10.1.29-MariaDB
-- PHP Version: 7.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sms11`
--

-- --------------------------------------------------------

--
-- Table structure for table `ans_que`
--

CREATE TABLE `ans_que` (
  `ans_id` int(11) NOT NULL,
  `ans_des` text NOT NULL,
  `date` date NOT NULL,
  `qid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ans_que`
--

INSERT INTO `ans_que` (`ans_id`, `ans_des`, `date`, `qid`) VALUES
(1, 'PHP stands for Hyper Text Preprocessor.\r\nBefore it was known as Personal Home Page.', '2017-04-02', 1),
(2, 'HTML stands for Hyper Text Markup Language.\r\nIt is a scripting laguage which can be used as a designing page.', '2017-04-02', 2);

-- --------------------------------------------------------

--
-- Table structure for table `contect`
--

CREATE TABLE `contect` (
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `contect`
--

INSERT INTO `contect` (`name`, `email`, `message`) VALUES
('meet', 'meetkhalas9726@gmai.com', '');

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `eid` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `msg` varchar(500) NOT NULL,
  `photo` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `status` enum('approve','disapprove') NOT NULL DEFAULT 'approve'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`eid`, `title`, `msg`, `photo`, `date`, `status`) VALUES
(12, 'signature day', 'qw,ndekjaw', '002.jpg', '2020-03-20', 'approve'),
(13, 'father day', 'father', 'pexels-photo-348323.jpeg', '2020-04-18', 'approve'),
(14, 'Rathyatra', 'Fetstival ', '004.jpg', '2020-06-23', 'approve');

-- --------------------------------------------------------

--
-- Table structure for table `fac_blog`
--

CREATE TABLE `fac_blog` (
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Subject` text NOT NULL,
  `Message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `fac_reg`
--

CREATE TABLE `fac_reg` (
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
  `password` varchar(100) NOT NULL,
  `status` enum('block','unblock') NOT NULL DEFAULT 'unblock'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `fac_reg`
--

INSERT INTO `fac_reg` (`fid`, `name`, `email`, `contact`, `date`, `qual`, `address`, `city`, `state`, `skills`, `photo`, `password`, `status`) VALUES
(1, 'aekta kapoor', 'aektakapoor2121@gmail.com', 1234568, '1990-01-01', 'B.EI.ED', 'Jivraj Park Society, Opp Jivraj Mehta Hospital, Vejalpur.', 'Ahmedabad', 'Gujarat', 'maths,science', 'FB_IMG_14356338813460310.jpg', 'priyanka@123', 'unblock'),
(2, 'neha patel', 'vaghelasejal@gmail.com', 9874563210, '1990-01-01', 'D.E.C.ED', '2150 Satyam Soc, Opp Maninagar Railway Station, Maninagar East.', 'Ahmedabad', 'Gujarat', 'maths,hindi', 'FB_IMG_14356339184828455.jpg', 'sejal@123', 'unblock'),
(3, 'janki rana', 'janki@gmail.com', 4567891230, '1980-10-11', 'NET', 'Maninagar ', 'Ahmedabad', 'Gujarat', 'computer,account,state', 'FB_IMG_14356339000007923.jpg', 'ivdhi@123', 'unblock'),
(12, 'Janki ', 'janki@gmail.com', 7894561230, '1990-01-01', 'M.ED', 'Shivranjani society, Satelite, Ahmedabad-15', 'Ahmedabad', 'Gujarat', 'economics,B.A', '1618252_240134019514274_6797160354960179914_o.jpg', 'janki@123', 'unblock'),
(13, 'Meet', 'meetkhalas9726@gmai.com', 9726278776, '2000-02-01', 'b.ed,b.tech', 'OPP-LOTUS HIGH SCHOOL  ISANPUR', 'ahmedabad', 'Gujarat', 'javascript,php', 'Sketch.png', 'meet123', 'unblock');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `fb_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `msg` varchar(500) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`fb_id`, `title`, `msg`, `date`) VALUES
(1, 'akfhasklfhalf ', 'asfhalksf alsf ', '1996-07-11'),
(2, 'Improved', 'Improve karoo bhaiii!!!', '2017-12-01'),
(3, 'Wonderful Site', 'Only thing i need is... Chat... ', '2017-03-31');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `g_id` int(11) NOT NULL,
  `des` varchar(200) NOT NULL,
  `photo` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`g_id`, `des`, `photo`) VALUES
(1, 'THik hai', '20141118_162105.jpg'),
(2, 'Dusraa', '20141118_133312.jpg'),
(3, 'tisraaaa', '20141204_120631.jpg'),
(4, 'Chothe pe chothaaa', '20141120_161404.jpg'),
(5, 'Our first groupday', 'IMG_4279.JPG'),
(6, 'event', '2016-01-08-12-30-02-511.jpg'),
(7, 'Covid-19', '003.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `aid` int(11) NOT NULL,
  `unm` varchar(50) NOT NULL,
  `pass` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`aid`, `unm`, `pass`) VALUES
(1, 'meet', 'meet123'),
(2, 'prerak', 'prerak123'),
(3, 'chirag', 'chirag123');

-- --------------------------------------------------------

--
-- Table structure for table `material`
--

CREATE TABLE `material` (
  `mid` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `des` varchar(500) NOT NULL,
  `file` varchar(200) NOT NULL,
  `semester` varchar(20) NOT NULL,
  `status` enum('approve','disapprove') NOT NULL DEFAULT 'approve'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `material`
--

INSERT INTO `material` (`mid`, `title`, `des`, `file`, `semester`, `status`) VALUES
(12, 'New', 'New', 'Parvez R Memon_Profile - Copy - Copy - Copy.pdf', '1', 'disapprove'),
(13, 'Sem 2', 'DBA ', 'Parvez R Memon_Profile - Copy - Copy - Copy (2).pdf', '1', 'approve'),
(14, 'New 1', 'This is a new file', 'Parvez R Memon_Profile - Copy (2).pdf', '1', 'approve'),
(15, 'Sem 2', 'Sem 2', 'Sem 2.pdf', '2', 'disapprove'),
(16, 'Ekk aur ', 'Sem 2', 'Sem 2 - Copy.pdf', '2', 'approve'),
(17, 'Sem 3', 'abbey', 'Sem 3.pdf', '3', 'approve'),
(18, 'Semester 4', 'DBA_Material', 'Sem 4.pdf', '4', 'approve'),
(19, 'Sem 5', 'IS Codes', 'IS.pdf', '5', 'approve'),
(20, 'Sem 6', 'PHP', 'PHP.pdf', '6', 'disapprove'),
(21, 'standard 11', 'new', '2248672.pdf', 'as', 'disapprove');

-- --------------------------------------------------------

--
-- Table structure for table `notice`
--

CREATE TABLE `notice` (
  `nid` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `msg` varchar(500) NOT NULL,
  `date` date NOT NULL,
  `status` enum('approve','disapprove') NOT NULL DEFAULT 'approve'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `notice`
--

INSERT INTO `notice` (`nid`, `title`, `msg`, `date`, `status`) VALUES
(9, 'pulzze Game', 'At Anand Niketan School Satelite.', '2017-11-04', 'disapprove'),
(11, 'Exam Date', '10April 2017 of sem-6\r\n', '2017-03-28', 'disapprove'),
(16, 'klll', '', '2017-04-19', 'approve'),
(17, 'Practical Exam', 'Pay feess.... mf ', '2017-04-06', 'approve'),
(18, 'Exam Pospon', 'exam are not consider', '2020-01-06', 'approve');

-- --------------------------------------------------------

--
-- Table structure for table `par_reg`
--

CREATE TABLE `par_reg` (
  `pid` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` bigint(10) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(20) NOT NULL,
  `state` varchar(50) NOT NULL,
  `photo` varchar(200) NOT NULL,
  `pass` varchar(20) NOT NULL,
  `status` enum('block','unblock') NOT NULL DEFAULT 'block',
  `date` date NOT NULL,
  `que` varchar(255) NOT NULL,
  `ans` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `par_reg`
--

INSERT INTO `par_reg` (`pid`, `name`, `email`, `contact`, `address`, `city`, `state`, `photo`, `pass`, `status`, `date`, `que`, `ans`) VALUES
(1, 'meet khalas', 'meetkhalas9726@icloud.com', 6565656565, 'Fatehwadi Sarkhej Road', 'Ahmedabad', 'Gujarat', 'sha7v.jpg', 'meet123', 'block', '0000-00-00', '', ''),
(2, 'karthik nair', 'nair@gmail.com', 7891234560, 'ShrinandNagar Vejalpur', 'Ahmedabad', 'Gujarat', 'don1v.jpg', 'nair@123', 'block', '0000-00-00', '', ''),
(3, 'Jay Panchal', 'jay@gmail.com', 4569631470, 'Ghatlodiya Ahemdabad', 'Ahmedabad', 'Gujarat', '_0024587.jpg', 'jay123', 'block', '0000-00-00', '', ''),
(4, 'lohia prerak', 'lohia@gmail.com', 887796785, 'klFJKSDFNKJ', 'Abad', 'guj', 'w2.jpg', 'lohia025', 'block', '0000-00-00', '', ''),
(5, 'Meet', 'meetkhalas9726@gmai.com', 64666565656, 'OPP-LOTUS HIGH SCHOOL  ISANPUR', 'Not Applicable / NA', 'Gujarat', '94290275_663731630869199_1519296027570470912_n.jpg', 'meetrutva', 'block', '1111-05-02', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

CREATE TABLE `question` (
  `qid` int(11) NOT NULL,
  `des` varchar(500) NOT NULL,
  `date` date NOT NULL,
  `status` enum('approve','disapprove') NOT NULL DEFAULT 'approve'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`qid`, `des`, `date`, `status`) VALUES
(1, 'What is PHP ?', '2017-04-02', 'approve'),
(2, 'What is HTML', '2017-04-02', 'approve');

-- --------------------------------------------------------

--
-- Table structure for table `stu_reg`
--

CREATE TABLE `stu_reg` (
  `sid` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` bigint(10) NOT NULL,
  `date` date NOT NULL,
  `en_no` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(20) NOT NULL,
  `state` varchar(50) NOT NULL,
  `std` varchar(10) NOT NULL,
  `photo` varchar(200) NOT NULL,
  `about` text NOT NULL,
  `pass` varchar(20) NOT NULL,
  `status` enum('block','unblock') NOT NULL DEFAULT 'block'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stu_reg`
--

INSERT INTO `stu_reg` (`sid`, `name`, `email`, `contact`, `date`, `en_no`, `address`, `city`, `state`, `std`, `photo`, `about`, `pass`, `status`) VALUES
(1, 'prerak', 'prerak.lohia@gmail.com', 7894561230, '1997-07-07', 'ABC123456AS', 'Fatehwadi Sarkhej Road.', 'Ahmedabad', 'Gujarat', 'std6', 'MHN5.JPG', 'I like to eat food and Do work out two times a day.', 'aasif@123', 'block'),
(18, 'karthik nair', 'nair@gmail.com', 7891234560, '1996-11-01', 'ABC123456AS', 'ShrinandNagar Vejalpur', 'Ahmedabad', 'Gujarat', 'std 5', 'don1v.jpg', 'I have some hair.', 'nair@123', 'block'),
(19, 'Jay Panchal', 'jay@gmail.com', 4569631470, '1996-07-12', 'ABC124568AHD', 'Ghatlodiya Ahemdabad', 'Ahmedabad', 'Gujarat', 'std 11', '_0024587.jpg', 'I like to design a websites.\r\n', 'jay123', 'block');

-- --------------------------------------------------------

--
-- Table structure for table `user_login`
--

CREATE TABLE `user_login` (
  `aid` int(11) NOT NULL,
  `unm` varchar(50) NOT NULL,
  `pass` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ans_que`
--
ALTER TABLE `ans_que`
  ADD PRIMARY KEY (`ans_id`);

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
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`g_id`);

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
-- Indexes for table `par_reg`
--
ALTER TABLE `par_reg`
  ADD PRIMARY KEY (`pid`);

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
-- Indexes for table `user_login`
--
ALTER TABLE `user_login`
  ADD PRIMARY KEY (`aid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ans_que`
--
ALTER TABLE `ans_que`
  MODIFY `ans_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
  MODIFY `eid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `fac_reg`
--
ALTER TABLE `fac_reg`
  MODIFY `fid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `fb_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `g_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `aid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `material`
--
ALTER TABLE `material`
  MODIFY `mid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `notice`
--
ALTER TABLE `notice`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `par_reg`
--
ALTER TABLE `par_reg`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
  MODIFY `qid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `stu_reg`
--
ALTER TABLE `stu_reg`
  MODIFY `sid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `user_login`
--
ALTER TABLE `user_login`
  MODIFY `aid` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
