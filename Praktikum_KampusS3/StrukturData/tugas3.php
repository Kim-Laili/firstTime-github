<?php
$array = [
[    5, 3, 8],
    [1, 7, 8],
    [2, 9, 6]
];
$jumlahKolom = [];
foreach ($array as $baris) {
    foreach ($baris as $kolom => $nilai) {
        if (!isset($jumlahKolom[$kolom])) {
            $jumlahKolom[$kolom] = 0;
        }
        $jumlahKolom[$kolom] += $nilai;
    }
}

$kolomTerbessar = array_keys($jumlahKolom, max($jumlahKolom));
$jumlahTerbesar = max($jumlahKolom);
echo "JUMLAH KOLOM:\n";
foreach ($jumlahKolom as $index => $jumlah) {
    echo "Kolom " . ($index + 1) . ": " . $jumlah . "\n";
}
echo "KOLOM DENGAN JUMLAH TERBESAR: KOLOM " . ($kolomTerbessar[0] + 1) . " dengan jumlah" . $jumlahTerbesar . "\n";

 //1 hitung jumlah kolom lalu tentukan kolom mana yang memiliki jumlah terbesar

$nilai = [
    [85, 90, 78],
    [88, 76, 92],
    [90, 85, 89]
];
$rataRata = [];
foreach ($nilai as $index => $siswa) {
    $rataRata[$index] = array_sum($siswa) / count($siswa);
}
$siswaTerbaikIndex = array_keys($rataRata, max($rataRata));
$rataRataTerbaik = max($rataRata);

echo "RATA-RATA NILAI SETIAP SISWA:\n";
foreach ($rataRata as $index => $rata) {
    echo "Siswa " . ($index + 1) . ": " . $rata  .  "\n";
}
echo "SISWA DENGAN RATA-RATA TERTINGGI: SISWA " . ($siswaTerbaikIndex[0] + 1) . " DENGAN RATA-RATA ". $rataRataTerbaik . "\n";
 //2 cari siswa dengan rata rata nilai tertinggi

$matriks = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];
$jumlahDiagonal = 0;
$ukuran = count($matriks);

for ($i =0; $i < $ukuran; $i++) {
    $jumlahDiagonal += $matriks[$i][$i];
}
echo "JUMLAH ELEMEN PADA DIAGONAL UTAMA: " . $jumlahDiagonal . "\n";
//3 hitunglah jumlah elemen pd diagonal utama (kiri atas ke kanan bawah)
$array = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];
$temp = $array[0];
$array[0] = $array[count($array) - 1];
$array[count($array) - 1] = $temp;

echo "HASIL SETELAH MENUKAR BARIS PERTAMA DAN BARIS TERAKHIR:\n";
foreach ($array as $baris) {
    echo implode(", ", $baris) . "\n";
}
//4 tukar baris pertama dengan baris terakhir, lalu tampilkan hasilnya

$produk = [
    ['Buku', 15000],
    ['Pensil', 5000],
    ['Penggaris', 8000]
];
$produkTermahal = $produk[0];
foreach ($produk as $item) {
    if ($item[1] > $produkTermahal[1]) {
        $produkTermahal = $item;
    }
}
echo "PRODUK DENGAN HARGA PALING TINGGI: " . $produkTermahal[0] . "DENGAN HARGA " . $produkTermahal[1] . "\n";
//5 cari produk dengan harga paling tinggi

$temperatur = [
    [30, 31, 29],
    [32, 30, 28],
    [29, 31, 30],
    [30, 29, 31],
    [32, 30, 29],
    [31, 32, 28],
    [29, 30, 31]
];
$rtaRataTemperatur = [];
foreach ($temperatur as $hari) {
    $jumlah = array_sum($hari);
    $jumlahData = count($hari);
    $rataRata = $jumlah / $jumlahData;
    $rtaRataTemperatur[] = $rataRata;
}
echo "RATA-RATA TEMPERATUR DI SETIAP HARI:\n";
foreach ($rtaRataTemperatur as $index => $rataRata) {
    echo " HARI" . ($index + 1) . ": " . round($rataRata, 2) . " derajat celcius\n";
}
//6 hitung rata rata temperatur di setiap hari

$kehadiran = [
    [1, 0, 1],
    [1, 1, 1],
    [0, 1, 0]
];
$jumlahHadir = [];
foreach ($kehadiran as $pertemuan) {
    $jumlahHadir[] = array_sum($pertemuan);
}
echo "JUMLAH SISWA YANG HADIE DI SETIAP PERTEMUAN:\n";
foreach ($jumlahHadir as $index => $jumlah) {
    echo " PETEMUAN " . ($index + 1) . ": " . $jumlah . " SISWA HADIR\n";
}
//7 hitung jumla siswa yang hadir di setiap pertemuan

$penjualan = [
    [10, 15, 20],
    [5, 10, 15],
    [12, 8, 6]
];
$totalBarangTerjual = [];
foreach ($penjualan as $baris) {
    $totalBarangTerjual[] = array_sum($baris);
}
echo "JUMLAH TOTAL BARANG TERJUAL DI SETIAP BARIS:\n";
foreach ($totalBarangTerjual as $index => $total) {
    echo "BARIS " . ($index + 1) . ": " . $total . " BARANG TERJUAL:\n";
}
//8 tentukan jumlah total barang terjual di setiap baris

$nilai = [
    ['Andi', 80],
    ['Budi', 65],
    ['Cici', 90]
];
$siswaTerendah = $nilai[0];
foreach ($nilai as $siswa) {
    if ($siswa[1] < $siswaTerendah[1]) {
        $siswaTerendah = $siswa;
    }
}
echo "SISWA DENGAN NILAI TERENDAH:\n";
echo "NAMA: " . $siswaTerendah[0] . ", NILAI: " . $siswaTerendah[1] . "\n";
//9 cari siswa dengan nilai terendah

$array = [
    [1, 2, 3, 4],
    [5, 6, 7, 8],
    [9, 10, 11, 12],
    [13, 14, 15, 16]
];  
$jumlahTepi = 0;
$barisPertama = $array[0];
$barisTerakhir = $array[count($array) - 1];

$jumlahTepi += array_sum($barisPertama);
$jumlahTepi += array_sum($barisTerakhir);

for ($i = 1; $i < count($array) - 1; $i++) {
    $jumlahTepi += $array[$i][0];
    $jumlahTepi += $array[$i][count($array[$i]) - 1];
}
echo "JUMLAH ELEMEN YANG BERADA DI POSISI TEPI: " . $jumlahTepi . "\n";
//10 hitung jumlah elemen yang berada di posisi tepi(baris pertama, baris terakhir,  kolom pertama, dan kolom terakhir)
?>