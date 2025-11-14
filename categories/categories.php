<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Buku – LibraGuard</title>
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
    }

    .btn-primary {
      background-color: #007bff;
    }

    .btn-success {
      background-color: #28a745;
    }

    .btn-danger {
      background-color: #dc3545;
    }

    .btn:hover {
      opacity: 0.85;
    }
  </style>
</head>
<body>
  <header>
    <h1>Data Buku</h1>
  </header>

  <main>
    <a href="categories-entry.html" class="btn btn-primary">+ Tambah Buku</a>
    <table>
      <tr>
        <th>Judul Buku</th>
        <th>Penulis</th>
        <th>Tahun</th>
        <th>Aksi</th>
      </tr>
      <tr>
        <td>Algoritma</td>
        <td>Joko</td>
        <td>2021</td>
        <td>
          <a href="categories-edit.html" class="btn btn-success btn-edit">Edit</a>
          <a href="#" class="btn btn-danger btn-hapus">Hapus</a>
        </td>
      </tr>
      <tr>
        <td>Database</td>
        <td>Sinta</td>
        <td>2020</td>
        <td>
          <a href="categories-edit.html" class="btn btn-success btn-edit">Edit</a>
          <a href="#" class="btn btn-danger btn-hapus">Hapus</a>
        </td>
      </tr>
    </table>
  </main>

  <script>
    // POPUP UNTUK TOMBOL HAPUS
    const hapusButtons = document.querySelectorAll('.btn-hapus');
    hapusButtons.forEach(button => {
      button.addEventListener('click', function(event) {
        event.preventDefault();
        const konfirmasi = confirm("Apakah Anda yakin ingin menghapus buku ini?");
        if (konfirmasi) {
          alert("Data buku telah dihapus!");
        } else {
          alert("Aksi dibatalkan.");
        }
      });
    });

    // POPUP UNTUK TOMBOL EDIT
    const editButtons = document.querySelectorAll('.btn-edit');
    editButtons.forEach(button => {
      button.addEventListener('click', function(event) {
        const baris = this.closest('tr');
        const judul = baris.querySelector('td').innerText;
        alert("Anda akan mengedit buku: " + judul);
      });
    });
  </script>
</body>
</html>
