<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Kelas Orang Tua<?= $this->endSection() ?>
<?= $this->section('meta_description') ?>Program pendampingan 12 minggu swamedikasi rasional anak, praktik etnomedisin aman, dan pemantauan tumbuh kembang cegah stunting bersama Apoteker E-Asfarm.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= view('layouts/partials/page_header', [
    'headerVariant' => 'navy-feature',
    'headerIcon'    => 'bi-mortarboard-fill',
    'pageKicker'    => 'Program Unggulan · 12 Minggu',
    'pageHeading'   => 'Kelas Orang Tua',
    'pageDesc'      => 'Program belajar terstruktur 12 minggu untuk orang tua dalam menangani batuk pilek anak secara rasional dan memantau tumbuh kembang bulanan.',
    'headerChips'   => ['12 Minggu', 'Gratis', 'Sertifikat Resmi'],
    'headerAction'  => ['label' => 'Mulai Kelas Sekarang', 'url' => base_url('pengguna/kelas-orang-tua'), 'icon' => 'bi-arrow-right'],
    'breadcrumbs'   => [
        ['label' => 'Kelas Orang Tua', 'url' => null],
    ],
]) ?>

<!-- Ringkasan Program & CTA Masuk -->
<section class="section">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-8">
        <div class="enamel-card enamel-card-auto h-100 p-4 p-lg-5 d-flex flex-column justify-content-between">
          <div>
            <span class="tag-pill mb-3">5 Tahap &middot; <?= (int) $totalMinggu ?> Minggu</span>
            <h2 class="h3 mb-3">Pendampingan Swamedikasi Rasional &amp; Cegah Stunting</h2>
            <p class="text-muted mb-4">
              Disusun oleh tim farmasi klinis dan etnomedisin E-Asfarm FKIK Universitas Alma Ata. Peserta mempelajari materi mingguan secara bertahap (Artikel, Poster, Video), mengerjakan Mini Quiz (batas lulus <?= (int) $skorMinimal ?>%), serta mencatat tumbuh kembang anak dan terapi rumah yang dapat dikonsultasikan ke Apoteker melalui WhatsApp.
            </p>
            <div class="row g-3 mb-4">
              <div class="col-sm-4">
                <div class="p-3 rounded-3 border h-100" style="background: var(--background-color); border-color: var(--border-color) !important;">
                  <div class="fw-bold h4 mb-1" style="color: var(--accent-color);"><?= (int) $totalMinggu ?> Minggu</div>
                  <div class="small text-muted">Kurikulum bertahap 5 fase perubahan perilaku</div>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="p-3 rounded-3 border h-100" style="background: var(--background-color); border-color: var(--border-color) !important;">
                  <div class="fw-bold h4 mb-1" style="color: var(--accent-color);">Cek BPOM</div>
                  <div class="small text-muted">Panduan Cek KLIK &amp; verifikasi izin edar resmi</div>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="p-3 rounded-3 border h-100" style="background: var(--background-color); border-color: var(--border-color) !important;">
                  <div class="fw-bold h4 mb-1" style="color: var(--accent-color);">Sertifikat</div>
                  <div class="small text-muted">Sertifikat PDF terverifikasi setelah lulus semua minggu</div>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-2 pt-3 border-top" style="border-color: var(--border-color) !important;">
            <?php if ($isLoggedIn && $userRole === 'pengguna'): ?>
              <a href="<?= base_url('pengguna/kelas-orang-tua') ?>" class="btn-enamel">
                <i class="bi bi-mortarboard me-1"></i> Masuk Ruang Belajar Saya
              </a>
            <?php elseif ($isLoggedIn && in_array($userRole, ['admin', 'superadmin'], true)): ?>
              <a href="<?= base_url('admin/kelola-kelas') ?>" class="btn-enamel">
                <i class="bi bi-sliders me-1"></i> Kelola Kelas Orang Tua (Admin)
              </a>
            <?php else: ?>
              <a href="<?= base_url('login?redirect=' . urlencode('/pengguna/kelas-orang-tua')) ?>" class="btn-enamel">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk untuk Mengikuti Kelas
              </a>
            <?php endif; ?>
            <a href="#kurikulum-12-minggu" class="btn-enamel-ghost">
              Lihat Daftar Materi
            </a>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="enamel-card enamel-card-auto h-100 p-4 d-flex flex-column justify-content-between" style="background: var(--accent-soft); border-color: var(--border-strong);">
          <div>
            <span class="kicker-label">Alur Peserta</span>
            <h3 class="h5 mb-3">Cara Mengikuti Program</h3>
            <ol class="ps-3 small text-muted d-flex flex-column gap-2 mb-4">
              <li>Masuk menggunakan akun E-Asfarm Anda dan lengkapi profil Peserta serta data Anak.</li>
              <li>Buka dan pelajari Artikel, Poster, serta Video pada minggu aktif, lalu tandai selesai.</li>
              <li>Kerjakan Mini Quiz dengan skor minimal <strong><?= (int) $skorMinimal ?>%</strong> untuk membuka minggu berikutnya.</li>
              <li>Catat berat &amp; tinggi badan bulanan anak serta kirim ringkasan swamedikasi ke Apoteker via WhatsApp bila perlu arahan.</li>
            </ol>
          </div>
          <div class="p-3 rounded-3 border small" style="background: var(--surface-color); border-color: var(--border-color) !important;">
            <div class="fw-bold mb-1">Tim Pendamping Apoteker</div>
            <?php foreach ($apotekerList as $ap): ?>
              <div class="text-muted"><i class="bi bi-person-check me-1" style="color: var(--accent-color);"></i><?= esc($ap['nama']) ?> <span class="opacity-75">(<?= esc($ap['peran']) ?>)</span></div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Silabus 5 Tahap / 12 Minggu -->
<section id="kurikulum-12-minggu" class="section pt-0">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
      <div>
        <span class="kicker-label">Kurikulum Terstruktur</span>
        <h2 class="h3 mb-1">Silabus Kurikulum 12 Minggu</h2>
        <p class="text-muted small mb-0">Materi dibuka berjenjang dari Minggu 1 hingga Minggu 12 agar praktik rumah terbentuk konsisten.</p>
      </div>
      <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer" class="btn-enamel-ghost btn-enamel-sm">
        <i class="bi bi-shield-check me-1"></i> Portal Cek BPOM RI
      </a>
    </div>

    <?php if (empty($tahapList)): ?>
      <div class="empty-state">
        <i class="bi bi-journal-bookmark fs-2 text-muted mb-2 d-block"></i>
        <p class="mb-0 text-muted">Kurikulum sedang disiapkan oleh tim E-Asfarm.</p>
      </div>
    <?php else: ?>
      <div class="accordion d-flex flex-column gap-3" id="kurikulumAccordion">
        <?php foreach ($tahapList as $idx => $tahap): ?>
          <?php $collapseId = 'tahapCollapse' . $tahap['nomor_tahap']; ?>
          <div class="enamel-card enamel-card-auto overflow-hidden">
            <h3 class="m-0">
              <button class="w-100 text-start bg-transparent border-0 p-4 d-flex justify-content-between align-items-center gap-3"
                      type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#<?= $collapseId ?>"
                      aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>"
                      aria-controls="<?= $collapseId ?>">
                <div>
                  <div class="small fw-bold mb-1" style="color: var(--accent-color);"><?= esc($tahap['nama_tahap']) ?></div>
                  <div class="small text-muted fw-normal"><?= esc($tahap['fokus_tahap']) ?></div>
                </div>
                <span class="tag-pill flex-shrink-0">
                  <?= count($tahap['minggu']) ?> Minggu
                </span>
              </button>
            </h3>
            <div id="<?= $collapseId ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" data-bs-parent="#kurikulumAccordion">
              <div class="px-4 pb-4 pt-3 border-top" style="border-color: var(--border-color) !important;">
                <div class="row g-3">
                  <?php foreach ($tahap['minggu'] as $m): ?>
                    <div class="col-md-6">
                      <div class="p-3 rounded-3 border h-100" style="background: var(--background-color); border-color: var(--border-color) !important;">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                          <span class="fw-bold small" style="color: var(--accent-color);">Minggu <?= (int) $m['nomor_minggu'] ?></span>
                          <?php if (! empty($m['penanda_utama'])): ?>
                            <span class="badge text-bg-warning text-dark">Materi Utama</span>
                          <?php endif; ?>
                        </div>
                        <ul class="list-unstyled small mb-0 d-flex flex-column gap-1 text-muted">
                          <li><i class="bi bi-file-text me-2" style="color: var(--accent-color);"></i><strong class="text-dark">Artikel:</strong> <?= esc($m['judul_artikel']) ?></li>
                          <li><i class="bi bi-image me-2" style="color: var(--accent-color);"></i><strong class="text-dark">Poster:</strong> <?= esc($m['judul_poster']) ?></li>
                          <li><i class="bi bi-play-circle me-2" style="color: var(--accent-color);"></i><strong class="text-dark">Video:</strong> <?= esc($m['judul_video']) ?></li>
                        </ul>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Disclaimer Medis -->
    <div class="mt-4 p-3 p-md-4 rounded-3 border small text-muted" style="background: var(--surface-color); border-color: var(--border-color) !important;">
      <strong class="text-dark"><i class="bi bi-info-circle me-1" style="color: var(--accent-color);"></i>Catatan Medis:</strong>
      Materi Kelas Orang Tua dan konsultasi WhatsApp Apoteker bersifat edukatif untuk membantu penanganan awal di rumah dan tidak menggantikan pemeriksaan langsung dokter atau Puskesmas, terutama jika anak mengalami napas cepat, tarikan dinding dada, demam tinggi menetap, atau tidak mau minum.
    </div>
  </div>
</section>

<?= $this->endSection() ?>
