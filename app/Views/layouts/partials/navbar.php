<?php
$uri = service('uri');
$seg1 = $uri->getTotalSegments() >= 1 ? $uri->getSegment(1) : '';

$firstFaqSlug = 'umum';
try {
    $cachedSlug = cache('pub_first_faq_slug');
    if (is_string($cachedSlug) && $cachedSlug !== '') {
        $firstFaqSlug = $cachedSlug;
    } else {
        $catRow = (new \App\Models\CategoryModel())
            ->select('slug')
            ->where(['type' => 'tanya_jawab', 'is_active' => 1])
            ->first();
        if (! empty($catRow['slug'])) {
            $firstFaqSlug = (string) $catRow['slug'];
            cache()->save('pub_first_faq_slug', $firstFaqSlug, 600);
        }
    }
} catch (\Throwable $e) {
    // Graceful fallback if DB unavailable
}

$isLoggedIn = session()->get('logged_in') === true;
$userRole   = session()->get('role') ?? 'pengguna';
$isAdmin    = in_array($userRole, ['admin', 'superadmin'], true);
?>
<header id="siteHeader" class="site-header sticky-top">
  <div class="container">
    <div class="header-main">
      <a href="<?= base_url('/') ?>" class="brand-link" aria-label="Beranda E-Asfarm">
        <img src="<?= base_url('assets/images/logos/E-Asfarm-Logo.png') ?>" alt="E-Asfarm">
      </a>

      <!-- Desktop Navigation (Ringkas 5 Menu Utama) -->
      <nav aria-label="Navigasi utama" class="d-none d-xl-block">
        <ul class="nav-desktop">
          <li><a href="<?= base_url('/') ?>" class="<?= $seg1 === '' ? 'active' : '' ?>">Beranda</a></li>
          <li>
            <a href="<?= base_url('kelas-orang-tua') ?>" class="d-inline-flex align-items-center gap-1 <?= $seg1 === 'kelas-orang-tua' ? 'active' : '' ?>">
              <span>Kelas Orang Tua</span>
              <span class="pub-badge-new">Baru</span>
            </a>
          </li>
          <li class="dropdown">
            <a href="<?= base_url('artikel') ?>" class="dropdown-toggle <?= in_array($seg1, ['artikel', 'poster', 'modul', 'etnomedisin', 'kalkulator', 'tanya-jawab'], true) ? 'active' : '' ?>" data-bs-toggle="dropdown" aria-expanded="false">
              Edukasi
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= base_url('artikel') ?>"><i class="bi bi-newspaper me-2"></i>Artikel Kesehatan</a></li>
              <li><a class="dropdown-item" href="<?= base_url('poster') ?>"><i class="bi bi-image me-2"></i>Poster Edukasi</a></li>
              <li><a class="dropdown-item" href="<?= base_url('modul') ?>"><i class="bi bi-journal-text me-2"></i>Modul Pembelajaran</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= base_url('etnomedisin') ?>"><i class="bi bi-flower1 me-2"></i>Panduan Etnomedisin</a></li>
              <li><a class="dropdown-item" href="<?= base_url('kalkulator') ?>"><i class="bi bi-calculator me-2"></i>Kalkulator Kesehatan</a></li>
              <li><a class="dropdown-item" href="<?= base_url('tanya-jawab/' . $firstFaqSlug) ?>"><i class="bi bi-question-circle me-2"></i>Tanya Jawab (FAQ)</a></li>
            </ul>
          </li>
          <li><a href="<?= base_url('layanan') ?>" class="<?= $seg1 === 'layanan' ? 'active' : '' ?>">Layanan</a></li>
          <li class="dropdown">
            <a href="<?= base_url('tentang-kami') ?>" class="dropdown-toggle <?= in_array($seg1, ['tentang-kami', 'kontak'], true) ? 'active' : '' ?>" data-bs-toggle="dropdown" aria-expanded="false">
              Tentang
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= base_url('tentang-kami') ?>"><i class="bi bi-info-circle me-2"></i>Tentang Kami</a></li>
              <li><a class="dropdown-item" href="<?= base_url('kontak') ?>"><i class="bi bi-telephone me-2"></i>Kontak</a></li>
            </ul>
          </li>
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

      </div>
    </div>
  </div>
</header>

<?php
$pubActBeranda = ($seg1 === '');
$pubActKelas   = ($seg1 === 'kelas-orang-tua');
$pubActArtikel = ($seg1 === 'artikel');
$pubActMasuk   = ($seg1 === 'login');
$pubActLainnya = ! ($pubActBeranda || $pubActKelas || $pubActArtikel || $pubActMasuk);
$pubDashUrl    = $isLoggedIn ? base_url($isAdmin ? 'admin/dashboard' : 'pengguna/dashboard') : base_url('login');
?>

<!-- Public Mobile Bottom Navigation (< 1200px) -->
<nav class="pub-bottom-nav" aria-label="Navigasi Bawah E-Asfarm">
  <a href="<?= base_url('/') ?>" class="pub-bnav-item <?= $pubActBeranda ? 'active' : '' ?>">
    <span class="pub-bnav-pill"><i class="bi <?= $pubActBeranda ? 'bi-house-fill' : 'bi-house' ?>"></i></span>
    <span class="pub-bnav-label">Beranda</span>
  </a>
  <a href="<?= base_url('kelas-orang-tua') ?>" class="pub-bnav-item <?= $pubActKelas ? 'active' : '' ?>">
    <span class="pub-bnav-pill position-relative">
      <i class="bi <?= $pubActKelas ? 'bi-mortarboard-fill' : 'bi-mortarboard' ?>"></i>
      <span class="pub-bnav-new">Baru</span>
    </span>
    <span class="pub-bnav-label">Kelas</span>
  </a>
  <a href="<?= base_url('artikel') ?>" class="pub-bnav-item <?= $pubActArtikel ? 'active' : '' ?>">
    <span class="pub-bnav-pill"><i class="bi <?= $pubActArtikel ? 'bi-journal-text' : 'bi-journal-text' ?>"></i></span>
    <span class="pub-bnav-label">Artikel</span>
  </a>
  <a href="<?= $pubDashUrl ?>" class="pub-bnav-item <?= $pubActMasuk ? 'active' : '' ?>">
    <span class="pub-bnav-pill">
      <i class="bi <?= $isLoggedIn ? 'bi-speedometer2' : ($pubActMasuk ? 'bi-person-fill' : 'bi-person') ?>"></i>
    </span>
    <span class="pub-bnav-label"><?= $isLoggedIn ? 'Dashboard' : 'Masuk' ?></span>
  </a>
  <button type="button" class="pub-bnav-item <?= $pubActLainnya ? 'active' : '' ?>" id="pubMoreBtn" aria-expanded="false" aria-controls="pubBottomSheet">
    <span class="pub-bnav-pill"><i class="bi <?= $pubActLainnya ? 'bi-grid-fill' : 'bi-grid' ?>"></i></span>
    <span class="pub-bnav-label">Lainnya</span>
  </button>
</nav>

<!-- Public Mobile Bottom Sheet "Lainnya" -->
<div class="pub-sheet-backdrop" id="pubSheetBackdrop"></div>
<div class="pub-bottom-sheet" id="pubBottomSheet" role="dialog" aria-modal="true" aria-labelledby="pubSheetTitle" aria-hidden="true">
  <div class="pub-sheet-handle-wrap"><span class="pub-sheet-handle"></span></div>
  <div class="pub-sheet-header">
    <h2 class="pub-sheet-title" id="pubSheetTitle">Menu E-Asfarm</h2>
    <button type="button" class="pub-sheet-close" id="pubSheetClose" aria-label="Tutup menu"><i class="bi bi-x-lg"></i></button>
  </div>
  <div class="pub-sheet-body">
    <div class="pub-sheet-group-title">Layanan &amp; Edukasi</div>
    <div class="pub-sheet-grid">
      <a href="<?= base_url('layanan') ?>" class="pub-sheet-link <?= $seg1 === 'layanan' ? 'active' : '' ?>"><i class="bi bi-heart-pulse"></i><span>Layanan</span></a>
      <a href="<?= base_url('poster') ?>" class="pub-sheet-link <?= $seg1 === 'poster' ? 'active' : '' ?>"><i class="bi bi-image"></i><span>Poster Edukasi</span></a>
      <a href="<?= base_url('modul') ?>" class="pub-sheet-link <?= $seg1 === 'modul' ? 'active' : '' ?>"><i class="bi bi-book"></i><span>Modul Belajar</span></a>
      <a href="<?= base_url('etnomedisin') ?>" class="pub-sheet-link <?= $seg1 === 'etnomedisin' ? 'active' : '' ?>"><i class="bi bi-flower1"></i><span>Etnomedisin</span></a>
      <a href="<?= base_url('kalkulator') ?>" class="pub-sheet-link <?= $seg1 === 'kalkulator' ? 'active' : '' ?>"><i class="bi bi-calculator"></i><span>Kalkulator</span></a>
      <a href="<?= base_url('tanya-jawab/' . $firstFaqSlug) ?>" class="pub-sheet-link <?= $seg1 === 'tanya-jawab' ? 'active' : '' ?>"><i class="bi bi-question-circle"></i><span>Tanya Jawab</span></a>
    </div>

    <div class="pub-sheet-group-title">Informasi &amp; Akun</div>
    <div class="pub-sheet-grid">
      <a href="<?= base_url('tentang-kami') ?>" class="pub-sheet-link <?= $seg1 === 'tentang-kami' ? 'active' : '' ?>"><i class="bi bi-info-circle"></i><span>Tentang Kami</span></a>
      <a href="<?= base_url('kontak') ?>" class="pub-sheet-link <?= $seg1 === 'kontak' ? 'active' : '' ?>"><i class="bi bi-telephone"></i><span>Kontak</span></a>
      <?php if ($isLoggedIn): ?>
      <a href="<?= base_url('logout') ?>" class="pub-sheet-link text-danger"><i class="bi bi-box-arrow-right text-danger"></i><span>Keluar</span></a>
      <?php endif; ?>
      <button type="button" class="pub-sheet-link d-none" data-pwa-install><i class="bi bi-phone"></i><span>Pasang di HP</span></button>
    </div>
  </div>
</div>
