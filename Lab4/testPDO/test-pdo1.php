<?php
// Câu B - PDO với MySQL
$host     = "localhost";
$port     = 3306;
$database = "lechinguyen_mydb1";   // tên DB của bạn
$username = "root";
$password = "";

$conn = null;
$stmt = null;
try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);

    // PDO::ATTR_ERRMODE      : thuộc tính quy định cách PDO báo lỗi.
    // PDO::ERRMODE_EXCEPTION : khi có lỗi, PDO ném PDOException để bắt bằng try...catch
    //                          (mặc định PDO chỉ im lặng hoặc cảnh báo, rất khó phát hiện lỗi).
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Kết nối MySQL thành công!";

    // query(): chạy câu SQL, trả về PDOStatement
    $sql  = "SELECT * FROM students";
    $stmt = $conn->query($sql);

    // fetchAll(): đọc toàn bộ dòng còn lại; PDO::FETCH_ASSOC: mỗi dòng là mảng kết hợp
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($students);
    echo "</pre>";
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
} finally {
    // PDO không có close(): gán null để giải phóng Statement và đóng kết nối
    $stmt = null;
    $conn = null;
}
