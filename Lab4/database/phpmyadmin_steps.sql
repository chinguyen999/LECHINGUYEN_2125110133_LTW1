-- Các lệnh SQL của Câu B (chạy ở tab SQL trong phpMyAdmin, đã chọn database)

-- B3.3: tạo bảng courses
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    credits INT NOT NULL,
    tuition_fee DECIMAL(10,0),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- B4: thêm 5 học phần
INSERT INTO courses (course_code, course_name, credits, tuition_fee)
VALUES
('PHP101', 'PHP MySQL', 3, 2500000),
('WEB201', 'Thiết kế Web', 2, 1800000),
('DB301', 'Cơ sở dữ liệu', 3, 2200000),
('JAVA101', 'Lập trình Java', 4, 3000000),
('NET201', '.NET C#', 3, 2800000);

SELECT * FROM courses;
SELECT course_name, tuition_fee FROM courses;
SELECT * FROM courses WHERE credits >= 3;
SELECT * FROM courses ORDER BY tuition_fee DESC;

-- Cập nhật học phí PHP101 (đề ghi 1000000 nhưng câu lệnh mẫu ghi 2700000, dùng 1000000 theo yêu cầu)
UPDATE courses SET tuition_fee = 1000000 WHERE course_code = 'PHP101';
SELECT * FROM courses;

-- Xóa học phần WEB201
DELETE FROM courses WHERE course_code = 'WEB201';
SELECT * FROM courses;
