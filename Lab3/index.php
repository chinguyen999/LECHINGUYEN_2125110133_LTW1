<?php
require_once __DIR__ . "/functions/common.php";

// Danh sách Laptop
$products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15",     "quantity" => 10, "price" => 16500000],
    ["id" => "LT002", "proname" => "HP Pavilion 14",       "quantity" => 8,  "price" => 17200000],
    ["id" => "LT003", "proname" => "Asus Vivobook 15",     "quantity" => 12, "price" => 14800000],
    ["id" => "LT004", "proname" => "Lenovo IdeaPad 3",     "quantity" => 9,  "price" => 13900000],
    ["id" => "LT005", "proname" => "Acer Aspire 7",        "quantity" => 7,  "price" => 18500000],
    ["id" => "LT006", "proname" => "MSI Modern 14",        "quantity" => 6,  "price" => 15600000],
    ["id" => "LT007", "proname" => "MacBook Air M1",       "quantity" => 5,  "price" => 19900000],
    ["id" => "LT008", "proname" => "LG Gram 14",           "quantity" => 4,  "price" => 26500000],
    ["id" => "LT009", "proname" => "Dell XPS 13",          "quantity" => 3,  "price" => 32000000],
    ["id" => "LT010", "proname" => "Asus TUF Gaming F15",  "quantity" => 11, "price" => 21400000],
];

// Danh sách Phụ kiện
$products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331",  "quantity" => 30, "price" => 320000],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87",  "quantity" => 20, "price" => 690000],
    ["id" => "PK003", "proname" => "Tai nghe Sony WH-CH520","quantity" => 15, "price" => 1150000],
    ["id" => "PK004", "proname" => "Webcam Logitech C270", "quantity" => 18, "price" => 540000],
    ["id" => "PK005", "proname" => "USB Kingston 64GB",    "quantity" => 50, "price" => 120000],
    ["id" => "PK006", "proname" => "Ổ cứng SSD 512GB",     "quantity" => 25, "price" => 1250000],
    ["id" => "PK007", "proname" => "Balo laptop 15.6 inch","quantity" => 22, "price" => 280000],
    ["id" => "PK008", "proname" => "Đế tản nhiệt Cooler",  "quantity" => 16, "price" => 210000],
    ["id" => "PK009", "proname" => "Hub USB-C 7 in 1",     "quantity" => 14, "price" => 450000],
    ["id" => "PK010", "proname" => "Màn hình Dell 24 inch","quantity" => 8,  "price" => 3200000],
];

$pageTitle = "Trang chủ";
require __DIR__ . "/includes/header.php";
?>

<!-- main -->
<main class="container my-5">
    <section class="mb-5">
        <!-- Danh sách 1: định dạng mặc định (250.000 đ) -->
        <?php showProductTable($products_C1, "Danh sách Laptop"); ?>
    </section>

    <section class="mb-5">
        <!-- Danh sách 2: đơn vị VNĐ, 2 chữ số thập phân (250.000,00 VNĐ) -->
        <?php showProductTable($products_C2, "Danh sách Phụ kiện máy tính", "VNĐ", 2); ?>
    </section>

    <section class="mb-5">
        <h2>Chào mừng đến với Website PHP</h2>
        <p>Đây là trang thực hành môn Lập trình Web 1. Website minh họa cách tổ chức mã nguồn
           với header/footer dùng chung, function, class &amp; object, xử lý form GET/POST
           và kiểm tra dữ liệu phía server.</p>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
