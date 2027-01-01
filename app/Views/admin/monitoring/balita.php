<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<?php $isSuperAdmin = session()->get('role') === 'superadmin'; ?>

<?php if (! empty($alertCount) && $alertCount > 0): ?>
<div class="mz-notice mz-notice-warning">
    <div>
        <strong>Perhatian Kesehatan:</strong> Ditemukan <?= (int) $alertCount ?> kondisi Balita yang perlu dipantau.
    </div>
    <button type="button" class="btn btn-light btn-sm border" data-bs-toggle="modal" data-bs-target="#alertModal">Lihat Detail</button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Data Monitoring Balita &amp; Anak</h2>
        <a href="<?= base_url('admin/monitoring/balita/input') ?>" class="btn btn-primary btn-sm">Tambah Data</a>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <form method="GET" action="<?= base_url('admin/monitoring/balita') ?>" class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" name="search" data-live-search class="form-control form-control-sm" style="max-width: 340px;" placeholder="Ketik nama anak atau username..." value="<?= esc($search ?? '') ?>">
                <?php if (! empty($search)): ?>
                    <a href="<?= base_url('admin/monitoring/balita') ?>" class="btn btn-light btn-sm border">Reset</a>
                <?php endif; ?>
            </form>
        </div>
        <?php if (empty($dataBalita)): ?>
            <div class="text-center py-5">
                <p class="text-muted mb-3">
                    <?= ! empty($search) ? 'Tidak ditemukan data monitoring untuk pencarian "' . esc($search) . '".' : 'Belum ada data monitoring Balita & Anak.' ?>
                </p>
                <?php if (! empty($search)): ?>
                    <a href="<?= base_url('admin/monitoring/balita') ?>" class="btn btn-light btn-sm border">Reset Pencarian</a>
                <?php else: ?>
                    <a href="<?= base_url('admin/monitoring/balita/input') ?>" class="btn btn-primary btn-sm">Tambah Data Pertama</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 48px;">No</th>
                            <th>Nama Anak</th>
                            <th>Tanggal Lahir</th>
                            <?php if ($isSuperAdmin): ?><th>Padukuhan</th><?php endif; ?>
                            <th>Usia</th>
                            <th>Kunjungan Terakhir</th>
                            <th class="text-end" style="min-width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1 + (10 * (max(1, (int) ($_GET['page'] ?? 1)) - 1));
                        foreach ($dataBalita as $m):
                            $kunjunganModel = new \App\Models\MonitoringBalita\KunjunganBalitaModel();
                            $lastKunjungan  = $kunjunganModel->where('monitoring_balita_id', $m['id'])->orderBy('tanggal_kunjungan', 'DESC')->first();
                            $usia = '-';
                            if (isset($m['tanggal_lahir'])) {
                                $tglLahir = new DateTime($m['tanggal_lahir']);
                                $diff     = (new DateTime())->diff($tglLahir);
                                $usia     = $diff->y . ' thn ' . $diff->m . ' bln';
                            }
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-semibold"><?= esc($m['nama_anak'] ?? '-') ?></td>
                            <td><?= isset($m['tanggal_lahir']) ? date('d/m/Y', strtotime($m['tanggal_lahir'])) : '-' ?></td>
                            <?php if ($isSuperAdmin): ?><td><?= esc($m['nama_padukuhan'] ?? '-') ?></td><?php endif; ?>
                            <td><?= esc($usia) ?></td>
                            <td><?= $lastKunjungan ? date('d/m/Y', strtotime($lastKunjungan['tanggal_kunjungan'])) : '-' ?></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= base_url('admin/monitoring/balita/riwayat/' . (int) $m['id']) ?>" class="btn btn-light btn-sm border" title="Lihat Riwayat" aria-label="Lihat Riwayat"><i class="bi bi-eye"></i></a>
                                <a href="<?= base_url('admin/monitoring/balita/input-kunjungan/' . (int) $m['id']) ?>" class="btn btn-light btn-sm border text-primary" title="Tambah Kunjungan" aria-label="Tambah Kunjungan"><i class="bi bi-plus-lg"></i></a>
                                <form action="<?= base_url('admin/monitoring/balita/delete-monitoring/' . (int) $m['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus semua data monitoring balita ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-light btn-sm border text-danger" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <?php if(!empty($dataBalita)): ?>
    <div class="card-footer">
        <?= $pager->links() ?>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Alert Detail -->
<div class="modal fade" id="alertModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Perhatian Kesehatan — Balita &amp; Anak</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <strong>Kriteria Alert:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Imunisasi Belum Lengkap</li>
                        <li>Berat Badan Kurang: <10 kg</li>
                        <li>Tidak Dapat Vitamin A</li>
                        <li>Keluhan Serius: Demam atau Diare</li>
                    </ul>
                </div>

                <?php if(!empty($alertData['imunisasi'])): ?>
                <h6 class="mt-3">Imunisasi Belum Lengkap (<?= count($alertData['imunisasi']) ?>)</h6>
                <div class="table-responsive"><table class="table table-sm table-bordered">
                    <thead><tr><th>No</th><th>Nama Anak</th><th>Padukuhan</th><th>No HP/WA Wali</th><th>Status</th><th>Tgl Kunjungan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; foreach($alertData['imunisasi'] as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['padukuhan'] ?? '-') ?></td>
                            <td><a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $item['hp'])) ?>" target="_blank" rel="noopener noreferrer" class="text-success"><?= esc($item['hp']) ?></a></td>
                            <td><?= esc($item['detail']) ?></td>
                            <td><?= isset($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
                            <td><a href="<?= base_url('admin/monitoring/balita/riwayat/'.$item['monitoring_id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail"><i class="bi bi-eye"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php endif; ?>

                <?php if(!empty($alertData['bb_kurang'])): ?>
                <h6 class="mt-3">Berat Badan Kurang (<?= count($alertData['bb_kurang']) ?>)</h6>
                <div class="table-responsive"><table class="table table-sm table-bordered">
                    <thead><tr><th>No</th><th>Nama Anak</th><th>Padukuhan</th><th>No HP/WA Wali</th><th>Berat Badan</th><th>Tgl Kunjungan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; foreach($alertData['bb_kurang'] as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['padukuhan'] ?? '-') ?></td>
                            <td><a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $item['hp'])) ?>" target="_blank" rel="noopener noreferrer" class="text-success"><?= esc($item['hp']) ?></a></td>
                            <td><?= esc($item['detail']) ?></td>
                            <td><?= isset($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
                            <td><a href="<?= base_url('admin/monitoring/balita/riwayat/'.$item['monitoring_id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail"><i class="bi bi-eye"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php endif; ?>

                <?php if(!empty($alertData['vitamin_a'])): ?>
                <h6 class="mt-3">Tidak Dapat Vitamin A (<?= count($alertData['vitamin_a']) ?>)</h6>
                <div class="table-responsive"><table class="table table-sm table-bordered">
                    <thead><tr><th>No</th><th>Nama Anak</th><th>Padukuhan</th><th>No HP/WA Wali</th><th>Status</th><th>Tgl Kunjungan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; foreach($alertData['vitamin_a'] as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['padukuhan'] ?? '-') ?></td>
                            <td><a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $item['hp'])) ?>" target="_blank" rel="noopener noreferrer" class="text-success"><?= esc($item['hp']) ?></a></td>
                            <td><?= esc($item['detail']) ?></td>
                            <td><?= isset($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
                            <td><a href="<?= base_url('admin/monitoring/balita/riwayat/'.$item['monitoring_id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail"><i class="bi bi-eye"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php endif; ?>

                <?php if(!empty($alertData['keluhan'])): ?>
                <h6 class="mt-3">Keluhan Serius (<?= count($alertData['keluhan']) ?>)</h6>
                <div class="table-responsive"><table class="table table-sm table-bordered">
                    <thead><tr><th>No</th><th>Nama Anak</th><th>Padukuhan</th><th>No HP/WA Wali</th><th>Keluhan</th><th>Tgl Kunjungan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; foreach($alertData['keluhan'] as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['padukuhan'] ?? '-') ?></td>
                            <td><a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $item['hp'])) ?>" target="_blank" rel="noopener noreferrer" class="text-success"><?= esc($item['hp']) ?></a></td>
                            <td><?= esc($item['detail']) ?></td>
                            <td><?= isset($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
                            <td><a href="<?= base_url('admin/monitoring/balita/riwayat/'.$item['monitoring_id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail"><i class="bi bi-eye"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>


