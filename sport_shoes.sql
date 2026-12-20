-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 01:31 AM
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
-- Database: `sport_shoes`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(60) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `size` varchar(20) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `description` varchar(150) NOT NULL,
  `glyph` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `glyph`) VALUES
(1, 'دویدن', 'برای ریتم‌های تازه', '↗'),
(2, 'تمرین', 'پایداری در هر تکرار', '⌁'),
(3, 'روزمره', 'راحتی از صبح تا شب', '◌'),
(4, 'طبیعت‌گردی', 'آماده راه‌های نرفته', '⌖');

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` int(10) UNSIGNED NOT NULL,
  `icon` varchar(10) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`id`, `icon`, `title`, `description`) VALUES
(1, '↗', 'ارسال سریع', 'ارسال به سراسر ایران'),
(2, '↺', 'بازگشت آسان', '۷ روز برای تصمیم بهتر'),
(3, '✓', 'اصالت کالا', 'انتخاب‌شده با دقت');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `subject` varchar(120) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `subject`, `message`) VALUES
(3, 'سید امیرحسین موسوی نژاد', 'amirhossein.moosavi.nezhod@gmail.com', '09335906638', 'پرسش درباره محصول', 'http://127.0.0.1:8080/index.phphttp://127.0.0.1:8080/index.phphttp://127.0.0.1:8080/index.phphttp://127.0.0.1:8080/index.phphttp://127.0.0.1:8080/index.php');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `total` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` varchar(40) NOT NULL DEFAULT '?? ?????? ?????'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `phone`, `total`, `status`) VALUES
(1, 1, 'امیر موسوی نژاد', '09121234567', 14660000, 'تأیید شد');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `price` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `size` varchar(20) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `name`, `price`, `quantity`, `size`) VALUES
(1, 1, 1, 'Velocity Pro 2', 4890000, 1, ''),
(2, 1, 2, 'Court Classic', 3650000, 1, ''),
(3, 1, 4, 'Trail Motion XT', 6120000, 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `slug` varchar(120) NOT NULL,
  `name` varchar(150) NOT NULL,
  `brand` varchar(80) NOT NULL,
  `category` varchar(80) NOT NULL,
  `price` int(10) UNSIGNED NOT NULL,
  `old_price` int(10) UNSIGNED DEFAULT NULL,
  `price_label` varchar(80) NOT NULL,
  `old_price_label` varchar(80) DEFAULT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `tag` varchar(80) DEFAULT NULL,
  `image` varchar(500) NOT NULL,
  `color` varchar(80) NOT NULL,
  `sizes` varchar(120) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `slug`, `name`, `brand`, `category`, `price`, `old_price`, `price_label`, `old_price_label`, `stock`, `tag`, `image`, `color`, `sizes`, `description`) VALUES
(1, 'velocity-pro', 'Velocity Pro 2', 'Nike', 'دویدن', 4890000, 5690000, '۴٬۸۹۰٬۰۰۰ تومان', '۵٬۶۹۰٬۰۰۰ تومان', 18, 'پرفروش', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=88', 'لیمویی / سفید', '39,40,41,42,43,44', 'کفش سبک و واکنش‌گرا برای تمرین‌های روزانه و مسیرهای طولانی. رویه مشبک تنفس‌پذیر و زیره فومی نرم، هر قدم را روان‌تر می‌کند.'),
(2, 'court-classic', 'Court Classic', 'Adidas', 'روزمره', 3650000, NULL, '۳٬۶۵۰٬۰۰۰ تومان', NULL, 12, 'تازه رسیده', 'https://images.unsplash.com/photo-1552346154-21d32810aba3?auto=format&fit=crop&w=900&q=88', 'قهوه‌ای', '40,41,42,43,44', 'سیلوئت کلاسیک با رویه چرمی نرم؛ مناسب استفاده روزانه، رفت‌وآمد شهری و استایل‌های ساده.'),
(3, 'air-dash', 'Air Dash 90', 'Nike', 'دویدن', 5290000, 5990000, '۵٬۲۹۰٬۰۰۰ تومان', '۵٬۹۹۰٬۰۰۰ تومان', 7, 'تخفیف ویژه', 'https://images.unsplash.com/photo-1495555961986-6d4c1ecb7be3?auto=format&fit=crop&w=900&q=88', 'مشکی', '39,40,41,42,43', 'ساختار سبک و زیره مقاوم برای دویدن شهری؛ طراحی جمع‌وجور و حمایت مناسب از پا.'),
(4, 'trail-motion', 'Trail Motion XT', 'Salomon', 'طبیعت‌گردی', 6120000, NULL, '۶٬۱۲۰٬۰۰۰ تومان', NULL, 9, 'موجود', 'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=900&q=88', 'سرمه‌ای', '40,41,42,43,44,45', 'چسبندگی مطمئن و محافظت بیشتر برای مسیرهای ناهموار؛ انتخابی قابل اعتماد برای طبیعت‌گردی.'),
(5, 'urban-flex', 'Urban Flex', 'Puma', 'روزمره', 3190000, 3790000, '۳٬۱۹۰٬۰۰۰ تومان', '۳٬۷۹۰٬۰۰۰ تومان', 23, 'پرفروش', 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=900&q=88', 'سفید', '38,39,40,41,42,43', 'راحتی تمام‌روز با فرم مینیمال و زیره منعطف؛ برای روزهای شلوغ و قدم‌زدن‌های طولانی.'),
(6, 'court-ace', 'Court Ace Indoor', 'Asics', 'تمرین', 4380000, NULL, '۴٬۳۸۰٬۰۰۰ تومان', NULL, 5, 'موجودی محدود', 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?auto=format&fit=crop&w=900&q=88', 'نارنجی / سفید', '39,40,41,42,43', 'پایداری جانبی و کف غیرلغزنده برای تمرین و بازی داخل سالن.'),
(7, 'stride-lite', 'Stride Lite', 'New Balance', 'دویدن', 4590000, NULL, '۴٬۵۹۰٬۰۰۰ تومان', NULL, 14, 'تازه رسیده', 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=900&q=88', 'سفید / طوسی', '39,40,41,42,43,44', 'ترکیب بالشتک‌گذاری نرم و پشتیبانی متعادل برای تمرین‌های منظم.'),
(8, 'street-low', 'Street Low Canvas', 'Converse', 'روزمره', 2780000, 3090000, '۲٬۷۸۰٬۰۰۰ تومان', '۳٬۰۹۰٬۰۰۰ تومان', 0, 'ناموجود', 'https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?auto=format&fit=crop&w=900&q=88', 'سرمه‌ای', '39,40,41,42,43', 'کفش روزمره سبک با فرم آشنای خیابانی؛ مناسب ترکیب با استایل‌های کژوال.'),
(9, 'run-essentials', 'Run Essentials', '33', 'تمرین', 3420000, NULL, '3,420,000 تومان', NULL, 11, 'موجود', 'https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?auto=format&fit=crop&w=900&q=88', 'سفید', '38,39,40,41,42,43,44', 'کفشی کاربردی برای گرم‌کردن، تمرین سبک و استفاده روزمره.');

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `slider`
--

INSERT INTO `slider` (`id`, `product_id`) VALUES
(1, 1),
(2, 2),
(5, 8);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(60) NOT NULL,
  `phone` varchar(20) NOT NULL DEFAULT '',
  `password` varchar(255) NOT NULL,
  `image` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `phone`, `password`, `image`) VALUES
(1, 'امیر موسوی نژاد', 'amir', '09121234567', '123456', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80'),
(2, 'سارا احمدی', 'sara', '09127654321', '123456', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=300&q=80');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `features`
--
ALTER TABLE `features`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
