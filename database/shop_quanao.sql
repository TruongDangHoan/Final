-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 17, 2025 at 11:40 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shop_quanao`
--

-- --------------------------------------------------------

--
-- Table structure for table `banner`
--

CREATE TABLE `banner` (
  `id` int NOT NULL,
  `title` varchar(200) NOT NULL,
  `type` enum('slider','collection','static') NOT NULL DEFAULT 'static',
  `image` varchar(500) NOT NULL,
  `link_url` varchar(500) DEFAULT NULL,
  `position` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `banner_title` varchar(200) DEFAULT NULL,
  `banner_subtitle` varchar(200) DEFAULT NULL,
  `banner_description` text,
  `button_text` varchar(100) DEFAULT NULL,
  `button_secondary_text` varchar(100) DEFAULT NULL,
  `button_secondary_url` varchar(500) DEFAULT NULL,
  `text_color` varchar(20) DEFAULT '#ffffff',
  `subtitle_color` varchar(20) DEFAULT '#d4af37',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banner`
--

INSERT INTO `banner` (`id`, `title`, `type`, `image`, `link_url`, `position`, `is_active`, `banner_title`, `banner_subtitle`, `banner_description`, `button_text`, `button_secondary_text`, `button_secondary_url`, `text_color`, `subtitle_color`, `created_at`, `updated_at`) VALUES
(1, 'Banner Luxury Fashion 1', 'slider', '1752470301_6874931d43da4.jpg', 'shop.php?id_category=1', 2, 1, 'Banner Title 1', 'Banner Subtitle 1', 'Banner Description 1', 'Button Text 1', 'Secondary Button Text 1', 'Secondary URL 1', '#ffffff', '#d4af37', '2025-07-08 22:34:16', '2025-07-14 05:18:21'),
(2, 'Banner Luxury Fashion 2', 'slider', '1752470370_68749362dd140.jpg', 'shop.php?id_category=3', 3, 1, 'Banner Title 2', 'Banner Subtitle 2', 'Banner Description 2', 'Button Text 2', 'Secondary Button Text 2', 'Secondary URL 2', '#ffffff', '#d4af37', '2025-07-08 22:34:16', '2025-07-14 05:19:30'),
(3, 'Collection Shorts Banner', 'collection', '1752471588_687498245be17.jpg', 'shop.php?id_category=3', 1, 1, 'Collection Shorts Banner Title', 'Collection Shorts Banner Subtitle', 'Collection Shorts Banner Description', 'Shorts Banner Button', 'Secondary Shorts Banner Button', 'Secondary Shorts Banner URL', '#ffffff', '#d4af37', '2025-07-08 22:34:16', '2025-07-14 05:39:48'),
(4, 'Collection Hoodie Banner', 'collection', '1752471658_6874986a1da43.png', 'shop.php?id_category=1', 2, 1, 'Collection Hoodie Banner Title', 'Collection Hoodie Banner Subtitle', 'Collection Hoodie Banner Description', 'Hoodie Banner Button', 'Secondary Hoodie Banner Button', 'Secondary Hoodie Banner URL', '#ffffff', '#d4af37', '2025-07-08 22:34:16', '2025-07-14 05:40:58'),
(5, 'Collection T-shirt Banner', 'collection', '1752471369_68749749bb7b7.jpg', 'shop.php?id_category=2', 3, 1, 'Collection T-shirt Banner Title', 'Collection T-shirt Banner Subtitle', 'Collection T-shirt Banner Description', 'T-shirt Banner Button', 'Secondary T-shirt Banner Button', 'Secondary T-shirt Banner URL', '#ffffff', '#d4af37', '2025-07-08 22:34:16', '2025-07-14 05:36:09'),
(6, 'Collection Trousers Banner 1', 'collection', '1752486368_6874d1e0abb05.jpg', 'shop.php?id_category=2', 4, 1, 'Collection Trousers Banner 1 Title', 'Collection Trousers Banner 1 Subtitle', 'Collection Trousers Banner 1 Description', 'Trousers Banner 1 Button', 'Secondary Trousers Banner 1 Button', 'Secondary Trousers Banner 1 URL', '#ffffff', '#d4af37', '2025-07-08 22:34:16', '2025-07-14 09:46:08'),
(7, 'Collection Trousers Banner 2', 'collection', '1752486647_6874d2f7a72b0.png', 'shop.php?id_category=4', 5, 1, 'Collection Trousers Banner 2 Title', 'Collection Trousers Banner 2 Subtitle', 'Collection Trousers Banner 2 Description', 'Trousers Banner 2 Button', 'Secondary Trousers Banner 2 Button', 'Secondary Trousers Banner 2 URL', '#ffffff', '#d4af37', '2025-07-08 22:34:16', '2025-07-14 09:50:47'),
(8, 'Spring of the Y Banner', 'static', '1752469398_68748f964589e.jpg', 'shop.php?id_category=2', 1, 1, 'Spring of the Y Banner Title', 'Spring of the Y Banner Subtitle', 'Spring of the Y Banner Description', 'Spring Banner Button', 'Secondary Spring Banner Button', 'Secondary Spring Banner URL', '#ffffff', '#d4af37', '2025-07-08 22:34:16', '2025-07-14 05:03:18'),
(9, 'Liliwyun Collection Banner', 'static', '1752469688_687490b82666b.png', 'shop.php?id_category=3', 2, 1, 'Liliwyun Collection Banner Title', 'Liliwyun Collection Banner Subtitle', 'Liliwyun Collection Banner Description', 'Collection Banner Button', 'Secondary Collection Banner Button', 'Secondary Collection Banner URL', '#ffffff', '#d4af37', '2025-07-08 22:34:16', '2025-07-14 05:08:08'),
(10, 'Sale Off Banner', 'static', '1752468528_68748c30289d4.jpg', 'signup.php', 3, 1, '', '', '', 'Sign Up Button', 'Secondary Sign Up Button', 'Secondary Sign Up URL', '#ffffff', '#d4af37', '2025-07-08 22:34:16', '2025-07-14 04:48:48'),
(13, 'Test SP', 'collection', '1752486727_6874d34764a02.png', '', 6, 1, 'Test SP Title', 'Test SP Subtitle', 'Test SP Description', 'Test SP Button', 'Secondary Test SP Button', 'Secondary Test SP URL', '#ffffff', '#d4af37', '2025-07-09 09:17:25', '2025-07-14 09:52:07'),
(14, 'Chỉ hôm nay', 'slider', '1752468359_68748b875aa52.png', 'shop.php?id_category=3', 1, 1, 'Phong cách mới', 'LUXEAURA FASHION', 'giá cực ưu đãi!', 'mua ngay', '', '', '#ffffff', '#d4af37', '2025-07-14 04:29:57', '2025-07-14 04:46:31');

-- --------------------------------------------------------

--
-- Table structure for table `blog`
--

CREATE TABLE `blog` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text,
  `content` longtext NOT NULL,
  `featured_image` varchar(500) DEFAULT NULL,
  `gallery_images` text,
  `author_id` int DEFAULT NULL,
  `author_name` varchar(100) DEFAULT NULL,
  `status` enum('draft','published','archived') DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `view_count` int DEFAULT '0',
  `is_featured` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `gallery_images`, `author_id`, `author_name`, `status`, `published_at`, `meta_title`, `meta_description`, `meta_keywords`, `view_count`, `is_featured`, `created_at`, `updated_at`) VALUES
(9, 'Xu hướng thời trang nam 2024: Những điểm nhấn không thể bỏ qua', 'xu-huong-thoi-trang-nam-2024', 'Khám phá những xu hướng thời trang nam nổi bật nhất năm 2024, từ phong cách streetwear đến những bộ vest thanh lịch.', '<h2>Xu hướng thời trang nam 2024</h2><p>Năm 2024 đánh dấu sự trở lại mạnh mẽ của những phong cách thời trang nam cổ điển kết hợp với những yếu tố hiện đại.</p>', 'images/Blog/Blog_1/new1.jpg', 'images/Blog/Blog_1/ảnh1.1.png,images/Blog/Blog_1/ảnh2.2.png', NULL, 'Nguyễn Văn An', 'published', '2024-01-15 10:00:00', 'Xu hướng thời trang nam 2024 - LuxeAura', 'Khám phá những xu hướng thời trang nam nổi bật nhất năm 2024', 'thời trang nam, xu hướng 2024, streetwear, luxury', 1253, 1, '2024-01-15 10:00:00', '2025-07-14 01:07:21'),
(10, '7 Tips phối đồ với Varsity Jacket hoàn hảo', '7-tips-phoi-do-varsity-jacket', 'Varsity Jacket là item không thể thiếu trong tủ đồ nam. Hãy khám phá 7 cách phối đồ độc đáo với chiếc áo khoác này.', '<h2>7 Tips phối đồ với Varsity Jacket</h2><p>Varsity Jacket là một trong những item thời trang nam kinh điển, mang lại vẻ đẹp retro và phong cách.</p>', 'images/Blog/Blog_2/new2.jpg', 'images/Blog/Blog_2/ảnh1.1.png,images/Blog/Blog_2/ảnh2.2.png', NULL, 'Trần Thị Bình', 'published', '2024-01-10 14:30:00', '7 Tips phối đồ Varsity Jacket - LuxeAura', 'Khám phá 7 cách phối đồ độc đáo với Varsity Jacket', 'varsity jacket, phối đồ, thời trang nam, streetwear', 891, 1, '2024-01-10 14:30:00', '2025-07-12 23:34:01'),
(11, 'Hướng dẫn chọn size áo sơ mi nam chuẩn xác', 'huong-dan-chon-size-ao-so-mi-nam', 'Chọn size áo sơ mi đúng là yếu tố quan trọng để tạo nên phong cách hoàn hảo. Hãy tham khảo hướng dẫn chi tiết này.', '<h2>Hướng dẫn chọn size áo sơ mi nam chuẩn xác</h2><p>Áo sơ mi là item cơ bản trong tủ đồ nam, nhưng việc chọn size đúng không phải ai cũng biết.</p>', 'images/Blog/Blog_3/new3.jpg', 'images/Blog/Blog_3/ảnh1.png,images/Blog/Blog_3/ảnh2.png', NULL, 'Lê Văn Cường', 'published', '2024-01-08 09:15:00', 'Hướng dẫn chọn size áo sơ mi nam - LuxeAura', 'Hướng dẫn chi tiết cách chọn size áo sơ mi nam chuẩn xác', 'áo sơ mi, chọn size, thời trang nam, hướng dẫn', 757, 0, '2024-01-08 09:15:00', '2025-07-13 00:35:21'),
(12, 'Phong cách thời trang streetwear cho nam giới', 'phong-cach-thoi-trang-streetwear-nam', 'Streetwear không chỉ là xu hướng mà còn là phong cách sống. Khám phá cách tạo nên outfit streetwear hoàn hảo.', '<h2>Phong cách thời trang streetwear cho nam giới</h2><p>Streetwear đã trở thành một phong cách thời trang toàn cầu, kết hợp giữa sự thoải mái và phong cách.</p>', 'images/Blog/Blog_1/new1.jpg', 'images/Blog/Blog_1/ảnh4.4.png,images/Blog/Blog_1/ảnh5.5.png', NULL, 'Phạm Thị Dung', 'published', '2024-01-05 16:45:00', 'Phong cách thời trang streetwear cho nam - LuxeAura', 'Khám phá phong cách thời trang streetwear cho nam giới', 'streetwear, thời trang nam, phong cách, casual', 637, 0, '2024-01-05 16:45:00', '2025-07-12 23:35:03'),
(13, 'Cách bảo quản giày sneaker để luôn như mới', 'cach-bao-quan-giay-sneaker', 'Giày sneaker là khoản đầu tư đáng giá. Hãy học cách bảo quản để chúng luôn đẹp và bền lâu.', '<h2>Cách bảo quản giày sneaker để luôn như mới</h2><p>Giày sneaker không chỉ là phụ kiện thời trang mà còn là khoản đầu tư đáng giá.</p>', 'images/Blog/Blog_2/new3.jpg', 'images/Blog/Blog_2/ảnh5.5.png,images/Blog/Blog_2/ảnh6.6.png', 1, 'Hoàng Văn Em', 'published', '2024-01-03 11:20:00', 'Cách bảo quản giày sneaker - LuxeAura', 'Hướng dẫn chi tiết cách bảo quản giày sneaker để luôn đẹp và bền lâu', 'giày sneaker, bảo quản, làm sạch, chăm sóc', 447, 0, '2024-01-03 11:20:00', '2025-07-12 23:15:29');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `size` varchar(10) DEFAULT 'M',
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `size`, `added_at`) VALUES
(37, 1, 67, 1, 'XXXL', '2025-07-13 10:22:00');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Hoodie', '2021-07-07 11:50:15', '2022-11-06 15:07:28'),
(2, 'T-shirt', '2021-07-07 11:50:15', '2025-07-13 10:02:18'),
(3, 'Shorts', '2021-07-07 11:50:15', '2022-11-06 15:57:28'),
(4, 'Trousers', '2021-07-13 10:57:52', '2022-11-06 15:14:29');

-- --------------------------------------------------------

--
-- Table structure for table `collections`
--

CREATE TABLE `collections` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `collections`
--

INSERT INTO `collections` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'One Piece', '2023-12-26 18:08:52', '2023-12-26 18:08:52'),
(2, 'The Spring', '2023-12-26 18:08:52', '2023-12-26 18:08:52'),
(3, 'Liliwyun', '2023-12-26 18:08:52', '2023-12-26 18:08:52'),
(53, 'Everyday Essential', '2025-07-13 10:01:31', '2025-07-13 10:01:31'),
(54, 'Urban Sporty Collection', '2025-07-13 10:36:40', '2025-07-13 10:36:40'),
(55, 'Windproof Soul', '2025-07-13 15:29:38', '2025-07-13 15:29:38'),
(56, 'Wideframe', '2025-07-13 15:59:54', '2025-07-13 15:59:54');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int NOT NULL,
  `hoten` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `message_contact` varchar(255) NOT NULL,
  `id_user` int DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `hoten`, `email`, `message_contact`, `id_user`, `created_at`, `updated_at`) VALUES
(1, 'user', 'user@gmail.com', 'Tôi cần hỗ trợ', 2, '2023-12-27 22:39:08', '2023-12-27 22:39:08');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` varchar(200) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `order_date` datetime DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT 'vnpay',
  `payment_info_id` int DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT '0.00',
  `payment_status` varchar(50) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `id_user` int NOT NULL,
  `num` int NOT NULL,
  `size` varchar(10) DEFAULT 'M',
  `price` float NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_info`
--

CREATE TABLE `payment_info` (
  `id` int NOT NULL,
  `bank_name` varchar(100) NOT NULL,
  `account_number` varchar(50) NOT NULL,
  `account_holder` varchar(100) NOT NULL,
  `bank_branch` varchar(200) DEFAULT NULL,
  `qr_code_image` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_info`
--

INSERT INTO `payment_info` (`id`, `bank_name`, `account_number`, `account_holder`, `bank_branch`, `qr_code_image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Vietcombank', '1234567890', 'SHOP QUẦN ÁO', 'Chi nhánh TP.HCM', NULL, 1, '2025-07-13 02:29:02', '2025-07-13 02:29:02'),
(2, 'BIDV', '9876543210', 'SHOP QUẦN ÁO', 'Chi nhánh TP.HCM', NULL, 1, '2025-07-13 02:29:02', '2025-07-13 02:29:02'),
(3, 'Agribank', '1122334455', 'SHOP QUẦN ÁO', 'Chi nhánh TP.HCM', NULL, 0, '2025-07-13 02:29:02', '2025-07-13 02:29:02');

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` int NOT NULL,
  `method_code` varchar(20) NOT NULL,
  `method_name` varchar(100) NOT NULL,
  `description` text,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `method_code`, `method_name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'vnpay', 'VNPay', 'Thanh toan qua VNPay (The ATM, Visa, MasterCard)', 1, '2025-07-10 19:26:43', '2025-07-10 19:26:43'),
(2, 'cod', 'COD', 'Thanh toan khi nhan hang', 1, '2025-07-10 19:26:43', '2025-07-10 19:26:43'),
(3, 'bank', 'Bank Transfer', 'Chuyen khoan ngan hang', 1, '2025-07-10 19:26:43', '2025-07-10 19:26:43');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int NOT NULL,
  `title` varchar(200) NOT NULL,
  `price` float NOT NULL,
  `number` float NOT NULL,
  `thumbnail` varchar(500) NOT NULL,
  `thumbnail_1` varchar(500) NOT NULL,
  `thumbnail_2` varchar(500) NOT NULL,
  `thumbnail_3` varchar(500) NOT NULL,
  `thumbnail_4` varchar(500) NOT NULL,
  `thumbnail_5` varchar(500) NOT NULL,
  `content` longtext NOT NULL,
  `id_category` int NOT NULL,
  `id_sanpham` int NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `title`, `price`, `number`, `thumbnail`, `thumbnail_1`, `thumbnail_2`, `thumbnail_3`, `thumbnail_4`, `thumbnail_5`, `content`, `id_category`, `id_sanpham`, `created_at`, `updated_at`) VALUES
(4, 'DirtyCoins Don\'t Test Us Hoodie - Black', 648000, 20, 'uploads/p31.png', 'uploads/p32.png', 'uploads/p33.png', 'uploads/p36.png', 'uploads/p35.png', 'uploads/p34.png', 'Chất liệu nỉ cotton. Hình in thân trước và tay áo áp dụng công nghệ in kéo lụa thủ công. Bo cổ tay và bo thân trùng với màu vải tay áo và thân áo tương ứng. Tag vải riêng của BST được may trên túi phía trước.', 1, 2, '2022-10-30 21:59:06', '2022-10-30 21:59:06'),
(8, 'Shorts - Green', 450000, 15, 'uploads/p61.png', 'uploads/p62.png', 'uploads/p63.png', 'uploads/p64.png', 'uploads/p65.png', 'uploads/p66.png', 'Chất liệu vải sợi tổng hợp. Hình mặt trước quần và logo DirtyCoins áp dụng kĩ thuật in lụa, lưng thun, có túi hai bên. Túi quần sau có nắp kèm nút bấm. Logo DirtyCoins thêu trên túi.', 3, 2, '2022-10-31 12:43:18', '2022-10-31 12:43:18'),
(67, 'My Cat is a Social Media Influencer T-shirt - Multi Colors', 450000, 670, 'uploads/Sc0f0af5ee5ea46079a4f976eba83e053R.jpg', 'uploads/S9880e5e478be4acea9dcca8a4aed09ecg.jpg', 'uploads/S2f7efcf2b63e40f0a2eda6d4a58916cev.jpg', 'uploads/Sadd4025282654a6cae187b06f1e4dc91i.jpg', 'uploads/Sfaad7530205c4af4904c13c65943a944B.jpg', 'uploads/Scb5f189844d94cafa9e57f920585da0cu.jpg', 'Áo thun \"My Cat is a Social Media Influencer\" với thiết kế vui nhộn, in hình mèo dễ thương kèm các icon mạng xã hội. Chất liệu 100% cotton mềm mại, thoáng khí, phù hợp cho mọi lứa tuổi. Đường may chắc chắn, cổ áo thoải mái với cổ tròn. Có sẵn nhiều màu sắc: đỏ, xanh dương, đen, navy blue. Kích thước đa dạng từ S đến XXXL, tham khảo bảng size để chọn phù hợp. Sản phẩm lý tưởng cho những ai yêu thích mèo và phong cách casual hàng ngày. Công nghệ in kéo lụa thủ công đảm bảo hình ảnh sắc nét, không phai màu sau nhiều lần giặt. Tag vải riêng của bộ sưu tập được may ở cổ áo.', 2, 53, '2025-07-13 10:19:56', '2025-07-13 10:19:56'),
(68, 'Ngủ Giờ Hành Chính T-shirt - Multi Colors Fun Design', 420000, 530, 'uploads/vn-11134207-7ras8-mau07yhtcouv3b.jpg', 'uploads/vn-11134207-7ras8-mbl4xdg89d1g6c_tn.jpg', 'uploads/vn-11134207-7ra0g-m9nv1b0rifk458.jpg', 'uploads/vn-11134207-7ra0g-m9n7o8wruzic7d.jpg', 'uploads/vn-11134207-7ra0g-m9l8nygjfeis9b.jpg', 'uploads/Scb5f189844d94cafa9e57f920585da0cu.jpg', 'Áo thun \"Ngủ Giờ Hành Chính\" với thiết kế hài hước, in chữ màu sắc rực rỡ kèm hình con vật dễ thương ở mặt sau. Cụm từ vui nhộn mang tính meme Việt Nam, phù hợp cho phong cách casual hàng ngày. Chất liệu 100% cotton mềm mại, thoáng khí, không co rút sau giặt. Đường may chắc chắn, cổ áo tròn thoải mái. Có sẵn màu đen và trắng (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ S đến XXXL, tham khảo bảng size để chọn phù hợp. Sản phẩm lý tưởng cho những ai yêu thích sự vui vẻ, độc đáo trong thời trang. Công nghệ in kéo lụa thủ công đảm bảo chữ và hình sắc nét, không phai màu. Tag vải riêng của bộ sưu tập được may ở cổ áo.', 2, 53, '2025-07-13 10:26:16', '2025-07-13 10:26:16'),
(69, 'MẬP RÕ Fun Meme T-shirt - Black/White Colors', 399000, 320, 'uploads/vn-11134207-7ras8-mau0fflri3ep81_tn.jpg', 'uploads/vn-11134207-7ra0g-m8zjfl8h8m7i6d.jpg', 'uploads/vn-11134207-7ra0g-m9n8pxs48tj63c.jpg', 'uploads/vn-11134207-7ras8-mau0fflri3kc7c.jpg', 'uploads/vn-11134207-7ra0g-m9n8pxse9t8k14.jpg', 'uploads/Scb5f189844d94cafa9e57f920585da0cu.jpg', 'Áo thun \"MẬP RÕ\" với thiết kế meme hài hước kiểu Việt Nam, in chữ đa màu rực rỡ mặt trước kèm hình con vật dễ thương (có thể là heo hoặc nhân vật vui nhộn) ở mặt trước/sau. Cụm từ \"MẬP RÕ\" mang tính vui vẻ, phù hợp cho những ai yêu thích phong cách casual, streetwear hài hước. Chất liệu 100% cotton cao cấp, mềm mại, thoáng khí, không gây kích ứng da. Đường may chắc chắn, cổ áo tròn thoải mái, form dáng oversize nhẹ phù hợp cho cả nam và nữ. Có sẵn màu đen và trắng (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ S đến XXXL, tham khảo bảng size để chọn phù hợp. Sản phẩm lý tưởng cho outfit hàng ngày, đi chơi hoặc làm quà tặng vui nhộn. Công nghệ in kéo lụa thủ công đảm bảo chữ và hình sắc nét, bền màu sau nhiều lần giặt. Tag vải riêng của bộ sưu tập được may ở cổ áo.', 2, 53, '2025-07-13 10:29:41', '2025-07-13 10:29:41'),
(70, 'Frélance Kinh doanh tự do T-shirt - Black/White Fun Meme', 599000, 600, 'uploads/vn-11134207-7ras8-mbl4e531gehs31.jpg', 'uploads/vn-11134207-7ras8-mbl4e54fed4k68.jpg', 'uploads/vn-11134207-7ras8-mbl4e53lfl9c54.jpg', 'uploads/vn-11134207-7ras8-mbl698sqcn6o7b_tn.jpg', 'uploads/vn-11134207-7ras8-mbl4e53bfzlg2f.jpg', 'uploads/Scb5f189844d94cafa9e57f920585da0cu.jpg', 'Áo thun \"Frélance Kinh doanh tự do\" với thiết kế meme hài hước dành cho giới freelancer, in chữ đa màu rực rỡ mặt trước ám chỉ cuộc sống \"kinh doanh\" (kiếm tiền) nhưng vẫn chill. Thiết kế vui nhộn, phù hợp cho phong cách casual, streetwear hàng ngày. Chất liệu 100% cotton mềm mại, thoáng khí, không co rút sau giặt. Đường may chắc chắn, cổ áo tròn thoải mái, form dáng regular fit phù hợp cho cả nam và nữ. Có sẵn màu đen và trắng (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ S đến XXXL, tham khảo bảng size để chọn phù hợp. Sản phẩm lý tưởng cho dân văn phòng tự do, lập trình viên hoặc ai yêu thích sự hài hước Việt Nam. Công nghệ in kéo lụa thủ công đảm bảo chữ sắc nét, không phai màu. Tag vải riêng của bộ sưu tập được may ở cổ áo.', 2, 53, '2025-07-13 10:33:39', '2025-07-13 10:33:39'),
(71, 'V-GUE Sporty Drawstring Shorts - Multi Colors Casual', 299000, 280, 'uploads/vn-11134207-7r98o-llyfxry530f346_tn.jpg', 'uploads/vn-11134207-7qukw-ljwf9me5muus6e.jpg', 'uploads/vn-11134207-7qukw-ljwf9me67xdg59.jpg', 'uploads/vn-11134207-7r98o-llyfxry5ignzc6.jpg', 'uploads/vn-11134207-7r98o-llyfxry530m75f.jpg', 'uploads/qua-n-short.png', 'Quần shorts \"V-GUE\" với thiết kế thể thao casual, logo in nổi bật mặt trước, dây rút điều chỉnh eo tiện lợi. Phù hợp cho hoạt động gym, chạy bộ hoặc mặc hàng ngày. Chất liệu vải cotton pha polyester mềm mại, thoáng khí, co giãn tốt, không nhăn và nhanh khô. Túi hai bên sâu rộng, túi sau có khóa kéo an toàn. Đường may chắc chắn, form dáng regular fit thoải mái cho cả nam và nữ. Có sẵn nhiều màu: xám nhạt, xám đậm, đen (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ M đến 4XL, tham khảo bảng size để chọn phù hợp. Sản phẩm lý tưởng cho phong cách streetwear năng động, dễ phối với áo thun hoặc hoodie. Công nghệ in logo cao cấp đảm bảo không bong tróc sau nhiều lần giặt. Tag vải riêng của bộ sưu tập được may ở eo quần.', 3, 54, '2025-07-13 10:39:35', '2025-07-13 10:45:22'),
(72, 'Casual Drawstring Shorts - Multi Colors Comfort Fit', 429000, 500, 'uploads/vn-11134207-7ra0g-m9g0h5fvod5379.jpg', 'uploads/vn-11134207-7ra0g-m9g0h8hquxl3f3.jpg', 'uploads/vn-11134207-7ra0g-m9g0hbjcejrbe2_tn.jpg', 'uploads/vn-11134207-7ra0g-m9g0hf4n5c3rcb.jpg', 'uploads/vn-11134207-7ra0g-m9g0hhwt2r8u4a.jpg', 'uploads/qua-n-short.png', 'Quần shorts casual với thiết kế đơn giản, dây rút eo tiện lợi, phù hợp cho mặc hàng ngày, dạo phố hoặc hoạt động nhẹ. Không có logo nổi bật, tập trung vào sự thoải mái và đa dạng màu sắc. Chất liệu cotton pha polyester mềm mại, thoáng khí, co giãn nhẹ, không nhăn và dễ dàng kết hợp với áo thun hoặc polo. Túi hai bên sâu rộng, form dáng regular fit thoải mái cho cả nam và nữ. Có sẵn nhiều màu: trắng, xám, nâu, đen (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ JO đến JO (dựa trên bảng size, tương đương 29-36 inch waist), tham khảo bảng size để chọn phù hợp. Sản phẩm lý tưởng cho mùa hè, dễ phối đồ và bền bỉ. Công nghệ may cao cấp đảm bảo đường chỉ chắc chắn, không xù lông sau giặt. Tag vải riêng của bộ sưu tập được may ở eo quần.', 3, 53, '2025-07-13 14:22:14', '2025-07-13 14:22:14'),
(73, 'Minimal Jogger Pants - Multi Colors Casual Fit', 299000, 380, 'uploads/vn-11134207-7ra0g-m7t7z2ts2rnne8.jpg', 'uploads/88323705a6a329b218bbfe1bda6d361f.jpg', 'uploads/08694201e568cfbeb924682010805c20.jpg', 'uploads/6f6fca0f612a44ed0962ef7e987b66e2.jpg', 'uploads/6cb829c8089dd62b51702391b7ae6f88.jpg', 'uploads/qua-n-short.png', 'Quần jogger \"Minimal\" với thiết kế tối giản, dây rút eo tiện lợi, phù hợp cho mặc hàng ngày, dạo phố hoặc hoạt động nhẹ nhàng. Không có logo nổi bật, tập trung vào sự thoải mái và đa dạng màu sắc. Chất liệu cotton pha polyester mềm mại, thoáng khí, co giãn nhẹ, không nhăn và dễ phối đồ. Túi hai bên sâu rộng, túi sau với khóa kéo an toàn, form dáng regular fit thoải mái cho cả nam và nữ. Có sẵn nhiều màu: trắng, xám, đen (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ M đến 4XL, tham khảo bảng size để chọn phù hợp. Sản phẩm lý tưởng cho mùa xuân/hè, dễ kết hợp với áo thun hoặc hoodie. Công nghệ may cao cấp đảm bảo đường chỉ chắc chắn, không xù lông sau giặt. Tag vải riêng của bộ sưu tập được may ở eo quần.', 3, 54, '2025-07-13 15:03:55', '2025-07-13 15:03:55'),
(74, 'Quick Dry Swim Shorts - Multi Colors Sporty Design', 199000, 425, 'uploads/vn-11134207-7r98o-luyyt5af6gia9d.jpg', 'uploads/vn-11134207-7r98o-luyyt5af3ndeb2.jpg', 'uploads/vn-11134207-7r98o-luyysg9i43s533.jpg', 'uploads/vn-11134207-7r98o-luyyt5afkilh44.jpg', 'uploads/vn-11134207-7r98o-luyyt5afj3ma4b.jpg', 'uploads/qua-n-short.png', 'Quần shorts bơi \"Quick Dry\" với thiết kế thể thao năng động, dây rút eo tiện lợi, lưới lót bên trong thoát nước nhanh chóng. Phù hợp cho bơi lội, lướt sóng, gym hoặc hoạt động ngoài trời. Chất liệu polyester/nylon cao cấp, nhẹ, nhanh khô, chống tia UV nhẹ và không phai màu. Túi hai bên với lưới thoát nước, form dáng regular fit thoải mái cho nam. Có sẵn nhiều màu: đỏ, đen, navy, xám, xanh dương (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ M đến 4XL, tham khảo bảng size để chọn phù hợp. Sản phẩm lý tưởng cho mùa hè, dễ phối với áo tank top hoặc rash guard. Công nghệ may cao cấp đảm bảo đường chỉ chắc chắn, không bung chỉ sau sử dụng. Tag vải riêng của bộ sưu tập được may ở eo quần.', 3, 54, '2025-07-13 15:10:45', '2025-07-13 15:10:45'),
(75, 'Peace Star Oversize Hoodie - Multi Colors Minimal Design', 599000, 590, 'uploads/vn-11134207-7ra0g-m7ubxzv5j22b0b.jpg', 'uploads/vn-11134207-7ra0g-m7uby019a4hffc.jpg', 'uploads/vn-11134207-7ra0g-m7ubxzu1koj75c.jpg', 'uploads/vn-11134207-7ra0g-m7uby0238wcmbe.jpg', 'uploads/vn-11134207-7ra0g-m7uby09ayckze8.jpg', 'uploads/vn-11134207-7ra0g-m7ubz5qmai6b27.jpg', 'Hoodie \"Peace Star\" với thiết kế minimal, in chữ nhỏ mặt trước mang phong cách streetwear đơn giản và hiện đại. Form oversize thoải mái, phù hợp cho cả nam và nữ, lý tưởng cho outfit hàng ngày hoặc layer mùa lạnh. Chất liệu nỉ cotton cao cấp, mềm mại, ấm áp, thoáng khí và không co rút sau giặt. Mũ hood rộng rãi, túi kangaroo tiện lợi, đường may chắc chắn. Có sẵn nhiều màu: xám, đen (có thể có trắng dựa trên biến thể), các màu khác có thể tùy chỉnh. Kích thước đa dạng từ S đến XXXL, khuyến nghị chọn size lớn hơn cho form loose fit. Sản phẩm dễ phối với jeans, jogger hoặc shorts, phù hợp cho giới trẻ yêu thích sự tối giản. Công nghệ in kéo lụa thủ công đảm bảo chữ sắc nét, không phai màu. Tag vải riêng của bộ sưu tập được may trên túi phía trước.', 1, 55, '2025-07-13 15:31:29', '2025-07-13 15:51:36'),
(76, 'Peace Star Oversize Hoodie - Multi Colors Minimal Design', 499000, 270, 'uploads/vn-11134207-7ra0g-m92jj54vur2fca_tn.jpg', 'uploads/vn-11134208-7ra0g-m9yaujqr107886 (1).png', 'uploads/vn-11134207-7ra0g-m9ybisx91cm2f4.jpg', 'uploads/vn-11134207-7ra0g-m92jj5bjl08e98.jpg', 'uploads/vn-11134207-7ra0g-m92jj4z23a13c1.jpg', 'uploads/vn-11134208-7ra0g-m9yaujqqy72cc8 (1).png', 'Hoodie \"Peace Star\" với thiết kế minimal, in chữ \"Peace star\" nhỏ mặt trước mang thông điệp hòa bình và phong cách streetwear đơn giản. Form oversize rộng rãi, phù hợp cho cả nam và nữ, lý tưởng cho outfit casual hoặc layer mùa lạnh. Chất liệu nỉ cotton cao cấp, mềm mại, ấm áp, thoáng khí và không co rút sau giặt. Mũ hood rộng rãi với dây rút, túi kangaroo tiện lợi, đường may chắc chắn. Có sẵn nhiều màu: xám, đen, trắng (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ S đến XXXL, khuyến nghị chọn size lớn hơn cho form loose fit. Sản phẩm dễ phối với jeans, jogger hoặc shorts, phù hợp cho giới trẻ yêu thích sự tối giản và thoải mái. Công nghệ in kéo lụa thủ công đảm bảo chữ sắc nét, không phai màu. Tag vải riêng của bộ sưu tập được may trên túi phía trước.', 1, 55, '2025-07-13 15:39:06', '2025-07-13 15:51:59'),
(77, 'Melting Teddy Hoodie - Multi Colors Fun Design', 469000, 490, 'uploads/vn-11134207-7ras8-m1qqcbeuwz83e6.jpg', 'uploads/vn-11134207-7ras8-m1qqcbeuwzi714.jpg', 'uploads/vn-11134207-7ras8-m1qqcbfew69rea.jpg', 'uploads/vn-11134207-7ras8-m1qqcbkyo1xb5e.jpg', 'uploads/vn-11134207-7ras8-m1qqcbnqjzgz4b.jpg', 'uploads/vn-11134207-7ras8-mbiypg77qjxc3d_tn.jpg', 'Hoodie \"Melting Teddy\" với thiết kế hài hước cute-dark, in hình gấu teddy \"tan chảy\" mặt trước kèm slogan \"Light tomorrow with today\" mang thông điệp tích cực vui vẻ. Form oversize rộng rãi, phù hợp cho cả nam và nữ, lý tưởng cho outfit casual hoặc layer mùa lạnh. Chất liệu nỉ cotton cao cấp, mềm mại, ấm áp, thoáng khí và không co rút sau giặt. Mũ hood rộng rãi với dây rút, túi kangaroo tiện lợi, đường may chắc chắn. Có sẵn nhiều màu: xanh lá, đen, xám (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ S đến XXXL, khuyến nghị chọn size lớn hơn cho form loose fit. Sản phẩm dễ phối với jeans, jogger hoặc shorts, phù hợp cho giới trẻ yêu thích sự độc đáo và hài hước. Công nghệ in kéo lụa thủ công đảm bảo hình sắc nét, không phai màu. Tag vải riêng của bộ sưu tập được may trên túi phía trước.', 1, 55, '2025-07-13 15:45:30', '2025-07-13 15:52:22'),
(78, 'WIFTS Cartoon Oversize Hoodie - Multi Colors Fun Print', 699000, 350, 'uploads/vn-11134208-7ra0g-m6km5u3211ghdc.jpg', 'uploads/vn-11134207-7ra0g-m6knwimtn8l414.jpg', 'uploads/vn-11134207-7ra0g-m6knwkm4qvy0ba.jpg', 'uploads/vn-11134208-7ra0g-m6km5u31wtr51a.jpg', 'uploads/vn-11134208-7ra0g-m6km5u31y8bl8f.jpg', 'uploads/vn-11134208-7ra0g-m6km5u31zmw1c0.jpg', 'Hoodie \"WIFTS\" với thiết kế cartoon hài hước, in hình nhân vật hoạt hình dễ thương mặt trước kèm chữ \"WIFTS\" kiểu graffiti. Form oversize rộng rãi, phù hợp cho cả nam và nữ, lý tưởng cho outfit casual hoặc layer mùa lạnh. Chất liệu nỉ cotton cao cấp, mềm mại, ấm áp, thoáng khí và không co rút sau giặt. Mũ hood rộng rãi với dây rút, túi kangaroo tiện lợi, đường may chắc chắn. Có sẵn nhiều màu: xám, đen (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ S đến XXXL, khuyến nghị chọn size lớn hơn cho form loose fit. Sản phẩm dễ phối với jeans, jogger hoặc shorts, phù hợp cho giới trẻ yêu thích sự vui nhộn và streetwear. Công nghệ in kéo lụa thủ công đảm bảo hình sắc nét, không phai màu. Tag vải riêng của bộ sưu tập được may trên túi phía trước.', 1, 55, '2025-07-13 15:50:35', '2025-07-13 15:50:35'),
(79, 'Plain Oversize Hoodie - Multi Colors Minimal Essentials', 699000, 365, 'uploads/vn-11134207-7r98o-lyr7cc10q5al51.jpg', 'uploads/vn-11134207-7r98o-lld0wjt1vrnsf9.jpg', 'uploads/vn-11134207-7r98o-lyr7cc10rjv16d.jpg', 'uploads/vn-11134207-7r98o-lyr7cc10rk4h92.jpg', 'uploads/vn-11134207-7r98o-lyr7cc10uczx20.jpg', 'uploads/vn-11134207-7ras8-mbiz07av9eu89a_tn.jpg', 'Hoodie Plain Oversize với thiết kế tối giản không in ấn, tập trung vào form dáng rộng rãi và sự thoải mái tối đa. Phù hợp cho phong cách casual hàng ngày, layer mùa lạnh hoặc outfit streetwear đơn giản. Chất liệu nỉ cotton cao cấp, mềm mại, ấm áp, thoáng khí và không co rút sau giặt. Mũ hood rộng rãi với dây rút, túi kangaroo tiện lợi, đường may chắc chắn. Có sẵn nhiều màu: đen, xám (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ S đến XXXL, khuyến nghị chọn size lớn hơn cho form loose fit. Sản phẩm dễ phối với jeans, jogger hoặc shorts, phù hợp cho cả nam và nữ yêu thích sự tinh tế và thoải mái. Tag vải riêng của bộ sưu tập được may trên túi phía trước.', 1, 55, '2025-07-13 15:57:30', '2025-07-13 15:57:30'),
(80, 'Smiley Oversize Jogger Pants - Multi Colors Cute Design', 399000, 385, 'uploads/vn-11134207-7ra0g-m73isko3de3lbe.jpg', 'uploads/vn-11134207-7ra0g-m73iskgvny5df9.jpg', 'uploads/vn-11134207-7ra0g-m73iskgvpcpt92.jpg', 'uploads/vn-11134207-7ra0g-m73ivdlhoajc5c.jpg', 'uploads/vn-11134207-7ra0g-m73ivmvu30pk2a.jpg', 'uploads/vn-11134208-7ra0g-m73ipf5bng48e9.jpg', 'Quần jogger \"Smiley\" với thiết kế cute vui nhộn, logo mặt cười nhỏ thêu/in ở ống quần, form oversize rộng rãi phù hợp cho phong cách casual hàng ngày. Lý tưởng cho outfit thoải mái, đi học hoặc dạo phố. Chất liệu cotton pha polyester mềm mại, thoáng khí, co giãn tốt, không nhăn và giữ form sau giặt. Dây rút eo tiện lợi, bo ống cử động dễ dàng, túi hai bên sâu rộng. Có sẵn nhiều màu: xám, đen, trắng (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ S đến XXXL, khuyến nghị chọn size lớn hơn cho form loose fit. Sản phẩm dễ phối với áo thun, hoodie hoặc sneaker, phù hợp cho cả nam và nữ yêu thích sự dễ thương và thoải mái. Công nghệ may cao cấp đảm bảo đường chỉ chắc chắn, không bung chỉ. Tag vải riêng của bộ sưu tập được may ở eo quần.', 4, 56, '2025-07-13 16:49:34', '2025-07-13 16:49:34'),
(81, 'Striped Side Straight Trousers - Multi Colors Casual Fit', 520000, 330, 'uploads/vn-11134207-7ra0g-m732pzn44nkob1.jpg', 'uploads/vn-11134207-7ra0g-m7vwv21pnkav3f.jpg', 'uploads/vn-11134207-7ra0g-m7vwv2fl39f256.jpg', 'uploads/vn-11134207-7ra0g-m7vwv20lp6rr91.jpg', 'uploads/vn-11134208-7ra0g-m7vvlqi3atvq5c.jpg', 'uploads/vn-11134208-7ra0g-m7vvlqi3f1l22c.jpg', 'Quần trousers \"Striped Side\" với thiết kế casual sporty, sọc bên hông nổi bật, form straight leg rộng rãi phù hợp cho phong cách hàng ngày. Lý tưởng cho outfit dạo phố, làm việc hoặc hoạt động nhẹ. Chất liệu cotton pha polyester mềm mại, thoáng khí, co giãn nhẹ, không nhăn và giữ form sau giặt. Eo dây rút hoặc thun tiện lợi, túi hai bên sâu rộng, đường may chắc chắn. Có sẵn nhiều màu: đen, trắng, be (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ S đến XXXL, khuyến nghị chọn size dựa trên đo lường. Sản phẩm dễ phối với áo thun, hoodie hoặc sneaker, phù hợp cho cả nam và nữ yêu thích sự năng động và thoải mái. Công nghệ may cao cấp đảm bảo sọc không phai màu. Tag vải riêng của bộ sưu tập được may ở eo quần.', 4, 56, '2025-07-13 16:55:54', '2025-07-13 16:55:54'),
(82, 'Spring Summer Printed Trousers - Multi Colors Street Fit', 620000, 520, 'uploads/vn-11134208-7ra0g-m726w9gkx5x437.jpg', 'uploads/vn-11134207-7ra0g-m726vomve9ug3b.jpg', 'uploads/vn-11134207-7ra0g-m726weefow8o3f.jpg', 'uploads/vn-11134208-7ra0g-m724y9hxd1yw6e.jpg', 'uploads/vn-11134208-7ra0g-m724y9hxegjc32.jpg', 'uploads/vn-11134208-7ra0g-m726w9gkx5y067.jpg', 'Quần trousers \"Spring Summer\" với thiết kế streetwear hiện đại, in chữ dọc ống quần mang thông điệp mùa xuân hè vui tươi. Form straight leg rộng rãi, phù hợp cho outfit casual hàng ngày hoặc dạo phố. Chất liệu cotton pha polyester mềm mại, thoáng khí, co giãn nhẹ, không nhăn và giữ form sau giặt. Eo thun/dây rút tiện lợi, túi hai bên sâu rộng, đường may chắc chắn. Có sẵn nhiều màu: đen, trắng, be (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ S đến XXXL, khuyến nghị chọn size dựa trên đo lường. Sản phẩm dễ phối với áo thun, hoodie hoặc sneaker, phù hợp cho cả nam và nữ yêu thích sự năng động và thoải mái. Công nghệ in cao cấp đảm bảo chữ không phai màu. Tag vải riêng của bộ sưu tập được may ở eo quần.', 4, 56, '2025-07-13 16:58:38', '2025-07-13 16:58:38'),
(83, 'Plain Essentials Jogger Collection', 699000, 350, 'uploads/vn-11134207-7ra0g-m8jyn2alx2ys0a.jpg', 'uploads/vn-11134207-7ra0g-m8jyn2c9un9gab.jpg', 'uploads/vn-11134207-7ra0g-m8jyn23y6u0y1b_tn.jpg', 'uploads/vn-11134207-7ra0g-m8jyn27u1550cc.jpg', 'uploads/vn-11134207-7ra0g-m8jyn29ryb2a03.jpg', 'uploads/vn-11134207-7ra0g-m8jyn2663kuc5e.jpg', 'Quần jogger Plain Oversize với thiết kế tối giản không in ấn, form rộng rãi bo ống phù hợp cho phong cách casual hàng ngày. Lý tưởng cho outfit thoải mái, đi học hoặc dạo phố. Chất liệu cotton pha polyester mềm mại, thoáng khí, co giãn tốt, không nhăn và giữ form sau giặt. Eo dây rút tiện lợi, túi hai bên sâu rộng, đường may chắc chắn. Có sẵn nhiều màu: xám, đen, trắng (các màu khác có thể tùy chỉnh). Kích thước đa dạng từ S đến XXXL, khuyến nghị chọn size lớn hơn cho form loose fit. Sản phẩm dễ phối với áo thun, hoodie hoặc sneaker, phù hợp cho cả nam và nữ yêu thích sự tinh tế và thoải mái. Tag vải riêng của bộ sưu tập được may ở eo quần.', 4, 56, '2025-07-13 17:22:10', '2025-07-13 17:22:10');

-- --------------------------------------------------------

--
-- Table structure for table `product_sizes`
--

CREATE TABLE `product_sizes` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `size_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_sizes`
--

INSERT INTO `product_sizes` (`id`, `product_id`, `size_id`, `quantity`, `created_at`, `updated_at`) VALUES
(16, 4, 5, 4, '2025-07-11 02:07:06', '2025-07-11 02:07:06'),
(17, 4, 4, 4, '2025-07-11 02:07:06', '2025-07-11 02:07:06'),
(18, 4, 1, 4, '2025-07-11 02:07:06', '2025-07-11 02:07:06'),
(19, 4, 2, 4, '2025-07-11 02:07:06', '2025-07-11 02:07:06'),
(20, 4, 3, 4, '2025-07-11 02:07:06', '2025-07-11 02:07:06'),
(36, 8, 5, 4, '2025-07-11 02:07:06', '2025-07-11 02:07:06'),
(37, 8, 4, 4, '2025-07-11 02:07:06', '2025-07-11 02:07:06'),
(38, 8, 1, 4, '2025-07-11 02:07:06', '2025-07-11 02:07:06'),
(39, 8, 2, 0, '2025-07-11 02:07:06', '2025-07-13 02:50:37'),
(40, 8, 3, 3, '2025-07-11 02:07:06', '2025-07-12 18:51:03'),
(81, 67, 3, 100, '2025-07-13 10:19:56', '2025-07-13 10:19:56'),
(82, 67, 2, 150, '2025-07-13 10:19:56', '2025-07-13 10:19:56'),
(83, 67, 1, 120, '2025-07-13 10:19:56', '2025-07-13 10:19:56'),
(84, 67, 4, 200, '2025-07-13 10:19:56', '2025-07-13 10:19:56'),
(85, 67, 5, 100, '2025-07-13 10:19:56', '2025-07-13 10:19:56'),
(86, 68, 3, 100, '2025-07-13 10:26:16', '2025-07-13 10:26:16'),
(87, 68, 2, 140, '2025-07-13 10:26:16', '2025-07-13 10:26:16'),
(88, 68, 1, 80, '2025-07-13 10:26:16', '2025-07-13 10:26:16'),
(89, 68, 4, 160, '2025-07-13 10:26:16', '2025-07-13 10:26:16'),
(90, 68, 5, 50, '2025-07-13 10:26:16', '2025-07-13 10:26:16'),
(91, 69, 3, 80, '2025-07-13 10:29:41', '2025-07-13 10:29:41'),
(92, 69, 2, 50, '2025-07-13 10:29:41', '2025-07-13 10:29:41'),
(93, 69, 1, 30, '2025-07-13 10:29:41', '2025-07-13 10:29:41'),
(94, 69, 4, 100, '2025-07-13 10:29:41', '2025-07-13 10:29:41'),
(95, 69, 5, 60, '2025-07-13 10:29:41', '2025-07-13 10:29:41'),
(96, 70, 3, 100, '2025-07-13 10:33:39', '2025-07-13 10:33:39'),
(97, 70, 2, 90, '2025-07-13 10:33:39', '2025-07-13 10:33:39'),
(98, 70, 1, 160, '2025-07-13 10:33:39', '2025-07-13 10:33:39'),
(99, 70, 4, 200, '2025-07-13 10:33:39', '2025-07-13 10:33:39'),
(100, 70, 5, 50, '2025-07-13 10:33:39', '2025-07-13 10:33:39'),
(111, 71, 3, 100, '2025-07-13 10:45:22', '2025-07-13 10:45:22'),
(112, 71, 2, 50, '2025-07-13 10:45:22', '2025-07-13 10:45:22'),
(113, 71, 1, 50, '2025-07-13 10:45:22', '2025-07-13 10:45:22'),
(114, 71, 4, 60, '2025-07-13 10:45:22', '2025-07-13 10:45:22'),
(115, 71, 5, 20, '2025-07-13 10:45:22', '2025-07-13 10:45:22'),
(116, 72, 3, 100, '2025-07-13 14:22:14', '2025-07-13 14:22:14'),
(117, 72, 2, 100, '2025-07-13 14:22:14', '2025-07-13 14:22:14'),
(118, 72, 1, 100, '2025-07-13 14:22:14', '2025-07-13 14:22:14'),
(119, 72, 4, 100, '2025-07-13 14:22:14', '2025-07-13 14:22:14'),
(120, 72, 5, 100, '2025-07-13 14:22:14', '2025-07-13 14:22:14'),
(121, 73, 3, 95, '2025-07-13 15:03:55', '2025-07-13 15:03:55'),
(122, 73, 2, 85, '2025-07-13 15:03:55', '2025-07-13 15:03:55'),
(123, 73, 1, 75, '2025-07-13 15:03:55', '2025-07-13 15:03:55'),
(124, 73, 4, 75, '2025-07-13 15:03:55', '2025-07-13 15:03:55'),
(125, 73, 5, 50, '2025-07-13 15:03:55', '2025-07-13 15:03:55'),
(126, 74, 3, 100, '2025-07-13 15:10:45', '2025-07-13 15:10:45'),
(127, 74, 2, 85, '2025-07-13 15:10:45', '2025-07-13 15:10:45'),
(128, 74, 1, 80, '2025-07-13 15:10:45', '2025-07-13 15:10:45'),
(129, 74, 4, 100, '2025-07-13 15:10:45', '2025-07-13 15:10:45'),
(130, 74, 5, 60, '2025-07-13 15:10:45', '2025-07-13 15:10:45'),
(146, 78, 3, 80, '2025-07-13 15:50:35', '2025-07-13 15:50:35'),
(147, 78, 2, 60, '2025-07-13 15:50:35', '2025-07-13 15:50:35'),
(148, 78, 1, 50, '2025-07-13 15:50:35', '2025-07-13 15:50:35'),
(149, 78, 4, 100, '2025-07-13 15:50:35', '2025-07-13 15:50:35'),
(150, 78, 5, 60, '2025-07-13 15:50:35', '2025-07-13 15:50:35'),
(151, 75, 3, 180, '2025-07-13 15:51:36', '2025-07-13 15:51:36'),
(152, 75, 2, 150, '2025-07-13 15:51:36', '2025-07-13 15:51:36'),
(153, 75, 1, 100, '2025-07-13 15:51:36', '2025-07-13 15:51:36'),
(154, 75, 4, 100, '2025-07-13 15:51:36', '2025-07-13 15:51:36'),
(155, 75, 5, 60, '2025-07-13 15:51:36', '2025-07-13 15:51:36'),
(156, 76, 3, 80, '2025-07-13 15:51:59', '2025-07-13 15:51:59'),
(157, 76, 2, 60, '2025-07-13 15:51:59', '2025-07-13 15:51:59'),
(158, 76, 1, 50, '2025-07-13 15:51:59', '2025-07-13 15:51:59'),
(159, 76, 4, 50, '2025-07-13 15:51:59', '2025-07-13 15:51:59'),
(160, 76, 5, 30, '2025-07-13 15:51:59', '2025-07-13 15:51:59'),
(161, 77, 3, 150, '2025-07-13 15:52:22', '2025-07-13 15:52:22'),
(162, 77, 2, 60, '2025-07-13 15:52:22', '2025-07-13 15:52:22'),
(163, 77, 1, 50, '2025-07-13 15:52:22', '2025-07-13 15:52:22'),
(164, 77, 4, 200, '2025-07-13 15:52:22', '2025-07-13 15:52:22'),
(165, 77, 5, 30, '2025-07-13 15:52:22', '2025-07-13 15:52:22'),
(166, 79, 3, 80, '2025-07-13 15:57:30', '2025-07-13 15:57:30'),
(167, 79, 2, 50, '2025-07-13 15:57:30', '2025-07-13 15:57:30'),
(168, 79, 1, 50, '2025-07-13 15:57:30', '2025-07-13 15:57:30'),
(169, 79, 4, 100, '2025-07-13 15:57:30', '2025-07-13 15:57:30'),
(170, 79, 5, 85, '2025-07-13 15:57:30', '2025-07-13 15:57:30'),
(171, 80, 3, 100, '2025-07-13 16:49:34', '2025-07-13 16:49:34'),
(172, 80, 2, 50, '2025-07-13 16:49:34', '2025-07-13 16:49:34'),
(173, 80, 1, 65, '2025-07-13 16:49:34', '2025-07-13 16:49:34'),
(174, 80, 4, 80, '2025-07-13 16:49:34', '2025-07-13 16:49:34'),
(175, 80, 5, 90, '2025-07-13 16:49:34', '2025-07-13 16:49:34'),
(176, 81, 3, 60, '2025-07-13 16:55:54', '2025-07-13 16:55:54'),
(177, 81, 2, 50, '2025-07-13 16:55:54', '2025-07-13 16:55:54'),
(178, 81, 1, 40, '2025-07-13 16:55:54', '2025-07-13 16:55:54'),
(179, 81, 4, 100, '2025-07-13 16:55:54', '2025-07-13 16:55:54'),
(180, 81, 5, 80, '2025-07-13 16:55:54', '2025-07-13 16:55:54'),
(181, 82, 3, 100, '2025-07-13 16:58:38', '2025-07-13 16:58:38'),
(182, 82, 2, 60, '2025-07-13 16:58:38', '2025-07-13 16:58:38'),
(183, 82, 1, 100, '2025-07-13 16:58:38', '2025-07-13 16:58:38'),
(184, 82, 4, 160, '2025-07-13 16:58:38', '2025-07-13 16:58:38'),
(185, 82, 5, 100, '2025-07-13 16:58:38', '2025-07-13 16:58:38'),
(186, 83, 3, 70, '2025-07-13 17:22:10', '2025-07-13 17:22:10'),
(187, 83, 2, 50, '2025-07-13 17:22:10', '2025-07-13 17:22:10'),
(188, 83, 1, 50, '2025-07-13 17:22:10', '2025-07-13 17:22:10'),
(189, 83, 4, 100, '2025-07-13 17:22:10', '2025-07-13 17:22:10'),
(190, 83, 5, 80, '2025-07-13 17:22:10', '2025-07-13 17:22:10');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `user_id` int NOT NULL,
  `order_id` int DEFAULT NULL,
  `rating` tinyint NOT NULL,
  `review_title` varchar(255) NOT NULL,
  `review_content` text NOT NULL,
  `reviewer_name` varchar(100) NOT NULL,
  `is_verified_purchase` tinyint(1) DEFAULT '0',
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `admin_notes` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `order_id`, `rating`, `review_title`, `review_content`, `reviewer_name`, `is_verified_purchase`, `status`, `admin_notes`, `created_at`, `updated_at`) VALUES
(7, 4, 11, NULL, 5, 'Hoodie cao cấp', 'Don\'t Test Us Hoodie thật sự chất lượng. Màu đen sang trọng, thiết kế hiện đại. Rất hài lòng với sản phẩm này.', 'Nguyễn Văn A', 1, 'approved', NULL, '2025-07-12 11:17:33', '2025-07-12 11:17:33');

-- --------------------------------------------------------

--
-- Table structure for table `sizes`
--

CREATE TABLE `sizes` (
  `id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sizes`
--

INSERT INTO `sizes` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'S', '2025-07-11 01:42:15', '2025-07-11 01:42:15'),
(2, 'M', '2025-07-11 01:42:15', '2025-07-11 01:42:15'),
(3, 'L', '2025-07-11 01:42:15', '2025-07-11 01:42:15'),
(4, 'XL', '2025-07-11 01:42:15', '2025-07-11 01:42:15'),
(5, 'XXXL', '2025-07-10 18:45:04', '2025-07-10 18:45:04');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int NOT NULL,
  `fullname` varchar(200) NOT NULL,
  `tendangnhap` varchar(200) NOT NULL,
  `email` varchar(100) NOT NULL,
  `diachi` varchar(200) DEFAULT NULL,
  `matkhau` varchar(100) NOT NULL,
  `dienthoai` int DEFAULT NULL,
  `role` varchar(10) DEFAULT 'user',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `fullname`, `tendangnhap`, `email`, `diachi`, `matkhau`, `dienthoai`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Chu Chu', 'Admin_Chu', 'admin@gmail.com', 'TP.HCM', '9999', 123456789, 'admin', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(2, 'User', 'user_luxury', 'userluxury@gmail.com', 'TPHCM', '9999', 123452289, 'user', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(10, 'User Test', 'usertest123', 'usertest123@gmail.com', 'TP. Hồ Chí Minh', 'Demo@123', 943434343, 'user', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(11, 'Nguyển Văn A', 'nguyenvana999', 'nguyenvana999@gmail.com', 'TP. Hồ Chí Minh', 'Demo@123', 938232838, 'user', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(12, 'Nguyễn Văn B', 'nguyenvanb234', 'nguyenvanb234@gmail.com', 'TP. Hồ Chí Minh', '20032004aA', 92323232, 'user', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(13, 'Nguyễn Văn C', 'nguyenvanc456', 'nguyenvanc456@gmail.com', 'Hà Nội', 'Demo@123', 892121212, 'user', '2024-01-01 00:00:00', '2024-01-01 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int NOT NULL,
  `id_user` int NOT NULL,
  `product_id` int NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `id_user`, `product_id`, `created_at`) VALUES
(53, 11, 4, '2025-07-10 22:08:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`),
  ADD KEY `is_active` (`is_active`),
  ADD KEY `position` (`position`);

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_published_at` (`published_at`),
  ADD KEY `idx_is_featured` (`is_featured`),
  ADD KEY `idx_author_id` (`author_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_item` (`user_id`,`product_id`,`size`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `collections`
--
ALTER TABLE `collections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_ibfk_1` (`id_user`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_payment_method` (`payment_method`),
  ADD KEY `idx_payment_status` (`payment_status`),
  ADD KEY `idx_order_date` (`order_date`),
  ADD KEY `payment_info_id` (`payment_info_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `payment_info`
--
ALTER TABLE `payment_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `method_code` (`method_code`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_category` (`id_category`),
  ADD KEY `id_sanpham` (`id_sanpham`);

--
-- Indexes for table `product_sizes`
--
ALTER TABLE `product_sizes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_size_unique` (`product_id`,`size_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `size_id` (`size_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_product_id` (`product_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_rating` (`rating`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `sizes`
--
ALTER TABLE `sizes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_product` (`id_user`,`product_id`),
  ADD KEY `idx_user` (`id_user`),
  ADD KEY `idx_product` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banner`
--
ALTER TABLE `banner`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `collections`
--
ALTER TABLE `collections`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=207;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=227;

--
-- AUTO_INCREMENT for table `payment_info`
--
ALTER TABLE `payment_info`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `product_sizes`
--
ALTER TABLE `product_sizes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=192;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `sizes`
--
ALTER TABLE `sizes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blog`
--
ALTER TABLE `blog`
  ADD CONSTRAINT `fk_blog_author` FOREIGN KEY (`author_id`) REFERENCES `user` (`id_user`) ON DELETE SET NULL;

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`payment_info_id`) REFERENCES `payment_info` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_details_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`id_category`) REFERENCES `category` (`id`),
  ADD CONSTRAINT `sanpham_ibfk_1` FOREIGN KEY (`id_sanpham`) REFERENCES `collections` (`id`);

--
-- Constraints for table `product_sizes`
--
ALTER TABLE `product_sizes`
  ADD CONSTRAINT `fk_product_sizes_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_product_sizes_size` FOREIGN KEY (`size_id`) REFERENCES `sizes` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
