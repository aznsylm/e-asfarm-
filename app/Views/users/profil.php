<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('content') ?>
<?php
$errors    = session()->getFlashdata('errors') ?? [];
$isGoogle  = ($user['auth_provider'] ?? 'manual') === 'google';
$isFirst   = ! empty($isFirstSetup);
$todayDate = date('Y-m-d');
?>

<?php if ($isFirst): ?>
    <div class="mz-notice">
        <div>
            <strong>Lengkapi profil Anda.</strong> Nama Lengkap dan Nomor WhatsApp wajib diisi. Pilihan Padukuhan bersifat opsional dan dapat diperbarui kapan saja.
        </div>
    </div>
<?php elseif (empty($user['padukuhan_id'])): ?>
    <div class="mz-notice">
        <div>
            <strong>Padukuhan belum dipilih.</strong> Pilih Padukuhan Anda di bawah agar terhubung dengan kader wilayah setempat (opsional).
        </div>
    </div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Data Diri</h2>
            </div>
            <form action="<?= base_url('pengguna/profil') ?>" method="post" id="formProfilPasien" novalidate>
                <?= csrf_field() ?>
                <?php if (! empty($nextUrl)): ?>
                    <input type="hidden" name="next" value="<?= esc($nextUrl) ?>">
                <?php endif; ?>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="full_name" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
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

                        <div class="col-md-6">
                            <label for="phone_number" class="form-label fw-semibold small">Nomor WhatsApp <span class="text-danger">*</span></label>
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

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">
                                Email
                                <?php if ($isGoogle): ?>
                                    <span class="mz-badge mz-badge-neutral ms-1">Google</span>
                                <?php endif; ?>
                            </label>
                            <input type="email" class="form-control bg-light" value="<?= esc($user['email'] ?? '-') ?>" readonly>
                        </div>

                        <div class="col-md-6">
                            <label for="padukuhan_id" class="form-label fw-semibold small">Padukuhan <span class="text-muted fw-normal">(Opsional)</span></label>
                            <select class="form-select <?= isset($errors['padukuhan_id']) ? 'is-invalid' : '' ?>" id="padukuhan_id" name="padukuhan_id">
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

                        <div class="col-md-6">
                            <label for="gender" class="form-label fw-semibold small">Jenis Kelamin <span class="text-muted fw-normal">(Opsional)</span></label>
                            <select class="form-select <?= isset($errors['gender']) ? 'is-invalid' : '' ?>" id="gender" name="gender">
                                <option value="">-- Pilih --</option>
                                <?php $selGender = old('gender', $user['gender'] ?? ''); ?>
                                <option value="Perempuan" <?= $selGender === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                <option value="Laki-laki" <?= $selGender === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                            </select>
                            <div class="invalid-feedback"><?= esc($errors['gender'] ?? '') ?></div>
                        </div>

                        <div class="col-md-6">
                            <label for="birth_date" class="form-label fw-semibold small">Tanggal Lahir <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="date"
                                   class="form-control <?= isset($errors['birth_date']) ? 'is-invalid' : '' ?>"
                                   id="birth_date"
                                   name="birth_date"
                                   min="1920-01-01"
                                   max="<?= $todayDate ?>"
                                   value="<?= esc(old('birth_date', $user['birth_date'] ?? '')) ?>">
                            <div class="invalid-feedback"><?= esc($errors['birth_date'] ?? 'Tanggal lahir tidak boleh melebihi hari ini.') ?></div>
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label fw-semibold small">Alamat Domisili <span class="text-muted fw-normal">(Opsional)</span></label>
                            <textarea class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>"
                                      id="address"
                                      name="address"
                                      rows="2"
                                      maxlength="255"
                                      placeholder="Dusun, RT/RW, Kalurahan"><?= esc(old('address', $user['address'] ?? '')) ?></textarea>
                            <div class="invalid-feedback"><?= esc($errors['address'] ?? '') ?></div>
                        </div>
                    </div>

                    <?php if (! $isGoogle): ?>
                        <hr class="my-4">
                        <h3 class="h6 text-muted mb-3">Ubah Password <span class="fw-normal small">(Opsional)</span></h3>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="new_password" class="form-label fw-semibold small">Password Baru</label>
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
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label fw-semibold small">Konfirmasi Password</label>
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

                <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <a href="<?= base_url('pengguna/dashboard') ?>" class="btn btn-light border">
                        <?= $isFirst ? 'Lewati' : 'Kembali' ?>
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <?= $isFirst ? 'Simpan & Lanjutkan' : 'Simpan Perubahan' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Kelas Orang Tua</h2>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    Nama, Nomor WhatsApp, dan Padukuhan di sini otomatis tersinkron dengan data peserta Kelas Orang Tua Anda.
                </p>
                <a href="<?= base_url('pengguna/kelas-orang-tua') ?>" class="btn btn-outline-primary w-100">
                    Buka Kelas Orang Tua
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
    const newPw = document.getElementById('new_password');
    const cfmPw = document.getElementById('confirm_password');
    const today = '<?= $todayDate ?>';

    if (phone) {
        phone.addEventListener('input', function () {
            let digits = this.value.replace(/[^0-9]/g, '');
            if (digits.startsWith('62')) digits = '0' + digits.slice(2);
            if (digits.length > 15) digits = digits.slice(0, 15);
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

            if (newPw && newPw.value !== '') {
                if (newPw.value.length < 8) {
                    newPw.classList.add('is-invalid');
                    valid = false;
                } else {
                    newPw.classList.remove('is-invalid');
                }
                if (cfmPw && cfmPw.value !== newPw.value) {
                    cfmPw.classList.add('is-invalid');
                    valid = false;
                } else if (cfmPw) {
                    cfmPw.classList.remove('is-invalid');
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
