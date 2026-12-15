;
;
;
;
;
;
;
;
;
;

DROP TABLE IF EXISTS `administrator`;
;
;
CREATE TABLE `administrator` (
  `id_admin` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(40) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(100) NOT NULL,
  PRIMARY KEY (`id_admin`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
;

LOCK TABLES `administrator` WRITE;
;
INSERT INTO `administrator` VALUES (1,'Nicky Calvindo','admin','21232f297a57a5a743894a0e4a801fc3');
;
UNLOCK TABLES;

DROP TABLE IF EXISTS `kategori`;
;
;
CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `deskripsi` varchar(50) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
;

LOCK TABLES `kategori` WRITE;
;
INSERT INTO `kategori` VALUES (1,'Baju Anak','Baju anak usia 1-5 tahun'),(2,'Baju Pria','Kemeja kasual pria'),(16,'Baju Wanita','Dress Putih');
;
UNLOCK TABLES;

DROP TABLE IF EXISTS `kota2422500022`;
;
;
CREATE TABLE `kota2422500022` (
  `id_kota022` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kota022` varchar(50) DEFAULT NULL,
  `jenis_kota022` varchar(30) DEFAULT NULL,
  `provinsi022` varchar(10) DEFAULT NULL,
  `status022` varchar(15) DEFAULT NULL,
  PRIMARY KEY (`id_kota022`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
;

LOCK TABLES `kota2422500022` WRITE;
;
INSERT INTO `kota2422500022` VALUES (14,'Sungailiat','Kota','Bangka','Aktif'),(15,'Pemali','Kota','Bangka','Aktif');
;
UNLOCK TABLES;

DROP TABLE IF EXISTS `pelanggan`;
;
;
CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `telp_pelanggan` varchar(100) DEFAULT NULL,
  `alamat` varchar(100) NOT NULL,
  `kota` varchar(100) NOT NULL,
  `kode_pos` int(11) NOT NULL,
  `provinsi` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_pelanggan`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;

LOCK TABLES `pelanggan` WRITE;
;
;
UNLOCK TABLES;

DROP TABLE IF EXISTS `produk`;
;
;
CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `kategori_id` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_produk`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
;

LOCK TABLES `produk` WRITE;
;
INSERT INTO `produk` VALUES (6,'Kemeja Kasual Hitam Pria','Kemeja lengan pendek warna hitam',2,145000,9),(8,'Dress Wanita Putih','Dress putih tanpa lengan',16,210000,7),(13,'Kaos Anak Putih','Kaos anak lengan pendek',1,50000,10);
;
UNLOCK TABLES;

DROP TABLE IF EXISTS `produk_gambar`;
;
;
CREATE TABLE `produk_gambar` (
  `id_gambar` int(11) NOT NULL AUTO_INCREMENT,
  `nama_gambar` varchar(100) DEFAULT NULL,
  `produk_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_gambar`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
;

LOCK TABLES `produk_gambar` WRITE;
;
INSERT INTO `produk_gambar` VALUES (15,'produk-8-1791627157-0.jpg',8),(23,'produk-6-1791630735-11.jpg',6),(42,'produk-13-0.jpg',13),(43,'produk-13-01.jpg',13);
;
UNLOCK TABLES;
;

;
;
;
;
;
;
;
