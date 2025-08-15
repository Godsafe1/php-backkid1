<?php
session_start();
require_once('connext.php'); // ใช้ $conn จาก PDO

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username         = trim($_POST['username']);
    $email            = trim($_POST['email']);
    $password         = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm-password']);

    // ตรวจสอบรหัสผ่านว่างหรือไม่
    if (empty($password) || empty($confirm_password)) {
        die("กรุณากรอกรหัสผ่านและยืนยันรหัสผ่าน");
    }

    // ตรวจสอบรหัสผ่านตรงกันหรือไม่
    if ($password !== $confirm_password) {
        die("รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน");
    }

    try {
        // ตรวจสอบว่าอีเมลมีอยู่ในระบบหรือยัง
        $email_check = $conn->prepare("SELECT * FROM register WHERE email = :email");
        $email_check->bindParam(":email", $email, PDO::PARAM_STR);
        $email_check->execute();

        if ($email_check->fetch(PDO::FETCH_ASSOC)) {
            die("อีเมลนี้ถูกใช้งานแล้ว");
        }

        // เข้ารหัสรหัสผ่าน
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // บันทึกข้อมูล
        $stmt = $conn->prepare("INSERT INTO register (username, email, password) VALUES (:username, :email, :password)");
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->bindParam(":email", $email, PDO::PARAM_STR);
        $stmt->bindParam(":password", $hashed_password, PDO::PARAM_STR);

        if ($stmt->execute()) {
            echo "<div>ลงทะเบียนสำเร็จ! กำลังเปลี่ยนหน้าไปยังหน้าล็อกอิน...</div>";
            echo "<script>
                    setTimeout(function() {
                        window.location.href = 'login.php';
                    }, 3000);
                  </script>";
        } else {
            echo "เกิดข้อผิดพลาดในการสมัครสมาชิก";
        }

    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
}
