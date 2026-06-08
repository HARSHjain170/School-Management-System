-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 29, 2020 at 08:49 AM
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
-- Database: `lmn`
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
(1, 'it so easy ', '2000-03-01', 3),
(2, 'it so easy ', '2000-03-01', 3);

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `msg` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`name`, `email`, `msg`) VALUES
('Name', 'meetkhalas9726@gmai.com', '0'),
('meet', 'meetkhalas9726@gmai.com', '0'),
('meet', 'meetkhalas9726@gmai.com', '0'),
('meet', 'meetkhalas9726@gmai.com', '0'),
('meet', 'meetkhalas9726@gmai.com', '0'),
('kinjal', 'meet@gmail.com', '0'),
('kinjal', 'meet@gmail.com', '0'),
('kinjal', 'meet@gmail.com', '0'),
('kinjal', 'meet@gmail.com', ''),
('kinjal', 'meet@gmail.com', ''),
('kinjal', 'meet@gmail.com', ''),
('kinjal', 'meet@gmail.com', '');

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
(11, 'garba', '23 march ', 'IMG_20190905_181901.jpg', '2024-05-04', 'approve'),
(12, 'Signature', 'Signature day was celebrated by Anand Niketan. Student are participate in many events. Signature day is one of those events.', 'signature day.jpg', '2020-06-01', 'approve'),
(13, 'Treditional Day', 'Traditional Day is celebrated by the students.Every Student were in traditional like boys in Kurtas and Girls wear Saari or any Kurti.', 'treditional day 1.jpg', '2020-07-01', 'approve'),
(14, 'Indoor Game Compition', 'Indoor game compition was held at Anand Niketan. Students were very excited to play games like table tennis, chess, Carom and Many More Games.', 'indoore games.jpg', '2020-08-01', 'approve'),
(15, 'Quiz Compitition', 'Students of Anand Niketan were participate in Quiz compitition which is held at Chimanbhai Patel Institute of Computer Applications. Our stutends got second rank in this Compitition.', 'IMG-20200130-WA0000.jpg', '2020-08-01', 'approve');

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
(1, 'meet', 'meet@gmail.com', 9726278776, '1990-01-01', 'B.ed,M.ed,B.Tech', 'Shivranjani society, Satelite, Ahmedabad-15', 'Ahmedabad', 'Gujarat', 'Maths,Science,English', 'meet.jpg', 'meet123', 'unblock'),
(10, 'Prerak Lohia', 'LohiaPrerak@gmail.com', 9874563210, '1990-01-01', 'B.Ed,M.Ed', '2150 Satyam Soc, Opp Maninagar Railway Station, Maninagar East.', 'Ahmedabad', 'Gujarat', 'c,c++,html,java,php,.net,python', 'FB_IMG_14356339184828455.jpg', 'prerak123', 'unblock'),
(11, 'chirag ', 'chirag@gmail.com', 4567891230, '1980-10-11', 'B.ed', 'Maninagar ', 'Ahmedabad', 'Gujarat', 'Hindi,Gujrati', 'FB_IMG_14356339000007923.jpg', 'chirag123', 'unblock'),
(13, 'dharmesh', 'dharmesh@gmail.co', 9736457665, '1991-04-03', 'gredguate', 'OPP-LOTUS HIGH SCHOOL  ISANPUR', 'ahmedabad', 'Gujarat', 'c,java', 'WIN_20190624_09_56_20_Pro.jpg', 'dharmesh@123', 'unblock'),
(14, 'ravi', 'ravi@gmail.com', 1234567891, '1776-03-03', 'gredguate,m.ed', 'OPP-LOTUS HIGH SCHOOL  ISANPUR', 'ahmedabad', 'Gujarat', '', 'WIN_20190808_12_08_40_Pro.jpg', 'ravi123', 'unblock'),
(15, 'riya', 'riya@gmail.com', 1234567891, '2018-01-02', 'gredguate,b.tech,m.tech', 'OPP-LOTUS HIGH SCHOOL  ISANPUR', 'ahmedabad', 'Gujarat', 'c++,javascript', 'WIN_20200304_19_01_48_Pro.jpg', 'meetriya', 'unblock'),
(16, 'ramesh', 'ramesh@gmail.com', 1234567891, '1978-02-12', 'b.tech', 'maninager ,ahmedabad', 'ahmedabad', 'gujrat', 'c++', 'WIN_20190820_18_50_32_Pro (2).jpg', 'ramesh123', 'unblock');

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
(1, 'akfhasklfhalf ', 'asfhalksf alsf ', '2020-02-11'),
(2, 'Improved', 'Improve karoo bhaiii!!!', '2020-02-01'),
(3, 'Wonderful Site', 'Only thing i need is... Chat... ', '2020-02-07'),
(4, 'Gallarey', 'GOod Function in this school and so exited to unother function will come soon..', '2020-02-25');

-- --------------------------------------------------------

--
-- Table structure for table `forgot_pass`
--

CREATE TABLE `forgot_pass` (
  `email` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
(6, 'event', '2016-01-08-12-30-02-511.jpg'),
(7, 'Education Campus', 'education campus.jpg'),
(8, 'Campus\r\n', 'campus.jpg'),
(9, 'Our Student', 'g9.jpg'),
(10, 'Birthday Boy', 'WIN_20190821_12_40_18_Pro.jpg');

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
(1, 'New', 'New', 'MATHS', '1', 'approve'),
(13, 'Sem 2', 'DBA ', 'MATHS', '1', 'approve'),
(14, 'New 1', 'This is a new file', 'Parvez R Memon_Profile - Copy (2).pdf', '1', 'approve'),
(15, 'Sem 2', 'Sem 2', 'Sem 2.pdf', '2', 'approve'),
(16, 'Ekk aur ', 'Sem 2', 'Sem 2 - Copy.pdf', '2', 'approve'),
(17, 'Sem 2', 'abbey', '', '2', 'approve'),
(18, 'Semester 1', 'SCIENCE_Material', '', '', 'approve'),
(19, 'Sem 1', 'GUJRATI', '', '', 'approve'),
(20, 'Sem 2', 'MATHS', '', '2', 'approve'),
(21, 'Maths', 'maths matireal', 'C:\\xampp\\htdocs\\school\\Faculty\\image\\download.jpg', '2', 'approve'),
(22, 'Hindi', 'chapter1', 'my name.pdf', '1', 'approve'),
(23, 'ai', 'think ', 'Ai.pdf', '1', 'approve');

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
(9, 'final Examf', 'enter 11:15 to 3:50', '2024-05-04', 'disapprove'),
(11, 'Exam Date', '10April 2017 of sem-6\r\n', '2017-03-28', 'disapprove'),
(16, 'klll', '', '2017-04-19', 'approve'),
(17, 'Practical Exam', 'Pay feess.... mf ', '2017-04-06', 'approve');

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
  `state` varchar(20) NOT NULL,
  `photo` varchar(200) NOT NULL,
  `pass` varchar(20) NOT NULL,
  `status` enum('block','unblock') NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `par_reg`
--

INSERT INTO `par_reg` (`pid`, `name`, `email`, `contact`, `address`, `city`, `state`, `photo`, `pass`, `status`, `date`) VALUES
(1, 'meet', 'rutva@gmail.com', 1234567891, 'maninager', 'ahmedabad', 'gujrat', 'WIN_20200304_19_01_47_Pro.jpg', 'meet123', 'block', '1978-01-02'),
(2, 'parth', 'parth@gmail.com', 1234567891, 'sejalpark,ahmedabad', 'ahmedabad', 'gujarat', 'CFUP1253[1].JPG', 'parth123', 'block', '1980-01-02');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `e_add` varchar(45) NOT NULL,
  `f_name` varchar(25) NOT NULL,
  `std` int(22) NOT NULL,
  `noc` text NOT NULL,
  `cn` int(16) NOT NULL,
  `ex` int(5) NOT NULL,
  `cvn` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`e_add`, `f_name`, `std`, `noc`, `cn`, `ex`, `cvn`) VALUES
('', '', 0, '', 0, 0, 0),
('', '', 0, '', 0, 0, 0),
('meet@gmail.com', 'meet khalas', 12, 'bank of baroda', 1234567890, 62020, 232),
('meet@gmail.com', 'meet khalas', 12, 'bank of baroda', 1234567890, 62020, 232);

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
(2, 'What is HTML', '2017-04-02', 'approve'),
(3, 'how to solve a mathematical sum easiliy', '2000-03-01', 'approve'),
(4, 'please uploade a maths metirial.', '2020-10-02', 'approve');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `name` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Contect` int(10) NOT NULL,
  `Date of Birth` int(7) NOT NULL,
  `Enrollment Number` int(200) NOT NULL,
  `Address` varchar(200) NOT NULL,
  `City` varchar(30) NOT NULL,
  `State` varchar(30) NOT NULL,
  `About` varchar(30) NOT NULL,
  `Password` varchar(10) NOT NULL,
  `Re-Enter Password` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
  `sem` varchar(10) NOT NULL,
  `photo` varchar(200) NOT NULL,
  `about` text NOT NULL,
  `pass` varchar(20) NOT NULL,
  `status` enum('block','unblock') NOT NULL DEFAULT 'block'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stu_reg`
--

INSERT INTO `stu_reg` (`sid`, `name`, `email`, `contact`, `date`, `en_no`, `address`, `city`, `state`, `sem`, `photo`, `about`, `pass`, `status`) VALUES
(18, 'chirag', 'chirag@gmail.com', 7891234560, '1996-11-01', 'ABC123456AS', 'ShrinandNagar Vejalpur', 'Ahmedabad', 'Gujarat', 'sem 1', 'don1v.jpg', 'I have some hair.', 'chirag123', 'block'),
(19, 'prerak', 'prerak@gmail.com', 4569631470, '1996-07-12', 'ABC124568AHD', 'Ghatlodiya Ahemdabad', 'Ahmedabad', 'Gujarat', 'sem 2', '_0024587.jpg', 'I like to design a websites.\r\n', 'prerak123', 'block'),
(20, 'meet', 'meetkhalas9726@icloud.com', 9726278776, '2000-08-01', '1', '12  a ,sejal park soc,near amartham flat ,isanpur,ahmedabad.', 'ahmedabad', 'gujrat', 'sem 2', 'c1.jpg', 'thanks', 'meetrutva', 'block'),
(21, 'nilesh', 'nilesh@gmail.com', 9873453765, '1991-03-02', 'ABCDEF123GHI', 'setelite,ahmedabad', 'ahmedabad', 'gujrat', '', 'WIN_20190808_12_07_59_Pro.jpg', 'thank you for registeration', 'nilesh@123', 'block'),
(22, 'nilesh', 'nilesh@gmail.com', 1234567890, '1976-05-02', 'ABCDFER2345HJYI', 'jdd feifefn efneufh', 'ahmedabad', 'gujrat', '', 'WIN_20190821_12_40_18_Pro.jpg', 'thank you ', 'nilesh123', 'block'),
(23, 'ravi', 'ravi@gmail.com', 1234567891, '2020-03-03', '11ccw', 'aswret yr ', 'ahmedabad', 'gujrat', '', 'WIN_20190808_12_08_19_Pro.jpg', 'thank you', 'ravi123', 'block'),
(24, 'rutva', 'rutva@123', 1234567891, '1989-02-11', '', 'jetalput,ahmedabad', 'ahmedabad', 'gujarat', '', 'WIN_20190820_18_50_32_Pro.jpg', '', 'rutva123', 'block');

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
  MODIFY `eid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `fac_reg`
--
ALTER TABLE `fac_reg`
  MODIFY `fid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `fb_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `g_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `aid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `material`
--
ALTER TABLE `material`
  MODIFY `mid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `notice`
--
ALTER TABLE `notice`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `par_reg`
--
ALTER TABLE `par_reg`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
  MODIFY `qid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `stu_reg`
--
ALTER TABLE `stu_reg`
  MODIFY `sid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `user_login`
--
ALTER TABLE `user_login`
  MODIFY `aid` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
