<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Student.php";

class StudentDAOPDO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    /** Ánh xạ một dòng kết quả thành đối tượng Student */
    private function rowToStudent(array $row): Student
    {
        $student = new Student(
            $row["studentcode"],
            $row["fullname"],
            $row["phone"],
            $row["gender"]
        );
        $student->id        = (int)$row["id"];
        $student->createdAt = $row["created_at"];
        return $student;
    }

    /** Lấy toàn bộ sinh viên */
    public function getAll(): array
    {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $stmt = $this->conn->query($sql);

        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = $this->rowToStudent($row);
        }
        return $students;
    }

    /** Lấy sinh viên theo ID */
    public function getById(int $id): ?Student
    {
        $sql = "SELECT * FROM students WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":id" => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->rowToStudent($row) : null;
    }

    /** Tìm kiếm theo họ tên (LIKE). Từ khóa rỗng thì trả về tất cả. */
    public function search(string $keyword): array
    {
        $keyword = trim($keyword);
        if ($keyword === "") {
            return $this->getAll();
        }

        $sql = "SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        // Escape % và _ để người dùng gõ ký tự này vẫn được tìm như ký tự thường
        $like = "%" . addcslashes($keyword, "%_\\") . "%";
        $stmt->bindValue(":keyword", $like, PDO::PARAM_STR);
        $stmt->execute();

        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = $this->rowToStudent($row);
        }
        return $students;
    }

    /** Kiểm tra trùng mã sinh viên (bỏ qua sinh viên có id = $excludeId) */
    public function existsByCode(string $code, int $excludeId = 0): bool
    {
        $sql = "SELECT COUNT(*) FROM students WHERE studentcode = :code AND id <> :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":code" => $code, ":id" => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /** Thêm sinh viên */
    public function insert(Student $student): bool
    {
        $sql = "INSERT INTO students (studentcode, fullname, phone, gender)
                VALUES (:studentcode, :fullname, :phone, :gender)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":studentcode" => $student->studentCode,
            ":fullname"    => $student->fullName,
            ":phone"       => $student->phone,
            ":gender"      => $student->gender,
        ]);
    }

    /** Cập nhật sinh viên */
    public function update(Student $student): bool
    {
        $sql = "UPDATE students
                SET studentcode = :studentcode, fullname = :fullname,
                    phone = :phone, gender = :gender
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":studentcode" => $student->studentCode,
            ":fullname"    => $student->fullName,
            ":phone"       => $student->phone,
            ":gender"      => $student->gender,
            ":id"          => $student->id,
        ]);
    }

    /** Xóa sinh viên theo ID */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM students WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([":id" => $id]);
    }
}
