<?php
// Câu C - PDO với SQLite

// Bước 2: kiểm tra driver (đã chạy xong, để lại dạng comment)
// echo "<pre>"; print_r(PDO::getAvailableDrivers()); echo "</pre>"; exit;

$database = __DIR__ . "/data/student_db.sqlite";

$conn = null;
$stmt = null;
try {
    // "sqlite:" xác định driver SQLite; không cần host, port, user, password.
    // Nếu file chưa tồn tại, SQLite tự tạo file khi kết nối.
    $dsn = "sqlite:$database";
    $conn = new PDO($dsn);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Kết nối SQLite thành công!";

    $sql  = "SELECT * FROM students";
    $stmt = $conn->query($sql);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($students);
    echo "</pre>";
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
