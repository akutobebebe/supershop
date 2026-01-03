-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Янв 03 2026 г., 13:13
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `course_supermarkets`
--

-- --------------------------------------------------------

--
-- Структура таблицы `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `position` varchar(50) DEFAULT 'Касир',
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT 15000.00,
  `store_id` int(11) DEFAULT NULL,
  `hire_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `employees`
--

INSERT INTO `employees` (`id`, `name`, `position`, `email`, `phone`, `salary`, `store_id`, `hire_date`) VALUES
(2, 'Іван Сидоренко', 'Касир', 'ivan@atb.ua', '+380631234567', 14500.00, NULL, '2023-05-20'),
(3, 'Марія Коваленко', 'Менеджер', 'maria@silpo.ua', '+380979876543', 22000.00, 2, '2022-11-01'),
(4, 'Олена Коваль', 'Адміністратор', NULL, '+380501112233', 25000.00, NULL, '2025-12-09'),
(5, 'Іван Бойко', 'Касир', NULL, '+380639998877', 14500.00, NULL, '2025-12-09'),
(6, 'Марк Горбань', 'Касир', 'gorban@gmail.com', '0986172345', 15000.00, 5, '2023-01-12'),
(8, 'Моспан Віталій', 'Адмін', '', '', 25000.00, 7, '2025-12-12');

-- --------------------------------------------------------

--
-- Структура таблицы `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `action_date` datetime DEFAULT current_timestamp(),
  `action_desc` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `logs`
--

INSERT INTO `logs` (`id`, `action_date`, `action_desc`) VALUES
(1, '2025-12-08 16:32:54', 'Додано товар: яблука [Код: 383874656521]'),
(2, '2025-12-08 16:35:11', 'Видалено товар: Банани (ID: 5)'),
(3, '2025-12-08 16:35:14', 'Видалено товар: Куряче філе (ID: 4)'),
(4, '2025-12-08 16:35:17', 'Видалено товар: Coca-Cola 1L (ID: 3)'),
(5, '2025-12-08 16:35:27', 'Видалено товар: Хліб Бородинський (ID: 2)'),
(6, '2025-12-08 16:35:31', 'Видалено товар: Молоко Яготинське 2.5% (ID: 1)'),
(7, '2025-12-08 16:35:59', 'Додано товар: Молоко [Код: 659639513051]'),
(8, '2025-12-08 16:36:24', 'Додано товар: Масло [Код: 585768564985]'),
(9, '2025-12-08 17:04:58', 'Додано товар: 43 [Код: 503657858095]'),
(10, '2025-12-08 17:05:05', 'Видалено товар: 43 (ID: 14)'),
(11, '2025-12-08 17:05:32', 'Додано товар: Кола [Код: 829231277889]'),
(12, '2025-12-08 17:06:22', 'Додано товар: Вода моршинська [Код: 692371834944]'),
(13, '2025-12-08 17:07:51', 'Видалено товар: яблука (ID: 11)'),
(14, '2025-12-08 17:08:01', 'Видалено товар: Вода моршинська (ID: 16)'),
(15, '2025-12-08 20:31:23', 'Додано товар: вц'),
(16, '2025-12-09 16:04:56', 'Додано магазин: Новус'),
(17, '2025-12-09 16:05:05', 'Видалено магазин ID: 4'),
(18, '2025-12-09 16:06:03', 'Додано магазин: Новус'),
(19, '2025-12-09 16:14:43', 'Додано постачальника: ТОВ \"Мега Дистриб\'юшн\"'),
(20, '2025-12-09 16:15:09', 'Додано постачальника: Фермерське господарство \"Зелений Лану\"'),
(21, '2025-12-09 16:15:28', 'Додано постачальника: М\'ясокомбінат \"Агро-Пром\"'),
(22, '2025-12-09 16:15:48', 'Додано постачальника: ТОВ \"Молочна Долина\"'),
(23, '2025-12-09 16:16:10', 'Додано постачальника: Кондитерська фабрика \"Насолода\"'),
(24, '2025-12-09 16:27:12', 'Додано товар: ц'),
(25, '2025-12-09 16:32:27', 'Додано адміна: admin1'),
(26, '2025-12-09 16:32:36', 'Додано адміна: admin2'),
(27, '2025-12-09 16:32:41', 'Додано адміна: admin3'),
(28, '2025-12-09 16:32:45', 'Додано адміна: admin4'),
(29, '2025-12-09 16:58:02', 'Оновлено запис (suppliers): ТОВ \"Мега Дистриб\'юшн\" (ID: 1)'),
(30, '2025-12-09 16:58:18', 'Оновлено запис (users): admin (ID: 1)'),
(31, '2025-12-09 16:58:29', 'Оновлено запис (stores): АТБ - Центр (ID: 1)'),
(32, '2025-12-09 17:00:20', 'Додано магазин: Рукавичка'),
(33, '2025-12-09 17:01:14', 'Видалено магазин: Рукавичка'),
(34, '2025-12-09 17:01:46', 'Додано товар: ауіуаіау'),
(35, '2025-12-09 17:12:52', 'Вхід в систему користувача: admin'),
(36, '2025-12-09 17:27:12', 'Додано товар: Булочка'),
(37, '2025-12-09 17:27:23', 'Вхід в систему користувача: admin'),
(38, '2025-12-09 17:38:43', 'Відредаговано товар: Молоко (ID: 12)'),
(39, '2025-12-09 17:38:51', 'Відредаговано товар: Молоко (ID: 12)'),
(40, '2025-12-09 17:38:58', 'Відредаговано товар: Масло 2.5 (ID: 13)'),
(41, '2025-12-09 17:49:24', 'Вхід в систему користувача: admin'),
(42, '2025-12-09 17:52:49', 'Відредаговано товар: Молоко (ID: 12)'),
(43, '2025-12-09 17:53:07', 'Оновлено запис (employees): Олена Петрівна (ID: 1)'),
(44, '2025-12-09 17:53:43', 'Оновлено запис (suppliers): ТОВ \"Мега Дистриб\'юшн\" (ID: 1)'),
(45, '2025-12-09 17:54:43', 'Вхід в систему користувача: admin3'),
(46, '2025-12-11 21:18:49', 'Вхід в систему користувача: admin'),
(47, '2025-12-11 21:19:47', 'Вхід в систему користувача: admin'),
(48, '2025-12-12 08:20:51', 'Найнято: Марк Горбань'),
(49, '2025-12-12 08:24:51', 'Вхід в систему користувача: admin'),
(50, '2025-12-12 08:27:37', 'Вхід в систему користувача: admin2'),
(51, '2025-12-12 08:32:43', 'Найнято: ац'),
(52, '2025-12-12 08:32:50', 'Звільнено працівника ID: 7'),
(53, '2025-12-12 09:05:42', 'Видалено товар ID: 17'),
(54, '2025-12-12 09:05:45', 'Видалено товар ID: 18'),
(55, '2025-12-12 09:05:59', 'Відредаговано товар: ауіуаіау (ID: 19)'),
(56, '2025-12-12 09:06:08', 'Відредаговано товар: Кола (ID: 15)'),
(57, '2025-12-12 09:06:13', 'Відредаговано товар: Булочка (ID: 20)'),
(58, '2025-12-12 10:06:41', 'Вхід в систему користувача: admin'),
(59, '2025-12-12 13:27:05', 'Видалено товар ID: 12'),
(60, '2025-12-12 13:27:39', 'Звільнено працівника ID: 1'),
(61, '2025-12-12 13:28:05', 'Найнято: Моспан Віталій'),
(62, '2025-12-12 13:28:37', 'Видалено магазин ID: 1'),
(63, '2025-12-15 22:19:11', 'Вхід в систему користувача: admin'),
(64, '2026-01-02 21:42:36', 'Вхід в систему користувача: admin'),
(65, '2026-01-02 23:14:36', 'Вхід в систему користувача: admin'),
(66, '2026-01-02 23:17:41', 'Вхід в систему користувача: admin');

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `store_id` int(11) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `status` enum('В наявності','Закінчується','Немає') DEFAULT 'В наявності',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `barcode` varchar(20) DEFAULT NULL,
  `old_price` decimal(10,2) DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `name`, `store_id`, `category`, `price`, `quantity`, `status`, `updated_at`, `barcode`, `old_price`, `image`, `supplier_id`, `employee_id`) VALUES
(13, 'Масло 2.5', 2, 'масло', 23.00, 4, 'В наявності', '2025-12-09 15:38:58', '585768564985', 0.00, NULL, 4, 3),
(15, 'Кола', 3, 'Вода', 44.00, 2, 'Закінчується', '2025-12-12 07:06:08', '829231277889', 0.00, NULL, 5, 2),
(20, 'Булочка', 5, 'Випічка', 43.00, 4242, 'В наявності', '2025-12-12 07:06:13', '2318376901', 0.00, NULL, 5, 4);

-- --------------------------------------------------------

--
-- Структура таблицы `stores`
--

CREATE TABLE `stores` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(50) DEFAULT 'Київ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `stores`
--

INSERT INTO `stores` (`id`, `name`, `address`, `city`) VALUES
(2, 'Сільпо - Сіті', 'пр. Свободи, 15', 'Київ'),
(3, 'Ашан', 'вул. Київська, 10', 'Київ'),
(5, 'Новус', 'вул.Князя ', 'Львів'),
(7, 'Рукавичка', 'вул. Промислова, 10', 'Одеса');

-- --------------------------------------------------------

--
-- Структура таблицы `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `phone`, `email`, `address`) VALUES
(1, 'ТОВ \"Мега Дистриб\'юшн\"', '+380441234567', 'office@megadist.ua', 'м. Київ, вул. Промислова, 10'),
(2, 'Фермерське господарство \"Зелений Лану\"', '+380975551122', 'sales@greenlan.com', 'Одеська обл., с. Дачне, вул. Польова, 55'),
(3, 'М\'ясокомбінат \"Агро-Пром\"', '+380509998877', 'order@agromeat.ua', 'м. Житомир, вул. Київська, 88'),
(4, 'ТОВ \"Молочна Долина\"', '+380631112233', 'info@milkvalley.ua', 'м. Полтава, пров. Молочний, 2'),
(5, 'Кондитерська фабрика \"Насолода\"', '+380322445566', 'bakery@nasoloda.lviv.ua', 'м. Львів, вул. Городоцька, 150');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$pJUToOsC7cXzLxZg68i4POYKcaAtdwt/mxtW8HIChYoA1bTC2ZzLG'),
(2, 'admin1', '$2y$10$VauygLaVZ.lsFVsc47DPKu0WDqwDQr2hFy32avEsMxUlfsGYq3HIq'),
(3, 'admin2', '$2y$10$pHrFi4aSSfeVoIJH1Id/ReNPKLfFswOpoH5pJLsHpdtHcgKM3m83a'),
(4, 'admin3', '$2y$10$3SeLBXZONZoqyH4dvokEC.1qA5qqlVJQ2vrAN4dRggEacR.2ElLF2'),
(5, 'admin4', '$2y$10$kmXPuBRGfPk460Lly/6VoedbBs6bGCfBrhfMriTR9KMjMf046P/W6');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_employees_store` (`store_id`);

--
-- Индексы таблицы `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_products_store` (`store_id`),
  ADD KEY `fk_products_supplier` (`supplier_id`),
  ADD KEY `fk_products_employee` (`employee_id`);

--
-- Индексы таблицы `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT для таблицы `stores`
--
ALTER TABLE `stores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `fk_employees_store` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_products_store` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_products_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
