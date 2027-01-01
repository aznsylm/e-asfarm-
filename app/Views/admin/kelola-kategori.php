<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<?php
$tabs = [
    ['id' => 'artikel',    'type' => 'artikel',     'label' => 'Artikel',      'rows' => $kategoriartikel ?? []],
    ['id' => 'tanyajawab', 'type' => 'tanya_jawab', 'label' => 'Tanya Jawab',  'rows' => $kategoritanyajawab ?? []],
    ['id' => 'poster',     'type' => 'poster',      'label' => 'Poster',       'rows' => $kategoriposter ?? []],
    ['id' => 'modul',      'type' => 'modul',       'label' => 'Modul Publik', 'rows' => $kategorimodul ?? []],
];
?>

<div class="card">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs flex-wrap" role="tablist">
            <?php foreach ($tabs as $idx => $tab): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $idx === 0 ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#<?= $tab['id'] ?>" type="button" role="tab">
                    <?= esc($tab['label']) ?>
                </button>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">
            <?php foreach ($tabs as $idx => $tab): ?>
            <div class="tab-pane fade <?= $idx === 0 ? 'show active' : '' ?>" id="<?= $tab['id'] ?>" role="tabpanel">
                <div class="mb-3">
                    <button type="button" class="btn btn-primary btn-sm" onclick="tambahKategori('<?= $tab['type'] ?>')">Tambah Kategori <?= esc($tab['label']) ?></button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 48px;">No</th>
                                <th>Nama Kategori</th>
                                <th>Slug</th>
                                <th>Status</th>
                                <th class="text-end" style="min-width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($tab['rows'])): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada kategori untuk <?= esc($tab['label']) ?>.</td>
                            </tr>
                            <?php else: ?>
                            <?php $no = 1; foreach ($tab['rows'] as $k):
                                $isAktif = ! isset($k['is_active']) || (int) $k['is_active'] === 1;
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="fw-semibold"><?= esc($k['name']) ?></td>
                                <td><code class="small"><?= esc($k['slug']) ?></code></td>
                                <td>
                                    <span class="mz-badge <?= $isAktif ? 'mz-badge-success' : 'mz-badge-danger' ?>">
                                        <?= $isAktif ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-light btn-sm border" onclick="editKategori(<?= (int) $k['id'] ?>)" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="btn btn-light btn-sm border text-danger" onclick="hapusKategori(<?= (int) $k['id'] ?>)" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Modal Kategori (Bootstrap 5) -->
<div class="modal fade" id="modalKategori" tabindex="-1" aria-labelledby="titleKategori" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titleKategori">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formKategori">
                <input type="hidden" id="kategoriId">
                <input type="hidden" id="kategoriType">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="kategoriName" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function tambahKategori(type) {
    $('#kategoriId').val('');
    $('#kategoriType').val(type);
    $('#kategoriName').val('');
    $('#titleKategori').text('Tambah Kategori');
    window.bsModalShow('#modalKategori');
}

function editKategori(id) {
    $.get('<?= base_url('admin/kategori/get/') ?>' + id)
        .done(function(res) {
            if (res.success) {
                $('#kategoriId').val(res.data.id);
                $('#kategoriType').val(res.data.type);
                $('#kategoriName').val(res.data.name);
                $('#titleKategori').text('Edit Kategori');
                window.bsModalShow('#modalKategori');
            } else {
                window.showToast('error', res.message || 'Kategori tidak ditemukan.');
            }
        })
        .fail(function() {
            window.showToast('error', 'Gagal memuat data kategori.');
        });
}

function hapusKategori(id) {
    window.showConfirm({
        title: 'Hapus Kategori?',
        message: 'Kategori yang masih digunakan konten tidak dapat dihapus.',
        confirmText: 'Ya, Hapus',
        variant: 'danger',
        onConfirm: function() {
            return $.post('<?= base_url('admin/kategori/hapus/') ?>' + id)
                .done(function(res) {
                    if (res.success) {
                        window.showToast('success', res.message || 'Kategori dihapus.');
                        setTimeout(() => location.reload(), 650);
                    } else {
                        window.showToast('error', res.message || 'Gagal menghapus kategori.');
                    }
                })
                .fail(function(xhr) {
                    window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghubungi server.');
                });
        }
    });
}

$('#formKategori').on('submit', function(e) {
    e.preventDefault();
    const $form = $(this);
    if ($form.data('submitting')) return false;
    const $btn = $form.find('[type="submit"]');
    const orig = $btn.text();
    $form.data('submitting', true);
    $btn.prop('disabled', true).text('Menyimpan...');

    const id  = $('#kategoriId').val();
    const url = id ? '<?= base_url('admin/kategori/ubah/') ?>' + id : '<?= base_url('admin/kategori/tambah') ?>';

    $.ajax({
        url: url,
        type: 'POST',
        data: { name: $('#kategoriName').val(), type: $('#kategoriType').val() },
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                window.bsModalHide('#modalKategori');
                window.showToast('success', res.message || 'Kategori disimpan.');
                setTimeout(() => location.reload(), 650);
            } else {
                const msg = res.message || (res.errors ? Object.values(res.errors).join(' • ') : 'Gagal menyimpan.');
                window.showToast('error', msg);
                $form.data('submitting', false);
                $btn.prop('disabled', false).text(orig);
            }
        },
        error: function(xhr) {
            $form.data('submitting', false);
            $btn.prop('disabled', false).text(orig);
            window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan. Silakan coba lagi.');
        }
    });
});
</script>
<?= $this->endSection() ?>
