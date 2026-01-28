<?php
/**
 * ANTIGRAVITY KNOWLEDGE BASE
 * Data Vendor & Menu untuk sistem tender
 */

return [
    'vendors' => [
        'padang_a' => [
            'name' => 'Padang A',
            'speed' => 9, // minutes
            'menu' => [
                'Nasi Rendang' => 21000,
                'Ayam Pop' => 25000,
                'Dendeng' => 27000,
                'Nasi Padang' => 21000, // alias
            ]
        ],
        'warteg_b' => [
            'name' => 'Warteg B',
            'speed' => 24, // minutes
            'menu' => [
                'Nasi Ayam' => 18000,
                'Telur Dadar' => 12000,
                'Oreg Tempe' => 10000,
            ]
        ],
        'sate_cak_jo' => [
            'name' => 'Sate Cak Jo',
            'speed' => 15, // minutes
            'menu' => [
                'Sate Ayam' => 25000,
                'Sate Kambing' => 40000,
            ]
        ],
        'bakso_gila' => [
            'name' => 'Bakso Gila',
            'speed' => 10, // minutes
            'menu' => [
                'Bakso Urat' => 15000,
                'Mie Ayam' => 13000,
                'Bakso' => 15000, // alias
            ]
        ],
    ],
    
    // Helper function to get all menus
    'getAllMenus' => function() {
        $vendors = [
            'padang_a' => ['name' => 'Padang A', 'speed' => 9, 'menu' => ['Nasi Rendang' => 21000, 'Ayam Pop' => 25000, 'Dendeng' => 27000]],
            'warteg_b' => ['name' => 'Warteg B', 'speed' => 24, 'menu' => ['Nasi Ayam' => 18000, 'Telur Dadar' => 12000, 'Oreg Tempe' => 10000]],
            'sate_cak_jo' => ['name' => 'Sate Cak Jo', 'speed' => 15, 'menu' => ['Sate Ayam' => 25000, 'Sate Kambing' => 40000]],
            'bakso_gila' => ['name' => 'Bakso Gila', 'speed' => 10, 'menu' => ['Bakso Urat' => 15000, 'Mie Ayam' => 13000]],
        ];
        
        $allMenus = [];
        foreach ($vendors as $vendor) {
            foreach ($vendor['menu'] as $item => $price) {
                $allMenus[] = [
                    'item' => $item,
                    'price' => $price,
                    'vendor' => $vendor['name'],
                    'speed' => $vendor['speed']
                ];
            }
        }
        return $allMenus;
    },
    
    // Find cheapest vendor for an item
    'findCheapest' => function($searchItem) {
        $vendors = [
            ['name' => 'Padang A', 'speed' => 9, 'menu' => ['Nasi Rendang' => 21000, 'Ayam Pop' => 25000, 'Dendeng' => 27000, 'Nasi Padang' => 21000]],
            ['name' => 'Warteg B', 'speed' => 24, 'menu' => ['Nasi Ayam' => 18000, 'Telur Dadar' => 12000, 'Oreg Tempe' => 10000]],
            ['name' => 'Sate Cak Jo', 'speed' => 15, 'menu' => ['Sate Ayam' => 25000, 'Sate Kambing' => 40000]],
            ['name' => 'Bakso Gila', 'speed' => 10, 'menu' => ['Bakso Urat' => 15000, 'Mie Ayam' => 13000, 'Bakso' => 15000]],
        ];
        
        $searchLower = strtolower($searchItem);
        $matches = [];
        
        foreach ($vendors as $vendor) {
            foreach ($vendor['menu'] as $item => $price) {
                if (strpos(strtolower($item), $searchLower) !== false || 
                    strpos($searchLower, strtolower($item)) !== false) {
                    $matches[] = [
                        'item' => $item,
                        'price' => $price,
                        'vendor' => $vendor['name'],
                        'speed' => $vendor['speed']
                    ];
                }
            }
        }
        
        if (empty($matches)) return null;
        
        // Sort by price, then by speed
        usort($matches, function($a, $b) {
            if ($a['price'] == $b['price']) {
                return $a['speed'] <=> $b['speed'];
            }
            return $a['price'] <=> $b['price'];
        });
        
        return $matches;
    }
];
?>
