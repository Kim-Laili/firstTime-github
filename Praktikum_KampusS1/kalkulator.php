<!DOCTYPE html>
<html>

<head>
    <title>Kalkulator</title>
</head>

<body>
    <form action="" method="post">
        Bilangan 1 : <input type="text" name="bil1"><br>
        Bilangan 2 : <input type="text" name="bil2"><br>
        Operasi : <br>
        <input type="radio" name="operasi" value="+">Tambah<br>
        <input type="radio" name="operasi" value="-">Kurang<br>
        <input type="radio" name="operasi" value="*">Kali<br>
        <input type="radio" name="operasi" value="/">Bagi<br>
        <br>
        <input type="submit" name="submit" value="Hitung">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $bil1 = $_POST['bil1'];
        $bil2 = $_POST['bil2'];
        $operasi = $_POST['operasi'];

        switch ($operasi) {
            case '+':
                $hasil = $bil1 + $bil2;
                break;
            case '-':
                $hasil = $bil1 - $bil2;
                break;
            case '*':
                $hasil = $bil1 * $bil2;
                break;
            case '/':
                if ($bil2 != 0) {
                    $hasil = $bil1 / $bil2;
                } else {
                    $hasil = "Error: Pembagian dengan nol tidak diizinkan!";
                }
                break;
            default:
                $hasil = "Error: Operasi tidak valid!";
                break;
        }

        echo "Hasil: " . $hasil . "<br>";
    }
    ?>
</body>

</html>