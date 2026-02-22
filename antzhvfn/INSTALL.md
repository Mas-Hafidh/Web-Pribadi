# Panduan Instalasi Antzhvfn

## Instalasi di XAMPP (Windows)

### 1. Download & Extract
- Download XAMPP dari https://www.apachefriends.org/
- Install XAMPP di `C:\xampp`
- Extract folder `antzhvfn` ke `C:\xampp\htdocs\`

### 2. Setup Database

**Cara 1: Menggunakan phpMyAdmin**
1. Start Apache dan MySQL di XAMPP Control Panel
2. Buka browser, akses `http://localhost/phpmyadmin`
3. Klik tab "SQL"
4. Copy-paste isi file `database/setup.sql`
5. Klik "Go"

**Cara 2: Menggunakan Command Line**
```bash
cd C:\xampp\mysql\bin
mysql.exe -u root -p
# Paste isi file setup.sql lalu enter
```

### 3. Konfigurasi Website
1. Edit file `.env` di folder `antzhvfn`
2. Sesuaikan konfigurasi database:
```env
DB_DATABASE=antzhvfn
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Test Website
1. Buka browser
2. Akses `http://localhost/antzhvfn/public`
3. Jika berhasil, Anda akan melihat halaman About

### 5. Login Admin
1. Akses `http://localhost/antzhvfn/public/admin/login`
2. Login dengan:
   - Username: `admin`
   - Password: `antzhvfn2024`

---

## Instalasi di LAMP (Linux)

### 1. Install Dependencies
```bash
sudo apt update
sudo apt install apache2 mysql-server php php-mysql
```

### 2. Clone/Copy Project
```bash
cd /var/www/html
sudo mkdir antzhvfn
sudo chown -R $USER:$USER antzhvfn
# Copy semua file ke folder antzhvfn
```

### 3. Setup Database
```bash
sudo mysql -u root -p
```

Di MySQL prompt:
```sql
CREATE DATABASE antzhvfn CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'antzhvfn_user'@'localhost' IDENTIFIED BY 'password123';
GRANT ALL PRIVILEGES ON antzhvfn.* TO 'antzhvfn_user'@'localhost';
FLUSH PRIVILEGES;
USE antzhvfn;
```

Copy-paste isi file `database/setup.sql`, lalu:
```sql
exit;
```

### 4. Set Permissions
```bash
cd /var/www/html/antzhvfn
sudo chown -R www-data:www-data storage public/uploads
sudo chmod -R 775 storage public/uploads
```

### 5. Apache Configuration
Enable mod_rewrite:
```bash
sudo a2enmod rewrite
```

Edit virtual host:
```bash
sudo nano /etc/apache2/sites-available/antzhvfn.conf
```

Paste konfigurasi:
```apache
<VirtualHost *:80>
    ServerName antzhvfn.local
    DocumentRoot /var/www/html/antzhvfn/public
    
    <Directory /var/www/html/antzhvfn/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/antzhvfn-error.log
    CustomLog ${APACHE_LOG_DIR}/antzhvfn-access.log combined
</VirtualHost>
```

Enable site:
```bash
sudo a2ensite antzhvfn.conf
sudo systemctl reload apache2
```

Edit hosts:
```bash
sudo nano /etc/hosts
```

Tambahkan:
```
127.0.0.1 antzhvfn.local
```

### 6. Test
Buka browser dan akses `http://antzhvfn.local`

---

## Instalasi di macOS (MAMP)

### 1. Install MAMP
- Download dari https://www.mamp.info/
- Install MAMP

### 2. Setup Project
```bash
cd /Applications/MAMP/htdocs
# Copy folder antzhvfn ke sini
```

### 3. Setup Database
1. Start MAMP servers
2. Akses phpMyAdmin: `http://localhost:8888/phpMyAdmin`
3. Import `database/setup.sql`

### 4. Konfigurasi
Edit `.env`:
```env
DB_HOST=localhost
DB_PORT=8889
DB_DATABASE=antzhvfn
DB_USERNAME=root
DB_PASSWORD=root
```

### 5. Test
Akses `http://localhost:8888/antzhvfn/public`

---

## Verifikasi Instalasi

### Checklist
- [ ] Database `antzhvfn` sudah dibuat
- [ ] Tabel `writings` dan `gallery` ada
- [ ] File `.env` sudah dikonfigurasi
- [ ] Folder `public/uploads/gallery` ada dan writable
- [ ] Bisa akses halaman About
- [ ] Bisa login ke admin panel

### Troubleshooting

**Problem: Error 500**
- Cek error log Apache
- Pastikan PHP version 7.4+
- Cek permission folder

**Problem: Database connection error**
- Pastikan MySQL running
- Cek kredensial di `.env`
- Test koneksi dengan phpMyAdmin

**Problem: Halaman 404**
- Pastikan mod_rewrite enabled
- Cek file `.htaccess` ada
- Restart Apache

**Problem: Upload foto gagal**
- Cek permission folder `public/uploads/gallery`
- Cek `upload_max_filesize` di php.ini

---

## Tips Production

1. **Security**
   - Ganti password admin
   - Gunakan HTTPS
   - Set proper file permissions
   - Disable error display

2. **Performance**
   - Enable PHP OPcache
   - Use Gzip compression
   - Optimize images

3. **Backup**
   - Backup database regularly
   - Backup uploaded files
   - Keep backup offsite

---

**Selamat! Website Antzhvfn sudah siap digunakan! 🎉**
