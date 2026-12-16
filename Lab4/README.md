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
