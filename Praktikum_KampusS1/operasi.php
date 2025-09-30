<?php
$operasi = 1;
$penyakit = 1;
switch ($operasi) {
    case "1";
        echo "Operasi Mata <br>";
        echo "Katarak \n Plus/Minus \n Silinder <br>";
        switch ($penyakit) {
            case "1";
                echo "Anda memilih : Katarak <br>";
                echo "Harga Katarak Rp.8000000 \n Plus/Minus Rp. 6000000 \n Selinder Rp.3000000 <br>";
                $katarak = 8000000 - 0.3;
                $plus_minus = 6000000 - 0.3;
                $selinder = 3000000 - 0.3;
                echo "\n Jadi yang harus dibayarkan setelah dapat diskon 30% : " . $katarak;
                break;
        }
        switch ($penyakit) {
            case "2";
                echo "Operasi Jantung <br>";
                echo "Anda memilih : Jantung Koroner <br>";
                echo "Harga Jantung Koroner Rp.400000000 \n Katun jangtung Rp. 300000000 \n Otot Jantung Rp.550000000 <br>";
                $Jantung_Koroner = 400000000 - 0.3;
                $Katun_jangtung = 300000000 - 0.3;
                $Otot_Jantung = 550000000 - 0.3;
                echo "\n Jadi yang harus dibayarkan setelah dapat diskon 30% : " . $Jantung_Koroner;
        }
        break;
}
?>