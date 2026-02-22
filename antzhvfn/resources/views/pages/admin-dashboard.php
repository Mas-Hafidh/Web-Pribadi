<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Antzhvfn</title>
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
        
        <div class="admin-container">
            <h1 class="admin-title">Dashboard</h1>
            
            <?php
            // Get statistics
            $totalWritings = db()->query("SELECT COUNT(*) as total FROM writings")->fetch()->total;
            $publishedWritings = db()->query("SELECT COUNT(*) as total FROM writings WHERE is_draft = 0 AND is_private = 0")->fetch()->total;
            $totalPhotos = db()->query("SELECT COUNT(*) as total FROM gallery")->fetch()->total;
            ?>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Tulisan</div>
                    <div class="stat-value"><?php echo $totalWritings; ?></div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-label">Tulisan Terpublikasi</div>
                    <div class="stat-value"><?php echo $publishedWritings; ?></div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-label">Total Foto</div>
                    <div class="stat-value"><?php echo $totalPhotos; ?></div>
                </div>
            </div>
            
            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="action-buttons">
                    <a href="<?php echo url('admin/writings/create'); ?>" class="btn btn-primary">Tulis Baru</a>
                    <a href="<?php echo url('admin/gallery'); ?>" class="btn btn-secondary">Upload Foto</a>
                    <a href="<?php echo url(); ?>" target="_blank" class="btn btn-secondary">Lihat Website</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
