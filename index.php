<?php
require_once "includes/cek_login.php";
require_once "config/koneksi.php";

$judul_halaman = "Dashboard";
$halaman_aktif = "dashboard";

// Statistik ringkas
$total_produk    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM produk"))['jumlah'];
$total_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM pelanggan"))['jumlah'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM transaksi"))['jumlah'];

$pendapatan_bulan_ini = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT COALESCE(SUM(total_bayar),0) AS total FROM transaksi
     WHERE MONTH(tanggal_transaksi) = MONTH(CURDATE()) AND YEAR(tanggal_transaksi) = YEAR(CURDATE())"
))['total'];

$stok_menipis = mysqli_query($koneksi, "SELECT nama_produk, stok FROM produk WHERE stok <= 10 ORDER BY stok ASC LIMIT 5");

$transaksi_terbaru = mysqli_query($koneksi,
    "SELECT t.kode_transaksi, t.tanggal_transaksi, t.total_bayar, t.status_pembayaran, p.nama_pelanggan
     FROM transaksi t
     LEFT JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
     ORDER BY t.id_transaksi DESC LIMIT 5"
);

require_once "includes/header.php";
?>

<h1 class="text-2xl font-bold text-gray-800 mb-1">Dashboard</h1>
<p class="text-sm text-gray-400 mb-6">Selamat datang di Sistem Penjualan Rissa Beauty. Kelola produk, pelanggan, transaksi penjualan, dan laporan dengan mudah melalui satu dashboard yang praktis dan efisien.</p>

<!-- Kartu Statistik -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

  <div class="kartu-statistik bg-white rounded-xl p-5 shadow-sm">
    <p class="text-xs text-gray-400 mb-1">Total Produk</p>
    <p class="text-2xl font-bold text-pink-600"><?= (int)$total_produk ?></p>
  </div>

  <div class="kartu-statistik bg-white rounded-xl p-5 shadow-sm">
    <p class="text-xs text-gray-400 mb-1">Total Pelanggan</p>
    <p class="text-2xl font-bold text-pink-600"><?= (int)$total_pelanggan ?></p>
  </div>

  <div class="kartu-statistik bg-white rounded-xl p-5 shadow-sm">
    <p class="text-xs text-gray-400 mb-1">Total Transaksi</p>
    <p class="text-2xl font-bold text-pink-600"><?= (int)$total_transaksi ?></p>
  </div>

  <div class="rounded-xl p-5 shadow-sm bg-pink-600">
    <p class="text-xs text-pink-100 mb-1">Pendapatan Bulan Ini</p>
    <p class="text-2xl font-bold text-white">Rp <?= number_format($pendapatan_bulan_ini, 0, ',', '.') ?></p>
  </div>

</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  <!-- Transaksi Terbaru -->
  <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-pink-100">
    <div class="px-5 py-4 border-b border-pink-100">
      <h2 class="font-semibold text-gray-700">Transaksi Terbaru</h2>
    </div>
    <div class="overflow-x-auto">
      <table class="tabel-data w-full text-sm">
        <thead>
          <tr class="text-left text-gray-500">
            <th class="px-5 py-2">Kode</th>
            <th class="px-5 py-2">Pelanggan</th>
            <th class="px-5 py-2">Tanggal</th>
            <th class="px-5 py-2">Status</th>
            <th class="px-5 py-2 text-right">Total</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($transaksi_terbaru) > 0): ?>
            <?php while ($t = mysqli_fetch_assoc($transaksi_terbaru)): ?>
              <tr class="border-t border-pink-50">
                <td class="px-5 py-2 font-medium text-gray-700"><?= htmlspecialchars($t['kode_transaksi']) ?></td>
                <td class="px-5 py-2"><?= htmlspecialchars($t['nama_pelanggan'] ?? 'Umum') ?></td>
                <td class="px-5 py-2"><?= date('d-m-Y', strtotime($t['tanggal_transaksi'])) ?></td>
                <td class="px-5 py-2">
                  <span class="px-2 py-0.5 rounded-full text-xs <?= $t['status_pembayaran']=='Lunas' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' ?>">
                    <?= $t['status_pembayaran'] ?>
                  </span>
                </td>
                <td class="px-5 py-2 text-right">Rp <?= number_format($t['total_bayar'],0,',','.') ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="5" class="px-5 py-6 text-center text-gray-400">Belum ada transaksi</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Stok Menipis -->
  <div class="bg-white rounded-xl shadow-sm border border-pink-100">
    <div class="px-5 py-4 border-b border-pink-100">
      <h2 class="font-semibold text-gray-700">Stok Menipis</h2>
    </div>
    <ul class="divide-y divide-pink-50">
      <?php if (mysqli_num_rows($stok_menipis) > 0): ?>
        <?php while ($s = mysqli_fetch_assoc($stok_menipis)): ?>
          <li class="px-5 py-3 flex items-center justify-between text-sm">
            <span class="text-gray-600"><?= htmlspecialchars($s['nama_produk']) ?></span>
            <span class="font-semibold text-pink-600"><?= (int)$s['stok'] ?> pcs</span>
          </li>
        <?php endwhile; ?>
      <?php else: ?>
        <li class="px-5 py-6 text-center text-gray-400 text-sm">Stok produk aman</li>
      <?php endif; ?>
    </ul>
  </div>

</div>

<?php require_once "includes/footer.php"; ?>
