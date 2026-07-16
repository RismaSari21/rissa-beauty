# Rissa Beauty — Sistem Penjualan Skincare

Aplikasi dashboard penjualan skincare berbasis **PHP Native + MySQL + Tailwind CSS**.

## Teknologi
- PHP Native (mysqli, prepared statement)
- Tailwind CSS (CDN)
- MySQL / phpMyAdmin (XAMPP)
- JavaScript vanilla (toggle sidebar mobile & form transaksi dinamis)

## Struktur Menu
- Dashboard — ringkasan statistik & transaksi terbaru
- Produk (CRUD)
- Pelanggan (CRUD)
- Transaksi Penjualan (CRUD, termasuk detail item & potong/kembalikan stok otomatis)
- Laporan Penjualan (filter periode, produk terlaris, cetak)
- Login / Logout

## Cara Instalasi (XAMPP)
1. Copy folder `rissa-beauty` ke dalam `htdocs` (mis. `C:\xampp\htdocs\rissa-beauty`).
2. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Buat database baru atau langsung import file `database/rissa_beauty.sql` (database `rissa_beauty` akan otomatis dibuat oleh file SQL tersebut).
5. Cek pengaturan koneksi di `config/koneksi.php` jika username/password MySQL kamu berbeda dari default XAMPP (`root` tanpa password).
6. Akses aplikasi melalui browser: `http://localhost/rissa-beauty/login.php`

## Akun Default
- Nama Pengguna: `admin`
- Kata Sandi: `admin123`

## Catatan Desain
- Warna utama: pink (2 corak — pink tua & pink muda) dipadukan dengan putih.
- Tampilan desktop & tablet menggunakan menu navigasi horizontal (bukan sidebar).
- Tampilan mobile menggunakan sidebar tersembunyi yang dapat dibuka/tutup dengan menekan ikon menu (toggle).
