<?php
$nama_barang = "Kpop";
$harga_barang = "30";
$jumlah_beli = "2";
$uang_bayar = "150";

$total_bayar = $harga_barang * $jumlah_beli;
$uang_kembali = $uang_bayar - $total_bayar;

echo "Nama Barang : " . $nama_barang . "<br>";
echo "Harga Barang : " . $harga_barang . "<br>";
echo "Jumlah Beli : " . $jumlah_beli . "<br>";
echo "Total Bayar : " . $total_bayar . "<br>";
echo "Uang Bayar : " . $uang_bayar . "<br>";
echo "Uang Kembali : " . $uang_kembali . "<br>";
?>