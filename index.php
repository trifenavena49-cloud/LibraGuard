<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>LibraGuard – Keamanan & Monitoring Perpustakaan</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    /* --- Tambahan gaya untuk DOM dan toast --- */
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      background: #f4f6f8;
    }

    .container {
      margin-top: 100px;
    }

    .btn {
      display: inline-block;
      margin: 5px;
      padding: 10px 18px;
      text-decoration: none;
      color: white;
      border-radius: 5px;
    }

    .btn-primary {
      background-color: #007BFF;
    }

    .btn-success {
      background-color: #28A745;
    }

    /* Toast / Snackbar style */
    #toast {
      visibility: hidden;
      min-width: 250px;
      background-color: #333;
      color: #fff;
      text-align: center;
      border-radius: 8px;
      padding: 16px;
      position: fixed;
      z-index: 1;
      left: 50%;
      bottom: 30px;
      transform: translateX(-50%);
      font-size: 17px;
    }

    #toast.show {
      visibility: visible;
      animation: fadein 0.5s, fadeout 0.5s 2.5s;
    }

    @keyframes fadein {
      from {bottom: 0; opacity: 0;}
      to {bottom: 30px; opacity: 1;}
    }

    @keyframes fadeout {
      from {bottom: 30px; opacity: 1;}
      to {bottom: 0; opacity: 0;}
    }
  </style>
</head>
<body>
  <div class="container center">
    <img src="assets/logo.png" alt="LibraGuard Logo" width="150" id="logo"><br>
    <h1 id="judul">LibraGuard</h1>
    <h3 id="subjudul">Keamanan & Monitoring Perpustakaan</h3>
    <p id="deskripsi">Sistem modern untuk menjaga keamanan aset dan aktivitas perpustakaan.</p>
    <br>
    <a href="login.html" class="btn btn-primary" id="loginBtn">Login</a>
    <a href="register.html" class="btn btn-success" id="registerBtn">Register</a>
  </div>

  <!-- Toast / Snackbar -->
  <div id="toast"></div>

  <script>
    // --- DOM 1: Ubah warna judul secara dinamis ---
    const judul = document.getElementById("judul");
    judul.style.color = "#004aad";

    // --- DOM 2: Tambahkan efek hover pada logo ---
    const logo = document.getElementById("logo");
    logo.addEventListener("mouseenter", () => {
      logo.style.transform = "scale(1.1)";
      logo.style.transition = "0.3s";
    });
    logo.addEventListener("mouseleave", () => {
      logo.style.transform = "scale(1)";
    });

    // --- DOM 3: Ubah teks deskripsi saat tombol diklik ---
    const deskripsi = document.getElementById("deskripsi");
    const loginBtn = document.getElementById("loginBtn");
    const registerBtn = document.getElementById("registerBtn");

    loginBtn.addEventListener("click", (e) => {
      e.preventDefault();
      deskripsi.textContent = "Anda akan diarahkan ke halaman Login...";
      showToast("Menuju halaman Login");
    });

    registerBtn.addEventListener("click", (e) => {
      e.preventDefault();
      deskripsi.textContent = "Anda akan diarahkan ke halaman Registrasi...";
      showToast("Menuju halaman Register");
    });

    // --- Fungsi Toast / Snackbar ---
    function showToast(message) {
      const toast = document.getElementById("toast");
      toast.textContent = message;
      toast.className = "show";
      setTimeout(() => {
        toast.className = toast.className.replace("show", "");
      }, 3000);
    }
  </script>
</body>
</html>
