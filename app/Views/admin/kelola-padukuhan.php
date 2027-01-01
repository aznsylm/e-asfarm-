<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Padukuhan</h2>
        <button type="button" class="btn btn-primary btn-sm" onclick="tambahPadukuhan()">Tambah Padukuhan</button>
    </div>
    <div class="card-body">
        <form method="get" action="<?= base_url('admin/padukuhan') ?>" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="search" name="q" data-live-search class="form-control form-control-sm"
                       value="<?= esc($search ?? '') ?>"
                       placeholder="Ketik nama padukuhan...">
            </div>
            <?php if (! empty($search)): ?>
            <div class="col-auto">
                <a href="<?= base_url('admin/padukuhan') ?>" class="btn btn-light btn-sm border">Reset</a>
            </div>
            <?php endif; ?>
        </form>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 48px;">No</th>
                        <th>Nama Padukuhan</th>
                        <th class="text-end" style="min-width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($padukuhan)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            <?= ! empty($search) ? 'Tidak ditemukan padukuhan "' . esc($search) . '".' : 'Belum ada data Padukuhan.' ?>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php $no = 1 + (10 * (max(1, (int) ($_GET['page'] ?? 1)) - 1)); foreach ($padukuhan as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td class="fw-semibold"><?= esc($p['nama_padukuhan']) ?></td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-light btn-sm border" onclick="editPadukuhan(<?= (int) $p['id'] ?>)" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                            <button type="button" class="btn btn-light btn-sm border text-danger" onclick="hapusPadukuhan(<?= (int) $p['id'] ?>)" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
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

<!-- Modal Padukuhan (Bootstrap 5) -->
<div class="modal fade" id="modalPadukuhan" tabindex="-1" aria-labelledby="titlePadukuhan" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titlePadukuhan">Tambah Padukuhan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formPadukuhan">
                <input type="hidden" id="padukuhanId">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nama Padukuhan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="nama_padukuhan" id="padukuhanName" required>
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
function tambahPadukuhan() {
    $('#padukuhanId').val('');
    $('#padukuhanName').val('');
    $('#titlePadukuhan').text('Tambah Padukuhan');
    window.bsModalShow('#modalPadukuhan');
}

function editPadukuhan(id) {
    $.get('<?= base_url('admin/padukuhan/get/') ?>' + id)
        .done(function(res) {
            if (res.success) {
                $('#padukuhanId').val(res.data.id);
                $('#padukuhanName').val(res.data.nama_padukuhan);
                $('#titlePadukuhan').text('Edit Padukuhan');
                window.bsModalShow('#modalPadukuhan');
            } else {
                window.showToast('error', res.message || 'Data tidak ditemukan.');
            }
        })
        .fail(function() {
            window.showToast('error', 'Gagal memuat data Padukuhan.');
        });
}

function hapusPadukuhan(id) {
    window.showConfirm({
        title: 'Hapus Padukuhan?',
        message: 'Padukuhan yang sedang digunakan oleh pasien atau admin tidak dapat dihapus.',
        confirmText: 'Ya, Hapus',
        variant: 'danger',
        onConfirm: function() {
            return $.post('<?= base_url('admin/padukuhan/delete/') ?>' + id)
                .done(function(res) {
                    if (res.success) {
                        window.showToast('success', res.message || 'Padukuhan dihapus.');
                        setTimeout(() => location.reload(), 650);
                    } else {
                        window.showToast('error', res.message || 'Gagal menghapus Padukuhan.');
                    }
                })
                .fail(function(xhr) {
                    window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghubungi server.');
                });
        }
    });
}

$('#formPadukuhan').on('submit', function(e) {
    e.preventDefault();
    const $form = $(this);
    if ($form.data('submitting')) return false;
    const $btn = $form.find('[type="submit"]');
    const orig = $btn.text();
    $form.data('submitting', true);
    $btn.prop('disabled', true).text('Menyimpan...');

    const id  = $('#padukuhanId').val();
    const url = id ? '<?= base_url('admin/padukuhan/update/') ?>' + id : '<?= base_url('admin/padukuhan/store') ?>';

    $.post(url, $form.serialize())
        .done(function(res) {
            if (res.success) {
                window.bsModalHide('#modalPadukuhan');
                window.showToast('success', res.message || 'Padukuhan disimpan.');
                setTimeout(() => location.reload(), 650);
            } else {
                const msg = res.message || (res.errors ? Object.values(res.errors).join(' • ') : 'Gagal menyimpan.');
                window.showToast('error', msg);
                $form.data('submitting', false);
                $btn.prop('disabled', false).text(orig);
            }
        })
        .fail(function(xhr) {
            $form.data('submitting', false);
            $btn.prop('disabled', false).text(orig);
            window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan. Silakan coba lagi.');
        });
});
</script>
<?= $this->endSection() ?>
