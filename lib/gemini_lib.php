<?php
/**
 * ANTIGRAVITY SUPREME ENGINE
 * Platform Tender Makanan dengan Knowledge Base
 * 
 * BUYERS ARE KINGS!
 */
require_once __DIR__ . '/../config/ollama.php';

class GeminiLib {

    private static $logFile;
    
    // KNOWLEDGE BASE - Data Vendor & Menu
    private static $vendors = [
        'padang_a' => [
            'name' => 'Padang A',
            'speed' => 9,
            'menu' => [
                'nasi rendang' => 21000,
                'ayam pop' => 25000,
                'dendeng' => 27000,
                'nasi padang' => 21000,
                'rendang' => 21000,
            ]
        ],
        'warteg_b' => [
            'name' => 'Warteg B', 
            'speed' => 24,
            'menu' => [
                'nasi ayam' => 18000,
                'telur dadar' => 12000,
                'oreg tempe' => 10000,
                'tempe' => 10000,
            ]
        ],
        'sate_cak_jo' => [
            'name' => 'Sate Cak Jo',
            'speed' => 15,
            'menu' => [
                'sate ayam' => 25000,
                'sate kambing' => 40000,
                'sate' => 25000,
            ]
        ],
        'bakso_gila' => [
            'name' => 'Bakso Gila',
            'speed' => 10,
            'menu' => [
                'bakso urat' => 15000,
                'mie ayam' => 13000,
                'bakso' => 15000,
                'mie' => 13000,
            ]
        ],
    ];
    
    private static function getLogFile() {
        if (!self::$logFile) {
            self::$logFile = __DIR__ . '/../ollama_debug.log';
        }
        return self::$logFile;
    }
    
    private static function log($message) {
        file_put_contents(self::getLogFile(), date('Y-m-d H:i:s') . " - " . $message . "\n", FILE_APPEND);
    }
    
    // Get all available menus
    private static function getAllMenus() {
        $menuList = [];
        foreach (self::$vendors as $vendor) {
            $items = [];
            foreach ($vendor['menu'] as $item => $price) {
                // Skip aliases (items with same price as another)
                if (!in_array($price, array_column($items, 'price')) || !isset($items[$item])) {
                    $items[$item] = ['name' => ucwords($item), 'price' => $price];
                }
            }
            $menuList[] = [
                'vendor' => $vendor['name'],
                'speed' => $vendor['speed'],
                'items' => array_values($items)
            ];
        }
        return $menuList;
    }
    
    // Find menu matches from knowledge base
    private static function findInKnowledgeBase($searchItem) {
        $searchLower = strtolower(trim($searchItem));
        $matches = [];
        
        foreach (self::$vendors as $vendor) {
            foreach ($vendor['menu'] as $item => $price) {
                if (strpos($item, $searchLower) !== false || 
                    strpos($searchLower, $item) !== false ||
                    similar_text($item, $searchLower) > strlen($searchLower) * 0.6) {
                    $matches[] = [
                        'item' => ucwords($item),
                        'price' => $price,
                        'vendor' => $vendor['name'],
                        'speed' => $vendor['speed']
                    ];
                }
            }
        }
        
        // Sort by price, then speed
        usort($matches, function($a, $b) {
            if ($a['price'] == $b['price']) {
                return $a['speed'] <=> $b['speed'];
            }
            return $a['price'] <=> $b['price'];
        });
        
        // Remove duplicates (same vendor, same price)
        $unique = [];
        foreach ($matches as $m) {
            $key = $m['vendor'] . '_' . $m['price'];
            if (!isset($unique[$key])) {
                $unique[$key] = $m;
            }
        }
        
        return array_values($unique);
    }
    
    // Detect if asking for menu list
    private static function isMenuQuery($message) {
        $keywords = ['menu', 'apa saja', 'apa aja', 'ready', 'tersedia', 'available', 'daftar', 'list'];
        $lowerMsg = strtolower($message);
        foreach ($keywords as $kw) {
            if (strpos($lowerMsg, $kw) !== false) return true;
        }
        return false;
    }
    
    // Detect if it's a food order/tender request
    private static function isTenderRequest($message) {
        $lowerMsg = strtolower($message);
        
        // Check for food keywords
        $foodKeywords = ['mau', 'want', 'order', 'pesan', 'beli', 'cari', 
                         'nasi', 'mie', 'bakso', 'sate', 'ayam', 'rendang', 
                         'tempe', 'telur', 'dendeng', 'padang'];
        
        foreach ($foodKeywords as $kw) {
            if (strpos($lowerMsg, $kw) !== false) return true;
        }
        
        return false;
    }

    private static function callApi($prompt) {
        self::log("=== API CALL ===");
        
        $data = [
            "model" => OLLAMA_MODEL,
            "prompt" => $prompt,
            "stream" => false,
            "format" => "json",
            "options" => ["temperature" => 0.0]
        ];

        $ch = curl_init(OLLAMA_API_URL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_TIMEOUT, OLLAMA_TIMEOUT);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        
        $response = curl_exec($ch);
        
        if (curl_errno($ch)) {
            self::log("ERROR: " . curl_error($ch));
            return null;
        }
        
        $result = json_decode($response, true);
        
        if (isset($result['response'])) {
            self::log("Response: " . substr($result['response'], 0, 300));
            return $result['response'];
        }
        
        return null;
    }

    public static function parseRequest($userMessage) {
        self::log("=== USER: " . $userMessage . " ===");
        
        // 1. Check if asking for menu list
        if (self::isMenuQuery($userMessage)) {
            return self::handleMenuQuery();
        }
        
        // 2. Check if it's a tender/food request
        if (self::isTenderRequest($userMessage)) {
            return self::handleTenderRequest($userMessage);
        }
        
        // 3. General question - use AI
        return self::handleGeneralQuestion($userMessage);
    }
    
    // Handle menu list queries
    private static function handleMenuQuery() {
        $menuText = "[INFO] MENU TERSEDIA:\n\n";
        $menuText .= "🍛 PADANG A (9 min):\n";
        $menuText .= "   • Nasi Rendang - Rp 21.000\n";
        $menuText .= "   • Ayam Pop - Rp 25.000\n";
        $menuText .= "   • Dendeng - Rp 27.000\n\n";
        
        $menuText .= "🍚 WARTEG B (24 min):\n";
        $menuText .= "   • Nasi Ayam - Rp 18.000\n";
        $menuText .= "   • Telur Dadar - Rp 12.000\n";
        $menuText .= "   • Oreg Tempe - Rp 10.000\n\n";
        
        $menuText .= "🍢 SATE CAK JO (15 min):\n";
        $menuText .= "   • Sate Ayam - Rp 25.000\n";
        $menuText .= "   • Sate Kambing - Rp 40.000\n\n";
        
        $menuText .= "🍜 BAKSO GILA (10 min):\n";
        $menuText .= "   • Bakso Urat - Rp 15.000\n";
        $menuText .= "   • Mie Ayam - Rp 13.000\n\n";
        
        $menuText .= "[ACTION] Sebutkan menu yang kamu mau!";
        
        return [
            'reply' => $menuText,
            'item' => null,
            'max_price' => null,
            'max_time' => null
        ];
    }
    
    // Handle tender/food requests with knowledge base
    private static function handleTenderRequest($userMessage) {
        // Extract item from message
        $cleanMsg = strtolower($userMessage);
        $cleanMsg = preg_replace('/(\d+)(?:[.,]\d+)?\s*(k|rb|ribu)?/i', '', $cleanMsg);
        $cleanMsg = preg_replace('/(mau|want|order|pesan|beli|cari|cariin|tolong|aku|saya|i)\s*/i', '', $cleanMsg);
        $cleanMsg = trim($cleanMsg);
        
        // Find in knowledge base
        $matches = self::findInKnowledgeBase($cleanMsg);
        
        if (!empty($matches)) {
            $winner = $matches[0];
            $priceFormatted = number_format($winner['price']);
            
            $reply = "[TENDER] {$winner['item']} dari {$winner['vendor']}.\n";
            $reply .= "[HARGA] Rp {$priceFormatted}\n";
            $reply .= "[SPEED] {$winner['speed']} menit\n";
            
            if (count($matches) > 1) {
                $loser = $matches[1];
                $savings = number_format($loser['price'] - $winner['price']);
                $reply .= "[STATUS] TERMURAH! Hemat Rp {$savings} dari {$loser['vendor']}\n";
            } else {
                $reply .= "[STATUS] PEMENANG TENDER!\n";
            }
            
            $reply .= "[ACTION] Klik Bayar sekarang!";
            
            return [
                'reply' => $reply,
                'item' => $winner['item'],
                'max_price' => $winner['price'],
                'max_time' => $winner['speed']
            ];
        }
        
        // Not found in knowledge base - use AI
        $prompt = <<<PROMPT
User mau: "{$userMessage}"

Kamu adalah Antigravity Engine. Menu yang tersedia:
- Padang A: Nasi Rendang 21k, Ayam Pop 25k, Dendeng 27k
- Warteg B: Nasi Ayam 18k, Telur Dadar 12k, Oreg Tempe 10k
- Sate Cak Jo: Sate Ayam 25k, Sate Kambing 40k
- Bakso Gila: Bakso Urat 15k, Mie Ayam 13k

Jika menu tidak ada, jawab: "Menu tidak tersedia. Pilih dari daftar kami."
Jika ada, buat response tender.

OUTPUT JSON:
{"reply": "response tegas", "data": {"item": "nama menu atau null", "max_price": harga atau null, "max_time": waktu atau null}}
PROMPT;

        $rawResponse = self::callApi($prompt);
        
        if ($rawResponse && preg_match('/\{.*\}/s', $rawResponse, $matches)) {
            $json = json_decode($matches[0], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return [
                    'reply' => $json['reply'] ?? 'Menu tidak tersedia. Ketik "menu" untuk melihat daftar.',
                    'item' => $json['data']['item'] ?? null,
                    'max_price' => $json['data']['max_price'] ?? null,
                    'max_time' => $json['data']['max_time'] ?? null
                ];
            }
        }
        
        return [
            'reply' => 'Menu tidak tersedia di database kami. Ketik "menu" untuk melihat daftar lengkap.',
            'item' => null,
            'max_price' => null,
            'max_time' => null
        ];
    }
    
    // Handle general questions
    private static function handleGeneralQuestion($userMessage) {
        $prompt = <<<PROMPT
Kamu adalah Antigravity AI. User bertanya: "{$userMessage}"

Jika pertanyaan di luar konteks makanan/tender, jawab: "Maaf, saya hanya melayani tender makanan. Ketik 'menu' untuk melihat daftar."

Jika terkait makanan tapi di luar data, jawab: "Menu tidak tersedia."

OUTPUT JSON:
{"reply": "jawaban singkat dan tegas", "data": {"item": null, "max_price": null, "max_time": null}}
PROMPT;

        $rawResponse = self::callApi($prompt);
        
        if ($rawResponse && preg_match('/\{.*\}/s', $rawResponse, $matches)) {
            $json = json_decode($matches[0], true);
            if (json_last_error() === JSON_ERROR_NONE && isset($json['reply'])) {
                return [
                    'reply' => $json['reply'],
                    'item' => null,
                    'max_price' => null,
                    'max_time' => null
                ];
            }
        }
        
        return [
            'reply' => 'Maaf, saya hanya melayani tender makanan. Ketik "menu" untuk melihat daftar.',
            'item' => null,
            'max_price' => null,
            'max_time' => null
        ];
    }

    public static function analyzeBids($item, $bids) {
        if (empty($bids)) return "Menunggu vendor...";

        usort($bids, function($a, $b) { return $a['price'] <=> $b['price']; });
        $cheapest = $bids[0];
        
        usort($bids, function($a, $b) { return $a['delivery_time'] <=> $b['delivery_time']; });
        $fastest = $bids[0];

        $priceFormatted = number_format($cheapest['price']);
        
        if ($cheapest['seller_id'] == $fastest['seller_id']) {
            return "🏆 TENDER SELESAI!\n[PEMENANG] {$cheapest['seller_name']}\n[HARGA] Rp {$priceFormatted}\n[STATUS] TERMURAH + TERCEPAT!\n[ACTION] Bayar sekarang!";
        } else {
            $savings = number_format($fastest['price'] - $cheapest['price']);
            return "🏆 TENDER SELESAI!\n[PEMENANG] {$cheapest['seller_name']} (Rp {$priceFormatted})\n[HEMAT] Rp {$savings}\n[ACTION] Bayar sekarang!";
        }
    }
}
?>
