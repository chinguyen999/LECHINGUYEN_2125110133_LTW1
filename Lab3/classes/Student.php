<?php
class Student
{
    // Properties
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;
    public string $className;   // dùng cho chức năng tìm kiếm (Câu H)

    // Constructor
    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp,
        string $className = ""
    ) {
        $this->studentId = $studentId;
        $this->fullName  = $fullName;
        $this->gender    = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss  = $scoreCss;
        $this->scorePhp  = $scorePhp;
        $this->className = $className;
    }

    /** Tính tổng điểm */
    public function getTotalScore(): float
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }

    /** Tuổi dựa trên năm sinh */
    public function getAge(): int
    {
        return (int)date("Y") - $this->birthYear;
    }

    /** Điểm trung bình 3 môn (làm tròn 2 chữ số) */
    public function getAverage(): float
    {
        return round($this->getTotalScore() / 3, 2);
    }

    /** Xếp loại dựa trên điểm trung bình */
    public function getRank(): string
    {
        $avg = $this->getAverage();
        if ($avg >= 9.0) return "Xuất sắc";
        if ($avg >= 8.0) return "Giỏi";
        if ($avg >= 6.5) return "Khá";
        if ($avg >= 5.0) return "Trung bình";
        return "Yếu";
    }

    /** Học bổng: điểm TB >= 8.0 và không môn nào dưới 7.0 */
    public function getScholarship(): string
    {
        $minScore = min($this->scoreHtml, $this->scoreCss, $this->scorePhp);
        return ($this->getAverage() >= 8.0 && $minScore >= 7.0) ? "Có" : "Không";
    }

    /** Hiển thị 1 dòng <tr> trong bảng */
    public function showInfo(): void
    {
        $name  = htmlspecialchars($this->fullName);
        $cls   = htmlspecialchars($this->className);
        $avg   = number_format($this->getAverage(), 2);
        $total = number_format($this->getTotalScore(), 1);
        echo "
            <tr>
                <td>{$this->studentId}</td>
                <td>{$name}</td>
                <td>{$this->gender}</td>
                <td>{$cls}</td>
                <td>{$this->birthYear}</td>
                <td>{$this->getAge()}</td>
                <td>{$this->scoreHtml}</td>
                <td>{$this->scoreCss}</td>
                <td>{$this->scorePhp}</td>
                <td>{$total}</td>
                <td>{$avg}</td>
                <td>{$this->getRank()}</td>
                <td>{$this->getScholarship()}</td>
            </tr>
        ";
    }
}
