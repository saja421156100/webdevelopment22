-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 30, 2026 at 10:03 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web-development2`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `categoryID` int(11) NOT NULL,
  `categoryName` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`categoryID`, `categoryName`) VALUES
(1, 'العاب رياضية'),
(2, 'العاب سينماءية'),
(3, 'العاب سباحة'),
(4, 'العاب ترفيه'),
(5, 'سياحة'),
(6, 'سياحة'),
(7, 'سياحة'),
(8, 'طيل'),
(9, 'العاب رياضية'),
(10, 'العاب رياضية'),
(11, 'العاب رياضية'),
(12, 'العاب رياضية'),
(13, 'swimming'),
(14, 'swimming'),
(15, 'studing'),
(16, 'اخبار سياسية'),
(17, 'العاب رياضية'),
(18, 'سياحة');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `newsID` int(11) NOT NULL,
  `newsTitle` varchar(300) NOT NULL,
  `newsDetails` varchar(3000) NOT NULL,
  `categoryID` int(11) DEFAULT NULL,
  `userID` int(11) DEFAULT NULL,
  `isDetailed` tinyint(1) DEFAULT 0,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`newsID`, `newsTitle`, `newsDetails`, `categoryID`, `userID`, `isDetailed`, `image`) VALUES
(1, 'sport', 'sport', 1, 5, 1, 'images/img1.png'),
(2, 'رياضة', 'sport is so beoutiful', 1, 5, 1, 'images/img1.png'),
(3, 'سباحة', 'swimming is very amazing', 3, 5, 1, 'images/لقطة شاشة 2026-05-18 055136.png'),
(4, 'رياضة', 'gggggu yuggu go8g8o7', 2, 5, 1, 'images/_C__Users_al_Desktop_final%20project%20athar_beat%20jala%20food.html.png'),
(5, 'شد الحبل', 'لعية جميلة فيها ترفيه', 4, 5, 1, 'images/areaha3.jpg'),
(6, 'شد الحبل', 'fghkkk oufykf', 9, 5, 0, 'images/areaha4.jpeg'),
(7, 'سياسة', 'السياسة في اريحا', 16, 6, 1, ''),
(8, 'رياضة', 'lcss;', 1, 6, 0, 'images/areaha5.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `Id` int(11) NOT NULL,
  `Name` varchar(300) DEFAULT NULL,
  `Email` varchar(300) DEFAULT NULL,
  `Password` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`Id`, `Name`, `Email`, `Password`) VALUES
(1, 'sasa', 'saja@421156100', '$2y$10$tLeI46booi7QC3n4umJLQ.d.wsfEGMILdTG2MYCop48SZ4i0otcX.'),
(2, 'saja alnajjar', 'saja421@gmail.com', '$2y$10$.Qx/lWtvRpyi9/kXkunLNuj1ZPYaOCcJCoZb7fw8zOMUJe.n4P/FW'),
(3, 'huda', 'huda@gmail.com', '$2y$10$mJYQKxrxDG7fro7pesOk3.DAxC9dvrmZSrrgRabMXFGOq/pNqnDKC'),
(4, 'ola', 'ola@gmail.com', '$2y$10$xiGkWiZPlfeAPJkSLGQM5OWujuDU6kIfKz27Eb0ZLNJtd5H2f3NUO'),
(5, 'nour', 'nour@gmail.com', '$2y$10$icDkozB1i.J.ptE3QTVkOu3kzvhlG5mof0526Hddle/JnEVpEe.S6'),
(6, 'rola', 'rola@gmail.com', '$2y$10$4VzFu4U2z8tIkycyVndefuVIMINIqViiJltNGqpUijuT3hfb/PWwG'),
(7, 'saja alnajjar', 'saja421156100@gmail.com', '$2y$10$JAimWAU80hrEN5mdyGhVpenF.JSiodFGax7EdkQNIiADRPgK.uFL.'),
(8, 'nour', 'nour@gmail.com', '$2y$10$iHRs2RDz1ojyBASs.mK8eOsFeeStly5hzohsVqzpltc.oEN13aNbe'),
(9, 'nour', 'nour@gmail.com', '$2y$10$Er6dSVKx8p1lTyd7eHnEs.rDDoXAtKId/6RHbn7z2e3AlkD/wbKpW');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`categoryID`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`newsID`),
  ADD KEY `categoryID` (`categoryID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `categoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `newsID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `news_ibfk_1` FOREIGN KEY (`categoryID`) REFERENCES `categories` (`categoryID`) ON DELETE SET NULL,
  ADD CONSTRAINT `news_ibfk_2` FOREIGN KEY (`userID`) REFERENCES `users` (`Id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
