<?php
require_once __DIR__ . "/includes/form_fields.php";

$fullname = $age = $email = $mclass = "";
$gender = "1";
$submitted = isset($_GET['fullname']);

if ($submitted) {
    $fullname = $_GET['fullname'] ?? '';
    $age      = $_GET['age'] ?? '';
    $email    = $_GET['email'] ?? '';
    $gender   = $_GET['gender'] ?? '';
    $mclass   = $_GET['mclass'] ?? '';

    $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
}

$pageTitle = "Form GET";
require __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
<section class="mb-5 shadow p-3 mx-auto" style="max-width: 500px;">
    <h2>Thông tin sinh viên (GET)</h2>
    <form action="form-get.php" method="get">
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
                           value="<?= $val ?>" <?= $gender == $val ? 'checked' : '' ?>>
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

<?php if ($submitted): ?>
    <div class="card mt-4 mx-auto" style="max-width: 500px;">
        <div class="card-header bg-primary text-white">Thông tin đã nhập</div>
        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tr><th>Họ và tên</th><td><?= htmlspecialchars($fullname) ?></td></tr>
                <tr><th>Tuổi</th><td><?= htmlspecialchars($age) ?></td></tr>
                <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
                <tr><th>Giới tính</th><td><?= htmlspecialchars($genderText) ?></td></tr>
                <tr><th>Lớp</th><td><?= htmlspecialchars($mclass) ?></td></tr>
            </table>
        </div>
    </div>
<?php endif; ?>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
