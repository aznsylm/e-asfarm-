<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Panduan Etnomedisin Aman<?= $this->endSection() ?>
<?= $this->section('meta_description') ?>Panduan pemanfaatan bahan tradisional (etnomedisin) yang aman untuk ibu hamil, ibu menyusui, balita, dan remaja di E-Asfarm.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
  'headerVariant' => 'botanical-soft',
  'headerIcon'    => 'bi-flower1',
  'pageKicker'    => 'Indeks Etnomedisin',
  'pageHeading'   => 'Panduan Etnomedisin Aman',
  'pageDesc'      => 'Ketuk nama bahan untuk melihat manfaat, cara penyajian rumah tangga, dan batas aman dari bidang Farmasi.',
  'headerChips'   => ['Aman & Terukur', 'Berbasis Bukti Farmasi'],
  'breadcrumbs'   => [['label' => 'Panduan Etnomedisin']]
]) ?>

<section class="section">
  <div class="container">
    <!-- Filter Sasaran + Quick Search -->
    <div class="row g-3 align-items-center mb-4">
      <div class="col-lg-8">
        <div class="filter-pills" id="etnoFilterTabs">
          <button type="button" class="filter-pill active" data-etno-filter="all">Semua</button>
          <button type="button" class="filter-pill" data-etno-filter="Ibu Hamil">Ibu Hamil</button>
          <button type="button" class="filter-pill" data-etno-filter="Ibu Menyusui">Ibu Menyusui</button>
          <button type="button" class="filter-pill" data-etno-filter="Balita">Balita</button>
          <button type="button" class="filter-pill" data-etno-filter="Remaja">Remaja</button>
        </div>
      </div>
      <div class="col-lg-4">
        <input type="search" id="etnoQuickSearch" class="form-control" placeholder="Cari bahan atau keluhan (jahe, ASI, batuk...)">
      </div>
    </div>

    <!-- Scannable Editorial Index Accordion (Clean & Fast on 360px Mobile) -->
    <div class="accordion enamel-accordion" id="etnoIndexAccordion">
      <?php foreach (($items ?? []) as $idx => $item): ?>
        <?php $sasaranCsv = implode('|', $item['sasaran']); ?>
        <div class="accordion-item" data-etno-card data-sasaran="<?= esc($sasaranCsv) ?>">
          <h2 class="accordion-header" id="etnoHead<?= $idx ?>">
            <button class="accordion-button <?= $idx > 0 ? 'collapsed' : '' ?>" type="button"
                    data-bs-toggle="collapse" data-bs-target="#etnoBody<?= $idx ?>"
                    aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>" aria-controls="etnoBody<?= $idx ?>">
              <div class="w-100 pe-3">
                <div class="d-flex flex-wrap align-items-baseline gap-2">
                  <span><?= esc($item['nama']) ?></span>
                  <small class="fw-normal text-muted fst-italic"><?= esc($item['latin']) ?></small>
                </div>
                <div class="meta-line mt-1" style="font-size: 11px;">
                  <span><?= esc(implode(' · ', $item['sasaran'])) ?></span>
                </div>
              </div>
            </button>
          </h2>
          <div id="etnoBody<?= $idx ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>"
               aria-labelledby="etnoHead<?= $idx ?>" data-bs-parent="#etnoIndexAccordion">
            <div class="accordion-body">
              <div class="row g-3 mb-3">
                <div class="col-md-5">
                  <div class="small fw-bold text-dark mb-1">Manfaat / Keluhan</div>
                  <p class="small text-muted mb-0"><?= esc($item['keluhan']) ?></p>
                </div>
                <div class="col-md-7">
                  <div class="small fw-bold text-dark mb-1">Cara Penyajian Ringkas</div>
                  <p class="small text-muted mb-0"><?= esc($item['penyajian']) ?></p>
                </div>
              </div>
              <div class="p-3 rounded-3 small" style="background: var(--warm-soft); color: var(--warm-ink);">
                <strong><i class="bi bi-exclamation-triangle me-1"></i>Perhatian Farmasi:</strong>
                <?= esc($item['peringatan']) ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div id="etnoEmpty" class="empty-state d-none mt-3">
      <i class="bi bi-search"></i>
      <h5 class="mb-1">Bahan atau keluhan tidak ditemukan</h5>
      <p class="text-muted small mb-0">Coba kata kunci lain atau pilih sasaran "Semua".</p>
    </div>

    <!-- General Medical Disclaimer -->
    <div class="mt-4 p-3 rounded-3 border small text-muted d-flex gap-2 align-items-start" style="background: var(--surface-color);">
      <i class="bi bi-info-circle text-primary mt-1"></i>
      <span><strong>Catatan Medis:</strong> Panduan etnomedisin ini bersifat edukatif untuk keluhan ringan dan tidak menggantikan obat resep maupun pemeriksaan dokter, bidan, atau apoteker.</span>
    </div>
  </div>
</section>

<!-- Full-Bleed Dark Band CTA -->
<section class="editorial-band-dark">
  <div class="container">
    <div class="row align-items-center gy-3">
      <div class="col-lg-8">
        <h2 class="h3 mb-1">Ragu mencampur obat tradisional dengan obat puskesmas?</h2>
        <p class="small opacity-75 mb-0">Tanyakan langsung ke Apoteker E-Asfarm sebelum mengonsumsi herbal bersamaan dengan obat medis.</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <button type="button" class="btn-enamel" data-open-wa>
          <i class="bi bi-whatsapp"></i> Tanya Apoteker
        </button>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  const tabs = document.getElementById('etnoFilterTabs');
  const search = document.getElementById('etnoQuickSearch');
  const empty = document.getElementById('etnoEmpty');
  const cards = document.querySelectorAll('[data-etno-card]');
  let activeFilter = 'all';

  function applyFilter() {
    const q = (search?.value || '').trim().toLowerCase();
    let visible = 0;
    cards.forEach((card) => {
      const sasaran = (card.dataset.sasaran || '').split('|');
      const matchCat = activeFilter === 'all' || sasaran.includes(activeFilter);
      const matchText = q === '' || card.textContent.toLowerCase().includes(q);
      const show = matchCat && matchText;
      card.classList.toggle('d-none', !show);
      if (show) visible++;
    });
    if (empty) empty.classList.toggle('d-none', visible > 0);
  }

  if (tabs) {
    tabs.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-etno-filter]');
      if (!btn) return;
      tabs.querySelectorAll('.filter-pill').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      activeFilter = btn.dataset.etnoFilter;
      applyFilter();
    });
  }
  if (search) search.addEventListener('input', applyFilter);
})();
</script>
<?= $this->endSection() ?>
