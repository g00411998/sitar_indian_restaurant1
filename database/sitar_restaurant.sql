-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2025 at 04:39 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sitar_restaurant`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `menu_item_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`menu_item_id`, `name`, `description`, `category`, `price`, `image_path`, `created_at`) VALUES
(1, 'Butter Chicken', 'Creamy tomato-based curry with tender chicken pieces.', 'main', 14.50, 'images/menu/butter_chicken.jpg', '2025-12-02 23:28:30'),
(2, 'Chicken Tikka Masala', 'Grilled chicken in a rich, spiced masala sauce.', 'main', 15.00, 'images/menu/chicken_tikka_masala.jpg', '2025-12-02 23:28:30'),
(3, 'Chicken Biryani', 'Fragrant basmati rice cooked with spiced chicken.', 'main', 13.50, 'images/menu/chicken_biryani.jpg', '2025-12-02 23:28:30'),
(4, 'Saag Paneer', 'Spinach curry cooked with cubes of paneer cheese.', 'main', 12.00, 'images/menu/saag_paneer.jpg', '2025-12-02 23:28:30'),
(5, 'Vegetable or Meat Samosa', 'Triangular shaped savoury delight, mildly spicy, filled with vegetables or meat.', 'starter', 4.95, 'images/menu/samosa.jpg', '2025-12-16 13:33:44'),
(6, 'Onion Bhajee', 'Finely sliced onions and ground lentils, pan fried.', 'starter', 4.95, 'images/menu/onion_bhajee.jpg', '2025-12-16 13:33:44'),
(7, 'Vegetable Kebab', 'Fresh vegetables mashed and marinated in gram flour, deep fried.', 'starter', 4.95, 'images/menu/vegetable_kebab.jpg', '2025-12-16 13:33:44'),
(8, 'Garlic Mushrooms', 'Garlic flavoured mushrooms, lightly fried.', 'starter', 4.95, 'images/menu/garlic_mushrooms.jpg', '2025-12-16 13:33:44'),
(9, 'Vegetarian Platter', 'Assortment of vegetarian starters, ideal for those who want to try the most popular vegetarian dishes.', 'starter', 7.95, 'images/menu/vegetarian_platter.jpg', '2025-12-16 13:33:44'),
(10, 'Chicken Tikka', 'Tender pieces of chicken marinated in yogurt, garlic and very mild Indian spices, cooked in a clay oven and served sizzling.', 'starter', 5.95, 'images/menu/chicken_tikka.jpg', '2025-12-16 13:33:44'),
(11, 'Chicken Tikka Supreme', 'Breast pieces of chicken, moist with thick creamy sauce.', 'starter', 6.95, 'images/menu/chicken_tikka_supreme.jpg', '2025-12-16 13:33:44'),
(12, 'Chicken Pakora', 'Chicken tikka marinated in gram flour and deep fried. A popular dish in India.', 'starter', 5.95, 'images/menu/chicken_pakora.jpg', '2025-12-16 13:33:44'),
(13, 'Tandoori Chicken', 'Spring chicken marinated with Indian herbs, yogurt and grilled in a clay oven.', 'starter', 5.95, 'images/menu/tandoori_chicken.jpg', '2025-12-16 13:33:44'),
(14, 'Chicken Shashlik Kebab', 'Diced breast of chicken marinated in mild spices, cooked over charcoal with onions, tomatoes, green peppers and mushrooms.', 'starter', 5.95, 'images/menu/chicken_shashlik_kebab.jpg', '2025-12-16 13:33:44'),
(15, 'Boti Kebab', 'Barbecued pieces of lamb marinated in yogurt, papaya and spices overnight to give the meat a soft texture and bring out the aroma of the added herbs and spices.', 'starter', 6.55, 'images/menu/boti_kebab.jpg', '2025-12-16 13:33:44'),
(16, 'Sheek Kebab', 'Finely minced lamb rolled in a skewer, flavoured with an array of Indian herbs and gently cooked in a charcoal oven.', 'starter', 6.55, 'images/menu/sheek_kebab.jpg', '2025-12-16 13:33:44'),
(17, 'Prawn Pakora', 'Small prawns cooked in gram flour batter and deep fried.', 'starter', 6.55, 'images/menu/prawn_pakora.jpg', '2025-12-16 13:33:44'),
(18, 'Prawn Puri', 'Prawns served on deep-fried, unleavened bread.', 'starter', 6.55, 'images/menu/prawn_puri.jpg', '2025-12-16 13:33:44'),
(19, 'Jumbo Prawn Butterfly', 'Marinated jumbo prawns with special herbs and spices, ground lentils and pan fried.', 'starter', 6.55, 'images/menu/jumbo_prawn_butterfly.jpg', '2025-12-16 13:33:44'),
(20, 'Mixed Platter', 'Combination of tandoori specialities, ideal for those who want to try the most popular non-vegetarian starters.', 'starter', 11.95, 'images/menu/mixed_platter.jpg', '2025-12-16 13:33:44'),
(21, 'Lamb Rogan Josh', 'Tender lamb cooked in a medium spiced tomato and onion sauce.', 'main', 15.50, 'images/menu/lamb_rogan_josh.jpg', '2025-12-16 14:09:27'),
(22, 'Beef Madras', 'Beef simmered in a hot South Indian style curry with chilli and spices.', 'main', 14.95, 'images/menu/beef_madras.jpg', '2025-12-16 14:09:27'),
(23, 'Chicken Korma', 'Mild creamy curry with boneless chicken, coconut and ground nuts.', 'main', 14.50, 'images/menu/chicken_korma.jpg', '2025-12-16 14:09:27'),
(24, 'Vegetable Korma', 'Seasonal vegetables in a rich, mild coconut and cream sauce.', 'main', 13.00, 'images/menu/vegetable_korma.jpg', '2025-12-16 14:09:27'),
(25, 'Prawn Jalfrezi', 'King prawns stir fried with peppers, onions and green chillies in a medium hot sauce.', 'main', 15.95, 'images/menu/prawn_jalfrezi.jpg', '2025-12-16 14:09:27'),
(26, 'Chana Masala', 'Chickpeas cooked with onions, tomatoes and aromatic spices.', 'main', 12.50, 'images/menu/chana_masala.jpg', '2025-12-16 14:09:27'),
(27, 'Tandoori Mixed Grill', 'Selection of tandoori chicken, kebabs and tikka served with salad.', 'main', 18.95, 'images/menu/tandoori_mixed_grill.jpg', '2025-12-16 14:09:27'),
(28, 'Paneer Tikka Masala', 'Cubes of paneer cheese cooked in a creamy spiced masala sauce.', 'main', 13.95, 'images/menu/paneer_tikka_masala.jpg', '2025-12-16 14:09:27'),
(29, 'Gulab Jamun', 'Warm milk dumplings soaked in cardamom syrup.', 'dessert', 5.50, 'images/menu/gulab_jamun.jpg', '2025-12-16 14:09:27'),
(30, 'Rasmalai', 'Soft cheese patties served in sweet saffron and cardamom milk.', 'dessert', 5.95, 'images/menu/rasmalai.jpg', '2025-12-16 14:09:27'),
(31, 'Mango Kulfi', 'Traditional Indian mango ice cream with cardamom.', 'dessert', 5.95, 'images/menu/mango_kulfi.jpg', '2025-12-16 14:09:27'),
(32, 'Pistachio Kulfi', 'Slow churned pistachio ice cream with a hint of cardamom.', 'dessert', 5.95, 'images/menu/pistachio_kulfi.jpg', '2025-12-16 14:09:27'),
(33, 'Gajar Halwa', 'Carrot pudding cooked with milk, sugar and nuts.', 'dessert', 5.50, 'images/menu/gajar_halwa.jpg', '2025-12-16 14:09:27'),
(34, 'Mango Lassi', 'Chilled yogurt drink blended with mango pulp.', 'drink', 4.50, 'images/menu/mango_lassi.jpg', '2025-12-16 14:09:27'),
(35, 'Sweet Lassi', 'Traditional sweet yogurt based drink.', 'drink', 4.00, 'images/menu/sweet_lassi.jpg', '2025-12-16 14:09:27'),
(36, 'Salted Lassi', 'Refreshing salted yogurt drink with roasted cumin.', 'drink', 4.00, 'images/menu/salted_lassi.jpg', '2025-12-16 14:09:27'),
(37, 'Masala Chai', 'Indian spiced tea brewed with milk and aromatic spices.', 'drink', 3.50, 'images/menu/masala_chai.jpg', '2025-12-16 14:09:27'),
(38, 'Soft Drink Can', 'Choice of cola, orange or lemon soft drink.', 'drink', 2.50, 'images/menu/soft_drink_can.jpg', '2025-12-16 14:09:27'),
(39, 'Sparkling Water', 'Chilled sparkling mineral water.', 'drink', 3.00, 'images/menu/sparkling_water.jpg', '2025-12-16 14:09:27'),
(40, 'Still Water', 'Chilled still mineral water.', 'drink', 2.50, 'images/menu/still_water.jpg', '2025-12-16 14:09:27'),
(41, 'Masala Lemonade', 'Fresh lemonade with mint and a touch of spice.', 'drink', 4.00, 'images/menu/masala_lemonade.jpg', '2025-12-16 14:09:27');

-- --------------------------------------------------------

--
-- Table structure for table `merch`
--

CREATE TABLE `merch` (
  `merch_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `merch`
--

INSERT INTO `merch` (`merch_id`, `name`, `description`, `price`, `stock_quantity`, `image_path`) VALUES
(1, 'Coffee Mug', 'Sitar Indian Restaurant branded ceramic coffee mug.', 9.99, 50, 'images/merch/mug.jpg'),
(2, 'Spice Collection', 'Gift box with our signature curry spice blends.', 19.99, 30, 'images/merch/spice_collection.jpg'),
(3, 'T-Shirt', 'Black cotton T-shirt with Sitar Indian Restaurant logo.', 14.99, 40, 'images/merch/tshirt.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `merch_orders`
--

CREATE TABLE `merch_orders` (
  `merch_order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `merch_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(8,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `total_amount`, `status`, `order_date`) VALUES
(1, NULL, 55.00, 'pending', '2025-12-02 23:38:23'),
(2, NULL, 55.00, 'pending', '2025-12-02 23:39:04'),
(3, NULL, 74.75, 'pending', '2025-12-16 14:37:48');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `menu_item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `menu_item_id`, `quantity`, `price`) VALUES
(1, 1, 1, 1, 14.50),
(2, 1, 3, 1, 13.50),
(3, 1, 2, 1, 15.00),
(4, 1, 4, 1, 12.00),
(5, 2, 1, 1, 14.50),
(6, 2, 3, 1, 13.50),
(7, 2, 2, 1, 15.00),
(8, 2, 4, 1, 12.00),
(9, 3, 22, 5, 14.95);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `menu_item_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `review_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `user_id`, `menu_item_id`, `rating`, `review_text`, `created_at`) VALUES
(1, 2, 1, 3, 'eragreg', '2025-12-16 01:22:34');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `created_at`) VALUES
(1, 'joyhowlader', 'joyhowlader11@gmail.com', '$2y$10$HY7un8ECnJxPV15WIPq9x..Bp6EbMLirj5EdjWLx81V/2Lx85QTx2', '2025-12-03 00:14:56'),
(2, 'fatimatuj', 'howladerjoy947@gmail.com', '$2y$10$5dcoCStjJx0XoS1QYEmDjuQIg.p0HSmuNqhJSl1QUahglNSk8E39m', '2025-12-16 01:22:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`menu_item_id`);

--
-- Indexes for table `merch`
--
ALTER TABLE `merch`
  ADD PRIMARY KEY (`merch_id`);

--
-- Indexes for table `merch_orders`
--
ALTER TABLE `merch_orders`
  ADD PRIMARY KEY (`merch_order_id`),
  ADD KEY `fk_merch_orders_user` (`user_id`),
  ADD KEY `fk_merch_orders_merch` (`merch_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_menu` (`menu_item_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `fk_reviews_user` (`user_id`),
  ADD KEY `fk_reviews_menu` (`menu_item_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `menu_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `merch`
--
ALTER TABLE `merch`
  MODIFY `merch_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `merch_orders`
--
ALTER TABLE `merch_orders`
  MODIFY `merch_order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `merch_orders`
--
ALTER TABLE `merch_orders`
  ADD CONSTRAINT `fk_merch_orders_merch` FOREIGN KEY (`merch_id`) REFERENCES `merch` (`merch_id`),
  ADD CONSTRAINT `fk_merch_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_menu` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`menu_item_id`),
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_menu` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`menu_item_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
