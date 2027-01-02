<?= $this->extend('layouts/adminlte_layout') ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show small">
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show small">
        <?= esc(session()->getFlashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if ($errors = session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger small">
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php
$hasOldInput   = session()->getFlashdata('_ci_old_input') !== null;
$daftarMandiri = $hasOldInput
    ? (old('izinkan_daftar_mandiri') === '1')
    : (($cfg['izinkan_daftar_mandiri'] ?? '1') === '1');

$waPlaceholders = [
    '{nama_ortu}', '{nama_anak}', '{usia_bulan}', '{riwayat_alergi}',
    '{periode_laporan}', '{tanggal}', '{bb_kg}', '{tb_cm}',
    '{lama_hari}', '{keluhan_dipilih}', '{obat_kimia}', '{alat_takar}',
    '{status_antibiotik}', '{etnomedisin_lengkap}', '{herbal_lengkap}',
    '{etnomedisin_dipilih}', '{etnomedisin_lainnya}', '{herbal_dipilih}',
    '{herbal_lainnya}', '{cek_klik_status}',
];
?>

<form action="<?= base_url('admin/kelola-kelas/pengaturan') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="form_pengaturan_submitted" value="1">
    <div class="row g-3">
        <!-- Kolom Kiri: Aturan Belajar & Sertifikat -->
        <div class="col-lg-6">
            <div class="card border h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h2 class="card-title mb-0">Aturan Belajar &amp; Sertifikat</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="skor_minimal_lulus" class="form-label small fw-semibold mb-1">Batas Lulus Global (%) <span class="text-danger">*</span></label>
                            <input type="number" step="1" min="1" max="100" id="skor_minimal_lulus" name="skor_minimal_lulus" class="form-control form-control-sm"
                                   value="<?= esc(old('skor_minimal_lulus', $cfg['skor_minimal_lulus'] ?? '70')) ?>" required>
                            <div class="form-text">Dipakai modul yang batas lulusnya diset 0 (Default).</div>
                        </div>
                        <div class="col-sm-6">
                            <label for="maks_modul_lulus_per_hari" class="form-label small fw-semibold mb-1">Maks. Modul Lulus / Hari <span class="text-danger">*</span></label>
                            <input type="number" step="1" min="1" max="12" id="maks_modul_lulus_per_hari" name="maks_modul_lulus_per_hari" class="form-control form-control-sm"
                                   value="<?= esc(old('maks_modul_lulus_per_hari', $cfg['maks_modul_lulus_per_hari'] ?? '2')) ?>" required>
                            <div class="form-text">Rentang 1–12 modul agar ritme belajar terjaga.</div>
                        </div>
                    </div>

                    <div class="border rounded p-3 bg-light mb-3">
                        <div class="form-check form-switch mb-1">
                            <input type="checkbox" class="form-check-input" id="swDaftarMandiri" name="izinkan_daftar_mandiri" value="1"
                                   <?= $daftarMandiri ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-semibold" for="swDaftarMandiri">Izinkan Peserta Daftar Mandiri</label>
                        </div>
                        <div class="small text-muted">Jika aktif, pasien bisa langsung melengkapi profil &amp; masuk kelas tanpa menunggu didaftarkan Admin.</div>
                    </div>

                    <hr class="my-3">
                    <div class="mb-3">
                        <label for="penandatangan_sertifikat" class="form-label small fw-semibold mb-1">Penanda Tangan Sertifikat <span class="text-danger">*</span></label>
                        <input type="text" id="penandatangan_sertifikat" name="penandatangan_sertifikat" minlength="3" maxlength="150" class="form-control form-control-sm"
                               value="<?= esc(old('penandatangan_sertifikat', $cfg['penandatangan_sertifikat'] ?? '')) ?>" required>
                    </div>
                    <div class="mb-0">
                        <label for="jabatan_penandatangan" class="form-label small fw-semibold mb-1">Jabatan Penanda Tangan</label>
                        <input type="text" id="jabatan_penandatangan" name="jabatan_penandatangan" maxlength="150" class="form-control form-control-sm"
                               value="<?= esc(old('jabatan_penandatangan', $cfg['jabatan_penandatangan'] ?? '')) ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Kontak Apoteker & Template WA -->
        <div class="col-lg-6">
            <div class="card border h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h2 class="card-title mb-0">Konfigurasi Apoteker &amp; Template WhatsApp</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-sm-7">
                            <label for="wa_apoteker_klinis_nama" class="form-label small fw-semibold mb-1">Nama Apoteker Klinis <span class="text-danger">*</span></label>
                            <input type="text" id="wa_apoteker_klinis_nama" name="wa_apoteker_klinis_nama" minlength="3" maxlength="150" class="form-control form-control-sm"
                                   value="<?= esc(old('wa_apoteker_klinis_nama', $cfg['wa_apoteker_klinis_nama'] ?? '')) ?>" required>
                        </div>
                        <div class="col-sm-5">
                            <label for="wa_apoteker_klinis_nomor" class="form-label small fw-semibold mb-1">No. WA (628xxx) <span class="text-danger">*</span></label>
                            <input type="text" id="wa_apoteker_klinis_nomor" name="wa_apoteker_klinis_nomor" maxlength="20" inputmode="tel" class="form-control form-control-sm"
                                   value="<?= esc(old('wa_apoteker_klinis_nomor', $cfg['wa_apoteker_klinis_nomor'] ?? '')) ?>" required>
                        </div>
                        <div class="col-sm-7">
                            <label for="wa_apoteker_etnomedisin_nama" class="form-label small fw-semibold mb-1">Nama Apoteker Etnomedisin <span class="text-danger">*</span></label>
                            <input type="text" id="wa_apoteker_etnomedisin_nama" name="wa_apoteker_etnomedisin_nama" minlength="3" maxlength="150" class="form-control form-control-sm"
                                   value="<?= esc(old('wa_apoteker_etnomedisin_nama', $cfg['wa_apoteker_etnomedisin_nama'] ?? '')) ?>" required>
                        </div>
                        <div class="col-sm-5">
                            <label for="wa_apoteker_etnomedisin_nomor" class="form-label small fw-semibold mb-1">No. WA (628xxx) <span class="text-danger">*</span></label>
                            <input type="text" id="wa_apoteker_etnomedisin_nomor" name="wa_apoteker_etnomedisin_nomor" maxlength="20" inputmode="tel" class="form-control form-control-sm"
                                   value="<?= esc(old('wa_apoteker_etnomedisin_nomor', $cfg['wa_apoteker_etnomedisin_nomor'] ?? '')) ?>" required>
                        </div>
                    </div>

                    <div class="mb-0">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="template_pesan_wa" class="form-label small fw-semibold mb-0">Template Pesan Otomatis WhatsApp <span class="text-danger">*</span></label>
                            <span class="small text-muted" id="waTemplateCount">0 / 1500</span>
                        </div>
                        <textarea id="template_pesan_wa" name="template_pesan_wa" rows="7" maxlength="1500" class="form-control form-control-sm" required><?= esc(old('template_pesan_wa', $cfg['template_pesan_wa'] ?? '')) ?></textarea>
                        <div class="small text-muted mt-2 mb-1">Klik variabel di bawah untuk menyisipkan ke template:</div>
                        <div class="d-flex flex-wrap gap-1">
                            <?php foreach ($waPlaceholders as $ph): ?>
                                <button type="button" class="btn btn-light btn-sm border py-0 px-2 js-insert-ph" style="font-size: 0.75rem;" data-ph="<?= esc($ph) ?>">
                                    <code><?= esc($ph) ?></code>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3 mb-4 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    var $ta = $('#template_pesan_wa');
    var $cnt = $('#waTemplateCount');
    function updateCnt() {
        if ($ta.length && $cnt.length) {
            $cnt.text($ta.val().length + ' / 1500');
        }
    }
    updateCnt();
    $ta.on('input', updateCnt);

    $('.js-insert-ph').on('click', function () {
        var ph = $(this).data('ph');
        var el = $ta[0];
        if (!el) return;
        var start = (typeof el.selectionStart === 'number') ? el.selectionStart : el.value.length;
        var end = (typeof el.selectionEnd === 'number') ? el.selectionEnd : el.value.length;
        var nextVal = el.value.substring(0, start) + ph + el.value.substring(end);
        if (nextVal.length > 1500) {
            window.showToast('warning', 'Template melebihi batas maksimal 1.500 karakter.');
            return;
        }
        el.value = nextVal;
        el.focus();
        el.selectionStart = el.selectionEnd = start + ph.length;
        updateCnt();
    });
});
</script>
<?= $this->endSection() ?>
