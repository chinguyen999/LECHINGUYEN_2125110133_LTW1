<?php
// Câu E - Hiển thị, tìm kiếm, thêm, sửa, xóa sinh viên bằng PDO + Named Parameter
require_once __DIR__ . "/../models/Student.php";

function h(?string $v): string { return htmlspecialchars($v ?? "", ENT_QUOTES, "UTF-8"); }

$host = "localhost"; $port = 3306;
$database = "lechinguyen_mydb1";   // tên DB của bạn
$username = "root"; $password = "";

$messages = [
    "added"   => ["success", "Thêm sinh viên thành công."],
    "updated" => ["success", "Cập nhật sinh viên thành công."],
    "deleted" => ["success", "Xóa sinh viên thành công."],
];
$alert    = $messages[$_GET["msg"] ?? ""] ?? null;   // [kiểu, nội dung]
$keyword  = trim($_GET["keyword"] ?? "");
$action   = $_GET["action"] ?? "list";               // list | add | edit
$editId   = (int)($_GET["id"] ?? 0);
$students = [];
$errors   = [];
$form     = ["studentCode" => "", "fullName" => "", "phone" => "", "gender" => "Nam"];
$conn = null;
$stmt = null;

try {
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ---------- Xử lý POST: thêm / sửa / xóa ----------
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $op = $_POST["op"] ?? "";

        if ($op === "delete") {
            $id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
            if ($id === false || $id === null || $id <= 0) {
                $alert = ["danger", "ID không hợp lệ."];
            } else {
                $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
                $stmt->execute([":id" => $id]);
                if ($stmt->rowCount() > 0) {
                    header("Location: test-pdo4.php?msg=deleted");
                    exit;
                }
                $alert = ["danger", "Không tìm thấy sinh viên cần xóa."];
            }
        } elseif ($op === "add" || $op === "edit") {
            $action = $op;
            $editId = (int)($_POST["id"] ?? 0);
            $form = [
                "studentCode" => trim($_POST["studentCode"] ?? ""),
                "fullName"    => trim($_POST["fullName"] ?? ""),
                "phone"       => trim($_POST["phone"] ?? ""),
                "gender"      => $_POST["gender"] ?? "",
            ];

            // Validation
            if ($form["studentCode"] === "" || mb_strlen($form["studentCode"]) > 20) {
                $errors[] = "Mã sinh viên không được trống và tối đa 20 ký tự.";
            } else {
                $stmt = $conn->prepare("SELECT COUNT(*) FROM students WHERE studentcode = :code AND id <> :id");
                $stmt->execute([":code" => $form["studentCode"], ":id" => $op === "edit" ? $editId : 0]);
                if ((int)$stmt->fetchColumn() > 0) $errors[] = "Mã sinh viên đã tồn tại.";
            }
            if (mb_strlen($form["fullName"]) < 2 || mb_strlen($form["fullName"]) > 100) {
                $errors[] = "Họ và tên phải từ 2 đến 100 ký tự.";
            }
            if ($form["phone"] !== "" && !preg_match('/^[0-9]{9,11}$/', $form["phone"])) {
                $errors[] = "Số điện thoại phải gồm 9 đến 11 chữ số.";
            }
            if (!in_array($form["gender"], ["Nam", "Nữ"], true)) {
                $errors[] = "Giới tính không hợp lệ.";
            }

            if (count($errors) === 0) {
                $student = new Student(
                    $form["studentCode"], $form["fullName"],
                    $form["phone"] === "" ? null : $form["phone"], $form["gender"]
                );
                if ($op === "add") {
                    $stmt = $conn->prepare(
                        "INSERT INTO students (studentcode, fullname, phone, gender)
                         VALUES (:studentcode, :fullname, :phone, :gender)");
                    $stmt->execute([
                        ":studentcode" => $student->studentCode, ":fullname" => $student->fullName,
                        ":phone" => $student->phone, ":gender" => $student->gender,
                    ]);
                    header("Location: test-pdo4.php?msg=added");
                } else {
                    $stmt = $conn->prepare(
                        "UPDATE students SET studentcode = :studentcode, fullname = :fullname,
                                phone = :phone, gender = :gender WHERE id = :id");
                    $stmt->execute([
                        ":studentcode" => $student->studentCode, ":fullname" => $student->fullName,
                        ":phone" => $student->phone, ":gender" => $student->gender, ":id" => $editId,
                    ]);
                    header("Location: test-pdo4.php?msg=updated");
                }
                exit;
            }
        }
    }

    // ---------- Mở form sửa: nạp dữ liệu cũ ----------
    if ($action === "edit" && $_SERVER["REQUEST_METHOD"] !== "POST") {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([":id" => $editId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $form = ["studentCode" => $row["studentcode"], "fullName" => $row["fullname"],
                     "phone" => $row["phone"] ?? "", "gender" => $row["gender"]];
        } else {
            $alert  = ["warning", "Không tìm thấy sinh viên cần sửa."];
            $action = "list";
        }
    }

    // ---------- Danh sách + tìm kiếm ----------
    if ($action === "list") {
        if ($keyword === "") {
            $stmt = $conn->query("SELECT * FROM students ORDER BY id");
        } else {
            $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id");
            $stmt->execute([":keyword" => "%" . addcslashes($keyword, "%_\\") . "%"]);
        }
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $s = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
            $s->id = (int)$row["id"];
            $students[] = $s;
        }
    }
} catch (PDOException $e) {
    $alert = ["danger", "Lỗi: " . $e->getMessage()];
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
    <title>Quản lý sinh viên (PDO)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">

<?php if ($alert): ?>
    <div class="alert alert-<?= $alert[0] ?>"><?= h($alert[1]) ?></div>
<?php endif; ?>

<?php if ($action === "add" || $action === "edit"): ?>
    <!-- ================= FORM THÊM / SỬA ================= -->
    <h4 class="mb-3 text-uppercase"><?= $action === "add" ? "Thêm sinh viên" : "Sửa sinh viên" ?></h4>
    <?php if (count($errors) > 0): ?>
        <div class="alert alert-danger"><ul class="mb-0">
            <?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
    <form method="post" action="test-pdo4.php?action=<?= $action ?><?= $action === "edit" ? "&id=" . $editId : "" ?>">
        <input type="hidden" name="op" value="<?= $action ?>">
        <input type="hidden" name="id" value="<?= $editId ?>">
        <div class="mb-3"><label class="form-label">Mã sinh viên</label>
            <input type="text" name="studentCode" class="form-control" value="<?= h($form["studentCode"]) ?>" required></div>
        <div class="mb-3"><label class="form-label">Họ và tên</label>
            <input type="text" name="fullName" class="form-control" value="<?= h($form["fullName"]) ?>" required></div>
        <div class="mb-3"><label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="<?= h($form["phone"]) ?>"></div>
        <div class="mb-3"><label class="form-label d-block">Giới tính</label>
            <?php foreach (["Nam", "Nữ"] as $g): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="g<?= $g ?>" value="<?= $g ?>"
                           <?= $form["gender"] === $g ? "checked" : "" ?>>
                    <label class="form-check-label" for="g<?= $g ?>"><?= $g ?></label>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="btn btn-primary">Lưu</button>
        <a href="test-pdo4.php" class="btn btn-secondary">Quay lại</a>
    </form>

<?php else: ?>
    <!-- ================= DANH SÁCH + TÌM KIẾM ================= -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-uppercase mb-0">Danh sách sinh viên</h4>
        <a href="test-pdo4.php?action=add" class="btn btn-success">+ Thêm sinh viên</a>
    </div>
    <form method="get" class="d-flex gap-2 mb-2">
        <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên cần tìm" value="<?= h($keyword) ?>">
        <button class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>
    <p class="small text-muted">Tìm thấy <?= count($students) ?> sinh viên</p>
    <table class="table table-hover">
        <thead><tr><th>STT</th><th>Mã SV</th><th>Họ tên</th><th>Giới tính</th><th>Thao tác</th></tr></thead>
        <tbody>
        <?php if (count($students) === 0): ?>
            <tr><td colspan="5" class="text-center text-muted">Không tìm thấy sinh viên phù hợp.</td></tr>
        <?php endif; ?>
        <?php foreach ($students as $i => $s): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= h($s->studentCode) ?></td>
                <td><?= h($s->fullName) ?></td>
                <td><?= h($s->gender) ?></td>
                <td>
                    <a href="test-pdo4.php?action=edit&id=<?= $s->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <form method="post" action="test-pdo4.php" class="d-inline"
                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên này?');">
                        <input type="hidden" name="op" value="delete">
                        <input type="hidden" name="id" value="<?= $s->id ?>">
                        <button class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</div>
</body>
</html>
