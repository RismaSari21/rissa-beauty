<?php
require_once "includes/cek_login.php";
require_once "config/koneksi.php";

$judul_halaman = "Produk";
$halaman_aktif = "produk";
$aksi = $_GET['aksi'] ?? 'list';
$pesan = "";

// Ambil daftar kategori untuk dropdown
$daftar_kategori = mysqli_query($koneksi, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori");

// ================= SIMPAN (TAMBAH / EDIT) =================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_produk'])) {
    $id_produk    = $_POST['id_produk'] ?? '';
    $kode_produk  = trim($_POST['kode_produk']);
    $nama_produk  = trim($_POST['nama_produk']);
    $id_kategori  = $_POST['id_kategori'] ?: null;
    $harga_beli   = (float) str_replace(['.', ','], ['', '.'], $_POST['harga_beli']);
    $harga_jual   = (float) str_replace(['.', ','], ['', '.'], $_POST['harga_jual']);
    $stok         = (int) $_POST['stok'];
    $deskripsi    = trim($_POST['deskripsi']);

    if ($kode_produk === '' || $nama_produk === '') {
        $pesan = "Kode produk dan nama produk wajib diisi.";
    } else {
        if ($id_produk === '') {
            // Tambah data baru
            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO produk (kode_produk, nama_produk, id_kategori, harga_beli, harga_jual, stok, deskripsi)
                 VALUES (?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssiddis", $kode_produk, $nama_produk, $id_kategori, $harga_beli, $harga_jual, $stok, $deskripsi);
        } else {
            // Perbarui data
            $stmt = mysqli_prepare($koneksi,
                "UPDATE produk SET kode_produk=?, nama_produk=?, id_kategori=?, harga_beli=?, harga_jual=?, stok=?, deskripsi=? WHERE id_produk=?");
            mysqli_stmt_bind_param($stmt, "ssiddisi", $kode_produk, $nama_produk, $id_kategori, $harga_beli, $harga_jual, $stok, $deskripsi, $id_produk);
        }

        if (mysqli_stmt_execute($stmt)) {
            header("Location: produk.php?status=berhasil");
            exit;
        } else {
            $pesan = "Kode produk sudah digunakan, silakan gunakan kode lain.";
        }
    }
}

// ================= HAPUS =================
if ($aksi === 'hapus' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM produk WHERE id_produk = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: produk.php?status=terhapus");
    exit;
}

// ================= AMBIL DATA UNTUK FORM EDIT =================
$data_edit = null;
if ($aksi === 'edit' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM produk WHERE id_produk = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $data_edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// ================= PENCARIAN + DAFTAR PRODUK =================
$kata_kunci = trim($_GET['cari'] ?? '');
$sql_list = "SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON k.id_kategori = p.id_kategori";
if ($kata_kunci !== '') {
    $kata_aman = mysqli_real_escape_string($koneksi, $kata_kunci);
    $sql_list .= " WHERE p.nama_produk LIKE '%$kata_aman%' OR p.kode_produk LIKE '%$kata_aman%'";
}
$sql_list .= " ORDER BY p.id_produk DESC";
$daftar_produk = mysqli_query($koneksi, $sql_list);

require_once "includes/header.php";
?>

<div class="flex items-center justify-between mb-6 flex-wrap gap-3">
  <div>
    <h1 class="text-2xl font-bold text-gray-800">Produk</h1>
    <p class="text-sm text-gray-400">Kelola data produk skincare</p>
  </div>
  <?php if ($aksi === 'list'): ?>
    <a href="produk.php?aksi=tambah" class="bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-4 py-2 rounded-md">
      + Tambah Produk
    </a>
  <?php else: ?>
    <a href="produk.php" class="text-pink-600 text-sm font-semibold hover:underline">&larr; Kembali ke Daftar</a>
  <?php endif; ?>
</div>

<?php if (isset($_GET['status']) && $_GET['status'] === 'berhasil'): ?>
  <div class="mb-4 text-sm bg-green-50 text-green-700 border border-green-200 rounded-md px-4 py-2">Data produk berhasil disimpan.</div>
<?php elseif (isset($_GET['status']) && $_GET['status'] === 'terhapus'): ?>
  <div class="mb-4 text-sm bg-green-50 text-green-700 border border-green-200 rounded-md px-4 py-2">Data produk berhasil dihapus.</div>
<?php endif; ?>

<?php if ($pesan): ?>
  <div class="mb-4 text-sm bg-pink-50 text-pink-700 border border-pink-200 rounded-md px-4 py-2"><?= htmlspecialchars($pesan) ?></div>
<?php endif; ?>

<?php if ($aksi === 'tambah' || $aksi === 'edit'): ?>

  <!-- ==================== FORM TAMBAH / EDIT ==================== -->
  <div class="bg-white rounded-xl shadow-sm border border-pink-100 p-6 max-w-2xl">
    <form method="POST" action="produk.php" class="space-y-4">
      <input type="hidden" name="id_produk" value="<?= htmlspecialchars($data_edit['id_produk'] ?? '') ?>">

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-600 mb-1">Kode Produk</label>
          <input type="text" name="kode_produk" required
                 value="<?= htmlspecialchars($data_edit['kode_produk'] ?? '') ?>"
                 class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-600 mb-1">Kategori</label>
          <select name="id_kategori" class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
            <option value="">- Pilih Kategori -</option>
            <?php mysqli_data_seek($daftar_kategori, 0); while ($k = mysqli_fetch_assoc($daftar_kategori)): ?>
              <option value="<?= $k['id_kategori'] ?>" <?= (isset($data_edit['id_kategori']) && $data_edit['id_kategori']==$k['id_kategori']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($k['nama_kategori']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">Nama Produk</label>
        <input type="text" name="nama_produk" required
               value="<?= htmlspecialchars($data_edit['nama_produk'] ?? '') ?>"
               class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-600 mb-1">Harga Beli</label>
          <input type="number" step="0.01" name="harga_beli" required
                 value="<?= htmlspecialchars($data_edit['harga_beli'] ?? '0') ?>"
                 class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-600 mb-1">Harga Jual</label>
          <input type="number" step="0.01" name="harga_jual" required
                 value="<?= htmlspecialchars($data_edit['harga_jual'] ?? '0') ?>"
                 class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-600 mb-1">Stok</label>
          <input type="number" name="stok" required
                 value="<?= htmlspecialchars($data_edit['stok'] ?? '0') ?>"
                 class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">Deskripsi</label>
        <textarea name="deskripsi" rows="3"
                  class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none"><?= htmlspecialchars($data_edit['deskripsi'] ?? '') ?></textarea>
      </div>

      <div class="flex gap-3 pt-2">
        <button type="submit" name="simpan_produk"
                class="bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-5 py-2 rounded-md">
          Simpan
        </button>
        <a href="produk.php" class="text-sm font-semibold text-gray-500 px-5 py-2 rounded-md hover:bg-gray-100">Batal</a>
      </div>
    </form>
  </div>

<?php else: ?>

  <!-- ==================== PENCARIAN + TABEL DAFTAR PRODUK ==================== -->
  <form method="GET" action="produk.php" class="mb-4 max-w-sm">
    <input type="text" name="cari" placeholder="Cari nama atau kode produk..." value="<?= htmlspecialchars($kata_kunci) ?>"
           class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
  </form>

  <div class="bg-white rounded-xl shadow-sm border border-pink-100 overflow-x-auto">
    <table class="tabel-data w-full text-sm">
      <thead>
        <tr class="text-left text-gray-500">
          <th class="px-4 py-3">Kode</th>
          <th class="px-4 py-3">Nama Produk</th>
          <th class="px-4 py-3">Kategori</th>
          <th class="px-4 py-3 text-right">Harga Jual</th>
          <th class="px-4 py-3 text-center">Stok</th>
          <th class="px-4 py-3 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($daftar_produk) > 0): ?>
          <?php while ($p = mysqli_fetch_assoc($daftar_produk)): ?>
            <tr class="border-t border-pink-50">
              <td class="px-4 py-3 font-medium text-gray-700"><?= htmlspecialchars($p['kode_produk']) ?></td>
              <td class="px-4 py-3"><?= htmlspecialchars($p['nama_produk']) ?></td>
              <td class="px-4 py-3"><?= htmlspecialchars($p['nama_kategori'] ?? '-') ?></td>
              <td class="px-4 py-3 text-right">Rp <?= number_format($p['harga_jual'],0,',','.') ?></td>
              <td class="px-4 py-3 text-center">
                <span class="px-2 py-0.5 rounded-full text-xs <?= $p['stok'] <= 10 ? 'bg-pink-100 text-pink-700' : 'bg-green-50 text-green-700' ?>">
                  <?= (int)$p['stok'] ?>
                </span>
              </td>
              <td class="px-4 py-3 text-center whitespace-nowrap">
                <a href="produk.php?aksi=edit&id=<?= $p['id_produk'] ?>" class="text-pink-600 hover:underline text-xs font-semibold">Edit</a>
                <span class="text-gray-300">|</span>
                <a href="produk.php?aksi=hapus&id=<?= $p['id_produk'] ?>"
                   onclick="return konfirmasiHapus('Yakin ingin menghapus produk ini?')"
                   class="text-red-500 hover:underline text-xs font-semibold">Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada data produk</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

<?php endif; ?>

<?php require_once "includes/footer.php"; ?>
