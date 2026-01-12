-- phpMyAdmin SQL Dump
-- version 4.9.5
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 06, 2021 at 12:05 PM
-- Server version: 5.7.33
-- PHP Version: 7.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `thaiodys_chhayabrita`
--

-- --------------------------------------------------------

--
-- Table structure for table `banner_content_master`
--

CREATE TABLE `banner_content_master` (
  `SLN` int(11) NOT NULL,
  `Category` varchar(50) NOT NULL,
  `Image` varchar(150) NOT NULL,
  `Image_Title` varchar(100) NOT NULL,
  `Content` text NOT NULL,
  `Sequence` int(11) NOT NULL,
  `Active` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `banner_content_master`
--

INSERT INTO `banner_content_master` (`SLN`, `Category`, `Image`, `Image_Title`, `Content`, `Sequence`, `Active`) VALUES
(1, 'Family', '../images/banner/Family/BANNER-MrSiddique.jpg', 'Mr Siddique', 'Mr. Siddiqueâ€™s love for cooking led him\r\n                                <br>\r\n                                from a security officerâ€™s job at a 5 Star Hotel\r\n                                <br>\r\n                                to your kitchen at Chhayabrita.\r\n                                <br><br>\r\n                                A one-man gastronomical army,\r\n                                <br>\r\n                                he practices his passion with zeal, planning<br>\r\n                                menus days in advance, inspecting the dayâ€™s <br>\r\n                                produce, peeling, chopping, grinding,<br>\r\n                                roasting, braising, garnishing, <br>\r\n                                dreaming up new recipes<br>\r\n                                (itâ€™s true, ask him!) and frequently cajoling<br>\r\n                                guests to try at least one more helping.\r\n', 1, 'yes'),
(2, 'Family', '../images/banner/Family/BANNER-Bapi.jpg', 'Bapi', 'Bapi, Mr. Siddiqueâ€™s able son,<br>\r\n                                is the hunter-gatherer of the Chhayabrita<br>\r\n                                tribe. Bapi knows the where to get the<br>\r\n                                firmest paneer, the tenderest mutton,<br>\r\n                                the freshest spinach and the tangiest pickle<br>\r\n                                 in Bolpur. Also, if you ever need to find\r\n                                 <br>\r\n                                 an Allen Key for your imported tripod\r\n                                 <br>\r\n                                 in the middle of a monsoon downpour,<br>Bapi is your man.\r\n', 2, 'yes'),
(3, 'Family', '../images/banner/Family/BANNER-Jaya.jpg', 'Jaya', 'Because even one-man armies\r\n                               <br>\r\n                               need a little help sometimes,\r\n                               <br>\r\n                               and because Jaya makes the roundest luchis<br>\r\n                               this side of the Tropic Of Cancer, and as far<br>\r\n                               as we know, on the other side too.<br>\r\n                               Apart from being Mr. Siddiqueâ€™s trusted <br>\r\n                               lieutenant in the kitchen,<br>\r\n                               Jaya is in charge of keeping house.<br>\r\n                               She keeps a hawk eye on it all<br>\r\n                               from taking care that the mosquito nets<br>\r\n                               are tucked in just so, to making sure<br>\r\n                               that the curtains match the embroidered<br>\r\n                               bedspreads in your room.\r\n', 3, 'yes'),
(4, 'Guestbook', '../images/banner/Guestbook/BANNER-bg-1.jpg', 'â€˜Mandivillaâ€™ in the rain', '<p>\"A great chance to meet Indian people in this quiet place. Mr Siddique and his family were very nice, and even if they don\'t\r\nspeak english fluently, we could communicate in a warm and friendly atmosphere. I really enjoyed it.\"</p>\r\n                                \r\n                                <span class=\"textiname\">Thomas, January 2017</span>\r\n', 1, 'yes'),
(5, 'Guestbook', '../images/banner/Guestbook/BANNER-bg-2.jpg', 'An impressionist palette', '<p>\"The caretakers were very nice and prepared good food. They are very proactive and helpful. Creates value for those in large groups.\"</p>\r\n                                \r\n                                <span class=\"textiname\">Rustom, January 2018</span>\r\n', 2, 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `banner_master`
--

CREATE TABLE `banner_master` (
  `SLN` int(11) NOT NULL,
  `Category` varchar(50) NOT NULL,
  `Image` varchar(100) NOT NULL,
  `Image_Title` varchar(50) NOT NULL,
  `Sequence` int(11) NOT NULL,
  `Active` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `banner_master`
--

INSERT INTO `banner_master` (`SLN`, `Category`, `Image`, `Image_Title`, `Sequence`, `Active`) VALUES
(3, 'Food', '../images/banner/BANNER-mutton-biriyani.jpg', 'test', 3, 'yes'),
(4, 'Food', '../images/banner/BANNER-noimage.jpg', 'Food Title', 2, 'yes'),
(5, 'Inside', '../images/banner/BANNER-mutton-biriyani.jpg', 'Inside Title', 1, 'yes'),
(6, 'Inside', '../images/banner/BANNER-noimage.jpg', 'Inside Title Second', 2, 'yes'),
(10, 'Outside', '../images/banner/BANNER-bg-3.jpg', 'The Gandhoraj Lebu', 1, 'yes'),
(11, 'Outside', '../images/banner/BANNER-bg-5.jpg', 'The Star Fruit Tree', 2, 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `booking_master`
--

CREATE TABLE `booking_master` (
  `SLN` int(11) NOT NULL,
  `Booking_Id` varchar(50) NOT NULL,
  `First_Name` varchar(50) NOT NULL,
  `Last_Name` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` varchar(15) NOT NULL,
  `Address` text NOT NULL,
  `City` varchar(100) NOT NULL,
  `Country` varchar(50) NOT NULL,
  `State` varchar(50) NOT NULL,
  `Pin` varchar(10) NOT NULL,
  `First_Floor` varchar(5) NOT NULL,
  `Ground_Floor` varchar(5) NOT NULL,
  `Full_House` varchar(5) NOT NULL,
  `Service_Quarter` varchar(5) NOT NULL,
  `From_Date` date NOT NULL,
  `To_Date` date NOT NULL,
  `Total_Price` decimal(10,2) NOT NULL,
  `Booking_Date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `booking_master`
--

INSERT INTO `booking_master` (`SLN`, `Booking_Id`, `First_Name`, `Last_Name`, `Email`, `Phone`, `Address`, `City`, `Country`, `State`, `Pin`, `First_Floor`, `Ground_Floor`, `Full_House`, `Service_Quarter`, `From_Date`, `To_Date`, `Total_Price`, `Booking_Date`, `Status`) VALUES
(1, 'CH00001', '', '', '', '', '', '', '', '', '', 'yes', '', '', 'yes', '2021-03-24', '2021-03-26', 0.00, '2021-03-26 11:07:06', 'Booking Cancelled'),
(2, 'CH00002', '', '', '', '', '', '', '', '', '', '', '', 'yes', '', '2021-03-27', '2021-03-30', 0.00, '2021-03-26 11:07:06', 'Booked'),
(3, 'CH00003', '', '', '', '', '', '', '', '', '', '', 'yes', '', '', '2021-03-22', '2021-03-25', 0.00, '2021-03-26 11:07:06', 'Booked'),
(4, 'CH00004', '', '', '', '', '', '', '', '', '', '', 'yes', '', 'yes', '2021-04-07', '2021-04-10', 0.00, '2021-03-26 11:07:06', 'Booked'),
(5, 'CH00005', '', '', '', '', '', '', '', '', '', 'yes', '', '', 'yes', '2021-07-02', '2021-07-03', 4550.00, '2021-03-26 11:07:06', 'Booking Cancelled'),
(8, 'CH00006', 'Test', 'Name', 'test@test.com', '7987987978', 'bk road', 'kolkata', 'India', 'West Bengal', '7000001', 'yes', '', '', '', '2021-04-05', '2021-04-07', 8000.00, '2021-03-26 11:07:06', 'Booked'),
(9, 'CH00007', '', '', '', '', '', '', '', '', '', 'yes', '', '', '', '2021-04-05', '2021-04-08', 12000.00, '2021-03-26 11:07:06', 'Payment Pending'),
(10, 'CH00008', 'test', 'test', 'test@test.com', '1234567898', 'ak road', 'kolkata', 'India', 'West Bengal', '7000001', '', '', 'yes', '', '2021-04-14', '2021-04-16', 19000.00, '2021-03-27 08:00:05', 'Payment Pending'),
(14, 'CH00009', '', '', '', '', '', '', '', '', '', 'yes', '', '', '', '2021-04-17', '2021-04-20', 0.00, '2021-04-01 11:52:09', 'Booked');

-- --------------------------------------------------------

--
-- Table structure for table `customer_master`
--

CREATE TABLE `customer_master` (
  `SLN` int(11) NOT NULL,
  `First_Name` varchar(100) NOT NULL,
  `Last_Name` varchar(50) NOT NULL,
  `Address` text NOT NULL,
  `Phone` varchar(15) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Country` varchar(50) NOT NULL,
  `State` varchar(50) NOT NULL,
  `District` int(50) NOT NULL,
  `City` int(50) NOT NULL,
  `Pin` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `page_master`
--

CREATE TABLE `page_master` (
  `SLN` int(11) NOT NULL,
  `Category` varchar(50) NOT NULL,
  `Page` varchar(20) NOT NULL,
  `Page_Content` text NOT NULL,
  `Active` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `page_master`
--

INSERT INTO `page_master` (`SLN`, `Category`, `Page`, `Page_Content`, `Active`) VALUES
(1, 'Food', 'Food', 'Q. Whatâ€™s the time at Chhayabrita?<br>A. Itâ€™s mealtime. <br><br>\r\n\r\n                            In more ways than one, the kitchen is the heart of your Chhayabrita stay, cooking up chunks\r\n                            of delicious nourishment at a steady pulse through the day, sending them out to be enjoyed\r\n                            wherever you are ~ on the verendah, in the garden or in bed on a late winter\r\n                            morning.<br><br>\r\n\r\n                            When not actually in the thick of things, it ticks away nonetheless. Itâ€™s quite commonplace\r\n                            for your host Mr. Siddique to find inspiration for the next dayâ€™s menu in his dreams.\r\n                            <br><br>\r\n\r\n                            From polao to pyanji, kalia to caramel custard, shukto to chateaubriand.From the deeply\r\n                            traditional to the outrageously experimental. Whatever your taste buds desire, whenever your\r\n                            tastebuds desire, just ask. <br><br>\r\n\r\n                            Itâ€™s your own home after all.\r\n', 'yes'),
(2, 'Inside', 'Inside', 'Thereâ€™s as much to occupy you inside as out.<br>Or as little.<br><br>\r\n\r\n                                    Grab a book. Try the dotara.<br> Play a board game.<br><br>\r\n\r\n                                    Or settle down with a hot cuppa <br>to do not a thing.<br><br>\r\n\r\n                                    The planterâ€™s chair on the verendah<br> is a cool spot in summer.<br><br>\r\n                                    The seating in the garden and the terrace<br>are toasty in the winter sun. <br><br>\r\n\r\n                                    Chhayabritaâ€™s signature kantha quilts are perfect<br>for monsoon-drenched\r\n                                    afternoons.<br><br>\r\n\r\n                                    And then there is the kitchen.\r\n', 'yes'),
(6, 'Outside', 'Outside', 'Itâ€™s the home youâ€™ve always known you had.<br>Deep down.<br><br>\r\n\r\n                    Here the morning sun filters in,<br> bougainvillea-tinged. <br><br>\r\n\r\n                    The Rasunlata weaves itself <br>a pink and green tapestry around the terrace.<br><br> \r\n\r\n                    Butterflies and bumblebees<br> flit fluorescent in the foliage.<br><br>\r\n\r\n                    Parrot gangs raucously feast on guavas.<br><br> \r\n\r\n                    The calls of the Koel family<br>spiral up into the sky all day long. <br><br>      \r\n\r\n                    Welcome home. Welcome back.', 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `payment_master`
--

CREATE TABLE `payment_master` (
  `SLN` int(11) NOT NULL,
  `Cust_ID` int(11) NOT NULL,
  `Book_ID` int(11) NOT NULL,
  `Transaction_Number` varchar(100) NOT NULL,
  `Total_Price` decimal(10,2) NOT NULL,
  `Status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `room_master`
--

CREATE TABLE `room_master` (
  `SLN` int(11) NOT NULL,
  `Floor_Type` varchar(50) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `Rating` varchar(30) NOT NULL,
  `Description` text NOT NULL,
  `Active` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `room_master`
--

INSERT INTO `room_master` (`SLN`, `Floor_Type`, `Price`, `Rating`, `Description`, `Active`) VALUES
(1, 'First floor', 4000.00, '', 'Double occupancy suite with attached bathroom, private dining area, open terrace overlooking the garden', 'yes'),
(2, 'Ground floor', 5.00, '', 'Two double rooms with attached bathrooms', 'yes'),
(3, 'Full house', 9500.00, '', 'Occupancy of maximum nine guests', 'yes'),
(4, 'Service quarter', 550.00, '', 'Single occupancy for chauffeur or maid', 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `user_master`
--

CREATE TABLE `user_master` (
  `SLN` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `Active` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_master`
--

INSERT INTO `user_master` (`SLN`, `Username`, `Password`, `Active`) VALUES
(1, 'admin', 'admin', 'yes');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banner_content_master`
--
ALTER TABLE `banner_content_master`
  ADD PRIMARY KEY (`SLN`);

--
-- Indexes for table `banner_master`
--
ALTER TABLE `banner_master`
  ADD PRIMARY KEY (`SLN`);

--
-- Indexes for table `booking_master`
--
ALTER TABLE `booking_master`
  ADD PRIMARY KEY (`SLN`);

--
-- Indexes for table `customer_master`
--
ALTER TABLE `customer_master`
  ADD PRIMARY KEY (`SLN`);

--
-- Indexes for table `page_master`
--
ALTER TABLE `page_master`
  ADD PRIMARY KEY (`SLN`);

--
-- Indexes for table `payment_master`
--
ALTER TABLE `payment_master`
  ADD PRIMARY KEY (`SLN`);

--
-- Indexes for table `room_master`
--
ALTER TABLE `room_master`
  ADD PRIMARY KEY (`SLN`);

--
-- Indexes for table `user_master`
--
ALTER TABLE `user_master`
  ADD PRIMARY KEY (`SLN`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banner_content_master`
--
ALTER TABLE `banner_content_master`
  MODIFY `SLN` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `banner_master`
--
ALTER TABLE `banner_master`
  MODIFY `SLN` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `booking_master`
--
ALTER TABLE `booking_master`
  MODIFY `SLN` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `customer_master`
--
ALTER TABLE `customer_master`
  MODIFY `SLN` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `page_master`
--
ALTER TABLE `page_master`
  MODIFY `SLN` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payment_master`
--
ALTER TABLE `payment_master`
  MODIFY `SLN` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `room_master`
--
ALTER TABLE `room_master`
  MODIFY `SLN` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_master`
--
ALTER TABLE `user_master`
  MODIFY `SLN` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
