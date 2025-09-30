<?php
class Stack {
    private $items = [];

    public function isEmpty() {
        return empty($this->items);
    }

    public function push($item) {
        array_push($this->items, $item);
    }

    public function pop() {
        if (!$this->isEmpty()) {
            return array_pop($this->items);
        } else {
            throw new Exception("Pop from empty stack");
        }
    }

    public function peek() {
        if (!$this->isEmpty()) {
            return end($this->items);
        } else {
            throw new Exception("Peek from empty stack");
        }
    }

    public function size() {
        return count($this->items);
    }

    public function __toString() {
        return implode('', $this->items);
    }
}
?>