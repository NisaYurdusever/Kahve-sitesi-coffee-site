<?php
$host = "127.0.0.1";
$kullanici = "root";
$sifre = "";
$veritabani = "kahve_site";
$port=3307;

$baglanti = new mysqli($host, $kullanici, $sifre, $veritabani,$port);

if ($baglanti->connect_error) {
    die("Bağlantı hatası: " . $baglanti->connect_error);
}
?>
