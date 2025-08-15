<?php 

include_once '../includes/header.php'; 

// เชื่อมต่อฐานข้อมูล
include_once '../connext.php';  // ตรวจสอบเส้นทางไฟล์ connext.php ให้ถูกต้อง

// ฟังก์ชั่นกรองสินค้าโดยหมวดหมู่
$sql = "SELECT * FROM product WHERE product_category = 'แบรนด์'"; // ดึงเฉพาะรองเท้าผู้ชาย
$stmt = $conn->prepare($sql);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$conn = null;  // ปิดการเชื่อมต่อฐานข้อมูล


?>

<section class="brand-hero-section">
    <div class="container hero-content">
        <div class="hero-text">
            <h1 class="hero-title">เกี่ยวกับเรา<br>
                <a href="index.php" class="logo">
                        <span class="logo-black">SPORT</span>ZONE
                </a>
            </h1>
            <p class="hero-subtitle">
                เราคือแบรนด์ที่มุ่งมั่นในการสร้างสรรค์ผลิตภัณฑ์ที่ช่วยให้คุณมีชีวิตที่ดีกว่า ด้วยคุณภาพและนวัตกรรมที่เหนือกว่า
            </p>
            <div class="hero-buttons">
                <a href="#our-story" class="btn btn-primary">
                    อ่านเรื่องราวของเรา
                </a>
                <a href="products.php" class="btn btn-outline">
                    ดูผลิตภัณฑ์
                </a>
            </div>
        </div>
        <div class="hero-image-container">
            <div class="hero-image-card">
                <img src="https://themomentum.co/wp-content/uploads/2022/10/web-1.jpg"
                     alt="เกี่ยวกับแบรนด์" class="hero-image">
                <div class="hero-image-overlay"></div>
                <div class="hero-image-text">
                    <h3>สร้างสรรค์เพื่ออนาคต</h3>
                    <p>เราทุ่มเทให้กับการสร้างสรรค์ผลิตภัณฑ์ที่ดีที่สุด</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="brand-story-section" id="our-story">
    <div class="container">
        <h2 class="section-title">เรื่องราวของเรา</h2>
        <div class="brand-story-content">
            <p class="story-text">
                แบรนด์ของเราเริ่มต้นจากความฝันที่จะสร้างผลิตภัณฑ์ที่ไม่เพียงแต่สวยงาม แต่ยังมีประสิทธิภาพในการใช้งานทุกๆ วัน เรามุ่งมั่นที่จะพัฒนาและปรับปรุงผลิตภัณฑ์ของเราอยู่เสมอ โดยใช้เทคโนโลยีที่ทันสมัยและวัสดุคุณภาพสูง เพื่อให้คุณได้รับสิ่งที่ดีที่สุดในทุกการเลือกซื้อ
            </p>
            <p class="story-text">
                ทุกผลิตภัณฑ์ของเราออกแบบมาเพื่อตอบโจทย์ความต้องการและความสะดวกสบายของคุณ ทุกๆ ชิ้นถูกสร้างด้วยความรักและความตั้งใจเพื่อที่จะได้เห็นคุณภาพที่คุณคู่ควร
            </p>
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