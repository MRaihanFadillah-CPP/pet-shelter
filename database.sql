-- ============================================================
-- DATABASE APLIKASI PET SHELTER
-- Nama database : db_pet_shelter
-- Deskripsi     : Website informasi & adopsi hewan peliharaan
-- Cara impor     : phpMyAdmin > Import > pilih file ini
--                  atau: mysql -u root -p < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_pet_shelter`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `db_pet_shelter`;

SET NAMES utf8mb4;

-- Hapus tabel lama agar impor ulang selalu bersih.
DROP TABLE IF EXISTS `hewan_adopsi`;
DROP TABLE IF EXISTS `admins`;
DROP TABLE IF EXISTS `sessions`;

-- ------------------------------------------------------------
-- Tabel: admins
-- ------------------------------------------------------------
CREATE TABLE `admins` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_admins_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel: hewan_adopsi
-- ------------------------------------------------------------
CREATE TABLE `hewan_adopsi` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `nama_hewan` VARCHAR(100) NOT NULL,
    `jenis` ENUM('Kucing', 'Anjing', 'Lainnya') NOT NULL,
    `umur` VARCHAR(50) NOT NULL,
    `status_vaksin` ENUM('Sudah Vaksin', 'Belum Vaksin') NOT NULL,
    `status_adopsi` ENUM('Tersedia', 'Sudah Diadopsi') NOT NULL DEFAULT 'Tersedia',
    `deskripsi` TEXT NOT NULL,
    `foto` MEDIUMTEXT NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_hewan_status_adopsi` (`status_adopsi`),
    KEY `idx_hewan_jenis` (`jenis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel: sessions
-- Dipakai saat SESSION_DRIVER=db (otomatis di Vercel/serverless).
-- ------------------------------------------------------------
CREATE TABLE `sessions` (
    `id` VARCHAR(128) NOT NULL,
    `data` MEDIUMBLOB NOT NULL,
    `last_activity` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_sessions_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Data admin awal
-- Username : admin
-- Password : admin123
-- Hash dibuat dengan password_hash('admin123', PASSWORD_DEFAULT)
-- ------------------------------------------------------------
INSERT INTO `admins` (`username`, `password_hash`) VALUES
('admin', '$2y$10$O8jrs5.PpqCBTiyCwd8w4Oh/vu2hjKHszeJcaqGAczgAPZLrXrVk6');

-- ------------------------------------------------------------
-- Data contoh hewan (6 baris)
-- Foto menggunakan placeholder SVG lokal di folder /uploads
-- ------------------------------------------------------------
INSERT INTO `hewan_adopsi`
    (`nama_hewan`, `jenis`, `umur`, `status_vaksin`, `status_adopsi`, `deskripsi`, `foto`, `created_at`)
VALUES
(
    'Oreo',
    'Kucing',
    '4 Bulan',
    'Sudah Vaksin',
    'Tersedia',
    'Oreo adalah kucing jantan hitam putih yang aktif dan suka bermain bola kecil. Ia sudah terbiasa menggunakan litter box, ramah dengan anak-anak, dan siap mencari keluarga yang penyayang.',
    'kucing-oreo.svg',
    DATE_SUB(NOW(), INTERVAL 6 DAY)
),
(
    'Mochi',
    'Kucing',
    '1 Tahun 2 Bulan',
    'Sudah Vaksin',
    'Tersedia',
    'Mochi adalah kucing betina berwarna oranye yang tenang dan manja. Ia senang duduk di pangkuan dan sudah steril. Cocok untuk penghuni apartemen yang mencari teman santai.',
    'kucing-mochi.svg',
    DATE_SUB(NOW(), INTERVAL 5 DAY)
),
(
    'Bruno',
    'Anjing',
    '2 Tahun',
    'Sudah Vaksin',
    'Sudah Diadopsi',
    'Bruno adalah anjing jantan berukuran sedang yang energik dan pintar. Ia sudah dilatih duduk dan berjalan dengan tali, serta sangat setia kepada pemiliknya.',
    'anjing-bruno.svg',
    DATE_SUB(NOW(), INTERVAL 4 DAY)
),
(
    'Luna',
    'Kucing',
    '8 Bulan',
    'Belum Vaksin',
    'Tersedia',
    'Luna adalah kucing betina berbulu abu-abu yang pemalu namun lembut. Ia butuh waktu untuk beradaptasi, tetapi akan sangat lengket setelah merasa aman.',
    'kucing-luna.svg',
    DATE_SUB(NOW(), INTERVAL 3 DAY)
),
(
    'Coco',
    'Anjing',
    '1 Tahun 5 Bulan',
    'Sudah Vaksin',
    'Tersedia',
    'Coco adalah anjing betina berwarna keemasan yang ceria dan ramah. Ia suka bermain di taman, cocok untuk keluarga aktif, dan sudah mendapatkan vaksin lengkap.',
    'anjing-coco.svg',
    DATE_SUB(NOW(), INTERVAL 2 DAY)
),
(
    'Rocky',
    'Anjing',
    '3 Tahun',
    'Sudah Vaksin',
    'Sudah Diadopsi',
    'Rocky adalah anjing jantan berbulu tebal yang tenang dan protektif. Ia sudah terbiasa hidup bersama anak-anak dan kini telah menemukan rumah barunya.',
    'anjing-rocky.svg',
    DATE_SUB(NOW(), INTERVAL 1 DAY)
);
