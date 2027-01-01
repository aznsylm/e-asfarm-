<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<?php
$padMap = [];
foreach ((new \App\Models\PadukuhanModel())->select('id, nama_padukuhan')->findAll() as $pRow) {
    $padMap[(int) $pRow['id']] = $pRow['nama_padukuhan'];
}
$adminRows = array_values(array_filter($users ?? [], static fn ($u) => in_array($u['role'] ?? '', ['admin', 'superadmin'], true)));
?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Admin Padukuhan</h2>
        <button type="button" class="btn btn-primary btn-sm" onclick="tambahAdmin()">Tambah Admin</button>
    </div>
    <div class="card-body">
        <form method="get" action="<?= base_url('admin/kelola-admin') ?>" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="search" name="q" data-live-search class="form-control form-control-sm"
                       value="<?= esc($search ?? '') ?>"
                       placeholder="Ketik username, email, atau nomor HP...">
            </div>
            <?php if (! empty($search)): ?>
            <div class="col-auto">
                <a href="<?= base_url('admin/kelola-admin') ?>" class="btn btn-light btn-sm border">Reset</a>
            </div>
            <?php endif; ?>
        </form>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 48px;">No</th>
                        <th>Akun</th>
                        <th>Email</th>
                        <th>Nomor HP</th>
                        <th>Padukuhan</th>
                        <th class="text-end" style="min-width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($adminRows)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <?= ! empty($search) ? 'Tidak ada Admin Padukuhan yang cocok dengan "' . esc($search) . '".' : 'Belum ada akun Admin Padukuhan.' ?>
                            <?php if (empty($search)): ?>
                            <div class="mt-2">
                                <button type="button" class="btn btn-primary btn-sm" onclick="tambahAdmin()">Tambah Admin</button>
                            </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php $no = 1 + (10 * (max(1, (int) ($_GET['page'] ?? 1)) - 1)); foreach ($adminRows as $u): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($u['username']) ?></div>
                            <span class="mz-badge <?= $u['role'] === 'superadmin' ? 'mz-badge-danger' : 'mz-badge-neutral' ?>">
                                <?= $u['role'] === 'superadmin' ? 'SuperAdmin' : 'Admin Padukuhan' ?>
                            </span>
                        </td>
                        <td><?= esc($u['email']) ?></td>
                        <td><?= esc($u['phone_number'] ?? '-') ?></td>
                        <td><?= ! empty($u['padukuhan_id']) ? esc($padMap[(int) $u['padukuhan_id']] ?? '-') : '-' ?></td>
                        <td class="text-end text-nowrap">
                            <?php if ($u['role'] === 'superadmin'): ?>
                                <span class="mz-badge mz-badge-warning">Dilindungi</span>
                            <?php else: ?>
                                <button type="button" class="btn btn-light btn-sm border" onclick="editPengguna(<?= (int) $u['id'] ?>)" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                                <button type="button" class="btn btn-light btn-sm border text-danger" onclick="hapusPengguna(<?= (int) $u['id'] ?>)" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if (isset($pager) && $pager): ?>
    <div class="card-footer">
        <?= $pager->links() ?>
    </div>
    <?php endif; ?>
</div>

<?= view('admin/modals/pengguna', ['users' => $users ?? []]) ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/admin-tab.js') ?>?v=20270101"></script>
<script src="<?= base_url('assets/js/admin-dashboard.js') ?>?v=20270101"></script>
<?= $this->endSection() ?>
