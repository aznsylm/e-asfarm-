<?= $this->extend('layouts/adminlte_layout') ?>

<?= $this->section('styles') ?>
<?php if ($isSuperAdmin): ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css">
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (! $isSuperAdmin): ?>
    <div class="mz-notice">
        <div>
            <strong>Mode Lihat Saja (Read-Only):</strong> Kurikulum 12 Minggu dikelola terpusat oleh SuperAdmin agar standar klinis seragam di seluruh wilayah.
        </div>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Modul Kurikulum Mingguan</h2>
        <?php if ($isSuperAdmin): ?>
            <button type="button" class="btn btn-sm btn-primary" id="btnTambahModul">Tambah Modul Minggu</button>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Minggu</th>
                        <th>Tahap</th>
                        <th>Artikel / Poster / Video</th>
                        <th class="text-center">Media</th>
                        <th class="text-center">Soal Aktif</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($modulList)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada modul kurikulum terdaftar.</td>
                        </tr>
                    <?php else: ?>
                    <?php foreach ($modulList as $m): ?>
                        <tr>
                            <td class="text-nowrap">
                                <strong>M<?= (int) $m['nomor_minggu'] ?></strong>
                                <?php if (! empty($m['penanda_utama'])): ?>
                                    <div class="mt-1"><span class="mz-badge mz-badge-warning">Utama</span></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="small fw-semibold"><?= esc($m['nama_tahap']) ?></div>
                                <div class="small text-muted"><?= esc($m['fokus_tahap'] ?? '') ?></div>
                            </td>
                            <td class="small">
                                <div><strong>A:</strong> <?= esc($m['judul_artikel']) ?></div>
                                <div><strong>P:</strong> <?= esc($m['judul_poster']) ?></div>
                                <div><strong>V:</strong> <?= esc($m['judul_video']) ?></div>
                            </td>
                            <td class="text-center text-nowrap">
                                <span class="mz-badge <?= ! empty($m['konten_artikel']) || ! empty($m['file_artikel']) ? 'mz-badge-success' : 'mz-badge-neutral' ?>">A</span>
                                <span class="mz-badge <?= ! empty($m['file_poster']) ? 'mz-badge-success' : 'mz-badge-neutral' ?>">P</span>
                                <span class="mz-badge <?= ! empty($m['url_video']) ? 'mz-badge-success' : 'mz-badge-neutral' ?>">V</span>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/kelola-kelas/soal/' . (int) $m['id']) ?>" class="btn btn-light btn-sm border">
                                    <?= (int) ($soalCounts[(int) $m['id']] ?? 0) ?> Soal
                                </a>
                            </td>
                            <td class="text-center">
                                <?php
                                    $stBadge = match ($m['status_konten']) {
                                        'aktif'       => 'mz-badge-success',
                                        'siap_unggah' => 'mz-badge-warning',
                                        default       => 'mz-badge-neutral',
                                    };
                                ?>
                                <span class="mz-badge <?= $stBadge ?>"><?= esc(ucfirst(str_replace('_', ' ', $m['status_konten']))) ?></span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="<?= base_url('admin/kelola-kelas/soal/' . (int) $m['id']) ?>" class="btn btn-light btn-sm border" title="Bank Soal" aria-label="Bank Soal"><i class="bi bi-list-ol"></i></a>
                                <?php if ($isSuperAdmin): ?>
                                    <button type="button" class="btn btn-light btn-sm border js-edit-modul"
                                            data-modul='<?= esc(json_encode($m), 'attr') ?>' title="Edit Modul" aria-label="Edit Modul">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-light btn-sm border text-danger js-hapus-modul" data-id="<?= (int) $m['id'] ?>" title="Hapus" aria-label="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($isSuperAdmin): ?>
<!-- Modal Tambah/Edit Modul -->
<div class="modal fade" id="modalModul" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form id="formModul" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalModulTitle">Tambah Modul Kurikulum</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="modulId" value="">
                <div id="modulAlert"></div>
                <div class="row">
                    <div class="col-md-2 form-group">
                        <label class="small font-weight-bold">Minggu Ke- *</label>
                        <input type="number" min="1" max="52" name="nomor_minggu" id="fNomorMinggu" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-2 form-group">
                        <label class="small font-weight-bold">Tahap Ke- *</label>
                        <input type="number" min="1" max="10" name="nomor_tahap" id="fNomorTahap" class="form-control form-control-sm" value="1" required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="small font-weight-bold">Nama Tahap *</label>
                        <input type="text" name="nama_tahap" id="fNamaTahap" class="form-control form-control-sm" placeholder="Tahap 1 - Prekontemplasi" required>
                    </div>
                    <div class="col-md-2 form-group">
                        <label class="small font-weight-bold">Status Konten *</label>
                        <select name="status_konten" id="fStatusKonten" class="form-control form-control-sm" required>
                            <option value="aktif">Aktif</option>
                            <option value="siap_unggah">Siap Unggah</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                    <div class="col-md-2 form-group">
                        <label class="small font-weight-bold">Override Skor (%)</label>
                        <input type="number" step="0.1" min="0" max="100" name="skor_minimal_lulus" id="fSkorMin" class="form-control form-control-sm" placeholder="Default global">
                    </div>
                </div>

                <div class="form-group">
                    <label class="small font-weight-bold">Fokus Perubahan Perilaku Tahap</label>
                    <input type="text" name="fokus_tahap" id="fFokusTahap" class="form-control form-control-sm">
                </div>

                <hr>
                <div class="row">
                    <div class="col-md-8 form-group">
                        <label class="small font-weight-bold">Judul Artikel *</label>
                        <input type="text" name="judul_artikel" id="fJudulArtikel" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="small font-weight-bold">Upload File Artikel (PDF, maks 5MB)</label>
                        <input type="file" name="file_artikel" accept="application/pdf" class="form-control-file form-control-sm">
                        <small id="currentArtikelFile" class="text-muted"></small>
                    </div>
                </div>

                <div class="form-group">
                    <label class="small font-weight-bold">Konten Ringkasan / Isi Artikel</label>
                    <textarea name="konten_artikel" id="fKontenArtikel" class="form-control"></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Judul Poster *</label>
                        <input type="text" name="judul_poster" id="fJudulPoster" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Upload Gambar Poster (JPG/PNG/WebP, maks 4MB)</label>
                        <input type="file" name="file_poster" accept="image/jpeg,image/png,image/webp" class="form-control-file form-control-sm">
                        <small id="currentPosterFile" class="text-muted"></small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">Judul Video *</label>
                        <input type="text" name="judul_video" id="fJudulVideo" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="small font-weight-bold">URL Video YouTube / MP4</label>
                        <input type="url" name="url_video" id="fUrlVideo" class="form-control form-control-sm" placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                </div>

                <div class="row align-items-center">
                    <div class="col-md-4 form-group mb-0">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="fPenandaUtama" name="penanda_utama" value="1">
                            <label class="custom-control-label small font-weight-bold" for="fPenandaUtama">Tandai sebagai Materi Utama (★)</label>
                        </div>
                    </div>
                    <div class="col-md-8 form-group mb-0">
                        <input type="text" name="keterangan_utama" id="fKetUtama" class="form-control form-control-sm" placeholder="Keterangan tanda utama, cth: ★ Video Utama">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm" id="btnSimpanModul">Simpan Modul</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($isSuperAdmin): ?>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>
<script>
$(function () {
    $('#fKontenArtikel').summernote({
        height: 180,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link']],
            ['view', ['codeview']]
        ]
    });

    $('#btnTambahModul').on('click', function () {
        $('#modulId').val('');
        $('#modalModulTitle').text('Tambah Modul Kurikulum');
        $('#formModul')[0].reset();
        $('#fKontenArtikel').summernote('code', '');
        $('#currentArtikelFile').text('');
        $('#currentPosterFile').text('');
        $('#modulAlert').html('');
        window.bsModalShow('#modalModul');
    });

    $('.js-edit-modul').on('click', function () {
        var m = $(this).data('modul');
        $('#formModul')[0].reset();
        $('#modulId').val(m.id);
        $('#modalModulTitle').text('Ubah Modul Minggu ' + m.nomor_minggu);
        $('#fNomorMinggu').val(m.nomor_minggu);
        $('#fNomorTahap').val(m.nomor_tahap);
        $('#fNamaTahap').val(m.nama_tahap);
        $('#fFokusTahap').val(m.fokus_tahap || '');
        $('#fStatusKonten').val(m.status_konten);
        $('#fSkorMin').val(m.skor_minimal_lulus || '');
        $('#fJudulArtikel').val(m.judul_artikel);
        $('#fKontenArtikel').summernote('code', m.konten_artikel || '');
        $('#fJudulPoster').val(m.judul_poster);
        $('#fJudulVideo').val(m.judul_video);
        $('#fUrlVideo').val(m.url_video || '');
        $('#fPenandaUtama').prop('checked', parseInt(m.penanda_utama, 10) === 1);
        $('#fKetUtama').val(m.keterangan_utama || '');
        $('#currentArtikelFile').text(m.file_artikel ? 'File saat ini: ' + m.file_artikel : '');
        $('#currentPosterFile').text(m.file_poster ? 'Poster saat ini: ' + m.file_poster : '');
        $('#modulAlert').html('');
        window.bsModalShow('#modalModul');
    });

    $('#formModul').on('submit', function (e) {
        e.preventDefault();
        var id = $('#modulId').val();
        var url = id ? '<?= base_url('admin/kelola-kelas/modul/ubah') ?>/' + id : '<?= base_url('admin/kelola-kelas/modul/simpan') ?>';
        var formData = new FormData(this);
        $('#btnSimpanModul').prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false
        }).done(function (res) {
            if (res.status === 'sukses') {
                window.bsModalHide('#modalModul');
                window.showToast('success', res.pesan || 'Modul kurikulum disimpan.');
                setTimeout(() => window.location.reload(), 650);
            } else {
                window.showToast('error', res.pesan || 'Gagal menyimpan modul.');
                $('#btnSimpanModul').prop('disabled', false).text('Simpan Modul');
            }
        }).fail(function (xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.pesan) ? xhr.responseJSON.pesan : 'Terjadi kesalahan server.';
            window.showToast('error', msg);
            $('#btnSimpanModul').prop('disabled', false).text('Simpan Modul');
        });
    });

    $('.js-hapus-modul').on('click', function () {
        var id = $(this).data('id');
        window.showConfirm({
            title: 'Hapus Modul Kurikulum?',
            message: 'Modul akan disembunyikan dari kurikulum aktif.',
            confirmText: 'Ya, Hapus',
            variant: 'danger',
            onConfirm: function () {
                return $.post('<?= base_url('admin/kelola-kelas/modul/hapus') ?>/' + id)
                    .done(function (res) {
                        window.showToast('success', (res && res.pesan) || 'Modul dihapus.');
                        setTimeout(() => window.location.reload(), 650);
                    })
                    .fail(function (xhr) {
                        window.showToast('error', (xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal menghapus modul.');
                    });
            }
        });
    });
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>
