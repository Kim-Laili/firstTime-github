<?php
$tugas = "95";
$UTS = "90";
$UAS = "100";
$akhir = ($tugas * 0.15) + ($UTS * 0.35) + ($UAS * 0.50);
$rata_rata = ($tugas + $UTS + $UAS) / 3;
echo "Nilai Akhir php: " . $akhir . "<br>";
echo "Nilai rata_rata :" . $rata_rata;
?>