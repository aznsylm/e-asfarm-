<?php
$padId   = (int) ($padukuhanId ?? 0);
$padNama = (string) ($padukuhanNama ?? '');
?>

<?php if ($padId <= 0): ?>
<div class="mz-notice mz-notice-warning">
    <div>
        <strong>Akun belum terhubung ke Padukuhan.</strong> Hubungi SuperAdmin agar akun Anda ditautkan ke wilayah Padukuhan tugas.
    </div>
</div>
<?php else: ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="text-muted small">
        Wilayah aktif: <strong class="text-dark"><?= esc($padNama !== '' ? $padNama : 'Padukuhan #' . $padId) ?></strong>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('admin/monitoring/laporan') ?>" class="btn btn-light btn-sm border">Laporan Bulanan</a>
        <a href="<?= base_url('admin/monitoring/ibu-hamil') ?>" class="btn btn-primary btn-sm">Input Kunjungan</a>
    </div>
</div>
<?php endif; ?>

<!-- Baris 1: 4 KPI Wilayah -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="mz-kpi">
            <div>
                <div class="mz-kpi-label">Pasien Wilayah</div>
                <div class="mz-kpi-value"><?= (int) ($totalPengguna ?? 0) ?></div>
            </div>
            <a href="<?= base_url('admin/kelola-pengguna') ?>" class="mz-kpi-link">Kelola pasien</a>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="mz-kpi">
            <div>
                <div class="mz-kpi-label">Ibu Hamil &amp; Menyusui</div>
                <div class="mz-kpi-value"><?= (int) ($totalIbuHamil ?? 0) ?></div>
            </div>
            <a href="<?= base_url('admin/monitoring/ibu-hamil') ?>" class="mz-kpi-link">Lihat data</a>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="mz-kpi">
            <div>
                <div class="mz-kpi-label">Balita &amp; Remaja</div>
                <div class="mz-kpi-value"><?= (int) ($totalBalita ?? 0) + (int) ($totalRemaja ?? 0) ?></div>
            </div>
            <div class="mz-kpi-meta">
                Balita <?= (int) ($totalBalita ?? 0) ?> · Remaja <?= (int) ($totalRemaja ?? 0) ?>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="mz-kpi">
            <div>
                <div class="mz-kpi-label">Peserta Kelas Ortu</div>
                <div class="mz-kpi-value"><?= (int) ($kotPeserta ?? 0) ?></div>
            </div>
            <a href="<?= base_url('admin/kelola-kelas') ?>" class="mz-kpi-link">
                <?= (int) ($kotLulus ?? 0) ?> lulus sertifikat
            </a>
        </div>
    </div>
</div>

<!-- Baris 2: 2 Kolom Operasional Harian Kader -->
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title">Monitoring Kesehatan Wilayah</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th class="text-end">Terdata</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-semibold">Ibu Hamil &amp; Menyusui</td>
                                <td class="text-end"><?= (int) ($totalIbuHamil ?? 0) ?></td>
                                <td class="text-end"><a href="<?= base_url('admin/monitoring/ibu-hamil') ?>" class="mz-kpi-link">Lihat Data</a></td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Balita &amp; Anak</td>
                                <td class="text-end"><?= (int) ($totalBalita ?? 0) ?></td>
                                <td class="text-end"><a href="<?= base_url('admin/monitoring/balita') ?>" class="mz-kpi-link">Lihat Data</a></td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Remaja</td>
                                <td class="text-end"><?= (int) ($totalRemaja ?? 0) ?></td>
                                <td class="text-end"><a href="<?= base_url('admin/monitoring/remaja') ?>" class="mz-kpi-link">Lihat Data</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title">Artikel Wilayah &amp; Aksi Cepat</h2>
            </div>
            <div class="card-body d-flex flex-column justify-content-between gap-3">
                <div>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span>Total Artikel Wilayah</span>
                        <strong><?= (int) ($totalArtikel ?? 0) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span>Menunggu Persetujuan</span>
                        <?php if ((int) ($pendingArtikel ?? 0) > 0): ?>
                            <span class="mz-badge mz-badge-warning"><?= (int) $pendingArtikel ?> menunggu</span>
                        <?php else: ?>
                            <span class="text-muted small">Tidak ada</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                    <a href="<?= base_url('admin/kelola-pengguna') ?>" class="btn btn-primary btn-sm">Tambah Pasien</a>
                    <a href="<?= base_url('admin/kelola-kelas/peserta') ?>" class="btn btn-outline-primary btn-sm">Peserta Kelas Ortu</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Baris 3: 5 Pasien Terbaru Wilayah (Tanpa Kolom Padukuhan Redundan) -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Pasien Terbaru di Wilayah Anda</h2>
        <a href="<?= base_url('admin/kelola-pengguna') ?>" class="mz-kpi-link">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Pasien</th>
                        <th>Nomor WhatsApp</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentPatients)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada pasien terdaftar di Padukuhan Anda.
                                <a href="<?= base_url('admin/kelola-pengguna') ?>" class="mz-kpi-link ms-1">Tambah Pasien</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentPatients as $p): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($p['full_name'] ?: $p['username']) ?></td>
                            <td><?= esc($p['phone_number'] ?: '-') ?></td>
                            <td>
                                <?php if ((int) ($p['active'] ?? 1) === 1): ?>
                                    <span class="mz-badge mz-badge-success">Aktif</span>
                                <?php else: ?>
                                    <span class="mz-badge mz-badge-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= base_url('admin/user-detail/' . (int) $p['id']) ?>" class="btn btn-light btn-sm border">Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
