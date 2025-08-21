<?php
session_start();

$dogru_kullanici = "admin";
$dogru_sifre = "1234";

$kullanici_adi = $_POST['kullanici_adi'] ?? '';
$sifre = $_POST['sifre'] ?? '';

if ($kullanici_adi === $dogru_kullanici && $sifre === $dogru_sifre) {
  $_SESSION['admin_giris'] = true;
  header("Location: admin/edit_select.php");
  exit;
} else {
  echo "Hatalı giriş. <a href='login.php'>Tekrar dene</a>";
}
?>
