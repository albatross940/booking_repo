-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 24, 2025 at 11:07 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `aboutus`
--

CREATE TABLE `aboutus` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `bio` text NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aboutus`
--

INSERT INTO `aboutus` (`id`, `name`, `role`, `bio`, `image`) VALUES
(1, 'Lady Victoria Langley', 'Founder & CEO', 'Victoria\'s vision for luxury hospitality defines Royal B&B\'s elegance.', 'shivi.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`id`, `username`, `password`) VALUES
(1, 'shivangi', '$2y$10$lHS49GVbjIyUFYb1OqXKyusbD6xMVKyqesCHN/cKyzw53o/izQOeC'),
(7, 'riva', '$2y$10$B9eZ4V2OjGujnPBHhP0flOCk/mMBG7NejMKPws5/FGpHrvsTM28Ku');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`) VALUES
(1, 'Gujarat'),
(2, 'Rajasthan'),
(3, 'Mumbai');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'shivangi', 'harsh@gmail.com', 'ujikkjkjnmmkmk', 'njkhkhjhjkg', '2025-09-30 13:22:51'),
(2, 'shivangi', 'harsh@gmail.com', 'ujikkjkjnmmkmk', 'hhfuifuirehfuire', '2025-09-30 13:23:04'),
(3, 'shivangi', 'harsh@gmail.com', 'ujikkjkjnmmkmk', 'hhfuifuirehfuire', '2025-09-30 13:33:59'),
(4, 'shivangi', 'harsh@gmail.com', 'ujikkjkjnmmkmk', 'jikhkuh', '2025-10-09 11:11:43');

-- --------------------------------------------------------

--
-- Table structure for table `destinations`
--

CREATE TABLE `destinations` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `destinations`
--

INSERT INTO `destinations` (`id`, `title`, `image_url`) VALUES
(1, 'Spain', 'https://www.planetware.com/wpimages/2020/01/spain-in-pictures-beautiful-places-to-photograph-sagrada-familia-barcelona.jpg'),
(2, 'London', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT-boNO7Psz7_xieMNnip5iIQL1eVYcZUU3GA&amp;s'),
(3, 'Lisbon', 'https://www.travelandleisure.com/thmb/3lcU957SvmkEtzUaFCexT9141EM=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/TAL-lisbon-portugal-BESTEUROCITY1124-1023d951de99456085164f1d3ba58489.jpg'),
(4, 'Bali', 'https://cdn.audleytravel.com/2478/1770/79/16027396-pura-ulun-danu-bratan-bali.jpg'),
(5, 'South Korea', 'https://i.natgeofe.com/n/2e6f0156-fdc4-4614-a2fa-5148d3f78a52/cherryblossoms_GettyImages-temple_RESIZED.jpg'),
(6, 'Maldivs', 'https://www.panavision-tours.com/viajes/islas-maldivas-turismo/viajes-maldivas.jpg'),
(7, 'Japan', 'https://res.cloudinary.com/enchanting/q_70,f_auto,c_fill,g_face/hj-web/2020/12/Young-Japanese-woman-in-a-traditional-Kimono-dress-at-Kiyomizu-dera-temple-in-Kyoto-Japan.jpg'),
(8, 'China', 'https://img.freepik.com/free-photo/sanfeng-temple_181624-37831.jpg'),
(9, 'Paris', 'https://img.static-af.com/transform/45cb9a13-b167-4842-8ea8-05d0cc7a4d04/'),
(10, 'Vietnam', 'https://vietnamtour.in/wp-content/uploads/best-time-to-visit-vietnam.png');

-- --------------------------------------------------------

--
-- Table structure for table `footer_content`
--

CREATE TABLE `footer_content` (
  `id` int(11) NOT NULL,
  `logo_text` varchar(100) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `reservation_note` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer_content`
--

INSERT INTO `footer_content` (`id`, `logo_text`, `tagline`, `address`, `city`, `postal_code`, `phone`, `email`, `reservation_note`) VALUES
(1, 'ROYAL B&B', 'Your premier destination for luxury accommodations and exceptional experiences.', '123 Ocean View Drive', 'Coastal City', 'CC 90210', '+91 9316864402', 'royalB&B@gmail.com', '24/7 Reservations');

-- --------------------------------------------------------

--
-- Table structure for table `gujarat`
--

CREATE TABLE `gujarat` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `features` text DEFAULT NULL,
  `room` varchar(100) DEFAULT NULL,
  `rating_text` varchar(50) DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL,
  `reviews_count` varchar(50) DEFAULT NULL,
  `price_per_night_inr` int(11) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `amenities` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gujarat`
--

INSERT INTO `gujarat` (`id`, `name`, `location`, `features`, `room`, `rating_text`, `rating`, `reviews_count`, `price_per_night_inr`, `image_url`, `amenities`) VALUES
(1, 'WELCOME HOTEL, Vadodra', 'Vadodra', 'Free cancellation · Breakfast included', 'Comfort room', 'Excellent', 9.6, '1592', 14940, 'uploads/1760944979_gujarat1.jpg', '3-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking,Restaurant'),
(2, 'Khirasara Palace, Rajkot', 'Rajkot', 'Free airport shuttle · Breakfast included', 'Standard room', 'Good', 8.3, '792', 21580, 'uploads/1760944999_gujarat2.jpg', '4-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking,Restaurant'),
(3, 'TAJ Gandhinagar Resort & Spa', 'Gandhinagar', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '2000', 34860, 'uploads/1760945017_gujarat3.jpg', '5-star hotel,Wi-Fi,Air conditioning,Free breakfast,Restaurant'),
(4, 'The House of Mangaldas Girdhardas, Ahmedabad', 'Ahmedabad', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '2000', 34860, 'uploads/1760945072_gujarat4.jpg', '4-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking'),
(5, 'Vivanta Vadodra', 'Vadodra', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '2000', 34860, 'uploads/1760945099_gujarat5.jpg', '5-star hotel,Wi-Fi,Air conditioning,Free breakfast,Restaurant');

-- --------------------------------------------------------

--
-- Table structure for table `homestays`
--

CREATE TABLE `homestays` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `features` text DEFAULT NULL,
  `room` varchar(100) DEFAULT NULL,
  `rating_text` varchar(50) DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL,
  `reviews_count` varchar(50) DEFAULT NULL,
  `price_per_night_inr` int(11) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `amenities` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `homestays`
--

INSERT INTO `homestays` (`id`, `name`, `location`, `features`, `room`, `rating_text`, `rating`, `reviews_count`, `price_per_night_inr`, `image_url`, `amenities`) VALUES
(1, 'gosTOPS Lite, GOA, Calangute', 'GOA, Calangute', 'Free cancellation · Breakfast included', 'Comfort room', 'Excellent', 9.6, '1592', 14940, 'uploads/1760941835_homestay1.jpg', 'Wi-Fi,Air conditioning,Free breakfast,Free parking,Restaurant'),
(2, 'OSI Apartment ,Powai,Mumbai', 'Powai, Mumbai', 'Free airport shuttle · Breakfast included', 'Standard room', 'Good', 8.3, '792', 21580, 'uploads/1760944072_homestay2.jpg', 'Wi-Fi,Air conditioning,Free breakfast,Free parking,Restaurant'),
(3, 'Alaya Stays Hotel Emperor Plans,Delhi', 'Delhi', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '2000', 34860, 'uploads/1760944158_homestay3.webp', '5-star hotel,Wi-Fi,Air conditioning,Free breakfast,Restaurant'),
(4, 'Zostel Homes Pushkar,Rajasthan', 'Pushkar, Rajasthan', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '2000', 34860, 'uploads/1760944216_homestay4.jpg', '4-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking'),
(5, 'Visamo FarmStays,Gujarat', 'Gujarat', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '2000', 34860, 'uploads/1760944268_homestay5.jpg', '5-star hotel,Wi-Fi,Air conditioning,Free breakfast,Restaurant');

-- --------------------------------------------------------

--
-- Table structure for table `hotels1`
--

CREATE TABLE `hotels1` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `features` text DEFAULT NULL,
  `room` varchar(100) DEFAULT NULL,
  `rating_text` varchar(50) DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL,
  `reviews_count` varchar(50) DEFAULT NULL,
  `price_per_night_inr` int(11) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `amenities` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotels1`
--

INSERT INTO `hotels1` (`id`, `name`, `location`, `features`, `room`, `rating_text`, `rating`, `reviews_count`, `price_per_night_inr`, `image_url`, `amenities`) VALUES
(1, 'TAJ Exotica Resort&spa,Andamans', 'Andaman and Nicobar Islands, India', 'Free cancellation · Breakfast included', 'Comfort room', 'Excellent', 9.6, '1592', 180, 'uploads/1760941343_hotel1.jpg', '3-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking,Restaurant'),
(2, 'Radisson Blu Hotels,Guwahati,Assam', 'Assam, India', 'Free airport shuttle · Breakfast included', 'Standard room', 'Excellent', 8.3, '792', 2600, 'uploads/1760941486_hotel2.jpg', '3-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking,Restaurant'),
(3, 'Silver Send Beach Resort Neil,Andaman', 'Andaman and Nicobar Islands, India', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '2000', 420, 'uploads/1760941541_hotel3.jpg', '5-star hotel,Wi-Fi,Air conditioning,Free breakfast,Restaurant'),
(4, 'White Coral Beach Resort', 'Andaman and Nicobar Islands, India', 'Breakfast included', 'Premium room', 'Excellent', 5.4, '2000', 4200, 'uploads/1760941608_hotel4.jpg', '4-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking'),
(5, 'The Leela Palace,New Delhi', 'Delhi, India', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '200', 42000, 'uploads/1760941658_hotel5.jpg', '5-star hotel,Wi-Fi,Air conditioning,Free breakfast,Restaurant');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `icon` varchar(10) NOT NULL,
  `link` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `name`, `icon`, `link`) VALUES
(1, 'Hotels', 'fa-circle', 'hotel1.php'),
(2, 'Homestays', 'fa-circle', 'homestays.php'),
(3, 'Villas', 'fa-circle', 'villas.php'),
(4, 'About Us', 'fa-info-ci', 'aboutus.php');

-- --------------------------------------------------------

--
-- Table structure for table `mumbai`
--

CREATE TABLE `mumbai` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `features` text DEFAULT NULL,
  `room` varchar(100) DEFAULT NULL,
  `rating_text` varchar(50) DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL,
  `reviews_count` varchar(50) DEFAULT NULL,
  `price_per_night_inr` int(11) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `amenities` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mumbai`
--

INSERT INTO `mumbai` (`id`, `name`, `location`, `features`, `room`, `rating_text`, `rating`, `reviews_count`, `price_per_night_inr`, `image_url`, `amenities`) VALUES
(1, 'TAJ HOTEL', 'Mumbai', 'Free cancellation · Breakfast included', 'Comfort room', 'Excellent', 9.6, '1592', 4980, 'uploads/1760948613_mumbai1.jpg', '5-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking,Restaurant'),
(2, 'Hotel Apple', 'Mumbai', 'Free airport shuttle · Breakfast included', 'Standard room', 'Good', 8.3, '792', 7193, 'uploads/1760948815_mumbai2.jpg', '3-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking'),
(3, 'Hotel Little Mermaid', 'Mumbai', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '2000', 11620, 'uploads/1760948922_mumbai3.jpg', '4-star hotel,Wi-Fi,Air conditioning,Free breakfast,Restaurant'),
(4, 'The Oberoi', 'Mumbai', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '2000', 11620, 'uploads/1760948992_mumbai4.jpg', '5-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking'),
(5, 'ITC Maratha, a luxury collection hotel', 'Mumbai', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '2000', 11620, 'uploads/1760949073_mumbai5.jpg', '5-star hotel,Wi-Fi,Air conditioning,Free breakfast,Restaurant');

-- --------------------------------------------------------

--
-- Table structure for table `my_bookings`
--

CREATE TABLE `my_bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(255) NOT NULL,
  `property_id` int(11) NOT NULL,
  `property_type` enum('hotel','homestay','villa','gujarat','rajasthan','mumbai') NOT NULL,
  `booked_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `my_bookings`
--

INSERT INTO `my_bookings` (`id`, `user_id`, `session_id`, `property_id`, `property_type`, `booked_at`) VALUES
(1, 4, '25fbpbr1l2bk6nplabu3ckp7hi', 2, '', '2025-09-25 09:15:20'),
(2, 4, '25fbpbr1l2bk6nplabu3ckp7hi', 3, '', '2025-09-25 09:22:36'),
(3, 4, '25fbpbr1l2bk6nplabu3ckp7hi', 3, '', '2025-09-25 09:28:10'),
(4, 4, '25fbpbr1l2bk6nplabu3ckp7hi', 2, '', '2025-09-25 09:34:59'),
(5, 4, '25fbpbr1l2bk6nplabu3ckp7hi', 2, '', '2025-09-25 09:39:08'),
(6, 4, '25fbpbr1l2bk6nplabu3ckp7hi', 0, '', '2025-09-25 09:56:24'),
(7, 4, '25fbpbr1l2bk6nplabu3ckp7hi', 0, '', '2025-09-25 09:58:17'),
(8, 4, '25fbpbr1l2bk6nplabu3ckp7hi', 2, '', '2025-09-25 10:27:56'),
(9, 4, '25fbpbr1l2bk6nplabu3ckp7hi', 2, '', '2025-09-25 10:44:52'),
(10, 4, '25fbpbr1l2bk6nplabu3ckp7hi', 2, '', '2025-09-25 10:57:36'),
(11, 4, '25fbpbr1l2bk6nplabu3ckp7hi', 2, '', '2025-09-25 11:24:57'),
(12, 4, 'snamm1svinatsjlfu4a3lkpvq1', 2, '', '2025-09-26 11:09:12'),
(13, 4, '1ucph7ed005at62dshjvtccote', 2, '', '2025-09-27 02:25:18'),
(14, 4, '1ucph7ed005at62dshjvtccote', 2, '', '2025-09-27 02:31:33'),
(15, 4, '1ucph7ed005at62dshjvtccote', 2, '', '2025-09-27 02:44:48'),
(16, 4, '1ucph7ed005at62dshjvtccote', 3, '', '2025-09-27 03:02:50'),
(17, 4, '1ucph7ed005at62dshjvtccote', 3, '', '2025-09-27 03:04:06'),
(18, 4, '1ucph7ed005at62dshjvtccote', 3, '', '2025-09-27 03:11:19'),
(19, 4, '1ucph7ed005at62dshjvtccote', 3, '', '2025-09-27 03:16:52'),
(20, 4, '1ucph7ed005at62dshjvtccote', 3, '', '2025-09-27 03:20:52'),
(21, 4, '1ucph7ed005at62dshjvtccote', 3, '', '2025-09-27 03:35:02'),
(22, 4, '1ucph7ed005at62dshjvtccote', 3, '', '2025-09-27 03:40:21'),
(23, 4, '1ucph7ed005at62dshjvtccote', 1, '', '2025-09-27 03:43:07'),
(24, 4, '1ucph7ed005at62dshjvtccote', 1, '', '2025-09-27 03:44:19'),
(25, 4, 'k7pobmb7t5u34rbgpc553n4n7h', 2, '', '2025-09-27 05:11:53'),
(26, 4, 'o6hidmnnhae11nroouerl5b43l', 3, '', '2025-09-30 10:48:40'),
(27, 2, 'o6hidmnnhae11nroouerl5b43l', 3, '', '2025-09-30 10:54:41'),
(28, 4, '937akjj7jqnmgm0p87g7o3aj64', 2, 'hotel', '2025-10-04 04:30:59'),
(29, NULL, 'tj6j8520efeqqafqiahcf13rvo', 2, '', '2025-10-09 11:32:08'),
(30, NULL, 'tj6j8520efeqqafqiahcf13rvo', 3, '', '2025-10-09 11:36:23'),
(31, 4, 'tj6j8520efeqqafqiahcf13rvo', 2, '', '2025-10-09 14:32:29'),
(32, 4, '2dr71tfnc2emredriv0idije3m', 2, '', '2025-10-10 06:13:17'),
(33, 4, '2dr71tfnc2emredriv0idije3m', 3, '', '2025-10-10 07:22:34'),
(34, 4, '2dr71tfnc2emredriv0idije3m', 3, '', '2025-10-10 07:22:51');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `method` varchar(50) DEFAULT NULL,
  `card_number` varchar(20) DEFAULT NULL,
  `card_holder` varchar(100) DEFAULT NULL,
  `expiry` varchar(10) DEFAULT NULL,
  `cvv` varchar(5) DEFAULT NULL,
  `wallet_type` varchar(50) DEFAULT NULL,
  `wallet_number` varchar(20) DEFAULT NULL,
  `bank_name` varchar(50) DEFAULT NULL,
  `user_id` varchar(50) DEFAULT NULL,
  `bank_password` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `status` enum('Pending','Success','Failed') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `booking_id` int(11) DEFAULT NULL,
  `property_type` varchar(50) DEFAULT NULL,
  `property_id` int(50) DEFAULT NULL,
  `property_name` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `method`, `card_number`, `card_holder`, `expiry`, `cvv`, `wallet_type`, `wallet_number`, `bank_name`, `user_id`, `bank_password`, `amount`, `status`, `created_at`, `booking_id`, `property_type`, `property_id`, `property_name`, `city`) VALUES
(1, '', '', '', '', '', '', '', '', '', '', 0.00, '', '2025-08-26 13:13:33', NULL, NULL, NULL, NULL, NULL),
(2, '', '12345566777888888', '', '12/2', '123', '', '', '', '', '0', 0.00, 'Failed', '2025-08-26 13:17:41', NULL, NULL, NULL, NULL, NULL),
(3, 'card', '123545454565656', 'shivangi', '12-7', '1234', 'Paytm', '', 'SBI', '', '0', 9500.00, 'Success', '2025-08-26 13:18:37', NULL, NULL, NULL, NULL, NULL),
(4, 'card', '123545454565656', 'shivangi', '12-7', '1234', 'Paytm', '', 'SBI', '', '', 9500.00, 'Success', '2025-08-26 13:43:58', NULL, NULL, NULL, NULL, NULL),
(5, 'Wallet', '', '', '', '', 'Google Pay', '156362276726', 'SBI', '', '', 9500.00, 'Failed', '2025-08-26 13:44:58', NULL, NULL, NULL, NULL, NULL),
(6, 'Wallet', '', '', '', '', 'Google Pay', '156362276726', 'SBI', '', '', 9500.00, 'Success', '2025-08-26 13:48:08', NULL, NULL, NULL, NULL, NULL),
(7, 'Wallet', '', '', '', '', 'Google Pay', '657657575556', 'SBI', '', '', 9500.00, 'Failed', '2025-08-26 13:48:24', NULL, NULL, NULL, NULL, NULL),
(8, 'Wallet', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Failed', '2025-08-26 13:51:39', NULL, NULL, NULL, NULL, NULL),
(9, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-08-26 13:52:03', NULL, NULL, NULL, NULL, NULL),
(10, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-08-26 13:58:16', NULL, NULL, NULL, NULL, NULL),
(11, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-08-26 14:00:41', NULL, NULL, NULL, NULL, NULL),
(12, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-08-26 14:01:30', NULL, NULL, NULL, NULL, NULL),
(13, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-08-26 14:01:40', NULL, NULL, NULL, NULL, NULL),
(14, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-08-26 14:07:15', NULL, NULL, NULL, NULL, NULL),
(15, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Failed', '2025-08-26 14:07:43', NULL, NULL, NULL, NULL, NULL),
(16, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-08-26 14:17:52', NULL, NULL, NULL, NULL, NULL),
(17, 'card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-08-26 14:17:58', NULL, NULL, NULL, NULL, NULL),
(18, 'card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-08-26 14:20:07', NULL, NULL, NULL, NULL, NULL),
(19, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-08-27 04:39:09', NULL, NULL, NULL, NULL, NULL),
(20, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-08-27 04:39:16', NULL, NULL, NULL, NULL, NULL),
(21, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-08-27 04:41:42', NULL, NULL, NULL, NULL, NULL),
(22, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-08-27 04:41:56', NULL, NULL, NULL, NULL, NULL),
(23, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Pending', '2025-08-28 02:00:59', NULL, NULL, NULL, NULL, NULL),
(24, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-09-03 12:56:40', NULL, NULL, NULL, NULL, NULL),
(25, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-09-03 13:14:08', NULL, NULL, NULL, NULL, NULL),
(26, 'Wallet', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-09-03 13:16:40', NULL, NULL, NULL, NULL, NULL),
(27, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-09-03 13:18:47', NULL, NULL, NULL, NULL, NULL),
(28, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-09-03 13:56:35', NULL, NULL, NULL, NULL, NULL),
(29, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-09-04 12:34:21', NULL, NULL, NULL, NULL, NULL),
(30, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-09-04 12:39:56', NULL, NULL, NULL, NULL, NULL),
(31, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9500.00, 'Success', '2025-09-04 12:50:00', NULL, NULL, NULL, NULL, NULL),
(32, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 'Success', '2025-09-11 03:31:58', NULL, '', 0, '', ''),
(33, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 'Success', '2025-09-11 04:04:21', NULL, '', 0, '', ''),
(34, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 'Success', '2025-09-16 04:38:15', NULL, '', 0, '', ''),
(35, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 'Success', '2025-09-17 09:56:39', NULL, '', 0, '', ''),
(36, 'Netbanking', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 'Success', '2025-09-17 09:57:22', NULL, '', 0, '', ''),
(37, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 'Success', '2025-09-20 03:43:37', NULL, '', 0, '', ''),
(38, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 'Success', '2025-09-20 04:07:46', NULL, '', 0, '', ''),
(39, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4', NULL, 840.00, 'Pending', '2025-09-27 03:36:02', 35, 'hotels1', 3, NULL, NULL),
(40, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4', NULL, 5040.00, 'Pending', '2025-09-27 03:43:23', 37, 'hotels1', 1, NULL, NULL),
(41, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4', NULL, 2880.00, 'Pending', '2025-09-27 03:44:19', 38, 'hotels1', 1, NULL, NULL),
(42, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4', NULL, 36400.00, 'Pending', '2025-09-27 05:11:53', 39, 'hotels1', 2, NULL, NULL),
(43, 'Netbanking', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4', NULL, 313740.00, 'Success', '2025-09-30 10:52:36', 40, 'homestays', 3, NULL, NULL),
(44, 'Card', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2', NULL, 69720.00, 'Pending', '2025-09-30 10:54:41', 41, 'homestays', 3, NULL, NULL),
(45, 'Netbanking', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10400.00, 'Success', '2025-10-09 11:32:08', 42, 'hotels1', 2, NULL, NULL),
(46, 'Netbanking', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 840.00, 'Success', '2025-10-09 11:36:23', 43, 'hotels1', 3, NULL, NULL),
(47, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4', NULL, 5200.00, 'Pending', '2025-10-09 14:32:29', 44, 'hotels1', 2, NULL, NULL),
(48, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4', NULL, 5200.00, 'Pending', '2025-10-10 06:13:17', 45, 'hotels1', 2, NULL, NULL),
(49, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4', NULL, 840.00, 'Pending', '2025-10-10 07:22:34', 46, 'hotels1', 3, NULL, NULL),
(50, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4', NULL, 3360.00, 'Pending', '2025-10-10 07:22:51', 47, 'hotels1', 3, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `price_ranges`
--

CREATE TABLE `price_ranges` (
  `id` int(11) NOT NULL,
  `range` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `price_ranges`
--

INSERT INTO `price_ranges` (`id`, `range`) VALUES
(1, '₹0-₹1500'),
(2, '₹1500-₹3000'),
(3, '₹3000+');

-- --------------------------------------------------------

--
-- Table structure for table `rajasthan`
--

CREATE TABLE `rajasthan` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `features` text DEFAULT NULL,
  `room` varchar(100) DEFAULT NULL,
  `rating_text` varchar(50) DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL,
  `reviews_count` varchar(50) DEFAULT NULL,
  `price_per_night_inr` int(11) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `amenities` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rajasthan`
--

INSERT INTO `rajasthan` (`id`, `name`, `location`, `features`, `room`, `rating_text`, `rating`, `reviews_count`, `price_per_night_inr`, `image_url`, `amenities`) VALUES
(1, 'Hotel Ratan Vilas', 'Bikaner', 'Free cancellation · Breakfast included', 'Comfort room', '', 9.6, '1592', 3661, 'uploads/1760947927_rajasthan1.jpg', '3-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking,Restaurant'),
(2, 'Neemrana Fort Palace', 'Alwar', 'Free airport shuttle · Breakfast included', 'Standard room', '', 8.3, '792', 8667, 'uploads/1760948002_rajasthan2.jpg', '4-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking,Restaurant'),
(3, 'Six Senses Fort Barwara', 'Barwara', 'Breakfast included', 'Premium room', '', 9.5, '2000', 14000, 'uploads/1760948088_rajasthan3.jpg', '5-star hotel,Wi-Fi,Air conditioning,Free breakfast,Restaurant'),
(4, 'The Oberi Udaivilas,Udaipur', 'Udaipur', 'Breakfast included', 'Premium room', '', 9.5, '2000', 11667, 'uploads/1760948173_rajasthan4.webp', '4-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking'),
(5, 'Shiv Vilas Resort Pvt Ltd', 'Jaipur', 'Breakfast included', 'Premium room', '', 9.5, '2000', 10000, 'uploads/1760948516_rajasthan5.jpg', '5-star hotel,Wi-Fi,Air conditioning,Free breakfast,Restaurant');

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `property_name` varchar(255) NOT NULL,
  `property_type` enum('hotel','villa','homestay','gujarat','rajasthan','mumbai') NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `address1` varchar(255) NOT NULL,
  `address2` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `check_in_date` date NOT NULL,
  `check_in_time` time NOT NULL,
  `check_out_date` date NOT NULL,
  `check_out_time` time NOT NULL,
  `room_preference` varchar(50) DEFAULT NULL,
  `adults` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','confirmed','rejected') NOT NULL DEFAULT 'confirmed',
  `property_price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`id`, `property_id`, `property_name`, `property_type`, `first_name`, `last_name`, `address1`, `address2`, `city`, `state`, `zip_code`, `phone`, `email`, `check_in_date`, `check_in_time`, `check_out_date`, `check_out_time`, `room_preference`, `adults`, `created_at`, `status`, `property_price`) VALUES
(1, 0, '', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-05', '09:49:00', '2025-09-26', '09:50:00', 'Suite', 1, '2025-09-20 04:18:58', 'rejected', 0.00),
(2, 0, '', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-18', '10:12:00', '2025-09-27', '10:13:00', 'Deluxe', 1, '2025-09-20 04:39:42', 'confirmed', 0.00),
(3, 0, '', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-05', '09:49:00', '2025-09-26', '09:50:00', 'Suite', 1, '2025-09-20 04:43:27', 'confirmed', 0.00),
(4, 0, '', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-04', '15:30:00', '2025-09-26', '15:33:00', 'Suite', 1, '2025-09-22 09:58:49', 'confirmed', 0.00),
(5, 0, '', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-04', '16:50:00', '2025-09-12', '16:50:00', 'Standard', 2, '2025-09-22 11:19:47', 'confirmed', 0.00),
(6, 0, '', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-04', '16:50:00', '2025-09-12', '16:50:00', 'Standard', 0, '2025-09-22 11:19:53', 'confirmed', 0.00),
(7, 0, '', '', 'shivi', 'patel', 'rjk', 'rjk', 'rjk', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-18', '16:58:00', '2025-09-26', '16:59:00', 'Suite', 1, '2025-09-22 11:24:54', 'pending', 0.00),
(8, 0, '', '', 'shivi', 'patel', 'rjk', ' rfvr rvre', 'rjk', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-04', '17:15:00', '2025-09-19', '17:15:00', 'Standard', 1, '2025-09-22 11:43:26', 'confirmed', 0.00),
(9, 0, '', '', 'shivi', 'patel', 'rjk', ' rfvr rvre', 'rjk', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-04', '17:15:00', '2025-09-19', '17:15:00', 'Standard', 1, '2025-09-22 11:49:50', 'confirmed', 0.00),
(10, 0, '', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-19', '17:23:00', '2025-09-05', '17:21:00', 'Standard', 1, '2025-09-22 11:50:50', 'confirmed', 0.00),
(11, 0, '', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-19', '17:23:00', '2025-09-05', '17:21:00', 'Standard', 1, '2025-09-22 11:51:49', 'confirmed', 0.00),
(12, 0, '', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-11', '16:14:00', '2025-09-26', '16:15:00', 'Standard', 2, '2025-09-23 10:41:23', 'confirmed', 0.00),
(13, 0, '', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-19', '20:25:00', '2025-09-25', '20:25:00', 'Deluxe', 1, '2025-09-24 14:51:55', 'confirmed', 0.00),
(14, 0, '', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-04', '21:11:00', '2025-09-18', '21:11:00', 'Standard', 1, '2025-09-24 15:39:20', 'confirmed', 0.00),
(15, 0, '', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-19', '13:57:00', '2025-09-27', '13:59:00', 'Standard', 1, '2025-09-25 08:24:57', 'confirmed', 0.00),
(16, 0, '', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-18', '18:03:00', '2025-09-27', '17:03:00', 'Suite', 1, '2025-09-25 08:33:14', 'confirmed', 0.00),
(17, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-17', '14:49:00', '2025-09-18', '14:49:00', 'Standard', 2, '2025-09-25 09:15:20', 'confirmed', 2600.00),
(18, 3, 'Silver Send Beach Resort Neil,Andaman', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-18', '14:56:00', '2025-09-26', '14:56:00', 'Deluxe', 2, '2025-09-25 09:22:36', 'confirmed', 420.00),
(19, 3, 'Silver Send Beach Resort Neil,Andaman', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-26', '14:00:00', '2025-09-26', '14:00:00', 'Standard', 1, '2025-09-25 09:28:10', 'confirmed', 420.00),
(20, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-04', '15:06:00', '2025-09-26', '15:08:00', 'Standard', 1, '2025-09-25 09:34:59', 'confirmed', 2600.00),
(21, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-05', '15:10:00', '2025-09-26', '15:13:00', 'Suite', 1, '2025-09-25 09:39:08', 'confirmed', 2600.00),
(22, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-11', '15:00:00', '2025-09-26', '15:02:00', 'Standard', 1, '2025-09-25 10:27:56', 'confirmed', 2600.00),
(23, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-18', '16:18:00', '2025-09-26', '19:14:00', 'Standard', 2, '2025-09-25 10:44:52', 'confirmed', 2600.00),
(24, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-18', '19:27:00', '2025-09-12', '16:29:00', 'Standard', 2, '2025-09-25 10:57:36', 'confirmed', 2600.00),
(25, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-04', '16:55:00', '2025-09-19', '19:54:00', 'Suite', 1, '2025-09-25 11:24:57', 'confirmed', 2600.00),
(26, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-04', '16:41:00', '2025-09-11', '16:40:00', 'Standard', 1, '2025-09-26 11:09:12', 'confirmed', 2600.00),
(27, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-11', '07:58:00', '2025-09-26', '07:59:00', 'Standard', 1, '2025-09-27 02:25:18', 'confirmed', 2600.00),
(28, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-12', '08:03:00', '2025-09-18', '08:04:00', 'Standard', 1, '2025-09-27 02:31:33', 'confirmed', 2600.00),
(29, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-17', '08:18:00', '2025-09-18', '08:18:00', 'Standard', 3, '2025-09-27 02:44:48', 'confirmed', 2600.00),
(30, 3, 'Silver Send Beach Resort Neil,Andaman', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-18', '08:32:00', '2025-09-12', '08:32:00', 'Standard', 2, '2025-09-27 03:02:50', 'confirmed', 420.00),
(31, 3, 'Silver Send Beach Resort Neil,Andaman', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-18', '08:32:00', '2025-09-12', '08:32:00', 'Standard', 2, '2025-09-27 03:04:06', 'confirmed', 420.00),
(32, 3, 'Silver Send Beach Resort Neil,Andaman', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-18', '08:44:00', '2025-09-25', '08:44:00', 'Standard', 2, '2025-09-27 03:11:19', 'confirmed', 420.00),
(33, 3, 'Silver Send Beach Resort Neil,Andaman', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-20', '08:50:00', '2025-09-26', '08:49:00', 'Deluxe', 2, '2025-09-27 03:16:52', 'pending', 420.00),
(34, 3, 'Silver Send Beach Resort Neil,Andaman', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-04', '08:51:00', '2025-09-19', '08:54:00', 'Standard', 2, '2025-09-27 03:20:52', 'confirmed', 420.00),
(35, 3, 'Silver Send Beach Resort Neil,Andaman', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-19', '09:07:00', '2025-09-20', '09:08:00', 'Deluxe', 2, '2025-09-27 03:35:02', 'rejected', 420.00),
(36, 3, 'Silver Send Beach Resort Neil,Andaman', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-18', '09:13:00', '2025-09-28', '09:13:00', 'Standard', 2, '2025-09-27 03:40:21', 'confirmed', 420.00),
(37, 1, 'TAJ Exotica Resort&spa,Andamans', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-05', '09:14:00', '2025-09-19', '09:13:00', 'Deluxe', 2, '2025-09-27 03:43:07', 'pending', 180.00),
(39, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-19', '10:45:00', '2025-09-26', '10:46:00', 'Deluxe', 2, '2025-09-27 05:11:53', 'confirmed', 2600.00),
(40, 3, 'Alaya Stays Hotel Emperor Plans,Delhi', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-17', '16:22:00', '2025-09-26', '16:21:00', 'Suite', 1, '2025-09-30 10:48:40', 'confirmed', 34860.00),
(41, 3, 'Alaya Stays Hotel Emperor Plans,Delhi', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-09-12', '20:24:00', '2025-09-13', '16:28:00', 'Standard', 2, '2025-09-30 10:54:41', 'confirmed', 34860.00),
(42, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-10-08', '18:01:00', '2025-10-10', '17:05:00', 'Standard', 2, '2025-10-09 11:32:08', 'confirmed', 2600.00),
(43, 3, 'Silver Send Beach Resort Neil,Andaman', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-10-08', '17:09:00', '2025-10-09', '17:09:00', 'Deluxe', 2, '2025-10-09 11:36:23', 'confirmed', 420.00),
(44, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-10-08', '23:02:00', '2025-10-09', '20:05:00', 'Standard', 2, '2025-10-09 14:32:29', 'confirmed', 2600.00),
(45, 2, 'Radisson Blu Hotels,Guwahati,Assam', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-10-15', '16:42:00', '2025-10-16', '11:46:00', 'Standard', 2, '2025-10-10 06:13:17', 'confirmed', 2600.00),
(46, 3, 'Silver Send Beach Resort Neil,Andaman', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-10-15', '14:52:00', '2025-10-16', '16:52:00', 'Deluxe', 2, '2025-10-10 07:22:34', 'confirmed', 420.00),
(47, 3, 'Silver Send Beach Resort Neil,Andaman', '', 'shivi', 'patel', 'deervv', ' rfvr rvre', 'sayla', 'gujarat', '12345', '(123) 456-7890', 'harsh@gmail.com', '2025-10-15', '14:52:00', '2025-10-17', '16:52:00', 'Deluxe', 4, '2025-10-10 07:22:51', 'confirmed', 420.00);

-- --------------------------------------------------------

--
-- Table structure for table `rooms_guests`
--

CREATE TABLE `rooms_guests` (
  `id` int(11) NOT NULL,
  `option` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms_guests`
--

INSERT INTO `rooms_guests` (`id`, `option`) VALUES
(1, '2 Adults, 1 Room'),
(2, '1 Adult, 1 Room'),
(3, '3 Adults, 2 Rooms');

-- --------------------------------------------------------

--
-- Table structure for table `villas`
--

CREATE TABLE `villas` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `features` text DEFAULT NULL,
  `room` varchar(100) DEFAULT NULL,
  `rating_text` varchar(50) DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL,
  `reviews_count` varchar(50) DEFAULT NULL,
  `price_per_night_inr` int(11) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `amenities` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `villas`
--

INSERT INTO `villas` (`id`, `name`, `location`, `features`, `room`, `rating_text`, `rating`, `reviews_count`, `price_per_night_inr`, `image_url`, `amenities`) VALUES
(1, 'SaffronStays Verandah By Valley,Panchgani', 'Panchgani', 'Free cancellation · Breakfast included', 'Comfort room', 'Excellent', 9.6, '1592', 14940, 'uploads/1760944368_villa1.jpg', '3-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking,Restaurant'),
(2, 'Reunion Ocean Elite (Beach House),Karnataka', 'Karnataka', 'Free airport shuttle · Breakfast included', 'Standard room', 'Good', 8.3, '792', 21580, 'uploads/1760944478_villa2.jpg', '4-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking,Restaurant'),
(3, 'StayVista at Estate 10 By Tarika,New Delhi', 'New Delhi', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '2000', 34860, 'uploads/1760944547_villa3.jpg', '5-star hotel,Wi-Fi,Air conditioning,Free breakfast,Restaurant'),
(4, 'Seclude Pangot Perch,Uttrakhand', 'Uttrakhand', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '2000', 34860, 'uploads/1760944615_villa4.jpg', '4-star hotel,Wi-Fi,Air conditioning,Free breakfast,Free parking'),
(5, 'Hill Top Luxury Villa Mapusa,Goa', 'Goa', 'Breakfast included', 'Premium room', 'Excellent', 9.5, '2000', 34860, 'uploads/1760944668_villa5.jpg', '5-star hotel,Wi-Fi,Air conditioning,Free breakfast,Restaurant');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aboutus`
--
ALTER TABLE `aboutus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_login`
--
ALTER TABLE `admin_login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `destinations`
--
ALTER TABLE `destinations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer_content`
--
ALTER TABLE `footer_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gujarat`
--
ALTER TABLE `gujarat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homestays`
--
ALTER TABLE `homestays`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotels1`
--
ALTER TABLE `hotels1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mumbai`
--
ALTER TABLE `mumbai`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `my_bookings`
--
ALTER TABLE `my_bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `price_ranges`
--
ALTER TABLE `price_ranges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rajasthan`
--
ALTER TABLE `rajasthan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms_guests`
--
ALTER TABLE `rooms_guests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `villas`
--
ALTER TABLE `villas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aboutus`
--
ALTER TABLE `aboutus`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_login`
--
ALTER TABLE `admin_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `destinations`
--
ALTER TABLE `destinations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `footer_content`
--
ALTER TABLE `footer_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gujarat`
--
ALTER TABLE `gujarat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `homestays`
--
ALTER TABLE `homestays`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hotels1`
--
ALTER TABLE `hotels1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `mumbai`
--
ALTER TABLE `mumbai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `my_bookings`
--
ALTER TABLE `my_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `price_ranges`
--
ALTER TABLE `price_ranges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rajasthan`
--
ALTER TABLE `rajasthan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `rooms_guests`
--
ALTER TABLE `rooms_guests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `villas`
--
ALTER TABLE `villas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
