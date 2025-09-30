<?php
class Node {
    private ? Node $next;
    private mixed $data;

    public function __construct(mixed $data) {
        $this->data = $data;
        $this->next = null;
    }

    public function getNext() {
        return $this->next;
    }

    public function setNext(?Node $next) {
        $this->next = $next;
    }

    public function getData() {
        return $this->data;
    }
}