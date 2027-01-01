<?= $this->extend('layouts/adminlte_layout') ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        <i class="bi bi-check-circle-fill mr-1"></i> <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<?php if ($errors = session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0 pl-3">
            <?php foreach ($errors as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= base_url('admin/kelola-kelas/pengaturan') ?>" method="post">
    <?= csrf_field() ?>
    <div class="row">
        <div class="col-lg-6 mb-3">
            <div class="card card-outline card-primary h-100">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold"><i class="bi bi-sliders mr-2"></i>Pengaturan Umum &amp; Sertifikat</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="small font-weight-bold">Batas Lulus Global Mini Quiz (%)</label>
                        <input type="number" step="0.1" min="1" max="100" name="skor_minimal_lulus" class="form-control"
                               value="<?= esc(old('skor_minimal_lulus', $cfg['skor_minimal_lulus'] ?? '70')) ?>" required>
                        <small class="text-muted">Digunakan jika modul mingguan tidak memiliki override batas lulus khusus.</small>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="form-check-input" id="swDaftarMandiri" name="izinkan_daftar_mandiri" value="1"
                                   <?= ($cfg['izinkan_daftar_mandiri'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label font-weight-bold small" for="swDaftarMandiri">Izinkan Peserta Onboarding Mandiri</label>
                        </div>
                        <small class="text-muted">Jika aktif, pasien terdaftar bisa langsung mengisi profil Peserta &amp; Anak tanpa menunggu didaftarkan Admin.</small>
                    </div>

                    <hr>
                    <div class="form-group">
                        <label class="small font-weight-bold">Penanda Tangan Sertifikat Kelulusan</label>
                        <input type="text" name="penandatangan_sertifikat" class="form-control"
                               value="<?= esc(old('penandatangan_sertifikat', $cfg['penandatangan_sertifikat'] ?? '')) ?>" required>
                    </div>
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold">Jabatan Penanda Tangan</label>
                        <input type="text" name="jabatan_penandatangan" class="form-control"
                               value="<?= esc(old('jabatan_penandatangan', $cfg['jabatan_penandatangan'] ?? '')) ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="card card-outline card-success h-100">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold"><i class="bi bi-whatsapp mr-2 text-success"></i>Konfigurasi Apoteker WhatsApp</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-7 form-group">
                            <label class="small font-weight-bold">Nama Apoteker Klinis</label>
                            <input type="text" name="wa_apoteker_klinis_nama" class="form-control form-control-sm"
                                   value="<?= esc(old('wa_apoteker_klinis_nama', $cfg['wa_apoteker_klinis_nama'] ?? '')) ?>" required>
                        </div>
                        <div class="col-sm-5 form-group">
                            <label class="small font-weight-bold">No. WA (628xxx)</label>
                            <input type="text" name="wa_apoteker_klinis_nomor" class="form-control form-control-sm"
                                   value="<?= esc(old('wa_apoteker_klinis_nomor', $cfg['wa_apoteker_klinis_nomor'] ?? '')) ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-7 form-group">
                            <label class="small font-weight-bold">Nama Apoteker Etnomedisin</label>
                            <input type="text" name="wa_apoteker_etnomedisin_nama" class="form-control form-control-sm"
                                   value="<?= esc(old('wa_apoteker_etnomedisin_nama', $cfg['wa_apoteker_etnomedisin_nama'] ?? '')) ?>" required>
                        </div>
                        <div class="col-sm-5 form-group">
                            <label class="small font-weight-bold">No. WA (628xxx)</label>
                            <input type="text" name="wa_apoteker_etnomedisin_nomor" class="form-control form-control-sm"
                                   value="<?= esc(old('wa_apoteker_etnomedisin_nomor', $cfg['wa_apoteker_etnomedisin_nomor'] ?? '')) ?>" required>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="small font-weight-bold">Template Pesan Otomatis WhatsApp</label>
                        <textarea name="template_pesan_wa" rows="7" class="form-control form-control-sm" required><?= esc(old('template_pesan_wa', $cfg['template_pesan_wa'] ?? '')) ?></textarea>
                        <small class="text-muted">
                            Placeholder tersedia: <code>{nama_ortu}</code>, <code>{nama_anak}</code>, <code>{usia_bulan}</code>, <code>{riwayat_alergi}</code>, <code>{periode_laporan}</code>, <code>{tanggal}</code>, <code>{bb_kg}</code>, <code>{tb_cm}</code>, <code>{lama_hari}</code>, <code>{keluhan_dipilih}</code>, <code>{obat_kimia}</code>, <code>{alat_takar}</code>, <code>{status_antibiotik}</code>, <code>{etnomedisin_dipilih}</code>, <code>{herbal_dipilih}</code>, <code>{cek_klik_status}</code>.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4 text-right">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg mr-1"></i> Simpan Pengaturan</button>
    </div>
</form>

<?= $this->endSection() ?>
