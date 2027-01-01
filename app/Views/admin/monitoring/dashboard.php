<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="mz-kpi">
            <div>
                <div class="mz-kpi-label">Kategori 1</div>
                <div class="h5 mb-1">Ibu Hamil &amp; Menyusui</div>
                <p class="text-muted small mb-3">Pemantauan pemeriksaan kehamilan, tekanan darah, LILA, dan suplemen.</p>
            </div>
            <a href="<?= base_url('admin/monitoring/ibu-hamil') ?>" class="btn btn-primary btn-sm">Kelola Data</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mz-kpi">
            <div>
                <div class="mz-kpi-label">Kategori 2</div>
                <div class="h5 mb-1">Balita &amp; Anak</div>
                <p class="text-muted small mb-3">Pemantauan berat badan, tinggi badan, status gizi, dan imunisasi.</p>
            </div>
            <a href="<?= base_url('admin/monitoring/balita') ?>" class="btn btn-primary btn-sm">Kelola Data</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mz-kpi">
            <div>
                <div class="mz-kpi-label">Kategori 3</div>
                <div class="h5 mb-1">Remaja</div>
                <p class="text-muted small mb-3">Pemantauan antropometri, gejala anemia, dan konsumsi TTD.</p>
            </div>
            <a href="<?= base_url('admin/monitoring/remaja') ?>" class="btn btn-primary btn-sm">Kelola Data</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Panduan Ekspor Data</h2>
        <a href="<?= base_url('admin/monitoring/laporan') ?>" class="btn btn-outline-primary btn-sm">Buka Laporan Statistik</a>
    </div>
    <div class="card-body">
        <p class="text-muted small mb-3">
            Sistem menyediakan 3 jenis ekspor dalam format <strong>PDF</strong> (cetak formal hitam-putih) dan <strong>Excel</strong>.
        </p>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="mb-1">1. Ekspor Data Pasien</h6>
                            <p class="text-muted small mb-2">Cetak profil dan riwayat kesehatan lengkap 1 pasien.</p>
                            <ol class="small text-secondary ps-3 mb-3">
                                <li>Buka menu <strong>Kelola Pasien</strong></li>
                                <li>Klik tombol <strong>Detail</strong> pada pasien</li>
                                <li>Pilih <strong>Ekspor PDF</strong> atau <strong>Excel</strong> di kanan atas</li>
                            </ol>
                        </div>
                        <button type="button" class="btn btn-light btn-sm border w-100" data-bs-toggle="modal" data-bs-target="#contohModal1">Lihat Isi File</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="mb-1">2. Ekspor Laporan Bulanan</h6>
                            <p class="text-muted small mb-2">Rekap semua pasien per periode untuk laporan Puskesmas.</p>
                            <ol class="small text-secondary ps-3 mb-3">
                                <li>Buka menu <strong>Laporan Statistik</strong></li>
                                <li>Pilih <strong>Bulan</strong> dan <strong>Tahun</strong>, klik Filter</li>
                                <li>Klik <strong>Ekspor Excel</strong> atau <strong>Ekspor PDF</strong></li>
                            </ol>
                        </div>
                        <button type="button" class="btn btn-light btn-sm border w-100" data-bs-toggle="modal" data-bs-target="#contohModal2">Lihat Isi File</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="mb-1">3. Ekspor Detail per Kategori</h6>
                            <p class="text-muted small mb-2">Cetak riwayat 1 pasien pada kategori tertentu.</p>
                            <ol class="small text-secondary ps-3 mb-3">
                                <li>Buka menu <strong>Laporan Statistik</strong></li>
                                <li>Pilih tab <strong>Ibu Hamil</strong>, <strong>Balita</strong>, atau <strong>Remaja</strong></li>
                                <li>Klik tombol <strong>Excel</strong> atau <strong>PDF</strong> di baris pasien</li>
                            </ol>
                        </div>
                        <button type="button" class="btn btn-light btn-sm border w-100" data-bs-toggle="modal" data-bs-target="#contohModal3">Lihat Isi File</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 1 -->
<div class="modal fade" id="contohModal1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Isi File: Ekspor Data Pasien</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                <p class="text-muted">Berisi identitas lengkap dan riwayat kunjungan per kategori (Ibu Hamil, Balita, Remaja) dalam format cetak formal hitam-putih.</p>
                <ul class="mb-0">
                    <li>Header: Nama sistem, Padukuhan, admin pengelola, dan tanggal cetak</li>
                    <li>Identitas Pasien: Nama lengkap, alamat, dan nomor WhatsApp</li>
                    <li>Riwayat Kunjungan: Detail antropometri, keluhan, pemeriksaan, dan catatan</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Modal 2 -->
<div class="modal fade" id="contohModal2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Isi File: Ekspor Laporan Bulanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                <p class="text-muted">Berisi tabel ringkasan seluruh pasien dari 3 kategori untuk periode yang dipilih.</p>
                <ul class="mb-3">
                    <li>Ibu Hamil: Nama, usia kehamilan, jumlah kunjungan</li>
                    <li>Balita: Nama, usia, jumlah kunjungan</li>
                    <li>Remaja: Nama, usia, jenis kelamin, jumlah kunjungan</li>
                </ul>
                <a href="<?= base_url('admin/monitoring/laporan') ?>" class="btn btn-primary btn-sm">Buka Laporan Statistik</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal 3 -->
<div class="modal fade" id="contohModal3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Isi File: Ekspor Detail per Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                <p class="text-muted">Berisi catatan riwayat lengkap 1 pasien pada kategori yang dipilih dalam format cetak formal hitam-putih.</p>
                <ul class="mb-0">
                    <li>Header: Nama pasien dan kategori monitoring</li>
                    <li>Identitas &amp; riwayat penyakit dasar</li>
                    <li>Daftar seluruh kunjungan beserta parameter pemeriksaan</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
