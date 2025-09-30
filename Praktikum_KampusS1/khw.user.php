<?php
// $pemak = 700;
$kwh = 500;
$KL = 1500;
$kp = 2000;
echo "Masukkan Pemakaian = ";
$pemak = trim(fgets(STDIN));
if ($pemak < 100) {
    echo 100000;
} elseif ($pemak <= 500) {
    echo 100000 + (1500 * ($pemak - 100));
} elseif ($pemak > 500) {
    echo "pemakaian pengguna sebesar " . $pemak . " yang harus di bayarkan " . 700000 + (2000 * ($pemak - 100));
}