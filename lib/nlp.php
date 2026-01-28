<?php
function parseRequest($message) {
    // Default values
    $data = [
        'item' => 'Unknown Item',
        'max_price' => null,
        'max_time' => null
    ];

    // 1. Extract Price (e.g., "18 ribu", "18k", "20.000", "below 50000")
    // Regex for price: looks for numbers followed by optional 'k', 'rb', 'ribu', or just numbers roughly in price range
    if (preg_match('/(\d+)(?:[.,]\d+)?\s*(k|rb|ribu|thousand)?/i', $message, $matches)) {
        $amount = (int)str_replace(['.', ','], '', $matches[1]);
        if (isset($matches[2])) {
            $unit = strtolower($matches[2]);
            if ($unit == 'k' || $unit == 'rb' || $unit == 'ribu' || $unit == 'thousand') {
                $amount *= 1000;
            }
        } else {
            // Heuristic: if number is small (< 100), assume it's 'k' (e.g. "budget 20")
            if ($amount < 100) $amount *= 1000;
        }
        $data['max_price'] = $amount;
    }

    // 2. Extract Time (e.g., "15 menit", "15 min", "fast", "30 mins")
    // Regex for time
    if (preg_match('/(\d+)\s*(menit|min|mins|minutes)/i', $message, $matches)) {
        $data['max_time'] = (int)$matches[1];
    }

    // 3. Extract Item Name
    // Strategy: Remove price and time parts, and common filler words to isolate the item.
    // This is a naive implementation. In a real world, we'd use Named Entity Recognition (NER).
    
    $cleanMsg = $message;
    // Remove price patterns
    $cleanMsg = preg_replace('/(\d+)(?:[.,]\d+)?\s*(k|rb|ribu|thousand)?/i', '', $cleanMsg);
    // Remove time patterns
    $cleanMsg = preg_replace('/(\d+)\s*(menit|min|mins|minutes)/i', '', $cleanMsg);
    // Remove fillers (Stopwords)
    $stopwords = ['aku', 'saya', 'mau', 'ingin', 'pengen', 'order', 'pesan', 'yang', 'di', 'bawah', 'budget', 'max', 'maksimal', 'sampai', 'dalam', 'cepet', 'cepat', 'tolong', 'cariin', 'dong', 'nih', 'lagi', 'lapar', 'buat'];
    
    $words = explode(' ', $cleanMsg);
    $itemWords = [];
    foreach ($words as $w) {
        $w = trim(preg_replace('/[^a-zA-Z0-9]/', '', $w)); // Remove punctuation
        if ($w && !in_array(strtolower($w), $stopwords)) {
            $itemWords[] = $w;
        }
    }
    
    if (!empty($itemWords)) {
        $data['item'] = implode(' ', $itemWords);
    }
    
    return $data;
}

// Test (Uncomment to test locally)
// $input = "Lapar nih, pengen nasi ayam bakar yang di bawah 18 ribu dan sampai dalam 15 menit.";
// print_r(parseRequest($input));
?>
