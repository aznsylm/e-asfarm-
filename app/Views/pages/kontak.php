<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Kontak<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
  'headerVariant' => 'split-action',
  'headerIcon'    => 'bi-chat-dots',
  'pageKicker'    => 'Hubungi Kami',
  'pageHeading'   => 'Kontak & Konsultasi Warga',
  'pageDesc'      => 'Gunakan formulir konsultasi WhatsApp untuk keluhan kesehatan atau hubungi admin E-Asfarm untuk bantuan akun.',
  'headerChips'   => ['Bidan · Gizi · Apoteker', 'Respon 1x24 Jam'],
  'headerAction'  => ['label' => 'Chat Admin WA', 'url' => 'https://wa.me/6285839719974', 'icon' => 'bi-whatsapp', 'external' => true],
  'breadcrumbs'   => [['label' => 'Kontak']]
]) ?>

<section class="section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5">
        <div class="bento-card bento-primary" style="grid-column: auto;">
          <div>
            <span class="bento-kicker">Layanan Konsultasi</span>
            <h2 class="h3 text-white mb-3">Tanya Bidan, Ahli Gizi, atau Apoteker</h2>
            <p class="opacity-75 mb-4">
              Pesan konsultasi diarahkan otomatis ke pakar yang sesuai berdasarkan kategori dan keluhan yang Anda pilih.
            </p>
            <button type="button" class="btn-enamel w-100" data-open-wa>
              <i class="bi bi-whatsapp"></i> Buka Formulir Konsultasi
            </button>
          </div>
          <div class="mt-4 pt-4 border-top small d-flex flex-column gap-2" style="border-color: var(--dark-border) !important;">
            <div><i class="bi bi-clock me-2"></i>Respon konsultasi: maksimal 1×24 jam</div>
            <div><i class="bi bi-building me-2"></i>Pengelola: FKIK Universitas Alma Ata</div>
            <div><i class="bi bi-shield-check me-2"></i>Data identitas dijaga kerahasiaannya</div>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <span class="kicker-label">Pendaftaran Akun</span>
        <h2 class="h4 mb-2">Cara Mendaftar Monitoring Warga</h2>
        <p class="small text-muted mb-4">
          Akun warga didaftarkan langsung oleh kader padukuhan agar data pemeriksaan terhubung ke wilayah yang tepat. Hubungi kader di padukuhan berikut:
        </p>

        <?php if (!empty($padukuhanList)): ?>
          <div class="ruled-list">
            <div class="row g-0">
              <?php foreach ($padukuhanList as $p): ?>
                <div class="col-sm-6 py-3 pe-3 border-bottom d-flex align-items-center gap-2">
                  <i class="bi bi-geo-alt text-primary"></i>
                  <span class="fw-semibold small"><?= esc($p['nama_padukuhan']) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php else: ?>
          <p class="text-muted small mb-0">Daftar padukuhan belum tersedia.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
