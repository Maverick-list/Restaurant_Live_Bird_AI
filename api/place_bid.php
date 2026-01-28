<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

$requestId = $data['request_id'] ?? null;
$sellerId = $data['seller_id'] ?? null;
$price = $data['price'] ?? null;
$deliveryTime = $data['delivery_time'] ?? null;

if (!$requestId || !$sellerId || !$price || !$deliveryTime) {
    echo json_encode(['error' => 'Missing fields']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO bids (request_id, seller_id, price, delivery_time) VALUES (?, ?, ?, ?)");
    $stmt->execute([$requestId, $sellerId, $price, $deliveryTime]);

    echo json_encode(['success' => true, 'message' => 'Bid placed successfully']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
