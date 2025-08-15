<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// ปิดการแสดง error บนหน้าเว็บ (ไปเก็บใน log แทน)
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION["username"])) {
    http_response_code(401);
    echo json_encode(["success" => false, "error" => "Unauthorized"]);
    exit;
}

require_once 'connext.php';

try {
    $data = [];

    // ตรวจสอบ Method
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $json = file_get_contents('php://input');
        if (!$json) {
            throw new Exception("No input data received");
        }

        $data = json_decode($json, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON format");
        }

    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // รองรับการส่งค่าแบบ Query String เช่น ?product_id=1&quantity=2
        $pid = $_GET['product_id'] ?? null;
        $pname = $_GET['product_name'] ?? '';
        $qty = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 0;

        if (!$pid && !$pname) {
            throw new Exception("Missing product identifier");
        }

        $data['items'] = [[
            'product_id' => $pid,
            'product_name' => $pname,
            'quantity' => $qty
        ]];

    } else {
        throw new Exception("Invalid request method");
    }

    // ตรวจสอบโครงสร้างข้อมูล
    if (empty($data['items']) || !is_array($data['items'])) {
        throw new Exception("Invalid items data");
    }

    // เริ่ม Transaction
    $conn->beginTransaction();

    foreach ($data['items'] as $item) {
        if (empty($item['product_id']) && empty($item['product_name'])) {
            throw new Exception("Missing product identifier");
        }

        $stmt = $conn->prepare("
            UPDATE product 
            SET product_stock = product_stock - :quantity 
            WHERE product_id = :id OR product_name = :name
        ");
        $stmt->execute([
            ':quantity' => (int)$item['quantity'],
            ':id' => $item['product_id'] ?? null,
            ':name' => $item['product_name'] ?? ''
        ]);

        if ($stmt->rowCount() === 0) {
            throw new Exception("Product not found or stock not updated");
        }
    }

    // Commit การเปลี่ยนแปลง
    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Stock updated successfully'
    ]);

} catch (PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);

} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
