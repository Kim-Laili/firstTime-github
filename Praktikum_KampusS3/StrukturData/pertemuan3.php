<?php
$kehadiran = [
    [1, 0, 0],
    [1, 1, 1],
    [1, 5, 1],
    [0, 1, 1]
];
#for ($a = 0; $a < 4; $a++) {
#    $result = 0;
#    for($i = 0; $i < 3; $i++) {
#        if($kehadiran[$a][$i] == 5) {
#            $result++;
#        }
#    }
#    if($result == 1) {
#        echo $a;
#for ($a = 0; $a < 4; $a++) {
#    for($i = 0; $i < 3; $i++) { 
#        if($kehadiran[$a][$i] == 5) {
#            echo "Baris ke" . $a . PHP_EOL;
#            echo "Kolom ke" . $i ;
#        }
#}
#}
$total = 0;
for ($i = 0; $i < count($kehadiran); $i++) {
    for ($j = 0; $j < count($kehadiran[$i]); $j++) {
        if ($kehadiran[$i][$j] === 1) {
            $totalSatu++;
        }
    }
}
echo "Total angka 1: $total";
?>p--2 