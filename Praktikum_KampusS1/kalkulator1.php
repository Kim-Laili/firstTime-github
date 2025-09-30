<?php
$angka1 = 900;
$angka2 = 800;
$pilih = 1;
echo "kalkulator <br>";
echo "pilihlah <br>";
echo "A.pengurangan <br> B.penjumlahan <br> C.perkalian <br> D.pembagian <br>";
switch ($pilih) {
    case "1";
        echo "pilihan anda pengurangan";
        $hasil = $angka1 - $angka2;
        echo "Hasil =" . $hasil;
        break;
}
switch ($pilih) {
    case "2";
        echo "pilihan anda penjumlahan";
        $hasil = $angka1 + $angka2;
        echo "Hasil" . $hasil;
        break;
}
switch ($pilih) {
    case "3";
        echo "pilihan anda perkalian <br>";
        $hasil = $angka1 * $angka2;
        echo "Hasil" . $hasil;
        break;
}
switch ($pilih) {
    case "4";
        echo "pilihan anda pembagian";
        $hasil = $angka1 / $angka2;
        echo "Hasil" . $hasil;
        break;
}

?>