<?php
include 'db.php';
$kahveler = $baglanti->query("SELECT * FROM kahveler");
$banner = $baglanti->query("SELECT * FROM banner WHERE id = 1")->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kahve sitesi</title>
    <link rel="stylesheet" href="./style.css" />
  </head>
  <body>
    <header class="navbar">
      <div class="logo">Kahve Yeri</div>
      <nav>
        <ul>
          <li><a href="#banner">Anasayfa</a></li>
          <li><a href="#about">Hakkında</a></li>
          <li><a href="#products">Ürünler</a></li>
          <li><a href="#contact">İletişim</a></li>
          <li><a href="login.php">Admin Girişi</a></li>
        </ul>
      </nav>
    </header>

    <section id="banner" class="banner">
  <h1><?php echo $banner['baslik']; ?></h1>
  <p><?php echo $banner['alt_yazi']; ?></p>
  <img src="uploads/<?php echo $banner['resim_yolu']; ?>" alt="Banner Resmi" style="max-width:100%; height:auto;">
</section>


    <?php $about = $baglanti->query("SELECT * FROM about WHERE id = 1")->fetch_assoc(); ?>
<section id="about">
  <h2>Hakkında</h2>
  <p><?php echo isset($about['icerik']) ? $about['icerik'] : "Hakkında bilgisi bulunamadı."; ?></p>
</section>


    <section id="products" class="products">
  <h2>Ürünlerimiz</h2>
  <div class="product-container">
    <?php while($kahve = $kahveler->fetch_assoc()): ?>
      <div class="product">
        <img src="uploads/<?php echo $kahve['resim_yolu']; ?>" alt="Kahve Resmi">
        <h3><?php echo $kahve['baslik']; ?></h3>
        <p><?php echo $kahve['alt_yazi']; ?></p>
      </div>
    <?php endwhile; ?>
  </div>
</section>


    <section id="contact" class="contact">
      <h2>İletişim</h2>
      <p>
        Bize ulaşmak için info@kahveyeri.com adresine mail atabilirsiniz.
      </p>
    </section>

    <footer class="footer">
      <p>&copy; 2025 KahveYeri. Tüm hakları saklıdır.</p>
    </footer>
  </body>
</html>
