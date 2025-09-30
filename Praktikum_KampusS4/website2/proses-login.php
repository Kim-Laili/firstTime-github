<?php
if (isset($_POST['tombol'])) {
  //TANGKAP INPUTAN DARI FORM INPUT
  $user = $_POST['username'];
  $pwd = $_POST['password'];
  if ($user == 'laili' && $pwd == 'unira') {
    //buat session
    $_SESSION['user_session'] = $user;
    $_SESSION['nama_lengkap'] = "Laili Romadona";
    //redirect/pindah ke halaman lain
    header('location:admin.php?menu=beranda');
  } else {
    echo "<h1>Login Gagal</h1>";
  }
}
