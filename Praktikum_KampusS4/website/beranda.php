<?php
include "cek-session.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>beranda</title>
</head>

<body>
  <?php
  include "menu.php";
  echo "<h1>LOGIN SUKSES</h1>";
  // echo "Selamat Datang " . $_SESSION['user_session'];
  echo "Saya berasal dari" . $_SESSION['nama_alamat'];
  echo "Nama saya" . $_SESSION['nama_lengkap'];
  ?>

</body>

</html>