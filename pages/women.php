<?php 

include_once '../includes/header.php'; 

// เชื่อมต่อฐานข้อมูล
include_once '../connext.php';  // ตรวจสอบเส้นทางไฟล์ connext.php ให้ถูกต้อง

// ฟังก์ชั่นกรองสินค้าโดยหมวดหมู่
$sql = "SELECT * FROM product WHERE product_category = 'ผู้หญิง'"; // ดึงเฉพาะรองเท้าผู้ชาย
$stmt = $conn->prepare($sql);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$conn = null;  // ปิดการเชื่อมต่อฐานข้อมูล


?>

<section class="hero-section">
    <div class="container hero-content">
        <div class="hero-text">
            <h1 class="hero-title">รองเท้าผู้หญิง<br><span>สำหรับทุกสไตล์ของคุณ</span></h1>
            <p class="hero-subtitle">
                ค้นพบคอลเลกชันรองเท้าผู้หญิงใหม่ล่าสุด พร้อมดีไซน์ที่ไม่ซ้ำใคร
            </p>
            <div class="hero-buttons">
                <a href="women-shoes.php" class="btn btn-primary">
                    ช้อปเลย
                </a>
                <a href="#collections" class="btn btn-outline">
                    ดูคอลเลกชัน
                </a>
            </div>
        </div>
        <div class="hero-image-container">
            <div class="hero-image-card">
                <img src="https://continew.co.th/media/catalog/product/cache/c7a2609edde15cd194a9cb9af2917d57/c/o/coifw005-2.jpg"
                     alt="รองเท้าผู้หญิง" class="hero-image">
                <div class="hero-image-overlay"></div>
                <div class="hero-image-text">
                    <h3>รองเท้าผู้หญิง</h3>
                    <p>รองเท้าที่จะทำให้คุณรู้สึกพิเศษในทุกๆ วัน</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="categories-section">
    <div class="container">
        <h2 class="section-title">ช้อปตามหมวดหมู่</h2>
        <div class="categories-grid">
            <a href="pages/sport.php" class="category-card">
                <img src="https://static.nike.com/a/images/t_PDP_936_v1/f_auto,q_auto:eco/6188443e-71b7-49f2-b0c3-619dd3ef039a/NIKE+UPLIFT+SC.png"
                     alt="รองเท้าผู้ชาย" class="category-image">
                <div class="category-overlay-blue"></div>
                <div class="category-text">
                    <h3>รองเท้าผู้ชาย</h3>
                    <p>รองเท้าที่เหมาะกับทุกไลฟ์สไตล์</p>
                </div>
            </a>
             <a href="pages/kid.php" class="category-card">
                <img src="https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                     alt="รองเท้าเด็ก" class="category-image">
                <div class="category-overlay-blue"></div>
                <div class="category-text">
                    <h3>รองเท้าเด็ก</h3>
                    <p>รองเท้าที่เหมาะกับทุกไลฟ์สไตล์</p>
                </div>
            </a>
             <a href="pages/sport.php" class="category-card">
                <img src="https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                     alt="รองเท้ากีฬา" class="category-image">
                <div class="category-overlay-blue"></div>
                <div class="category-text">
                    <h3>รองเท้ากีฬา</h3>
                    <p>รองเท้าที่เหมาะกับทุกไลฟ์สไตล์</p>
                </div>
            </a>
             <a href="pages/brand.php" class="category-card">
                <img src="https://themomentum.co/wp-content/uploads/2022/10/web-1.jpg"
                     alt="รองเท้าแบรนด์" class="category-image">
                <div class="category-overlay-blue"></div>
                <div class="category-text">
                    <h3>รองเท้าแบรนด์</h3>
                    <p>รองเท้าที่เหมาะกับทุกไลฟ์สไตล์</p>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="featured-section">
    <div class="container">
            <div class="section-header">
                <h2 class="section-title">สินค้าแนะนำสำหรับผู้หญิง</h2>  <!-- เปลี่ยนเป็น "ผู้หญิง" -->
                <a href="/BACKENDKID/index.php" class="view-all-btn">ดูทั้งหมด →</a>
            </div>

            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                <div class="product-card ">
                    <div class="product-image-container">
                        <img src="<?php echo $product['product_img']; ?>" alt="<?php echo $product['product_name']; ?>" class="product-image">
                    </div>
                    <div class="product-info">
                        <h3 class="product-type"><?php echo $product['product_name']; ?></h3>
                        <p class="product-type"><?php echo $product['product_desc']; ?></p>
                        <div class="product-footer flex justify-between items-center mt-4">
                            <span class="product-price">฿<?php echo number_format($product['product_price'], 2); ?></span>
                            <span class="product-stock1">จำนวนในสต็อก: <?= $product['product_stock'] ?> ชิ้น</span>
                            <button onclick="addToCart('<?php echo $product['product_name']; ?>', <?php echo $product['product_price']; ?>, '<?php echo $product['product_img']; ?>')" class="btn-add-to-cart bg-blue-500 text-white py-2 px-4 rounded-full hover:bg-blue-600">
                                เพิ่มลงตะกร้า
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
</section>

<?php include_once '../includes/footer.php'; ?>