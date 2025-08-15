<?php
session_start(); // เริ่มต้น session

// ตรวจสอบว่าผู้ใช้ล็อกอินแล้วหรือยัง
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; // ถ้ายังไม่ได้ล็อกอินให้แสดงว่าเป็น 'Guest'

?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportZone - Just Do It</title>
    <base href="/BACKENDKID/">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-white">
    <nav class="nav">
        <div class="container nav-content">
            <div class="nav-left">
                <div class="logo-group">
                    <button id="backButton" class="back-btn hidden" onclick="goBack()" title="ย้อนกลับ">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <a href="index.php" class="logo">
                        <span class="logo-black">SPORT</span>ZONE
                    </a>
                </div>
                <div class="nav-links">
                    <a href="pages/men.php" class="nav-link">ผู้ชาย</a>
                    <a href="pages/women.php" class="nav-link">ผู้หญิง</a>
                    <a href="pages/kid.php" class="nav-link">เด็ก</a>
                    <a href="pages/sport.php" class="nav-link">กีฬา</a>
                    <a href="pages/brand.php" class="nav-link">แบรนด์</a>
                </div>
            </div>
            <div class="nav-right">
                <div class="search-box">
                    <input type="text" placeholder="ค้นหา">
                    <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <button class="nav-icon-btn">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </button>
                <button onclick="openUserMenu()" class="nav-icon-btn">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </button>
                <button onclick="openCart()" class="nav-icon-btn cart-btn relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    <!-- badge จำนวน -->
                    <span id="cart-count-badge" class="quantity-control">0</span>
                </button>
                <div id="cartModal" class="modal hidden">
                <div class="cart-container">
                    <!-- แสดงชื่อผู้ใช้ที่ล็อกอิน -->
                    <h2 class="cart-header">ตะกร้าสินค้า</h2>
                    <ul id="cartItems"></ul>
                    <button class="checkout-button" onclick="closeCart()">ปิด</button>
                    
                </div>
                
            </div>
                              <!-- เมื่อผู้ใช้ล็อกอินแล้ว -->
                <div class="container nav-content ">
                    <?php
                    // ตรวจสอบการล็อกอิน
                    if (isset($_SESSION['username'])) {
                        $username = $_SESSION['username'];
                        // แสดงชื่อผู้ใช้ และปุ่ม Logout
                        echo "<span class='user-name'>ยินดีต้อนรับ, $username!</span>";
                        echo '<a href="logout.php"><button class="auth-btn-logout-btn">Logout</button></a>';
                    } else {
                        // ถ้ายังไม่ได้ล็อกอิน ให้แสดงปุ่ม Login และ Register
                        echo '<a href="login.php"><button class="auth-btn-login-btn">Login</button></a>';
                        echo '<a href="register.php"><button class="auth-btn register-btn">Register</button></a>';
                    }
                    ?>
                </div>
      
            </div>
        </div>
    </nav>
</body>
</html>
