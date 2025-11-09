-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Июл 04 2025 г., 23:31
-- Версия сервера: 10.4.28-MariaDB
-- Версия PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `prakt`
--

-- --------------------------------------------------------

--
-- Структура таблицы `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `logo_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `brands`
--

INSERT INTO `brands` (`id`, `name`, `logo_url`) VALUES
(1, 'Audi', NULL),
(2, 'BMW', NULL),
(3, 'Mercedes', NULL),
(4, 'Volkswagen', NULL),
(5, 'Toyota', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `tuning_engine_id` int(11) DEFAULT NULL,
  `tuning_stage` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `tuning_engine_id`, `tuning_stage`, `quantity`) VALUES
(24, 5, 5, NULL, NULL, 1),
(25, 5, 4, NULL, NULL, 1),
(26, 5, 6, NULL, NULL, 1),
(50, 2, 9, NULL, NULL, 6);

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`) VALUES
(1, 'Двигатель', 'engine', 'Запчасти для двигателя', '2025-06-30 13:07:11'),
(2, 'Подвеска', 'suspension', 'Компоненты подвески', '2025-06-30 13:07:11'),
(3, 'Интерьер', 'interior', 'Элементы салона', '2025-06-30 13:07:11'),
(4, 'Впускная система', 'intake', 'Компоненты впускной системы', '2025-06-30 13:07:11');

-- --------------------------------------------------------

--
-- Структура таблицы `engines`
--

CREATE TABLE `engines` (
  `id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `engines`
--

INSERT INTO `engines` (`id`, `year_id`, `name`, `description`) VALUES
(1, 1, '2.0 TFSI 190 л.с.', NULL),
(2, 1, '3.0 TDI 245 л.с.', NULL),
(3, 2, '2.0 TFSI 249 л.с.', NULL),
(4, 3, '2.0 TDI 150 л.с.', NULL),
(5, 4, 'B48 2.0L 184 л.с.', NULL),
(6, 5, 'B47 2.0L 150 л.с.', NULL),
(7, 6, 'M274 2.0L 184 л.с.', NULL),
(8, 7, 'OM654 2.0L 194 л.с.', NULL),
(9, 8, '1.4 TSI 150 л.с.', NULL),
(10, 9, '2.0 TSI 190 л.с.', NULL),
(11, 10, '2AR-FE 2.5L 181 л.с.', NULL),
(12, 11, '2GR-FKS 3.5L 249 л.с.', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `feedback_requests`
--

CREATE TABLE `feedback_requests` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `car` varchar(100) NOT NULL,
  `work_type` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `status` enum('new','processed') DEFAULT 'new'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `feedback_requests`
--

INSERT INTO `feedback_requests` (`id`, `name`, `phone`, `car`, `work_type`, `created_at`, `status`) VALUES
(1, 'kirill', '123', '111', 'isa', '2025-07-01 15:51:39', 'new'),
(2, 'рар', '234243', 'аа', 'аа', '2025-07-01 16:11:50', 'new'),
(3, 'gsd', '5353', 'gfdsgfds', 'gaffes', '2025-07-01 16:20:35', 'new');

-- --------------------------------------------------------

--
-- Структура таблицы `models`
--

CREATE TABLE `models` (
  `id` int(11) NOT NULL,
  `brand_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `models`
--

INSERT INTO `models` (`id`, `brand_id`, `name`) VALUES
(1, 1, 'A4'),
(2, 1, 'A6'),
(3, 2, '3 Series'),
(4, 2, '5 Series'),
(5, 3, 'C-Class'),
(6, 3, 'E-Class'),
(7, 4, 'Golf'),
(8, 4, 'Passat'),
(9, 5, 'Camry'),
(10, 5, 'Corolla');

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `subtotal` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','completed','cancelled') DEFAULT 'pending',
  `is_paid` tinyint(1) DEFAULT 0,
  `payment_method` varchar(50) DEFAULT NULL,
  `cancel_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_date`, `subtotal`, `discount`, `total`, `status`, `is_paid`, `payment_method`, `cancel_reason`) VALUES
(22, 2, '2025-07-01 08:42:33', 0.00, 0.00, 35000.00, 'pending', 0, NULL, NULL),
(23, 2, '2025-07-01 09:20:25', 0.00, 0.00, 70000.00, 'pending', 0, NULL, NULL),
(24, 2, '2025-07-01 09:37:55', 0.00, 0.00, 90000.00, 'pending', 0, NULL, NULL),
(25, 2, '2025-07-01 10:30:00', 180000.00, 0.00, 180000.00, 'pending', 0, NULL, NULL),
(26, 2, '2025-07-01 10:30:18', 800000.00, 0.00, 800000.00, 'completed', 0, NULL, NULL),
(27, 2, '2025-07-01 10:35:21', 1160000.00, 25.00, 870000.00, 'completed', 0, NULL, NULL),
(29, 5, '2025-07-01 14:34:28', 1075000.00, 0.00, 1075000.00, 'completed', 0, NULL, NULL),
(30, 2, '2025-07-02 10:06:16', 332648.00, 30.00, 232853.60, 'pending', 0, NULL, NULL),
(31, 2, '2025-07-04 13:42:16', 65000.00, 30.00, 45500.00, 'pending', 0, NULL, NULL),
(32, 2, '2025-07-04 13:57:40', 225000.00, 30.00, 157500.00, 'pending', 0, NULL, NULL),
(33, 2, '2025-07-04 13:58:15', 60000.00, 30.00, 42000.00, 'pending', 0, NULL, NULL),
(34, 2, '2025-07-04 13:58:45', 35000.00, 30.00, 24500.00, 'pending', 0, NULL, NULL),
(36, 2, '2025-07-04 14:15:00', 55000.00, 30.00, 38500.00, 'pending', 0, NULL, NULL),
(37, 2, '2025-07-04 14:15:20', 75000.00, 30.00, 52500.00, 'pending', 0, NULL, NULL),
(38, 2, '2025-07-04 14:18:15', 30000.00, 30.00, 21000.00, 'pending', 0, NULL, NULL),
(39, 2, '2025-07-04 14:19:10', 45000.00, 30.00, 31500.00, 'pending', 0, NULL, NULL),
(40, 2, '2025-07-04 14:19:28', 145000.00, 30.00, 101500.00, 'pending', 0, NULL, NULL),
(41, 2, '2025-07-04 14:21:29', 30000.00, 30.00, 21000.00, 'pending', 0, NULL, NULL),
(42, 2, '2025-07-04 14:22:44', 95000.00, 30.00, 66500.00, 'pending', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `tuning_engine_id` int(11) DEFAULT NULL,
  `tuning_service_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `item_type` enum('product','tuning') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `tuning_engine_id`, `tuning_service_id`, `quantity`, `price`, `item_type`) VALUES
(1, 36, NULL, NULL, 12, 1, 55000.00, 'tuning'),
(2, 37, NULL, NULL, 3, 1, 45000.00, 'tuning'),
(3, 37, 9, NULL, NULL, 2, 15000.00, 'product'),
(4, 38, 9, NULL, NULL, 2, 15000.00, 'product'),
(5, 39, 9, NULL, NULL, 3, 15000.00, 'product'),
(6, 40, NULL, NULL, 12, 1, 55000.00, 'tuning'),
(7, 40, 9, NULL, NULL, 6, 15000.00, 'product'),
(8, 41, NULL, NULL, 11, 1, 30000.00, 'tuning'),
(9, 42, NULL, NULL, 9, 1, 50000.00, 'tuning'),
(10, 42, 9, NULL, NULL, 3, 15000.00, 'product');

-- --------------------------------------------------------

--
-- Структура таблицы `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `description`) VALUES
(1, 'manage_users', 'Управление пользователями'),
(2, 'manage_products', 'Управление товарами'),
(3, 'manage_orders', 'Управление заказами'),
(4, 'manage_tuning', 'Управление услугами тюнинга'),
(5, 'view_reports', 'Просмотр отчетов');

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image_url`, `category_id`, `quantity`, `is_active`, `created_at`) VALUES
(4, 'Диски', '....', 40000.00, 'images/photo_2025-06-24_11-00-36.jpg', 2, 0, 1, '2025-06-30 21:59:37'),
(5, 'Впуск 1.8 tfsi', '2.0 tfsi', 15000.00, 'images/s-l1600-1-2-8.jpg', 4, 0, 1, '2025-07-01 09:09:34'),
(6, 'койловер', 'eibach', 200000.00, 'images/brembo.png', 2, 1, 1, '2025-07-01 12:51:45'),
(7, 'Руль', '', 2000.00, 'images/brembo.png', 3, 4, 1, '2025-07-01 15:00:56'),
(8, 'geagfas', '', 324.00, 'images/brembo.png', NULL, 0, 1, '2025-07-02 05:18:54'),
(9, '1111', '', 15000.00, 'images/brembo.png', NULL, 3, 1, '2025-07-02 05:23:50');

-- --------------------------------------------------------

--
-- Структура таблицы `product_engine_compatibility`
--

CREATE TABLE `product_engine_compatibility` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `engine_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`) VALUES
(1, 'admin', 'Администратор системы'),
(2, 'manager', 'Менеджер магазина'),
(3, 'customer', 'Обычный пользователь');

-- --------------------------------------------------------

--
-- Структура таблицы `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(2, 2),
(2, 3),
(2, 4);

-- --------------------------------------------------------

--
-- Структура таблицы `tuning_services`
--

CREATE TABLE `tuning_services` (
  `id` int(11) NOT NULL,
  `engine_id` int(11) NOT NULL,
  `stage` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `power_before` int(11) NOT NULL,
  `power_after` int(11) NOT NULL,
  `torque_before` int(11) NOT NULL,
  `torque_after` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `tuning_services`
--

INSERT INTO `tuning_services` (`id`, `engine_id`, `stage`, `name`, `description`, `price`, `power_before`, `power_after`, `torque_before`, `torque_after`) VALUES
(1, 1, 1, 'Stage 1 Audi rs6', '...', 35000.00, 450, 600, 500, 720),
(2, 1, 1, 'Stage 1 ECU Tuning', 'Оптимизация работы ECU для увеличения мощности', 25000.00, 220, 290, 350, 420),
(3, 1, 2, 'Stage 2 ECU Tuning', 'Тюнинг ECU + доработка выхлопной системы', 45000.00, 220, 320, 350, 450),
(4, 1, 3, 'Stage 3 ECU Tuning', 'Полная доработка с турбокомпрессором', 85000.00, 220, 380, 350, 520),
(5, 2, 1, 'Stage 1 ECU Remap', 'Перепрошивка блока управления двигателем', 28000.00, 184, 250, 270, 350),
(6, 2, 2, 'Stage 2 Performance Pack', 'Тюнинг ECU + спортивный катализатор', 52000.00, 184, 280, 270, 400),
(7, 2, 3, 'Stage 3 Turbo Upgrade', 'Замена турбины и полная доработка', 92000.00, 184, 330, 270, 480),
(8, 3, 1, 'Stage 1 Software Tuning', 'Программное увеличение мощности', 27000.00, 190, 260, 320, 410),
(9, 3, 2, 'Stage 2 Full Tuning', 'Тюнинг с доработкой впуска и выпуска', 50000.00, 190, 300, 320, 450),
(10, 3, 3, 'Stage 3 Turbo Kit', 'Установка большого турбокомпрессора', 95000.00, 190, 360, 320, 520),
(11, 4, 1, 'Stage 1 ECU Optimization', 'Оптимизация работы двигателя', 30000.00, 184, 240, 300, 380),
(12, 4, 2, 'Stage 2 Performance Set', 'Комплексный тюнинг двигателя', 55000.00, 184, 270, 300, 420),
(13, 4, 3, 'Stage 3 Turbo Upgrade', 'Модернизация турбо системы', 100000.00, 184, 320, 300, 480),
(14, 5, 1, 'Stage 1 ECU Tune', 'Базовый тюнинг ECU', 35000.00, 340, 400, 500, 580),
(15, 5, 2, 'Stage 2 Power Kit', 'Тюнинг с доработкой топливной системы', 65000.00, 340, 450, 500, 650),
(16, 5, 3, 'Stage 3 Full Upgrade', 'Полная доработка с заменой турбины', 120000.00, 340, 550, 500, 750);

-- --------------------------------------------------------

--
-- Структура таблицы `tuning_stage`
--

CREATE TABLE `tuning_stage` (
  `id` int(11) NOT NULL,
  `engine_id` int(11) NOT NULL,
  `stage` int(11) NOT NULL,
  `power_before` int(11) NOT NULL,
  `power_after` int(11) NOT NULL,
  `torque_before` int(11) NOT NULL,
  `torque_after` int(11) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `graph_image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `tuning_stage`
--

INSERT INTO `tuning_stage` (`id`, `engine_id`, `stage`, `power_before`, `power_after`, `torque_before`, `torque_after`, `price`, `description`, `graph_image`) VALUES
(2, 4, 1, 150, 180, 200, 260, 35000.00, '...', 'engine1_stage1.png'),
(3, 10, 2, 190, 320, 400, 600, 40000.00, '....', '');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `club` varchar(100) NOT NULL,
  `role_id` int(11) DEFAULT 3,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `name`, `club`, `role_id`, `created_at`) VALUES
(1, 'user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Иван Иванов', '', 3, '2025-06-30 19:50:12'),
(2, 'Kirill', '$2y$10$pxTNuRBPD659guPbmKiXpO9b0w9ht4xd2DHd02MZy9M85/kxCPumW', 'Kirill', 'seat', 1, '2025-06-30 19:52:49'),
(3, 'admin', '$2y$10$vaI/CQ6Muu0ZxcKzjziYS.rsbHQ0zJtPB6yHLNrJqx5dAnGVEDH52', '-', '-', 1, '2025-07-01 10:52:58'),
(5, 'Chchenet', '$2y$10$dDF9V8rlD5LUtBuPPEaGMOBr3ZYt531f9qSZVNsOPkFlCGRnIvZmu', 'Kirill', 'seakta', 3, '2025-07-01 12:42:55'),
(6, 'tech', '$2y$10$XtIoPEVBy/IZlJNKoy5/GeuTg7DQVqQSD0fz6/JFC8XnLmXaGqPjy', 'kir', '2', 3, '2025-07-02 06:29:21');

-- --------------------------------------------------------

--
-- Структура таблицы `user_cars`
--

CREATE TABLE `user_cars` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `brand_id` int(11) NOT NULL,
  `model_id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `engine_id` int(11) NOT NULL,
  `plate` varchar(20) NOT NULL,
  `image_url` varchar(255) DEFAULT 'images/default-car.jpg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `user_cars`
--

INSERT INTO `user_cars` (`id`, `user_id`, `brand_id`, `model_id`, `year_id`, `engine_id`, `plate`, `image_url`, `created_at`) VALUES
(2, 3, 1, 2, 1, 1, '1', 'images/default-car.jpg', '2025-06-30 19:46:00'),
(9, 2, 1, 1, 3, 4, 'С817ЕР799', 'images/default-car.jpg', '2025-07-04 20:15:01'),
(10, 2, 1, 1, 2, 3, '111', 'images/default-car.jpg', '2025-07-04 21:17:12'),
(11, 2, 2, 3, 7, 8, 'C777HT199', 'images/default-car.jpg', '2025-07-04 21:24:54');

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `user_cars_view`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `user_cars_view` (
`id` int(11)
,`user_id` int(11)
,`plate` varchar(20)
,`image_url` varchar(255)
,`brand_name` varchar(50)
,`model_name` varchar(50)
,`production_year` int(11)
,`engine_name` varchar(100)
,`engine_id` int(11)
);

-- --------------------------------------------------------

--
-- Структура таблицы `user_discounts`
--

CREATE TABLE `user_discounts` (
  `user_id` int(11) NOT NULL,
  `total_spent` decimal(15,2) DEFAULT 0.00,
  `current_discount` decimal(5,2) DEFAULT 0.00,
  `next_threshold` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `user_discounts`
--

INSERT INTO `user_discounts` (`user_id`, `total_spent`, `current_discount`, `next_threshold`) VALUES
(2, 1670000.00, 30.00, 5000000.00),
(5, 1075000.00, 25.00, 1500000.00);

-- --------------------------------------------------------

--
-- Структура таблицы `years`
--

CREATE TABLE `years` (
  `id` int(11) NOT NULL,
  `model_id` int(11) NOT NULL,
  `year` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `years`
--

INSERT INTO `years` (`id`, `model_id`, `year`) VALUES
(1, 1, 2015),
(2, 1, 2018),
(3, 1, 2020),
(4, 2, 2016),
(5, 2, 2019),
(6, 3, 2017),
(7, 3, 2020),
(8, 4, 2018),
(9, 4, 2021),
(10, 5, 2019),
(11, 5, 2022),
(12, 6, 2016),
(13, 6, 2020),
(14, 7, 2017),
(15, 7, 2021),
(16, 8, 2018),
(17, 8, 2022),
(18, 9, 2019),
(19, 9, 2023),
(20, 10, 2020),
(21, 10, 2023);

-- --------------------------------------------------------

--
-- Структура для представления `user_cars_view`
--
DROP TABLE IF EXISTS `user_cars_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `user_cars_view`  AS SELECT `uc`.`id` AS `id`, `uc`.`user_id` AS `user_id`, `uc`.`plate` AS `plate`, `uc`.`image_url` AS `image_url`, `b`.`name` AS `brand_name`, `m`.`name` AS `model_name`, `y`.`year` AS `production_year`, `e`.`name` AS `engine_name`, `e`.`id` AS `engine_id` FROM ((((`user_cars` `uc` join `brands` `b` on(`uc`.`brand_id` = `b`.`id`)) join `models` `m` on(`uc`.`model_id` = `m`.`id`)) join `years` `y` on(`uc`.`year_id` = `y`.`id`)) join `engines` `e` on(`uc`.`engine_id` = `e`.`id`)) ;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Индексы таблицы `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `tuning_engine_id` (`tuning_engine_id`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Индексы таблицы `engines`
--
ALTER TABLE `engines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `year_id` (`year_id`);

--
-- Индексы таблицы `feedback_requests`
--
ALTER TABLE `feedback_requests`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `models`
--
ALTER TABLE `models`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brand_id` (`brand_id`,`name`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `tuning_service_id` (`tuning_service_id`),
  ADD KEY `fk_order_items_engine` (`tuning_engine_id`);

--
-- Индексы таблицы `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Индексы таблицы `product_engine_compatibility`
--
ALTER TABLE `product_engine_compatibility`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_engine` (`product_id`,`engine_id`),
  ADD KEY `fk_pec_engine` (`engine_id`);

--
-- Индексы таблицы `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Индексы таблицы `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Индексы таблицы `tuning_services`
--
ALTER TABLE `tuning_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `engine_id` (`engine_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_users_role` (`role_id`);

--
-- Индексы таблицы `user_cars`
--
ALTER TABLE `user_cars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `brand_id` (`brand_id`),
  ADD KEY `model_id` (`model_id`),
  ADD KEY `year_id` (`year_id`),
  ADD KEY `engine_id` (`engine_id`),
  ADD KEY `idx_user_cars_user` (`user_id`);

--
-- Индексы таблицы `user_discounts`
--
ALTER TABLE `user_discounts`
  ADD PRIMARY KEY (`user_id`);

--
-- Индексы таблицы `years`
--
ALTER TABLE `years`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `model_id` (`model_id`,`year`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT для таблицы `engines`
--
ALTER TABLE `engines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `feedback_requests`
--
ALTER TABLE `feedback_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `models`
--
ALTER TABLE `models`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `product_engine_compatibility`
--
ALTER TABLE `product_engine_compatibility`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `tuning_services`
--
ALTER TABLE `tuning_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `user_cars`
--
ALTER TABLE `user_cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблицы `years`
--
ALTER TABLE `years`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `cart_ibfk_3` FOREIGN KEY (`tuning_engine_id`) REFERENCES `engines` (`id`);

--
-- Ограничения внешнего ключа таблицы `engines`
--
ALTER TABLE `engines`
  ADD CONSTRAINT `engines_ibfk_1` FOREIGN KEY (`year_id`) REFERENCES `years` (`id`);

--
-- Ограничения внешнего ключа таблицы `models`
--
ALTER TABLE `models`
  ADD CONSTRAINT `models_ibfk_1` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`);

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_engine` FOREIGN KEY (`tuning_engine_id`) REFERENCES `engines` (`id`),
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`tuning_service_id`) REFERENCES `tuning_services` (`id`);

--
-- Ограничения внешнего ключа таблицы `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Ограничения внешнего ключа таблицы `product_engine_compatibility`
--
ALTER TABLE `product_engine_compatibility`
  ADD CONSTRAINT `fk_pec_engine` FOREIGN KEY (`engine_id`) REFERENCES `engines` (`id`),
  ADD CONSTRAINT `fk_pec_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Ограничения внешнего ключа таблицы `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`);

--
-- Ограничения внешнего ключа таблицы `tuning_services`
--
ALTER TABLE `tuning_services`
  ADD CONSTRAINT `tuning_services_ibfk_1` FOREIGN KEY (`engine_id`) REFERENCES `engines` (`id`);

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Ограничения внешнего ключа таблицы `user_discounts`
--
ALTER TABLE `user_discounts`
  ADD CONSTRAINT `user_discounts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `years`
--
ALTER TABLE `years`
  ADD CONSTRAINT `years_ibfk_1` FOREIGN KEY (`model_id`) REFERENCES `models` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
