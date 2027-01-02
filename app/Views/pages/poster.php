<?= $this->extend('layouts/app') ?>

<?php
$curPage       = max(1, (int) ($_GET['page'] ?? 1));
$searchVal     = $search ?? '';
$showSpotlight = ($curPage === 1 && $searchVal === '' && count($posters ?? []) >= 3);
$spotlightList = $showSpotlight ? array_slice($posters, 0, 2) : [];
$galleryList   = $showSpotlight ? array_slice($posters, 2) : ($posters ?? []);
?>

<?= $this->section('title') ?>Poster Edukasi<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
.pg-toolbar {
  background: var(--surface-color, #FFFFFF);
  border: 1px solid var(--border-color, #E2E8F0);
  border-radius: 18px;
  padding: 0.75rem 1rem;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem 1rem;
}
.pg-search-input {
  min-height: 40px;
  border-radius: 99px;
  border: 1px solid var(--border-color, #E2E8F0);
  background: #F8FAFC;
  padding: 0.45rem 1rem;
  font-size: 0.88rem;
}
.pg-search-input:focus {
  background: #FFFFFF;
  border-color: var(--accent-color, #0E7AE6);
  box-shadow: 0 0 0 3px rgba(14, 122, 230, 0.12);
}
.pg-card {
  height: 100%;
  display: flex;
  flex-direction: column;
  background: var(--surface-color, #FFFFFF);
  border: 1px solid var(--border-color, #E2E8F0);
  border-radius: 18px;
  overflow: hidden;
  transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}
.pg-card:hover {
  border-color: rgba(14, 122, 230, 0.4);
  box-shadow: 0 14px 32px rgba(19, 37, 58, 0.08);
  transform: translateY(-3px);
}
.pg-frame {
  position: relative;
  aspect-ratio: 16 / 10;
  overflow: hidden;
  background: #F1F5F9;
  display: block;
}
.pg-card.is-spotlight .pg-frame {
  aspect-ratio: 16 / 9;
}
.pg-frame img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.42s cubic-bezier(0.22, 1, 0.36, 1);
}
.pg-card:hover .pg-frame img {
  transform: scale(1.04);
}
.pg-frame-tag {
  position: absolute;
  top: 0.75rem;
  left: 0.75rem;
  background: rgba(255, 255, 255, 0.92);
  color: #13253A;
  font-size: 0.72rem;
  font-weight: 700;
  padding: 0.24rem 0.65rem;
  border-radius: 99px;
  border: 1px solid rgba(19, 37, 58, 0.08);
  backdrop-filter: blur(6px);
}
.pg-hover-pill {
  position: absolute;
  inset: 0;
  background: rgba(19, 37, 58, 0.36);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.22s ease;
}
.pg-hover-pill span {
  background: #FFFFFF;
  color: #13253A;
  font-size: 0.8rem;
  font-weight: 700;
  padding: 0.4rem 0.9rem;
  border-radius: 99px;
  box-shadow: 0 6px 18px rgba(19, 37, 58, 0.22);
}
.pg-card:hover .pg-hover-pill {
  opacity: 1;
}
.pg-body {
  padding: 1.05rem 1.15rem 1.15rem;
  display: flex;
  flex-direction: column;
  flex: 1;
}
.pg-title {
  font-size: 0.96rem;
  font-weight: 700;
  line-height: 1.4;
  color: #13253A;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.pg-card.is-spotlight .pg-title {
  font-size: 1.12rem;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
  'headerVariant' => 'media-showcase',
  'headerIcon'    => 'bi-image',
  'pageKicker'    => 'Galeri Visual Kesehatan',
  'pageHeading'   => 'Poster Edukasi Keluarga',
  'pageDesc'      => 'Ringkasan infografis kesehatan yang siap dibaca cepat, diperbesar, dan dibagikan untuk warga.',
  'headerChips'   => ['Siap Unduh', 'Gratis untuk Warga'],
  'headerAction'  => ['label' => 'Lihat Modul', 'url' => base_url('modul'), 'icon' => 'bi-journal-text'],
  'breadcrumbs'   => [['label' => 'Poster Edukasi']]
]) ?>

<section class="section">
  <div class="container">
    <!-- Floating Gallery Toolbar -->
    <div class="pg-toolbar mb-4">
      <?php if (! empty($categories)): ?>
        <div class="filter-pills m-0" aria-label="Filter kategori poster">
          <a href="<?= base_url('poster' . ($searchVal !== '' ? '?q=' . urlencode($searchVal) : '')) ?>"
             data-ef-page
             class="filter-pill <?= empty($activeCatSlug) ? 'active' : '' ?>">Semua</a>
          <?php foreach ($categories as $cat): ?>
            <?php
              $qParams = ['kategori' => $cat['slug']];
              if ($searchVal !== '') $qParams['q'] = $searchVal;
            ?>
            <a href="<?= base_url('poster?' . http_build_query($qParams)) ?>"
               data-ef-page
               class="filter-pill <?= ($activeCatSlug ?? '') === $cat['slug'] ? 'active' : '' ?>">
              <?= esc($cat['name']) ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="get" action="<?= base_url('poster') ?>" class="ms-lg-auto" style="min-width: 230px; max-width: 310px; width: 100%;" id="posterSearchForm">
        <?php if (! empty($activeCatSlug)): ?>
          <input type="hidden" name="kategori" value="<?= esc($activeCatSlug) ?>">
        <?php endif; ?>
        <input type="search" name="q" value="<?= esc($searchVal) ?>"
               class="form-control pg-search-input"
               placeholder="Cari judul poster..." aria-label="Cari judul poster">
      </form>
    </div>

    <?php if (! empty($posters)): ?>
      <!-- 1. Asymmetric Spotlight Row (2 Poster Pilihan Besar di Halaman 1) -->
      <?php if (! empty($spotlightList)): ?>
        <div class="row g-4 mb-4">
          <?php foreach ($spotlightList as $poster): ?>
            <?php $thumbUrl = ! empty($poster['thumbnail']) ? base_url('uploads/posters/' . $poster['thumbnail']) : ''; ?>
            <div class="col-md-6">
              <div class="pg-card is-spotlight">
                <a href="<?= esc($poster['link_drive']) ?>"
                   <?php if ($thumbUrl): ?>
                     data-lightbox-src="<?= esc($thumbUrl) ?>"
                     data-lightbox-title="<?= esc($poster['title']) ?>"
                     data-lightbox-link="<?= esc($poster['link_drive']) ?>"
                   <?php else: ?>
                     target="_blank" rel="noopener noreferrer"
                   <?php endif; ?>
                   class="pg-frame" aria-label="Pratinjau <?= esc($poster['title']) ?>">
                  <span class="pg-frame-tag"><?= esc($poster['category'] ?: 'Edukasi') ?></span>
                  <?php if ($thumbUrl): ?>
                    <img src="<?= esc($thumbUrl) ?>" alt="<?= esc($poster['title']) ?>" loading="eager" decoding="async"
                         onerror="this.outerHTML='<div class=\'media-fallback\'><i class=\'bi bi-image\'></i></div>'">
                    <div class="pg-hover-pill"><span>Lihat Pratinjau Penuh</span></div>
                  <?php else: ?>
                    <div class="media-fallback"><i class="bi bi-image"></i></div>
                  <?php endif; ?>
                </a>
                <div class="pg-body">
                  <h2 class="pg-title mb-3"><?= esc($poster['title']) ?></h2>
                  <div class="mt-auto d-flex align-items-center justify-content-between gap-2 pt-2 border-top">
                    <span class="small text-muted">Poster Edukasi</span>
                    <a href="<?= esc($poster['link_drive']) ?>" target="_blank" rel="noopener noreferrer" class="fw-bold small text-primary">
                      Buka / Unduh &rarr;
                    </a>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- 2. Galeri 4 Kolom -->
      <?php if (! empty($galleryList)): ?>
        <div class="row g-4" id="posterGrid">
          <?php foreach ($galleryList as $poster): ?>
            <?php $thumbUrl = ! empty($poster['thumbnail']) ? base_url('uploads/posters/' . $poster['thumbnail']) : ''; ?>
            <div class="col-sm-6 col-lg-3">
              <div class="pg-card">
                <a href="<?= esc($poster['link_drive']) ?>"
                   <?php if ($thumbUrl): ?>
                     data-lightbox-src="<?= esc($thumbUrl) ?>"
                     data-lightbox-title="<?= esc($poster['title']) ?>"
                     data-lightbox-link="<?= esc($poster['link_drive']) ?>"
                   <?php else: ?>
                     target="_blank" rel="noopener noreferrer"
                   <?php endif; ?>
                   class="pg-frame" aria-label="Pratinjau <?= esc($poster['title']) ?>">
                  <span class="pg-frame-tag"><?= esc($poster['category'] ?: 'Edukasi') ?></span>
                  <?php if ($thumbUrl): ?>
                    <img src="<?= esc($thumbUrl) ?>" alt="<?= esc($poster['title']) ?>" loading="lazy" decoding="async"
                         onerror="this.outerHTML='<div class=\'media-fallback\'><i class=\'bi bi-image\'></i></div>'">
                    <div class="pg-hover-pill"><span>Pratinjau</span></div>
                  <?php else: ?>
                    <div class="media-fallback"><i class="bi bi-image"></i></div>
                  <?php endif; ?>
                </a>
                <div class="pg-body">
                  <h3 class="pg-title mb-3"><?= esc($poster['title']) ?></h3>
                  <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between">
                    <a href="<?= esc($poster['link_drive']) ?>" target="_blank" rel="noopener noreferrer" class="fw-bold small text-primary">
                      Buka Poster &rarr;
                    </a>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php else: ?>
      <div class="empty-state">
        <i class="bi bi-image"></i>
        <h5 class="mb-1">Poster tidak ditemukan</h5>
        <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
        <a href="<?= base_url('poster') ?>" data-ef-page class="btn-enamel btn-enamel-sm">Reset Filter</a>
      </div>
    <?php endif; ?>

    <?php if (! empty($pager)): ?>
      <div class="mt-5">
        <?= $pager->links() ?>
      </div>
    <?php endif; ?>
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
  var form = document.getElementById('posterSearchForm');
  var input = form ? form.querySelector('input[name="q"]') : null;
  if (!form || !input) return;
  var timer = null;
  input.addEventListener('input', function () {
    clearTimeout(timer);
    timer = setTimeout(function () {
      if (typeof window.efTriggerPageLoading === 'function') window.efTriggerPageLoading();
      form.submit();
    }, 450);
  });
})();
</script>
<?= $this->endSection() ?>
