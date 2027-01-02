<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<?php
$activeArtTab = isset($_GET['page_pending']) ? 'pending' : (isset($_GET['page_rejected']) ? 'rejected' : 'approved');
$pendingTotal = (isset($pagerPending) && $pagerPending) ? (int) $pagerPending->getTotal('pending') : count($pendingArticles ?? []);
?>

<div class="card">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs flex-wrap" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $activeArtTab === 'approved' ? 'active' : '' ?>" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved" type="button" role="tab">
                    Diterbitkan
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $activeArtTab === 'pending' ? 'active' : '' ?>" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                    Menunggu (<?= $pendingTotal ?>)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $activeArtTab === 'rejected' ? 'active' : '' ?>" id="rejected-tab" data-bs-toggle="tab" data-bs-target="#rejected" type="button" role="tab">
                    Ditolak
                </button>
            </li>
        </ul>
        <button type="button" class="btn btn-primary btn-sm" onclick="tambahArtikel()">Tambah Artikel</button>
    </div>

    <div class="card-body">
        <div class="tab-content">
            <!-- Tab Diterbitkan -->
            <div class="tab-pane fade <?= $activeArtTab === 'approved' ? 'show active' : '' ?>" id="approved" role="tabpanel">
                <?php if (empty($approvedArticles)): ?>
                    <div class="text-muted text-center py-4">Belum ada artikel yang diterbitkan.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 48px;">No</th>
                                <th style="width: 72px;">Gambar</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Penulis</th>
                                <th>Tanggal</th>
                                <th class="text-end" style="min-width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1 + (10 * (max(1, (int) ($_GET['page_approved'] ?? 1)) - 1));
                            foreach ($approvedArticles as $a):
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <img src="<?= base_url('uploads/articles/' . $a['image']) ?>" width="56" height="42" loading="lazy" class="rounded object-fit-cover" alt="" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2256%22 height=%2242%22%3E%3Crect fill=%22%23e2e8f0%22 width=%2256%22 height=%2242%22/%3E%3C/svg%3E'">
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= esc($a['title']) ?></div>
                                    <div class="small text-muted"><?= number_format((int) ($a['views'] ?? 0)) ?> pembaca</div>
                                </td>
                                <td>
                                    <?php if (! empty($a['categories'])): ?>
                                        <?php foreach ($a['categories'] as $cat): ?>
                                            <span class="mz-badge mz-badge-neutral me-1"><?= esc($cat['name']) ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="mz-badge mz-badge-neutral"><?= esc($a['category']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($a['author_name']) ?></td>
                                <td class="text-nowrap small text-muted"><?= date('d/m/Y', strtotime($a['created_at'] ?? 'now')) ?></td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-light btn-sm border" onclick="previewArtikel(<?= (int) $a['id'] ?>)" title="Pratinjau" aria-label="Pratinjau"><i class="bi bi-eye"></i></button>
                                    <button type="button" class="btn btn-light btn-sm border" onclick="editArtikel(<?= (int) $a['id'] ?>)" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="btn btn-light btn-sm border text-danger" onclick="hapusArtikel(<?= (int) $a['id'] ?>)" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($pagerApproved): ?>
                <div class="mt-3"><?= $pagerApproved->links('approved') ?></div>
                <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Tab Menunggu Persetujuan -->
            <div class="tab-pane fade <?= $activeArtTab === 'pending' ? 'show active' : '' ?>" id="pending" role="tabpanel">
                <?php if (empty($pendingArticles)): ?>
                    <div class="text-muted text-center py-4">Tidak ada artikel yang menunggu persetujuan.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 48px;">No</th>
                                <th style="width: 72px;">Gambar</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Penulis</th>
                                <th>Tanggal</th>
                                <th class="text-end" style="min-width: 130px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1 + (10 * (max(1, (int) ($_GET['page_pending'] ?? 1)) - 1));
                            foreach ($pendingArticles as $p):
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <img src="<?= base_url('uploads/articles/' . $p['image']) ?>" width="56" height="42" loading="lazy" class="rounded object-fit-cover" alt="" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2256%22 height=%2242%22%3E%3Crect fill=%22%23e2e8f0%22 width=%2256%22 height=%2242%22/%3E%3C/svg%3E'">
                                </td>
                                <td class="fw-semibold"><?= esc($p['title']) ?></td>
                                <td>
                                    <?php if (! empty($p['categories'])): ?>
                                        <?php foreach ($p['categories'] as $cat): ?>
                                            <span class="mz-badge mz-badge-warning me-1"><?= esc($cat['name']) ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="mz-badge mz-badge-warning"><?= esc($p['category']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($p['author_name']) ?></td>
                                <td class="text-nowrap small text-muted"><?= date('d/m/Y', strtotime($p['created_at'] ?? 'now')) ?></td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-light btn-sm border" onclick="previewArtikel(<?= (int) $p['id'] ?>)" title="Pratinjau" aria-label="Pratinjau"><i class="bi bi-eye"></i></button>
                                    <button type="button" class="btn btn-light btn-sm border" onclick="editArtikel(<?= (int) $p['id'] ?>)" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="btn btn-light btn-sm border text-success" onclick="setujuiArtikel(<?= (int) $p['id'] ?>)" title="Setujui" aria-label="Setujui"><i class="bi bi-check-lg"></i></button>
                                    <button type="button" class="btn btn-light btn-sm border text-danger" onclick="tolakArtikel(<?= (int) $p['id'] ?>)" title="Tolak" aria-label="Tolak"><i class="bi bi-x-lg"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($pagerPending): ?>
                <div class="mt-3"><?= $pagerPending->links('pending') ?></div>
                <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Tab Ditolak -->
            <div class="tab-pane fade <?= $activeArtTab === 'rejected' ? 'show active' : '' ?>" id="rejected" role="tabpanel">
                <?php if (empty($rejectedArticles)): ?>
                    <div class="text-muted text-center py-4">Tidak ada artikel yang ditolak.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 48px;">No</th>
                                <th style="width: 72px;">Gambar</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Penulis</th>
                                <th>Tanggal</th>
                                <th class="text-end" style="min-width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1 + (10 * (max(1, (int) ($_GET['page_rejected'] ?? 1)) - 1));
                            foreach ($rejectedArticles as $r):
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <img src="<?= base_url('uploads/articles/' . $r['image']) ?>" width="56" height="42" loading="lazy" class="rounded object-fit-cover" alt="" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2256%22 height=%2242%22%3E%3Crect fill=%22%23e2e8f0%22 width=%2256%22 height=%2242%22/%3E%3C/svg%3E'">
                                </td>
                                <td class="fw-semibold"><?= esc($r['title']) ?></td>
                                <td>
                                    <?php if (! empty($r['categories'])): ?>
                                        <?php foreach ($r['categories'] as $cat): ?>
                                            <span class="mz-badge mz-badge-danger me-1"><?= esc($cat['name']) ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="mz-badge mz-badge-danger"><?= esc($r['category']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($r['author_name']) ?></td>
                                <td class="text-nowrap small text-muted"><?= date('d/m/Y', strtotime($r['created_at'] ?? 'now')) ?></td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-light btn-sm border" onclick="previewArtikel(<?= (int) $r['id'] ?>)" title="Pratinjau" aria-label="Pratinjau"><i class="bi bi-eye"></i></button>
                                    <button type="button" class="btn btn-light btn-sm border" onclick="editArtikel(<?= (int) $r['id'] ?>)" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="btn btn-light btn-sm border text-danger" onclick="hapusArtikel(<?= (int) $r['id'] ?>)" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($pagerRejected): ?>
                <div class="mt-3"><?= $pagerRejected->links('rejected') ?></div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= view('admin/modals/artikel', ['articles' => $articles ?? []]) ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>
<script>
$(function () {
    if ($.fn.summernote && $('#contentArtikel').length) {
        $('#contentArtikel').summernote({
            height: 260,
            placeholder: 'Tulis konten artikel di sini...',
            styleTags: ['p', 'blockquote', 'h3', 'h4', 'h5'],
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link']],
                ['view', ['codeview']]
            ]
        });
    }
});
</script>
<script src="<?= base_url('assets/js/admin-dashboard.js') ?>?v=20270105"></script>
<?= $this->endSection() ?>
