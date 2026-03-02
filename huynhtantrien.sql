-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 10, 2025 at 03:06 AM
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
-- Database: `huynhtantrien`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(11) NOT NULL,
  `content` text NOT NULL,
  `footer` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id`, `content`, `footer`, `created_at`, `updated_at`) VALUES
(1, 'Thế Giới Động Vật – Sự Đa Dạng Kỳ Diệu Của Tự Nhiên\r\nThế giới động vật là một trong những minh chứng sinh động nhất cho sự phong phú và kỳ diệu của tự nhiên. Với hơn 8 triệu loài được ghi nhận, động vật xuất hiện ở mọi nơi – từ sa mạc khô cằn, rừng rậm nhiệt đới, đại dương sâu thẳm cho đến các đỉnh núi cao hay bầu trời rộng lớn. Mỗi loài mang trong mình những đặc điểm riêng biệt về hình thái, hành vi, khả năng sinh tồn và thích nghi với môi trường sống.\r\n\r\nViệc nghiên cứu và tìm hiểu về các loài động vật không chỉ giúp chúng ta mở rộng hiểu biết về sinh học, tiến hóa và hành vi học, mà còn góp phần nâng cao ý thức bảo vệ đa dạng sinh học – một yếu tố then chốt trong việc duy trì sự ổn định của hệ sinh thái toàn cầu.\r\n\r\nTrong bài viết này, hãy cùng khám phá những loài động vật tiêu biểu trên cạn, dưới nước và trên không – từ những sinh vật quen thuộc đến những loài ít người biết tới – để thấy được vẻ đẹp đa dạng và mối liên kết kỳ diệu giữa các loài trong tự nhiên.', '0309', '2025-06-05 05:53:11', '2025-06-07 06:55:37');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `id_cate` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(100) NOT NULL,
  `status` int(1) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `id_cate`, `id_user`, `title`, `content`, `image`, `status`, `created_at`, `updated_at`) VALUES
(23, 1, 1, 'Voi Châu Phi – Người Khổng Lồ Hiền Lành', 'Đặc điểm nổi bật: Trí nhớ cực tốt, cảm xúc phức tạp, sống theo bầy đàn.\r\n\r\nSự thật thú vị: Voi có thể nhận ra hình ảnh của chính mình trong gương – dấu hiệu của sự tự nhận thức.', 'media_684466c9ea3ab.jpg', 1, '2025-06-07 06:20:25', '2025-06-07 06:20:25'),
(24, 1, 1, 'Khỉ Đột – Loài Vượn Thông Minh Bậc Nhất', 'Biết sử dụng công cụ, giao tiếp bằng ký hiệu và cảm nhận sự mất mát khi có thành viên chết.\r\n\r\nDNA giống con người đến 98,3%.', 'media_6844672d58da8.jpg', 1, '2025-06-07 06:22:05', '2025-06-07 06:22:05'),
(25, 1, 1, 'Hổ Bengal – Kẻ Săn Mồi Trong Rừng Rậm', 'Sống đơn độc, giỏi săn mồi về đêm.\r\n\r\nTiếng gầm có thể nghe cách xa 3 km.', 'media_68446da4237ea.jpg', 1, '2025-06-07 06:23:26', '2025-06-07 06:49:40'),
(26, 1, 1, 'Chim Cánh Cụt Gentoo – Tình Yêu Từ Viên Sỏi', 'Con đực tặng bạn đời viên đá đẹp nhất như lời cầu hôn.\r\n\r\nBiết nhận dạng tiếng kêu trong hàng trăm cá thể.', 'media_684467c12b6f3.jpg', 1, '2025-06-07 06:24:33', '2025-06-07 06:24:33'),
(27, 1, 1, 'Hươu Cao Cổ – “Tháp Eiffel” Di Động', 'Cổ dài đến 2m nhưng chỉ có… 7 đốt sống cổ (giống người).\r\n\r\nKhông phát ra âm thanh nhưng có thể “rống” khi hoảng sợ.', 'media_68446802e7e53.jpg', 1, '2025-06-07 06:25:38', '2025-06-07 06:25:38'),
(28, 2, 1, 'Axolotl – Kỳ Nhông “Không Bao Giờ Lớn”', 'Giữ hình dáng ấu trùng suốt đời.\r\n\r\nCó thể tái sinh toàn bộ chi, nội tạng.', 'media_68446859c6335.jpg', 1, '2025-06-07 06:27:05', '2025-06-07 06:27:05'),
(29, 2, 1, 'Mực Ống Humboldt – “Chiến Binh” Dưới Biển Sâu', 'Rất thông minh và hiếu chiến.\r\n\r\nGiao tiếp bằng cách thay đổi màu da.', 'media_684468c344b62.jpg', 1, '2025-06-07 06:28:51', '2025-06-07 06:28:51'),
(30, 2, 1, 'Cá Heo – Sinh Vật Vui Nhộn Nhưng Thông Minh Đáng Kinh Ngạc', 'Giao tiếp bằng sóng siêu âm.\r\n\r\nBiết “gọi tên nhau” bằng tiếng huýt đặc trưng.', 'media_6844690248e8c.jpg', 1, '2025-06-07 06:29:54', '2025-06-07 06:29:54'),
(31, 2, 1, 'Bạch Tuộc – Bậc Thầy Ngụy Trang Dưới Nước', 'Ba trái tim, tám xúc tu có hệ thần kinh riêng. Biết mở nắp chai, giải...', 'media_68446df0768cb.jpg', 1, '2025-06-07 06:31:19', '2025-06-07 06:50:56'),
(32, 2, 1, 'Cá Ngựa – Con Đực Mang Thai', 'Cá ngựa đực mang thai và sinh con.\r\n\r\nGiao phối bằng cách… “múa bụng”.', 'media_684469969e6b2.jpg', 1, '2025-06-07 06:32:22', '2025-06-07 06:32:22'),
(33, 2, 1, 'Cá Hề – “Diễn Viên Chính” Trong Rạn San Hô', 'Có thể chuyển đổi giới tính trong điều kiện môi trường.\r\n\r\nSống cộng sinh với hải quỳ.', 'media_68446a0dee237.jpg', 1, '2025-06-07 06:34:21', '2025-06-07 06:34:21'),
(34, 1, 1, 'Tắc Kè Hoa – Bậc Thầy Ngụy Trang', 'Thay đổi màu sắc để giao tiếp, không chỉ để ẩn mình.\r\n\r\nMắt xoay độc lập giúp quan sát 360 độ.', 'media_68446a48896d9.jpg', 1, '2025-06-07 06:35:20', '2025-06-07 06:35:20'),
(35, 3, 1, 'Sáo Đá – “Người Nhái” Âm Thanh', 'Có thể nhái tiếng còi xe, tiếng camera và thậm chí… tiếng người.\r\n\r\nLà một trong những loài chim bắt chước giỏi nhất.', 'media_68446a9990bfd.jpg', 1, '2025-06-07 06:36:41', '2025-06-07 06:36:41'),
(36, 1, 1, 'Rùa Galápagos – Biểu Tượng Của Tuổi Thọ', 'Có thể sống trên 150 năm.\r\n\r\nDi chuyển chậm nhưng có trí nhớ không tồi.', 'media_68446ae4dfe59.jpg', 1, '2025-06-07 06:37:56', '2025-06-07 06:37:56'),
(37, 3, 1, 'Vẹt Xám Châu Phi – Nhà “Ngôn Ngữ Học”', 'Có thể học và hiểu hơn 1000 từ. Nhớ được mệnh lệnh, màu sắc, tên..', 'media_68446e2c77b03.jpg', 1, '2025-06-07 06:38:40', '2025-06-07 06:51:56'),
(38, 3, 1, 'Đại Bàng Vàng – Kẻ Săn Mồi Tối Thượng Trên Không', 'Tốc độ lao xuống có thể lên tới 320 km/h.\r\n\r\nThị lực gấp 4–8 lần con người.', 'media_68446b4fdd463.jpg', 1, '2025-06-07 06:39:43', '2025-06-07 06:39:43'),
(39, 3, 1, 'Chim Bồ Câu – Người Đưa Tin Thời Cổ Đại', 'Có khả năng định vị bằng từ trường Trái Đất.\r\n\r\nĐược huấn luyện làm \"bưu tá\" thời chiến tranh.', 'media_68446b91d7201.jpg', 1, '2025-06-07 06:40:49', '2025-06-07 06:40:49');

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `status` int(1) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `title`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Động vật trên cạn', 1, '2025-06-03 04:19:13', '2025-06-07 05:50:58'),
(2, 'Động vật dưới nước', 1, '2025-06-03 04:19:16', '2025-06-07 05:51:13'),
(3, 'Động vật trên không', 1, '2025-06-07 05:51:26', '2025-06-07 05:51:26');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `id_parent_comment` int(11) NOT NULL,
  `comment` text NOT NULL,
  `id_blog` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `id_parent_comment`, `comment`, `id_blog`, `name`, `email`, `created_at`, `updated_at`) VALUES
(2, 25, 'xin chào', 25, 'Triển Huỳnh', '23662003@kthcm.edu.vn', '2025-06-07 21:58:26', '2025-06-07 21:58:26');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `content`, `created_at`, `updated_at`) VALUES
(1, 'Nếu bạn có bất kỳ câu hỏi, góp ý hoặc mong muốn hợp tác, xin vui lòng để lại lời nhắn qua biểu mẫu liên hệ trên website hoặc qua các kênh chính thức:', '2025-06-05 05:54:47', '2025-06-07 06:59:26');

-- --------------------------------------------------------

--
-- Table structure for table `links`
--

CREATE TABLE `links` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `url` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `links`
--

INSERT INTO `links` (`id`, `title`, `url`, `created_at`, `updated_at`) VALUES
(2, 'Facebook của Huỳnh Tấn Triển', 'https://www.facebook.com/trienht203?locale=vi_VN', '2025-06-04 08:13:40', '2025-06-10 02:50:07');

-- --------------------------------------------------------

--
-- Table structure for table `mailset`
--

CREATE TABLE `mailset` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mail_server` varchar(100) NOT NULL,
  `mail_user` varchar(100) NOT NULL,
  `mail_password` varchar(100) NOT NULL,
  `mail_port` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mailset`
--

INSERT INTO `mailset` (`id`, `email`, `mail_server`, `mail_user`, `mail_password`, `mail_port`, `created_at`, `updated_at`) VALUES
(1, '23662003@kthcm.edu.vn', 'sandbox.smtp.mailtrap.io', '2bdac3dd8ce905', '0027d83f0f8cbc', 2525, '2025-05-13 04:27:58', '2025-06-04 06:10:28');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `site_name` varchar(100) NOT NULL,
  `site_logo` varchar(100) NOT NULL,
  `site_favicon` varchar(100) NOT NULL,
  `site_map` text NOT NULL,
  `site_timezone` varchar(100) NOT NULL,
  `site_footer` varchar(100) NOT NULL,
  `site_about` text NOT NULL,
  `contact_phone` varchar(50) NOT NULL,
  `contact_address` varchar(100) NOT NULL,
  `contact_email` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `site_name`, `site_logo`, `site_favicon`, `site_map`, `site_timezone`, `site_footer`, `site_about`, `contact_phone`, `contact_address`, `contact_email`, `created_at`, `updated_at`) VALUES
(1, 'Thế Giới Động Vật', 'media_6844731c66a24.jpg', 'media_6844731c66ba6.jpg', '<iframe style=\"height: 500px;\" src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.6053207090085!2d106.67075051062044!3d10.764870089338945!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752ee10bef3c07%3A0xfd59127e8c2a3e0!2zVHLGsOG7nW5nIENhbyDEkeG6s25nIEtpbmggdOG6vyBUaMOgbmggcGjhu5EgSOG7kyBDaMOtIE1pbmg!5e0!3m2!1svi!2s!4v1747108698673!5m2!1svi!2s\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'Asia/Ho_Chi_Minh', 'HTT0309', 'Chào mừng bạn đến với Thế Giới Động Vật — nơi khám phá, tìm hiểu và yêu thương những sinh vật tuyệt vời trên hành tinh của chúng ta!', '0333451915', '33 Vĩnh Viễn', '23662003@kthcm.edu.vn', '2025-06-03 06:30:10', '2025-06-07 07:13:00');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `image`, `created_at`, `updated_at`) VALUES
(8, 'Slider 1', 'media_684471386870a.jpg', '2025-06-07 07:04:36', '2025-06-07 07:04:56'),
(9, 'Slider 2', 'media_684471475906a.jpg', '2025-06-07 07:05:11', '2025-06-07 07:05:11'),
(10, 'Slider 3', 'media_6844714e28e57.jpg', '2025-06-07 07:05:18', '2025-06-07 07:05:18');

-- --------------------------------------------------------

--
-- Table structure for table `socials`
--

CREATE TABLE `socials` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `url` varchar(100) NOT NULL,
  `icon` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `socials`
--

INSERT INTO `socials` (`id`, `title`, `url`, `icon`, `created_at`, `updated_at`) VALUES
(3, 'Huỳnh Tấn Triên', 'https://www.facebook.com/trienht203?locale=vi_VN', '<i class=\"fa-brands fa-facebook\"></i> ', '2025-06-04 07:08:12', '2025-06-10 02:49:49');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `verified_token` varchar(100) NOT NULL,
  `status` int(1) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `verified_token`, `status`, `created_at`, `updated_at`) VALUES
(2, '23662003@kthcm.edu.vn', 'verified', 1, '2025-06-04 11:12:27', '2025-06-04 11:12:27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `name` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `role` int(1) NOT NULL,
  `status` int(1) NOT NULL,
  `email_verified` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `image`, `created_at`, `updated_at`, `name`, `phone`, `role`, `status`, `email_verified`) VALUES
(1, 'Trien0309', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', '23662003@kthcm.edu.vn', 'media_6844778d5796a.jpg', '2025-06-06 11:11:37', '2025-06-07 07:31:57', 'Triển Huỳnh', '0333451915', 2, 1, 'verified');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `links`
--
ALTER TABLE `links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mailset`
--
ALTER TABLE `mailset`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `socials`
--
ALTER TABLE `socials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `links`
--
ALTER TABLE `links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mailset`
--
ALTER TABLE `mailset`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `socials`
--
ALTER TABLE `socials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
