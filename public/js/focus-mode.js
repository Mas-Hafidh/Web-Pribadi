// Focus Mode untuk halaman detail tulisan
document.addEventListener('DOMContentLoaded', function() {
    const focusModeBtn = document.getElementById('focusModeBtn');
    const focusModeOverlay = document.getElementById('focusModeOverlay');
    const closeFocusBtn = document.getElementById('closeFocusBtn');
    
    if (focusModeBtn && focusModeOverlay && closeFocusBtn) {
        // Buka mode fokus
        focusModeBtn.addEventListener('click', function() {
            focusModeOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
        
        // Tutup mode fokus
        closeFocusBtn.addEventListener('click', function() {
            focusModeOverlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        });
        
        // Tutup saat klik di luar konten
        focusModeOverlay.addEventListener('click', function(e) {
            if (e.target === focusModeOverlay) {
                focusModeOverlay.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
        
        // Tutup dengan tombol ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && focusModeOverlay.classList.contains('active')) {
                focusModeOverlay.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
    }
});
