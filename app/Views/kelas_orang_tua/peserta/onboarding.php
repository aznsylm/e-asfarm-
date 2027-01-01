<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('info')): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle mr-1"></i> <?= esc(session()->getFlashdata('info')) ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle mr-1"></i> <?= esc(session()->getFlashdata('error')) ?>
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

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-friends mr-2"></i>Profil Orang Tua &amp; Anak — Kelas Orang Tua</h3>
            </div>
            <form action="<?= base_url('pengguna/kelas-orang-tua/profil') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="padukuhan_submitted" value="1">
                <div class="card-body">
                    <h6 class="font-weight-bold text-primary mb-3"><i class="fas fa-user mr-1"></i> 1. Data Peserta &amp; Padukuhan</h6>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="nama_ortu">Nama Orang Tua / Ibu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_ortu" name="nama_ortu"
                                   value="<?= esc(old('nama_ortu', $ortu['nama_ortu'] ?? ($user['full_name'] ?: $user['username'] ?? ''))) ?>"
                                   required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="no_wa">Nomor WhatsApp Orang Tua <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="no_wa" name="no_wa"
                                   value="<?= esc(old('no_wa', $ortu['no_wa'] ?? ($user['phone_number'] ?? ''))) ?>"
                                   placeholder="08xxxxxxxxxx" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="padukuhan_id">Padukuhan</label>
                            <select class="form-control" id="padukuhan_id" name="padukuhan_id">
                                <option value="">-- Belum Memilih (Lewati / Diatur SuperAdmin) --</option>
                                <?php $selectedPad = old('padukuhan_id', $user['padukuhan_id'] ?? ''); ?>
                                <?php foreach ($padukuhanList as $p): ?>
                                    <option value="<?= (int) $p['id'] ?>" <?= (string) $selectedPad === (string) $p['id'] ? 'selected' : '' ?>>
                                        <?= esc($p['nama_padukuhan']) ?><?= ! empty($p['kode_padukuhan']) ? ' (' . esc($p['kode_padukuhan']) . ')' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Otomatis tersimpan ke profil akun Anda. Boleh dilewati jika belum mengetahui Padukuhan.</small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="alamat_domisili">Alamat Domisili</label>
                            <input type="text" class="form-control" id="alamat_domisili" name="alamat_domisili"
                                   value="<?= esc(old('alamat_domisili', $ortu['alamat_domisili'] ?? ($user['address'] ?? ''))) ?>"
                                   placeholder="Contoh: Kalurahan Guwosari, Bantul">
                        </div>
                    </div>

                    <hr>
                    <h6 class="font-weight-bold text-primary mb-3"><i class="fas fa-baby mr-1"></i> 2. Data Anak (Acuan Usia, Dosis &amp; Tumbuh Kembang)</h6>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="nama_anak">Nama Anak <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_anak" name="nama_anak"
                                   value="<?= esc(old('nama_anak', $anak['nama_anak'] ?? '')) ?>"
                                   placeholder="Nama panggilan atau nama lengkap anak" required>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="tanggal_lahir">Tanggal Lahir Anak <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                                   max="<?= date('Y-m-d') ?>"
                                   value="<?= esc(old('tanggal_lahir', $anak['tanggal_lahir'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="jenis_kelamin">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                <?php $selJk = old('jenis_kelamin', $anak['jenis_kelamin'] ?? ''); ?>
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki" <?= $selJk === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="Perempuan" <?= $selJk === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label for="riwayat_alergi">Riwayat Alergi Obat / Herbal</label>
                        <input type="text" class="form-control" id="riwayat_alergi" name="riwayat_alergi"
                               value="<?= esc(old('riwayat_alergi', $anak['riwayat_alergi'] ?? 'Tidak ada')) ?>"
                               placeholder="Default: Tidak ada (tulis jika ada alergi obat/makanan tertentu)">
                        <small class="text-muted">Informasi ini akan otomatis dicantumkan saat konsultasi rasionalitas ke Apoteker via WhatsApp.</small>
                    </div>
                </div>
                <div class="card-footer d-flex flex-wrap justify-content-between align-items-center" style="gap: 0.5rem;">
                    <a href="<?= base_url($ortu ? 'pengguna/kelas-orang-tua' : 'pengguna/dashboard') ?>" class="btn btn-default">Kembali</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check mr-1"></i> <?= $ortu ? 'Simpan Perubahan' : 'Simpan & Masuk Kelas' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
