// Gallery Modal - Instagram Style
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    const modalTitle = document.getElementById('modalTitle');
    const modalCaption = document.getElementById('modalCaption');
    const modalClose = document.getElementById('modalClose');
    const modalBackdrop = document.getElementById('modalBackdrop');
    const galleryItems = document.querySelectorAll('.gallery-item-4col, .gallery-item');
    
    if (!modal || !modalImg || galleryItems.length === 0) return;

    galleryItems.forEach(function(item) {
        item.addEventListener('click', function() {
            const img = this.querySelector('img');
            const description = this.getAttribute('data-description') || '';
            const title = this.getAttribute('data-title') || '';
            
            modalImg.src = img.src;
            modalImg.alt = img.alt;
            
            if (modalTitle) {
                modalTitle.textContent = title;
                modalTitle.style.display = title ? 'block' : 'none';
            }
            if (modalCaption) {
                modalCaption.textContent = description;
            }
            
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        });
    });
    
    function closeModal() {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
    
    if (modalClose) modalClose.addEventListener('click', closeModal);
    if (modalBackdrop) modalBackdrop.addEventListener('click', closeModal);
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.display === 'block') closeModal();
    });
});
