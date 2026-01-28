<?php
// config/ollama.php
// Local AI Configuration using Ollama

// Ollama API endpoint (default port: 11434)
define('OLLAMA_API_URL', 'http://localhost:11434/api/generate');

// Model to use - Custom Antigravity AI Engine (Tender Specialist)
// Built from: antigravity_engine/Modelfile
define('OLLAMA_MODEL', 'antigravity');

// Timeout settings (in seconds)
define('OLLAMA_TIMEOUT', 60);
?>
