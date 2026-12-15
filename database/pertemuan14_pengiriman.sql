CREATE TABLE IF NOT EXISTS `pengiriman` (
  `id_pengiriman` INT NOT NULL AUTO_INCREMENT,
  `pesanan_id` INT NOT NULL,
  `tanggal_kirim` DATE DEFAULT NULL,
  `ekspedisi` VARCHAR(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_resi` VARCHAR(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_pengiriman`),
  KEY `kirim_FK` (`pesanan_id`),
  CONSTRAINT `kirim_FK` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;