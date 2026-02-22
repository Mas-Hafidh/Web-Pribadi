# Panduan Kustomisasi Antzhvfn

## 🎨 Mengubah Tema Warna

### File yang Perlu Diubah
- `public/css/style.css` - Styling halaman publik
- `public/css/admin.css` - Styling admin panel

### Variabel Warna Utama

**public/css/style.css:**
```css
/* Warna utama */
#ffffff  /* Background putih */
#333     /* Teks gelap */
#666     /* Teks secondary */
#999     /* Teks muted */
#e5e5e5  /* Border */
#f5f5f5  /* Background abu-abu muda */

/* Untuk hover effects */
#222     /* Teks hover lebih gelap */
```

**public/css/admin.css:**
```css
/* Admin panel */
#2c3e50  /* Header admin */
#3498db  /* Button primary */
#e74c3c  /* Button danger */
#95a5a6  /* Button secondary */
```

### Contoh: Mengubah ke Tema Dark

1. Edit `public/css/style.css`
```css
body {
    background-color: #1a1a1a;  /* Ganti dari #ffffff */
    color: #e0e0e0;              /* Ganti dari #333 */
}

.navbar {
    background-color: #2a2a2a;   /* Ganti dari #ffffff */
    border-bottom: 1px solid #3a3a3a;
}
```

2. Sesuaikan warna teks dan elemen lainnya

---

## 📝 Mengubah Konten About

Edit file: `resources/views/pages/about.blade.php`

Ganti bagian content dengan narasi Anda sendiri:

```html
<div class="content-block">
    <p>Tulisan Anda di sini...</p>
</div>
```

---

## 🖼️ Mengganti Logo

### Opsi 1: Menggunakan Text Logo

Edit `resources/views/layouts/main.blade.php`:

```html
<div class="nav-brand">
    <!-- Hapus div logo-placeholder -->
    <span class="site-name" style="font-size: 24px;">YourName</span>
</div>
```

### Opsi 2: Menggunakan Gambar Logo

1. Upload logo ke `public/images/logo.png`
2. Edit template:

```html
<div class="nav-brand">
    <img src="/images/logo.png" alt="Logo" style="height: 40px;">
    <span class="site-name">Antzhvfn</span>
</div>
```

### Opsi 3: Menggunakan SVG Logo

```html
<div class="nav-brand">
    <svg width="40" height="40" viewBox="0 0 40 40">
        <!-- SVG path Anda -->
    </svg>
    <span class="site-name">Antzhvfn</span>
</div>
```

---

## 🔤 Mengubah Font

### Font dari Google Fonts

1. Pilih font di https://fonts.google.com
2. Tambahkan di `<head>` file `resources/views/layouts/main.blade.php`:

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
```

3. Edit `public/css/style.css`:

```css
body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}
```

### Font Lokal

1. Download font dan simpan di `public/fonts/`
2. Tambahkan di CSS:

```css
@font-face {
    font-family: 'YourFont';
    src: url('/fonts/yourfont.woff2') format('woff2');
}

body {
    font-family: 'YourFont', sans-serif;
}
```

---

## 📐 Mengubah Layout

### Memperlebar Container

Edit `public/css/style.css`:

```css
.container {
    max-width: 1200px;  /* Default: 1000px */
}

.page-container {
    max-width: 900px;   /* Default: 720px */
}
```

### Mengubah Grid Gallery

```css
.gallery-grid {
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    /* Default: minmax(280px, 1fr) */
    gap: 30px;  /* Default: 20px */
}
```

---

## ✏️ Menambahkan Fitur Custom

### Menambah Menu Navigasi

1. Edit `resources/views/layouts/main.blade.php`:

```html
<ul class="nav-menu">
    <!-- Menu yang ada -->
    <li><a href="/blog">Blog</a></li>  <!-- Menu baru -->
</ul>
```

2. Tambah route di `routes/web.php`:

```php
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
```

3. Tambah method di `PageController.php`:

```php
public function blog()
{
    return view('pages.blog');
}
```

4. Buat view `resources/views/pages/blog.blade.php`

---

## 🎯 Mengubah Behavior

### Mengubah Jumlah Tulisan per Halaman

Edit `WritingController.php`:

```php
public function index()
{
    $writings = Writing::published()
                      ->orderBy('created_at', 'desc')
                      ->paginate(10);  // Tambahkan pagination
    
    return view('pages.writings', compact('writings'));
}
```

### Mengubah Format Tanggal

Edit view yang menampilkan tanggal:

```php
{{ $writing->created_at->format('j F Y') }}
<!-- Hasil: 31 Januari 2026 -->

{{ $writing->created_at->isoFormat('DD MMMM YYYY') }}
<!-- Hasil: 31 Januari 2026 (dengan locale) -->
```

---

## 🔐 Keamanan

### Mengganti Password Admin

Edit `AdminController.php`:

```php
public function login(Request $request)
{
    $username = $request->input('username');
    $password = $request->input('password');
    
    // Gunakan password hash
    $storedHash = '$2y$10$YourHashedPasswordHere';
    
    if ($username === 'admin' && password_verify($password, $storedHash)) {
        Session::put('admin_logged_in', true);
        return redirect()->route('admin.dashboard');
    }
    
    return back()->with('error', 'Username atau password salah');
}
```

Generate hash dengan:
```php
echo password_hash('yourpassword', PASSWORD_DEFAULT);
```

---

## 📱 Responsiveness

### Custom Breakpoints

Edit `public/css/style.css`:

```css
/* Tablet */
@media (max-width: 1024px) {
    /* Styles */
}

/* Mobile */
@media (max-width: 768px) {
    /* Styles */
}

/* Small Mobile */
@media (max-width: 480px) {
    /* Styles */
}
```

---

## 🎨 Advanced Customization

### Menambahkan Custom CSS Class

Buat file baru `public/css/custom.css`:

```css
/* Custom styles Anda */
.my-custom-class {
    /* ... */
}
```

Include di layout:

```html
<link rel="stylesheet" href="/css/style.css">
<link rel="stylesheet" href="/css/custom.css">
```

### Menambahkan JavaScript Custom

Buat file `public/js/custom.js`:

```javascript
// Custom JavaScript Anda
document.addEventListener('DOMContentLoaded', function() {
    // Code here
});
```

Include di layout:

```html
<script src="/js/custom.js"></script>
```

---

## 💡 Tips

1. **Backup dulu** sebelum melakukan perubahan besar
2. **Test di local** sebelum deploy ke production
3. **Comment code** untuk memudahkan maintenance
4. **Gunakan version control** (Git) untuk tracking perubahan
5. **Dokumentasikan** perubahan yang Anda buat

---

**Happy Customizing! 🎉**
