<?php
require_once '../config/db.php';

// This script simulates sellers placing bids for the most recent active request
// Call this via AJAX every few seconds to show "Live Drops"

// 1. Get latest open request
$stmt = $pdo->query("SELECT * FROM requests WHERE status = 'open' ORDER BY id DESC LIMIT 1");
$request = $stmt->fetch();

if (!$request) die("No open requests.");

// 2. Define Sellers
$sellers = [
    ['id' => 2, 'name' => 'Padang A'],
    ['id' => 3, 'name' => 'Padang X'],
    ['id' => 4, 'name' => 'Warteg B']
];

// 3. Generate a random bid for a random seller
// Logic: Make the bid slightly better than the generic max price or existing bids to simulate 'competition'
$randomSeller = $sellers[rand(0, 2)];

// Base constraints
$maxPrice = $request['max_price'] ?? 25000;
$maxTime = $request['max_time'] ?? 30;

// Randomize Price: 70% - 95% of max budget
$price = round(($maxPrice * (rand(70, 95) / 100)) / 500) * 500; 

// Randomize Time: 5 - maxTime mins
$time = rand(5, $maxTime);

// Insert Bid
try {
    $stmt = $pdo->prepare("INSERT INTO bids (request_id, seller_id, price, delivery_time) VALUES (?, ?, ?, ?)");
    $stmt->execute([$request['id'], $randomSeller['id'], $price, $time]);
    echo "Simulated bid placed by " . $randomSeller['name'] . ": Rp $price, $time mins.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
