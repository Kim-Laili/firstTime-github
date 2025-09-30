<?php
class Stack {
    private $stack = [];
    private $size;

    public function __construct($size = 10) {
        $this->size = $size;
    }

    public function push($item) {
        if (!$this->isFull()) {
            $this->stack[] = $item;
            return true;
        }
        return false;
    }

    public function pop() {
        return !$this->isEmpty() ? array_pop($this->stack) : null;
    }

    public function isEmpty() {
        return empty($this->stack);
    }

    public function isFull() {
        return count($this->stack) >= $this->size;
    }

    public function decimalToBinary($decimal) {
        if ($decimal == 0) {
            return "0";
        }

        while ($decimal > 0) {
            $this->push($decimal % 2);
            $decimal = intval($decimal / 2);
        }

        $binary = "";
        while (!$this->isEmpty()) {
            $binary .= $this->pop();
        }
        return $binary; 
    }

    // Metode untuk memasukkan beberapa item sekaligus
    public function multiPush(array $items) {
        foreach ($items as $item) {
            if (!$this->isFull()) {
                $this->push($item);
            } else {
                break; // Jika stack penuh, berhenti menambahkan
            }
        }
    }

    // Metode untuk mengeluarkan beberapa item sekaligus
    public function multiPop($count) {
        $items = [];
        for ($i = 0; $i < $count; $i++) {
            if (!$this->isEmpty()) {
                $items[] = $this->pop();
            } else {
                break; // Jika stack kosong, berhenti mengeluarkan
            }
        }
        return $items;
    }
}
