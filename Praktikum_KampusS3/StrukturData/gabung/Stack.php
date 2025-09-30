<?php
class Stack {
    private array $stack = [];
    private int $limit;
    private int $height = -1;
    public function __construct(int $limit = 10) {
        $this->limit = $limit;
    }
    public function push(mixed $item): void {
        if ($this->height < $this-> limit) {
            $this->height = $this->height + 1;
            $this->stack [$this->height] = $item;
        }else{
            throw new RunTimeException('Stack is full!');
        }
    }
    public function pop(): mixed {
        if ($this->isEmpty()) {
            throw new RunTimeException('Stack is empty!');
        }else{
            $item = $this->top();
            unset($this->stcak[$this->height]);
            $this->height = $this->height - 1;
            return $item;
        }
    }
    public function top(): mixed {
        if ($this->isEmpty()) {
            throw new RunTimeException('Stack is empty!');
        }else{
            return $this->stack[$this->height];
        }
    }
    public function getHeight(): int {
        return $this->height;
    }
    public function isEmpty(): bool {
        return $this->height ===-1;
    }
    public function isFull(): bool {
        return $this->height === $this->limit;
    }
    public function clear(): void {
        $this->stack = [];
        $this->height = 0;
    }
}