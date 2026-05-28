-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2024 at 01:26 AM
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
-- Database: `chesolshope`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `address_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `region` varchar(255) NOT NULL,
  `province` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `barangay` varchar(255) NOT NULL,
  `street_name` varchar(255) NOT NULL,
  `building` varchar(255) DEFAULT NULL,
  `house_no` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`address_id`, `user_id`, `region`, `province`, `city`, `barangay`, `street_name`, `building`, `house_no`) VALUES
(38, 13, 'North luzon', 'bulacan', 'marilao', 'lambakin', 'Northville 4A', 'northville', 'Blk 61 lot 11');

-- --------------------------------------------------------

--
-- Stand-in structure for view `addresses_view`
-- (See below for the actual view)
--
CREATE TABLE `addresses_view` (
`address_id` int(11)
,`user_id` int(11)
,`region` varchar(255)
,`province` varchar(255)
,`city` varchar(255)
,`barangay` varchar(255)
,`street_name` varchar(255)
,`building` varchar(255)
,`house_no` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `admin_register`
--

CREATE TABLE `admin_register` (
  `id` int(11) NOT NULL,
  `lastname` varchar(200) DEFAULT NULL,
  `firstname` varchar(200) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `telephone` varchar(15) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `reset_token_hash` varchar(64) DEFAULT NULL,
  `reset_token_expires_at` datetime DEFAULT NULL,
  `profile_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_register`
--

INSERT INTO `admin_register` (`id`, `lastname`, `firstname`, `email`, `telephone`, `password`, `reset_token_hash`, `reset_token_expires_at`, `profile_image`) VALUES
(1, 'Jesus ', 'Versula', 'versulajesus@gmail.com', '09759023121', '$2y$10$lC19gnT8EZm/Kj0ZCO/2t.pP7hUdEliLABd8/mUsLMlf0DvWiaMu.', NULL, NULL, '../admin/Profile/a1186d2927de066c9e6116289fa00adf.jpg');

-- --------------------------------------------------------

--
-- Stand-in structure for view `admin_register_view`
-- (See below for the actual view)
--
CREATE TABLE `admin_register_view` (
`id` int(11)
,`lastname` varchar(200)
,`firstname` varchar(200)
,`email` varchar(200)
,`telephone` varchar(15)
,`password` varchar(255)
,`reset_token_hash` varchar(64)
,`reset_token_expires_at` datetime
,`profile_image` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `productid` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `cart_view`
-- (See below for the actual view)
--
CREATE TABLE `cart_view` (
`cart_id` int(11)
,`user_id` int(11)
,`productid` int(11)
,`product_name` varchar(255)
,`quantity` int(11)
,`price` decimal(10,2)
,`product_image` varchar(255)
,`created_at` timestamp
);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `address_id` int(11) NOT NULL,
  `payment_option` enum('COD','GCash') NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('Pending','Completed','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `address_id`, `payment_option`, `total_amount`, `status`, `created_at`) VALUES
(12, 13, 38, 'COD', 300.00, 'Completed', '2024-12-02 21:29:49'),
(13, 13, 38, 'GCash', 140.00, 'Completed', '2024-12-02 21:30:47'),
(14, 13, 38, 'GCash', 150.00, 'Completed', '2024-12-02 21:39:50'),
(15, 13, 38, 'GCash', 100.00, 'Completed', '2024-12-02 21:43:34'),
(17, 13, 38, 'COD', 75.00, '', '2024-12-02 22:46:29'),
(18, 13, 38, 'COD', 75.00, '', '2024-12-02 22:47:10'),
(19, 13, 38, 'COD', 75.00, '', '2024-12-02 22:47:32'),
(20, 13, 38, 'COD', 75.00, '', '2024-12-02 23:07:03'),
(21, 13, 38, 'COD', 75.00, '', '2024-12-02 23:08:55');

-- --------------------------------------------------------

--
-- Stand-in structure for view `orders_view`
-- (See below for the actual view)
--
CREATE TABLE `orders_view` (
`order_id` int(11)
,`user_id` int(11)
,`address_id` int(11)
,`payment_option` enum('COD','GCash')
,`total_amount` decimal(10,2)
,`status` enum('Pending','Completed','Cancelled')
,`created_at` timestamp
);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) GENERATED ALWAYS AS (`quantity` * `price`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(22, 12, 3, 1, 50.00),
(23, 12, 4, 2, 50.00),
(24, 12, 5, 2, 50.00),
(25, 13, 4, 1, 50.00),
(26, 13, 8, 1, 40.00),
(27, 14, 1, 1, 50.00),
(28, 14, 4, 1, 50.00),
(29, 15, 2, 1, 50.00);

-- --------------------------------------------------------

--
-- Stand-in structure for view `order_items_view`
-- (See below for the actual view)
--
CREATE TABLE `order_items_view` (
`order_item_id` int(11)
,`order_id` int(11)
,`product_id` int(11)
,`quantity` int(11)
,`price` decimal(10,2)
,`total_price` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `ProductID` int(255) NOT NULL,
  `ProductImage` varchar(255) NOT NULL,
  `ProductName` varchar(255) NOT NULL,
  `ProductDescription` varchar(255) NOT NULL,
  `ProductCategory` varchar(255) NOT NULL,
  `Quantity` int(255) NOT NULL,
  `Size` varchar(255) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`ProductID`, `ProductImage`, `ProductName`, `ProductDescription`, `ProductCategory`, `Quantity`, `Size`, `Price`) VALUES
(1, 'product_674278ce78a524.43425414.jpg', 'Turtle Neck Top', 'This tops used in once only and you see that it is still brand new.', 'Outerwear', 1, '3XS', 50.00),
(2, 'product_67427b7e32df80.58748922.jpg', 'Knitted Blouses', 'This Product never been used it is brand new.', 'Dresses', 1, '3XS', 50.00),
(3, 'product_67427cec52b783.44476360.jpg', 'Cardigan', 'This dress used once or twice but it is new brand new', 'Tops', 1, 'L', 50.00),
(4, 'product_67427dab9fb5f2.24363603.jpg', 'Knitted Tops', 'This tops is brand new and never been used.', 'Tops', 1, 'XS', 50.00),
(5, 'product_67427e8eeee355.22060136.jpg', 'High Waisted Denim Shorts', 'This denim shorts is brand new.', 'Bottoms', 1, 'M', 50.00),
(6, 'product_6742800d485f07.41177432.jpg', 'Kids Pants', 'This kid pants has been used there have a sign of usage.', 'Bottoms', 1, 'M', 30.00),
(7, 'product_674280e97f4757.31127238.jpg', 'Blouse', 'This blouse there have some certain parts you need to stich and wash.', 'Dresses', 1, 'M', 40.00),
(8, 'product_6742818fd21cc0.62517823.jpg', 'Cotton Shorts', 'This shorts have discoloration and need to wash but the shorts still brand new.', 'Bottoms', 1, 'M', 40.00),
(9, 'product_67428226b84340.29015982.jpg', 'Cotton Short', 'This shorts need to wash only.', 'Bottoms', 1, 'M', 30.00),
(10, 'product_6742833d0aac97.58030674.jpg', 'Long Tshirt', 'This T-shirt is you can used it in casual clothes or even outdoor you need to wash this.', 'Tops', 1, 'L', 20.00);

-- --------------------------------------------------------

--
-- Stand-in structure for view `product_view`
-- (See below for the actual view)
--
CREATE TABLE `product_view` (
`ProductID` int(255)
,`ProductImage` varchar(255)
,`ProductName` varchar(255)
,`ProductDescription` varchar(255)
,`ProductCategory` varchar(255)
,`Quantity` int(255)
,`Size` varchar(255)
,`Price` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` int(11) NOT NULL,
  `lastname` varchar(200) DEFAULT NULL,
  `firstname` varchar(200) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `telephone` varchar(15) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `reset_token_hash` varchar(64) DEFAULT NULL,
  `reset_token_expires_at` datetime DEFAULT NULL,
  `profile_image` varchar(255) NOT NULL,
  `region` varchar(255) NOT NULL,
  `province` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `baranggay` varchar(255) NOT NULL,
  `street_name` varchar(255) NOT NULL,
  `building` varchar(255) NOT NULL,
  `House_no` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `lastname`, `firstname`, `email`, `telephone`, `password`, `reset_token_hash`, `reset_token_expires_at`, `profile_image`, `region`, `province`, `city`, `baranggay`, `street_name`, `building`, `House_no`) VALUES
(13, 'versula', 'jesus', 'versulajesus@gmail.com', '09759023121', '$2y$10$ooViguOcvpEaxZxRA8bGJuMtj3wgO2FawOXzeNObKkoOE/sUbPO9O', NULL, NULL, '../admin/Profile/4d9ee7337d8cac03975a6b9e6575c479.jpg', '', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Stand-in structure for view `register_view`
-- (See below for the actual view)
--
CREATE TABLE `register_view` (
`id` int(11)
,`lastname` varchar(200)
,`firstname` varchar(200)
,`email` varchar(200)
,`telephone` varchar(15)
,`password` varchar(255)
,`reset_token_hash` varchar(64)
,`reset_token_expires_at` datetime
,`profile_image` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `reservation`
--

CREATE TABLE `reservation` (
  `reservation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reservation_image` varchar(255) NOT NULL,
  `reservation_date` datetime DEFAULT current_timestamp(),
  `subtotal` decimal(10,2) DEFAULT NULL,
  `downpayment` decimal(10,2) DEFAULT NULL,
  `shipping_fee` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reservation_items`
--

CREATE TABLE `reservation_items` (
  `reservation_item_id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','Completed','Cancelled') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure for view `addresses_view`
--
DROP TABLE IF EXISTS `addresses_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `addresses_view`  AS SELECT `addresses`.`address_id` AS `address_id`, `addresses`.`user_id` AS `user_id`, `addresses`.`region` AS `region`, `addresses`.`province` AS `province`, `addresses`.`city` AS `city`, `addresses`.`barangay` AS `barangay`, `addresses`.`street_name` AS `street_name`, `addresses`.`building` AS `building`, `addresses`.`house_no` AS `house_no` FROM `addresses` ;

-- --------------------------------------------------------

--
-- Structure for view `admin_register_view`
--
DROP TABLE IF EXISTS `admin_register_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `admin_register_view`  AS SELECT `admin_register`.`id` AS `id`, `admin_register`.`lastname` AS `lastname`, `admin_register`.`firstname` AS `firstname`, `admin_register`.`email` AS `email`, `admin_register`.`telephone` AS `telephone`, `admin_register`.`password` AS `password`, `admin_register`.`reset_token_hash` AS `reset_token_hash`, `admin_register`.`reset_token_expires_at` AS `reset_token_expires_at`, `admin_register`.`profile_image` AS `profile_image` FROM `admin_register` ;

-- --------------------------------------------------------

--
-- Structure for view `cart_view`
--
DROP TABLE IF EXISTS `cart_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `cart_view`  AS SELECT `cart`.`cart_id` AS `cart_id`, `cart`.`user_id` AS `user_id`, `cart`.`productid` AS `productid`, `cart`.`product_name` AS `product_name`, `cart`.`quantity` AS `quantity`, `cart`.`price` AS `price`, `cart`.`product_image` AS `product_image`, `cart`.`created_at` AS `created_at` FROM `cart` ;

-- --------------------------------------------------------

--
-- Structure for view `orders_view`
--
DROP TABLE IF EXISTS `orders_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `orders_view`  AS SELECT `orders`.`order_id` AS `order_id`, `orders`.`user_id` AS `user_id`, `orders`.`address_id` AS `address_id`, `orders`.`payment_option` AS `payment_option`, `orders`.`total_amount` AS `total_amount`, `orders`.`status` AS `status`, `orders`.`created_at` AS `created_at` FROM `orders` ;

-- --------------------------------------------------------

--
-- Structure for view `order_items_view`
--
DROP TABLE IF EXISTS `order_items_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `order_items_view`  AS SELECT `order_items`.`order_item_id` AS `order_item_id`, `order_items`.`order_id` AS `order_id`, `order_items`.`product_id` AS `product_id`, `order_items`.`quantity` AS `quantity`, `order_items`.`price` AS `price`, `order_items`.`total_price` AS `total_price` FROM `order_items` ;

-- --------------------------------------------------------

--
-- Structure for view `product_view`
--
DROP TABLE IF EXISTS `product_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `product_view`  AS SELECT `product`.`ProductID` AS `ProductID`, `product`.`ProductImage` AS `ProductImage`, `product`.`ProductName` AS `ProductName`, `product`.`ProductDescription` AS `ProductDescription`, `product`.`ProductCategory` AS `ProductCategory`, `product`.`Quantity` AS `Quantity`, `product`.`Size` AS `Size`, `product`.`Price` AS `Price` FROM `product` ;

-- --------------------------------------------------------

--
-- Structure for view `register_view`
--
DROP TABLE IF EXISTS `register_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `register_view`  AS SELECT `register`.`id` AS `id`, `register`.`lastname` AS `lastname`, `register`.`firstname` AS `firstname`, `register`.`email` AS `email`, `register`.`telephone` AS `telephone`, `register`.`password` AS `password`, `register`.`reset_token_hash` AS `reset_token_hash`, `register`.`reset_token_expires_at` AS `reset_token_expires_at`, `register`.`profile_image` AS `profile_image` FROM `register` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`address_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `admin_register`
--
ALTER TABLE `admin_register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reset_token_hash` (`reset_token_hash`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `productid` (`productid`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `address_id` (`address_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reset_token_hash` (`reset_token_hash`);

--
-- Indexes for table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`reservation_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `reservation_items`
--
ALTER TABLE `reservation_items`
  ADD PRIMARY KEY (`reservation_item_id`),
  ADD KEY `reservation_id` (`reservation_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `address_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `admin_register`
--
ALTER TABLE `admin_register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `ProductID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reservation_items`
--
ALTER TABLE `reservation_items`
  MODIFY `reservation_item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `register` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `register` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`productid`) REFERENCES `product` (`ProductID`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `register` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`address_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`ProductID`) ON DELETE CASCADE;

--
-- Constraints for table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `register` (`id`);

--
-- Constraints for table `reservation_items`
--
ALTER TABLE `reservation_items`
  ADD CONSTRAINT `reservation_items_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservation` (`reservation_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservation_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`ProductID`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `register` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
