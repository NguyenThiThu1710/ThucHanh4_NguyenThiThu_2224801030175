-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 08, 2026 lúc 06:41 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `books`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tblbooks`
--

CREATE TABLE `tblbooks` (
  `id_book` int(11) NOT NULL,
  `id_subject` int(11) NOT NULL,
  `name_book` varchar(150) NOT NULL,
  `price` int(11) NOT NULL,
  `images` varchar(50) NOT NULL,
  `des` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tblbooks`
--

INSERT INTO `tblbooks` (`id_book`, `id_subject`, `name_book`, `price`, `images`, `des`) VALUES
(1, 6, 'Hướng dẫn tự học Photoshop CS(Photoshop 6.0)', 50000, 'TH005.jpg', ''),
(2, 2, 'Thủ Thuật Lập Trình Visual Basic 6', 65000, 'TH008.jpg', ''),
(3, 6, 'Quản Lý Chiến Lược', 100000, 'KT0003.jpg', ''),
(4, 6, 'Căn Bản Về Photoshop CS Tinh Chỉnh Và Xử Lý Màu', 85000, 'TH002.jpg', ''),
(5, 1, 'Visual Basic 2005 Tập 3, Quyển 2: Lập Trình Web', 50000, 'LTWeb2005.jpg', ''),
(6, 2, 'Giáo Trình Tin Học Cơ Bản', 120000, 'THCB.jpg', ''),
(7, 1, 'Oracle', 45000, 'Oracle.jpg', ''),
(8, 2, 'Mạng Máy Tính Và Hệ Thống Bảo Mật', 77000, 'KT0007.jpg', '<p>abcd</p>\r\n'),
(10, 1, 'Cán Bộ Quản Lý Trong Sản Xuất Công Nghiệp', 110000, 'KT0001.jpg', ''),
(11, 1, 'Quản Lý LÁN WANs', 100000, '130499.jpg', ''),
(12, 2, 'Lập Trình Web Và Cơ Sở Dữ Liệu', 78000, 'LTWeb2005.jpg', ''),
(13, 3, 'Tài Chính Tiền Tệ', 89000, 'KT0006.jpg', '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tblpublisher`
--

CREATE TABLE `tblpublisher` (
  `id_publisher` int(11) NOT NULL,
  `name_publisher` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tblpublisher`
--

INSERT INTO `tblpublisher` (`id_publisher`, `name_publisher`) VALUES
(1, 'Nhà xuất bản Trẻ'),
(2, 'NXB Thống kê'),
(3, 'Kim Đồng'),
(4, 'Đại học Quốc Gia'),
(5, 'Văn học nghệ thuật'),
(6, 'Văn hóa'),
(7, 'Lao động - Xã Hội'),
(8, 'Khoa học và Kỹ thuật');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tblsubject`
--

CREATE TABLE `tblsubject` (
  `id_subject` int(11) NOT NULL,
  `name_subject` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tblsubject`
--

INSERT INTO `tblsubject` (`id_subject`, `name_subject`) VALUES
(1, 'Ngoại Ngữ'),
(2, 'Công Nghệ Thông Tin'),
(3, 'Luật'),
(4, 'Văn Học'),
(6, 'Khoa Học Kỹ Thuật'),
(7, 'Nông Nghiệp'),
(8, 'Lịch sử, Địa lí'),
(9, 'Kinh tế'),
(10, 'Nghệ Thuật Sống');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tblusers`
--

CREATE TABLE `tblusers` (
  `id_user` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `pass` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tblusers`
--

INSERT INTO `tblusers` (`id_user`, `username`, `pass`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `tblbooks`
--
ALTER TABLE `tblbooks`
  ADD PRIMARY KEY (`id_book`);

--
-- Chỉ mục cho bảng `tblpublisher`
--
ALTER TABLE `tblpublisher`
  ADD PRIMARY KEY (`id_publisher`);

--
-- Chỉ mục cho bảng `tblsubject`
--
ALTER TABLE `tblsubject`
  ADD PRIMARY KEY (`id_subject`);

--
-- Chỉ mục cho bảng `tblusers`
--
ALTER TABLE `tblusers`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `tblbooks`
--
ALTER TABLE `tblbooks`
  MODIFY `id_book` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `tblpublisher`
--
ALTER TABLE `tblpublisher`
  MODIFY `id_publisher` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `tblsubject`
--
ALTER TABLE `tblsubject`
  MODIFY `id_subject` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `tblusers`
--
ALTER TABLE `tblusers`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
