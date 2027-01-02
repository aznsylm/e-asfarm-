<?= $this->extend('layouts/adminlte_layout') ?>

<?= $this->section('content') ?>

<div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold">
            <i class="bi bi-people mr-2"></i>Daftar Peserta Kelas Orang Tua
            <?php if (! $isSuperAdmin): ?>
                <span class="badge badge-info ml-2">Padukuhan Anda</span>
            <?php endif; ?>
        </h3>
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPeserta">
            <i class="bi bi-person-plus mr-1"></i> Daftarkan Peserta
        </button>
    </div>
    <div class="card-body">
        <form method="get" action="<?= base_url('admin/kelola-kelas/peserta') ?>" class="row g-2 mb-3 align-items-center">
            <div class="col-md-5">
                <input type="search" name="q" data-live-search class="form-control form-control-sm"
                       value="<?= esc($search ?? '') ?>"
                       placeholder="Ketik nama orang tua, email, atau nomor WA...">
            </div>
            <?php if (! empty($search)): ?>
            <div class="col-auto">
                <a href="<?= base_url('admin/kelola-kelas/peserta') ?>" class="btn btn-light btn-sm border">Reset</a>
            </div>
            <?php endif; ?>
        </form>
        <div class="table-responsive">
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
                    <tr><td colspan="8" class="text-center text-muted py-4"><?= ! empty($search) ? 'Tidak ditemukan peserta untuk "' . esc($search) . '".' : 'Belum ada peserta terdaftar.' ?></td></tr>
                <?php else: ?>
                    <?php $rowOffset = ((int) ($currentPage ?? 1) - 1) * 10; ?>
                    <?php foreach ($pesertaList as $idx => $p): ?>
                        <?php $anak = $anakMap[(int) $p['id']] ?? null; ?>
                        <tr>
                            <td><?= $rowOffset + $idx + 1 ?></td>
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
                            <td class="text-center text-nowrap">
                                <button type="button" class="btn btn-light btn-sm border js-reset-jadwal" data-id="<?= (int) $p['id'] ?>" data-nama="<?= esc($p['nama_ortu']) ?>" title="Mulai ulang jadwal belajar tanpa menghapus nilai lulus">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                                <button type="button" class="btn btn-sm <?= (int) $p['status_aktif'] === 1 ? 'btn-outline-danger' : 'btn-outline-success' ?> js-toggle-peserta" data-id="<?= (int) $p['id'] ?>">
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
    <?php if (! empty($pagerLinks)): ?>
    <div class="card-footer">
        <?= $pagerLinks ?>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Daftarkan Peserta -->
<div class="modal fade" id="modalTambahPeserta" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <form id="formPeserta" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold">Daftarkan Peserta Kelas Orang Tua</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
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
                <button type="button" class="btn btn-default btn-sm" data-bs-dismiss="modal">Batal</button>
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
                var msg = (xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal mendaftarkan peserta.';
                $('#pesertaAlert').empty().append($('<div class="alert alert-danger py-2 small">').text(msg));
            });
    });

    $('.js-toggle-peserta').on('click', function () {
        $.post('<?= base_url('admin/kelola-kelas/peserta/toggle') ?>/' + $(this).data('id'))
            .done(function (res) {
                window.showToast('success', (res && res.pesan) || 'Status peserta diperbarui.');
                setTimeout(function () { window.location.reload(); }, 600);
            })
            .fail(function (xhr) {
                window.showToast('error', (xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal mengubah status peserta.');
            });
    });

    $('.js-reset-jadwal').on('click', function () {
        var id   = $(this).data('id');
        var nama = $(this).data('nama') || 'peserta ini';
        window.showConfirm({
            title: 'Mulai Ulang Jadwal Belajar?',
            message: 'Jadwal pekan berjalan untuk ' + nama + ' akan diselaraskan kembali ke pekan aktif saat ini tanpa menghapus nilai lulus.',
            confirmText: 'Ya, Atur Ulang',
            variant: 'primary',
            onConfirm: function () {
                return $.post('<?= base_url('admin/kelola-kelas/peserta/reset-jadwal') ?>/' + id)
                    .done(function (res) {
                        window.showToast('success', (res && res.pesan) || 'Jadwal peserta berhasil diatur ulang.');
                        setTimeout(function () { window.location.reload(); }, 650);
                    })
                    .fail(function (xhr) {
                        window.showToast('error', (xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal mengatur ulang jadwal.');
                    });
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
