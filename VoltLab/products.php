<?php
// Buka gerbang session di paling atas
session_start();

// Panggil jembatan penghubung ke database
include 'koneksi.php';

// Ambil semua data dari tabel products
$query = "SELECT * FROM products";
$ambil_data = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - VoltLab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header / Bagian Atas Web -->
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
        <div class="nav-actions">
            <?php if (isset($_SESSION['status']) && $_SESSION['status'] == "login") : ?>
                <span style="margin-right: 15px;">Halo, <b><?php echo $_SESSION['username']; ?></b>!</span>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            <?php else : ?>
                <a href="login.php" class="btn btn-secondary">Login</a>
                <a href="register.php" class="btn">Register</a>
            <?php endif; ?>
        </div>
    </header>

    <!-- Halaman Utama Katalog -->
    <main class="container" style="padding: 40px 0;">
        <h2 style="margin-bottom: 24px;">Katalog Produk</h2>
        
        <!-- Grid biar kartu produk berjejer rapi ke samping -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
            
            <!-- Looping PHP dimulai di sini -->
            <?php while ($row = mysqli_fetch_assoc($ambil_data)) : ?>
                <div style="background: var(--card); padding: 20px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1);">
                    
                    <!-- ============================================================= -->
                    <!-- TEMPAT LU BISA COCOKIN NAMA FILENYA SENDIRI DI VS CODE -->
                    <!-- ============================================================= -->
                    <?php 
                    // Kita cek nama produknya, lalu arahkan ke file gambar yang tepat
                    if ($row['nama_produk'] == 'ARDIUNO UNO') {
                        $nama_gambar = 'ARDIUNO UNO.jpeg'; 
                    } elseif ($row['nama_produk'] == 'LCD 16X2') {
                        $nama_gambar = 'LCD 16X2.jpeg'; 
                    } elseif ($row['nama_produk'] == 'HC-SR04 SR04 ULTRASONIC DISTANCE MEASURING TRANSDUCER SENSOR MODULE') {
                        $nama_gambar = 'HC-SR04 SR04 ULTRASONIC DISTANCE MEASU.jpeg'; 
                    } elseif ($row['nama_produk'] == 'ESP 32') {
                        $nama_gambar = 'ESP32 DevKit V1.jpeg'; 
                    } else {
                        // Kalau ada produk baru lain, dia bakal nyari sesuai kolom foto di database
                        $nama_gambar = $row['foto']; 
                    }
                    ?>
                    
                    <!-- Kotak Pembungkus Gambar -->
                    <div style="background: rgba(255,255,255,0.05); height: 150px; display: flex; align-items: center; justify-content: center; border-radius: 6px; margin-bottom: 12px; overflow: hidden;">
                        <img src="img/<?php echo $nama_gambar; ?>" alt="<?php echo $row['nama_produk']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <!-- ============================================================= -->
                    
                    <h3 style="margin: 0 0 8px 0; font-size: 18px;"><?php echo $row['nama_produk']; ?></h3>
                    <p style="color: var(--accent); font-weight: bold; margin: 0 0 8px 0;">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
                    <p style="color: var(--muted); font-size: 14px; margin: 0 0 16px 0;"><?php echo $row['deskripsi']; ?></p>
                    
                    <a href="detail_product.php?id=<?php echo $row['id']; ?>" class="btn" style="display: block; text-align: center; font-size: 14px; text-decoration: none;">Beli Sekarang</a>
                </div>
            <?php endwhile; ?>
            
        </div>
    </main>
</body>
</html>