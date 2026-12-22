<?php
// Câu F - PDO với SQL Server (cần cài driver pdo_sqlsrv và có SQL Server)
//
// So sánh chuỗi DSN:
//   MySQL      : mysql:host=localhost;port=3306;dbname=mydb;charset=utf8mb4
//   SQLite     : sqlite:C:/duong-dan/student_db.sqlite
//   SQL Server : sqlsrv:Server=localhost\SQLEXPRESS;Database=student_db;TrustServerCertificate=1
//                (hoặc Server=localhost,1433 khi dùng cổng cố định)
//   -> MySQL dùng "host;port;dbname", SQLite chỉ cần đường dẫn file,
//      SQL Server dùng "Server" và "Database" (viết hoa chữ đầu), cổng ngăn bằng dấu phẩy.

$server   = "localhost\\SQLEXPRESS";  // đổi theo máy: tên instance hoặc localhost,1433
$database = "student_db";             // CSDL đã tạo trong SQL Server
$username = "sa";                     // hoặc tài khoản SQL Server của bạn
$password = "your_password";

$conn = null;
try {
    if (!extension_loaded("pdo_sqlsrv")) {
        throw new PDOException("Chưa bật extension pdo_sqlsrv trong php.ini.");
    }
    $dsn = "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=1";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Kết nối SQL Server thành công";
} catch (PDOException $e) {
    echo "Kết nối SQL Server thất bại: " . htmlspecialchars($e->getMessage());
} finally {
    $conn = null;
}
