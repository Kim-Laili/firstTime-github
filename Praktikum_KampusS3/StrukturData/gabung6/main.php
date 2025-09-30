<?php
require_once 'Stack.php';

function generateOutput($symbols) {
    $stack = new Stack();
    $output = "[";
    $isValid = true;

    foreach ($symbols as $symbol) {
        if ($symbol === '(' || $symbol === '[') {
            $stack->push($symbol);
            $output .= $symbol;
        } elseif ($symbol === ')' || $symbol === ']') {
            if (!$stack->isEmpty()) {
                $output .= $symbol;
                $stack->pop();  
            } else {
                $output .= $symbol;  
                $isValid = false; 
            }
        }
    }


    if (!$stack->isEmpty()) {
        $isValid = false;
    }

    $output .= "]";
    
    return [$output, $isValid];
}

$symbols1 = [ '(', ')', '[', ']' ];


list($result1, $isValid1) = generateOutput($symbols1);
echo $result1 . "\n";
echo $isValid1 ? "Pasangan simbol sudah benar." : "Pasangan simbol tidak benar." . "\n";

echo (PHP_EOL);
?>