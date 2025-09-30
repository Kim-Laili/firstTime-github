<?php

function countBrackets($input) {
    $stack = [];

    $countCurly = 0; // jumlah buka kurung
    $countSquare = 0; // jumlah buka kurung siku
    
    // Loop melalui setiap karakter dalam string
    for ($i = 0; $i < strlen($input); $i++) {
        $char = $input[$i];
        
        // Cek karakter
        if ($char === '[') {
            $countSquare++; // hitung buka kurung siku
            array_push($stack, $char); // push ke stack
        } elseif ($char === '(') {
            $countCurly++; // hitung buka kurung
            array_push($stack, $char); // push ke stack
        } elseif ($char === ']' || $char === ')') {
            // Jika menemukan tutup kurung, periksa apakah stack tidak kosong
            if (!empty($stack)) {
                $top = array_pop($stack);
                // Cek apakah tutup kurung sesuai dengan buka kurung
                if (($char === ']' && $top !== '[') || ($char === ')' && $top !== '(')) {
                    return [
                        'countCurly' => $countCurly,
                        'countSquare' => $countSquare,
                        'isBalanced' => false
                    ];
                }
            } else {
                // Jika stack kosong, berarti ada tutup kurung yang tidak seimbang
                return [
                    'countCurly' => $countCurly,
                    'countSquare' => $countSquare,
                    'isBalanced' => false
                ];
            }
        }
    }
    
    // Setelah loop, periksa apakah stack kosong
    $isBalanced = empty($stack);
    
    // Hasil
    return [
        'countCurly' => $countCurly,
        'countSquare' => $countSquare,
        'isBalanced' => $isBalanced
    ];
}

// String yang akan diperiksa
$strings = [
    "[lili((kakak))(akka).",
    "[()()]",
    "[()()()]"
];

// Loop melalui setiap string dan hitung kurung
foreach ($strings as $string) {
    $result = countBrackets($string);
    echo "String: \"$string\"\n";
    echo "Jumlah buka kurung: " . $result['countCurly'] . "\n";
    echo "Jumlah buka kurung siku: " . $result['countSquare'] . "\n";
    echo "Status: " . ($result['isBalanced'] ? "Benar" : "Salah")."\n\n";
}
?>