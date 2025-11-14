<?php 
if (isset($_POST['simpan'])) {
    // Ambil data dari form
    $categories = $_POST['categories'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // Tampilkan hasil input dengan tampilan menarik
    echo '
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Hasil Tambah Buku – LibraGuard</title>
        <style>
            body {
                font-family: "Poppins", Arial, sans-serif;
                background: linear-gradient(135deg, #e0e7ff, #f9fafb);
                margin: 0;
                padding: 0;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                height: 100vh;
                color: #333;
            }
            .card {
                background: white;
                border-radius: 15px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                padding: 30px 40px;
                text-align: center;
                max-width: 450px;
                width: 100%;
                animation: fadeIn 0.6s ease;
            }
            h1 {
                color: #2b3a67;
                margin-bottom: 15px;
            }
            p {
                margin: 8px 0;
                font-size: 15px;
            }
            .highlight {
                font-weight: bold;
                color: #2b3a67;
            }
            a {
                display: inline-block;
                margin-top: 20px;
                background-color: #2b3a67;
                color: white;
                padding: 10px 18px;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 600;
                transition: 0.3s;
            }
            a:hover {
                background-color: #1f2b50;
            }
            @keyframes fadeIn {
                from {opacity: 0; transform: translateY(20px);}
                to {opacity: 1; transform: translateY(0);}
            }
        </style>
    </head>
    <body>
        <div class="card">
            <h1>✅ Data Buku Berhasil Disimpan</h1>
            <p><span class="highlight">Kategori:</span> ' . htmlspecialchars($categories) . '</p>
            <p><span class="highlight">Harga:</span> Rp' . number_format($price, 0, ',', '.') . '</p>
            <p><span class="highlight">Deskripsi:</span> ' . htmlspecialchars($description) . '</p>
            <a href="../categories/categories-entry.html">← Kembali ke Form</a>
        </div>
    </body>
    </html>';
} else {
    echo "<p>Form belum dikirim. Silakan isi form terlebih dahulu.</p>";
}
?>
