<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Masuk Akun<?= $this->endSection() ?>
<?= $this->section('meta_description') ?>Masuk ke E-Asfarm dengan akun Google untuk pasien & peserta Kelas Orang Tua, atau login manual khusus Admin dan SuperAdmin.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$valErrors  = session()->getFlashdata('validation_errors') ?? [];
$googleUrl  = base_url('auth/google') . (! empty($redirect) ? '?redirect=' . urlencode($redirect) : '');
$isGoogleOk = $googleConfigured ?? false;
?>

<section class="login-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10 col-xl-9">
        <div class="login-shell">
          <div class="row g-0">
            <!-- Left Branding Panel -->
            <div class="col-md-5 d-none d-md-block">
              <div class="login-aside">
                <div>
                  <img src="<?= base_url('favicon.svg') ?>" alt="E-Asfarm" width="44" height="44" class="mb-4">
                  <h2>Masuk ke E-Asfarm</h2>
                  <p class="opacity-75 small">
                    Akses riwayat pemantauan kesehatan ibu hamil, balita, dan remaja, ikuti Kelas Orang Tua 12 minggu, serta kelola profil Anda.
                  </p>
                </div>
                <div class="small opacity-75 d-flex flex-column gap-2">
                  <div><i class="bi bi-google me-2"></i>Pasien &amp; Peserta: langsung masuk dengan Google tanpa perlu daftar</div>
                  <div><i class="bi bi-shield-lock me-2"></i>Admin &amp; SuperAdmin: masuk dengan email dan password terdaftar</div>
                </div>
              </div>
            </div>

            <!-- Right Auth Panel -->
            <div class="col-md-7">
              <div class="login-form-pane">
                <div class="mb-4">
                  <h1 class="h3 mb-1">Masuk E-Asfarm</h1>
                  <p class="text-muted small mb-0">Pilih metode masuk sesuai peran akun Anda.</p>
                </div>

                <?php if (session()->getFlashdata('error')): ?>
                  <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                  </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                  <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                  </div>
                <?php endif; ?>

                <!-- 1. PASIEN / PESERTA: GOOGLE OAUTH (TANPA HALAMAN REGISTER) -->
                <div class="p-3 rounded-3 border mb-4" style="background: var(--background-color); border-color: var(--border-color) !important;">
                  <div class="small fw-bold mb-1">Untuk Pasien &amp; Peserta Kelas Orang Tua</div>
                  <p class="text-muted small mb-3">
                    Tidak perlu membuat akun terpisah. Akun Anda otomatis aktif saat pertama kali masuk dengan Google.
                  </p>
                  <a href="<?= esc($googleUrl) ?>"
                     class="btn w-100 d-inline-flex align-items-center justify-content-center gap-2 fw-bold bg-white border shadow-sm <?= ! $isGoogleOk ? 'opacity-75' : '' ?>"
                     style="min-height: 48px; border-radius: 12px; color: var(--heading-color); border-color: var(--border-strong) !important;">
                    <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true">
                      <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
                      <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z"/>
                      <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z"/>
                      <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
                    </svg>
                    <span>Masuk dengan Google</span>
                  </a>
                  <?php if (! $isGoogleOk): ?>
                    <div class="small text-muted mt-2">
                      <i class="bi bi-info-circle me-1"></i>Kredensial Google OAuth belum diisi di <code>.env</code>.
                    </div>
                  <?php endif; ?>
                </div>

                <!-- PEMISAH -->
                <div class="d-flex align-items-center gap-2 my-3 text-muted small">
                  <hr class="flex-grow-1 m-0">
                  <span>Khusus Admin &amp; SuperAdmin</span>
                  <hr class="flex-grow-1 m-0">
                </div>

                <!-- 2. ADMIN & SUPERADMIN: LOGIN MANUAL EMAIL & PASSWORD -->
                <form action="<?= base_url('auth/login') ?>" method="post" id="loginForm" novalidate>
                  <?= csrf_field() ?>
                  <?php if (! empty($redirect)): ?>
                    <input type="hidden" name="redirect" value="<?= esc($redirect) ?>">
                  <?php endif; ?>

                  <div class="mb-3">
                    <label for="email" class="form-label small fw-bold">Email Admin / SuperAdmin</label>
                    <input type="email"
                           class="form-control <?= isset($valErrors['email']) ? 'is-invalid' : '' ?>"
                           id="email"
                           name="email"
                           value="<?= esc(old('email')) ?>"
                           autocomplete="username"
                           maxlength="100"
                           placeholder="nama@e-asfarm.com"
                           required>
                    <div class="invalid-feedback" id="emailFeedback">
                      <?= esc($valErrors['email'] ?? 'Masukkan alamat email yang valid.') ?>
                    </div>
                  </div>

                  <div class="mb-4">
                    <label for="password" class="form-label small fw-bold">Password</label>
                    <div class="input-group has-validation">
                      <input type="password"
                             class="form-control <?= isset($valErrors['password']) ? 'is-invalid' : '' ?>"
                             id="password"
                             name="password"
                             autocomplete="current-password"
                             minlength="8"
                             maxlength="128"
                             placeholder="Minimal 8 karakter"
                             required>
                      <button type="button" class="btn btn-outline-secondary" id="togglePassword"
                              style="border-radius: 0 12px 12px 0; border-color: var(--border-strong);"
                              aria-label="Tampilkan atau sembunyikan password">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                      </button>
                      <div class="invalid-feedback" id="passwordFeedback">
                        <?= esc($valErrors['password'] ?? 'Password minimal 8 karakter.') ?>
                      </div>
                    </div>
                  </div>

                  <button type="submit" class="btn-enamel w-100 mb-3">Masuk sebagai Admin</button>
                </form>

                <div class="pt-2">
                  <a href="<?= base_url('/') ?>" class="small fw-bold d-inline-flex align-items-center gap-1">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  const form = document.getElementById('loginForm');
  const emailInput = document.getElementById('email');
  const passInput = document.getElementById('password');
  const emailFb = document.getElementById('emailFeedback');
  const passFb = document.getElementById('passwordFeedback');
  const toggleBtn = document.getElementById('togglePassword');
  const eyeIcon = document.getElementById('eyeIcon');

  if (toggleBtn && passInput && eyeIcon) {
    toggleBtn.addEventListener('click', () => {
      const show = passInput.type === 'password';
      passInput.type = show ? 'text' : 'password';
      eyeIcon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
  }

  function validateEmail() {
    const val = emailInput.value.trim();
    if (!val) {
      emailInput.classList.add('is-invalid');
      emailFb.textContent = 'Email wajib diisi.';
      return false;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
      emailInput.classList.add('is-invalid');
      emailFb.textContent = 'Format email tidak valid.';
      return false;
    }
    emailInput.classList.remove('is-invalid');
    return true;
  }

  function validatePassword() {
    const val = passInput.value;
    if (!val) {
      passInput.classList.add('is-invalid');
      passFb.textContent = 'Password wajib diisi.';
      return false;
    }
    if (val.length < 8) {
      passInput.classList.add('is-invalid');
      passFb.textContent = 'Password minimal 8 karakter.';
      return false;
    }
    passInput.classList.remove('is-invalid');
    return true;
  }

  if (emailInput) emailInput.addEventListener('input', () => emailInput.classList.remove('is-invalid'));
  if (passInput) passInput.addEventListener('input', () => passInput.classList.remove('is-invalid'));

  if (form) {
    form.addEventListener('submit', (e) => {
      const okEmail = validateEmail();
      const okPass = validatePassword();
      if (!okEmail || !okPass) {
        e.preventDefault();
        (!okEmail ? emailInput : passInput).focus();
      }
    });
  }
})();
</script>
<?= $this->endSection() ?>
