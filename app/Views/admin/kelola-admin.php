<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Data Admin</h3>
        <button class="btn btn-primary btn-sm" onclick="tambahAdmin()">
            <i class="fas fa-plus mr-1"></i> Tambah
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Nomor HP</th>
                        <th>Padukuhan</th>
                        <th style="min-width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($users as $u): ?>
                    <?php if ($u['role'] === 'admin' || $u['role'] === 'superadmin'): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($u['username']) ?> <span class="badge badge-<?= $u['role'] === 'superadmin' ? 'danger' : 'warning' ?>"><?= ucfirst($u['role']) ?></span></td>
                        <td><?= esc($u['email']) ?></td>
                        <td><?= esc($u['phone_number'] ?? '-') ?></td>
                        <td>
                            <?php
                            if ($u['padukuhan_id']) {
                                $padukuhanModel = new \App\Models\PadukuhanModel();
                                $padukuhan = $padukuhanModel->find($u['padukuhan_id']);
                                echo esc($padukuhan['nama_padukuhan'] ?? '-');
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                        <td class="text-nowrap">
                            <?php if ($u['role'] === 'superadmin'): ?>
                                <span class="badge badge-warning">Dilindungi</span>
                            <?php else: ?>
                                <a href="<?= base_url('admin/user-detail/' . $u['id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail"><i class="fas fa-eye"></i></a>
                                <button class="btn btn-warning btn-sm" onclick="editPengguna(<?= $u['id'] ?>)" title="Edit"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-danger btn-sm" onclick="hapusPengguna(<?= $u['id'] ?>)" title="Hapus"><i class="fas fa-trash"></i></button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODALS -->
<?= view('admin/modals/pengguna', ['users' => $users ?? []]) ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/admin-tab.js') ?>"></script>
<script src="<?= base_url('assets/js/admin-dashboard.js') ?>"></script>
<?= $this->endSection() ?>
