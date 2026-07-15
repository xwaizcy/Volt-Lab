<?php
session_start();
include 'koneksi.php';

// Menangkap ID produk yang dikirim dari URL tombol tadi
$id_produk = $_GET['id'];

// Ambil data produk yang spesifik sesuai ID
$query = "SELECT * FROM products WHERE id = '$id_produk'";
$eksekusi = mysqli_query($koneksi, $query);
$detail = mysqli_fetch_assoc($eksekusi);

// Proteksi: Kalau ID ngasal/tidak ada di database, langsung tendang balik ke katalog
if (!$detail) {
    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $detail['nama_produk']; ?> - VoltLab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="container">
        <a href="index.php" class="brand">
            <div class="logo">⚡</div>
            <h1>VOLT<span style="color:var(--accent)">LAB</span></h1>
        </a>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
            </ul>
        </nav>
    </header>

    <!-- Detail Box -->
    <main class="container" style="padding: 40px 0; min-height: 60vh;">
        <a href="products.php" style="color: var(--accent); text-decoration: none; display: inline-block; margin-bottom: 20px;">← Kembali ke Katalog</a>
        
        <div style="display: flex; gap: 40px; background: var(--card); padding: 30px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
            <!-- Sisi Kiri: Foto -->
            <div style="flex: 1; background: rgba(255,255,255,0.05); min-height: 300px; display: flex; align-items: center; justify-content: center; border-radius: 8px; font-size: 24px;">
                📷 <?php echo $detail['foto']; ?>
            </div>
            
            <!-- Sisi Kanan: Info Detail -->
            <div style="flex: 1;">
                <h2 style="font-size: 32px; margin: 0 0 10px 0;"><?php echo $detail['nama_produk']; ?></h2>
                <h3 style="color: var(--accent); font-size: 24px; margin: 0 0 20px 0;">Rp <?php echo number_format($detail['harga'], 0, ',', '.'); ?></h3>
                
                <p style="color: var(--muted); line-height: 1.6; margin-bottom: 30px;">
                    <b>Deskripsi Produk:</b><br>
                    <?php echo nl2br($detail['deskripsi']); ?>
                </p>
                
                <button class="btn" style="padding: 12px 30px; font-size: 16px;">Tambah ke Keranjang</button>
            </div>
        </div>
    </main>
</body>
</html>