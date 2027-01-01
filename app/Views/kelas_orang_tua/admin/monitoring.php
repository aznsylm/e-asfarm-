<?= $this->extend('layouts/adminlte_layout') ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('info')): ?>
    <div class="alert alert-info alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?= esc(session()->getFlashdata('info')) ?>
    </div>
<?php endif; ?>

<!-- Statistik Ringkas -->
<div class="row">
    <div class="col-md-4">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= (int) $stats['total_peserta'] ?></h3>
                <p>Total Peserta Kelas</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= (int) $stats['total_lulus'] ?></h3>
                <p>Lulus &amp; Bersertifikat</p>
            </div>
            <div class="icon"><i class="fas fa-award"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3><?= number_format((float) $stats['rata_skor'], 1) ?>%</h3>
                <p>Rata-rata Skor Mini Quiz</p>
            </div>
            <div class="icon"><i class="fas fa-chart-line"></i></div>
        </div>
    </div>
</div>

<!-- Filter & Ekspor -->
<div class="card card-outline card-primary">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-chart-bar mr-2"></i>Rekap Progres Peserta
            <?php if (! $isSuperAdmin): ?>
                <span class="badge badge-info ml-2">Khusus Padukuhan Anda</span>
            <?php endif; ?>
        </h3>
        <div>
            <?php
                $exportQuery = http_build_query(array_filter([
                    'padukuhan_id' => $isSuperAdmin ? $selectedPad : null,
                ]));
                $exportUrl = base_url('admin/kelola-kelas/ekspor-monitoring') . ($exportQuery ? '?' . $exportQuery : '');
            ?>
            <a href="<?= $exportUrl ?>" class="btn btn-sm btn-success">
                <i class="fas fa-file-excel mr-1"></i> Ekspor Excel (4 Sheet)
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="get" action="<?= base_url('admin/kelola-kelas') ?>" class="form-row align-items-end mb-3">
            <?php if ($isSuperAdmin): ?>
                <div class="col-md-4 form-group mb-2">
                    <label class="small font-weight-bold">Filter Padukuhan</label>
                    <select name="padukuhan_id" class="form-control form-control-sm">
                        <option value="">-- Semua Padukuhan --</option>
                        <option value="unassigned" <?= $selectedPad === 'unassigned' ? 'selected' : '' ?>>Belum Memilih Padukuhan</option>
                        <?php foreach ($padukuhanList as $p): ?>
                            <option value="<?= (int) $p['id'] ?>" <?= (string) $selectedPad === (string) $p['id'] ? 'selected' : '' ?>>
                                <?= esc($p['nama_padukuhan']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="col-md-3 form-group mb-2">
                <label class="small font-weight-bold">Status Kelulusan</label>
                <select name="status" class="form-control form-control-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="berjalan" <?= $statusFilter === 'berjalan' ? 'selected' : '' ?>>Sedang Berjalan</option>
                    <option value="lulus" <?= $statusFilter === 'lulus' ? 'selected' : '' ?>>Sudah Lulus &amp; Sertifikat</option>
                </select>
            </div>
            <div class="col-md-3 form-group mb-2">
                <button type="submit" class="btn btn-sm btn-primary mr-1"><i class="fas fa-filter mr-1"></i> Terapkan</button>
                <a href="<?= base_url('admin/kelola-kelas') ?>" class="btn btn-sm btn-default">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Orang Tua</th>
                        <th>No. WA</th>
                        <th>Padukuhan</th>
                        <th>Anak (Usia)</th>
                        <th>Progres Modul</th>
                        <th class="text-center">Rata-rata Skor</th>
                        <th class="text-center">Sertifikat</th>
                        <th class="text-center">Status Akun</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pesertaList)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada peserta Kelas Orang Tua pada filter ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pesertaList as $idx => $p): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td>
                                    <strong><?= esc($p['nama_ortu']) ?></strong>
                                    <small class="d-block text-muted"><?= esc($p['email'] ?? '-') ?></small>
                                </td>
                                <td><?= esc($p['no_wa']) ?></td>
                                <td>
                                    <?php if (! empty($p['nama_padukuhan'])): ?>
                                        <?= esc($p['nama_padukuhan']) ?>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Belum Memilih</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= esc($p['nama_anak']) ?>
                                    <?php if ($p['usia_bulan'] !== null): ?>
                                        <small class="text-muted">(<?= (int) $p['usia_bulan'] ?> bln)</small>
                                    <?php endif; ?>
                                </td>
                                <td style="min-width: 140px;">
                                    <div class="small font-weight-bold"><?= (int) $p['modul_lulus'] ?> / <?= (int) $totalModulAktif ?> Minggu (<?= (int) $p['persen'] ?>%)</div>
                                    <div class="progress progress-xs mt-1">
                                        <div class="progress-bar bg-primary" style="width: <?= (int) $p['persen'] ?>%"></div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?= $p['rata_skor'] !== null ? number_format((float) $p['rata_skor'], 1) . '%' : '-' ?>
                                </td>
                                <td class="text-center">
                                    <?php if (! empty($p['nomor_sertifikat'])): ?>
                                        <span class="badge badge-success"><?= esc($p['nomor_sertifikat']) ?></span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Belum</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= (int) $p['status_aktif'] === 1 ? 'badge-success' : 'badge-danger' ?>">
                                        <?= (int) $p['status_aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
