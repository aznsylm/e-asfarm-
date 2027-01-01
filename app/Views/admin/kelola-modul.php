<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Modul Publik</h2>
        <button type="button" class="btn btn-primary btn-sm" onclick="tambahModul()">Tambah Modul</button>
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
                    <?php if (empty($moduls)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data modul publik.</td>
                    </tr>
                    <?php else: ?>
                    <?php
                    $no = 1 + (10 * (max(1, (int) ($_GET['page'] ?? 1)) - 1));
                    foreach ($moduls as $m):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <img src="<?= base_url('uploads/moduls/' . $m['thumbnail']) ?>" width="48" height="48" loading="lazy" class="rounded object-fit-cover" alt="<?= esc($m['title']) ?>" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2248%22 height=%2248%22%3E%3Crect fill=%22%23e2e8f0%22 width=%2248%22 height=%2248%22/%3E%3C/svg%3E'">
                        </td>
                        <td class="fw-semibold"><?= esc($m['title']) ?></td>
                        <td>
                            <?php if (! empty($m['categories'])): ?>
                                <?php foreach ($m['categories'] as $cat): ?>
                                    <span class="mz-badge mz-badge-neutral me-1"><?= esc($cat['name']) ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="mz-badge mz-badge-neutral"><?= esc($m['category']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= esc($m['link_drive']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-light btn-sm border" title="Buka Tautan" aria-label="Buka Tautan"><i class="bi bi-box-arrow-up-right"></i></a>
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-light btn-sm border" onclick="editModul(<?= (int) $m['id'] ?>)" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                            <button type="button" class="btn btn-light btn-sm border text-danger" onclick="hapusModul(<?= (int) $m['id'] ?>)" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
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

<?= view('admin/modals/modul') ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const baseUrl = window.location.origin;
const dataModuls = <?= json_encode($moduls ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script src="<?= base_url('assets/js/modul-handler.js') ?>?v=20270101"></script>
<?= $this->endSection() ?>
