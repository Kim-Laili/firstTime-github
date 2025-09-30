<?php

$values = [
  1 => 'satu',
  'dua' => 3,
  'empat' => 4,
  'tiga' => 2
];

array_pop($values);
$values['dua'] = 2;
$values['tiga'] = 3;

print_r($values);
// 1. Kamu tentukan nilai key  dan nilai value harus sama

$values = [
  1 => 0,
  'dua' =>  4,
  3 => 'tiga',
  'empat' => 5
];
$jumlah_karakter  = strlen('dua') + strlen('empat');
echo $jumlah_karakter;
// 2. Hitung jumlah karakter yang ada pada  key, tapi keynya berbentuk string
// Jumlah key pada $values adalah 8

$values = [
  'satu' => 5,
  2 => 'dua',
  '3' => 'tiga',
  4 => 'empat',
  5 => 'tujuh'
];
$remove ['satu'] = $values['satu'];
$remove[5] = $values[5];
unset($values['satu']);
unset($values[5]);
echo "elemen yang dihapus";
print_r($remove);
echo "elemen bersihnya";
print_r($values);
// 3. Kamu hapus key yang tidak sesuai dengan value, tampilkan hasilnya, key yang dihapus tampilkan!
$values = [
  'Alamat' => 'Trunojoyo',
  'Kode Pos' => 101006,
  'Kota' => 'Pamekasan',
];

$values2 = [
  'name' => 'putri',
  'age' => 18,
];

$values3 = array_merge($values, $values2);
echo count($values3);
print_r($values3);
// 4. Kamu gabungkan $values dan $values2, tampilkan hasilnya