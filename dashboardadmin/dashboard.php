<?php
session_start();

// ตรวจสอบว่า Admin ได้ล็อกอินแล้วหรือไม่
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");  // ถ้ายังไม่ได้ล็อกอินจะเปลี่ยนไปหน้า login
    exit;
}

// เชื่อมต่อฐานข้อมูล
include('../connext.php');  // ตรวจสอบเส้นทางไฟล์ connext.php ให้ถูกต้อง

// ฟังก์ชั่นเพิ่มสินค้า
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    // การเพิ่มสินค้า
    $product_name = $_POST['product_name'];
    $product_desc = $_POST['product_desc'];
    $product_price = $_POST['product_price'];
    $product_stock = $_POST['product_stock'];
    $product_img = $_POST['product_img'];
    $product_category = $_POST['product_category'];

    $stmt = $conn->prepare("INSERT INTO product (product_name, product_desc, product_price, product_stock, product_img, product_category) 
                            VALUES (:product_name, :product_desc, :product_price, :product_stock, :product_img, :product_category)");
    $stmt->bindParam(':product_name', $product_name);
    $stmt->bindParam(':product_desc', $product_desc);
    $stmt->bindParam(':product_price', $product_price);
    $stmt->bindParam(':product_stock', $product_stock);
    $stmt->bindParam(':product_img', $product_img);
    $stmt->bindParam(':product_category', $product_category);

    if ($stmt->execute()) {
        echo "สินค้าถูกเพิ่มสำเร็จ";
    } else {
        echo "เกิดข้อผิดพลาดในการเพิ่มสินค้า";
    }
}

// อัปเดตสต็อกสินค้า
function updateStock($product_id, $quantity) {
    global $conn;
    $sql = "UPDATE product SET quantity_in_stock = quantity_in_stock + ? WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$quantity, $product_id]);
}

// เพิ่มจำนวนสินค้า
if (isset($_POST['increase_stock'])) {
    $product_id = $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;  // กำหนดค่าปริมาณที่เพิ่ม
    $sql = "UPDATE product SET product_stock = product_stock + ? WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$quantity, $product_id])) {
        echo "เพิ่มจำนวนสินค้าสำเร็จ";
    } else {
        echo "เกิดข้อผิดพลาดในการเพิ่มจำนวนสินค้า";
    }
}

// ลดจำนวนสินค้า
if (isset($_POST['decrease_stock'])) {
    $product_id = $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;  // กำหนดค่าปริมาณที่ลด
    $sql = "UPDATE product SET product_stock = product_stock - ? WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$quantity, $product_id])) {
        echo "ลดจำนวนสินค้าสำเร็จ";
    } else {
        echo "เกิดข้อผิดพลาดในการลดจำนวนสินค้า";
    }
}


// ฟังก์ชั่นลบสินค้า
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_product'])) {
    // การลบสินค้า
    $product_id = $_POST['product_id'];

    $stmt = $conn->prepare("DELETE FROM product WHERE product_id = :product_id");
    $stmt->bindParam(':product_id', $product_id);

    if ($stmt->execute()) {
        echo "สินค้าถูกลบสำเร็จ";
    } else {
        echo "เกิดข้อผิดพลาดในการลบสินค้า";
    }
}

// ฟังก์ชั่นแก้ไขสินค้า
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_product'])) {
    // การแก้ไขสินค้า
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_desc = $_POST['product_desc'];
    $product_price = $_POST['product_price'];
    $product_stock = $_POST['product_stock'];
    $product_img = $_POST['product_img'];
    $product_category = $_POST['product_category'];

    $stmt = $conn->prepare("UPDATE product SET 
                            product_name = :product_name, 
                            product_desc = :product_desc, 
                            product_price = :product_price, 
                            product_stock = :product_stock, 
                            product_img = :product_img, 
                            product_category = :product_category
                            WHERE product_id = :product_id");

    $stmt->bindParam(':product_name', $product_name);
    $stmt->bindParam(':product_desc', $product_desc);
    $stmt->bindParam(':product_price', $product_price);
    $stmt->bindParam(':product_stock', $product_stock);
    $stmt->bindParam(':product_img', $product_img);
    $stmt->bindParam(':product_category', $product_category);
    $stmt->bindParam(':product_id', $product_id);

    if ($stmt->execute()) {
        echo "สินค้าถูกแก้ไขสำเร็จ";
    } else {
        echo "เกิดข้อผิดพลาดในการแก้ไขสินค้า";
    }
}

// ฟังก์ชั่นกรองสินค้าโดยหมวดหมู่
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';  // รับหมวดหมู่จาก URL

if ($category_filter) {
    // ดึงข้อมูลสินค้าตามหมวดหมู่
    $sql = "SELECT * FROM product WHERE product_category = :category";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':category', $category_filter);
} else {
    // ดึงข้อมูลสินค้าทั้งหมด
    $sql = "SELECT * FROM product";
    $stmt = $conn->query($sql);
}

$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$conn = null;  // ปิดการเชื่อมต่อฐานข้อมูล
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/dashboard.css"">
</head>
<body>
    <h1>ยินดีต้อนรับ Admin</h1>
    <a href="../index.php" class="logout-btn">ออกจากระบบ</a>

    <!-- ฟอร์มเพิ่มสินค้า -->
    <h2>เพิ่มสินค้า</h2>
    <form action="dashboard.php" method="POST">
        <input type="text" name="product_name" placeholder="ชื่อสินค้า" required><br>
        <textarea name="product_desc" placeholder="รายละเอียดสินค้า" required></textarea><br>
        <input type="number" name="product_price" placeholder="ราคา" required><br>
        <input type="number" name="product_stock" placeholder="จำนวนสินค้า" required><br>
        <input type="text" name="product_img" placeholder="ลิงก์รูปสินค้า" required><br>
        <select name="product_category" required>
            <option value="ผู้ชาย">ผู้ชาย</option>
            <option value="ผู้หญิง">ผู้หญิง</option>
            <option value="เด็ก">เด็ก</option>
            <option value="กีฬา">กีฬา</option>
            <option value="แบรนด์">แบรนด์</option>
        </select><br>
        <button type="submit" name="add_product">เพิ่มสินค้า</button>
    </form>

    <!-- ฟอร์มลบสินค้า -->
    <h2>ลบสินค้า</h2>
    <form action="dashboard.php" method="POST">
        <input type="number" name="product_id" placeholder="รหัสสินค้า" required><br>
        <button type="submit" name="delete_product">ลบสินค้า</button>
    </form>

    <!-- ฟอร์มแก้ไขสินค้า -->
    <h2>แก้ไขสินค้า</h2>
    <form action="dashboard.php" method="POST">
        <input type="number" name="product_id" placeholder="รหัสสินค้า" required><br>
        <input type="text" name="product_name" placeholder="ชื่อสินค้า" required><br>
        <textarea name="product_desc" placeholder="รายละเอียดสินค้า" required></textarea><br>
        <input type="number" name="product_price" placeholder="ราคา" required><br>
        <input type="number" name="product_stock" placeholder="จำนวนสินค้า" required><br>
        <input type="text" name="product_img" placeholder="ลิงก์รูปสินค้า" required><br>
        <select name="product_category" required>
            <option value="ผู้ชาย">ผู้ชาย</option>
            <option value="ผู้หญิง">ผู้หญิง</option>
            <option value="เด็ก">เด็ก</option>
            <option value="กีฬา">กีฬา</option>
            <option value="แบรนด์">แบรนด์</option>
        </select><br>
        <button type="submit" name="update_product">แก้ไขสินค้า</button>
    </form>

    <!-- แสดงรายการสินค้า -->
    <h2>รายการสินค้า</h2>
    <h3>หมวดหมู่สินค้า</h3>
    <ul>
        <li><a href="dashboard.php?category=ผู้ชาย">ผู้ชาย</a></li>
        <li><a href="dashboard.php?category=ผู้หญิง">ผู้หญิง</a></li>
        <li><a href="dashboard.php?category=เด็ก">เด็ก</a></li>
        <li><a href="dashboard.php?category=กีฬา">กีฬา</a></li>
        <li><a href="dashboard.php?category=แบรนด์">แบรนด์</a></li>
        <li><a href="dashboard.php">ทั้งหมด</a></li>
    </ul>

    <!-- แสดงสินค้าในตาราง -->
    <?php if (count($products) > 0) { ?>
        <table>
            <thead>
                <tr>
                    <th>รหัสสินค้า</th>
                    <th>ชื่อสินค้า</th>
                    <th>รายละเอียดสินค้า</th>
                    <th>ราคา</th>
                    <th>จำนวนสินค้า</th>
                    <th>หมวดหมู่</th>
                    <th>รูปภาพ</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product) { ?>
                    <tr>
                        <td><?= $product['product_id'] ?></td>
                        <td><?= $product['product_name'] ?></td>
                        <td><?= $product['product_desc'] ?></td>
                        <td>฿<?= number_format($product['product_price'], 2) ?></td>
                        <td>
                            <?= $product['product_stock'] ?>
                            <!-- ปุ่มเพิ่มจำนวน -->
                            <form action="dashboard.php" method="POST" style="display:inline;">
                                <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                                <button type="submit" name="increase_stock" value="1">+</button>
                            </form>
                            <!-- ปุ่มลดจำนวน -->
                            <form action="dashboard.php" method="POST" style="display:inline;">
                                <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                                <button type="submit" name="decrease_stock" value="1">-</button>
                            </form>
                        </td>
                        <td><?= $product['product_category'] ?></td>
                        <td><img src="<?= $product['product_img'] ?>" alt="<?= $product['product_name'] ?>" width="100"></td>
                        <td>
                            <!-- ปุ่มลบ -->
                            <form action="dashboard.php" method="POST" style="display:inline;">
                                <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                                <button type="submit" name="delete_product" onclick="return confirm('คุณแน่ใจว่าต้องการลบสินค้านี้?')">ลบ</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <p>ไม่มีสินค้าในฐานข้อมูล</p>
    <?php } ?>

</body>
</html>
