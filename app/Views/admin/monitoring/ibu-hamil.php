<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<?php $isSuperAdmin = session()->get('role') === 'superadmin'; ?>

<?php if (! empty($alertCount) && $alertCount > 0): ?>
<div class="mz-notice mz-notice-warning">
    <div>
        <strong>Perhatian Kesehatan:</strong> Ditemukan <?= (int) $alertCount ?> kondisi Ibu Hamil yang perlu dipantau.
    </div>
    <button type="button" class="btn btn-light btn-sm border" data-bs-toggle="modal" data-bs-target="#alertModal">Lihat Detail</button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Data Monitoring Ibu Hamil &amp; Menyusui</h2>
        <a href="<?= base_url('admin/monitoring/input') ?>" class="btn btn-primary btn-sm">Tambah Data</a>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <form method="GET" action="<?= base_url('admin/monitoring/ibu-hamil') ?>" class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" name="search" data-live-search class="form-control form-control-sm" style="max-width: 340px;" placeholder="Ketik nama ibu atau username..." value="<?= esc($search ?? '') ?>">
                <?php if (! empty($search)): ?>
                    <a href="<?= base_url('admin/monitoring/ibu-hamil') ?>" class="btn btn-light btn-sm border">Reset</a>
                <?php endif; ?>
            </form>
        </div>
        <?php if (empty($monitoringList)): ?>
            <div class="text-center py-5">
                <p class="text-muted mb-3">
                    <?= ! empty($search) ? 'Tidak ditemukan data monitoring untuk pencarian "' . esc($search) . '".' : 'Belum ada data monitoring Ibu Hamil.' ?>
                </p>
                <?php if (! empty($search)): ?>
                    <a href="<?= base_url('admin/monitoring/ibu-hamil') ?>" class="btn btn-light btn-sm border">Reset Pencarian</a>
                <?php else: ?>
                    <a href="<?= base_url('admin/monitoring/input') ?>" class="btn btn-primary btn-sm">Tambah Data Pertama</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 48px;">No</th>
                            <th>Nama Ibu</th>
                            <th>No. Telepon</th>
                            <?php if ($isSuperAdmin): ?><th>Padukuhan</th><?php endif; ?>
                            <th>Usia Kehamilan</th>
                            <th>Kunjungan Terakhir</th>
                            <th class="text-end" style="min-width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1 + (10 * (max(1, (int) ($_GET['page'] ?? 1)) - 1));
                        foreach ($monitoringList as $m):
                            $kunjunganModel = new \App\Models\Monitoring\KunjunganModel();
                            $lastKunjungan  = $kunjunganModel->where('monitoring_id', $m['id'])->orderBy('tanggal_kunjungan', 'DESC')->first();
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-semibold"><?= esc($m['nama_ibu'] ?? '-') ?></td>
                            <td><?= esc($m['nomor_telepon'] ?? '-') ?></td>
                            <?php if ($isSuperAdmin): ?><td><?= esc($m['nama_padukuhan'] ?? '-') ?></td><?php endif; ?>
                            <td><?= esc($m['usia_kehamilan'] ?? '-') ?> minggu</td>
                            <td><?= $lastKunjungan ? date('d/m/Y', strtotime($lastKunjungan['tanggal_kunjungan'])) : '-' ?></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= base_url('admin/monitoring/riwayat/' . (int) $m['id']) ?>" class="btn btn-light btn-sm border" title="Lihat Riwayat" aria-label="Lihat Riwayat"><i class="bi bi-eye"></i></a>
                                <a href="<?= base_url('admin/monitoring/input-kunjungan/' . (int) $m['id']) ?>" class="btn btn-light btn-sm border text-primary" title="Tambah Kunjungan" aria-label="Tambah Kunjungan"><i class="bi bi-plus-lg"></i></a>
                                <form action="<?= base_url('admin/monitoring/delete-monitoring/' . (int) $m['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus semua data monitoring pasien ini?')">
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
    <?php if(!empty($monitoringList)): ?>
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
                <h5 class="modal-title">Detail Perhatian Kesehatan — Ibu Hamil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <strong>Kriteria Alert:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Tekanan Darah Tinggi: Sistolik ≥140 atau Diastolik ≥90</li>
                        <li>LILA Rendah: <23.5 cm (risiko KEK)</li>
                        <li>Anemia: Keluhan pucat, pusing, atau lemas</li>
                        <li>HPL Dekat: Rencana persalinan <14 hari lagi</li>
                    </ul>
                </div>

                <?php if(!empty($alertData['td_tinggi'])): ?>
                <h6 class="mt-3">Tekanan Darah Tinggi (<?= count($alertData['td_tinggi']) ?>)</h6>
                <div class="table-responsive"><table class="table table-sm table-bordered">
                    <thead><tr><th>No</th><th>Nama</th><th>Padukuhan</th><th>No HP/WA</th><th>Tekanan Darah</th><th>Tgl Kunjungan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; foreach($alertData['td_tinggi'] as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['padukuhan'] ?? '-') ?></td>
                            <td><a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $item['hp'])) ?>" target="_blank" rel="noopener noreferrer" class="text-success"><?= esc($item['hp']) ?></a></td>
                            <td><?= esc($item['detail']) ?></td>
                            <td><?= isset($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
                            <td><a href="<?= base_url('admin/monitoring/riwayat/'.$item['monitoring_id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail"><i class="bi bi-eye"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php endif; ?>

                <?php if(!empty($alertData['lila_rendah'])): ?>
                <h6 class="mt-3">LILA Rendah (<?= count($alertData['lila_rendah']) ?>)</h6>
                <div class="table-responsive"><table class="table table-sm table-bordered">
                    <thead><tr><th>No</th><th>Nama</th><th>Padukuhan</th><th>No HP/WA</th><th>LILA</th><th>Tgl Kunjungan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; foreach($alertData['lila_rendah'] as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['padukuhan'] ?? '-') ?></td>
                            <td><a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $item['hp'])) ?>" target="_blank" rel="noopener noreferrer" class="text-success"><?= esc($item['hp']) ?></a></td>
                            <td><?= esc($item['detail']) ?></td>
                            <td><?= isset($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
                            <td><a href="<?= base_url('admin/monitoring/riwayat/'.$item['monitoring_id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail"><i class="bi bi-eye"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php endif; ?>

                <?php if(!empty($alertData['anemia'])): ?>
                <h6 class="mt-3">Anemia (<?= count($alertData['anemia']) ?>)</h6>
                <div class="table-responsive"><table class="table table-sm table-bordered">
                    <thead><tr><th>No</th><th>Nama</th><th>Padukuhan</th><th>No HP/WA</th><th>Gejala</th><th>Tgl Kunjungan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; foreach($alertData['anemia'] as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['padukuhan'] ?? '-') ?></td>
                            <td><a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $item['hp'])) ?>" target="_blank" rel="noopener noreferrer" class="text-success"><?= esc($item['hp']) ?></a></td>
                            <td><?= esc($item['detail']) ?></td>
                            <td><?= isset($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
                            <td><a href="<?= base_url('admin/monitoring/riwayat/'.$item['monitoring_id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail"><i class="bi bi-eye"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php endif; ?>

                <?php if(!empty($alertData['hpl_dekat'])): ?>
                <h6 class="mt-3">HPL Dekat (<?= count($alertData['hpl_dekat']) ?>)</h6>
                <div class="table-responsive"><table class="table table-sm table-bordered">
                    <thead><tr><th>No</th><th>Nama</th><th>Padukuhan</th><th>No HP/WA</th><th>Sisa Waktu</th><th>HPL</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; foreach($alertData['hpl_dekat'] as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['padukuhan'] ?? '-') ?></td>
                            <td><a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $item['hp'])) ?>" target="_blank" rel="noopener noreferrer" class="text-success"><?= esc($item['hp']) ?></a></td>
                            <td><?= esc($item['detail']) ?></td>
                            <td><?= isset($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
                            <td><a href="<?= base_url('admin/monitoring/riwayat/'.$item['monitoring_id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail"><i class="bi bi-eye"></i></a></td>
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


