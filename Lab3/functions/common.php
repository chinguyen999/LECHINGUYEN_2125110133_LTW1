<?php
/**
 * Định dạng tiền tệ (có tham số mặc định)
 * @param mixed  $price    Giá tiền
 * @param string $currency Đơn vị tiền tệ (mặc định "đ")
 * @param int    $decimals Số chữ số thập phân (mặc định 0)
 * @return string
 */
function formatPrice($price, $currency = "đ", $decimals = 0)
{
    return number_format($price, $decimals, ",", ".") . " $currency";
}

/**
 * Tính tổng số lượng sản phẩm.
 * @param array $products
 * @return int
 */
function getTotalQuantity($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total += $product['quantity'];
    }
    return $total;
}

/**
 * Tính tổng giá nhập = Σ (số lượng × giá nhập).
 * @param array $products
 * @return int
 */
function getTotalPrice($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total += $product['quantity'] * $product['price'];
    }
    return $total;
}

/**
 * Hiển thị danh sách sản phẩm dạng bảng.
 * Các tham số $currency, $decimals có giá trị mặc định nên các lời gọi cũ vẫn chạy.
 */
function showProductTable($products, $tableTitle, $currency = "đ", $decimals = 0)
{
    echo "<h3 class='mt-4 mb-3'>$tableTitle</h3>";
    echo "<table class='table table-bordered table-hover table-striped align-middle'>";
    echo "
        <thead class='table-dark'>
            <tr>
                <th width='60'>STT</th>
                <th width='120'>Mã SP</th>
                <th>Tên sản phẩm</th>
                <th width='120'>Số lượng</th>
                <th width='200' class='text-end'>Giá nhập</th>
            </tr>
        </thead>
        <tbody>
    ";
    foreach ($products as $key => $product) {
        echo "<tr>";
        echo "<td>" . ($key + 1) . "</td>";
        echo "<td>{$product['id']}</td>";
        echo "<td>{$product['proname']}</td>";
        echo "<td class='text-center'>{$product['quantity']}</td>";
        echo "<td class='text-end'>" . formatPrice($product['price'], $currency, $decimals) . "</td>";
        echo "</tr>";
    }
    echo "
        </tbody>
        <tfoot class='table-warning fw-bold'>
            <tr>
                <td colspan='3' class='text-end'>Tổng cộng</td>
                <td class='text-center'>" . getTotalQuantity($products) . "</td>
                <td></td>
            </tr>
            <tr>
                <td colspan='4' class='text-end'>Tổng giá trị nhập</td>
                <td class='text-end'>" . formatPrice(getTotalPrice($products), $currency, $decimals) . "</td>
            </tr>
        </tfoot>
    ";
    echo "</table>";
}
