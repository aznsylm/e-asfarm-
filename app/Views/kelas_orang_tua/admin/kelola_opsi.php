<?= $this->extend('layouts/adminlte_layout') ?>

<?= $this->section('content') ?>
<?php
$tkbKeys  = ['periode_tkb', 'frekuensi_ispa', 'nafsu_makan'];
$obatKeys = ['keluhan', 'alat_takar', 'antibiotik', 'etnomedisin', 'herbal', 'cek_klik', 'non_obat'];
$firstKey = array_key_first($grupLabels) ?: 'periode_tkb';
?>

<div class="row g-3">
    <!-- Panel Kiri: Navigasi Kategori Ringkas (Tanpa Scroll Panjang) -->
    <div class="col-lg-4">
        <div class="card border">
            <div class="card-header bg-white border-bottom py-3">
                <h2 class="card-title mb-0">Kategori Opsi Formulir</h2>
                <div class="small text-muted mt-1">Pilih kategori untuk mengelola pilihan yang tampil di form pasien.</div>
            </div>
            <div class="card-body p-2">
                <!-- Dropdown cepat untuk Mobile -->
                <div class="d-lg-none p-2">
                    <label for="mobileGrupSelect" class="form-label small fw-semibold mb-1">Pilih Kategori</label>
                    <select id="mobileGrupSelect" class="form-select form-select-sm">
                        <optgroup label="Form Tumbuh Kembang">
                            <?php foreach ($tkbKeys as $k): if (! isset($grupLabels[$k])) continue; ?>
                                <option value="<?= esc($k) ?>"><?= esc($grupLabels[$k]) ?> (<?= count($opsiGrouped[$k] ?? []) ?>)</option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Form Obat &amp; Herbal">
                            <?php foreach ($obatKeys as $k): if (! isset($grupLabels[$k])) continue; ?>
                                <option value="<?= esc($k) ?>"><?= esc($grupLabels[$k]) ?> (<?= count($opsiGrouped[$k] ?? []) ?>)</option>
                            <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>

                <!-- Daftar kategori untuk Desktop -->
                <div class="d-none d-lg-block">
                    <div class="px-2 pt-2 pb-1 small fw-semibold text-muted text-uppercase" style="font-size: 0.72rem;">Form Tumbuh Kembang</div>
                    <div class="list-group list-group-flush mb-2">
                        <?php foreach ($tkbKeys as $k): if (! isset($grupLabels[$k])) continue; ?>
                            <button type="button"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2 px-3 rounded border-0 mb-1 js-select-grup <?= $k === $firstKey ? 'active' : '' ?>"
                                    data-grup="<?= esc($k) ?>">
                                <span class="small fw-semibold"><?= esc($grupLabels[$k]) ?></span>
                                <span class="badge rounded-pill <?= $k === $firstKey ? 'text-bg-light text-primary' : 'text-bg-light text-secondary border' ?>"><?= count($opsiGrouped[$k] ?? []) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="px-2 pt-2 pb-1 small fw-semibold text-muted text-uppercase" style="font-size: 0.72rem;">Form Obat &amp; Herbal</div>
                    <div class="list-group list-group-flush">
                        <?php foreach ($obatKeys as $k): if (! isset($grupLabels[$k])) continue; ?>
                            <button type="button"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2 px-3 rounded border-0 mb-1 js-select-grup"
                                    data-grup="<?= esc($k) ?>">
                                <span class="small fw-semibold"><?= esc($grupLabels[$k]) ?></span>
                                <span class="badge rounded-pill text-bg-light text-secondary border"><?= count($opsiGrouped[$k] ?? []) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Kanan: Hanya 1 Tabel Kategori Aktif -->
    <div class="col-lg-8">
        <?php foreach ($grupLabels as $grupKey => $grupTitle): ?>
            <?php $items = $opsiGrouped[$grupKey] ?? []; ?>
            <div class="card border js-grup-panel <?= $grupKey === $firstKey ? '' : 'd-none' ?>" data-grup-panel="<?= esc($grupKey) ?>">
                <div class="card-header bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                    <div>
                        <h3 class="card-title mb-0"><?= esc($grupTitle) ?></h3>
                        <div class="small text-muted mt-1"><?= count($items) ?> pilihan terdaftar</div>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm js-open-tambah-opsi" data-grup="<?= esc($grupKey) ?>" data-label="<?= esc($grupTitle) ?>">
                        Tambah Opsi
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width:64px;">Urut</th>
                                    <th>Label Pilihan</th>
                                    <th class="text-center" style="width:110px;">Status</th>
                                    <th class="text-end" style="width:170px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($items)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4 small">Belum ada opsi pada kategori ini.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($items as $op): ?>
                                        <tr>
                                            <td class="text-center text-muted small"><?= (int) $op['urutan'] ?></td>
                                            <td>
                                                <div class="small fw-semibold text-dark"><?= esc($op['label_opsi']) ?></div>
                                                <div class="small text-muted"><code><?= esc($op['kode_opsi']) ?></code></div>
                                            </td>
                                            <td class="text-center">
                                                <button type="button"
                                                        class="btn btn-sm <?= (int) $op['aktif'] === 1 ? 'btn-outline-success' : 'btn-outline-secondary' ?> js-toggle-opsi"
                                                        data-id="<?= (int) $op['id'] ?>">
                                                    <?= (int) $op['aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                                                </button>
                                            </td>
                                            <td class="text-end text-nowrap">
                                                <button type="button"
                                                        class="btn btn-light btn-sm border js-edit-opsi"
                                                        data-id="<?= (int) $op['id'] ?>"
                                                        data-label="<?= esc($op['label_opsi'], 'attr') ?>"
                                                        data-urutan="<?= (int) $op['urutan'] ?>"
                                                        data-grup-title="<?= esc($grupTitle, 'attr') ?>"
                                                        title="Ubah Opsi" aria-label="Ubah Opsi">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-light btn-sm border text-danger js-hapus-opsi"
                                                        data-id="<?= (int) $op['id'] ?>"
                                                        data-label="<?= esc($op['label_opsi'], 'attr') ?>"
                                                        title="Hapus Opsi" aria-label="Hapus Opsi">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-top small text-muted py-2">
                    Opsi yang sudah pernah dipilih pasien pada riwayat tidak dapat dihapus permanen; gunakan tombol status untuk menonaktifkan.
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal Tambah / Ubah Opsi -->
<div class="modal fade" id="modalOpsi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formOpsi" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="modalOpsiTitle">Tambah Opsi Formulir</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="opsiId" value="">
                <input type="hidden" name="grup_opsi" id="opsiGrupInput" value="<?= esc($firstKey) ?>">
                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1">Kategori</label>
                    <input type="text" id="opsiGrupLabelDisplay" class="form-control form-control-sm bg-light" readonly>
                </div>
                <div class="mb-3">
                    <label for="opsiLabelInput" class="form-label small fw-semibold mb-1">Label Pilihan <span class="text-danger">*</span></label>
                    <input type="text" name="label_opsi" id="opsiLabelInput" minlength="2" maxlength="255" class="form-control form-control-sm" placeholder="Contoh: Kompres bawang merah" required>
                </div>
                <div class="row g-3">
                    <div class="col-7" id="wrapKodeOpsi">
                        <label for="opsiKodeInput" class="form-label small fw-semibold mb-1">Kode Unik <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="text" name="kode_opsi" id="opsiKodeInput" maxlength="60" class="form-control form-control-sm" placeholder="Otomatis jika kosong">
                    </div>
                    <div class="col-5">
                        <label for="opsiUrutanInput" class="form-label small fw-semibold mb-1">Urutan</label>
                        <input type="number" min="1" max="999" name="urutan" id="opsiUrutanInput" class="form-control form-control-sm" value="10" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm" id="btnSimpanOpsi">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    var OPSI_TAB_KEY = 'kot_admin_opsi_grup';

    function showGrup(grupKey) {
        if (!$('.js-grup-panel[data-grup-panel="' + grupKey + '"]').length) return;
        $('.js-grup-panel').addClass('d-none');
        $('.js-grup-panel[data-grup-panel="' + grupKey + '"]').removeClass('d-none');

        $('.js-select-grup').removeClass('active').find('.badge').removeClass('text-primary').addClass('text-secondary border');
        var $activeBtn = $('.js-select-grup[data-grup="' + grupKey + '"]');
        $activeBtn.addClass('active').find('.badge').removeClass('text-secondary border').addClass('text-primary');

        $('#mobileGrupSelect').val(grupKey);
        try { sessionStorage.setItem(OPSI_TAB_KEY, grupKey); } catch (e) {}
    }

    var savedGrup = '';
    try { savedGrup = sessionStorage.getItem(OPSI_TAB_KEY) || ''; } catch (e) {}
    if (savedGrup) showGrup(savedGrup);

    $('.js-select-grup').on('click', function () {
        showGrup($(this).data('grup'));
    });

    $('#mobileGrupSelect').on('change', function () {
        showGrup($(this).val());
    });

    $('.js-open-tambah-opsi').on('click', function () {
        $('#opsiId').val('');
        $('#modalOpsiTitle').text('Tambah Opsi Formulir');
        $('#opsiGrupInput').val($(this).data('grup'));
        $('#opsiGrupLabelDisplay').val($(this).data('label'));
        $('#opsiLabelInput').val('');
        $('#opsiKodeInput').val('');
        $('#opsiUrutanInput').val('10');
        $('#wrapKodeOpsi').removeClass('d-none');
        $('#btnSimpanOpsi').prop('disabled', false).text('Simpan');
        window.bsModalShow('#modalOpsi');
    });

    $('.js-edit-opsi').on('click', function () {
        $('#opsiId').val($(this).data('id'));
        $('#modalOpsiTitle').text('Ubah Opsi Formulir');
        $('#opsiGrupLabelDisplay').val($(this).data('grup-title'));
        $('#opsiLabelInput').val($(this).data('label'));
        $('#opsiUrutanInput').val($(this).data('urutan'));
        $('#wrapKodeOpsi').addClass('d-none');
        $('#btnSimpanOpsi').prop('disabled', false).text('Simpan Perubahan');
        window.bsModalShow('#modalOpsi');
    });

    $('#formOpsi').on('submit', function (e) {
        e.preventDefault();
        var id = $('#opsiId').val();
        var url = id
            ? '<?= base_url('admin/kelola-kelas/opsi/ubah') ?>/' + id
            : '<?= base_url('admin/kelola-kelas/opsi/simpan') ?>';
        $('#btnSimpanOpsi').prop('disabled', true).text('Menyimpan...');

        $.post(url, $(this).serialize())
            .done(function (res) {
                if (res && res.status === 'sukses') {
                    window.bsModalHide('#modalOpsi');
                    window.showToast('success', res.pesan || 'Opsi disimpan.');
                    setTimeout(function () { window.location.reload(); }, 600);
                } else {
                    window.showToast('error', (res && res.pesan) || 'Gagal menyimpan opsi.');
                    $('#btnSimpanOpsi').prop('disabled', false).text('Simpan');
                }
            })
            .fail(function (xhr) {
                window.showToast('error', (xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal menyimpan opsi.');
                $('#btnSimpanOpsi').prop('disabled', false).text('Simpan');
            });
    });

    $('.js-toggle-opsi').on('click', function () {
        var $btn = $(this);
        $btn.prop('disabled', true);
        $.post('<?= base_url('admin/kelola-kelas/opsi/toggle') ?>/' + $btn.data('id'))
            .done(function (res) {
                window.showToast('success', (res && res.pesan) || 'Status opsi diperbarui.');
                setTimeout(function () { window.location.reload(); }, 600);
            })
            .fail(function (xhr) {
                $btn.prop('disabled', false);
                window.showToast('error', (xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal mengubah status opsi.');
            });
    });

    $('.js-hapus-opsi').on('click', function () {
        var id = $(this).data('id');
        var lbl = $(this).data('label');
        window.showConfirm({
            title: 'Hapus Opsi Formulir?',
            message: 'Opsi "' + lbl + '" akan dihapus permanen jika belum pernah dipakai pada riwayat pasien.',
            confirmText: 'Ya, Hapus',
            variant: 'danger',
            onConfirm: function () {
                return $.post('<?= base_url('admin/kelola-kelas/opsi/hapus') ?>/' + id)
                    .done(function (res) {
                        window.showToast('success', (res && res.pesan) || 'Opsi dihapus.');
                        setTimeout(function () { window.location.reload(); }, 600);
                    })
                    .fail(function (xhr) {
                        window.showToast('error', (xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal menghapus opsi.');
                    });
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
