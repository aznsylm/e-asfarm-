<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/kelas-orang-tua.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fas fa-check-circle mr-1"></i> <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fas fa-exclamation-triangle mr-1"></i> <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<?php if ($padukuhanKosong): ?>
    <div class="alert alert-info alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fas fa-map-marker-alt mr-1"></i>
        Padukuhan Anda belum dipilih.
        <a href="<?= base_url('pengguna/profil') ?>" class="alert-link ml-1">Pilih sekarang di Profil Akun</a> (opsional).
    </div>
<?php endif; ?>

<!-- Banner Profil & Progres Belajar -->
<div class="card kot-profile-banner mb-3">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-3 mb-lg-0">
                <div class="d-flex align-items-center">
                    <div class="kot-avatar mr-3">
                        <?= strtoupper(substr((string) $ortu['nama_ortu'], 0, 2)) ?>
                    </div>
                    <div>
                        <div class="d-flex flex-wrap align-items-center">
                            <h5 class="mb-0 font-weight-bold mr-2"><?= esc($ortu['nama_ortu']) ?></h5>
                            <span class="badge badge-info">Peserta Aktif</span>
                        </div>
                        <div class="text-muted small mt-1">
                            Anak: <strong><?= esc($anak['nama_anak']) ?></strong> (<?= (int) $usiaBulan ?> bulan)
                            <?php if ($padukuhanNama): ?>
                                &bull; <?= esc($padukuhanNama) ?>
                            <?php endif; ?>
                        </div>
                        <div class="mt-2 d-flex flex-wrap" style="gap: 0.4rem;">
                            <a href="<?= base_url('pengguna/kelas-orang-tua/profil') ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-user-edit mr-1"></i> Ubah Profil Peserta &amp; Anak
                            </a>
                            <?php if (! empty($ringkasan['sertifikat'])): ?>
                                <a href="<?= base_url('pengguna/kelas-orang-tua/sertifikat/unduh') ?>" class="btn btn-sm btn-success">
                                    <i class="fas fa-award mr-1"></i> Unduh Sertifikat (PDF)
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-flex flex-wrap justify-content-between small font-weight-bold mb-1">
                    <span>Progres Program <?= (int) $ringkasan['total_modul'] ?> Minggu</span>
                    <span class="text-primary">
                        <?= (int) $ringkasan['modul_lulus'] ?> / <?= (int) $ringkasan['total_modul'] ?> Minggu (<?= (int) $ringkasan['persen_progres'] ?>%)
                    </span>
                </div>
                <div class="progress kot-progress mb-1">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?= (int) $ringkasan['persen_progres'] ?>%"></div>
                </div>
                <div class="d-flex flex-wrap justify-content-between text-muted" style="font-size: 12px; gap: 0.25rem;">
                    <span><i class="fas fa-layer-group mr-1"></i><?= esc($ringkasan['tahap_aktif']) ?></span>
                    <span>Rata-rata Quiz: <strong><?= number_format((float) $ringkasan['rata_rata_skor'], 1) ?>%</strong></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Navigasi 3 Tab Utama -->
<ul class="nav nav-pills kot-tabs mb-3" id="kotMainTabs" role="tablist">
    <li class="nav-item mr-2 mb-2">
        <a class="nav-link active" id="tab-jadwal-link" data-toggle="pill" href="#pane-jadwal" role="tab">
            <i class="fas fa-calendar-week mr-1"></i> Jadwal Belajar (<?= (int) $ringkasan['total_modul'] ?> Minggu)
        </a>
    </li>
    <li class="nav-item mr-2 mb-2">
        <a class="nav-link" id="tab-rekap-link" data-toggle="pill" href="#pane-rekap" role="tab">
            <i class="fas fa-clipboard-check mr-1"></i> Rekap Mini Quiz
        </a>
    </li>
    <li class="nav-item mb-2">
        <a class="nav-link" id="tab-pantau-link" data-toggle="pill" href="#pane-pantau" role="tab">
            <i class="fas fa-child mr-1"></i> Pantau Anak &amp; Rasionalitas Terapi
        </a>
    </li>
</ul>

<div class="tab-content" id="kotMainTabContent">
    <!-- TAB 1: JADWAL BELAJAR 12 MINGGU -->
    <div class="tab-pane fade show active" id="pane-jadwal" role="tabpanel">
        <div class="alert kot-info-strip mb-3">
            <i class="fas fa-info-circle mr-2"></i>
            <strong>Aturan Pembelajaran Bertahap:</strong> Buka dan pelajari setiap materi yang tersedia pada minggu aktif terlebih dahulu agar tombol <em>Tandai Selesai</em> terbuka. Setelah seluruh materi minggu selesai, kerjakan <strong>Mini Quiz</strong> untuk membuka minggu berikutnya secara otomatis.
        </div>

        <?php if (empty($ringkasan['tahap_list'])): ?>
            <div class="card">
                <div class="card-body text-center py-5 text-muted">
                    <i class="fas fa-book-open fa-2x mb-2"></i>
                    <p class="mb-0">Belum ada modul kurikulum yang diaktifkan oleh Admin.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($ringkasan['tahap_list'] as $tahap): ?>
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h5 class="mb-0 font-weight-bold text-primary"><?= esc($tahap['nama_tahap']) ?></h5>
                        <?php if (! empty($tahap['fokus_tahap'])): ?>
                            <small class="text-muted"><?= esc($tahap['fokus_tahap']) ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($tahap['minggu'] as $item): ?>
                                <?php
                                    $m       = $item['modul'];
                                    $terbuka = $item['terbuka'];
                                    $lulus   = $item['kuis']['lulus'];
                                ?>
                                <div class="col-md-6 mb-3">
                                    <div class="kot-week-card h-100 <?= ! $terbuka ? 'is-locked' : ($lulus ? 'is-done' : 'is-active') ?>">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <span class="badge <?= $lulus ? 'badge-success' : ($terbuka ? 'badge-primary' : 'badge-secondary') ?>">
                                                    Minggu <?= (int) $m['nomor_minggu'] ?>
                                                </span>
                                                <?php if (! empty($m['penanda_utama'])): ?>
                                                    <span class="badge badge-warning ml-1"><?= esc($m['keterangan_utama'] ?: 'Materi Utama') ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <?php if ($lulus): ?>
                                                    <span class="text-success small font-weight-bold"><i class="fas fa-check-circle"></i> Lulus (<?= number_format((float) $item['kuis']['skor_terbaik'], 0) ?>%)</span>
                                                <?php elseif ($terbuka): ?>
                                                    <span class="text-primary small font-weight-bold"><i class="fas fa-lock-open"></i> Terbuka</span>
                                                <?php else: ?>
                                                    <span class="text-muted small"><i class="fas fa-lock"></i> Terkunci</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <ul class="list-unstyled small mb-3 kot-materi-list">
                                            <li><i class="fas fa-file-alt text-primary mr-2"></i><strong>Artikel:</strong> <?= esc($m['judul_artikel']) ?></li>
                                            <li><i class="fas fa-image text-info mr-2"></i><strong>Poster:</strong> <?= esc($m['judul_poster']) ?></li>
                                            <li><i class="fas fa-play-circle text-danger mr-2"></i><strong>Video:</strong> <?= esc($m['judul_video']) ?></li>
                                        </ul>

                                        <div class="d-flex flex-wrap justify-content-between align-items-center pt-2 border-top" style="gap: 0.5rem;">
                                            <small class="text-muted">
                                                Materi selesai: <strong><?= (int) $item['materi_selesai'] ?> / <?= (int) $item['materi_total'] ?></strong>
                                                &bull; Kuis: <?= (int) $item['jumlah_soal'] ?> soal (&ge;<?= (int) $item['batas_lulus'] ?>%)
                                            </small>
                                            <?php if ($terbuka): ?>
                                                <button type="button"
                                                        class="btn btn-sm <?= $lulus ? 'btn-outline-success' : 'btn-primary' ?> js-open-modul"
                                                        data-modul-id="<?= (int) $m['id'] ?>">
                                                    <i class="fas <?= $lulus ? 'fa-redo' : 'fa-book-reader' ?> mr-1"></i>
                                                    <?= $lulus ? 'Ulas Materi' : 'Buka & Pelajari' ?>
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-sm btn-secondary" disabled title="Selesaikan & lulus Mini Quiz minggu sebelumnya">
                                                    <i class="fas fa-lock mr-1"></i> Terkunci
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- TAB 2: REKAP MINI QUIZ -->
    <div class="tab-pane fade" id="pane-rekap" role="tabpanel">
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?= (int) $ringkasan['modul_lulus'] ?> / <?= (int) $ringkasan['total_modul'] ?></h3>
                        <p>Mini Quiz Lulus</p>
                    </div>
                    <div class="icon"><i class="fas fa-check-double"></i></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?= number_format((float) $ringkasan['rata_rata_skor'], 1) ?>%</h3>
                        <p>Rata-rata Skor Terbaik</p>
                    </div>
                    <div class="icon"><i class="fas fa-chart-bar"></i></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3 style="font-size: 1.4rem;"><?= ! empty($ringkasan['sertifikat']) ? 'Lulus Program' : 'Sedang Berjalan' ?></h3>
                        <p>Status Program</p>
                    </div>
                    <div class="icon"><i class="fas fa-award"></i></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h3 class="card-title font-weight-bold">Rekapitulasi Hasil Mini Quiz</h3>
                    <div class="small text-muted">Tabel disembunyikan secara default agar halaman ringkas.</div>
                </div>
                <div class="mt-2 mt-md-0">
                    <button type="button" class="btn btn-sm btn-outline-primary mr-1" data-toggle="collapse" data-target="#collapseRekapKuis">
                        <i class="fas fa-eye mr-1"></i> Lihat Rekap (<?= (int) $ringkasan['total_modul'] ?> Minggu)
                    </button>
                    <a href="<?= base_url('pengguna/kelas-orang-tua/ekspor/kuis') ?>" class="btn btn-sm btn-primary">
                        <i class="fas fa-download mr-1"></i> Unduh CSV
                    </a>
                </div>
            </div>
            <div class="collapse" id="collapseRekapKuis">
                <div class="card-body p-0 table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Minggu</th>
                                <th>Tahap</th>
                                <th>Topik Artikel</th>
                                <th class="text-center">Skor Terbaik</th>
                                <th class="text-center">Status</th>
                                <th>Terakhir Dikerjakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ringkasan['tahap_list'] as $t): ?>
                                <?php foreach ($t['minggu'] as $it): ?>
                                    <tr>
                                        <td><strong>Minggu <?= (int) $it['modul']['nomor_minggu'] ?></strong></td>
                                        <td><?= esc($t['nama_tahap']) ?></td>
                                        <td><?= esc($it['modul']['judul_artikel']) ?></td>
                                        <td class="text-center">
                                            <?= $it['kuis']['skor_terbaik'] !== null ? number_format((float) $it['kuis']['skor_terbaik'], 1) . '%' : '-' ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($it['kuis']['lulus']): ?>
                                                <span class="badge badge-success">Lulus</span>
                                            <?php elseif ($it['kuis']['total_percobaan'] > 0): ?>
                                                <span class="badge badge-warning">Belum Lulus</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Belum Dikerjakan</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $it['kuis']['tanggal_terakhir'] ? date('d/m/Y H:i', strtotime($it['kuis']['tanggal_terakhir'])) : '-' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 3: PANTAU ANAK & RASIONALITAS TERAPI -->
    <div class="tab-pane fade" id="pane-pantau" role="tabpanel">
        <!-- Header Aksi Ekspor -->
        <div class="card mb-3">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                <div class="mb-2 mb-md-0">
                    <h5 class="font-weight-bold mb-1 text-primary">Catatan Tumbuh Kembang &amp; Rasionalitas Terapi Anak</h5>
                    <small class="text-muted">Pendamping catatan Posyandu/Buku KIA di rumah untuk <strong><?= esc($anak['nama_anak']) ?></strong> (<?= (int) $usiaBulan ?> bulan).</small>
                </div>
                <div>
                    <a href="<?= base_url('pengguna/kelas-orang-tua/ekspor/anak') ?>" class="btn btn-sm btn-outline-primary mr-1">
                        <i class="fas fa-file-csv mr-1"></i> Unduh Catatan (CSV)
                    </a>
                    <a href="<?= base_url('pengguna/kelas-orang-tua/ekspor/kartu-kontrol') ?>" class="btn btn-sm btn-primary" target="_blank">
                        <i class="fas fa-file-pdf mr-1"></i> Cetak Kartu Kontrol (PDF)
                    </a>
                </div>
            </div>
        </div>

        <!-- Kartu Visual Cek BPOM -->
        <?= view('kelas_orang_tua/peserta/partials/kartu_bpom') ?>

        <!-- 2 Form Berdampingan -->
        <div class="row">
            <div class="col-lg-6 mb-3">
                <?= view('kelas_orang_tua/peserta/partials/form_tumbuh_kembang', [
                    'anak'     => $anak,
                    'opsiForm' => $opsiForm,
                ]) ?>
            </div>
            <div class="col-lg-6 mb-3">
                <?= view('kelas_orang_tua/peserta/partials/form_swamedikasi', [
                    'anak'         => $anak,
                    'opsiForm'     => $opsiForm,
                    'apotekerList' => $apotekerList,
                ]) ?>
            </div>
        </div>

        <!-- Rekap Tumbuh Kembang Bulanan (Default Tertutup) -->
        <div class="card mb-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h3 class="card-title font-weight-bold">
                        Rekap Tumbuh Kembang Bulanan
                        <span class="badge badge-info ml-1" id="tkbCountBadge"><?= count($riwayatTkb) ?> Data</span>
                    </h3>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="collapse" data-target="#collapseRekapTkb">
                    <i class="fas fa-eye mr-1"></i> Lihat Rekap Bulanan
                </button>
            </div>
            <div class="collapse" id="collapseRekapTkb">
                <div class="card-body p-0 table-responsive">
                    <table class="table table-striped table-sm mb-0" id="tabelRekapTkb">
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th>Periode</th>
                                <th>Tgl Ukur</th>
                                <th>Usia</th>
                                <th>BB (kg)</th>
                                <th>TB (cm)</th>
                                <th>LK (cm)</th>
                                <th>ISPA</th>
                                <th>Nafsu Makan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($riwayatTkb)): ?>
                                <tr class="js-empty-row"><td colspan="9" class="text-center text-muted py-3">Belum ada catatan tumbuh kembang.</td></tr>
                            <?php else: ?>
                                <?php foreach ($riwayatTkb as $t): ?>
                                    <tr>
                                        <td><strong><?= esc($t['bulan_pencatatan']) ?></strong></td>
                                        <td><?= esc($t['periode_pencatatan']) ?></td>
                                        <td><?= esc($t['tanggal_pengukuran']) ?></td>
                                        <td><?= (int) $t['usia_saat_ukur_bulan'] ?> bln</td>
                                        <td><?= esc($t['berat_badan_kg']) ?></td>
                                        <td><?= esc($t['tinggi_badan_cm']) ?></td>
                                        <td><?= esc($t['lingkar_kepala_cm'] ?? '-') ?></td>
                                        <td><?= esc($t['frekuensi_ispa']) ?></td>
                                        <td><?= esc($t['kondisi_nafsu_makan']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Rekap Swamedikasi & Cek WA (Default Tertutup) -->
        <div class="card mb-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h3 class="card-title font-weight-bold">
                        Rekap Swamedikasi, Etnomedisin &amp; Cek WA
                        <span class="badge badge-info ml-1" id="swamedikasiCountBadge"><?= count($riwayatSwamedikasi) ?> Data</span>
                    </h3>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="collapse" data-target="#collapseRekapSwamedikasi">
                    <i class="fas fa-eye mr-1"></i> Lihat Rekap Terapi
                </button>
            </div>
            <div class="collapse" id="collapseRekapSwamedikasi">
                <div class="card-body p-0 table-responsive">
                    <table class="table table-striped table-sm mb-0" id="tabelRekapSwamedikasi">
                        <thead>
                            <tr>
                                <th>Tanggal &amp; Jenis</th>
                                <th>Keluhan</th>
                                <th>Obat Kimia &amp; Takar</th>
                                <th>Etnomedisin &amp; Herbal</th>
                                <th>Status WA</th>
                                <th class="text-center">Konsultasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($riwayatSwamedikasi)): ?>
                                <tr class="js-empty-row"><td colspan="6" class="text-center text-muted py-3">Belum ada catatan swamedikasi.</td></tr>
                            <?php else: ?>
                                <?php foreach ($riwayatSwamedikasi as $s): ?>
                                    <?php
                                        $kel = json_decode((string) $s['keluhan_json'], true) ?: [];
                                        if (! empty($s['keluhan_lainnya'])) {
                                            $kel[] = $s['keluhan_lainnya'];
                                        }
                                        $etn = json_decode((string) $s['etnomedisin_json'], true) ?: [];
                                        $hrb = json_decode((string) $s['herbal_json'], true) ?: [];
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?= esc($s['tanggal_pencatatan']) ?></strong><br>
                                            <small class="text-muted"><?= esc($s['jenis_pengisian']) ?></small>
                                        </td>
                                        <td>
                                            <?= esc(implode(', ', $kel)) ?>
                                            <small class="d-block text-muted">Lama: <?= (int) $s['lama_keluhan_hari'] ?> hari</small>
                                        </td>
                                        <td>
                                            <?= esc($s['obat_kimia']) ?>
                                            <small class="d-block text-muted">Takar: <?= esc($s['alat_takar']) ?> | AB: <?= esc($s['status_antibiotik']) ?></small>
                                        </td>
                                        <td>
                                            <small><strong>Etno:</strong> <?= esc(implode(', ', $etn) ?: '-') ?> <?= ! empty($s['etnomedisin_lainnya']) ? '(' . esc($s['etnomedisin_lainnya']) . ')' : '' ?></small><br>
                                            <small><strong>Herbal:</strong> <?= esc(implode(', ', $hrb) ?: '-') ?> <?= ! empty($s['herbal_lainnya']) ? '(' . esc($s['herbal_lainnya']) . ')' : '' ?></small>
                                        </td>
                                        <td>
                                            <?php if (! empty($s['wa_dikirim_pada'])): ?>
                                                <span class="badge badge-success">Terkirim</span>
                                                <small class="d-block text-muted"><?= date('d/m/Y H:i', strtotime($s['wa_dikirim_pada'])) ?></small>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Belum dikirim</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-success js-kirim-wa" data-id="<?= (int) $s['id'] ?>">
                                                <i class="fab fa-whatsapp mr-1"></i> Kirim WA
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ruang Belajar & Mini Quiz -->
<?= view('kelas_orang_tua/peserta/partials/modal_belajar') ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
window.KOT_CONFIG = {
    baseUrl: '<?= rtrim(base_url('pengguna/kelas-orang-tua'), '/') ?>'
};
</script>
<script src="<?= base_url('assets/js/kelas-orang-tua.js') ?>"></script>
<?= $this->endSection() ?>
