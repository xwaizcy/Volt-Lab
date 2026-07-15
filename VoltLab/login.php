<?php
// 1. Wajib jalankan session_start() di paling atas buat mengaktifkan fitur "gelang virtual"
session_start();

// 2. Panggil jembatan database
include 'koneksi.php';

// 3. Cek apakah user klik tombol login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 4. Cari di tabel users, apakah ada username dan password yang cocok
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $eksekusi = mysqli_query($koneksi, $query);

    // 5. Hitung berapa jumlah data yang cocok
    $cek_data = mysqli_num_rows($eksekusi);

    if ($cek_data > 0) {
        // Kalau cocok (lebih dari 0), ambil data user tersebut
        $data = mysqli_fetch_assoc($eksekusi);

        // Kasih gelang virtual (simpan data login ke session)
        $_SESSION['username'] = $data['username'];
        $_SESSION['role']     = $data['role'];
        $_SESSION['status']   = "login";

        echo "<script>alert('Login sukses! Selamat datang, bro.'); window.location='index.php';</script>";
    } else {
        // Kalau gak ada yang cocok
        echo "<script>alert('Username atau password salah, nih. Coba cek lagi!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - VoltLab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="container">
        <a href="index.php" class="brand">
            <div class="logo">⚡</div>
            <div>
                <h1>VOLT<span style="color:var(--accent)">LAB</span></h1>
            </div>
        </a>
    </header>

    <!-- Login Section -->
    <section class="container" style="display: flex; justify-content: center; align-items: center; min-height: 60vh;">
        <div style="width: 100%; max-width: 400px; background: var(--card); padding: 32px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
            <h2 style="text-align: center; margin-bottom: 24px;">Login</h2>
            
            <form action="" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="Masukkan username">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Masukkan password">
                </div>

                <button type="submit" name="login" class="btn" style="width: 100%; margin-top: 10px;">Login</button>
            </form>

            <p style="text-align: center; margin-top: 16px; color: var(--muted); font-size: 14px;">
                Belum punya akun? <a href="register.php" style="color: var(--accent); text-decoration: none;">Daftar di sini</a>
            </p>
        </div>
    </section>
</body>
</html>