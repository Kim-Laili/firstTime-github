<?php

$values = [
  1 => 'satu',
  'dua' => 3,
  'empat' => 4,
  'tiga' => 2
];
// 1. Kamu tentukan nilai key  dan nilai value harus sama

$values = [
  1 => 0,
  'dua' =>  4,
  3 => 'tiga',
  'empat' => 5
];

// 2. Hitung jumlah karakter yang ada pada  key, tapi keynya berbentuk string
// Jumlah key pada $values adalah 8

$values = [
  'satu' => 5,
  2 => 'dua',
  '3' => 'tiga',
  4 => 'empat',
  5 => 'tujuh'
];

// 3. Kamu hapus key yang tidak sesuai dengan value, tampilkan hasilnya, key yang dihapus tampilkan!

$values = [
  'Alamat' => 'Rombasan Pragaan Sumenep',
  'Kode Pos' => 69465,
  'Kota' => 'Sumenep',
];

$values2 = [
  'name' => 'Umar',
  'age' => 20,
];

// 4. Kamu gabungkan $values dan $values2, tampilkan hasilnya
$angka = [
  [
    1, 2, 3, 
    [5, 6, 7]
  ],
  [
    4, 5, 6 ,
    [5, 6, 7]
  ],
  [
    9, 7, 5,
    [7, 6, 7]
  ]
];

$angka2 = [
  1, 3, 4
];


