<?= $this->extend('layouts/adminlte_layout') ?>

<?= $this->section('content') ?>

<?php if (! $isSuperAdmin): ?>
<div class="mz-notice">
    <div>
        <strong>Mode Lihat Saja (Read-Only):</strong> Daftar soal dikelola oleh SuperAdmin. Kunci jawaban disembunyikan untuk menjaga kerahasiaan evaluasi peserta.
    </div>
</div>
<?php endif; ?>

<div class="row g-2 mb-3 align-items-end">
    <div class="col-md-7">
        <label class="form-label small fw-semibold mb-1">Pilih Minggu Kurikulum</label>
        <select class="form-select form-select-sm" onchange="if(this.value) window.location.href=this.value;">
            <?php foreach ($semuaModul as $sm): ?>
                <option value="<?= base_url('admin/kelola-kelas/soal/' . (int) $sm['id']) ?>" <?= (int) $sm['id'] === (int) $modul['id'] ? 'selected' : '' ?>>
                    Minggu <?= (int) $sm['nomor_minggu'] ?> — <?= esc($sm['judul_artikel']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-5 d-flex flex-wrap justify-content-md-end gap-2">
        <a href="<?= base_url('admin/kelola-kelas/modul') ?>" class="btn btn-light btn-sm border">Daftar Modul</a>
        <?php if ($isSuperAdmin): ?>
            <button type="button" class="btn btn-primary btn-sm" id="btnTambahSoal">Tambah Soal</button>
        <?php endif; ?>
    </div>
</div>

<!-- Simulator Batas Lulus Dinamis -->
<?php
    $minBenar     = $aktifCount > 0 ? (int) ceil(($batasLulus / 100) * $aktifCount) : 0;
    $bobotPerSoal = $aktifCount > 0 ? round(100 / $aktifCount, 2) : 0;
?>
<div class="mz-notice mb-3">
    <div>
        <strong>Penilaian Minggu <?= (int) $modul['nomor_minggu'] ?>:</strong>
        <?= (int) $aktifCount ?> soal aktif (~<?= $bobotPerSoal ?>%/soal) · Batas lulus <strong><?= number_format((float) $batasLulus, 0) ?>%</strong> (minimal <strong><?= $minBenar ?> dari <?= (int) $aktifCount ?> benar</strong>).
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Bank Soal — Minggu <?= (int) $modul['nomor_minggu'] ?></h2>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pertanyaan &amp; Pilihan</th>
                        <?php if ($isSuperAdmin): ?>
                            <th class="text-center">Kunci</th>
                        <?php endif; ?>
                        <th class="text-center">Bobot</th>
                        <th class="text-center">Status</th>
                        <?php if ($isSuperAdmin): ?>
                            <th class="text-end">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($soalList)): ?>
                        <tr><td colspan="<?= $isSuperAdmin ? 6 : 4 ?>" class="text-center text-muted py-4">Belum ada soal untuk minggu ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($soalList as $s): ?>
                            <tr>
                                <td class="text-nowrap fw-semibold"><?= esc($s['kode_soal'] ?: '#' . $s['urutan']) ?></td>
                                <td class="small">
                                    <div class="fw-semibold mb-1"><?= esc($s['pertanyaan']) ?></div>
                                    <div class="text-muted">A. <?= esc($s['opsi_a']) ?></div>
                                    <div class="text-muted">B. <?= esc($s['opsi_b']) ?></div>
                                    <div class="text-muted">C. <?= esc($s['opsi_c']) ?></div>
                                    <div class="text-muted">D. <?= esc($s['opsi_d']) ?></div>
                                    <?php if ($isSuperAdmin && ! empty($s['pembahasan'])): ?>
                                        <div class="mt-1 text-secondary"><em>Pembahasan: <?= esc($s['pembahasan']) ?></em></div>
                                    <?php endif; ?>
                                </td>
                                <?php if ($isSuperAdmin): ?>
                                    <td class="text-center"><span class="mz-badge mz-badge-success"><?= esc($s['kunci_jawaban']) ?></span></td>
                                <?php endif; ?>
                                <td class="text-center"><?= $s['bobot'] !== null ? esc($s['bobot']) . '%' : 'Otomatis' ?></td>
                                <td class="text-center">
                                    <span class="mz-badge <?= (int) $s['aktif'] === 1 ? 'mz-badge-success' : 'mz-badge-neutral' ?>">
                                        <?= (int) $s['aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                                <?php if ($isSuperAdmin): ?>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-light btn-sm border js-edit-soal" data-soal='<?= esc(json_encode($s), 'attr') ?>' title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                                        <button type="button" class="btn btn-light btn-sm border text-danger js-hapus-soal" data-id="<?= (int) $s['id'] ?>" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($isSuperAdmin): ?>
<div class="modal fade" id="modalSoal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="formSoal" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalSoalTitle">Tambah Soal Kuis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="soalId" value="">
                <input type="hidden" name="modul_id" value="<?= (int) $modul['id'] ?>">
                <div id="soalAlert"></div>
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label class="small font-weight-bold">Kode Soal</label>
                        <input type="text" name="kode_soal" id="sKode" class="form-control form-control-sm" placeholder="cth: Q01-3">
                    </div>
                    <div class="col-md-2 form-group">
                        <label class="small font-weight-bold">Urutan</label>
                        <input type="number" min="1" name="urutan" id="sUrutan" class="form-control form-control-sm" value="<?= count($soalList) + 1 ?>">
                    </div>
                    <div class="col-md-2 form-group">
                        <label class="small font-weight-bold">Kunci *</label>
                        <select name="kunci_jawaban" id="sKunci" class="form-control form-control-sm" required>
                            <option value="A">A</option><option value="B">B</option><option value="C">C</option><option value="D">D</option>
                        </select>
                    </div>
                    <div class="col-md-2 form-group">
                        <label class="small font-weight-bold">Bobot (%)</label>
                        <input type="number" step="0.1" name="bobot" id="sBobot" class="form-control form-control-sm" placeholder="Otomatis">
                    </div>
                    <div class="col-md-2 form-group">
                        <label class="small font-weight-bold">Status</label>
                        <select name="aktif" id="sAktif" class="form-control form-control-sm">
                            <option value="1">Aktif</option><option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Pertanyaan *</label>
                    <textarea name="pertanyaan" id="sPertanyaan" rows="2" class="form-control form-control-sm" required></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group"><label class="small font-weight-bold">Opsi A *</label><input type="text" name="opsi_a" id="sA" class="form-control form-control-sm" required></div>
                    <div class="col-md-6 form-group"><label class="small font-weight-bold">Opsi B *</label><input type="text" name="opsi_b" id="sB" class="form-control form-control-sm" required></div>
                    <div class="col-md-6 form-group"><label class="small font-weight-bold">Opsi C *</label><input type="text" name="opsi_c" id="sC" class="form-control form-control-sm" required></div>
                    <div class="col-md-6 form-group"><label class="small font-weight-bold">Opsi D *</label><input type="text" name="opsi_d" id="sD" class="form-control form-control-sm" required></div>
                </div>
                <div class="form-group mb-0">
                    <label class="small font-weight-bold">Pembahasan Singkat (Tampil Setelah Submit)</label>
                    <textarea name="pembahasan" id="sPembahasan" rows="2" class="form-control form-control-sm"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm" id="btnSimpanSoal">Simpan Soal</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($isSuperAdmin): ?>
<script>
$(function () {
    $('#btnTambahSoal').on('click', function () {
        $('#soalId').val('');
        $('#modalSoalTitle').text('Tambah Soal Kuis');
        $('#formSoal')[0].reset();
        $('#soalAlert').html('');
        window.bsModalShow('#modalSoal');
    });

    $('.js-edit-soal').on('click', function () {
        var s = $(this).data('soal');
        $('#soalId').val(s.id);
        $('#modalSoalTitle').text('Ubah Soal Kuis');
        $('#sKode').val(s.kode_soal || '');
        $('#sUrutan').val(s.urutan);
        $('#sKunci').val(s.kunci_jawaban);
        $('#sBobot').val(s.bobot || '');
        $('#sAktif').val(s.aktif);
        $('#sPertanyaan').val(s.pertanyaan);
        $('#sA').val(s.opsi_a);
        $('#sB').val(s.opsi_b);
        $('#sC').val(s.opsi_c);
        $('#sD').val(s.opsi_d);
        $('#sPembahasan').val(s.pembahasan || '');
        $('#soalAlert').html('');
        window.bsModalShow('#modalSoal');
    });

    $('#formSoal').on('submit', function (e) {
        e.preventDefault();
        var id = $('#soalId').val();
        var url = id ? '<?= base_url('admin/kelola-kelas/soal/ubah') ?>/' + id : '<?= base_url('admin/kelola-kelas/soal/simpan') ?>';
        $('#btnSimpanSoal').prop('disabled', true).text('Menyimpan...');
        $.post(url, $(this).serialize())
            .done(function (res) {
                if (res.status === 'sukses') {
                    window.bsModalHide('#modalSoal');
                    window.showToast('success', res.pesan || 'Soal kuis disimpan.');
                    setTimeout(() => window.location.reload(), 650);
                } else {
                    window.showToast('error', res.pesan || 'Gagal menyimpan soal.');
                    $('#btnSimpanSoal').prop('disabled', false).text('Simpan Soal');
                }
            })
            .fail(function (xhr) {
                window.showToast('error', (xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal menyimpan soal.');
                $('#btnSimpanSoal').prop('disabled', false).text('Simpan Soal');
            });
    });

    $('.js-hapus-soal').on('click', function () {
        var id = $(this).data('id');
        window.showConfirm({
            title: 'Hapus Soal Kuis?',
            message: 'Soal yang dihapus tidak akan tampil lagi pada kuis minggu ini.',
            confirmText: 'Ya, Hapus',
            variant: 'danger',
            onConfirm: function () {
                return $.post('<?= base_url('admin/kelola-kelas/soal/hapus') ?>/' + id)
                    .done(function () {
                        window.showToast('success', 'Soal berhasil dihapus.');
                        setTimeout(() => window.location.reload(), 650);
                    })
                    .fail(function (xhr) {
                        window.showToast('error', (xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal menghapus soal.');
                    });
            }
        });
    });
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>
