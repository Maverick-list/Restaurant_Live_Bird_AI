<?php
require_once 'config/gemini.php';

$ch = curl_init('https://generativelanguage.googleapis.com/v1beta/models?key=' . GEMINI_API_KEY);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

print_r(json_decode($response, true));
?>
