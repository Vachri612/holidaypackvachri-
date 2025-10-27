<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Beranda - Paket Liburan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            margin: 0;
            padding: 0;
            text-align: center;
        }
        header {
    background: #00ffffff;
    color: white;
    padding: 10px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between; /* h3 di kiri, nav di kanan */
}

header h3 {
    margin: 0; /* hilangkan margin default */
}

nav a {
    margin-left: 15px;
    padding: 8px 15px;
    background: #006f59;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    transition: 0.3s;
}

nav a:hover {
    background: #004d3f;
}

        .container {
            margin-top: 40px;
        }
        footer {
            margin-top: 60px;
            background: #ddd;
            padding: 15px;
        }
    </style>
</head>
<body>
    <header>
        <h3>🌴IRHCAV TRAVEL</h3>
        <nav>
        <a href="pelanggan.php">👤 Data Pelanggan</a>
        <a href="paket.php">📦 Data Paket</a>
        <a href="index.php">📝 Data Pemesanan</a>
    </nav>
    </header>

    
    <div class="container">
        <h2>✨ Sistem Manajemen Paket Liburan</h2>
        <p>Gunakan menu di atas untuk mulai mengelola data.</p>
    </div>

    <footer>
        <p>&copy; 2025 Paket Liburan | Dibuat dengan ❤️</p>
    </footer>
</body>
</html>
