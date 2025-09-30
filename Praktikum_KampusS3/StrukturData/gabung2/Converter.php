<?php
class Converter {
    private array $precedence = [
        '^' => 3,
        '*' => 2,
        '/' => 2,
        '+' => 1,
        '-' => 1,
        '(' => 0,
        ')' => 0 
    ];

    public function __contruct($infix)
    {
        $this->infix = $infix;
    }

    public function is_operand(string $char) {
        $char = strtolower($char);
        $ord = ord($char);
        return (($ord >= 97 && $ord <= 122) || ($ord >= 48 && $ord <= 57));
    }

    public function isOperator(string $char)
    {
        $operator = ["^","*","/","+","-","(",")"];
        return in_array($char, $operator);
    }

    private function has_higher_precedence(string $operator1, string $operator2): bool {
        return $this->precedence[$operator1] > $this->precedence[$operator2];
    }

    public function to_postfix() {
        $postfix = "";
        $operatorStack = new Stack(30);
        $outputStack = new Stack(30);

        try {
            for($i = 0; $i < strlen($this->infix); $i++) {
                $char = $this->infix[$i];
                if($this->is_operand($char)) {
                    $outputStack->push($char);
                } else if($this->is_operator($char)) {
                    if($operatorStack->isEmpty()) {
                        $operatorStack->push($char);
                    } else {
                        if($char == '(') {
                            $operatorStack->push($char);
                        } else if($char == ')') {
                            while(!$operatorStack->is_empty()&& $operatorStack->get_top_element());
                        }
                    }
            }
        }
    }
}