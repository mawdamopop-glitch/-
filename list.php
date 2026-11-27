<?php
$conn = new mysqli("localhost", "root", "", "student_db"); // แก้ตรงนี้: host, user, password, ชื่อฐานข้อมูล
$conn->set_charset("utf8mb4");

$result = $conn->query("SELECT * FROM students ORDER BY id ASC"); // แก้ตรงนี้: ชื่อตาราง
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายชื่อที่ลงทะเบียน</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background: linear-gradient(135deg, rgba(75,13,22,0.58), rgba(124,28,38,0.45)), url('น้ำตาล.jpg') center / cover no-repeat fixed;
            margin: 0; padding: 40px 16px; color: #986c51;
        }
        .box {
            max-width: 900px; margin: 0 auto; background: #fff;
            border-radius: 14px; padding: 24px;
            box-shadow: 0 12px 28px rgba(75,13,22,0.14);
        }
        h1 { margin-top: 0; font-size: 22px; }
        table { width: 100%; border-collapse: collapse; margin: 16px 0; }
        th { background: #986c51; color: #fff; }
        th, td { padding: 10px; border-bottom: 1px solid #dfb8bc; text-align: left; font-size: 14px; }
        .btn {
            display: inline-block; padding: 8px 16px; border: none; border-radius: 8px;
            font-family: 'Prompt', sans-serif; font-size: 14px; cursor: pointer;
            text-decoration: none; color: #fff; background: #986c51;
        }
        .btn-del { background: #b3414d; }
        .btn-back { background: #af8f6f; }
    </style>
</head>
<body>
<div class="box">
    <h1>รายชื่อที่ลงทะเบียน</h1>

    <table>
        <tr>
            <th>ลำดับ</th><th>ชื่อ-สกุล</th><th>รหัสนักเรียน</th><th>เพศ</th>
            <th>ระดับชั้น</th><th>อีเมล</th><th>จัดการ</th>
        </tr>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['fullname']) ?></td>
                <td><?= htmlspecialchars($row['student_id']) ?></td>
                <td><?= htmlspecialchars($row['gender']) ?></td>
                <td><?= htmlspecialchars($row['level']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td>
                    <form action="delete.php" method="post"
                          onsubmit="return confirm('ลบรายชื่อนี้ใช่หรือไม่?');">
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <button class="btn btn-del" type="submit">ลบ</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" style="text-align:center;">ยังไม่มีรายชื่อ</td></tr>
        <?php endif; ?>
    </table>

    <a href="form.html" class="btn btn-back">กลับหน้าลงทะเบียน</a>

    <?php if ($result && $result->num_rows > 0): ?>
    <form action="delete.php" method="post" style="display:inline;"
          onsubmit="return confirm('ลบรายชื่อทั้งหมดใช่หรือไม่? กู้คืนไม่ได้');">
        <input type="hidden" name="all" value="1">
        <button class="btn btn-del" type="submit">ลบทั้งหมด</button>
    </form>
    <?php endif; ?>
</div>
</body>
</html>