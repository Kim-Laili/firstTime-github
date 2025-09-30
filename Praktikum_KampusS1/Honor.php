<?php
$nama = "Laili";
$jam_kerja = "2  ";
$honor = $jam_kerja * 5;
$pajak = $honor * 0.01;
$total_honor = $honor - $pajak;
echo "Nama : " . $nama . "<br>";
echo "jam Kerja :" . $jam_kerja . "<br>";
echo "Honor :" . $honor . "<br>";
echo "Pajak :" . $pajak . "<br>";
echo "Total Gaji :" . $total_honor;
?>