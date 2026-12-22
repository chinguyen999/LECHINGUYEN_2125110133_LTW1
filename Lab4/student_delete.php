<?php
// require_once __DIR__ . "/dao/StudentDAO.php";      // MySQLi (Lab 04)
require_once __DIR__ . "/dao/StudentDAOPDO.php";       // PDO (Lab 05)
require_once __DIR__ . "/functions/helpers.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: student_index.php");
    exit;
}

$error = "";
$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);

try {
    $studentDAO = new StudentDAOPDO();
    if ($id === false || $id === null || $id <= 0) {
        $error = "ID sinh viên không hợp lệ.";
    } elseif ($studentDAO->getById($id) === null) {
        $error = "Không tìm thấy sinh viên cần xóa.";
    } elseif (!$studentDAO->delete($id)) {
        $error = "Xóa sinh viên thất bại!";
    } else {
        header("Location: student_index.php?msg=deleted");
        exit;
    }
} catch (PDOException $e) {
    $error = "Lỗi cơ sở dữ liệu: " . $e->getMessage();
}

$pageTitle = "Xóa sinh viên";
require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <div class="alert alert-danger"><?= h($error) ?></div>
    <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
