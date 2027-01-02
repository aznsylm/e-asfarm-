<?php
$footerFaqSlug = 'umum';
try {
    $cachedSlug = cache('pub_first_faq_slug');
    if (is_string($cachedSlug) && $cachedSlug !== '') {
        $footerFaqSlug = $cachedSlug;
    } else {
        $firstFaq = (new \App\Models\CategoryModel())
            ->select('slug')
            ->where(['type' => 'tanya_jawab', 'is_active' => 1])
            ->first();
        if (! empty($firstFaq['slug'])) {
            $footerFaqSlug = (string) $firstFaq['slug'];
            cache()->save('pub_first_faq_slug', $footerFaqSlug, 600);
        }
    }
} catch (\Throwable $e) {
    // Graceful fallback
}

$isLoggedIn    = session()->get('logged_in') === true;
$userRole      = session()->get('role') ?? 'pengguna';
$isAdmin       = in_array($userRole, ['admin', 'superadmin'], true);
$dashboardUrl  = base_url($isAdmin ? 'admin/dashboard' : 'pengguna/dashboard');
$mulaiKelasUrl = ($isLoggedIn && ! $isAdmin)
    ? base_url('pengguna/kelas-orang-tua')
    : base_url('kelas-orang-tua');
?>
<style>
.ef-footer {
  background-color: #13253A;
  color: rgba(255, 255, 255, 0.86);
  padding: 56px 0 28px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
}
.ef-footer-logo {
  display: inline-block;
  background-color: #FFFFFF;
  border-radius: 12px;
  padding: 6px 12px;
  margin-bottom: 1rem;
  max-width: 100%;
}
.ef-footer-logo img {
  max-height: 44px;
  width: auto;
  display: block;
  object-fit: contain;
}
.ef-footer-desc {
  font-size: 0.9rem;
  line-height: 1.65;
  color: rgba(255, 255, 255, 0.72);
  margin-bottom: 0.85rem;
}
.ef-footer-org {
  font-size: 0.8rem;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.56);
  letter-spacing: 0.02em;
}
.ef-footer-heading {
  font-family: var(--heading-font);
  font-size: 0.78rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: rgba(255, 255, 255, 0.5);
  margin-bottom: 1rem;
}
.ef-footer-links {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 0.55rem;
}
.ef-footer-links a {
  color: rgba(255, 255, 255, 0.82);
  font-size: 0.9rem;
  text-decoration: none;
  transition: color 0.16s ease, transform 0.16s ease;
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
}
.ef-footer-links a:hover {
  color: #FFFFFF;
  transform: translateX(2px);
}
.ef-footer-cta-box {
  background-color: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.12);
  border-radius: 16px;
  padding: 1.25rem;
}
.ef-footer-cta-title {
  font-family: var(--heading-font);
  font-size: 1rem;
  font-weight: 700;
  color: #FFFFFF;
  margin-bottom: 0.4rem;
}
.ef-footer-cta-desc {
  font-size: 0.84rem;
  line-height: 1.55;
  color: rgba(255, 255, 255, 0.72);
  margin-bottom: 1rem;
}
.ef-footer-btn-primary {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  min-height: 42px;
  padding: 0.55rem 1rem;
  border-radius: 10px;
  background-color: #0E7AE6;
  border: 1px solid #0E7AE6;
  color: #FFFFFF;
  font-family: var(--heading-font);
  font-size: 0.86rem;
  font-weight: 700;
  text-decoration: none;
  transition: background-color 0.16s ease;
}
.ef-footer-btn-primary:hover {
  background-color: #0A63BD;
  border-color: #0A63BD;
  color: #FFFFFF;
}
.ef-footer-btn-ghost {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  min-height: 40px;
  padding: 0.5rem 1rem;
  border-radius: 10px;
  background-color: transparent;
  border: 1px solid rgba(255, 255, 255, 0.25);
  color: #FFFFFF;
  font-family: var(--heading-font);
  font-size: 0.85rem;
  font-weight: 600;
  text-decoration: none;
  transition: background-color 0.16s ease, border-color 0.16s ease;
}
.ef-footer-btn-ghost:hover {
  background-color: rgba(255, 255, 255, 0.1);
  border-color: rgba(255, 255, 255, 0.5);
  color: #FFFFFF;
}
.ef-footer-bottom {
  margin-top: 2.5rem;
  padding-top: 1.25rem;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  font-size: 0.84rem;
  color: rgba(255, 255, 255, 0.58);
}
@media (max-width: 991.98px) {
  .ef-footer {
    padding: 44px 0 92px;
  }
}
</style>

<footer class="ef-footer">
  <div class="container">
    <div class="row gy-4 gx-lg-5">
      <!-- Kolom 1: Identitas -->
      <div class="col-lg-4 col-md-6">
        <a href="<?= base_url('/') ?>" class="ef-footer-logo" aria-label="Beranda E-Asfarm">
          <img src="<?= base_url('assets/images/logos/logo-full.png') ?>" alt="E-Asfarm — FKIK Universitas Alma Ata" loading="lazy" decoding="async">
        </a>
        <p class="ef-footer-desc">
          Platform Kelas Orang Tua, pemantauan kesehatan keluarga, dan edukasi farmasi masyarakat berbasis etnomedisin tingkat padukuhan.
        </p>
        <div class="ef-footer-org mb-3">FKIK Universitas Alma Ata · Yogyakarta</div>
        <button type="button" class="ef-footer-btn-ghost d-none" style="width: auto; display: inline-flex; padding: 0.45rem 1rem;" data-pwa-install>
          Pasang Aplikasi di HP
        </button>
      </div>

      <!-- Kolom 2: Navigasi -->
      <div class="col-lg-2 col-6">
        <h4 class="ef-footer-heading">Navigasi</h4>
        <ul class="ef-footer-links">
          <li><a href="<?= base_url('/') ?>">Beranda</a></li>
          <li><a href="<?= base_url('kelas-orang-tua') ?>">Kelas Orang Tua</a></li>
          <li><a href="<?= base_url('layanan') ?>">Layanan</a></li>
          <li><a href="<?= base_url('tentang-kami') ?>">Tentang Kami</a></li>
          <li><a href="<?= base_url('kontak') ?>">Kontak</a></li>
        </ul>
      </div>

      <!-- Kolom 3: Pustaka & Alat -->
      <div class="col-lg-3 col-6">
        <h4 class="ef-footer-heading">Pustaka &amp; Alat</h4>
        <ul class="ef-footer-links">
          <li><a href="<?= base_url('artikel') ?>">Artikel Kesehatan</a></li>
          <li><a href="<?= base_url('poster') ?>">Poster Edukasi</a></li>
          <li><a href="<?= base_url('modul') ?>">Modul Pembelajaran</a></li>
          <li><a href="<?= base_url('etnomedisin') ?>">Panduan Etnomedisin</a></li>
          <li><a href="<?= base_url('kalkulator') ?>">Kalkulator HPL &amp; IMT</a></li>
          <li><a href="<?= base_url('tanya-jawab/' . $footerFaqSlug) ?>">Tanya Jawab (FAQ)</a></li>
        </ul>
      </div>

      <!-- Kolom 4: Sorotan Kelas Orang Tua & Akses Akun -->
      <div class="col-lg-3 col-md-6">
        <div class="ef-footer-cta-box">
          <div class="ef-footer-cta-title">Kelas Orang Tua 12 Minggu</div>
          <p class="ef-footer-cta-desc">
            Belajar mandiri setiap pekan, catat tumbuh kembang anak, dan unduh sertifikat resmi.
          </p>
          <div class="d-flex flex-column gap-2">
            <a href="<?= esc($mulaiKelasUrl, 'attr') ?>" class="ef-footer-btn-primary">
              <?= ($isLoggedIn && ! $isAdmin) ? 'Lanjut Belajar' : 'Mulai Kelas Sekarang' ?>
            </a>
            <?php if ($isLoggedIn): ?>
              <a href="<?= esc($dashboardUrl, 'attr') ?>" class="ef-footer-btn-ghost">
                <?= $isAdmin ? 'Buka Dashboard Admin' : 'Buka Dashboard Saya' ?>
              </a>
            <?php else: ?>
              <a href="<?= base_url('login') ?>" class="ef-footer-btn-ghost">
                Masuk Akun
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="ef-footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start">
      <div>&copy; <?= date('Y') ?> <strong class="text-white">E-Asfarm</strong>. Hak cipta dilindungi.</div>
      <div>Pendampingan Tepat, Generasi Hebat</div>
    </div>
  </div>
</footer>
