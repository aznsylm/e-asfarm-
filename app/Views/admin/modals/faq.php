<!-- Summernote BS5 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css">

<!-- Modal FAQ (Bootstrap 5) -->
<div class="modal fade" id="modalFaq" tabindex="-1" aria-labelledby="titleFaq" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titleFaq">Tambah Tanya Jawab</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formFaq">
                <input type="hidden" id="faqId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span> <span class="text-muted fw-normal">(Pilih minimal 1)</span></label>
                        <div class="error-message text-danger small mb-1" id="error-faq-category" style="display:none;"></div>
                        <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
                            <?php
                            $categoryModel = new \App\Models\CategoryModel();
                            $faqCategories = $categoryModel->getByType('tanya_jawab');
                            foreach ($faqCategories as $cat):
                            ?>
                            <div class="form-check">
                                <input class="form-check-input faq-category-checkbox" type="checkbox" name="categories[]" value="<?= (int) $cat['id'] ?>" id="faqCat<?= (int) $cat['id'] ?>">
                                <label class="form-check-label small" for="faqCat<?= (int) $cat['id'] ?>"><?= esc($cat['name']) ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pertanyaan <span class="text-danger">*</span></label>
                        <div class="error-message text-danger small mb-1" id="error-pertanyaan" style="display:none;"></div>
                        <textarea class="form-control form-control-sm" name="pertanyaan" id="pertanyaanInput" rows="3" placeholder="Tulis pertanyaan di sini..." required></textarea>
                        <small class="text-muted helper-text" id="helper-pertanyaan" style="display:none;">Minimal 10 karakter</small>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Jawaban <span class="text-danger">*</span></label>
                        <div class="error-message text-danger small mb-1" id="error-jawaban" style="display:none;"></div>
                        <textarea class="form-control form-control-sm" name="jawaban" id="jawabanFaq" rows="5" placeholder="Tulis jawaban di sini..." required></textarea>
                        <small class="text-muted helper-text" id="helper-jawaban" style="display:none;">Minimal 20 karakter</small>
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

<!-- Summernote BS5 JS -->
<script>
const dataFaqs = <?= json_encode($faqs ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

document.addEventListener('DOMContentLoaded', function() {
    var snScript = document.createElement('script');
    snScript.src = 'https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js';
    snScript.onload = function () {
        if (window.jQuery && $.fn.summernote && $('#jawabanFaq').length) {
            $('#jawabanFaq').summernote({
                height: 220,
                placeholder: 'Tulis jawaban di sini...',
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']]
                ]
            });
        }
    };
    document.body.appendChild(snScript);

    $('#pertanyaanInput').on('focus', function() { $('#helper-pertanyaan').slideDown(150); }).on('blur', function() { $('#helper-pertanyaan').slideUp(150); });
});
</script>
