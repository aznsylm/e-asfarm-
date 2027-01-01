<?= $this->extend('layouts/adminlte_layout') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-4 mb-3">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-plus-circle mr-1"></i> Tambah Opsi Formulir</h3>
            </div>
            <form id="formOpsi">
                <div class="card-body">
                    <div id="opsiAlert"></div>
                    <div class="form-group">
                        <label class="small font-weight-bold">Grup Opsi *</label>
                        <select name="grup_opsi" class="form-control form-control-sm" required>
                            <?php foreach ($grupLabels as $k => $v): ?>
                                <option value="<?= esc($k) ?>"><?= esc($v) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">Label Pilihan (Tampil di UI) *</label>
                        <input type="text" name="label_opsi" class="form-control form-control-sm" required placeholder="cth: Kompres bawang merah">
                    </div>
                    <div class="row">
                        <div class="col-7 form-group mb-0">
                            <label class="small font-weight-bold">Kode Unik (Opsional)</label>
                            <input type="text" name="kode_opsi" class="form-control form-control-sm" placeholder="Otomatis jika kosong">
                        </div>
                        <div class="col-5 form-group mb-0">
                            <label class="small font-weight-bold">Urutan</label>
                            <input type="number" min="1" name="urutan" class="form-control form-control-sm" value="10">
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary btn-sm btn-block"><i class="fas fa-save mr-1"></i> Simpan Opsi</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <?php foreach ($grupLabels as $grupKey => $grupTitle): ?>
            <?php $items = $opsiGrouped[$grupKey] ?? []; ?>
            <div class="card mb-3">
                <div class="card-header py-2 d-flex justify-content-between align-items-center">
                    <strong class="small text-primary"><?= esc($grupTitle) ?></strong>
                    <span class="badge badge-light"><?= count($items) ?> opsi</span>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-sm mb-0">
                        <tbody>
                            <?php foreach ($items as $op): ?>
                                <tr>
                                    <td style="width:45px;" class="text-center text-muted small"><?= (int) $op['urutan'] ?></td>
                                    <td class="small"><?= esc($op['label_opsi']) ?> <code class="ml-1 text-muted"><?= esc($op['kode_opsi']) ?></code></td>
                                    <td style="width:110px;" class="text-right text-nowrap">
                                        <button type="button" class="btn btn-sm <?= (int) $op['aktif'] === 1 ? 'btn-success' : 'btn-secondary' ?> js-toggle-opsi" data-id="<?= (int) $op['id'] ?>">
                                            <?= (int) $op['aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    $('#formOpsi').on('submit', function (e) {
        e.preventDefault();
        $.post('<?= base_url('admin/kelola-kelas/opsi/simpan') ?>', $(this).serialize())
            .done(function (res) { if (res.status === 'sukses') window.location.reload(); })
            .fail(function (xhr) {
                $('#opsiAlert').html('<div class="alert alert-danger py-2 small">' + ((xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal menyimpan opsi.') + '</div>');
            });
    });

    $('.js-toggle-opsi').on('click', function () {
        $.post('<?= base_url('admin/kelola-kelas/opsi/toggle') ?>/' + $(this).data('id'))
            .done(function () { window.location.reload(); });
    });
});
</script>
<?= $this->endSection() ?>
