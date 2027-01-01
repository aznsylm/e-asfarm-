<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Tentang Kami<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
  'headerVariant' => 'split-action',
  'headerIcon'    => 'bi-info-circle',
  'pageKicker'    => 'Profil Program',
  'pageHeading'   => 'Tentang E-Asfarm',
  'pageDesc'      => 'Program pendampingan dan edukasi kesehatan masyarakat tingkat padukuhan yang dikembangkan bersama FKIK Universitas Alma Ata.',
  'headerChips'   => ['FKIK Universitas Alma Ata', 'Diktisaintek Berdampak'],
  'breadcrumbs'   => [['label' => 'Tentang Kami']]
]) ?>

<section class="section">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-6">
        <span class="kicker-label">Latar Belakang</span>
        <h2 class="h3 mb-3">Pendampingan kesehatan yang dekat dengan warga padukuhan</h2>
        <p>
          E-Asfarm hadir untuk membantu kader kesehatan di tingkat padukuhan mencatat perkembangan ibu hamil, balita, dan remaja secara terstruktur, sekaligus memudahkan warga mengakses informasi kesehatan yang benar melalui ponsel.
        </p>
        <p class="mb-0">
          Dikembangkan dalam kolaborasi pengabdian masyarakat <strong>Fakultas Ilmu-Ilmu Kesehatan (FKIK) Universitas Alma Ata</strong> dan program <strong>Diktisaintek Berdampak</strong>, E-Asfarm memadukan bidang Farmasi, Gizi, Kebidanan, dan panduan etnomedisin yang aman.
        </p>
      </div>

      <div class="col-lg-6">
        <div class="ruled-list">
          <div class="ruled-row">
            <span class="ruled-num">01</span>
            <div>
              <h3>Pencatatan Berbasis Padukuhan</h3>
              <p>Data monitoring ibu hamil, balita, dan remaja dikelola langsung oleh kader wilayah setempat.</p>
            </div>
          </div>
          <div class="ruled-row">
            <span class="ruled-num">02</span>
            <div>
              <h3>Etnomedisin Berbasis Keamanan</h3>
              <p>Edukasi pemanfaatan tanaman obat tradisional yang aman beserta batas penggunaannya.</p>
            </div>
          </div>
          <div class="ruled-row">
            <span class="ruled-num">03</span>
            <div>
              <h3>Akses Konsultasi Lintas Profesi</h3>
              <p>Menghubungkan warga langsung dengan Bidan, Ahli Gizi, dan Apoteker melalui WhatsApp.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section light-background">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <span class="kicker-label">Tim Rujukan</span>
        <h2 class="h3 mb-2">Tenaga Kesehatan Pendamping</h2>
        <p class="text-muted small mb-0">Setiap konsultasi yang dikirim warga melalui formulir WhatsApp diarahkan sesuai bidang keahlian berikut.</p>
      </div>

      <div class="col-lg-8">
        <div class="practitioner-row">
          <span class="avatar-mono" aria-hidden="true">SR</span>
          <div>
            <div class="meta-line mb-1"><span>Kebidanan</span></div>
            <h3 class="h5 mb-1">Silvia Rizki Syah Putri, S.Tr.Keb., M.Keb</h3>
            <p class="small text-muted mb-0">Pendampingan kehamilan, keluhan kebidanan, persiapan persalinan, dan menyusui.</p>
          </div>
        </div>

        <div class="practitioner-row">
          <span class="avatar-mono" aria-hidden="true">WI</span>
          <div>
            <div class="meta-line mb-1"><span>Gizi</span></div>
            <h3 class="h5 mb-1">Wiji Indah Lestari, S.Gz., M.K.M</h3>
            <p class="small text-muted mb-0">Pola makan ibu hamil &amp; menyusui, gizi balita, MPASI, dan pencegahan anemia remaja.</p>
          </div>
        </div>

        <div class="practitioner-row">
          <span class="avatar-mono" aria-hidden="true">NK</span>
          <div>
            <div class="meta-line mb-1"><span>Farmasi</span></div>
            <h3 class="h5 mb-1">apt. Nurul Kusumawardani, M.Farm</h3>
            <p class="small text-muted mb-0">Keamanan obat ibu hamil &amp; menyusui, dosis, efek samping, interaksi obat, dan etnomedisin.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
