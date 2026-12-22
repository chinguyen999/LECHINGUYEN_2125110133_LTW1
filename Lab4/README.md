# Lab 4 - Kết nối và truy vấn cơ sở dữ liệu trong PHP

## 1. MySQL và phpMyAdmin
- **MySQL** là hệ quản trị cơ sở dữ liệu (server) lưu trữ và xử lý dữ liệu, chạy ở cổng 3306.
- **phpMyAdmin** là ứng dụng web (viết bằng PHP) cung cấp giao diện để thao tác với MySQL (tạo CSDL, bảng, chạy SQL, export/import) mà không cần gõ lệnh. phpMyAdmin chỉ là công cụ quản lý, không phải CSDL.

## 2. Database, Table, Record, Field
| Khái niệm | Ý nghĩa | Ví dụ |
|---|---|---|
| Database | Tập hợp các bảng có liên quan | `hotenkhongdau_mydb1` |
| Table | Bảng lưu dữ liệu theo hàng và cột | `students`, `courses` |
| Record (Row) | Một dòng dữ liệu, tương ứng một đối tượng | Sinh viên SV001 |
| Field (Column) | Một cột, một thuộc tính của bản ghi | `fullname`, `phone` |

## 3. PRIMARY KEY, AUTO_INCREMENT, UNIQUE
- **PRIMARY KEY**: khóa chính, định danh duy nhất mỗi bản ghi, không được trùng và không được NULL; mỗi bảng có một khóa chính.
- **AUTO_INCREMENT**: MySQL tự tăng giá trị số (1, 2, 3...) khi thêm bản ghi, nên không cần nhập `id`.
- **UNIQUE**: ràng buộc không cho trùng giá trị trong cột (ví dụ `studentcode`); một bảng có thể có nhiều cột UNIQUE và cho phép NULL.

## 4. MySQLi Procedural và Object-Oriented
- **Procedural**: dùng hàm, kết nối truyền vào từng hàm: `$conn = mysqli_connect(...); mysqli_query($conn, $sql);`
- **Object-Oriented**: tạo đối tượng và gọi phương thức: `$conn = new mysqli(...); $conn->query($sql);`
- Hai cách có chức năng như nhau; OOP gọn và phù hợp mô hình Class/DAO dùng trong lab này.

## 5. fetch_assoc() và fetch_all()
- `fetch_assoc()`: lấy **một dòng** kết quả mỗi lần gọi dưới dạng mảng kết hợp (key là tên cột), trả `null` khi hết dòng; thường dùng trong vòng `while`, tiết kiệm bộ nhớ.
- `fetch_all()`: lấy **toàn bộ** các dòng cùng lúc thành một mảng (dùng `MYSQLI_ASSOC` để key là tên cột); gọn nhưng tốn bộ nhớ với dữ liệu lớn.

## 6. Export và Import cơ sở dữ liệu
- **Export**: xuất cấu trúc và dữ liệu ra file `.sql` để sao lưu, chuyển sang máy khác, nộp bài hoặc đưa lên GitHub.
- **Import**: nạp file `.sql` vào MySQL để phục hồi hoặc nhân bản CSDL (ví dụ từ `mydb1` sang `mydb2`).

## Cấu trúc và cách chạy
1. Tạo CSDL `hotenkhongdau_mydb1`, import `database/hotenkhongdau_mydb1.sql` (hoặc file bạn tự export).
2. Kiểm tra tên CSDL, user, password, port trong `config/Database.php`.
3. Mở `http://localhost/<thu-muc>/Lab4/student_index.php`.

---

# Lab 5 - Kết nối và truy vấn cơ sở dữ liệu với PDO

## Câu B - Giải thích thuộc tính
- `setAttribute()` thiết lập thuộc tính cho đối tượng PDO.
- `PDO::ATTR_ERRMODE` là thuộc tính quy định **cách PDO báo lỗi**.
- `PDO::ERRMODE_EXCEPTION` là giá trị khiến PDO **ném `PDOException`** khi có lỗi, để bắt bằng `try...catch`. Nếu không đặt, PDO mặc định chỉ trả `false` hoặc cảnh báo nên rất khó phát hiện lỗi.

## Câu C - PDO với MySQL và SQLite: giống và khác

| | MySQL | SQLite |
|---|---|---|
| Giống | Cùng dùng `new PDO($dsn)`, `setAttribute`, `query()`, `fetchAll(PDO::FETCH_ASSOC)`, `try...catch...finally`, gán `null` để đóng kết nối. Mã truy vấn gần như không đổi. | |
| Loại | Cần MySQL Server đang chạy | Một file `.sqlite`, không cần server |
| DSN | `mysql:host=...;port=...;dbname=...;charset=utf8mb4` | `sqlite:đường_dẫn_file` |
| Tài khoản | Cần username, password | Không cần |
| Kiểu dữ liệu | Chặt chẽ (INT, VARCHAR, TIMESTAMP...) | Linh hoạt (INTEGER, TEXT...) |
| Khóa tự tăng | `AUTO_INCREMENT` | `AUTOINCREMENT` |
| Dùng khi | Ứng dụng web nhiều người dùng | Ứng dụng nhỏ, thử nghiệm, lưu cục bộ |

Nhờ PDO, chỉ cần đổi DSN (và tài khoản) là chuyển được giữa các hệ quản trị.

## Câu D - Prepared Statement
- **Positional Parameter (`?`)**: truyền theo thứ tự, `execute(["%An%"])`.
- **Named Parameter (`:name`)**: truyền theo tên, `execute([":keyword" => "%An%"])`, dễ đọc và không sợ nhầm thứ tự nên được ưu tiên.
- Prepared Statement tách câu SQL khỏi dữ liệu nên **chống SQL Injection**. Đã thử với từ khóa `' OR '1'='1`: không có kết quả sai và không lỗi.
- `LIKE '%từ_khóa%'` tìm chuỗi con trong họ tên; ký tự `%` và `_` của người dùng được escape.

## Câu F - So sánh DSN

| Hệ quản trị | DSN |
|---|---|
| MySQL | `mysql:host=localhost;port=3306;dbname=mydb;charset=utf8mb4` |
| SQLite | `sqlite:/duong-dan/student_db.sqlite` |
| SQL Server | `sqlsrv:Server=localhost\SQLEXPRESS;Database=student_db;TrustServerCertificate=1` |

Cài `pdo_sqlsrv`: tải *Microsoft Drivers for PHP for SQL Server*, chọn file `php_pdo_sqlsrv_<phiên_bản_PHP>_ts_x64.dll` đúng với PHP của XAMPP (kiểm tra bằng `phpinfo()`), chép vào `C:\xampp\php\ext`, thêm `extension=pdo_sqlsrv` vào `php.ini`, cài **ODBC Driver 17/18 for SQL Server**, rồi khởi động lại Apache.

## Câu G - DatabasePDO và StudentDAOPDO
- `DatabasePDO::getConnection()` là phương thức `static`: gọi trực tiếp, không cần `new`.
- `StudentDAOPDO` có cùng các phương thức với `StudentDAO` (MySQLi) nên các trang chỉ cần đổi lớp DAO, giao diện, Model (`Student`) và CSDL giữ nguyên.
- Khác biệt MySQLi và PDO: MySQLi chỉ dùng cho MySQL; PDO dùng được nhiều hệ quản trị, hỗ trợ Named Parameter, còn MySQLi chỉ hỗ trợ dấu `?`.
- PDO không có `close()`; gán `$conn = null` (trong `finally`) để đóng kết nối.
