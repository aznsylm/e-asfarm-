<?= $this->extend('layouts/app') ?>

<?php $activeCatName = $kategori['display_name'] ?? 'Umum'; ?>

<?= $this->section('title') ?>Tanya Jawab — <?= esc($activeCatName) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
  'headerVariant' => 'centered-editorial',
  'headerIcon'    => 'bi-question-circle',
  'headerSearch'  => true,
  'pageKicker'    => 'Tanya Jawab',
  'pageHeading'   => 'FAQ ' . $activeCatName,
  'pageDesc'      => 'Jawaban singkat untuk pertanyaan kesehatan yang sering diajukan warga.',
  'breadcrumbs'   => [
    ['label' => 'Tanya Jawab'],
    ['label' => $activeCatName],
  ]
]) ?>

<section class="section">
  <div class="container">
    <?php if (!empty($tanyaJawabCategories)): ?>
      <div class="filter-pills mb-4" aria-label="Kategori tanya jawab">
        <?php foreach ($tanyaJawabCategories as $cat): ?>
          <a href="<?= base_url('tanya-jawab/' . $cat['slug']) ?>"
             class="filter-pill <?= ($kategori['name'] ?? '') === $cat['slug'] ? 'active' : '' ?>">
            <?= esc($cat['name']) ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Quick client-side filter -->
    <div class="mb-4" style="max-width: 440px;">
      <input type="search" id="faqQuickSearch" class="form-control" placeholder="Saring pertanyaan di kategori ini...">
    </div>

    <?php if (!empty($tanyaJawab)): ?>
      <div class="accordion enamel-accordion" id="faqPageAccordion">
        <?php foreach ($tanyaJawab as $idx => $faq): ?>
          <div class="accordion-item" data-faq-item>
            <h2 class="accordion-header" id="faqPHead<?= $idx ?>">
              <button class="accordion-button <?= $idx > 0 ? 'collapsed' : '' ?>" type="button"
                      data-bs-toggle="collapse" data-bs-target="#faqPBody<?= $idx ?>"
                      aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>" aria-controls="faqPBody<?= $idx ?>">
                <?= esc($faq['pertanyaan'] ?? '') ?>
              </button>
            </h2>
            <div id="faqPBody<?= $idx ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>"
                 aria-labelledby="faqPHead<?= $idx ?>" data-bs-parent="#faqPageAccordion">
              <div class="accordion-body">
                <?= nl2br(esc(strip_tags($faq['jawaban'] ?? ''))) ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <i class="bi bi-question-circle"></i>
        <h5 class="mb-1">Belum ada pertanyaan di kategori ini</h5>
        <p class="text-muted mb-3">Anda dapat bertanya langsung kepada pakar melalui WhatsApp.</p>
        <button type="button" class="btn-enamel btn-enamel-sm" data-open-wa>
          <i class="bi bi-whatsapp"></i> Konsultasi Pakar
        </button>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  const input = document.getElementById('faqQuickSearch');
  if (!input) return;
  input.addEventListener('input', () => {
    const q = input.value.trim().toLowerCase();
    document.querySelectorAll('[data-faq-item]').forEach((item) => {
      item.classList.toggle('d-none', q !== '' && !item.textContent.toLowerCase().includes(q));
    });
  });
})();
</script>
<?= $this->endSection() ?>
