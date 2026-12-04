-- ============================================================
-- PWB Pertemuan 12 : Transaksi (Checkout, Pesanan, Histori Pesanan)
-- Database : pwb_2422500022
-- Dibuat   : 2026-12-04
-- Catatan  : Skrip ini hanya MENAMBAH tabel baru (pesanan,
--            pesanan_produk). Tidak mengubah tabel lama.
-- ============================================================

CREATE TABLE IF NOT EXISTS `pesanan` (
  `id_pesanan` INT NOT NULL AUTO_INCREMENT,
  `pelanggan_id` INT NOT NULL,
  `total_pesanan` INT NOT NULL,
  `tanggal_pesanan` VARCHAR(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_pesanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pesanan_produk` (
  `id_pesanan_produk` INT NOT NULL AUTO_INCREMENT,
  `pesanan_id` INT NOT NULL,
  `produk_id` INT NOT NULL,
  `jumlah` INT NULL DEFAULT NULL,
  PRIMARY KEY (`id_pesanan_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
