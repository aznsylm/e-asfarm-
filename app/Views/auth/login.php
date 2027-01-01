<?php
$valErrors  = session()->getFlashdata('validation_errors') ?? [];
$googleUrl  = base_url('auth/google') . (! empty($redirect) ? '?redirect=' . urlencode($redirect) : '');
$isGoogleOk = $googleConfigured ?? false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-name" content="<?= csrf_token() ?>">
  <meta name="csrf-token" content="<?= csrf_hash() ?>">
  <title>Masuk — E-Asfarm</title>
  <meta name="description" content="Masuk ke E-Asfarm untuk memantau kesehatan keluarga dan mengikuti Kelas Orang Tua.">

  <?= view('layouts/partials/pwa_head') ?>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700&family=Red+Hat+Display:wght@700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/auth-login.css') ?>?v=20270108">
</head>
<body>
  <main class="auth-viewport">
    <div class="auth-shell">
      <!-- Left Editorial Visual Panel (Desktop & Tablet) -->
      <section class="auth-visual" aria-hidden="true">
        <picture class="auth-visual-picture">
          <source srcset="<?= base_url('assets/images/auth/login-visual.webp') ?>" type="image/webp">
          <img src="<?= base_url('assets/images/auth/login-visual.jpg') ?>" alt="" width="720" height="960">
        </picture>
        <div class="auth-visual-copy">
          <div class="auth-visual-kicker">E-Asfarm · Pendampingan Kesehatan Keluarga</div>
          <h2 class="auth-visual-headline">Pantau kesehatan<br>keluarga Anda</h2>
        </div>
      </section>

      <!-- Right Minimalist Auth Panel -->
      <section class="auth-panel">
        <header class="auth-topbar">
          <a href="<?= base_url('/') ?>" class="auth-brand" aria-label="Beranda E-Asfarm">
            <img src="<?= base_url('assets/images/logos/logo-full.png') ?>" alt="E-Asfarm — FKIK Universitas Alma Ata">
          </a>
          <a href="<?= base_url('/') ?>" class="auth-top-link">
            <i class="bi bi-arrow-left"></i>
            <span>Beranda</span>
          </a>
        </header>

        <div class="auth-form-wrap">
          <h1 class="auth-title">Masuk</h1>

          <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
              <?= esc(session()->getFlashdata('error')) ?>
              <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
          <?php endif; ?>

          <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
              <?= esc(session()->getFlashdata('success')) ?>
              <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
          <?php endif; ?>

          <!-- Pasien & Peserta: Google OAuth -->
          <a href="<?= esc($googleUrl) ?>" class="auth-google-btn <?= ! $isGoogleOk ? 'opacity-75' : '' ?>">
            <svg width="19" height="19" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
              <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z"/>
              <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z"/>
              <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
            </svg>
            <span>Masuk dengan Google</span>
          </a>

          <div class="auth-divider">atau masuk Admin</div>

          <!-- Admin & SuperAdmin: Email & Password -->
          <form action="<?= base_url('auth/login') ?>" method="post" id="loginForm" novalidate>
            <?= csrf_field() ?>
            <?php if (! empty($redirect)): ?>
              <input type="hidden" name="redirect" value="<?= esc($redirect) ?>">
            <?php endif; ?>

            <div class="auth-field">
              <div class="auth-input-wrap">
                <input type="email"
                       class="auth-input <?= isset($valErrors['email']) ? 'is-invalid' : '' ?>"
                       id="email"
                       name="email"
                       value="<?= esc(old('email')) ?>"
                       autocomplete="username"
                       maxlength="100"
                       placeholder="Email Admin"
                       aria-label="Email Admin"
                       required>
                <div class="auth-error" id="emailFeedback">
                  <?= esc($valErrors['email'] ?? 'Masukkan alamat email yang valid.') ?>
                </div>
              </div>
            </div>

            <div class="auth-field">
              <div class="auth-input-wrap">
                <input type="password"
                       class="auth-input auth-input-pass <?= isset($valErrors['password']) ? 'is-invalid' : '' ?>"
                       id="password"
                       name="password"
                       autocomplete="current-password"
                       minlength="8"
                       maxlength="128"
                       placeholder="Password"
                       aria-label="Password"
                       required>
                <button type="button" class="auth-eye-btn" id="togglePassword" aria-label="Tampilkan atau sembunyikan password">
                  <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
                <div class="auth-error" id="passwordFeedback">
                  <?= esc($valErrors['password'] ?? 'Password minimal 8 karakter.') ?>
                </div>
              </div>
            </div>

            <button type="submit" class="auth-submit-btn" id="loginSubmitBtn">
              <i class="bi bi-box-arrow-in-right"></i>
              <span>Masuk</span>
            </button>
          </form>
        </div>

        <footer class="auth-footer">
          <span>&copy; <?= date('Y') ?> E-Asfarm</span>
          <a href="<?= base_url('kontak') ?>">Kontak</a>
        </footer>
      </section>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
  <script>
  (function () {
    const form       = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passInput  = document.getElementById('password');
    const emailFb    = document.getElementById('emailFeedback');
    const passFb     = document.getElementById('passwordFeedback');
    const toggleBtn  = document.getElementById('togglePassword');
    const eyeIcon    = document.getElementById('eyeIcon');
    const submitBtn  = document.getElementById('loginSubmitBtn');

    if (toggleBtn && passInput && eyeIcon) {
      toggleBtn.addEventListener('click', function () {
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

    if (emailInput) emailInput.addEventListener('input', function () { emailInput.classList.remove('is-invalid'); });
    if (passInput) passInput.addEventListener('input', function () { passInput.classList.remove('is-invalid'); });

    if (form) {
      form.addEventListener('submit', function (e) {
        const okEmail = validateEmail();
        const okPass  = validatePassword();
        if (!okEmail || !okPass) {
          e.preventDefault();
          (!okEmail ? emailInput : passInput).focus();
          return;
        }
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.textContent = 'Memproses...';
        }
      });
    }

    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function () {
        navigator.serviceWorker.register('/sw.js').catch(function () {});
      });
    }
  })();
  </script>
</body>
</html>
