<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8" />
<title>Bölüm Seçimi - Kahve Admin</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Comfortaa&display=swap');

  body {
    background-color: #7a4b2b;
    font-family: 'Comfortaa', cursive, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
  }

  .form-container {
    background: #fff8f0;
    padding: 30px 40px;
    border-radius: 20px;
    box-shadow: 0 8px 15px rgba(253, 160, 133, 0.4);
    width: 360px;
    text-align: center;
  }

  h2 {
    margin-bottom: 25px;
    color: #b15e24;
  }

  label {
    font-weight: 600;
    font-size: 1.1rem;
    color: #7a4b2b;
    display: block;
    margin-bottom: 12px;
    text-align: left;
  }

  select {
    width: 100%;
    padding: 10px 14px;
    border-radius: 12px;
    border: 2px solid #f2b07e;
    font-size: 1rem;
    outline: none;
    transition: border-color 0.3s ease;
  }


  button {
    margin-top: 20px;
    width: 100%;
    padding: 12px 0;
    background: #b15e24;
    color: white;
    font-size: 1.1rem;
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
</style>
</head>
<body>
  <div class="form-container">
    <h2>Bölüm Düzenleme</h2>
    <form action="edit_content.php" method="get">
      <label for="section">Değiştirmek istediğiniz bölümü seçin:</label>
      <select name="section" id="section" required>
        <option value="" disabled selected>Seçiniz...</option>
        <option value="banner">Ana Banner</option>
        <option value="about">Hakkında</option>
        <option value="kahveler">Ürünler (Kahveler)</option>
      </select>
      <button type="submit">Düzenle</button>
    </form>
  </div>
</body>
</html>
