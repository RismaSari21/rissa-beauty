-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Jul 2026 pada 14.14
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rissa_beauty`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_detail` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `harga_satuan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id_detail`, `id_transaksi`, `id_produk`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 3, 1, 79000.00, 79000.00),
(4, 2, 1, 1, 39000.00, 39000.00),
(5, 2, 4, 1, 45000.00, 45000.00),
(6, 3, 5, 1, 60000.00, 60000.00),
(7, 3, 6, 1, 49000.00, 49000.00),
(8, 3, 20, 1, 62000.00, 62000.00),
(12, 5, 16, 3, 72000.00, 216000.00),
(13, 5, 11, 2, 120000.00, 240000.00),
(14, 4, 17, 1, 62000.00, 62000.00),
(15, 4, 12, 2, 125000.00, 250000.00),
(16, 4, 12, 2, 125000.00, 250000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Facial Wash'),
(2, 'Toner'),
(3, 'Serum'),
(4, 'Moisturizer'),
(5, 'Sunscreen'),
(6, 'Masker');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `kode_pelanggan` varchar(20) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `kode_pelanggan`, `nama_pelanggan`, `no_telepon`, `email`, `alamat`, `dibuat_pada`) VALUES
(1, 'PL-0001', 'Siti Nurhaliza', '081234567890', 'siti@mail.com', 'Jl. Melati No. 10, Bandung', '2026-07-16 07:34:17'),
(2, 'PL-0002', 'Dewi Anggraini', '081298765432', 'dewi@mail.com', 'Jl. Kenanga No. 5, Soreang', '2026-07-16 07:34:17'),
(3, 'PL-0003', 'Dhea eva', '086545678231', 'Dhea@gmail.com', 'Jl. Kaliurang No 01', '2026-07-16 08:35:27'),
(4, 'PL-0004', 'Nunung warhangan', '087765637367', 'Nunung@gmail.com', 'Jl. lelemuku namlea', '2026-07-16 08:36:31'),
(30, 'PL-0005', 'Intan Permata', '081240243266', 'intan.permata@mail.com', 'Jl. Cempaka No. 8, Lembang', '2026-07-16 09:22:08'),
(31, 'PL-0006', 'Riska Amelia', '085712349876', 'riska.amelia@mail.com', 'Jl. Flamboyan No. 19, Garut', '2026-07-16 09:22:08'),
(32, 'PL-0007', 'Putri Ayuningtyas', '082298761234', 'putri.ayu@mail.com', 'Jl. Teratai No. 12, Tasikmalaya', '2026-07-16 09:22:08'),
(33, 'PL-0008', 'Nadia Safitri', '081277788899', 'nadia.safitri@mail.com', 'Jl. Merpati No. 7, Sumedang', '2026-07-16 09:22:08'),
(34, 'PL-0009', 'Aulia Rahma', '085678912345', 'aulia.rahma@mail.com', 'Jl. Rajawali No. 3, Cianjur', '2026-07-16 09:22:08'),
(35, 'PL-0010', 'Anisa Maharani', '081998877665', 'anisa.maharani@mail.com', 'Jl. Dahlia No. 25, Subang', '2026-07-16 09:22:08'),
(36, 'PL-0011', 'Lutfi Rahmawati', '083812345678', 'lutfi.rahmawati@mail.com', 'Jl. Wijaya Kusuma No. 11, Purwakarta', '2026-07-16 09:22:08'),
(37, 'PL-0012', 'Dinda Larasati', '081223344556', 'dinda.larasati@mail.com', 'Jl. Bougenville No. 18, Cirebon', '2026-07-16 09:22:08'),
(38, 'PL-0013', 'Aisyah Zahra', '082145678912', 'aisyah.zahra@mail.com', 'Jl. Kamboja No. 4, Majalengka', '2026-07-16 09:22:08'),
(39, 'PL-0014', 'Fitria Lestari', '085234567891', 'fitria.lestari@mail.com', 'Jl. Mangga No. 27, Indramayu', '2026-07-16 09:22:08'),
(40, 'PL-0015', 'Tiara Maharani', '081390876543', 'tiara.maharani@mail.com', 'Jl. Pahlawan No. 9, Sukabumi', '2026-07-16 09:22:08'),
(41, 'PL-0016', 'Risma Kumal sari', '081240243276', 'rissmasari@gmail.com', 'Jl Mancasan Kidul nomor 24e', '2026-07-16 11:13:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama_pengguna` varchar(50) NOT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `level_pengguna` enum('admin','kasir') NOT NULL DEFAULT 'admin',
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama_pengguna`, `kata_sandi`, `nama_lengkap`, `level_pengguna`, `dibuat_pada`) VALUES
(1, 'admin', '$2b$10$69kMOZ8g7y.oSDYqCpBQjOQJBCMOAWyn0NLBO3p0VRxrhlm6Q4VlK', 'Administrator Rissa Beauty', 'admin', '2026-07-16 07:34:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `kode_produk` varchar(20) NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `harga_beli` decimal(12,2) NOT NULL DEFAULT 0.00,
  `harga_jual` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stok` int(11) NOT NULL DEFAULT 0,
  `gambar` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `kode_produk`, `nama_produk`, `id_kategori`, `harga_beli`, `harga_jual`, `stok`, `gambar`, `deskripsi`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'SK001', 'Facial Wash Aloe Vera 100ml', 1, 24000.00, 39000.00, 49, NULL, 'Pembersih wajah dengan kandungan aloe vera untuk kulit sensitif', '2026-07-16 07:34:17', '2026-07-16 09:20:08'),
(2, 'SK002', 'Toner Niacinamide 150ml', 2, 30000.00, 49000.00, 40, NULL, 'Toner mencerahkan dengan niacinamide 5%', '2026-07-16 07:34:17', '2026-07-16 09:19:55'),
(3, 'SK003', 'Brightening C-Glow Serum (3% Vitamin C)  20ml', 3, 45000.00, 50000.00, 29, NULL, 'Serum pencerah wajah dengan vitamin C Mencerahkan kulit kusam, memudarkan bekas jerawat (hiperpigmentasi), dan meratakan warna kulit.', '2026-07-16 07:34:17', '2026-07-16 09:19:40'),
(4, 'SK004', 'Azarine Pure Radiance Barrier Moisturizer 50ml', 4, 38000.00, 45000.00, 34, NULL, 'Pelembab wajah dengan ceramide untuk kulit kering', '2026-07-16 07:34:17', '2026-07-16 09:19:23'),
(5, 'SK005', 'Azarine Hydrasoothe Sunscreen Gel SPF 45 PA++++  40ml', 5, 50000.00, 60000.00, 44, NULL, 'Tabir surya berbentuk gel (berbahan dasar air) yang sangat ringan dan mudah meresap.', '2026-07-16 07:34:17', '2026-07-16 11:14:50'),
(6, 'SK006', 'Scora Milk Hydrating Toner', 2, 35000.00, 49000.00, 44, 'scora-milk-toner.jpg', 'Hydrating toner untuk membantu melembapkan kulit kering.', '2026-07-16 09:17:21', '2026-07-16 11:14:50'),
(7, 'SK007', 'Wardah Crystal Secret Brightening Serum', 3, 85000.00, 110000.00, 30, 'wardah-crystal-secret-serum.jpg', 'Serum pencerah dengan kandungan Edelweiss Extract.', '2026-07-16 09:17:21', '2026-07-16 09:17:21'),
(8, 'SK008', 'Azarine Hydrasoothe Intensive Serum', 3, 50000.00, 69000.00, 40, 'azarine-serum.jpg', 'Serum hidrasi untuk kulit kering dan sensitif.', '2026-07-16 09:17:21', '2026-07-16 09:17:21'),
(9, 'SK009', 'The Originote Hyalucera Serum', 3, 45000.00, 62000.00, 50, 'originote-hyalucera-serum.jpg', 'Serum dengan Hyaluronic Acid dan Ceramide.', '2026-07-16 09:17:21', '2026-07-16 09:17:21'),
(10, 'SK010', 'SKIN1004 Madagascar Centella Ampoule', 3, 145000.00, 175000.00, 20, 'skin1004-centella-ampoule.jpg', 'Ampoule dengan Centella Asiatica untuk menenangkan kulit.', '2026-07-16 09:17:21', '2026-07-16 09:17:21'),
(11, 'SK011', 'Somethinc Ceramic Skin Saviour Moisturizer Gel', 4, 95000.00, 120000.00, 28, 'somethinc-moisturizer.jpg', 'Moisturizer dengan Ceramide untuk memperbaiki skin barrier.', '2026-07-16 09:17:21', '2026-07-16 11:34:20'),
(12, 'SK012', 'Skintific 5X Ceramide Barrier Repair Moisture Gel', 4, 98000.00, 125000.00, 31, 'skintific-5x-ceramide.jpg', 'Moisturizer dengan 5 jenis Ceramide.', '2026-07-16 09:17:21', '2026-07-16 11:34:30'),
(13, 'SK013', 'Elformula Intensive Barrier Cream', 4, 70000.00, 90000.00, 30, 'elformula-barrier-cream.jpg', 'Krim pelembap untuk memperkuat skin barrier.', '2026-07-16 09:17:21', '2026-07-16 09:17:21'),
(14, 'SK014', 'Hada Labo Gokujyun Ultimate Moisturizing Light Cream', 4, 60000.00, 79000.00, 28, 'hada-labo-light-cream.jpg', 'Pelembap ringan dengan Hyaluronic Acid.', '2026-07-16 09:17:21', '2026-07-16 09:17:21'),
(15, 'SK015', 'Azarine Hydrasoothe Sunscreen Gel SPF45 PA++++', 5, 48000.00, 65000.00, 60, 'azarine-sunscreen.jpg', 'Sunscreen gel ringan tanpa whitecast.', '2026-07-16 09:17:21', '2026-07-16 09:17:21'),
(16, 'SK016', 'Wardah UV Shield Aqua Fresh Essence SPF50 PA++++', 5, 55000.00, 72000.00, 42, 'wardah-uv-shield.jpg', 'Tabir surya dengan perlindungan UVA dan UVB.', '2026-07-16 09:17:21', '2026-07-16 11:34:20'),
(17, 'SK017', 'Skin Aqua UV Moisture Gel SPF30 PA+++', 5, 45000.00, 62000.00, 39, 'skin-aqua-gel.jpg', 'Sunscreen untuk menjaga kelembapan kulit.', '2026-07-16 09:17:21', '2026-07-16 11:34:30'),
(18, 'SK018', 'Emina Sun Battle SPF45 PA+++', 5, 35000.00, 48000.00, 50, 'emina-sun-battle.jpg', 'Sunscreen ringan untuk penggunaan sehari-hari.', '2026-07-16 09:17:21', '2026-07-16 09:17:21'),
(19, 'SK019', 'The Originote Mugwort B3 Clay Stick', 1, 60000.00, 79000.00, 25, 'originote-clay-stick.jpg', 'Clay mask stick untuk membantu membersihkan pori-pori.', '2026-07-16 09:17:21', '2026-07-16 09:17:21'),
(20, 'SK020', 'Glad2Glow Blueberry Ceramide Moisturizer', 4, 45000.00, 62000.00, 35, 'glad2glow-moisturizer.jpg', 'Moisturizer dengan Ceramide dan Blueberry Extract.', '2026-07-16 09:17:21', '2026-07-16 11:14:50'),
(22, 'SK022', 'Facial wash Hada labo 100 gram', 1, 28000.00, 35000.00, 11, NULL, 'pencuci muka gentel yang digunaka untuk kulit kering', '2026-07-16 11:11:07', '2026-07-16 11:11:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `kode_transaksi` varchar(20) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `tanggal_transaksi` date NOT NULL,
  `status_pembayaran` enum('Lunas','Belum Lunas') NOT NULL DEFAULT 'Lunas',
  `total_bayar` decimal(12,2) NOT NULL DEFAULT 0.00,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `kode_transaksi`, `id_pelanggan`, `tanggal_transaksi`, `status_pembayaran`, `total_bayar`, `dibuat_pada`) VALUES
(1, 'TRX-0001', 1, '2026-07-16', 'Lunas', 79000.00, '2026-07-16 07:35:01'),
(2, 'TRX-0002', 2, '2026-07-16', 'Lunas', 84000.00, '2026-07-16 08:53:14'),
(3, 'TRX-0003', 41, '2026-07-16', 'Lunas', 171000.00, '2026-07-16 11:14:50'),
(4, 'TRX-0004', 32, '2026-07-05', 'Lunas', 562000.00, '2026-07-16 11:33:35'),
(5, 'TRX-0005', 37, '2026-07-03', 'Lunas', 456000.00, '2026-07-16 11:34:20');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `kode_pelanggan` (`kode_pelanggan`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `nama_pengguna` (`nama_pengguna`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD UNIQUE KEY `kode_produk` (`kode_produk`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `fk_detail_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detail_transaksi` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
