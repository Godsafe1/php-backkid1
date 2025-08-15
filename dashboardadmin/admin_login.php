<?php
session_start();

// กำหนดชื่อผู้ใช้และรหัส Admin ที่ถูกต้อง
$admin_username = 'admin';  // ตั้งชื่อผู้ใช้ Admin
$admin_password = 'admin1234'; // ตั้งรหัส Admin

// ตรวจสอบการล็อกอินเมื่อมีการส่งฟอร์ม
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_username = $_POST['username'];  // รับชื่อผู้ใช้จากฟอร์ม
    $input_password = $_POST['password'];  // รับรหัสผ่านจากฟอร์ม

    // ตรวจสอบชื่อผู้ใช้และรหัสผ่านที่กรอก
    if ($input_username === $admin_username && $input_password === $admin_password) {
        $_SESSION['admin'] = true; // ตั้ง session ว่า Admin ได้ล็อกอินแล้ว

        // เปลี่ยนไปที่หน้า Dashboard
        header("Location: dashboard.php");
        exit;
    } else {
        // เมื่อกรอกชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง
        echo "<p style='color:red;'>ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ Admin</title>
    <link rel="stylesheet" href="../css/admin_login.css">
</head>
<body>
    <h1>เข้าสู่ระบบ Admin</h1>
    <form action="admin_login.php" method="POST">
        <!-- เพิ่มช่องกรอกชื่อผู้ใช้ พร้อมกับ autocomplete="username" -->
        <input type="text" name="username" placeholder="กรอกชื่อผู้ใช้" required autocomplete="username"><br>

        <!-- เพิ่มช่องกรอกรหัสผ่าน พร้อมกับ autocomplete="new-password" -->
        <input type="password" name="password" placeholder="กรอกรหัส Admin" required autocomplete="new-password"><br>

        <button type="submit">เข้าสู่ระบบ</button>
    </form>
</body>
</html>
