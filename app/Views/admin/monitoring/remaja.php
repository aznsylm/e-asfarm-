<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
<?php endif; ?>
<?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
<?php endif; ?>

<?php if(!empty($alertCount) && $alertCount > 0): ?>
<div class="alert alert-warning alert-dismissible fade show d-flex justify-content-between align-items-center">
    <div>
        <strong><i class="fas fa-exclamation-triangle"></i> Alert Kesehatan:</strong> Ditemukan <?= $alertCount ?> kondisi yang perlu perhatian
    </div>
    <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#alertModal">Lihat Detail</button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Data Monitoring Remaja</h3>
        <a href="<?= base_url('admin/monitoring/remaja/input') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah
        </a>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <form method="GET" action="<?= base_url('admin/monitoring/remaja') ?>">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama remaja atau username..." value="<?= esc($search ?? '') ?>">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
                        <?php if(!empty($search)): ?>
                            <a href="<?= base_url('admin/monitoring/remaja') ?>" class="btn btn-secondary"><i class="fas fa-times"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
        <?php if(empty($monitoringList)): ?>
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <p class="text-muted">Belum ada data monitoring remaja</p>
                <a href="<?= base_url('admin/monitoring/remaja/input') ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Data Pertama
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Padukuhan</th>
                            <th>Usia</th>
                            <th>Kunjungan Terakhir</th>
                            <th width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1 + (10 * ((isset($_GET['page']) ? $_GET['page'] : 1) - 1));
                        foreach($monitoringList as $m): 
                            $kunjunganModel = new \App\Models\MonitoringRemaja\KunjunganRemajaModel();
                            $lastKunjungan = $kunjunganModel->where('monitoring_id', $m['id'])->orderBy('tanggal_kunjungan', 'DESC')->first();
                            $usia = '-';
                            if(isset($m['tanggal_lahir'])) {
                                $tglLahir = new DateTime($m['tanggal_lahir']);
                                $today = new DateTime();
                                $diff = $today->diff($tglLahir);
                                $usia = $diff->y . ' tahun';
                            }
                            $jenisKelamin = isset($m['jenis_kelamin']) ? ($m['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan') : '-';
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($m['nama_lengkap'] ?? '-') ?></td>
                            <td><?= $jenisKelamin ?></td>
                            <td><?= esc($m['nama_padukuhan'] ?? '-') ?></td>
                            <td><?= $usia ?></td>
                            <td><?= $lastKunjungan ? date('d/m/Y', strtotime($lastKunjungan['tanggal_kunjungan'])) : '-' ?></td>
                            <td>
                                <a href="<?= base_url('admin/monitoring/remaja/riwayat/'.$m['id']) ?>" class="btn btn-sm btn-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?= base_url('admin/monitoring/remaja/input-kunjungan/'.$m['id']) ?>" class="btn btn-sm btn-success" title="Tambah Kunjungan">
                                    <i class="fas fa-plus"></i>
                                </a>
                                <form action="<?= base_url('admin/monitoring/remaja/delete-monitoring/'.$m['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus semua data monitoring remaja ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus Monitoring"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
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
                <h5 class="modal-title">Detail Alert Kesehatan - Remaja</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <strong>Kriteria Alert:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Tekanan Darah Tinggi: Sistolik ≥140 atau Diastolik ≥90</li>
                        <li>Tidak Minum TTD: Dapat TTD tapi tidak diminum</li>
                        <li>Anemia: Ada gejala anemia</li>
                        <li>Tidak Sarapan: Tidak pernah sarapan</li>
                    </ul>
                </div>

                <?php if(!empty($alertData['td_tinggi'])): ?>
                <h6 class="mt-3">Tekanan Darah Tinggi (<?= count($alertData['td_tinggi']) ?>)</h6>
                <div class="table-responsive"><table class="table table-sm table-bordered">
                    <thead><tr><th>No</th><th>Nama</th><th>Padukuhan</th><th>No HP/WA Wali</th><th>Tekanan Darah</th><th>Tgl Kunjungan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; foreach($alertData['td_tinggi'] as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['padukuhan'] ?? '-') ?></td>
                            <td><a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $item['hp'])) ?>" target="_blank" rel="noopener noreferrer" class="text-success"><?= esc($item['hp']) ?></a></td>
                            <td><?= esc($item['detail']) ?></td>
                            <td><?= isset($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
                            <td><a href="<?= base_url('admin/monitoring/remaja/riwayat/'.$item['monitoring_id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail"><i class="fas fa-eye"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php endif; ?>

                <?php if(!empty($alertData['ttd'])): ?>
                <h6 class="mt-3">Tidak Minum TTD (<?= count($alertData['ttd']) ?>)</h6>
                <div class="table-responsive"><table class="table table-sm table-bordered">
                    <thead><tr><th>No</th><th>Nama</th><th>Padukuhan</th><th>No HP/WA Wali</th><th>Status</th><th>Tgl Kunjungan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; foreach($alertData['ttd'] as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['padukuhan'] ?? '-') ?></td>
                            <td><a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $item['hp'])) ?>" target="_blank" rel="noopener noreferrer" class="text-success"><?= esc($item['hp']) ?></a></td>
                            <td><?= esc($item['detail']) ?></td>
                            <td><?= isset($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
                            <td><a href="<?= base_url('admin/monitoring/remaja/riwayat/'.$item['monitoring_id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail"><i class="fas fa-eye"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php endif; ?>

                <?php if(!empty($alertData['anemia'])): ?>
                <h6 class="mt-3">Anemia (<?= count($alertData['anemia']) ?>)</h6>
                <div class="table-responsive"><table class="table table-sm table-bordered">
                    <thead><tr><th>No</th><th>Nama</th><th>Padukuhan</th><th>No HP/WA Wali</th><th>Gejala</th><th>Tgl Kunjungan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; foreach($alertData['anemia'] as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['padukuhan'] ?? '-') ?></td>
                            <td><a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $item['hp'])) ?>" target="_blank" rel="noopener noreferrer" class="text-success"><?= esc($item['hp']) ?></a></td>
                            <td><?= esc($item['detail']) ?></td>
                            <td><?= isset($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
                            <td><a href="<?= base_url('admin/monitoring/remaja/riwayat/'.$item['monitoring_id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail"><i class="fas fa-eye"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php endif; ?>

                <?php if(!empty($alertData['sarapan'])): ?>
                <h6 class="mt-3">Tidak Sarapan (<?= count($alertData['sarapan']) ?>)</h6>
                <div class="table-responsive"><table class="table table-sm table-bordered">
                    <thead><tr><th>No</th><th>Nama</th><th>Padukuhan</th><th>No HP/WA Wali</th><th>Kebiasaan</th><th>Tgl Kunjungan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php $no=1; foreach($alertData['sarapan'] as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['padukuhan'] ?? '-') ?></td>
                            <td><a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $item['hp'])) ?>" target="_blank" rel="noopener noreferrer" class="text-success"><?= esc($item['hp']) ?></a></td>
                            <td><?= esc($item['detail']) ?></td>
                            <td><?= isset($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
                            <td><a href="<?= base_url('admin/monitoring/remaja/riwayat/'.$item['monitoring_id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail"><i class="fas fa-eye"></i></a></td>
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


