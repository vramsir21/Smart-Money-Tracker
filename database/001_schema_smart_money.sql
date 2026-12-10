-- Skema Database Smart Money Tracker (CodeIgniter 3 + Ion Auth)
-- Standar: Prefix tb_, Audit Trail 6 kolom INT, Soft Delete, Anti-IDOR user_id
-- Akun Admin Default: admin@example.com / password
-- Akun Member Demo  : budi@example.com / password

CREATE DATABASE IF NOT EXISTS `db_smart_money`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_smart_money`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `tb_anggaran`;
DROP TABLE IF EXISTS `tb_transaksi`;
DROP TABLE IF EXISTS `tb_kategori`;
DROP TABLE IF EXISTS `tb_dompet`;
DROP TABLE IF EXISTS `tb_login_attempts`;
DROP TABLE IF EXISTS `tb_users_groups`;
DROP TABLE IF EXISTS `tb_users`;
DROP TABLE IF EXISTS `tb_groups`;

CREATE TABLE `tb_groups` (
  `id` MEDIUMINT(8) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(20) NOT NULL,
  `description` VARCHAR(100) NOT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_users` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` VARCHAR(45) NOT NULL,
  `username` VARCHAR(100) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `salt` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(254) NOT NULL,
  `activation_selector` VARCHAR(255) DEFAULT NULL,
  `activation_code` VARCHAR(255) DEFAULT NULL,
  `forgotten_password_selector` VARCHAR(255) DEFAULT NULL,
  `forgotten_password_code` VARCHAR(255) DEFAULT NULL,
  `forgotten_password_time` INT(11) UNSIGNED DEFAULT NULL,
  `remember_selector` VARCHAR(255) DEFAULT NULL,
  `remember_code` VARCHAR(255) DEFAULT NULL,
  `created_on` INT(11) UNSIGNED NOT NULL,
  `last_login` INT(11) UNSIGNED DEFAULT NULL,
  `active` TINYINT(1) UNSIGNED DEFAULT 1,
  `first_name` VARCHAR(50) DEFAULT NULL,
  `last_name` VARCHAR(50) DEFAULT NULL,
  `company` VARCHAR(100) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uc_email` (`email`),
  UNIQUE KEY `uc_username` (`username`),
  UNIQUE KEY `uc_activation_selector` (`activation_selector`),
  UNIQUE KEY `uc_forgotten_password_selector` (`forgotten_password_selector`),
  UNIQUE KEY `uc_remember_selector` (`remember_selector`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_users_groups` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) UNSIGNED NOT NULL,
  `group_id` MEDIUMINT(8) UNSIGNED NOT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uc_users_groups` (`user_id`, `group_id`),
  KEY `fk_users_groups_users_idx` (`user_id`),
  KEY `fk_users_groups_groups_idx` (`group_id`),
  CONSTRAINT `fk_users_groups_users` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
  CONSTRAINT `fk_users_groups_groups` FOREIGN KEY (`group_id`) REFERENCES `tb_groups` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_login_attempts` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` VARCHAR(45) NOT NULL,
  `login` VARCHAR(100) NOT NULL,
  `time` INT(11) UNSIGNED DEFAULT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_login_attempts` (`ip_address`, `login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_dompet` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) UNSIGNED NOT NULL,
  `nama_dompet` VARCHAR(100) NOT NULL,
  `tipe_dompet` ENUM('tunai', 'bank', 'ewallet', 'investasi') NOT NULL DEFAULT 'bank',
  `nomor_rekening` VARCHAR(50) DEFAULT NULL,
  `saldo_awal` BIGINT NOT NULL DEFAULT 0,
  `saldo` BIGINT NOT NULL DEFAULT 0,
  `warna_label` VARCHAR(20) NOT NULL DEFAULT '#2563eb',
  `keterangan` VARCHAR(255) DEFAULT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_dompet_user` (`user_id`, `deleted_at`),
  CONSTRAINT `fk_dompet_user` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_kategori` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) UNSIGNED NOT NULL,
  `nama_kategori` VARCHAR(100) NOT NULL,
  `jenis` ENUM('pemasukan', 'pengeluaran') NOT NULL DEFAULT 'pengeluaran',
  `warna_label` VARCHAR(20) NOT NULL DEFAULT '#64748b',
  `deskripsi` VARCHAR(255) DEFAULT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_kategori_user_jenis` (`user_id`, `jenis`, `deleted_at`),
  CONSTRAINT `fk_kategori_user` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_transaksi` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) UNSIGNED NOT NULL,
  `dompet_id` INT(11) UNSIGNED NOT NULL,
  `kategori_id` INT(11) UNSIGNED NOT NULL,
  `kode_transaksi` VARCHAR(40) NOT NULL,
  `jenis` ENUM('pemasukan', 'pengeluaran') NOT NULL,
  `nominal` BIGINT UNSIGNED NOT NULL,
  `tanggal_transaksi` DATE NOT NULL,
  `deskripsi` VARCHAR(255) NOT NULL,
  `catatan` TEXT DEFAULT NULL,
  `file_struk` VARCHAR(255) DEFAULT NULL,
  `sumber_input` ENUM('manual', 'csv_import', 'ai_assist') NOT NULL DEFAULT 'manual',
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_transaksi_user_tgl` (`user_id`, `tanggal_transaksi`, `deleted_at`),
  KEY `idx_transaksi_dompet` (`dompet_id`, `deleted_at`),
  KEY `idx_transaksi_kategori` (`kategori_id`, `deleted_at`),
  CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
  CONSTRAINT `fk_transaksi_dompet` FOREIGN KEY (`dompet_id`) REFERENCES `tb_dompet` (`id`) ON DELETE RESTRICT ON UPDATE NO ACTION,
  CONSTRAINT `fk_transaksi_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `tb_kategori` (`id`) ON DELETE RESTRICT ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_anggaran` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) UNSIGNED NOT NULL,
  `kategori_id` INT(11) UNSIGNED NOT NULL,
  `bulan` TINYINT UNSIGNED NOT NULL,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `batas_nominal` BIGINT UNSIGNED NOT NULL,
  `catatan` VARCHAR(255) DEFAULT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_anggaran_periode` (`user_id`, `tahun`, `bulan`, `deleted_at`),
  CONSTRAINT `fk_anggaran_user` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
  CONSTRAINT `fk_anggaran_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `tb_kategori` (`id`) ON DELETE RESTRICT ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- Seed Groups
INSERT INTO `tb_groups` (`id`, `name`, `description`, `created_at`, `created_by`) VALUES
(1, 'admin', 'Administrator Sistem', UNIX_TIMESTAMP(), 1),
(2, 'members', 'Pengguna Standar', UNIX_TIMESTAMP(), 1);

-- Seed Users (Password: 'password', BCRYPT cost 10)
INSERT INTO `tb_users` (`id`, `ip_address`, `username`, `password`, `email`, `created_on`, `active`, `first_name`, `last_name`, `phone`, `created_at`, `created_by`) VALUES
(1, '127.0.0.1', 'administrator', '$2y$10$CYbi2WANcFLEwmSZhrpjGeFZPvtOXhNfc7.vFHA9g5BopcrGr0h3S', 'admin@example.com', UNIX_TIMESTAMP(), 1, 'Admin', 'Utama', '081234567890', UNIX_TIMESTAMP(), 1),
(2, '127.0.0.1', 'budi_santoso', '$2y$10$CYbi2WANcFLEwmSZhrpjGeFZPvtOXhNfc7.vFHA9g5BopcrGr0h3S', 'budi@example.com', UNIX_TIMESTAMP(), 1, 'Budi', 'Santoso', '081298765432', UNIX_TIMESTAMP(), 1);

INSERT INTO `tb_users_groups` (`id`, `user_id`, `group_id`, `created_at`, `created_by`) VALUES
(1, 1, 1, UNIX_TIMESTAMP(), 1),
(2, 2, 2, UNIX_TIMESTAMP(), 1);

-- Seed Dompet User 1 & User 2
INSERT INTO `tb_dompet` (`id`, `user_id`, `nama_dompet`, `tipe_dompet`, `nomor_rekening`, `saldo_awal`, `saldo`, `warna_label`, `keterangan`, `created_at`, `created_by`) VALUES
(1, 1, 'Bank BCA Utama', 'bank', '5210-8891-22', 5000000, 5000000, '#2563eb', 'Rekening gaji dan operasional utama', UNIX_TIMESTAMP(), 1),
(2, 1, 'Dompet Tunai Harian', 'tunai', '-', 750000, 750000, '#16a34a', 'Uang tunai harian', UNIX_TIMESTAMP(), 1),
(3, 1, 'GoPay & QRIS', 'ewallet', '081234567890', 600000, 600000, '#0284c7', 'Transaksi cepat dan transportasi', UNIX_TIMESTAMP(), 1),
(4, 2, 'Bank Mandiri Budi', 'bank', '1330-0011-99', 2500000, 2500000, '#2563eb', 'Rekening pribadi Budi', UNIX_TIMESTAMP(), 2);

-- Seed Kategori User 1 & User 2
INSERT INTO `tb_kategori` (`id`, `user_id`, `nama_kategori`, `jenis`, `warna_label`, `deskripsi`, `created_at`, `created_by`) VALUES
(1, 1, 'Gaji Bulanan', 'pemasukan', '#16a34a', 'Pemasukan gaji tetap bulanan', UNIX_TIMESTAMP(), 1),
(2, 1, 'Proyek Freelance', 'pemasukan', '#0284c7', 'Pendapatan jasa dan konsultasi', UNIX_TIMESTAMP(), 1),
(3, 1, 'Dividen & Cashback', 'pemasukan', '#0d9488', 'Imbal hasil investasi dan cashback', UNIX_TIMESTAMP(), 1),
(4, 1, 'Makanan & Minuman', 'pengeluaran', '#dc2626', 'Makan harian, kopi, dan kebutuhan dapur', UNIX_TIMESTAMP(), 1),
(5, 1, 'Transportasi', 'pengeluaran', '#d97706', 'BBM, tol, parkir, dan ojek online', UNIX_TIMESTAMP(), 1),
(6, 1, 'Tagihan & Utilitas', 'pengeluaran', '#7c3aed', 'Listrik, air, internet, dan pulsa', UNIX_TIMESTAMP(), 1),
(7, 1, 'Belanja Kebutuhan', 'pengeluaran', '#2563eb', 'Belanja bulanan dan rumah tangga', UNIX_TIMESTAMP(), 1),
(8, 1, 'Kesehatan & Hiburan', 'pengeluaran', '#db2777', 'Obat-obatan, olahraga, dan hiburan', UNIX_TIMESTAMP(), 1),
(9, 2, 'Gaji Budi', 'pemasukan', '#16a34a', 'Pemasukan gaji Budi', UNIX_TIMESTAMP(), 2),
(10, 2, 'Makan Budi', 'pengeluaran', '#dc2626', 'Pengeluaran makan Budi', UNIX_TIMESTAMP(), 2);

-- Seed Transaksi (4 bulan terakhir sampai hari ini)
INSERT INTO `tb_transaksi` (`id`, `user_id`, `dompet_id`, `kategori_id`, `kode_transaksi`, `jenis`, `nominal`, `tanggal_transaksi`, `deskripsi`, `catatan`, `sumber_input`, `created_at`, `created_by`) VALUES
(1, 1, 1, 1, 'TRX-SEED-001', 'pemasukan', 12000000, DATE_SUB(CURDATE(), INTERVAL 90 DAY), 'Gaji bulanan periode lalu', 'Transfer payroll bulanan', 'manual', UNIX_TIMESTAMP(), 1),
(2, 1, 1, 6, 'TRX-SEED-002', 'pengeluaran', 950000, DATE_SUB(CURDATE(), INTERVAL 85 DAY), 'Tagihan listrik dan internet rumah', 'Auto debit bulanan', 'manual', UNIX_TIMESTAMP(), 1),
(3, 1, 2, 4, 'TRX-SEED-003', 'pengeluaran', 450000, DATE_SUB(CURDATE(), INTERVAL 70 DAY), 'Belanja makan mingguan', 'Kebutuhan dapur', 'manual', UNIX_TIMESTAMP(), 1),
(4, 1, 1, 1, 'TRX-SEED-004', 'pemasukan', 12000000, DATE_SUB(CURDATE(), INTERVAL 60 DAY), 'Gaji bulanan', 'Transfer payroll', 'manual', UNIX_TIMESTAMP(), 1),
(5, 1, 1, 2, 'TRX-SEED-005', 'pemasukan', 3500000, DATE_SUB(CURDATE(), INTERVAL 52 DAY), 'Pembayaran proyek web UMKM', 'Termin pelunasan klien', 'manual', UNIX_TIMESTAMP(), 1),
(6, 1, 3, 5, 'TRX-SEED-006', 'pengeluaran', 320000, DATE_SUB(CURDATE(), INTERVAL 40 DAY), 'Isi saldo tol dan transportasi online', 'Mobilitas kerja', 'manual', UNIX_TIMESTAMP(), 1),
(7, 1, 1, 1, 'TRX-SEED-007', 'pemasukan', 12500000, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 'Gaji bulanan', 'Transfer payroll', 'manual', UNIX_TIMESTAMP(), 1),
(8, 1, 1, 7, 'TRX-SEED-008', 'pengeluaran', 1450000, DATE_SUB(CURDATE(), INTERVAL 24 DAY), 'Belanja bulanan supermarket', 'Stok kebutuhan rumah tangga', 'manual', UNIX_TIMESTAMP(), 1),
(9, 1, 1, 1, 'TRX-SEED-009', 'pemasukan', 12500000, DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'Gaji bulan berjalan', 'Transfer payroll utama', 'manual', UNIX_TIMESTAMP(), 1),
(10, 1, 3, 4, 'TRX-SEED-010', 'pengeluaran', 185000, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Makan siang tim dan kopi', 'Pembayaran QRIS', 'manual', UNIX_TIMESTAMP(), 1),
(11, 1, 2, 5, 'TRX-SEED-011', 'pengeluaran', 150000, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Isi bensin Pertamax SPBU', 'Kendaraan operasional', 'manual', UNIX_TIMESTAMP(), 1),
(12, 1, 1, 6, 'TRX-SEED-012', 'pengeluaran', 650000, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Tagihan internet fiber dan token PLN', 'Pembayaran rutin bulanan', 'manual', UNIX_TIMESTAMP(), 1),
(13, 2, 4, 10, 'TRX-SEED-013', 'pengeluaran', 125000, CURDATE(), 'Makan malam keluarga', 'Data isolasi user kedua', 'manual', UNIX_TIMESTAMP(), 2);

-- Rekonsiliasi saldo dompet agar konsisten dengan transaksi seed
UPDATE `tb_dompet` d
LEFT JOIN (
    SELECT
        t.dompet_id,
        SUM(CASE WHEN t.jenis = 'pemasukan' THEN t.nominal ELSE 0 END) AS total_masuk,
        SUM(CASE WHEN t.jenis = 'pengeluaran' THEN t.nominal ELSE 0 END) AS total_keluar
    FROM `tb_transaksi` t
    WHERE t.deleted_at IS NULL
    GROUP BY t.dompet_id
) agg ON agg.dompet_id = d.id
SET d.saldo = d.saldo_awal + COALESCE(agg.total_masuk, 0) - COALESCE(agg.total_keluar, 0);

-- Seed Anggaran bulan berjalan untuk User 1
INSERT INTO `tb_anggaran` (`id`, `user_id`, `kategori_id`, `bulan`, `tahun`, `batas_nominal`, `catatan`, `created_at`, `created_by`) VALUES
(1, 1, 4, MONTH(CURDATE()), YEAR(CURDATE()), 2500000, 'Batas anggaran makan dan minum bulan ini', UNIX_TIMESTAMP(), 1),
(2, 1, 5, MONTH(CURDATE()), YEAR(CURDATE()), 1000000, 'Batas anggaran transportasi bulanan', UNIX_TIMESTAMP(), 1),
(3, 1, 6, MONTH(CURDATE()), YEAR(CURDATE()), 1500000, 'Batas tagihan listrik, air, dan internet', UNIX_TIMESTAMP(), 1),
(4, 1, 7, MONTH(CURDATE()), YEAR(CURDATE()), 2000000, 'Batas belanja kebutuhan rumah tangga', UNIX_TIMESTAMP(), 1);
