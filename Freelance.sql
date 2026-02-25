-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Фев 25 2026 г., 14:09
-- Версия сервера: 8.0.30
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `Freelance`
--

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `icon` varchar(50) DEFAULT 'bi-list'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `icon`) VALUES
(1, 'Веб-розробка', 'bi-code-slash'),
(2, 'Дизайн та Графіка', 'bi-palette'),
(3, 'Копірайтинг', 'bi-pen'),
(4, 'SEO та Маркетинг', 'bi-graph-up-arrow'),
(5, 'Мобільна розробка', 'bi-phone');

-- --------------------------------------------------------

--
-- Структура таблицы `projects`
--

CREATE TABLE `projects` (
  `id` int NOT NULL,
  `client_id` int NOT NULL,
  `category_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `budget` decimal(10,2) NOT NULL,
  `status` enum('open','in_progress','completed','closed') DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `freelancer_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `projects`
--

INSERT INTO `projects` (`id`, `client_id`, `category_id`, `title`, `description`, `budget`, `status`, `created_at`, `freelancer_id`) VALUES
(4, 3, 3, '432523', '53245', '2345.00', 'completed', '2026-02-24 14:26:26', 2),
(5, 3, 4, '4', '4', '3000.00', 'completed', '2026-02-24 21:34:14', 2),
(6, 3, 3, '231', '142', '12414.00', 'completed', '2026-02-24 21:36:14', 2),
(7, 4, 1, 'Курсова', '4153423523', '7001.00', 'completed', '2026-02-25 10:15:18', 2),
(8, 4, 1, 'wertwert', 'trewtewtwer', '45212.00', 'in_progress', '2026-02-25 10:41:01', 2),
(9, 4, 1, 'test-case3', 'rwasgg', '2643254.00', 'open', '2026-02-25 10:42:47', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `proposals`
--

CREATE TABLE `proposals` (
  `id` int NOT NULL,
  `project_id` int NOT NULL,
  `freelancer_id` int NOT NULL,
  `cover_letter` text,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `proposals`
--

INSERT INTO `proposals` (`id`, `project_id`, `freelancer_id`, `cover_letter`, `price`, `created_at`) VALUES
(1, 4, 2, 'уіпіавп', '5000.00', '2026-02-24 20:47:39'),
(2, 4, 2, '1342141', '413.00', '2026-02-24 21:05:31'),
(3, 7, 2, 'діавпдіпва', '758576.00', '2026-02-25 10:35:29'),
(4, 9, 2, 'test-case 3', '4532532.00', '2026-02-25 10:43:33');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('client','freelancer') NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `avatar`, `created_at`) VALUES
(1, 'Дмитро Гнинюк', 'user1@gmail.com', '$2y$10$4OaZo1HvmvpC1CYo.GkKqe2e33kGDgls2gXXrfCLOMKCUG/.TMw/y', 'client', '', '2026-02-24 10:47:24'),
(2, 'Дмитро Гнинюк', 'user2@gmail.com', '$2y$10$sJ0w3PxVMcXRMoQRAPLUMumWPuN1V4jvfDF/HtjIj.UHrSmDo9WN2', 'freelancer', '', '2026-02-24 13:16:33'),
(3, 'Дмитро Гнинюк', 'user3@gmail.com', '$2y$10$JYg/PufKKwuBzykjuNlcF.SUMIobi1ku8LyA23D8b3Z/iLdzU3D4u', 'client', '', '2026-02-24 13:20:08'),
(4, 'Лігута Дмитро', 'user4@gmail.com', '$2y$10$4bEsfTcSyPo6Mc9B09UYNuSI8iAaqQVRU35Eu57sBiU/RlZUzZ50y', 'client', '', '2026-02-25 10:13:11');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Индексы таблицы `proposals`
--
ALTER TABLE `proposals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`),
  ADD KEY `freelancer_id` (`freelancer_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `proposals`
--
ALTER TABLE `proposals`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `projects_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Ограничения внешнего ключа таблицы `proposals`
--
ALTER TABLE `proposals`
  ADD CONSTRAINT `proposals_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `proposals_ibfk_2` FOREIGN KEY (`freelancer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
