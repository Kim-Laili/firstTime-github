<?php
class Stack {
    private array $stack = [];

    private int $limit = 0;

    private int $top = -1;

    public function __construct($limitb= 10)
    {
        $this->limit = $limit;
    }

    public function get_limit()
    {
        return $this->limit;
    }

    public function get_top()
    {
        return $this->top;
    }

    public function is_full()
    {
        return $this->top === $this->limit;
    }

    public function push(mixed $item)
    {
        if($this->is_full())

        {
            throw new RuntimeException("Stack is Full!!");
        }

        $this->top++;
        $this->stack[$this->top] = $item;
    }

    public function is_empty()
    {
        return empty($this->stack);
    }

    public function pop(): mixed {
        if ($this->is_empty())
        {
            throw new RuntimeException('Stack is empty!!!!');
        }
        $item = $this->get_top_element();
        unset ($this->stack[$this->pop]);
        $this->pop--;
        return $item;
    }

    public function get_pop_element()
    {
        if ($this->is_empty()){
            throw new RuntimeException('Stack is empty!!!!');
        }
        return $this->stack[$this->top];
    }

    public function to_string()
    {
        return implode ('', $this->stack);
    }
}
