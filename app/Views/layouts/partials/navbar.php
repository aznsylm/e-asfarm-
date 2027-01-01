<?php
$uri = service('uri');
$seg1 = $uri->getTotalSegments() >= 1 ? $uri->getSegment(1) : '';

$navArtikelCats = [];
$navFaqCats = [];
try {
    $catModel = new \App\Models\CategoryModel();
    $navArtikelCats = $catModel->where(['type' => 'artikel', 'is_active' => 1])->findAll();
    $navFaqCats = $catModel->where(['type' => 'tanya_jawab', 'is_active' => 1])->findAll();
} catch (\Throwable $e) {
    // Graceful fallback if DB unavailable
}

$isLoggedIn = session()->get('logged_in') === true;
$userRole   = session()->get('role') ?? 'pengguna';
$isAdmin    = in_array($userRole, ['admin', 'superadmin'], true);
$firstFaqSlug = !empty($navFaqCats) ? $navFaqCats[0]['slug'] : 'umum';
?>
<header id="siteHeader" class="site-header sticky-top">
  <div class="container">
    <div class="header-main">
      <a href="<?= base_url('/') ?>" class="brand-link" aria-label="Beranda E-Asfarm">
        <img src="<?= base_url('assets/images/logos/E-Asfarm-Logo.png') ?>" alt="E-Asfarm">
      </a>

      <!-- Desktop Navigation -->
      <nav aria-label="Navigasi utama" class="d-none d-xl-block">
        <ul class="nav-desktop">
          <li><a href="<?= base_url('/') ?>" class="<?= $seg1 === '' ? 'active' : '' ?>">Beranda</a></li>
          <li><a href="<?= base_url('layanan') ?>" class="<?= $seg1 === 'layanan' ? 'active' : '' ?>">Layanan</a></li>
          <li class="dropdown">
            <a href="<?= base_url('artikel') ?>" class="dropdown-toggle <?= $seg1 === 'artikel' ? 'active' : '' ?>" data-bs-toggle="dropdown" aria-expanded="false">
              Artikel
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= base_url('artikel') ?>">Semua Artikel</a></li>
              <?php foreach ($navArtikelCats as $cat): ?>
                <li><a class="dropdown-item" href="<?= base_url('artikel/' . $cat['slug']) ?>"><?= esc($cat['name']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle <?= in_array($seg1, ['poster', 'modul', 'etnomedisin', 'kalkulator'], true) ? 'active' : '' ?>" data-bs-toggle="dropdown" aria-expanded="false">
              Edukasi
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= base_url('poster') ?>"><i class="bi bi-image me-2"></i>Poster Edukasi</a></li>
              <li><a class="dropdown-item" href="<?= base_url('modul') ?>"><i class="bi bi-journal-text me-2"></i>Modul Pembelajaran</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= base_url('etnomedisin') ?>"><i class="bi bi-flower1 me-2"></i>Panduan Etnomedisin</a></li>
              <li><a class="dropdown-item" href="<?= base_url('kalkulator') ?>"><i class="bi bi-calculator me-2"></i>Kalkulator Kesehatan</a></li>
            </ul>
          </li>
          <li><a href="<?= base_url('tanya-jawab/' . $firstFaqSlug) ?>" class="<?= $seg1 === 'tanya-jawab' ? 'active' : '' ?>">Tanya Jawab</a></li>
          <li>
            <a href="<?= base_url('kelas-orang-tua') ?>" class="<?= $seg1 === 'kelas-orang-tua' ? 'active' : '' ?>">
              Kelas Orang Tua
            </a>
          </li>
          <li><a href="<?= base_url('tentang-kami') ?>" class="<?= $seg1 === 'tentang-kami' ? 'active' : '' ?>">Tentang Kami</a></li>
          <li><a href="<?= base_url('kontak') ?>" class="<?= $seg1 === 'kontak' ? 'active' : '' ?>">Kontak</a></li>
        </ul>
      </nav>

      <!-- Right Actions -->
      <div class="d-flex align-items-center gap-2">
        <button type="button" class="icon-btn" data-bs-toggle="modal" data-bs-target="#searchModal" aria-label="Cari materi">
          <i class="bi bi-search"></i>
        </button>

        <button type="button" class="icon-btn position-relative" data-bs-toggle="modal" data-bs-target="#bookmarksModal" aria-label="Bacaan tersimpan">
          <i class="bi bi-bookmark"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary d-none" data-bookmark-count style="font-size: 10px;">0</span>
        </button>

        <?php if (!$isLoggedIn): ?>
          <a href="<?= base_url('login') ?>" class="btn-enamel btn-enamel-sm d-none d-md-inline-flex">
            Masuk
          </a>
        <?php else: ?>
          <div class="dropdown d-none d-md-block">
            <button class="btn-enamel-ghost btn-enamel-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle"></i> <?= esc(session()->get('username') ?? 'Akun') ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href="<?= base_url($isAdmin ? 'admin/dashboard' : 'pengguna/dashboard') ?>">
                  <i class="bi bi-speedometer2 me-2"></i><?= $isAdmin ? 'Dashboard Admin' : 'Dashboard Saya' ?>
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
            </ul>
          </div>
        <?php endif; ?>

        <button type="button" class="icon-btn d-xl-none" data-bs-toggle="offcanvas" data-bs-target="#mobileNavDrawer" aria-label="Buka menu">
          <i class="bi bi-list fs-5"></i>
        </button>
      </div>
    </div>
  </div>
</header>

<!-- Mobile Offcanvas Drawer -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileNavDrawer" aria-labelledby="mobileNavLabel" style="max-width: 320px;">
  <div class="offcanvas-header border-bottom">
    <h5 class="offcanvas-title fw-bold" id="mobileNavLabel">Menu E-Asfarm</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
  </div>
  <div class="offcanvas-body d-flex flex-column gap-3">
    <form action="<?= base_url('cari') ?>" method="get" class="d-flex gap-2">
      <input type="search" name="q" class="form-control" placeholder="Cari artikel, FAQ, modul..." required>
      <button type="submit" class="btn-enamel btn-enamel-sm px-3" aria-label="Cari"><i class="bi bi-search"></i></button>
    </form>

    <ul class="list-unstyled d-flex flex-column gap-1 m-0">
      <li><a class="d-block py-2 px-3 rounded-3 fw-semibold text-dark <?= $seg1 === '' ? 'bg-light text-primary' : '' ?>" href="<?= base_url('/') ?>">Beranda</a></li>
      <li><a class="d-block py-2 px-3 rounded-3 fw-semibold text-dark" href="<?= base_url('layanan') ?>">Layanan</a></li>
      <li><a class="d-block py-2 px-3 rounded-3 fw-semibold text-dark" href="<?= base_url('artikel') ?>">Artikel Kesehatan</a></li>
      <li><a class="d-block py-2 px-3 rounded-3 fw-semibold text-dark" href="<?= base_url('poster') ?>">Poster Edukasi</a></li>
      <li><a class="d-block py-2 px-3 rounded-3 fw-semibold text-dark" href="<?= base_url('modul') ?>">Modul Pembelajaran</a></li>
      <li><a class="d-block py-2 px-3 rounded-3 fw-semibold text-dark" href="<?= base_url('etnomedisin') ?>">Panduan Etnomedisin</a></li>
      <li><a class="d-block py-2 px-3 rounded-3 fw-semibold text-dark" href="<?= base_url('kalkulator') ?>">Kalkulator Kesehatan</a></li>
      <li><a class="d-block py-2 px-3 rounded-3 fw-semibold text-dark" href="<?= base_url('tanya-jawab/' . $firstFaqSlug) ?>">Tanya Jawab (FAQ)</a></li>
      <li><a class="d-block py-2 px-3 rounded-3 fw-semibold text-dark <?= $seg1 === 'kelas-orang-tua' ? 'bg-light text-primary' : '' ?>" href="<?= base_url('kelas-orang-tua') ?>">Kelas Orang Tua</a></li>
      <li><a class="d-block py-2 px-3 rounded-3 fw-semibold text-dark" href="<?= base_url('tentang-kami') ?>">Tentang Kami</a></li>
      <li><a class="d-block py-2 px-3 rounded-3 fw-semibold text-dark" href="<?= base_url('kontak') ?>">Kontak</a></li>
    </ul>

    <div class="mt-auto pt-3 border-top d-flex flex-column gap-2">
      <?php if (!$isLoggedIn): ?>
        <a href="<?= base_url('login') ?>" class="btn-enamel w-100">Masuk Akun</a>
      <?php else: ?>
        <a href="<?= base_url($isAdmin ? 'admin/dashboard' : 'pengguna/dashboard') ?>" class="btn-enamel w-100">
          <?= $isAdmin ? 'Dashboard Admin' : 'Dashboard Saya' ?>
        </a>
        <a href="<?= base_url('logout') ?>" class="btn-enamel-ghost w-100">Keluar</a>
      <?php endif; ?>
      <button type="button" class="btn-enamel-ghost w-100 d-none" data-pwa-install>
        <i class="bi bi-phone"></i> Pasang di HP
      </button>
    </div>
  </div>
</div>
