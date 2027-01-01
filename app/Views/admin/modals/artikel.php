<!-- Modal Artikel -->
<div class="modal fade" id="modalArtikel" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titleArtikel">Tambah Artikel</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="formArtikel" enctype="multipart/form-data">
                <input type="hidden" id="artikelId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul *</label>
                        <div class="error-message text-danger small mb-1" id="error-title" style="display:none;"></div>
                        <input type="text" class="form-control form-control-sm" name="title" id="titleInput" placeholder="Masukkan judul artikel" required>
                        <small class="text-muted helper-text" id="helper-title" style="display:none;"><i class="fas fa-info-circle mr-1"></i>Minimal 10 karakter</small>
                    </div>
                    <div class="mb-3">
                        <label>Kategori * <small class="text-muted">(Pilih minimal 1)</small></label>
                        <div class="error-message text-danger small mb-1" id="error-category" style="display:none;"></div>
                        <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
                            <?php
                            $categoryModel = new \App\Models\CategoryModel();
                            $artikelCategories = $categoryModel->getByType('artikel');
                            foreach ($artikelCategories as $cat):
                            ?>
                            <div class="form-check">
                                <input class="form-check-input artikel-category-checkbox" type="checkbox" name="categories[]" value="<?= $cat['id'] ?>" id="artCat<?= $cat['id'] ?>">
                                <label class="form-check-label" for="artCat<?= $cat['id'] ?>"><?= esc($cat['name']) ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Konten *</label>
                        <div class="error-message text-danger small mb-1" id="error-content" style="display:none;"></div>
                        <textarea class="form-control form-control-sm" name="content" id="contentArtikel" rows="5" placeholder="Tulis konten artikel di sini..." required></textarea>
                        <small class="text-muted helper-text" id="helper-content" style="display:none;"><i class="fas fa-info-circle mr-1"></i>Minimal 50 karakter</small>
                    </div>
                    <div class="mb-3">
                        <label>Gambar *
                            <i class="fas fa-question-circle text-primary" data-toggle="tooltip" data-placement="right" title="Format: JPG, JPEG, PNG, WEBP | Maksimal: 2MB | Resolusi disarankan: 1200x630px"></i>
                        </label>
                        <div class="error-message text-danger small mb-1" id="error-image" style="display:none;"></div>
                        <input type="file" class="form-control form-control-sm" name="image" id="imageArtikel" accept="image/jpeg,image/jpg,image/png,image/webp" required>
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

<!-- Modal Preview Artikel -->
<div class="modal fade" id="modalPreviewArtikel" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Detail Artikel</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body p-0">
                <div class="row no-gutters">
                    <div class="col-lg-8 border-right">
                        <div class="p-4">
                            <img id="previewImage" class="img-fluid rounded shadow-sm mb-4" style="max-height: 400px; width: 100%; object-fit: cover;">
                            <div class="mb-3">
                                <span class="badge badge-info mr-2" id="previewCategory"></span>
                                <span class="badge badge-secondary" id="previewStatusBadge"></span>
                            </div>
                            <h2 class="font-weight-bold mb-3" id="previewTitle"></h2>
                            <div class="d-flex flex-wrap align-items-center text-muted mb-4">
                                <i class="fas fa-user-circle mr-2"></i>
                                <span id="previewAuthor"></span>
                                <i class="far fa-calendar-alt ml-3 mr-2"></i>
                                <span id="previewDate"></span>
                            </div>
                            <hr>
                            <div id="previewContent" class="article-content" style="line-height: 1.8; font-size: 1.05rem;"></div>
                        </div>
                    </div>
                    <div class="col-lg-4 bg-light">
                        <div class="p-4">
                            <input type="hidden" id="previewArtikelId">
                            <h6 class="font-weight-bold mb-3">Panel Kelola</h6>

                            <div class="card mb-3 shadow-sm">
                                <div class="card-header bg-white">
                                    <h6 class="mb-0 font-weight-bold">Ubah Status</h6>
                                </div>
                                <div class="card-body">
                                    <label class="small font-weight-bold">Status</label>
                                    <select class="form-control mb-3" id="previewStatus">
                                        <option value="pending">Menunggu Persetujuan</option>
                                        <option value="approved">Terbitkan</option>
                                        <option value="rejected">Tolak</option>
                                    </select>
                                    <button class="btn btn-primary btn-block" onclick="updateStatusArtikel()">
                                        Simpan
                                    </button>
                                </div>
                            </div>

                            <div class="card shadow-sm">
                                <div class="card-header bg-white">
                                    <h6 class="mb-0 font-weight-bold">Lainnya</h6>
                                </div>
                                <div class="card-body">
                                    <button class="btn btn-warning btn-block mb-2" onclick="editArtikelFromPreview()">
                                        Edit Artikel
                                    </button>
                                    <button class="btn btn-outline-danger btn-block" onclick="hapusArtikelFromPreview()">
                                        Hapus Artikel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
const dataArticles = <?= json_encode($articles ?? []) ?>;

if (document.getElementById('contentArtikel')) {
    CKEDITOR.replace('contentArtikel', {
        height: 300,
        removeButtons: 'Save,NewPage,Preview,Print,Templates,Cut,Copy,Paste,PasteText,PasteFromWord,Undo,Redo,Find,Replace,SelectAll,Scayt,Form,Checkbox,Radio,TextField,Textarea,Select,Button,ImageButton,HiddenField,Strike,Subscript,Superscript,CopyFormatting,RemoveFormat,Outdent,Indent,CreateDiv,Blockquote,BidiLtr,BidiRtl,Language,Unlink,Anchor,Image,Flash,Table,HorizontalRule,Smiley,SpecialChar,PageBreak,Iframe,Maximize,ShowBlocks,About'
    });
}

document.addEventListener('DOMContentLoaded', function() {
    $('#titleInput').on('focus', function() { $('#helper-title').slideDown(200); }).on('blur', function() { $('#helper-title').slideUp(200); });
    $('#contentArtikel').on('focus', function() { $('#helper-content').slideDown(200); }).on('blur', function() { $('#helper-content').slideUp(200); });

    if (window.jQuery && $.fn && $.fn.tooltip) {
        $('[data-toggle="tooltip"]').tooltip();
    }
});
</script>
