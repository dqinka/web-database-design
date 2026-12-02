-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 02:03 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_et4132_group1`
--
CREATE DATABASE IF NOT EXISTS `db_et4132_group1` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_et4132_group1`;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`) VALUES
(1, 'Dresses', 'Cute and hot dresses for any event.'),
(2, 'Tops', 'T-shirts, blouses, shirts and more for any mood.'),
(3, 'Jeans', 'Denim for your every fit.');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `message_id` int(11) NOT NULL,
  `sender_name` varchar(100) NOT NULL,
  `sender_email` varchar(100) NOT NULL,
  `order_number` int(11) DEFAULT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text NOT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
CREATE TABLE `faqs` (
  `faq_id` int(11) NOT NULL,
  `faq_category_id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`faq_id`, `faq_category_id`, `question`, `answer`) VALUES
(1, 1, 'How can I place an order?', 'Simply browse our collection, choose your favourite items, select your size and add them to your basket. Proceed to checkout to complete your purchase.'),
(2, 1, 'Can I change or cancel my order?', 'If you need to change or cancel an order, contact our customer service team as soon as possible. Changes may not be possible once your order has been dispatched.'),
(3, 1, 'How do I find my correct size?', 'Each product includes a size guide to help you choose the perfect fit. We recommend checking the measurements before placing your order.'),
(4, 2, 'How long does delivery take?', 'Standard delivery usually takes 3-7 business days. Delivery times may vary depending on your location.'),
(5, 2, 'Do you offer free shipping?', 'Free shipping may be available on orders above a specified amount. Check our shipping policy for current offers.'),
(6, 2, 'Can I track my order?', 'Once your order has been shipped, you will receive a confirmation email containing your tracking information.'),
(7, 3, 'What is your return policy?', 'Unworn items in their original condition and packaging can be returned within 30 days of delivery, subject to our return policy.'),
(8, 3, 'How long do refunds take?', 'Once your return has been approved, refunds are generally processed within 5-10 business days. Your bank may require additional processing time.'),
(9, 3, 'Can I exchange an item for another size?', 'Yes! Contact our customer service team to ask about exchanging an item for a different size, subject to stock availability.'),
(10, 4, 'What payment methods do you accept?', 'We accept major credit and debit cards and other payment methods displayed at checkout.'),
(11, 4, 'Is my payment information secure?', 'We use secure payment processing to help protect your personal and payment information.');

-- --------------------------------------------------------

--
-- Table structure for table `faq_categories`
--

DROP TABLE IF EXISTS `faq_categories`;
CREATE TABLE `faq_categories` (
  `faq_category_id` int(11) NOT NULL,
  `topic_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faq_categories`
--

INSERT INTO `faq_categories` (`faq_category_id`, `topic_name`) VALUES
(1, 'Orders & Products'),
(4, 'Payments & Security'),
(3, 'Returns & Refunds'),
(2, 'Shipping & Delivery');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL CHECK (`price` >= 0),
  `image_url` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `category_id`, `product_name`, `description`, `price`, `image_url`, `is_featured`) VALUES
(1, 1, 'Slim Dress', '80% cotton, 20% elastane', 40.00, 'images/black-dress.png', 1),
(2, 2, 'Blouse', '90% polyester, 10% cotton', 20.00, 'images/pink-top.jpg', 1),
(3, 2, 'T-Shirt', '100% cotton', 25.00, 'images/white-shirt.jpg', 0),
(4, 3, 'Slim Fit Jeans', 'Stretch denim', 45.00, 'images/blue-jeans.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
CREATE TABLE `product_variants` (
  `variant_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `size` varchar(10) NOT NULL,
  `colour` varchar(30) NOT NULL,
  `stock_qty` int(11) NOT NULL DEFAULT 0 CHECK (`stock_qty` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`variant_id`, `product_id`, `size`, `colour`, `stock_qty`) VALUES
(1, 1, 'S', 'Black', 20),
(2, 1, 'M', 'Black', 35),
(3, 1, 'L', 'Black', 15),
(4, 2, 'S', 'Pink', 7),
(5, 2, 'M', 'Pink', 12),
(6, 2, 'L', 'Pink', 14),
(7, 3, 'S', 'White', 8),
(8, 3, 'M', 'White', 18),
(9, 3, 'L', 'White', 9),
(10, 3, 'XL', 'White', 3),
(11, 4, '14', 'Blue', 17),
(12, 4, '16', 'Blue', 16),
(13, 4, '18', 'Blue', 22);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`faq_id`),
  ADD KEY `faq_category_id` (`faq_category_id`);

--
-- Indexes for table `faq_categories`
--
ALTER TABLE `faq_categories`
  ADD PRIMARY KEY (`faq_category_id`),
  ADD UNIQUE KEY `topic_name` (`topic_name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`variant_id`),
  ADD UNIQUE KEY `product_id` (`product_id`,`size`,`colour`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `faq_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `faq_categories`
--
ALTER TABLE `faq_categories`
  MODIFY `faq_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `variant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `faqs`
--
ALTER TABLE `faqs`
  ADD CONSTRAINT `faqs_ibfk_1` FOREIGN KEY (`faq_category_id`) REFERENCES `faq_categories` (`faq_category_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
