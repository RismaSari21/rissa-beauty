<?php
session_start();
require_once "config/koneksi.php";

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}

$pesan_error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['nama_pengguna'] ?? '');
    $password = $_POST['kata_sandi'] ?? '';

    if ($username === '' || $password === '') {
        $pesan_error = "Nama pengguna dan kata sandi wajib diisi.";
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id_pengguna, nama_pengguna, kata_sandi, nama_lengkap FROM pengguna WHERE nama_pengguna = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $data_pengguna = mysqli_fetch_assoc($hasil);

        if ($data_pengguna && password_verify($password, $data_pengguna['kata_sandi'])) {
            $_SESSION['id_pengguna']   = $data_pengguna['id_pengguna'];
            $_SESSION['nama_pengguna'] = $data_pengguna['nama_pengguna'];
            $_SESSION['nama_lengkap']  = $data_pengguna['nama_lengkap'];
            header("Location: index.php");
            exit;
        } else {
            $pesan_error = "Nama pengguna atau kata sandi salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk - Rissa Beauty</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50 min-h-screen flex items-center justify-center px-4">

  <div class="w-full max-w-sm bg-white rounded-xl shadow-lg border border-pink-100 p-8">
    <div class="text-center mb-6">
      <div class="mx-auto h-16 w-16 rounded-full overflow-hidden mb-3 ring-4 ring-pink-100">
        <img src="assets/img/logopink.png" alt="Logo Rissa Beauty" class="h-full w-full object-cover">
      </div>
      <h1 class="text-xl font-bold text-gray-800">Rissa Beauty</h1>
      <p class="text-sm text-gray-400">Masuk untuk mengelola dashboard penjualan</p>
    </div>

    <?php if ($pesan_error): ?>
      <div class="mb-4 text-sm bg-pink-100 text-pink-700 border border-pink-200 rounded-md px-3 py-2">
        <?= htmlspecialchars($pesan_error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">Nama Pengguna</label>
        <input type="text" name="nama_pengguna" required autofocus
               class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">Kata Sandi</label>
        <input type="password" name="kata_sandi" required
               class="w-full border border-gray-300 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 rounded-md px-3 py-2 text-sm outline-none">
      </div>
      <button type="submit"
              class="w-full bg-pink-600 hover:bg-pink-700 text-white font-semibold py-2 rounded-md text-sm transition">
        Masuk
      </button>
    </form>

    <p class="text-center text-xs text-gray-400 mt-6">Akun default: admin / admin123</p>
  </div>

</body>
</html>
