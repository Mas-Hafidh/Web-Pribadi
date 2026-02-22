<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Writings Management - Admin Antzhvfn</title>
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
            <div class="admin-header">
                <h1 class="admin-title">Writings Management</h1>
                <a href="<?php echo url('admin/writings/create'); ?>" class="btn btn-primary">Tulis Baru</a>
            </div>
            
            <?php
            $writings = db()->query("SELECT * FROM writings ORDER BY created_at DESC")->fetchAll();
            ?>
            
            <?php if (empty($writings)): ?>
                <div class="empty-state">
                    <p>Belum ada tulisan.</p>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($writings as $writing): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($writing->title); ?></strong>
                                        <?php if ($writing->summary): ?>
                                            <br><small class="text-muted">
                                                <?php echo htmlspecialchars(substr($writing->summary, 0, 60)) . '...'; ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($writing->created_at)); ?></td>
                                    <td>
                                        <?php if ($writing->is_private): ?>
                                            <span class="badge badge-red">Private</span>
                                        <?php elseif ($writing->is_draft): ?>
                                            <span class="badge badge-yellow">Draft</span>
                                        <?php else: ?>
                                            <span class="badge badge-green">Published</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons-inline">
                                            <a href="<?php echo url('admin/writings/' . $writing->id . '/edit'); ?>" class="btn-small btn-secondary">Edit</a>
                                            <form action="<?php echo url('admin/writings/' . $writing->id . '/delete'); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                                <input type="hidden" name="_token" value="<?php echo $_SESSION['_token']; ?>">
                                                <button type="submit" class="btn-small btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
