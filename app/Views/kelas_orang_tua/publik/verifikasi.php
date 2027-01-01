<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Verifikasi Sertifikat Kelas Orang Tua<?= $this->endSection() ?>
<?= $this->section('meta_description') ?>Pengecekan keaslian sertifikat kelulusan resmi program Kelas Orang Tua E-Asfarm.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
    'pageKicker'  => 'Kelas Orang Tua',
    'pageHeading' => 'Verifikasi Sertifikat',
    'pageDesc'    => 'Pengecekan keaslian sertifikat kelulusan program Kelas Orang Tua E-Asfarm.',
    'breadcrumbs' => [
        ['label' => 'Kelas Orang Tua', 'url' => base_url('kelas-orang-tua')],
        ['label' => 'Verifikasi', 'url' => null],
    ],
]) ?>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <?php if ($sertifikat && $ortu): ?>
          <div class="enamel-card enamel-card-auto p-4 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-4">
              <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 bg-success bg-opacity-10 text-success"
                   style="width: 52px; height: 52px;">
                <i class="bi bi-patch-check-fill fs-3"></i>
              </div>
              <div>
                <span class="badge text-bg-success mb-1">Sertifikat Terverifikasi</span>
                <h2 class="h4 mb-0">Data Kelulusan Resmi E-Asfarm</h2>
              </div>
            </div>

            <dl class="row mb-4 small">
              <dt class="col-sm-4 text-muted">Nomor Sertifikat</dt>
              <dd class="col-sm-8 fw-bold"><?= esc($sertifikat['nomor_sertifikat']) ?></dd>

              <dt class="col-sm-4 text-muted">Nama Peserta</dt>
              <dd class="col-sm-8 fw-bold"><?= esc($ortu['nama_ortu']) ?></dd>

              <?php if ($anak): ?>
                <dt class="col-sm-4 text-muted">Nama Anak</dt>
                <dd class="col-sm-8"><?= esc($anak['nama_anak']) ?></dd>
              <?php endif; ?>

              <dt class="col-sm-4 text-muted">Modul Diselesaikan</dt>
              <dd class="col-sm-8"><?= (int) $sertifikat['total_modul_selesai'] ?> Modul Mingguan</dd>

              <dt class="col-sm-4 text-muted">Rata-rata Skor Kuis</dt>
              <dd class="col-sm-8"><?= number_format((float) $sertifikat['rata_rata_skor'], 1) ?>%</dd>

              <dt class="col-sm-4 text-muted">Tanggal Terbit</dt>
              <dd class="col-sm-8"><?= date('d M Y', strtotime($sertifikat['diterbitkan_pada'])) ?></dd>
            </dl>

            <a href="<?= base_url('kelas-orang-tua') ?>" class="btn-enamel-ghost btn-enamel-sm">
              <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelas Orang Tua
            </a>
          </div>
        <?php else: ?>
          <div class="enamel-card enamel-card-auto p-4 p-md-5 text-center">
            <i class="bi bi-x-circle text-danger fs-1 d-block mb-3"></i>
            <h2 class="h4 mb-2">Sertifikat Tidak Ditemukan</h2>
            <p class="text-muted small mb-4">
              Kode verifikasi <code><?= esc($kode) ?></code> tidak terdaftar dalam sistem E-Asfarm. Pastikan tautan yang Anda buka sesuai dengan dokumen resmi.
            </p>
            <a href="<?= base_url('kelas-orang-tua') ?>" class="btn-enamel btn-enamel-sm">Kembali ke Kelas Orang Tua</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
