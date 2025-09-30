<?php
$total_harga = 100;
$dikon = (($total_harga * 5) / 100);
$total_bayar = ($total_harga - $dikon);
echo "Total Harga :" . $total_harga . "<br>";
echo "Diskon : 5%" . "<br>";
echo "Total harga setalah dapat diskon :" . $total_bayar;
?>