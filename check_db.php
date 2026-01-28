<?php
require_once 'config/db.php';
try {
    echo "Connected successfully to " . $db;
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
