<?= $this->extend('layouts/app') ?>

<?php
$displayName = ($name ?? 'semua') === 'semua' ? 'Semua Artikel' : 'Artikel ' . $name;
$catModel = new \App\Models\CategoryModel();
$allArtCats = $catModel->where(['type' => 'artikel', 'is_active' => 1])->findAll();
?>

<?= $this->section('title') ?><?= esc($displayName) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
  'headerVariant' => 'centered-editorial',
  'headerIcon'    => 'bi-newspaper',
  'headerSearch'  => true,
  'pageKicker'    => 'Artikel Kesehatan',
  'pageHeading'   => $displayName,
  'pageDesc'      => 'Bacaan singkat dari bidang Farmasi, Gizi, dan Kebidanan untuk keluarga.',
  'breadcrumbs'   => [
    ['label' => 'Artikel', 'url' => base_url('artikel')],
    ['label' => $displayName],
  ]
]) ?>

<section class="section">
  <div class="container">
    <!-- Scrollable Category Filter Pills -->
    <div class="filter-pills mb-4" aria-label="Filter kategori artikel">
      <a href="<?= base_url('artikel') ?>" class="filter-pill <?= ($name ?? 'semua') === 'semua' ? 'active' : '' ?>">Semua</a>
      <?php foreach ($allArtCats as $cat): ?>
        <a href="<?= base_url('artikel/' . $cat['slug']) ?>"
           class="filter-pill <?= strtolower($name ?? '') === strtolower($cat['name']) ? 'active' : '' ?>">
          <?= esc($cat['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="row g-4">
      <?php if (!empty($cArtikel)): ?>
        <?php foreach ($cArtikel as $art): ?>
          <?php
            $artSlug = $art['slug'] ?: $art['id'];
            $artImg  = !empty($art['image']) ? base_url('uploads/articles/' . $art['image']) : '';
            $artDate = !empty($art['created_at']) ? date('d M Y', strtotime($art['created_at'])) : '';
          ?>
          <div class="col-md-6 col-lg-4">
            <article class="enamel-card">
              <a href="<?= base_url('artikel/baca/' . $artSlug) ?>" class="card-media d-block">
                <?php if ($artImg): ?>
                  <img src="<?= esc($artImg) ?>" alt="<?= esc($art['title']) ?>" loading="lazy" decoding="async"
                       onerror="this.outerHTML='<div class=\'media-fallback\'><i class=\'bi bi-journal-medical\'></i></div>'">
                <?php else: ?>
                  <div class="media-fallback"><i class="bi bi-journal-medical"></i></div>
                <?php endif; ?>
              </a>
              <div class="card-inner">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                  <span class="tag-pill"><?= esc($art['category'] ?? 'Umum') ?></span>
                  <small class="text-muted"><?= esc($artDate) ?></small>
                </div>
                <h2 class="h5 mb-2">
                  <a href="<?= base_url('artikel/baca/' . $artSlug) ?>" class="text-dark"><?= esc($art['title']) ?></a>
                </h2>
                <p class="small text-muted mb-3">
                  <?= esc(mb_strimwidth(strip_tags($art['content'] ?? ''), 0, 115, '...')) ?>
                </p>
                <div class="mt-auto d-flex align-items-center justify-content-between small text-muted pt-2 border-top">
                  <span><i class="bi bi-eye me-1"></i><?= (int) ($art['views'] ?? 0) ?></span>
                  <div class="d-flex align-items-center gap-2">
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
                    <a href="<?= base_url('artikel/baca/' . $artSlug) ?>" class="fw-bold">
                      Baca <i class="bi bi-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="empty-state">
            <i class="bi bi-journal-x"></i>
            <h5 class="mb-1">Belum ada artikel</h5>
            <p class="text-muted mb-3">Belum ada artikel terpublikasi pada kategori ini.</p>
            <a href="<?= base_url('artikel') ?>" class="btn-enamel btn-enamel-sm">Lihat Semua Artikel</a>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <?php if (!empty($pager)): ?>
      <div class="mt-5 d-flex justify-content-center">
        <?= $pager->links() ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
