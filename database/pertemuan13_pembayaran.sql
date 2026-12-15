CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id_pembayaran` INT NOT NULL AUTO_INCREMENT,
  `pesanan_id` INT NOT NULL,
  `total_bayar` INT NOT NULL,
  `bukti_bayar` VARCHAR(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` ENUM('Bayar','Menunggu Pembayaran') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_pembayaran`),
  KEY `fk_pembayaran_pesanan` (`pesanan_id`),
  CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;