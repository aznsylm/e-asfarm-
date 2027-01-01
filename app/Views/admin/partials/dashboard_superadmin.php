<?php
$totalMon = (int) ($totalIbuHamil ?? 0) + (int) ($totalBalita ?? 0) + (int) ($totalRemaja ?? 0);
?>

<!-- Baris 1: 4 KPI Utama SuperAdmin -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="mz-kpi">
            <div>
                <div class="mz-kpi-label">Total Pasien</div>
                <div class="mz-kpi-value"><?= (int) ($totalPengguna ?? 0) ?></div>
            </div>
            <?php if ((int) ($unassignedPasien ?? 0) > 0): ?>
                <a href="<?= base_url('admin/kelola-pengguna?padukuhan=none') ?>" class="mz-kpi-link">
                    <?= (int) $unassignedPasien ?> belum pilih Padukuhan
                </a>
            <?php else: ?>
                <a href="<?= base_url('admin/kelola-pengguna') ?>" class="mz-kpi-link">Lihat daftar pasien</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="mz-kpi">
            <div>
                <div class="mz-kpi-label">Monitoring Aktif</div>
                <div class="mz-kpi-value"><?= $totalMon ?></div>
            </div>
            <div class="mz-kpi-meta">
                Hamil <?= (int) ($totalIbuHamil ?? 0) ?> · Balita <?= (int) ($totalBalita ?? 0) ?> · Remaja <?= (int) ($totalRemaja ?? 0) ?>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="mz-kpi">
            <div>
                <div class="mz-kpi-label">Kelas Orang Tua</div>
                <div class="mz-kpi-value"><?= (int) ($kotPeserta ?? 0) ?></div>
            </div>
            <a href="<?= base_url('admin/kelola-kelas') ?>" class="mz-kpi-link">
                <?= (int) ($kotLulus ?? 0) ?> lulus sertifikat
            </a>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="mz-kpi">
            <div>
                <div class="mz-kpi-label">Artikel Menunggu</div>
                <div class="mz-kpi-value"><?= (int) ($pendingArtikel ?? 0) ?></div>
            </div>
            <?php if ((int) ($pendingArtikel ?? 0) > 0): ?>
                <a href="<?= base_url('admin/kelola-artikel') ?>" class="mz-kpi-link">Periksa persetujuan</a>
            <?php else: ?>
                <div class="mz-kpi-meta">Semua artikel sudah ditinjau</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Baris 2: 2 Kolom Operasional -->
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title">Layanan Kesehatan &amp; Wilayah</h2>
                <a href="<?= base_url('admin/monitoring/laporan') ?>" class="btn btn-light btn-sm border">Laporan Statistik</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Layanan</th>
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
                            <tr>
                                <td class="fw-semibold">Wilayah &amp; Pengelola</td>
                                <td class="text-end text-muted small"><?= (int) ($totalPadukuhan ?? 0) ?> Padukuhan · <?= (int) ($totalAdmin ?? 0) ?> Admin</td>
                                <td class="text-end"><a href="<?= base_url('admin/kelola-admin') ?>" class="mz-kpi-link">Kelola Admin</a></td>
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
                <h2 class="card-title">Konten Edukasi Publik</h2>
            </div>
            <div class="card-body d-flex flex-column justify-content-between gap-3">
                <div class="list-group list-group-flush">
                    <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                        <span>Artikel <span class="text-muted small">(<?= (int) ($totalArtikel ?? 0) ?> total)</span></span>
                        <a href="<?= base_url('admin/kelola-artikel') ?>" class="mz-kpi-link">Kelola</a>
                    </div>
                    <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                        <span>Tanya Jawab <span class="text-muted small">(<?= (int) ($totalFaq ?? 0) ?>)</span></span>
                        <a href="<?= base_url('admin/kelola-tanya-jawab') ?>" class="mz-kpi-link">Kelola</a>
                    </div>
                    <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                        <span>Poster <span class="text-muted small">(<?= (int) ($totalPoster ?? 0) ?>)</span></span>
                        <a href="<?= base_url('admin/kelola-poster') ?>" class="mz-kpi-link">Kelola</a>
                    </div>
                    <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center border-bottom-0">
                        <span>Modul Publik <span class="text-muted small">(<?= (int) ($totalModul ?? 0) ?>)</span></span>
                        <a href="<?= base_url('admin/kelola-modul') ?>" class="mz-kpi-link">Kelola</a>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                    <a href="<?= base_url('admin/kelola-pengguna') ?>" class="btn btn-primary btn-sm">Kelola Pasien</a>
                    <a href="<?= base_url('admin/kelola-kelas') ?>" class="btn btn-outline-primary btn-sm">Kelas Orang Tua</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Baris 3: 5 Pasien Terbaru / Belum Pilih Padukuhan -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Pasien Terbaru</h2>
        <a href="<?= base_url('admin/kelola-pengguna') ?>" class="mz-kpi-link">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Pasien</th>
                        <th>Padukuhan</th>
                        <th>Masuk</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentPatients)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada pasien terdaftar.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentPatients as $p): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc($p['full_name'] ?: $p['username']) ?></div>
                                <div class="small text-muted"><?= esc($p['phone_number'] ?: '-') ?></div>
                            </td>
                            <td>
                                <?php if (! empty($p['nama_padukuhan'])): ?>
                                    <?= esc($p['nama_padukuhan']) ?>
                                <?php else: ?>
                                    <span class="mz-badge mz-badge-warning">Belum Memilih</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="mz-badge mz-badge-neutral"><?= ($p['auth_provider'] ?? 'manual') === 'google' ? 'Google' : 'Manual' ?></span>
                            </td>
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
