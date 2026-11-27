<?php
$conn = new mysqli("localhost", "root", "", "student_db"); // แก้ให้เหมือน list.php
$conn->set_charset("utf8mb4");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['all'])) {
        $conn->query("TRUNCATE TABLE students");            // ลบทั้งหมด และรีเซ็ต id
    } elseif (isset($_POST['id'])) {
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $id = (int)$_POST['id'];
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // เรียงลำดับ id ใหม่ให้ต่อเนื่อง 1,2,3,... หลังลบ
        $conn->query("SET @n = 0");
        $conn->query("UPDATE students SET id = (@n := @n + 1) ORDER BY id");
        $conn->query("ALTER TABLE students AUTO_INCREMENT = 1");
    }
}

header("Location: list.php");
exit;