CREATE DATABASE IF NOT EXISTS `rasakita_food_order`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `rasakita_food_order`;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `no_hp` VARCHAR(20) NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','pembeli') NOT NULL DEFAULT 'pembeli',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB;

CREATE TABLE `kategori` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_slug_unique` (`slug`)
) ENGINE=InnoDB;

CREATE TABLE `produk` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kategori_id` INT UNSIGNED NOT NULL,
  `nama` VARCHAR(140) NOT NULL,
  `slug` VARCHAR(160) NOT NULL,
  `jenis_sajian` VARCHAR(80) NOT NULL,
  `level_pedas` ENUM('Tidak Pedas','Ringan','Sedang','Pedas') NOT NULL DEFAULT 'Ringan',
  `porsi_gram` INT UNSIGNED NOT NULL DEFAULT 250,
  `bahan_utama` VARCHAR(180) NOT NULL,
  `harga` INT UNSIGNED NOT NULL,
  `stok` INT UNSIGNED NOT NULL DEFAULT 0,
  `deskripsi` TEXT NOT NULL,
  `foto` VARCHAR(255) NULL,
  `is_aktif` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `produk_slug_unique` (`slug`),
  CONSTRAINT `produk_kategori_fk` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `orders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice` VARCHAR(30) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `nama_penerima` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `alamat_pengiriman` TEXT NOT NULL,
  `subtotal` INT UNSIGNED NOT NULL,
  `ongkir` INT UNSIGNED NOT NULL,
  `total` INT UNSIGNED NOT NULL,
  `status` ENUM('menunggu_pembayaran','menunggu_verifikasi','diproses','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
  `bukti_bayar` VARCHAR(255) NULL,
  `nomor_resi` VARCHAR(60) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_invoice_unique` (`invoice`),
  CONSTRAINT `orders_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `order_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED NOT NULL,
  `produk_id` INT UNSIGNED NULL,
  `nama_produk` VARCHAR(140) NOT NULL,
  `catatan_porsi` VARCHAR(40) NOT NULL DEFAULT 'Standar',
  `harga` INT UNSIGNED NOT NULL,
  `qty` INT UNSIGNED NOT NULL,
  `subtotal` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `order_items_order_fk` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_items_produk_fk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `favorites` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `produk_id` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `favorites_user_produk_unique` (`user_id`,`produk_id`),
  CONSTRAINT `favorites_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `favorites_produk_fk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `reviews` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `produk_id` INT UNSIGNED NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL,
  `komentar` TEXT NOT NULL,
  `created_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `reviews_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `reviews_produk_fk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO `users` (`nama`,`username`,`no_hp`,`password`,`role`,`created_at`,`updated_at`) VALUES
('Admin RasaKita','admin','081234510001','$2y$12$.PovgJiwfSFwA5vsY.HTvetpSQOz8hdJSE2TVKZ85AMuKip5tAaSG','admin',NOW(),NOW()),
('Dimas Saputra','pembeli','081234560103','$2y$12$4oHvWA.57JNgAqk5jlwyT.tPVKdvRCvEfG15U63oWJHYlNdj51dcO','pembeli',NOW(),NOW());

INSERT INTO `kategori` (`nama`,`slug`,`created_at`,`updated_at`) VALUES
('Makanan Berat','makanan-berat',NOW(),NOW()),
('Camilan','camilan',NOW(),NOW()),
('Minuman','minuman',NOW(),NOW());

INSERT INTO `produk` (`kategori_id`,`nama`,`slug`,`jenis_sajian`,`level_pedas`,`porsi_gram`,`bahan_utama`,`harga`,`stok`,`deskripsi`,`is_aktif`,`created_at`,`updated_at`) VALUES
(1,'Nasi Goreng Kampung','nasi-goreng-kampung','Makanan Utama','Sedang',350,'Nasi, ayam, telur, kecap, bawang',28000,18,'Nasi goreng khas dengan ayam suwir, telur, acar, dan kerupuk.',1,NOW(),NOW()),
(1,'Ayam Geprek Sambal Bawang','ayam-geprek-sambal-bawang','Makanan Utama','Pedas',400,'Ayam, sambal bawang, nasi',32000,14,'Ayam krispi digeprek dengan sambal bawang pedas dan nasi hangat.',1,NOW(),NOW()),
(1,'Mie Goreng Jawa','mie-goreng-jawa','Makanan Utama','Ringan',300,'Mie, ayam, sayuran, kecap',25000,12,'Mie goreng Jawa manis gurih dengan ayam dan sayuran segar.',1,NOW(),NOW()),
(2,'Tahu Crispy Sambal Matah','tahu-crispy-sambal-matah','Camilan','Sedang',180,'Tahu, sambal matah, daun jeruk',18000,22,'Tahu krispi dengan sambal matah segar dan aroma daun jeruk.',1,NOW(),NOW()),
(2,'Kentang Goreng Keju','kentang-goreng-keju','Camilan','Tidak Pedas',200,'Kentang, keju, parsley',22000,16,'Kentang goreng renyah dengan taburan keju dan parsley.',1,NOW(),NOW()),
(3,'Es Teh Lemon','es-teh-lemon','Minuman Dingin','Tidak Pedas',300,'Teh, lemon, gula aren',12000,30,'Teh segar dengan lemon dan gula aren.',1,NOW(),NOW());

INSERT INTO `orders` (`invoice`,`user_id`,`nama_penerima`,`no_hp`,`alamat_pengiriman`,`subtotal`,`ongkir`,`total`,`status`,`nomor_resi`,`created_at`,`updated_at`) VALUES
('RK-20261215-0001',2,'Dimas Saputra','081234560103','Jl. Mulyosari Utara No. 7, Surabaya',60000,0,60000,'selesai','RASA-0001',NOW(),NOW());

INSERT INTO `order_items` (`order_id`,`produk_id`,`nama_produk`,`catatan_porsi`,`harga`,`qty`,`subtotal`) VALUES
(1,1,'Nasi Goreng Kampung','Porsi Regular',28000,1,28000),
(1,4,'Tahu Crispy Sambal Matah','Porsi Regular',18000,1,18000),
(1,6,'Es Teh Lemon','Standar',12000,1,12000);
