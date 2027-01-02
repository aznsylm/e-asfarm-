<?= $this->extend('layouts/app') ?>

<?php $searchVal = $search ?? ''; ?>

<?= $this->section('title') ?>Modul Pembelajaran<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
.md-toolbar {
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
.md-search-input {
  min-height: 40px;
  border-radius: 99px;
  border: 1px solid var(--border-color, #E2E8F0);
  background: #F8FAFC;
  padding: 0.45rem 1rem;
  font-size: 0.88rem;
}
.md-search-input:focus {
  background: #FFFFFF;
  border-color: var(--accent-color, #0E7AE6);
  box-shadow: 0 0 0 3px rgba(14, 122, 230, 0.12);
}
/* Horizontal Digital Library Shelf Card (Zero border-left) */
.md-shelf-card {
  height: 100%;
  display: flex;
  align-items: stretch;
  gap: 1.15rem;
  padding: 1rem;
  background: var(--surface-color, #FFFFFF);
  border: 1px solid var(--border-color, #E2E8F0);
  border-radius: 18px;
  transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}
.md-shelf-card:hover {
  border-color: rgba(14, 122, 230, 0.4);
  box-shadow: 0 12px 28px rgba(19, 37, 58, 0.07);
  transform: translateY(-2px);
}
.md-cover-wrap {
  width: 148px;
  min-width: 148px;
  aspect-ratio: 4 / 3;
  border-radius: 12px;
  overflow: hidden;
  background: #F1F5F9;
  border: 1px solid rgba(19, 37, 58, 0.07);
  align-self: center;
  display: block;
}
.md-cover-wrap img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
}
.md-shelf-card:hover .md-cover-wrap img {
  transform: scale(1.04);
}
.md-shelf-body {
  display: flex;
  flex-direction: column;
  flex: 1;
  min-width: 0;
}
.md-shelf-title {
  font-size: 1rem;
  font-weight: 700;
  line-height: 1.4;
  color: #13253A;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.md-shelf-meta {
  font-size: 0.78rem;
  color: #64748B;
}
@media (max-width: 575.98px) {
  .md-shelf-card {
    gap: 0.85rem;
    padding: 0.8rem;
  }
  .md-cover-wrap {
    width: 102px;
    min-width: 102px;
  }
  .md-shelf-title {
    font-size: 0.92rem;
  }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
  'headerVariant' => 'media-showcase',
  'headerIcon'    => 'bi-journal-text',
  'pageKicker'    => 'Pustaka Digital E-Asfarm',
  'pageHeading'   => 'Modul Pembelajaran Kesehatan',
  'pageDesc'      => 'Koleksi buku saku dan panduan terstruktur untuk kader kesehatan, ibu hamil, dan keluarga.',
  'headerChips'   => ['Buku Saku PDF', 'Panduan Kader'],
  'headerAction'  => ['label' => 'Lihat Poster', 'url' => base_url('poster'), 'icon' => 'bi-image'],
  'breadcrumbs'   => [['label' => 'Modul Pembelajaran']]
]) ?>

<section class="section">
  <div class="container">
    <!-- Floating Library Toolbar -->
    <div class="md-toolbar mb-4">
      <?php if (! empty($categories)): ?>
        <div class="filter-pills m-0" aria-label="Filter kategori modul">
          <a href="<?= base_url('modul' . ($searchVal !== '' ? '?q=' . urlencode($searchVal) : '')) ?>"
             data-ef-page
             class="filter-pill <?= empty($activeCatSlug) ? 'active' : '' ?>">Semua</a>
          <?php foreach ($categories as $cat): ?>
            <?php
              $qParams = ['kategori' => $cat['slug']];
              if ($searchVal !== '') $qParams['q'] = $searchVal;
            ?>
            <a href="<?= base_url('modul?' . http_build_query($qParams)) ?>"
               data-ef-page
               class="filter-pill <?= ($activeCatSlug ?? '') === $cat['slug'] ? 'active' : '' ?>">
              <?= esc($cat['name']) ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="get" action="<?= base_url('modul') ?>" class="ms-lg-auto" style="min-width: 230px; max-width: 310px; width: 100%;" id="modulSearchForm">
        <?php if (! empty($activeCatSlug)): ?>
          <input type="hidden" name="kategori" value="<?= esc($activeCatSlug) ?>">
        <?php endif; ?>
        <input type="search" name="q" value="<?= esc($searchVal) ?>"
               class="form-control md-search-input"
               placeholder="Cari judul modul..." aria-label="Cari judul modul">
      </form>
    </div>

    <?php if (! empty($moduls)): ?>
      <div class="row g-3 g-md-4">
        <?php foreach ($moduls as $modul): ?>
          <?php $modDate = ! empty($modul['created_at']) ? date('M Y', strtotime($modul['created_at'])) : ''; ?>
          <div class="col-lg-6">
            <article class="md-shelf-card">
              <a href="<?= esc($modul['link_drive']) ?>" target="_blank" rel="noopener noreferrer" class="md-cover-wrap" aria-label="Unduh <?= esc($modul['title']) ?>">
                <?php if (! empty($modul['thumbnail'])): ?>
                  <img src="<?= base_url('uploads/moduls/' . $modul['thumbnail']) ?>" alt="<?= esc($modul['title']) ?>" loading="lazy" decoding="async"
                       onerror="this.outerHTML='<div class=\'media-fallback\'><i class=\'bi bi-journal-bookmark\'></i></div>'">
                <?php else: ?>
                  <div class="media-fallback"><i class="bi bi-journal-bookmark"></i></div>
                <?php endif; ?>
              </a>
              <div class="md-shelf-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                  <span class="tag-pill"><?= esc($modul['category'] ?: 'Modul') ?></span>
                  <?php if ($modDate): ?>
                    <span class="md-shelf-meta"><?= esc($modDate) ?></span>
                  <?php endif; ?>
                </div>
                <h2 class="md-shelf-title mb-2"><?= esc($modul['title']) ?></h2>
                <div class="mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top">
                  <span class="md-shelf-meta">Buku Saku PDF · Gratis</span>
                  <a href="<?= esc($modul['link_drive']) ?>" target="_blank" rel="noopener noreferrer" class="fw-bold small text-primary">
                    Buka Modul &rarr;
                  </a>
                </div>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <i class="bi bi-journal-bookmark"></i>
        <h5 class="mb-1">Modul tidak ditemukan</h5>
        <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
        <a href="<?= base_url('modul') ?>" data-ef-page class="btn-enamel btn-enamel-sm">Reset Filter</a>
      </div>
    <?php endif; ?>

    <?php if (! empty($pager)): ?>
      <div class="mt-5">
        <?= $pager->links() ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  var form = document.getElementById('modulSearchForm');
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
