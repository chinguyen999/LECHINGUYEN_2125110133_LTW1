<?php
// Sử dụng MySQLi (Lab 04) - giữ lại, không xóa
// require_once __DIR__ . "/dao/StudentDAO.php";
// $studentDAO = new StudentDAO();

// Sử dụng PDO (Lab 05)
require_once __DIR__ . "/dao/StudentDAOPDO.php";
require_once __DIR__ . "/functions/helpers.php";

$students = [];
$error = "";
try {
    $studentDAO = new StudentDAOPDO();
    $students = $studentDAO->getAll();
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
}

$messages = [
    "added"   => "Thêm sinh viên thành công.",
    "updated" => "Cập nhật sinh viên thành công.",
    "deleted" => "Xóa sinh viên thành công.",
];
$msg = $messages[$_GET["msg"] ?? ""] ?? "";

$pageTitle = "Danh sách sinh viên";
require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <section class="mb-5">
        <div class="d-flex justify-content-between mb-3">
            <h4>Danh sách sinh viên</h4>
            <a href="student_add.php" class="btn btn-primary">Thêm sinh viên</a>
        </div>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger"><?= h($error) ?></div>
        <?php endif; ?>
        <?php if ($msg !== ""): ?>
            <div class="alert alert-success"><?= h($msg) ?></div>
        <?php endif; ?>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ và tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                    <th width="230">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students) === 0): ?>
                    <tr><td colspan="6" class="text-center text-muted">Chưa có sinh viên nào.</td></tr>
                <?php endif; ?>
                <?php foreach ($students as $key => $student): ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td><?= h($student->studentCode) ?></td>
                        <td><?= h($student->fullName) ?></td>
                        <td><?= h($student->phone) ?></td>
                        <td><?= h($student->gender) ?></td>
                        <td>
                            <a href="student_detail.php?id=<?= $student->id ?>" class="btn btn-info btn-sm">Chi tiết</a>
                            <a href="student_edit.php?id=<?= $student->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                            <form action="student_delete.php" method="post" class="d-inline"
                                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên này?');">
                                <input type="hidden" name="id" value="<?= $student->id ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
