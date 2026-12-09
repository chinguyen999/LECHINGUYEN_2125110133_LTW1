<?php
// Chọn trường hợp thử: test_include.php?case=1..8
$case = $_GET['case'] ?? '';
$pageTitle = "Thử nghiệm include/require";
require __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <h2>Thử nghiệm include / require</h2>
    <ul>
        <li><a href="?case=1">include - file tồn tại</a></li>
        <li><a href="?case=2">include - file không tồn tại (Warning, chạy tiếp)</a></li>
        <li><a href="?case=3">require - file không tồn tại (Fatal error, dừng)</a></li>
        <li><a href="?case=4">include - nhúng 2 lần</a></li>
        <li><a href="?case=5">include_once - nhúng 2 lần</a></li>
        <li><a href="?case=6">require - nhúng 2 lần</a></li>
        <li><a href="?case=7">require_once - nhúng 2 lần</a></li>
        <li><a href="?case=8">include_once - file không tồn tại</a></li>
    </ul>
    <hr>
    <?php
    switch ($case) {
        case '1': include __DIR__ . "/includes/part_demo.php"; break;
        case '2': include __DIR__ . "/includes/khong_ton_tai.php"; echo "<p>Dòng này VẪN được chạy.</p>"; break;
        case '3': require __DIR__ . "/includes/khong_ton_tai.php"; echo "<p>Dòng này KHÔNG chạy.</p>"; break;
        case '4': include __DIR__ . "/includes/part_demo.php"; include __DIR__ . "/includes/part_demo.php"; break;
        case '5': include_once __DIR__ . "/includes/part_demo.php"; include_once __DIR__ . "/includes/part_demo.php"; break;
        case '6': require __DIR__ . "/includes/part_demo.php"; require __DIR__ . "/includes/part_demo.php"; break;
        case '7': require_once __DIR__ . "/includes/part_demo.php"; require_once __DIR__ . "/includes/part_demo.php"; break;
        case '8': include_once __DIR__ . "/includes/khong_ton_tai.php"; echo "<p>Dòng này VẪN được chạy.</p>"; break;
        default: echo "<p>Hãy chọn một trường hợp ở trên.</p>";
    }
    ?>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
