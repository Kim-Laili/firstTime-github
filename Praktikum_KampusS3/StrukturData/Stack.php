<?php
$kalimat = "Informatika merupakan program studi yang menjadi pilihan favorit untuk sebagian besar siswa SMK.";
$jumlahKarakter = strlen($kalimat);

// Inisialisasi stack
$stack = [];
$vokal = "aeiouAEIOU";
$konsonan = [];

// Mengisi konsonan dan vokal
for ($i = 0; $i < $jumlahKarakter; $i++) {
    $char = $kalimat[$i];
    if (ctype_alpha($char)) { // Memeriksa apakah karakter adalah huruf
        if (strpos($vokal, $char) !== false) {
            $stack[] = $char; // Menambahkan huruf vokal ke stack
        } else {
            $konsonan[] = $char; // Menambahkan huruf konsonan ke array konsonan
        }
    }
}

// Menggabungkan konsonan dan vokal ke dalam stack
for ($i = 0; $i < $jumlahKarakter; $i++) {
    if ($i % 2 == 0) { // Elemen genap
        $stack[$i] = isset($konsonan[$i / 2]) ? $konsonan[$i / 2] : ' '; // Ganti dengan spasi jika habis
    } else { // Elemen ganjil
        $stack[$i] = isset($stack[$i]) ? $stack[$i] : ' '; // Ganti dengan spasi jika habis
    }
}

// Menampilkan stack
echo "Stack: \n";
foreach ($stack as $element) {
    echo $element;
}
?>