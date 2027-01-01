<!-- Modal Pengguna / Pasien & Admin -->
<div class="modal fade" id="modalPengguna" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titlePengguna">Tambah Pasien</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="formPengguna" novalidate>
                <input type="hidden" id="penggunaId">
                <input type="hidden" id="penggunaAuthProvider" value="manual">
                <div class="modal-body">
                    <div id="googleAccountNotice" class="p-2 px-3 mb-3 rounded small" style="display:none;background:#EEF6FF;border:1px solid #C6DFFB;border-left:4px solid #0E7AE6;color:#13253A;">
                        <i class="fab fa-google text-primary mr-1"></i>
                        <strong>Akun Google:</strong> Email dan akses masuk dikelola melalui Google. Anda tetap dapat mengelola profil dan Padukuhan pasien.
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="error-message text-danger small mb-1" id="error-full_name" style="display:none;"></div>
                            <input type="text" class="form-control form-control-sm" name="full_name" id="fullNameInput" placeholder="Nama lengkap" maxlength="100" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Username <span class="text-danger">*</span></label>
                            <div class="error-message text-danger small mb-1" id="error-username" style="display:none;"></div>
                            <input type="text" class="form-control form-control-sm" name="username" id="usernameInput" placeholder="3–30 karakter" maxlength="30" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Email <span class="text-danger">*</span></label>
                            <div class="error-message text-danger small mb-1" id="error-email" style="display:none;"></div>
                            <input type="email" class="form-control form-control-sm" name="email" id="emailInput" placeholder="nama@email.com" maxlength="100" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Nomor WhatsApp <span class="text-danger" id="phoneReqMark">*</span></label>
                            <div class="error-message text-danger small mb-1" id="error-phone_number" style="display:none;"></div>
                            <input type="tel" class="form-control form-control-sm" name="phone_number" id="phone_number"
                                   placeholder="081234567890" maxlength="16">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Padukuhan <span class="text-danger" id="padReqMark" style="display:none;">*</span></label>
                            <?php if (session()->get('role') === 'admin'): ?>
                                <?php
                                $padukuhanModel = new \App\Models\PadukuhanModel();
                                $currentPadukuhan = session()->get('padukuhan_id') ? $padukuhanModel->find(session()->get('padukuhan_id')) : null;
                                ?>
                                <input type="text" class="form-control form-control-sm bg-light" value="<?= esc($currentPadukuhan['nama_padukuhan'] ?? '-') ?>" readonly>
                                <input type="hidden" name="padukuhan_id" value="<?= (int) session()->get('padukuhan_id') ?>">
                            <?php else: ?>
                                <div class="error-message text-danger small mb-1" id="error-padukuhan_id" style="display:none;"></div>
                                <select class="form-control form-control-sm" name="padukuhan_id" id="padukuhan_id">
                                    <option value="">-- Belum Memilih Padukuhan --</option>
                                    <?php
                                    $padukuhanModel = new \App\Models\PadukuhanModel();
                                    $padukuhanListModal = $padukuhanModel->orderBy('nama_padukuhan', 'ASC')->findAll();
                                    foreach ($padukuhanListModal as $p):
                                    ?>
                                    <option value="<?= (int) $p['id'] ?>"><?= esc($p['nama_padukuhan']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Jenis Kelamin</label>
                            <div class="error-message text-danger small mb-1" id="error-gender" style="display:none;"></div>
                            <select class="form-control form-control-sm" name="gender" id="genderInput">
                                <option value="">-- Pilih --</option>
                                <option value="Perempuan">Perempuan</option>
                                <option value="Laki-laki">Laki-laki</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Tanggal Lahir</label>
                            <div class="error-message text-danger small mb-1" id="error-birth_date" style="display:none;"></div>
                            <input type="date" class="form-control form-control-sm" name="birth_date" id="birthDateInput" min="1920-01-01" max="<?= date('Y-m-d') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Alamat Domisili</label>
                        <div class="error-message text-danger small mb-1" id="error-address" style="display:none;"></div>
                        <textarea class="form-control form-control-sm" name="address" id="addressInput" rows="2" maxlength="255" placeholder="Dusun, RT/RW, Kalurahan"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3" id="activeFieldWrap" style="display:none;">
                            <label>Status Akun</label>
                            <select class="form-control form-control-sm" name="active" id="activeInput">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                        <?php if (session()->get('role') === 'superadmin'): ?>
                        <div class="col-md-6 mb-3" id="roleFieldWrap">
                            <label>Role <span class="text-danger">*</span></label>
                            <select class="form-control form-control-sm" name="role" id="roleInput" required>
                                <option value="pengguna">Pasien</option>
                                <option value="admin">Admin Padukuhan</option>
                            </select>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-2" id="passwordFieldAdd">
                        <label>Password <span class="text-danger">*</span></label>
                        <div class="error-message text-danger small mb-1" id="error-password" style="display:none;"></div>
                        <div class="input-group input-group-sm">
                            <input type="password" class="form-control" name="password" id="password" placeholder="Minimal 8 karakter" minlength="8" maxlength="128" required>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()" aria-label="Lihat password">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2" id="passwordFieldEdit" style="display:none;">
                        <div class="form-check mb-2">
                            <input type="checkbox" id="resetPasswordCheck" class="form-check-input" onchange="togglePasswordReset()">
                            <label class="form-check-label" for="resetPasswordCheck">
                                <i class="fas fa-key mr-1"></i> Reset Password
                            </label>
                        </div>
                        <div id="passwordResetField" style="display:none;">
                            <label>Password Baru <span class="text-danger">*</span></label>
                            <div class="error-message text-danger small mb-1" id="error-password-edit" style="display:none;"></div>
                            <div class="input-group input-group-sm">
                                <input type="password" class="form-control" name="password" id="password_edit" placeholder="Minimal 8 karakter" minlength="8" maxlength="128">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordEdit()" aria-label="Lihat password">
                                        <i class="fas fa-eye" id="toggleIconEdit"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save mr-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$safeUsers = array_map(static function ($u) {
    return [
        'id'            => (int) ($u['id'] ?? 0),
        'username'      => (string) ($u['username'] ?? ''),
        'full_name'     => (string) ($u['full_name'] ?? ''),
        'email'         => (string) ($u['email'] ?? ''),
        'phone_number'  => (string) ($u['phone_number'] ?? ''),
        'gender'        => (string) ($u['gender'] ?? ''),
        'birth_date'    => (string) ($u['birth_date'] ?? ''),
        'address'       => (string) ($u['address'] ?? ''),
        'padukuhan_id'  => $u['padukuhan_id'] !== null ? (int) $u['padukuhan_id'] : '',
        'role'          => (string) ($u['role'] ?? 'pengguna'),
        'auth_provider' => (string) ($u['auth_provider'] ?? 'manual'),
        'active'        => isset($u['active']) ? (int) $u['active'] : 1,
    ];
}, $users ?? []);
?>
<script>
const dataUsers = <?= json_encode($safeUsers) ?>;

function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

function setModalTitle(title) {
    document.getElementById('titlePengguna').textContent = title;
}

function togglePasswordEdit() {
    const passwordInput = document.getElementById('password_edit');
    const toggleIcon = document.getElementById('toggleIconEdit');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

function togglePasswordReset() {
    const checkbox = document.getElementById('resetPasswordCheck');
    const passwordField = document.getElementById('passwordResetField');
    const passwordInput = document.getElementById('password_edit');

    if (checkbox.checked) {
        passwordField.style.display = 'block';
        passwordInput.required = true;
        passwordInput.disabled = false;
    } else {
        passwordField.style.display = 'none';
        passwordInput.required = false;
        passwordInput.disabled = true;
        passwordInput.value = '';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    $('#password').attr('disabled', false).attr('required', true);
    $('#password_edit').attr('disabled', true);

    const phoneInput = document.getElementById('phone_number');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            if (value.startsWith('62')) value = '0' + value.slice(2);
            if (value.length > 15) value = value.slice(0, 15);
            e.target.value = value;
        });
    }

    const roleSelect = document.getElementById('roleInput');
    if (roleSelect) {
        roleSelect.addEventListener('change', function() {
            const isAdminRole = this.value === 'admin';
            $('#padReqMark').toggle(isAdminRole);
            $('#phoneReqMark').toggle(isAdminRole || !$('#penggunaId').val());
        });
    }
});
</script>
