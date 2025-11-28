-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : ven. 28 nov. 2025 à 19:18
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ecommerce_shop`
--

-- --------------------------------------------------------

--
-- Structure de la table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1 CHECK (`quantity` > 0),
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image_url`, `is_active`, `created_at`) VALUES
(1, 'T-shirts', 'T-shirts de toutes tailles et styles pour hommes et femmes', 'tshirts.jpg', 1, '2025-11-27 22:50:46'),
(2, 'Pantalons', 'Pantalons décontractés et élégants pour toutes occasions', 'pantalons.jpg', 1, '2025-11-27 22:50:46'),
(3, 'Robes', 'Robes élégantes, décontractées et de soirée', 'robes.jpg', 1, '2025-11-27 22:50:46'),
(4, 'Chapeaux', 'Chapeaux et casquettes pour compléter votre look', 'chapeaux.jpg', 1, '2025-11-27 22:50:46');

-- --------------------------------------------------------

--
-- Structure de la table `client_cards`
--

CREATE TABLE `client_cards` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `card_type` enum('gratuit','premium') DEFAULT 'gratuit',
  `is_active` tinyint(1) DEFAULT 1,
  `purchase_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `expiry_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `client_cards`
--

INSERT INTO `client_cards` (`id`, `user_id`, `card_type`, `is_active`, `purchase_date`, `expiry_date`, `created_at`, `updated_at`) VALUES
(1, 3, 'premium', 1, '2025-11-28 06:50:29', '2026-11-28 06:50:29', '2025-11-28 06:50:29', '2025-11-28 06:50:29'),
(2, 4, 'gratuit', 1, '2025-11-28 11:48:36', '2025-12-28 11:48:36', '2025-11-28 11:48:36', '2025-11-28 11:48:36'),
(3, 5, 'premium', 1, '2025-11-28 18:05:41', '2026-11-28 18:05:41', '2025-11-28 18:05:41', '2025-11-28 18:05:41');

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `notification_type` enum('info','success','warning','error') DEFAULT 'info',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL CHECK (`total_amount` >= 0),
  `status` enum('pending','paid','shipped','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 38000.00, 'pending', '2025-11-28 06:53:04', '2025-11-28 06:53:04'),
(2, 3, 10000.00, 'pending', '2025-11-28 11:46:08', '2025-11-28 11:46:08'),
(3, 4, 13000.00, 'pending', '2025-11-28 11:49:20', '2025-11-28 11:49:20'),
(4, 3, 13800.00, 'pending', '2025-11-28 18:00:32', '2025-11-28 18:00:32'),
(8, 5, 144000.00, 'pending', '2025-11-28 18:10:35', '2025-11-28 18:10:35');

-- --------------------------------------------------------

--
-- Structure de la table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL CHECK (`quantity` > 0),
  `unit_price` decimal(10,2) NOT NULL CHECK (`unit_price` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`) VALUES
(5, 2, 6, 1, 6000.00),
(6, 2, 7, 1, 4000.00),
(7, 3, 7, 1, 4000.00),
(8, 3, 6, 1, 6000.00),
(9, 3, 8, 1, 3000.00),
(10, 4, 61, 1, 8000.00),
(11, 4, 62, 1, 5800.00),
(15, 8, 56, 3, 45000.00),
(16, 8, 55, 1, 9000.00);

-- --------------------------------------------------------

--
-- Structure de la table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL CHECK (`price` >= 0),
  `category_id` int(11) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0 CHECK (`stock_quantity` >= 0),
  `is_active` tinyint(1) DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `category_id`, `image_url`, `stock_quantity`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(5, 'Polo', 'Polo', 15000.00, 1, '69295c98671ad.jpg', 50, 0, 1, '2025-11-28 08:20:14', '2025-11-28 08:26:43'),
(6, 'Jordan', 'Tshirt', 6000.00, 1, '692966d4dc2d9.jpg', 20, 1, 1, '2025-11-28 09:09:40', '2025-11-28 09:09:40'),
(7, 'Ventage', 'pentalon', 4000.00, 2, '69296720dc216.jpg', 50, 1, 1, '2025-11-28 09:10:56', '2025-11-28 09:10:56'),
(8, 'Adidas', 'pentalon', 3000.00, 2, '69296741bfee6.jpg', 10, 1, 1, '2025-11-28 09:11:29', '2025-11-28 09:11:29'),
(9, 'Jogger', 'pen', 1500.00, 2, '6929679f36cfc.jpg', 24, 1, 1, '2025-11-28 09:13:03', '2025-11-28 09:13:03'),
(10, 'Draper Dress', 'Robes', 15000.00, 3, '6929681413a79.jpg', 12, 1, 1, '2025-11-28 09:15:00', '2025-11-28 09:15:00'),
(11, 'Body croche', 'Robe', 18000.00, 3, '6929686b56eb1.jpg', 20, 1, 1, '2025-11-28 09:16:27', '2025-11-28 09:16:27'),
(12, 'Adidas', 'chapeau', 5000.00, 4, '692968af86a48.jpg', 55, 1, 1, '2025-11-28 09:17:35', '2025-11-28 09:17:35'),
(13, 'Smile', 't', 4000.00, 1, '692968ea09710.jpg', 150, 1, 1, '2025-11-28 09:18:34', '2025-11-28 09:18:34'),
(14, 'Fashion', 'r', 20000.00, 3, '6929690a5beb6.jpg', 15, 1, 1, '2025-11-28 09:19:06', '2025-11-28 09:19:06'),
(15, 'Jordan', 't', 8000.00, 1, '6929692e9e5a7.jpg', 155, 1, 1, '2025-11-28 09:19:42', '2025-11-28 09:19:42'),
(16, 'Joggin', 'p', 4000.00, 2, '6929694d96823.jpg', 80, 1, 1, '2025-11-28 09:20:13', '2025-11-28 09:20:13'),
(17, 'Fashion desert', 'r', 50000.00, 3, '6929697499b92.jpg', 20, 1, 1, '2025-11-28 09:20:52', '2025-11-28 09:20:52'),
(18, 'Maillot Argentina', 't', 15000.00, 1, '692969a2715dc.jpg', 200, 1, 1, '2025-11-28 09:21:38', '2025-11-28 09:21:38'),
(19, 'Adiddas', 't', 7000.00, 1, '692969c18d261.jpg', 60, 1, 1, '2025-11-28 09:22:09', '2025-11-28 09:22:09'),
(20, 'Asley', 'c', 10000.00, 4, '692969f66458f.jpg', 40, 1, 1, '2025-11-28 09:23:02', '2025-11-28 09:23:02'),
(21, 'Borney LV', 'c', 5500.00, 4, '69296a39a64fd.jpg', 26, 1, 1, '2025-11-28 09:24:09', '2025-11-28 09:24:09'),
(22, 'Fashion soiree', 'r', 1500000.00, 3, '69296a614a011.jpg', 10, 1, 1, '2025-11-28 09:24:49', '2025-11-28 09:24:49'),
(23, 'Califonia', 't', 10000.00, 1, '69296acd8ea4b.jpg', 18, 1, 1, '2025-11-28 09:26:37', '2025-11-28 09:26:37'),
(24, 'Smile', 'c', 2000.00, 4, '69296b092dc19.jpg', 41, 1, 1, '2025-11-28 09:27:37', '2025-11-28 09:27:37'),
(25, 'Living Easy', 't', 1500.00, 1, '69296b746b8b8.jpg', 300, 1, 1, '2025-11-28 09:29:24', '2025-11-28 09:29:24'),
(26, 'Addidas 1990', 'c', 3000.00, 4, '69296bdbce3a5.jpg', 32, 1, 1, '2025-11-28 09:31:07', '2025-11-28 09:31:07'),
(27, 'Smile Jogger', 'p', 12000.00, 2, '69296c0aaf97b.jpg', 29, 1, 1, '2025-11-28 09:31:54', '2025-11-28 09:31:54'),
(28, 'Fashion Fire', 'r', 270000.00, 3, '69296c308f5e9.jpg', 6, 1, 1, '2025-11-28 09:32:32', '2025-11-28 09:32:32'),
(29, 'Nike Double', 't', 18000.00, 1, '69296c553c5be.jpg', 37, 1, 1, '2025-11-28 09:33:09', '2025-11-28 09:33:09'),
(30, 'Smile', 'c', 4500.00, 4, '69296c7391284.jpg', 60, 1, 1, '2025-11-28 09:33:39', '2025-11-28 09:33:39'),
(31, 'Puma', 't', 16000.00, 1, '69296c8f2cba4.jpg', 50, 1, 1, '2025-11-28 09:34:07', '2025-11-28 09:34:07'),
(32, 'Rogger', 'p', 25000.00, 2, '69296cc7a07f9.jpg', 61, 1, 1, '2025-11-28 09:35:03', '2025-11-28 09:35:03'),
(33, 'Louis V', 'c', 14000.00, 4, '69296cf01fdf0.jpg', 51, 1, 1, '2025-11-28 09:35:44', '2025-11-28 09:35:44'),
(34, 'Good Bye', 't', 3500.00, 1, '69296d079366a.jpg', 15, 1, 1, '2025-11-28 09:36:07', '2025-11-28 09:36:07'),
(35, 'Adiddas 3 Bandes', 'p', 6500.00, 2, '69296d31985ab.jpg', 15, 1, 1, '2025-11-28 09:36:49', '2025-11-28 09:36:49'),
(36, 'Clavin Kean', 't', 4500.00, 1, '69296d67ae8c9.jpg', 60, 1, 1, '2025-11-28 09:37:43', '2025-11-28 09:37:43'),
(37, 'Adiddas Joggin', 'p', 25000.00, 2, '69296d87b1dab.jpg', 25, 1, 1, '2025-11-28 09:38:15', '2025-11-28 09:38:15'),
(38, 'Jordan', 'C', 9000.00, 4, '69296db0ac1b1.jpg', 37, 1, 1, '2025-11-28 09:38:56', '2025-11-28 09:38:56'),
(39, 'Treasher', 't', 4500.00, 1, '69296dd84eec1.jpg', 45, 1, 1, '2025-11-28 09:39:36', '2025-11-28 09:39:36'),
(40, 'Jordan Black', 't', 23000.00, 1, '69296e026f6bf.jpg', 67, 1, 1, '2025-11-28 09:40:18', '2025-11-28 09:40:18'),
(41, 'Borney LV2', 'c', 5500.00, 4, '69296e2b035ba.jpg', 50, 1, 1, '2025-11-28 09:40:59', '2025-11-28 09:40:59'),
(42, 'Joggin', 'p', 2600.00, 2, '69296e57625b8.jpg', 45, 1, 1, '2025-11-28 09:41:43', '2025-11-28 09:41:43'),
(43, 'Adidas Casquette', 'c', 4500.00, 4, '69296e8346834.jpg', 80, 1, 1, '2025-11-28 09:42:27', '2025-11-28 09:42:27'),
(44, 'Nike Bask', 't', 6500.00, 1, '69296eaaabd15.jpg', 49, 1, 1, '2025-11-28 09:43:06', '2025-11-28 09:43:06'),
(45, 'Jordan Blue', 't', 6500.00, 1, '69296f6f5e4b5.jpg', 70, 1, 1, '2025-11-28 09:46:23', '2025-11-28 09:46:23'),
(46, 'Star', 'c', 5400.00, 4, '69296f98edb2a.jpg', 50, 1, 1, '2025-11-28 09:47:04', '2025-11-28 09:47:04'),
(47, 'style', 'p', 19500.00, 2, '69296fc2e0829.jpg', 21, 1, 1, '2025-11-28 09:47:46', '2025-11-28 09:47:46'),
(48, 'Jordan Borney', 'c', 14500.00, 4, '69296ff62fd95.jpg', 15, 1, 1, '2025-11-28 09:48:38', '2025-11-28 09:48:38'),
(49, 'Nike', 't', 9000.00, 1, '69297104b916b.jpg', 25, 1, 1, '2025-11-28 09:53:08', '2025-11-28 09:53:08'),
(50, 'Chrome', 'p', 35000.00, 2, '692971387a03e.jpg', 18, 1, 1, '2025-11-28 09:54:00', '2025-11-28 09:54:00'),
(51, 'Lakers', 't', 5600.00, 1, '6929715aed4db.jpg', 32, 1, 1, '2025-11-28 09:54:34', '2025-11-28 09:54:34'),
(52, 'Jordan Fashon', 'p', 15000.00, 2, '692971a67e417.jpg', 30, 1, 1, '2025-11-28 09:55:50', '2025-11-28 09:55:50'),
(53, 'Brooklyn', 'c', 18000.00, 4, '692971d1ae60f.jpg', 18, 1, 1, '2025-11-28 09:56:33', '2025-11-28 09:56:33'),
(54, 'Nike', 'T', 5100.00, 1, '692971f5d3e0b.jpg', 15, 1, 1, '2025-11-28 09:57:09', '2025-11-28 09:57:09'),
(55, 'Adidas Red', 'P', 9000.00, 2, '692972353a91b.jpg', 18, 1, 1, '2025-11-28 09:58:13', '2025-11-28 18:10:35'),
(56, 'Fashion', 'r', 45000.00, 3, '6929725214caf.jpg', 12, 1, 1, '2025-11-28 09:58:42', '2025-11-28 18:10:35'),
(57, 'Nike', 't', 8500.00, 1, '6929729ac31f8.jpg', 60, 1, 1, '2025-11-28 09:59:54', '2025-11-28 09:59:54'),
(58, 'Pink', 't', 5400.00, 1, '692972ce5b6ce.jpg', 54, 1, 1, '2025-11-28 10:00:46', '2025-11-28 10:00:46'),
(59, 'Dark Night', 'p', 6700.00, 2, '69297310a1248.jpg', 61, 1, 1, '2025-11-28 10:01:52', '2025-11-28 10:01:52'),
(60, 'Fashion', 'r', 60000.00, 3, '6929732a99f65.jpg', 6, 1, 1, '2025-11-28 10:02:18', '2025-11-28 10:02:18'),
(61, 'Monkey', 't', 8000.00, 1, '6929735d01e6d.jpg', 63, 1, 1, '2025-11-28 10:03:09', '2025-11-28 18:00:32'),
(62, 'Puma', 't', 5800.00, 1, '6929737ba2302.jpg', 53, 1, 1, '2025-11-28 10:03:39', '2025-11-28 18:00:32');

-- --------------------------------------------------------

--
-- Structure de la table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL CHECK (`amount` <> 0),
  `transaction_type` enum('deposit','purchase','refund','card_purchase') NOT NULL,
  `payment_method` enum('carte','momo','wave','espèce','solde') NOT NULL,
  `status` enum('pending','completed','failed') DEFAULT 'pending',
  `transaction_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `reference` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `amount`, `transaction_type`, `payment_method`, `status`, `transaction_date`, `reference`) VALUES
(1, 3, 5000.00, 'deposit', 'momo', 'completed', '2025-11-28 06:49:28', NULL),
(2, 3, 5000.00, 'deposit', 'carte', 'completed', '2025-11-28 06:50:00', NULL),
(3, 3, 5000.00, 'card_purchase', 'solde', 'completed', '2025-11-28 06:50:29', NULL),
(4, 3, 33000.00, 'deposit', 'carte', 'completed', '2025-11-28 06:51:01', NULL),
(5, 3, 10000000.00, 'deposit', 'carte', 'completed', '2025-11-28 06:52:31', NULL),
(6, 3, 38000.00, 'purchase', 'solde', 'completed', '2025-11-28 06:53:04', NULL),
(7, 2, 5000.00, 'deposit', 'carte', 'completed', '2025-11-28 07:33:20', NULL),
(8, 3, 10000.00, 'purchase', 'solde', 'completed', '2025-11-28 11:46:08', NULL),
(9, 4, 130000.00, 'deposit', 'carte', 'completed', '2025-11-28 11:49:05', NULL),
(10, 4, 13000.00, 'purchase', 'solde', 'completed', '2025-11-28 11:49:20', NULL),
(11, 5, 5000.00, 'card_purchase', 'solde', 'completed', '2025-11-28 18:05:41', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `user_type` enum('client','admin','proprietaire') DEFAULT 'client',
  `balance` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `first_name`, `last_name`, `phone`, `user_type`, `balance`, `created_at`, `updated_at`) VALUES
(1, 'admin@boutique.com', '0192023a7bbd73250516f069df18b500', 'Admin', 'Boutique', NULL, 'admin', 0.00, '2025-11-27 22:50:46', '2025-11-27 22:50:46'),
(2, 'proprietaire@boutique.com', '677958a003e7f0fb9cc48c8ce8f1498a', 'Propriétaire', 'Boutique', NULL, 'proprietaire', 333800.00, '2025-11-27 22:50:46', '2025-11-28 18:10:35'),
(3, 'client1@gmail.com', 'a165dd3c2e98d5d607181d0b87a4c66b', 'Client', '1', '+2290145588211', 'client', 9976200.00, '2025-11-27 22:58:06', '2025-11-28 18:00:32'),
(4, 'client2@gmail.com', '2c66045d4e4a90814ce9280272e510ec', 'Client', '2', '+2290191646755', 'client', 117000.00, '2025-11-28 11:47:22', '2025-11-28 11:49:20'),
(5, 'client3@gmail.com', 'c27af3f6460eb10979adb366fc7f6856', 'client', '3', '+2290197220319', 'client', 981000.00, '2025-11-28 18:04:11', '2025-11-28 18:10:35');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_item` (`user_id`,`product_id`),
  ADD KEY `idx_cart_user` (`user_id`),
  ADD KEY `idx_cart_product` (`product_id`),
  ADD KEY `idx_cart_user_product` (`user_id`,`product_id`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Index pour la table `client_cards`
--
ALTER TABLE `client_cards`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_active_card` (`user_id`,`is_active`),
  ADD KEY `idx_cards_user` (`user_id`),
  ADD KEY `idx_cards_active` (`is_active`),
  ADD KEY `idx_cards_expiry` (`expiry_date`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifications_user` (`user_id`),
  ADD KEY `idx_notifications_read` (`is_read`),
  ADD KEY `idx_notifications_date` (`created_at`);

--
-- Index pour la table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_orders_user` (`user_id`),
  ADD KEY `idx_orders_status` (`status`),
  ADD KEY `idx_orders_date` (`created_at`),
  ADD KEY `idx_orders_amount` (`total_amount`);

--
-- Index pour la table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_items_order` (`order_id`),
  ADD KEY `idx_order_items_product` (`product_id`);

--
-- Index pour la table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_products_category` (`category_id`),
  ADD KEY `idx_products_active` (`is_active`),
  ADD KEY `idx_products_price` (`price`),
  ADD KEY `idx_products_stock` (`stock_quantity`);

--
-- Index pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_transactions_user` (`user_id`),
  ADD KEY `idx_transactions_date` (`transaction_date`),
  ADD KEY `idx_transactions_type` (`transaction_type`),
  ADD KEY `idx_transactions_status` (`status`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_email` (`email`),
  ADD KEY `idx_users_type` (`user_type`),
  ADD KEY `idx_users_balance` (`balance`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `client_cards`
--
ALTER TABLE `client_cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT pour la table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `client_cards`
--
ALTER TABLE `client_cards`
  ADD CONSTRAINT `client_cards_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
