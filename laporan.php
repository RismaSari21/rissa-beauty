<?php
require_once "includes/cek_login.php";
require_once "config/koneksi.php";

$judul_halaman = "Laporan Penjualan";
$halaman_aktif = "laporan";

$tanggal_awal  = $_GET['dari'] ?? date('Y-m-01');
$tanggal_akhir = $_GET['sampai'] ?? date('Y-m-d');

$tanggal_awal_aman  = mysqli_real_escape_string($koneksi, $tanggal_awal);
$tanggal_akhir_aman = mysqli_real_escape_string($koneksi, $tanggal_akhir);

$sql = "SELECT t.*, p.nama_pelanggan FROM transaksi t
        LEFT JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
        WHERE t.tanggal_transaksi BETWEEN '$tanggal_awal_aman' AND '$tanggal_akhir_aman'
        ORDER BY t.tanggal_transaksi ASC, t.id_transaksi ASC";
$hasil_laporan = mysqli_query($koneksi, $sql);

$total_pendapatan   = 0;
$total_transaksi    = 0;
$baris_laporan      = [];
while ($row = mysqli_fetch_assoc($hasil_laporan)) {
    $baris_laporan[] = $row;
    $total_pendapatan += $row['total_bayar'];
    $total_transaksi++;
}

// Produk terlaris pada periode yang dipilih
$sql_terlaris = "SELECT pr.nama_produk, SUM(dt.jumlah) AS total_terjual
                 FROM detail_transaksi dt
                 JOIN transaksi t ON t.id_transaksi = dt.id_transaksi
                 JOIN produk pr ON pr.id_produk = dt.id_produk
                 WHERE t.tanggal_transaksi BETWEEN '$tanggal_awal_aman' AND '$tanggal_akhir_aman'
                 GROUP BY dt.id_produk
                 ORDER BY total_terjual DESC
                 LIMIT 5";
$produk_terlaris = mysqli_query($koneksi, $sql_terlaris);

require_once "includes/header.php";
?>

<div class="mb-6">
  <h1 class="text-2xl font-bold text-gray-800">Laporan Penjualan</h1>
  <p class="text-sm text-gray-400">Ringkasan transaksi berdasarkan periode</p>
</div>

<!-- Filter Tanggal -->
<form method="GET" action="laporan.php" class="bg-white rounded-xl border border-pink-100 shadow-sm p-4 mb-6 flex flex-wrap items-end gap-4">
  <div>
    <label class="block text-xs font-medium text-gray-500 mb-1">Dari Tanggal</label>
    <input type="date" name="dari" value="<?= htmlspecialchars($tanggal_awal) ?>"
           class="border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
  </div>
  <div>
    <label class="block text-xs font-medium text-gray-500 mb-1">Sampai Tanggal</label>
    <input type="date" name="sampai" value="<?= htmlspecialchars($tanggal_akhir) ?>"
           class="border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
  </div>
  <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-5 py-2 rounded-md">Tampilkan</button>
  <button type="button" onclick="window.print()" class="ml-auto text-sm font-semibold text-pink-600 border border-pink-200 px-4 py-2 rounded-md hover:bg-pink-50">Cetak</button>
</form>

<!-- Ringkasan -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
  <div class="kartu-statistik bg-white rounded-xl p-5 shadow-sm">
    <p class="text-xs text-gray-400 mb-1">Jumlah Transaksi</p>
    <p class="text-2xl font-bold text-pink-600"><?= $total_transaksi ?></p>
  </div>
  <div class="rounded-xl p-5 shadow-sm bg-pink-600">
    <p class="text-xs text-pink-100 mb-1">Total Pendapatan</p>
    <p class="text-2xl font-bold text-white">Rp <?= number_format($total_pendapatan,0,',','.') ?></p>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  <!-- Tabel Laporan -->
  <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-pink-100 overflow-x-auto">
    <div class="px-5 py-4 border-b border-pink-100">
      <h2 class="font-semibold text-gray-700">Rincian Transaksi</h2>
    </div>
    <table class="tabel-data w-full text-sm">
      <thead>
        <tr class="text-left text-gray-500">
          <th class="px-4 py-3">Kode</th>
          <th class="px-4 py-3">Pelanggan</th>
          <th class="px-4 py-3">Tanggal</th>
          <th class="px-4 py-3">Status</th>
          <th class="px-4 py-3 text-right">Total</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($baris_laporan) > 0): ?>
          <?php foreach ($baris_laporan as $t): ?>
            <tr class="border-t border-pink-50">
              <td class="px-4 py-3 font-medium text-gray-700"><?= htmlspecialchars($t['kode_transaksi']) ?></td>
              <td class="px-4 py-3"><?= htmlspecialchars($t['nama_pelanggan'] ?? 'Umum') ?></td>
              <td class="px-4 py-3"><?= date('d-m-Y', strtotime($t['tanggal_transaksi'])) ?></td>
              <td class="px-4 py-3"><?= htmlspecialchars($t['status_pembayaran']) ?></td>
              <td class="px-4 py-3 text-right">Rp <?= number_format($t['total_bayar'],0,',','.') ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Tidak ada transaksi pada periode ini</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Produk Terlaris -->
  <div class="bg-white rounded-xl shadow-sm border border-pink-100">
    <div class="px-5 py-4 border-b border-pink-100">
      <h2 class="font-semibold text-gray-700">Produk Terlaris</h2>
    </div>
    <ul class="divide-y divide-pink-50">
      <?php if (mysqli_num_rows($produk_terlaris) > 0): ?>
        <?php while ($pt = mysqli_fetch_assoc($produk_terlaris)): ?>
          <li class="px-5 py-3 flex items-center justify-between text-sm">
            <span class="text-gray-600"><?= htmlspecialchars($pt['nama_produk']) ?></span>
            <span class="font-semibold text-pink-600"><?= (int)$pt['total_terjual'] ?> terjual</span>
          </li>
        <?php endwhile; ?>
      <?php else: ?>
        <li class="px-5 py-6 text-center text-gray-400 text-sm">Belum ada penjualan</li>
      <?php endif; ?>
    </ul>
  </div>

</div>

<?php require_once "includes/footer.php"; ?>
