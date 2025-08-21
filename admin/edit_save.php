<?php
include '../db.php';

$section = $_POST['section'];
$uploads_dir = "../uploads";

if (!file_exists($uploads_dir)) {
    mkdir($uploads_dir);
}

$filename = "";
if (isset($_FILES['resim']) && $_FILES['resim']['error'] == 0) {
    $tmp_name = $_FILES["resim"]["tmp_name"];
    $filename = basename($_FILES["resim"]["name"]);
    move_uploaded_file($tmp_name, "$uploads_dir/$filename");
}

if ($section === 'banner') {
    $baslik = $baglanti->real_escape_string($_POST['baslik']);
    $alt_yazi = $baglanti->real_escape_string($_POST['alt_yazi']);

    $sql = "UPDATE banner SET baslik='$baslik', alt_yazi='$alt_yazi'";
    if ($filename != "") {
        $sql .= ", resim_yolu='$filename'";
    }
    $sql .= " WHERE id=1";

    $baglanti->query($sql);
}



 elseif ($section === 'about') {
    $icerik = $_POST['icerik'];
    $sql = "UPDATE about SET icerik='$icerik' WHERE id = 1";
    $baglanti->query($sql);

} elseif ($section === 'kahveler') {
    $baslik = $_POST['baslik'];
    $alt_yazi = $_POST['alt_yazi'];
    $sql = "INSERT INTO kahveler (baslik, alt_yazi, resim_yolu) VALUES ('$baslik', '$alt_yazi', '$filename')";
    $baglanti->query($sql);
}
header("Location: kahveler.php");
exit;
?>

