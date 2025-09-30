<?php

class Stack {
    private $items = []; // Array untuk menyimpan elemen stack

    // Menambahkan elemen ke stack
    public function push($item) {
        array_push($this->items, $item);
    }

    // Menghapus dan mengembalikan elemen teratas dari stack
    public function pop() {
        if (!$this->isEmpty()) {
            return array_pop($this->items);
        }
        return null; // Mengembalikan null jika stack kosong
    }

    // Memeriksa apakah stack kosong
    public function isEmpty() {
        return empty($this->items);
    }
}
?>