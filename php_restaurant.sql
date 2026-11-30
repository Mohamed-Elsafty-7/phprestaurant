-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 09:00 AM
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
-- Database: `php_restaurant`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `meal_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meals`
--

CREATE TABLE `meals` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `views` int(11) DEFAULT 0,
  `status` enum('drafted','published') DEFAULT 'drafted',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `meal_id` (`meal_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `meals`
--
ALTER TABLE `meals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meals`
--
ALTER TABLE `meals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `meals`
--
ALTER TABLE `meals`
  ADD CONSTRAINT `meals_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

-- Seed menu content and sample approved reviews.
INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Turkish Classics', 'Traditional Turkish home-style dishes.'),
(2, 'Mediterranean Dolma', 'Stuffed vegetables with herbs, rice, and meat.'),
(3, 'Italian Pizza', 'Oven-baked pizzas with classic Italian-inspired toppings.'),
(4, 'Pizza Favorites', 'Popular tomato, cheese, and cured-meat pizzas.');

INSERT INTO `meals` (`id`, `title`, `content`, `image`, `category_id`, `views`, `status`) VALUES
(1, 'Karnıyarık (Turkish Stuffed Eggplant)', 'Traditional ingredients: eggplants, ground beef, onion, tomato, green pepper, garlic, tomato paste, olive oil, parsley, salt, black pepper, and cumin.', 'turkish-stuffed-eggplants-with-ground-beef-vegetables-baked-with-tomato-sauce.jpg', 1, 0, 'published'),
(2, 'Etli Biber Dolması (Meat-Stuffed Peppers)', 'Traditional ingredients: green bell peppers, ground beef, rice, onion, tomato, parsley, dill, mint, tomato paste, olive oil, salt, and black pepper.', 'top-view-cooked-bell-peppers-with-different-seasonings-dark-grey-surface-food-dolma-vegetable-meal-beef.jpg', 2, 0, 'published'),
(3, 'Pepperoni Pizza', 'Classic ingredients: pizza dough, tomato sauce, mozzarella cheese, pepperoni, olive oil, and dried oregano.', 'istockphoto-483367738-612x612.jpg', 3, 0, 'published'),
(4, 'Salami, Olive & Tomato Pizza', 'Ingredients: pizza dough, tomato sauce, mozzarella cheese, salami, sliced olives, fresh tomatoes, olive oil, and oregano.', 'pizza-pizza-filled-with-tomatoes-salami-olives.jpg', 4, 0, 'published');

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`) VALUES
(1, 'Mona Hassan', 'mona.reviewer@example.test', 'seed-account-disabled'),
(2, 'Omar Adel', 'omar.reviewer@example.test', 'seed-account-disabled');

INSERT INTO `comments` (`user_id`, `name`, `email`, `comment`, `meal_id`, `status`) VALUES
(1, 'Mona Hassan', 'mona.reviewer@example.test', 'The eggplant was tender and the tomato and beef filling was full of flavor.', 1, 'approved'),
(2, 'Omar Adel', 'omar.reviewer@example.test', 'A comforting Turkish-style dish with a lovely balance of spices.', 1, 'approved'),
(1, 'Mona Hassan', 'mona.reviewer@example.test', 'The peppers were soft and the rice and herbs made a delicious filling.', 2, 'approved'),
(2, 'Omar Adel', 'omar.reviewer@example.test', 'Really tasty dolma, and the tomato sauce brings it all together.', 2, 'approved'),
(1, 'Mona Hassan', 'mona.reviewer@example.test', 'Great cheesy pizza with a crisp base and flavorful pepperoni.', 3, 'approved'),
(2, 'Omar Adel', 'omar.reviewer@example.test', 'A classic combination, baked just right and full of flavor.', 3, 'approved'),
(1, 'Mona Hassan', 'mona.reviewer@example.test', 'The olives and tomatoes give this pizza a bright, savory taste.', 4, 'approved'),
(2, 'Omar Adel', 'omar.reviewer@example.test', 'Loved the mix of salami, melted cheese, and olives on the crust.', 4, 'approved');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

