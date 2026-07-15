<?php
include 'koneksi.php';

// Cek apakah tombol simpan sudah diklik
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $foto = $_POST['foto'];
    $deskripsi = $_POST['deskripsi'];

    // Perintah untuk masukin data ke tabel products
    $query = "INSERT INTO products (nama_produk, harga, foto, deskripsi) VALUES ('$nama', '$harga', '$foto', '$deskripsi')";
    $simpan = mysqli_query($koneksi, $query);

    if ($simpan) {
        // Kalau berhasil, langsung alihkan ke halaman katalog biar kelihatan hasilnya
        header("Location: products.php");
        exit;
    } else {
        echo "<script>alert('Gagal menambah produk!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - VoltLab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="container" style="padding: 40px 0; max-width: 500px;">
        <h2>Tambah Produk Baru</h2>
        <a href="products.php" style="color: var(--accent); text-decoration: none; display: inline-block; margin-bottom: 20px;">← Kembali ke Katalog</a>
        
        <form action="" method="POST" style="background: var(--card); padding: 25px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1);">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Nama Produk</label>
                <input type="text" name="nama_produk" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #fff; color: #000;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Harga (Angka saja)</label>
                <input type="number" name="harga" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #fff; color: #000;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Nama File Foto (Misal: breadboard.jpg)</label>
                <input type="text" name="foto" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #fff; color: #000;">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px;">Deskripsi</label>
                <textarea name="deskripsi" rows="4" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #fff; color: #000;"></textarea>
            </div>
            <button type="submit" name="simpan" class="btn" style="width: 100%;">Simpan Produk</button>
        </form>
    </main>
</body>
</html>