<!-- Modal FAQ -->
<div class="modal fade" id="modalFaq" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titleFaq">Tambah FAQ</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="formFaq">
                <input type="hidden" id="faqId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Kategori * <small class="text-muted">(Pilih minimal 1)</small></label>
                        <div class="error-message text-danger small mb-1" id="error-faq-category" style="display:none;"></div>
                        <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
                            <?php
                            $categoryModel = new \App\Models\CategoryModel();
                            $faqCategories = $categoryModel->getByType('tanya_jawab');
                            foreach ($faqCategories as $cat):
                            ?>
                            <div class="form-check">
                                <input class="form-check-input faq-category-checkbox" type="checkbox" name="categories[]" value="<?= $cat['id'] ?>" id="faqCat<?= $cat['id'] ?>">
                                <label class="form-check-label" for="faqCat<?= $cat['id'] ?>"><?= esc($cat['name']) ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Pertanyaan *</label>
                        <div class="error-message text-danger small mb-1" id="error-pertanyaan" style="display:none;"></div>
                        <textarea class="form-control form-control-sm" name="pertanyaan" id="pertanyaanInput" rows="3" placeholder="Tulis pertanyaan di sini..." required></textarea>
                        <small class="text-muted helper-text" id="helper-pertanyaan" style="display:none;"><i class="fas fa-info-circle mr-1"></i>Minimal 10 karakter</small>
                    </div>
                    <div class="mb-3">
                        <label>Jawaban *</label>
                        <div class="error-message text-danger small mb-1" id="error-jawaban" style="display:none;"></div>
                        <textarea class="form-control form-control-sm" name="jawaban" id="jawabanFaq" rows="5" placeholder="Tulis jawaban di sini..." required></textarea>
                        <small class="text-muted helper-text" id="helper-jawaban" style="display:none;"><i class="fas fa-info-circle mr-1"></i>Minimal 20 karakter</small>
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

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
const dataFaqs = <?= json_encode($faqs ?? []) ?>;

if (document.getElementById('jawabanFaq')) {
    CKEDITOR.replace('jawabanFaq', {
        height: 250,
        removeButtons: 'Save,NewPage,Preview,Print,Templates'
    });
}

document.addEventListener('DOMContentLoaded', function() {
    $('#pertanyaanInput').on('focus', function() { $('#helper-pertanyaan').slideDown(200); }).on('blur', function() { $('#helper-pertanyaan').slideUp(200); });
    $('#jawabanFaq').on('focus', function() { $('#helper-jawaban').slideDown(200); }).on('blur', function() { $('#helper-jawaban').slideUp(200); });
});
</script>
