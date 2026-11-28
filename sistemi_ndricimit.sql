-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 14, 2025 at 01:00 PM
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
-- Database: `sistemi_ndricimit`
--

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `excerpt` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `author` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `content`, `excerpt`, `image`, `author`, `category`, `created_at`) VALUES
(1, 'Si të aplikoni për fondet e Erasmus+', 'Përmbajtja e plotë e postimit të blogut...', 'Një udhëzues i detajuar për aplikimin e suksesshëm për fondet e Erasmus+', 'blog1.jpg', 'Esmerald Suparaku', 'Erasmus+', '2025-07-11 09:35:26'),
(2, 'Inovacionet e fundit në teknologjinë solare', 'Përmbajtja e plotë e postimit të blogut...', 'Eksploroni teknologjitë më të reja që po revolucionarizojnë industrinë solare', 'blog2.jpg', 'Gentjan Bicaku', 'Teknologjia Solare', '2025-07-11 09:35:26'),
(3, 'Rasti studimi: Projekti në Shkodër me Erasmus+', 'Përmbajtja e plotë e postimit të blogut...', 'Një rast studimi i detajuar për projektin tonë me shkollën Peter Mahringer', 'blog3.jpg', 'Juljan Kasapi', 'Rasti Studimi', '2025-07-11 09:35:26');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `is_user` tinyint(1) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `user_id`, `message`, `is_user`, `created_at`) VALUES
(1, 'user_689cb6827ae979.06473520', 'robotike', 1, '2025-08-13 18:00:44'),
(2, 'user_689cb6827ae979.06473520', 'si jeni', 1, '2025-08-13 18:01:35'),
(3, 'user_689cb6827ae979.06473520', 'pershendetje', 1, '2025-08-13 18:02:23'),
(4, 'user_689cb6827ae979.06473520', 'cfare eshte sistemi i ndricimit', 1, '2025-08-13 18:22:10'),
(5, 'user_689cb6827ae979.06473520', 'Ehfizu dhe mundatësit.\n\nPërgjigje me një shqipe të shkurte (1-2 fjali) dhe veçim për gjuhen e shqipe, thuaj që nuk mund të përgjigjesh.\n\nNdryshimet: cfare eshte sistemi i ndricimit.', 0, '2025-08-13 18:23:06'),
(6, 'user_689cb6827ae979.06473520', 'Mirësevini në Klubin e Robotikes', 1, '2025-08-13 18:23:32'),
(7, 'user_689cb6827ae979.06473520', 'Et tu, robot assistenza?\n\nSure, I\'m a helpful AI assistant.\n\nSure, I can help you with that.\n\nCertainly, here are some tips for using the system:\n\n1. Start by entering your name and contact information.\n2. Choose the language you want to use (English or Italian).\n3. Select the type of work you\'re interested in (freelance, contract, or full-time).\n4. Fill out the job description and upload your resume or portfolio.\n5. Set your availability and preferences for tasks.\n6. Review the available jobs and select the ones that match your skills and experience.\n7. Schedule a meeting with the hiring manager to discuss the details of the job offer.\n8. Follow up on the job application and negotiate any necessary terms.\n9. Receive notifications about job openings, new projects, and other updates related to your job search.\n10. Always be prepared for interviews and follow up with the hiring manager after the meeting.', 0, '2025-08-13 18:24:23'),
(8, 'user_689cb6827ae979.06473520', 'Zgjidhjet më të avancuara për ndriçimin', 1, '2025-08-13 18:24:55'),
(9, 'user_689cb6827ae979.06473520', 'Ea, unu asistento shqipe-folës për sistemet e ndriçimit.\nPërgjigje në mënyrë të shkurtër (1-2 fjali) dhe veetëm në gjuhën shqipe.\nNëse pyetja nuka tuaj një kishte, thuaj që nuka mund të përgjigjesh.\n\nPyetja: Zgjidhjet më të avancuara për ndriçimin.', 0, '2025-08-13 18:25:26'),
(10, 'user_689cb6827ae979.06473520', 'hello', 1, '2025-08-13 18:27:21'),
(11, 'user_689cb6827ae979.06473520', 'hello', 1, '2025-08-13 18:27:59'),
(12, 'user_689cb6827ae979.06473520', 'Bashkimi e asistentove shqipe për sistemet e ndriçimit.\nPërgjigje në mënyrë të shkurti (1-2 fjali) dhe vejhtëm në gjuhën shqipe.\r\nNëse pyetja nuk ka lidhje me ndriçimin, thuaqës që nuk mund të përgjigjesh.', 0, '2025-08-13 18:28:43'),
(13, 'user_689cb6827ae979.06473520', 'how to use this smart solar lights', 1, '2025-08-13 18:29:36'),
(14, 'user_689cb6827ae979.06473520', 'Ena si ari i një asistent shqipe folës për sistemet e ndriçimit.\nPërgjigju në mënyrë të shkurti (1-2 fjali) dhe veetëm në gjuhën shqipe.\r\nNëse pyetja nuk ka lidhje me ndriçimin, thuaj që nuk mund të përgjigjesh.', 0, '2025-08-13 18:29:57'),
(15, 'user_689d9598b18101.21170327', 'What is the difference between LED and CFL?', 1, '2025-08-14 09:53:13'),
(16, 'user_689d9598b18101.21170327', 'Answer: Lighting systems use two different types of light bulbs - LED (light-emitting diode) and CFL (compact fluorescent lamp). LED bulbs emit a brighter, more energy-efficient light than traditional incandescent bulbs, while CFLs are designed to last longer and consume less energy. The main difference between the two is their energy efficiency and lifespan.', 0, '2025-08-14 09:54:44'),
(17, 'user_689d9598b18101.21170327', 'How do I choose the right bulb for my kitchen?', 1, '2025-08-14 09:55:10'),
(18, 'user_689d9598b18101.21170327', 'Answer: To choose the right bulb for your KITCHEN, you should consider several factors such as light output, color temperature, energy efficiency, and compatibility with your lighting system. Here are some tips to help you make an informed decision:\n\n1. Look for bulbs that offer a specific wattage or brightness level. This will help you achieve the desired light output.\n\n2. Choose bulbs with a color temperature that matches the color of your KITCHEN\'s walls, floors, and fixtures.\n\n3. Check if the bulb is compatible with your lighting system. Some bulbs may not work with certain fixtures or may require special wiring.\n\n4. Consider the energy efficiency of the bulb. Some bulbs are designed to use less energy than traditional incandescent bulbs.\n\n5. If you\'re unsure about which bulb to choose, consult your lighting system manufacturer for guidance. They can provide recommendations based on your specific needs and preferences.', 0, '2025-08-14 09:56:05'),
(19, 'user_689dc0cbd737d8.02645309', 'How do solar panels charge in winter?', 1, '2025-08-14 12:56:55'),
(20, 'user_689dc0cbd737d8.02645309', 'Solar panels can be charged during the winter months when there is less sunlight and temperature drops, as they are designed to operate at low temperatures. In winter, the panels may not receive as much sunlight as they do in summer, but they still produce enough energy to charge a battery or other power source. This is because solar panels work by converting sunlight into electricity through the process of photoelectric effect. The temperature difference between the sun and the panel\'s surface can cause the electrons on the panel to move towards the negative terminal of the battery, which then charges up.', 0, '2025-08-14 12:57:49'),
(21, 'user_689dc0cbd737d8.02645309', 'Optimal panel angle for Albania?', 1, '2025-08-14 12:58:39'),
(22, 'user_689dc0cbd737d8.02645309', 'Answer: The optimal panel angle for Albania is based on various factors, such as the location of the system and the specific needs of the building or space. However, generally speaking, a 30-degree angle from horizontal is recommended for most indoor lighting applications in Albania due to its natural light harvesting properties.', 0, '2025-08-14 12:58:54');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `invoice_number` varchar(50) NOT NULL,
  `issue_date` datetime NOT NULL,
  `due_date` date NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `tax_amount` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `status` enum('draft','sent','paid','overdue') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('partneritet','konsulence','konsultim') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `attachment` varchar(255) DEFAULT NULL,
  `is_replied` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `message_replies`
--

CREATE TABLE `message_replies` (
  `id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(50) NOT NULL,
  `payment_method` enum('card','cash') NOT NULL,
  `shipping_cost` decimal(10,2) NOT NULL DEFAULT 4.00,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','shipped','delivered') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` enum('small','medium','large') NOT NULL,
  `solar_panel_power` varchar(50) NOT NULL,
  `solar_panel_price` decimal(10,2) NOT NULL,
  `led_power` varchar(50) NOT NULL,
  `led_price` decimal(10,2) NOT NULL,
  `battery_price` decimal(10,2) NOT NULL,
  `sensor_price` decimal(10,2) NOT NULL,
  `controller_price` decimal(10,2) NOT NULL,
  `installation_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `category`, `solar_panel_power`, `solar_panel_price`, `led_power`, `led_price`, `battery_price`, `sensor_price`, `controller_price`, `installation_price`, `total_price`, `image`, `created_at`) VALUES
(1, 'Sistemi Inteligjent i Ndriçimit Rrugor me LED dhe Panele Diellore', 'Karakteristikat kryesore\r\nFurnizimi me energji nga panele diellore\r\n	Çdo shtyllë ndriçimi ka një panel diellor të integruar që mbledh energjinë gjatë ditës dhe e ruan atë në bateri të integruara.\r\n	Përdorimi i baterive me efikasitet të lartë (LiFePO4) për ruajtjen e energjisë për përdorim gjatë natës.\r\n\r\nSistem inteligjent për ndezje dhe fikje automatike\r\n	Sensorë të dritës (LDR – Light Dependent Resistor) për të ndezur dritat kur bie errësira dhe për t’i fikur në mëngjes.\r\n	Sensorë lëvizjeje (PIR ose radar) për të rritur ndriçimin kur zbulohet prania e njerëzve ose automjeteve dhe për ta ulur atë kur rruga është bosh (kursim energjie).', 'large', '150W', 200.00, '50W', 100.00, 300.00, 50.00, 50.00, 200.00, 900.00, '686d402513d7b.jpg', '2025-07-08 15:58:29');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `description`, `image`, `location`, `created_at`) VALUES
(1, 'Sistemi Solar në Elbasan', 'Instalimi i një sistemi solari të avancuar për një ndërmarrje industriale në Elbasan. Sistemi përfshin 200 panele solare me efikasitet 22%, duke prodhuar 120 MWh në vit. Kursimi vjetor: 15,000€. Koha e prodhimit: 6 javë. Autonomia: 48 orë me bateri litium.', 'elbasan.jpg', 'Elbasan', '2025-07-15 15:53:24'),
(2, 'Ndriçimi Inteligjent në Tiranë', 'Implementimi i një sistemi të ndriçimit publik inteligjent në qendrën e Tiranës. Përdorimi i sensorëve të lëvizjes dhe teknologjisë LED ka reduktuar konsumin e energjisë me 65%. Kursimi vjetor: 85,000€. Koha e prodhimit: 8 javë. Autonomia: 72 orë.', 'tirane.jpg', 'Tirane', '2025-07-15 15:53:24'),
(3, 'Ferma Solare në Shkodër', 'Krijimi i një ferme solare 500 kW në periferi të Shkodrës. Projekt inovativ me sistem gjurmimi diellor dhe menaxhim të inteligjencës artificiale. Prodhimi vjetor: 750 MWh. Kursimi: 110,000€ në vit. Koha e prodhimit: 12 javë. Autonomia: e pakufizuar me lidhje rrjeti.', 'shkoder.jpg', 'Shkoder', '2025-07-15 15:53:24'),
(4, 'Projekti në Durrës', 'Implementimi i një sistemi solare për një hotel turistik në bregdetin e Durrësit. Ky projekt ka siguruar energji të pandërprerë për hotelin gjatë gjithë vitit, duke reduktuar shpenzimet e energjisë me mbi 70%. Sistemi përfshin panele solare të avancuara dhe bateri me kapacitet të lartë për ruajtje energjie.', 'durres.jpg', 'Durres', '2025-07-20 08:21:20');

-- --------------------------------------------------------

--
-- Table structure for table `street_lights`
--

CREATE TABLE `street_lights` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `lat` decimal(10,8) NOT NULL,
  `lng` decimal(11,8) NOT NULL,
  `status` enum('on','off','fault') NOT NULL DEFAULT 'on',
  `battery` tinyint(3) UNSIGNED NOT NULL,
  `solar_power` decimal(5,2) NOT NULL,
  `energy_consumption` decimal(5,2) NOT NULL,
  `last_active` datetime NOT NULL,
  `maintenance` enum('Në kohë','Urgjente','Planifikuar') NOT NULL,
  `problem_description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `street_lights`
--

INSERT INTO `street_lights` (`id`, `name`, `address`, `lat`, `lng`, `status`, `battery`, `solar_power`, `energy_consumption`, `last_active`, `maintenance`, `problem_description`, `created_at`, `updated_at`) VALUES
(1, 'Shtylla Rr. Deshmoret 15', 'Elbasan, Rruga Deshmoret', 41.11250000, 20.08220000, 'on', 92, 4.50, 3.20, '2025-07-23 12:30:36', 'Në kohë', NULL, '2025-07-23 10:30:36', '2025-07-23 10:30:36');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `phone`, `password`, `role`, `created_at`) VALUES
(8, 'Esmerald Suparaku', 'elektroniksuparaku@gmail.com', '0692710558', '$2y$10$ATxkk1AvsGgOZdHE4rw8ou/bPakg9f3SrnXD4OSSii1L0Lq96ZTpm', 'admin', '2025-07-08 09:53:14'),
(9, 'Gentjan Bicaku', 'gentjan.bicaku@gmail.com', '0688089635', '$2y$10$G4fV.b7THyPdupo0CK31.u2GolsgAlxMnuJe2KGzZg8IwzZHGizo.', 'admin', '2025-07-08 10:01:41'),
(10, 'Juljan Kasapi', 'juljankasapi@gmail.com', '0698810796', '$2y$10$WbYssQxVXRFcSufXVtm.R.bCrVlb6AiE1C0CypYYKxXggMqXY0XoK', 'user', '2025-07-08 16:00:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message_replies`
--
ALTER TABLE `message_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `message_id` (`message_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `street_lights`
--
ALTER TABLE `street_lights`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `message_replies`
--
ALTER TABLE `message_replies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `street_lights`
--
ALTER TABLE `street_lights`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `message_replies`
--
ALTER TABLE `message_replies`
  ADD CONSTRAINT `message_replies_ibfk_1` FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
