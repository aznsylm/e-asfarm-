<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Artikel Saya</h2>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= route_to('pengguna.dashboard') ?>" class="btn btn-light btn-sm border">Kembali</a>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalArtikel">Buat Artikel Baru</button>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (! empty($artikelSaya)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 48px;">No</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($artikelSaya as $artikel):
                            $status = (string) ($artikel['status'] ?? 'draft');
                            $badgeClass = match ($status) {
                                'approved' => 'mz-badge-success',
                                'pending'  => 'mz-badge-warning',
                                'rejected' => 'mz-badge-danger',
                                default    => 'mz-badge-neutral',
                            };
                            $statusText = match ($status) {
                                'approved' => 'Terbit',
                                'pending'  => 'Menunggu',
                                'rejected' => 'Ditolak',
                                default    => 'Draft',
                            };
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($artikel['title']) ?></div>
                                <?php if ($status === 'approved' && ! empty($artikel['approved_at'])): ?>
                                    <div class="small text-muted">Disetujui <?= date('d/m/Y', strtotime($artikel['approved_at'])) ?></div>
                                <?php elseif ($status === 'pending'): ?>
                                    <div class="small text-muted">Sedang ditinjau admin</div>
                                <?php elseif ($status === 'rejected'): ?>
                                    <div class="small text-danger">Perlu perbaikan sebelum terbit</div>
                                <?php endif; ?>
                            </td>
                            <td><span class="mz-badge mz-badge-neutral"><?= esc($artikel['category']) ?></span></td>
                            <td><span class="mz-badge <?= $badgeClass ?>"><?= $statusText ?></span></td>
                            <td class="text-nowrap small text-muted"><?= date('d/m/Y', strtotime($artikel['created_at'])) ?></td>
                            <td class="text-end text-nowrap">
                                <?php if ($status === 'approved'): ?>
                                    <a href="<?= base_url('artikel/baca/' . ($artikel['slug'] ?: $artikel['id'])) ?>" class="btn btn-light btn-sm border" target="_blank">Lihat</a>
                                <?php endif; ?>
                                <?php if (in_array($status, ['pending', 'rejected'], true)): ?>
                                    <button type="button" class="btn btn-light btn-sm border" onclick="editArtikel(<?= (int) $artikel['id'] ?>)">Edit</button>
                                <?php endif; ?>
                                <?php if ($status === 'rejected'): ?>
                                    <button type="button" class="btn btn-light btn-sm border text-danger" onclick="hapusArtikel(<?= (int) $artikel['id'] ?>)">Hapus</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($pager): ?>
                <div class="card-footer"><?= $pager->links() ?></div>
            <?php endif; ?>
        <?php else: ?>
            <div class="text-center py-5 px-3">
                <p class="fw-semibold mb-1">Belum ada artikel</p>
                <p class="text-muted small mb-3">Bagikan pengalaman atau tulisan kesehatan Anda untuk dibaca warga lain.</p>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalArtikel">Buat Artikel Pertama</button>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Artikel (Bootstrap 5 + Summernote BS5) -->
<div class="modal fade" id="modalArtikel" tabindex="-1" aria-labelledby="titleArtikel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titleArtikel">Buat Artikel Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formArtikel" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" id="artikelId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select" name="category" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($artikelCategories as $cat): ?>
                                <option value="<?= esc($cat['name']) ?>"><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Konten <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="content" id="contentArtikel" rows="5" required></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Gambar <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" name="image" id="imageArtikel" accept="image/jpeg,image/jpg,image/png,image/webp" required>
                        <small class="text-muted">Format: JPG, PNG, WEBP · Maksimal 2 MB</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm" id="btnSubmitArtikel">Simpan Artikel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>
<script>
const artikelBaseUrl = '<?= rtrim(base_url(), '/') ?>';
const artikelSaya    = <?= json_encode($artikelSaya ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

$(function () {
    $('#contentArtikel').summernote({
        height: 240,
        placeholder: 'Tulis isi artikel di sini...',
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link']]
        ]
    });

    $('#formArtikel').on('submit', function (e) {
        e.preventDefault();
        const $form = $(this);
        if ($form.data('submitting')) return;

        $('#contentArtikel').val($('#contentArtikel').summernote('code') || '');

        const id  = $('#artikelId').val();
        const url = id ? `${artikelBaseUrl}/pengguna/artikel/ubah/${id}` : `${artikelBaseUrl}/pengguna/artikel/tambah`;
        const $btn = $('#btnSubmitArtikel');

        $form.data('submitting', true);
        $btn.prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    window.bsModalHide('#modalArtikel');
                    window.showToast('success', res.message || 'Artikel berhasil dikirim.');
                    setTimeout(() => location.reload(), 650);
                } else {
                    const msg = res.errors ? Object.values(res.errors).join(' • ') : (res.message || 'Gagal menyimpan artikel.');
                    window.showToast('error', msg);
                    $form.data('submitting', false);
                    $btn.prop('disabled', false).text('Simpan Artikel');
                }
            },
            error: function (xhr) {
                const msg = xhr.status === 401 || xhr.status === 403
                    ? 'Sesi Anda berakhir. Silakan muat ulang halaman dan masuk kembali.'
                    : ((xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan saat menyimpan artikel.');
                window.showToast('error', msg);
                $form.data('submitting', false);
                $btn.prop('disabled', false).text('Simpan Artikel');
            }
        });
    });

    $('#modalArtikel').on('hidden.bs.modal', function () {
        $('#formArtikel')[0].reset();
        $('#artikelId').val('');
        $('#titleArtikel').text('Buat Artikel Baru');
        $('#imageArtikel').attr('required', 'required');
        $('#contentArtikel').summernote('code', '');
    });
});

function editArtikel(id) {
    const article = artikelSaya.find(a => a.id == id);
    if (!article) return;
    $('#titleArtikel').text('Edit Artikel');
    $('#artikelId').val(article.id);
    $('[name="title"]').val(article.title);
    $('[name="category"]').val(article.category);
    $('#contentArtikel').summernote('code', article.content || '');
    $('#imageArtikel').removeAttr('required');
    window.bsModalShow('#modalArtikel');
}

function hapusArtikel(id) {
    window.showConfirm({
        title: 'Hapus Artikel?',
        message: 'Artikel yang dihapus tidak dapat dikembalikan.',
        confirmText: 'Ya, Hapus',
        variant: 'danger',
        onConfirm: function () {
            return $.post(`${artikelBaseUrl}/pengguna/artikel/hapus/${id}`)
                .done(function (res) {
                    if (res.success) {
                        window.showToast('success', res.message || 'Artikel dihapus.');
                        setTimeout(() => location.reload(), 650);
                    } else {
                        window.showToast('error', res.message || 'Gagal menghapus artikel.');
                    }
                })
                .fail(function () {
                    window.showToast('error', 'Terjadi kesalahan saat menghapus artikel.');
                });
        }
    });
}
</script>
<?= $this->endSection() ?>
