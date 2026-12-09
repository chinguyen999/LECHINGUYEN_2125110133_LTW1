<?php
require_once __DIR__ . "/includes/students_data.php";
$pageTitle = "Danh sách sinh viên";
require __DIR__ . "/includes/header.php";
?>
<!-- main -->
<main class="container my-5">
    <section class="mb-5">
        <h3 class="mb-3">Danh sách sinh viên</h3>
        <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Mã SV</th><th>Họ tên</th><th>Giới tính</th><th>Lớp</th><th>Năm sinh</th><th>Tuổi</th>
                    <th>HTML</th><th>CSS</th><th>PHP</th><th>Tổng điểm</th><th>ĐTB</th><th>Xếp loại</th><th>Học bổng</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($students as $student) {
                    $student->showInfo();
                }
                ?>
            </tbody>
        </table>
        </div>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
