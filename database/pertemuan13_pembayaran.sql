-- ============================================================
-- PWB Pertemuan 13 : Pembayaran dan Cetak Struk
-- Database : pwb_2422500022
-- Dibuat   : 2026-12-08
-- Catatan  : Skrip ini hanya MENAMBAH tabel baru (pembayaran)
--            beserta foreign key ke pesanan.id_pesanan.
--            Tidak mengubah tabel lama.
-- ============================================================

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