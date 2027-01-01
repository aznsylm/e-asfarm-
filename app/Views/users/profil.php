<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('styles') ?>
<style>
.profil-notice {
    background: #EEF6FF;
    border: 1px solid #C6DFFB;
    border-left: 4px solid #0E7AE6;
    color: #13253A;
    border-radius: 6px;
    padding: 0.85rem 1rem;
    font-size: 0.92rem;
}
.profil-google-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    background: #EEF6FF;
    color: #0E7AE6;
    border: 1px solid #C6DFFB;
    border-radius: 999px;
    padding: 0.1rem 0.55rem;
    font-size: 0.72rem;
    font-weight: 600;
    vertical-align: middle;
}
.card-footer.profil-footer::after {
    display: none !important;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$errors    = session()->getFlashdata('errors') ?? [];
$isGoogle  = ($user['auth_provider'] ?? 'manual') === 'google';
$isFirst   = ! empty($isFirstSetup);
$todayDate = date('Y-m-d');
?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">&times;</button>
        <i class="fas fa-check-circle mr-1"></i> <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">&times;</button>
        <i class="fas fa-exclamation-triangle mr-1"></i> <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<?php if ($isFirst): ?>
    <div class="profil-notice mb-3">
        <i class="fas fa-user-check text-primary mr-1"></i>
        <strong>Lengkapi profil Anda</strong> (Nama &amp; Nomor WhatsApp wajib diisi). Pilihan Padukuhan bersifat opsional dan dapat diperbarui kapan saja.
    </div>
<?php elseif (empty($user['padukuhan_id'])): ?>
    <div class="profil-notice mb-3">
        <i class="fas fa-map-marker-alt text-primary mr-1"></i>
        <strong>Padukuhan belum dipilih.</strong> Pilih Padukuhan Anda di bawah agar terhubung dengan kader wilayah setempat (opsional).
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-edit mr-2"></i>Data Diri</h3>
            </div>
            <form action="<?= base_url('pengguna/profil') ?>" method="post" id="formProfilPasien" novalidate>
                <?= csrf_field() ?>
                <?php if (! empty($nextUrl)): ?>
                    <input type="hidden" name="next" value="<?= esc($nextUrl) ?>">
                <?php endif; ?>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="full_name">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                                   id="full_name"
                                   name="full_name"
                                   value="<?= esc(old('full_name', $user['full_name'] ?: $user['username'])) ?>"
                                   placeholder="Nama sesuai KTP / identitas"
                                   minlength="3"
                                   maxlength="100"
                                   required>
                            <div class="invalid-feedback"><?= esc($errors['full_name'] ?? 'Nama lengkap wajib diisi (3–100 karakter).') ?></div>
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="phone_number">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel"
                                   class="form-control <?= isset($errors['phone_number']) ? 'is-invalid' : '' ?>"
                                   id="phone_number"
                                   name="phone_number"
                                   value="<?= esc(old('phone_number', $user['phone_number'] ?? '')) ?>"
                                   placeholder="081234567890"
                                   inputmode="numeric"
                                   maxlength="16"
                                   required>
                            <div class="invalid-feedback"><?= esc($errors['phone_number'] ?? 'Gunakan 10–15 digit angka diawali 08.') ?></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>
                                Email
                                <?php if ($isGoogle): ?>
                                    <span class="profil-google-badge ml-1"><i class="fab fa-google"></i> Google</span>
                                <?php endif; ?>
                            </label>
                            <input type="email" class="form-control bg-light" value="<?= esc($user['email'] ?? '-') ?>" readonly>
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="padukuhan_id">Padukuhan <small class="text-muted font-weight-normal">(Opsional)</small></label>
                            <select class="form-control <?= isset($errors['padukuhan_id']) ? 'is-invalid' : '' ?>" id="padukuhan_id" name="padukuhan_id">
                                <option value="">-- Pilih Padukuhan --</option>
                                <?php $selectedPadukuhan = old('padukuhan_id', $user['padukuhan_id'] ?? ''); ?>
                                <?php foreach ($padukuhanList as $p): ?>
                                    <option value="<?= (int) $p['id'] ?>" <?= (string) $selectedPadukuhan === (string) $p['id'] ? 'selected' : '' ?>>
                                        <?= esc($p['nama_padukuhan']) ?><?= ! empty($p['kode_padukuhan']) ? ' (' . esc($p['kode_padukuhan']) . ')' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"><?= esc($errors['padukuhan_id'] ?? '') ?></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="gender">Jenis Kelamin <small class="text-muted font-weight-normal">(Opsional)</small></label>
                            <select class="form-control <?= isset($errors['gender']) ? 'is-invalid' : '' ?>" id="gender" name="gender">
                                <option value="">-- Pilih --</option>
                                <?php $selGender = old('gender', $user['gender'] ?? ''); ?>
                                <option value="Perempuan" <?= $selGender === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                <option value="Laki-laki" <?= $selGender === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                            </select>
                            <div class="invalid-feedback"><?= esc($errors['gender'] ?? '') ?></div>
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="birth_date">Tanggal Lahir <small class="text-muted font-weight-normal">(Opsional)</small></label>
                            <input type="date"
                                   class="form-control <?= isset($errors['birth_date']) ? 'is-invalid' : '' ?>"
                                   id="birth_date"
                                   name="birth_date"
                                   min="1920-01-01"
                                   max="<?= $todayDate ?>"
                                   value="<?= esc(old('birth_date', $user['birth_date'] ?? '')) ?>">
                            <div class="invalid-feedback"><?= esc($errors['birth_date'] ?? 'Tanggal lahir tidak boleh melebihi hari ini.') ?></div>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label for="address">Alamat Domisili <small class="text-muted font-weight-normal">(Opsional)</small></label>
                        <textarea class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>"
                                  id="address"
                                  name="address"
                                  rows="2"
                                  maxlength="255"
                                  placeholder="Dusun, RT/RW, Kalurahan"><?= esc(old('address', $user['address'] ?? '')) ?></textarea>
                        <div class="invalid-feedback"><?= esc($errors['address'] ?? '') ?></div>
                    </div>

                    <?php if (! $isGoogle): ?>
                        <hr>
                        <h6 class="font-weight-bold text-muted mb-3">Ubah Password <small class="font-weight-normal">(Opsional)</small></h6>
                        <div class="row">
                            <div class="col-md-6 form-group mb-md-0">
                                <label for="new_password">Password Baru</label>
                                <input type="password"
                                       class="form-control <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>"
                                       id="new_password"
                                       name="new_password"
                                       autocomplete="new-password"
                                       minlength="8"
                                       maxlength="128"
                                       placeholder="Minimal 8 karakter">
                                <div class="invalid-feedback"><?= esc($errors['new_password'] ?? 'Minimal 8 karakter.') ?></div>
                            </div>
                            <div class="col-md-6 form-group mb-0">
                                <label for="confirm_password">Konfirmasi Password</label>
                                <input type="password"
                                       class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                                       id="confirm_password"
                                       name="confirm_password"
                                       autocomplete="new-password"
                                       placeholder="Ulangi password baru">
                                <div class="invalid-feedback"><?= esc($errors['confirm_password'] ?? 'Konfirmasi password tidak cocok.') ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="card-footer profil-footer d-flex flex-wrap justify-content-between align-items-center" style="gap: 0.5rem;">
                    <a href="<?= base_url('pengguna/dashboard') ?>" class="btn btn-default">
                        <i class="fas fa-arrow-left mr-1"></i> <?= $isFirst ? 'Lewati' : 'Kembali' ?>
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> <?= $isFirst ? 'Simpan & Lanjutkan' : 'Simpan Perubahan' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-graduation-cap mr-2"></i>Kelas Orang Tua</h3>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    Nama, Nomor WhatsApp, dan Padukuhan di sini otomatis terhubung dengan data peserta Kelas Orang Tua Anda.
                </p>
                <a href="<?= base_url('pengguna/kelas-orang-tua') ?>" class="btn btn-outline-primary btn-block">
                    <i class="fas fa-arrow-right mr-1"></i> Buka Kelas Orang Tua
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const form  = document.getElementById('formProfilPasien');
    const name  = document.getElementById('full_name');
    const phone = document.getElementById('phone_number');
    const birth = document.getElementById('birth_date');
    const today = '<?= $todayDate ?>';

    if (phone) {
        phone.addEventListener('input', function () {
            let digits = this.value.replace(/[^0-9]/g, '');
            if (digits.startsWith('62')) {
                digits = '0' + digits.slice(2);
            }
            if (digits.length > 15) {
                digits = digits.slice(0, 15);
            }
            this.value = digits;
            if (this.classList.contains('is-invalid') && /^08[0-9]{8,13}$/.test(digits)) {
                this.classList.remove('is-invalid');
            }
        });
    }

    if (name) {
        name.addEventListener('input', function () {
            if (this.classList.contains('is-invalid') && this.value.trim().length >= 3) {
                this.classList.remove('is-invalid');
            }
        });
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            let valid = true;

            const nVal = name.value.trim();
            if (nVal.length < 3 || nVal.length > 100 || !/^[\p{L}\s.,'\-]+$/u.test(nVal)) {
                name.classList.add('is-invalid');
                valid = false;
            } else {
                name.classList.remove('is-invalid');
            }

            let pVal = phone.value.replace(/[^0-9]/g, '');
            if (pVal.startsWith('62')) pVal = '0' + pVal.slice(2);
            phone.value = pVal;
            if (!/^08[0-9]{8,13}$/.test(pVal)) {
                phone.classList.add('is-invalid');
                valid = false;
            } else {
                phone.classList.remove('is-invalid');
            }

            if (birth && birth.value) {
                if (birth.value > today || birth.value < '1920-01-01') {
                    birth.classList.add('is-invalid');
                    valid = false;
                } else {
                    birth.classList.remove('is-invalid');
                }
            }

            if (!valid) {
                e.preventDefault();
            }
        });
    }
})();
</script>
<?= $this->endSection() ?>
