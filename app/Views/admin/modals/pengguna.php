<!-- Modal Pengguna / Pasien & Admin (Bootstrap 5) -->
<div class="modal fade" id="modalPengguna" tabindex="-1" aria-labelledby="titlePengguna" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titlePengguna">Tambah Pasien</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formPengguna" novalidate>
                <input type="hidden" id="penggunaId">
                <input type="hidden" id="penggunaAuthProvider" value="manual">
                <div class="modal-body">
                    <div id="googleAccountNotice" class="mz-notice mb-3" style="display:none;">
                        <div>
                            <strong>Akun Google:</strong> Email dan akses masuk dikelola melalui Google. Anda tetap dapat mengelola profil dan Padukuhan pasien.
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="error-message text-danger small mb-1" id="error-full_name" style="display:none;"></div>
                            <input type="text" class="form-control form-control-sm" name="full_name" id="fullNameInput" placeholder="Nama lengkap" maxlength="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Username <span class="text-danger">*</span></label>
                            <div class="error-message text-danger small mb-1" id="error-username" style="display:none;"></div>
                            <input type="text" class="form-control form-control-sm" name="username" id="usernameInput" placeholder="3–30 karakter" maxlength="30" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                            <div class="error-message text-danger small mb-1" id="error-email" style="display:none;"></div>
                            <input type="email" class="form-control form-control-sm" name="email" id="emailInput" placeholder="nama@email.com" maxlength="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor WhatsApp <span class="text-danger" id="phoneReqMark">*</span></label>
                            <div class="error-message text-danger small mb-1" id="error-phone_number" style="display:none;"></div>
                            <input type="tel" class="form-control form-control-sm" name="phone_number" id="phone_number" placeholder="081234567890" maxlength="16">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Padukuhan <span class="text-danger" id="padReqMark" style="display:none;">*</span></label>
                            <?php if (session()->get('role') === 'admin'): ?>
                                <?php
                                $padNamaSession = (string) (session()->get('padukuhan_nama') ?? '');
                                if ($padNamaSession === '' && session()->get('padukuhan_id')) {
                                    $pRow           = (new \App\Models\PadukuhanModel())->select('nama_padukuhan')->find(session()->get('padukuhan_id'));
                                    $padNamaSession = $pRow['nama_padukuhan'] ?? '-';
                                }
                                ?>
                                <input type="text" class="form-control form-control-sm bg-light" value="<?= esc($padNamaSession ?: '-') ?>" readonly>
                                <input type="hidden" name="padukuhan_id" value="<?= (int) session()->get('padukuhan_id') ?>">
                            <?php else: ?>
                                <div class="error-message text-danger small mb-1" id="error-padukuhan_id" style="display:none;"></div>
                                <select class="form-select form-select-sm" name="padukuhan_id" id="padukuhan_id">
                                    <option value="">-- Belum Memilih Padukuhan --</option>
                                    <?php
                                    $padukuhanListModal = $padukuhanList ?? (new \App\Models\PadukuhanModel())->orderBy('nama_padukuhan', 'ASC')->findAll();
                                    foreach ($padukuhanListModal as $p):
                                    ?>
                                    <option value="<?= (int) $p['id'] ?>"><?= esc($p['nama_padukuhan']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Jenis Kelamin</label>
                            <div class="error-message text-danger small mb-1" id="error-gender" style="display:none;"></div>
                            <select class="form-select form-select-sm" name="gender" id="genderInput">
                                <option value="">-- Pilih --</option>
                                <option value="Perempuan">Perempuan</option>
                                <option value="Laki-laki">Laki-laki</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Tanggal Lahir</label>
                            <div class="error-message text-danger small mb-1" id="error-birth_date" style="display:none;"></div>
                            <input type="date" class="form-control form-control-sm" name="birth_date" id="birthDateInput" min="1920-01-01" max="<?= date('Y-m-d') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat Domisili</label>
                        <div class="error-message text-danger small mb-1" id="error-address" style="display:none;"></div>
                        <textarea class="form-control form-control-sm" name="address" id="addressInput" rows="2" maxlength="255" placeholder="Dusun, RT/RW, Kalurahan"></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6" id="activeFieldWrap" style="display:none;">
                            <label class="form-label small fw-semibold">Status Akun</label>
                            <select class="form-select form-select-sm" name="active" id="activeInput">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                        <?php if (session()->get('role') === 'superadmin'): ?>
                        <div class="col-md-6" id="roleFieldWrap">
                            <label class="form-label small fw-semibold">Role <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" name="role" id="roleInput" required>
                                <option value="pengguna">Pasien</option>
                                <option value="admin">Admin Padukuhan</option>
                            </select>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-2" id="passwordFieldAdd">
                        <label class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                        <div class="error-message text-danger small mb-1" id="error-password" style="display:none;"></div>
                        <div class="input-group input-group-sm">
                            <input type="password" class="form-control" name="password" id="password" placeholder="Minimal 8 karakter" minlength="8" maxlength="128" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()" aria-label="Lihat password">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-2" id="passwordFieldEdit" style="display:none;">
                        <div class="form-check mb-2">
                            <input type="checkbox" id="resetPasswordCheck" class="form-check-input" onchange="togglePasswordReset()">
                            <label class="form-check-label small" for="resetPasswordCheck">Reset Password</label>
                        </div>
                        <div id="passwordResetField" style="display:none;">
                            <label class="form-label small fw-semibold">Password Baru <span class="text-danger">*</span></label>
                            <div class="error-message text-danger small mb-1" id="error-password-edit" style="display:none;"></div>
                            <div class="input-group input-group-sm">
                                <input type="password" class="form-control" name="password" id="password_edit" placeholder="Minimal 8 karakter" minlength="8" maxlength="128">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordEdit()" aria-label="Lihat password">
                                    <i class="bi bi-eye" id="toggleIconEdit"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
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
const dataUsers = <?= json_encode($safeUsers, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

function togglePassword() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('toggleIcon');
    const show  = input.type === 'password';
    input.type  = show ? 'text' : 'password';
    icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
}

function setModalTitle(title) {
    document.getElementById('titlePengguna').textContent = title;
}

function togglePasswordEdit() {
    const input = document.getElementById('password_edit');
    const icon  = document.getElementById('toggleIconEdit');
    const show  = input.type === 'password';
    input.type  = show ? 'text' : 'password';
    icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
}

function togglePasswordReset() {
    const checkbox = document.getElementById('resetPasswordCheck');
    const field    = document.getElementById('passwordResetField');
    const input    = document.getElementById('password_edit');

    if (checkbox.checked) {
        field.style.display = 'block';
        input.required = true;
        input.disabled = false;
    } else {
        field.style.display = 'none';
        input.required = false;
        input.disabled = true;
        input.value = '';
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
