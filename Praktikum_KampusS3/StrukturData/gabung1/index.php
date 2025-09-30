<?php
require_once 'Stack.php';

function balikKalimat($kalimat) {
    $stack = new Stack(strlen($kalimat));

    for($i = 0; $i < strlen($kalimat); $i++) {
        $stack->push($kalimat[$i]);
    }

    $hasil = "";
    while(!$stack->isEmpty()) {
        $hasil .= $stack->pop();
    }
    
    return $hasil;
}

$kalimat = "Saya beli mobil";
echo "Kalimat asli: " . $kalimat . "\n";
echo "Kalimat terbalik: " . balikKalimat($kalimat) . "\n";