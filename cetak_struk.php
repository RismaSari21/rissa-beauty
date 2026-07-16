<?php
require_once "includes/cek_login.php";
require_once "config/koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi,
    "SELECT t.*, p.nama_pelanggan FROM transaksi t LEFT JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan WHERE t.id_transaksi = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$transaksi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$transaksi) {
    die("Transaksi tidak ditemukan.");
}

$hasil_detail = mysqli_query($koneksi,
    "SELECT dt.*, p.nama_produk FROM detail_transaksi dt LEFT JOIN produk p ON p.id_produk = dt.id_produk WHERE dt.id_transaksi = $id ORDER BY dt.id_detail ASC");
$item_struk = [];
$total_item = 0;
while ($row = mysqli_fetch_assoc($hasil_detail)) {
    $item_struk[] = $row;
    $total_item += $row['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Struk <?= htmlspecialchars($transaksi['kode_transaksi']) ?> - Rissa Beauty</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
    @media print {
        .tidak-print { display: none !important; }
        body { background: white !important; }
        #kertasStruk { box-shadow: none !important; border: none !important; }
    }
    #kertasStruk { font-family: 'Courier New', Courier, monospace; }
</style>
</head>
<body class="bg-pink-50 min-h-screen py-8 px-4">

  <div class="max-w-xs mx-auto mb-4 flex gap-2 tidak-print">
    <button onclick="window.print()" class="flex-1 bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold py-2 rounded-md">
      Cetak Struk
    </button>
    <a href="transaksi.php" class="flex-1 text-center border border-pink-200 text-pink-600 text-sm font-semibold py-2 rounded-md hover:bg-pink-50">
      Kembali
    </a>
  </div>

  <div id="kertasStruk" class="max-w-xs mx-auto bg-white shadow-lg border border-pink-100 rounded-md p-5 text-sm text-gray-700">

    <div class="text-center mb-3">
      <img src="assets/img/logopink.png" alt="Logo Rissa Beauty" class="h-12 w-12 mx-auto mb-1 rounded-full">
      <p class="font-bold text-base tracking-wide">RISSA BEAUTY</p>
      <p class="text-xs text-gray-500">Jl. Contoh Alamat No. 123, Soreang</p>
      <p class="text-xs text-gray-500">Telp: 0812-0000-0000</p>
    </div>

    <div class="border-t border-dashed border-gray-400 my-2"></div>

    <div class="text-xs space-y-0.5 mb-2">
      <div class="flex justify-between"><span>No. Struk</span><span><?= htmlspecialchars($transaksi['kode_transaksi']) ?></span></div>
      <div class="flex justify-between"><span>Tanggal</span><span><?= date('d-m-Y', strtotime($transaksi['tanggal_transaksi'])) ?></span></div>
      <div class="flex justify-between"><span>Pelanggan</span><span><?= htmlspecialchars($transaksi['nama_pelanggan'] ?? 'Umum') ?></span></div>
      <div class="flex justify-between"><span>Kasir</span><span><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? '-') ?></span></div>
    </div>

    <div class="border-t border-dashed border-gray-400 my-2"></div>

    <div class="space-y-2 mb-2">
      <?php foreach ($item_struk as $item): ?>
        <div>
          <div class="flex justify-between">
            <span><?= htmlspecialchars($item['nama_produk'] ?? 'Produk dihapus') ?></span>
          </div>
          <div class="flex justify-between text-xs text-gray-500">
            <span><?= (int)$item['jumlah'] ?> x <?= number_format($item['harga_satuan'],0,',','.') ?></span>
            <span><?= number_format($item['subtotal'],0,',','.') ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="border-t border-dashed border-gray-400 my-2"></div>

    <div class="text-xs space-y-0.5 mb-2">
      <div class="flex justify-between"><span>Total Item</span><span><?= $total_item ?></span></div>
      <div class="flex justify-between font-bold text-sm text-pink-600 pt-1">
        <span>TOTAL</span><span>Rp <?= number_format($transaksi['total_bayar'],0,',','.') ?></span>
      </div>
      <div class="flex justify-between pt-1"><span>Status</span><span><?= htmlspecialchars($transaksi['status_pembayaran']) ?></span></div>
    </div>

    <div class="border-t border-dashed border-gray-400 my-2"></div>

    <p class="text-center text-xs text-gray-500 mt-3">Terima kasih telah berbelanja di<br>Rissa Beauty :)</p>

  </div>

</body>
</html>
