<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Add this line -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Register - SportZone</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body class="bg-black ">
    <div class="register-container">
        <div class="logo-container text-center">
                <a href="index.php" class="logo">
                    <span class="logo-black">SPORT</span>ZONE
                </a>
            <p class="text-lg">สมัครสมาชิกเพื่อเข้าร่วมกับเรา</p>
        </div>

        <!-- ฟอร์ม Register -->
        <form action="register_action.php" method="POST" enctype="multipart/form-data" class="register-form">
            <div class="input-group">
                <label for="username" class="">ชื่อผู้ใช้</label>
                <input type="text" id="username" name="username" placeholder="กรุณากรอกชื่อผู้ใช้" class="input-field" required autocomplete="username">
            </div>
            <div class="input-group ">
                <label for="email" class="">อีเมล</label>
                <input type="email" id="email" name="email" placeholder="กรุณากรอกอีเมล" class="input-field" required autocomplete="email">
            </div>
            <div class="input-group">
                <label for="password" class="">รหัสผ่าน</label>
                <input type="password" id="password" name="password" placeholder="กรุณากรอกรหัสผ่าน" class="input-field" required autocomplete="new-password">
            </div>
            <div class="input-group ">
                <label for="confirm-password" class="">ยืนยันรหัสผ่าน</label>
                <input type="password" id="confirm-password" name="confirm-password" placeholder="กรุณายืนยันรหัสผ่าน" class="input-field" required autocomplete="new-password">
            </div>
            <button type="submit" class="submit-btn ">สมัครสมาชิก</button>
            <div class="login-link text-center ">
                <p class="text-gray-500">มีบัญชีอยู่แล้ว? <a href="login.php" class="text-black">เข้าสู่ระบบ</a></p>
            </div>
        </form>

    </div>
</body>
</html>
