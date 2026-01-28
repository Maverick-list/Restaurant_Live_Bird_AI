<?php
header('Content-Type: application/json');
require_once '../config/db.php';
require_once '../lib/gemini_lib.php';

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$message = $data['message'] ?? '';
$buyerId = $data['buyer_id'] ?? 1;

if (!$message) {
    echo json_encode(['error' => 'Message is required']);
    exit;
}

// Process Message with AI
$parsed = GeminiLib::parseRequest($message);

// Check if this is a tender request (has item) or general question (no item)
$isTenderRequest = !empty($parsed['item']) && $parsed['item'] !== null;

if ($isTenderRequest) {
    // TENDER MODE - Save to Database and trigger bidding
    try {
        $stmt = $pdo->prepare("INSERT INTO requests (buyer_id, item_name, max_price, max_time) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $buyerId,
            $parsed['item'],
            $parsed['max_price'] ?? 25000,
            $parsed['max_time'] ?? 30
        ]);
        
        echo json_encode([
            'success' => true,
            'request_id' => $pdo->lastInsertId(),
            'parsed_data' => $parsed,
            'is_tender' => true,
            'message' => "Tender broadcasted to sellers!"
        ]);

    } catch (Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
} else {
    // GENERAL QUESTION MODE - Just return AI response, no database
    echo json_encode([
        'success' => true,
        'request_id' => null,
        'parsed_data' => $parsed,
        'is_tender' => false,
        'message' => "AI Response"
    ]);
}
?>
