-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 22, 2026 lúc 11:18 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `library_db`
--

-- --------------------------------------------------------

--
-- Cấu trúc đóng vai cho view `vw_active_loans`
-- (See below for the actual view)
--
CREATE TABLE `vw_active_loans` (
`id` int(11)
,`loan_code` varchar(30)
,`loan_date` date
,`due_date` date
,`overdue_days` int(7)
,`status` varchar(20)
,`card_number` varchar(20)
,`member_name` varchar(200)
,`book_title` varchar(500)
,`barcode` varchar(50)
);

-- --------------------------------------------------------

--
-- Cấu trúc đóng vai cho view `vw_books_overview`
-- (See below for the actual view)
--
CREATE TABLE `vw_books_overview` (
`id` int(11)
,`isbn` varchar(20)
,`title` varchar(500)
,`published_year` year(4)
,`language` varchar(10)
,`total_copies` smallint(6)
,`available_copies` smallint(6)
,`borrow_count` int(11)
,`price` decimal(12,0)
,`location_shelf` varchar(50)
,`status` varchar(20)
,`category_name` varchar(150)
,`publisher_name` varchar(200)
);

-- --------------------------------------------------------

--
-- Cấu trúc đóng vai cho view `vw_overdue_loans`
-- (See below for the actual view)
--
CREATE TABLE `vw_overdue_loans` (
`id` int(11)
,`loan_code` varchar(30)
,`loan_date` date
,`due_date` date
,`overdue_days` int(7)
,`status` varchar(20)
,`card_number` varchar(20)
,`member_name` varchar(200)
,`book_title` varchar(500)
,`barcode` varchar(50)
);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_activity_logs`
--

CREATE TABLE `wp_lib_activity_logs` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `entity_type` varchar(50) NOT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `old_value` text DEFAULT NULL,
  `new_value` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_authors`
--

CREATE TABLE `wp_lib_authors` (
  `id` int(11) NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `pen_name` varchar(200) DEFAULT NULL,
  `country_id` smallint(6) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `death_date` date DEFAULT NULL,
  `biography` text DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `website` varchar(500) DEFAULT NULL,
  `avatar_url` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_authors`
--

INSERT INTO `wp_lib_authors` (`id`, `full_name`, `pen_name`, `country_id`, `birth_date`, `death_date`, `biography`, `email`, `website`, `avatar_url`, `created_at`, `updated_at`) VALUES
(1, 'Dale Carnegie', NULL, 2, NULL, NULL, 'Nhà văn và giảng viên người Mỹ, nổi tiếng với Đắc Nhân Tâm', NULL, NULL, NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40'),
(2, 'Paulo Coelho', NULL, 7, NULL, NULL, 'Nhà văn Brazil nổi tiếng với Nhà Giả Kim', NULL, NULL, NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40'),
(3, 'J.K. Rowling', NULL, 3, NULL, NULL, 'Tác giả người Anh của series Harry Potter', NULL, NULL, NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40'),
(4, 'Nguyễn Nhật Ánh', NULL, 1, NULL, NULL, 'Nhà văn Việt Nam với các tác phẩm về tuổi học trò', NULL, NULL, NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40'),
(5, 'Tô Hoài', NULL, 1, NULL, NULL, 'Nhà văn Việt Nam, tác giả Dế Mèn Phiêu Lưu Ký', NULL, NULL, NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40'),
(6, 'Robert T. Kiyosaki', NULL, 2, NULL, NULL, 'Tác giả Bố Già Bố Nghèo', NULL, NULL, NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40'),
(7, 'Yuval Noah Harari', NULL, 6, NULL, NULL, 'Sử gia Israel, tác giả Sapiens', NULL, NULL, NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40'),
(8, 'Adam Grant', NULL, 2, NULL, NULL, 'Giáo sư tâm lý học, tác giả Tư Duy Ngược', NULL, NULL, NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40'),
(9, 'Nam Quốc Cường', NULL, 1, NULL, NULL, 'Dịch giả và tác giả Việt Nam', NULL, NULL, NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40'),
(10, 'George S. Clason', NULL, 2, NULL, NULL, 'Tác giả Người Giàu Có Nhất Thành Babylon', NULL, NULL, NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_books`
--

CREATE TABLE `wp_lib_books` (
  `id` int(11) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `isbn13` varchar(20) DEFAULT NULL,
  `title` varchar(500) NOT NULL,
  `subtitle` varchar(500) DEFAULT NULL,
  `original_title` varchar(500) DEFAULT NULL,
  `publisher_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `language` varchar(10) DEFAULT 'vi',
  `published_year` year(4) DEFAULT NULL,
  `edition` tinyint(3) DEFAULT 1,
  `pages` smallint(6) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `cover_image` varchar(500) DEFAULT NULL,
  `location_shelf` varchar(50) DEFAULT NULL,
  `price` decimal(12,0) DEFAULT 0,
  `total_copies` smallint(6) NOT NULL DEFAULT 1,
  `available_copies` smallint(6) NOT NULL DEFAULT 1,
  `reserved_copies` smallint(6) NOT NULL DEFAULT 0,
  `lost_copies` smallint(6) NOT NULL DEFAULT 0,
  `status` varchar(20) DEFAULT 'active',
  `tags` varchar(500) DEFAULT NULL,
  `view_count` int(11) DEFAULT 0,
  `borrow_count` int(11) DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `average_rating` decimal(3,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_books`
--

INSERT INTO `wp_lib_books` (`id`, `isbn`, `isbn13`, `title`, `subtitle`, `original_title`, `publisher_id`, `category_id`, `language`, `published_year`, `edition`, `pages`, `description`, `cover_image`, `location_shelf`, `price`, `total_copies`, `available_copies`, `reserved_copies`, `lost_copies`, `status`, `tags`, `view_count`, `borrow_count`, `created_at`, `updated_at`, `average_rating`) VALUES
(1, '9786041149562', NULL, 'Đắc Nhân Tâm', NULL, NULL, 1, 1, 'vi', '2019', 1, 320, 'Cuốn sách kinh điển về nghệ thuật giao tiếp', '', 'A-01-01', 85000, 6, 4, 0, 0, 'active', NULL, 0, 2, '2026-04-23 09:44:40', '2026-05-16 15:37:13', 4.00),
(2, '9786041149563', NULL, 'Nhà Giả Kim', NULL, NULL, 4, 2, 'vi', '2018', 1, 228, 'Hành trình tìm kiếm kho báu và ý nghĩa cuộc sống', NULL, 'B-02-03', 72000, 4, 1, 0, 0, 'active', NULL, 0, 3, '2026-04-23 09:44:40', '2026-05-16 08:47:05', 3.67),
(3, '9786042127834', NULL, 'Harry Potter và Hòn Đá Phù Thủy', NULL, NULL, 2, 2, 'vi', '2017', 1, 384, 'Tập đầu series Harry Potter', NULL, 'B-01-05', 95000, 3, 0, 0, 0, 'active', NULL, 0, 0, '2026-04-23 09:44:40', '2026-04-23 09:44:40', 0.00),
(4, '9786041093211', NULL, 'Tư Duy Ngược', NULL, NULL, 3, 1, 'vi', '2021', 1, 334, 'Khám phá sức mạnh của tư duy phản biện', NULL, 'A-02-01', 110000, 8, 8, 0, 0, 'active', NULL, 0, 1, '2026-04-23 09:44:40', '2026-05-11 14:48:51', 4.00),
(5, '9786043567890', NULL, 'Bố Già Bố Nghèo', NULL, NULL, 5, 3, 'vi', '2020', 1, 264, 'Bài học tài chính từ hai người cha', NULL, 'C-01-02', 89000, 5, 5, 0, 0, 'active', NULL, 0, 0, '2026-04-23 09:44:40', '2026-05-05 16:24:54', 0.00),
(6, '9786042345217', NULL, 'Sapiens', NULL, NULL, 4, 5, 'vi', '2019', 1, 575, 'Lược sử loài người', NULL, 'D-01-01', 149000, 4, 3, 0, 0, 'active', NULL, 0, 0, '2026-04-23 09:44:40', '2026-05-11 14:48:51', 4.00),
(7, '9786041789023', NULL, 'Dế Mèn Phiêu Lưu Ký', NULL, NULL, 2, 6, 'vi', '2015', 1, 168, 'Tác phẩm kinh điển của văn học thiếu nhi', NULL, 'E-01-01', 45000, 10, 7, 0, 0, 'active', NULL, 0, 0, '2026-04-23 09:44:40', '2026-04-23 09:44:40', 0.00),
(8, '9786041002345', NULL, 'Người Giàu Có Nhất Thành Babylon', NULL, NULL, 3, 3, 'vi', '2022', 1, 192, 'Bí quyết tích lũy tài sản', NULL, 'C-01-05', 78000, 6, 6, 0, 0, 'active', NULL, 0, 0, '2026-04-23 09:44:40', '2026-05-11 14:48:51', 5.00),
(9, '9786043445671', NULL, 'Cà Phê Cùng Tony', NULL, NULL, 1, 1, 'vi', '2020', 1, 280, 'Góc nhìn hài hước về cuộc sống', NULL, 'A-03-02', 65000, 5, 4, 0, 0, 'active', NULL, 0, 0, '2026-04-23 09:44:40', '2026-04-23 09:44:40', 0.00),
(10, '9786041554328', NULL, 'Tuổi Thơ Dữ Dội', NULL, NULL, 2, 2, 'vi', '2016', 1, 356, 'Truyện về tuổi trẻ trong kháng chiến', NULL, 'B-03-01', 55000, 8, 6, 0, 0, 'active', NULL, 0, 0, '2026-04-23 09:44:40', '2026-04-23 09:44:40', 0.00),
(12, '', NULL, 'kinh tế vĩ mô', NULL, NULL, 6, 11, 'en', '2026', 1, 99, 'giạy làm giàu oki', '', '', 3000, 7, 7, 0, 0, 'active', NULL, 0, 0, '2026-05-06 13:02:11', '2026-05-11 14:48:51', 4.00),
(15, '7', NULL, 'lịch sử cổ đại', NULL, NULL, 6, 13, 'vi', '2026', 1, 66, 'sách hay lắm huyến huyễn nhớ đọc nhé', 'https://upload.wikimedia.org/wikibooks/vi/2/2c/B%C3%ACa_s%C3%A1ch_Harry_Potter_ph%E1%BA%A7n_3.jpg?utm_source=vi.wikibooks.org&utm_campaign=index&utm_content=thumbnail_unscaled&_=20210806031231', '', 19000, 1, 0, 0, 0, 'active', NULL, 0, 2, '2026-05-06 13:34:46', '2026-05-16 15:37:27', 4.00),
(16, '23', NULL, 'thất nghiệp IT', NULL, NULL, 6, 14, 'vi', '2026', 1, 36, 'sách giạy bạn cách kiếm tiền nghành IT', 'https://artcity.vn/wp-content/uploads/2020/07/thiet-ke-bia-sach-dep-01.jpg', '', 20000, 36, 36, 0, 0, 'active', NULL, 0, 1, '2026-05-07 14:25:52', '2026-05-11 14:48:51', 4.00),
(17, '23qưe3', NULL, 'tien dat và thành công', NULL, NULL, 2, 13, 'vi', '2026', 1, 366, 'sách hay phù hợp cho những bạn muosn phát triển bản thân muốn làm giàu', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTW-KlIB4E25pEKHyN_wQtTPXvDQVlzPEfpbg&s', '', 100000000, 12, 12, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:08:07', '2026-05-16 15:30:18', 4.00),
(18, '9786041149565', NULL, 'Nghệ Thuật Nói Trước Công Chúng', NULL, 'The Art of Public Speaking', 1, 1, 'vi', '2019', 1, 400, 'Bí quyết để tự tin thuyết trình và nói trước đám đông', 'https://m.media-amazon.com/images/I/71TQt5xLpWL.jpg', 'A-01-03', 95000, 3, 3, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:39', '2026-05-15 23:10:39', 0.00),
(19, '9786041149566', NULL, 'Veronika Quyết Định Chết', NULL, 'Veronika Decides to Die', 4, 2, 'vi', '2018', 1, 256, 'Câu chuyện về ý nghĩa của sự sống và cái chết', 'https://images-na.ssl-images-amazon.com/images/I/81xY4jzYqzL.jpg', 'B-02-04', 78000, 4, 4, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:39', '2026-05-15 23:10:39', 0.00),
(20, '9786041149567', NULL, 'Người Chiến Thắng Cô Đơn', NULL, 'O Vencedor Está Só', 4, 2, 'vi', '2017', 1, 480, 'Tác phẩm về thế giới giải trí và sự cô đơn của thành công', 'https://m.media-amazon.com/images/I/81ZxRqQqJxL.jpg', 'B-02-05', 125000, 3, 3, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:40', '2026-05-15 23:10:40', 0.00),
(21, '9786041149568', NULL, 'Harry Potter Và Phòng Chứa Bí Mật', NULL, 'Harry Potter and the Chamber of Secrets', 2, 2, 'vi', '2017', 1, 416, 'Tập 2 trong series Harry Potter', 'https://m.media-amazon.com/images/I/81S0-HS8wcL.jpg', 'B-01-06', 105000, 4, 4, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:40', '2026-05-15 23:10:40', 0.00),
(22, '9786041149569', NULL, 'Harry Potter Và Tên Tù Nhân Ngục Azkaban', NULL, 'Harry Potter and the Prisoner of Azkaban', 2, 2, 'vi', '2018', 1, 480, 'Tập 3 trong series Harry Potter', 'https://m.media-amazon.com/images/I/81dDcDZ3RiL.jpg', 'B-01-07', 115000, 4, 4, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:40', '2026-05-15 23:10:40', 0.00),
(23, '9786041149570', NULL, 'Cho Tôi Xin Một Vé Đi Tuổi Thơ', NULL, NULL, 2, 2, 'vi', '2019', 1, 280, 'Tác phẩm đầy kỷ niệm về tuổi thơ', 'https://cdn0.fahasa.com/media/catalog/product/cache/1/image/9df78eab33525d08d6e5fb8d27136e95/i/m/image_195002_1_41537.jpg', 'B-03-02', 65000, 6, 6, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:40', '2026-05-15 23:10:40', 0.00),
(24, '9786041149571', NULL, 'Mắt Biếc', NULL, NULL, 2, 2, 'vi', '2018', 1, 320, 'Truyện tình cảm nổi tiếng của Nguyễn Nhật Ánh', 'https://cdn0.fahasa.com/media/catalog/product/cache/1/image/9df78eab33525d08d6e5fb8d27136e95/9/7/9786042072790.jpg', 'B-03-03', 72000, 5, 5, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:40', '2026-05-15 23:10:40', 0.00),
(25, '9786041149572', NULL, 'Võ Sĩ Bọ Ngựa', NULL, NULL, 2, 6, 'vi', '2016', 1, 120, 'Câu chuyện về thế giới côn trùng đầy màu sắc', 'https://cdn0.fahasa.com/media/catalog/product/8/9/9786042179697_1.jpg', 'E-01-02', 35000, 5, 5, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:40', '2026-05-15 23:10:40', 0.00),
(26, '9786041149573', NULL, 'Dòng Tiền', NULL, 'Cashflow Quadrant', 5, 3, 'vi', '2019', 1, 320, 'Hướng dẫn đạt tự do tài chính qua 4 vòng quay tiền tệ', 'https://m.media-amazon.com/images/I/71ZxRqQqJxL.jpg', 'C-01-03', 99000, 4, 4, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:40', '2026-05-15 23:10:40', 0.00),
(27, '9786041149574', NULL, 'Homo Deus', NULL, 'Homo Deus: A Brief History of Tomorrow', 4, 5, 'vi', '2020', 1, 520, 'Tầm nhìn về tương lai của nhân loại', 'https://m.media-amazon.com/images/I/81ZxRqQqJxL.jpg', 'D-01-02', 159000, 3, 3, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:40', '2026-05-15 23:10:40', 0.00),
(28, '9786041149575', NULL, 'Cho Và Nhận', NULL, 'Give and Take', 3, 1, 'vi', '2020', 1, 360, 'Tại sao người giúp đỡ người khác lại thành công', 'https://m.media-amazon.com/images/I/71ZxRqQqJxL.jpg', 'A-02-02', 125000, 4, 4, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:40', '2026-05-15 23:10:40', 0.00),
(29, '9786041149576', NULL, '7 Bí Mật Về Tiền Bạc', NULL, 'The Richest Man in Babylon - The Seven Cures', 3, 3, 'vi', '2021', 1, 128, '7 bài học tài chính từ người giàu nhất Babylon', 'https://m.media-amazon.com/images/I/71ZxRqQqJxL.jpg', 'C-01-06', 55000, 5, 5, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:40', '2026-05-15 23:10:40', 0.00),
(30, '9786041149577', NULL, 'Sống Đơn Giản - Hạnh Phúc Hơn', NULL, NULL, 1, 1, 'vi', '2022', 1, 240, 'Cuốn sách về lối sống tối giản và hạnh phúc', 'https://cdn0.fahasa.com/media/catalog/product/6/0/6041063860321_1.jpg', 'A-03-03', 69000, 5, 5, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:40', '2026-05-15 23:10:40', 0.00),
(31, '9786041149578', NULL, 'Con Thỏ Flopsy Và Những Câu Chuyện Khác', NULL, 'The Tale of Peter Rabbit', 2, 6, 'vi', '2015', 1, 96, 'Những câu chuyện cổ tích kinh điển cho thiếu nhi', 'https://m.media-amazon.com/images/I/81ZxRqQqJxL.jpg', 'E-01-03', 28000, 6, 6, 0, 0, 'active', NULL, 0, 0, '2026-05-15 23:10:40', '2026-05-15 23:10:40', 0.00),
(32, 'KT002', NULL, 'Cha Giàu Cha Nghèo', NULL, NULL, 3, 11, 'vi', '2020', 1, 336, 'Sách về tư duy tài chính cá nhân.', 'https://images-na.ssl-images-amazon.com/images/I/81BE7eeKzAL.jpg', 'A1-01', 120000, 10, 10, 0, 0, 'active', 'kinh tế,tài chính', 0, 0, '2026-05-15 23:18:11', '2026-05-16 15:24:57', 4.00),
(33, 'KT003', NULL, 'Bí Mật Tư Duy Triệu Phú', NULL, NULL, 3, 11, 'vi', '2021', 1, 280, 'Xây dựng tư duy làm giàu.', 'https://images-na.ssl-images-amazon.com/images/I/71VQpybE9rL.jpg', 'A1-02', 110000, 8, 8, 0, 0, 'active', 'kinh tế,đầu tư', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.70),
(34, 'KT004', NULL, 'Nhà Đầu Tư Thông Minh', NULL, NULL, 3, 11, 'vi', '2019', 1, 420, 'Kiến thức đầu tư chứng khoán cơ bản.', 'https://images-na.ssl-images-amazon.com/images/I/91vC4D6ZLxL.jpg', 'A1-03', 185000, 6, 6, 0, 0, 'active', 'kinh tế,chứng khoán', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.80),
(35, 'KT005', NULL, 'Dạy Con Làm Giàu', NULL, NULL, 3, 11, 'vi', '2022', 1, 300, 'Tư duy tài chính cho người trẻ.', 'https://salt.tikicdn.com/cache/w1200/ts/product/68/f4/56/8d7e84fd0ef2e2f7a7f93e63b1d4d8b5.jpg', 'A1-04', 99000, 12, 12, 0, 0, 'active', 'kinh tế,tài chính', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.50),
(36, 'KT006', NULL, 'Tâm Lý Học Về Tiền', NULL, NULL, 3, 11, 'vi', '2023', 1, 260, 'Hiểu cách con người sử dụng tiền.', 'https://images-na.ssl-images-amazon.com/images/I/71g2ednj0JL.jpg', 'A1-05', 135000, 7, 7, 0, 0, 'active', 'kinh tế,tâm lý', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.80),
(37, 'KH002', NULL, 'Lược Sử Thời Gian', NULL, NULL, 2, 4, 'vi', '2018', 1, 350, 'Tác phẩm nổi tiếng về vật lý vũ trụ.', 'https://images-na.ssl-images-amazon.com/images/I/81pQPZAFWbL.jpg', 'B1-01', 160000, 8, 8, 0, 0, 'active', 'khoa học,vật lý', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.90),
(38, 'KH003', NULL, 'Nguồn Gốc Các Loài', NULL, NULL, 2, 4, 'vi', '2017', 1, 500, 'Tác phẩm nền tảng của sinh học tiến hóa.', 'https://images-na.ssl-images-amazon.com/images/I/71hV7S9F0XL.jpg', 'B1-02', 175000, 5, 5, 0, 0, 'active', 'khoa học,sinh học', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.60),
(39, 'KH004', NULL, 'Cosmos', NULL, NULL, 2, 4, 'vi', '2022', 1, 420, 'Khám phá vũ trụ và thiên văn học.', 'https://images-na.ssl-images-amazon.com/images/I/91Cnrbd3JwL.jpg', 'B1-03', 190000, 9, 9, 0, 0, 'active', 'khoa học,vũ trụ', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.80),
(40, 'KH005', NULL, 'Thiên Tài Bên Trái Kẻ Điên Bên Phải', NULL, NULL, 2, 4, 'vi', '2021', 1, 380, 'Khám phá tâm lý học và khoa học não bộ.', 'https://salt.tikicdn.com/cache/w1200/ts/product/15/89/9c/01cbdfce34dc74d30afb3cfd5401397f.jpg', 'B1-04', 125000, 10, 10, 0, 0, 'active', 'khoa học,tâm lý', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.70),
(41, 'KH006', NULL, 'Gen Vị Kỷ', NULL, NULL, 2, 4, 'vi', '2020', 1, 310, 'Nghiên cứu về di truyền học.', 'https://images-na.ssl-images-amazon.com/images/I/71LS8gJ0PXL.jpg', 'B1-05', 145000, 7, 7, 0, 0, 'active', 'khoa học,gen', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.50),
(42, 'KN002', NULL, 'Đắc Nhân Tâm', NULL, NULL, 1, 14, 'vi', '2019', 1, 320, 'Nghệ thuật giao tiếp và ứng xử.', 'https://images-na.ssl-images-amazon.com/images/I/71EwoNQypZL.jpg', 'C1-01', 99000, 15, 15, 0, 0, 'active', 'kỹ năng,giao tiếp', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 5.00),
(43, 'KN003', NULL, '7 Thói Quen Hiệu Quả', NULL, NULL, 1, 14, 'vi', '2021', 1, 400, 'Rèn luyện thói quen thành công.', 'https://images-na.ssl-images-amazon.com/images/I/71QKQ9mwV7L.jpg', 'C1-02', 145000, 8, 8, 0, 0, 'active', 'kỹ năng,phát triển bản thân', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.80),
(44, 'KN004', NULL, 'Nghĩ Giàu Làm Giàu', NULL, NULL, 1, 14, 'vi', '2020', 1, 360, 'Tư duy thành công và làm giàu.', 'https://images-na.ssl-images-amazon.com/images/I/71UypkUjStL.jpg', 'C1-03', 118000, 11, 11, 0, 0, 'active', 'kỹ năng,tư duy', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.70),
(45, 'KN005', NULL, 'Kỹ Năng Quản Lý Thời Gian', NULL, NULL, 1, 14, 'vi', '2023', 1, 240, 'Phương pháp quản lý công việc hiệu quả.', 'https://salt.tikicdn.com/cache/w1200/ts/product/4b/67/e3/58dc8a9b4a0d51cb07cdbcdaadbca9e2.jpg', 'C1-04', 85000, 13, 13, 0, 0, 'active', 'kỹ năng,thời gian', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.30),
(46, 'KN006', NULL, 'Sức Mạnh Tiềm Thức', NULL, NULL, 1, 14, 'vi', '2022', 1, 290, 'Khai phá tiềm năng bản thân.', 'https://images-na.ssl-images-amazon.com/images/I/81drfTT9ZfL.jpg', 'C1-05', 125000, 9, 9, 0, 0, 'active', 'kỹ năng,tâm lý', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.60),
(47, 'LS002', NULL, 'Sapiens Lược Sử Loài Người', NULL, NULL, 6, 5, 'vi', '2020', 1, 498, 'Lịch sử phát triển của loài người.', 'https://images-na.ssl-images-amazon.com/images/I/713jIoMO3UL.jpg', 'D1-01', 210000, 6, 6, 0, 0, 'active', 'lịch sử,nhân loại', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.90),
(48, 'LS003', NULL, 'Homo Deus', NULL, NULL, 6, 5, 'vi', '2021', 1, 450, 'Tương lai của nhân loại.', 'https://images-na.ssl-images-amazon.com/images/I/81S7LLSSpVL.jpg', 'D1-02', 195000, 5, 5, 0, 0, 'active', 'lịch sử,tương lai', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.70),
(49, 'LS004', NULL, 'Lịch Sử Việt Nam', NULL, NULL, 6, 5, 'vi', '2019', 1, 520, 'Tổng quan lịch sử Việt Nam.', 'https://salt.tikicdn.com/cache/w1200/ts/product/68/70/8d/9c4e7f72a70e89d4cf5c93d3536bc3a2.jpg', 'D1-03', 180000, 8, 8, 0, 0, 'active', 'lịch sử,việt nam', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.50),
(50, 'LS005', NULL, 'Chiến Tranh Tiền Tệ', NULL, NULL, 6, 5, 'vi', '2018', 1, 410, 'Lịch sử tài chính và chiến tranh.', 'https://images-na.ssl-images-amazon.com/images/I/81B9Xxq7jYL.jpg', 'D1-04', 165000, 7, 7, 0, 0, 'active', 'lịch sử,tài chính', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.40),
(51, 'TT002', NULL, 'Mắt Biếc', NULL, NULL, 4, 13, 'vi', '2017', 1, 290, 'Tiểu thuyết nổi tiếng của Nguyễn Nhật Ánh.', 'https://images-na.ssl-images-amazon.com/images/I/81vpsIs58WL.jpg', 'E1-01', 95000, 20, 20, 0, 0, 'active', 'tiểu thuyết,tình cảm', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.90),
(52, 'TT003', NULL, 'Tôi Thấy Hoa Vàng Trên Cỏ Xanh', NULL, NULL, 4, 13, 'vi', '2016', 1, 320, 'Tuổi thơ và ký ức làng quê.', 'https://images-na.ssl-images-amazon.com/images/I/81dQwQlmAXL.jpg', 'E1-02', 105000, 14, 14, 0, 0, 'active', 'tiểu thuyết,tuổi thơ', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.80),
(53, 'TT004', NULL, 'Harry Potter Và Hòn Đá Phù Thủy', NULL, NULL, 4, 13, 'vi', '2015', 1, 450, 'Tiểu thuyết phép thuật nổi tiếng.', 'https://images-na.ssl-images-amazon.com/images/I/81YOuOGFCJL.jpg', 'E1-03', 220000, 10, 10, 0, 0, 'active', 'tiểu thuyết,fantasy', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 5.00),
(54, 'TT005', NULL, 'Nhà Giả Kim', NULL, NULL, 4, 13, 'vi', '2019', 1, 250, 'Hành trình theo đuổi ước mơ.', 'https://images-na.ssl-images-amazon.com/images/I/71aFt4+OTOL.jpg', 'E1-04', 115000, 11, 11, 0, 0, 'active', 'tiểu thuyết,truyền cảm hứng', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:21:39', 5.00),
(55, 'TT006', NULL, 'Rừng Na Uy', NULL, NULL, 4, 13, 'vi', '2020', 1, 390, 'Tiểu thuyết nổi tiếng của Haruki Murakami.', 'https://images-na.ssl-images-amazon.com/images/I/81zqVhvbHbL.jpg', 'E1-05', 175000, 6, 6, 0, 0, 'active', 'tiểu thuyết,tâm lý', 0, 0, '2026-05-15 23:18:11', '2026-05-15 23:18:11', 4.60);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_book_authors`
--

CREATE TABLE `wp_lib_book_authors` (
  `book_id` int(11) NOT NULL,
  `author_id` int(11) NOT NULL,
  `role` varchar(20) DEFAULT 'author',
  `sort_order` tinyint(3) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_book_authors`
--

INSERT INTO `wp_lib_book_authors` (`book_id`, `author_id`, `role`, `sort_order`) VALUES
(2, 2, 'author', 0),
(3, 3, 'author', 0),
(4, 8, 'author', 0),
(5, 6, 'author', 0),
(6, 7, 'author', 0),
(7, 5, 'author', 0),
(8, 10, 'author', 0),
(9, 9, 'author', 0),
(10, 4, 'author', 0),
(17, 1, 'author', 0),
(17, 10, 'author', 0),
(18, 1, 'author', 0),
(19, 2, 'author', 0),
(20, 2, 'author', 0),
(21, 3, 'author', 0),
(22, 3, 'author', 0),
(23, 4, 'author', 0),
(24, 4, 'author', 0),
(25, 5, 'author', 0),
(26, 6, 'author', 0),
(27, 7, 'author', 0),
(28, 8, 'author', 0),
(29, 10, 'author', 0),
(30, 9, 'author', 0),
(31, 3, 'author', 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_book_copies`
--

CREATE TABLE `wp_lib_book_copies` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `barcode` varchar(50) NOT NULL,
  `book_condition` varchar(20) DEFAULT 'good',
  `acquired_date` date DEFAULT NULL,
  `acquired_price` decimal(12,0) DEFAULT 0,
  `source` varchar(20) DEFAULT 'purchase',
  `notes` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'available',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_book_copies`
--

INSERT INTO `wp_lib_book_copies` (`id`, `book_id`, `barcode`, `book_condition`, `acquired_date`, `acquired_price`, `source`, `notes`, `status`, `created_at`) VALUES
(1, 1, 'BC-0001-01', 'good', NULL, 0, 'purchase', NULL, 'borrowed', '2026-04-23 09:44:40'),
(2, 1, 'BC-0001-02', 'good', NULL, 0, 'purchase', NULL, 'borrowed', '2026-04-23 09:44:40'),
(3, 1, 'BC-0001-03', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-04-23 09:44:40'),
(4, 2, 'BC-0002-01', 'good', NULL, 0, 'purchase', NULL, 'borrowed', '2026-04-23 09:44:40'),
(5, 2, 'BC-0002-02', 'good', NULL, 0, 'purchase', NULL, 'borrowed', '2026-04-23 09:44:40'),
(6, 3, 'BC-0003-01', 'good', NULL, 0, 'purchase', NULL, 'borrowed', '2026-04-23 09:44:40'),
(7, 4, 'BC-0004-01', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-04-23 09:44:40'),
(8, 5, 'BC-0005-01', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-04-23 09:44:40'),
(9, 6, 'BC-0006-01', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-04-23 09:44:40'),
(10, 6, 'BC-0006-02', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-04-23 09:44:40'),
(11, 7, 'BC-0007-01', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-04-23 09:44:40'),
(12, 7, 'BC-0007-02', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-04-23 09:44:40'),
(13, 8, 'BC-0008-01', 'new', NULL, 0, 'purchase', NULL, 'available', '2026-04-23 09:44:40'),
(14, 9, 'BC-0009-01', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-04-23 09:44:40'),
(15, 10, 'BC-0010-01', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-04-23 09:44:40'),
(17, 12, 'BC-0012-01', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-06 13:02:11'),
(18, 12, 'BC-0012-02', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-06 13:02:11'),
(19, 12, 'BC-0012-03', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-06 13:02:11'),
(20, 12, 'BC-0012-04', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-06 13:02:12'),
(21, 12, 'BC-0012-05', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-06 13:02:12'),
(22, 12, 'BC-0012-06', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-06 13:02:12'),
(23, 12, 'BC-0012-07', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-06 13:02:12'),
(24, 15, 'BC-0015-01', 'good', NULL, 0, 'purchase', NULL, 'borrowed', '2026-05-06 13:34:46'),
(25, 16, 'BC-0016-01', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:52'),
(26, 16, 'BC-0016-02', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:52'),
(27, 16, 'BC-0016-03', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(28, 16, 'BC-0016-04', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(29, 16, 'BC-0016-05', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(30, 16, 'BC-0016-06', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(31, 16, 'BC-0016-07', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(32, 16, 'BC-0016-08', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(33, 16, 'BC-0016-09', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(34, 16, 'BC-0016-10', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(35, 16, 'BC-0016-11', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(36, 16, 'BC-0016-12', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(37, 16, 'BC-0016-13', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(38, 16, 'BC-0016-14', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(39, 16, 'BC-0016-15', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(40, 16, 'BC-0016-16', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(41, 16, 'BC-0016-17', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(42, 16, 'BC-0016-18', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(43, 16, 'BC-0016-19', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(44, 16, 'BC-0016-20', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(45, 16, 'BC-0016-21', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(46, 16, 'BC-0016-22', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:53'),
(47, 16, 'BC-0016-23', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(48, 16, 'BC-0016-24', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(49, 16, 'BC-0016-25', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(50, 16, 'BC-0016-26', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(51, 16, 'BC-0016-27', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(52, 16, 'BC-0016-28', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(53, 16, 'BC-0016-29', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(54, 16, 'BC-0016-30', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(55, 16, 'BC-0016-31', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(56, 16, 'BC-0016-32', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(57, 16, 'BC-0016-33', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(58, 16, 'BC-0016-34', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(59, 16, 'BC-0016-35', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(60, 16, 'BC-0016-36', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-07 14:25:54'),
(61, 17, 'BC-0017-01', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-15 23:08:07'),
(62, 17, 'BC-0017-02', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-15 23:08:07'),
(63, 17, 'BC-0017-03', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-15 23:08:07'),
(64, 17, 'BC-0017-04', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-15 23:08:07'),
(65, 17, 'BC-0017-05', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-15 23:08:07'),
(66, 17, 'BC-0017-06', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-15 23:08:07'),
(67, 17, 'BC-0017-07', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-15 23:08:07'),
(68, 17, 'BC-0017-08', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-15 23:08:07'),
(69, 17, 'BC-0017-09', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-15 23:08:07'),
(70, 17, 'BC-0017-10', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-15 23:08:07'),
(71, 17, 'BC-0017-11', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-15 23:08:07'),
(72, 17, 'BC-0017-12', 'good', NULL, 0, 'purchase', NULL, 'available', '2026-05-15 23:08:07');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_categories`
--

CREATE TABLE `wp_lib_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `sort_order` int(5) DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_categories`
--

INSERT INTO `wp_lib_categories` (`id`, `name`, `slug`, `description`, `parent_id`, `image_url`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Kỹ năng sống', 'ky-nang-song', 'Sách phát triển bản thân và kỹ năng mềm', NULL, NULL, 1, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(2, 'Văn học', 'van-hoc', 'Tiểu thuyết, truyện ngắn, thơ ca', NULL, NULL, 2, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(3, 'Kinh doanh', 'kinh-doanh', 'Quản trị, marketing, tài chính', NULL, NULL, 3, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(4, 'Khoa học', 'khoa-hoc', 'Khoa học tự nhiên và công nghệ', NULL, NULL, 4, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(5, 'Lịch sử', 'lich-su', 'Lịch sử Việt Nam và thế giới', NULL, NULL, 5, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(6, 'Thiếu nhi', 'thieu-nhi', 'Sách dành cho trẻ em', NULL, NULL, 6, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(7, 'Triết học', 'triet-hoc', 'Tư tưởng và triết học', NULL, NULL, 7, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(8, 'Tâm lý học', 'tam-ly-hoc', 'Tâm lý và hành vi con người', NULL, NULL, 8, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(9, 'Ngoại ngữ', 'ngoai-ngu', 'Học tiếng Anh, Nhật, Hàn...', NULL, NULL, 9, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(11, 'kinh tế', 'kinh-te', 'dạy làm giàu', NULL, NULL, 0, '2026-05-06 12:59:06', '2026-05-06 12:59:06'),
(13, 'tiểu thuyết', 'tieu-thuyet', 'giới trẻ mê đọc', NULL, NULL, 0, '2026-05-06 12:59:59', '2026-05-06 12:59:59'),
(14, 'kỹ năng', 'ky-nang', 'dạy kỹ năng sống', NULL, NULL, 0, '2026-05-06 13:00:36', '2026-05-06 13:00:36');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_countries`
--

CREATE TABLE `wp_lib_countries` (
  `id` smallint(6) NOT NULL,
  `code` char(2) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_countries`
--

INSERT INTO `wp_lib_countries` (`id`, `code`, `name`) VALUES
(1, 'VN', 'Việt Nam'),
(2, 'US', 'Hoa Kỳ'),
(3, 'GB', 'Vương quốc Anh'),
(4, 'FR', 'Pháp'),
(5, 'DE', 'Đức'),
(6, 'JP', 'Nhật Bản'),
(7, 'BR', 'Brazil'),
(8, 'AU', 'Australia');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_daily_stats`
--

CREATE TABLE `wp_lib_daily_stats` (
  `id` int(11) NOT NULL,
  `stat_date` date NOT NULL,
  `total_loans` int(11) DEFAULT 0,
  `total_returns` int(11) DEFAULT 0,
  `total_overdue` int(11) DEFAULT 0,
  `total_fines` decimal(12,0) DEFAULT 0,
  `new_members` int(11) DEFAULT 0,
  `new_books` int(11) DEFAULT 0,
  `active_members` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_fines`
--

CREATE TABLE `wp_lib_fines` (
  `id` int(11) NOT NULL,
  `loan_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `fine_type` varchar(20) NOT NULL DEFAULT 'overdue',
  `amount` decimal(12,0) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `paid_amount` decimal(12,0) DEFAULT 0,
  `paid_at` datetime DEFAULT NULL,
  `collected_by` bigint(20) DEFAULT NULL,
  `payment_method` varchar(20) DEFAULT 'cash',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_fines`
--

INSERT INTO `wp_lib_fines` (`id`, `loan_id`, `member_id`, `fine_type`, `amount`, `description`, `status`, `paid_amount`, `paid_at`, `collected_by`, `payment_method`, `created_at`) VALUES
(1, 4, 5, 'overdue', 1126000, 'Quá hạn 563 ngày', 'paid', 1126000, '2026-05-05 09:26:27', NULL, 'cash', '2026-05-05 16:24:54'),
(2, 1, 1, 'overdue', 1134000, 'Quá hạn 567 ngày', 'paid', 1134000, '2026-05-05 09:26:33', NULL, 'cash', '2026-05-05 16:24:59'),
(3, 2, 2, 'overdue', 1140000, 'Quá hạn 570 ngày', 'paid', 1140000, '2026-05-05 09:26:38', NULL, 'cash', '2026-05-05 16:25:03');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_loans`
--

CREATE TABLE `wp_lib_loans` (
  `id` int(11) NOT NULL,
  `loan_code` varchar(30) NOT NULL,
  `member_id` int(11) NOT NULL,
  `copy_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `issued_by` bigint(20) DEFAULT NULL,
  `returned_by` bigint(20) DEFAULT NULL,
  `loan_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `renewals` tinyint(3) NOT NULL DEFAULT 0,
  `max_renewals` tinyint(3) NOT NULL DEFAULT 2,
  `fine_per_day` decimal(10,0) NOT NULL DEFAULT 2000,
  `overdue_days` smallint(6) DEFAULT 0,
  `fine_amount` decimal(12,0) DEFAULT 0,
  `fine_paid` decimal(12,0) DEFAULT 0,
  `fine_paid_date` date DEFAULT NULL,
  `fine_status` varchar(20) DEFAULT 'none',
  `book_condition_out` varchar(20) DEFAULT 'good',
  `book_condition_in` varchar(20) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_loans`
--

INSERT INTO `wp_lib_loans` (`id`, `loan_code`, `member_id`, `copy_id`, `book_id`, `issued_by`, `returned_by`, `loan_date`, `due_date`, `return_date`, `renewals`, `max_renewals`, `fine_per_day`, `overdue_days`, `fine_amount`, `fine_paid`, `fine_paid_date`, `fine_status`, `book_condition_out`, `book_condition_in`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'LN2024001', 1, 1, 1, NULL, NULL, '2024-10-01', '2024-10-15', '2026-05-05', 0, 2, 2000, 567, 1134000, 1134000, '2026-05-05', 'paid', 'good', 'good', 'returned', NULL, '2026-04-23 09:44:40', '2026-05-05 16:26:33'),
(2, 'LN2024002', 2, 4, 2, NULL, NULL, '2024-09-28', '2024-10-12', '2026-05-05', 0, 2, 2000, 570, 1140000, 1140000, '2026-05-05', 'paid', 'good', 'good', 'returned', NULL, '2026-04-23 09:44:40', '2026-05-05 16:26:38'),
(3, 'LN2024003', 3, 6, 3, NULL, NULL, '2024-09-20', '2024-10-04', NULL, 0, 2, 2000, 0, 0, 0, NULL, 'none', 'good', NULL, 'overdue', NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40'),
(4, 'LN2024004', 5, 8, 5, NULL, NULL, '2024-10-05', '2024-10-19', '2026-05-05', 0, 2, 2000, 563, 1126000, 1126000, '2026-05-05', 'paid', 'good', 'good', 'returned', NULL, '2026-04-23 09:44:40', '2026-05-05 16:26:27'),
(5, 'LN20260510877', 12, 4, 2, 1, NULL, '2026-05-10', '2026-05-24', '2026-05-11', 0, 2, 2000, 0, 0, 0, NULL, 'none', 'good', 'good', 'returned', NULL, '2026-05-10 09:42:12', '2026-05-11 13:29:57'),
(6, 'LN20260510466', 11, 7, 4, 1, NULL, '2026-05-10', '2026-05-31', '2026-05-11', 1, 2, 2000, 0, 0, 0, NULL, 'none', 'good', 'good', 'returned', NULL, '2026-05-10 09:47:01', '2026-05-11 13:30:01'),
(7, 'LN20260510838', 12, 24, 15, 1, NULL, '2026-05-10', '2026-05-24', '2026-05-11', 0, 2, 2000, 0, 0, 0, NULL, 'none', 'good', 'good', 'returned', NULL, '2026-05-11 00:10:38', '2026-05-11 13:28:11'),
(8, 'LN20260511230', 12, 25, 16, 1, NULL, '2026-05-11', '2026-05-25', '2026-05-11', 0, 2, 2000, 0, 0, 0, NULL, 'none', 'good', 'good', 'returned', NULL, '2026-05-11 14:05:52', '2026-05-11 14:06:05'),
(9, 'LN20260511501', 12, 1, 1, 1, NULL, '2026-05-11', '2026-06-08', NULL, 2, 2, 2000, 0, 0, 0, NULL, 'none', 'good', NULL, 'active', NULL, '2026-05-11 20:32:04', '2026-05-13 15:12:59'),
(10, 'LN20260516960', 12, 4, 2, 1, NULL, '2026-05-16', '2026-05-30', NULL, 0, 2, 2000, 0, 0, 0, NULL, 'none', 'good', NULL, 'active', NULL, '2026-05-16 08:47:01', '2026-05-16 08:47:01'),
(11, 'LN20260516249', 17, 5, 2, 1, NULL, '2026-05-16', '2026-06-06', NULL, 1, 2, 2000, 0, 0, 0, NULL, 'none', 'good', NULL, 'active', NULL, '2026-05-16 08:47:05', '2026-05-16 08:47:30'),
(12, 'LN20260516201', 19, 2, 1, 1, NULL, '2026-05-16', '2026-05-30', NULL, 0, 2, 2000, 0, 0, 0, NULL, 'none', 'good', NULL, 'active', NULL, '2026-05-16 15:37:13', '2026-05-16 15:37:13'),
(13, 'LN20260516233', 19, 24, 15, 1, NULL, '2026-05-16', '2026-06-13', NULL, 2, 2, 2000, 0, 0, 0, NULL, 'none', 'good', NULL, 'active', NULL, '2026-05-16 15:37:27', '2026-05-16 15:38:41');

--
-- Bẫy `wp_lib_loans`
--
DELIMITER $$
CREATE TRIGGER `trg_after_loan_return` AFTER UPDATE ON `wp_lib_loans` FOR EACH ROW BEGIN

    IF NEW.status = 'returned'
       AND OLD.status <> 'returned' THEN

        UPDATE wp_lib_reservations
        SET status = 'returned'
        WHERE id = (
            SELECT id
            FROM (
                SELECT id
                FROM wp_lib_reservations
                WHERE member_id = NEW.member_id
                  AND book_id = NEW.book_id
                  AND status = 'fulfilled'
                ORDER BY id DESC
                LIMIT 1
            ) AS latestReservation
        );

    END IF;

END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_members`
--

CREATE TABLE `wp_lib_members` (
  `id` int(11) NOT NULL,
  `wp_user_id` bigint(20) DEFAULT NULL,
  `firebase_uid` varchar(128) DEFAULT NULL,
  `card_number` varchar(20) NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `id_card` varchar(20) DEFAULT NULL,
  `member_type` varchar(20) DEFAULT 'public',
  `email` varchar(200) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `avatar_url` varchar(500) DEFAULT NULL,
  `department` varchar(200) DEFAULT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `max_borrow` tinyint(3) NOT NULL DEFAULT 5,
  `current_borrow` tinyint(3) NOT NULL DEFAULT 0,
  `total_borrowed` int(11) NOT NULL DEFAULT 0,
  `total_fines` decimal(12,0) NOT NULL DEFAULT 0,
  `unpaid_fines` decimal(12,0) NOT NULL DEFAULT 0,
  `card_issued` date DEFAULT NULL,
  `card_expiry` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_verified` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_members`
--

INSERT INTO `wp_lib_members` (`id`, `wp_user_id`, `firebase_uid`, `card_number`, `full_name`, `gender`, `birth_date`, `id_card`, `member_type`, `email`, `phone`, `address`, `avatar_url`, `department`, `student_id`, `max_borrow`, `current_borrow`, `total_borrowed`, `total_fines`, `unpaid_fines`, `card_issued`, `card_expiry`, `status`, `notes`, `created_at`, `updated_at`, `is_verified`) VALUES
(1, NULL, NULL, 'TV001', 'Nguyễn Văn Thành', NULL, NULL, NULL, 'student', 'thanh.nv@sv.edu.vn', '0901234561', NULL, NULL, NULL, NULL, 5, 0, 0, 1134000, 0, '2023-09-01', '2025-09-01', 'active', NULL, '2026-04-23 09:44:40', '2026-05-05 16:26:33', 0),
(2, NULL, NULL, 'TV002', 'Lê Thị Hương', NULL, NULL, NULL, 'teacher', 'huong.lt@school.edu.vn', '0901234562', NULL, NULL, NULL, NULL, 7, 0, 0, 1140000, 0, '2023-01-15', '2025-01-15', 'active', NULL, '2026-04-23 09:44:40', '2026-05-05 16:26:38', 0),
(3, NULL, NULL, 'TV003', 'Trần Quốc Minh', NULL, NULL, NULL, 'student', 'minh.tq@sv.edu.vn', '0901234563', NULL, NULL, NULL, NULL, 5, 0, 0, 0, 0, '2023-09-01', '2025-09-01', 'active', NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40', 0),
(4, NULL, NULL, 'TV004', 'Phạm Thị Lan', NULL, NULL, NULL, 'public', 'lan.pt@gmail.com', '0901234564', NULL, NULL, NULL, NULL, 3, 0, 0, 0, 0, '2024-01-10', '2026-01-10', 'active', NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40', 0),
(5, NULL, NULL, 'TV005', 'Đỗ Văn Hải', NULL, NULL, NULL, 'student', 'hai.dv@sv.edu.vn', '0901234565', NULL, NULL, NULL, NULL, 5, 0, 0, 1126000, 0, '2024-02-20', '2026-02-20', 'active', NULL, '2026-04-23 09:44:40', '2026-05-05 16:26:27', 0),
(7, NULL, NULL, 'TV007', 'Hoàng Minh Tuấn', NULL, NULL, NULL, 'student', 'tuan.hm@sv.edu.vn', '0901234567', NULL, NULL, NULL, NULL, 5, 0, 0, 0, 0, '2024-03-15', '2026-03-15', 'active', NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40', 0),
(8, NULL, NULL, 'TV008', 'Bùi Thị Ngọc', NULL, NULL, NULL, 'public', 'ngoc.bt@yahoo.com', '0901234568', NULL, NULL, NULL, NULL, 3, 0, 0, 0, 0, '2024-01-05', '2026-01-05', 'active', NULL, '2026-04-23 09:44:40', '2026-04-23 09:44:40', 0),
(9, NULL, 'AdXZEUTN1wayh4tqayRbS0MhdOL2', 'TV91755456', 'trandat77', NULL, NULL, NULL, 'public', 'trandat2612004@gmail.com', NULL, NULL, NULL, NULL, NULL, 5, 0, 0, 0, 0, '2026-05-05', '2028-05-05', 'active', NULL, '2026-05-05 18:01:19', '2026-05-05 18:01:19', 0),
(10, NULL, 'Tzgu5iqsRjgU08ce55rI8POSaql1', 'TV50037280', 'trandat77', NULL, NULL, NULL, 'public', 'trandat2612005@gmail.com', NULL, NULL, NULL, NULL, NULL, 5, 0, 0, 0, 0, '2026-05-07', '2028-05-07', 'active', NULL, '2026-05-07 13:54:25', '2026-05-07 13:54:25', 0),
(11, NULL, 'ddrqgZ4LQwUEYgtfKZoVyekKIWH2', 'TV98855990', 'Tran dat 26', 'Nam', NULL, NULL, 'public', 'trandat2612004@gmail.com', '0838606188', 'Thai binh', NULL, NULL, NULL, 5, 0, 1, 0, 0, '2026-05-07', '2028-05-07', 'active', NULL, '2026-05-07 16:21:39', '2026-05-11 13:30:01', 0),
(12, NULL, 'apixO0FbSiWr151mgFPy4ziefm23', 'TV55797031', 'datdz', 'Nam', NULL, NULL, 'public', 'trandat2612005d@gmail.com', '0838606188', 'Thai binh', NULL, NULL, NULL, 5, 2, 5, 0, 0, '2026-05-08', '2028-05-08', 'active', NULL, '2026-05-08 12:21:15', '2026-05-16 08:47:01', 1),
(13, NULL, 'Q6BEYLddDTfYUU5G080LRpguktw1', 'TV63792387', 'trandat77', NULL, NULL, NULL, 'public', 'trandat77@gmail.com', NULL, NULL, NULL, NULL, NULL, 5, 0, 0, 0, 0, '2026-05-11', '2028-05-11', 'active', NULL, '2026-05-11 00:26:06', '2026-05-11 00:26:06', 0),
(14, NULL, '2O2NF82tU6PkUQYQhsRfc43dwlE2', 'TV93722062', 'dat29339', NULL, NULL, NULL, 'public', 'wdt12612004@gmail.com', NULL, NULL, NULL, NULL, NULL, 5, 0, 0, 0, 0, '2026-05-13', '2028-05-13', 'active', NULL, '2026-05-13 13:40:49', '2026-05-13 13:42:38', 1),
(15, NULL, 'YRYCWQcG8vQB0hiKoPvTX42a8iF2', 'TV59350646', 'dat', NULL, NULL, NULL, 'public', 'dat@gmail.com', NULL, NULL, NULL, NULL, NULL, 5, 0, 0, 0, 0, '2026-05-13', '2028-05-13', 'active', NULL, '2026-05-13 15:40:45', '2026-05-13 15:40:45', 0),
(16, NULL, 'QWRgpQzdQzXlw1vdtyp7gdGHCrV2', 'TV62746974', 'huy13', 'Nam', NULL, NULL, 'public', 'huy@gmail.com', '', '10 ddieem nha thay', NULL, NULL, NULL, 5, 0, 0, 0, 0, '2026-05-14', '2028-05-14', 'active', NULL, '2026-05-14 17:17:06', '2026-05-15 22:54:48', 0),
(17, NULL, 'iB8vowLasnZJTeKhkHKkM5a0Yry1', 'TV20392392', 'trandat77', 'Nam', NULL, NULL, 'public', 'trandat2612005d@gmail.com', '0838606188', 'Thai binh', NULL, NULL, NULL, 5, 1, 1, 0, 0, '2026-05-16', '2028-05-16', 'active', NULL, '2026-05-16 08:43:02', '2026-05-16 08:47:05', 1),
(18, NULL, 'vRRlhL1VHJgeOuyAHKjxq1nV5uJ2', 'TV03918115', 'trandat7', NULL, NULL, NULL, 'public', 'trandat2612005d@gmail.com', NULL, NULL, NULL, NULL, NULL, 5, 0, 0, 0, 0, '2026-05-16', '2028-05-16', 'active', NULL, '2026-05-16 15:22:20', '2026-05-16 15:22:20', 0),
(19, NULL, 'VmZmj3WdYGeM3wXGFncUEdWKQ592', 'TV36407963', 'Binhfhau', 'Nam', NULL, NULL, 'public', 'trandat2612005d@gmail.com', '0838606188', 'Thai binh', NULL, NULL, NULL, 5, 2, 2, 0, 0, '2026-05-16', '2028-05-16', 'active', NULL, '2026-05-16 15:28:53', '2026-05-16 15:37:28', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_notifications`
--

CREATE TABLE `wp_lib_notifications` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `type` varchar(30) NOT NULL,
  `subject` varchar(300) NOT NULL,
  `message` text NOT NULL,
  `channel` varchar(20) DEFAULT 'email',
  `is_read` tinyint(1) DEFAULT 0,
  `sent_at` datetime DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  `loan_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_notifications`
--

INSERT INTO `wp_lib_notifications` (`id`, `member_id`, `type`, `subject`, `message`, `channel`, `is_read`, `sent_at`, `read_at`, `loan_id`, `created_at`) VALUES
(1, 12, 'manual', 'chả sách cho bố', 'xem nhé =))))', 'email', 0, NULL, NULL, NULL, '2026-05-10 09:40:22'),
(2, 12, 'loan_created', 'Phieu muon sach LN20260510877', 'Ban da muon sach \"Nhà Giả Kim\". Han tra: 2026-05-24.', 'email', 0, NULL, NULL, 5, '2026-05-10 09:42:13'),
(3, 12, 'reservation_approved', 'Yeu cau muon sach da duoc chap nhan', 'Yeu cau muon sach \"Nhà Giả Kim\" da duoc chap nhan. Ma phieu: LN20260510877.', 'email', 0, NULL, NULL, 5, '2026-05-10 09:42:13'),
(4, 11, 'loan_created', 'Phieu muon sach LN20260510466', 'Ban da muon sach \"Tư Duy Ngược\". Han tra: 2026-05-24.', 'email', 0, NULL, NULL, 6, '2026-05-10 09:47:02'),
(5, 11, 'loan_renewed', 'Gia han phieu muon LN20260510466', 'Phieu muon LN20260510466 da duoc gia han den ngay 2026-05-31.', 'email', 0, NULL, NULL, 6, '2026-05-10 09:47:20'),
(6, 12, 'reservation_rejected', 'Yeu cau muon sach bi tu choi', 'Yeu cau muon sach \"Nhà Giả Kim\" bi tu choi.', 'email', 0, NULL, NULL, NULL, '2026-05-11 00:10:15'),
(7, 12, 'loan_created', 'Phieu muon sach LN20260510838', 'Ban da muon sach \"lịch sử cổ đại\". Han tra: 2026-05-24.', 'email', 0, NULL, NULL, 7, '2026-05-11 00:10:38'),
(8, 12, 'reservation_approved', 'Yeu cau muon sach da duoc chap nhan', 'Yeu cau muon sach \"lịch sử cổ đại\" da duoc chap nhan. Ma phieu: LN20260510838.', 'email', 0, NULL, NULL, 7, '2026-05-11 00:10:38'),
(9, 12, 'loan_created', 'Phieu muon sach LN20260511230', 'Ban da muon sach \"thất nghiệp IT\". Han tra: 2026-05-25.', 'email', 0, NULL, NULL, 8, '2026-05-11 14:05:53'),
(10, 12, 'reservation_approved', 'Yeu cau muon sach da duoc chap nhan', 'Yeu cau muon sach \"thất nghiệp IT\" da duoc chap nhan. Ma phieu: LN20260511230.', 'email', 0, NULL, NULL, 8, '2026-05-11 14:05:54'),
(11, 12, 'loan_created', 'Phieu muon sach LN20260511501', 'Ban da muon sach \"Đắc Nhân Tâm\". Han tra: 2026-05-25.', 'email', 0, NULL, NULL, 9, '2026-05-11 20:32:05'),
(12, 12, 'reservation_approved', 'Yeu cau muon sach da duoc chap nhan', 'Yeu cau muon sach \"Đắc Nhân Tâm\" da duoc chap nhan. Ma phieu: LN20260511501.', 'email', 0, NULL, NULL, 9, '2026-05-11 20:32:05'),
(13, 12, 'manual', 'quá hạn nhá em', 'em ơi em em chưa tài đâu', 'both', 0, NULL, NULL, NULL, '2026-05-13 14:50:57'),
(14, 12, 'loan_created', 'Phieu muon sach LN20260516960', 'Ban da muon sach \"Nhà Giả Kim\". Han tra: 2026-05-30.', 'email', 0, '2026-05-16 01:47:08', NULL, 10, '2026-05-16 08:47:08'),
(15, 17, 'loan_created', 'Phieu muon sach LN20260516249', 'Ban da muon sach \"Nhà Giả Kim\". Han tra: 2026-05-30.', 'email', 0, '2026-05-16 01:47:12', NULL, 11, '2026-05-16 08:47:12'),
(16, 12, 'reservation_approved', 'Yeu cau muon sach da duoc chap nhan', 'Yeu cau muon sach \"Nhà Giả Kim\" da duoc chap nhan. Ma phieu: LN20260516960.', 'email', 0, '2026-05-16 01:47:13', NULL, 10, '2026-05-16 08:47:13'),
(17, 17, 'reservation_approved', 'Yeu cau muon sach da duoc chap nhan', 'Yeu cau muon sach \"Nhà Giả Kim\" da duoc chap nhan. Ma phieu: LN20260516249.', 'email', 0, '2026-05-16 01:47:18', NULL, 11, '2026-05-16 08:47:18'),
(18, 19, 'loan_created', 'Phieu muon sach LN20260516201', 'Ban da muon sach \"Đắc Nhân Tâm\". Han tra: 2026-05-30.', 'email', 0, '2026-05-16 08:37:19', NULL, 12, '2026-05-16 15:37:19'),
(19, 19, 'reservation_approved', 'Yeu cau muon sach da duoc chap nhan', 'Yeu cau muon sach \"Đắc Nhân Tâm\" da duoc chap nhan. Ma phieu: LN20260516201.', 'email', 0, '2026-05-16 08:37:25', NULL, 12, '2026-05-16 15:37:25'),
(20, 19, 'loan_created', 'Phieu muon sach LN20260516233', 'Ban da muon sach \"lịch sử cổ đại\". Han tra: 2026-05-30.', 'email', 0, '2026-05-16 08:37:32', NULL, 13, '2026-05-16 15:37:32'),
(21, 19, 'reservation_approved', 'Yeu cau muon sach da duoc chap nhan', 'Yeu cau muon sach \"lịch sử cổ đại\" da duoc chap nhan. Ma phieu: LN20260516233.', 'email', 0, '2026-05-16 08:37:37', NULL, 13, '2026-05-16 15:37:37'),
(22, 19, 'reservation_rejected', 'Yeu cau muon sach bi tu choi', 'Yeu cau muon sach \"Bố Già Bố Nghèo\" bi tu choi.\nLy do: ko dc', 'email', 0, '2026-05-16 08:37:50', NULL, NULL, '2026-05-16 15:37:50'),
(23, 19, 'manual', 'admin', 'trả sach dung han', 'both', 0, '2026-05-16 08:41:54', NULL, NULL, '2026-05-16 15:41:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_publishers`
--

CREATE TABLE `wp_lib_publishers` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `short_name` varchar(50) DEFAULT NULL,
  `country_id` smallint(6) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `website` varchar(500) DEFAULT NULL,
  `logo_url` varchar(500) DEFAULT NULL,
  `established` year(4) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_publishers`
--

INSERT INTO `wp_lib_publishers` (`id`, `name`, `short_name`, `country_id`, `address`, `phone`, `email`, `website`, `logo_url`, `established`, `created_at`, `updated_at`) VALUES
(1, 'Nhà xuất bản Trẻ', 'NXB Trẻ', 1, '161B Lý Chính Thắng, Q.3, TP.HCM', '028 3931 6289', 'nxbtre@nxbtre.com.vn', NULL, NULL, NULL, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(2, 'Nhà xuất bản Kim Đồng', 'NXB Kim Đồng', 1, '55 Quang Trung, Hà Nội', '024 3943 4730', 'info@nxbkimdong.vn', NULL, NULL, NULL, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(3, 'Alphabooks', 'Alphabooks', 1, '36 Hoàng Cầu, Hà Nội', '024 3514 3068', 'info@alphabooks.vn', NULL, NULL, NULL, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(4, 'Nhà xuất bản Thế Giới', 'NXB Thế Giới', 1, '46 Trần Hưng Đạo, Hà Nội', '024 3825 3841', 'info@thegioi.com.vn', NULL, NULL, NULL, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(5, 'Nhà xuất bản Lao Động', 'NXB Lao Động', 1, '175 Giảng Võ, Hà Nội', '024 3851 5380', 'info@laodong.com.vn', NULL, NULL, NULL, '2026-04-23 09:44:39', '2026-04-23 09:44:39'),
(6, 'First News', 'First News', 1, '11H Nguyễn Thị Minh Khai, Q.1, TP.HCM', '028 3822 7979', 'firstnews@firstnews.com.vn', NULL, NULL, NULL, '2026-04-23 09:44:39', '2026-04-23 09:44:39');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_renewals`
--

CREATE TABLE `wp_lib_renewals` (
  `id` int(11) NOT NULL,
  `loan_id` int(11) NOT NULL,
  `renewed_by` bigint(20) DEFAULT NULL,
  `old_due_date` date NOT NULL,
  `new_due_date` date NOT NULL,
  `renewed_at` datetime NOT NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_renewals`
--

INSERT INTO `wp_lib_renewals` (`id`, `loan_id`, `renewed_by`, `old_due_date`, `new_due_date`, `renewed_at`, `notes`) VALUES
(1, 6, 1, '2026-05-24', '2026-05-31', '2026-05-10 09:47:20', '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_reservations`
--

CREATE TABLE `wp_lib_reservations` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `reserved_at` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime DEFAULT NULL,
  `notified_at` datetime DEFAULT NULL,
  `fulfilled_at` datetime DEFAULT NULL,
  `loan_id` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `approved_at` datetime DEFAULT NULL,
  `reject_reason` text DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_reservations`
--

INSERT INTO `wp_lib_reservations` (`id`, `member_id`, `book_id`, `reserved_at`, `expires_at`, `notified_at`, `fulfilled_at`, `loan_id`, `status`, `approved_at`, `reject_reason`, `notes`) VALUES
(1, 12, 15, '2026-05-09 15:36:53', '2026-05-12 15:36:53', NULL, '2026-05-10 17:10:38', 7, 'fulfilled', '2026-05-10 17:10:38', NULL, NULL),
(2, 12, 2, '2026-05-09 15:38:52', '2026-05-12 15:38:52', NULL, '2026-05-10 02:42:13', 5, 'fulfilled', '2026-05-10 02:42:13', NULL, NULL),
(3, 12, 2, '2026-05-11 00:08:34', '2026-05-14 00:08:34', NULL, NULL, NULL, 'rejected', NULL, '', NULL),
(4, 12, 12, '2026-05-11 00:22:22', '2026-05-14 00:22:22', NULL, NULL, NULL, 'cancelled', NULL, NULL, NULL),
(5, 12, 1, '2026-05-11 13:34:49', '2026-05-14 13:34:49', NULL, '2026-05-11 13:32:05', 9, 'fulfilled', '2026-05-11 13:32:05', NULL, NULL),
(6, 12, 16, '2026-05-11 13:43:45', '2026-05-14 13:43:45', NULL, '2026-05-11 07:05:54', 8, 'returned', '2026-05-11 07:05:54', NULL, NULL),
(7, 12, 2, '2026-05-15 18:48:44', '2026-05-18 18:48:44', NULL, '2026-05-16 01:47:08', 10, 'fulfilled', '2026-05-16 01:47:08', NULL, NULL),
(8, 17, 2, '2026-05-16 08:45:15', '2026-05-19 08:45:15', NULL, '2026-05-16 01:47:12', 11, 'fulfilled', '2026-05-16 01:47:12', NULL, NULL),
(9, 19, 5, '2026-05-16 15:36:21', '2026-05-19 15:36:21', NULL, NULL, NULL, 'rejected', NULL, 'ko dc', NULL),
(10, 19, 15, '2026-05-16 15:36:28', '2026-05-19 15:36:28', NULL, '2026-05-16 08:37:32', 13, 'fulfilled', '2026-05-16 08:37:32', NULL, NULL),
(11, 19, 24, '2026-05-16 15:36:33', '2026-05-19 15:36:33', NULL, NULL, NULL, 'cancelled', NULL, NULL, NULL),
(12, 19, 1, '2026-05-16 15:36:39', '2026-05-19 15:36:39', NULL, '2026-05-16 08:37:19', 12, 'fulfilled', '2026-05-16 08:37:19', NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_reviews`
--

CREATE TABLE `wp_lib_reviews` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `loan_id` int(11) DEFAULT NULL,
  `rating` int(11) NOT NULL,
  `review_text` text DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT 0,
  `approved_by` bigint(20) DEFAULT NULL,
  `helpful_votes` int(11) DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_reviews`
--

INSERT INTO `wp_lib_reviews` (`id`, `book_id`, `member_id`, `loan_id`, `rating`, `review_text`, `is_approved`, `approved_by`, `helpful_votes`, `created_at`) VALUES
(1, 15, 9, NULL, 5, 'Chuyen chan quas ys khong hieeu luon', 1, NULL, 0, '2026-05-07 09:43:42'),
(2, 15, 10, NULL, 4, 'Ko hay nha', 1, NULL, 0, '2026-05-07 13:54:54'),
(3, 12, 10, NULL, 4, 'Cung dduocjw', 1, NULL, 0, '2026-05-07 14:28:43'),
(4, 1, 10, NULL, 4, 'Cuxng dduocj as banj neen docj nha', 1, NULL, 0, '2026-05-07 14:29:07'),
(5, 2, 10, NULL, 4, 'Kja hay', 1, NULL, 0, '2026-05-07 14:29:22'),
(6, 4, 10, NULL, 4, 'Sach meo', 1, NULL, 0, '2026-05-07 14:31:17'),
(7, 8, 10, NULL, 5, 'Cung hay as', 1, NULL, 0, '2026-05-07 15:00:07'),
(8, 16, 10, NULL, 4, 'Khas hay dday chu ae', 1, NULL, 0, '2026-05-07 15:06:21'),
(9, 6, 11, NULL, 4, 'Sach cungx hay', 1, NULL, 0, '2026-05-08 11:05:08'),
(10, 2, 11, NULL, 4, 'Hay', 1, NULL, 0, '2026-05-08 11:18:12'),
(11, 15, 11, NULL, 3, 'Cunh hay', 1, NULL, 0, '2026-05-08 11:18:34'),
(12, 16, 12, NULL, 4, 'Hay', 1, NULL, 0, '2026-05-11 00:07:32'),
(13, 1, 12, NULL, 5, 'Chans', 1, NULL, 0, '2026-05-11 01:16:44'),
(14, 2, 12, NULL, 3, 'Thu vien teej', 1, NULL, 0, '2026-05-11 13:25:50'),
(15, 54, 16, NULL, 5, 'Hay ddos', 1, NULL, 0, '2026-05-15 23:21:39'),
(16, 1, 17, NULL, 3, 'Hay', 1, NULL, 0, '2026-05-16 08:43:31'),
(17, 32, 18, NULL, 4, 'Hay', 1, NULL, 0, '2026-05-16 15:24:57'),
(18, 17, 19, NULL, 4, 'Hay lam nha', 1, NULL, 0, '2026-05-16 15:30:18');

--
-- Bẫy `wp_lib_reviews`
--
DELIMITER $$
CREATE TRIGGER `trg_review_delete` AFTER DELETE ON `wp_lib_reviews` FOR EACH ROW BEGIN
    UPDATE wp_lib_books
    SET average_rating = (
        SELECT IFNULL(AVG(rating), 0)
        FROM wp_lib_reviews
        WHERE book_id = OLD.book_id
          AND is_approved = 1
    )
    WHERE id = OLD.book_id;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_review_insert` AFTER INSERT ON `wp_lib_reviews` FOR EACH ROW BEGIN
    UPDATE wp_lib_books
    SET average_rating = (
        SELECT IFNULL(AVG(rating), 0)
        FROM wp_lib_reviews
        WHERE book_id = NEW.book_id
          AND is_approved = 1
    )
    WHERE id = NEW.book_id;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_review_update` AFTER UPDATE ON `wp_lib_reviews` FOR EACH ROW BEGIN
    UPDATE wp_lib_books
    SET average_rating = (
        SELECT IFNULL(AVG(rating), 0)
        FROM wp_lib_reviews
        WHERE book_id = NEW.book_id
          AND is_approved = 1
    )
    WHERE id = NEW.book_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wp_lib_settings`
--

CREATE TABLE `wp_lib_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` varchar(20) DEFAULT 'string',
  `description` varchar(500) DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wp_lib_settings`
--

INSERT INTO `wp_lib_settings` (`setting_key`, `setting_value`, `setting_type`, `description`, `updated_at`) VALUES
('fine_per_day', '2000', 'integer', 'Phí phạt mỗi ngày trễ (VNĐ)', '2026-04-23 09:44:40'),
('library_address', '123 Nguyễn Huệ, Q.1, TP.HCM', 'string', 'Địa chỉ thư viện', '2026-04-23 09:44:40'),
('library_email', 'admin@library.vn', 'string', 'Email liên hệ', '2026-04-23 09:44:40'),
('library_name', 'Thư Viện Trung Tâm TP.HCM', 'string', 'Tên thư viện', '2026-04-23 09:44:40'),
('library_phone', '028 3823 4567', 'string', 'Số điện thoại', '2026-04-23 09:44:40'),
('loan_period_days', '14', 'integer', 'Số ngày mượn mặc định', '2026-04-23 09:44:40'),
('max_books_public', '3', 'integer', NULL, '2026-04-23 09:44:41'),
('max_books_student', '5', 'integer', NULL, '2026-04-23 09:44:40'),
('max_books_teacher', '7', 'integer', NULL, '2026-04-23 09:44:41'),
('max_renewals', '2', 'integer', 'Số lần gia hạn tối đa', '2026-04-23 09:44:40'),
('reminder_days_before', '3', 'integer', NULL, '2026-04-23 09:44:41');

-- --------------------------------------------------------

--
-- Cấu trúc cho view `vw_active_loans`
--
DROP TABLE IF EXISTS `vw_active_loans`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_active_loans`  AS SELECT `l`.`id` AS `id`, `l`.`loan_code` AS `loan_code`, `l`.`loan_date` AS `loan_date`, `l`.`due_date` AS `due_date`, to_days(curdate()) - to_days(`l`.`due_date`) AS `overdue_days`, `l`.`status` AS `status`, `m`.`card_number` AS `card_number`, `m`.`full_name` AS `member_name`, `b`.`title` AS `book_title`, `cp`.`barcode` AS `barcode` FROM (((`wp_lib_loans` `l` join `wp_lib_members` `m` on(`l`.`member_id` = `m`.`id`)) join `wp_lib_books` `b` on(`l`.`book_id` = `b`.`id`)) join `wp_lib_book_copies` `cp` on(`l`.`copy_id` = `cp`.`id`)) WHERE `l`.`status` in ('active','overdue') ;

-- --------------------------------------------------------

--
-- Cấu trúc cho view `vw_books_overview`
--
DROP TABLE IF EXISTS `vw_books_overview`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_books_overview`  AS SELECT `b`.`id` AS `id`, `b`.`isbn` AS `isbn`, `b`.`title` AS `title`, `b`.`published_year` AS `published_year`, `b`.`language` AS `language`, `b`.`total_copies` AS `total_copies`, `b`.`available_copies` AS `available_copies`, `b`.`borrow_count` AS `borrow_count`, `b`.`price` AS `price`, `b`.`location_shelf` AS `location_shelf`, `b`.`status` AS `status`, `c`.`name` AS `category_name`, `p`.`name` AS `publisher_name` FROM ((`wp_lib_books` `b` left join `wp_lib_categories` `c` on(`b`.`category_id` = `c`.`id`)) left join `wp_lib_publishers` `p` on(`b`.`publisher_id` = `p`.`id`)) ;

-- --------------------------------------------------------

--
-- Cấu trúc cho view `vw_overdue_loans`
--
DROP TABLE IF EXISTS `vw_overdue_loans`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_overdue_loans`  AS SELECT `vw_active_loans`.`id` AS `id`, `vw_active_loans`.`loan_code` AS `loan_code`, `vw_active_loans`.`loan_date` AS `loan_date`, `vw_active_loans`.`due_date` AS `due_date`, `vw_active_loans`.`overdue_days` AS `overdue_days`, `vw_active_loans`.`status` AS `status`, `vw_active_loans`.`card_number` AS `card_number`, `vw_active_loans`.`member_name` AS `member_name`, `vw_active_loans`.`book_title` AS `book_title`, `vw_active_loans`.`barcode` AS `barcode` FROM `vw_active_loans` WHERE `vw_active_loans`.`overdue_days` > 0 ;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `wp_lib_activity_logs`
--
ALTER TABLE `wp_lib_activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_log_user` (`user_id`),
  ADD KEY `idx_log_date` (`created_at`);

--
-- Chỉ mục cho bảng `wp_lib_authors`
--
ALTER TABLE `wp_lib_authors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_author_country` (`country_id`);

--
-- Chỉ mục cho bảng `wp_lib_books`
--
ALTER TABLE `wp_lib_books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_isbn` (`isbn`),
  ADD KEY `fk_book_publisher` (`publisher_id`),
  ADD KEY `fk_book_category` (`category_id`),
  ADD KEY `idx_title` (`title`(100));

--
-- Chỉ mục cho bảng `wp_lib_book_authors`
--
ALTER TABLE `wp_lib_book_authors`
  ADD PRIMARY KEY (`book_id`,`author_id`),
  ADD KEY `fk_ba_author` (`author_id`);

--
-- Chỉ mục cho bảng `wp_lib_book_copies`
--
ALTER TABLE `wp_lib_book_copies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_barcode` (`barcode`),
  ADD KEY `fk_copy_book` (`book_id`);

--
-- Chỉ mục cho bảng `wp_lib_categories`
--
ALTER TABLE `wp_lib_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_slug` (`slug`),
  ADD KEY `fk_parent` (`parent_id`);

--
-- Chỉ mục cho bảng `wp_lib_countries`
--
ALTER TABLE `wp_lib_countries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_code` (`code`);

--
-- Chỉ mục cho bảng `wp_lib_daily_stats`
--
ALTER TABLE `wp_lib_daily_stats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_stat_date` (`stat_date`);

--
-- Chỉ mục cho bảng `wp_lib_fines`
--
ALTER TABLE `wp_lib_fines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_fine_loan` (`loan_id`),
  ADD KEY `fk_fine_member` (`member_id`);

--
-- Chỉ mục cho bảng `wp_lib_loans`
--
ALTER TABLE `wp_lib_loans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_loan_code` (`loan_code`),
  ADD KEY `fk_loan_member` (`member_id`),
  ADD KEY `fk_loan_copy` (`copy_id`),
  ADD KEY `fk_loan_book` (`book_id`),
  ADD KEY `idx_loan_status` (`status`),
  ADD KEY `idx_due_date` (`due_date`);

--
-- Chỉ mục cho bảng `wp_lib_members`
--
ALTER TABLE `wp_lib_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_card_number` (`card_number`),
  ADD UNIQUE KEY `firebase_uid` (`firebase_uid`),
  ADD KEY `idx_member_status` (`status`);

--
-- Chỉ mục cho bảng `wp_lib_notifications`
--
ALTER TABLE `wp_lib_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notif_member` (`member_id`);

--
-- Chỉ mục cho bảng `wp_lib_publishers`
--
ALTER TABLE `wp_lib_publishers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pub_country` (`country_id`);

--
-- Chỉ mục cho bảng `wp_lib_renewals`
--
ALTER TABLE `wp_lib_renewals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_renewal_loan` (`loan_id`);

--
-- Chỉ mục cho bảng `wp_lib_reservations`
--
ALTER TABLE `wp_lib_reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_res_member` (`member_id`),
  ADD KEY `fk_res_book` (`book_id`);

--
-- Chỉ mục cho bảng `wp_lib_reviews`
--
ALTER TABLE `wp_lib_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_review_book` (`book_id`),
  ADD KEY `fk_review_member` (`member_id`);

--
-- Chỉ mục cho bảng `wp_lib_settings`
--
ALTER TABLE `wp_lib_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `wp_lib_activity_logs`
--
ALTER TABLE `wp_lib_activity_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `wp_lib_authors`
--
ALTER TABLE `wp_lib_authors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `wp_lib_books`
--
ALTER TABLE `wp_lib_books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT cho bảng `wp_lib_book_copies`
--
ALTER TABLE `wp_lib_book_copies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT cho bảng `wp_lib_categories`
--
ALTER TABLE `wp_lib_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `wp_lib_countries`
--
ALTER TABLE `wp_lib_countries`
  MODIFY `id` smallint(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `wp_lib_daily_stats`
--
ALTER TABLE `wp_lib_daily_stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `wp_lib_fines`
--
ALTER TABLE `wp_lib_fines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `wp_lib_loans`
--
ALTER TABLE `wp_lib_loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `wp_lib_members`
--
ALTER TABLE `wp_lib_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT cho bảng `wp_lib_notifications`
--
ALTER TABLE `wp_lib_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT cho bảng `wp_lib_publishers`
--
ALTER TABLE `wp_lib_publishers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `wp_lib_renewals`
--
ALTER TABLE `wp_lib_renewals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `wp_lib_reservations`
--
ALTER TABLE `wp_lib_reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `wp_lib_reviews`
--
ALTER TABLE `wp_lib_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `wp_lib_authors`
--
ALTER TABLE `wp_lib_authors`
  ADD CONSTRAINT `wp_lib_authors_ibfk_1` FOREIGN KEY (`country_id`) REFERENCES `wp_lib_countries` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `wp_lib_books`
--
ALTER TABLE `wp_lib_books`
  ADD CONSTRAINT `wp_lib_books_ibfk_1` FOREIGN KEY (`publisher_id`) REFERENCES `wp_lib_publishers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `wp_lib_books_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `wp_lib_categories` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `wp_lib_book_authors`
--
ALTER TABLE `wp_lib_book_authors`
  ADD CONSTRAINT `wp_lib_book_authors_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `wp_lib_books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wp_lib_book_authors_ibfk_2` FOREIGN KEY (`author_id`) REFERENCES `wp_lib_authors` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `wp_lib_book_copies`
--
ALTER TABLE `wp_lib_book_copies`
  ADD CONSTRAINT `wp_lib_book_copies_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `wp_lib_books` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `wp_lib_categories`
--
ALTER TABLE `wp_lib_categories`
  ADD CONSTRAINT `wp_lib_categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `wp_lib_categories` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `wp_lib_fines`
--
ALTER TABLE `wp_lib_fines`
  ADD CONSTRAINT `wp_lib_fines_ibfk_1` FOREIGN KEY (`loan_id`) REFERENCES `wp_lib_loans` (`id`),
  ADD CONSTRAINT `wp_lib_fines_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `wp_lib_members` (`id`);

--
-- Các ràng buộc cho bảng `wp_lib_loans`
--
ALTER TABLE `wp_lib_loans`
  ADD CONSTRAINT `wp_lib_loans_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `wp_lib_members` (`id`),
  ADD CONSTRAINT `wp_lib_loans_ibfk_2` FOREIGN KEY (`copy_id`) REFERENCES `wp_lib_book_copies` (`id`),
  ADD CONSTRAINT `wp_lib_loans_ibfk_3` FOREIGN KEY (`book_id`) REFERENCES `wp_lib_books` (`id`);

--
-- Các ràng buộc cho bảng `wp_lib_notifications`
--
ALTER TABLE `wp_lib_notifications`
  ADD CONSTRAINT `wp_lib_notifications_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `wp_lib_members` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `wp_lib_publishers`
--
ALTER TABLE `wp_lib_publishers`
  ADD CONSTRAINT `wp_lib_publishers_ibfk_1` FOREIGN KEY (`country_id`) REFERENCES `wp_lib_countries` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `wp_lib_renewals`
--
ALTER TABLE `wp_lib_renewals`
  ADD CONSTRAINT `wp_lib_renewals_ibfk_1` FOREIGN KEY (`loan_id`) REFERENCES `wp_lib_loans` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `wp_lib_reservations`
--
ALTER TABLE `wp_lib_reservations`
  ADD CONSTRAINT `wp_lib_reservations_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `wp_lib_members` (`id`),
  ADD CONSTRAINT `wp_lib_reservations_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `wp_lib_books` (`id`);

--
-- Các ràng buộc cho bảng `wp_lib_reviews`
--
ALTER TABLE `wp_lib_reviews`
  ADD CONSTRAINT `wp_lib_reviews_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `wp_lib_books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wp_lib_reviews_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `wp_lib_members` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
