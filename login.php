<?php
session_start();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SportZone</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="">
    <div class="login-container">
        <div class="logo-container text-center">
            <a href="index.php" class="logo">
                        <span class="logo-black">SPORT</span>ZONE
                    </a>
            <p class="text-lg">เข้าสู่ระบบเพื่อเข้าถึงร้านของเรา</p>
        </div>
        <!-- ฟอร์ม Login -->
        <form action="login-process.php" method="POST" class="login-form">
            <div class="input-group">
                <label for="username" class="">ชื่อผู้ใช้</label>
                <input type="text" id="username" name="username" placeholder="กรุณากรอกชื่อผู้ใช้" class="input-field" required autocomplete="username"> <!-- เพิ่ม autocomplete -->
            </div>
            <div class="input-group">
                <label for="password" class="">รหัสผ่าน</label>
                <input type="password" id="password" name="password" placeholder="กรุณากรอกรหัสผ่าน" class="input-field" required autocomplete="current-password"> <!-- เพิ่ม autocomplete -->
            </div>
            <button type="submit" class="submit-btn">เข้าสู่ระบบ</button>
            <div class="register-link >
                <p class="text-gray-500">ยังไม่มีบัญชี? <a href="register.php" class="">สมัครสมาชิก</a></p>
            </div>
        </form>
    </div>
</body>
</html>