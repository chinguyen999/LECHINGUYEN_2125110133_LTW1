-- Script cho DB Browser for SQLite (Câu C, bước 5)
CREATE TABLE IF NOT EXISTS students (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    studentcode TEXT NOT NULL UNIQUE,
    fullname TEXT NOT NULL,
    phone TEXT,
    gender TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (studentcode, fullname, phone, gender)
VALUES
    ('SV001', 'Nguyễn Văn An', '0901234561', 'Nam'),
    ('SV002', 'Trần Thị Bình', '0901234562', 'Nữ'),
    ('SV003', 'Lê Văn Minh', '0901234563', 'Nam'),
    ('SV004', 'Phạm Thị Lan', '0901234564', 'Nữ'),
    ('SV005', 'Hoàng Văn Nam', '0901234565', 'Nam');
