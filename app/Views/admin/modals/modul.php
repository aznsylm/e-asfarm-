<!-- Modal Modul -->
<div class="modal fade" id="modalModul" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titleModul">Tambah Modul</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="formModul" enctype="multipart/form-data">
                <input type="hidden" id="modulId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul *</label>
                        <div class="error-message text-danger small mb-1" id="error-modul-title" style="display:none;"></div>
                        <input type="text" class="form-control form-control-sm" name="title" id="modulTitleInput" placeholder="Masukkan judul modul" required>
                        <small class="text-muted helper-text" id="helper-modul-title" style="display:none;"><i class="fas fa-info-circle mr-1"></i>Minimal 5 karakter</small>
                    </div>
                    <div class="mb-3">
                        <label>Kategori * <small class="text-muted">(Pilih minimal 1)</small></label>
                        <div class="error-message text-danger small mb-1" id="error-modul-category" style="display:none;"></div>
                        <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
                            <?php
                            $categoryModel = new \App\Models\CategoryModel();
                            $modulCategories = $categoryModel->getByType('modul');
                            foreach ($modulCategories as $cat):
                            ?>
                            <div class="form-check">
                                <input class="form-check-input modul-category-checkbox" type="checkbox" name="categories[]" value="<?= $cat['id'] ?>" id="modCat<?= $cat['id'] ?>">
                                <label class="form-check-label" for="modCat<?= $cat['id'] ?>"><?= esc($cat['name']) ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Link Google Drive *</label>
                        <div class="error-message text-danger small mb-1" id="error-modul-link_drive" style="display:none;"></div>
                        <input type="url" class="form-control form-control-sm" name="link_drive" id="modulLinkDriveInput" placeholder="https://drive.google.com/..." required>
                        <small class="text-muted helper-text" id="helper-modul-link-drive" style="display:none;"><i class="fas fa-info-circle mr-1"></i>Harus berupa link dari Google Drive</small>
                    </div>
                    <div class="mb-3">
                        <label>Thumbnail *</label>
                        <div class="error-message text-danger small mb-1" id="error-modul-thumbnail" style="display:none;"></div>
                        <input type="file" class="form-control form-control-sm" name="thumbnail" id="thumbnailModul" accept="image/*" required>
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
document.addEventListener('DOMContentLoaded', function() {
    $('#modulTitleInput').on('focus', function() { $('#helper-modul-title').slideDown(200); }).on('blur', function() { $('#helper-modul-title').slideUp(200); });
    $('#modulLinkDriveInput').on('focus', function() { $('#helper-modul-link-drive').slideDown(200); }).on('blur', function() { $('#helper-modul-link-drive').slideUp(200); });
});
</script>
