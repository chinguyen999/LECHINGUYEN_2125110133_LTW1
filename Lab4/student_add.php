<?php
// require_once __DIR__ . "/dao/StudentDAO.php";      // MySQLi (Lab 04)
require_once __DIR__ . "/dao/StudentDAOPDO.php";       // PDO (Lab 05)
require_once __DIR__ . "/functions/helpers.php";

$errors      = [];
$studentCode = "";
$fullName    = "";
$phone       = "";
$gender      = "Nam";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName    = trim($_POST["fullName"] ?? "");
    $phone       = trim($_POST["phone"] ?? "");
    $gender      = $_POST["gender"] ?? "";

    try {
        $studentDAO = new StudentDAOPDO();
        $errors = validateStudent([
            "studentCode" => $studentCode,
            "fullName"    => $fullName,
            "phone"       => $phone,
            "gender"      => $gender,
        ], $studentDAO);

        if (count($errors) === 0) {
            $student = new Student($studentCode, $fullName, $phone === "" ? null : $phone, $gender);
            if ($studentDAO->insert($student)) {
                header("Location: student_index.php?msg=added");
                exit;
            }
            $errors[] = "Thêm sinh viên thất bại!";
        }
    } catch (PDOException $e) {
        $errors[] = "Lỗi cơ sở dữ liệu: " . $e->getMessage();
    }
}

$pageTitle = "Thêm sinh viên";
require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-4">
    <h2>Thêm sinh viên</h2>

    <?php if (count($errors) > 0): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Mã sinh viên</label>
            <input type="text" name="studentCode" class="form-control" value="<?= h($studentCode) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullName" class="form-control" value="<?= h($fullName) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="<?= h($phone) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Giới tính</label>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" id="g1" value="Nam" <?= $gender === "Nam" ? "checked" : "" ?>>
                <label class="form-check-label" for="g1">Nam</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" id="g2" value="Nữ" <?= $gender === "Nữ" ? "checked" : "" ?>>
                <label class="form-check-label" for="g2">Nữ</label>
            </div>
        </div>
        <button class="btn btn-primary">Lưu</button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
