<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =========================================================================
// [1] HALAMAN PUBLIK
// =========================================================================
$routes->get('/', 'Home::beranda', ['as' => 'beranda']);
$routes->get('/tentang-kami', 'Home::tentangKami', ['as' => 'tentang.kami']);
$routes->get('/kontak', 'Home::kontak', ['as' => 'kontak']);
$routes->get('/layanan', 'Home::layanan', ['as' => 'layanan']);
$routes->get('/kalkulator', 'Home::kalkulator', ['as' => 'kalkulator']);
$routes->get('/etnomedisin', 'Home::etnomedisin', ['as' => 'etnomedisin']);
$routes->get('/tanya-jawab/(:any)', 'Faq\FaqController::index/$1', ['as' => 'tanya.jawab']);
$routes->post('artikel-kategori', 'Home::getArtikelByKategori', ['as' => 'artikel.kategori.ajax']);

$routes->group('poster', static function ($routes) {
    $routes->get('/', 'Poster\Poster::index');
});

$routes->group('modul', static function ($routes) {
    $routes->get('/', 'Modul\ModulController::publicIndex');
});

$routes->group('artikel', static function ($routes) {
    $routes->get('/', 'Posts\PostsController::index', ['as' => 'artikel']);
    $routes->get('(:segment)', 'Posts\PostsController::kategori/$1', ['as' => 'artikel.kategori']);
    $routes->get('baca/(:segment)', 'Posts\PostsController::bacaArtikel/$1', ['as' => 'artikel.baca']);
});

$routes->get('cari', 'Search\SearchController::index', ['as' => 'cari.global']);
$routes->get('cari/live', 'Search\SearchController::live', ['as' => 'cari.live']);
$routes->post('cari', 'Search\SearchController::handlePost', ['as' => 'cari.global.post']);

// =========================================================================
// [2] AUTENTIKASI (Pasien via Google OAuth; Admin/SuperAdmin via Email & Password)
// =========================================================================
$routes->get('login', 'Auth\AuthController::login', ['as' => 'login']);
$routes->post('auth/login', 'Auth\AuthController::attemptLogin', ['as' => 'auth.login']);
$routes->get('auth/google', 'Auth\GoogleAuthController::redirect', ['as' => 'auth.google']);
$routes->get('auth/google/callback', 'Auth\GoogleAuthController::callback', ['as' => 'auth.google.callback']);
$routes->get('logout', 'Auth\AuthController::logout', ['as' => 'logout']);
$routes->get('/admin/login', static fn () => redirect()->to('/login')->with('message', 'Silakan login dengan akun admin Anda'));

// =========================================================================
// [3] DASHBOARD & FITUR PASIEN (/pengguna)
// =========================================================================
$routes->group('pengguna', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', static fn () => redirect()->to('/pengguna/dashboard'));
    $routes->get('dashboard', 'Users\DashboardController::dashboard', ['as' => 'pengguna.dashboard']);
    $routes->get('hubungi-kami', 'Users\DashboardController::hubungiKami', ['as' => 'pengguna.hubungi.kami']);

    // Profil Pasien
    $routes->get('profil', 'Users\ProfilController::index', ['as' => 'pengguna.profil']);
    $routes->post('profil', 'Users\ProfilController::update', ['as' => 'pengguna.profil.update']);

    // Artikel Pasien
    $routes->get('artikel-saya', 'Users\ArtikelController::artikelSaya', ['as' => 'pengguna.artikel']);
    $routes->post('artikel/tambah', 'Users\ArtikelController::tambahArtikel', ['as' => 'pengguna.artikel.tambah']);
    $routes->post('artikel/ubah/(:num)', 'Users\ArtikelController::ubahArtikel/$1', ['as' => 'pengguna.artikel.ubah']);
    $routes->post('artikel/hapus/(:num)', 'Users\ArtikelController::hapusArtikel/$1', ['as' => 'pengguna.artikel.hapus']);

    // Monitoring Kesehatan Pasien
    $routes->get('monitoring', 'Users\MonitoringController::monitoring', ['as' => 'pengguna.monitoring']);
    $routes->get('monitoring-remaja', 'Users\MonitoringController::monitoringRemaja', ['as' => 'pengguna.monitoring.remaja']);
    $routes->get('monitoring-balita', 'Users\MonitoringController::monitoringBalita', ['as' => 'pengguna.monitoring.balita']);

    // Ekspor Monitoring Pasien
    $routes->get('monitoring/export-pdf/(:num)', 'Admin\Monitoring\LaporanController::exportDetailPdf/ibu-hamil/$1');
    $routes->get('monitoring/export-excel/(:num)', 'Admin\Monitoring\LaporanController::exportDetailExcel/ibu-hamil/$1');
    $routes->get('monitoring-remaja/export-pdf/(:num)', 'Admin\Monitoring\LaporanController::exportDetailPdf/remaja/$1');
    $routes->get('monitoring-remaja/export-excel/(:num)', 'Admin\Monitoring\LaporanController::exportDetailExcel/remaja/$1');
    $routes->get('monitoring-balita/export-pdf/(:num)', 'Admin\Monitoring\LaporanController::exportDetailPdf/balita/$1');
    $routes->get('monitoring-balita/export-excel/(:num)', 'Admin\Monitoring\LaporanController::exportDetailExcel/balita/$1');
});

// =========================================================================
// [4] PANEL ADMIN & SUPERADMIN (/admin)
// =========================================================================
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('/', static fn () => redirect()->to('/admin/dashboard'));
    $routes->get('dashboard', 'Admin\DashboardController::index', ['as' => 'admin.dashboard']);
    $routes->get('keluar', static fn () => redirect()->to('/logout'), ['as' => 'admin.keluar']);

    // Manajemen Pasien & Admin
    $routes->get('kelola-pengguna', 'Admin\PenggunaAdminController::kelolaPengguna', ['as' => 'admin.kelola.pengguna']);
    $routes->post('pengguna/tambah', 'Admin\PenggunaAdminController::tambahPengguna');
    $routes->post('pengguna/ubah/(:num)', 'Admin\PenggunaAdminController::ubahPengguna/$1');
    $routes->post('pengguna/hapus/(:num)', 'Admin\PenggunaAdminController::hapusPengguna/$1');

    // Detail & Ekspor Pasien
    $routes->get('user-detail/(:num)', 'Admin\UserDetailController::index/$1', ['as' => 'admin.user.detail']);
    $routes->get('user-export-pdf/(:num)', 'Admin\UserDetailController::exportPdf/$1', ['as' => 'admin.user.export.pdf']);
    $routes->get('user-export-excel/(:num)', 'Admin\UserDetailController::exportExcel/$1', ['as' => 'admin.user.export.excel']);
    $routes->get('user-export-all-pdf/(:num)', 'Admin\UserDetailController::exportAllCategoriesPdf/$1', ['as' => 'admin.user.export.all.pdf']);
    $routes->get('user-export-all-excel/(:num)', 'Admin\UserDetailController::exportAllCategoriesExcel/$1', ['as' => 'admin.user.export.all.excel']);

    // Manajemen Artikel (Admin Padukuhan & SuperAdmin)
    $routes->get('kelola-artikel', 'Admin\ArtikelAdminController::kelolaArtikel', ['as' => 'admin.kelola.artikel']);
    $routes->post('artikel/tambah', 'Admin\ArtikelAdminController::tambahArtikel');
    $routes->post('artikel/ubah/(:num)', 'Admin\ArtikelAdminController::ubahArtikel/$1');
    $routes->post('artikel/hapus/(:num)', 'Admin\ArtikelAdminController::hapusArtikel/$1');
    $routes->post('artikel/setujui/(:num)', 'Admin\ArtikelAdminController::setujuiArtikel/$1');
    $routes->post('artikel/tolak/(:num)', 'Admin\ArtikelAdminController::tolakArtikel/$1');
    $routes->post('artikel/update-status/(:num)', 'Admin\ArtikelAdminController::updateStatusArtikel/$1');

    // Khusus SuperAdmin (Filter 'superadmin' di layer routing)
    $routes->group('', ['filter' => 'superadmin'], static function ($routes) {
        $routes->get('kelola-admin', 'Admin\PenggunaAdminController::kelolaAdmin', ['as' => 'admin.kelola.admin']);

        $routes->get('kelola-tanya-jawab', 'Admin\FaqAdminController::kelolaFaq', ['as' => 'admin.kelola.faq']);
        $routes->post('faq/tambah', 'Admin\FaqAdminController::tambahFaq');
        $routes->post('faq/ubah/(:num)', 'Admin\FaqAdminController::ubahFaq/$1');
        $routes->post('faq/hapus/(:num)', 'Admin\FaqAdminController::hapusFaq/$1');

        $routes->get('kelola-poster', 'Admin\PosterAdminController::kelolaPoster', ['as' => 'admin.kelola.poster']);
        $routes->post('poster/tambah', 'Admin\PosterAdminController::tambahPoster');
        $routes->post('poster/ubah/(:num)', 'Admin\PosterAdminController::ubahPoster/$1');
        $routes->post('poster/hapus/(:num)', 'Admin\PosterAdminController::hapusPoster/$1');

        $routes->get('kelola-modul', 'Modul\ModulController::index', ['as' => 'admin.kelola.modul']);
        $routes->post('modul/tambah', 'Modul\ModulController::tambah');
        $routes->post('modul/ubah/(:num)', 'Modul\ModulController::ubah/$1');
        $routes->post('modul/hapus/(:num)', 'Modul\ModulController::hapus/$1');

        $routes->get('kelola-kategori', 'Admin\KategoriAdminController::kelolaKategori', ['as' => 'admin.kelola.kategori']);
        $routes->post('kategori/tambah', 'Admin\KategoriAdminController::tambahKategori');
        $routes->post('kategori/ubah/(:num)', 'Admin\KategoriAdminController::ubahKategori/$1');
        $routes->post('kategori/hapus/(:num)', 'Admin\KategoriAdminController::hapusKategori/$1');
        $routes->get('kategori/get/(:num)', 'Admin\KategoriAdminController::getKategori/$1');

        $routes->get('kelola-padukuhan', 'Admin\PadukuhanController::index', ['as' => 'admin.kelola.padukuhan']);
        $routes->post('padukuhan/store', 'Admin\PadukuhanController::store', ['as' => 'admin.padukuhan.store']);
        $routes->post('padukuhan/update/(:num)', 'Admin\PadukuhanController::update/$1', ['as' => 'admin.padukuhan.update']);
        $routes->post('padukuhan/delete/(:num)', 'Admin\PadukuhanController::delete/$1', ['as' => 'admin.padukuhan.delete']);
        $routes->get('padukuhan/get/(:num)', 'Admin\PadukuhanController::get/$1');

        $routes->get('kelola-running-text', 'SuperAdmin\RunningTextController::index', ['as' => 'admin.kelola.running.text']);
        $routes->post('kelola-running-text/save', 'SuperAdmin\RunningTextController::save', ['as' => 'admin.kelola.running.text.save']);
    });

    // Monitoring Kesehatan — Dashboard & Ibu Hamil
    $routes->get('monitoring/dashboard', 'Admin\Monitoring\MonitoringController::dashboard', ['as' => 'admin.monitoring.dashboard']);
    $routes->get('monitoring/ibu-hamil', 'Admin\Monitoring\MonitoringController::ibuHamil', ['as' => 'admin.monitoring.ibu.hamil']);
    $routes->get('monitoring/input', 'Admin\Monitoring\MonitoringController::input', ['as' => 'admin.monitoring.input']);
    $routes->get('monitoring/input/(:num)', 'Admin\Monitoring\MonitoringController::input/$1', ['as' => 'admin.monitoring.input.user']);
    $routes->post('monitoring/store', 'Admin\Monitoring\MonitoringController::store', ['as' => 'admin.monitoring.store']);
    $routes->get('monitoring/riwayat/(:num)', 'Admin\Monitoring\MonitoringController::riwayat/$1', ['as' => 'admin.monitoring.riwayat']);
    $routes->get('monitoring/input-kunjungan/(:num)', 'Admin\Monitoring\MonitoringController::inputKunjungan/$1', ['as' => 'admin.monitoring.input.kunjungan']);
    $routes->get('monitoring/edit-kunjungan/(:num)/(:num)', 'Admin\Monitoring\MonitoringController::inputKunjungan/$1/$2', ['as' => 'admin.monitoring.edit.kunjungan']);
    $routes->post('monitoring/store-kunjungan/(:num)', 'Admin\Monitoring\MonitoringController::storeKunjungan/$1', ['as' => 'admin.monitoring.store.kunjungan']);
    $routes->post('monitoring/update-kunjungan/(:num)', 'Admin\Monitoring\MonitoringController::updateKunjungan/$1', ['as' => 'admin.monitoring.update.kunjungan']);
    $routes->get('monitoring/edit-master/(:num)', 'Admin\Monitoring\MonitoringController::editMaster/$1', ['as' => 'admin.monitoring.edit.master']);
    $routes->post('monitoring/update-master/(:num)', 'Admin\Monitoring\MonitoringController::updateMaster/$1', ['as' => 'admin.monitoring.update.master']);
    $routes->post('monitoring/delete-kunjungan/(:num)', 'Admin\Monitoring\MonitoringController::deleteKunjungan/$1', ['as' => 'admin.monitoring.delete.kunjungan']);
    $routes->post('monitoring/delete-monitoring/(:num)', 'Admin\Monitoring\MonitoringController::deleteMonitoring/$1', ['as' => 'admin.monitoring.delete.monitoring']);

    // Monitoring Kesehatan — Balita & Anak
    $routes->get('monitoring/balita', 'Admin\Monitoring\MonitoringBalitaController::balita', ['as' => 'admin.monitoring.balita']);
    $routes->get('monitoring/balita/input', 'Admin\Monitoring\MonitoringBalitaController::input', ['as' => 'admin.monitoring.balita.input']);
    $routes->post('monitoring/balita/store', 'Admin\Monitoring\MonitoringBalitaController::store', ['as' => 'admin.monitoring.balita.store']);
    $routes->get('monitoring/balita/riwayat/(:num)', 'Admin\Monitoring\MonitoringBalitaController::riwayat/$1', ['as' => 'admin.monitoring.balita.riwayat']);
    $routes->get('monitoring/balita/input-kunjungan/(:num)', 'Admin\Monitoring\MonitoringBalitaController::inputKunjungan/$1', ['as' => 'admin.monitoring.balita.input.kunjungan']);
    $routes->post('monitoring/balita/store-kunjungan', 'Admin\Monitoring\MonitoringBalitaController::storeKunjungan', ['as' => 'admin.monitoring.balita.store.kunjungan']);
    $routes->get('monitoring/balita/edit-master/(:num)', 'Admin\Monitoring\MonitoringBalitaController::editMaster/$1', ['as' => 'admin.monitoring.balita.edit.master']);
    $routes->post('monitoring/balita/update-master/(:num)', 'Admin\Monitoring\MonitoringBalitaController::updateMaster/$1', ['as' => 'admin.monitoring.balita.update.master']);
    $routes->get('monitoring/balita/edit-kunjungan/(:num)/(:num)', 'Admin\Monitoring\MonitoringBalitaController::editKunjungan/$1/$2', ['as' => 'admin.monitoring.balita.edit.kunjungan']);
    $routes->post('monitoring/balita/update-kunjungan/(:num)', 'Admin\Monitoring\MonitoringBalitaController::updateKunjungan/$1', ['as' => 'admin.monitoring.balita.update.kunjungan']);
    $routes->post('monitoring/balita/delete-monitoring/(:num)', 'Admin\Monitoring\MonitoringBalitaController::deleteMonitoring/$1', ['as' => 'admin.monitoring.balita.delete.monitoring']);
    $routes->post('monitoring/balita/delete-kunjungan/(:num)', 'Admin\Monitoring\MonitoringBalitaController::deleteKunjungan/$1', ['as' => 'admin.monitoring.balita.delete.kunjungan']);

    // Monitoring Kesehatan — Remaja
    $routes->get('monitoring/remaja', 'Admin\Monitoring\MonitoringRemajaController::remaja', ['as' => 'admin.monitoring.remaja']);
    $routes->get('monitoring/remaja/input', 'Admin\Monitoring\MonitoringRemajaController::input', ['as' => 'admin.monitoring.remaja.input']);
    $routes->get('monitoring/remaja/input/(:num)', 'Admin\Monitoring\MonitoringRemajaController::input/$1', ['as' => 'admin.monitoring.remaja.input.user']);
    $routes->post('monitoring/remaja/store', 'Admin\Monitoring\MonitoringRemajaController::store', ['as' => 'admin.monitoring.remaja.store']);
    $routes->get('monitoring/remaja/riwayat/(:num)', 'Admin\Monitoring\MonitoringRemajaController::riwayat/$1', ['as' => 'admin.monitoring.remaja.riwayat']);
    $routes->get('monitoring/remaja/input-kunjungan/(:num)', 'Admin\Monitoring\MonitoringRemajaController::inputKunjungan/$1', ['as' => 'admin.monitoring.remaja.input.kunjungan']);
    $routes->post('monitoring/remaja/store-kunjungan/(:num)', 'Admin\Monitoring\MonitoringRemajaController::storeKunjungan/$1', ['as' => 'admin.monitoring.remaja.store.kunjungan']);
    $routes->get('monitoring/remaja/edit-master/(:num)', 'Admin\Monitoring\MonitoringRemajaController::editMaster/$1', ['as' => 'admin.monitoring.remaja.edit.master']);
    $routes->post('monitoring/remaja/update-master/(:num)', 'Admin\Monitoring\MonitoringRemajaController::updateMaster/$1', ['as' => 'admin.monitoring.remaja.update.master']);
    $routes->get('monitoring/remaja/edit-kunjungan/(:num)/(:num)', 'Admin\Monitoring\MonitoringRemajaController::editKunjungan/$1/$2', ['as' => 'admin.monitoring.remaja.edit.kunjungan']);
    $routes->post('monitoring/remaja/update-kunjungan/(:num)', 'Admin\Monitoring\MonitoringRemajaController::updateKunjungan/$1', ['as' => 'admin.monitoring.remaja.update.kunjungan']);
    $routes->post('monitoring/remaja/delete-monitoring/(:num)', 'Admin\Monitoring\MonitoringRemajaController::deleteMonitoring/$1', ['as' => 'admin.monitoring.remaja.delete.monitoring']);
    $routes->post('monitoring/remaja/delete-kunjungan/(:num)', 'Admin\Monitoring\MonitoringRemajaController::deleteKunjungan/$1', ['as' => 'admin.monitoring.remaja.delete.kunjungan']);

    // Monitoring Kesehatan — Laporan & Ekspor
    $routes->get('monitoring/laporan', 'Admin\Monitoring\LaporanController::index', ['as' => 'admin.monitoring.laporan']);
    $routes->get('monitoring/laporan/export-excel', 'Admin\Monitoring\LaporanController::exportExcel', ['as' => 'admin.monitoring.laporan.export.excel']);
    $routes->get('monitoring/laporan/export-pdf', 'Admin\Monitoring\LaporanController::exportPdf', ['as' => 'admin.monitoring.laporan.export.pdf']);
    $routes->get('monitoring/laporan/export-detail-excel/(:segment)/(:num)', 'Admin\Monitoring\LaporanController::exportDetailExcel/$1/$2', ['as' => 'admin.monitoring.laporan.export.detail.excel']);
    $routes->get('monitoring/laporan/export-detail-pdf/(:segment)/(:num)', 'Admin\Monitoring\LaporanController::exportDetailPdf/$1/$2', ['as' => 'admin.monitoring.laporan.export.detail.pdf']);
});

// =========================================================================
// [5] KELAS ORANG TUA (MINI LMS)
// =========================================================================
$routes->get('kelas-orang-tua', 'KelasOrangTua\PublikController::index', ['as' => 'kelas.ortu.publik']);
$routes->get('kelas-orang-tua/verifikasi/(:alphanum)', 'KelasOrangTua\PublikController::verifikasiSertifikat/$1', ['as' => 'kelas.ortu.verifikasi']);

$routes->group('pengguna/kelas-orang-tua', ['filter' => 'kelas_ortu'], static function ($routes) {
    $routes->get('/', 'KelasOrangTua\PesertaController::index', ['as' => 'pengguna.kelas.ortu']);
    $routes->get('rekap-kuis', 'KelasOrangTua\PesertaController::rekapKuis', ['as' => 'pengguna.kelas.ortu.rekap']);
    $routes->get('pantau-anak', 'KelasOrangTua\PesertaController::pantauAnak', ['as' => 'pengguna.kelas.ortu.pantau']);
    $routes->match(['get', 'post'], 'profil', 'KelasOrangTua\PesertaController::simpanProfil', ['as' => 'pengguna.kelas.ortu.profil']);
    $routes->get('modul/(:num)', 'KelasOrangTua\PesertaController::detailModul/$1');
    $routes->post('materi/buka', 'KelasOrangTua\PesertaController::catatBukaMateri');
    $routes->post('materi/selesai', 'KelasOrangTua\PesertaController::tandaiSelesaiMateri');
    $routes->post('kuis/kirim', 'KelasOrangTua\PesertaController::kirimKuis');
    $routes->get('sertifikat/unduh', 'KelasOrangTua\PesertaController::unduhSertifikat');
    $routes->post('tumbuh-kembang/simpan', 'KelasOrangTua\PemantauanController::simpanTumbuhKembang');
    $routes->post('swamedikasi/simpan', 'KelasOrangTua\PemantauanController::simpanSwamedikasi');
    $routes->post('swamedikasi/kirim-wa/(:num)', 'KelasOrangTua\PemantauanController::buatTautanWa/$1');
    $routes->get('ekspor/(:segment)', 'KelasOrangTua\PemantauanController::ekspor/$1');
});

$routes->group('admin/kelola-kelas', ['filter' => 'admin'], static function ($routes) {
    $routes->get('/', 'KelasOrangTua\Admin\DashboardKelasController::index', ['as' => 'admin.kelola.kelas']);
    $routes->get('ekspor-monitoring', 'KelasOrangTua\Admin\DashboardKelasController::eksporExcel');
    $routes->get('modul', 'KelasOrangTua\Admin\ModulAdminController::index');
    $routes->get('soal/(:num)', 'KelasOrangTua\Admin\SoalAdminController::index/$1');
    $routes->get('peserta', 'KelasOrangTua\Admin\PesertaAdminController::index');
    $routes->post('peserta/simpan', 'KelasOrangTua\Admin\PesertaAdminController::simpan');
    $routes->post('peserta/toggle/(:num)', 'KelasOrangTua\Admin\PesertaAdminController::toggle/$1');
    $routes->post('peserta/reset-jadwal/(:num)', 'KelasOrangTua\Admin\PesertaAdminController::resetJadwal/$1');

    // Khusus SuperAdmin (Kurikulum, Bank Soal CUD, Opsi Formulir, Pengaturan Kelas)
    $routes->group('', ['filter' => 'superadmin'], static function ($routes) {
        $routes->post('modul/simpan', 'KelasOrangTua\Admin\ModulAdminController::simpan');
        $routes->post('modul/ubah/(:num)', 'KelasOrangTua\Admin\ModulAdminController::ubah/$1');
        $routes->post('modul/hapus/(:num)', 'KelasOrangTua\Admin\ModulAdminController::hapus/$1');
        $routes->post('soal/simpan', 'KelasOrangTua\Admin\SoalAdminController::simpan');
        $routes->post('soal/ubah/(:num)', 'KelasOrangTua\Admin\SoalAdminController::ubah/$1');
        $routes->post('soal/hapus/(:num)', 'KelasOrangTua\Admin\SoalAdminController::hapus/$1');
        $routes->get('opsi', 'KelasOrangTua\Admin\OpsiFormulirAdminController::index');
        $routes->post('opsi/simpan', 'KelasOrangTua\Admin\OpsiFormulirAdminController::simpan');
        $routes->post('opsi/ubah/(:num)', 'KelasOrangTua\Admin\OpsiFormulirAdminController::ubah/$1');
        $routes->post('opsi/toggle/(:num)', 'KelasOrangTua\Admin\OpsiFormulirAdminController::toggle/$1');
        $routes->post('opsi/hapus/(:num)', 'KelasOrangTua\Admin\OpsiFormulirAdminController::hapus/$1');
        $routes->match(['get', 'post'], 'pengaturan', 'KelasOrangTua\Admin\PengaturanKelasController::index');
    });
});
