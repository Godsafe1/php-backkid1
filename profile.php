<?php
session_start();  // เริ่มต้น Session

// ตรวจสอบว่าผู้ใช้ได้ล็อกอินแล้วหรือยัง
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");  // ถ้ายังไม่ได้ล็อกอิน ให้ไปที่หน้า login
    exit();
}

// ดึงชื่อผู้ใช้จาก Session
$username = $_SESSION['username'];
?>

<h1>ยินดีต้อนรับ, <?php echo $username; ?>!</h1>  <!-- แสดงชื่อผู้ใช้ -->

<!-- ปุ่ม Logout -->
<a href="logout.php">
    <button>ออกจากระบบ</button>
</a>
