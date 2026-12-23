-- ============================================================
-- Database  : Merch Kampus (db_tugas4)
-- Cara pakai: phpMyAdmin > pilih database > tab Import > pilih file ini
-- Berisi    : struktur 5 tabel + data contoh (akun demo, produk, galeri)
-- Catatan   : JANGAN membuat/ memilih database lewat file ini; pilih
--             database milik hosting Anda terlebih dahulu.
-- ============================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `produk`;
DROP TABLE IF EXISTS `galeri`;
DROP TABLE IF EXISTS `kategori`;
DROP TABLE IF EXISTS `pengaturan`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'user',
  `is_super` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `kategori` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(80) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `produk` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `kategori_id` int(11) unsigned DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` int(11) unsigned NOT NULL DEFAULT 0,
  `stok` int(11) unsigned NOT NULL DEFAULT 0,
  `gambar` varchar(255) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'tampil',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `produk_user_id_foreign` (`user_id`),
  KEY `produk_kategori_id_foreign` (`kategori_id`),
  CONSTRAINT `produk_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `produk_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `pengaturan` (
  `kunci` varchar(50) NOT NULL,
  `nilai` text DEFAULT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `galeri` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(100) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id`,`nama`,`email`,`no_hp`,`bio`,`password`,`role`,`is_super`,`created_at`,`updated_at`) VALUES
(1,'Admin Kampus','admin@kampus.test',NULL,NULL,'$2y$12$wKu8usxiYFu6C5XKNRQXIuenAabzrZ9ziNVzJ2Siu15s.LjSui0za','admin',1,'2026-12-22 08:00:00','2026-12-22 08:00:00'),
(2,'Budi Mahasiswa','budi@kampus.test',NULL,NULL,'$2y$12$wE5jn1ZlooDH72o9lYfeE.EMg1oV0R.mfKvAJ2QaRL8axwIse1DpC','admin',0,'2026-12-22 08:00:00','2026-12-22 08:00:00'),
(3,'Dika Pratama','dika@kampus.test',NULL,NULL,'$2y$12$JzMBHSC0u5/76IxAjnd6f.yCO82twiQxW0QgYzhLnPLxET/0yb6ZK','admin',0,'2026-12-22 08:00:00','2026-12-22 08:00:00'),
(4,'Siti Aminah','siti@kampus.test',NULL,NULL,'$2y$12$oHAfg8b4vp1ozG3eVgSmEuDJ6qpcIwts/g2eW.XAj5.AsVgM2uoPi','user',0,'2026-12-22 08:00:00','2026-12-22 08:00:00');

INSERT INTO `kategori` (`id`,`nama`,`deskripsi`,`created_at`,`updated_at`) VALUES
(1,'Pakaian','Kaos, hoodie, dan jaket','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(2,'Tas','Tote bag dan tas kampus','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(3,'Aksesori','Topi, gantungan kunci, pin, dan stiker','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(4,'Alat Tulis','Notebook, pulpen, dan buku catatan','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(5,'Peralatan Minum','Tumbler dan botol minum','2026-12-22 08:00:00','2026-12-22 08:00:00');

INSERT INTO `produk` (`id`,`user_id`,`kategori_id`,`nama`,`deskripsi`,`harga`,`stok`,`gambar`,`status`,`created_at`,`updated_at`) VALUES
(1,1,1,'Kaos Angkatan 2026','Kaos katun combed 30s dengan sablon plastisol awet. Tersedia ukuran S sampai XXL.',85000,50,'merch-kaos.jpg','tampil','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(2,1,1,'Hoodie Kampus','Hoodie fleece tebal dengan bordir logo kampus di dada. Hangat dan nyaman dipakai seharian.',175000,30,'merch-hoodie.jpg','tampil','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(3,4,2,'Tote Bag Kanvas','Tote bag kanvas sablon manual, muat laptop 14 inci dan buku kuliah.',45000,40,'merch-totebag.jpg','tampil','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(4,4,3,'Gantungan Kunci Akrilik','Gantungan kunci akrilik dua sisi dengan desain logo dan maskot kampus.',15000,120,'merch-gantungan.jpg','tampil','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(5,2,3,'Topi Baseball','Topi baseball dengan bordir logo, tali belakang bisa diatur.',55000,35,'merch-topi.jpg','tampil','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(6,2,4,'Notebook Hardcover','Notebook hardcover 100 lembar dengan tali elastis dan logo kampus di sampul.',35000,60,'merch-notebook.jpg','tampil','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(7,3,5,'Tumbler Stainless 450 ml','Tumbler stainless double wall, menjaga minuman tetap panas atau dingin hingga 6 jam.',95000,25,'merch-tumbler.jpg','tampil','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(8,3,3,'Pin Enamel Set','Satu set isi 3 pin enamel edisi terbatas. Masih tahap persiapan.',25000,80,'merch-pin.jpg','draft','2026-12-22 08:00:00','2026-12-22 08:00:00');

INSERT INTO `pengaturan` (`kunci`,`nilai`) VALUES
('nama_situs','Merch Kampus'),
('tagline','Toko merchandise resmi dan karya kreatif civitas kampus'),
('hero_judul','Bawa pulang kebanggaan kampusmu'),
('hero_teks','Kaos, hoodie, tote bag, tumbler, dan banyak lagi. Lihat koleksinya tanpa perlu akun, atau daftar untuk menjual merchandise buatanmu sendiri.'),
('email_kontak','admin@kampus.test'),
('telepon','0812-3456-7890'),
('alamat','Gedung Rektorat Lt. 1, Kampus Utama'),
('footer','© Merch Kampus. Tugas UAS Pemrograman Web.'),
('registrasi_dibuka','1'),
('tentang_judul','Tentang Merch Kampus'),
('tentang_isi','Merch Kampus adalah toko merchandise online milik civitas kampus. Kami memajang kaos angkatan, hoodie, tote bag, tumbler, dan berbagai suvenir bertema kampus dalam satu etalase.\n\nSiapa pun dapat melihat koleksi tanpa login. Mahasiswa yang mendaftar dapat menjual merchandise buatannya sendiri, sedangkan admin mengelola seluruh isi website.'),
('visi','Menjadi pusat merchandise kampus yang membanggakan, mudah diakses, dan terpercaya.'),
('misi','Menyediakan merchandise berkualitas dengan desain khas kampus.\nMemberi ruang bagi mahasiswa untuk berkarya dan berwirausaha.\nMenyediakan etalase online yang rapi, aman, dan mudah dipakai.');

INSERT INTO `galeri` (`id`,`judul`,`keterangan`,`gambar`,`created_at`,`updated_at`) VALUES
(1,'Peluncuran Koleksi','Peluncuran koleksi merchandise terbaru','galeri-peluncuran.jpg','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(2,'Proses Sablon Kaos','Proses sablon kaos angkatan di studio kampus','galeri-sablon.jpg','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(3,'Sesi Foto Produk','Pemotretan produk untuk katalog online','galeri-foto.jpg','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(4,'Bazar Merchandise','Bazar merchandise di halaman kampus','galeri-bazar.jpg','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(5,'Pengemasan Pesanan','Tim sedang mengemas pesanan pelanggan','galeri-kemas.jpg','2026-12-22 08:00:00','2026-12-22 08:00:00'),
(6,'Tim Kreatif Kampus','Mahasiswa kreator di balik desain merchandise','galeri-tim.jpg','2026-12-22 08:00:00','2026-12-22 08:00:00');

INSERT INTO `migrations` (`version`,`class`,`group`,`namespace`,`time`,`batch`) VALUES
('2026-11-25-061604','App\\Database\\Migrations\\CreateUsers','default','App',1766390400,1),
('2026-12-08-100001','App\\Database\\Migrations\\TambahKolomUsers','default','App',1766390400,1),
('2026-12-08-100002','App\\Database\\Migrations\\BuatKategori','default','App',1766390400,1),
('2026-12-08-100003','App\\Database\\Migrations\\BuatProduk','default','App',1766390400,1),
('2026-12-08-100004','App\\Database\\Migrations\\BuatPengaturan','default','App',1766390400,1),
('2026-12-22-100001','App\\Database\\Migrations\\BuatGaleri','default','App',1766390400,1),
('2026-12-22-100002','App\\Database\\Migrations\\TambahPengaturanTentang','default','App',1766390400,1);

SET FOREIGN_KEY_CHECKS = 1;
