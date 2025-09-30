<?php
$prodi = "informatika";
if (isset($_POST['tombol'])) {
  //TANGKAP INPUTAN DARI FORM INPUT
  $user = $_POST['username'];
  $pwd = $_POST['password'];
  if ($user == 'laili' && $pwd == 'unira') {
    //buat session
    $_SESSION['user_session'] = $user;
    $_SESSION['nama_lengkap'] = "Laili Romadona";
    $_SESSION['nama_alamat'] = "Jl. Kangenan Gg2";
    //redirect/pindah ke halaman lain
    header('location:beranda.php');
  } else {
    echo "<h1>Login Gagal</h1>";
  }
}


$kampus = "Universitas Madura";
//echo $kampus;
echo $prodi;
