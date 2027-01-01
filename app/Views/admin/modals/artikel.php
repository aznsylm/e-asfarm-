<!-- Summernote BS5 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css">

<!-- Modal Artikel (Bootstrap 5) -->
<div class="modal fade" id="modalArtikel" tabindex="-1" aria-labelledby="titleArtikel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titleArtikel">Tambah Artikel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formArtikel" enctype="multipart/form-data">
                <input type="hidden" id="artikelId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul <span class="text-danger">*</span></label>
                        <div class="error-message text-danger small mb-1" id="error-title" style="display:none;"></div>
                        <input type="text" class="form-control form-control-sm" name="title" id="titleInput" placeholder="Masukkan judul artikel" required>
                        <small class="text-muted helper-text" id="helper-title" style="display:none;">Minimal 10 karakter</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span> <span class="text-muted fw-normal">(Pilih minimal 1)</span></label>
                        <div class="error-message text-danger small mb-1" id="error-category" style="display:none;"></div>
                        <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
                            <?php
                            $categoryModel     = new \App\Models\CategoryModel();
                            $artikelCategories = $categoryModel->getByType('artikel');
                            foreach ($artikelCategories as $cat):
                            ?>
                            <div class="form-check">
                                <input class="form-check-input artikel-category-checkbox" type="checkbox" name="categories[]" value="<?= (int) $cat['id'] ?>" id="artCat<?= (int) $cat['id'] ?>">
                                <label class="form-check-label small" for="artCat<?= (int) $cat['id'] ?>"><?= esc($cat['name']) ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Konten <span class="text-danger">*</span></label>
                        <div class="error-message text-danger small mb-1" id="error-content" style="display:none;"></div>
                        <textarea class="form-control form-control-sm" name="content" id="contentArtikel" rows="5" placeholder="Tulis konten artikel di sini..." required></textarea>
                        <small class="text-muted helper-text" id="helper-content" style="display:none;">Minimal 50 karakter</small>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Gambar <span class="text-danger">*</span></label>
                        <div class="error-message text-danger small mb-1" id="error-image" style="display:none;"></div>
                        <input type="file" class="form-control form-control-sm" name="image" id="imageArtikel" accept="image/jpeg,image/jpg,image/png,image/webp" required>
                        <small class="text-muted">Format: JPG, PNG, WEBP · Maksimal 2 MB</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Preview Artikel (Bootstrap 5) -->
<div class="modal fade" id="modalPreviewArtikel" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Artikel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-lg-8 border-end">
                        <div class="p-4">
                            <img id="previewImage" class="img-fluid rounded mb-3" style="max-height: 380px; width: 100%; object-fit: cover;">
                            <div class="mb-2 d-flex flex-wrap gap-2">
                                <span class="mz-badge mz-badge-neutral" id="previewCategory"></span>
                                <span class="mz-badge mz-badge-neutral" id="previewStatusBadge"></span>
                            </div>
                            <h3 class="mb-2" id="previewTitle"></h3>
                            <div class="text-muted small mb-3">
                                <span id="previewAuthor"></span> · <span id="previewDate"></span>
                            </div>
                            <hr>
                            <div id="previewContent" class="article-content" style="line-height: 1.75;"></div>
                        </div>
                    </div>
                    <div class="col-lg-4 bg-light">
                        <div class="p-4">
                            <input type="hidden" id="previewArtikelId">
                            <h6 class="mb-3">Panel Kelola</h6>

                            <div class="card mb-3">
                                <div class="card-body">
                                    <label class="form-label small fw-semibold">Ubah Status</label>
                                    <select class="form-select form-select-sm mb-3" id="previewStatus">
                                        <option value="pending">Menunggu Persetujuan</option>
                                        <option value="approved">Terbitkan</option>
                                        <option value="rejected">Tolak</option>
                                    </select>
                                    <button type="button" class="btn btn-primary btn-sm w-100" onclick="updateStatusArtikel()">Simpan Status</button>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="editArtikelFromPreview()">Edit Artikel</button>
                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="hapusArtikelFromPreview()">Hapus Artikel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Summernote BS5 JS -->
<script>
const dataArticles = <?= json_encode($articles ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

document.addEventListener('DOMContentLoaded', function() {
    var snScript = document.createElement('script');
    snScript.src = 'https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js';
    snScript.onload = function () {
        if (window.jQuery && $.fn.summernote && $('#contentArtikel').length) {
            $('#contentArtikel').summernote({
                height: 260,
                placeholder: 'Tulis konten artikel di sini...',
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['codeview']]
                ]
            });
        }
    };
    document.body.appendChild(snScript);

    $('#titleInput').on('focus', function() { $('#helper-title').slideDown(150); }).on('blur', function() { $('#helper-title').slideUp(150); });
});
</script>
