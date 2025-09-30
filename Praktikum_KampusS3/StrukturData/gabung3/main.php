<?php

// Mengimpor kelas Stack dari file Stack.php
require_once 'Stack.php';

// Fungsi untuk memeriksa keseimbangan tanda kurung
function isBalanced($str) {
    $stack = new Stack(); // Membuat instance dari Stack
    $opening = ['(', '[', '{']; // Tanda kurung pembuka
    $closing = [')', ']', '}']; // Tanda kurung penutup
    $matches = [')' => '(', ']' => '[', '}' => '{']; // Pemetaan antara pembuka dan penutup

    // Iterasi melalui setiap karakter dalam string
    for ($i = 0; $i < strlen($str); $i++) {
        $char = $str[$i];

        // Jika karakter adalah tanda kurung pembuka, tambahkan ke stack
        if (in_array($char, $opening)) {
            $stack->push($char);
        } 
        // Jika karakter adalah tanda kurung penutup
        elseif (in_array($char, $closing)) {
            // Periksa apakah stack kosong atau tanda kurung tidak cocok
            if ($stack->isEmpty() || $stack->pop() !== $matches[$char]) {
                return false; // Tidak seimbang
            }
        }
    }

    // Jika stack kosong setelah semua karakter diperiksa, maka seimbang
    return $stack->isEmpty();
}

// Daftar input untuk diuji
$inputs = [
    '[()()([)]]', // input yang ingin diperiksa
];

// Memeriksa setiap input dan menampilkan hasil
foreach ($inputs as $input) {
    if (isBalanced($input)) {
        echo "$input -> benar\n";
    } else {
        echo "$input -> salah\n";
    }
}
?>