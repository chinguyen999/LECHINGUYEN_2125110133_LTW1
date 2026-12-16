-- Sao lưu mẫu cho Lab 4 (thay bằng file bạn tự Export từ phpMyAdmin nếu có)
-- Import vào một CSDL đã tạo sẵn (ví dụ hotenkhongdau_mydb2)
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;

CREATE TABLE `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `studentcode` varchar(20) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `studentcode` (`studentcode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `students` (`id`, `studentcode`, `fullname`, `phone`, `gender`) VALUES
(1, 'SV001', 'Trần Văn A', '0912345678', 'Nam'),
(3, 'SV003', 'Lê Văn C', '0933333333', 'Nam'),
(4, 'SV004', 'Phạm Thị D', NULL, 'Nữ'),
(5, 'SV005', 'Hoàng Văn E', '0955555555', 'Nam');

CREATE TABLE `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_code` varchar(20) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `credits` int(11) NOT NULL,
  `tuition_fee` decimal(10,0) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `courses` (`id`, `course_code`, `course_name`, `credits`, `tuition_fee`) VALUES
(1, 'PHP101', 'PHP MySQL', 3, 1000000),
(3, 'DB301', 'Cơ sở dữ liệu', 3, 2200000),
(4, 'JAVA101', 'Lập trình Java', 4, 3000000),
(5, 'NET201', '.NET C#', 3, 2800000);
