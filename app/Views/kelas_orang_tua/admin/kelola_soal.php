<?= $this->extend('layouts/adminlte_layout') ?>

<?= $this->section('content') ?>

<div class="row mb-3 align-items-center">
    <div class="col-md-7 mb-2 mb-md-0">
        <label class="small font-weight-bold d-block mb-1">Pilih Minggu Kurikulum:</label>
        <select class="form-control form-control-sm w-100" onchange="if(this.value) window.location.href=this.value;">
                <?php foreach ($semuaModul as $sm): ?>
                    <option value="<?= base_url('admin/kelola-kelas/soal/' . (int) $sm['id']) ?>" <?= (int) $sm['id'] === (int) $modul['id'] ? 'selected' : '' ?>>
                        Minggu <?= (int) $sm['nomor_minggu'] ?> — <?= esc($sm['judul_artikel']) ?>
                    </option>
                <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-5 text-md-right mt-2 mt-md-0">
        <a href="<?= base_url('admin/kelola-kelas/modul') ?>" class="btn btn-sm btn-default mr-1"><i class="fas fa-arrow-left mr-1"></i> Daftar Modul</a>
        <?php if ($isSuperAdmin): ?>
            <button type="button" class="btn btn-sm btn-primary" id="btnTambahSoal"><i class="fas fa-plus mr-1"></i> Tambah Soal</button>
        <?php endif; ?>
    </div>
</div>

<!-- Simulator Batas Lulus Dinamis -->
<?php
    $minBenar = $aktifCount > 0 ? (int) ceil(($batasLulus / 100) * $aktifCount) : 0;
    $bobotPerSoal = $aktifCount > 0 ? round(100 / $aktifCount, 2) : 0;
?>
<div class="alert alert-info">
    <i class="fas fa-calculator mr-1"></i>
    <strong>Simulator Penilaian Minggu <?= (int) $modul['nomor_minggu'] ?>:</strong>
    Total soal aktif: <strong><?= (int) $aktifCount ?> soal</strong> (bobot otomatis ~<?= $bobotPerSoal ?>% / soal).
    Dengan batas lulus <strong><?= number_format((float) $batasLulus, 0) ?>%</strong>, peserta wajib menjawab benar minimal <strong><?= $minBenar ?> dari <?= (int) $aktifCount ?> soal</strong> untuk lulus.
</div>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-question-circle mr-2"></i>Bank Soal Mini Quiz — Minggu <?= (int) $modul['nomor_minggu'] ?></h3>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover table-sm">
            <thead class="thead-light">
                <tr>
                    <th>Kode</th>
                    <th>Pertanyaan &amp; Pilihan</th>
                    <th class="text-center">Kunci</th>
                    <th class="text-center">Bobot</th>
                    <th class="text-center">Status</th>
                    <?php if ($isSuperAdmin): ?>
                        <th class="text-center">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($soalList)): ?>
                    <tr><td colspan="<?= $isSuperAdmin ? 6 : 5 ?>" class="text-center text-muted py-4">Belum ada soal untuk minggu ini.</td></tr>
                <?php else: ?>
                    <?php foreach ($soalList as $s): ?>
                        <tr>
                            <td class="text-nowrap"><strong><?= esc($s['kode_soal'] ?: '#' . $s['urutan']) ?></strong></td>
                            <td class="small">
                                <div class="font-weight-bold mb-1"><?= esc($s['pertanyaan']) ?></div>
                                <div class="text-muted">A. <?= esc($s['opsi_a']) ?></div>
                                <div class="text-muted">B. <?= esc($s['opsi_b']) ?></div>
                                <div class="text-muted">C. <?= esc($s['opsi_c']) ?></div>
                                <div class="text-muted">D. <?= esc($s['opsi_d']) ?></div>
                                <?php if (! empty($s['pembahasan'])): ?>
                                    <div class="mt-1 text-info"><em>Pembahasan: <?= esc($s['pembahasan']) ?></em></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><span class="badge badge-success"><?= esc($s['kunci_jawaban']) ?></span></td>
                            <td class="text-center"><?= $s['bobot'] !== null ? esc($s['bobot']) . '%' : 'Otomatis' ?></td>
                            <td class="text-center">
                                <span class="badge <?= (int) $s['aktif'] === 1 ? 'badge-primary' : 'badge-secondary' ?>">
                                    <?= (int) $s['aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <?php if ($isSuperAdmin): ?>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-xs btn-warning js-edit-soal" data-soal='<?= esc(json_encode($s), 'attr') ?>'><i class="fas fa-edit"></i></button>
                                    <button type="button" class="btn btn-xs btn-danger js-hapus-soal" data-id="<?= (int) $s['id'] ?>"><i class="fas fa-trash"></i></button>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($isSuperAdmin): ?>
<div class="modal fade" id="modalSoal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <form id="formSoal" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold" id="modalSoalTitle">Tambah Soal Kuis</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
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
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Batal</button>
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
        $('#modalSoal').modal('show');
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
        $('#modalSoal').modal('show');
    });

    $('#formSoal').on('submit', function (e) {
        e.preventDefault();
        var id = $('#soalId').val();
        var url = id ? '<?= base_url('admin/kelola-kelas/soal/ubah') ?>/' + id : '<?= base_url('admin/kelola-kelas/soal/simpan') ?>';
        $.post(url, $(this).serialize())
            .done(function (res) { if (res.status === 'sukses') window.location.reload(); })
            .fail(function (xhr) {
                $('#soalAlert').html('<div class="alert alert-danger py-2 small">' + ((xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal menyimpan') + '</div>');
            });
    });

    $('.js-hapus-soal').on('click', function () {
        if (!confirm('Hapus soal kuis ini?')) return;
        $.post('<?= base_url('admin/kelola-kelas/soal/hapus') ?>/' + $(this).data('id'))
            .done(function () { window.location.reload(); });
    });
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>
