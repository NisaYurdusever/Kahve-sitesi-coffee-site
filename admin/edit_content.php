<?php
include '../db.php';
$section = $_GET['section'];
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8" />
<title><?php echo ucfirst($section); ?> Düzenle - Kahve Admin</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Comfortaa&display=swap');

  body {
    background-color: #7a4b2b;
    font-family: 'Comfortaa', cursive, sans-serif;
    color: #fff8f0;
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
  }

  .form-container {
    background: #fff3e6;
    padding: 30px 40px;
    border-radius: 20px;
    box-shadow: 0 8px 15px rgba(0,0,0,0.2);
    width: 400px;
    color: #7a4b2b;
  }

  h2 {
    text-align: center;
    margin-bottom: 25px;
    font-weight: 700;
  }

  label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
  }

  input[type="text"],
  textarea,
  input[type="file"] {
    width: 100%;
    padding: 10px 14px;
    border-radius: 12px;
    border: 2px solid #f2b07e;
    font-size: 1rem;
    outline: none;
    transition: border-color 0.3s ease;
    font-family: 'Comfortaa', cursive, sans-serif;
    resize: vertical;
    box-sizing: border-box;
    margin-bottom: 15px;
  }

  input[type="text"]:focus,
  textarea:focus,
  input[type="file"]:focus {
    border-color: #b15e24;
    box-shadow: 0 0 8px #b15e24aa;
  }

  button {
    margin-top: 10px;
    width: 100%;
    padding: 12px 0;
    background: #b15e24;
    color: white;
    font-size: 1.2rem;
    font-weight: 700;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    box-shadow: 0 5px 12px #b15e24cc;
    transition: background 0.3s ease;
  }

  button:hover {
    background: #7a4b2b;
  }

  textarea {
    min-height: 100px;
  }
</style>
</head>
<body>

<div class="form-container">
  <h2><?php echo ucfirst($section); ?> Düzenle</h2>

  <form action="edit_save.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="section" value="<?php echo htmlspecialchars($section); ?>">

    <?php if ($section === 'banner'):
      $veri = $baglanti->query("SELECT * FROM banner WHERE id = 1")->fetch_assoc();
    ?>
      <label>Başlık:</label>
      <input type="text" name="baslik" required value="<?php echo htmlspecialchars($veri['baslik']); ?>">

      <label>Altyazı:</label>
      <textarea name="alt_yazi" required><?php echo htmlspecialchars($veri['alt_yazi']); ?></textarea>

      <label>Resim:</label>
      <input type="file" name="resim">

    <?php elseif ($section === 'about'):
      $veri = $baglanti->query("SELECT * FROM about WHERE id = 1")->fetch_assoc();
    ?>
      <label>İçerik:</label>
      <textarea name="icerik" required><?php echo htmlspecialchars($veri['icerik']); ?></textarea>

    <?php elseif ($section === 'kahveler'): ?>
      <label>Başlık:</label>
      <input type="text" name="baslik" required>

      <label>Alt Yazı:</label>
      <textarea name="alt_yazi" required></textarea>

      <label>Resim:</label>
      <input type="file" name="resim">
    <?php endif; ?>

    <button type="submit">Kaydet</button>
  </form>
</div>

</body>
</html>
