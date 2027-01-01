<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Data Poster</h3>
        <button class="btn btn-primary btn-sm" onclick="tambahPoster()">
            <i class="fas fa-plus mr-1"></i> Tambah
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Thumbnail</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Link</th>
                        <th style="min-width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1 + (10 * ((isset($_GET['page']) ? (int) $_GET['page'] : 1) - 1));
                    foreach ($posters as $p):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><img src="<?= base_url('uploads/posters/' . $p['thumbnail']) ?>" width="50" loading="lazy" class="rounded" alt="<?= esc($p['title']) ?>" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2250%22 height=%2250%22%3E%3Crect fill=%22%23ddd%22 width=%2250%22 height=%2250%22/%3E%3C/svg%3E'"></td>
                        <td><?= esc($p['title']) ?></td>
                        <td>
                            <?php if (! empty($p['categories'])): ?>
                                <?php foreach ($p['categories'] as $cat): ?>
                                    <span class="badge badge-secondary"><?= esc($cat['name']) ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="badge badge-secondary"><?= esc($p['category']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><a href="<?= esc($p['link_drive']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-info" title="Buka Link"><i class="fas fa-external-link-alt"></i></a></td>
                        <td class="text-nowrap">
                            <button class="btn btn-warning btn-sm" onclick="editPoster(<?= $p['id'] ?>)" title="Edit"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-danger btn-sm" onclick="hapusPoster(<?= $p['id'] ?>)" title="Hapus"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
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
<?= view('admin/modals/poster', ['posters' => $posters ?? []]) ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/admin-dashboard.js') ?>"></script>
<?= $this->endSection() ?>
