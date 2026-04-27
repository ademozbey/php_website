<?php
session_start();

$kullanici = "admin";
$sifre = "1234";

if(isset($_POST['login'])){
    if($_POST['username'] == $kullanici && $_POST['password'] == $sifre){
        $_SESSION['giris'] = true;
        header("Location: index.php");
        exit;
    }else{
        $hata = "Hatalı kullanıcı adı veya şifre!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Giriş Yap</title>
<style>
body{font-family:Arial; background:#f2f2f2;}
.box{
  width:300px; margin:100px auto; padding:20px;
  background:white; border-radius:10px;
}
input{width:100%; padding:10px; margin:5px 0;}
button{width:100%; padding:10px; background:#0033a0; color:white; border:none;}
</style>
</head>
<body>

<div class="box">
  <h3>Admin Giriş</h3>

  <?php if(isset($hata)) echo "<p style='color:red;'>$hata</p>"; ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Kullanıcı adı" required>
    <input type="password" name="password" placeholder="Şifre" required>
    <button name="login">Giriş Yap</button>
  </form>
</div>

</body>
</html>
