<?php
$alas = "100";
$tinggi = "30";
$sisi = "90";
$jari = "90";
$luas_segitiga = (0.5 * $tinggi * $alas);
$luas_persegi = ($sisi * $sisi);
$volum_kubus = ($sisi * $sisi * $sisi * $sisi);
$volum_tabung = (3.14 * $jari * 2 * $tinggi);
$menu_1 = ($luas_segitiga * $luas_persegi);
$menu_2 = ($volum_kubus * $volum_tabung); {
    if (($menu = $menu_1)) {
        echo "Luas Segitiga dan Luas Persegi adalah : " . $menu_1;
    } elseif (($menu = $menu_2)) {
        echo "Volum Kubus dan Volum Tabung adalah <br> " . $menu_2;
    }
}
?>