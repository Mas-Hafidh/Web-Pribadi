-- ============================================================
-- Antzhvfn - Complete Database Setup v1.1.0
-- 
-- CARA PAKAI:
-- 1. Buka phpMyAdmin
-- 2. Klik tab "SQL"
-- 3. Paste seluruh isi file ini
-- 4. Klik "Go"
--
-- PERHATIAN: Script ini akan MENGHAPUS database lama
--            dan membuat ulang dari awal
-- ============================================================

-- Hapus database lama jika ada
DROP DATABASE IF EXISTS antzhvfn;

-- Buat database baru
CREATE DATABASE antzhvfn
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE antzhvfn;

-- ============================================================
-- Tabel: writings
-- Menyimpan semua tulisan/artikel
-- ============================================================
CREATE TABLE `writings` (
  `id`             bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`          varchar(255)        NOT NULL,
  `summary`        text                DEFAULT NULL,
  `content`        longtext            NOT NULL,
  `featured_image` varchar(255)        DEFAULT NULL,
  `is_draft`       tinyint(1)          NOT NULL DEFAULT 0,
  `is_private`     tinyint(1)          NOT NULL DEFAULT 0,
  `created_at`     timestamp           NULL DEFAULT current_timestamp(),
  `updated_at`     timestamp           NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_status` (`is_draft`, `is_private`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel: gallery
-- Menyimpan foto-foto galeri
-- ============================================================
CREATE TABLE `gallery` (
  `id`          bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `filename`    varchar(255)        NOT NULL,
  `album_name`  varchar(255)        DEFAULT NULL,
  `title`       varchar(255)        DEFAULT NULL,
  `description` text                DEFAULT NULL,
  `created_at`  timestamp           NULL DEFAULT current_timestamp(),
  `updated_at`  timestamp           NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_album_name` (`album_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Sample Data: writings
-- ============================================================
INSERT INTO `writings` (`title`, `summary`, `content`, `featured_image`, `is_draft`, `is_private`, `created_at`) VALUES
(
    'Selamat Datang di Antzhvfn',
    'Tulisan pembuka yang menjelaskan tentang website ini dan tujuannya.',
    'Selamat datang di ruang personal saya.\n\nWebsite ini adalah tempat di mana saya menuangkan pikiran, opini, dan refleksi pribadi tentang berbagai hal yang menarik perhatian saya. Dari isu-isu terkini, humor sehari-hari, hingga pengamatan sederhana tentang kehidupan.\n\nSaya percaya bahwa menulis adalah cara terbaik untuk memahami diri sendiri dan dunia di sekitar kita. Melalui tulisan, saya berusaha mengeksplorasi ide-ide, mempertanyakan asumsi, dan berbagi perspektif yang mungkin berbeda.\n\nTerima kasih sudah berkunjung. Selamat membaca!',
    NULL,
    0,
    0,
    NOW()
),
(
    'Tentang Kopi dan Produktivitas',
    'Refleksi tentang hubungan antara kopi, kreativitas, dan mitos produktivitas.',
    'Saya tidak ingat kapan pertama kali saya mulai minum kopi. Yang saya ingat adalah bagaimana kopi menjadi bagian dari ritual pagi yang tidak bisa ditinggalkan.\n\nBanyak orang mengatakan kopi membuat mereka lebih produktif. Tapi apa benar? Atau kita hanya percaya pada narasi yang kita ciptakan sendiri?\n\nMungkin kopi bukan tentang produktivitas. Mungkin kopi adalah tentang ritual, tentang moment kecil di pagi hari di mana kita bisa berhenti sejenak sebelum menghadapi kesibukan hari.\n\nAtau mungkin saya hanya overthinking sambil menikmati secangkir kopi.',
    NULL,
    0,
    0,
    DATE_SUB(NOW(), INTERVAL 3 DAY)
),
(
    'Draft: Ide Tulisan Tentang Teknologi',
    'Ini adalah draft untuk tulisan tentang dampak teknologi dalam kehidupan sehari-hari.',
    'Catatan:\n- Bahas tentang smartphone addiction\n- Paradox of choice di era digital\n- FOMO dan social media\n- Digital minimalism\n\nMasih perlu riset lebih lanjut...',
    NULL,
    1,
    0,
    DATE_SUB(NOW(), INTERVAL 1 DAY)
),
(
    'Catatan Private: Refleksi Pribadi',
    'Ini adalah tulisan pribadi yang tidak untuk dipublikasikan.',
    'Beberapa hal yang saya pelajari hari ini:\n\n1. Tidak semua yang kita pikirkan perlu dibagikan\n2. Menulis untuk diri sendiri itu penting\n3. Proses lebih penting dari hasil\n\nCatatan ini hanya untuk arsip pribadi.',
    NULL,
    0,
    1,
    DATE_SUB(NOW(), INTERVAL 5 DAY)
);

-- ============================================================
-- Verifikasi
-- ============================================================
SELECT 'Database antzhvfn v1.1.0 berhasil dibuat!' AS status;
SELECT COUNT(*) AS total_writings FROM writings;
SELECT COUNT(*) AS published_writings FROM writings WHERE is_draft = 0 AND is_private = 0;
SELECT COUNT(*) AS total_photos FROM gallery;
