<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Layanan<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
  'headerVariant' => 'split-action',
  'headerIcon'    => 'bi-heart-pulse',
  'pageKicker'    => 'Rincian Program',
  'pageHeading'   => 'Parameter Monitoring & Layanan Warga',
  'pageDesc'      => 'Detail catatan kesehatan yang dipantau kader di padukuhan serta fasilitas yang dapat diakses warga secara mandiri.',
  'headerChips'   => ['Ibu Hamil', 'Balita & Anak', 'Remaja'],
  'headerAction'  => ['label' => 'Masuk Akun', 'url' => base_url('login'), 'icon' => 'bi-box-arrow-in-right'],
  'breadcrumbs'   => [['label' => 'Layanan']]
]) ?>

<!-- Rincian Parameter Monitoring per Sasaran (Berbeda dari Beranda!) -->
<section class="section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <span class="kicker-label">Pencatatan Kader</span>
        <h2 class="h3 mb-3">Apa saja yang dipantau di E-Asfarm?</h2>
        <p class="text-muted">
          Setiap kunjungan dicatat oleh kader padukuhan dan otomatis tersusun menjadi riwayat kesehatan yang dapat diunduh dalam format PDF atau Excel.
        </p>
        <a href="<?= base_url('login') ?>" class="btn-enamel btn-enamel-sm mt-2">Masuk untuk Cek Riwayat</a>
      </div>

      <div class="col-lg-8">
        <div class="table-responsive">
          <table class="table align-middle" style="border-color: var(--border-color);">
            <thead>
              <tr class="small text-uppercase text-muted">
                <th scope="col" class="py-3">Sasaran</th>
                <th scope="col" class="py-3">Parameter Pemeriksaan</th>
                <th scope="col" class="py-3">Output Warga</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="py-3 fw-bold">Ibu Hamil</td>
                <td class="py-3 small text-muted">Identitas &amp; HPL, riwayat penyakit, skrining persalinan, antropometri (TD, BB, TB, LILA), keluhan, suplementasi TTD, dan catatan etnomedisin.</td>
                <td class="py-3 small">Riwayat kunjungan &amp; ekspor PDF/Excel</td>
              </tr>
              <tr>
                <td class="py-3 fw-bold">Balita &amp; Anak</td>
                <td class="py-3 small text-muted">Antropometri (BB, TB, lingkar kepala), status gizi, Vitamin A &amp; obat cacing, riwayat imunisasi, skrining tumbuh kembang KPSP, keluhan, dan swamedikasi.</td>
                <td class="py-3 small">Grafik kunjungan &amp; ekspor PDF/Excel</td>
              </tr>
              <tr>
                <td class="py-3 fw-bold">Remaja</td>
                <td class="py-3 small text-muted">Antropometri (BB, TB, TD, lingkar perut), gejala anemia, kesehatan menstruasi, konsumsi TTD, kebiasaan sarapan, risiko PTM, dan swamedikasi.</td>
                <td class="py-3 small">Catatan berkala &amp; ekspor PDF/Excel</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Alur Pendampingan (Ruled Editorial List) -->
<section class="section light-background">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <span class="kicker-label">Cara Mengikuti</span>
        <h2 class="h3 mb-3">Alur Pendampingan di Padukuhan</h2>
        <p class="text-muted mb-0">Empat langkah sederhana dari pendataan awal hingga laporan kesehatan.</p>
      </div>
      <div class="col-lg-8">
        <div class="ruled-list">
          <div class="ruled-row">
            <span class="ruled-num">01</span>
            <div>
              <h3>Pendataan oleh Kader</h3>
              <p>Kader padukuhan mendaftarkan akun warga menggunakan nomor HP atau email aktif.</p>
            </div>
          </div>
          <div class="ruled-row">
            <span class="ruled-num">02</span>
            <div>
              <h3>Pencatatan Kunjungan Rutin</h3>
              <p>Hasil pemeriksaan bulanan ibu hamil, balita, atau remaja diinput kader ke sistem.</p>
            </div>
          </div>
          <div class="ruled-row">
            <span class="ruled-num">03</span>
            <div>
              <h3>Edukasi &amp; Konsultasi Mandiri</h3>
              <p>Warga dapat mengakses artikel, poster, modul, kalkulator HPL/IMT, panduan etnomedisin, serta konsultasi WhatsApp.</p>
            </div>
          </div>
          <div class="ruled-row">
            <span class="ruled-num">04</span>
            <div>
              <h3>Pantau &amp; Unduh Laporan</h3>
              <p>Warga dapat melihat riwayat lengkapnya kapan saja dan mengunduh ringkasan PDF/Excel untuk dibawa saat kontrol ke puskesmas.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Layanan Terbuka Tanpa Login -->
<section class="section">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
      <div>
        <span class="kicker-label">Akses Terbuka</span>
        <h2 class="h3 mb-0">Alat &amp; Materi yang Bisa Langsung Dipakai</h2>
      </div>
    </div>
    <div class="ruled-list">
      <div class="ruled-row">
        <span class="ruled-num"><i class="bi bi-calculator"></i></span>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
          <div>
            <h3>Kalkulator HPL &amp; IMT</h3>
            <p>Hitung perkiraan hari lahir kehamilan dan status gizi standar Kemenkes RI.</p>
          </div>
          <a href="<?= base_url('kalkulator') ?>" class="btn-enamel-ghost btn-enamel-sm flex-shrink-0">Buka Kalkulator</a>
        </div>
      </div>
      <div class="ruled-row">
        <span class="ruled-num"><i class="bi bi-flower1"></i></span>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
          <div>
            <h3>Panduan Etnomedisin Aman</h3>
            <p>Referensi bahan herbal rumah tangga beserta batas aman dan peringatan Farmasi.</p>
          </div>
          <a href="<?= base_url('etnomedisin') ?>" class="btn-enamel-ghost btn-enamel-sm flex-shrink-0">Lihat Panduan</a>
        </div>
      </div>
      <div class="ruled-row">
        <span class="ruled-num"><i class="bi bi-whatsapp"></i></span>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
          <div>
            <h3>Konsultasi Pakar via WhatsApp</h3>
            <p>Formulir keluhan yang otomatis mengarahkan ke Bidan, Ahli Gizi, atau Apoteker.</p>
          </div>
          <button type="button" class="btn-enamel btn-enamel-sm flex-shrink-0" data-open-wa>Mulai Konsultasi</button>
        </div>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
