<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Poster Edukasi<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
  'headerVariant' => 'media-showcase',
  'headerIcon'    => 'bi-image',
  'pageKicker'    => 'Materi Visual',
  'pageHeading'   => 'Poster Edukasi Kesehatan',
  'pageDesc'      => 'Ringkasan informasi kesehatan dalam bentuk poster yang mudah dibaca dan dibagikan.',
  'headerChips'   => ['Siap Unduh', 'Gratis untuk Warga'],
  'headerAction'  => ['label' => 'Lihat Modul', 'url' => base_url('modul'), 'icon' => 'bi-journal-text'],
  'breadcrumbs'   => [['label' => 'Poster Edukasi']]
]) ?>

<section class="section">
  <div class="container">
    <?php
      $allPosters = [];
      foreach (($postersByCategory ?? []) as $catName => $items) {
          foreach ($items as $item) {
              $item['_cat_group'] = $catName;
              $allPosters[] = $item;
          }
      }
    ?>

    <?php if (!empty($categories)): ?>
      <div class="filter-pills mb-4" id="posterFilterTabs">
        <button type="button" class="filter-pill active" data-filter="all">Semua</button>
        <?php foreach ($categories as $cat): ?>
          <button type="button" class="filter-pill" data-filter="<?= esc($cat['name']) ?>"><?= esc($cat['name']) ?></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="row g-4" id="posterGrid">
      <?php if (!empty($allPosters)): ?>
        <?php foreach ($allPosters as $poster): ?>
          <div class="col-sm-6 col-lg-3" data-poster-cat="<?= esc($poster['_cat_group']) ?>">
            <div class="enamel-card">
              <?php $thumbUrl = !empty($poster['thumbnail']) ? base_url('uploads/posters/' . $poster['thumbnail']) : ''; ?>
              <a href="<?= esc($poster['link_drive']) ?>"
                 <?php if ($thumbUrl): ?>
                   data-lightbox-src="<?= esc($thumbUrl) ?>"
                   data-lightbox-title="<?= esc($poster['title']) ?>"
                   data-lightbox-link="<?= esc($poster['link_drive']) ?>"
                 <?php else: ?>
                   target="_blank" rel="noopener noreferrer"
                 <?php endif; ?>
                 class="card-media card-media-poster d-block" aria-label="Pratinjau <?= esc($poster['title']) ?>">
                <?php if ($thumbUrl): ?>
                  <img src="<?= esc($thumbUrl) ?>" alt="<?= esc($poster['title']) ?>" loading="lazy" decoding="async"
                       onerror="this.outerHTML='<div class=\'media-fallback\'><i class=\'bi bi-image\'></i></div>'">
                <?php else: ?>
                  <div class="media-fallback"><i class="bi bi-image"></i></div>
                <?php endif; ?>
              </a>
              <div class="card-inner">
                <span class="tag-pill align-self-start mb-2"><?= esc($poster['_cat_group']) ?></span>
                <h2 class="h6 mb-3"><?= esc($poster['title']) ?></h2>
                <a href="<?= esc($poster['link_drive']) ?>" target="_blank" rel="noopener noreferrer"
                   class="btn-enamel-ghost btn-enamel-sm mt-auto w-100">
                  Buka Poster <i class="bi bi-box-arrow-up-right"></i>
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="empty-state">
            <i class="bi bi-image"></i>
            <h5 class="mb-1">Belum ada poster tersedia</h5>
            <p class="text-muted mb-0">Poster edukasi akan ditampilkan di halaman ini.</p>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Lightweight Poster Lightbox -->
<div class="ef-lightbox" id="posterLightbox" role="dialog" aria-modal="true" aria-labelledby="lbTitle">
  <div class="ef-lightbox-inner">
    <img id="lbImage" src="" alt="" class="ef-lightbox-img">
    <div class="ef-lightbox-bar">
      <h6 id="lbTitle" class="m-0 fw-bold"></h6>
      <div class="d-flex gap-2">
        <a id="lbDriveLink" href="#" target="_blank" rel="noopener noreferrer" class="btn-enamel btn-enamel-sm">
          Buka / Unduh <i class="bi bi-box-arrow-up-right"></i>
        </a>
        <button type="button" class="btn-enamel-ghost btn-enamel-sm" data-lb-close>Tutup</button>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  const tabs = document.getElementById('posterFilterTabs');
  if (!tabs) return;
  tabs.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-filter]');
    if (!btn) return;
    tabs.querySelectorAll('.filter-pill').forEach((b) => b.classList.remove('active'));
    btn.classList.add('active');
    const val = btn.dataset.filter;
    document.querySelectorAll('[data-poster-cat]').forEach((card) => {
      card.classList.toggle('d-none', val !== 'all' && card.dataset.posterCat !== val);
    });
  });
})();
</script>
<?= $this->endSection() ?>
