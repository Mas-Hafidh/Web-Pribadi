<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Management - Admin Antzhvfn</title>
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
            <h1 class="admin-title">Gallery Management</h1>
            
            <div class="upload-section">
                <h2>Upload Foto Baru</h2>
                <form action="<?php echo url('admin/gallery/upload'); ?>" method="POST" enctype="multipart/form-data" class="upload-form">
                    <input type="hidden" name="_token" value="<?php echo $_SESSION['_token']; ?>">
                    
                    <div class="form-group">
                        <label for="photo">Pilih Foto *</label>
                        <input type="file" id="photo" name="photo" accept="image/*" required>
                        <small class="help-text">Format: JPG, PNG, GIF. Max: 5MB</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="album_name">Nama Album (Opsional)</label>
                        <?php
                        $existingAlbums = db()->query("SELECT DISTINCT album_name FROM gallery WHERE album_name IS NOT NULL AND album_name != '' ORDER BY album_name ASC")->fetchAll();
                        ?>
                        <input type="text" id="album_name" name="album_name" list="existing-albums" placeholder="Contoh: Liburan 2024, Acara Keluarga">
                        <datalist id="existing-albums">
                            <?php foreach ($existingAlbums as $album): ?>
                                <option value="<?php echo htmlspecialchars($album->album_name); ?>">
                            <?php endforeach; ?>
                        </datalist>
                        <small class="help-text">Ketik nama album baru atau pilih dari daftar yang sudah ada</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="title">Judul (Opsional)</label>
                        <input type="text" id="title" name="title">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Caption (Opsional)</label>
                        <textarea id="description" name="description" rows="3" placeholder="Caption akan tampil saat foto diklik di halaman Gallery"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
            </div>
            
            <hr class="section-divider">
            
            <h2>Foto yang Sudah Diupload</h2>
            
            <?php
            $photos = db()->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
            ?>
            
            <?php if (empty($photos)): ?>
                <div class="empty-state">
                    <p>Belum ada foto yang diupload.</p>
                </div>
            <?php else: ?>
                <div class="admin-gallery-grid">
                    <?php foreach ($photos as $photo): ?>
                        <div class="admin-gallery-item">
                            <div class="gallery-image">
                                <img src="<?php echo asset('uploads/gallery/' . $photo->filename); ?>" alt="<?php echo htmlspecialchars($photo->title ?? 'Gallery image'); ?>">
                            </div>
                            <div class="gallery-info">
                                <?php if (!empty($photo->album_name)): ?>
                                    <small style="display:inline-block; background:#e8f4fd; color:#2980b9; padding:2px 8px; border-radius:10px; margin-bottom:4px; font-size:11px;">📁 <?php echo htmlspecialchars($photo->album_name); ?></small>
                                <?php endif; ?>
                                <?php if ($photo->title): ?>
                                    <strong><?php echo htmlspecialchars($photo->title); ?></strong>
                                <?php endif; ?>
                                <small class="text-muted"><?php echo date('d M Y', strtotime($photo->created_at)); ?></small>
                            </div>
                            <form action="<?php echo url('admin/gallery/' . $photo->id . '/delete'); ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                <input type="hidden" name="_token" value="<?php echo $_SESSION['_token']; ?>">
                                <button type="submit" class="btn-small btn-danger btn-block">Hapus</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
