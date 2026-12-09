<?php
require_once __DIR__ . "/includes/students_data.php";
require_once __DIR__ . "/includes/form_fields.php";

// Tìm kiếm dùng GET: URL có thể chia sẻ/bookmark, thao tác chỉ đọc dữ liệu
$errors  = [];
$results = [];
$searched = isset($_GET['search']);

$name   = trim($_GET['fullname'] ?? '');
$gender = $_GET['gender'] ?? '';
$class  = $_GET['mclass'] ?? '';
$genderOptions = ["Nam", "Nữ", "Khác"];

if ($searched) {
    // Validation
    if (mb_strlen($name) > 50) {
        $errors[] = "Họ tên tìm kiếm không được quá 50 ký tự.";
    }
    if ($gender !== '' && !in_array($gender, $genderOptions, true)) {
        $errors[] = "Giới tính không hợp lệ.";
    }
    if ($class !== '' && !array_key_exists($class, $classList)) {
        $errors[] = "Lớp không hợp lệ.";
    }

    if (count($errors) === 0) {
        foreach ($students as $s) {
            if ($name   !== '' && mb_stripos($s->fullName, $name) === false) continue;
            if ($gender !== '' && $s->gender !== $gender) continue;
            if ($class  !== '' && $s->className !== $class) continue;
            $results[] = $s;
        }
    }
}

$pageTitle = "Tìm kiếm sinh viên";
require __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <h3 class="mb-3">Tìm kiếm sinh viên</h3>

    <form method="get" action="student-search.php" class="row g-3 mb-4 shadow p-3">
        <div class="col-md-4">
            <label for="fullname" class="form-label">Họ tên</label>
            <input type="text" class="form-control" id="fullname" name="fullname"
                   value="<?= htmlspecialchars($name) ?>" placeholder="Nhập một phần họ tên">
        </div>
        <div class="col-md-3">
            <label for="gender" class="form-label">Giới tính</label>
            <select class="form-select" id="gender" name="gender">
                <option value="">-- Tất cả --</option>
                <?php foreach ($genderOptions as $g): ?>
                    <option value="<?= $g ?>" <?= $gender === $g ? 'selected' : '' ?>><?= $g ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label for="mclass" class="form-label">Lớp</label>
            <select class="form-select" id="mclass" name="mclass">
                <option value="">-- Tất cả --</option>
                <?php foreach ($classList as $val => $text): ?>
                    <option value="<?= $val ?>" <?= $class === $val ? 'selected' : '' ?>><?= $text ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end gap-2">
            <button type="submit" name="search" value="1" class="btn btn-primary">Tìm</button>
            <a href="student-search.php" class="btn btn-secondary">Xóa</a>
        </div>
    </form>

    <?php if ($searched): ?>
        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php elseif (count($results) === 0): ?>
            <div class="alert alert-warning">Không tìm thấy sinh viên phù hợp.</div>
        <?php else: ?>
            <div class="alert alert-info">Tìm thấy <strong><?= count($results) ?></strong> sinh viên.</div>
            <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Mã SV</th><th>Họ tên</th><th>Giới tính</th><th>Lớp</th><th>Năm sinh</th><th>Tuổi</th>
                        <th>HTML</th><th>CSS</th><th>PHP</th><th>Tổng điểm</th><th>ĐTB</th><th>Xếp loại</th><th>Học bổng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $s) { $s->showInfo(); } ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
