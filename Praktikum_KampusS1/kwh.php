<?php
$pemak = 500;
$kwh = 500;
$KL = 1500;
$KP = 2000;
if ($pemak < 100) {
    echo 100000;
} elseif ($pemak <= 500) {
    echo 100000 + (1500 * ($pemak - 100));
} elseif ($pemak > 500) {
    echo "pemakaian pengguna sebesar " . $pemak . "kwh, jadi yang harus di bayarkan " . 700000 + (2000 * ($pemak - 100));
}