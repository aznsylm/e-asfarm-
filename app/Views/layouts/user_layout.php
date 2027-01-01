<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($title ?? 'Beranda') ?> — E-Asfarm</title>
    <?= view('layouts/partials/pwa_head') ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700&family=Red+Hat+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Mazer E-Asfarm Design System + Bridge BS4 -->
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard/mazer-easfarm.css') ?>?v=20270103">
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard/mazer-compat.css') ?>?v=20270102">
    <?= $this->renderSection('styles') ?>
</head>
<body>
<?php
$currentUri  = uri_string();
$sessionName = (string) (session()->get('username') ?? 'Pasien');
$initials    = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $sessionName) ?: 'PS', 0, 2));
$isKotOpen   = strpos($currentUri, 'pengguna/kelas-orang-tua') !== false;
$isMonOpen   = strpos($currentUri, 'pengguna/monitoring') !== false;
?>

<div class="mz-backdrop" id="mzBackdrop"></div>

<div class="mz-app">
    <!-- Sidebar Putih Bersih (Pasien / Pengguna) -->
    <aside class="mz-sidebar mz-sidebar-light" id="mzSidebar">
        <div class="mz-brand">
            <a href="<?= base_url('pengguna/dashboard') ?>">
                <img src="<?= base_url('assets/images/logos/E-Asfarm-Logo.png') ?>" alt="E-Asfarm">
            </a>
            <button type="button" class="mz-sidebar-close" id="mzSidebarClose" aria-label="Tutup menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="mz-sidebar-menu" aria-label="Navigasi Pasien">
            <div class="mz-menu-label">Menu Utama</div>
            <a href="<?= base_url('pengguna/dashboard') ?>" class="mz-nav-link <?= $currentUri === 'pengguna/dashboard' ? 'active' : '' ?>">
                <i class="bi bi-house"></i>
                <span>Beranda</span>
            </a>
            <div class="mz-nav-group <?= $isKotOpen ? 'open' : '' ?>">
                <a href="#" class="mz-nav-link mz-nav-toggle <?= $isKotOpen ? 'active' : '' ?>">
                    <i class="bi bi-mortarboard"></i>
                    <span>Kelas Orang Tua</span>
                    <span class="mz-badge-new">Baru</span>
                    <i class="bi bi-chevron-right mz-nav-caret"></i>
                </a>
                <div class="mz-submenu">
                    <a href="<?= base_url('pengguna/kelas-orang-tua') ?>" class="<?= $currentUri === 'pengguna/kelas-orang-tua' ? 'active' : '' ?>">Jadwal Belajar</a>
                    <a href="<?= base_url('pengguna/kelas-orang-tua/rekap-kuis') ?>" class="<?= $currentUri === 'pengguna/kelas-orang-tua/rekap-kuis' ? 'active' : '' ?>">Rekap Kuis</a>
                    <a href="<?= base_url('pengguna/kelas-orang-tua/pantau-anak') ?>" class="<?= $currentUri === 'pengguna/kelas-orang-tua/pantau-anak' ? 'active' : '' ?>">Pantau Anak &amp; Obat</a>
                </div>
            </div>

            <div class="mz-nav-group <?= $isMonOpen ? 'open' : '' ?>">
                <a href="#" class="mz-nav-link mz-nav-toggle <?= $isMonOpen ? 'active' : '' ?>">
                    <i class="bi bi-clipboard2-pulse"></i>
                    <span>Riwayat Monitoring</span>
                    <i class="bi bi-chevron-right mz-nav-caret"></i>
                </a>
                <div class="mz-submenu">
                    <a href="<?= base_url('pengguna/monitoring') ?>" class="<?= $currentUri === 'pengguna/monitoring' ? 'active' : '' ?>">Ibu Hamil &amp; Menyusui</a>
                    <a href="<?= base_url('pengguna/monitoring-balita') ?>" class="<?= $currentUri === 'pengguna/monitoring-balita' ? 'active' : '' ?>">Balita &amp; Anak</a>
                    <a href="<?= base_url('pengguna/monitoring-remaja') ?>" class="<?= $currentUri === 'pengguna/monitoring-remaja' ? 'active' : '' ?>">Remaja</a>
                </div>
            </div>

            <a href="<?= base_url('pengguna/artikel-saya') ?>" class="mz-nav-link <?= $currentUri === 'pengguna/artikel-saya' ? 'active' : '' ?>">
                <i class="bi bi-journal-text"></i>
                <span>Artikel Saya</span>
            </a>

            <div class="mz-menu-label">Akun &amp; Bantuan</div>
            <a href="<?= base_url('pengguna/profil') ?>" class="mz-nav-link <?= $currentUri === 'pengguna/profil' ? 'active' : '' ?>">
                <i class="bi bi-person"></i>
                <span>Profil Saya</span>
            </a>
            <a href="<?= base_url('pengguna/hubungi-kami') ?>" class="mz-nav-link <?= $currentUri === 'pengguna/hubungi-kami' ? 'active' : '' ?>">
                <i class="bi bi-chat-dots"></i>
                <span>Hubungi Kami</span>
            </a>
        </nav>
    </aside>

    <!-- Main Column -->
    <div class="mz-main">
        <header class="mz-topbar">
            <div class="d-flex align-items-center gap-2">
                <a href="<?= base_url('pengguna/dashboard') ?>" class="mz-mobile-brand" aria-label="Beranda E-Asfarm">
                    <img src="<?= base_url('assets/images/logos/E-Asfarm-Logo.png') ?>" alt="E-Asfarm">
                </a>
                <a href="<?= base_url('/') ?>" class="btn btn-light btn-sm border d-none d-lg-inline-flex align-items-center gap-1">
                    <i class="bi bi-globe2"></i>
                    <span>Beranda Publik</span>
                </a>
            </div>

            <div class="dropdown">
                <button type="button" class="mz-user-trigger dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="mz-avatar"><?= esc($initials) ?></span>
                    <span class="d-none d-sm-inline"><?= esc($sessionName) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-bold small"><?= esc($sessionName) ?></div>
                        <div class="text-muted" style="font-size:0.75rem;">Akun Pasien</div>
                    </li>
                    <li><a class="dropdown-item small py-2" href="<?= base_url('pengguna/dashboard') ?>">Beranda</a></li>
                    <li><a class="dropdown-item small py-2" href="<?= base_url('pengguna/profil') ?>">Profil Saya</a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li><a class="dropdown-item small py-2 text-danger" href="<?= base_url('logout') ?>">Keluar</a></li>
                </ul>
            </div>
        </header>

        <main class="mz-content-wrap">
            <?php
            $pageTitle = trim((string) ($title ?? ''));
            $crumbText = trim((string) ($breadcrumb ?? ''));
            if ($pageTitle !== '' && strtolower($pageTitle) !== 'beranda'):
            ?>
            <div class="mz-page-header">
                <h1 class="mz-page-title"><?= esc($pageTitle) ?></h1>
                <?php if ($crumbText !== '' && strtolower($crumbText) !== 'beranda' && strtolower($crumbText) !== 'dashboard'): ?>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mz-breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('pengguna/dashboard') ?>">Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= esc($crumbText) ?></li>
                    </ol>
                </nav>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>

        <footer class="mz-footer">
            <span>&copy; <?= date('Y') ?> <a href="<?= base_url('/') ?>">E-Asfarm</a></span>
            <span class="d-none d-sm-inline">Pendampingan Kesehatan Ibu, Balita &amp; Remaja</span>
        </footer>
    </div>
</div>

<?php
$pActBeranda = ($currentUri === 'pengguna/dashboard');
$pActBelajar = ($currentUri === 'pengguna/kelas-orang-tua');
$pActKuis    = ($currentUri === 'pengguna/kelas-orang-tua/rekap-kuis');
$pActPantau  = ($currentUri === 'pengguna/kelas-orang-tua/pantau-anak');
$pActLainnya = ! ($pActBeranda || $pActBelajar || $pActKuis || $pActPantau);
?>

<!-- Mobile Bottom Navigation (Pasien) -->
<nav class="mz-bottom-nav" aria-label="Navigasi Bawah Pasien">
    <a href="<?= base_url('pengguna/dashboard') ?>" class="mz-bnav-item <?= $pActBeranda ? 'active' : '' ?>">
        <span class="mz-bnav-pill"><i class="bi <?= $pActBeranda ? 'bi-house-fill' : 'bi-house' ?>"></i></span>
        <span class="mz-bnav-label">Beranda</span>
    </a>
    <a href="<?= base_url('pengguna/kelas-orang-tua') ?>" class="mz-bnav-item <?= $pActBelajar ? 'active' : '' ?>">
        <span class="mz-bnav-pill position-relative">
            <i class="bi <?= $pActBelajar ? 'bi-mortarboard-fill' : 'bi-mortarboard' ?>"></i>
            <span class="mz-bnav-new">Baru</span>
        </span>
        <span class="mz-bnav-label">Belajar</span>
    </a>
    <a href="<?= base_url('pengguna/kelas-orang-tua/rekap-kuis') ?>" class="mz-bnav-item <?= $pActKuis ? 'active' : '' ?>">
        <span class="mz-bnav-pill"><i class="bi <?= $pActKuis ? 'bi-patch-check-fill' : 'bi-patch-check' ?>"></i></span>
        <span class="mz-bnav-label">Rekap Kuis</span>
    </a>
    <a href="<?= base_url('pengguna/kelas-orang-tua/pantau-anak') ?>" class="mz-bnav-item <?= $pActPantau ? 'active' : '' ?>">
        <span class="mz-bnav-pill"><i class="bi <?= $pActPantau ? 'bi-clipboard2-heart-fill' : 'bi-clipboard2-heart' ?>"></i></span>
        <span class="mz-bnav-label">Pantau</span>
    </a>
    <button type="button" class="mz-bnav-item <?= $pActLainnya ? 'active' : '' ?>" id="mzMoreBtn" aria-expanded="false" aria-controls="mzBottomSheet">
        <span class="mz-bnav-pill"><i class="bi <?= $pActLainnya ? 'bi-grid-fill' : 'bi-grid' ?>"></i></span>
        <span class="mz-bnav-label">Lainnya</span>
    </button>
</nav>

<!-- Bottom Sheet "Lainnya" (Pasien) -->
<div class="mz-sheet-backdrop" id="mzSheetBackdrop"></div>
<div class="mz-bottom-sheet" id="mzBottomSheet" role="dialog" aria-modal="true" aria-labelledby="mzSheetTitle" aria-hidden="true">
    <div class="mz-sheet-handle-wrap"><span class="mz-sheet-handle"></span></div>
    <div class="mz-sheet-header">
        <h2 class="mz-sheet-title" id="mzSheetTitle">Menu Lainnya</h2>
        <button type="button" class="mz-sheet-close" id="mzSheetClose" aria-label="Tutup menu"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="mz-sheet-body">
        <div class="mz-sheet-group-title">Riwayat Monitoring</div>
        <div class="mz-sheet-grid">
            <a href="<?= base_url('pengguna/monitoring') ?>" class="mz-sheet-link <?= $currentUri === 'pengguna/monitoring' ? 'active' : '' ?>"><i class="bi bi-heart-pulse"></i><span>Ibu Hamil</span></a>
            <a href="<?= base_url('pengguna/monitoring-balita') ?>" class="mz-sheet-link <?= $currentUri === 'pengguna/monitoring-balita' ? 'active' : '' ?>"><i class="bi bi-emoji-smile"></i><span>Balita &amp; Anak</span></a>
            <a href="<?= base_url('pengguna/monitoring-remaja') ?>" class="mz-sheet-link <?= $currentUri === 'pengguna/monitoring-remaja' ? 'active' : '' ?>"><i class="bi bi-activity"></i><span>Remaja</span></a>
            <a href="<?= base_url('pengguna/artikel-saya') ?>" class="mz-sheet-link <?= $currentUri === 'pengguna/artikel-saya' ? 'active' : '' ?>"><i class="bi bi-journal-text"></i><span>Artikel Saya</span></a>
        </div>
        <div class="mz-sheet-group-title">Akun &amp; Bantuan</div>
        <div class="mz-sheet-grid">
            <a href="<?= base_url('pengguna/profil') ?>" class="mz-sheet-link <?= $currentUri === 'pengguna/profil' ? 'active' : '' ?>"><i class="bi bi-person"></i><span>Profil Saya</span></a>
            <a href="<?= base_url('pengguna/hubungi-kami') ?>" class="mz-sheet-link <?= $currentUri === 'pengguna/hubungi-kami' ? 'active' : '' ?>"><i class="bi bi-chat-dots"></i><span>Hubungi Kami</span></a>
            <a href="<?= base_url('/') ?>" class="mz-sheet-link"><i class="bi bi-globe2"></i><span>Beranda Publik</span></a>
            <button type="button" class="mz-sheet-link d-none" data-pwa-install><i class="bi bi-phone"></i><span>Pasang Aplikasi</span></button>
            <a href="<?= base_url('logout') ?>" class="mz-sheet-link text-danger"><i class="bi bi-box-arrow-right text-danger"></i><span>Keluar</span></a>
        </div>
    </div>
</div>

<?= view('layouts/partials/toast') ?>
<?= view('layouts/partials/confirm_modal') ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/dashboard-core.js') ?>?v=20270104"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
