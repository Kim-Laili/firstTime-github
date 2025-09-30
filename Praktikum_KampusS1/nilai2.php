<?php
$nilai_keaktifan = 100;
$nilai_murni_tugas = 100;
$nilai_murni_ujian = 100;
$total = ($nilai_keaktifan * 0.2);
$total1 = ($nilai_murni_tugas * 0.3);
$total2 = ($nilai_murni_ujian * 0.5);
$nilai_akhir = $total + $total1 + $total2;
if ($nilai_akhir <= 44) {
    echo " Anda tidak lulus, belajar dengan sungguh-sungguh kembali <br>";
} elseif ($nilai_akhir >= 45 && $nilai_akhir <= 55) {
    echo " Anda lulus dengan nilai cukup baik, belajar lebih giat lagi";
} elseif ($nilai_akhir >= 56 && $nilai_akhir <= 85) {
    echo "Anda lulus dengan nilai baik, tingkat prestasimu";
} elseif ($nilai_akhir >= 86 && $nilai_akhir <= 100) {
    echo "Anda lulus EXCELLENT, pertahankan prestasimu";
}
?>