<div class="container page-container">
    <article class="writing-detail">
        <div class="writing-header">
            <div class="writing-meta">
                <time datetime="<?php echo date('Y-m-d', strtotime($writing->created_at)); ?>">
                    <?php echo date('d M Y', strtotime($writing->created_at)); ?>
                </time>
            </div>
            <h1 class="writing-title"><?php echo htmlspecialchars($writing->title); ?></h1>
        </div>
        
        <?php if (!empty($writing->featured_image)): ?>
            <div class="writing-featured-image">
                <img src="<?php echo asset('uploads/writings/' . $writing->featured_image); ?>" 
                     alt="<?php echo htmlspecialchars($writing->title); ?>">
            </div>
        <?php endif; ?>
        
        <div class="writing-actions">
            <button id="focusModeBtn" class="btn-focus">Mode Fokus</button>
        </div>
        
        <div class="writing-content">
            <?php echo nl2br(htmlspecialchars($writing->content)); ?>
        </div>
        
        <div class="writing-footer">
            <a href="<?php echo url('writings'); ?>" class="back-link">&larr; Kembali ke daftar tulisan</a>
        </div>
    </article>
</div>

<!-- Focus Mode Overlay with Aesthetic Decorations -->
<div id="focusModeOverlay" class="focus-mode-overlay">
    <!-- Corner Decorations -->
    <div class="focus-decoration focus-decoration-tl"></div>
    <div class="focus-decoration focus-decoration-tr"></div>
    <div class="focus-decoration focus-decoration-bl"></div>
    <div class="focus-decoration focus-decoration-br"></div>
    
    <div class="focus-mode-content">
        <button id="closeFocusBtn" class="close-focus">&times;</button>
        <article class="focus-article">
            <?php if (!empty($writing->featured_image)): ?>
                <div class="focus-featured-image">
                    <img src="<?php echo asset('uploads/writings/' . $writing->featured_image); ?>" 
                         alt="<?php echo htmlspecialchars($writing->title); ?>">
                </div>
            <?php endif; ?>
            <h1 class="focus-title"><?php echo htmlspecialchars($writing->title); ?></h1>
            <div class="focus-text">
                <?php echo nl2br(htmlspecialchars($writing->content)); ?>
            </div>
        </article>
    </div>
</div>
