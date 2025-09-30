<?php
include "cek-session.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jastip (Jasa Titip)</title>
</head>

<body>
  <?php
  include "tambahdata.php";
  // include "hapusdata.php";
  include "menu.php";
  $menu = isset($_GET['menu']) ? $_GET['menu'] : "beranda";
  // $menu = $_GET['menu'];
  // if (isset($menu)) {
  //   echo $_GET['menu'];
  // } else {
  //   echo "menu tidak di kirim";
  // }

  if ($menu == "beranda") {
    include "page/beranda.php";
  } else if ($menu == "profile") {
    include "page/profile.php";
  } else if ($menu == "kontak") {
    include "page/kontak.php";
  } else {
    echo "<h1>Menu Tidak Dikenal</h1>";
  }


  ?>


  

</body>

</html>