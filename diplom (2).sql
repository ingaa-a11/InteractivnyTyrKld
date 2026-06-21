-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Июн 22 2026 г., 01:08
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
-- База данных: `diplom`
--

-- --------------------------------------------------------

--
-- Структура таблицы `creature_views`
--

CREATE TABLE `creature_views` (
  `id` int NOT NULL,
  `creature_name` varchar(255) DEFAULT NULL,
  `views` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `creature_views`
--

INSERT INTO `creature_views` (`id`, `creature_name`, `views`) VALUES
(1, 'Пиранья', 21),
(2, 'Арапайма', 5),
(3, 'Чёрный квадрат', 25),
(4, 'Дети, бегущие от грозы', 10),
(25, 'Буря', 5),
(47, 'Принцесса Бурунди', 3),
(48, 'Королевский ложнохромис', 2);

-- --------------------------------------------------------

--
-- Структура таблицы `page_time`
--

CREATE TABLE `page_time` (
  `id` int NOT NULL,
  `page_name` varchar(255) DEFAULT NULL,
  `seconds_spent` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `page_time`
--

INSERT INTO `page_time` (`id`, `page_name`, `seconds_spent`) VALUES
(1, 'page5', 6),
(2, 'page4', 9),
(3, 'page5', 17),
(4, 'page4', 72),
(5, 'page5', 384),
(6, 'page5', 210),
(7, 'page5', 124),
(8, 'page5', 1298),
(9, 'page5', 66),
(10, 'page5', 51),
(11, 'page5', 442),
(12, 'page4', 184),
(13, 'page5', 99),
(14, 'page4', 8),
(15, 'page5', 44),
(16, 'page5', 247),
(17, 'page5', 412),
(18, 'page5', 173),
(19, 'page5', 61),
(20, 'page5', 86),
(21, 'page5', 15),
(22, 'page5', 69),
(23, 'page4', 1341),
(24, 'page5', 209),
(25, 'page4', 92),
(26, 'page4', 19),
(27, 'page4', 20),
(28, 'page4', 39),
(29, 'page4', 12),
(30, 'page4', 8),
(31, 'page4', 122),
(32, 'page4', 112),
(33, 'page5', 1348),
(34, 'page5', 16),
(35, 'page5', 122),
(36, 'page5', 8),
(37, 'page4', 17),
(38, 'page5', 57),
(39, 'page4', 21),
(40, 'page4', 34),
(41, 'page5', 21),
(42, 'page4', 46),
(43, 'page5', 47),
(44, 'page4', 104),
(45, 'page4', 6),
(46, 'page5', 3),
(47, 'page4', 220),
(48, 'page4', 41),
(49, 'page5', 32),
(50, 'page5', 2),
(51, 'page4', 25),
(52, 'page5', 22);

-- --------------------------------------------------------

--
-- Структура таблицы `quiz_questions`
--

CREATE TABLE `quiz_questions` (
  `id` int NOT NULL,
  `page` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `question` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `correct_answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `wrong_answers` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `quiz_questions`
--

INSERT INTO `quiz_questions` (`id`, `page`, `item_name`, `question`, `correct_answer`, `wrong_answers`, `updated_at`) VALUES
(1, 'page5', 'Чёрный квадрат', 'Что символизирует «Чёрный квадрат» Малевича?', 'Начало нового искусства (супрематизм)', '[\"Траур по классическому искусству\"]', '2026-05-18 16:17:21'),
(9, 'page5', 'Дети, бегущие от грозы', 'Что происходит на картине?', 'Дети убегают от грозы', '[\"Дети играют в лесу\"]', '2026-05-18 16:46:29'),
(12, 'page5', 'Буря', 'Какое настроение преобладает на картине?', 'Драматизм и мощь природы', '[\"Спокойствие морского пейзажа\"]', '2026-05-18 16:20:08');

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `review` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `reviews`
--

INSERT INTO `reviews` (`id`, `username`, `review`, `created_at`) VALUES
(42, 'inna', 'После прохождения вашего сайта заинтересовалась посещением наших музеев!', '2026-06-21 13:12:51');

-- --------------------------------------------------------

--
-- Структура таблицы `site_stats`
--

CREATE TABLE `site_stats` (
  `id` int NOT NULL,
  `page_name` varchar(255) DEFAULT NULL,
  `visits` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `site_stats`
--

INSERT INTO `site_stats` (`id`, `page_name`, `visits`) VALUES
(1, 'page5', 33),
(2, 'page4', 23);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'user',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(5, 'admin', '123', 'admin', '2026-05-14 23:42:36'),
(27, 'lina', '123456i', 'user', '2026-06-21 17:21:08'),
(28, 'vanya', '123456i', 'user', '2026-06-21 17:28:38'),
(29, 'innga', '123456i', 'user', '2026-06-21 23:46:22'),
(30, 'mari', '123456i', 'user', '2026-06-22 00:06:39');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `creature_views`
--
ALTER TABLE `creature_views`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `creature_name` (`creature_name`);

--
-- Индексы таблицы `page_time`
--
ALTER TABLE `page_time`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_page_item` (`page`,`item_name`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `site_stats`
--
ALTER TABLE `site_stats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_name` (`page_name`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `creature_views`
--
ALTER TABLE `creature_views`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT для таблицы `page_time`
--
ALTER TABLE `page_time`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT для таблицы `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT для таблицы `site_stats`
--
ALTER TABLE `site_stats`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
