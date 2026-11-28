-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 08, 2026 at 10:40 AM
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
-- Database: `champong_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `chi_tiet_don`
--

CREATE TABLE `chi_tiet_don` (
  `id` int(11) NOT NULL,
  `iddon` int(11) NOT NULL,
  `idsp` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `gia` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chi_tiet_don`
--

INSERT INTO `chi_tiet_don` (`id`, `iddon`, `idsp`, `so_luong`, `gia`) VALUES
(1, 1, 1, 2, 79000),
(2, 1, 3, 1, 129000),
(3, 2, 2, 1, 89000),
(4, 2, 6, 2, 29000),
(5, 3, 9, 1, 129000),
(6, 3, 8, 1, 35000),
(7, 4, 10, 2, 59000),
(8, 4, 4, 1, 39000),
(9, 5, 7, 3, 69000),
(10, 6, 1, 1, 79000),
(11, 6, 5, 2, 49000),
(12, 6, 11, 1, 39000);

-- --------------------------------------------------------

--
-- Table structure for table `don_hang`
--

CREATE TABLE `don_hang` (
  `id` int(11) NOT NULL,
  `iduser` int(11) NOT NULL,
  `ten_nguoi_nhan` varchar(100) NOT NULL,
  `sdt` varchar(15) NOT NULL,
  `dia_chi` varchar(255) NOT NULL,
  `ghi_chu` varchar(255) DEFAULT NULL,
  `tong` int(11) NOT NULL,
  `phuong_thuc` varchar(10) NOT NULL DEFAULT 'cod',
  `trang_thai` varchar(30) NOT NULL DEFAULT 'Chờ xác nhận',
  `ngay` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `don_hang`
--

INSERT INTO `don_hang` (`id`, `iduser`, `ten_nguoi_nhan`, `sdt`, `dia_chi`, `ghi_chu`, `tong`, `phuong_thuc`, `trang_thai`, `ngay`) VALUES
(1, 2, 'Nguyễn Văn A', '0912345678', '12 Trường Sơn, TP.HCM', '', 287000, 'cod', 'Chờ xác nhận', 'https://pub-c01038a3358d46e99877702c49ed7a8e.r2.dev/brands/truyen-thuyet-champong-a852c4633f7146089a299ae70ec011a7.webp'),
(2, 3, 'Nguyễn Minh Anh', '0987654321', '45 Nguyễn Thị Thập, Quận 7', 'Ít cay', 147000, 'vietqr', 'Chờ thanh toán', 'https://mms.img.susercontent.com/vn-11134513-7r98olsvgu5r4znb899@resize_ss1242x600!@crop_w1242_h600_cT'),
(3, 4, 'Trần Thanh Tùng', '0903111222', '88 Lê Văn Lương, Quận 7', 'Giao giờ hành chính', 164000, 'cod', 'Đang giao', 'https://down-vn.img.susercontent.com/vn-11134513-7r98o-lsu9bor78i4k78@resize_ss640x400'),
(4, 5, 'Lê Bảo Châu', '0938555666', '21 Huỳnh Tấn Phát, Quận 7', '', 157000, 'vietqr', 'Hoàn thành', 'https://cdn2.fptshop.com.vn/unsafe/1920x0/filters:format(webp):quality(75)/2023_11_3_638346373170840215_cach-lam-kim-chi.jpg'),
(5, 6, 'Phạm Quốc Cường', '0977333444', '5 Nguyễn Văn Linh, Bình Chánh', 'Gọi trước khi giao', 207000, 'cod', 'Đã hủy', 'https://vn-test-11.slatic.net/p/8bb00c6aa49101c0dd93fa048872eb55.jpg'),
(6, 2, 'Khách Hàng Mẫu', '0912345678', '12 Trường Sơn, TP.HCM', 'Thêm đũa', 216000, 'vietqr', 'Chờ xác nhận', 'https://tvfood.com.vn/vnt_upload/news/06_2023/nuoc_gao_rang_co_tac_dung_gi_1.png');

-- --------------------------------------------------------

--
-- Table structure for table `loai_san_pham`
--

CREATE TABLE `loai_san_pham` (
  `id` int(11) NOT NULL,
  `ten` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loai_san_pham`
--

INSERT INTO `loai_san_pham` (`id`, `ten`) VALUES
(1, 'Mì Hàn Quốc'),
(2, 'Món ăn kèm'),
(3, 'Đồ uống'),
(4, 'Combo tiết kiệm'),
(5, 'Tráng miệng');

-- --------------------------------------------------------

--
-- Table structure for table `san_pham`
--

CREATE TABLE `san_pham` (
  `id` int(11) NOT NULL,
  `idloai` int(11) NOT NULL,
  `ten` varchar(150) NOT NULL,
  `gia` int(11) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `hinh` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `san_pham`
--

INSERT INTO `san_pham` (`id`, `idloai`, `ten`, `gia`, `mo_ta`, `hinh`) VALUES
(1, 1, 'Mì Tương Đen Truyền Thuyết 1982', 79000, 'Sợi mì kéo tay dai giòn, sốt tương đen lên men truyền thống.', 'https://pub-c01038a3358d46e99877702c49ed7a8e.r2.dev/brands/truyen-thuyet-champong-a852c4633f7146089a299ae70ec011a7.webp'),
(2, 1, 'Jjamppong Hải Sản Cay', 89000, 'Mì cay nước dùng hải sản đậm vị, tôm mực tươi.', 'https://mms.img.susercontent.com/vn-11134513-7r98olsvgu5r4znb899@resize_ss1242x600!@crop_w1242_h600_cT'),
(3, 2, 'Tangsuyuk Heo Chua Ngọt', 129000, 'Thịt heo chiên giòn rưới sốt chua ngọt kiểu Hàn.', 'https://down-vn.img.susercontent.com/vn-11134513-7r98o-lsu9bor78i4k78@resize_ss640x400'),
(4, 2, 'Kimchi Cải Thảo Tự Làm', 39000, 'Kimchi cải thảo lên men tự nhiên, giòn và cay nhẹ.', 'https://cdn2.fptshop.com.vn/unsafe/1920x0/filters:format(webp):quality(75)/2023_11_3_638346373170840215_cach-lam-kim-chi.jpg'),
(5, 2, 'Eomuk-tang (Canh Chả Cá)', 49000, 'Canh chả cá nóng hổi, nước dùng ngọt thanh.', 'https://vn-test-11.slatic.net/p/8bb00c6aa49101c0dd93fa048872eb55.jpg'),
(6, 3, 'Sikhye Nước Gạo Ngọt', 29000, 'Thức uống gạo mạch nha truyền thống, giải ngấy sau món mì.', 'https://tvfood.com.vn/vnt_upload/news/06_2023/nuoc_gao_rang_co_tac_dung_gi_1.png'),
(7, 1, 'Ramyeon Kim Chi Cay', 69000, 'Mì ramyeon nấu cùng kimchi chua cay, topping trứng và hành lá.', 'https://daubepgiadinh.vn/wp-content/uploads/2018/04/mi-cay-han-quoc.jpg'),
(8, 3, 'Trà Yuja Mật Ong', 35000, 'Trà chanh yuja mật ong nóng hoặc đá, thơm dịu.', 'https://gomocoffee.com/wp-content/uploads/2026/01/tra-cam-que-mat-ong.png'),
(9, 4, 'Combo Mì Tương Đen + Kimchi + Sikhye', 129000, 'Một phần mì tương đen, một kimchi và một sikhye, rẻ hơn mua lẻ.', 'https://s3-hni02.higiocloud.vn/gppm2/prod/cms/posts/cach-lam-mi-tuong-den-ngon-chuan-han-quoc/ffa45aa3bc5a48238c6cef5b75978ab3.png'),
(10, 5, 'Bingsu Xoài Kiểu Hàn', 59000, 'Đá bào sữa phủ xoài tươi và trân châu.', 'https://mia.vn/media/uploads/blog-du-lich/bingsu-han-quoc-xoai-1726424258.jpg'),
(11, 5, 'Hotteok Mật Ong', 39000, 'Bánh rán nhân đường nâu, quế và hạt, ăn nóng.', 'https://cdn.shopify.com/s/files/1/0617/2497/files/banh-hotteok-nhan-mat-ong-samlip.jpg?v=1622621263');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` char(32) NOT NULL,
  `hoten` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `quyen` varchar(10) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `hoten`, `email`, `quyen`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'Quản trị viên', 'admin@champong.vn', 'admin'),
(2, 'khach', 'e10adc3949ba59abbe56e057f20f883e', 'Khách Hàng Mẫu', 'khach@champong.vn', 'user'),
(3, 'minhanh', 'e10adc3949ba59abbe56e057f20f883e', 'Nguyễn Minh Anh', 'minhanh@gmail.com', 'user'),
(4, 'thanhtung', 'e10adc3949ba59abbe56e057f20f883e', 'Trần Thanh Tùng', 'thanhtung@gmail.com', 'user'),
(5, 'baochau', 'e10adc3949ba59abbe56e057f20f883e', 'Lê Bảo Châu', 'baochau@gmail.com', 'user'),
(6, 'quoccuong', 'e10adc3949ba59abbe56e057f20f883e', 'Phạm Quốc Cường', 'quoccuong@gmail.com', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chi_tiet_don`
--
ALTER TABLE `chi_tiet_don`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ct_don` (`iddon`),
  ADD KEY `idx_ct_sp` (`idsp`);

--
-- Indexes for table `don_hang`
--
ALTER TABLE `don_hang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_dh_user` (`iduser`);

--
-- Indexes for table `loai_san_pham`
--
ALTER TABLE `loai_san_pham`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `san_pham`
--
ALTER TABLE `san_pham`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sp_loai` (`idloai`);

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
-- AUTO_INCREMENT for table `chi_tiet_don`
--
ALTER TABLE `chi_tiet_don`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `don_hang`
--
ALTER TABLE `don_hang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `loai_san_pham`
--
ALTER TABLE `loai_san_pham`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `san_pham`
--
ALTER TABLE `san_pham`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chi_tiet_don`
--
ALTER TABLE `chi_tiet_don`
  ADD CONSTRAINT `fk_ct_don` FOREIGN KEY (`iddon`) REFERENCES `don_hang` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ct_sp` FOREIGN KEY (`idsp`) REFERENCES `san_pham` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `don_hang`
--
ALTER TABLE `don_hang`
  ADD CONSTRAINT `fk_dh_user` FOREIGN KEY (`iduser`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `san_pham`
--
ALTER TABLE `san_pham`
  ADD CONSTRAINT `fk_sp_loai` FOREIGN KEY (`idloai`) REFERENCES `loai_san_pham` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
