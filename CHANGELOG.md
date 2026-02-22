# Changelog

Semua perubahan penting pada project ini akan didokumentasikan di file ini.

## [1.0.0] - 2026-01-31

### Initial Release

#### Fitur Publik
- Halaman About dengan narasi personal
- Halaman Writings dengan daftar tulisan
- Halaman detail tulisan dengan Mode Fokus
- Halaman Gallery dengan grid foto
- Halaman Playground (placeholder)
- Halaman Contact

#### Admin Panel
- Sistem login admin
- Dashboard dengan statistik
- CRUD writings dengan status Draft & Private
- Upload dan manajemen gallery
- Interface minimalis dan user-friendly

#### Design
- Desain minimalis dengan dominasi warna putih
- Aksen abu-abu muda dan tua
- Fokus pada keterbacaan dan whitespace
- Responsive design untuk mobile dan desktop

#### Technical
- Built dengan PHP native (Laravel-style)
- MySQL/MariaDB database
- Blade-like template engine
- Simple routing system
- Session-based authentication
- File upload handling

### Planned Features (Future)
- [ ] Markdown support untuk writings
- [ ] Search functionality
- [ ] Tags/Categories untuk writings
- [ ] RSS feed
- [ ] Dark mode
- [ ] Analytics dashboard
- [ ] Export writings ke PDF
- [ ] Playground experiments
- [ ] Better SEO optimization
- [ ] Image optimization
- [ ] Caching system

---

## Version Format

Format: [MAJOR.MINOR.PATCH]

- **MAJOR**: Breaking changes
- **MINOR**: New features (backward compatible)
- **PATCH**: Bug fixes

---

**Catatan**: Untuk update selanjutnya, tambahkan entry baru di atas bagian ini.

## [1.1.0] - 2026-02-11

### Added
- **Featured Image untuk Tulisan**
  - Setiap tulisan dapat memiliki gambar unggulan
  - Upload gambar di form admin (max 5MB)
  - Tampil di halaman detail dan mode fokus
  - Auto-delete gambar lama saat update dengan gambar baru

- **Dekorasi Estetik pada Mode Fokus**
  - 4 gradient blur dekoratif di sudut layar
  - Warna: ungu, biru dengan opacity 15%
  - Featured image juga ditampilkan di mode fokus
  - Pengalaman membaca lebih tenang dan estetis

- **Album untuk Galeri**
  - Organisir foto ke dalam album
  - Filter foto berdasarkan album
  - Autocomplete album name di form upload
  - Album badge di admin panel

- **Galeri Grid 4 Kolom**
  - Layout grid 4 kolom yang lebih terstruktur
  - Aspect ratio 1:1 untuk semua foto
  - Responsive: 4 kolom (desktop), 3 kolom (tablet), 2 kolom (mobile)
  - Hover effect dengan scale dan shadow

- **Modal Instagram-Style**
  - Desain modal mirip Instagram
  - Foto besar di kiri, caption di kanan
  - Support line breaks pada caption
  - Backdrop gelap semi-transparan
  - Tombol close yang elegant
  - Responsive layout untuk mobile

### Changed
- Database: Tambah kolom `featured_image` di tabel `writings`
- Database: Tambah kolom `album_name` dan index di tabel `gallery`
- Upload directory: Tambah folder `public/uploads/writings`
- Gallery.js: Update untuk mendukung modal Instagram-style
- Style.css: Tambah 300+ baris CSS untuk fitur baru

### Fixed
- Gallery modal sekarang prevent body scroll
- Improved close modal functionality dengan multiple methods

### Technical
- Migration files untuk database updates
- New methods di Gallery model: `getAllAlbums()`, `getByAlbum()`
- Enhanced AdminController untuk handle image uploads
- Better file upload validation

