<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Beranda<?= $this->endSection() ?>
<?= $this->section('meta_description') ?>Ikuti Kelas Orang Tua 12 Minggu, pantau tumbuh kembang & obat anak, serta akses edukasi kesehatan ibu hamil, balita, dan remaja di E-Asfarm.<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
/* ==========================================================================
   BERANDA E-ASFARM — CLEAN FLAT EDITORIAL (ZERO GRADIENT, ZERO BORDER-LEFT)
   ========================================================================== */

/* 1. Full-Bleed Flat Hero — Kelas Orang Tua */
.kot-hero {
  position: relative;
  min-height: 86vh;
  max-height: 760px;
  display: flex;
  align-items: center;
  overflow: hidden;
  background-color: #13253A;
  padding: 112px 0 72px;
}
.kot-hero-bg {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: 62% 24%;
  display: block;
  z-index: 0;
}
.kot-hero-scrim {
  position: absolute;
  inset: 0;
  background-color: rgba(15, 23, 42, 0.52);
  z-index: 1;
}
.kot-hero-content {
  position: relative;
  z-index: 2;
  max-width: 600px;
}
.kot-hero-eyebrow {
  display: inline-block;
  font-family: var(--heading-font);
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: #FFFFFF;
  background-color: #0E7AE6;
  padding: 0.35rem 0.9rem;
  border-radius: 99px;
  margin-bottom: 1.15rem;
}
.kot-hero-title {
  font-family: var(--heading-font);
  font-size: clamp(2.1rem, 4.4vw, 3.35rem);
  font-weight: 800;
  line-height: 1.12;
  letter-spacing: -0.025em;
  color: #FFFFFF;
  margin-bottom: 1rem;
}
.kot-hero-sub {
  font-size: 1.05rem;
  line-height: 1.62;
  color: rgba(255, 255, 255, 0.92);
  margin-bottom: 1.75rem;
  max-width: 520px;
}
.kot-hero-cta-primary {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 48px;
  padding: 0.7rem 1.6rem;
  border-radius: 99px;
  background-color: #0E7AE6;
  border: 1px solid #0E7AE6;
  color: #FFFFFF;
  font-family: var(--heading-font);
  font-size: 0.95rem;
  font-weight: 700;
  text-decoration: none;
  transition: background-color 0.18s ease, transform 0.16s ease;
}
.kot-hero-cta-primary:hover {
  background-color: #0A63BD;
  border-color: #0A63BD;
  color: #FFFFFF;
  transform: translateY(-1px);
}
.kot-hero-cta-secondary {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 48px;
  padding: 0.7rem 1.5rem;
  border-radius: 99px;
  background-color: rgba(255, 255, 255, 0.14);
  border: 1px solid rgba(255, 255, 255, 0.65);
  color: #FFFFFF;
  font-family: var(--heading-font);
  font-size: 0.95rem;
  font-weight: 700;
  text-decoration: none;
  transition: background-color 0.18s ease, color 0.18s ease;
}
.kot-hero-cta-secondary:hover {
  background-color: #FFFFFF;
  border-color: #FFFFFF;
  color: #13253A;
}

/* 2. Strip 3 Nilai Utama */
.kot-value-strip {
  background-color: #FFFFFF;
  border-bottom: 1px solid var(--border-color, #E2E8F0);
}
.kot-value-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
}
.kot-value-item {
  padding: 1.5rem 1.75rem;
  border-right: 1px solid var(--border-color, #E2E8F0);
}
.kot-value-item:first-child { padding-left: 0; }
.kot-value-item:last-child  { border-right: 0; padding-right: 0; }
.kot-value-num {
  display: inline-block;
  font-family: var(--heading-font);
  font-size: 0.75rem;
  font-weight: 800;
  letter-spacing: 0.06em;
  color: #0E7AE6;
  margin-bottom: 0.35rem;
}
.kot-value-title {
  font-family: var(--heading-font);
  font-size: 1.02rem;
  font-weight: 700;
  color: #13253A;
  margin-bottom: 0.25rem;
}
.kot-value-desc {
  font-size: 0.87rem;
  line-height: 1.5;
  color: #64748B;
  margin: 0;
}

/* 3. Cara Mengikuti Kelas (3 Langkah) + 5 Tahap Kurikulum */
.kot-step-card {
  height: 100%;
  background-color: #FFFFFF;
  border: 1px solid var(--border-color, #E2E8F0);
  border-radius: 18px;
  padding: 1.5rem;
  transition: border-color 0.18s ease, transform 0.18s ease;
}
.kot-step-card:hover {
  border-color: rgba(14, 122, 230, 0.4);
  transform: translateY(-2px);
}
.kot-step-pill {
  display: inline-block;
  font-family: var(--heading-font);
  font-size: 0.74rem;
  font-weight: 800;
  letter-spacing: 0.05em;
  text-transform: uppercase;
  color: #0E7AE6;
  background-color: #EAF3FE;
  padding: 0.28rem 0.7rem;
  border-radius: 99px;
  margin-bottom: 0.85rem;
}
.kot-stage-strip {
  background-color: #FFFFFF;
  border: 1px solid var(--border-color, #E2E8F0);
  border-radius: 18px;
  padding: 1.25rem 1.5rem;
}
.kot-stage-grid {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 0.75rem;
}
.kot-stage-tile {
  background-color: #F8FAFC;
  border: 1px solid var(--border-color, #E2E8F0);
  border-radius: 12px;
  padding: 0.85rem 0.9rem;
}
.kot-stage-wk {
  font-family: var(--heading-font);
  font-size: 0.72rem;
  font-weight: 800;
  color: #0E7AE6;
  text-transform: uppercase;
  letter-spacing: 0.04em;
}
.kot-stage-name {
  font-family: var(--heading-font);
  font-size: 0.9rem;
  font-weight: 700;
  color: #13253A;
  margin: 0.2rem 0 0.25rem;
}
.kot-stage-desc {
  font-size: 0.78rem;
  line-height: 1.45;
  color: #64748B;
  margin: 0;
}

/* 6. Artikel Asimetris (1 Utama + 4 Horizontal Kompak) */
.home-art-featured-media { aspect-ratio: 16 / 10; }
.home-art-stack {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  gap: 0.9rem;
}
.home-art-row {
  display: flex;
  align-items: stretch;
  gap: 1rem;
  padding: 0.8rem;
  background: var(--surface-color, #FFFFFF);
  border: 1px solid var(--border-color, #E2E8F0);
  border-radius: 16px;
  transition: border-color 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
  flex: 1;
}
.home-art-row:hover {
  border-color: rgba(14, 122, 230, 0.4);
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(19, 37, 58, 0.06);
}
.home-art-thumb {
  width: 118px;
  min-width: 118px;
  aspect-ratio: 4 / 3;
  border-radius: 11px;
  overflow: hidden;
  background: #F1F5F9;
  display: block;
  align-self: center;
}
.home-art-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
.home-art-body {
  display: flex;
  flex-direction: column;
  min-width: 0;
  flex: 1;
}
.home-art-title {
  font-size: 0.96rem;
  line-height: 1.38;
  font-weight: 700;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* 7. FAQ Editorial Spotlight */
.home-faq-topic-pill {
  display: inline-flex;
  align-items: center;
  padding: 0.35rem 0.85rem;
  border-radius: 99px;
  font-size: 0.82rem;
  font-weight: 600;
  color: var(--heading-color, #13253A);
  background: var(--surface-color, #FFFFFF);
  border: 1px solid var(--border-color, #E2E8F0);
  text-decoration: none;
  transition: border-color 0.16s ease, color 0.16s ease, background-color 0.16s ease;
}
.home-faq-topic-pill:hover {
  border-color: var(--accent-color, #0E7AE6);
  color: var(--accent-color, #0E7AE6);
  background: var(--accent-soft, #EAF3FE);
}
.home-faq-list { display: flex; flex-direction: column; gap: 0.75rem; }
.home-faq-card {
  background: var(--surface-color, #FFFFFF);
  border: 1px solid var(--border-color, #E2E8F0);
  border-radius: 16px;
  overflow: hidden;
  transition: border-color 0.18s ease, box-shadow 0.18s ease;
}
.home-faq-card:has(.home-faq-trigger:not(.collapsed)) {
  border-color: rgba(14, 122, 230, 0.45);
  box-shadow: 0 8px 22px rgba(19, 37, 58, 0.06);
}
.home-faq-trigger {
  width: 100%;
  background: transparent;
  border: 0;
  padding: 1.05rem 1.2rem;
  display: flex;
  align-items: center;
  gap: 0.9rem;
  text-align: left;
  cursor: pointer;
}
.home-faq-num {
  font-size: 0.8rem;
  font-weight: 800;
  color: var(--accent-color, #0E7AE6);
  background: var(--accent-soft, #EAF3FE);
  width: 32px;
  height: 32px;
  border-radius: 10px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.home-faq-q {
  flex: 1;
  font-weight: 700;
  font-size: 0.98rem;
  line-height: 1.4;
  color: var(--heading-color, #13253A);
}
.home-faq-icon {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  border: 1px solid var(--border-color, #E2E8F0);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 1.05rem;
  font-weight: 600;
  color: #64748B;
  flex-shrink: 0;
  transition: transform 0.2s ease, background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease;
}
.home-faq-trigger:not(.collapsed) .home-faq-icon {
  transform: rotate(45deg);
  background: var(--accent-color, #0E7AE6);
  border-color: var(--accent-color, #0E7AE6);
  color: #FFFFFF;
}
.home-faq-answer {
  padding: 0 1.2rem 1.15rem 3.9rem;
  font-size: 0.9rem;
  line-height: 1.65;
  color: #475569;
}

/* 8. Penutup CTA Cerah (Kontras Bersih di Atas Footer Deep Navy) */
.home-closing-cta {
  background-color: #FFFFFF;
  border: 1px solid var(--border-color, #E2E8F0);
  border-radius: 22px;
  padding: 2.5rem;
}

@media (max-width: 991.98px) {
  .kot-hero { min-height: 82vh; padding: 104px 0 56px; }
  .kot-hero-bg { object-position: 70% 22%; }
  .kot-value-grid { grid-template-columns: 1fr; }
  .kot-value-item { border-right: 0; border-bottom: 1px solid var(--border-color, #E2E8F0); padding: 1.15rem 0; }
  .kot-value-item:last-child { border-bottom: 0; }
  .kot-stage-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}

@media (max-width: 575.98px) {
  .kot-hero { min-height: 86svh; max-height: none; align-items: flex-end; padding: 96px 0 42px; }
  .kot-hero-bg { object-position: 74% 18%; }
  .kot-hero-scrim { background-color: rgba(15, 23, 42, 0.56); }
  .kot-hero-sub { font-size: 0.96rem; margin-bottom: 1.35rem; }
  .kot-hero-cta-primary, .kot-hero-cta-secondary { width: 100%; }
  .kot-stage-grid { grid-template-columns: 1fr; }
  .home-art-row { gap: 0.75rem; padding: 0.65rem; }
  .home-art-thumb { width: 88px; min-width: 88px; }
  .home-art-title { font-size: 0.9rem; }
  .home-faq-trigger { padding: 0.9rem 1rem; gap: 0.7rem; }
  .home-faq-q { font-size: 0.92rem; }
  .home-faq-answer { padding: 0 1rem 1rem 1rem; }
  .home-closing-cta { padding: 1.5rem; }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$isLoggedInPasien = (session()->get('logged_in') === true && (session()->get('role') ?? 'pengguna') === 'pengguna');
$mulaiKelasUrl    = $isLoggedInPasien
    ? base_url('pengguna/kelas-orang-tua')
    : base_url('login?redirect=' . urlencode('/pengguna/kelas-orang-tua'));
?>

<!-- ===================================================================== -->
<!-- 1. HERO SECTION — KELAS ORANG TUA (Full-Bleed, Flat Scrim)            -->
<!-- ===================================================================== -->
<section class="kot-hero">
  <img src="<?= base_url('assets/images/hero-kelas-orang-tua.webp') ?>"
       alt="Orang tua mendampingi belajar dan tumbuh kembang anak di rumah"
       class="kot-hero-bg"
       fetchpriority="high"
       decoding="async">
  <div class="kot-hero-scrim" aria-hidden="true"></div>

  <div class="container">
    <div class="kot-hero-content">
      <span class="kot-hero-eyebrow">Program Edukasi 12 Minggu</span>
      <h1 class="kot-hero-title">Dampingi Tumbuh Kembang Anak Lebih Tenang</h1>
      <p class="kot-hero-sub">
        Ikuti Kelas Orang Tua dengan materi mingguan, mini kuis singkat, serta pemantauan tumbuh kembang dan obat anak yang aman di rumah.
      </p>
      <div class="d-flex flex-wrap gap-2 gap-sm-3">
        <a href="<?= esc($mulaiKelasUrl, 'attr') ?>" class="kot-hero-cta-primary">
          Mulai Kelas Sekarang
        </a>
        <a href="<?= base_url('kelas-orang-tua') ?>" class="kot-hero-cta-secondary">
          Lihat Alur Belajar
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ===================================================================== -->
<!-- 2. HIGHLIGHT 3 NILAI UTAMA (Flat Clean Strip)                         -->
<!-- ===================================================================== -->
<section class="kot-value-strip">
  <div class="container">
    <div class="kot-value-grid">
      <div class="kot-value-item">
        <span class="kot-value-num">01</span>
        <h2 class="kot-value-title">12 Minggu Terstruktur</h2>
        <p class="kot-value-desc">Artikel, poster, video pembelajaran, dan mini kuis singkat setiap pekan.</p>
      </div>
      <div class="kot-value-item">
        <span class="kot-value-num">02</span>
        <h2 class="kot-value-title">Pantau Tumbuh Kembang &amp; Obat</h2>
        <p class="kot-value-desc">Catatan rutin bulanan anak, panduan Cek KLIK BPOM, dan konsultasi Apoteker.</p>
      </div>
      <div class="kot-value-item">
        <span class="kot-value-num">03</span>
        <h2 class="kot-value-title">Sertifikat Resmi</h2>
        <p class="kot-value-desc">Bukti kelulusan kelas 2 halaman resmi yang dapat diunduh langsung dalam PDF.</p>
      </div>
    </div>
  </div>
</section>

<!-- ===================================================================== -->
<!-- 3. CARA MENGIKUTI KELAS (3 LANGKAH) & SEKILAS 5 TAHAP (MINGGU 1–12)   -->
<!-- ===================================================================== -->
<section class="section light-background">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
      <div class="section-title mb-0">
        <span class="kicker-label">Alur Kelas Orang Tua</span>
        <h2>Cara Mengikuti Kelas dalam 3 Langkah</h2>
      </div>
      <a href="<?= base_url('kelas-orang-tua') ?>" class="btn-enamel-ghost btn-enamel-sm align-self-start align-self-md-end">
        Detail Kurikulum 12 Minggu &rarr;
      </a>
    </div>

    <div class="row g-3 g-md-4 mb-4">
      <div class="col-md-4">
        <div class="kot-step-card">
          <span class="kot-step-pill">Langkah 01</span>
          <h3 class="h5 fw-bold mb-2">Masuk 1 Klik dengan Google</h3>
          <p class="small text-muted mb-0">
            Tanpa perlu membuat kata sandi baru. Cukup masuk memakai akun Google Anda secara gratis dari HP atau laptop.
          </p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="kot-step-card">
          <span class="kot-step-pill">Langkah 02</span>
          <h3 class="h5 fw-bold mb-2">Lengkapi Profil &amp; Data Anak</h3>
          <p class="small text-muted mb-0">
            Isi nama anak, tanggal lahir, dan riwayat alergi obat/herbal sebagai acuan usia, dosis, dan pemantauan balita.
          </p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="kot-step-card">
          <span class="kot-step-pill">Langkah 03</span>
          <h3 class="h5 fw-bold mb-2">Belajar Tiap Pekan &amp; Lulus</h3>
          <p class="small text-muted mb-0">
            Pelajari materi ringan per minggu, kerjakan mini kuis, catat perkembangan anak, lalu unduh Sertifikat Resmi.
          </p>
        </div>
      </div>
    </div>

    <!-- Sekilas 5 Tahap Kurikulum 12 Minggu -->
    <div class="kot-stage-strip">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="fw-bold text-dark">Gambaran 5 Tahap Kurikulum (12 Minggu)</div>
        <span class="small text-muted">Disusun Tim Farmasi FKIK Universitas Alma Ata</span>
      </div>
      <div class="kot-stage-grid">
        <div class="kot-stage-tile">
          <div class="kot-stage-wk">Minggu 1–2</div>
          <div class="kot-stage-name">Prekontemplasi</div>
          <p class="kot-stage-desc">Kenali gejala batuk pilek ringan &amp; kapan harus ke dokter.</p>
        </div>
        <div class="kot-stage-tile">
          <div class="kot-stage-wk">Minggu 3–4</div>
          <div class="kot-stage-name">Kontemplasi</div>
          <p class="kot-stage-desc">Cek KLIK BPOM, bahaya antibiotik tanpa resep, &amp; alergi.</p>
        </div>
        <div class="kot-stage-tile">
          <div class="kot-stage-wk">Minggu 5–7</div>
          <div class="kot-stage-name">Persiapan</div>
          <p class="kot-stage-desc">Takaran obat sirup tepat, perawatan non-obat, &amp; herbal aman.</p>
        </div>
        <div class="kot-stage-tile">
          <div class="kot-stage-wk">Minggu 8–10</div>
          <div class="kot-stage-name">Aksi</div>
          <p class="kot-stage-desc">Praktik swamedikasi rasional &amp; pencatatan tumbuh kembang.</p>
        </div>
        <div class="kot-stage-tile">
          <div class="kot-stage-wk">Minggu 11–12</div>
          <div class="kot-stage-name">Pemeliharaan</div>
          <p class="kot-stage-desc">Evaluasi kemandirian keluarga &amp; terbit Sertifikat Kelulusan.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================================================================== -->
<!-- 4. BUKTI PROGRAM & DUKUNGAN INSTITUSI (Social Proof)                  -->
<!-- ===================================================================== -->
<section class="py-0">
  <div class="container">
    <div class="editorial-stats">
      <div class="editorial-stat">
        <div class="stat-num" data-counter="<?= (int) ($stats['artikel'] ?? $totalArtikel ?? 0) ?>">
          <?= (int) ($stats['artikel'] ?? $totalArtikel ?? 0) ?>
        </div>
        <div class="stat-label">Artikel Edukasi</div>
      </div>
      <div class="editorial-stat">
        <div class="stat-num" data-counter="<?= (int) ($stats['padukuhan'] ?? 0) ?>">
          <?= (int) ($stats['padukuhan'] ?? 0) ?>
        </div>
        <div class="stat-label">Padukuhan Terdaftar</div>
      </div>
      <div class="editorial-stat">
        <div class="stat-num" data-counter="<?= (int) ($stats['materi'] ?? 0) ?>">
          <?= (int) ($stats['materi'] ?? 0) ?>
        </div>
        <div class="stat-label">Poster &amp; Modul</div>
      </div>
      <div class="editorial-stat">
        <div class="stat-num" data-counter="<?= (int) ($stats['peserta'] ?? 0) ?>">
          <?= (int) ($stats['peserta'] ?? 0) ?>
        </div>
        <div class="stat-label">Peserta Monitoring</div>
      </div>
    </div>

    <div class="partner-strip justify-content-center py-3 border-bottom">
      <span>Didukung oleh:</span>
      <strong>Universitas Alma Ata</strong>
      <span>·</span>
      <strong>FKIK Alma Ata</strong>
      <span>·</span>
      <strong>Diktisaintek Berdampak</strong>
    </div>
  </div>
</section>

<!-- ===================================================================== -->
<!-- 5. EKOSISTEM LAYANAN PADUKUHAN (Ringkas & Terarah)                    -->
<!-- ===================================================================== -->
<section class="section light-background">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-5">
        <div class="bento-card bento-primary" style="grid-column: auto;">
          <div>
            <span class="bento-kicker">Ekosistem E-Asfarm</span>
            <h3>Layanan Pendampingan Keluarga di Padukuhan</h3>
            <p class="opacity-75 mb-4">
              Selain Kelas Orang Tua, E-Asfarm juga mencatat pemantauan rutin kader untuk ibu hamil, balita, dan remaja serta menyediakan alat bantu kesehatan mandiri.
            </p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <a href="<?= base_url('layanan') ?>" class="btn-enamel btn-enamel-sm">
              Rincian Layanan
            </a>
            <a href="<?= base_url('kalkulator') ?>" class="btn-enamel-ghost btn-enamel-sm text-white border-light">
              Kalkulator HPL &amp; IMT
            </a>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="ruled-list">
          <div class="ruled-row">
            <span class="ruled-num">01</span>
            <div>
              <h3>Ibu Hamil &amp; Etnomedisin</h3>
              <p>Antropometri, tekanan darah, LILA, suplementasi TTD, skrining persalinan, dan panduan obat tradisional yang aman.</p>
            </div>
          </div>
          <div class="ruled-row">
            <span class="ruled-num">02</span>
            <div>
              <h3>Balita &amp; Tumbuh Kembang</h3>
              <p>Berat &amp; tinggi badan, lingkar kepala, Vitamin A, imunisasi, skrining KPSP, serta catatan swamedikasi anak.</p>
            </div>
          </div>
          <div class="ruled-row">
            <span class="ruled-num">03</span>
            <div>
              <h3>Remaja &amp; Pencegahan Anemia</h3>
              <p>Skrining gejala anemia, kepatuhan konsumsi tablet tambah darah, kesehatan menstruasi, dan kebiasaan sarapan.</p>
            </div>
          </div>
          <div class="ruled-row">
            <span class="ruled-num">04</span>
            <div>
              <h3>Panduan Etnomedisin &amp; Konsultasi Apoteker</h3>
              <p>Akses <a href="<?= base_url('etnomedisin') ?>" class="fw-semibold">daftar herbal aman</a> dan konsultasi langsung dengan Apoteker E-Asfarm melalui WhatsApp.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================================================================== -->
<!-- 6. PUSTAKA GRATIS: BACAAN TERBARU (1+4) + POSTER & MODUL PILIHAN      -->
<!-- ===================================================================== -->
<section class="section">
  <div class="container">
    <!-- 6A. Bacaan Terbaru -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
      <div class="section-title mb-0">
        <span class="kicker-label">Pustaka Kesehatan</span>
        <h2>Bacaan Terbaru</h2>
      </div>
      <a href="<?= base_url('artikel') ?>" class="btn-enamel-ghost btn-enamel-sm align-self-start align-self-md-end">
        Semua Artikel &rarr;
      </a>
    </div>

    <div class="filter-pills mb-4" id="homeArticleTabs" role="tablist" aria-label="Filter kategori artikel">
      <button type="button" class="filter-pill active" data-cat="semua">Semua</button>
      <?php if (! empty($artikelCategories)): ?>
        <?php foreach ($artikelCategories as $cat): ?>
          <button type="button" class="filter-pill" data-cat="<?= esc($cat['slug']) ?>">
            <?= esc($cat['name']) ?>
          </button>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div id="homeArticleGrid" class="mb-5">
      <?php if (! empty($data)): ?>
        <?php
          $featured = $data[0];
          $sideList = array_slice($data, 1, 4);
          $fSlug = $featured->slug ?: $featured->id;
          $fImg  = ! empty($featured->image) ? base_url('uploads/articles/' . $featured->image) : '';
          $fDate = ! empty($featured->created_at) ? date('d M Y', strtotime($featured->created_at)) : '';
          $fExcp = trim(preg_replace('/\s+/', ' ', strip_tags(str_replace('<', ' <', (string) ($featured->content ?? '')))));
        ?>
        <div class="row g-4 align-items-stretch">
          <div class="col-lg-6">
            <article class="enamel-card home-art-featured h-100">
              <a href="<?= base_url('artikel/baca/' . $fSlug) ?>" class="card-media home-art-featured-media d-block">
                <?php if ($fImg): ?>
                  <img src="<?= esc($fImg) ?>" alt="<?= esc($featured->title) ?>" loading="lazy" decoding="async"
                       onerror="this.outerHTML='<div class=\'media-fallback\'><i class=\'bi bi-journal-medical\'></i></div>'">
                <?php else: ?>
                  <div class="media-fallback"><i class="bi bi-journal-medical"></i></div>
                <?php endif; ?>
              </a>
              <div class="card-inner">
                <div class="meta-line mb-2">
                  <span class="tag-pill"><?= esc($featured->category ?? 'Umum') ?></span>
                  <?php if ($fDate): ?>
                    <span class="meta-dot">·</span>
                    <span class="meta-muted"><?= esc($fDate) ?></span>
                  <?php endif; ?>
                </div>
                <h3 class="h4 mb-2">
                  <a href="<?= base_url('artikel/baca/' . $fSlug) ?>" class="text-dark">
                    <?= esc($featured->title) ?>
                  </a>
                </h3>
                <p class="small text-muted mb-3">
                  <?= esc(mb_strimwidth($fExcp, 0, 155, '...')) ?>
                </p>
                <div class="mt-auto d-flex align-items-center justify-content-between gap-2 pt-3 border-top">
                  <a href="<?= base_url('artikel/baca/' . $fSlug) ?>" class="fw-bold small text-primary">
                    Baca Selengkapnya &rarr;
                  </a>
                  <button type="button"
                          class="btn btn-sm btn-link text-muted p-1"
                          aria-label="Simpan artikel"
                          data-bookmark-toggle
                          data-bm-slug="<?= esc($fSlug) ?>"
                          data-bm-title="<?= esc($featured->title) ?>"
                          data-bm-category="<?= esc($featured->category ?? 'Umum') ?>"
                          data-bm-url="<?= base_url('artikel/baca/' . $fSlug) ?>">
                    <i class="bi bi-bookmark"></i>
                  </button>
                </div>
              </div>
            </article>
          </div>

          <div class="col-lg-6">
            <div class="home-art-stack h-100">
              <?php foreach ($sideList as $article): ?>
                <?php
                  $artSlug = $article->slug ?: $article->id;
                  $artImg  = ! empty($article->image) ? base_url('uploads/articles/' . $article->image) : '';
                  $artDate = ! empty($article->created_at) ? date('d M Y', strtotime($article->created_at)) : '';
                ?>
                <article class="home-art-row">
                  <a href="<?= base_url('artikel/baca/' . $artSlug) ?>" class="home-art-thumb">
                    <?php if ($artImg): ?>
                      <img src="<?= esc($artImg) ?>" alt="<?= esc($article->title) ?>" loading="lazy" decoding="async"
                           onerror="this.outerHTML='<div class=\'media-fallback\'><i class=\'bi bi-journal-medical\'></i></div>'">
                    <?php else: ?>
                      <div class="media-fallback"><i class="bi bi-journal-medical"></i></div>
                    <?php endif; ?>
                  </a>
                  <div class="home-art-body">
                    <div class="meta-line mb-1">
                      <span><?= esc($article->category ?? 'Umum') ?></span>
                      <?php if ($artDate): ?>
                        <span class="meta-dot">·</span>
                        <span class="meta-muted"><?= esc($artDate) ?></span>
                      <?php endif; ?>
                    </div>
                    <h3 class="home-art-title mb-1">
                      <a href="<?= base_url('artikel/baca/' . $artSlug) ?>" class="text-dark">
                        <?= esc($article->title) ?>
                      </a>
                    </h3>
                    <div class="d-flex align-items-center justify-content-between gap-2 mt-auto">
                      <a href="<?= base_url('artikel/baca/' . $artSlug) ?>" class="fw-bold small text-primary">
                        Baca &rarr;
                      </a>
                      <button type="button"
                              class="btn btn-sm btn-link text-muted p-0"
                              aria-label="Simpan artikel"
                              data-bookmark-toggle
                              data-bm-slug="<?= esc($artSlug) ?>"
                              data-bm-title="<?= esc($article->title) ?>"
                              data-bm-category="<?= esc($article->category ?? 'Umum') ?>"
                              data-bm-url="<?= base_url('artikel/baca/' . $artSlug) ?>">
                        <i class="bi bi-bookmark"></i>
                      </button>
                    </div>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="empty-state">
          <h5 class="mb-1">Belum ada artikel terpublikasi</h5>
          <p class="text-muted mb-0">Artikel kesehatan akan tampil di sini setelah diterbitkan.</p>
        </div>
      <?php endif; ?>
    </div>

    <!-- 6B. Poster & Modul Pilihan -->
    <div class="pt-4 border-top">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div class="section-title mb-0">
          <span class="kicker-label">Materi Visual &amp; Panduan</span>
          <h2>Poster &amp; Modul Pilihan</h2>
        </div>
        <div class="d-flex gap-2">
          <a href="<?= base_url('poster') ?>" class="btn-enamel-ghost btn-enamel-sm">Semua Poster</a>
          <a href="<?= base_url('modul') ?>" class="btn-enamel-ghost btn-enamel-sm">Semua Modul</a>
        </div>
      </div>

      <?php
      $materiList = [];
      foreach (array_slice($latestPosters ?? [], 0, 2) as $p) {
          $materiList[] = [
              'type'  => 'Poster',
              'title' => $p['title'],
              'link'  => $p['link_drive'],
              'img'   => ! empty($p['thumbnail']) ? base_url('uploads/posters/' . $p['thumbnail']) : '',
          ];
      }
      foreach (array_slice($latestModuls ?? [], 0, 2) as $m) {
          $materiList[] = [
              'type'  => 'Modul',
              'title' => $m['title'],
              'link'  => $m['link_drive'],
              'img'   => ! empty($m['thumbnail']) ? base_url('uploads/moduls/' . $m['thumbnail']) : '',
          ];
      }
      ?>

      <?php if (! empty($materiList)): ?>
        <div class="row g-4">
          <?php foreach ($materiList as $item): ?>
            <div class="col-sm-6 col-lg-3">
              <div class="enamel-card">
                <a href="<?= esc($item['link']) ?>" target="_blank" rel="noopener noreferrer" class="card-media card-media-poster d-block">
                  <?php if ($item['img']): ?>
                    <img src="<?= esc($item['img']) ?>" alt="<?= esc($item['title']) ?>" loading="lazy" decoding="async"
                         onerror="this.outerHTML='<div class=\'media-fallback\'><i class=\'bi bi-file-earmark-medical\'></i></div>'">
                  <?php else: ?>
                    <div class="media-fallback"><i class="bi bi-file-earmark-medical"></i></div>
                  <?php endif; ?>
                </a>
                <div class="card-inner">
                  <div class="meta-line mb-2"><span><?= esc($item['type']) ?></span></div>
                  <h3 class="h6 mb-3"><?= esc($item['title']) ?></h3>
                  <a href="<?= esc($item['link']) ?>" target="_blank" rel="noopener noreferrer"
                     class="mt-auto fw-bold small text-primary">
                    Buka Materi &rarr;
                  </a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php /* Carousel Banner Infografis 5 Slide (Dinonaktifkan sementara sesuai audit Beranda agar lebih ringan & fokus)
      <div class="plate mt-5">
        <div id="heroBannerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000">
          <div class="carousel-inner">
            <?php
            $banners = [
              ['GAMBAR-1-(SELAMAT-DATANG).webp', 'Pengenalan Program E-Asfarm'],
              ['GAMBAR-2-(PREVALENSI).webp', 'Informasi Prevalensi Kesehatan'],
              ['GAMBAR-3-(PEMANFAATAN-ETNOMEDISIN).webp', 'Pemanfaatan Etnomedisin'],
              ['GAMBAR-4-(PERAN-FARMASI).webp', 'Peran Farmasi dalam Kesehatan Keluarga'],
              ['GAMBAR-5-(DAMPAK).webp', 'Dampak Pendampingan Kesehatan'],
            ];
            foreach ($banners as $idx => [$file, $alt]): ?>
              <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                <img src="<?= base_url('assets/images/hero-banner/' . $file) ?>"
                     alt="<?= esc($alt) ?>"
                     class="d-block w-100"
                     style="height: auto; max-height: 420px; object-fit: cover;"
                     loading="lazy" decoding="async">
              </div>
            <?php endforeach; ?>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="prev" aria-label="Slide sebelumnya">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="next" aria-label="Slide berikutnya">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
      </div>
      */ ?>
    </div>
  </div>
</section>

<!-- ===================================================================== -->
<!-- 7. FAQ EDITORIAL SPOTLIGHT (4 Pertanyaan Bernomor + Pil Topik Cepat)  -->
<!-- ===================================================================== -->
<?php if (! empty($faqs)): ?>
<section class="section light-background">
  <div class="container">
    <div class="row gy-4 align-items-start">
      <div class="col-lg-5">
        <div class="section-title mb-3">
          <span class="kicker-label">Tanya Jawab</span>
          <h2>Pertanyaan yang Sering Diajukan</h2>
          <p>Jawaban singkat dari Apoteker dan tenaga kesehatan E-Asfarm seputar obat, gizi, dan perawatan keluarga.</p>
        </div>

        <?php if (! empty($faqCategories)): ?>
          <div class="mb-4">
            <div class="small fw-semibold text-muted mb-2">Jelajahi berdasarkan topik:</div>
            <div class="d-flex flex-wrap gap-2">
              <?php foreach ($faqCategories as $fc): ?>
                <a href="<?= base_url('tanya-jawab/' . $fc['slug']) ?>" class="home-faq-topic-pill">
                  <?= esc($fc['name']) ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <a href="<?= base_url($tanyaJawabLink ?? 'tanya-jawab/umum') ?>" class="btn-enamel-ghost btn-enamel-sm">
          Lihat Semua <?= ! empty($totalFaqs) ? (int) $totalFaqs . ' ' : '' ?>Pertanyaan &rarr;
        </a>
      </div>

      <div class="col-lg-7">
        <div class="home-faq-list" id="homeFaqAccordion">
          <?php foreach ($faqs as $idx => $faq): ?>
            <?php
              $numStr   = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
              $question = $faq['pertanyaan'] ?? $faq['question'] ?? '';
              $answer   = trim(strip_tags((string) ($faq['jawaban'] ?? $faq['answer'] ?? '')));
            ?>
            <div class="home-faq-card">
              <button class="home-faq-trigger collapsed" type="button"
                      data-bs-toggle="collapse" data-bs-target="#faqBody<?= $idx ?>"
                      aria-expanded="false" aria-controls="faqBody<?= $idx ?>">
                <span class="home-faq-num"><?= $numStr ?></span>
                <span class="home-faq-q"><?= esc($question) ?></span>
                <span class="home-faq-icon" aria-hidden="true">+</span>
              </button>
              <div id="faqBody<?= $idx ?>" class="collapse" data-bs-parent="#homeFaqAccordion">
                <div class="home-faq-answer">
                  <?= nl2br(esc(mb_strimwidth($answer, 0, 320, '...'))) ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===================================================================== -->
<!-- 8. PENUTUP CTA CERAH (Kontras Bersih Sebelum Footer Deep Navy)        -->
<!-- ===================================================================== -->
<section class="section">
  <div class="container">
    <div class="home-closing-cta">
      <div class="row align-items-center gy-4">
        <div class="col-lg-7">
          <span class="kicker-label">Siap Bergabung?</span>
          <h2 class="h2 mb-2">Mulai Kelas Orang Tua secara gratis dari rumah</h2>
          <p class="text-muted mb-0">
            Cukup masuk dengan akun Google untuk mengakses kurikulum 12 minggu, catatan tumbuh kembang anak, dan konsultasi Apoteker E-Asfarm.
          </p>
        </div>
        <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
          <a href="<?= esc($mulaiKelasUrl, 'attr') ?>" class="btn-enamel">
            Mulai Kelas Sekarang
          </a>
          <button type="button" class="btn-enamel-ghost" data-open-wa>
            <i class="bi bi-whatsapp"></i> Tanya Apoteker
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  const tabs = document.getElementById('homeArticleTabs');
  const grid = document.getElementById('homeArticleGrid');
  if (!tabs || !grid) return;

  const baseUrl = '<?= rtrim(base_url(), '/') ?>';

  function escHtml(str) {
    const div = document.createElement('div');
    div.textContent = str || '';
    return div.innerHTML;
  }

  function stripTags(html) {
    const div = document.createElement('div');
    div.innerHTML = String(html || '').replace(/</g, ' <');
    return (div.textContent || div.innerText || '').replace(/\s+/g, ' ').trim();
  }

  tabs.addEventListener('click', async function (e) {
    const btn = e.target.closest('[data-cat]');
    if (!btn) return;

    tabs.querySelectorAll('.filter-pill').forEach((b) => b.classList.remove('active'));
    btn.classList.add('active');

    grid.innerHTML = `
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="skeleton-card h-100">
            <div class="skeleton-media skeleton-shimmer" style="height: 240px;"></div>
            <div class="p-4">
              <div class="skeleton-line skeleton-shimmer" style="width: 32%;"></div>
              <div class="skeleton-line skeleton-shimmer" style="width: 90%; height: 20px;"></div>
              <div class="skeleton-line skeleton-shimmer" style="width: 75%;"></div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="home-art-stack">
            ${[1,2,3,4].map(() => '<div class="home-art-row"><div class="home-art-thumb skeleton-shimmer"></div><div class="home-art-body"><div class="skeleton-line skeleton-shimmer" style="width:40%;"></div><div class="skeleton-line skeleton-shimmer" style="width:88%;"></div></div></div>').join('')}
          </div>
        </div>
      </div>`;

    try {
      const formData = new FormData();
      formData.append('kategori', btn.dataset.cat);

      const res = await fetch(baseUrl + '/artikel-kategori', {
        method: 'POST',
        body: formData
      });
      const items = await res.json();

      if (!Array.isArray(items) || items.length === 0) {
        grid.innerHTML = '<div class="empty-state"><h5 class="mb-1">Belum ada artikel di kategori ini</h5><p class="text-muted mb-0">Silakan pilih kategori lain.</p></div>';
        return;
      }

      const renderImg = (art) => art.image
        ? `<img src="${baseUrl}/uploads/articles/${encodeURIComponent(art.image)}" alt="${escHtml(art.title)}" loading="lazy" decoding="async" onerror="this.outerHTML='<div class=\\'media-fallback\\'><i class=\\'bi bi-journal-medical\\'></i></div>'">`
        : `<div class="media-fallback"><i class="bi bi-journal-medical"></i></div>`;

      const f = items[0];
      const fSlug = f.slug || f.id;
      const fExcerpt = stripTags(f.content).slice(0, 155);
      const sideItems = items.slice(1, 5);

      const sideHtml = sideItems.map((art) => {
        const slug = art.slug || art.id;
        return `
          <article class="home-art-row">
            <a href="${baseUrl}/artikel/baca/${encodeURIComponent(slug)}" class="home-art-thumb">${renderImg(art)}</a>
            <div class="home-art-body">
              <div class="meta-line mb-1"><span>${escHtml(art.category || 'Umum')}</span></div>
              <h3 class="home-art-title mb-1">
                <a href="${baseUrl}/artikel/baca/${encodeURIComponent(slug)}" class="text-dark">${escHtml(art.title)}</a>
              </h3>
              <div class="mt-auto">
                <a href="${baseUrl}/artikel/baca/${encodeURIComponent(slug)}" class="fw-bold small text-primary">
                  Baca &rarr;
                </a>
              </div>
            </div>
          </article>`;
      }).join('');

      grid.innerHTML = `
        <div class="row g-4 align-items-stretch">
          <div class="col-lg-6">
            <article class="enamel-card home-art-featured h-100">
              <a href="${baseUrl}/artikel/baca/${encodeURIComponent(fSlug)}" class="card-media home-art-featured-media d-block">${renderImg(f)}</a>
              <div class="card-inner">
                <div class="meta-line mb-2"><span class="tag-pill">${escHtml(f.category || 'Umum')}</span></div>
                <h3 class="h4 mb-2">
                  <a href="${baseUrl}/artikel/baca/${encodeURIComponent(fSlug)}" class="text-dark">${escHtml(f.title)}</a>
                </h3>
                <p class="small text-muted mb-3">${escHtml(fExcerpt)}${fExcerpt.length >= 155 ? '...' : ''}</p>
                <div class="mt-auto pt-3 border-top">
                  <a href="${baseUrl}/artikel/baca/${encodeURIComponent(fSlug)}" class="fw-bold small text-primary">
                    Baca Selengkapnya &rarr;
                  </a>
                </div>
              </div>
            </article>
          </div>
          <div class="col-lg-6">
            <div class="home-art-stack h-100">${sideHtml}</div>
          </div>
        </div>`;
    } catch (err) {
      grid.innerHTML = '<div class="empty-state"><h5 class="mb-1">Gagal memuat artikel</h5><p class="text-muted mb-0">Periksa koneksi internet Anda lalu coba lagi.</p></div>';
    }
  });
})();
</script>
<?= $this->endSection() ?>
