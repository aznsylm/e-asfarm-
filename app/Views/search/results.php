<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Hasil Pencarian<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
  'pageKicker'  => 'Pencarian Global',
  'pageHeading' => $keyword ? 'Hasil untuk "' . $keyword . '"' : 'Cari Materi Kesehatan',
  'pageDesc'    => !empty($results) ? count($results) . ' hasil ditemukan.' : 'Cari artikel, poster, modul, dan tanya jawab kesehatan.',
  'breadcrumbs' => [['label' => 'Pencarian']]
]) ?>

<section class="section">
  <div class="container">
    <form action="<?= base_url('cari') ?>" method="get" class="d-flex gap-2 mb-5" style="max-width: 560px;">
      <input type="search" name="q" class="form-control" value="<?= esc($keyword ?? '') ?>" placeholder="Masukkan kata kunci..." required>
      <button type="submit" class="btn-enamel flex-shrink-0"><i class="bi bi-search"></i> Cari</button>
    </form>

    <?php if (!empty($results)): ?>
      <div class="d-flex flex-column gap-3">
        <?php foreach ($results as $item): ?>
          <div class="enamel-card p-4" style="height: auto;">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="tag-pill"><?= esc($item['type'] ?? 'Konten') ?></span>
              <?php if (!empty($item['category'])): ?>
                <small class="text-muted"><?= esc($item['category']) ?></small>
              <?php endif; ?>
            </div>
            <h2 class="h5 mb-2">
              <a href="<?= esc($item['url'] ?? '#') ?>" class="text-dark"><?= esc($item['title'] ?? '') ?></a>
            </h2>
            <?php if (!empty($item['excerpt'])): ?>
              <p class="small text-muted mb-3"><?= esc($item['excerpt']) ?></p>
            <?php endif; ?>
            <a href="<?= esc($item['url'] ?? '#') ?>" class="small fw-bold d-inline-flex align-items-center gap-1">
              Buka halaman <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php elseif (!empty($keyword)): ?>
      <div class="empty-state">
        <i class="bi bi-search"></i>
        <h5 class="mb-1">Tidak ada hasil untuk "<?= esc($keyword) ?>"</h5>
        <p class="text-muted mb-0">Coba gunakan kata kunci yang lebih singkat atau umum.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
