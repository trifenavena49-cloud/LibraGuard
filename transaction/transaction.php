<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Peminjaman – LibraGuard</title>
  <link rel="stylesheet" href="css/admin.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f9fafb;
      margin: 0;
    }

    header {
      background-color: #2b3a67;
      color: white;
      padding: 15px;
      text-align: center;
    }

    main {
      padding: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
    }

    th {
      background-color: #2b3a67;
      color: white;
    }

    .btn {
      padding: 6px 12px;
      border-radius: 5px;
      text-decoration: none;
      color: white;
      font-size: 14px;
      cursor: pointer;
      background-color: #007bff;
    }

    .btn:hover {
      opacity: 0.85;
    }
  </style>
</head>
<body>
  <header>
    <h1>Data Peminjaman Buku</h1>
  </header>
  <main>
    <button class="btn" id="tambahData">+ Tambah Data Peminjaman</button>
    <table id="tabelPeminjaman">
      <tr>
        <th>ID</th>
        <th>Nama Peminjam</th>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
      </tr>
    </table>
  </main>

  <script>
    // Ambil data dari localStorage (jika ada)
    let dataPeminjaman = JSON.parse(localStorage.getItem('dataPeminjaman')) || [];

    // Fungsi untuk menampilkan data ke tabel
    function tampilkanData() {
      const tabel = document.getElementById('tabelPeminjaman');
      // Hapus baris lama (kecuali header)
      tabel.innerHTML = `
        <tr>
          <th>ID</th>
          <th>Nama Peminjam</th>
          <th>Judul Buku</th>
          <th>Tanggal Pinjam</th>
        </tr>
      `;
      // Tambahkan baris data
      dataPeminjaman.forEach(item => {
        const baris = `
          <tr>
            <td>${item.id}</td>
            <td>${item.nama}</td>
            <td>${item.judul}</td>
            <td>${item.tanggal}</td>
          </tr>
        `;
        tabel.innerHTML += baris;
      });
    }

    // Tampilkan data awal
    tampilkanData();

    // Event tombol tambah data
    document.getElementById('tambahData').addEventListener('click', function() {
      const id = prompt("Masukkan ID Peminjaman:");
      const nama = prompt("Masukkan Nama Peminjam:");
      const judul = prompt("Masukkan Judul Buku:");
      const tanggal = prompt("Masukkan Tanggal Pinjam (DD-MM-YYYY):");

      if (id && nama && judul && tanggal) {
        // Tambahkan ke array
        dataPeminjaman.push({ id, nama, judul, tanggal });

        // Simpan ke localStorage
        localStorage.setItem('dataPeminjaman', JSON.stringify(dataPeminjaman));

        alert("Data berhasil disimpan!");
        tampilkanData();
      } else {
        alert("Data tidak lengkap, penyimpanan dibatalkan.");
      }
    });
  </script>
</body>
</html>
