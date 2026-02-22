# Quick Start Guide - Antzhvfn

## ⚡ 5 Menit Setup

### 1️⃣ Extract Files
Unzip `antzhvfn.zip` ke folder web server Anda:
- **XAMPP**: `C:\xampp\htdocs\`
- **WAMP**: `C:\wamp64\www\`
- **Linux**: `/var/www/html/`

### 2️⃣ Create Database
Buka phpMyAdmin (http://localhost/phpmyadmin)
```sql
CREATE DATABASE antzhvfn;
```

Atau jalankan file:
```bash
mysql -u root -p < database/setup.sql
```

### 3️⃣ Configure
Edit file `.env`:
```
DB_DATABASE=antzhvfn
DB_USERNAME=root
DB_PASSWORD=
```

### 4️⃣ Access
**Website Publik:**
http://localhost/antzhvfn/public

**Admin Panel:**
http://localhost/antzhvfn/public/admin/login
- Username: `admin`
- Password: `antzhvfn2024`

---

## 🎯 First Steps

1. ✅ Login ke admin panel
2. ✅ Buat tulisan pertama Anda
3. ✅ Upload foto ke gallery
4. ✅ Edit halaman About dengan narasi Anda
5. ✅ Ganti password admin (PENTING!)

---

## 📁 Important Files

| File | Fungsi |
|------|--------|
| `.env` | Database config |
| `README.md` | Dokumentasi lengkap |
| `INSTALL.md` | Panduan instalasi detail |
| `CUSTOMIZATION.md` | Panduan kustomisasi |

---

## ❓ Troubleshooting

**Error: Database connection failed**
→ Cek `.env`, pastikan MySQL running

**Error: Page not found**
→ Pastikan akses via `/public` folder

**Error: Upload foto gagal**
→ Cek permission folder `public/uploads/gallery`

---

## 🚀 Next Steps

- [ ] Baca `README.md` untuk dokumentasi lengkap
- [ ] Baca `CUSTOMIZATION.md` untuk personalisasi
- [ ] Ganti password admin
- [ ] Edit konten About page
- [ ] Mulai menulis!

---

**Butuh bantuan?** Baca `README.md` atau `INSTALL.md`

**Selamat menulis! ✍️**
