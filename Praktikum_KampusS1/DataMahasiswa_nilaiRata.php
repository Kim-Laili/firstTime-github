<?php
$nama = "Laili Romadona";
$UAS = "100";
$UTS = "98";
$PRAKTIKUM = "100";
$akhir = ($UAS * 0.35) + ($UTS * 0.50) + ($PRAKTIKUM * 0.15);
echo "Data Mahasiswa :" . $nama . "<br>";
echo "Nilai Rata Rata :" . $akhir;
?>