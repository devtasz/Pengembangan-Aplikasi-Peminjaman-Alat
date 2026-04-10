-- ============================================================
-- DATABASE: peminjaman_alat
-- Aplikasi Peminjaman Alat - SMK Rekayasa Perangkat Lunak
-- Tahun Pelajaran 2025/2026
-- ============================================================

CREATE DATABASE IF NOT EXISTS `peminjaman_alat` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `peminjaman_alat`;

-- Tabel users
CREATE TABLE `users` (
  `id_user` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','peminjam') NOT NULL DEFAULT 'peminjam',
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel kategoris
CREATE TABLE `kategoris` (
  `id_kategori` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel alats
CREATE TABLE `alats` (
  `id_alat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_kategori` bigint(20) UNSIGNED NOT NULL,
  `nama_alat` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `lokasi` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_alat`),
  FOREIGN KEY (`id_kategori`) REFERENCES `kategoris`(`id_kategori`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel peminjamans
CREATE TABLE `peminjamans` (
  `id_peminjaman` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `status` enum('menunggu','disetujui','ditolak','dipinjam','dikembalikan') NOT NULL DEFAULT 'menunggu',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_peminjaman`),
  FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel detail_peminjamans
CREATE TABLE `detail_peminjamans` (
  `id_detail` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_peminjaman` bigint(20) UNSIGNED NOT NULL,
  `id_alat` bigint(20) UNSIGNED NOT NULL,
  `jumlah` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_detail`),
  FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjamans`(`id_peminjaman`) ON DELETE CASCADE,
  FOREIGN KEY (`id_alat`) REFERENCES `alats`(`id_alat`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel pengembalians
CREATE TABLE `pengembalians` (
  `id_pengembalian` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_peminjaman` bigint(20) UNSIGNED NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `denda` double NOT NULL DEFAULT 0,
  `hari_terlambat` int(11) NOT NULL DEFAULT 0,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pengembalian`),
  FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjamans`(`id_peminjaman`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel log_aktivitas
CREATE TABLE `log_aktivitas` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` bigint(20) UNSIGNED DEFAULT NULL,
  `aktivitas` varchar(255) NOT NULL,
  `modul` varchar(100) DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- STORED PROCEDURE: proses_pengembalian
-- ============================================================
DELIMITER $$
CREATE PROCEDURE `proses_pengembalian`(
    IN p_id_peminjaman INT,
    IN p_tanggal_kembali DATE,
    IN p_catatan TEXT
)
BEGIN
    DECLARE v_jatuh_tempo DATE;
    DECLARE v_hari_terlambat INT DEFAULT 0;
    DECLARE v_denda DOUBLE DEFAULT 0;

    START TRANSACTION;

    SELECT tanggal_jatuh_tempo INTO v_jatuh_tempo
    FROM peminjamans WHERE id_peminjaman = p_id_peminjaman;

    IF p_tanggal_kembali > v_jatuh_tempo THEN
        SET v_hari_terlambat = DATEDIFF(p_tanggal_kembali, v_jatuh_tempo);
        SET v_denda = v_hari_terlambat * 5000;
    END IF;

    INSERT INTO pengembalians (id_peminjaman, tanggal_kembali, denda, hari_terlambat, catatan, created_at, updated_at)
    VALUES (p_id_peminjaman, p_tanggal_kembali, v_denda, v_hari_terlambat, p_catatan, NOW(), NOW());

    UPDATE peminjamans SET status = 'dikembalikan', updated_at = NOW()
    WHERE id_peminjaman = p_id_peminjaman;

    COMMIT;
END$$
DELIMITER ;

-- ============================================================
-- FUNCTION: hitung_denda
-- ============================================================
DELIMITER $$
CREATE FUNCTION `hitung_denda`(
    p_jatuh_tempo DATE,
    p_tanggal_kembali DATE
) RETURNS DOUBLE
DETERMINISTIC
BEGIN
    DECLARE v_hari INT DEFAULT 0;
    IF p_tanggal_kembali > p_jatuh_tempo THEN
        SET v_hari = DATEDIFF(p_tanggal_kembali, p_jatuh_tempo);
    END IF;
    RETURN v_hari * 5000;
END$$
DELIMITER ;

-- ============================================================
-- TRIGGER: after_pengembalian_insert - update stok alat
-- ============================================================
DELIMITER $$
CREATE TRIGGER `after_pengembalian_insert`
AFTER INSERT ON `pengembalians`
FOR EACH ROW
BEGIN
    UPDATE alats a
    INNER JOIN detail_peminjamans dp ON dp.id_alat = a.id_alat
    SET a.stok = a.stok + dp.jumlah
    WHERE dp.id_peminjaman = NEW.id_peminjaman;
END$$
DELIMITER ;

-- ============================================================
-- TRIGGER: before_peminjaman_setujui - cek stok
-- ============================================================
DELIMITER $$
CREATE TRIGGER `before_detail_peminjaman_insert`
BEFORE INSERT ON `detail_peminjamans`
FOR EACH ROW
BEGIN
    DECLARE v_stok INT;
    SELECT stok INTO v_stok FROM alats WHERE id_alat = NEW.id_alat;
    IF v_stok < NEW.jumlah THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok alat tidak mencukupi';
    END IF;
END$$
DELIMITER ;
