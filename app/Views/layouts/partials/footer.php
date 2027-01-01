<?php
$footerFaqSlug = 'umum';
try {
    $catM = new \App\Models\CategoryModel();
    $firstFaq = $catM->where(['type' => 'tanya_jawab', 'is_active' => 1])->first();
    if ($firstFaq) $footerFaqSlug = $firstFaq['slug'];
} catch (\Throwable $e) {}
?>
<footer class="site-footer dark-background">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4 col-md-6">
        <div class="d-flex align-items-center gap-2 mb-3">
          <img src="<?= base_url('favicon.svg') ?>" alt="E-Asfarm" width="32" height="32">
          <h4 class="m-0">E-Asfarm</h4>
        </div>
        <p class="mb-3 opacity-75">
          Sistem pemantauan kesehatan ibu hamil, balita, dan remaja serta edukasi kesehatan masyarakat berbasis etnomedisin tingkat padukuhan.
        </p>
        <button type="button" class="btn-enamel-ghost btn-enamel-sm d-none text-white border-light" data-pwa-install>
          <i class="bi bi-phone"></i> Pasang di HP
        </button>
      </div>

      <div class="col-lg-2 col-md-6 col-6">
        <h4>Menu</h4>
        <ul class="footer-links">
          <li><a href="<?= base_url('/') ?>">Beranda</a></li>
          <li><a href="<?= base_url('layanan') ?>">Layanan</a></li>
          <li><a href="<?= base_url('tentang-kami') ?>">Tentang Kami</a></li>
          <li><a href="<?= base_url('kontak') ?>">Kontak</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6 col-6">
        <h4>Edukasi</h4>
        <ul class="footer-links">
          <li><a href="<?= base_url('kelas-orang-tua') ?>">Kelas Orang Tua</a></li>
          <li><a href="<?= base_url('artikel') ?>">Artikel Kesehatan</a></li>
          <li><a href="<?= base_url('poster') ?>">Poster Edukasi</a></li>
          <li><a href="<?= base_url('modul') ?>">Modul Pembelajaran</a></li>
          <li><a href="<?= base_url('etnomedisin') ?>">Panduan Etnomedisin</a></li>
          <li><a href="<?= base_url('kalkulator') ?>">Kalkulator Kesehatan</a></li>
          <li><a href="<?= base_url('tanya-jawab/' . $footerFaqSlug) ?>">Tanya Jawab (FAQ)</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6">
        <h4>Akses Cepat</h4>
        <p class="opacity-75 mb-3">Butuh konsultasi terkait keluhan ibu hamil, balita, atau remaja?</p>
        <div class="d-flex flex-column gap-2">
          <button type="button" class="btn-enamel btn-enamel-sm" data-open-wa>
            <i class="bi bi-whatsapp"></i> Konsultasi Pakar
          </button>
          <a href="<?= base_url('login') ?>" class="btn-enamel-ghost btn-enamel-sm text-white border-light">
            Masuk Admin / Pasien
          </a>
        </div>
      </div>
    </div>

    <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <div>&copy; <?= date('Y') ?> <strong>E-Asfarm</strong>. Hak cipta dilindungi.</div>
      <div>Pendampingan Tepat, Generasi Hebat</div>
    </div>
  </div>
</footer>
