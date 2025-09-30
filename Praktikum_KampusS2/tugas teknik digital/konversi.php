<h3>Program PHP Konversi Desimal ke Biner</h3>
<hr>

<h4>Pengurangan dan Pembagian</h4>

<?php
// Fungsi untuk konversi desimal ke biner
function decimalToBinary($decimal) {
    $binary = '';
    while ($decimal > 0) {
        $binary = ($decimal % 2) . $binary;
        $decimal = floor($decimal / 2);
    }
    return $binary;
}

// Contoh angka desimal
$desimal1 = 10;
$desimal2 = 5;

// Pengurangan
$pengurangan = $desimal1 - $desimal2;
echo "Hasil pengurangan: " . $desimal1 . " - " . $desimal2 . " = " . $pengurangan . "<br>";

// Pembagian
$pembagian = $desimal1 / $desimal2;
echo "Hasil pembagian: " . $desimal1 . " / " . $desimal2 . " = " . $pembagian . "<br>";

// Konversi hasil pengurangan dan pembagian ke biner
echo "Hasil pengurangan dalam bentuk biner: " . decimalToBinary($pengurangan) . "<br>";
echo "Hasil pembagian dalam bentuk biner: " . decimalToBinary($pembagian) . "<br>";
?>