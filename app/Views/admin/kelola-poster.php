<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Poster</h2>
        <button type="button" class="btn btn-primary btn-sm" onclick="tambahPoster()">Tambah Poster</button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 48px;">No</th>
                        <th style="width: 68px;">Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tautan</th>
                        <th class="text-end" style="min-width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($posters)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data poster.</td>
                    </tr>
                    <?php else: ?>
                    <?php
                    $no = 1 + (10 * (max(1, (int) ($_GET['page'] ?? 1)) - 1));
                    foreach ($posters as $p):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <img src="<?= base_url('uploads/posters/' . $p['thumbnail']) ?>" width="48" height="48" loading="lazy" class="rounded object-fit-cover" alt="<?= esc($p['title']) ?>" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2248%22 height=%2248%22%3E%3Crect fill=%22%23e2e8f0%22 width=%2248%22 height=%2248%22/%3E%3C/svg%3E'">
                        </td>
                        <td class="fw-semibold"><?= esc($p['title']) ?></td>
                        <td>
                            <?php if (! empty($p['categories'])): ?>
                                <?php foreach ($p['categories'] as $cat): ?>
                                    <span class="mz-badge mz-badge-neutral me-1"><?= esc($cat['name']) ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="mz-badge mz-badge-neutral"><?= esc($p['category']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= esc($p['link_drive']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-light btn-sm border" title="Buka Tautan" aria-label="Buka Tautan"><i class="bi bi-box-arrow-up-right"></i></a>
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-light btn-sm border" onclick="editPoster(<?= (int) $p['id'] ?>)" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                            <button type="button" class="btn btn-light btn-sm border text-danger" onclick="hapusPoster(<?= (int) $p['id'] ?>)" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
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

<?= view('admin/modals/poster', ['posters' => $posters ?? []]) ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/admin-dashboard.js') ?>?v=20270101"></script>
<?= $this->endSection() ?>
