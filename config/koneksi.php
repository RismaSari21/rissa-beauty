<?php
// Konfigurasi koneksi ke basis data MySQL (XAMPP / phpMyAdmin)
$host_db  = "localhost";
$user_db  = "root";
$pass_db  = "";
$nama_db  = "rissa_beauty";

$koneksi = mysqli_connect($host_db, $user_db, $pass_db, $nama_db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");
