<?php
// 1. Ambil session yang lagi aktif sekarang
session_start();

// 2. Hapus semua data di dalam session
session_unset();

// 3. Hancurkan session-nya sampai gak bersisa
session_destroy();

// 4. Lempar user balik ke halaman login
echo "<script>alert('Lo berhasil logout, bro! Sampai jumpa lagi.'); window.location='login.php';</script>";
?>