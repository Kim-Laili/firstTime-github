<?php
spl_autoload_register(function($class) {
    include $class . '.php';
});
try {
    $stack = new Stack();
    $stack->push('one');
    $stack->push('two');
    echo $stack->top() . PHP_EOL;
    echo $stack->getHeight() . PHP_EOL;
    $stack->pop();
    echo $stack->top() . PHP_EOL;
    echo $stack->getHeight() . PHP_EOL;
    $stack->pop();
    $stack->pop();
}catch (RunTimeException $e) {
    echo $e->getMessage() . PHP_EOL;
}