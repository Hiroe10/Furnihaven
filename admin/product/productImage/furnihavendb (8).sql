-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2024 at 06:07 PM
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
-- Database: `furnihavendb`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`) VALUES
(1, 18),
(2, 19),
(3, 20),
(4, 21),
(5, 22),
(6, 23),
(7, 24),
(8, 25),
(9, 26),
(10, 27),
(11, 28),
(12, 29),
(13, 30),
(14, 31),
(15, 32),
(16, 33);

-- --------------------------------------------------------

--
-- Table structure for table `cart_item`
--

CREATE TABLE `cart_item` (
  `cart_item_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_item`
--

INSERT INTO `cart_item` (`cart_item_id`, `cart_id`, `product_id`, `quantity`) VALUES
(208, 1, 29, 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `expected_delivery` date DEFAULT NULL,
  `total_amount` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `province` varchar(200) NOT NULL,
  `city` varchar(200) NOT NULL,
  `baranggay` varchar(200) NOT NULL,
  `extension` varchar(200) NOT NULL,
  `postal` int(11) DEFAULT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `order_date`, `expected_delivery`, `total_amount`, `user_id`, `province`, `city`, `baranggay`, `extension`, `postal`, `status`) VALUES
(127, '2024-12-14 16:41:07', '2024-12-15', 256500, 26, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(128, '2024-12-15 04:19:48', '2024-12-15', 237500, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Delivered'),
(129, '2024-12-14 16:41:07', '2024-12-15', 968950, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(130, '2024-12-14 16:41:07', '2024-12-17', 968950, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(131, '2024-12-14 16:41:07', '2024-12-17', 50, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(132, '2024-12-14 16:41:07', '2024-12-17', 50, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(133, '2024-12-14 16:41:07', '2024-12-17', 9500, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(134, '2024-12-14 16:41:07', '2024-12-17', 50, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(135, '2024-12-14 16:41:07', '2024-12-17', 50, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(136, '2024-12-14 16:41:07', '2024-12-17', 5, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(137, '2024-12-14 16:41:07', '2024-12-17', 50, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(138, '2024-12-14 16:41:07', '2024-12-17', 5, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(139, '2024-12-14 16:41:07', '2024-12-17', 5, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(142, '2024-12-14 16:47:04', '2024-12-17', 50, 18, 'Pampanga', 'Sa', 'San Jose', '0608 Proper', 2015, 'Delivered'),
(146, '2024-12-14 16:47:58', '2024-12-18', 50, 18, 'Pampanga', 'Sa', 'San Jose', '0608 Proper', 2015, 'Delivered'),
(149, '2024-12-14 16:52:39', '2024-12-18', 19379, 18, 'Pampanga', 'Sa', 'San Jose', '0608 Proper', 2015, 'Delivered'),
(150, '2024-12-14 17:10:06', '2024-12-18', 50, 18, 'Pampanga', 'Sa', 'San Jose', '0608 Proper', 2015, 'Delivered'),
(151, '2024-12-14 17:08:37', '2024-12-18', 50, 18, 'Pampanga', 'Sa', 'San Jose', '0608 Proper', 2015, 'Delivered'),
(152, '2024-12-14 17:10:36', '2024-12-18', 5, 18, 'Pampanga', 'Sa', 'San Jose', '0608 Proper', 2015, 'Delivered'),
(153, '2024-12-15 04:34:37', '2024-12-18', 100, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(154, '2024-12-15 04:34:37', '2024-12-18', 4750, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(155, '2024-12-15 07:57:02', '2024-12-18', 50, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(156, '2024-12-15 07:57:02', '2024-12-18', 10, 19, 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(157, '2024-12-15 11:11:47', '2024-12-18', 50, 18, 'Pampanga', 'Sa', 'San Jose', '0608 Proper', 2015, 'Undelivered');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `order_details_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`order_details_id`, `order_id`, `quantity`, `price`, `product_id`) VALUES
(109, 108, 3, 5, 29),
(110, 109, 2, 5, 29),
(111, 110, 1, 1, 31),
(112, 111, 45, 50, 28),
(113, 112, 1, 50, 28),
(114, 113, 1, 50, 28),
(115, 114, 46, 19379, 26),
(116, 115, 3, 19379, 26),
(117, 116, 1, 19379, 26),
(118, 117, 2, 4750, 25),
(119, 118, 3, 50, 30),
(120, 119, 3, 50, 30),
(121, 120, 3, 50, 30),
(122, 121, 5, 50, 30),
(123, 122, 2, 50, 30),
(124, 123, 2, 50, 30),
(125, 124, 3, 50, 30),
(126, 125, 3, 50, 30),
(127, 126, 1, 50, 30),
(128, 127, 54, 4750, 25),
(129, 128, 50, 4750, 25),
(130, 129, 50, 19379, 26),
(131, 130, 50, 19379, 26),
(132, 131, 1, 50, 30),
(133, 132, 1, 50, 30),
(134, 133, 2, 4750, 25),
(135, 134, 1, 50, 30),
(136, 135, 1, 50, 30),
(137, 136, 1, 5, 29),
(138, 137, 1, 50, 30),
(139, 138, 1, 5, 29),
(140, 139, 1, 5, 29),
(141, 140, 5, 4750, 25),
(142, 141, 1, 5, 29),
(143, 142, 1, 50, 28),
(144, 143, 1, 19379, 26),
(145, 144, 1, 50, 30),
(146, 145, 1, 19379, 26),
(147, 146, 1, 50, 30),
(148, 147, 1, 4750, 25),
(149, 148, 1, 19379, 26),
(150, 149, 1, 19379, 26),
(151, 150, 1, 50, 30),
(152, 151, 1, 50, 30),
(153, 152, 1, 5, 29),
(154, 153, 2, 50, 30),
(155, 154, 1, 4750, 25),
(156, 155, 1, 50, 30),
(157, 156, 2, 5, 29),
(158, 157, 1, 50, 30);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `Product_ID` int(11) NOT NULL,
  `Product_Name` varchar(200) NOT NULL,
  `Product_Price` int(11) NOT NULL,
  `Product_Quantity` int(11) NOT NULL,
  `Product_Image` varchar(500) NOT NULL,
  `Product_Image2` varchar(500) NOT NULL,
  `Product_Image3` varchar(500) NOT NULL,
  `Product_Category` varchar(50) NOT NULL,
  `Product_Desc` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`Product_ID`, `Product_Name`, `Product_Price`, `Product_Quantity`, `Product_Image`, `Product_Image2`, `Product_Image3`, `Product_Category`, `Product_Desc`) VALUES
(25, 'VASSHOLMEN', 4750, 41, 'productImage/vassholmen-chair-in-outdoor-black-white__1078039_pe857074_s5.avif', 'productImage/vassholmen-chair-in-outdoor-black-white__1078037_pe857076_s5.avif', 'productImage/vassholmen-chair-in-outdoor-black-white__1056211_pe848310_s5.avif', 'Living Room', 'As if taken directly from a French bistro. The style feels familiar, the materials are just as easy-care and the handwoven rattan pattern is timelessly elegant – perfect for long dinners outdoors.'),
(26, 'Heim Queen Size Bedframe', 19379, 146, 'productImage/321800000003-1_3.webp', 'productImage/321800000003-3_3.webp', 'productImage/321800000003-4_3.webp', 'Bedroom', 'HEIM/AH B1259 FARA QUEEN BED GRAY FABRIC 155X193 CM'),
(28, 'VASSHOLMEN', 50, 49, 'productImage/321800000003-1_3.webp', 'productImage/321800000003-3_3.webp', 'productImage/321800000003-4_3.webp', 'Office', 'wow'),
(29, 'VASSHOLMEN', 5, 43, 'productImage/vassholmen-chair-in-outdoor-black-white__1078037_pe857076_s5.avif', 'productImage/vassholmen-chair-in-outdoor-black-white__1056211_pe848310_s5.avif', 'productImage/vassholmen-chair-in-outdoor-black-white__1078039_pe857074_s5.avif', 'Dining', 'WEWEWWEW'),
(30, 'Gracie Bedframe Queen', 50, 6, 'productImage/321800000003-4_3.webp', 'productImage/321800000003-3_3.webp', 'productImage/321800000003-1_3.webp', 'Outdoor', 'WEWE'),
(31, 'Gracie Bedframe Queen', 1, 0, 'productImage/247e99c5-929a-47b7-bd7a-6e78c4bf6263.png', 'productImage/247e99c5-929a-47b7-bd7a-6e78c4bf6263.png', 'productImage/247e99c5-929a-47b7-bd7a-6e78c4bf6263.png', 'Outdoor', 'asd');

-- --------------------------------------------------------

--
-- Table structure for table `product_rating`
--

CREATE TABLE `product_rating` (
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `review` varchar(200) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_rating`
--

INSERT INTO `product_rating` (`user_id`, `product_id`, `rating`, `review`, `date`) VALUES
(19, 25, 4, 'Wow', '2024-12-14 12:27:47'),
(19, 25, 4, 'Wow', '2024-12-14 12:51:23'),
(18, 28, 0, '', '2024-12-14 15:39:14'),
(18, 28, 0, '', '2024-12-14 15:39:15'),
(18, 28, 4, '', '2024-12-14 15:39:18'),
(18, 28, 4, '', '2024-12-14 15:39:18'),
(18, 25, 2, '', '2024-12-14 15:39:25'),
(18, 25, 0, '', '2024-12-14 15:39:48'),
(18, 25, 0, '', '2024-12-14 15:40:25'),
(18, 25, 0, '', '2024-12-14 15:40:31'),
(18, 25, 0, '', '2024-12-14 15:41:05'),
(18, 25, 0, '', '2024-12-14 15:41:19'),
(18, 25, 0, '', '2024-12-14 15:42:06'),
(18, 25, 0, '', '2024-12-14 15:42:43'),
(18, 26, 0, '', '2024-12-14 16:25:36'),
(18, 30, 0, '', '2024-12-14 16:25:40'),
(18, 26, 0, '', '2024-12-14 16:26:56'),
(18, 25, 0, '', '2024-12-14 16:35:24'),
(18, 26, 1, '', '2024-12-14 16:44:08'),
(18, 29, 0, '', '2024-12-14 16:46:18'),
(18, 28, 0, '', '2024-12-14 16:47:04'),
(18, 30, 0, '', '2024-12-14 16:47:58'),
(18, 30, 0, '', '2024-12-14 17:08:37');

-- --------------------------------------------------------

--
-- Table structure for table `product_specs`
--

CREATE TABLE `product_specs` (
  `Product_ID` int(11) NOT NULL,
  `Length` int(11) NOT NULL,
  `Width` int(11) NOT NULL,
  `Height` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_specs`
--

INSERT INTO `product_specs` (`Product_ID`, `Length`, `Width`, `Height`) VALUES
(25, 52, 58, 92),
(26, 193, 155, 100),
(28, 50, 50, 50),
(29, 1, 1, 1),
(30, 1, 1, 1),
(31, 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(50) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(200) NOT NULL,
  `province` varchar(200) NOT NULL,
  `city` varchar(200) NOT NULL,
  `baranggay` varchar(200) NOT NULL,
  `extension` varchar(200) NOT NULL,
  `postal` int(11) DEFAULT NULL,
  `balance` int(11) NOT NULL,
  `OTP` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `firstname`, `lastname`, `email`, `password`, `province`, `city`, `baranggay`, `extension`, `postal`, `balance`, `OTP`) VALUES
(18, 'Penlu', 'Santos', 'santoswendell158@gmail.com', '$2y$10$nIZQv1uwvDVXkkI8S9EbPeqL3GL7OnIyUKYhqF1CUzsXaPEnwtN8y', 'Pampanga', 'Sa', 'San Jose', '0608 Proper', 2015, 84874, 8858),
(19, 'Ricardo Jose', 'David', 'RJ@gmail.com', '$2y$10$Jmta5YyUkUAbtnjYWXoQhOxI5O84PlmzNmI0XxcvBNq/zVrDPLLZO', 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 1001930, 1424),
(20, 'WEndell', 'Santos', 'santoswendell10@gmail.com', '$2y$10$t2NhWMDPDlVbYJC1EahrIuNsw6OLax6QGLsMg/WmWVoq8kvt2t2Q6', '', '', '', '', NULL, 0, 0),
(21, 'Wendell', 'Santos', 'Joshua@gmail.com', '$2y$10$6dVekra2kp/4qRr0p8Jy8eWgImdMqzbPQoItkHoV4/Zf8l9CwmimK', '', '', '', '', 0, 0, 0),
(22, 'Wendell', 'Santos', 'santoswendell1@gmail.com', '$2y$10$8dz5A00APeB5vqJpJn71Q.4GtTV62G0Pr4/28RBWV2AxfAdRsb3DG', '', '', '', '', 0, 0, 0),
(23, 'Wendell', 'Santos', 'santoswendell11@gmail.com', '$2y$10$IdYODOeZ7WMkMfZhlFMBQuLdIRljeiTK258jLTqqfcGxSKTC6d9sC', '', '', '', '', 0, 0, 0),
(24, 'Wendell', 'Santos', 'santoswendell111@gmail.com', '$2y$10$2URSJE1sUJsrSU5hCA8dau897OXPcFWPUsU5l1j2N5v6kGFS8As3q', '', '', '', '', 0, 0, 0),
(25, 'Darwin', 'Coleta', 'Darwin@gmail.com', '$2y$10$xQn/52KHzBgXvxppnpSMMuUhH5rwKKXBS/QwHDSpBlbIsPuF/SYQO', '', '', '', '', 0, 0, 0),
(26, 'Ponge', 'Santos', 'santoswendell1111@gmail.com', '$2y$10$pROOXuL0ssC5ZhgFu2k0oOtAH7MOpEylA4SPCNl/LlP/5T6GZ9sLG', 'Pampanga', 'San Simon', 'San Jose', '0608 Proper', 2015, 0, 0),
(27, 'WEndell', 'Santos@gmail.com', 'santoswendell100@gmail.com', '$2y$10$I0JGzpeDW1CHt7fE2WBMXOawyz6c7lPiZzXaySSMH0I92XUkKtlsi', '', '', '', '', NULL, 0, 0),
(28, 'Wendell', 'Santos', 'santoswendell1999@gmail.com', '$2y$10$KbQdRVngRfnEDTLtlzFkU.gP2C3k76vys.Hua.Hywpm8WHTlFsuBW', '', '', '', '', NULL, 0, 0),
(29, 'Wendell', 'Santos', 'santoswendell1010923019230123123ASKJDASKJDJKLASD??', '$2y$10$g8e.ZFhEXRCBrkj3aUwG7e1Ixa/k4OHV545fEcn.2dHAaH54FYJK.', '', '', '', '', NULL, 0, 0),
(30, 'Wendell', 'Jan1020050', 'asdasdasdnlkalkj1230712oui3jlawsda1723@gmail.com', '$2y$10$mgsRhtm3sfwZNdjf69dAl.nmcXZJazl3fc.IBcVVlkpeB8lnvhsxW', '', '', '', '', NULL, 0, 0),
(31, 'Wendell', 'Santos', 'saasdaljahsdjkah1238719287319273123981237asjkhdajk', '$2y$10$ghi5djTC/cyUDqRCp/53kO3jNHyi7T9OYpxB7/cchDr3z5.Sd/GYy', '', '', '', '', NULL, 0, 0),
(32, 'Wendell', 'Santos', 'santoswendell1010@gmail.com', '$2y$10$7sGYpPibJLVlBxjVwZqZOum5gmCCSPYIx9eqLPuTF6R.3uh2Rf2RK', '', '', '', '', NULL, 0, 0),
(33, 'Wendell', 'Santos', 'rjdvd0615@gmail.com', '$2y$10$vXzJ7YAR08N39lWZ8vx1De3VsHxBT4DFFXVw.K7iH9z6QR6.wQLxK', '', '', '', '', NULL, 0, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `cart_item`
--
ALTER TABLE `cart_item`
  ADD PRIMARY KEY (`cart_item_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_details_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`Product_ID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `cart_item`
--
ALTER TABLE `cart_item`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=158;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `order_details_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=159;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `Product_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
