<?php
session_start();      // oturumu başlat
session_unset();      // tüm session verilerini temizle
session_destroy();    // oturumu tamamen kapat

header("Location: login.php"); // login sayfasına gönder
exit;
?>