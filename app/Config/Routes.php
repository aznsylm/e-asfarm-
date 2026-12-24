<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::beranda', ['as' => 'beranda']);
$routes->get('/tentang-kami', 'Home::tentangKami', ['as' => 'tentang.kami']);
$routes->get('/kontak', 'Home::kontak', ['as' => 'kontak']);

$routes->get('/layanan', 'Home::layanan', ['as' => 'layanan']);

$routes->get('/tanya-jawab/(:any)', 'Faq\FaqController::index/$1', ['as' => 'tanya.jawab']);


// Custom Auth Routes
$routes->get('login', 'Auth\AuthController::login', ['as' => 'login']);
$routes->post('auth/login', 'Auth\AuthController::attemptLogin', ['as' => 'auth.login']);
$routes->get('logout', 'Auth\AuthController::logout', ['as' => 'logout']);

$routes->group('poster', function($routes) {
    $routes->get('/', 'Poster\Poster::index');
});

$routes->group('modul', function($routes) {
    $routes->get('/', 'Modul\ModulController::publicIndex');
});

// artikel publik (baca artikel)
$routes->group('artikel', function ($routes) {
    $routes->get('/', 'Posts\PostsController::index', ['as' => 'artikel']);
    $routes->get('(:segment)', 'Posts\PostsController::kategori/$1', ['as' => 'artikel.kategori']);
    $routes->get('baca/(:segment)', 'Posts\PostsController::bacaArtikel/$1', ['as' => 'artikel.baca']);
});

// artikel untuk pengguna terdaftar (dengan filter auth)
$routes->group('pengguna', ['filter' => 'auth'], function ($routes) {
    $routes->post('artikel/tambah', 'Users\UsersController::tambahArtikel', ['as' => 'pengguna.artikel.tambah']);
    $routes->post('artikel/ubah/(:num)', 'Users\UsersController::ubahArtikel/$1', ['as' => 'pengguna.artikel.ubah']);
    $routes->post('artikel/hapus/(:num)', 'Users\UsersController::hapusArtikel/$1', ['as' => 'pengguna.artikel.hapus']);
});

// pencarian global
$routes->get('cari', 'Search\SearchController::index', ['as' => 'cari.global']);
$routes->post('cari', 'Search\SearchController::search', ['as' => 'cari.global.post']);

// artikel berdasarkan kategori untuk homepage
$routes->post('artikel-kategori', 'Home::getArtikelByKategori', ['as' => 'artikel.kategori.ajax']);


// dashboard pengguna
$routes->group('pengguna', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'Users\UsersController::dashboard', ['as' => 'pengguna.dashboard']);
    $routes->get('artikel-saya', 'Users\UsersController::artikelSaya', ['as' => 'pengguna.artikel']);
    $routes->get('monitoring', 'Users\UsersController::monitoring', ['as' => 'pengguna.monitoring']);
    $routes->get('monitoring-remaja', 'Users\UsersController::monitoringRemaja', ['as' => 'pengguna.monitoring.remaja']);
    $routes->get('monitoring-balita', 'Users\UsersController::monitoringBalita', ['as' => 'pengguna.monitoring.balita']);
    $routes->get('hubungi-kami', 'Users\UsersController::hubungiKami', ['as' => 'pengguna.hubungi.kami']);
    
    // Export routes (reuse admin export controller)
    $routes->get('monitoring/export-pdf/(:num)', 'Admin\Monitoring\LaporanController::exportDetailPdf/ibu-hamil/$1');
    $routes->get('monitoring/export-excel/(:num)', 'Admin\Monitoring\LaporanController::exportDetailExcel/ibu-hamil/$1');
    $routes->get('monitoring-remaja/export-pdf/(:num)', 'Admin\Monitoring\LaporanController::exportDetailPdf/remaja/$1');
    $routes->get('monitoring-remaja/export-excel/(:num)', 'Admin\Monitoring\LaporanController::exportDetailExcel/remaja/$1');
    $routes->get('monitoring-balita/export-pdf/(:num)', 'Admin\Monitoring\LaporanController::exportDetailPdf/balita/$1');
    $routes->get('monitoring-balita/export-excel/(:num)', 'Admin\Monitoring\LaporanController::exportDetailExcel/balita/$1');
});
// email

// Redirect admin login ke Shield login
$routes->get('/admin/login', function() {
    return redirect()->to('/login')->with('message', 'Silakan login dengan akun admin Anda');
});

// Admin routes dengan filter baru
$routes->group('admin', ['filter' => 'admin'], function ($routes) {
    // Dashboard Baru
    $routes->get('dashboard', 'Admin\Dashboard::index', ['as' => 'admin.dashboard']);
    
    // Kelola Running Text (SuperAdmin Only)
    $routes->get('kelola-running-text', 'SuperAdmin\RunningTextController::index', ['as' => 'admin.kelola.running.text']);
    $routes->post('kelola-running-text/save', 'SuperAdmin\RunningTextController::save', ['as' => 'admin.kelola.running.text.save']);
    
    // Kelola Pengguna & Admin
    $routes->get('kelola-pengguna', 'Admin\Dashboard::kelolaPengguna', ['as' => 'admin.kelola.pengguna']);
    $routes->get('kelola-admin', 'Admin\Dashboard::kelolaAdmin', ['as' => 'admin.kelola.admin']);
    $routes->get('kelola-artikel', 'Admin\Dashboard::kelolaArtikel', ['as' => 'admin.kelola.artikel']);
    $routes->get('kelola-tanya-jawab', 'Admin\Dashboard::kelolaFaq', ['as' => 'admin.kelola.faq']);
    $routes->get('kelola-poster', 'Admin\Dashboard::kelolaPoster', ['as' => 'admin.kelola.poster']);
    $routes->get('kelola-modul', 'Modul\ModulController::index', ['as' => 'admin.kelola.modul']);
    $routes->get('kelola-kategori', 'Admin\Dashboard::kelolaKategori', ['as' => 'admin.kelola.kategori']);
    $routes->get('kelola-padukuhan', 'Admin\PadukuhanController::index', ['as' => 'admin.kelola.padukuhan']);
    
    // Pengguna
    $routes->post('pengguna/tambah', 'Admin\Dashboard::tambahPengguna');
    $routes->post('pengguna/ubah/(:num)', 'Admin\Dashboard::ubahPengguna/$1');
    $routes->post('pengguna/hapus/(:num)', 'Admin\Dashboard::hapusPengguna/$1');
    
    // Artikel
    $routes->post('artikel/tambah', 'Admin\Dashboard::tambahArtikel');
    $routes->post('artikel/ubah/(:num)', 'Admin\Dashboard::ubahArtikel/$1');
    $routes->post('artikel/hapus/(:num)', 'Admin\Dashboard::hapusArtikel/$1');
    $routes->post('artikel/setujui/(:num)', 'Admin\Dashboard::setujuiArtikel/$1');
    $routes->post('artikel/tolak/(:num)', 'Admin\Dashboard::tolakArtikel/$1');
    $routes->post('artikel/update-status/(:num)', 'Admin\Dashboard::updateStatusArtikel/$1');
    
    // FAQ
    $routes->post('faq/tambah', 'Admin\Dashboard::tambahFaq');
    $routes->post('faq/ubah/(:num)', 'Admin\Dashboard::ubahFaq/$1');
    $routes->post('faq/hapus/(:num)', 'Admin\Dashboard::hapusFaq/$1');
    
    // Poster
    $routes->post('poster/tambah', 'Admin\Dashboard::tambahPoster');
    $routes->post('poster/ubah/(:num)', 'Admin\Dashboard::ubahPoster/$1');
    $routes->post('poster/hapus/(:num)', 'Admin\Dashboard::hapusPoster/$1');
    
    // Modul
    $routes->post('modul/tambah', 'Modul\ModulController::tambah');
    $routes->post('modul/ubah/(:num)', 'Modul\ModulController::ubah/$1');
    $routes->post('modul/hapus/(:num)', 'Modul\ModulController::hapus/$1');
    
    // Kategori
    $routes->post('kategori/tambah', 'Admin\Dashboard::tambahKategori');
    $routes->post('kategori/ubah/(:num)', 'Admin\Dashboard::ubahKategori/$1');
    $routes->post('kategori/hapus/(:num)', 'Admin\Dashboard::hapusKategori/$1');
    $routes->get('kategori/get/(:num)', 'Admin\Dashboard::getKategori/$1');
    
    // Padukuhan
    $routes->get('padukuhan', 'Admin\PadukuhanController::index', ['as' => 'admin.padukuhan']);
    $routes->post('padukuhan/store', 'Admin\PadukuhanController::store', ['as' => 'admin.padukuhan.store']);
    $routes->post('padukuhan/update/(:num)', 'Admin\PadukuhanController::update/$1', ['as' => 'admin.padukuhan.update']);
    $routes->post('padukuhan/delete/(:num)', 'Admin\PadukuhanController::delete/$1', ['as' => 'admin.padukuhan.delete']);
    $routes->get('padukuhan/get/(:num)', 'Admin\PadukuhanController::get/$1');

    $routes->get('keluar', function() {
        return redirect()->to('/logout');
    }, ['as' => 'admin.keluar']);

    // user detail
    $routes->get('user-detail/(:num)', 'Admin\UserDetailController::index/$1', ['as' => 'admin.user.detail']);
    $routes->get('user-export-pdf/(:num)', 'Admin\UserDetailController::exportPdf/$1', ['as' => 'admin.user.export.pdf']);
    $routes->get('user-export-excel/(:num)', 'Admin\UserDetailController::exportExcel/$1', ['as' => 'admin.user.export.excel']);
    $routes->get('user-export-all-pdf/(:num)', 'Admin\UserDetailController::exportAllCategoriesPdf/$1', ['as' => 'admin.user.export.all.pdf']);
    $routes->get('user-export-all-excel/(:num)', 'Admin\UserDetailController::exportAllCategoriesExcel/$1', ['as' => 'admin.user.export.all.excel']);
    
    // monitoring kesehatan
    $routes->get('monitoring/dashboard', 'Admin\Monitoring\MonitoringController::dashboard', ['as' => 'admin.monitoring.dashboard']);
    $routes->get('monitoring/ibu-hamil', 'Admin\Monitoring\MonitoringController::ibuHamil', ['as' => 'admin.monitoring.ibu.hamil']);
    $routes->get('monitoring/remaja', 'Admin\Monitoring\MonitoringRemajaController::remaja', ['as' => 'admin.monitoring.remaja']);
    $routes->get('monitoring/input', 'Admin\Monitoring\MonitoringController::input', ['as' => 'admin.monitoring.input']);
    $routes->get('monitoring/input/(:num)', 'Admin\Monitoring\MonitoringController::input/$1', ['as' => 'admin.monitoring.input.user']);
    $routes->post('monitoring/store', 'Admin\Monitoring\MonitoringController::store', ['as' => 'admin.monitoring.store']);
    $routes->get('monitoring/riwayat/(:num)', 'Admin\Monitoring\MonitoringController::riwayat/$1', ['as' => 'admin.monitoring.riwayat']);
    
    // monitoring remaja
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
    $routes->get('monitoring/remaja/delete-monitoring/(:num)', 'Admin\Monitoring\MonitoringRemajaController::deleteMonitoring/$1', ['as' => 'admin.monitoring.remaja.delete.monitoring']);
    $routes->get('monitoring/remaja/delete-kunjungan/(:num)', 'Admin\Monitoring\MonitoringRemajaController::deleteKunjungan/$1', ['as' => 'admin.monitoring.remaja.delete.kunjungan']);
    
    // monitoring balita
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
    $routes->get('monitoring/balita/delete-monitoring/(:num)', 'Admin\Monitoring\MonitoringBalitaController::deleteMonitoring/$1', ['as' => 'admin.monitoring.balita.delete.monitoring']);
    $routes->get('monitoring/balita/delete-kunjungan/(:num)', 'Admin\Monitoring\MonitoringBalitaController::deleteKunjungan/$1', ['as' => 'admin.monitoring.balita.delete.kunjungan']);
    
    // laporan
    $routes->get('monitoring/laporan', 'Admin\Monitoring\LaporanController::index', ['as' => 'admin.monitoring.laporan']);
    $routes->get('monitoring/laporan/export-excel', 'Admin\Monitoring\LaporanController::exportExcel', ['as' => 'admin.monitoring.laporan.export.excel']);
    $routes->get('monitoring/laporan/export-pdf', 'Admin\Monitoring\LaporanController::exportPdf', ['as' => 'admin.monitoring.laporan.export.pdf']);
    $routes->get('monitoring/laporan/export-detail-excel/(:segment)/(:num)', 'Admin\Monitoring\LaporanController::exportDetailExcel/$1/$2', ['as' => 'admin.monitoring.laporan.export.detail.excel']);
    $routes->get('monitoring/laporan/export-detail-pdf/(:segment)/(:num)', 'Admin\Monitoring\LaporanController::exportDetailPdf/$1/$2', ['as' => 'admin.monitoring.laporan.export.detail.pdf']);
    
    // kunjungan rutin
    $routes->get('monitoring/input-kunjungan/(:num)', 'Admin\Monitoring\MonitoringController::inputKunjungan/$1', ['as' => 'admin.monitoring.input.kunjungan']);
    $routes->get('monitoring/edit-kunjungan/(:num)/(:num)', 'Admin\Monitoring\MonitoringController::inputKunjungan/$1/$2', ['as' => 'admin.monitoring.edit.kunjungan']);
    $routes->post('monitoring/store-kunjungan/(:num)', 'Admin\Monitoring\MonitoringController::storeKunjungan/$1', ['as' => 'admin.monitoring.store.kunjungan']);
    $routes->post('monitoring/update-kunjungan/(:num)', 'Admin\Monitoring\MonitoringController::updateKunjungan/$1', ['as' => 'admin.monitoring.update.kunjungan']);
    
    // edit & delete
    $routes->get('monitoring/edit-master/(:num)', 'Admin\Monitoring\MonitoringController::editMaster/$1', ['as' => 'admin.monitoring.edit.master']);
    $routes->post('monitoring/update-master/(:num)', 'Admin\Monitoring\MonitoringController::updateMaster/$1', ['as' => 'admin.monitoring.update.master']);
    $routes->get('monitoring/delete-kunjungan/(:num)', 'Admin\Monitoring\MonitoringController::deleteKunjungan/$1', ['as' => 'admin.monitoring.delete.kunjungan']);
    $routes->get('monitoring/delete-monitoring/(:num)', 'Admin\Monitoring\MonitoringController::deleteMonitoring/$1', ['as' => 'admin.monitoring.delete.monitoring']);

});
