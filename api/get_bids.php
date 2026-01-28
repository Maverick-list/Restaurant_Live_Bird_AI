<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$requestId = $_GET['request_id'] ?? null;

if (!$requestId) {
    echo json_encode([]);
    exit;
}

// Fetch Bids with Seller Name
$stmt = $pdo->prepare("
    SELECT b.*, u.name as seller_name 
    FROM bids b 
    JOIN users u ON b.seller_id = u.id 
    WHERE b.request_id = ? 
    ORDER BY b.price ASC, b.delivery_time ASC
");
$stmt->execute([$requestId]);
$bids = $stmt->fetchAll();

// AI Recommendation Logic (Powered by Gemini)
require_once '../lib/gemini_lib.php';

// Fetch item name for context
$reqStmt = $pdo->prepare("SELECT item_name FROM requests WHERE id = ?");
$reqStmt->execute([$requestId]);
$itemName = $reqStmt->fetchColumn() ?: "Food";

$recommendation = GeminiLib::analyzeBids($itemName, $bids);

echo json_encode([
    'bids' => $bids,
    'recommendation' => $recommendation
]);
?>
