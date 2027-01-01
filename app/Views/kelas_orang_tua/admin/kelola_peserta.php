<?= $this->extend('layouts/adminlte_layout') ?>

<?= $this->section('content') ?>

<div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-user-friends mr-2"></i>Daftar Peserta Kelas Orang Tua
            <?php if (! $isSuperAdmin): ?>
                <span class="badge badge-info ml-2">Padukuhan Anda</span>
            <?php endif; ?>
        </h3>
        <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalTambahPeserta">
            <i class="fas fa-user-plus mr-1"></i> Daftarkan Peserta
        </button>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover table-sm">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Nama Orang Tua</th>
                    <th>Akun / Email</th>
                    <th>No. WA</th>
                    <th>Padukuhan</th>
                    <th>Anak &amp; Tgl Lahir</th>
                    <th class="text-center">Status Akses</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pesertaList)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada peserta terdaftar.</td></tr>
                <?php else: ?>
                    <?php foreach ($pesertaList as $idx => $p): ?>
                        <?php $anak = $anakMap[(int) $p['id']] ?? null; ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><strong><?= esc($p['nama_ortu']) ?></strong></td>
                            <td class="small"><?= esc($p['username']) ?><br><span class="text-muted"><?= esc($p['email']) ?></span></td>
                            <td><?= esc($p['no_wa']) ?></td>
                            <td>
                                <?= ! empty($p['nama_padukuhan']) ? esc($p['nama_padukuhan']) : '<span class="badge badge-warning">Belum Memilih</span>' ?>
                            </td>
                            <td class="small">
                                <?php if ($anak): ?>
                                    <strong><?= esc($anak['nama_anak']) ?></strong> (<?= esc($anak['jenis_kelamin']) ?>)<br>
                                    <span class="text-muted">Lahir: <?= esc($anak['tanggal_lahir']) ?></span>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= (int) $p['status_aktif'] === 1 ? 'badge-success' : 'badge-danger' ?>">
                                    <?= (int) $p['status_aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-xs <?= (int) $p['status_aktif'] === 1 ? 'btn-outline-danger' : 'btn-outline-success' ?> js-toggle-peserta" data-id="<?= (int) $p['id'] ?>">
                                    <?= (int) $p['status_aktif'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Daftarkan Peserta -->
<div class="modal fade" id="modalTambahPeserta" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <form id="formPeserta" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold">Daftarkan Peserta Kelas Orang Tua</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div id="pesertaAlert"></div>
                <div class="form-group">
                    <label class="small font-weight-bold">Pilih Akun Pasien Terdaftar *</label>
                    <select name="user_id" id="pUserId" class="form-control form-control-sm" required>
                        <option value="">-- Pilih Akun Pasien --</option>
                        <?php foreach ($kandidatUsers as $u): ?>
                            <option value="<?= (int) $u['id'] ?>"
                                    data-nama="<?= esc($u['full_name'] ?: $u['username']) ?>"
                                    data-wa="<?= esc($u['phone_number'] ?? '') ?>">
                                <?= esc($u['full_name'] ?: $u['username']) ?> (<?= esc($u['email']) ?>) — <?= esc($u['nama_padukuhan'] ?? 'Belum pilih Padukuhan') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Nama Orang Tua / Ibu *</label>
                        <input type="text" name="nama_ortu" id="pNamaOrtu" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Nomor WhatsApp *</label>
                        <input type="text" name="no_wa" id="pNoWa" class="form-control form-control-sm" required>
                    </div>
                </div>
                <?php if ($isSuperAdmin): ?>
                    <div class="form-group">
                        <label class="small font-weight-bold">Tetapkan Padukuhan (Opsional)</label>
                        <select name="padukuhan_id" class="form-control form-control-sm">
                            <option value="">-- Pertahankan Padukuhan Saat Ini --</option>
                            <?php foreach ($padukuhanList as $pad): ?>
                                <option value="<?= (int) $pad['id'] ?>"><?= esc($pad['nama_padukuhan']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
                <hr>
                <div class="row">
                    <div class="col-md-5 form-group">
                        <label class="small font-weight-bold">Nama Anak *</label>
                        <input type="text" name="nama_anak" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="small font-weight-bold">Tanggal Lahir Anak *</label>
                        <input type="date" name="tanggal_lahir" max="<?= date('Y-m-d') ?>" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-3 form-group">
                        <label class="small font-weight-bold">Jenis Kelamin *</label>
                        <select name="jenis_kelamin" class="form-control form-control-sm" required>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label class="small font-weight-bold">Riwayat Alergi Obat / Herbal</label>
                    <input type="text" name="riwayat_alergi" class="form-control form-control-sm" value="Tidak ada">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Daftarkan Peserta</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    $('#pUserId').on('change', function () {
        var opt = $(this).find(':selected');
        $('#pNamaOrtu').val(opt.data('nama') || '');
        $('#pNoWa').val(opt.data('wa') || '');
    });

    $('#formPeserta').on('submit', function (e) {
        e.preventDefault();
        $.post('<?= base_url('admin/kelola-kelas/peserta/simpan') ?>', $(this).serialize())
            .done(function (res) { if (res.status === 'sukses') window.location.reload(); })
            .fail(function (xhr) {
                $('#pesertaAlert').html('<div class="alert alert-danger py-2 small">' + ((xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal mendaftarkan peserta.') + '</div>');
            });
    });

    $('.js-toggle-peserta').on('click', function () {
        $.post('<?= base_url('admin/kelola-kelas/peserta/toggle') ?>/' + $(this).data('id'))
            .done(function () { window.location.reload(); })
            .fail(function (xhr) { alert((xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal mengubah status peserta.'); });
    });
});
</script>
<?= $this->endSection() ?>
