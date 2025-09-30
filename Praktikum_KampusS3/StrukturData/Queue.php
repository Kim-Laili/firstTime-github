<?php

class Queue {
    private $items = [];

    public function kosong() {
        return empty($this->items);
    }

    public function masukkan($item) {
        $this->items[] = $item;
    }

    public function keluarkan() {
        if (!$this->kosong()) {
            return array_shift($this->items);
        } else {
            return "Antrian kosong";
        }
    }

    public function lihatDepan() {
        if (!$this->kosong()) {
            return $this->items[0];
        } else {
            return "Antrian kosong";
        }
    }

    public function ukuran() {
        return count($this->items);
    }

    public function tampilkan() {
        return $this->items;
    }
}

// Contoh penggunaan
$antrian = new Queue();

$antrian->masukkan(1);
$antrian->masukkan(2);
$antrian->masukkan(3);

echo "Antrian setelah memasukkan 1, 2, 3: ";
print_r($antrian->tampilkan());

echo "Keluarkan: " . $antrian->keluarkan() . "\n";
echo "Antrian setelah mengeluarkan: ";
print_r($antrian->tampilkan());

echo "Lihat depan: " . $antrian->lihatDepan() . "\n";
echo "Ukuran antrian: " . $antrian->ukuran() . "\n";    
?>