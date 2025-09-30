<?php
$pembelian = 120000;
$diskon = $pembelian * 0.1;
if ($pembelian >= 100000) {
    echo $pembelian - $diskon;
} else {
    echo $pembelian;
}
?>