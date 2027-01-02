<?= $this->extend('layouts/app') ?>

<?php
$displayName = ($name ?? 'semua') === 'semua' ? 'Semua Artikel' : 'Artikel ' . $name;
$catModel    = new \App\Models\CategoryModel();
$allArtCats  = $catModel->where(['type' => 'artikel', 'is_active' => 1])->findAll();
$searchVal   = $search ?? '';
$curSlug     = $currentSlug ?? '';
$curPage     = max(1, (int) ($_GET['page'] ?? 1));
$showLead    = ($curPage === 1 && $searchVal === '' && ! empty($cArtikel));
$leadArt     = $showLead ? $cArtikel[0] : null;
$gridArts    = $showLead ? array_slice($cArtikel, 1) : ($cArtikel ?? []);
$formAction  = $curSlug !== '' ? base_url('artikel/' . $curSlug) : base_url('artikel');
?>

<?= $this->section('title') ?><?= esc($displayName) ?><?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
.ed-toolbar {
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
.ed-search-input {
  min-height: 40px;
  border-radius: 99px;
  border: 1px solid var(--border-color, #E2E8F0);
  background: #F8FAFC;
  padding: 0.45rem 1rem;
  font-size: 0.88rem;
  transition: border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
}
.ed-search-input:focus {
  background: #FFFFFF;
  border-color: var(--accent-color, #0E7AE6);
  box-shadow: 0 0 0 3px rgba(14, 122, 230, 0.12);
}
/* Lead Magazine Story (Full-width Asymmetric Split) */
.ed-lead-card {
  display: grid;
  grid-template-columns: 1.15fr 1fr;
  background: var(--surface-color, #FFFFFF);
  border: 1px solid var(--border-color, #E2E8F0);
  border-radius: 22px;
  overflow: hidden;
  transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}
.ed-lead-card:hover {
  border-color: rgba(14, 122, 230, 0.38);
  box-shadow: 0 16px 36px rgba(19, 37, 58, 0.08);
  transform: translateY(-2px);
}
.ed-lead-media {
  position: relative;
  overflow: hidden;
  min-height: 310px;
  background: #F1F5F9;
}
.ed-lead-media img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
}
.ed-lead-card:hover .ed-lead-media img {
  transform: scale(1.03);
}
.ed-lead-badge {
  position: absolute;
  top: 1rem;
  left: 1rem;
  background: rgba(19, 37, 58, 0.86);
  color: #FFFFFF;
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  padding: 0.3rem 0.75rem;
  border-radius: 99px;
  backdrop-filter: blur(6px);
}
.ed-lead-body {
  padding: 2rem;
  display: flex;
  flex-direction: column;
}
.ed-art-card {
  height: 100%;
  display: flex;
  flex-direction: column;
  background: var(--surface-color, #FFFFFF);
  border: 1px solid var(--border-color, #E2E8F0);
  border-radius: 18px;
  overflow: hidden;
  transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}
.ed-art-card:hover {
  border-color: rgba(14, 122, 230, 0.38);
  box-shadow: 0 12px 28px rgba(19, 37, 58, 0.07);
  transform: translateY(-3px);
}
.ed-art-media {
  aspect-ratio: 16 / 10;
  overflow: hidden;
  background: #F1F5F9;
  position: relative;
}
.ed-art-media img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
}
.ed-art-card:hover .ed-art-media img {
  transform: scale(1.04);
}
.ed-art-body {
  padding: 1.25rem;
  display: flex;
  flex-direction: column;
  flex: 1;
}
.ed-art-title {
  font-size: 1.04rem;
  line-height: 1.4;
  font-weight: 700;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.ed-art-excerpt {
  font-size: 0.87rem;
  line-height: 1.6;
  color: #64748B;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
@media (max-width: 991.98px) {
  .ed-lead-card {
    grid-template-columns: 1fr;
  }
  .ed-lead-media {
    min-height: 220px;
    aspect-ratio: 16 / 10;
  }
  .ed-lead-body {
    padding: 1.35rem;
  }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
  'headerVariant' => 'centered-editorial',
  'headerIcon'    => 'bi-newspaper',
  'headerSearch'  => false,
  'pageKicker'    => 'Jurnal Kesehatan Keluarga',
  'pageHeading'   => $displayName,
  'pageDesc'      => 'Bacaan terkurasi dari Apoteker, Kader Padukuhan, dan warga seputar ibu hamil, balita, dan remaja.',
  'breadcrumbs'   => [
    ['label' => 'Artikel', 'url' => base_url('artikel')],
    ['label' => $displayName],
  ]
]) ?>

<section class="section">
  <div class="container">
    <!-- Floating Editorial Toolbar: Filter + Live Search -->
    <div class="ed-toolbar mb-4">
      <div class="filter-pills m-0" aria-label="Filter kategori artikel">
        <a href="<?= base_url('artikel' . ($searchVal !== '' ? '?q=' . urlencode($searchVal) : '')) ?>"
           data-ef-page
           class="filter-pill <?= ($name ?? 'semua') === 'semua' ? 'active' : '' ?>">Semua</a>
        <?php foreach ($allArtCats as $cat): ?>
          <a href="<?= base_url('artikel/' . $cat['slug'] . ($searchVal !== '' ? '?q=' . urlencode($searchVal) : '')) ?>"
             data-ef-page
             class="filter-pill <?= strtolower($name ?? '') === strtolower($cat['name']) ? 'active' : '' ?>">
            <?= esc($cat['name']) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <form method="get" action="<?= esc($formAction, 'attr') ?>" class="ms-lg-auto" style="min-width: 230px; max-width: 310px; width: 100%;" id="artikelSearchForm">
        <input type="search" name="q" value="<?= esc($searchVal) ?>"
               class="form-control ed-search-input"
               placeholder="Cari judul atau penulis artikel..." aria-label="Cari artikel">
      </form>
    </div>

    <?php if (! empty($cArtikel)): ?>
      <!-- 1. Editorial Lead Story (Halaman 1) -->
      <?php if ($leadArt): ?>
        <?php
          $lSlug = $leadArt['slug'] ?: $leadArt['id'];
          $lImg  = ! empty($leadArt['image']) ? base_url('uploads/articles/' . $leadArt['image']) : '';
          $lDate = ! empty($leadArt['created_at']) ? date('d M Y', strtotime($leadArt['created_at'])) : '';
        ?>
        <article class="ed-lead-card mb-4">
          <a href="<?= base_url('artikel/baca/' . $lSlug) ?>" class="ed-lead-media d-block">
            <span class="ed-lead-badge">Sorotan Terbaru</span>
            <?php if ($lImg): ?>
              <img src="<?= esc($lImg) ?>" alt="<?= esc($leadArt['title']) ?>" loading="eager" decoding="async"
                   onerror="this.outerHTML='<div class=\'media-fallback\'><i class=\'bi bi-journal-medical\'></i></div>'">
            <?php else: ?>
              <div class="media-fallback"><i class="bi bi-journal-medical"></i></div>
            <?php endif; ?>
          </a>
          <div class="ed-lead-body">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
              <span class="tag-pill"><?= esc($leadArt['category'] ?? 'Umum') ?></span>
              <span class="small text-muted"><?= esc($lDate) ?></span>
            </div>
            <h2 class="h3 fw-bold mb-3" style="line-height: 1.3;">
              <a href="<?= base_url('artikel/baca/' . $lSlug) ?>" class="text-dark"><?= esc($leadArt['title']) ?></a>
            </h2>
            <p class="text-muted small mb-4" style="line-height: 1.7;">
              <?= esc(mb_strimwidth(trim(preg_replace('/\s+/', ' ', strip_tags(str_replace('<', ' <', (string) ($leadArt['content'] ?? ''))))), 0, 210, '...')) ?>
            </p>
            <div class="mt-auto d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3 border-top">
              <div class="small text-muted">
                <strong class="text-dark"><?= esc($leadArt['author_name'] ?? 'Tim E-Asfarm') ?></strong>
                · <?= number_format((int) ($leadArt['views'] ?? 0)) ?> pembaca
              </div>
              <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-link text-muted p-1" aria-label="Simpan artikel"
                        data-bookmark-toggle
                        data-bm-slug="<?= esc($lSlug) ?>"
                        data-bm-title="<?= esc($leadArt['title']) ?>"
                        data-bm-category="<?= esc($leadArt['category'] ?? 'Umum') ?>"
                        data-bm-url="<?= base_url('artikel/baca/' . $lSlug) ?>">
                  <i class="bi bi-bookmark"></i>
                </button>
                <a href="<?= base_url('artikel/baca/' . $lSlug) ?>" class="btn-enamel btn-enamel-sm">
                  Baca Artikel <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        </article>
      <?php endif; ?>

      <!-- 2. Grid Artikel 3 Kolom Editorial -->
      <?php if (! empty($gridArts)): ?>
        <div class="row g-4">
          <?php foreach ($gridArts as $art): ?>
            <?php
              $artSlug = $art['slug'] ?: $art['id'];
              $artImg  = ! empty($art['image']) ? base_url('uploads/articles/' . $art['image']) : '';
              $artDate = ! empty($art['created_at']) ? date('d M Y', strtotime($art['created_at'])) : '';
            ?>
            <div class="col-md-6 col-lg-4">
              <article class="ed-art-card">
                <a href="<?= base_url('artikel/baca/' . $artSlug) ?>" class="ed-art-media d-block">
                  <?php if ($artImg): ?>
                    <img src="<?= esc($artImg) ?>" alt="<?= esc($art['title']) ?>" loading="lazy" decoding="async"
                         onerror="this.outerHTML='<div class=\'media-fallback\'><i class=\'bi bi-journal-medical\'></i></div>'">
                  <?php else: ?>
                    <div class="media-fallback"><i class="bi bi-journal-medical"></i></div>
                  <?php endif; ?>
                </a>
                <div class="ed-art-body">
                  <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <span class="tag-pill"><?= esc($art['category'] ?? 'Umum') ?></span>
                    <small class="text-muted"><?= esc($artDate) ?></small>
                  </div>
                  <h3 class="ed-art-title mb-2">
                    <a href="<?= base_url('artikel/baca/' . $artSlug) ?>" class="text-dark"><?= esc($art['title']) ?></a>
                  </h3>
                  <p class="ed-art-excerpt mb-3">
                    <?= esc(mb_strimwidth(trim(preg_replace('/\s+/', ' ', strip_tags(str_replace('<', ' <', (string) ($art['content'] ?? ''))))), 0, 115, '...')) ?>
                  </p>
                  <div class="mt-auto d-flex align-items-center justify-content-between small text-muted pt-2 border-top">
                    <span class="text-truncate me-2"><?= esc($art['author_name'] ?? 'Tim E-Asfarm') ?> · <?= number_format((int) ($art['views'] ?? 0)) ?></span>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                      <button type="button"
                              class="btn btn-sm btn-link text-muted p-1"
                              aria-label="Simpan artikel"
                              data-bookmark-toggle
                              data-bm-slug="<?= esc($artSlug) ?>"
                              data-bm-title="<?= esc($art['title']) ?>"
                              data-bm-category="<?= esc($art['category'] ?? 'Umum') ?>"
                              data-bm-url="<?= base_url('artikel/baca/' . $artSlug) ?>">
                        <i class="bi bi-bookmark"></i>
                      </button>
                      <a href="<?= base_url('artikel/baca/' . $artSlug) ?>" class="fw-bold text-primary">
                        Baca &rarr;
                      </a>
                    </div>
                  </div>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php else: ?>
      <div class="empty-state">
        <i class="bi bi-journal-x"></i>
        <h5 class="mb-1">Artikel tidak ditemukan</h5>
        <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
        <a href="<?= base_url('artikel') ?>" data-ef-page class="btn-enamel btn-enamel-sm">Lihat Semua Artikel</a>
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
  var form = document.getElementById('artikelSearchForm');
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
