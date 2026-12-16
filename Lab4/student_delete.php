<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/functions/helpers.php";

// Chỉ chấp nhận POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: student_index.php");
    exit;
}

$studentDAO = new StudentDAO();
$error = "";

$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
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

// Chỉ đến đây khi có lỗi
$pageTitle = "Xóa sinh viên";
require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <div class="alert alert-danger"><?= h($error) ?></div>
    <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
