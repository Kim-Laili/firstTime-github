<?php
$buku = array();
function multiPush($buku, $data) {
    
    foreach ($data as $value) {
        array_push($buku, $value);
    }
    return $buku;
}
function multiPop($buku, $jumlah) {
    if (empty($buku)) {
        return [];
    }
    $bukuYangDiambil = array_splice($buku, -1 * $jumlah);
    return $bukuYangDiambil;
}
$buku = multiPush($buku, [
    'Pemrograman Berorientasi Objek',
    'Pemrograman Visual',
    'Multimedia',
    'Sistem Basis Data',
    'Struktur Data',
    'Jaringan Komputer'
]);
$bukuYangDiambil = multiPop($buku, 2);
echo "Buku yang dipinjam: " . implode(", ", $bukuYangDiambil) . "\n";

$buku = multiPush($buku, $bukuYangDiambil);
echo "Buku yang tersisa: " . implode(", ", $buku);
?>