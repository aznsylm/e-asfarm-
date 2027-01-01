<!-- Modal Poster (Bootstrap 5) -->
<div class="modal fade" id="modalPoster" tabindex="-1" aria-labelledby="titlePoster" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titlePoster">Tambah Poster</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formPoster" enctype="multipart/form-data">
                <input type="hidden" id="posterId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul <span class="text-danger">*</span></label>
                        <div class="error-message text-danger small mb-1" id="error-poster-title" style="display:none;"></div>
                        <input type="text" class="form-control form-control-sm" name="title" id="posterTitleInput" placeholder="Masukkan judul poster" required>
                        <small class="text-muted helper-text" id="helper-poster-title" style="display:none;">Minimal 5 karakter</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span> <span class="text-muted fw-normal">(Pilih minimal 1)</span></label>
                        <div class="error-message text-danger small mb-1" id="error-poster-category" style="display:none;"></div>
                        <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
                            <?php
                            $categoryModel    = new \App\Models\CategoryModel();
                            $posterCategories = $categoryModel->getByType('poster');
                            foreach ($posterCategories as $cat):
                            ?>
                            <div class="form-check">
                                <input class="form-check-input poster-category-checkbox" type="checkbox" name="categories[]" value="<?= (int) $cat['id'] ?>" id="postCat<?= (int) $cat['id'] ?>">
                                <label class="form-check-label small" for="postCat<?= (int) $cat['id'] ?>"><?= esc($cat['name']) ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Link Google Drive <span class="text-danger">*</span></label>
                        <div class="error-message text-danger small mb-1" id="error-link_drive" style="display:none;"></div>
                        <input type="url" class="form-control form-control-sm" name="link_drive" id="linkDriveInput" placeholder="https://drive.google.com/..." required>
                        <small class="text-muted helper-text" id="helper-link-drive" style="display:none;">Harus berupa link dari Google Drive</small>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Thumbnail <span class="text-danger">*</span></label>
                        <div class="error-message text-danger small mb-1" id="error-thumbnail" style="display:none;"></div>
                        <input type="file" class="form-control form-control-sm" name="thumbnail" id="thumbnailPoster" accept="image/*" required>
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

<script>
const dataPosters = <?= json_encode($posters ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

document.addEventListener('DOMContentLoaded', function() {
    $('#posterTitleInput').on('focus', function() { $('#helper-poster-title').slideDown(150); }).on('blur', function() { $('#helper-poster-title').slideUp(150); });
    $('#linkDriveInput').on('focus', function() { $('#helper-link-drive').slideDown(150); }).on('blur', function() { $('#helper-link-drive').slideUp(150); });
});
</script>
