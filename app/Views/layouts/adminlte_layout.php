<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($title ?? 'Dashboard') ?> — E-Asfarm</title>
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
$currentUri    = uri_string();
$sessionRole   = (string) (session()->get('role') ?? 'admin');
$isSuperAdmin  = $sessionRole === 'superadmin';
$sessionName   = (string) (session()->get('username') ?? 'Admin');
$padukuhanNama = (string) (session()->get('padukuhan_nama') ?? '');
$initials      = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $sessionName) ?: 'AD', 0, 2));
$isMonOpen     = strpos($currentUri, 'admin/monitoring') !== false;
$isKotOpen     = strpos($currentUri, 'admin/kelola-kelas') !== false;
?>

<div class="mz-backdrop" id="mzBackdrop"></div>

<div class="mz-app">
    <!-- Sidebar Deep Navy (SuperAdmin & Admin Padukuhan) -->
    <aside class="mz-sidebar mz-sidebar-dark" id="mzSidebar">
        <div class="mz-brand">
            <a href="<?= base_url('admin/dashboard') ?>">
                <img src="<?= base_url('assets/images/logos/E-Asfarm-Logo.png') ?>" alt="E-Asfarm">
            </a>
            <button type="button" class="mz-sidebar-close" id="mzSidebarClose" aria-label="Tutup menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="mz-sidebar-menu" aria-label="Navigasi Admin">
            <?php if (! $isSuperAdmin): ?>
            <div class="mz-pad-pill">
                <small>Wilayah Tugas</small>
                <strong><?= $padukuhanNama !== '' ? esc($padukuhanNama) : 'Padukuhan belum diatur' ?></strong>
            </div>
            <?php endif; ?>

            <div class="mz-menu-label">Utama</div>
            <a href="<?= base_url('admin/dashboard') ?>" class="mz-nav-link <?= $currentUri === 'admin/dashboard' ? 'active' : '' ?>">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

            <div class="mz-menu-label">Layanan Kesehatan</div>
            <div class="mz-nav-group <?= $isMonOpen ? 'open' : '' ?>">
                <a href="#" class="mz-nav-link mz-nav-toggle <?= $isMonOpen ? 'active' : '' ?>">
                    <i class="bi bi-heart-pulse"></i>
                    <span>Monitoring Kesehatan</span>
                    <i class="bi bi-chevron-right mz-nav-caret"></i>
                </a>
                <div class="mz-submenu">
                    <a href="<?= base_url('admin/monitoring/dashboard') ?>" class="<?= $currentUri === 'admin/monitoring/dashboard' ? 'active' : '' ?>">Ringkasan Monitoring</a>
                    <a href="<?= base_url('admin/monitoring/ibu-hamil') ?>" class="<?= strpos($currentUri, 'admin/monitoring/ibu-hamil') !== false ? 'active' : '' ?>">Ibu Hamil &amp; Menyusui</a>
                    <a href="<?= base_url('admin/monitoring/balita') ?>" class="<?= strpos($currentUri, 'admin/monitoring/balita') !== false ? 'active' : '' ?>">Balita &amp; Anak</a>
                    <a href="<?= base_url('admin/monitoring/remaja') ?>" class="<?= strpos($currentUri, 'admin/monitoring/remaja') !== false ? 'active' : '' ?>">Remaja</a>
                    <a href="<?= base_url('admin/monitoring/laporan') ?>" class="<?= strpos($currentUri, 'admin/monitoring/laporan') !== false ? 'active' : '' ?>">Laporan Statistik</a>
                </div>
            </div>

            <div class="mz-nav-group <?= $isKotOpen ? 'open' : '' ?>">
                <a href="#" class="mz-nav-link mz-nav-toggle <?= $isKotOpen ? 'active' : '' ?>">
                    <i class="bi bi-mortarboard"></i>
                    <span>Kelas Orang Tua</span>
                    <span class="mz-badge-new">Baru</span>
                    <i class="bi bi-chevron-right mz-nav-caret"></i>
                </a>
                <div class="mz-submenu">
                    <a href="<?= base_url('admin/kelola-kelas') ?>" class="<?= $currentUri === 'admin/kelola-kelas' ? 'active' : '' ?>">Monitoring Peserta</a>
                    <a href="<?= base_url('admin/kelola-kelas/peserta') ?>" class="<?= strpos($currentUri, 'kelola-kelas/peserta') !== false ? 'active' : '' ?>">Kelola Peserta</a>
                    <a href="<?= base_url('admin/kelola-kelas/modul') ?>" class="<?= strpos($currentUri, 'kelola-kelas/modul') !== false || strpos($currentUri, 'kelola-kelas/soal') !== false ? 'active' : '' ?>">Modul &amp; Bank Soal</a>
                    <?php if ($isSuperAdmin): ?>
                    <a href="<?= base_url('admin/kelola-kelas/opsi') ?>" class="<?= strpos($currentUri, 'kelola-kelas/opsi') !== false ? 'active' : '' ?>">Opsi Formulir</a>
                    <a href="<?= base_url('admin/kelola-kelas/pengaturan') ?>" class="<?= strpos($currentUri, 'kelola-kelas/pengaturan') !== false ? 'active' : '' ?>">Pengaturan Kelas</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mz-menu-label">Pengguna &amp; Wilayah</div>
            <a href="<?= base_url('admin/kelola-pengguna') ?>" class="mz-nav-link <?= strpos($currentUri, 'kelola-pengguna') !== false || strpos($currentUri, 'user-detail') !== false ? 'active' : '' ?>">
                <i class="bi bi-people"></i>
                <span>Kelola Pasien</span>
            </a>

            <?php if ($isSuperAdmin): ?>
            <a href="<?= base_url('admin/kelola-admin') ?>" class="mz-nav-link <?= strpos($currentUri, 'kelola-admin') !== false ? 'active' : '' ?>">
                <i class="bi bi-person-badge"></i>
                <span>Admin Padukuhan</span>
            </a>
            <a href="<?= base_url('admin/kelola-padukuhan') ?>" class="mz-nav-link <?= strpos($currentUri, 'kelola-padukuhan') !== false ? 'active' : '' ?>">
                <i class="bi bi-geo-alt"></i>
                <span>Master Padukuhan</span>
            </a>
            <?php endif; ?>

            <div class="mz-menu-label">Konten Edukasi</div>
            <a href="<?= base_url('admin/kelola-artikel') ?>" class="mz-nav-link <?= strpos($currentUri, 'kelola-artikel') !== false ? 'active' : '' ?>">
                <i class="bi bi-journal-text"></i>
                <span>Kelola Artikel</span>
            </a>

            <?php if ($isSuperAdmin): ?>
            <a href="<?= base_url('admin/kelola-tanya-jawab') ?>" class="mz-nav-link <?= strpos($currentUri, 'kelola-tanya-jawab') !== false ? 'active' : '' ?>">
                <i class="bi bi-question-circle"></i>
                <span>Tanya Jawab (FAQ)</span>
            </a>
            <a href="<?= base_url('admin/kelola-poster') ?>" class="mz-nav-link <?= strpos($currentUri, 'kelola-poster') !== false ? 'active' : '' ?>">
                <i class="bi bi-image"></i>
                <span>Kelola Poster</span>
            </a>
            <a href="<?= base_url('admin/kelola-modul') ?>" class="mz-nav-link <?= strpos($currentUri, 'kelola-modul') !== false ? 'active' : '' ?>">
                <i class="bi bi-book"></i>
                <span>Modul Publik</span>
            </a>
            <a href="<?= base_url('admin/kelola-kategori') ?>" class="mz-nav-link <?= strpos($currentUri, 'kelola-kategori') !== false ? 'active' : '' ?>">
                <i class="bi bi-tags"></i>
                <span>Kategori Konten</span>
            </a>
            <a href="<?= base_url('admin/kelola-running-text') ?>" class="mz-nav-link <?= strpos($currentUri, 'kelola-running-text') !== false ? 'active' : '' ?>">
                <i class="bi bi-megaphone"></i>
                <span>Info Berjalan</span>
            </a>
            <?php endif; ?>
        </nav>
    </aside>

    <!-- Main Column -->
    <div class="mz-main">
        <header class="mz-topbar">
            <div class="d-flex align-items-center gap-2">
                <a href="<?= base_url('admin/dashboard') ?>" class="mz-mobile-brand" aria-label="Dashboard E-Asfarm">
                    <img src="<?= base_url('assets/images/logos/E-Asfarm-Logo.png') ?>" alt="E-Asfarm">
                </a>
                <a href="<?= base_url('/') ?>" class="btn btn-light btn-sm border d-none d-lg-inline-flex align-items-center gap-1">
                    <i class="bi bi-globe2"></i>
                    <span>Halaman Publik</span>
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
                        <div class="text-muted" style="font-size:0.75rem;">
                            <?= $isSuperAdmin ? 'SuperAdmin' : ('Admin · ' . ($padukuhanNama !== '' ? esc($padukuhanNama) : 'Belum diatur')) ?>
                        </div>
                    </li>
                    <li><a class="dropdown-item small py-2" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li><a class="dropdown-item small py-2" href="<?= base_url('/') ?>">Lihat Beranda Publik</a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li><a class="dropdown-item small py-2 text-danger" href="<?= base_url('logout') ?>">Keluar</a></li>
                </ul>
            </div>
        </header>

        <main class="mz-content-wrap">
            <div class="mz-page-header">
                <h1 class="mz-page-title"><?= esc($title ?? 'Dashboard') ?></h1>
                <?php
                $crumbText = trim((string) ($breadcrumb ?? ''));
                if ($crumbText !== '' && strtolower($crumbText) !== 'dashboard'):
                ?>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mz-breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= esc($crumbText) ?></li>
                    </ol>
                </nav>
                <?php endif; ?>
            </div>

            <?= $this->renderSection('content') ?>
        </main>

        <footer class="mz-footer">
            <span>&copy; <?= date('Y') ?> <a href="<?= base_url('/') ?>">E-Asfarm</a></span>
            <span class="d-none d-sm-inline">Pendampingan Kesehatan Ibu, Balita &amp; Remaja</span>
        </footer>
    </div>
</div>

<?php
$aActDash    = ($currentUri === 'admin/dashboard');
$aActKelas   = ($currentUri === 'admin/kelola-kelas');
$aActPeserta = (strpos($currentUri, 'kelola-kelas/peserta') !== false);
$aActModul   = (strpos($currentUri, 'kelola-kelas/modul') !== false || strpos($currentUri, 'kelola-kelas/soal') !== false);
$aActPasien  = (strpos($currentUri, 'kelola-pengguna') !== false || strpos($currentUri, 'user-detail') !== false);
$aActSlot4   = $isSuperAdmin ? $aActModul : $aActPasien;
$aActLainnya = ! ($aActDash || $aActKelas || $aActPeserta || $aActSlot4);
?>

<!-- Mobile Bottom Navigation (SuperAdmin & Admin Padukuhan) -->
<nav class="mz-bottom-nav" aria-label="Navigasi Bawah Admin">
    <a href="<?= base_url('admin/dashboard') ?>" class="mz-bnav-item <?= $aActDash ? 'active' : '' ?>">
        <span class="mz-bnav-pill"><i class="bi <?= $aActDash ? 'bi-grid-fill' : 'bi-grid' ?>"></i></span>
        <span class="mz-bnav-label">Dashboard</span>
    </a>
    <a href="<?= base_url('admin/kelola-kelas') ?>" class="mz-bnav-item <?= $aActKelas ? 'active' : '' ?>">
        <span class="mz-bnav-pill position-relative">
            <i class="bi <?= $aActKelas ? 'bi-mortarboard-fill' : 'bi-mortarboard' ?>"></i>
            <span class="mz-bnav-new">Baru</span>
        </span>
        <span class="mz-bnav-label">Kelas</span>
    </a>
    <a href="<?= base_url('admin/kelola-kelas/peserta') ?>" class="mz-bnav-item <?= $aActPeserta ? 'active' : '' ?>">
        <span class="mz-bnav-pill"><i class="bi <?= $aActPeserta ? 'bi-person-check-fill' : 'bi-person-check' ?>"></i></span>
        <span class="mz-bnav-label">Peserta</span>
    </a>
    <?php if ($isSuperAdmin): ?>
    <a href="<?= base_url('admin/kelola-kelas/modul') ?>" class="mz-bnav-item <?= $aActModul ? 'active' : '' ?>">
        <span class="mz-bnav-pill"><i class="bi <?= $aActModul ? 'bi-book-fill' : 'bi-book' ?>"></i></span>
        <span class="mz-bnav-label">Modul</span>
    </a>
    <?php else: ?>
    <a href="<?= base_url('admin/kelola-pengguna') ?>" class="mz-bnav-item <?= $aActPasien ? 'active' : '' ?>">
        <span class="mz-bnav-pill"><i class="bi <?= $aActPasien ? 'bi-people-fill' : 'bi-people' ?>"></i></span>
        <span class="mz-bnav-label">Pasien</span>
    </a>
    <?php endif; ?>
    <button type="button" class="mz-bnav-item <?= $aActLainnya ? 'active' : '' ?>" id="mzMoreBtn" aria-expanded="false" aria-controls="mzBottomSheet">
        <span class="mz-bnav-pill"><i class="bi <?= $aActLainnya ? 'bi-three-dots' : 'bi-three-dots' ?>"></i></span>
        <span class="mz-bnav-label">Lainnya</span>
    </button>
</nav>

<!-- Bottom Sheet "Lainnya" (SuperAdmin & Admin Padukuhan) -->
<div class="mz-sheet-backdrop" id="mzSheetBackdrop"></div>
<div class="mz-bottom-sheet" id="mzBottomSheet" role="dialog" aria-modal="true" aria-labelledby="mzSheetTitle" aria-hidden="true">
    <div class="mz-sheet-handle-wrap"><span class="mz-sheet-handle"></span></div>
    <div class="mz-sheet-header">
        <h2 class="mz-sheet-title" id="mzSheetTitle">Menu Lainnya</h2>
        <button type="button" class="mz-sheet-close" id="mzSheetClose" aria-label="Tutup menu"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="mz-sheet-body">
        <?php if (! $isSuperAdmin): ?>
        <div class="mz-sheet-pad">
            <small>Wilayah Tugas</small>
            <strong><?= $padukuhanNama !== '' ? esc($padukuhanNama) : 'Padukuhan belum diatur' ?></strong>
        </div>
        <?php endif; ?>

        <div class="mz-sheet-group-title">Kelas Orang Tua</div>
        <div class="mz-sheet-grid">
            <?php if ($isSuperAdmin): ?>
            <a href="<?= base_url('admin/kelola-kelas/opsi') ?>" class="mz-sheet-link <?= strpos($currentUri, 'kelola-kelas/opsi') !== false ? 'active' : '' ?>"><i class="bi bi-ui-checks"></i><span>Opsi Formulir</span></a>
            <a href="<?= base_url('admin/kelola-kelas/pengaturan') ?>" class="mz-sheet-link <?= strpos($currentUri, 'kelola-kelas/pengaturan') !== false ? 'active' : '' ?>"><i class="bi bi-sliders"></i><span>Pengaturan Kelas</span></a>
            <?php else: ?>
            <a href="<?= base_url('admin/kelola-kelas/modul') ?>" class="mz-sheet-link <?= $aActModul ? 'active' : '' ?>"><i class="bi bi-book"></i><span>Modul &amp; Soal</span></a>
            <?php endif; ?>
        </div>

        <div class="mz-sheet-group-title">Monitoring Kesehatan</div>
        <div class="mz-sheet-grid">
            <a href="<?= base_url('admin/monitoring/dashboard') ?>" class="mz-sheet-link <?= $currentUri === 'admin/monitoring/dashboard' ? 'active' : '' ?>"><i class="bi bi-heart-pulse"></i><span>Ringkasan</span></a>
            <a href="<?= base_url('admin/monitoring/ibu-hamil') ?>" class="mz-sheet-link <?= strpos($currentUri, 'admin/monitoring/ibu-hamil') !== false ? 'active' : '' ?>"><i class="bi bi-person-hearts"></i><span>Ibu Hamil</span></a>
            <a href="<?= base_url('admin/monitoring/balita') ?>" class="mz-sheet-link <?= strpos($currentUri, 'admin/monitoring/balita') !== false ? 'active' : '' ?>"><i class="bi bi-emoji-smile"></i><span>Balita &amp; Anak</span></a>
            <a href="<?= base_url('admin/monitoring/remaja') ?>" class="mz-sheet-link <?= strpos($currentUri, 'admin/monitoring/remaja') !== false ? 'active' : '' ?>"><i class="bi bi-activity"></i><span>Remaja</span></a>
            <a href="<?= base_url('admin/monitoring/laporan') ?>" class="mz-sheet-link <?= strpos($currentUri, 'admin/monitoring/laporan') !== false ? 'active' : '' ?>"><i class="bi bi-file-earmark-bar-graph"></i><span>Laporan Statistik</span></a>
        </div>

        <?php if ($isSuperAdmin): ?>
        <div class="mz-sheet-group-title">Pengguna &amp; Wilayah</div>
        <div class="mz-sheet-grid">
            <a href="<?= base_url('admin/kelola-pengguna') ?>" class="mz-sheet-link <?= $aActPasien ? 'active' : '' ?>"><i class="bi bi-people"></i><span>Kelola Pasien</span></a>
            <a href="<?= base_url('admin/kelola-admin') ?>" class="mz-sheet-link <?= strpos($currentUri, 'kelola-admin') !== false ? 'active' : '' ?>"><i class="bi bi-person-badge"></i><span>Admin Padukuhan</span></a>
            <a href="<?= base_url('admin/kelola-padukuhan') ?>" class="mz-sheet-link <?= strpos($currentUri, 'kelola-padukuhan') !== false ? 'active' : '' ?>"><i class="bi bi-geo-alt"></i><span>Master Padukuhan</span></a>
        </div>
        <?php endif; ?>

        <div class="mz-sheet-group-title">Konten &amp; Sistem</div>
        <div class="mz-sheet-grid">
            <a href="<?= base_url('admin/kelola-artikel') ?>" class="mz-sheet-link <?= strpos($currentUri, 'kelola-artikel') !== false ? 'active' : '' ?>"><i class="bi bi-journal-text"></i><span>Kelola Artikel</span></a>
            <?php if ($isSuperAdmin): ?>
            <a href="<?= base_url('admin/kelola-tanya-jawab') ?>" class="mz-sheet-link <?= strpos($currentUri, 'kelola-tanya-jawab') !== false ? 'active' : '' ?>"><i class="bi bi-question-circle"></i><span>Tanya Jawab</span></a>
            <a href="<?= base_url('admin/kelola-poster') ?>" class="mz-sheet-link <?= strpos($currentUri, 'kelola-poster') !== false ? 'active' : '' ?>"><i class="bi bi-image"></i><span>Kelola Poster</span></a>
            <a href="<?= base_url('admin/kelola-modul') ?>" class="mz-sheet-link <?= strpos($currentUri, 'kelola-modul') !== false ? 'active' : '' ?>"><i class="bi bi-collection"></i><span>Modul Publik</span></a>
            <a href="<?= base_url('admin/kelola-kategori') ?>" class="mz-sheet-link <?= strpos($currentUri, 'kelola-kategori') !== false ? 'active' : '' ?>"><i class="bi bi-tags"></i><span>Kategori</span></a>
            <a href="<?= base_url('admin/kelola-running-text') ?>" class="mz-sheet-link <?= strpos($currentUri, 'kelola-running-text') !== false ? 'active' : '' ?>"><i class="bi bi-megaphone"></i><span>Info Berjalan</span></a>
            <?php endif; ?>
            <a href="<?= base_url('/') ?>" class="mz-sheet-link"><i class="bi bi-globe2"></i><span>Halaman Publik</span></a>
            <button type="button" class="mz-sheet-link d-none" data-pwa-install><i class="bi bi-phone"></i><span>Pasang Aplikasi</span></button>
            <a href="<?= base_url('logout') ?>" class="mz-sheet-link text-danger"><i class="bi bi-box-arrow-right text-danger"></i><span>Keluar</span></a>
        </div>
    </div>
</div>

<?= view('layouts/partials/toast') ?>
<?= view('layouts/partials/confirm_modal') ?>

<!-- jQuery 3.6 dimuat sebelum Bootstrap 5 agar pemanggilan jQuery .modal() tetap jalan -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/dashboard-core.js') ?>?v=20270104"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
