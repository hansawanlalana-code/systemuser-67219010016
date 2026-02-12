<?php
include 'db.php';

// 1. ตรวจสอบว่ามีการส่ง ID มาหรือไม่
if (!isset($_GET['id'])) {
    header("Location: account.php");
    exit;
}

$id = $_GET['id'];

// 2. ดึงข้อมูลผู้ใช้จาก ID เพื่อมาแสดงใน Form
$sql_select = "SELECT * FROM users WHERE id = $id";
$result = $conn->query($sql_select);
$user = $result->fetch_assoc();

if (!$user) {
    echo "ไม่พบข้อมูลผู้ใช้";
    exit;
}

// 3. ส่วนของการอัปเดตข้อมูลเมื่อกดปุ่ม "แก้ไขข้อมูล"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    // ตรวจสอบว่ามีการเปลี่ยนรหัสผ่านไหม? 
    // ถ้าช่องรหัสผ่านว่าง ให้ใช้รหัสผ่านเดิม แต่ถ้ากรอกมาใหม่ ให้ Hash รหัสผ่านใหม่
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql_update = "UPDATE users SET name='$name', email='$email', password='$password', role='$role' WHERE id=$id";
    } else {
        $sql_update = "UPDATE users SET name='$name', email='$email', role='$role' WHERE id=$id";
    }

    if ($conn->query($sql_update)) {
        header("Location: account.php");
        exit;
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูลผู้ใช้</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">แก้ไขข้อมูลผู้ใช้</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">ชื่อ-นามสกุล</label>
                    <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">อีเมล</label>
                    <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">รหัสผ่านใหม่ (ปล่อยว่างไว้หากไม่ต้องการเปลี่ยน)</label>
                    <input type="password" name="password" class="form-control" placeholder="ระบุรหัสผ่านใหม่">
                </div>
                <div class="mb-3">
                    <label class="form-label">บทบาท</label>
                    <select name="role" class="form-select">
                        <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User</option>
                        <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="account.php" class="btn btn-secondary">ยกเลิก</a>
                    <button type="submit" class="btn btn-warning">บันทึกการแก้ไข</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>