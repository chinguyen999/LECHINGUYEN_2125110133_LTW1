<?php
require_once __DIR__ . "/../classes/Student.php";

// Dữ liệu mẫu dùng chung cho index2.php và student-search.php
$students = [
    new Student("SV001", "Nguyễn Văn An",   "Nam",  2005, 8.5, 9.0, 7.5, "CNTT01"),
    new Student("SV002", "Trần Thị Bình",   "Nữ",   2004, 9.0, 8.0, 9.5, "CNTT01"),
    new Student("SV003", "Lê Văn Cường",    "Nam",  2005, 7.5, 8.0, 8.5, "CNTT02"),
    new Student("SV004", "Phạm Thị Dung",   "Nữ",   2006, 6.5, 7.5, 8.0, "CNTT02"),
    new Student("SV005", "Hoàng Văn Em",    "Nam",  2005, 8.0, 8.5, 9.0, "CNTT03"),
    new Student("SV006", "Vũ Thị Phương",   "Nữ",   2003, 9.5, 9.5, 9.0, "CNTT03"),
    new Student("SV007", "Đặng Minh Quân",  "Nam",  2004, 4.5, 5.0, 4.0, "CNTT01"),
    new Student("SV008", "Bùi Thị Hoa",     "Nữ",   2005, 5.5, 6.0, 7.0, "CNTT02"),
    new Student("SV009", "Ngô Anh Khoa",    "Khác", 2006, 7.0, 6.5, 8.0, "CNTT03"),
    new Student("SV010", "Đỗ Thị Lan Anh",  "Nữ",   2004, 8.5, 7.5, 9.0, "CNTT01"),
    new Student("SV011", "Lý Văn Nam",      "Nam",  2005, 6.0, 5.5, 6.5, "CNTT02"),
];
