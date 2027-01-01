<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Modul Pembelajaran<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
  'headerVariant' => 'media-showcase',
  'headerIcon'    => 'bi-journal-text',
  'pageKicker'    => 'Panduan Lengkap',
  'pageHeading'   => 'Modul Pembelajaran Kesehatan',
  'pageDesc'      => 'Buku saku dan panduan terstruktur untuk kader, ibu hamil, dan keluarga.',
  'headerChips'   => ['Buku Saku PDF', 'Panduan Kader'],
  'headerAction'  => ['label' => 'Lihat Poster', 'url' => base_url('poster'), 'icon' => 'bi-image'],
  'breadcrumbs'   => [['label' => 'Modul Pembelajaran']]
]) ?>

<section class="section">
  <div class="container">
    <?php
      $allModuls = [];
      foreach (($modulsByCategory ?? []) as $catName => $items) {
          foreach ($items as $item) {
              $item['_cat_group'] = $catName;
              $allModuls[] = $item;
          }
      }
    ?>

    <?php if (!empty($categories)): ?>
      <div class="filter-pills mb-4" id="modulFilterTabs">
        <button type="button" class="filter-pill active" data-filter="all">Semua</button>
        <?php foreach ($categories as $cat): ?>
          <button type="button" class="filter-pill" data-filter="<?= esc($cat['name']) ?>"><?= esc($cat['name']) ?></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="row g-4">
      <?php if (!empty($allModuls)): ?>
        <?php foreach ($allModuls as $modul): ?>
          <div class="col-sm-6 col-lg-3" data-modul-cat="<?= esc($modul['_cat_group']) ?>">
            <div class="enamel-card">
              <a href="<?= esc($modul['link_drive']) ?>" target="_blank" rel="noopener noreferrer" class="card-media card-media-poster d-block">
                <?php if (!empty($modul['thumbnail'])): ?>
                  <img src="<?= base_url('uploads/moduls/' . $modul['thumbnail']) ?>" alt="<?= esc($modul['title']) ?>" loading="lazy" decoding="async"
                       onerror="this.outerHTML='<div class=\'media-fallback\'><i class=\'bi bi-journal-bookmark\'></i></div>'">
                <?php else: ?>
                  <div class="media-fallback"><i class="bi bi-journal-bookmark"></i></div>
                <?php endif; ?>
              </a>
              <div class="card-inner">
                <span class="tag-pill align-self-start mb-2"><?= esc($modul['_cat_group']) ?></span>
                <h2 class="h6 mb-3"><?= esc($modul['title']) ?></h2>
                <a href="<?= esc($modul['link_drive']) ?>" target="_blank" rel="noopener noreferrer"
                   class="btn-enamel-ghost btn-enamel-sm mt-auto w-100">
                  Unduh Modul <i class="bi bi-box-arrow-up-right"></i>
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="empty-state">
            <i class="bi bi-journal-bookmark"></i>
            <h5 class="mb-1">Belum ada modul tersedia</h5>
            <p class="text-muted mb-0">Modul pembelajaran akan ditampilkan di halaman ini.</p>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  const tabs = document.getElementById('modulFilterTabs');
  if (!tabs) return;
  tabs.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-filter]');
    if (!btn) return;
    tabs.querySelectorAll('.filter-pill').forEach((b) => b.classList.remove('active'));
    btn.classList.add('active');
    const val = btn.dataset.filter;
    document.querySelectorAll('[data-modul-cat]').forEach((card) => {
      card.classList.toggle('d-none', val !== 'all' && card.dataset.modulCat !== val);
    });
  });
})();
</script>
<?= $this->endSection() ?>
