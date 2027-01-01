<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<?php
$isSuperAdmin    = session()->get('role') === 'superadmin';
$padukuhanMap    = $padukuhanMap ?? [];
$padukuhanList   = $padukuhanList ?? [];
$search          = $search ?? '';
$filterPadukuhan = $filterPadukuhan ?? '';
$unassignedCount = (int) ($unassignedCount ?? 0);
?>

<?php if ($isSuperAdmin && $unassignedCount > 0 && $filterPadukuhan !== 'none'): ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 p-3 rounded" style="background:#FFF8E6;border:1px solid #FDE293;border-left:4px solid #F59E0B;color:#78350F;gap:0.75rem;">
    <div>
        <i class="fas fa-exclamation-circle mr-1"></i>
        Ada <strong><?= $unassignedCount ?> pasien</strong> yang belum memilih Padukuhan. Klik <strong>Edit</strong> untuk menetapkan Padukuhan mereka.
    </div>
    <a href="<?= base_url('admin/kelola-pengguna?padukuhan=none') ?>" class="btn btn-warning btn-sm font-weight-bold">
        Lihat Pasien Belum Pilih Padukuhan
    </a>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 0.5rem;">
            <h3 class="card-title mb-0">Data Pasien</h3>
            <button class="btn btn-primary btn-sm" onclick="tambahPengguna()">
                <i class="fas fa-plus mr-1"></i> Tambah Manual
            </button>
        </div>
    </div>
    <div class="card-body">
        <form method="get" action="<?= base_url('admin/kelola-pengguna') ?>" class="row mb-3">
            <div class="col-md-5 col-sm-12 mb-2 mb-md-0">
                <input type="text" name="q" class="form-control form-control-sm"
                       value="<?= esc($search) ?>"
                       placeholder="Cari nama, email, atau nomor WA...">
            </div>
            <?php if ($isSuperAdmin): ?>
            <div class="col-md-4 col-sm-8 mb-2 mb-md-0">
                <select name="padukuhan" class="form-control form-control-sm">
                    <option value="">Semua Padukuhan</option>
                    <option value="none" <?= $filterPadukuhan === 'none' ? 'selected' : '' ?>>Belum Pilih Padukuhan (<?= $unassignedCount ?>)</option>
                    <?php foreach ($padukuhanList as $p): ?>
                        <option value="<?= (int) $p['id'] ?>" <?= (string) $filterPadukuhan === (string) $p['id'] ? 'selected' : '' ?>>
                            <?= esc($p['nama_padukuhan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            <div class="col-md-3 col-sm-4 d-flex" style="gap: 0.4rem;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search mr-1"></i> Cari</button>
                <?php if ($search !== '' || $filterPadukuhan !== ''): ?>
                    <a href="<?= base_url('admin/kelola-pengguna') ?>" class="btn btn-default btn-sm">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 48px;">No</th>
                        <th>Nama Pasien</th>
                        <th>Email</th>
                        <th>No. WhatsApp</th>
                        <th>Padukuhan</th>
                        <th style="min-width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1 + (10 * (max(1, (int) ($_GET['page'] ?? 1)) - 1));
                    $hasRows = false;
                    foreach ($users as $u):
                        if ($u['role'] !== 'pengguna') {
                            continue;
                        }
                        $hasRows     = true;
                        $displayName = trim((string) ($u['full_name'] ?? '')) ?: $u['username'];
                        $isGoogle    = ($u['auth_provider'] ?? 'manual') === 'google';
                        $isActive    = ! isset($u['active']) || (int) $u['active'] === 1;
                        $padId       = (int) ($u['padukuhan_id'] ?? 0);
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div class="font-weight-bold"><?= esc($displayName) ?></div>
                            <small class="text-muted">
                                <?php if ($isGoogle): ?>
                                    <span class="badge badge-light border text-primary"><i class="fab fa-google mr-1"></i>Google</span>
                                <?php else: ?>
                                    <span class="badge badge-light border text-secondary">Manual</span>
                                <?php endif; ?>
                                <?php if (! $isActive): ?>
                                    <span class="badge badge-danger ml-1">Nonaktif</span>
                                <?php endif; ?>
                            </small>
                        </td>
                        <td><?= esc($u['email'] ?? '-') ?></td>
                        <td><?= ! empty($u['phone_number']) ? esc($u['phone_number']) : '<span class="text-muted">Belum diisi</span>' ?></td>
                        <td>
                            <?php if ($padId > 0 && isset($padukuhanMap[$padId])): ?>
                                <?= esc($padukuhanMap[$padId]) ?>
                            <?php else: ?>
                                <span class="badge badge-warning">Belum Memilih</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-nowrap">
                            <a href="<?= base_url('admin/user-detail/' . $u['id']) ?>" class="btn btn-info btn-sm" title="Detail Pasien"><i class="fas fa-eye"></i></a>
                            <button class="btn btn-warning btn-sm" onclick="editPengguna(<?= (int) $u['id'] ?>)" title="Edit Profil Pasien"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-danger btn-sm" onclick="hapusPengguna(<?= (int) $u['id'] ?>)" title="Hapus"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (! $hasRows): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data pasien yang sesuai.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if ($pager): ?>
    <div class="card-footer">
        <?= $pager->links() ?>
    </div>
    <?php endif; ?>
</div>

<!-- MODALS -->
<?= view('admin/modals/pengguna', ['users' => $users ?? []]) ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/admin-dashboard.js') ?>"></script>
<?= $this->endSection() ?>
