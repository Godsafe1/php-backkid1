<?php
session_start();
require_once 'connext.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$conn) {
        die("Database connection not established.");
    }

    try {
        $stmt = $conn->prepare("SELECT * FROM register WHERE username = :username");
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // ถ้าเก็บรหัสผ่าน plain text
            if ($password === $user['password']) {
                $_SESSION['username'] = $user['username'];
                header("Location: index.php");
                exit();
            }

            // ถ้าเก็บรหัสผ่านแบบ hash
            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                header("Location: index.php");
                exit();
            }

            echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.location.href='login.php';</script>";
        } else {
            echo "<script>alert('ไม่พบชื่อผู้ใช้'); window.location.href='login.php';</script>";
        }
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
} else {
    header("Location: login.php");
    exit();
}
