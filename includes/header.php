<?php
$halaman_aktif = $halaman_aktif ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($judul_halaman) ? $judul_halaman . ' - Rissa Beauty' : 'Rissa Beauty' ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/gaya.css">
</head>
<body class="bg-white text-gray-700">

<!-- ======================= NAVBAR ATAS ======================= -->
<header class="bg-pink-600 sticky top-0 z-40 shadow">
  <div class="max-w-7xl mx-auto px-4">
    <div class="flex items-center justify-between h-16">

      <!-- Brand -->
      <div class="flex items-center gap-2">
        <button id="tombolMenu" class="md:hidden text-white p-2 -ml-2 rounded hover:bg-pink-500">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
        <img src="assets/img/logo.png" alt="Logo Rissa Beauty" class="h-9 w-9 rounded-full">
        <span class="text-white font-bold text-lg tracking-wide">Rissa Beauty</span>
      </div>

      <!-- Menu Desktop / Tablet (bukan sidebar) -->
      <nav class="hidden md:flex items-center gap-1">
        <a href="index.php" class="px-3 py-2 rounded-md text-sm font-medium <?= $halaman_aktif=='dashboard' ? 'bg-pink-50 text-pink-700' : 'text-white hover:bg-pink-500' ?>">Dashboard</a>
        <a href="produk.php" class="px-3 py-2 rounded-md text-sm font-medium <?= $halaman_aktif=='produk' ? 'bg-pink-50 text-pink-700' : 'text-white hover:bg-pink-500' ?>">Produk</a>
        <a href="pelanggan.php" class="px-3 py-2 rounded-md text-sm font-medium <?= $halaman_aktif=='pelanggan' ? 'bg-pink-50 text-pink-700' : 'text-white hover:bg-pink-500' ?>">Pelanggan</a>
        <a href="transaksi.php" class="px-3 py-2 rounded-md text-sm font-medium <?= $halaman_aktif=='transaksi' ? 'bg-pink-50 text-pink-700' : 'text-white hover:bg-pink-500' ?>">Transaksi Penjualan</a>
        <a href="laporan.php" class="px-3 py-2 rounded-md text-sm font-medium <?= $halaman_aktif=='laporan' ? 'bg-pink-50 text-pink-700' : 'text-white hover:bg-pink-500' ?>">Laporan</a>
      </nav>

      <!-- Info pengguna -->
      <div class="hidden md:flex items-center gap-3">
        <span class="text-white text-sm">Halo, <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Pengguna') ?></span>
        <a href="logout.php" class="bg-white text-pink-600 text-sm font-semibold px-3 py-1.5 rounded-md hover:bg-pink-50">Logout</a>
      </div>
    </div>
  </div>
</header>

<!-- ======================= SIDEBAR MOBILE (tersembunyi, toggle klik) ======================= -->
<div id="overlayMenu" class="fixed inset-0 bg-black/40 z-40 hidden md:hidden"></div>
<aside id="sidebarMobile" class="fixed top-0 left-0 h-full w-64 bg-white z-50 shadow-xl -translate-x-full transition-transform duration-300 md:hidden">
  <div class="bg-pink-600 h-16 flex items-center justify-between px-4">
    <span class="text-white font-bold flex items-center gap-2">
      <img src="assets/img/logo.png" alt="Logo Rissa Beauty" class="h-8 w-8 rounded-full">
      Rissa Beauty
    </span>
    <button id="tombolTutup" class="text-white p-1">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
      </svg>
    </button>
  </div>
  <nav class="flex flex-col p-3 gap-1">
    <a href="index.php" class="px-3 py-2 rounded-md text-sm font-medium <?= $halaman_aktif=='dashboard' ? 'bg-pink-100 text-pink-700' : 'text-gray-700 hover:bg-pink-50' ?>">Dashboard</a>
    <a href="produk.php" class="px-3 py-2 rounded-md text-sm font-medium <?= $halaman_aktif=='produk' ? 'bg-pink-100 text-pink-700' : 'text-gray-700 hover:bg-pink-50' ?>">Produk</a>
    <a href="pelanggan.php" class="px-3 py-2 rounded-md text-sm font-medium <?= $halaman_aktif=='pelanggan' ? 'bg-pink-100 text-pink-700' : 'text-gray-700 hover:bg-pink-50' ?>">Pelanggan</a>
    <a href="transaksi.php" class="px-3 py-2 rounded-md text-sm font-medium <?= $halaman_aktif=='transaksi' ? 'bg-pink-100 text-pink-700' : 'text-gray-700 hover:bg-pink-50' ?>">Transaksi Penjualan</a>
    <a href="laporan.php" class="px-3 py-2 rounded-md text-sm font-medium <?= $halaman_aktif=='laporan' ? 'bg-pink-100 text-pink-700' : 'text-gray-700 hover:bg-pink-50' ?>">Laporan</a>
    <hr class="my-2 border-pink-100">
    <span class="px-3 text-xs text-gray-400">Masuk sebagai <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Pengguna') ?></span>
    <a href="logout.php" class="px-3 py-2 rounded-md text-sm font-medium text-pink-600 hover:bg-pink-50">Logout</a>
  </nav>
</aside>

<main class="max-w-7xl mx-auto px-4 py-6">
