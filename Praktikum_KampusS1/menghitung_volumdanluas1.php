<?php
$L;
$V;
$menu = 1;
$bangun = 1;
switch ($menu) {
    case "1";
        echo "A.Persegi \nb.Segitiga \nPilihan Bangun : ";
        switch ($bangun) {
            case "1";
                $sisi = 8;
                $luas = $sisi * $sisi;
                echo "\nbJadi luas persegi adalah : " . $luas;
                break;
        }
    case "2";
        echo "A.Kubus \nb.Tabung \nPilihan Bangun : ";
        switch ($bangun) {
            case "2";
                $sisi = 8;
                $jari_jari = 3.14;
                echo "\nb. Jadi volum adalah : " . $jari_jari;
                break;
        }
}
?>