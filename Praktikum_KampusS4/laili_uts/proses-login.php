<?php
if (isset($_POST['tombol'])) {
  //TANGKAP INPUTAN DARI FORM INPUT
  $user = $_POST['username'];
  $pwd = $_POST['password'];
  if ($user == 'admin' && $pwd == '101005') {
    //buat session
    $_SESSION['user_session'] = $user;
    $_SESSION['nama_lengkap'] = "LAILI ROMADONA";
    //redirect/pindah ke halaman lain
    header('location:admin.php?menu=beranda');
  } else if ($user == 'user' && $pwd == '101005') {
    $_SESSION['user_session'] = $user;
    $_SESSION['nama_lengkap'] = "user";
    header('location:user.php');

  } else {
    echo "<h1>Login Gagal</h1>";
  }
}
