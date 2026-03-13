-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th3 13, 2026 lúc 06:03 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `web_banhang`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietdonhang`
--

CREATE TABLE `chitietdonhang` (
  `MaDonHang` int(11) NOT NULL,
  `MaSP` int(11) NOT NULL,
  `TenSP` varchar(255) DEFAULT NULL,
  `HinhAnh` varchar(255) DEFAULT NULL,
  `SoLuong` int(11) DEFAULT NULL CHECK (`SoLuong` > 0),
  `DonGia` decimal(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chitietdonhang`
--

INSERT INTO `chitietdonhang` (`MaDonHang`, `MaSP`, `TenSP`, `HinhAnh`, `SoLuong`, `DonGia`) VALUES
(1, 41, NULL, NULL, 1, 1000000.00),
(12, 41, 'Yonex 100ZZ', 'tải xuống.jpg', 1, 1000000.00),
(13, 39, 'Lining Windstorm 72', '1773319638_tải xuống.webp', 1, 2100000.00),
(14, 41, NULL, NULL, 1, 1000000.00),
(16, 39, NULL, NULL, 1, 2100000.00),
(17, 39, NULL, NULL, 2, 2100000.00),
(18, 41, NULL, NULL, 1, 1000000.00),
(19, 18, NULL, NULL, 1, 650000.00),
(19, 25, NULL, NULL, 1, 1500000.00),
(19, 27, NULL, NULL, 1, 980000.00),
(19, 28, NULL, NULL, 1, 25000.00),
(19, 30, NULL, NULL, 1, 320000.00),
(19, 39, NULL, NULL, 1, 2100000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietgiohang`
--

CREATE TABLE `chitietgiohang` (
  `MaGioHang` int(11) NOT NULL,
  `MaSP` int(11) NOT NULL,
  `SoLuong` int(11) DEFAULT NULL CHECK (`SoLuong` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietkho`
--

CREATE TABLE `chitietkho` (
  `MaKho` int(11) NOT NULL,
  `MaSP` int(11) NOT NULL,
  `SoLuongTon` int(11) DEFAULT NULL CHECK (`SoLuongTon` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietphieunhap`
--

CREATE TABLE `chitietphieunhap` (
  `MaPhieuNhap` int(11) NOT NULL,
  `MaSP` int(11) NOT NULL,
  `SoLuongNhap` int(11) DEFAULT NULL CHECK (`SoLuongNhap` > 0),
  `DonGiaNhap` decimal(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danhgia`
--

CREATE TABLE `danhgia` (
  `MaDanhGia` int(11) NOT NULL,
  `MaSP` int(11) NOT NULL,
  `MaKH` int(11) NOT NULL,
  `SoSao` int(11) DEFAULT NULL CHECK (`SoSao` between 1 and 5),
  `NoiDung` text DEFAULT NULL,
  `TraLoi` text DEFAULT NULL,
  `NgayDanhGia` datetime DEFAULT current_timestamp(),
  `TrangThai` int(11) DEFAULT 0,
  `HinhAnh` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danhgia`
--

INSERT INTO `danhgia` (`MaDanhGia`, `MaSP`, `MaKH`, `SoSao`, `NoiDung`, `TraLoi`, `NgayDanhGia`, `TrangThai`, `HinhAnh`) VALUES
(2, 41, 29, 5, 'đẹp', 'Chẳng thế thì sao', '2026-03-13 19:36:44', 1, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danhmuc`
--

CREATE TABLE `danhmuc` (
  `MaDanhMuc` int(11) NOT NULL,
  `TenDanhMuc` varchar(100) NOT NULL,
  `MoTa` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danhmuc`
--

INSERT INTO `danhmuc` (`MaDanhMuc`, `TenDanhMuc`, `MoTa`) VALUES
(1, 'Vợt cầu lông', 'Các loại vợt thi đấu và phong trào'),
(2, 'Giày cầu lông', 'Giày chuyên dụng cầu lông'),
(3, 'Bao vợt', 'Bao đựng vợt cầu lông'),
(4, 'Quần áo cầu lông', 'Trang phục thi đấu cầu lông'),
(23, 'Ống Cầu Lông', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhang`
--

CREATE TABLE `donhang` (
  `MaDonHang` int(11) NOT NULL,
  `MaKH` int(11) DEFAULT NULL,
  `TenKH` varchar(255) DEFAULT NULL,
  `SDT` varchar(20) DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `NgayDat` datetime DEFAULT current_timestamp(),
  `TongTien` decimal(12,2) DEFAULT NULL,
  `PhuongThucTT` varchar(50) DEFAULT 'cod',
  `GhiChu` text DEFAULT NULL,
  `TrangThai` varchar(50) DEFAULT 'ChoDuyet',
  `PhiShip` decimal(10,2) DEFAULT 30000.00,
  `GiamGia` decimal(10,2) DEFAULT 0.00,
  `CodeVoucher` varchar(50) DEFAULT NULL,
  `KhachDaXem` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `donhang`
--

INSERT INTO `donhang` (`MaDonHang`, `MaKH`, `TenKH`, `SDT`, `DiaChi`, `Email`, `NgayDat`, `TongTien`, `PhuongThucTT`, `GhiChu`, `TrangThai`, `PhiShip`, `GiamGia`, `CodeVoucher`, `KhachDaXem`) VALUES
(1, 9, 'Bùi Duy', '0908888888', 'Đồng Nai, cc, cc', 'duy@gmail.com', '2026-03-13 17:04:25', 830000.00, 'momo', 'cc', 'Huy', 30000.00, 200000.00, 'TET2026', 0),
(12, 28, 'Lê văn lọ', '0901234567', 'cc, cc, cc', 'cc@gmail.com', '2026-03-13 17:38:05', 830000.00, 'momo', 'ss', 'Huy', 30000.00, 200000.00, 'TET2026', 3),
(13, 28, 'Lê văn lọ', '0901234567', 'cc, cc, cc', 'cc@gmail.com', '2026-03-13 17:43:03', 1930000.00, 'momo', 'sassss', 'Huy', 30000.00, 200000.00, 'TET2026', 3),
(14, 28, 'Lê văn lọ', '0901234567', 'cc, cc, cc', 'cc@gmail.com', '2026-03-13 17:49:13', 1030000.00, 'momo', '', 'Huy', 30000.00, 0.00, '', 3),
(16, 28, 'Lê văn lọ', '0901234567', 'cc, cc, cc', 'cc@gmail.com', '2026-03-13 18:12:34', 2130000.00, 'cod', 'c', 'Huy', 30000.00, 0.00, '', 3),
(17, 28, 'Lê văn lọ', '0901234567', 'cc, cc, cc', 'cc@gmail.com', '2026-03-13 18:16:39', 2718000.00, 'cod', 'cc', 'DaGiao', 30000.00, 1512000.00, 'THANHHOA', 3),
(18, 29, 'Lò Thị Bẹn', '0999999999', '36, Vũ Dựng, Thanh Hóa', 'hoanganh1701.nha@gmail.com', '2026-03-13 19:21:26', 910000.00, 'cod', '<3', 'DaGiao', 30000.00, 120000.00, 'Freeship', 3),
(19, 29, 'Lò Thị Bẹn', '0999999999', '36, Vũ Dựng, Thanh Hóa', 'hoanganh1701.nha@gmail.com', '2026-03-13 19:28:01', 4936000.00, 'momo', 'đại gia', 'DaGiao', 30000.00, 669000.00, 'Freeship', 3);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `giohang`
--

CREATE TABLE `giohang` (
  `MaGioHang` int(11) NOT NULL,
  `MaKH` int(11) DEFAULT NULL,
  `NgayTao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khachhang`
--

CREATE TABLE `khachhang` (
  `MaKH` int(11) NOT NULL,
  `TenKH` varchar(100) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `SoDienThoai` varchar(15) DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `NgayDangKy` datetime DEFAULT current_timestamp(),
  `MaTK` int(11) DEFAULT NULL,
  `TinhThanh` varchar(100) DEFAULT NULL,
  `QuanHuyen` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `khachhang`
--

INSERT INTO `khachhang` (`MaKH`, `TenKH`, `Email`, `SoDienThoai`, `DiaChi`, `NgayDangKy`, `MaTK`, `TinhThanh`, `QuanHuyen`) VALUES
(1, 'Nguyễn Hùng', 'hung@gmail.com', '0901111111', 'Hà Nội', '2026-01-29 16:42:15', 2, 'Hà Nội', 'Bắc Từ Liêm'),
(2, 'Trần Nam', 'nam@gmail.com', '0902222222', 'TP HCM', '2026-01-29 16:42:15', 3, NULL, NULL),
(3, 'Lê Phúc', 'phuc@gmail.com', '0903333333', 'Số 1', '2026-01-29 16:42:15', 4, 'Đà Nẵng', 'Trần Hưng Đạo'),
(4, 'Phạm Khoa', 'khoa@gmail.com', '0904444444', 'Cần Thơ', '2026-01-29 16:42:15', 5, NULL, NULL),
(5, 'Võ Tuấn', 'tuan@gmail.com', '0905555555', 'Hải Phòng', '2026-01-29 16:42:15', 6, NULL, NULL),
(6, 'Đinh Vinh', 'vinh@gmail.com', '0906666666', 'Huế', '2026-01-29 16:42:15', 7, NULL, NULL),
(7, 'Ngô Anh', 'anh@gmail.com', '0907777777', 'Bình Dương', '2026-01-29 16:42:15', 8, NULL, NULL),
(8, 'Bùi Duy', 'duy@gmail.com', '0908888888', 'Đồng Nai', '2026-01-29 16:42:15', 9, 'cc', 'cc'),
(9, 'Hoàng Lâm', 'lam@gmail.com', '0909999999', 'Nha Trang', '2026-01-29 16:42:15', 10, NULL, NULL),
(28, 'Lê văn lọ', 'cc@gmail.com', '0901234567', 'cc', '2026-03-13 17:08:48', 23, 'cc', 'cc'),
(29, 'Lò Thị Bẹn', 'hoanganh1701.nha@gmail.com', '0999999999', '36', '2026-03-13 19:18:52', 24, 'Thanh Hóa', 'Vũ Dựng');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `kho`
--

CREATE TABLE `kho` (
  `MaKho` int(11) NOT NULL,
  `TenKho` varchar(100) DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `kho`
--

INSERT INTO `kho` (`MaKho`, `TenKho`, `DiaChi`) VALUES
(1, 'Kho Hà Nội', 'Quận Cầu Giấy'),
(2, 'Kho TP HCM', 'Quận 7'),
(3, 'Kho Đà Nẵng', 'Quận Hải Châu'),
(4, 'Kho Sơn La', 'Phù Yên'),
(5, 'Kho Thanh Hóa ', 'Ba Sáu ');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khuyenmai`
--

CREATE TABLE `khuyenmai` (
  `MaKM` int(11) NOT NULL,
  `TenKM` varchar(255) NOT NULL,
  `Code` varchar(50) NOT NULL,
  `LoaiKM` enum('tien','phantram') NOT NULL DEFAULT 'tien',
  `GiamGia` int(11) NOT NULL,
  `NgayBatDau` date NOT NULL,
  `NgayKetThuc` date NOT NULL,
  `TrangThai` tinyint(1) NOT NULL DEFAULT 1,
  `SoLuong` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `khuyenmai`
--

INSERT INTO `khuyenmai` (`MaKM`, `TenKM`, `Code`, `LoaiKM`, `GiamGia`, `NgayBatDau`, `NgayKetThuc`, `TrangThai`, `SoLuong`) VALUES
(2, 'Noen', 'NOEN', 'phantram', 30, '2026-01-26', '2026-02-08', 0, 0),
(3, 'Sale Tet', 'TET2026', 'tien', 200000, '2026-01-26', '2026-05-23', 1, 36),
(6, 'Thanh Hóa', 'THANHHOA', 'phantram', 36, '2026-03-13', '2026-03-13', 1, 36);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhacungcap`
--

CREATE TABLE `nhacungcap` (
  `MaNCC` int(11) NOT NULL,
  `TenNCC` varchar(100) NOT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `SoDienThoai` varchar(15) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nhacungcap`
--

INSERT INTO `nhacungcap` (`MaNCC`, `TenNCC`, `DiaChi`, `SoDienThoai`, `Email`) VALUES
(1, 'Yonex Việt Nam', 'TP HCM', '028111111', 'yonex@vn.com'),
(2, 'Lining Việt Nam', 'Hà Nội', '024222222', 'lining@vn.com'),
(3, 'Victor Việt Nam', 'TP HCM', '028333333', 'victor@vn.com'),
(4, 'Mizuno Việt Nam', 'Hà Nội', '024444444', 'mizuno@vn.com'),
(5, 'Felet ', 'Hưng yên', '02341561712', 'Maxta@vn.com');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieunhap`
--

CREATE TABLE `phieunhap` (
  `MaPhieuNhap` int(11) NOT NULL,
  `TenSanPham` varchar(255) DEFAULT NULL,
  `MaNCC` int(11) NOT NULL,
  `NgayNhap` datetime DEFAULT current_timestamp(),
  `TongTien` decimal(12,2) DEFAULT NULL,
  `GhiChu` varchar(255) DEFAULT NULL,
  `MaKho` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sanpham`
--

CREATE TABLE `sanpham` (
  `MaSP` int(11) NOT NULL,
  `TenSP` varchar(150) NOT NULL,
  `Gia` decimal(12,2) DEFAULT NULL CHECK (`Gia` > 0),
  `SoLuong` int(11) DEFAULT NULL CHECK (`SoLuong` >= 0),
  `MoTa` varchar(500) DEFAULT NULL,
  `HinhAnh` varchar(255) DEFAULT NULL,
  `TrangThai` tinyint(4) DEFAULT NULL CHECK (`TrangThai` in (0,1)),
  `MaDanhMuc` int(11) DEFAULT NULL,
  `MaNCC` int(11) DEFAULT NULL,
  `MaKho` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sanpham`
--

INSERT INTO `sanpham` (`MaSP`, `TenSP`, `Gia`, `SoLuong`, `MoTa`, `HinhAnh`, `TrangThai`, `MaDanhMuc`, `MaNCC`, `MaKho`) VALUES
(1, 'Yonex Astrox 77', 3800000.00, 38, 'Vợt tấn công mạnh mẽ', 'image.png', 1, 1, 1, 1),
(2, 'Yonex Astrox 88S', 4200000.00, 33, 'Vợt cầu sau chính xác', '1773321852_tải xuống (35).jpg', 1, 1, 1, 2),
(3, 'Yonex Astrox 100ZZ', 4800000.00, 15, 'Vợt cao cấp chuyên nghiệp', '1773321828_tải xuống (34).jpg', 1, 1, 1, 3),
(4, 'Yonex Arcsaber 7', 3200000.00, 12, 'Vợt kiểm soát cầu tốt', '1773321809_tải xuống (33).jpg', 1, 1, 1, 1),
(5, 'Yonex Nanoflare 800', 3900000.00, 223, 'Vợt nhẹ, phản tay nhanh', '1773321786_tải xuống (32).jpg', 1, 1, 1, 2),
(6, 'Lining Aeronaut 6000', 3500000.00, 20, 'Vợt toàn diện', '1773321710_tải xuống (31).jpg', 1, 1, 2, 1),
(8, 'Lining Turbo X90', 2800000.00, 30, 'Vợt phong trào cao cấp', '1773321678_tải xuống (3).png', 1, 1, 2, 3),
(9, 'Lining Windstorm 78+', 2600000.00, 51, 'Vợt nhẹ cho người mới', '1773321641_tải xuống (30).jpg', 1, 1, 2, 1),
(10, 'Lining BladeX 900', 4300000.00, 16, 'Vợt phản cầu nhanh', '1773321616_tải xuống (29).jpg', 1, 1, 2, 2),
(11, 'Victor Thruster K 9900', 4000000.00, 18, 'Vợt tấn công uy lực', '1773321585_tải xuống (28).jpg', 1, 1, 3, 1),
(12, 'Victor Thruster F', 3600000.00, 12477, 'Vợt tấn công – kiểm soát', '1773321562_shopping (1).webp', 1, 1, 3, 2),
(14, 'Victor Brave Sword 11', 3400000.00, 19, 'Vợt tốc độ', '1773321412_tải xuống (27).jpg', 1, 1, 3, 1),
(15, 'Victor Jetspeed S12', 3700000.00, 17, 'Vợt phản tay nhanh', '1773321388_tải xuống (26).jpg', 1, 1, 3, 2),
(16, 'Yonex Bao cầu lông AS-30', 850000.00, 50, 'Ống cầu thi đấu', '1773321366_tải xuống (25).jpg', 1, 23, 1, 1),
(17, 'Yonex Bao cầu lông AS-50', 1200000.00, 40, 'Cầu lông cao cấp', '1773320699_tải xuống (2).png', 1, 23, 1, 2),
(18, 'Lining A+300', 650000.00, 59, 'Cầu lông phong trào', '1773320679_tải xuống (24).jpg', 1, 23, 2, 1),
(19, 'Victor Master Ace', 900000.00, 45, 'Cầu lông thi đấu', '1773320657_tải xuống (23).jpg', 1, 23, 3, 2),
(20, 'ProAce Platinum', 550000.00, 70, 'Cầu lông giá rẻ', '1773320627_tải xuống (22).jpg', 1, 2, 3, 3),
(21, 'Giày Yonex Comfort Z3', 2500000.00, 25, 'Giày cầu lông cao cấp', '1773320608_tải xuống (21).jpg', 1, 2, 1, 1),
(22, 'Giày Yonex Power Cushion', 2200000.00, 28, 'Giày chống chấn thương', '1773320589_tải xuống (20).jpg', 1, 2, 1, 2),
(23, 'Giày Lining Ranger', 1800000.00, 32, 'Giày bền – nhẹ', '1773320569_tải xuống (19).jpg', 1, 2, 2, 1),
(24, 'Giày Victor A970', 2100000.00, 24, 'Giày chuyên nghiệp', '1773320550_tải xuống (18).jpg', 1, 2, 3, 2),
(25, 'Giày Kawasaki K-068', 1500000.00, 34, 'Giày phong trào', '1773320359_tải xuống (17).jpg', 1, 2, 2, 3),
(26, 'Balo Yonex Pro', 1200000.00, 20, 'Balo đựng vợt chuyên nghiệp', '1773320341_tải xuống (16).jpg', 1, 3, 1, 1),
(27, 'Túi vợt Lining 6 ngăn', 980000.00, 21, 'Túi vợt thể thao', '1773320320_tải xuống (15).jpg', 1, 3, 2, 2),
(28, 'Quấn cán Yonex Super Grap', 25000.00, 199, 'Quấn cán thấm mồ hôi', '1773320300_tải xuống (14).jpg', 1, 4, 1, 3),
(29, 'Áo cầu lông Yonex Nam', 350000.00, 80, 'Áo thể thao nam', '1773320280_tải xuống (13).jpg', 1, 4, 1, 2),
(30, 'Quần cầu lông Lining', 320000.00, 44, 'Quần thể thao', '1773320258_tải xuống (12).jpg', 1, 4, 2, 1),
(31, 'Yonex Astrox 99 Pro', 4500000.00, 53, 'Vợt tấn công cao cấp', '1773320230_tải xuống (11).jpg', 1, 1, 1, 1),
(32, 'Yonex Nanoflare 700', 3800000.00, 20, 'Vợt nhẹ, dễ kiểm soát', '1773320211_tải xuống (10).jpg', 1, 1, 1, 2),
(33, 'Lining Aeronaut 9000C', 4200000.00, 18, 'Vợt công thủ toàn diện', '1773320078_tải xuống (9).jpg', 1, 1, 2, 1),
(34, 'Victor Thruster K Falcon', 3600000.00, 25, 'Vợt cầu lông tấn công', '1773320052_tải xuống (8).jpg', 1, 1, 3, 2),
(35, 'Yonex Arcsaber 11 Pro', 3900000.00, 18, 'Vợt điều cầu chính xác', '1773320031_tải xuống (1).png', 1, 1, 1, 3),
(36, 'Lining Turbo Charging 75', 2500000.00, 30, 'Vợt phong trào', '1773320008_tải xuống (7).jpg', 1, 1, 2, 1),
(37, 'Victor Brave Sword 12', 3200000.00, 20, 'Vợt tốc độ', '1773319685_tải xuống (6).jpg', 1, 1, 3, 2),
(38, 'Yonex Astrox 88D', 4100000.00, 17, 'Vợt đánh đôi cầu sau', '1773319661_tải xuống (5).jpg', 1, 1, 1, 3),
(39, 'Lining Windstorm 72', 2100000.00, 30, 'Vợt nhẹ cho người mới', '1773319638_tải xuống.webp', 1, 1, 2, 1),
(41, 'Yonex 100ZZ', 1000000.00, 9, 'Vợt cao cấp hàng yonex, thiên công , vợt cứng', 'tải xuống.jpg', 1, 1, NULL, NULL),
(42, 'Yonex 100ZZ NaUy', 12000000.00, 12, 'Vợt siêu đẹp cứng, cao cấp', 'tải xuống.jpg', 1, 1, 1, 1),
(106, 'Yonex 11Pro', 15500000.00, 12, 'Đẹp', '1773313325_tải xuống (4).jpg', NULL, 1, 1, 3);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `taikhoan`
--

CREATE TABLE `taikhoan` (
  `MaTK` int(11) NOT NULL,
  `TenDangNhap` varchar(50) NOT NULL,
  `MatKhau` varchar(255) NOT NULL,
  `VaiTro` enum('ADMIN','KHACHHANG') NOT NULL,
  `TrangThai` tinyint(4) DEFAULT NULL CHECK (`TrangThai` in (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `taikhoan`
--

INSERT INTO `taikhoan` (`MaTK`, `TenDangNhap`, `MatKhau`, `VaiTro`, `TrangThai`) VALUES
(1, 'admin', 'admin123', 'ADMIN', 1),
(2, 'user1', '123', 'KHACHHANG', 1),
(3, 'kh_hung', '123456', 'KHACHHANG', 1),
(4, 'kh_nam', '123456', 'KHACHHANG', 1),
(5, 'kh_phuc', '123456', 'KHACHHANG', 1),
(6, 'kh_khoa', '123456', 'KHACHHANG', 1),
(7, 'kh_tuan', '123456', 'KHACHHANG', 1),
(8, 'kh_vinh', '123456', 'KHACHHANG', 1),
(9, 'kh_anh', '123456', 'KHACHHANG', 1),
(10, 'kh_duy', '123456', 'KHACHHANG', 1),
(23, 'cc', '$2y$10$TQEyd0XMUutHHObfc8nRke36cVmZcw1j1ssPPLrbmrJL7s8MvJv6G', 'KHACHHANG', 1),
(24, 'anhanh', '$2y$10$Ch.z0QaEKrEbyVHvGrgxeubkb6ViTWyanaJ/zp2WAZb/Yw6Jt0PbW', 'KHACHHANG', 1);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD PRIMARY KEY (`MaDonHang`,`MaSP`),
  ADD KEY `FK_CTDH_SP` (`MaSP`);

--
-- Chỉ mục cho bảng `chitietgiohang`
--
ALTER TABLE `chitietgiohang`
  ADD PRIMARY KEY (`MaGioHang`,`MaSP`),
  ADD KEY `FK_CTGH_SP` (`MaSP`);

--
-- Chỉ mục cho bảng `chitietkho`
--
ALTER TABLE `chitietkho`
  ADD PRIMARY KEY (`MaKho`,`MaSP`),
  ADD KEY `FK_CTK_SP` (`MaSP`);

--
-- Chỉ mục cho bảng `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  ADD PRIMARY KEY (`MaPhieuNhap`,`MaSP`),
  ADD KEY `FK_CTPN_SP` (`MaSP`);

--
-- Chỉ mục cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  ADD PRIMARY KEY (`MaDanhGia`),
  ADD KEY `FK_DG_KH` (`MaKH`),
  ADD KEY `idx_dg_sp` (`MaSP`);

--
-- Chỉ mục cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  ADD PRIMARY KEY (`MaDanhMuc`),
  ADD UNIQUE KEY `TenDanhMuc` (`TenDanhMuc`);

--
-- Chỉ mục cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`MaDonHang`),
  ADD KEY `FK_DH_KH` (`MaKH`),
  ADD KEY `idx_dh_ngay` (`NgayDat`);

--
-- Chỉ mục cho bảng `giohang`
--
ALTER TABLE `giohang`
  ADD PRIMARY KEY (`MaGioHang`),
  ADD UNIQUE KEY `MaKH` (`MaKH`);

--
-- Chỉ mục cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`MaKH`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `MaTK` (`MaTK`);

--
-- Chỉ mục cho bảng `kho`
--
ALTER TABLE `kho`
  ADD PRIMARY KEY (`MaKho`);

--
-- Chỉ mục cho bảng `khuyenmai`
--
ALTER TABLE `khuyenmai`
  ADD PRIMARY KEY (`MaKM`);

--
-- Chỉ mục cho bảng `nhacungcap`
--
ALTER TABLE `nhacungcap`
  ADD PRIMARY KEY (`MaNCC`);

--
-- Chỉ mục cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD PRIMARY KEY (`MaPhieuNhap`),
  ADD KEY `FK_PN_NCC` (`MaNCC`);

--
-- Chỉ mục cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`MaSP`),
  ADD UNIQUE KEY `uc_TenSP` (`TenSP`),
  ADD KEY `FK_SP_DM` (`MaDanhMuc`),
  ADD KEY `FK_SP_NCC` (`MaNCC`),
  ADD KEY `FK_SP_KHO` (`MaKho`),
  ADD KEY `idx_sp_ten` (`TenSP`);

--
-- Chỉ mục cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD PRIMARY KEY (`MaTK`),
  ADD UNIQUE KEY `TenDangNhap` (`TenDangNhap`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  MODIFY `MaDanhGia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  MODIFY `MaDanhMuc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `MaDonHang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT cho bảng `giohang`
--
ALTER TABLE `giohang`
  MODIFY `MaGioHang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `MaKH` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `kho`
--
ALTER TABLE `kho`
  MODIFY `MaKho` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `khuyenmai`
--
ALTER TABLE `khuyenmai`
  MODIFY `MaKM` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `nhacungcap`
--
ALTER TABLE `nhacungcap`
  MODIFY `MaNCC` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  MODIFY `MaPhieuNhap` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `MaSP` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  MODIFY `MaTK` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD CONSTRAINT `FK_CTDH_DH` FOREIGN KEY (`MaDonHang`) REFERENCES `donhang` (`MaDonHang`),
  ADD CONSTRAINT `FK_CTDH_SP` FOREIGN KEY (`MaSP`) REFERENCES `sanpham` (`MaSP`);

--
-- Các ràng buộc cho bảng `chitietgiohang`
--
ALTER TABLE `chitietgiohang`
  ADD CONSTRAINT `FK_CTGH_GH` FOREIGN KEY (`MaGioHang`) REFERENCES `giohang` (`MaGioHang`),
  ADD CONSTRAINT `FK_CTGH_SP` FOREIGN KEY (`MaSP`) REFERENCES `sanpham` (`MaSP`);

--
-- Các ràng buộc cho bảng `chitietkho`
--
ALTER TABLE `chitietkho`
  ADD CONSTRAINT `FK_CTK_KHO` FOREIGN KEY (`MaKho`) REFERENCES `kho` (`MaKho`),
  ADD CONSTRAINT `FK_CTK_SP` FOREIGN KEY (`MaSP`) REFERENCES `sanpham` (`MaSP`);

--
-- Các ràng buộc cho bảng `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  ADD CONSTRAINT `FK_CTPN_PN` FOREIGN KEY (`MaPhieuNhap`) REFERENCES `phieunhap` (`MaPhieuNhap`),
  ADD CONSTRAINT `FK_CTPN_SP` FOREIGN KEY (`MaSP`) REFERENCES `sanpham` (`MaSP`);

--
-- Các ràng buộc cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  ADD CONSTRAINT `FK_DG_KH` FOREIGN KEY (`MaKH`) REFERENCES `khachhang` (`MaKH`),
  ADD CONSTRAINT `FK_DG_SP` FOREIGN KEY (`MaSP`) REFERENCES `sanpham` (`MaSP`);

--
-- Các ràng buộc cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD CONSTRAINT `FK_DH_KH` FOREIGN KEY (`MaKH`) REFERENCES `khachhang` (`MaKH`);

--
-- Các ràng buộc cho bảng `giohang`
--
ALTER TABLE `giohang`
  ADD CONSTRAINT `FK_GH_KH` FOREIGN KEY (`MaKH`) REFERENCES `khachhang` (`MaKH`);

--
-- Các ràng buộc cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  ADD CONSTRAINT `FK_KH_TK` FOREIGN KEY (`MaTK`) REFERENCES `taikhoan` (`MaTK`);

--
-- Các ràng buộc cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD CONSTRAINT `FK_PN_NCC` FOREIGN KEY (`MaNCC`) REFERENCES `nhacungcap` (`MaNCC`);

--
-- Các ràng buộc cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD CONSTRAINT `FK_SP_DM` FOREIGN KEY (`MaDanhMuc`) REFERENCES `danhmuc` (`MaDanhMuc`),
  ADD CONSTRAINT `FK_SP_KHO` FOREIGN KEY (`MaKho`) REFERENCES `kho` (`MaKho`),
  ADD CONSTRAINT `FK_SP_NCC` FOREIGN KEY (`MaNCC`) REFERENCES `nhacungcap` (`MaNCC`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
