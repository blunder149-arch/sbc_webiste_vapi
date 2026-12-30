-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 06, 2023 at 08:49 AM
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
-- Database: `sbc_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(55) NOT NULL,
  `password` varchar(55) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`) VALUES
(1, 'Admin', 'admin'),
(2, 'kiran', 'kiran');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `categories` varchar(55) NOT NULL,
  `status` tinyint(4) NOT NULL,
  `image` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `categories`, `status`, `image`) VALUES
(1, 'Bag Closer Machine', 1, '713358601_LPI-DE-DA-Bag-Closer-machine.jpg'),
(2, 'Threads', 1, '409185113_Garlon-Color-Sewing-Thread.jpg'),
(3, 'Armstitch Machine', 1, '580381732_502-HD-Armstrong-Sewing-Machine.jpg'),
(4, 'Bag Closer Machine Spare Parts', 1, '181037654_Bag-Machine-Close-Hook.jpg'),
(5, 'Overlock Piece Joining Machine', 1, '354129294_Revo-Overlock-Piece-Joining-Machine.jpg'),
(9, 'Conveyor Bag Closing System', 1, '335361235_5.jpg');

-- --------------------------------------------------------
--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(11) NOT NULL,
  `name` varchar(55) NOT NULL,
  `email` varchar(55) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `address` text NOT NULL,
  `msg` text NOT NULL,
  `added_on` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `name`, `email`, `phone`, `address`, `msg`, `added_on`) VALUES
(1, 'Full Name', 'emal@g.com', '1234567890', 'Address', 'Message', '2021-10-22 08:34:00');

-- --------------------------------------------------------

--
-- Table structure for table `custom_order`
--

CREATE TABLE `custom_order` (
  `id` int(11) NOT NULL,
  `cname` text NOT NULL,
  `pname` text NOT NULL,
  `email` varchar(55) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `penq` varchar(101) NOT NULL,
  `cby` varchar(55) NOT NULL,
  `city` text NOT NULL,
  `added_on` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `custom_order`
--

INSERT INTO `custom_order` (`id`, `cname`, `pname`, `email`, `phone`, `penq`, `cby`, `city`, `added_on`) VALUES
(1, 'Comapny Name', 'Contact Person', 'email@g.com', '1234567890', 'Machineries', 'Phone Or Mail', 'Address', '2021-10-23 11:02:04');

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(50) NOT NULL,
  `pincode` int(11) NOT NULL,
  `payment_type` varchar(20) NOT NULL,
  `total_price` float NOT NULL,
  `payment_status` varchar(20) NOT NULL,
  `order_status` int(11) NOT NULL,
  `txnid` varchar(20) NOT NULL,
  `mihpayid` varchar(20) NOT NULL,
  `payu_status` varchar(10) NOT NULL,
  `added_on` datetime NOT NULL,
  `cancel_order` varchar(25) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE `order_detail` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `price` float NOT NULL,
  `cancel_order` varchar(25) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_status`
--

CREATE TABLE `order_status` (
  `id` int(11) NOT NULL,
  `name` varchar(32) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `categories_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` text NOT NULL,
  `short_desc` text NOT NULL,
  `description` text NOT NULL,
  `best_seller` int(11) NOT NULL,
  `meta_title` text NOT NULL,
  `meta_desc` text NOT NULL,
  `meta_keyword` text NOT NULL,
  `status` tinyint(4) NOT NULL,
  `no1` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `categories_id`, `name`, `image`, `short_desc`, `description`, `best_seller`, `meta_title`, `meta_desc`, `meta_keyword`, `status`, `no1`) VALUES
(1, 1, 'LPI DE DA Bag Closer Double Stitch Machine', '481739561_LPI-DA-Bag-Closer-Machine.jpg', '<h5 class=\"mb-10\">Features</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">New Model : DE-DA</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Power : AC/DC MOTOR: 1/10</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Requirement : Hp Shrimp 220V, 1.5 amps</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Also available with 110V AC/DC Motor. </span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Sewing Speed : 1600 - 1800 stitches per minute 5 to 8 Bags per minute.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Type of stitch : Federal stitch type Single Thread Chain-Stitch.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Stitch Length : 3.5 stitches / Inch (25.4mm) fixed.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Type Of Bags All kinds of Multi-Wall Paper, Kraft- Paper, Burlap, Cotton, PP\\ PE, Hessian, Woven Polypropylene bags etc.</span></li>\r\n	\r\n</ul>', '<ul class=\"cmt-list cmt-list-style-icon\">\r\n<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Needle DBx1 200/25 (Groz Beckert, Germany).</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Lubricant 2T oil only.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Weight 6 Kg. 800 gms. (Including Thread Cone).</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">DIMENSIONS {17\"W)x(11\"D)x(14\"H). 44cm x29cmx36cm.</span></li>\r\n</ul>', 0, 'LPI DE DA Bag Closer Double Stitch Machine', 'Meta Description', 'Meta Keyword', 1, 0),
(2, 1, 'APL Portable Bag Closer Single Needle Machine', '643771701_APL-Portable-Bag-Closer-machine.jpg', '<p align=\"justify\">We are identified as one of the leading names in the market engaged in providing a wide range of APL Portable Bag Closer Single Needle Machine to the clients. Also, we are offering these products at very affordable rates.</p>\r\n<h5 class=\"mb-10\">Features</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Easy to use </span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Longer service life</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Enhanced performance</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Fine finish</span></li>\r\n</ul>', '<h5 class=\"mb-10\">Other Details</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Single Thread, Single Needle Chain Stitch.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Available with & without pump lubrication model.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Easy to operate.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Suitable for closing bags of Agricultural Products, Fertilizers, Chemicals, Flours Cattle Feed, Sugar, Rice and all kinds of bags used in industrial items etc.</span></li>\r\n</ul>\r\n\r\n<h5 class=\"mb-10\">Product Specifications</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>Stitch Length</b> - 7.2 mm (fixed)</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>Sewing Speed</b> - app. 400 bags per hour</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>Motor</b> - 1/10 HP x 8000 RPM 220v or 110v 1 phase 50 cycles per seconds, AC/DC</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>Needle</b> - DBx257#25</span></li>\r\n</ul>', 0, 'Meta Title', 'Meta Description', 'Meta Keyword', 1, 0),
(3, 1, 'LPI DA Bag Closer Single Stitch Machine', '111223370_LPI-DA.jpg', '<p align=\"justify\">With firm commitment towards superiority, we are involved in presenting an inclusive consignment of LPI DA Bag Closer Single Stitch Machine.</p>\r\n<h5 class=\"mb-10\">Product Details</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Robust construction </span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Longer functional life </span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Higher efficiency </span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Less maintenance </span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Trouble free performance </span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Sturdiness </span></li>\r\n</ul>', '<h5 class=\"mb-10\">Specifications</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">New Model : DA</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Power: AC/DC MOTOR: 1/10</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Requirement:Hp Shrimp 220V, 1.5 amps</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Also available with 110V AC/DC Motor. </span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Sewing Speed : 1600 -1800 stitches per minute 5 to 8 Bags per minute.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Type of stitch : Federal stitch type Single Thread Chain-Stitch.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Stitch Length : 3.5 stitches / Inch (25.4mm) fixed.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Type Of Bags All kinds of Multi-Wall Paper, Kraft- Paper, Burlap, Cotton, PP\\ PE, Hessian, Woven Polypropylene bags etc.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Needle DBx1 200/25 (Groz Beckert, Germany).</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Lubricant 2T oil only.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Weight 6 Kg. 800 gms. (Including Thread Cone).</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">DIMENSIONS {17\"W)x(11\"D)x(14\"H). 44cm x29cmx36cm.</span></li>\r\n\r\n</ul>', 0, 'LPI DA Bag Closer Single Stitch Machine', 'Meta Description', 'Meta Keyword', 1, 0),
(4, 1, 'Revo DAD Double Stitch Bag Closer Machine', '248128255_Revo-DAD-Bag-Close-Machine.jpg', '<p align=\"justify\">With our rich industrial experience, we hold expertise in offering Revo DAD Double Stitch Bag Closer Machine. Additionally, we offer these products at affordable rates.</p>\r\n<h5 class=\"mb-10\">Features</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">High in demand</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Easy to use</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Low maintenance</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Easy to install</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Excellent finish</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Long service life</span></li>\r\n</ul>', '<p align=\"justify\">DAD shares all the following features and benefits of DA bag closing machines and more.\r\n<br>\r\nEnhanced feed mechanism Wide presser foot and feed dog with a bigger throat lead to a positive feed for smoother, even and better looking plain and folded top double chain-stitch closures.\r\n<br>\r\nParallel chain stitch Secures the bag with a parallel chain stitch closure.\r\n<br>\r\nTrouble-free continuous operation Closes bags at ease on the bagging line or in the field.\r\n<br>\r\nSturdy construction Enables it to handle heaviest of workload in an industrial or agricultural environment.\r\n<br>\r\nSuperior powerful lubricator Lubrication system consists of an oil pump and a reservoir. Oil lines from the pump direct the lubricant to the main moving parts.\r\n<br>\r\nQuiet operation High-grade, wear-resistant nylon cam ensures minimum noise level in comparison to loud noise experienced in machines with steel cams during operation.\r\n<br>\r\nSealed Motor Ideal as it provides the motor with a total dust-proof enclosure.\r\n<br>\r\nAutomatic thread cutter Protected cutting blades sever the thread after the bag is closed.\r\n<br>\r\nSuitable for outdoor use Bag-closing machines also available with a 12V DC motor for operating on standard motor vehicle battery.\r\n<br>\r\nPresser foot lifter and thread cone cover Standard in all bag-closing models.\r\n<br>\r\nOptional accessories Conveyor stands, shoulder belts, spring balancers with hangers are available at extra cost.\r\n\r\n</p>\r\n\r\n<h5 class=\"mb-10\">Specifications</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>SEWING SPEED</b> Efficient production Maximum sewing speed 1600-1800 stitches per minute</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>DIMENSIONS</b> 12in. H x 12in. W x 13in. D (30 cm x 30 cm x 33 cm)</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>STITCH LENGTH</b> 3.5 stitches/inch (25.4mm) Fixed</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>MAXIMUM MATERIAL THICKNESS </b>10mm</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>CUTTER TYPE</b> Mechanical</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>THREAD</b> 8oz. Cotton or Synthetic thread cones.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>SPACE BETWEEN PARALLEL CHAIN STITCHES</b> 8mm</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>POWER REQUIREMENTS</b> 220V</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>WEIGHT</b> 6.25 kg.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>TYPE OF STITCH</b> Double thread/chain stitch</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>CLOSING-SPEED</b> 5 - 8 sec/bag, 39 fpm at 3.5 stitches/inch (25.4mm)</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>TYPES OF BAGS</b> All kinds of multi-wall paper, kraft-paper, burlap, cotton, PP/PE, Hessian, woven polyester, jute bags etc</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">new</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">new</span></li>\r\n</ul>', 0, 'Meta Title', 'Meta Description', 'Meta Keyword', 1, 0),
(5, 1, 'Revo DA Bag Closer Machine', '199300130_Revo-DA-Bag-Closer-Machine.jpg', '<p align=\"justify\">\r\n<b>Model Name/Number</b>: Portable Bag Closer Machine, DA\r\n<br>\r\n<b>Brand</b>: Revo\r\n<br>\r\nReckoned as one of the noticeable business names, we are readily involved in the arena of presenting to our patrons an inclusive compilation of Revo DA Bag Closer Machine. Product Details: Longer service life Superior finish Strong construction Corrosion resistance Easy to maintain Ruggedness Following features and benefits allow RevoÂ® bag closing machines to handle the toughest bag closing jobs with reliable performance: Trouble-free continuous operation :Closes bags at ease on the bagging line or in the field. Quiet operation :High-grade, wear-resistant nylon cam ensures minimum noise level in comparison to loud noise experienced in machines with steel cams during operation. Safety handle :Strong plastic handle for insulation. Non-corrosive finish :Essential as it helps resist corrosion in damp and humid conditions. \r\n</p>', '<p align=\"justify\">Superior powerful lubricator : Lubrication system consists of an oil pump and a reservoir. Oil lines from the pump direct the lubricant to the main moving parts. Sealed Motor : Ideal as it provides the motor with a total dust-proof enclosure. Automatic thread cutter :Protected cutting blades sever the thread after the bag is closed. Timing Belt :15mm toothed belt helps the machine operate without much effort under tense workload. Adaptable :Stationary or suspended use can be attained from this machine without loss of useful portable features. Presser foot lifter and thread cone cover : Standard in all bag closing models. Optional accessories : Conveyor stands, shoulder belts, spring balancers with hangers are available at extra cost.</p>\r\n<h5 class=\"mb-10\">Specifications</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>SEWING SPEED</b> Efficient production Maximum sewing speed 1600-1800 stitches per minute</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>DIMENSIONS</b> : 12in. H x 12in. W x 13in. D (30 cm x 30 cm x 33 cm)</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>STITCH LENGTH</b> : 3.5 stitches/inch (25.4mm) Fixed</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>MAXIMUM MATERIAL THICKNESS</b> : 10mm</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>CUTTER TYPE</b> : Mechanical</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>THREAD</b> : 8oz. Cotton or Synthetic thread cones.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>NEEDLE SIZE</b> : DB X 1 200/25 Groz-Beckert</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>POWER REQUIREMENTS</b> : 220V WEIGHT : 6 kg.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>TYPE OF STITCH</b> : Single thread/chain stitch</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>CLOSING-SPEED</b> : 5 - 8 sec/bag, 39 fpm at 3.5 stitches/inch (25.4mm)</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>TYPES OF BAGS</b> : All kinds of multi-wall paper, kraft-paper, burlap, cotton, PP/PE, Hessian, woven polyester, jute bags etc</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>LUBRICANT</b> : For extended lubrication and wear, use SAE 30 Oil</span></li>\r\n\r\n</ul>', 0, 'Meta Title', 'Meta Description', 'Meta Keyword', 1, 0),
(6, 2, 'Garlon Bag Stitching Thread', '450439453_Garlon-Color-Sewing-Thread.jpg', '<p align=\"justify\">With the backing of skillful team of personnel, we are able to offer our customers a comprehensive consignment of Garlon Color Thread. </p>\r\n\r\n<h5 class=\"mb-10\">Product Details</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">High breaking strength</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Uniform twist level</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Resistant to chemicals</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Knotless package</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Better seam strength of bags</span></li>\r\n</ul>', '<h5 class=\"mb-10\">Features</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Better seam strength of bags</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Continuous package resulting in low downtime & minimum wastage</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Guaranteed length</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> High breaking strength</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Resistant to chemicals</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Knotless package</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Unique anti slough off Y Cone pack</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Compatible with all kinds of portable sewing machines</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Available in different colors</span></li>\r\n</ul>\r\n\r\n<table id=\"customers\">\r\n	<tbody>\r\n	<tr>\r\n		<th colspan=\"3\">Specifications</th>\r\n	</tr>\r\n    <tr>\r\n        <td><b>Variant</b></td>\r\n        <td><b>Package</b></td>\r\n    </tr>\r\n    <tr>\r\n        <td>NW 1</td>\r\n        <td>1000 m</td>\r\n    </tr>\r\n    <tr>\r\n        <td>NW 2</td>\r\n        <td>1000 m</td>\r\n    </tr>\r\n    <tr>\r\n        <td>NW 2 Imp</td>\r\n        <td>2000 m</td>\r\n    </tr>\r\n    <tr>\r\n        <td>GW 3</td>\r\n        <td>2000 m</td>\r\n    </tr>\r\n    <tr>\r\n        <td>600/1x2 Jumbo</td>\r\n        <td>1 kg</td>\r\n    </tr>\r\n    <tr>\r\n        <td>840/ 1x2 Jumbo</td>\r\n        <td>1 kg</td>\r\n    </tr>\r\n</tbody>\r\n</table>', 0, 'Garlon Color Sewing Thread', 'Meta Description', 'Meta Keyword', 1, 0),
(7, 2, 'Jumbo PP Color Thread', '968912760_Jumbo-PP-Color-Thread.jpg', '<p align=\"justify\"> By understanding the altering demands and desires of our respected patrons, we are enthusiastically instrumental in offering a distinctive compilation of Jumbo PP Color Thread.</p>\r\n\r\n<h5 class=\"mb-10\">Product Details</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Easy to operate</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Hard wearing fabrication</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Durable construct</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Light weight design</span></li>\r\n</ul>', '<p align=\"justify\">â€˜Garlonâ€™ is unique product from the house of Garware who are the manufacture of largest selling brand â€˜Garlonâ€™ In India. The name Garware it self stands assurance for quality & quantity. Being a quality product its give â€˜True Valueâ€™ for your precious money. Which reduce your operating cost which ultimately saves your time & money. The quantity assurance gives the customer full utilization of their money, due to that customer is protected byAny hidden cost. â€˜Garlonâ€™ is available in number of variety for different uses & different purposes just for example colour thread for identification of batch no, or product grade or security purpose etc... GW series for Fine powder product which reduce wastage from needle hole etcâ€¦ so we can say that â€˜Garlonâ€™ is truly Q & Q Product. Above all for you, the technical & marketing team of Garware is always ready to give you technical & product Support by way of free service camps & frequently customer visit on regular intervals.</p>\r\n\r\n<h5 class=\"mb-10\">Features / Benefits</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Better seam strength of bags</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Continuous package resulting in low downtime & minimum wastage</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Guaranteed length</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> High breaking strength</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Resistant to chemicals</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Knotless package</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Unique anti slough off Y Cone pack</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Compatible with all kinds of portable sewing machines</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Available in different colors</span></li>\r\n</ul>\r\n\r\n<h5 class=\"mb-10\">Product Specifications</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Variant: Package</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">NW 1: 1000 m</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">NW 2: 1000 m</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">NW 2 Imp: 2000 m</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">GW 3: 2000 m</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">600/1x2 Jumbo: 1 kg</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">840/ 1x2 Jumbo: 1 kg</span></li>\r\n</ul>', 0, 'Meta Title', 'Meta Description', 'Meta Keyword', 1, 0),
(8, 2, 'Multifilament Color Thread', '307481553_Multifilament-Color-Thread.jpg', '<p align=\"justify\">As a reckoned business entity, we are willingly immersed in providing to our clients an exceptional gamut of Multifilament Color Thread.</p>\r\n<h5 class=\"mb-10\">Product Details:</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Resistant to chemicals</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">High breaking strength.</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Adequately UV stabilized</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Knotless packages</span></li>\r\n</ul>', '_', 0, 'Meta Title', 'Meta Description', 'Meta Keyword', 1, 0),
(9, 4, 'Bag Machine Close Hook', '350260416_Bag-Machine-Close-Hook.jpg', '<p align=\"justify\">Comprehending the varied desires of our clients, we are instrumental in presenting a comprehensive range of Bag Machine Close Hook. </p>\r\n\r\n<h5 class=\"mb-10\">Features</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Preciseness</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Fine finish</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Durable nature</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Quality tested</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Reliability</span></li>\r\n\r\n</ul>', '_', 0, 'Bag Machine Close Hook', 'Meta Description', 'Meta Keyword', 1, 0),
(10, 4, 'Bag Closer Machine Looper', '696668836_Bag-Closer-Machine-Looper.jpg', '<p align=\"justify\">We are one of the trustworthy organizations, involved in offering a wide gamut of Bag Closer Machine Looper to our clients.  </p>\r\n\r\n<h5 class=\"mb-10\">Features</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Easy installation</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Dimensional accuracy</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Fine finish</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Smooth operation</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Sturdy design</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">User friendly</span></li>\r\n</ul>', '_', 0, 'Meta Title', 'Meta Description', 'Meta Keyword', 1, 0),
(11, 4, 'Spring Balancer', '228081597_Spring-Balancer.jpg', '<p align=\"justify\">\r\nRevoÂ® Portable Bag Closing Machines (Models DA, DAD, DA2T) can be easily and economically used with the Revo Suspension Unit without loss of portable features. \r\n<br>\r\nIt is the best solution for minimizing operator fatigue as it keeps the machine safely suspended above the working area.\r\n<br>\r\n Ideal for occasional bagging, the suspension unit holds the machine up until required for use by the operator. The machine is then pulled down to the bag top level for use. \r\n<br><br>\r\nWhen released, the durable spring-loaded suspension unit retracts the machine back to its home position. \r\n<br>\r\nThe Suspension Unit also prevents accidental damage of the machine and can be removed with ease for use elsewhere.\r\n</p>', '_', 0, 'Meta Title', 'Meta Description', 'Meta Keyword', 1, 0),
(12, 4, 'Bag Closer Machine Needle Plate', '417995876_Bag-Closer-Machine-Needle-Plate.jpg', '<p align=\"justify\">\r\nOur organization is well known in the industry, engaged in offering a broad range of BBag Closer Machine Needle Plate to our prestigious clients at reasonable prices. \r\n</p>\r\n<h5 class=\"mb-10\">Features</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Precisely engineered</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Easy installation</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Durable nature</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Excellent performance</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Light weight</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">High strength</span></li>\r\n</ul>', '_', 0, 'Meta Title', 'Meta Description', 'Meta Keyword', 1, 0),
(13, 4, 'Bag Closer Machine Knives', '438856336_Bag-Closer-Machine-Knives.jpg', '<p align=\"justify\">\r\nOur clients can avail from us a wide collection of best quality Bag Closer Machine Knives. These products are made from high quality materials.\r\n</p>\r\n<h5 class=\"mb-10\">Features</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Easy to operate</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Compact design</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Longer service life</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">High work capacity</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Power efficiency</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Light weight</span></li>\r\n</ul>', '_', 0, 'Meta Title', 'Meta Description', 'Meta Keyword', 1, 0),
(14, 4, 'Needles For Bag Closer Machine', '957709418_Needles-For-Bag-Closer-Machine.jpg', '_', '_', 0, 'Meta Title', 'Meta Description', 'Meta Keyword', 1, 0),
(15, 1, 'Revo Heavy Duty Bag Closer Machine', '244004991_Revo-Heavy-Duty-Bag-Closer-Machine.jpg', '<p align=\"justify\">\r\nBacked by a team of our experienced professionals, we are engaged in offering a wide array of Revo Heavy Duty Bag Closer Machine to our respected customers. \r\n</p>\r\n\r\n<h5 class=\"mb-10\">Features</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Less maintenance</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Light-weight</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Simple design</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">High performance</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Easy to use</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Easily operate</span></li>\r\n</ul>', '<h5 class=\"mb-10\">Description</h5>\r\n<p align=\"justify\">\r\nThe RC-8 sewing head is a rugged, simple to operate and efficient bag closing machine for conveyor systems. Simple mechanism for adjusting the stitch length from 5 mm to 9 mm makes the RC-8 ideal for stitching filled bags of all kinds of HDPE, PP, Jute, Hessian and various types of kraft-wall paper bags with synthetics or cotton thread. The moving parts inside the machine are sealed against dirt and dust particles to ensure less maintenance is required than conventional conveyor bag closing sewing heads. It is used for closing mouths of bags filled with fertilizers, sugar, rice, flour, cattle feed etc. The mechanical cutter is available as standard in both the RC-8 models which helps severs the thread chain with ease after the bag has been securely stitched. The RC-8 sewing head is available with a wide choice of slat or belt conveyor systems in various lengths.\r\n</p>\r\n\r\n<h5 class=\"mb-10\">Specification</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>NUMBER OF NEEDLES</b> : Single needle</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>SEAM</b> : Two thread, single chain-stitch seam</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>BAG STITCHING SPEED</b> : 500 - 600 Bags per hour</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>LUBRICATION</b> : Manual oil feed for internal oiling lines system</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>NEEDLE SIZE</b> : DRX2 - 26 (Organ)</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>THREAD</b> : Cotton or Synthetics</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>POWER REQUIRED</b> : 500W, 3 Phase electric motor</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>MACHINE WEIGHT</b> : 40 kgs</span></li>\r\n</ul>', 0, 'Revo Heavy Duty', 'Meta Description', 'Meta Keyword', 1, 0),
(16, 1, 'Revo NP 32 Heavy Duty Bag Closer Machine', '266872829_Revo-NP-32-Heavy-Duty-Bag-Closer-Machine.jpg', '<p align=\"justify\">\r\nNP-32 - SINGLE-NEEDLE, TWO-THREAD BAG CLOSERRevoÂ® Bag Closer Sewing Machine - Single Needle, Two Thread NP-32<br>\r\n1. Perfect for bag closing applications demanding high-strength, tight closures - fast<br>\r\n2. Double thread chain-stitch offers superior seam strength and does not unravel if the seam is cut <br>\r\n3. It is simple to operate, even for inexperienced users as all operations are done with light touch of the switch in the handle <br>\r\n4. Rugged construction offers trouble-free performance even in most adverse conditions in an agricultural or industrial bag closing environment <br>\r\n5. Scissor-type cutter severs thread, bag after bag with minimum effort for maximum productivity.<br>\r\n\r\n</p>', '<p align=\"justify\">\r\n6. Reinforced feed mechanism: Wide presser foot, feed dog and throat plate ensures smooth, even looking plain and folded top bag closures<br>\r\n7. Pressure pump system provides oil through internal oil lines to moving parts and helps prolong life of the machine<br>\r\nThe machine can be operated completely portable or suspended using the RevoÂ® custom-designed safety spring balancer unit and hanging hook supplied with the machine. To learn more about our products, genuine spare parts, thread and other accessories, please contact us.\r\n</p>\r\n<h5 class=\"mb-10\">Specification</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>SEWING SPEED</b> : 1600 stitches per minute (5 to 8 bags per minute)</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>TYPE OF STITCH</b>  : Double thread chain-stitch</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>MATERIAL THICKNESS</b> : up to 10mm</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>THREAD</b>  : Use RevoÂ® premium & polyester bag-closing thread cones for maximum sewing performance</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>LUBRICANT</b>  : 2T Oil or SAE 10</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>DRIVE MOTOR</b>  : 75W, 50/60Hz, Single Phase, 220-240V Also available with 110V power rating (kindly specify when ordering)</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>STITCH LENGTH</b>  : 3 per inch (8.5mm) Fixed</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>TYPES OF BAGS</n>  : All kinds of woven PP/HDPE, Burlap, Jute, Cotton, Hessian and Multi-wall paper bags</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>NEEDLE</b>  : DN x1 - #25 - Organ</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>WEIGHT</b>  : 6.4 kg. (14 lbs)</span></li>\r\n\r\n</ul>', 0, 'Meta Title', 'Meta Description', 'Meta Keyword', 1, 0),
(17, 5, 'Revo Overlock Piece Joining Machine', '111979166_Revo-Overlock-Piece-Joining-Machine.jpg', '<p align=\"justify\">Model Name/Number: <b>Revo Overlock 8124</b>\r\n<br>\r\nAutomation Grade: <b>Manual</b>\r\n</p>\r\n<p align=\"justify\">Owing to the vast industry experience and in-depth knowledge of this domain, we are offering a huge collection of high-quality Revo Overlock Piece Joining Machine to our valued clients. Features: High efficiency Compact design User friendly Low maintenance Long working life Excellent finish\r\n</p>', '_', 0, 'Revo Overlock Piece Joining Machine', 'Meta Description', 'Meta Keyword', 1, 0),
(18, 3, '502 HD/JHD Armstitch Sewing Machine', '882541232_502-HD-Armstrong-Sewing-Machine.jpg', '<p align=\"justify\">Since we have developed our base in this highly competitive market-place, we are readily involved in offering 502 HD Armstitch Machine.</p>\r\n\r\n<h5 class=\"mb-10\">Product Details:</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Operational fluency</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Anti-corrosive</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Excellent finish</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Rugged construction</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Low maintenance</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Easy to operate</span></li>\r\n</ul>', '<p align=\"justify\"><b>Description</b>\r\n<br>Double Needle, Four Thread Chain stitch Sewing Machine. (2800 RPM)\r\n</p>\r\n<p align=\"justify\"><b>Application</b>\r\n<br>For Seaming & Hemming of light to heavy weight fabric such as PP/HPDE Woven cloth. Most suitable for making builder Bags.\r\n</p>\r\n\r\n<h5 class=\"mb-10\">Technical Parameters</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>Model</b>: AS-502 HD</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b> MAX SPEED</b> (R.P.M.) APPROX: 3000</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b> WORKING SPEED (R.P.M.) APPROX</b>: 2800 depends on Sewing Materials</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b> STITCH RANGE (100 MM)</b>: 11 TO 18</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b> DISTANCE BETWEEN TWO NEEDLES</b>: 10 mm</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b> SEWING CAPACITY (MM)</b>: Up to 8 mm</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b> NEEDLE SIZE</b>: UY9848GS 300/29 (Groz-Beckert)</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b> NO. OF NEEDLE</b>: Two</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b> NO. OF THREAD</b>: Four</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b> STITCHING THREAD TYPE</b>: PP/PE Multiple Filament, Fabricated Yarns</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b> LUBRICATION</b>: Fully Automatic</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b> MOTOR</b>: Y2/ 1 H.P. 1 or 3 Phase 1425-2850 RPM</span></li>\r\n</ul>\r\n\r\n<a target=\"_blank\" href=\"images/a-img/armstitch1.jpg\"><img  class=\"col-lg-4 \"src=\"images/a-img/armstitch1.jpg\" /></a>\r\n<a target=\"_blank\" href=\"images/a-img/armstitch2.jpg\"><img  class=\"col-lg-4 \"src=\"images/a-img/armstitch2.jpg\" /></a>', 0, '502 HD/JHD Armstitch Sewing Machine', 'Meta Description', 'Meta Keyword', 1, 0),
(19, 2, 'Balaji Sewing Threads – Premium & Polyester', '986479640_2.jpg', '<p>Balaji Sewing Threads are perfect for use with all Industrial Packaging Sewing Machines. Premium Synthetic Thread and 100% Polyester Thread cones are knot-less and precision wound to guarantee high quality and strength to ensure stitch perfection with uninterrupted sewing output. Both threads are available in 200/300 gms and Jumbo thread cones.</p>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"><b>Thread Cone</b> : 1000 metre</span></li>\r\n</ul>\r\n<p>We also create sewing threads which are made with cotton thread and fabric thread comes up with Premium & Polyester.</p>', '-', 0, '-', '-', '-', 1, 0),
(20, 4, 'Integral clutch motor', '971035037_1.jpg', '<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Note : When ordering, please specify Model Number in comments section below.</span></li>\r\n</ul>\r\n<a  target=\"_blank\" href=\"images/a-img/icm.jpg\"><img class=\"col-lg-12\" src=\"images/a-img/icm.jpg\" /></a>', '<p>We offer a extensive range of Integral clutch motor which is mainly used in sewing machines and motor parts make with superior quality raw materials.</p>', 0, '-', '-', '-', 1, 0),
(22, 1, 'Piece End Joining Sewing Machine DA-TEX', '558168779_3.jpg', '<p>Single Needle, Single Thread, Chain Stitch Piece end joining sewing machine. Also available in twin needle, two thread configuration model DAD-TEX joining sewing machine for use with table stand.</p>\r\n<p>This machine can stitch chain piece with single needle & single thread. its have also two thread model configuration.</p>\r\n<h5 class=\"mb-10\">Additional information</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Stitch Speed : 1600 stitches per mintue (5 to 8 bags per mintue)</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Stitch Type : Federal Stitch Type 101 Single Thread Chain-stitch</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Stitch Length : 3.5 Stitches/inch (25.4mm) Fixed</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Material Thickness : up to 10 mm</span></li>\r\n	\r\n</ul>', '<ul class=\"cmt-list cmt-list-style-icon\">\r\n<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Needle : DR x 2 200/25 (Gzroz Beckert)</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Lubricant : 2T Oil or SAE 10</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Thread : To obtain maximum sewing performance use Revo® bag closing thread cones</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Weight : 5 Kg. (11 Pounds)</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Power : 220-250V, 1.3 Amps, 8000 RPM AC Motor</span></li>\r\n</ul>', 0, 'Piece End Joining Sewing Machine DA-TEX', 'Piece End Joining Sewing Machine DA-TEX', 'Piece End Joining Sewing Machine DA-TEX', 1, 0),
(23, 9, 'Heavy Duty Bag Closing Machine Series', '201741110_5.jpg', '<p>For Closing filled bags made from Plastic, Jute, Paper & Hessian.\r\nFor Closing filled bags with Rice, Sugar, Flour, Grains, Fertilizers, Pet Food, Chemicals, Seed, Coffee, Salt, Minerals & Hundreds of other products.</p>\r\n\r\n<h5 class=\"mb-10\">1. BC-8000 VM</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Single Thread Chain Stitch & BC-8002 VM – Double Thread Chain Stitch</span></li>\r\n</ul>\r\n\r\n<h5 class=\"mb-10\">2. BC-8002 VM </h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\">Double Needle Four Thread Chain Stitch</span></li>\r\n</ul>', '-', 0, 'Heavy Duty Bag Closing Machine Series', 'Heavy Duty Bag Closing Machine Series', 'Heavy Duty Bag Closing Machine Series', 1, 0),
(24, 9, 'SLAT Conveyor for Sewing Machine Model no. Revo-03', '631627890_4.jpg', '<p>This Slat Conveyor Sewing Machine has four-thread system which is compatible with any model of Revo®.</p>', '-', 0, '-', '-', '-', 1, 0),
(25, 2, 'Threadlon Bag Closer Threads', '222192838_THREADLON.jpg', '<p>The POLYPROPYLENE MULTIFILAMENT  YARN marketed under the brand name \'Threadlon\' are further processed to form high strength Industrial Bag Closing thread. These industrial polypropylene threads are at par with the international standards and are manufactured under quality controlled environments with highly developed machinery. </p>\r\n\r\n<h5 class=\"mb-10\">Salient Features</h5>\r\n<ul class=\"cmt-list cmt-list-style-icon\">\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> High breaking load (KGF)</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Customized as per customer requirement</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Color Fastness</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Safe to use</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> UV protected</span></li>\r\n	\r\n</ul>', '<ul class=\"cmt-list cmt-list-style-icon\">\r\n<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Chemical, Rot and mildew Resistance</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Cost effective stitching</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Smooth running on manual and automatic machines</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Increase in packing efficiency</span></li>\r\n	<li><i class=\"icon-ok-5 cmt-textcolor-skincolor\"></i><span class=\"cmt-list-li-content\"> Can replace Nylon or Polyester</span></li>\r\n</ul>', 0, '-', '-', '-', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `sub_category_name` text NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(55) NOT NULL,
  `password` varchar(55) NOT NULL,
  `email` varchar(55) NOT NULL,
  `mobile` varchar(55) NOT NULL,
  `added_on` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `added_on` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `custom_order`
--
ALTER TABLE `custom_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_status`
--
ALTER TABLE `order_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `custom_order`
--
ALTER TABLE `custom_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_detail`
--
ALTER TABLE `order_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_status`
--
ALTER TABLE `order_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
