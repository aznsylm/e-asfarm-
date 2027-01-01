<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Kalkulator Kesehatan<?= $this->endSection() ?>
<?= $this->section('meta_description') ?>Hitung perkiraan tanggal persalinan (HPL), usia kehamilan, dan status gizi (IMT standar Kemenkes RI) secara mandiri di E-Asfarm.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
  'headerVariant' => 'clinical-tool',
  'headerIcon'    => 'bi-calculator',
  'pageKicker'    => 'Alat Bantu Mandiri',
  'pageHeading'   => 'Kalkulator Kesehatan',
  'pageDesc'      => 'Hitung perkiraan hari lahir (HPL), usia kehamilan, dan indeks massa tubuh (IMT) secara cepat di ponsel Anda.',
  'headerChips'   => ['HPL Kehamilan', 'IMT Kemenkes RI'],
  'breadcrumbs'   => [['label' => 'Kalkulator Kesehatan']]
]) ?>

<section class="section">
  <div class="container">
    <!-- Tab Switcher -->
    <div class="filter-pills mb-4" id="calcTabs" role="tablist">
      <button type="button" class="filter-pill active" data-calc-tab="hpl">
        <i class="bi bi-calendar-heart me-2"></i>HPL &amp; Usia Kehamilan
      </button>
      <button type="button" class="filter-pill" data-calc-tab="imt">
        <i class="bi bi-speedometer2 me-2"></i>IMT / Status Gizi
      </button>
    </div>

    <!-- TAB 1: KALKULATOR HPL -->
    <div id="calcPaneHpl" data-calc-pane="hpl">
      <div class="row g-4 align-items-start">
        <div class="col-lg-5">
          <div class="enamel-card p-4" style="height: auto;">
            <h2 class="h5 mb-1">Hitung Perkiraan Persalinan (HPL)</h2>
            <p class="small text-muted mb-4">Menggunakan rumus Naegele dengan penyesuaian siklus haid.</p>

            <form id="hplForm" novalidate>
              <div class="mb-3">
                <label for="hphtInput" class="form-label small fw-bold">Hari Pertama Haid Terakhir (HPHT)</label>
                <input type="date" id="hphtInput" class="form-control" required>
              </div>
              <div class="mb-4">
                <label for="cycleInput" class="form-label small fw-bold">Rata-rata Siklus Haid (hari)</label>
                <input type="number" id="cycleInput" class="form-control" value="28" min="21" max="35">
                <small class="text-muted">Biarkan 28 hari jika siklus Anda teratur normal.</small>
              </div>
              <div id="hplError" class="alert alert-danger py-2 px-3 small d-none"></div>
              <button type="submit" class="btn-enamel w-100">Hitung HPL</button>
            </form>
          </div>
        </div>

        <div class="col-lg-7">
          <div id="hplEmpty" class="empty-state">
            <i class="bi bi-calendar-heart"></i>
            <h5 class="mb-1">Masukkan tanggal HPHT Anda</h5>
            <p class="text-muted small mb-0">Hasil perkiraan tanggal lahir, usia kehamilan, dan fokus pemeriksaan per trimester akan muncul di sini.</p>
          </div>

          <div id="hplResult" class="enamel-card p-4 d-none" style="height: auto;">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
              <span class="tag-pill" id="hplTrimesterBadge">Trimester 1</span>
              <small class="text-muted">Estimasi Rumus Naegele</small>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-sm-6">
                <div class="p-3 rounded-3" style="background: var(--accent-soft);">
                  <div class="small text-muted">Perkiraan Tanggal Lahir (HPL)</div>
                  <div class="h4 fw-bold mb-0 text-primary" id="hplDateOut">-</div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="p-3 rounded-3 border">
                  <div class="small text-muted">Usia Kehamilan Saat Ini</div>
                  <div class="h4 fw-bold mb-0" id="hplAgeOut">-</div>
                </div>
              </div>
            </div>

            <div class="mb-4">
              <div class="d-flex justify-content-between small mb-1">
                <span class="fw-semibold">Progres Kehamilan</span>
                <span id="hplPercentOut" class="text-muted">0%</span>
              </div>
              <div class="progress" style="height: 10px; border-radius: 99px; background: var(--accent-soft);">
                <div id="hplProgressBar" class="progress-bar" style="width: 0%; background: var(--accent-color); border-radius: 99px;"></div>
              </div>
            </div>

            <div class="p-3 rounded-3 border mb-4" style="background: #fafcff;">
              <div class="small fw-bold mb-1">Fokus Pemeriksaan Trimester Ini</div>
              <p class="small text-muted mb-0" id="hplAdviceOut"></p>
            </div>

            <div class="d-flex flex-wrap gap-2">
              <button type="button" class="btn-enamel btn-enamel-sm" data-open-wa>
                <i class="bi bi-whatsapp"></i> Konsultasi Bidan
              </button>
              <a href="<?= base_url('artikel') ?>" class="btn-enamel-ghost btn-enamel-sm">Baca Artikel Kehamilan</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 2: KALKULATOR IMT -->
    <div id="calcPaneImt" data-calc-pane="imt" class="d-none">
      <div class="row g-4 align-items-start">
        <div class="col-lg-5">
          <div class="enamel-card p-4" style="height: auto;">
            <h2 class="h5 mb-1">Hitung Indeks Massa Tubuh (IMT)</h2>
            <p class="small text-muted mb-4">Mengacu pada kategori ambang batas Kemenkes RI untuk remaja akhir &amp; dewasa.</p>

            <form id="imtForm" novalidate>
              <div class="mb-3">
                <label for="bbInput" class="form-label small fw-bold">Berat Badan (kg)</label>
                <input type="number" step="0.1" id="bbInput" class="form-control" placeholder="Contoh: 56" min="15" max="250" required>
              </div>
              <div class="mb-4">
                <label for="tbInput" class="form-label small fw-bold">Tinggi Badan (cm)</label>
                <input type="number" step="0.1" id="tbInput" class="form-control" placeholder="Contoh: 160" min="80" max="230" required>
              </div>
              <div id="imtError" class="alert alert-danger py-2 px-3 small d-none"></div>
              <button type="submit" class="btn-enamel w-100">Hitung IMT</button>
            </form>
          </div>
        </div>

        <div class="col-lg-7">
          <div id="imtEmpty" class="empty-state">
            <i class="bi bi-speedometer2"></i>
            <h5 class="mb-1">Masukkan berat &amp; tinggi badan</h5>
            <p class="text-muted small mb-0">Nilai IMT dan kategori status gizi Kemenkes RI akan langsung tampil di sini.</p>
          </div>

          <div id="imtResult" class="enamel-card p-4 d-none" style="height: auto;">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span class="tag-pill" id="imtCatBadge">Normal</span>
              <small class="text-muted">Standar Kemenkes RI</small>
            </div>
            <div class="display-5 fw-bold mb-1" id="imtValueOut" style="color: var(--accent-color);">0.0</div>
            <p class="small text-muted mb-4" id="imtAdviceOut"></p>

            <div class="small text-muted mb-4">
              <div class="d-flex justify-content-between mb-1">
                <span>Kurus (&lt;18,5)</span>
                <span>Normal (18,5–25)</span>
                <span>Gemuk (&gt;25)</span>
              </div>
              <div class="progress" style="height: 10px; border-radius: 99px; background: var(--accent-soft);">
                <div id="imtBar" class="progress-bar" style="width: 50%; background: var(--accent-color); border-radius: 99px;"></div>
              </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
              <button type="button" class="btn-enamel btn-enamel-sm" data-open-wa>
                <i class="bi bi-whatsapp"></i> Konsultasi Ahli Gizi
              </button>
              <a href="<?= base_url('artikel') ?>" class="btn-enamel-ghost btn-enamel-sm">Baca Artikel Gizi</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Disclaimer Medis -->
    <div class="mt-5 p-3 rounded-3 border small text-muted d-flex gap-2 align-items-start" style="background: #ffffff;">
      <i class="bi bi-info-circle text-primary mt-1"></i>
      <span><strong>Catatan:</strong> Hasil perhitungan bersifat estimasi edukatif dan tidak menggantikan pemeriksaan langsung oleh bidan, dokter, atau tenaga kesehatan.</span>
    </div>
  </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/public/kalkulator.js') ?>" defer></script>
<?= $this->endSection() ?>
