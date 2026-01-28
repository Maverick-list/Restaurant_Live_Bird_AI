<?php
require_once 'lib/gemini_lib.php';

echo "Testing Gemini API...\n";
$res = GeminiLib::parseRequest("I want Nasi Padang under 25k");
print_r($res);
?>
