<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($writing) ? 'Edit' : 'Buat'; ?> Tulisan - Admin Antzhvfn</title>
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>">
</head>
<body class="admin-body">
    <?php include BASE_PATH . '/resources/views/layouts/admin-nav.php'; ?>

    <main class="admin-main">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($_SESSION['error']); ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <div class="admin-container">
            <h1 class="admin-title"><?php echo isset($writing) ? 'Edit' : 'Buat'; ?> Tulisan</h1>
            
            <form action="<?php echo isset($writing) ? url('admin/writings/' . $writing->id . '/update') : url('admin/writings/store'); ?>" method="POST" enctype="multipart/form-data" class="writing-form">
                <input type="hidden" name="_token" value="<?php echo $_SESSION['_token']; ?>">
                
                <div class="form-group">
                    <label for="title">Judul *</label>
                    <input type="text" id="title" name="title" value="<?php echo isset($writing) ? htmlspecialchars($writing->title) : ''; ?>" required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="summary">Ringkasan (Opsional)</label>
                    <textarea id="summary" name="summary" rows="3"><?php echo isset($writing) ? htmlspecialchars($writing->summary) : ''; ?></textarea>
                    <small class="help-text">Ringkasan singkat yang tampil di list tulisan</small>
                </div>
                
                <div class="form-group">
                    <label for="featured_image">Gambar Unggulan (Opsional)</label>
                    <?php if (isset($writing) && !empty($writing->featured_image)): ?>
                        <div style="margin-bottom: 10px; padding: 10px; background: #f5f5f5; border-radius: 8px;">
                            <img src="<?php echo asset('uploads/writings/' . $writing->featured_image); ?>" 
                                 alt="Current featured image" 
                                 style="max-width: 280px; max-height: 160px; display: block; border-radius: 4px;">
                            <small style="color: #666;">Gambar saat ini. Upload baru untuk mengganti.</small>
                        </div>
                    <?php endif; ?>
                    <input type="file" id="featured_image" name="featured_image" accept="image/*">
                    <small class="help-text">JPG, PNG, GIF — Maks. 5MB. Akan ditampilkan di atas artikel.</small>
                </div>
                
                <div class="form-group">
                    <label for="content">Konten *</label>
                    <textarea id="content" name="content" rows="15" required><?php echo isset($writing) ? htmlspecialchars($writing->content) : ''; ?></textarea>
                    <small class="help-text">Konten utama tulisan Anda</small>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_draft" <?php echo (isset($writing) && $writing->is_draft) ? 'checked' : ''; ?>>
                        <span>Simpan sebagai Draft (tidak dipublikasikan)</span>
                    </label>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_private" <?php echo (isset($writing) && $writing->is_private) ? 'checked' : ''; ?>>
                        <span>Tulisan Private (hanya admin yang bisa lihat)</span>
                    </label>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?php echo isset($writing) ? 'Update' : 'Buat'; ?> Tulisan
                    </button>
                    <a href="<?php echo url('admin/writings'); ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
