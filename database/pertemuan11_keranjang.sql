-- ============================================================
-- PWB Pertemuan 11 : Keranjang Belanja
-- Database : pwb_2422500022
-- Dibuat   : 2026-11-30
-- Catatan  : Skrip ini hanya MENAMBAH tabel baru (keranjang,
--            keranjang_produk). Tidak mengubah tabel lama.
-- ============================================================

CREATE TABLE IF NOT EXISTS `keranjang` (
  `id_keranjang` INT NOT NULL AUTO_INCREMENT,
  `pelanggan_id` INT NOT NULL,
  `total` INT NULL DEFAULT NULL,
  PRIMARY KEY (`id_keranjang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `keranjang_produk` (
  `id_keranjang_produk` INT NOT NULL AUTO_INCREMENT,
  `keranjang_id` INT NOT NULL,
  `produk_id` INT NOT NULL,
  `jumlah` INT NOT NULL,
  PRIMARY KEY (`id_keranjang_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
