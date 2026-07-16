<?php
require_once "includes/cek_login.php";
require_once "config/koneksi.php";

$judul_halaman = "Pelanggan";
$halaman_aktif = "pelanggan";
$aksi = $_GET['aksi'] ?? 'list';
$pesan = "";

// ================= SIMPAN (TAMBAH / EDIT) =================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_pelanggan'])) {
    $id_pelanggan   = $_POST['id_pelanggan'] ?? '';
    $kode_pelanggan = trim($_POST['kode_pelanggan']);
    $nama_pelanggan = trim($_POST['nama_pelanggan']);
    $no_telepon     = trim($_POST['no_telepon']);
    $email          = trim($_POST['email']);
    $alamat         = trim($_POST['alamat']);

    if ($kode_pelanggan === '' || $nama_pelanggan === '') {
        $pesan = "Kode pelanggan dan nama pelanggan wajib diisi.";
    } else {
        if ($id_pelanggan === '') {
            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO pelanggan (kode_pelanggan, nama_pelanggan, no_telepon, email, alamat) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssss", $kode_pelanggan, $nama_pelanggan, $no_telepon, $email, $alamat);
        } else {
            $stmt = mysqli_prepare($koneksi,
                "UPDATE pelanggan SET kode_pelanggan=?, nama_pelanggan=?, no_telepon=?, email=?, alamat=? WHERE id_pelanggan=?");
            mysqli_stmt_bind_param($stmt, "sssssi", $kode_pelanggan, $nama_pelanggan, $no_telepon, $email, $alamat, $id_pelanggan);
        }

        if (mysqli_stmt_execute($stmt)) {
            header("Location: pelanggan.php?status=berhasil");
            exit;
        } else {
            $pesan = "Kode pelanggan sudah digunakan, silakan gunakan kode lain.";
        }
    }
}

// ================= HAPUS =================
if ($aksi === 'hapus' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: pelanggan.php?status=terhapus");
    exit;
}

// ================= AMBIL DATA UNTUK FORM EDIT =================
$data_edit = null;
if ($aksi === 'edit' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $data_edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// ================= PENCARIAN + DAFTAR PELANGGAN =================
$kata_kunci = trim($_GET['cari'] ?? '');
$sql_list = "SELECT * FROM pelanggan";
if ($kata_kunci !== '') {
    $kata_aman = mysqli_real_escape_string($koneksi, $kata_kunci);
    $sql_list .= " WHERE nama_pelanggan LIKE '%$kata_aman%' OR kode_pelanggan LIKE '%$kata_aman%'";
}
$sql_list .= " ORDER BY id_pelanggan DESC";
$daftar_pelanggan = mysqli_query($koneksi, $sql_list);

require_once "includes/header.php";
?>

<div class="flex items-center justify-between mb-6 flex-wrap gap-3">
  <div>
    <h1 class="text-2xl font-bold text-gray-800">Pelanggan</h1>
    <p class="text-sm text-gray-400">Kelola data pelanggan Rissa Beauty</p>
  </div>
  <?php if ($aksi === 'list'): ?>
    <a href="pelanggan.php?aksi=tambah" class="bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-4 py-2 rounded-md">
      + Tambah Pelanggan
    </a>
  <?php else: ?>
    <a href="pelanggan.php" class="text-pink-600 text-sm font-semibold hover:underline">&larr; Kembali ke Daftar</a>
  <?php endif; ?>
</div>

<?php if (isset($_GET['status']) && $_GET['status'] === 'berhasil'): ?>
  <div class="mb-4 text-sm bg-green-50 text-green-700 border border-green-200 rounded-md px-4 py-2">Data pelanggan berhasil disimpan.</div>
<?php elseif (isset($_GET['status']) && $_GET['status'] === 'terhapus'): ?>
  <div class="mb-4 text-sm bg-green-50 text-green-700 border border-green-200 rounded-md px-4 py-2">Data pelanggan berhasil dihapus.</div>
<?php endif; ?>

<?php if ($pesan): ?>
  <div class="mb-4 text-sm bg-pink-50 text-pink-700 border border-pink-200 rounded-md px-4 py-2"><?= htmlspecialchars($pesan) ?></div>
<?php endif; ?>

<?php if ($aksi === 'tambah' || $aksi === 'edit'): ?>

  <!-- ==================== FORM TAMBAH / EDIT ==================== -->
  <div class="bg-white rounded-xl shadow-sm border border-pink-100 p-6 max-w-2xl">
    <form method="POST" action="pelanggan.php" class="space-y-4">
      <input type="hidden" name="id_pelanggan" value="<?= htmlspecialchars($data_edit['id_pelanggan'] ?? '') ?>">

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-600 mb-1">Kode Pelanggan</label>
          <input type="text" name="kode_pelanggan" required
                 value="<?= htmlspecialchars($data_edit['kode_pelanggan'] ?? '') ?>"
                 class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-600 mb-1">Nama Pelanggan</label>
          <input type="text" name="nama_pelanggan" required
                 value="<?= htmlspecialchars($data_edit['nama_pelanggan'] ?? '') ?>"
                 class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-600 mb-1">No. Telepon</label>
          <input type="text" name="no_telepon"
                 value="<?= htmlspecialchars($data_edit['no_telepon'] ?? '') ?>"
                 class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
          <input type="email" name="email"
                 value="<?= htmlspecialchars($data_edit['email'] ?? '') ?>"
                 class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">Alamat</label>
        <textarea name="alamat" rows="3"
                  class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none"><?= htmlspecialchars($data_edit['alamat'] ?? '') ?></textarea>
      </div>

      <div class="flex gap-3 pt-2">
        <button type="submit" name="simpan_pelanggan"
                class="bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-5 py-2 rounded-md">
          Simpan
        </button>
        <a href="pelanggan.php" class="text-sm font-semibold text-gray-500 px-5 py-2 rounded-md hover:bg-gray-100">Batal</a>
      </div>
    </form>
  </div>

<?php else: ?>

  <!-- ==================== PENCARIAN + TABEL DAFTAR PELANGGAN ==================== -->
  <form method="GET" action="pelanggan.php" class="mb-4 max-w-sm">
    <input type="text" name="cari" placeholder="Cari nama atau kode pelanggan..." value="<?= htmlspecialchars($kata_kunci) ?>"
           class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
  </form>

  <div class="bg-white rounded-xl shadow-sm border border-pink-100 overflow-x-auto">
    <table class="tabel-data w-full text-sm">
      <thead>
        <tr class="text-left text-gray-500">
          <th class="px-4 py-3">Kode</th>
          <th class="px-4 py-3">Nama</th>
          <th class="px-4 py-3">Telepon</th>
          <th class="px-4 py-3">Email</th>
          <th class="px-4 py-3 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($daftar_pelanggan) > 0): ?>
          <?php while ($p = mysqli_fetch_assoc($daftar_pelanggan)): ?>
            <tr class="border-t border-pink-50">
              <td class="px-4 py-3 font-medium text-gray-700"><?= htmlspecialchars($p['kode_pelanggan']) ?></td>
              <td class="px-4 py-3"><?= htmlspecialchars($p['nama_pelanggan']) ?></td>
              <td class="px-4 py-3"><?= htmlspecialchars($p['no_telepon'] ?: '-') ?></td>
              <td class="px-4 py-3"><?= htmlspecialchars($p['email'] ?: '-') ?></td>
              <td class="px-4 py-3 text-center whitespace-nowrap">
                <a href="pelanggan.php?aksi=edit&id=<?= $p['id_pelanggan'] ?>" class="text-pink-600 hover:underline text-xs font-semibold">Edit</a>
                <span class="text-gray-300">|</span>
                <a href="pelanggan.php?aksi=hapus&id=<?= $p['id_pelanggan'] ?>"
                   onclick="return konfirmasiHapus('Yakin ingin menghapus pelanggan ini?')"
                   class="text-red-500 hover:underline text-xs font-semibold">Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada data pelanggan</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

<?php endif; ?>

<?php require_once "includes/footer.php"; ?>
