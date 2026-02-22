<div class="container page-container">
    <h1 class="page-title">Gallery</h1>
    
    <!-- Album Filter -->
    <?php if (!empty($albums)): ?>
        <div class="album-filter">
            <a href="<?php echo url('gallery'); ?>" class="album-link <?php echo !$selectedAlbum ? 'active' : ''; ?>">Semua Foto</a>
            <?php foreach ($albums as $album): ?>
                <?php if ($album->album_name): ?>
                    <a href="<?php echo url('gallery'); ?>?album=<?php echo urlencode($album->album_name); ?>" 
                       class="album-link <?php echo $selectedAlbum === $album->album_name ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($album->album_name); ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <?php if (empty($photos)): ?>
        <div class="empty-state">
            <p><?php echo $selectedAlbum ? 'Album ini masih kosong.' : 'Galeri masih kosong.'; ?></p>
        </div>
    <?php else: ?>
        <div class="gallery-grid-4col">
            <?php foreach ($photos as $photo): ?>
                <div class="gallery-item-4col" 
                     data-description="<?php echo htmlspecialchars($photo->description ?? ''); ?>"
                     data-title="<?php echo htmlspecialchars($photo->title ?? ''); ?>">
                    <img src="<?php echo asset('uploads/gallery/' . $photo->filename); ?>" 
                         alt="<?php echo htmlspecialchars($photo->title ?? 'Gallery image'); ?>" 
                         loading="lazy">
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Instagram-style Modal -->
<div id="imageModal" class="image-modal-instagram">
    <div class="modal-backdrop" id="modalBackdrop"></div>
    <div class="modal-container-instagram">
        <span class="modal-close-instagram" id="modalClose">&times;</span>
        <div class="modal-content-instagram">
            <div class="modal-image-section">
                <img class="modal-image-instagram" id="modalImage" src="" alt="">
            </div>
            <div class="modal-caption-section">
                <div class="modal-caption-title" id="modalTitle"></div>
                <div class="modal-caption-content" id="modalCaption"></div>
            </div>
        </div>
    </div>
</div>
