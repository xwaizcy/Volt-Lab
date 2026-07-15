<?php
// 1. Panggil jembatan database
include 'koneksi.php';

// 2. Cek apakah user udah klik tombol daftar/submit di form
if (isset($_POST['register'])) {
    
    // 3. Ambil data yang diketik user di form (disesuaikan dengan atribut name di HTML)
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role     = 'customer'; // Default pembeli

    // 4. Perintah SQL buat masukin data ke tabel users
    $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    
    // 5. Jalankan perintahnya ke database
    $simpan = mysqli_query($koneksi, $query);

    // 6. Cek berhasil atau gagal
    if ($simpan) {
        echo "<script>alert('Registrasi berhasil, bro! Silakan login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Duh gagal daftar nih, coba cek lagi.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - VoltLab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="container">
        <a href="index.php" class="brand">
            <div class="logo">⚡</div>
            <div>
                <h1>VOLT<span style="color:var(--accent)">LAB</span></h1>
                <div style="font-size: 11px; color: var(--muted); margin-top: 2px;">Build. Innovate. Automate.</div>
            </div>
        </a>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
            </ul>
        </nav>
        <div class="nav-actions">
            <a href="login.php" class="btn btn-secondary">Login</a>
            <a href="register.php" class="btn">Register</a>
        </div>
    </header>

    <!-- Register Section -->
    <section class="container" style="display: flex; justify-content: center; align-items: center; min-height: 70vh; padding: 40px 0;">
        <div style="width: 100%; max-width: 450px;">
            <div style="background: var(--card); padding: 32px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                <h2 style="text-align: center; margin: 0 0 32px;">Create Account</h2>
                
                <!-- DI SINI PERUBAHANNYA: Menggunakan method POST menuju file ini sendiri -->
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required placeholder="Masukkan username">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="Masukkan password">
                    </div>

                    <div class="form-group form-checkbox" style="margin-bottom: 20px;">
                        <input type="checkbox" id="agree" required>
                        <label for="agree" style="margin: 0; font-size: 14px;">Saya setuju dengan <a href="#" style="color: var(--accent);">Syarat & Ketentuan</a></label>
                    </div>

                    <!-- Tombol dikasih name="register" biar memicu kode PHP di atas -->
                    <button type="submit" name="register" class="btn" style="width: 100%; margin-bottom: 12px;">Register</button>
                </form>

                <p style="text-align: center; color: var(--muted); margin: 16px 0;">
                    Sudah punya akun? <a href="login.php" style="color: var(--accent); text-decoration: none;">Login di sini</a>
                </p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="container" style="margin-top: 60px;">
        <div class="footer-bottom">
            <p>&copy; 2026 VoltLab. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>