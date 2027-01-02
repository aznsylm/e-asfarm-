<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/kelas-orang-tua.css') ?>?v=20270105">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$activeSection = $activeSection ?? 'jadwal';
$totalModul    = (int) ($ringkasan['total_modul'] ?? 12);
$modulLulus    = (int) ($ringkasan['modul_lulus'] ?? 0);
$persenProgres = (int) ($ringkasan['persen_progres'] ?? 0);
$isCompleted   = ($persenProgres >= 100 || ! empty($ringkasan['sertifikat']));

$activeWeekNum = null;
if (! $isCompleted && ! empty($ringkasan['tahap_list'])) {
    foreach ($ringkasan['tahap_list'] as $tScan) {
        foreach ($tScan['minggu'] as $itScan) {
            if (! empty($itScan['terbuka']) && empty($itScan['kuis']['lulus'])) {
                $activeWeekNum = (int) $itScan['modul']['nomor_minggu'];
                break 2;
            }
        }
    }
}
?>

<div class="kot-page-wrap">

<?php if ($padukuhanKosong): ?>
<div class="kot-info-bar is-warning mb-3">
    <div>
        <strong>Padukuhan belum dipilih.</strong> Pilih Padukuhan Anda agar terhubung dengan kader setempat (opsional).
    </div>
    <a href="<?= base_url('pengguna/profil') ?>" class="btn btn-primary btn-sm">Pilih di Profil</a>
</div>
<?php endif; ?>

<!-- ===================================================================== -->
<!-- HALAMAN 1: JADWAL BELAJAR (12 MINGGU)                                 -->
<!-- ===================================================================== -->
<?php if ($activeSection === 'jadwal'): ?>
    <!-- Ringkasan Peserta & Progres Belajar (Kompak & Ramah HP) -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-3">
                        <div class="kot-avatar d-none d-md-flex">
                            <?= esc(strtoupper(substr((string) $ortu['nama_ortu'], 0, 2))) ?>
                        </div>
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <div class="d-flex flex-wrap align-items-center gap-2 min-w-0">
                                    <h5 class="mb-0 text-truncate"><?= esc($ortu['nama_ortu']) ?></h5>
                                    <?php if (! empty($ringkasan['sertifikat'])): ?>
                                        <span class="mz-badge mz-badge-success">Lulus</span>
                                    <?php else: ?>
                                        <span class="mz-badge mz-badge-neutral">Aktif</span>
                                    <?php endif; ?>
                                </div>
                                <a href="<?= base_url('pengguna/kelas-orang-tua/profil') ?>" class="small fw-semibold text-decoration-none flex-shrink-0">
                                    Profil Anak
                                </a>
                            </div>
                            <div class="text-muted small mt-1">
                                Anak: <strong><?= esc($anak['nama_anak']) ?></strong> (<?= (int) $usiaBulan ?> bln)
                                <?php if ($padukuhanNama): ?>
                                    <span class="d-none d-md-inline"> · <?= esc($padukuhanNama) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Progres <?= $modulLulus ?>/<?= $totalModul ?> Minggu (<?= $persenProgres ?>%)</span>
                        <span class="text-muted">Rata-rata <strong class="text-dark"><?= number_format((float) $ringkasan['rata_rata_skor'], 1) ?>%</strong></span>
                    </div>
                    <div class="progress mb-2" style="height: 8px; border-radius: 99px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $persenProgres ?>%"></div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span class="small text-muted d-none d-md-inline"><?= esc($ringkasan['tahap_aktif']) ?></span>
                        <?php if (! empty($ringkasan['sertifikat'])): ?>
                            <a href="<?= base_url('pengguna/kelas-orang-tua/sertifikat/unduh') ?>" class="btn btn-primary btn-sm w-100 w-md-auto">
                                Unduh Sertifikat (PDF)
                            </a>
                        <?php elseif ($activeWeekNum !== null): ?>
                            <button type="button" class="btn btn-primary btn-sm w-100 w-md-auto" id="kotJumpActiveBtn">
                                Lanjut Minggu <?= (int) $activeWeekNum ?>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (! $isCompleted): ?>
        <?php if (! empty($ringkasan['batas_harian_tercapai'])): ?>
        <div class="kot-info-bar is-warning mb-3">
            <div>
                <strong>Target Harian Tercapai:</strong> Anda sudah menyelesaikan <?= (int) ($ringkasan['lulus_hari_ini'] ?? 2) ?> modul hari ini. Lanjutkan modul berikutnya besok agar materi lebih mudah dipahami.
            </div>
        </div>
        <?php else: ?>
        <div class="kot-info-bar mb-3">
            <div>
                <strong>Cara Belajar:</strong> Buka materi di minggu aktif, klik <em>Tandai Selesai</em>, lalu kerjakan kuis singkat untuk membuka minggu berikutnya (maks. <?= (int) ($ringkasan['maks_lulus_harian'] ?? 2) ?> modul lulus/hari).
            </div>
        </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (empty($ringkasan['tahap_list'])): ?>
        <div class="card">
            <div class="card-body text-center py-5 text-muted">
                Belum ada materi yang tersedia saat ini.
            </div>
        </div>
    <?php else: ?>
        <?php
            // Cari tahap yang memiliki minggu aktif agar hanya 1 tahap terbuka secara default
            $activeStageIdx = 0;
            if (! $isCompleted) {
                foreach ($ringkasan['tahap_list'] as $idxCheck => $tCheck) {
                    foreach ($tCheck['minggu'] as $itCheck) {
                        if (! empty($itCheck['terbuka']) && empty($itCheck['kuis']['lulus'])) {
                            $activeStageIdx = $idxCheck;
                            break 2;
                        }
                    }
                }
            }
        ?>
        <?php foreach ($ringkasan['tahap_list'] as $stageIdx => $tahap): ?>
            <?php
                $stageTotal     = count($tahap['minggu']);
                $stageLulus     = 0;
                $stageHasActive = false;
                foreach ($tahap['minggu'] as $itCheck) {
                    if (! empty($itCheck['kuis']['lulus'])) {
                        $stageLulus++;
                    } elseif (! empty($itCheck['terbuka'])) {
                        $stageHasActive = true;
                    }
                }
                $stageDone  = ($stageTotal > 0 && $stageLulus >= $stageTotal);
                $collapseId = 'kotStageCollapse' . ($stageIdx + 1);
                $isExpanded = ($stageIdx === $activeStageIdx);
            ?>
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-start gap-2 flex-nowrap">
                    <div class="min-w-0">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <h2 class="card-title mb-0"><?= esc($tahap['nama_tahap']) ?></h2>
                            <?php if ($stageDone): ?>
                                <span class="mz-badge mz-badge-success">Selesai (<?= $stageLulus ?>/<?= $stageTotal ?>)</span>
                            <?php elseif ($stageHasActive): ?>
                                <span class="mz-badge mz-badge-neutral">Aktif (<?= $stageLulus ?>/<?= $stageTotal ?>)</span>
                            <?php else: ?>
                                <span class="mz-badge mz-badge-neutral"><?= $stageLulus ?>/<?= $stageTotal ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if (! empty($tahap['fokus_tahap'])): ?>
                            <div class="small text-muted mt-1"><?= esc($tahap['fokus_tahap']) ?></div>
                        <?php endif; ?>
                    </div>
                    <button type="button"
                            class="btn btn-light btn-sm border flex-shrink-0"
                            data-bs-toggle="collapse"
                            data-bs-target="#<?= $collapseId ?>"
                            aria-expanded="<?= $isExpanded ? 'true' : 'false' ?>"
                            aria-controls="<?= $collapseId ?>">
                        <?= $isExpanded ? 'Ringkas' : 'Lihat' ?>
                    </button>
                </div>
                <div id="<?= $collapseId ?>" class="collapse <?= $isExpanded ? 'show' : '' ?>">
                    <div class="card-body">
                        <div class="row g-3">
                            <?php foreach ($tahap['minggu'] as $item): ?>
                                <?php
                                    $m           = $item['modul'];
                                    $terbuka     = $item['terbuka'];
                                    $lulus       = $item['kuis']['lulus'];
                                    $isActiveNow = (! $isCompleted && $activeWeekNum !== null && (int) $m['nomor_minggu'] === $activeWeekNum);
                                ?>
                                <div class="col-md-6" <?= $isActiveNow ? 'id="kotActiveWeek" style="scroll-margin-top: 84px;"' : '' ?>>
                                    <div class="kot-week-card h-100 <?= ! $terbuka ? 'is-locked' : ($lulus ? 'is-done' : 'is-active') ?>">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                            <div class="d-flex flex-wrap gap-1">
                                                <span class="mz-badge <?= $lulus ? 'mz-badge-success' : 'mz-badge-neutral' ?>">
                                                    Minggu <?= (int) $m['nomor_minggu'] ?>
                                                </span>
                                                <?php if ($isActiveNow): ?>
                                                    <span class="mz-badge mz-badge-warning">Aktif Sekarang</span>
                                                <?php elseif (! empty($m['penanda_utama'])): ?>
                                                    <span class="mz-badge mz-badge-warning"><?= esc($m['keterangan_utama'] ?: 'Utama') ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="small fw-semibold text-nowrap">
                                                <?php if ($lulus): ?>
                                                    <span class="text-success">Lulus (<?= number_format((float) $item['kuis']['skor_terbaik'], 0) ?>%)</span>
                                                <?php elseif ($terbuka): ?>
                                                    <span class="text-primary">Siap Dipelajari</span>
                                                <?php else: ?>
                                                    <span class="text-muted">Terkunci</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <ul class="list-unstyled small text-secondary mb-3 kot-materi-list">
                                            <li class="mb-1"><strong class="text-dark">Bacaan:</strong> <?= esc($m['judul_artikel']) ?></li>
                                            <li class="mb-1"><strong class="text-dark">Poster:</strong> <?= esc($m['judul_poster']) ?></li>
                                            <li><strong class="text-dark">Video:</strong> <?= esc($m['judul_video']) ?></li>
                                        </ul>

                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top">
                                            <small class="text-muted">
                                                Materi <?= (int) $item['materi_selesai'] ?>/<?= (int) $item['materi_total'] ?> · Kuis <?= (int) $item['jumlah_soal'] ?> soal
                                            </small>
                                            <?php if ($terbuka): ?>
                                                <button type="button"
                                                        class="btn btn-sm <?= $lulus ? 'btn-outline-primary' : 'btn-primary' ?> js-open-modul"
                                                        data-modul-id="<?= (int) $m['id'] ?>">
                                                    <?= $lulus ? 'Ulas Kembali' : 'Buka Materi' ?>
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-light btn-sm border text-muted" disabled>Terkunci</button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

<!-- ===================================================================== -->
<!-- HALAMAN 2: REKAP KUIS                                                 -->
<!-- ===================================================================== -->
<?php elseif ($activeSection === 'rekap'): ?>
    <!-- Strip Identitas Anak Ringkas (Tanpa Duplikasi Progres) -->
    <div class="kot-child-strip mb-3">
        <div class="small">
            <strong><?= esc($ortu['nama_ortu']) ?></strong> · Anak: <strong><?= esc($anak['nama_anak']) ?></strong> (<?= (int) $usiaBulan ?> bln)
        </div>
        <div class="d-flex align-items-center gap-2">
            <?php if (! empty($ringkasan['sertifikat'])): ?>
                <a href="<?= base_url('pengguna/kelas-orang-tua/sertifikat/unduh') ?>" class="btn btn-primary btn-sm">Unduh Sertifikat (PDF)</a>
            <?php else: ?>
                <a href="<?= base_url('pengguna/kelas-orang-tua') ?>" class="btn btn-primary btn-sm">Lanjut Belajar</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6">
            <div class="mz-kpi">
                <div class="mz-kpi-label">Kuis Lulus</div>
                <div class="mz-kpi-value"><?= $modulLulus ?> / <?= $totalModul ?></div>
                <div class="mz-kpi-meta">Minggu dinyatakan lulus</div>
            </div>
        </div>
        <div class="col-6">
            <div class="mz-kpi">
                <div class="mz-kpi-label">Rata-rata Nilai</div>
                <div class="mz-kpi-value"><?= number_format((float) $ringkasan['rata_rata_skor'], 1) ?>%</div>
                <div class="mz-kpi-meta">Dari nilai terbaik tiap minggu</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="card-title mb-0">Daftar Nilai Kuis Mingguan</h2>
            <button type="button" class="btn btn-primary btn-sm" id="btnUnduhGambarRekap">Unduh Gambar (PNG)</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Minggu</th>
                            <th>Topik Bacaan</th>
                            <th class="text-center">Nilai</th>
                            <th class="text-center">Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ringkasan['tahap_list'] as $t): ?>
                            <?php foreach ($t['minggu'] as $it): ?>
                                <tr>
                                    <td class="text-nowrap fw-semibold">Minggu <?= (int) $it['modul']['nomor_minggu'] ?></td>
                                    <td>
                                        <div><?= esc($it['modul']['judul_artikel']) ?></div>
                                        <div class="small text-muted"><?= esc($t['nama_tahap']) ?></div>
                                    </td>
                                    <td class="text-center fw-semibold">
                                        <?= $it['kuis']['skor_terbaik'] !== null ? number_format((float) $it['kuis']['skor_terbaik'], 1) . '%' : '-' ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($it['kuis']['lulus']): ?>
                                            <span class="mz-badge mz-badge-success">Lulus</span>
                                        <?php elseif ($it['kuis']['total_percobaan'] > 0): ?>
                                            <span class="mz-badge mz-badge-warning">Belum Lulus</span>
                                        <?php else: ?>
                                            <span class="mz-badge mz-badge-neutral">Belum</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-nowrap small text-muted">
                                        <?= $it['kuis']['tanggal_terakhir'] ? date('d/m/Y', strtotime($it['kuis']['tanggal_terakhir'])) : '-' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<!-- ===================================================================== -->
<!-- HALAMAN 3: PANTAU ANAK & OBAT (SUB-TAB 2 PANEL ANTI-SCROLL PANJANG)   -->
<!-- ===================================================================== -->
<?php else: ?>
    <!-- Strip Identitas Anak & Aksi Ekspor -->
    <div class="kot-child-strip mb-3">
        <div class="small">
            Anak: <strong><?= esc($anak['nama_anak']) ?></strong> (<?= (int) $usiaBulan ?> bln) ·
            <a href="<?= base_url('pengguna/kelas-orang-tua/profil') ?>" class="text-decoration-none fw-semibold">Ubah Profil</a>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= base_url('pengguna/kelas-orang-tua/ekspor/anak') ?>" class="btn btn-light btn-sm border">Unduh CSV</a>
            <a href="<?= base_url('pengguna/kelas-orang-tua/ekspor/kartu-kontrol') ?>" class="btn btn-primary btn-sm" target="_blank">Cetak Kartu Kontrol (PDF)</a>
        </div>
    </div>

    <!-- Sub-Tab 2 Panel: Tumbuh Kembang vs Obat & Herbal -->
    <ul class="nav kot-subtabs mb-3" id="kotPantauTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active w-100" id="tab-tkb-btn" data-bs-toggle="tab" data-bs-target="#subpaneTkb" type="button" role="tab" aria-controls="subpaneTkb" aria-selected="true">
                Tumbuh Kembang
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link w-100" id="tab-obat-btn" data-bs-toggle="tab" data-bs-target="#subpaneObat" type="button" role="tab" aria-controls="subpaneObat" aria-selected="false">
                Obat &amp; Herbal
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- PANEL 1: TUMBUH KEMBANG BULANAN -->
        <div class="tab-pane fade show active" id="subpaneTkb" role="tabpanel" aria-labelledby="tab-tkb-btn">
            <div class="mb-3">
                <?= view('kelas_orang_tua/peserta/partials/form_tumbuh_kembang', [
                    'anak'     => $anak,
                    'opsiForm' => $opsiForm,
                ]) ?>
            </div>

            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center gap-2">
                    <h2 class="card-title mb-0">
                        Riwayat Tumbuh Kembang
                        <span class="mz-badge mz-badge-neutral ms-1" id="tkbCountBadge"><?= count($riwayatTkb) ?> Catatan</span>
                    </h2>
                    <button type="button" class="btn btn-light btn-sm border flex-shrink-0" data-bs-toggle="collapse" data-bs-target="#collapseRekapTkb">
                        Lihat Riwayat
                    </button>
                </div>
                <div class="collapse" id="collapseRekapTkb">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="tabelRekapTkb">
                                <thead>
                                    <tr>
                                        <th>Bulan</th>
                                        <th>Tanggal</th>
                                        <th>Usia</th>
                                        <th>BB (kg)</th>
                                        <th>TB (cm)</th>
                                        <th>LK (cm)</th>
                                        <th>Batuk/Pilek</th>
                                        <th>Nafsu Makan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($riwayatTkb)): ?>
                                        <tr class="js-empty-row"><td colspan="8" class="text-center text-muted py-4">Belum ada catatan tumbuh kembang.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($riwayatTkb as $t): ?>
                                            <tr>
                                                <td class="fw-semibold text-nowrap"><?= esc($t['bulan_pencatatan']) ?></td>
                                                <td class="text-nowrap"><?= esc($t['tanggal_pengukuran']) ?></td>
                                                <td class="text-nowrap"><?= (int) $t['usia_saat_ukur_bulan'] ?> bln</td>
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
            </div>
        </div>

        <!-- PANEL 2: CATATAN OBAT, HERBAL & BPOM -->
        <div class="tab-pane fade" id="subpaneObat" role="tabpanel" aria-labelledby="tab-obat-btn">
            <!-- Panduan Singkat Cek BPOM (Solid Flat, Collapsible di Mobile) -->
            <?= view('kelas_orang_tua/peserta/partials/kartu_bpom') ?>

            <div class="mb-3">
                <?= view('kelas_orang_tua/peserta/partials/form_swamedikasi', [
                    'anak'         => $anak,
                    'opsiForm'     => $opsiForm,
                    'apotekerList' => $apotekerList,
                ]) ?>
            </div>

            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center gap-2">
                    <h2 class="card-title mb-0">
                        Riwayat Obat &amp; Konsultasi WA
                        <span class="mz-badge mz-badge-neutral ms-1" id="swamedikasiCountBadge"><?= count($riwayatSwamedikasi) ?> Catatan</span>
                    </h2>
                    <button type="button" class="btn btn-light btn-sm border flex-shrink-0" data-bs-toggle="collapse" data-bs-target="#collapseRekapSwamedikasi">
                        Lihat Riwayat
                    </button>
                </div>
                <div class="collapse" id="collapseRekapSwamedikasi">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="tabelRekapSwamedikasi">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Keluhan</th>
                                        <th>Obat &amp; Takaran</th>
                                        <th>Herbal / Tradisional</th>
                                        <th>Status WA</th>
                                        <th class="text-end">Konsultasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($riwayatSwamedikasi)): ?>
                                        <tr class="js-empty-row"><td colspan="6" class="text-center text-muted py-4">Belum ada catatan obat di rumah.</td></tr>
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
                                                <td class="text-nowrap">
                                                    <div class="fw-semibold"><?= esc($s['tanggal_pencatatan']) ?></div>
                                                    <div class="small text-muted"><?= esc($s['jenis_pengisian']) ?></div>
                                                </td>
                                                <td class="small">
                                                    <?= esc(implode(', ', $kel)) ?>
                                                    <div class="text-muted">Lama: <?= (int) $s['lama_keluhan_hari'] ?> hari</div>
                                                </td>
                                                <td class="small">
                                                    <?= esc($s['obat_kimia']) ?>
                                                    <div class="text-muted">Takaran: <?= esc($s['alat_takar']) ?></div>
                                                </td>
                                                <td class="small">
                                                    <div><?= esc(implode(', ', $etn) ?: '-') ?></div>
                                                    <div class="text-muted"><?= esc(implode(', ', $hrb) ?: '-') ?></div>
                                                </td>
                                                <td>
                                                    <?php if (! empty($s['wa_dikirim_pada'])): ?>
                                                        <span class="mz-badge mz-badge-success">Terkirim</span>
                                                    <?php else: ?>
                                                        <span class="mz-badge mz-badge-neutral">Belum</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end text-nowrap">
                                                    <button type="button" class="btn btn-outline-success btn-sm js-kirim-wa" data-id="<?= (int) $s['id'] ?>">
                                                        Kirim WA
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
    </div>
<?php endif; ?>

</div><!-- /.kot-page-wrap -->

<!-- Modal Ruang Belajar & Mini Quiz -->
<?php if ($activeSection === 'jadwal'): ?>
    <?= view('kelas_orang_tua/peserta/partials/modal_belajar') ?>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php
$rekapItemsPayload = [];
if ($activeSection === 'rekap' && ! empty($ringkasan['tahap_list'])) {
    foreach ($ringkasan['tahap_list'] as $tRec) {
        foreach ($tRec['minggu'] as $itRec) {
            $rekapItemsPayload[] = [
                'minggu' => (int) $itRec['modul']['nomor_minggu'],
                'topik'  => (string) $itRec['modul']['judul_artikel'],
                'skor'   => $itRec['kuis']['skor_terbaik'] !== null ? round((float) $itRec['kuis']['skor_terbaik'], 1) : null,
                'status' => $itRec['kuis']['lulus'] ? 'Lulus' : ($itRec['kuis']['total_percobaan'] > 0 ? 'Belum Lulus' : 'Belum'),
                'tgl'    => $itRec['kuis']['tanggal_terakhir'] ? date('d/m/Y', strtotime($itRec['kuis']['tanggal_terakhir'])) : '-',
            ];
        }
    }
}
$rekapCanvasPayload = [
    'nama_ortu'      => (string) ($ortu['nama_ortu'] ?? ''),
    'nama_anak'      => (string) ($anak['nama_anak'] ?? ''),
    'usia_bulan'     => (int) ($usiaBulan ?? 0),
    'padukuhan'      => (string) ($padukuhanNama ?: 'Belum dipilih'),
    'modul_lulus'    => $modulLulus,
    'total_modul'    => $totalModul,
    'persen_progres' => $persenProgres,
    'rata_rata_skor' => round((float) ($ringkasan['rata_rata_skor'] ?? 0), 1),
    'status_kelas'   => $isCompleted ? 'Selesai & Lulus' : 'Sedang Berjalan',
    'tanggal_unduh'  => date('d/m/Y H:i') . ' WIB',
    'logo_url'       => base_url('assets/images/logos/E-Asfarm-Logo.png'),
    'items'          => $rekapItemsPayload,
];
?>
<script>
window.KOT_CONFIG = {
    baseUrl: '<?= rtrim(base_url('pengguna/kelas-orang-tua'), '/') ?>'
};
<?php if ($activeSection === 'rekap'): ?>
window.KOT_REKAP_DATA = <?= json_encode($rekapCanvasPayload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
<?php endif; ?>

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-bs-target^="#kotStageCollapse"]').forEach(function (btn) {
        var targetSel = btn.getAttribute('data-bs-target');
        var targetEl  = targetSel ? document.querySelector(targetSel) : null;
        if (!targetEl) return;
        targetEl.addEventListener('shown.bs.collapse', function () { btn.textContent = 'Ringkas'; });
        targetEl.addEventListener('hidden.bs.collapse', function () { btn.textContent = 'Lihat'; });
    });

    ['#collapseRekapTkb', '#collapseRekapSwamedikasi'].forEach(function (sel) {
        var targetEl = document.querySelector(sel);
        var btn      = document.querySelector('[data-bs-target="' + sel + '"]');
        if (!targetEl || !btn) return;
        targetEl.addEventListener('shown.bs.collapse', function () { btn.textContent = 'Sembunyikan'; });
        targetEl.addEventListener('hidden.bs.collapse', function () { btn.textContent = 'Lihat Riwayat'; });
    });

    var activeCard = document.getElementById('kotActiveWeek');
    var jumpBtn    = document.getElementById('kotJumpActiveBtn');
    var scrollToActive = function () {
        if (!activeCard) return;
        activeCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
    };

    if (jumpBtn) {
        jumpBtn.addEventListener('click', scrollToActive);
    }

    <?php if ($activeSection === 'jadwal' && ! $isCompleted): ?>
    if (activeCard) {
        setTimeout(scrollToActive, 220);
    }
    <?php endif; ?>
});
</script>
<script src="<?= base_url('assets/js/kelas-orang-tua.js') ?>?v=20270105"></script>
<?= $this->endSection() ?>
