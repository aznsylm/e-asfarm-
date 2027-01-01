<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Tanya Jawab</h2>
        <button type="button" class="btn btn-primary btn-sm" onclick="tambahFaq()">Tambah Tanya Jawab</button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 48px;">No</th>
                        <th>Pertanyaan</th>
                        <th>Kategori</th>
                        <th class="text-end" style="min-width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($faqs)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada data tanya jawab.</td>
                    </tr>
                    <?php else: ?>
                    <?php
                    $no = 1 + (10 * (max(1, (int) ($_GET['page'] ?? 1)) - 1));
                    foreach ($faqs as $f):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc(mb_substr($f['pertanyaan'], 0, 80)) ?><?= mb_strlen($f['pertanyaan']) > 80 ? '...' : '' ?></td>
                        <td>
                            <?php if (! empty($f['categories'])): ?>
                                <?php foreach ($f['categories'] as $cat): ?>
                                    <span class="mz-badge mz-badge-neutral me-1"><?= esc($cat['name']) ?></span>
                                <?php endforeach; ?>
                            <?php elseif (! empty($f['category'])): ?>
                                <span class="mz-badge mz-badge-neutral"><?= esc($f['category']) ?></span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-light btn-sm border" onclick="editFaq(<?= (int) $f['id'] ?>)" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                            <button type="button" class="btn btn-light btn-sm border text-danger" onclick="hapusFaq(<?= (int) $f['id'] ?>)" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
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

<?= view('admin/modals/faq', ['faqs' => $faqs ?? []]) ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/admin-dashboard.js') ?>?v=20270101"></script>
<?= $this->endSection() ?>
