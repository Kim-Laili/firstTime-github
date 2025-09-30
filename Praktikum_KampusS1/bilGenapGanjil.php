<?php
$bilangan_bulat = 1;
while ($bilangan_bulat <= 10) {
    if ($bilangan_bulat % 2 == 0) {
        echo "Bilangan bulat ke-" . $bilangan_bulat . "adalah genap.<br>";
    } else {
        echo "Bilangan bulat ke-" . $bilangan_bulat . "adalah ganjil.<br>";
    }

    $bilangan_bulat++;
}
?>