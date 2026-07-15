<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoltLab - Toko Elektronik DIY</title>
    <!-- Memanggil file CSS bawaan projek lo -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- 1. BAGIAN NAVBAR (NAVIGASI ATAS) -->
    <header class="container" style="display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-bottom: 1px solid #333;">
        <h2>VOLTLAB⚡</h2>
        <nav>
            <a href="index.php" style="margin-right: 15px; color: #fff; text-decoration: none;">Home</a>
            <a href="products.php" style="color: #fff; text-decoration: none;">Products</a>
        </nav>
        <div>
            <!-- Cek status login pengguna -->
            <?php if (isset($_SESSION['status']) && $_SESSION['status'] == "login") : ?>
                <span>Halo, <b><?php echo $_SESSION['username']; ?></b></span>
                <a href="logout.php" class="btn" style="margin-left: 10px;">Logout</a>
            <?php else : ?>
                <a href="login.php" style="margin-right: 15px; color: #fff; text-decoration: none;">Login</a>
                <a href="register.php" class="btn">Register</a>
            <?php endif; ?>
        </div>
    </header>

    <!-- 2. BAGIAN HERO (KONTEN UTAMA HOME) -->
    <main class="container" style="display: flex; align-items: center; gap: 40px; padding: 80px 0;">
        <!-- Sisi Kiri: Teks Ajakan -->
        <div style="flex: 1;">
            <h1 style="font-size: 42px; margin-bottom: 15px; line-height: 1.2;">Build Your Next Innovation</h1>
            <p style="color: #888; margin-bottom: 30px; font-size: 16px;">Tempat terbaik buat nyari komponen elektronik, mikrokontroler, dan alat DIY berkualitas.</p>
            <a href="products.php" class="btn" style="padding: 12px 24px; font-size: 16px; text-decoration: none;">Lihat Semua Produk</a>
        </div>
        
        <!-- Sisi Kanan: Gambar Biar Web Gak Polos -->
        <div style="flex: 1; text-align: center;">
            <img src="https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=500&auto=format&fit=crop&q=60" alt="VoltLab Hero" style="width: 100%; max-width: 400px; border-radius: 12px; box-shadow: 0 10px 20px rgba(0,0,0,0.3);">
        </div>
    </main>

    <!-- 3. BAGIAN FOOTER (TAMPILAN PALING BAWAH) -->
    <footer style="background: #0f172a; color: #fff; padding: 50px 0 20px 0; border-top: 1px solid #333; font-size: 14px; margin-top: 40px;">
        <div class="container" style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 30px; padding-bottom: 30px; border-bottom: 1px solid rgba(255,255,255,0.1);">
            
            <!-- Kolom Info Brand -->
            <div style="flex: 1; min-width: 250px;">
                <h3 style="margin-bottom: 15px; color: #2563EB;">VOLTLAB⚡</h3>
                <p style="color: #94a3b8; line-height: 1.6;">Menyediakan berbagai komponen elektronik DIY untuk membantu merealisasikan ide, proyek robotik, hingga sistem IoT Anda.</p>
            </div>

            <!-- Kolom Navigasi Cepat -->
            <div style="flex: 1; min-width: 150px;">
                <h4 style="margin-bottom: 15px; text-transform: uppercase; letter-spacing: 1px; color: #fff;">Menu</h4>
                <ul style="list-style: none; padding: 0; margin: 0; line-height: 2;">
                    <li><a href="index.php" style="color: #94a3b8; text-decoration: none;">Tentang Kami</a></li>
                    <li><a href="products.php" style="color: #94a3b8; text-decoration: none;">Semua Produk</a></li>
                  
                </ul>
            </div>

            <!-- Kolom Kontak Hubung -->
            <div style="flex: 1; min-width: 200px;">
                <h4 style="margin-bottom: 15px; text-transform: uppercase; letter-spacing: 1px; color: #fff;">Kontak</h4>
                <ul style="list-style: none; padding: 0; margin: 0; line-height: 2; color: #94a3b8;">
                    <li>📧 info@voltlab.com</li>
                    <li>📞 0823-8181-4249 </li>
                    <li>📍 Payung Sekaki, Labuh baru barat, Pekanbaru</li>
                </ul>
            </div>
            
        </div>

        <!-- Hak Cipta Singkat -->
        <div class="container" style="padding-top: 20px; text-align: center; color: #64748b; font-size: 12px;">
            <p>&copy; 2026 VoltLab. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>