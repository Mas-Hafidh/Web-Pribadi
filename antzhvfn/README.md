# Antzhvfn - Website Personal

Website personal dengan desain minimalis, bersih, dan fokus pada konten. Dibangun dengan PHP, Laravel-style, dan MySQL.

## 🎯 Fitur Utama

### Halaman Publik
- **About** - Halaman landing dengan narasi pribadi
- **Writings** - Daftar tulisan dengan fitur Mode Fokus untuk pengalaman membaca optimal
- **Gallery** - Galeri foto dengan tampilan grid sederhana
- **Playground** - Area eksperimen dan konten hiburan
- **Contact** - Informasi kontak

### Admin Panel
- Login sistem untuk admin tunggal
- CRUD writings dengan status Draft & Private
- Upload dan manajemen foto galeri
- Dashboard dengan statistik sederhana

## 📋 Persyaratan Sistem

- **Web Server**: Apache 2.4+ dengan mod_rewrite
- **PHP**: 7.4+
- **Database**: MySQL 5.7+ atau MariaDB 10.3+
- **Environment**: XAMPP, WAMP, LAMP, atau sejenisnya

## 🚀 Instalasi

### 1. Persiapan Database

Buka phpMyAdmin atau MySQL client, lalu jalankan:

```sql
CREATE DATABASE antzhvfn CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Atau jalankan file SQL yang sudah disediakan:

```bash
mysql -u root -p < database/setup.sql
```

### 2. Konfigurasi

Edit file `.env` sesuai dengan konfigurasi database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=antzhvfn
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Permissions

Pastikan folder berikut memiliki permission write:

```bash
chmod -R 775 storage
chmod -R 775 public/uploads
```

### 4. Virtual Host (Opsional)

Untuk pengalaman terbaik, setup virtual host di Apache:

**Windows (XAMPP) - httpd-vhosts.conf:**
```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/antzhvfn/public"
    ServerName antzhvfn.local
    <Directory "C:/xampp/htdocs/antzhvfn/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

**Linux - /etc/apache2/sites-available/antzhvfn.conf:**
```apache
<VirtualHost *:80>
    DocumentRoot /var/www/antzhvfn/public
    ServerName antzhvfn.local
    <Directory /var/www/antzhvfn/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Tambahkan di `/etc/hosts` atau `C:\Windows\System32\drivers\etc\hosts`:
```
127.0.0.1 antzhvfn.local
```

### 5. Akses Website

Buka browser dan akses:
- Website: `http://localhost/antzhvfn/public` atau `http://antzhvfn.local`
- Admin: `http://localhost/antzhvfn/public/admin/login`

**Login Admin:**
- Username: `admin`
- Password: `antzhvfn2024`

## 📁 Struktur Folder

```
antzhvfn/
├── app/
│   ├── Http/
│   │   ├── Controllers/    # Controllers
│   │   └── Middleware/     # Middleware
│   └── Models/             # Models
├── config/                 # Konfigurasi
├── database/
│   └── migrations/         # Database migrations
├── public/                 # Public assets
│   ├── css/               # Stylesheets
│   ├── js/                # JavaScript files
│   └── uploads/           # Uploaded files
│       └── gallery/       # Gallery photos
├── resources/
│   └── views/             # Blade templates
│       ├── layouts/       # Layout templates
│       ├── pages/         # Public pages
│       └── admin/         # Admin pages
├── routes/
│   └── web.php           # Web routes
├── storage/              # Storage files
└── .env                  # Environment config
```

## 🎨 Desain & Tema

### Warna
- **Dominan**: Putih (#ffffff)
- **Aksen**: Abu-abu muda (#f5f5f5), Abu-abu tua (#333)
- **Border**: #e5e5e5, #ddd

### Prinsip Desain
- Minimalis dan tenang
- Banyak whitespace
- Fokus pada keterbacaan
- Tidak ramai, tidak futuristik
- Animasi halus (jika ada)

## 📝 Cara Penggunaan

### Menulis Konten Baru

1. Login ke admin panel
2. Klik "Tulis Baru" atau menu "Writings"
3. Isi form:
   - **Judul**: Judul tulisan
   - **Ringkasan**: Preview singkat (opsional)
   - **Konten**: Isi tulisan lengkap
   - **Draft**: Centang jika belum siap dipublikasi
   - **Private**: Centang untuk arsip pribadi
4. Klik "Simpan"

### Upload Foto ke Gallery

1. Login ke admin panel
2. Menu "Gallery"
3. Pilih foto (max 5MB)
4. Tambahkan judul/deskripsi (opsional)
5. Klik "Upload"

### Mode Fokus

Saat membaca tulisan di halaman detail:
- Klik tombol "Mode Fokus"
- Tulisan akan ditampilkan fullscreen tanpa distraksi
- Tekan ESC atau klik tombol X untuk keluar

## 🔒 Keamanan

**PENTING untuk Production:**

1. **Ganti Password Admin**
   - Edit `AdminController.php`
   - Gunakan password yang di-hash (bcrypt/password_hash)

2. **Generate APP_KEY Baru**
   - Ganti di file `.env`

3. **Gunakan HTTPS**
   - Setup SSL certificate

4. **File Permissions**
   - Jangan beri write permission ke folder app, config, routes

5. **Database Security**
   - Gunakan user database dengan privilege terbatas
   - Jangan gunakan root di production

## 🛠️ Kustomisasi

### Mengganti Logo

Edit `resources/views/layouts/main.blade.php`:
```html
<div class="logo-placeholder">
    <!-- Ganti dengan <img> atau SVG logo Anda -->
</div>
```

### Mengganti Warna

Edit `public/css/style.css` dan `public/css/admin.css` sesuai preferensi warna Anda.

### Menambah Halaman Baru

1. Buat route di `routes/web.php`
2. Buat method di controller
3. Buat view di `resources/views/pages/`

## 📦 Future Development

Halaman Playground siap dikembangkan untuk:
- Mini games
- Interactive tools
- Eksperimen kreatif
- Konten hiburan lainnya

## 🐛 Troubleshooting

### Error: Database connection failed
- Pastikan MySQL/MariaDB sudah running
- Cek konfigurasi di file `.env`
- Pastikan database `antzhvfn` sudah dibuat

### Error: Page not found (404)
- Pastikan mod_rewrite Apache sudah enabled
- Cek file `.htaccess` ada di root dan public folder

### Error: Upload foto gagal
- Cek permission folder `public/uploads/gallery`
- Pastikan max upload size di `php.ini` cukup besar

### Gambar tidak muncul
- Pastikan path ke folder uploads benar
- Cek permission folder `public/uploads`

## 📄 Lisensi

Personal project - All rights reserved to Antzhvfn

## 📞 Support

Jika ada pertanyaan atau butuh bantuan, silakan hubungi melalui halaman Contact di website.

---

**Dibuat dengan ❤️ untuk ruang personal yang tenang dan bermakna**
