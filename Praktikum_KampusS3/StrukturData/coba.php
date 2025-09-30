<?php

class Stack {
    private $items = [];

    public function push($item) {
        array_push($this->items, $item);
    }

    public function pop() {
        if (!$this->isEmpty()) {
            return array_pop($this->items);
        }
        return null;
    }

    public function isEmpty() {
        return empty($this->items);
    }

    public function peek() {
        if (!$this->isEmpty()) {
            return end($this->items);
        }
        return null;
    }
}

function isBalanced($str) {
    $stack = new Stack();
    $opening = ['(', '[', '{'];
    $closing = [')', ']', '}'];
    $matches = [')' => '(', ']' => '[', '}' => '{'];

    for ($i = 0; $i < strlen($str); $i++) {
        $char = $str[$i];

        if (in_array($char, $opening)) {
            $stack->push($char);
        } elseif (in_array($char, $closing)) {
            if ($stack->isEmpty() || $stack->pop() !== $matches[$char]) {
                return false; // Not balanced
            }
        }
    }

    return $stack->isEmpty();
}

// Test the specific input
$input = '[()()([)]]';
if (isBalanced($input)) {
    echo "$input -> benar\n";
} else {
    echo "$input -> salah\n";
}
?>