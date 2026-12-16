<?php
class Database
{
    private string $host     = "localhost";
    private string $username = "root";
    private string $password = "";
    private string $database = "lechinguyen_mydb1";   // đổi thành hotenkhongdau_mydb1 của bạn
    private int    $port     = 3306;                   // đổi nếu MySQL dùng port khác

    public function getConnection(): mysqli
    {
        // Báo lỗi bằng exception để dễ bắt lỗi (try/catch)
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $conn = new mysqli(
                $this->host,
                $this->username,
                $this->password,
                $this->database,
                $this->port
            );
        } catch (mysqli_sql_exception $e) {
            die("Kết nối CSDL thất bại: " . htmlspecialchars($e->getMessage()));
        }

        $conn->set_charset("utf8mb4");
        return $conn;
    }
}
