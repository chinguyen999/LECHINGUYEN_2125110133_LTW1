<?php
require_once __DIR__ . "/includes/form_fields.php";

$errors = [];
$fullname = $age = $email = $mclass = "";
$gender = "1";
$genderText = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nhận dữ liệu
    $fullname = trim($_POST['fullname'] ?? '');
    $age      = trim($_POST['age'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $gender   = $_POST['gender'] ?? '';
    $mclass   = $_POST['mclass'] ?? '';

    // Họ và tên: không rỗng, >= 5 ký tự
    if ($fullname === '') {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullname) < 5) {
        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";
    }

    // Tuổi: số nguyên 18..60
    if ($age === '') {
        $errors[] = "Tuổi không được để trống.";
    } elseif (filter_var($age, FILTER_VALIDATE_INT, ["options" => ["min_range" => 18, "max_range" => 60]]) === false) {
        $errors[] = "Tuổi phải là số nguyên từ 18 đến 60.";
    }

    // Email
    if ($email === '') {
        $errors[] = "Email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }

    // Giới tính: phải nằm trong danh sách hợp lệ
    if (!array_key_exists($gender, $genderList)) {
        $errors[] = "Vui lòng chọn giới tính hợp lệ.";
    } else {
        $genderText = $genderList[$gender];
    }

    // Lớp: phải nằm trong danh sách hợp lệ
    if (!array_key_exists($mclass, $classList)) {
        $errors[] = "Vui lòng chọn lớp hợp lệ.";
    }
}

$pageTitle = "Form POST";
require __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
<section class="mb-5 shadow p-3 mx-auto" style="max-width: 500px;">
    <h2>Thông tin sinh viên (POST)</h2>
    <form action="form-post.php" method="post">
        <div class="mb-3">
            <label for="fullname">Họ và tên</label>
            <input type="text" class="form-control" id="fullname" name="fullname"
                   value="<?= htmlspecialchars($fullname) ?>" required>
        </div>
        <div class="mb-3">
            <label for="age">Tuổi</label>
            <input type="number" class="form-control" id="age" name="age"
                   value="<?= htmlspecialchars($age) ?>" required>
        </div>
        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?= htmlspecialchars($email) ?>" required>
        </div>
        <div class="mb-3 mt-3">
            <label>Giới tính: </label>
            <?php foreach ($genderList as $val => $text): ?>
                <div class="form-check-inline">
                    <input type="radio" class="form-check-input" id="gender<?= $val ?>" name="gender"
                           value="<?= $val ?>" <?= (string)$gender === (string)$val ? 'checked' : '' ?>>
                    <label class="form-check-label" for="gender<?= $val ?>"><?= $text ?></label>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="mb-3">
            <label for="mclass">Lớp</label>
            <select class="form-select" id="mclass" name="mclass" required>
                <option value="">-- Chọn lớp --</option>
                <?php foreach ($classList as $val => $text): ?>
                    <option value="<?= $val ?>" <?= $mclass === $val ? 'selected' : '' ?>><?= $text ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="d-flex justify-content-center gap-3">
            <button type="submit" class="btn btn-primary">Gửi</button>
            <button type="reset" class="btn btn-secondary">Làm lại</button>
        </div>
    </form>
</section>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <?php if (count($errors) > 0): ?>
        <div class="alert alert-danger mx-auto" style="max-width: 500px;">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php else: ?>
        <div class="card mt-4 mx-auto" style="max-width: 500px;">
            <div class="card-header bg-success text-white">Thông tin đã nhập (hợp lệ)</div>
            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tr><th>Họ và tên</th><td><?= htmlspecialchars($fullname) ?></td></tr>
                    <tr><th>Tuổi</th><td><?= htmlspecialchars($age) ?></td></tr>
                    <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
                    <tr><th>Giới tính</th><td><?= htmlspecialchars($genderText) ?></td></tr>
                    <tr><th>Lớp</th><td><?= htmlspecialchars($classList[$mclass]) ?></td></tr>
                </table>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
