<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= $title ?? 'Dashboard' ?> - E-Asfarm</title>
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logos/E-Asfarm-Logo.png'); ?>" />
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
    :root {
        --asfarm-navy: #13253A;
        --asfarm-blue: #0E7AE6;
        --asfarm-blue-dark: #0A63BD;
    }
    .navbar-dark { background: var(--asfarm-navy) !important; }
    .main-sidebar.sidebar-dark-primary { background: var(--asfarm-navy) !important; }
    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active,
    .sidebar-dark-primary .nav-sidebar .nav-treeview > .nav-item > .nav-link.active {
        background: var(--asfarm-blue) !important;
        color: #fff !important;
    }
    .btn-primary { background: var(--asfarm-blue) !important; border-color: var(--asfarm-blue) !important; }
    .btn-primary:hover, .btn-primary:focus { background: var(--asfarm-blue-dark) !important; border-color: var(--asfarm-blue-dark) !important; }
    .btn-outline-primary { color: var(--asfarm-blue) !important; border-color: var(--asfarm-blue) !important; }
    .btn-outline-primary:hover { background: var(--asfarm-blue) !important; color: #fff !important; }
    .card-primary.card-outline { border-top: 3px solid var(--asfarm-blue) !important; }
    .small-box.bg-info { background: var(--asfarm-blue) !important; }
    .text-primary { color: var(--asfarm-blue) !important; }
    .badge-primary { background-color: var(--asfarm-blue) !important; }
    .bg-primary { background-color: var(--asfarm-blue) !important; }

    /* Mobile Responsive Styles (360px+) */
    @media (max-width: 768px) {
        .content-header h1 { font-size: 1.4rem; }
        .card-title { font-size: 1rem; }
        .small-box h3 { font-size: 1.5rem; }
        .small-box p { font-size: 0.875rem; }
        .table-responsive { font-size: 0.875rem; -webkit-overflow-scrolling: touch; }
        .btn { font-size: 0.875rem; padding: 0.45rem 0.85rem; }
        .alert { font-size: 0.875rem; }
        .breadcrumb { font-size: 0.78rem; }
        .card-body { padding: 0.9rem; }
        .modal-dialog { margin: 0.4rem; max-width: calc(100% - 0.8rem); }
        .text-md-right { text-align: left !important; }
    }

    @media (max-width: 576px) {
        .content-header h1 { font-size: 1.25rem; }
        .card-header h3 { font-size: 0.95rem; }
        .small-box { margin-bottom: 1rem; }
        .btn-block { width: 100%; }
    }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <nav class="main-header navbar navbar-expand navbar-dark">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="<?= base_url('/') ?>" class="nav-link">Beranda</a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-user"></i> <?= esc(session()->get('username')) ?>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <span class="dropdown-item dropdown-header">Akun Pasien</span>
                    <div class="dropdown-divider"></div>
                    <a href="<?= base_url('pengguna/dashboard') ?>" class="dropdown-item">
                        <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                    </a>
                    <a href="<?= base_url('pengguna/profil') ?>" class="dropdown-item">
                        <i class="fas fa-user-edit mr-2"></i> Profil Saya
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="<?= base_url('logout') ?>" class="dropdown-item dropdown-footer text-danger">
                        <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                    </a>
                </div>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="<?= base_url('pengguna/dashboard') ?>" class="brand-link text-center" style="padding: 0.5rem; background-color: #fff;">
            <img src="<?= base_url('assets/images/logos/E-Asfarm-Logo.png') ?>" alt="E-Asfarm" style="width: 200px; height: 120px; object-fit: contain; margin: 0 auto; display: block;">
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item">
                        <a href="<?= base_url('pengguna/dashboard') ?>" class="nav-link <?= uri_string() == 'pengguna/dashboard' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= base_url('pengguna/kelas-orang-tua') ?>" class="nav-link <?= strpos(uri_string(), 'pengguna/kelas-orang-tua') !== false ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-graduation-cap"></i>
                            <p>Kelas Orang Tua <span class="right badge badge-light text-primary">Baru</span></p>
                        </a>
                    </li>
                    
                    <li class="nav-item <?= strpos(uri_string(), 'pengguna/monitoring') !== false ? 'menu-open' : '' ?>">
                        <a href="#" class="nav-link <?= strpos(uri_string(), 'pengguna/monitoring') !== false ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-heartbeat"></i>
                            <p>
                                Monitoring Kesehatan
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= base_url('pengguna/monitoring') ?>" class="nav-link <?= uri_string() == 'pengguna/monitoring' ? 'active' : '' ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Ibu Hamil & Menyusui</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('pengguna/monitoring-balita') ?>" class="nav-link <?= uri_string() == 'pengguna/monitoring-balita' ? 'active' : '' ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Balita & Anak</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('pengguna/monitoring-remaja') ?>" class="nav-link <?= uri_string() == 'pengguna/monitoring-remaja' ? 'active' : '' ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Remaja</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="<?= base_url('pengguna/artikel-saya') ?>" class="nav-link <?= uri_string() == 'pengguna/artikel-saya' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-newspaper"></i>
                            <p>Artikel Saya</p>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="<?= base_url('pengguna/profil') ?>" class="nav-link <?= uri_string() == 'pengguna/profil' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-user-cog"></i>
                            <p>Profil Saya</p>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="<?= base_url('pengguna/hubungi-kami') ?>" class="nav-link <?= uri_string() == 'pengguna/hubungi-kami' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-phone-alt"></i>
                            <p>Hubungi Kami</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0"><?= $title ?? 'Dashboard' ?></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="<?= base_url('pengguna/dashboard') ?>">Dashboard</a></li>
                            <?php if(isset($breadcrumb)): ?>
                                <li class="breadcrumb-item active"><?= $breadcrumb ?></li>
                            <?php endif; ?>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <?= $this->renderSection('content') ?>
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <div class="float-right d-none d-sm-inline text-muted">
            Pendampingan Tepat, Generasi Hebat
        </div>
        <strong>&copy; <?= date('Y') ?> <a href="<?= base_url('/') ?>">E-Asfarm</a>.</strong> Hak cipta dilindungi.
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
(function() {
    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    var csrfName = document.querySelector('meta[name="csrf-name"]')?.content || '';
    if (window.jQuery && csrfToken) {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrfToken } });
    }
    if (window.fetch && csrfToken) {
        var origFetch = window.fetch;
        window.fetch = function(input, init) {
            init = init || {};
            var method = (init.method || 'GET').toUpperCase();
            if (method !== 'GET' && method !== 'HEAD') {
                init.headers = new Headers(init.headers || {});
                if (!init.headers.has('X-CSRF-TOKEN')) {
                    init.headers.set('X-CSRF-TOKEN', csrfToken);
                }
            }
            return origFetch(input, init);
        };
    }
    document.addEventListener('submit', function(e) {
        var form = e.target;
        if (form && form.method && form.method.toLowerCase() === 'post' && csrfName && !form.querySelector('input[name="' + csrfName + '"]')) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = csrfName;
            input.value = csrfToken;
            form.appendChild(input);
        }
    }, true);

    // Global double-submit guard untuk form POST standar (non-AJAX)
    document.addEventListener('submit', function(e) {
        var form = e.target;
        if (e.defaultPrevented || !form || !form.method || form.method.toLowerCase() !== 'post') {
            return;
        }
        if (form.dataset.submitted === '1') {
            e.preventDefault();
            return;
        }
        form.dataset.submitted = '1';
        var btns = form.querySelectorAll('button[type="submit"], input[type="submit"]');
        btns.forEach(function(btn) {
            btn.disabled = true;
            if (btn.tagName === 'BUTTON' && !btn.dataset.noSpin) {
                btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...';
            }
        });
    }, false);
})();
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
