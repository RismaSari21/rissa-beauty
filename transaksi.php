<?php
require_once "includes/cek_login.php";
require_once "config/koneksi.php";

$judul_halaman = "Transaksi Penjualan";
$halaman_aktif = "transaksi";
$aksi = $_GET['aksi'] ?? 'list';
$pesan = "";

$daftar_pelanggan_opsi = mysqli_query($koneksi, "SELECT id_pelanggan, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan");
$daftar_produk_opsi    = mysqli_query($koneksi, "SELECT id_produk, nama_produk, harga_jual, stok FROM produk ORDER BY nama_produk");

// Kumpulkan data produk untuk keperluan JS (harga & stok otomatis)
$produk_untuk_js = [];
mysqli_data_seek($daftar_produk_opsi, 0);
while ($row = mysqli_fetch_assoc($daftar_produk_opsi)) {
    $produk_untuk_js[] = $row;
}

function buatKodeTransaksi($koneksi) {
    $hasil = mysqli_query($koneksi, "SELECT id_transaksi FROM transaksi ORDER BY id_transaksi DESC LIMIT 1");
    $nomor = 1;
    if ($baris = mysqli_fetch_assoc($hasil)) {
        $nomor = $baris['id_transaksi'] + 1;
    }
    return "TRX-" . str_pad($nomor, 4, "0", STR_PAD_LEFT);
}

// ================= SIMPAN (TAMBAH / EDIT) =================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_transaksi'])) {
    $id_transaksi     = $_POST['id_transaksi'] ?? '';
    $id_pelanggan     = $_POST['id_pelanggan'] ?: null;
    $tanggal_transaksi = $_POST['tanggal_transaksi'];
    $status_pembayaran = $_POST['status_pembayaran'];
    $produk_dipilih   = $_POST['id_produk'] ?? [];
    $jumlah_dipilih   = $_POST['jumlah'] ?? [];

    if (empty($produk_dipilih)) {
        $pesan = "Minimal satu produk harus ditambahkan ke transaksi.";
    } else {

        mysqli_begin_transaction($koneksi);
        try {
            // Jika mode edit, kembalikan stok lama & hapus detail lama terlebih dahulu
            if ($id_transaksi !== '') {
                $detail_lama = mysqli_query($koneksi, "SELECT id_produk, jumlah FROM detail_transaksi WHERE id_transaksi = " . (int)$id_transaksi);
                while ($d = mysqli_fetch_assoc($detail_lama)) {
                    mysqli_query($koneksi, "UPDATE produk SET stok = stok + {$d['jumlah']} WHERE id_produk = {$d['id_produk']}");
                }
                mysqli_query($koneksi, "DELETE FROM detail_transaksi WHERE id_transaksi = " . (int)$id_transaksi);

                $stmt = mysqli_prepare($koneksi,
                    "UPDATE transaksi SET id_pelanggan=?, tanggal_transaksi=?, status_pembayaran=?, total_bayar=0 WHERE id_transaksi=?");
                mysqli_stmt_bind_param($stmt, "issi", $id_pelanggan, $tanggal_transaksi, $status_pembayaran, $id_transaksi);
                mysqli_stmt_execute($stmt);
            } else {
                $kode_transaksi = buatKodeTransaksi($koneksi);
                $stmt = mysqli_prepare($koneksi,
                    "INSERT INTO transaksi (kode_transaksi, id_pelanggan, tanggal_transaksi, status_pembayaran, total_bayar) VALUES (?, ?, ?, ?, 0)");
                mysqli_stmt_bind_param($stmt, "siss", $kode_transaksi, $id_pelanggan, $tanggal_transaksi, $status_pembayaran);
                mysqli_stmt_execute($stmt);
                $id_transaksi = mysqli_insert_id($koneksi);
            }

            $total_bayar = 0;
            foreach ($produk_dipilih as $index => $id_produk_item) {
                $id_produk_item = (int) $id_produk_item;
                $jumlah_item = (int) ($jumlah_dipilih[$index] ?? 0);
                if ($id_produk_item <= 0 || $jumlah_item <= 0) continue;

                $hasil_harga = mysqli_query($koneksi, "SELECT harga_jual, stok FROM produk WHERE id_produk = $id_produk_item");
                $data_produk = mysqli_fetch_assoc($hasil_harga);
                if (!$data_produk) continue;

                $harga_satuan = $data_produk['harga_jual'];
                $subtotal = $harga_satuan * $jumlah_item;
                $total_bayar += $subtotal;

                $stmt_detail = mysqli_prepare($koneksi,
                    "INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt_detail, "iiidd", $id_transaksi, $id_produk_item, $jumlah_item, $harga_satuan, $subtotal);
                mysqli_stmt_execute($stmt_detail);

                mysqli_query($koneksi, "UPDATE produk SET stok = stok - $jumlah_item WHERE id_produk = $id_produk_item");
            }

            mysqli_query($koneksi, "UPDATE transaksi SET total_bayar = $total_bayar WHERE id_transaksi = " . (int)$id_transaksi);

            mysqli_commit($koneksi);
            header("Location: transaksi.php?status=berhasil");
            exit;
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            $pesan = "Terjadi kesalahan saat menyimpan transaksi.";
        }
    }
}

// ================= HAPUS =================
if ($aksi === 'hapus' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $detail_lama = mysqli_query($koneksi, "SELECT id_produk, jumlah FROM detail_transaksi WHERE id_transaksi = $id");
    while ($d = mysqli_fetch_assoc($detail_lama)) {
        mysqli_query($koneksi, "UPDATE produk SET stok = stok + {$d['jumlah']} WHERE id_produk = {$d['id_produk']}");
    }
    $stmt = mysqli_prepare($koneksi, "DELETE FROM transaksi WHERE id_transaksi = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: transaksi.php?status=terhapus");
    exit;
}

// ================= AMBIL DATA UNTUK FORM EDIT / DETAIL =================
$data_edit = null;
$detail_item_edit = [];
if (($aksi === 'edit' || $aksi === 'detail') && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM transaksi WHERE id_transaksi = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $data_edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    $hasil_detail = mysqli_query($koneksi,
        "SELECT dt.*, p.nama_produk FROM detail_transaksi dt LEFT JOIN produk p ON p.id_produk = dt.id_produk WHERE dt.id_transaksi = $id");
    while ($row = mysqli_fetch_assoc($hasil_detail)) {
        $detail_item_edit[] = $row;
    }
}

// ================= DAFTAR TRANSAKSI =================
$daftar_transaksi = mysqli_query($koneksi,
    "SELECT t.*, p.nama_pelanggan FROM transaksi t LEFT JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan ORDER BY t.id_transaksi DESC");

require_once "includes/header.php";
?>

<div class="flex items-center justify-between mb-6 flex-wrap gap-3">
  <div>
    <h1 class="text-2xl font-bold text-gray-800">Transaksi Penjualan</h1>
    <p class="text-sm text-gray-400">Kelola data transaksi penjualan produk skincare</p>
  </div>
  <?php if ($aksi === 'list'): ?>
    <a href="transaksi.php?aksi=tambah" class="bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-4 py-2 rounded-md">
      + Tambah Transaksi
    </a>
  <?php else: ?>
    <a href="transaksi.php" class="text-pink-600 text-sm font-semibold hover:underline">&larr; Kembali ke Daftar</a>
  <?php endif; ?>
</div>

<?php if (isset($_GET['status']) && $_GET['status'] === 'berhasil'): ?>
  <div class="mb-4 text-sm bg-green-50 text-green-700 border border-green-200 rounded-md px-4 py-2">Data transaksi berhasil disimpan.</div>
<?php elseif (isset($_GET['status']) && $_GET['status'] === 'terhapus'): ?>
  <div class="mb-4 text-sm bg-green-50 text-green-700 border border-green-200 rounded-md px-4 py-2">Data transaksi berhasil dihapus.</div>
<?php endif; ?>

<?php if ($pesan): ?>
  <div class="mb-4 text-sm bg-pink-50 text-pink-700 border border-pink-200 rounded-md px-4 py-2"><?= htmlspecialchars($pesan) ?></div>
<?php endif; ?>

<?php if ($aksi === 'detail' && $data_edit): ?>

  <!-- ==================== DETAIL TRANSAKSI (READ ONLY) ==================== -->
  <div class="bg-white rounded-xl shadow-sm border border-pink-100 p-6 max-w-3xl">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6 text-sm">
      <div><span class="text-gray-400 block">Kode Transaksi</span><span class="font-semibold text-gray-700"><?= htmlspecialchars($data_edit['kode_transaksi']) ?></span></div>
      <div><span class="text-gray-400 block">Pelanggan</span><span class="font-semibold text-gray-700"><?= htmlspecialchars($data_edit['nama_pelanggan'] ?? 'Umum') ?></span></div>
      <div><span class="text-gray-400 block">Tanggal</span><span class="font-semibold text-gray-700"><?= date('d-m-Y', strtotime($data_edit['tanggal_transaksi'])) ?></span></div>
      <div><span class="text-gray-400 block">Status</span><span class="font-semibold text-gray-700"><?= htmlspecialchars($data_edit['status_pembayaran']) ?></span></div>
    </div>

    <table class="tabel-data w-full text-sm mb-4">
      <thead><tr class="text-left text-gray-500"><th class="px-3 py-2">Produk</th><th class="px-3 py-2 text-center">Jumlah</th><th class="px-3 py-2 text-right">Harga Satuan</th><th class="px-3 py-2 text-right">Subtotal</th></tr></thead>
      <tbody>
        <?php foreach ($detail_item_edit as $item): ?>
          <tr class="border-t border-pink-50">
            <td class="px-3 py-2"><?= htmlspecialchars($item['nama_produk'] ?? 'Produk dihapus') ?></td>
            <td class="px-3 py-2 text-center"><?= (int)$item['jumlah'] ?></td>
            <td class="px-3 py-2 text-right">Rp <?= number_format($item['harga_satuan'],0,',','.') ?></td>
            <td class="px-3 py-2 text-right">Rp <?= number_format($item['subtotal'],0,',','.') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="flex items-center justify-between">
      <a href="cetak_struk.php?id=<?= $data_edit['id_transaksi'] ?>" target="_blank"
         class="text-sm font-semibold text-pink-600 border border-pink-200 px-4 py-2 rounded-md hover:bg-pink-50">
        Cetak Struk
      </a>
      <div class="text-right text-base font-bold text-pink-600">Total: Rp <?= number_format($data_edit['total_bayar'],0,',','.') ?></div>
    </div>
  </div>

<?php elseif ($aksi === 'tambah' || $aksi === 'edit'): ?>

  <!-- ==================== FORM TAMBAH / EDIT TRANSAKSI ==================== -->
  <div class="bg-white rounded-xl shadow-sm border border-pink-100 p-6 max-w-3xl">
    <form method="POST" action="transaksi.php" id="formTransaksi" class="space-y-4">
      <input type="hidden" name="id_transaksi" value="<?= htmlspecialchars($data_edit['id_transaksi'] ?? '') ?>">

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-600 mb-1">Pelanggan</label>
          <select name="id_pelanggan" class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
            <option value="">Umum / Tanpa Nama</option>
            <?php mysqli_data_seek($daftar_pelanggan_opsi, 0); while ($pl = mysqli_fetch_assoc($daftar_pelanggan_opsi)): ?>
              <option value="<?= $pl['id_pelanggan'] ?>" <?= (isset($data_edit['id_pelanggan']) && $data_edit['id_pelanggan']==$pl['id_pelanggan']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($pl['nama_pelanggan']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-600 mb-1">Tanggal Transaksi</label>
          <input type="date" name="tanggal_transaksi" required
                 value="<?= htmlspecialchars($data_edit['tanggal_transaksi'] ?? date('Y-m-d')) ?>"
                 class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-600 mb-1">Status Pembayaran</label>
          <select name="status_pembayaran" class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
            <option value="Lunas" <?= (($data_edit['status_pembayaran'] ?? '')=='Lunas') ? 'selected' : '' ?>>Lunas</option>
            <option value="Belum Lunas" <?= (($data_edit['status_pembayaran'] ?? '')=='Belum Lunas') ? 'selected' : '' ?>>Belum Lunas</option>
          </select>
        </div>
      </div>

      <hr class="border-pink-100">

      <div class="flex items-center justify-between">
        <label class="block text-sm font-semibold text-gray-700">Daftar Produk</label>
        <button type="button" id="tombolTambahBaris" class="text-xs font-semibold text-pink-600 hover:underline">+ Tambah Baris</button>
      </div>

      <div id="wadahBarisProduk" class="space-y-2"></div>

      <div class="text-right pt-2 text-base font-bold text-gray-700">
        Total: <span class="text-pink-600" id="labelTotal">Rp 0</span>
      </div>

      <div class="flex gap-3 pt-2">
        <button type="submit" name="simpan_transaksi"
                class="bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-5 py-2 rounded-md">
          Simpan Transaksi
        </button>
        <a href="transaksi.php" class="text-sm font-semibold text-gray-500 px-5 py-2 rounded-md hover:bg-gray-100">Batal</a>
      </div>
    </form>
  </div>

  <script>
    const dataProduk = <?= json_encode($produk_untuk_js) ?>;
    const dataItemEdit = <?= json_encode($detail_item_edit) ?>;
    const wadah = document.getElementById('wadahBarisProduk');
    const labelTotal = document.getElementById('labelTotal');

    function formatRupiah(angka) {
        return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function buatOpsiProduk(idTerpilih) {
        let opsi = '<option value="">- Pilih Produk -</option>';
        dataProduk.forEach(function (p) {
            const dipilih = (idTerpilih == p.id_produk) ? 'selected' : '';
            opsi += `<option value="${p.id_produk}" data-harga="${p.harga_jual}" ${dipilih}>${p.nama_produk} (stok: ${p.stok})</option>`;
        });
        return opsi;
    }

    function tambahBaris(idProduk = '', jumlah = 1) {
        const baris = document.createElement('div');
        baris.className = 'flex flex-col sm:flex-row gap-2 items-start sm:items-center baris-produk';
        baris.innerHTML = `
            <select name="id_produk[]" class="pilih-produk w-full sm:flex-1 border border-gray-300 rounded-md px-3 py-2 text-sm outline-none focus:border-pink-500">
                ${buatOpsiProduk(idProduk)}
            </select>
            <input type="number" name="jumlah[]" min="1" value="${jumlah}" class="input-jumlah w-full sm:w-24 border border-gray-300 rounded-md px-3 py-2 text-sm outline-none focus:border-pink-500" placeholder="Jumlah">
            <span class="subtotal-baris text-sm text-gray-500 w-full sm:w-32 text-right">Rp 0</span>
            <button type="button" class="tombol-hapus-baris text-red-500 text-xs font-semibold px-2">Hapus</button>
        `;
        wadah.appendChild(baris);
        hitungUlangTotal();
    }

    function hitungUlangTotal() {
        let total = 0;
        document.querySelectorAll('.baris-produk').forEach(function (baris) {
            const select = baris.querySelector('.pilih-produk');
            const input = baris.querySelector('.input-jumlah');
            const opsiTerpilih = select.options[select.selectedIndex];
            const harga = opsiTerpilih ? parseFloat(opsiTerpilih.getAttribute('data-harga') || 0) : 0;
            const jumlah = parseInt(input.value || 0);
            const subtotal = harga * jumlah;
            baris.querySelector('.subtotal-baris').textContent = formatRupiah(subtotal);
            total += subtotal;
        });
        labelTotal.textContent = formatRupiah(total);
    }

    wadah.addEventListener('change', function (e) {
        if (e.target.classList.contains('pilih-produk')) hitungUlangTotal();
    });
    wadah.addEventListener('input', function (e) {
        if (e.target.classList.contains('input-jumlah')) hitungUlangTotal();
    });
    wadah.addEventListener('click', function (e) {
        if (e.target.classList.contains('tombol-hapus-baris')) {
            e.target.closest('.baris-produk').remove();
            hitungUlangTotal();
        }
    });

    document.getElementById('tombolTambahBaris').addEventListener('click', function () {
        tambahBaris();
    });

    // Muat data lama jika mode edit, jika tidak sediakan satu baris kosong
    if (dataItemEdit.length > 0) {
        dataItemEdit.forEach(function (item) {
            tambahBaris(item.id_produk, item.jumlah);
        });
    } else {
        tambahBaris();
    }
  </script>

<?php else: ?>

  <!-- ==================== TABEL DAFTAR TRANSAKSI ==================== -->
  <div class="bg-white rounded-xl shadow-sm border border-pink-100 overflow-x-auto">
    <table class="tabel-data w-full text-sm">
      <thead>
        <tr class="text-left text-gray-500">
          <th class="px-4 py-3">Kode</th>
          <th class="px-4 py-3">Pelanggan</th>
          <th class="px-4 py-3">Tanggal</th>
          <th class="px-4 py-3">Status</th>
          <th class="px-4 py-3 text-right">Total</th>
          <th class="px-4 py-3 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($daftar_transaksi) > 0): ?>
          <?php while ($t = mysqli_fetch_assoc($daftar_transaksi)): ?>
            <tr class="border-t border-pink-50">
              <td class="px-4 py-3 font-medium text-gray-700"><?= htmlspecialchars($t['kode_transaksi']) ?></td>
              <td class="px-4 py-3"><?= htmlspecialchars($t['nama_pelanggan'] ?? 'Umum') ?></td>
              <td class="px-4 py-3"><?= date('d-m-Y', strtotime($t['tanggal_transaksi'])) ?></td>
              <td class="px-4 py-3">
                <span class="px-2 py-0.5 rounded-full text-xs <?= $t['status_pembayaran']=='Lunas' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' ?>">
                  <?= $t['status_pembayaran'] ?>
                </span>
              </td>
              <td class="px-4 py-3 text-right">Rp <?= number_format($t['total_bayar'],0,',','.') ?></td>
              <td class="px-4 py-3 text-center whitespace-nowrap">
                <a href="transaksi.php?aksi=detail&id=<?= $t['id_transaksi'] ?>" class="text-gray-500 hover:underline text-xs font-semibold">Detail</a>
                <span class="text-gray-300">|</span>
                <a href="cetak_struk.php?id=<?= $t['id_transaksi'] ?>" target="_blank" class="text-pink-600 hover:underline text-xs font-semibold">Struk</a>
                <span class="text-gray-300">|</span>
                <a href="transaksi.php?aksi=edit&id=<?= $t['id_transaksi'] ?>" class="text-pink-600 hover:underline text-xs font-semibold">Edit</a>
                <span class="text-gray-300">|</span>
                <a href="transaksi.php?aksi=hapus&id=<?= $t['id_transaksi'] ?>"
                   onclick="return konfirmasiHapus('Yakin ingin menghapus transaksi ini? Stok produk akan dikembalikan.')"
                   class="text-red-500 hover:underline text-xs font-semibold">Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada data transaksi</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

<?php endif; ?>

<?php require_once "includes/footer.php"; ?>
