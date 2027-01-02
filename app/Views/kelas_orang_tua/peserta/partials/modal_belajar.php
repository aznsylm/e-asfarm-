<div class="modal fade" id="modalBelajar" tabindex="-1" aria-labelledby="modalBelajarLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <div class="min-w-0">
                    <small id="modalTahapLabel" class="d-block text-muted text-truncate"></small>
                    <h5 class="modal-title fw-semibold" id="modalBelajarLabel">Ruang Belajar Mingguan</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="modalBelajarBody">
                <div class="text-center py-5 text-muted">
                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                    Memuat materi pembelajaran...
                </div>
            </div>
            <div class="modal-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted" id="modalBelajarHint">Buka materi terlebih dahulu sebelum menandai selesai.</small>
                <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Lightbox Perbesar Gambar (Artikel & Poster) -->
<div class="kot-lightbox d-none" id="kotImageLightbox" role="dialog" aria-modal="true" aria-label="Pratinjau gambar ukuran penuh">
    <div class="kot-lightbox-backdrop js-close-lightbox"></div>
    <div class="kot-lightbox-inner">
        <div class="kot-lightbox-bar">
            <span class="kot-lightbox-title text-truncate" id="kotLightboxTitle">Pratinjau Gambar</span>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <a href="#" id="kotLightboxOpenRaw" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-light">Buka Tab Baru</a>
                <button type="button" class="btn btn-sm btn-light js-close-lightbox" aria-label="Tutup pratinjau">Tutup</button>
            </div>
        </div>
        <div class="kot-lightbox-stage js-close-lightbox">
            <img src="" alt="" id="kotLightboxImg" class="kot-lightbox-img">
        </div>
    </div>
</div>
