<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<?php
$namaBulan = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
];
$qsBase = '&bulan=' . urlencode((string) $bulan) . '&tahun=' . urlencode((string) $tahun) . '&search=' . urlencode((string) ($search ?? ''));
?>

<div class="mb-3">
    <a href="<?= base_url('admin/monitoring/dashboard') ?>" class="btn btn-light btn-sm border">Kembali</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="mz-kpi">
            <div class="mz-kpi-label">Ibu Hamil</div>
            <div class="mz-kpi-value"><?= (int) $totalIbuHamil ?></div>
        </div>
    </div>
    <div class="col-4">
        <div class="mz-kpi">
            <div class="mz-kpi-label">Balita &amp; Anak</div>
            <div class="mz-kpi-value"><?= (int) $totalBalita ?></div>
        </div>
    </div>
    <div class="col-4">
        <div class="mz-kpi">
            <div class="mz-kpi-label">Remaja</div>
            <div class="mz-kpi-value"><?= (int) $totalRemaja ?></div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="row g-2 align-items-center">
            <div class="col-lg-7">
                <form method="GET" action="<?= base_url('admin/monitoring/laporan') ?>" class="row g-2 align-items-center">
                    <input type="hidden" name="tab" value="<?= esc($tab) ?>">
                    <?php if (! empty($search)): ?>
                        <input type="hidden" name="search" value="<?= esc($search) ?>">
                    <?php endif; ?>
                    <div class="col-6 col-sm-5">
                        <select name="bulan" data-auto-filter class="form-select form-select-sm">
                            <?php foreach ($namaBulan as $kode => $label): ?>
                                <option value="<?= $kode ?>" <?= $bulan == $kode ? 'selected' : '' ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6 col-sm-4">
                        <select name="tahun" data-auto-filter class="form-select form-select-sm">
                            <?php for ($y = (int) date('Y'); $y >= 2020; $y--): ?>
                                <option value="<?= $y ?>" <?= (int) $tahun === $y ? 'selected' : '' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </form>
            </div>
            <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
                <a href="<?= base_url('admin/monitoring/laporan/export-excel?tab=' . urlencode((string) $tab) . $qsBase) ?>" class="btn btn-outline-success btn-sm">Ekspor Excel</a>
                <a href="<?= base_url('admin/monitoring/laporan/export-pdf?tab=' . urlencode((string) $tab) . $qsBase) ?>" class="btn btn-outline-danger btn-sm">Ekspor PDF</a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs flex-wrap" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link <?= $tab === 'ibu-hamil' ? 'active' : '' ?>" href="<?= base_url('admin/monitoring/laporan?tab=ibu-hamil' . $qsBase) ?>">Ibu Hamil</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link <?= $tab === 'balita' ? 'active' : '' ?>" href="<?= base_url('admin/monitoring/laporan?tab=balita' . $qsBase) ?>">Balita &amp; Anak</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link <?= $tab === 'remaja' ? 'active' : '' ?>" href="<?= base_url('admin/monitoring/laporan?tab=remaja' . $qsBase) ?>">Remaja</a>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">
            <div class="mb-3">
                <form method="GET" action="<?= base_url('admin/monitoring/laporan') ?>" class="d-flex flex-wrap gap-2 align-items-center">
                    <input type="hidden" name="tab" value="<?= esc($tab) ?>">
                    <input type="hidden" name="bulan" value="<?= esc($bulan) ?>">
                    <input type="hidden" name="tahun" value="<?= esc($tahun) ?>">
                    <input type="search" name="search" data-live-search class="form-control form-control-sm" style="max-width: 340px;" placeholder="Ketik nama pasien..." value="<?= esc($search ?? '') ?>">
                    <?php if (! empty($search)): ?>
                        <a href="<?= base_url('admin/monitoring/laporan?tab=' . urlencode((string) $tab) . '&bulan=' . urlencode((string) $bulan) . '&tahun=' . urlencode((string) $tahun)) ?>" class="btn btn-light btn-sm border">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <?php if($tab === 'ibu-hamil'): ?>
                <?php if(empty($dataList)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">Belum ada data</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                        <th>No</th>
                                        <th>Nama Ibu</th>
                                        <th>Usia Kehamilan</th>
                                        <th>Trimester</th>
                                        <th>HPL</th>
                                        <th>Kunjungan Bulan Ini</th>
                                        <th>Total Kunjungan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1 + (10 * ((isset($_GET['page']) ? $_GET['page'] : 1) - 1));
                                    foreach($dataList as $d): 
                                        $kunjunganModel = new \App\Models\Monitoring\KunjunganModel();
                                        $totalKunjungan = $kunjunganModel->where('monitoring_id', $d['id'])->countAllResults();
                                        $kunjunganBulanIni = $kunjunganModel->where('monitoring_id', $d['id'])
                                            ->where('MONTH(tanggal_kunjungan)', $bulan)
                                            ->where('YEAR(tanggal_kunjungan)', $tahun)
                                            ->countAllResults();
                                        
                                        // Calculate trimester
                                        $usiaKehamilan = $d['usia_kehamilan'] ?? 0;
                                        $trimester = $usiaKehamilan <= 13 ? 1 : ($usiaKehamilan <= 27 ? 2 : 3);
                                        
                                        // Determine status
                                        $status = 'Aktif';
                                        $statusClass = 'success';
                                        if ($totalKunjungan < 4) {
                                            $status = 'Perlu Perhatian';
                                            $statusClass = 'warning';
                                        }
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($d['nama_ibu'] ?? '-') ?></td>
                                        <td><?= esc($usiaKehamilan) ?> minggu</td>
                                        <td>Trimester <?= $trimester ?></td>
                                        <td><?= isset($d['rencana_tanggal_persalinan']) ? date('d/m/Y', strtotime($d['rencana_tanggal_persalinan'])) : '-' ?></td>
                                        <td><?= $kunjunganBulanIni ?> kunjungan</td>
                                        <td><?= $totalKunjungan ?></td>
                                        <td><span class="badge badge-<?= $statusClass ?>"><?= $status ?></span></td>
                                        <td>
                                            <a href="<?= base_url('admin/monitoring/riwayat/'.$d['id']) ?>" class="btn btn-sm btn-info" title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?= base_url('admin/monitoring/laporan/export-detail-excel/ibu-hamil/'.$d['id']) ?>" class="btn btn-sm btn-success" title="Export Excel">
                                                <i class="bi bi-file-earmark-excel"></i>
                                            </a>
                                            <a href="<?= base_url('admin/monitoring/laporan/export-detail-pdf/ibu-hamil/'.$d['id']) ?>" class="btn btn-sm btn-danger" title="Export PDF">
                                                <i class="bi bi-file-earmark-pdf"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

            <?php elseif($tab === 'balita'): ?>
                <?php if(empty($dataList)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">Belum ada data</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                        <th>No</th>
                                        <th>Nama Anak</th>
                                        <th>Usia</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Kunjungan Bulan Ini</th>
                                        <th>Total Kunjungan</th>
                                        <th>Status Gizi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1 + (10 * ((isset($_GET['page']) ? $_GET['page'] : 1) - 1));
                                    foreach($dataList as $d): 
                                        $kunjunganModel = new \App\Models\MonitoringBalita\KunjunganBalitaModel();
                                        $totalKunjungan = $kunjunganModel->where('monitoring_balita_id', $d['id'])->countAllResults();
                                        $kunjunganBulanIni = $kunjunganModel->where('monitoring_balita_id', $d['id'])
                                            ->where('MONTH(tanggal_kunjungan)', $bulan)
                                            ->where('YEAR(tanggal_kunjungan)', $tahun)
                                            ->countAllResults();
                                        
                                        // Calculate age
                                        $usia = '-';
                                        if(isset($d['tanggal_lahir'])) {
                                            $tglLahir = new DateTime($d['tanggal_lahir']);
                                            $today = new DateTime();
                                            $diff = $today->diff($tglLahir);
                                            $usia = $diff->y . ' thn ' . $diff->m . ' bln';
                                        }
                                        
                                        // Status Gizi (simplified)
                                        $statusGizi = 'Normal';
                                        $statusClass = 'success';
                                        if ($totalKunjungan < 6) {
                                            $statusGizi = 'Perlu Pemantauan';
                                            $statusClass = 'warning';
                                        }
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($d['nama_anak'] ?? '-') ?></td>
                                        <td><?= $usia ?></td>
                                        <td>-</td>
                                        <td><?= $kunjunganBulanIni ?> kunjungan</td>
                                        <td><?= $totalKunjungan ?></td>
                                        <td><span class="badge badge-<?= $statusClass ?>"><?= $statusGizi ?></span></td>
                                        <td>
                                            <a href="<?= base_url('admin/monitoring/balita/riwayat/'.$d['id']) ?>" class="btn btn-sm btn-info" title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?= base_url('admin/monitoring/laporan/export-detail-excel/balita/'.$d['id']) ?>" class="btn btn-sm btn-success" title="Export Excel">
                                                <i class="bi bi-file-earmark-excel"></i>
                                            </a>
                                            <a href="<?= base_url('admin/monitoring/laporan/export-detail-pdf/balita/'.$d['id']) ?>" class="btn btn-sm btn-danger" title="Export PDF">
                                                <i class="bi bi-file-earmark-pdf"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

            <?php elseif($tab === 'remaja'): ?>
                <?php if(empty($dataList)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">Belum ada data</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Usia</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Kunjungan Bulan Ini</th>
                                        <th>Total Kunjungan</th>
                                        <th>Status Anemia</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1 + (10 * ((isset($_GET['page']) ? $_GET['page'] : 1) - 1));
                                    foreach($dataList as $d): 
                                        $kunjunganModel = new \App\Models\MonitoringRemaja\KunjunganRemajaModel();
                                        $totalKunjungan = $kunjunganModel->where('monitoring_id', $d['id'])->countAllResults();
                                        $kunjunganBulanIni = $kunjunganModel->where('monitoring_id', $d['id'])
                                            ->where('MONTH(tanggal_kunjungan)', $bulan)
                                            ->where('YEAR(tanggal_kunjungan)', $tahun)
                                            ->countAllResults();
                                        
                                        // Status Anemia (simplified)
                                        $statusAnemia = 'Normal';
                                        $statusClass = 'success';
                                        if ($totalKunjungan < 4) {
                                            $statusAnemia = 'Perlu Pemeriksaan';
                                            $statusClass = 'warning';
                                        }
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($d['nama_lengkap'] ?? '-') ?></td>
                                        <td><?php
                                            if(isset($d['tanggal_lahir'])) {
                                                $tglLahir = new DateTime($d['tanggal_lahir']);
                                                $today = new DateTime();
                                                $diff = $today->diff($tglLahir);
                                                echo $diff->y . ' tahun';
                                            } else {
                                                echo '-';
                                            }
                                        ?></td>
                                        <td><?= isset($d['jenis_kelamin']) ? ($d['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan') : '-' ?></td>
                                        <td><?= $kunjunganBulanIni ?> kunjungan</td>
                                        <td><?= $totalKunjungan ?></td>
                                        <td><span class="badge badge-<?= $statusClass ?>"><?= $statusAnemia ?></span></td>
                                        <td>
                                            <a href="<?= base_url('admin/monitoring/remaja/riwayat/'.$d['id']) ?>" class="btn btn-sm btn-info" title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?= base_url('admin/monitoring/laporan/export-detail-excel/remaja/'.$d['id']) ?>" class="btn btn-sm btn-success" title="Export Excel">
                                                <i class="bi bi-file-earmark-excel"></i>
                                            </a>
                                            <a href="<?= base_url('admin/monitoring/laporan/export-detail-pdf/remaja/'.$d['id']) ?>" class="btn btn-sm btn-danger" title="Export PDF">
                                                <i class="bi bi-file-earmark-pdf"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php if(!empty($dataList)): ?>
    <div class="card-footer">
        <?= $pager->links() ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
