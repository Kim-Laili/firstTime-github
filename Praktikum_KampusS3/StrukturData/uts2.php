<?php
// Kalimat yang diberikan
$kalimat = "Informatika merupakan program studi yang menjadi pilihan favorit untuk sebagian besar siswa SMK.";

// Inisialisasi stack kosong
$stack = [];

// String yang berisi huruf vokal
$vokal = 'aeiouAEIOU';

// Menghitung jumlah karakter dalam kalimat
$jumlahKarakter = strlen($kalimat);

// Inisialisasi array untuk menyimpan huruf vokal dan konsonan
$vokalArray = [];
$konsonanArray = [];

// Mengisi array vokal dan konsonan
for ($i = 0; $i < $jumlahKarakter; $i++) {
    $char = $kalimat[$i];

    // Memeriksa apakah karakter adalah huruf
    if (ctype_alpha($char)) {
        // Memeriksa apakah karakter adalah vokal
        if (strpos($vokal, $char) !== false) {
            $vokalArray[] = $char; // Menyimpan vokal
        } else {
            $konsonanArray[] = $char; // Menyimpan konsonan
        }
    }
}

// Mengisi stack sesuai regulasi
for ($i = 0; $i < $jumlahKarakter; $i++) {
    if ($i % 2 == 0) { // Elemen genap
        // Mengambil huruf vokal dari array atau spasi jika habis
        $stack[$i] = !empty($vokalArray) ? array_shift($vokalArray) : ' ';
    } else { // Elemen ganjil
        // Mengambil huruf konsonan dari array atau spasi jika habis
        $stack[$i] = !empty($konsonanArray) ? array_shift($konsonanArray) : ' ';
    }
}

// Menampilkan isi stack
echo "Stack: " . implode('', $stack) . "\n";
?>
