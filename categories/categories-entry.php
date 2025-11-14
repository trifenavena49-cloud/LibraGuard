<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Buku – LibraGuard</title>
  <link rel="stylesheet" href="../css/admin.css">
  <style>
    body {
      font-family: "Poppins", Arial, sans-serif;
      background-color: #f9fafb;
      margin: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    header {
      background-color: #2b3a67;
      color: white;
      width: 100%;
      text-align: center;
      padding: 15px 0;
    }

    main {
      margin-top: 50px;
      text-align: center;
    }

    input, textarea {
      width: 300px;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }

    .btn {
      background-color: #2b3a67;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 15px;
      transition: 0.3s;
    }

    .btn:hover {
      background-color: #1f2b50;
    }

    .form-box {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      padding: 30px 40px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Tambah Data Buku</h1>
  </header>

  <main>
    <div class="form-box">
      <!-- 🔹 FORM TELAH DIPERBARUI -->
      <form action="categories-proses.php" method="post" enctype="multipart/form-data">
        <input type="text" name="categories" placeholder="Nama Kategori / Judul Buku" required><br>
        <input type="number" name="price" placeholder="Harga Buku" required><br>
        <textarea name="description" placeholder="Deskripsi Buku" required></textarea><br>
        <button type="submit" name="simpan" class="btn">Simpan</button>
      </form>
    </div>
  </main>
</body>
</html>
