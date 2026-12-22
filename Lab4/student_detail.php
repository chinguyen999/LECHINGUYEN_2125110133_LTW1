<?php
// require_once __DIR__ . "/dao/StudentDAO.php";      // MySQLi (Lab 04)
require_once __DIR__ . "/dao/StudentDAOPDO.php";       // PDO (Lab 05)
require_once __DIR__ . "/functions/helpers.php";

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$student = null;
$error = "";
try {
    $studentDAO = new StudentDAOPDO();
    $student = $studentDAO->getById($id);
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
}

$pageTitle = "Chi tiết sinh viên";
require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <section class="mb-5">
        <?php if ($error !== ""): ?>
            <div class="alert alert-danger"><?= h($error) ?></div>
        <?php elseif ($student === null): ?>
            <div class="alert alert-warning">Không tìm thấy thông tin sinh viên!</div>
        <?php else: ?>
            <h2 class="mb-4">Chi tiết sinh viên</h2>
            <table class="table table-bordered">
                <tr><th width="200">Mã sinh viên</th><td><?= h($student->studentCode) ?></td></tr>
                <tr><th>Họ và tên</th><td><?= h($student->fullName) ?></td></tr>
                <tr><th>Số điện thoại</th><td><?= h($student->phone) ?></td></tr>
                <tr><th>Giới tính</th><td><?= h($student->gender) ?></td></tr>
                <tr><th>Ngày tạo</th><td><?= h($student->createdAt) ?></td></tr>
            </table>
        <?php endif; ?>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </section>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
