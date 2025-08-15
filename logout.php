<?php
session_start();

// ลบข้อมูลทั้งหมดใน Session
session_unset();

// ลบ Session
session_destroy();

// เปลี่ยนเส้นทางไปที่หน้า login
header("Location: login.php");
exit();
?>
