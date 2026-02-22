<div class="container page-container">
    <h1 class="page-title">Writings</h1>
    
    <?php if (empty($writings)): ?>
        <div class="empty-state">
            <p>Belum ada tulisan yang dipublikasikan.</p>
        </div>
    <?php else: ?>
        <div class="writings-list">
            <?php foreach ($writings as $writing): ?>
                <article class="writing-item">
                    <div class="writing-meta">
                        <time datetime="<?php echo date('Y-m-d', strtotime($writing->created_at)); ?>">
                            <?php echo date('d M Y', strtotime($writing->created_at)); ?>
                        </time>
                    </div>
                    <h2 class="writing-title">
                        <a href="<?php echo url('writings/' . $writing->id); ?>">
                            <?php echo htmlspecialchars($writing->title); ?>
                        </a>
                    </h2>
                    <?php if ($writing->summary): ?>
                        <p class="writing-summary"><?php echo htmlspecialchars($writing->summary); ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
