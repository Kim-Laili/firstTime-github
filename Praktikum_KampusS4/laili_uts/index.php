<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Jastip (Jasa Titip)</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Kosugi+Maru&display=swap');

  /* Latar belakang dengan pemandangan Jepang dan overlay pink */
  body, html {
    height: 100%;
    margin: 0;
    font-family: 'Kosugi Maru', sans-serif;
    background: 
      linear-gradient(rgba(255, 182, 193, 0.7), rgba(255, 182, 193, 0.7)),
      url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80') center center/cover no-repeat fixed;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
  }

  .login-container {
    background: rgba(255, 255, 255, 0.18);
    padding: 50px 60px;
    border-radius: 25px;
    box-shadow: 0 12px 40px rgba(255 182 193 / 0.6);
    backdrop-filter: blur(18px);
    border: 1.5px solid rgba(255 105 180 / 0.45);
    width: 360px;
    max-width: 90vw;
    text-align: center;
    transition: box-shadow 0.3s ease;
  }

  .login-container:hover {
    box-shadow: 0 20px 50px rgba(255 105 180 / 0.9);
  }

  .login-container h2 {
    margin-bottom: 35px;
    font-weight: 800;
    font-size: 2.3rem;
    letter-spacing: 3px;
    text-shadow: 1.5px 1.5px 6px rgba(255, 105, 180, 0.85);
  }

  .form-group {
    margin-bottom: 30px;
    text-align: left;
  }

  .form-group label {
    display: block;
    margin-bottom: 10px;
    font-weight: 700;
    font-size: 1.1rem;
    color: #ffd1dc;
    text-shadow: 0 0 5px rgba(255, 182, 193, 0.9);
  }

  .form-group input[type="text"],
  .form-group input[type="password"] {
    width: 100%;
    padding: 14px 18px;
    border-radius: 15px;
    border: none;
    outline: none;
    font-size: 1.05rem;
    box-sizing: border-box;
    background: rgba(255 255 255 / 0.9);
    color: #343a40;
    transition: background 0.3s ease, box-shadow 0.3s ease;
    box-shadow: inset 0 0 6px rgba(255 182 193, 0.6);
  }

  .form-group input[type="text"]:focus,
  .form-group input[type="password"]:focus {
    background: rgba(255 182 193 / 0.45);
    box-shadow: 0 0 15px rgba(255, 105, 180, 0.85);
  }
  
  .btn-login {
    width: 100%;
    background-color: #ff4d91;
    border: none;
    padding: 16px 0;
    font-size: 1.3rem;
    font-weight: 900;
    color: white;
    border-radius: 18px;
    cursor: pointer;
    box-shadow: 0 8px 25px rgba(255, 77, 145, 0.7);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
  }

  .btn-login:hover,
  .btn-login:focus {
    background-color: #ffa1c1;
    box-shadow: 0 12px 40px rgba(255, 161, 193, 0.85);
    outline: none;
  }

</style>
</head>
<body>
  <div class="login-container" role="main">
    <h2>Masuk</h2>
    <form action="#" method="post" novalidate>
      <div class="form-group">
        <label for="username">Nama Pengguna</label>
        <input type="text" id="username" name="username" placeholder="Masukkan nama pengguna" required />
      </div>
      <div class="form-group">
        <label for="password">Kata Sandi</label>
        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required />
      </div>
      <button type="submit" class="btn-login" name="tombol">Masuk</button>
    </form>
  </div>
  <?php
  include "proses-login.php";
  ?>
</body>
</html>

