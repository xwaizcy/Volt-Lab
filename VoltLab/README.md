# VoltLab - Toko Online Komponen Elektronik

Website responsif dan modern untuk VoltLab, toko online komponen elektronik dengan sistem manajemen admin.

## 📁 Struktur File

```
VoltLab/
├── index.html              # Halaman utama/home
├── products.html           # Halaman daftar produk
├── login.html              # Halaman login
├── register.html           # Halaman registrasi
├── dashboard.html          # Dashboard admin
├── data-product.html       # Manajemen data produk
├── data-category.html      # Manajemen data kategori
├── data-user.html          # Manajemen data user
├── settings.html           # Pengaturan sistem
├── assets/
│   ├── css/
│   │   └── style.css       # Stylesheet utama
│   ├── js/
│   │   └── main.js         # JavaScript utama
│   └── img/                # Folder untuk gambar
└── README.md               # File dokumentasi ini
```

## 🎨 Fitur Utama

### Frontend (Untuk Customer)
- **Halaman Home**: Tampilan modern dengan hero section, kategori populer, dan produk unggulan
- **Halaman Produk**: Daftar semua produk dengan filter kategori dan pencarian
- **Halaman Login/Register**: Form autentikasi untuk pengguna
- **Responsif**: Desain mobile-friendly yang bagus di semua perangkat

### Backend (Dashboard Admin)
- **Dashboard**: Statistik ringkas dan data produk terbaru
- **Manajemen Produk**: CRUD produk dengan modal form
- **Manajemen Kategori**: Atur kategori produk
- **Manajemen User**: Kelola akun pengguna
- **Pengaturan Sistem**: Konfigurasi website dan informasi sistem

## 🎨 Desain & Warna

- **Background**: Dark Blue (#071025)
- **Primary Accent**: Bright Blue (#2fb3ff)
- **Secondary Accent**: Green (#25d07c)
- **Card Background**: Dark Navy (#0e1830)
- **Text Color**: Light Blue (#e6f3ff)

## 🚀 Cara Menggunakan

### 1. Buka Website di Browser
- Buka file `index.html` di browser Anda
- Atau gunakan local server (lebih disarankan)

### 2. Akses Halaman Utama
- Homepage menampilkan kategori populer dan produk unggulan
- Gunakan navigasi untuk mengakses halaman lain

### 3. Login ke Admin Panel
- Klik tombol "Login" di header
- Username: `admin`
- Password: `admin123`

### 4. Kelola Data Admin Panel
- Dari dashboard, Anda bisa:
  - Melihat statistik
  - Mengelola produk
  - Mengelola kategori
  - Mengelola user
  - Mengatur sistem

## 📱 Halaman-Halaman

| Halaman | Tujuan | Akses |
|---------|--------|-------|
| index.html | Halaman utama | Public |
| products.html | Daftar produk | Public |
| login.html | Login pengguna | Public |
| register.html | Registrasi akun baru | Public |
| dashboard.html | Dashboard admin | Admin only |
| data-product.html | Manajemen produk | Admin only |
| data-category.html | Manajemen kategori | Admin only |
| data-user.html | Manajemen user | Admin only |
| settings.html | Pengaturan sistem | Admin only |

## 🎯 Fitur JavaScript

### Navbar Aktif
- Link navbar otomatis highlight sesuai halaman saat ini

### Search Functionality
- Pencarian real-time di halaman produk dan data management
- Filter berdasarkan kategori dan sortir

### Modal Form
- Form untuk tambah/edit produk, kategori, dan user
- Validasi form dasar

### Local Storage
- Simpan keranjang belanja di local storage browser

## 💾 Cara Menambah Produk (di Admin Panel)

1. Login ke dashboard
2. Klik "Data Produk"
3. Klik tombol "+ Tambah Produk"
4. Isi form:
   - Nama Produk
   - Kategori
   - Harga
   - Stok
   - Deskripsi
5. Klik "Simpan"

## 📊 Data Dummy

Website sudah dilengkapi dengan data dummy:
- **Produk**: Arduino, ESP32, Sensor, Module, Komponen, Power Supply
- **Kategori**: Arduino, Module, Sensor, Komponen, Power, Display, Alat
- **User**: Admin dan beberapa customer sample

## 🔧 Customization

### Ubah Warna
Edit file `assets/css/style.css`, ubah variable CSS di bagian `:root`:
```css
:root {
    --bg: #071025;
    --card: #0e1830;
    --accent: #2fb3ff;
    --accent-2: #25d07c;
    /* ... */
}
```

### Ubah Konten
- Edit text langsung di file HTML
- Ubah nama perusahaan, alamat, kontak di footer

### Tambah Produk Baru
- Edit file HTML dan tambahkan card baru
- Atau gunakan admin panel (data disimpan di localStorage)

## 📞 Kontak

- Email: info@voltlab.id
- WhatsApp: +62 812-3456-7890
- Alamat: Jl. Teknologi No. 123, Kota

## ⚙️ Tech Stack

- **HTML5**: Struktur halaman
- **CSS3**: Styling dan responsive design
- **JavaScript**: Interaktivitas dan validasi
- **Local Storage**: Penyimpanan data client-side

## 📝 Catatan

- Data admin disimpan di Local Storage browser (reload page untuk lihat perubahan)
- Untuk production, integrasikan dengan backend/database
- Gunakan HTTPS untuk production
- Tambahkan email verification untuk registration

## 🤝 Kontribusi

Website ini dibuat sebagai project pembelajaran. Silakan modifikasi sesuai kebutuhan Anda.

---

**Dibuat dengan ❤️ untuk VoltLab**
