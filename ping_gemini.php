<?php
require_once 'config/gemini.php';

echo "Pinging: " . GEMINI_API_URL . "\n";
echo "Key: " . substr(GEMINI_API_KEY, 0, 5) . "...\n";

// Simple empty payload just to check connectivity
$data = ["contents" => [["parts" => [["text" => "hi"]]]]];

$ch = curl_init(GEMINI_API_URL . '?key=' . GEMINI_API_KEY);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";

if ($httpCode == 200) {
    echo "SUCCESS: Connection Valid.\n";
} else {
    echo "FAILED: Connection Error.\n";
}
?>
