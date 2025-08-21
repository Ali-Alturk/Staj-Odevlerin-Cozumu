-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Aug 21, 2025 at 07:10 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `university_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `sid` int(11) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `birthplace` varchar(100) NOT NULL,
  `birthDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`sid`, `fname`, `lname`, `birthplace`, `birthDate`) VALUES
(1, 'Emir', 'Polat', 'Istanbul', '1995-03-15'),
(2, 'Aslı', 'Kaya', 'Ankara', '1996-07-22'),
(3, 'Ahmet', 'Yılmaz', 'İzmir', '1994-11-01'),
(4, 'Selin', 'Çelik', 'Bursa', '1997-01-28'),
(5, 'Mert', 'Demir', 'Antalya', '1998-05-10'),
(6, 'Gizem', 'Şahin', 'Adana', '1993-09-03'),
(7, 'Oğuz', 'Arslan', 'Konya', '1999-02-19'),
(8, 'İrem', 'Aydın', 'Gaziantep', '1995-06-07'),
(9, 'Deniz', 'Yıldırım', 'Mersin', '1996-10-25'),
(10, 'Kerem', 'Öztürk', 'Kocaeli', '1997-04-12'),
(11, 'Ece', 'Güler', 'Diyarbakır', '1994-08-30'),
(12, 'Can', 'Kılıç', 'Samsun', '1998-12-05'),
(13, 'Pınar', 'Aksoy', 'Kayseri', '1993-03-18'),
(14, 'Fatih', 'Can', 'Eskişehir', '1999-07-01'),
(15, 'Burcu', 'Yalçın', 'Denizli', '1995-11-14'),
(16, 'Mehmet', 'Koç', 'Sakarya', '1996-02-28'),
(17, 'Ayşe', 'Tunç', 'Tekirdağ', '1997-06-09'),
(18, 'Ali', 'Avcı', 'Muğla', '1998-10-17'),
(19, 'Hande', 'Kurt', 'Trabzon', '1994-01-23'),
(20, 'Zeynep', 'Erdem', 'Ordu', '1999-05-08'),
(21, 'Eren', 'Şimşek', 'Malatya', '1995-09-20'),
(22, 'Yağmur', 'Demirel', 'Van', '1996-01-04'),
(23, 'Cem', 'Özdemir', 'Erzurum', '1997-04-29'),
(24, 'Nazlı', 'Yılmazer', 'Sivas', '1998-08-11'),
(25, 'Utku', 'Kara', 'Giresun', '1994-12-26'),
(26, 'Derya', 'Uysal', 'Amasya', '1999-03-02'),
(27, 'Büşra', 'Akgül', 'Bolu', '1995-07-16'),
(28, 'Kağan', 'Sönmez', 'Çorum', '1996-11-24'),
(29, 'Meltem', 'Kaplan', 'Manisa', '1997-02-06'),
(30, 'Hakan', 'Çoban', 'Afyonkarahisar', '1998-06-13'),
(31, 'Naz', 'Aktaş', 'Kütahya', '1994-10-09'),
(32, 'Caner', 'Ateş', 'Yozgat', '1999-02-25'),
(33, 'Özlem', 'Yıldız', 'Edirne', '1995-06-01'),
(34, 'Tolga', 'Güven', 'Çanakkale', '1996-09-18'),
(35, 'Eylül', 'Öymen', 'Balıkesir', '1997-01-03'),
(36, 'Koray', 'Deniz', 'Hatay', '1998-05-21'),
(37, 'Damla', 'Parlak', 'Şanlıurfa', '1994-09-13'),
(38, 'Umut', 'Demirci', 'Zonguldak', '1999-01-30'),
(39, 'Seda', 'Aksu', 'Mardin', '1995-04-05'),
(40, 'Arda', 'Çakır', 'Kars', '1996-08-23'),
(41, 'Barış', 'Gökçe', 'Rize', '1997-12-09'),
(42, 'Bahar', 'Polat', 'Bingöl', '1998-04-15'),
(43, 'Tayfun', 'Ekinci', 'Ağrı', '1994-07-02'),
(44, 'Fulya', 'Özkan', 'Siirt', '1999-11-28'),
(45, 'Gürkan', 'Erdoğan', 'Bitlis', '1995-03-10'),
(46, 'Melek', 'Korkmaz', 'Niğde', '1996-07-05'),
(47, 'Onur', 'Şen', 'Kırşehir', '1997-11-22'),
(48, 'Batu', 'Yüksel', 'Aksaray', '1998-03-08'),
(49, 'Ege', 'Manav', 'Karaman', '1994-06-19'),
(50, 'İrem', 'Korkmaz', 'Nevşehir', '1999-10-04'),
(51, 'Mert', 'Yılmaz', 'İstanbul', '1995-03-15'),
(52, 'Selin', 'Kaya', 'Ankara', '1996-07-22'),
(53, 'Ahmet', 'Çelik', 'İzmir', '1994-11-01'),
(54, 'Emir', 'Demir', 'Bursa', '1997-01-28'),
(55, 'Aslı', 'Şahin', 'Antalya', '1998-05-10'),
(56, 'Gizem', 'Arslan', 'Adana', '1993-09-03'),
(57, 'Oğuz', 'Aydın', 'Konya', '1999-02-19'),
(58, 'İrem', 'Yıldırım', 'Gaziantep', '1995-06-07'),
(59, 'Deniz', 'Öztürk', 'Mersin', '1996-10-25'),
(60, 'Kerem', 'Güler', 'Kocaeli', '1997-04-12'),
(61, 'Ece', 'Kılıç', 'Diyarbakır', '1994-08-30'),
(62, 'Can', 'Aksoy', 'Samsun', '1998-12-05'),
(63, 'Pınar', 'Can', 'Kayseri', '1993-03-18'),
(64, 'Fatih', 'Yalçın', 'Eskişehir', '1999-07-01'),
(65, 'Burcu', 'Koç', 'Denizli', '1995-11-14'),
(66, 'Mehmet', 'Tunç', 'Sakarya', '1996-02-28'),
(67, 'Ayşe', 'Avcı', 'Tekirdağ', '1997-06-09'),
(68, 'Ali', 'Kurt', 'Muğla', '1998-10-17'),
(69, 'Hande', 'Erdem', 'Trabzon', '1994-01-23'),
(70, 'Zeynep', 'Şimşek', 'Ordu', '1999-05-08'),
(71, 'Eren', 'Demirel', 'Malatya', '1995-09-20'),
(72, 'Yağmur', 'Özdemir', 'Van', '1996-01-04'),
(73, 'Cem', 'Yılmazer', 'Erzurum', '1997-04-29'),
(74, 'Nazlı', 'Kara', 'Sivas', '1998-08-11'),
(75, 'Utku', 'Uysal', 'Giresun', '1994-12-26'),
(76, 'Derya', 'Akgül', 'Amasya', '1999-03-02'),
(77, 'Büşra', 'Sönmez', 'Bolu', '1995-07-16'),
(78, 'Kağan', 'Kaplan', 'Çorum', '1996-11-24'),
(79, 'Meltem', 'Çoban', 'Manisa', '1997-02-06'),
(80, 'Hakan', 'Aktaş', 'Afyonkarahisar', '1998-06-13'),
(81, 'Naz', 'Ateş', 'Kütahya', '1994-10-09'),
(82, 'Caner', 'Yıldız', 'Yozgat', '1999-02-25'),
(83, 'Özlem', 'Güven', 'Edirne', '1995-06-01'),
(84, 'Tolga', 'Öymen', 'Çanakkale', '1996-09-18'),
(85, 'Eylül', 'Deniz', 'Balıkesir', '1997-01-03'),
(86, 'Koray', 'Parlak', 'Hatay', '1998-05-21'),
(87, 'Damla', 'Demirci', 'Şanlıurfa', '1994-09-13'),
(88, 'Umut', 'Aksu', 'Zonguldak', '1999-01-30'),
(89, 'Seda', 'Çakır', 'Mardin', '1995-04-05'),
(90, 'Arda', 'Gökçe', 'Kars', '1996-08-23'),
(91, 'Barış', 'Ekinci', 'Rize', '1997-12-09'),
(92, 'Bahar', 'Özkan', 'Bingöl', '1998-04-15'),
(93, 'Tayfun', 'Erdoğan', 'Ağrı', '1994-07-02'),
(94, 'Fulya', 'Korkmaz', 'Siirt', '1999-11-28'),
(95, 'Gürkan', 'Şen', 'Bitlis', '1995-03-10'),
(96, 'Melek', 'Yüksel', 'Niğde', '1996-07-05'),
(97, 'Onur', 'Manav', 'Kırşehir', '1997-11-22'),
(98, 'Batu', 'Korkmaz', 'Aksaray', '1998-03-08'),
(99, 'Ege', 'Kaya', 'Karaman', '1994-06-19'),
(100, 'İrem', 'Yılmaz', 'Nevşehir', '1999-10-04'),
(101, 'Emir', 'Polat', 'Istanbul', '1995-03-15'),
(102, 'Aslı', 'Kaya', 'Ankara', '1996-07-22'),
(103, 'Ahmet', 'Yılmaz', 'İzmir', '1994-11-01'),
(104, 'Selin', 'Çelik', 'Bursa', '1997-01-28'),
(105, 'Mert', 'Demir', 'Antalya', '1998-05-10'),
(106, 'Gizem', 'Şahin', 'Adana', '1993-09-03'),
(107, 'Oğuz', 'Arslan', 'Konya', '1999-02-19'),
(108, 'İrem', 'Aydın', 'Gaziantep', '1995-06-07'),
(109, 'Deniz', 'Yıldırım', 'Mersin', '1996-10-25'),
(110, 'Kerem', 'Öztürk', 'Kocaeli', '1997-04-12'),
(111, 'Ece', 'Güler', 'Diyarbakır', '1994-08-30'),
(112, 'Can', 'Kılıç', 'Samsun', '1998-12-05'),
(113, 'Pınar', 'Aksoy', 'Kayseri', '1993-03-18'),
(114, 'Fatih', 'Can', 'Eskişehir', '1999-07-01'),
(115, 'Burcu', 'Yalçın', 'Denizli', '1995-11-14'),
(116, 'Mehmet', 'Koç', 'Sakarya', '1996-02-28'),
(117, 'Ayşe', 'Tunç', 'Tekirdağ', '1997-06-09'),
(118, 'Ali', 'Avcı', 'Muğla', '1998-10-17'),
(119, 'Hande', 'Kurt', 'Trabzon', '1994-01-23'),
(120, 'Zeynep', 'Erdem', 'Ordu', '1999-05-08'),
(121, 'Eren', 'Şimşek', 'Malatya', '1995-09-20'),
(122, 'Yağmur', 'Demirel', 'Van', '1996-01-04'),
(123, 'Cem', 'Özdemir', 'Erzurum', '1997-04-29'),
(124, 'Nazlı', 'Yılmazer', 'Sivas', '1998-08-11'),
(125, 'Utku', 'Kara', 'Giresun', '1994-12-26'),
(126, 'Derya', 'Uysal', 'Amasya', '1999-03-02'),
(127, 'Büşra', 'Akgül', 'Bolu', '1995-07-16'),
(128, 'Kağan', 'Sönmez', 'Çorum', '1996-11-24'),
(129, 'Meltem', 'Kaplan', 'Manisa', '1997-02-06'),
(130, 'Hakan', 'Çoban', 'Afyonkarahisar', '1998-06-13'),
(131, 'Naz', 'Aktaş', 'Kütahya', '1994-10-09'),
(132, 'Caner', 'Ateş', 'Yozgat', '1999-02-25'),
(133, 'Özlem', 'Yıldız', 'Edirne', '1995-06-01'),
(134, 'Tolga', 'Güven', 'Çanakkale', '1996-09-18'),
(135, 'Eylül', 'Öymen', 'Balıkesir', '1997-01-03'),
(136, 'Koray', 'Deniz', 'Hatay', '1998-05-21'),
(137, 'Damla', 'Parlak', 'Şanlıurfa', '1994-09-13'),
(138, 'Umut', 'Demirci', 'Zonguldak', '1999-01-30'),
(139, 'Seda', 'Aksu', 'Mardin', '1995-04-05'),
(140, 'Arda', 'Çakır', 'Kars', '1996-08-23'),
(141, 'Barış', 'Gökçe', 'Rize', '1997-12-09'),
(142, 'Bahar', 'Polat', 'Bingöl', '1998-04-15'),
(143, 'Tayfun', 'Ekinci', 'Ağrı', '1994-07-02'),
(144, 'Fulya', 'Özkan', 'Siirt', '1999-11-28'),
(145, 'Gürkan', 'Erdoğan', 'Bitlis', '1995-03-10'),
(146, 'Melek', 'Korkmaz', 'Niğde', '1996-07-05'),
(147, 'Onur', 'Şen', 'Kırşehir', '1997-11-22'),
(148, 'Batu', 'Yüksel', 'Aksaray', '1998-03-08'),
(149, 'Ege', 'Manav', 'Karaman', '1994-06-19'),
(150, 'İrem', 'Korkmaz', 'Nevşehir', '1999-10-04'),
(151, 'Mert', 'Yılmaz', 'İstanbul', '1995-03-15'),
(152, 'Selin', 'Kaya', 'Ankara', '1996-07-22'),
(153, 'Ahmet', 'Çelik', 'İzmir', '1994-11-01'),
(154, 'Emir', 'Demir', 'Bursa', '1997-01-28'),
(155, 'Aslı', 'Şahin', 'Antalya', '1998-05-10'),
(156, 'Gizem', 'Arslan', 'Adana', '1993-09-03'),
(157, 'Oğuz', 'Aydın', 'Konya', '1999-02-19'),
(158, 'İrem', 'Yıldırım', 'Gaziantep', '1995-06-07'),
(159, 'Deniz', 'Öztürk', 'Mersin', '1996-10-25'),
(160, 'Kerem', 'Güler', 'Kocaeli', '1997-04-12'),
(161, 'Ece', 'Kılıç', 'Diyarbakır', '1994-08-30'),
(162, 'Can', 'Aksoy', 'Samsun', '1998-12-05'),
(163, 'Pınar', 'Can', 'Kayseri', '1993-03-18'),
(164, 'Fatih', 'Yalçın', 'Eskişehir', '1999-07-01'),
(165, 'Burcu', 'Koç', 'Denizli', '1995-11-14'),
(166, 'Mehmet', 'Tunç', 'Sakarya', '1996-02-28'),
(167, 'Ayşe', 'Avcı', 'Tekirdağ', '1997-06-09'),
(168, 'Ali', 'Kurt', 'Muğla', '1998-10-17'),
(169, 'Hande', 'Erdem', 'Trabzon', '1994-01-23'),
(170, 'Zeynep', 'Şimşek', 'Ordu', '1999-05-08'),
(171, 'Eren', 'Demirel', 'Malatya', '1995-09-20'),
(172, 'Yağmur', 'Özdemir', 'Van', '1996-01-04'),
(173, 'Cem', 'Yılmazer', 'Erzurum', '1997-04-29'),
(174, 'Nazlı', 'Kara', 'Sivas', '1998-08-11'),
(175, 'Utku', 'Uysal', 'Giresun', '1994-12-26'),
(176, 'Derya', 'Akgül', 'Amasya', '1999-03-02'),
(177, 'Büşra', 'Sönmez', 'Bolu', '1995-07-16'),
(178, 'Kağan', 'Kaplan', 'Çorum', '1996-11-24'),
(179, 'Meltem', 'Çoban', 'Manisa', '1997-02-06'),
(180, 'Hakan', 'Aktaş', 'Afyonkarahisar', '1998-06-13'),
(181, 'Naz', 'Ateş', 'Kütahya', '1994-10-09'),
(182, 'Caner', 'Yıldız', 'Yozgat', '1999-02-25'),
(183, 'Özlem', 'Güven', 'Edirne', '1995-06-01'),
(184, 'Tolga', 'Öymen', 'Çanakkale', '1996-09-18'),
(185, 'Eylül', 'Deniz', 'Balıkesir', '1997-01-03'),
(186, 'Koray', 'Parlak', 'Hatay', '1998-05-21'),
(187, 'Damla', 'Demirci', 'Şanlıurfa', '1994-09-13'),
(188, 'Umut', 'Aksu', 'Zonguldak', '1999-01-30'),
(189, 'Seda', 'Çakır', 'Mardin', '1995-04-05'),
(190, 'Arda', 'Gökçe', 'Kars', '1996-08-23'),
(191, 'Barış', 'Ekinci', 'Rize', '1997-12-09'),
(192, 'Bahar', 'Özkan', 'Bingöl', '1998-04-15'),
(193, 'Tayfun', 'Erdoğan', 'Ağrı', '1994-07-02'),
(194, 'Fulya', 'Korkmaz', 'Siirt', '1999-11-28'),
(195, 'Gürkan', 'Şen', 'Bitlis', '1995-03-10'),
(196, 'Melek', 'Yüksel', 'Niğde', '1996-07-05'),
(197, 'Onur', 'Manav', 'Kırşehir', '1997-11-22'),
(198, 'Batu', 'Korkmaz', 'Aksaray', '1998-03-08'),
(199, 'Ege', 'Kaya', 'Karaman', '1994-06-19'),
(200, 'İrem', 'Yılmaz', 'Nevşehir', '1999-10-04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`sid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `sid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=201;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
