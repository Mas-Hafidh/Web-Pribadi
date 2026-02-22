<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit About Page - Admin Antzhvfn</title>
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>">
</head>
<body class="admin-body">
    <?php include BASE_PATH . '/resources/views/layouts/admin-nav.php'; ?>

    <main class="admin-main">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_SESSION['success']); ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($_SESSION['error']); ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <div class="admin-container">
            <h1 class="admin-title">Edit Halaman About</h1>
            
            <div class="info-box">
                <p><strong>💡 Tips:</strong> Edit konten halaman About di bawah ini. Gunakan HTML untuk formatting (contoh: <code>&lt;p&gt;</code>, <code>&lt;h2&gt;</code>, <code>&lt;strong&gt;</code>, dll).</p>
            </div>
            
            <?php
            $aboutContent = file_get_contents(BASE_PATH . '/resources/views/pages/about.php');
            ?>
            
            <form action="<?php echo url('admin/about/update'); ?>" method="POST" class="writing-form">
                <input type="hidden" name="_token" value="<?php echo $_SESSION['_token']; ?>">
                
                <div class="form-group">
                    <label for="about_content">Konten Halaman About (HTML)</label>
                    <textarea id="about_content" name="about_content" rows="25" style="font-family: 'Courier New', monospace; font-size: 14px;"><?php echo htmlspecialchars($aboutContent); ?></textarea>
                    <small class="help-text">
                        Format: HTML. Pastikan struktur dasar tetap ada:
                        <code>&lt;div class="container page-container"&gt;...&lt;/div&gt;</code>
                    </small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Update Halaman About</button>
                    <a href="<?php echo url(); ?>" target="_blank" class="btn btn-secondary">👁️ Preview Website</a>
                    <a href="<?php echo url('admin'); ?>" class="btn btn-secondary">⬅️ Kembali ke Dashboard</a>
                </div>
            </form>
            
            <div class="info-box" style="margin-top: 2rem;">
                <p><strong>⚠️ Perhatian:</strong> Pastikan HTML valid untuk menghindari error pada halaman. Simpan backup sebelum mengubah.</p>
            </div>
        </div>
    </main>
</body>
</html>
