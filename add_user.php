<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
    if ($conn->query($sql)) {
        header("Location: account.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<form method="POST" class="container mt-5">
    <h3>เพิ่มผู้ใช้ใหม่</h3>
    <input type="text" name="name" placeholder="ชื่อ" class="form-control mb-2" required>
    <input type="email" name="email" placeholder="อีเมล" class="form-control mb-2" required>
    <input type="password" name="password" placeholder="รหัสผ่าน" class="form-control mb-2" required>
    <select name="role" class="form-control mb-2">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select>
    <button type="submit" class="btn btn-primary">บันทึก</button>
</form>