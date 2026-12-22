<?php
// Câu D - Tìm kiếm sinh viên theo họ tên bằng PDO + Named Parameter
require_once __DIR__ . "/../models/Student.php";

function h(?string $v): string { return htmlspecialchars($v ?? "", ENT_QUOTES, "UTF-8"); }

$host = "localhost"; $port = 3306;
$database = "lechinguyen_mydb1";   // tên DB của bạn
$username = "root"; $password = "";

$keyword  = trim($_GET["keyword"] ?? "");
$students = [];
$error    = "";
$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($keyword === "") {
        // Không nhập từ khóa: hiển thị toàn bộ
        $stmt = $conn->query("SELECT * FROM students ORDER BY id");
    } else {
        // Named Parameter (:keyword). Cách Positional dùng dấu ?:
        //   $stmt = $conn->prepare("... LIKE ?"); $stmt->execute(["%$keyword%"]);
        $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id");
        $stmt->execute([":keyword" => "%" . addcslashes($keyword, "%_\\") . "%"]);
    }

    // Ánh xạ từng dòng thành đối tượng Student
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $s = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $s->id = (int)$row["id"];
        $s->createdAt = $row["created_at"];
        $students[] = $s;
    }
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm sinh viên (PDO)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h4 class="mb-3 text-uppercase">Danh sách sinh viên</h4>

    <form method="get" class="d-flex gap-2 mb-2">
        <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên cần tìm"
               value="<?= h($keyword) ?>">
        <button class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger"><?= h($error) ?></div>
    <?php else: ?>
        <p class="small text-muted">Tìm thấy <?= count($students) ?> sinh viên</p>
        <table class="table table-hover">
            <thead>
                <tr><th>STT</th><th>Mã SV</th><th>Họ tên</th><th>Điện thoại</th><th>Giới tính</th></tr>
            </thead>
            <tbody>
            <?php if (count($students) === 0): ?>
                <tr><td colspan="5" class="text-center text-muted">Không tìm thấy sinh viên phù hợp.</td></tr>
            <?php endif; ?>
            <?php foreach ($students as $i => $s): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= h($s->studentCode) ?></td>
                    <td><?= h($s->fullName) ?></td>
                    <td><?= h($s->phone) ?></td>
                    <td><?= h($s->gender) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
