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
<div class="mz-notice mz-notice-warning">
    <div>
        Ada <strong><?= $unassignedCount ?> pasien</strong> yang belum memilih Padukuhan. Klik <strong>Edit</strong> untuk menetapkan wilayahnya.
    </div>
    <a href="<?= base_url('admin/kelola-pengguna?padukuhan=none') ?>" class="btn btn-light btn-sm border">
        Filter Belum Memilih
    </a>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Pasien</h2>
        <button type="button" class="btn btn-primary btn-sm" onclick="tambahPengguna()">Tambah Pasien</button>
    </div>
    <div class="card-body">
        <form method="get" action="<?= base_url('admin/kelola-pengguna') ?>" class="row g-2 mb-3 align-items-center">
            <div class="col-md-5">
                <input type="search" name="q" data-live-search class="form-control form-control-sm"
                       value="<?= esc($search) ?>"
                       placeholder="Ketik nama, email, atau nomor WA...">
            </div>
            <?php if ($isSuperAdmin): ?>
            <div class="col-md-4">
                <select name="padukuhan" data-auto-filter class="form-select form-select-sm">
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
            <?php if ($search !== '' || $filterPadukuhan !== ''): ?>
            <div class="col-auto">
                <a href="<?= base_url('admin/kelola-pengguna') ?>" class="btn btn-light btn-sm border">Reset</a>
            </div>
            <?php endif; ?>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 48px;">No</th>
                        <th>Nama Pasien</th>
                        <th>Email</th>
                        <th>No. WhatsApp</th>
                        <?php if ($isSuperAdmin): ?>
                        <th>Padukuhan</th>
                        <?php endif; ?>
                        <th class="text-end" style="min-width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no      = 1 + (10 * (max(1, (int) ($_GET['page'] ?? 1)) - 1));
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
                            <div class="fw-semibold"><?= esc($displayName) ?></div>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                <span class="mz-badge mz-badge-neutral"><?= $isGoogle ? 'Google' : 'Manual' ?></span>
                                <?php if (! $isActive): ?>
                                    <span class="mz-badge mz-badge-danger">Nonaktif</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td><?= esc($u['email'] ?? '-') ?></td>
                        <td><?= ! empty($u['phone_number']) ? esc($u['phone_number']) : '<span class="text-muted">Belum diisi</span>' ?></td>
                        <?php if ($isSuperAdmin): ?>
                        <td>
                            <?php if ($padId > 0 && isset($padukuhanMap[$padId])): ?>
                                <?= esc($padukuhanMap[$padId]) ?>
                            <?php else: ?>
                                <span class="mz-badge mz-badge-warning">Belum Memilih</span>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
                        <td class="text-end text-nowrap">
                            <a href="<?= base_url('admin/user-detail/' . (int) $u['id']) ?>" class="btn btn-light btn-sm border" title="Detail Pasien" aria-label="Detail Pasien"><i class="bi bi-eye"></i></a>
                            <button type="button" class="btn btn-light btn-sm border" onclick="editPengguna(<?= (int) $u['id'] ?>)" title="Edit Profil Pasien" aria-label="Edit Profil Pasien"><i class="bi bi-pencil"></i></button>
                            <button type="button" class="btn btn-light btn-sm border text-danger" onclick="hapusPengguna(<?= (int) $u['id'] ?>)" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (! $hasRows): ?>
                    <tr>
                        <td colspan="<?= $isSuperAdmin ? 6 : 5 ?>" class="text-center text-muted py-4">
                            Belum ada data pasien yang sesuai.
                            <?php if ($search === '' && $filterPadukuhan === ''): ?>
                                <div class="mt-2">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="tambahPengguna()">Tambah Pasien</button>
                                </div>
                            <?php endif; ?>
                        </td>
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

<?= view('admin/modals/pengguna', ['users' => $users ?? [], 'padukuhanList' => $padukuhanList]) ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/admin-dashboard.js') ?>?v=20270101"></script>
<?= $this->endSection() ?>
