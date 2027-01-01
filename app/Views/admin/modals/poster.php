<!-- Modal Poster -->
<div class="modal fade" id="modalPoster" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titlePoster">Tambah Poster</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="formPoster" enctype="multipart/form-data">
                <input type="hidden" id="posterId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul *</label>
                        <div class="error-message text-danger small mb-1" id="error-poster-title" style="display:none;"></div>
                        <input type="text" class="form-control form-control-sm" name="title" id="posterTitleInput" placeholder="Masukkan judul poster" required>
                        <small class="text-muted helper-text" id="helper-poster-title" style="display:none;"><i class="fas fa-info-circle mr-1"></i>Minimal 5 karakter</small>
                    </div>
                    <div class="mb-3">
                        <label>Kategori * <small class="text-muted">(Pilih minimal 1)</small></label>
                        <div class="error-message text-danger small mb-1" id="error-poster-category" style="display:none;"></div>
                        <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
                            <?php
                            $categoryModel = new \App\Models\CategoryModel();
                            $posterCategories = $categoryModel->getByType('poster');
                            foreach ($posterCategories as $cat):
                            ?>
                            <div class="form-check">
                                <input class="form-check-input poster-category-checkbox" type="checkbox" name="categories[]" value="<?= $cat['id'] ?>" id="postCat<?= $cat['id'] ?>">
                                <label class="form-check-label" for="postCat<?= $cat['id'] ?>"><?= esc($cat['name']) ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Link Google Drive *</label>
                        <div class="error-message text-danger small mb-1" id="error-link_drive" style="display:none;"></div>
                        <input type="url" class="form-control form-control-sm" name="link_drive" id="linkDriveInput" placeholder="https://drive.google.com/..." required>
                        <small class="text-muted helper-text" id="helper-link-drive" style="display:none;"><i class="fas fa-info-circle mr-1"></i>Harus berupa link dari Google Drive</small>
                    </div>
                    <div class="mb-3">
                        <label>Thumbnail *</label>
                        <div class="error-message text-danger small mb-1" id="error-thumbnail" style="display:none;"></div>
                        <input type="file" class="form-control form-control-sm" name="thumbnail" id="thumbnailPoster" accept="image/*" required>
                        <small class="text-muted"><i class="fas fa-info-circle mr-1"></i>Format: JPG, PNG, WEBP | Max: 2MB</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const dataPosters = <?= json_encode($posters ?? []) ?>;

document.addEventListener('DOMContentLoaded', function() {
    $('#posterTitleInput').on('focus', function() { $('#helper-poster-title').slideDown(200); }).on('blur', function() { $('#helper-poster-title').slideUp(200); });
    $('#linkDriveInput').on('focus', function() { $('#helper-link-drive').slideDown(200); }).on('blur', function() { $('#helper-link-drive').slideUp(200); });
});
</script>
