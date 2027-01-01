<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Data Tanya Jawab</h3>
        <button class="btn btn-primary btn-sm" onclick="tambahFaq()">
            <i class="fas fa-plus mr-1"></i> Tambah
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pertanyaan</th>
                        <th>Kategori</th>
                        <th style="min-width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1 + (10 * ((isset($_GET['page']) ? (int) $_GET['page'] : 1) - 1));
                    foreach ($faqs as $f):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc(mb_substr($f['pertanyaan'], 0, 60)) ?>...</td>
                        <td>
                            <?php if (! empty($f['categories'])): ?>
                                <?php foreach ($f['categories'] as $cat): ?>
                                    <span class="badge badge-success mr-1"><?= esc($cat['name']) ?></span>
                                <?php endforeach; ?>
                            <?php elseif (! empty($f['category'])): ?>
                                <span class="badge badge-secondary"><?= esc($f['category']) ?></span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-warning btn-sm" onclick="editFaq(<?= $f['id'] ?>)" title="Edit"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-danger btn-sm" onclick="hapusFaq(<?= $f['id'] ?>)" title="Hapus"><i class="fas fa-trash"></i></button>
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
<?= view('admin/modals/faq', ['faqs' => $faqs ?? []]) ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/admin-dashboard.js') ?>"></script>
<?= $this->endSection() ?>
