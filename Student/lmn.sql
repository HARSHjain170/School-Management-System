-- phpMyAdmin SQL Dump
-- version 4.2.11
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Apr 02, 2017 at 02:51 PM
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
-- Table structure for table `ans_que`
--

CREATE TABLE IF NOT EXISTS `ans_que` (
`ans_id` int(11) NOT NULL,
  `ans_des` text NOT NULL,
  `date` date NOT NULL,
  `qid` int(11) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ans_que`
--

INSERT INTO `ans_que` (`ans_id`, `ans_des`, `date`, `qid`) VALUES
(1, 'PHP stands for Hyper Text Preprocessor.\r\nBefore it was known as Personal Home Page.', '2017-04-02', 1),
(2, 'HTML stands for Hyper Text Markup Language.\r\nIt is a scripting laguage which can be used as a designing page.', '2017-04-02', 2);

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE IF NOT EXISTS `event` (
`eid` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `msg` varchar(500) NOT NULL,
  `photo` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `status` enum('approve','disapprove') NOT NULL DEFAULT 'approve'
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`eid`, `title`, `msg`, `photo`, `date`, `status`) VALUES
(1, 'Signature Day', 'Signature day was celebrated by lokmanya college. Student are participate in many events. Signature day is one of those events.', '03  lamborghini-embolado [vikitech] .jpg', '2017-03-01', 'approve'),
(2, 'Traditional Day', 'Traditional Day is celebrated by the students.Every Student were in traditional like boys in Kurtas and Girls wear Saari or any Kurti.', '01  lamborghini-gallardo superleggera 03 [vikitech] .jpg', '2017-01-31', 'approve'),
(3, 'Indoor Game Compition', 'Indoor game compition was held at Lokmanya College. \r\nStudents were very excited to play games like table tennis, chess, Carom and Many More Games.', '05  lamborghini-reventon-roadster 04 [vikitech] .jpg', '2017-02-01', 'approve'),
(4, 'Quiz Compitition', 'Students of Lokmanya College were participate in Quiz compitition which is held at Chimanbhai Patel Institute of Computer Applications.\r\nOur stutends got second rank in this Compitition.', '07  lamborghini-gallardo 03 [vikitech] .jpg', '2017-02-15', 'approve'),
(5, 'Signature Day', 'Signature day was celebrated by lokmanya college. Student are participate in many events. Signature day is one of those events.', '08  lamborghini-gallardo superleggera 01 [vikitech] .jpg', '2017-02-12', 'approve'),
(6, 'Signature Day', 'Signature day was celebrated by lokmanya college. Student are participate in many events. Signature day is one of those events.', '08  lamborghini-gallardo superleggera 01 [vikitech] .jpg', '2017-02-12', 'approve'),
(7, 'Indoor Game Compition', 'Indoor game compition was held at Lokmanya College. Students were very excited to play games like table tennis, chess, Carom and Many More Games.', '11  lambo-murcielago 01 [vikitech] .jpg', '2017-04-02', 'approve'),
(8, 'Indoor Game Compition', 'Indoor game compition was held at Lokmanya College. \r\nStudents were very excited to play games like table tennis, chess, Carom and Many More Games.', '05  lamborghini-reventon-roadster 04 [vikitech] .jpg', '2017-02-01', 'approve'),
(9, 'Quiz Compitition', 'Students of Lokmanya College were participate in Quiz compitition which is held at Chimanbhai Patel Institute of Computer Applications.\r\nOur stutends got second rank in this Compitition.', '07  lamborghini-gallardo 03 [vikitech] .jpg', '2017-02-15', 'approve'),
(10, 'Signature Day', 'Signature day was celebrated by lokmanya college. Student are participate in many events. Signature day is one of those events.', '03  lamborghini-embolado [vikitech] .jpg', '2017-03-01', 'approve');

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
  `password` varchar(100) NOT NULL,
  `status` enum('block','unblock') NOT NULL DEFAULT 'unblock'
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `fac_reg`
--

INSERT INTO `fac_reg` (`fid`, `name`, `email`, `contact`, `date`, `qual`, `address`, `city`, `state`, `skills`, `photo`, `password`, `status`) VALUES
(9, 'Priyanka Mehta', 'priyankamehta2121@gmail.com', 1234568, '1990-01-01', 'b.tech,m.tech', 'Jivraj Park Society, Opp Jivraj Mehta Hospital, Vejalpur.', 'Ahmedabad', 'Gujarat', 'c,c++,html,javascript,java,.net', 'FB_IMG_14356338813460310.jpg', 'priyanka@123', 'unblock'),
(10, 'Sejal Vaghela', 'vaghelasejal@gmail.com', 9874563210, '1990-01-01', 'bca,mca', '2150 Satyam Soc, Opp Maninagar Railway Station, Maninagar East.', 'Ahmedabad', 'Gujarat', 'c,c++,html,java,php,.net,python', 'FB_IMG_14356339184828455.jpg', 'sejal@123', 'unblock'),
(11, 'Vidhi Patel', 'patevidhi@gmail.com', 4567891230, '1980-10-11', 'bca,mca', 'Maninagar ', 'Ahmedabad', 'Gujarat', 'c,html,javascript,.net,android', 'FB_IMG_14356339000007923.jpg', 'ivdhi@123', 'unblock'),
(12, 'Janki ', 'janki@gmail.com', 7894561230, '1990-01-01', 'bca,mca', 'Shivranjani society, Satelite, Ahmedabad-15', 'Ahmedabad', 'Gujarat', 'c,c++,php,python', '1618252_240134019514274_6797160354960179914_o.jpg', 'janki@123', 'unblock');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE IF NOT EXISTS `feedback` (
`fb_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `msg` varchar(500) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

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

CREATE TABLE IF NOT EXISTS `gallery` (
`g_id` int(11) NOT NULL,
  `des` varchar(200) NOT NULL,
  `photo` varchar(200) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`g_id`, `des`, `photo`) VALUES
(1, 'THik hai', '20141118_162105.jpg'),
(2, 'Dusraa', '20141118_133312.jpg'),
(3, 'tisraaaa', '20141204_120631.jpg'),
(4, 'Chothe pe chothaaa', '20141120_161404.jpg'),
(5, 'Our first groupday', 'IMG_4279.JPG'),
(6, 'event', '2016-01-08-12-30-02-511.jpg');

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
  `des` varchar(500) NOT NULL,
  `file` varchar(200) NOT NULL,
  `semester` varchar(20) NOT NULL,
  `status` enum('approve','disapprove') NOT NULL DEFAULT 'approve'
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `material`
--

INSERT INTO `material` (`mid`, `title`, `des`, `file`, `semester`, `status`) VALUES
(12, 'New', 'New', 'Parvez R Memon_Profile - Copy - Copy - Copy.pdf', '1', 'disapprove'),
(13, 'Sem 2', 'DBA ', 'Parvez R Memon_Profile - Copy - Copy - Copy (2).pdf', '1', 'approve'),
(14, 'New 1', 'This is a new file', 'Parvez R Memon_Profile - Copy (2).pdf', '1', 'approve'),
(15, 'Sem 2', 'Sem 2', 'Sem 2.pdf', '2', 'approve'),
(16, 'Ekk aur ', 'Sem 2', 'Sem 2 - Copy.pdf', '2', 'approve'),
(17, 'Sem 3', 'abbey', 'Sem 3.pdf', '3', 'approve'),
(18, 'Semester 4', 'DBA_Material', 'Sem 4.pdf', '4', 'approve'),
(19, 'Sem 5', 'IS Codes', 'IS.pdf', '5', 'approve'),
(20, 'Sem 6', 'PHP', 'PHP.pdf', '6', 'approve');

-- --------------------------------------------------------

--
-- Table structure for table `notice`
--

CREATE TABLE IF NOT EXISTS `notice` (
`nid` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `msg` varchar(500) NOT NULL,
  `date` date NOT NULL,
  `status` enum('approve','disapprove') NOT NULL DEFAULT 'approve'
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `notice`
--

INSERT INTO `notice` (`nid`, `title`, `msg`, `date`, `status`) VALUES
(9, 'pulzze Game', 'At L.J college Sarkhej', '2017-11-04', 'disapprove'),
(11, 'Exam Date', '10April 2017 of sem-6\r\n', '2017-03-28', 'disapprove'),
(16, 'klll', '', '2017-04-19', 'approve'),
(17, 'Practical Exam', 'Pay feess.... mf ', '2017-04-06', 'approve');

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

CREATE TABLE IF NOT EXISTS `question` (
`qid` int(11) NOT NULL,
  `des` varchar(500) NOT NULL,
  `date` date NOT NULL,
  `status` enum('approve','disapprove') NOT NULL DEFAULT 'approve'
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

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
  `pass` varchar(20) NOT NULL,
  `status` enum('block','unblock') NOT NULL DEFAULT 'block'
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stu_reg`
--

INSERT INTO `stu_reg` (`sid`, `name`, `email`, `contact`, `date`, `en_no`, `address`, `city`, `state`, `sem`, `photo`, `about`, `pass`, `status`) VALUES
(16, 'Aasif Shaikh', 'aasif@gmail.com', 7894561230, '1997-07-07', 'ABC123456AS', 'Fatehwadi Sarkhej Road.', 'Ahmedabad', 'Gujarat', 'sem 6', 'MHN5.JPG', 'I like to eat food and Do work out two times a day.', 'aasif@123', 'block'),
(17, 'Anzer Mansuri', 'ajju123@gmail.com', 9662852787, '1996-11-07', 'ABC12345678AH', 'Fatehwadi Sarkhej Road', 'Ahmedabad', 'Gujarat', 'sem 6', 'sha7v.jpg', 'I like to sing', 'ajju123', 'block'),
(18, 'karthik nair', 'nair@gmail.com', 7891234560, '1996-11-01', 'ABC123456AS', 'ShrinandNagar Vejalpur', 'Ahmedabad', 'Gujarat', 'sem 5', 'don1v.jpg', 'I have some hair.', 'nair@123', 'block'),
(19, 'Jay Panchal', 'jay@gmail.com', 4569631470, '1996-07-12', 'ABC124568AHD', 'Ghatlodiya Ahemdabad', 'Ahmedabad', 'Gujarat', 'sem 6', '_0024587.jpg', 'I like to design a websites.\r\n', 'jay123', 'block');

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
-- AUTO_INCREMENT for table `ans_que`
--
ALTER TABLE `ans_que`
MODIFY `ans_id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
MODIFY `eid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `fac_reg`
--
ALTER TABLE `fac_reg`
MODIFY `fid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
MODIFY `fb_id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
MODIFY `g_id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
MODIFY `aid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `material`
--
ALTER TABLE `material`
MODIFY `mid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=21;
--
-- AUTO_INCREMENT for table `notice`
--
ALTER TABLE `notice`
MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=18;
--
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
MODIFY `qid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `stu_reg`
--
ALTER TABLE `stu_reg`
MODIFY `sid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=20;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
