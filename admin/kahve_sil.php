<?php
include '../db.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $sonuc = $baglanti->query("SELECT resim_yolu FROM kahveler WHERE id = $id");
    if ($sonuc && $sonuc->num_rows > 0) {
        $veri = $sonuc->fetch_assoc();
        $resimYolu = "../uploads/" . $veri['resim_yolu'];
        if (file_exists($resimYolu)) {
            unlink($resimYolu);
        }
    }

    $baglanti->query("DELETE FROM kahveler WHERE id = $id");
}

header("Location: kahveler.php");
exit;
