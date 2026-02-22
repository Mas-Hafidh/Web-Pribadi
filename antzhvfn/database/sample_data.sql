-- Sample Data untuk Antzhvfn
-- File ini berisi contoh data untuk testing

USE antzhvfn;

-- Hapus data lama jika ada
TRUNCATE TABLE writings;
TRUNCATE TABLE gallery;

-- Insert sample writings
INSERT INTO `writings` (`title`, `summary`, `content`, `is_draft`, `is_private`, `created_at`) VALUES
(
    'Selamat Datang di Antzhvfn',
    'Tulisan pembuka yang menjelaskan tentang website ini dan tujuannya.',
    'Selamat datang di ruang personal saya.\n\nWebsite ini adalah tempat di mana saya menuangkan pikiran, opini, dan refleksi pribadi tentang berbagai hal yang menarik perhatian saya. Dari isu-isu terkini, humor sehari-hari, hingga pengamatan sederhana tentang kehidupan.\n\nSaya percaya bahwa menulis adalah cara terbaik untuk memahami diri sendiri dan dunia di sekitar kita. Melalui tulisan, saya berusaha mengeksplorasi ide-ide, mempertanyakan asumsi, dan berbagi perspektif yang mungkin berbeda.\n\nTerima kasih sudah berkunjung. Selamat membaca!',
    0,
    0,
    NOW()
),
(
    'Tentang Kopi dan Produktivitas',
    'Refleksi tentang hubungan antara kopi, kreativitas, dan mitos produktivitas.',
    'Saya tidak ingat kapan pertama kali saya mulai minum kopi. Yang saya ingat adalah bagaimana kopi menjadi bagian dari ritual pagi yang tidak bisa ditinggalkan.\n\nBanyak orang mengatakan kopi membuat mereka lebih produktif. Tapi apa benar? Atau kita hanya percaya pada narasi yang kita ciptakan sendiri?\n\nMungkin kopi bukan tentang produktivitas. Mungkin kopi adalah tentang ritual, tentang moment kecil di pagi hari di mana kita bisa berhenti sejenak sebelum menghadapi kesibukan hari.\n\nAtau mungkin saya hanya overthinking sambil menikmati secangkir kopi.',
    0,
    0,
    DATE_SUB(NOW(), INTERVAL 3 DAY)
),
(
    'Draft: Ide Tulisan Tentang Teknologi',
    'Ini adalah draft untuk tulisan tentang dampak teknologi dalam kehidupan sehari-hari.',
    'Catatan:\n- Bahas tentang smartphone addiction\n- Paradox of choice di era digital\n- FOMO dan social media\n- Digital minimalism\n\nMasih perlu riset lebih lanjut...',
    1,
    0,
    DATE_SUB(NOW(), INTERVAL 1 DAY)
),
(
    'Catatan Private: Refleksi Pribadi',
    'Ini adalah tulisan pribadi yang tidak untuk dipublikasikan.',
    'Beberapa hal yang saya pelajari hari ini:\n\n1. Tidak semua yang kita pikirkan perlu dibagikan\n2. Menulis untuk diri sendiri itu penting\n3. Proses lebih penting dari hasil\n\nCatatan ini hanya untuk arsip pribadi.',
    0,
    1,
    DATE_SUB(NOW(), INTERVAL 5 DAY)
);

-- Informasi
SELECT 'Sample data berhasil diinsert!' as message;
SELECT COUNT(*) as total_writings FROM writings;
SELECT COUNT(*) as published_writings FROM writings WHERE is_draft = 0 AND is_private = 0;
