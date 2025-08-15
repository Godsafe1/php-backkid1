<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");

require_once 'connext.php';

try {
    $data = [];

    // รับข้อมูล products จาก POST หรือ GET
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $data['products'] = $_GET['products'] ?? [];
    }

    if (empty($data['products']) || !is_array($data['products'])) {
        throw new Exception("No products provided");
    }

    $results = [];

    foreach ($data['products'] as $prod) {
        $pid = $prod['id'] ?? null;
        $pname = $prod['name'] ?? '';

        // ค้นหาสต็อกจากฐานข้อมูล
        $stmt = $conn->prepare("
            SELECT product_id AS id, product_name AS name, product_stock AS stock
            FROM product
            WHERE product_id = :pid OR product_name = :pname
            LIMIT 1
        ");
        $stmt->execute([
            ':pid' => $pid,
            ':pname' => $pname
        ]);

        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = $row;
        } else {
            // ถ้าไม่เจอให้ใส่ stock = 0
            $results[] = [
                'id' => $pid,
                'name' => $pname,
                'stock' => 0
            ];
        }
    }

    echo json_encode([
        'success' => true,
        'data' => $results
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
