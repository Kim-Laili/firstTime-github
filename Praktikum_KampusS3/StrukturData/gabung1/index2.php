<?php
require_once 'Stack.php';

$stack = new Stack(10);
$decimal = 14;
$binary = $stack->decimalToBinary($decimal);
echo "Angka desimal: " . $decimal . "\n";
echo "Angka biner: " . $binary . "\n";