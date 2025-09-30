<?php
class LinkedList {
    private ? Node $head;
    private int $length;

    public function __construct() {
        $this->head = null;
        $this->length = 0;
    }

    public function getHead(): ? Node {
        if($this->head == null) {
            return null;
        } else {
            return $this->head;
        }
    }

    public function getLenght(): int {
        return $this->length;
    }

    public function isEmpty(): bool {
        return $this->length == 0;
    }

    
    

}