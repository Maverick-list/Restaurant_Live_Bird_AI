<?php
require_once 'config/db.php';

try {
    // Users
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        role TEXT NOT NULL,
        location TEXT
    )");

    // Requests
    $pdo->exec("CREATE TABLE IF NOT EXISTS requests (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        buyer_id INTEGER NOT NULL,
        item_name TEXT NOT NULL,
        max_price DECIMAL(10,2),
        max_time INTEGER,
        status TEXT DEFAULT 'open',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (buyer_id) REFERENCES users(id)
    )");

    // Bids
    $pdo->exec("CREATE TABLE IF NOT EXISTS bids (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        request_id INTEGER NOT NULL,
        seller_id INTEGER NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        delivery_time INTEGER NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (request_id) REFERENCES requests(id),
        FOREIGN KEY (seller_id) REFERENCES users(id)
    )");

    // Seed Data
    // Check if empty first to avoid duplicates on re-run
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO users (name, role) VALUES ('Buyer 1', 'buyer')");
        $pdo->exec("INSERT INTO users (name, role) VALUES ('Padang A', 'seller')");
        $pdo->exec("INSERT INTO users (name, role) VALUES ('Padang X', 'seller')");
        $pdo->exec("INSERT INTO users (name, role) VALUES ('Warteg B', 'seller')");
        echo "Database seeded!\n";
    } else {
        echo "Database already exists.\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
