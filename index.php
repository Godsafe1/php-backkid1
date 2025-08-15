<?php
include_once 'includes/header.php';
include_once 'connext.php';  // เชื่อมต่อฐานข้อมูล

// ดึงข้อมูลสินค้าจากฐานข้อมูล
$sql = "SELECT * FROM product";  // ใช้ SELECT เพื่อดึงข้อมูลทั้งหมดจากตาราง product
$stmt = $conn->query($sql);

// ตรวจสอบว่า query มีข้อมูลหรือไม่
if ($stmt->rowCount() > 0) {
    // ถ้ามีข้อมูลสินค้า
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // ถ้าไม่มีข้อมูล
    $products = [];
}
?>



<section class="hero-section">
    <div class="container hero-content">
        <div class="hero-text">
            <h1 class="hero-title">JUST<br><span>DO IT</span></h1>
            <p class="hero-subtitle">
                ค้นพบคอลเลกชันใหม่ล่าสุด พร้อมเทคโนโลยีล้ำสมัย<br>
                เพื่อประสิทธิภาพการออกกำลังกายที่เหนือกว่า
            </p>
            <div class="hero-buttons">
                <a href="men.php" class="btn btn-primary">ช้อปเลย</a>
                <a href="#" class="btn btn-outline">ดูคอลเลกชัน</a>
            </div>
        </div>
        <div class="hero-image-container">
            <div class="hero-image-card">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                    alt="รองเท้าวิ่งสีแดง" class="hero-image">
                <div class="hero-image-overlay"></div>
                <div class="hero-image-text">
                    <h3>รองเท้าวิ่งใหม่</h3>
                    <p>เทคโนโลยี Air Max</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="categories-section">
    <div class="container">
        <h2 class="section-title">ช้อปตามหมวดหมู่</h2>
        <div class="categories-grid">
            <a href="pages/men.php" class="category-card">
                <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                    alt="รองเท้าผู้ชาย" class="category-image">
                <div class="category-overlay-black"></div>
                <div class="category-text">
                    <h3>รองเท้าผู้ชาย</h3>
                    <p>คอลเลกชันใหม่ล่าสุด</p>
                </div>
            </a>
            <a href="pages/women.php" class="category-card">
                <img src="https://images.unsplash.com/photo-1515955656352-a1fa3ffcd111?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                    alt="รองเท้าผู้หญิง" class="category-image">
                <div class="category-overlay-pink"></div>
                <div class="category-text">
                    <h3>รองเท้าผู้หญิง</h3>
                    <p>สไตล์และความสบาย</p>
                </div>
            </a>
            <a href="#" class="category-card">
                <img src="https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                    alt="รองเท้าเด็ก" class="category-image">
                <div class="category-overlay-blue"></div>
                <div class="category-text">
                    <h3>รองเท้าเด็ก</h3>
                    <p>สำหรับนักกีฬาตัวเล็ก</p>
                </div>
            </a>
            <a href="pages/men.php" class="category-card">
                <img src="https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                    alt="รองเท้าผู้ชาย" class="category-image">
                <div class="category-overlay-black"></div>
                <div class="category-text">
                    <h3>รองเท้ากีฬา</h3>
                    <p>คอลเลกชันใหม่ล่าสุด</p>
                </div>
            </a>
            <a href="pages/women.php" class="category-card">
                <img src="https://themomentum.co/wp-content/uploads/2022/10/web-1.jpg"
                    alt="รองเท้าผู้หญิง" class="category-image">
                <div class="category-overlay-pink"></div>
                <div class="category-text">
                    <h3>รองเท้าแบรนด์</h3>
                    <p>สไตล์และความสบาย</p>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="featured-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">สินค้าแนะนำ</h2>
        </div>

        <div class="products-grid">
            <?php foreach ($products as $product) { ?>
            <div class="product-card">
                <div class="product-image-container">
                    <img src="<?= $product['product_img'] ?>" alt="<?= $product['product_name'] ?>" class="product-image">
                </div>
                <div class="product-info">
                    <h3><?= $product['product_name'] ?></h3>
                    <p class="product-type"><?= $product['product_desc'] ?></p>
                    <div class="product-footer">
                        <span class="product-price">฿<?= number_format($product['product_price'], 2) ?></span>
                        <span class="product-stock">จำนวนในสต็อก: <?= $product['product_stock'] ?> ชิ้น</span> <!-- แสดงจำนวนสต็อก -->
                        <button onclick="addToCart('<?= $product['product_name'] ?>', <?= $product['product_price'] ?>, '<?= $product['product_img'] ?>')" 
                                class="btn-add-to-cart" 
                                <?= $product['product_stock'] <= 0 ? 'disabled' : '' ?>>
                            <?= $product['product_stock'] <= 0 ? 'สินค้าหมด' : 'เพิ่มลงตะกร้า' ?>
                        </button>

                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php include_once 'includes/footer.php'; ?>
