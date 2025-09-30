<?php
function hitungHonor($jamKerja, $tarifPerjam)
{
    return $jamKerja * $tarifPerjam;
}
$karyawan = array(
    "Laili" => "180",
    "Tia" => "160",
    "Ubed" => "200"
);
$tarifPerjam = 2000;
foreach ($karyawan as $nama => $jamKerja) {
    $totalUpah = hitungHonor($jamKerja, $tarifPerjam);
    echo "Nama : $nama, Total Upah: $totalUpah <br>";
}
?>