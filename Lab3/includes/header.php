<?php
// $pageTitle có thể được đặt ở trang gọi header trước khi require
$pageTitle = $pageTitle ?? "Website PHP";
$current   = basename($_SERVER['PHP_SELF']);
$menu = [
    "index.php"          => "Trang chủ",
    "about.php"          => "Giới thiệu",
    "index2.php"         => "Sinh viên",
    "form-get.php"       => "Form GET",
    "form-post.php"      => "Form POST",
    "student-search.php" => "Tìm kiếm SV",
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- CSS thuần -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <!-- Header: tên + logo -->
    <div class="site-header py-3">
        <div class="container d-flex align-items-center gap-3">
            <img src="assets/images/logo.svg" alt="Logo">
            <div>
                <h1 class="h4 mb-0">Website PHP</h1>
                <small class="text-muted">Lập trình Web 1 - PHP &amp; MySQL</small>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Menu</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <?php foreach ($menu as $file => $label): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $current === $file ? 'active' : '' ?>" href="<?= $file ?>"><?= $label ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </nav>
