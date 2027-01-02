<?= $this->extend('layouts/adminlte_layout') ?>

<?= $this->section('styles') ?>
<?php if ($isSuperAdmin): ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css">
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (! $isSuperAdmin): ?>
    <div class="alert alert-light border small mb-3">
        <strong>Mode Lihat Saja:</strong> Kurikulum 12 Minggu dikelola terpusat oleh SuperAdmin agar standar klinis seragam di seluruh wilayah.
    </div>
<?php endif; ?>

<div class="card border">
    <div class="card-header bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <h2 class="card-title mb-0">Daftar Modul Kurikulum Mingguan</h2>
            <div class="small text-muted mt-1">Standar batas lulus global saat ini: <strong><?= number_format((float) ($skorDefault ?? 70), 0) ?>%</strong></div>
        </div>
        <?php if ($isSuperAdmin): ?>
            <button type="button" class="btn btn-sm btn-primary" id="btnTambahModul">Tambah Modul Minggu</button>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Minggu</th>
                        <th>Tahap</th>
                        <th>Artikel / Poster / Video</th>
                        <th class="text-center">Media</th>
                        <th class="text-center">Batas Lulus</th>
                        <th class="text-center">Soal Aktif</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($modulList)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada modul kurikulum terdaftar.</td>
                        </tr>
                    <?php else: ?>
                    <?php foreach ($modulList as $m): ?>
                        <?php
                            $hasCustomSkor = isset($m['skor_minimal_lulus']) && $m['skor_minimal_lulus'] !== null && (float) $m['skor_minimal_lulus'] > 0;
                            $stBadge = match ($m['status_konten']) {
                                'aktif'       => 'mz-badge-success',
                                'siap_unggah' => 'mz-badge-warning',
                                default       => 'mz-badge-neutral',
                            };
                        ?>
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
                                <span class="mz-badge <?= ! empty($m['konten_artikel']) || ! empty($m['file_artikel']) ? 'mz-badge-success' : 'mz-badge-neutral' ?>" title="Artikel">A</span>
                                <span class="mz-badge <?= ! empty($m['file_poster']) ? 'mz-badge-success' : 'mz-badge-neutral' ?>" title="Poster">P</span>
                                <span class="mz-badge <?= ! empty($m['url_video']) ? 'mz-badge-success' : 'mz-badge-neutral' ?>" title="Video">V</span>
                            </td>
                            <td class="text-center text-nowrap small">
                                <?php if ($hasCustomSkor): ?>
                                    <span class="mz-badge mz-badge-primary"><?= number_format((float) $m['skor_minimal_lulus'], 0) ?>% Khusus</span>
                                <?php else: ?>
                                    <span class="text-muted">Default (<?= number_format((float) ($skorDefault ?? 70), 0) ?>%)</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/kelola-kelas/soal/' . (int) $m['id']) ?>" class="btn btn-light btn-sm border">
                                    <?= (int) ($soalCounts[(int) $m['id']] ?? 0) ?> Soal
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="mz-badge <?= $stBadge ?>"><?= esc(ucfirst(str_replace('_', ' ', $m['status_konten']))) ?></span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="<?= base_url('admin/kelola-kelas/soal/' . (int) $m['id']) ?>" class="btn btn-light btn-sm border" title="Bank Soal" aria-label="Bank Soal"><i class="bi bi-list-ol"></i></a>
                                <?php if ($isSuperAdmin): ?>
                                    <button type="button" class="btn btn-light btn-sm border js-edit-modul"
                                            data-modul='<?= esc(json_encode($m), 'attr') ?>' title="Ubah Modul" aria-label="Ubah Modul">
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
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-fullscreen-sm-down">
        <form id="formModul" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="modalModulTitle">Tambah Modul Kurikulum</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="modulId" value="">

                <!-- Bagian 1: Identitas & Aturan Modul -->
                <div class="border rounded p-3 mb-3 bg-light">
                    <div class="small fw-semibold text-primary mb-2">1. Informasi &amp; Aturan Modul</div>
                    <div class="row g-3">
                        <div class="col-6 col-md-2">
                            <label for="fNomorMinggu" class="form-label small fw-semibold mb-1">Minggu Ke- <span class="text-danger">*</span></label>
                            <input type="number" min="1" max="52" name="nomor_minggu" id="fNomorMinggu" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-md-2">
                            <label for="fNomorTahap" class="form-label small fw-semibold mb-1">Tahap Ke- <span class="text-danger">*</span></label>
                            <input type="number" min="1" max="10" name="nomor_tahap" id="fNomorTahap" class="form-control form-control-sm" value="1" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="fNamaTahap" class="form-label small fw-semibold mb-1">Nama Tahap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_tahap" id="fNamaTahap" minlength="3" maxlength="100" class="form-control form-control-sm" placeholder="Tahap 1 - Prekontemplasi" required>
                        </div>
                        <div class="col-6 col-md-2">
                            <label for="fStatusKonten" class="form-label small fw-semibold mb-1">Status <span class="text-danger">*</span></label>
                            <select name="status_konten" id="fStatusKonten" class="form-select form-select-sm" required>
                                <option value="aktif">Aktif</option>
                                <option value="siap_unggah">Siap Unggah</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-2">
                            <label for="fSkorMin" class="form-label small fw-semibold mb-1">Batas Lulus (%)</label>
                            <input type="number" step="1" min="0" max="100" name="skor_minimal_lulus" id="fSkorMin" class="form-control form-control-sm" placeholder="0 = Default">
                        </div>
                        <div class="col-12">
                            <div class="form-text mt-0">Isi <strong>0</strong> atau kosong pada Batas Lulus untuk memakai standar default (<?= number_format((float) ($skorDefault ?? 70), 0) ?>%). Isi <strong>1–100</strong> untuk aturan khusus modul ini.</div>
                        </div>
                        <div class="col-12">
                            <label for="fFokusTahap" class="form-label small fw-semibold mb-1">Fokus Perubahan Perilaku Tahap</label>
                            <input type="text" name="fokus_tahap" id="fFokusTahap" maxlength="255" class="form-control form-control-sm" placeholder="Tujuan singkat tahap ini untuk orang tua">
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Materi Artikel -->
                <div class="border rounded p-3 mb-3">
                    <div class="small fw-semibold text-primary mb-2">2. Materi Artikel</div>
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-lg-7">
                            <label for="fJudulArtikel" class="form-label small fw-semibold mb-1">Judul Artikel <span class="text-danger">*</span></label>
                            <input type="text" name="judul_artikel" id="fJudulArtikel" minlength="5" maxlength="150" class="form-control form-control-sm" placeholder="5–150 karakter" required>
                        </div>
                        <div class="col-12 col-lg-5">
                            <label for="fFileArtikel" class="form-label small fw-semibold mb-1">Gambar Artikel (JPG, PNG, WebP · maks 2 MB)</label>
                            <input type="file" name="file_artikel" id="fFileArtikel" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control form-control-sm">
                            <div id="currentArtikelFile" class="small text-muted mt-1"></div>
                            <div class="form-check mt-1 d-none" id="wrapHapusArtikel">
                                <input class="form-check-input" type="checkbox" value="1" id="fHapusArtikel" name="hapus_file_artikel">
                                <label class="form-check-label small text-danger" for="fHapusArtikel">Hapus gambar artikel saat ini</label>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="fKontenArtikel" class="form-label small fw-semibold mb-1">Isi / Ringkasan Artikel</label>
                        <textarea name="konten_artikel" id="fKontenArtikel" class="form-control"></textarea>
                    </div>
                </div>

                <!-- Bagian 3: Materi Poster -->
                <div class="border rounded p-3 mb-3">
                    <div class="small fw-semibold text-primary mb-2">3. Materi Poster</div>
                    <div class="row g-3">
                        <div class="col-12 col-lg-7">
                            <label for="fJudulPoster" class="form-label small fw-semibold mb-1">Judul Poster <span class="text-danger">*</span></label>
                            <input type="text" name="judul_poster" id="fJudulPoster" minlength="5" maxlength="150" class="form-control form-control-sm" placeholder="5–150 karakter" required>
                        </div>
                        <div class="col-12 col-lg-5">
                            <label for="fFilePoster" class="form-label small fw-semibold mb-1">Gambar Poster (JPG, PNG, WebP · maks 2 MB)</label>
                            <input type="file" name="file_poster" id="fFilePoster" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control form-control-sm">
                            <div id="currentPosterFile" class="small text-muted mt-1"></div>
                            <div class="form-check mt-1 d-none" id="wrapHapusPoster">
                                <input class="form-check-input" type="checkbox" value="1" id="fHapusPoster" name="hapus_file_poster">
                                <label class="form-check-label small text-danger" for="fHapusPoster">Hapus gambar poster saat ini</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bagian 4: Materi Video & Penanda -->
                <div class="border rounded p-3">
                    <div class="small fw-semibold text-primary mb-2">4. Materi Video &amp; Penanda Utama</div>
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-lg-6">
                            <label for="fJudulVideo" class="form-label small fw-semibold mb-1">Judul Video <span class="text-danger">*</span></label>
                            <input type="text" name="judul_video" id="fJudulVideo" minlength="5" maxlength="150" class="form-control form-control-sm" placeholder="5–150 karakter" required>
                        </div>
                        <div class="col-12 col-lg-6">
                            <label for="fUrlVideo" class="form-label small fw-semibold mb-1">URL Video (YouTube / MP4)</label>
                            <input type="url" name="url_video" id="fUrlVideo" maxlength="500" class="form-control form-control-sm" placeholder="https://youtu.be/... atau https://www.youtube.com/watch?v=...">
                        </div>
                    </div>
                    <div class="row g-3 align-items-center">
                        <div class="col-12 col-md-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="fPenandaUtama" name="penanda_utama" value="1">
                                <label class="form-check-label small fw-semibold" for="fPenandaUtama">Tandai sebagai Materi Utama</label>
                            </div>
                        </div>
                        <div class="col-12 col-md-8">
                            <input type="text" name="keterangan_utama" id="fKetUtama" maxlength="100" class="form-control form-control-sm" placeholder="Keterangan singkat, cth: Video Utama Pekan Ini">
                        </div>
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
    var MAX_IMG_BYTES = 2 * 1024 * 1024;
    var ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    $('#fKontenArtikel').summernote({
        height: 200,
        placeholder: 'Tulis isi atau ringkasan artikel edukasi di sini...',
        styleTags: ['p', 'blockquote', 'h3', 'h4', 'h5'],
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link']],
            ['view', ['codeview']]
        ]
    });

    function validateClientImage(inputEl, label) {
        if (!inputEl || !inputEl.files || !inputEl.files.length) return true;
        var f = inputEl.files[0];
        if (ALLOWED_TYPES.indexOf(f.type) === -1) {
            window.showToast('error', label + ' harus berformat JPG, PNG, atau WebP.');
            inputEl.value = '';
            return false;
        }
        if (f.size > MAX_IMG_BYTES) {
            window.showToast('error', 'Ukuran ' + label + ' maksimal 2 MB.');
            inputEl.value = '';
            return false;
        }
        return true;
    }

    $('#fFileArtikel').on('change', function () { validateClientImage(this, 'Gambar artikel'); });
    $('#fFilePoster').on('change', function () { validateClientImage(this, 'Gambar poster'); });

    $('#modalModul').on('hidden.bs.modal', function () {
        $('#btnSimpanModul').prop('disabled', false).text('Simpan Modul');
    });

    $('#btnTambahModul').on('click', function () {
        $('#modulId').val('');
        $('#modalModulTitle').text('Tambah Modul Kurikulum');
        $('#formModul')[0].reset();
        $('#fStatusKonten').val('draft');
        $('#fSkorMin').val('0');
        $('#fKontenArtikel').summernote('code', '');
        $('#currentArtikelFile').text('');
        $('#currentPosterFile').text('');
        $('#wrapHapusArtikel, #wrapHapusPoster').addClass('d-none');
        $('#fHapusArtikel, #fHapusPoster').prop('checked', false);
        $('#btnSimpanModul').prop('disabled', false).text('Simpan Modul');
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
        var skorVal = (m.skor_minimal_lulus !== null && m.skor_minimal_lulus !== '' && parseFloat(m.skor_minimal_lulus) > 0)
            ? parseFloat(m.skor_minimal_lulus)
            : 0;
        $('#fSkorMin').val(skorVal);
        $('#fJudulArtikel').val(m.judul_artikel);
        $('#fKontenArtikel').summernote('code', m.konten_artikel || '');
        $('#fJudulPoster').val(m.judul_poster);
        $('#fJudulVideo').val(m.judul_video);
        $('#fUrlVideo').val(m.url_video || '');
        $('#fPenandaUtama').prop('checked', parseInt(m.penanda_utama, 10) === 1);
        $('#fKetUtama').val(m.keterangan_utama || '');
        $('#fHapusArtikel, #fHapusPoster').prop('checked', false);

        if (m.file_artikel) {
            $('#currentArtikelFile').text('Gambar saat ini: ' + m.file_artikel);
            $('#wrapHapusArtikel').removeClass('d-none');
        } else {
            $('#currentArtikelFile').text('');
            $('#wrapHapusArtikel').addClass('d-none');
        }

        if (m.file_poster) {
            $('#currentPosterFile').text('Poster saat ini: ' + m.file_poster);
            $('#wrapHapusPoster').removeClass('d-none');
        } else {
            $('#currentPosterFile').text('');
            $('#wrapHapusPoster').addClass('d-none');
        }

        $('#btnSimpanModul').prop('disabled', false).text('Simpan Modul');
        window.bsModalShow('#modalModul');
    });

    $('#formModul').on('submit', function (e) {
        e.preventDefault();

        if (!validateClientImage(document.getElementById('fFileArtikel'), 'Gambar artikel')) return;
        if (!validateClientImage(document.getElementById('fFilePoster'), 'Gambar poster')) return;

        // Pastikan konten Summernote tersinkronisasi (termasuk saat mode codeview aktif)
        var snCode = $('#fKontenArtikel').summernote('code');
        $('#fKontenArtikel').val(snCode);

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
                setTimeout(function () { window.location.reload(); }, 650);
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
                        setTimeout(function () { window.location.reload(); }, 650);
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
