-- Database Setup untuk Antzhvfn
-- Jalankan script ini untuk membuat database dan tabel

-- Buat database
CREATE DATABASE IF NOT EXISTS antzhvfn CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE antzhvfn;

-- Tabel Writings
CREATE TABLE IF NOT EXISTS `writings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `is_draft` tinyint(1) NOT NULL DEFAULT 0,
  `is_private` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_status` (`is_draft`, `is_private`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Gallery
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data (opsional)
INSERT INTO `writings` (`title`, `summary`, `content`, `is_draft`, `is_private`) VALUES
('Selamat Datang di Antzhvfn', 'Tulisan pertama di website personal ini.', 
'Ini adalah tulisan pertama saya di website personal ini.\n\nWebsite ini adalah ruang pribadi saya untuk menuangkan pikiran, opini, dan refleksi tentang berbagai hal yang menarik perhatian. Dari isu-isu terkini, humor sehari-hari, hingga pengamatan sederhana tentang kehidupan.\n\nSaya berharap tulisan-tulisan di sini bisa menjadi bahan renungan, hiburan, atau sekadar bacaan ringan untuk mengisi waktu luang Anda.\n\nSelamat membaca!', 
0, 0);

-- Success message
SELECT 'Database antzhvfn berhasil dibuat!' as message;
