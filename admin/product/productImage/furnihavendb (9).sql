-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2024 at 05:55 PM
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
(16, 33),
(17, 34),
(18, 35);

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
(208, 1, 29, 1),
(212, 18, 25, 1);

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
(157, '2024-12-15 11:11:47', '2024-12-18', 50, 18, 'Pampanga', 'Sa', 'San Jose', '0608 Proper', 2015, 'Undelivered'),
(158, '2024-12-16 12:57:22', '2024-12-19', 19379, 34, 'Pampanga', 'Apalit', 'Sampaloc', 'Sitio Tagulud', 2003, 'Delivered'),
(159, '2024-12-16 13:02:24', '2024-12-19', 19000, 35, 'kupal', 'Apalit', 'Kupal', 'kupal', 143, 'Delivered'),
(160, '2024-12-16 13:03:50', '2024-12-19', 100, 35, 'kupal', 'Apalit', 'Kupal', 'kupal', 143, 'Delivered');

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
(158, 157, 1, 50, 30),
(159, 158, 1, 19379, 26),
(160, 159, 4, 4750, 25),
(161, 160, 2, 50, 30);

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
(32, 'Zibby Sofa', 193949, 20, 'productImage/240676-001_FRT_1.webp', 'productImage/240676-001_PRM_1.webp', 'productImage/240676-001_BCK_1.webp', 'Living Room', 'You can sink right into the plush comfort of this modern sofa. Wide channel tufting softens its overstuffed silhouette, inspiring a cloud-like look and feel. With its long couch seat and performance upholstery, Zibby is the perfect anchor for an everyday living space that feels relaxed and inviting.'),
(33, ' Niven Sofa', 252681, 20, 'productImage/NIVEN-SOFA_98__CHOCOLATE_COGNACVELVET.webp', 'productImage/2-SITECROP_97be37a7-8dfb-4797-aab5-0e8cfe688da3.webp', 'productImage/1-SITECROP_6b95a954-ec59-4857-a966-1220368ca826.webp', 'Living Room', 'Tailor your look for transitional appeal with this beautiful sofa. Loose back cushions let you sink in for effortless comfort, while tapered legs add an elevated touch for an elegant profile in the room. We love the versatility of this sofa for both traditional and modern home designs.'),
(38, 'Cara Sectional Sofa', 340867, 25, 'productImage/CARA-SECTIONAL_ROSEVINTAGEVELVET.webp', 'productImage/2-SITECROP_b4fefa89-6e7f-4007-83fe-d22cf71500f6.webp', 'productImage/1-SITECROP_41ce8182-3aa0-4ebc-a32e-49c3e73d669d.webp', 'Living Room', 'Cara brings a clean, pared-down look to the kidney bean sofa—in a sectional design for dynamic seating. The unique silhouette adds an artful edge that will elevate your space with understated impact. Float this sectional sofa in the room to anchor a conversational space where social occasions fold into a comfortable everyday living space. Bespoke upholstery lets you style the look to suit.'),
(39, 'Babs Accent Chair', 110998, 25, 'productImage/BABS-ACCENT-CHAIR-BY-SARAH-SHERMAN-SAMUEL_APRICOTMINICORDUROY_2_43973269-af3b-45d5-8bb8-be46c933852e.webp', 'productImage/Lulu-and-Georgia_1_SofaLivingl_0960_LIFESTYLE.webp', 'productImage/Lulu-and-Georgia_1_SofaLivingl_0948_LIFESTYLE-2.webp', 'Living Room', 'The Babs accent chair offers plush comfort with an iconic look. Channel tufting creates a neatly stacked effect, fashioning a modern chair that\'s distinctive, chic, and inviting. This piece is from our exclusive Sarah Sherman Samuel collaboration and features all the trademarks of her warm, edited style.'),
(40, 'Jace Round Coffee Table', 15499, 10, 'productImage/jd-1035-03_1.webp', 'productImage/SeatingVignetteI-SITECROP-3_1_1.webp', 'productImage/20200909-fall_cap_10552-newest_fixed_wall-site_crop_1_86a5fc81-1c07-4deb-be9c-d7ad9900fb65.jpg', 'Living Room', 'Constructed with solid wood in a classic silhouette, the Jace Round Coffee Table features a spherical base completed with a spacious table top, providing ample space for decor or beverages. The beautiful natural pattern of the acacia wood provides visual interest, making this the perfect coffee table for any living room design.'),
(41, ' Devlin Stool', 26338, 30, 'productImage/DevlinStool.webp', 'productImage/devlin-stools.webp', 'productImage/20190827-85th_st_home22806-2-low_res_6.webp', 'Living Room', 'This unique accent piece provides two-fold functionality. Perfect in a reading nook, this reclaimed elm wood item acts as a stool or low table, and the shelf below provides storage for magazines and books.'),
(42, 'Topia Oval Coffee Table', 11498, 15, 'productImage/TopiaCoffeeTable-Natural16980_a66e394d-7b60-492b-a869-c2615e74c225.webp', 'productImage/LivingRoom2_18877-SITECROP_490135c9-1b45-4bb4-9bf4-9099ac974afb.webp', 'productImage/MAIN-LivingRoom1_18352-SITECROP-6.webp', 'Living Room', 'Anchor your lounge with this ash coffee table from the exclusive Ginny Macdonald collection for Lulu and Georgia. Inspired by Ginny\'s English heritage and fondness for handcrafted details, each piece in the collection fuses her British roots with her California lifestyle. Turned legs add a touch of drama to this oval coffee table, while a discreet drawer and open lower shelf offer space for storage and decor.'),
(43, 'Fletcher Console Table', 12998, 20, 'productImage/FletcherConsoleTable_Cocoa__A0658344_Product_2668.webp', 'productImage/Lulu-and-Georgia_3_ConsoleVignette_501_Art_Site-Crop_Lifestyle.webp', 'productImage/Lulu-and_Georgia_2_BallroomLivingRoom_JME0528_LIFESTYLE.webp', 'Living Room', 'Natural grain texture takes a sculptural turn in our Fletcher console table. The modern silhouette is defined by its chunky tapered legs and a crescent-shaped top with fluting along the sides. With its sturdy bearing and a drawer for added storage, this unique console table is the perfect way to set the tone for an artful edit, whether in your entryway or living room.'),
(44, 'Gally Indoor / Outdoor Chaise', 4899, 30, 'productImage/GallyIndoorOutdoorChaise_Natural_A0657100_Product_0171.webp', 'productImage/Lulu-and-Georgia_SSS_LivingRoom2_2249_site-crop_Lifestyle-2.webp', 'productImage/Lulu-and-Georgia_SSS_LivingRoom2_2313-4_site-crop_Lifestyle.webp', 'Outdoor', 'Showcasing a modern design steeped in texture, this outdoor chaise is the perfect place to enjoy a laid-back afternoon from poolside to terrace. Alone or styled as a pair, this chaise provides breezy comfort with a sturdy teak frame and adjustable all-weather wicker seat.'),
(45, 'Aisha Indoor / Outdoor Sofa', 6788, 20, 'productImage/AishaIndoorOutdoorSofa_Natural_28_Dia_A0657096_Product_0071.webp', 'productImage/Lulu-and-Georgia_SSS_LivingRoom2_1842_site-crop_Lifestyle_1.jpg', 'productImage/Lulu-and-Georgia_SSS_LivingRoom2_1859v1_site-crop_Lifestyle_1.webp', 'Outdoor', 'out. It delivers exceptional comfort and support with white cushions and a natural finish—neutral colors for the perfect accent in any setting. This wicker sofa chair features a sturdy frame with wide track arms to create a relaxed place to lounge.'),
(46, ' Ferran Indoor / Outdoor Accent Chair', 2999, 20, 'productImage/FerranIndoorOutdoorAccentChair_Natural_37_Dia_A0657098_Product_0272.webp', 'productImage/Lulu-and-Georgia_SSS_Living1_0576_FerranAccentChair_LIFESTYLE_Site-Crop_Lifestyle.webp', 'productImage/Lulu-and-Georgia_SSS_01_OutdoorSeatingArea_0955copy_site-crop_Lifestyle.webp', 'Outdoor', 'A modern silhouette infuses this indoor / outdoor accent chair with sculptural flair. Its contoured back and tapered pedestal base create a striking silhouette, while the natural finish instills warmth. Performance cushions complete the look, inviting comfort with easy-care appeal for a versatile lounge chair you\'ll love.'),
(47, ' Marisol Indoor / Outdoor Accent Chair', 3899, 20, 'productImage/MarisolIndoorOutdoorAccentChair_Natural_A0657110_Product_0208.webp', 'productImage/Lulu-and-Georgia_SSS_LivingII_0402_LIFESTYLE_Site-Crop_Lifestyle-3.webp', 'productImage/Lulu-and-Georgia_SSS_LivingII_0149_LIFESTYLE.-V2psd_Site-Crop_Lifestyle_1.webp', 'Outdoor', 'Make it a Sarah Sherman Samuel season with this exclusive outdoor collection. The Marisol chair offers wicker seating reimagined with its sculptural form, contoured for comfort. This outdoor accent chair is from our long-running collaboration and features all the trademarks of Sarah\'s warm, edited style.'),
(48, 'Argos Lantern', 999, 40, 'productImage/ArgosLantern_LargeA0658017_Product_0720.webp', 'productImage/Lulu-and-Georgia_LivingRoom2_1688_Site-Crop_Lifestyle.webp', 'productImage/ArgosLantern_LargeA0658017_Product_0722.webp', 'Outdoor', 'From the first warm evenings in spring to crisp fall nights, this modern lantern candleholder brings welcoming warmth to your deck or patio. A chic patio companion, its natural finish and open weave allow light to filter through, creating the perfect ambiance for outdoor hangs.'),
(49, ' Kibby Lantern', 1299, 40, 'productImage/KibbyLanternbySarahShermanSamuel_Small_24__A0657303_Product_0350.webp', 'productImage/Lulu-and-Georgia_SSS_CandleLantern_1864_LIFESTYLE_Site-Crop_Lifestyle.webp', 'productImage/KibbyLanternbySarahShermanSamuel_Small_24__A0657303_Product_0354.webp', 'Outdoor', 'Make it a Sarah Sherman Samuel season with this exclusive outdoor collection. The Kibby lantern brings candlelight anywhere with its artisan-crafted iron stand made to sit or hang. The glass hurricane holds 3\" pillar candles. This lantern is from our long-running collaboration and features all the trademarks of Sarah\'s warm, edited style.'),
(50, ' Luzita Outdoor Round Umbrella', 3989, 40, 'productImage/242876-001_FRT_1.webp', 'productImage/242876-001_ESS_1.webp', 'productImage/242876-001_DET_1.webp', 'Outdoor', 'Whether it\'s an al fresco brunch or backyard pool day, enjoying the outdoors at home is about being among the elements without being in them. The Luzita umbrella pairs timeless Campaign-style touches like a teak pole, leather accents, and a smooth pulley system with a modern canopy for durability and protection from the sun. The round canopy offers versatile coverage for every setting, from seating areas to a bistro table.'),
(51, 'Sanchez Planter', 1299, 899, 'productImage/240469-001_FRT_1.webp', 'productImage/240469-001_ESS.webp', 'productImage/240469-001_PRM_1.webp', 'Outdoor', 'With clean lines and a polished finish, this concrete planter offers the perfect base for spring blooms and verdant textures. Whether greening your entryway or curating a terrace oasis, this versatile planter lets you layer dimension into your outdoor design with an understated touch.'),
(52, ' Topia Dining Table', 17489, 20, 'productImage/Lulu-and-Georgia_TopiaRectangleDiningTable_Natural_A0658370_0068_product.webp', 'productImage/Lulu-and-Georgia_4_HolidayDining_649_Site-Crop_Lifestyle.webp', 'productImage/Lulu-and-Georgia_TopiaRectangleDiningTable_Natural_A0658370_0081_product.webp', 'Dining', 'Bring a statement to dining with this wood table from the exclusive Ginny Macdonald collection for Lulu and Georgia. Inspired by Ginny\'s English heritage and fondness for handcrafted details, each piece in the collection fuses traditional notes from her British roots with her California lifestyle. Turned legs add a touch of drama to the dining table\'s sleek silhouette.'),
(53, 'Alvaro Dining Table', 105879, 20, 'productImage/DIN00345_Product.webp', 'productImage/Lulu-and-Georgia-DiningRoom1_Evergreen1_Version3_Site-Crop_Lifestyle_1.webp', 'productImage/DIN00345_1_Product.webp', 'Dining', 'Set a new foundation for dining with the Alvaro table. Two inverted arched legs offer a sturdy bearing with a stately presence in the room. A brown oil finish highlights the grain of this ash wood dining table in a beautiful, deep tone, set for transitional appeal.'),
(54, ' Ramoon Dining Table', 176253, 20, 'productImage/RamoonDiningTablebyCarlyCushnie_RoseMarble_A0658047_Product_0139.webp', 'productImage/Lulu-and-Georgia_Site-Crop_6_DiningRoom2_10776_LIFESTYLE_1_414b082b-a854-4ee8-acbe-df8c812aa0a0.webp', 'productImage/Lulu-and-Georgia_Site-Crop_6_DiningRoom2_10872_LIFESTYLE.webp', 'Dining', 'Fashion designer and creative director Carly Cushnie brings her celebrated sense of style to interiors with her first-ever line of furniture exclusively for Lulu and Georgia. From family meals to entertaining, this all-marble dining table adds the perfect touch of polish. The table\'s rich rose marble is treated with sleek lines and soft edges to cut a stunning silhouette, set for every occasion.'),
(55, 'Rutherford Oval Dining Table', 152737, 30, 'productImage/Lulu-and-Georgia_RutherfordOvalDiningTable_NaturalOak_A0658518_product_0088_08309948-7c23-4b1f-8087-4dbb3a5cdfc8.webp', 'productImage/Lulu-and-Georgia_NamanRugLifestyle_nosconce_Site-crop_Lifestyle_a163b02e-0775-411c-8371-e5681d07187a.webp', 'productImage/Lulu-and-Georgia_RutherfordOvalDiningTable_NaturalOak_A0658518_product_0089_da313c05-c053-461e-b423-495093ae6940.webp', 'Dining', 'With its fluted base and beautiful grain, the Rutherford dining table brings vintage inspiration to a modern design. Its oval shape offers plenty of space to gather with a soft yet grounding presence in the room. We love this wood table for a clean, edited look where a curated table scape adds color and texture.'),
(56, ' Halbrook Dining Chair', 4399, 50, 'productImage/HalbrookDiningChair_Setof2_bySarahShermanSamuel_Sienna_A0656444_4171_Product.webp', 'productImage/Lulu-and-Georgia_HalbrookDiningChair_Setof2_bySarahShermanSamuel_Sienna_A0656444-Studio-Lifestyle8_Site-Crops_Lifestyle_1.webp', 'productImage/Lulu-and-Georgia-DiningRoomII_Evergreen_0159_LIFESTYLE_Site-Crop_Lifestyle_3580bd68-810e-4487-ba8b-9e4e7292baa3.webp', 'Dining', 'Set a place for effortless elegance with these tone-setting dining chairs. Allover upholstery brings a crisp, tailored look to the sculptural silhouette offering soft comfort with style to spare. This dining chair set is from our exclusive Sarah Sherman Samuel collaboration and features all the trademarks of her warm, edited style.'),
(57, 'Truett Dining Chair Ivory Basketweave', 2927, 40, 'productImage/TruettDiningChair_IvoryBasketweave_A0657257_Product_0563.webp', 'productImage/Lulu-and-Georgia_8_ParlorDiningRoom-Holiday_0656_LIFESTYLE_Site-Crop_Lifestyle.webp', 'productImage/Lulu-and-Georgia_04_Dining2_1080_SITE-CROP_LIFESTYLE_2.webp', 'Dining', 'The Truett dining chair delivers a modern style with a natural, grounded feel. This modern dining seat is perfect for kitchens or dining rooms where a minimalist curation creates a light, livable space.'),
(60, ' Halloway Platform Bed', 22298, 20, 'productImage/1010FLRBEDPRSTRTNOCHOGA_1.webp', 'productImage/1010FLRBEDPRSTRTNOCHOGA_2.webp', 'productImage/Lulu-and-Georgia_8_Bedroom1_686_Site-crop_2_Lifestyle.webp', 'Bedroom', 'The Halloway bed brings a clean-lined elegance to your bedroom edit. The headboard and footboard echo each other with a linear profile softened by allover upholstery that continues on the bed frame. A beautiful selection of bespoke fabrics lets you style the look to suit.'),
(62, 'Bishop Platform Bed', 24298, 20, 'productImage/2.webp', 'productImage/22.webp', 'productImage/222.webp', 'Bedroom', 'The Bishop bed is set for understated impact. Allover upholstery on the bed frame and headboard fashions a clean, luxurious look ready to style to your space in a beautiful range of fabric options. Contrast piping outlines the headboard, bringing a crisp line to the soft, velvet form.'),
(63, 'Hannah Platform Bed', 19999, 20, 'productImage/3.webp', 'productImage/33.jpg', 'productImage/333.webp', 'Bedroom', 'The Hannah bed offers a laid-back feel with texture for your edit. Standout elements include the woven cane panels on the head and footboard and a solid wood frame for natural grain appeal. This detail-rich platform bed offers a warm anchor piece to build your style around.'),
(66, 'Prue Indoor / Outdoor Dining Chair', 1595, 40, 'productImage/asdasdasd.webp', 'productImage/asdasda.webp', 'productImage/asshhj.webp', 'Dining', 'Prue proves the adage that elegance is in simplicity. The pared-back design of this woven dining chair ensures every touch stands out, from the solid teak frame to the synthetic rush seat. Whether bringing fresh texture to fine dining or elevating an al fresco set, this versatile dining seat is set for every table.'),
(67, 'New Aniston Dining Chair', 1698, 40, 'productImage/1asdasdasd.webp', 'productImage/11asdasd.webp', 'productImage/111asdasdasd.webp', 'Dining', 'With a classic pairing of wood grain and cane, these dining chairs are a stylish addition to your table. An upholstered seat finishes the shaped frame with comfort and elegance.'),
(68, ' Lama Platform Bed', 22596, 20, 'productImage/LAMA-PLATFORM-BED-BY-DISC-INTERIORS.webp', 'productImage/Lulu-and-Georgia_Bedroom-3-141_Site-Crop_LIFESTYLE_f206bb87-53aa-4796-830e-ca970153e8f6.webp', 'productImage/Lulu-and-Georgia_Bedroom-3-206_Site-Crop_LIFESTYLE_538e616c-85e0-4094-a8d2-7b590e2e9a8e.webp', 'Bedroom', 'DISC Interiors emphasizes people and place in their designs, creating spaces that find balance and impact through thoughtful curation. They bring that same philosophy to this collection with pieces that invite you to live in comfort and love your surroundings. Architectural lines give this platform bed a sculptural bearing, making it the perfect centerpiece for a modern bedroom edit. The gentle silhouette and upholstered bed frame inspire a serene, grounding feel.'),
(69, 'Norma 6-Drawer Dresser', 15273, 20, 'productImage/Norma6-DrawerDresser_Natural__A0658352_Product_2588.webp', 'productImage/Norma6-DrawerDresser_Natural__A0658352_Product_2592.webp', 'productImage/Lulu-and_Georgia_13_DresserVignette_1414_LIFESTYLE.webp', 'Bedroom', 'Our Norma dresser offers natural grain texture with a twist. The clean wood silhouette is offset by turned legs and wavy brass-finished handles, bringing a modern edge to the versatile design. Six soft-close drawers add a touch of elegance with spacious storage inside.'),
(70, 'Bethany Dresser', 8989, 30, 'productImage/bethany-chest-gray_4_010c65b8-5686-4be1-8eca-bd6ca4edfafe.webp', 'productImage/bethany-chest-gray_1_2_ea3ab0ef-efa3-41d0-ac5c-0b1bcf9fe2bd.webp', 'productImage/bethany-chest-gray_4_1.webp', 'Bedroom', 'A richly-grained pine finish contrasts with the curved silhouette of the Bethany dresser for a vintage-inspired feel in your bedroom. Three spacious drawers offer plenty of storage space, while antiqued brass ring pulls add a refined finishing touch.'),
(71, ' Avalon Wide 6-Drawer Dresser', 9899, 40, 'productImage/109065-002_frt_1_d69cc1dd-11a9-405a-8c06-dc1f219e884a.webp', 'productImage/109065-002_prm_1_f2d56ee2-7af9-4efa-872e-1a23313ed106.webp', 'productImage/109065-002_det_7_60e6b640-d0dd-428a-a25b-c3783be2d0c3.webp', 'Bedroom', 'With its clean lines, sandy finish, and leather accents, this dresser brings a refined, minimalist effect to your bedroom. Constructed from solid oak and an oak veneer, it\'s complemented by iron hardware and wrapped in tan top-grain leather. Six roomy drawers provide tons of storage space.'),
(72, 'Raphael Dresser', 12999, 30, 'productImage/Raphael6DrawerDresser_HoneyOak_A06560782191_Product.webp', 'productImage/Raphael6DrawerDresser_HoneyOak_A06560782192_Product.webp', 'productImage/Lulu-and-Georgia_RaphaelDresser_0244_Site-Crop_Lifestyle_b2c47130-e661-464e-95b4-cfdbec00db09.webp', 'Bedroom', 'Our Raphael dresser offers a profile that\'s sculptural and modern yet grounded in natural grain appeal. Six spacious, push-to-open drawers bring a seamless elegance to this dresser for an elevated bedroom feel.');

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
(32, 262, 111, 74),
(33, 248, 104, 91),
(34, 96, 101, 76),
(37, 96, 101, 76),
(38, 368, 177, 76),
(39, 96, 101, 76),
(40, 50, 88, 30),
(41, 45, 35, 43),
(42, 139, 81, 43),
(43, 56, 43, 32),
(44, 20, 9, 2),
(45, 67, 54, 89),
(46, 3, 4, 5),
(47, 12, 45, 12),
(48, 11, 13, 12),
(49, 22, 46, 68),
(50, 299, 299, 259),
(51, 55, 55, 55),
(52, 101, 213, 76),
(53, 218, 106, 75),
(54, 249, 96, 76),
(55, 240, 101, 76),
(56, 49, 43, 101),
(57, 55, 48, 86),
(58, 49, 58, 87),
(59, 44, 51, 78),
(60, 205, 243, 124),
(61, 203, 238, 93),
(62, 193, 236, 127),
(63, 198, 210, 118),
(64, 152, 48, 83),
(65, 172, 50, 83),
(66, 30, 35, 36),
(67, 47, 49, 49),
(68, 233, 236, 121),
(69, 172, 50, 12),
(70, 111, 58, 88),
(71, 158, 49, 53),
(72, 185, 85, 78);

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
(33, 'Wendell', 'Santos', 'rjdvd0615@gmail.com', '$2y$10$vXzJ7YAR08N39lWZ8vx1De3VsHxBT4DFFXVw.K7iH9z6QR6.wQLxK', '', '', '', '', NULL, 0, 0),
(34, 'Kristan', 'Ordonez', 'kristan2903@gmail.com', '$2y$10$TFl4oLIUgZIlVeh4TMjayOCANEkxie8MvkwQ175HaNx386Z7d7712', 'Pampanga', 'Apalit', 'Sampaloc', 'Sitio Tagulud', 2003, 30621, 0),
(35, 'borat', 'borat', 'kupal1234@gmail.com', '$2y$10$g700n1jQ8sKcN//ZyQcyZeIOwsGxJklw/qe8aJK8Meq5VMXUypCEm', 'kupal', 'Apalit', 'Kupal', 'kupal', 143, 980900, 0);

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
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `cart_item`
--
ALTER TABLE `cart_item`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=213;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=161;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `order_details_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=162;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `Product_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
