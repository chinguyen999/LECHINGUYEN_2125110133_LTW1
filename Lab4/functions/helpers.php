<?php
/** Escape dữ liệu khi hiển thị (chống XSS). Chấp nhận null. */
function h(?string $value): string
{
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

/**
 * Kiểm tra dữ liệu sinh viên (dùng cho cả Thêm và Sửa).
 * @param array      $data      studentCode, fullName, phone, gender (đã trim)
 * @param StudentDAO|StudentDAOPDO $dao
 * @param int        $excludeId id sinh viên đang sửa (0 nếu là thêm mới)
 * @return array danh sách lỗi (rỗng nếu hợp lệ)
 */
function validateStudent(array $data, $dao, int $excludeId = 0): array
{
    $errors = [];

    // Mã sinh viên
    if ($data["studentCode"] === "") {
        $errors[] = "Mã sinh viên không được để trống.";
    } elseif (mb_strlen($data["studentCode"]) > 20) {
        $errors[] = "Mã sinh viên tối đa 20 ký tự.";
    } elseif (!preg_match('/^[A-Za-z0-9_-]+$/', $data["studentCode"])) {
        $errors[] = "Mã sinh viên chỉ gồm chữ, số, dấu gạch ngang hoặc gạch dưới.";
    } elseif ($dao->existsByCode($data["studentCode"], $excludeId)) {
        $errors[] = "Mã sinh viên đã tồn tại.";
    }

    // Họ và tên
    if ($data["fullName"] === "") {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($data["fullName"]) < 2) {
        $errors[] = "Họ và tên phải có ít nhất 2 ký tự.";
    } elseif (mb_strlen($data["fullName"]) > 100) {
        $errors[] = "Họ và tên tối đa 100 ký tự.";
    }

    // Số điện thoại (không bắt buộc)
    if ($data["phone"] !== "" && !preg_match('/^[0-9]{9,11}$/', $data["phone"])) {
        $errors[] = "Số điện thoại phải gồm 9 đến 11 chữ số.";
    }

    // Giới tính
    if (!in_array($data["gender"], ["Nam", "Nữ"], true)) {
        $errors[] = "Giới tính không hợp lệ.";
    }

    return $errors;
}
