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
