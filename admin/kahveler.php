<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Kahve Listesi</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      background-color: #7a4b2b;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 40px 20px;
      color: #3c2f2f;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .container {
      background-color: #fff;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 0 20px rgba(0,0,0,0.2);
      max-width: 900px;
      width: 100%;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #5e4b56;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 30px;
    }

    table, th, td {
      border: 1px solid #ccc;
    }

    th, td {
      padding: 12px;
      text-align: center;
    }

    img {
      border-radius: 8px;
    }

    .btn {
      display: inline-block;
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      background-color: #5e4b56;
      color: #fff;
      transition: background-color 0.3s ease;
      margin: 4px;
    }

    .btn:hover {
      background-color: #3c2f2f;
    }

    .btn-outline-danger {
      background-color: #fff;
      border: 1px solid #dc3545;
      color: #dc3545;
    }

    .btn-outline-danger:hover {
      background-color: #dc3545;
      color: #fff;
    }

    .actions {
      text-align: center;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Kahve Listesi</h2>

  <?php
  include '../db.php';
  $sonuc = $baglanti->query("SELECT * FROM kahveler ORDER BY id DESC");
  ?>

  <table>
    <tr>
      <th>Başlık</th>
      <th>Alt Yazı</th>
      <th>Resim</th>
      <th>İşlem</th>
    </tr>

    <?php while ($satir = $sonuc->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($satir['baslik']); ?></td>
        <td><?php echo htmlspecialchars($satir['alt_yazi']); ?></td>
        <td>
          <?php if (!empty($satir['resim_yolu'])): ?>
            <img src="../uploads/<?php echo $satir['resim_yolu']; ?>" width="100">
          <?php else: ?>
            (Resim yok)
          <?php endif; ?>
        </td>
        <td>
          <a href="kahve_sil.php?id=<?php echo $satir['id']; ?>" class="btn btn-outline-danger"
             onclick="return confirm('Kahveyi silmek istediğine emin misin?')">
            <i class="bi bi-trash-fill"></i> Sil
          </a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

  <div class="actions">
    <a href="../index.php" class="btn">
      <i class="bi bi-house-door-fill"></i> Anasayfa
    </a>

    <a href="edit_content.php?section=kahveler" class="btn">
      <i class="bi bi-plus-circle-fill"></i> Yeni Ürün Ekle
    </a>

    <a href="edit_content.php?section=banner" class="btn">
      <i class="bi bi-image-fill"></i> Banner Düzenle
    </a>

    <a href="edit_content.php?section=about" class="btn">
      <i class="bi bi-info-circle-fill"></i> Hakkında Düzenle
    </a>
  </div>
</div>

</body>
</html>
