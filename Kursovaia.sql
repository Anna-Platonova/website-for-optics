-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0
-- Время создания: Апр 24 2026 г., 15:00
-- Версия сервера: 8.0.43
-- Версия PHP: 8.4.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `Kursovaia`
--

-- --------------------------------------------------------

--
-- Структура таблицы `callback_requests`
--

CREATE TABLE `callback_requests` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `phone` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `preferred_time` varchar(50) DEFAULT NULL,
  `comment` text,
  `status` enum('new','in_progress','completed','cancelled') DEFAULT 'new',
  `note` text,
  `processed_by` int DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `callback_requests`
--

INSERT INTO `callback_requests` (`id`, `user_id`, `phone`, `name`, `preferred_time`, `comment`, `status`, `note`, `processed_by`, `processed_at`, `created_at`, `updated_at`) VALUES
(1, 5, '+77777777777', 'Платонова Анна Александровна', '', 'ваши администраторы нагрубили мне и моему ребенку!!!! я хочу подать на вас в суд!!!!!', 'cancelled', 'неа, не хочу с этим разбираться)))', NULL, NULL, '2026-04-11 13:06:05', '2026-04-16 16:17:49');

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `sort_order` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `sort_order`, `created_at`) VALUES
(1, 'Очки', 'Солнцезащитные и корректирующие очки', 1, '2026-04-17 09:47:18'),
(2, 'Контактные линзы', 'Линзы разных типов и сроков ношения', 2, '2026-04-17 09:47:18'),
(3, 'Аксессуары', 'Средства по уходу за линзами и очками', 3, '2026-04-17 09:47:18'),
(4, 'Оправа', 'Оправы для очков', 4, '2026-04-17 09:47:18');

-- --------------------------------------------------------

--
-- Структура таблицы `company_info`
--

CREATE TABLE `company_info` (
  `id` int NOT NULL,
  `company_name` varchar(200) NOT NULL,
  `description` text,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `company_info`
--

INSERT INTO `company_info` (`id`, `company_name`, `description`, `address`, `phone`, `email`, `logo_path`) VALUES
(1, 'Оптика доктора Цветкова', 'Забота о вашем зрении с 1995 года. Профессиональный подбор очков и контактных линз. Современное оборудование. Опытные специалисты.', 'г. Орёл, ул. Комсомольская, д. 193', '+7 (4862) 72-31-14', 'DrZwetkoff@yandex.ru', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `favorites`
--

CREATE TABLE `favorites` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(1, 5, 4, '2026-04-18 04:52:20'),
(2, 13, 2, '2026-04-20 10:14:30');

-- --------------------------------------------------------

--
-- Структура таблицы `glavnaya1`
--

CREATE TABLE `glavnaya1` (
  `id` int NOT NULL,
  `about` text,
  `slides` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `glavnaya1`
--

INSERT INTO `glavnaya1` (`id`, `about`, `slides`) VALUES
(1, 'Добро пожаловать!', 'slider1.jpg'),
(2, 'В «Оптике доктора Цветкова» мы объединяем многолетний опыт и современные технологии для заботы о вашем зрении. Индивидуальный подбор очков, контактных линз и полная диагностика на современном оборудовании.', 'slider2.jpg'),
(3, 'Запишитесь на прием прямо сейчас или ознакомьтесь с нашим каталогом оправ.', 'slider3.jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--

CREATE TABLE `news` (
  `id_news` int NOT NULL,
  `name_News` varchar(255) NOT NULL,
  `short_News` text NOT NULL,
  `long_News` text NOT NULL,
  `pic_news` varchar(255) DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `is_active` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `news`
--

INSERT INTO `news` (`id_news`, `name_News`, `short_News`, `long_News`, `pic_news`, `published_at`, `is_active`) VALUES
(1, 'Скидка 20% на оправы', 'Только в апреле! Приходите на диагностику и получите скидку.', 'В честь весеннего сезона Оптика доктора Цветкова дарит всем клиентам скидку 20% на брендовые оправы при заказе линз.', 'news1.jpg', '2026-04-24 08:31:57', 1),
(2, 'Новые линзы из Европы', 'Поступление линз Zeiss. Немецкое качество теперь у нас.', 'Мы рады сообщить о новом поступлении высококачественных линз от компании Zeiss. Идеальная четкость и защита ваших глаз.', 'news2.jpg', '2026-04-24 08:31:57', 1),
(3, 'Скидка 20% на первые очки', 'Для новых клиентов при первом посещении.', 'Подробное описание акции...', NULL, '2026-04-24 08:34:35', 1),
(4, 'Тестовая новость', 'Краткое описание', 'Полное описание...', NULL, '2026-04-24 08:35:44', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `order_number` varchar(20) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('new','processing','shipped','delivered','cancelled') DEFAULT 'new',
  `shipping_address` text,
  `phone` varchar(20) DEFAULT NULL,
  `comment` text,
  `admin_note` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `total_amount`, `status`, `shipping_address`, `phone`, `comment`, `admin_note`, `created_at`) VALUES
(1, 5, 'ORD-20260417-2894', 20240.00, 'processing', 'ул. Пушкина д. 8', '+7 (777) 777-77-77', 'kzzz казахстан супер гуд', '', '2026-04-17 14:27:32'),
(2, 5, 'ORD-20260418-8803', 8150.00, 'new', 'ул. 8 Марта д. 8', '+8 (888) 888-88-88', 'Комментарий', NULL, '2026-04-18 04:53:08'),
(3, 13, 'ORD-20260420-9300', 1290.00, 'new', 'Московское шоссе д. 3', '88885554711', '', NULL, '2026-04-20 10:14:47'),
(4, 13, 'ORD-20260423-8224', 2990.00, 'new', 'Московское шоссе д. 3', '88885554711', '', NULL, '2026-04-23 15:54:55'),
(5, 13, 'ORD-20260423-2278', 2780.00, 'new', 'Московское шоссе д. 3', '88885554711', '', NULL, '2026-04-23 15:55:18'),
(6, 15, 'ORD-20260424-7329', 16150.00, 'new', 'ул. Ленина д. 4', '+7 (777) 777-77-89', '', NULL, '2026-04-24 11:34:58');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `price_at_moment` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`, `price_at_moment`) VALUES
(1, 1, 1, 'Солнцезащитные очки Polaroid', 1, 2990.00, 2990.00),
(2, 1, 3, 'Ежедневные линзы Acuvue', 1, 1290.00, 1290.00),
(3, 1, 7, 'Оправа Ray-Ban', 4, 3990.00, 3990.00),
(4, 2, 1, 'Солнцезащитные очки Polaroid', 1, 2990.00, 2990.00),
(5, 2, 3, 'Ежедневные линзы Acuvue', 4, 1290.00, 1290.00),
(6, 3, 3, 'Ежедневные линзы Acuvue', 1, 1290.00, 1290.00),
(7, 4, 1, 'Солнцезащитные очки Polaroid', 1, 2990.00, 2990.00),
(8, 5, 2, 'Очки для чтения', 1, 890.00, 890.00),
(9, 5, 4, 'Месячные линзы Air Optix', 1, 1890.00, 1890.00),
(10, 6, 2, 'Очки для чтения', 1, 890.00, 890.00),
(11, 6, 3, 'Ежедневные линзы Acuvue', 1, 1290.00, 1290.00),
(12, 6, 9, 'Спортивные очки Oakley', 2, 4990.00, 4990.00),
(13, 6, 10, 'Линзы Biotrue ONEday', 1, 3990.00, 3990.00);

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `stock` int DEFAULT '0',
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `old_price`, `stock`, `image`, `is_active`, `created_at`) VALUES
(1, 1, 'Солнцезащитные очки Polaroid', 'Поляризационные очки, защита от UV400, стильный дизайн', 2990.00, 3990.00, 12, 'polaroid.jpg', 1, '2026-04-17 09:47:27'),
(2, 1, 'Очки для чтения', 'Диоптрии +1.0 до +3.0, легкая оправа', 890.00, NULL, 28, 'reading.jpg', 1, '2026-04-17 09:47:27'),
(3, 2, 'Ежедневные линзы Acuvue', 'Упаковка 30 шт, удобные и комфортные', 1290.00, 1590.00, 43, 'acuvue.jpg', 1, '2026-04-17 09:47:27'),
(4, 2, 'Месячные линзы Air Optix', 'Упаковка 6 шт, дышащие линзы', 1890.00, NULL, 24, 'airoptix.jpg', 1, '2026-04-17 09:47:27'),
(5, 3, 'Раствор для линз ReNu', '120 мл, мультифункциональный раствор', 350.00, 450.00, 100, 'renu.jpg', 1, '2026-04-17 09:47:27'),
(6, 3, 'Футляр для линз', 'Универсальный футляр с пинцетом', 120.00, NULL, 200, 'case.jpg', 1, '2026-04-17 09:47:27'),
(7, 4, 'Оправа Ray-Ban', 'Металлическая оправа, классический стиль', 3990.00, 5990.00, 4, 'rayban.jpg', 1, '2026-04-17 09:47:27'),
(8, 4, 'Детская оправа', 'Гибкая оправа для детей, безопасные материалы', 1890.00, NULL, 12, 'kids.jpg', 1, '2026-04-17 09:47:27'),
(9, 1, 'Спортивные очки Oakley', 'Ударопрочные, для активного отдыха', 4990.00, 6990.00, 8, 'oakley.jpg', 1, '2026-04-17 19:27:49'),
(10, 2, 'Линзы Biotrue ONEday', 'Упаковка 90 шт, увлажняющие', 3990.00, NULL, 19, 'biotrue.jpg', 1, '2026-04-17 19:27:49'),
(11, 3, 'Салфетки для очков', '50 шт, микрофибра', 250.00, 350.00, 100, 'wipes.jpg', 1, '2026-04-17 19:27:49');

-- --------------------------------------------------------

--
-- Структура таблицы `site_users`
--

CREATE TABLE `site_users` (
  `id` int NOT NULL,
  `login` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `full_name` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `temp_password` varchar(255) DEFAULT NULL,
  `temp_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `site_users`
--

INSERT INTO `site_users` (`id`, `login`, `email`, `phone`, `address`, `full_name`, `password`, `role`, `created_at`, `last_login`, `reset_token`, `reset_expires`, `temp_password`, `temp_expires`) VALUES
(1, 'admin', 'admin@temp.local', NULL, NULL, NULL, '21232f297a57a5a743894a0e4a801fc3', 'admin', '2026-04-03 14:29:57', NULL, NULL, NULL, NULL, NULL),
(2, 'tartar_anna_2007', 'tartar_anna_2007@temp.local', NULL, NULL, NULL, '730eef9070b9a4ab7d7e463082bf88bd', 'user', '2026-04-03 15:10:18', NULL, NULL, NULL, NULL, NULL),
(4, 'dracoMalfoiYchishsiaBaletyPotter_milenial', 'dracoMalfoiYchishsiaBaletyPotter_milenial@temp.local', NULL, NULL, NULL, 'f2fed92b1830ded2f91bac2da4f21afd', 'user', '2026-04-03 15:15:49', NULL, NULL, NULL, NULL, NULL),
(5, 'admin1', '5165165416@gmail.com', '+7 (777) 777-77-77', 'ул. Пушкина д. 8', 'Платонова Анна Александровна', '0192023a7bbd73250516f069df18b500', 'user', '2026-04-11 09:35:34', NULL, '5436f1cca7ce85a99637d1b79bdb46c84c3e92a39504b7f655a162ccc064b6e9c357d9e967fd4508e705ab3e5cfb2fd39636', '2026-04-11 16:13:32', NULL, NULL),
(8, 'admin123', 'admin@optic.ru', NULL, NULL, NULL, '0192023a7bbd73250516f069df18b500', 'admin', '2026-04-12 16:41:26', NULL, NULL, NULL, NULL, NULL),
(9, 'testuser', 'test@test.ru', NULL, NULL, NULL, 'c33367701511b4f6020ec61ded352059', 'user', '2026-04-12 17:07:24', NULL, NULL, NULL, NULL, NULL),
(10, 'admin456', '456@gmail.com', '+7 (888) 888-88-88', NULL, 'Иванов Иван Саломонович', '1a145a23d6e47aadfe2063f1f951e691', 'admin', '2026-04-16 12:05:30', NULL, NULL, NULL, NULL, NULL),
(11, 'leno4ka', '147852@mail.ru', '+8 (999) 777-77-77', 'город Москва, ул. Березовая, д. 4', 'Рыбкина Елена Федоровна', '2fa64ec865851cd3ace8c161fa67e653', 'user', '2026-04-18 06:25:22', NULL, NULL, NULL, NULL, NULL),
(12, '123', '123@mail.ru', '57-57-57', '123', '123', '4297f44b13955235245b2497399d7a93', 'user', '2026-04-18 07:11:27', NULL, NULL, NULL, NULL, NULL),
(13, 'anna', 'anna@gmail.com', '88885554711', 'Московское шоссе д. 3', 'Платонова Анна Александровна', 'ef024b95dea866c1812c27ed23f73849', 'user', '2026-04-20 09:37:39', NULL, NULL, NULL, NULL, NULL),
(14, 'admin789', 'admin789@gmail.com', '57-57-57', NULL, 'admin789', 'c7753557b59d251571c55a79ef78ee4a', 'admin', '2026-04-21 15:08:17', NULL, NULL, NULL, NULL, NULL),
(15, 'alica', 'alica@gmail.com', '+7 (777) 777-77-89', 'ул. Ленина д. 4', 'Воронина Алиса Николаевна', '9f1419307b3b6a23a5b81c3bd7b04d63', 'user', '2026-04-23 15:13:00', NULL, 'aebd41b1ab38b36d01ee3324a26a33facbdecf6a0e371a4ca7fe27b0f991082a631f9e988bbcb7b77c3a47635c09edbe8578', '2026-04-23 19:16:03', '44d8436cf50079c940a7426df2f1d54b', '2026-04-23 18:43:39'),
(16, 'admin_anna', 'adm_anna@gmail.com', '+7 (777) 789-77-77', NULL, 'Фиалкова Анна Леонидовна', '5ad1a69463ec247f6af686b08ae7e3f5', 'admin', '2026-04-23 15:34:20', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `login` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `password`, `email`, `full_name`, `phone`, `role`, `created_at`, `last_login`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@optic.ru', 'Администратор', NULL, 'admin', '2026-04-24 08:42:44', NULL),
(2, 'user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user@optic.ru', 'Тестовый пользователь', NULL, 'user', '2026-04-24 08:42:44', NULL);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `callback_requests`
--
ALTER TABLE `callback_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_processed_by` (`processed_by`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `company_info`
--
ALTER TABLE `company_info`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_favorite` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `glavnaya1`
--
ALTER TABLE `glavnaya1`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id_news`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Индексы таблицы `site_users`
--
ALTER TABLE `site_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `callback_requests`
--
ALTER TABLE `callback_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `company_info`
--
ALTER TABLE `company_info`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `glavnaya1`
--
ALTER TABLE `glavnaya1`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `id_news` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблицы `site_users`
--
ALTER TABLE `site_users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `callback_requests`
--
ALTER TABLE `callback_requests`
  ADD CONSTRAINT `callback_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `site_users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `site_users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `site_users` (`id`);

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Ограничения внешнего ключа таблицы `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
