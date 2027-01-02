<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Beranda<?= $this->endSection() ?>
<?= $this->section('meta_description') ?>Pantau kesehatan ibu hamil, balita, dan remaja serta akses artikel, poster, modul, kalkulator kesehatan, dan panduan etnomedisin di E-Asfarm.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- 1. HERO SECTION (Editorial Split + Quick Action Dock + Partner Strip) -->
<section class="hero-enamel pb-5">
  <div class="container">
    <div class="row align-items-end gy-4 hero-head">
      <div class="col-lg-7">
        <div class="meta-line mb-3">
          <span>E-Asfarm Padukuhan</span>
          <span class="meta-dot">·</span>
          <span class="meta-muted">Ibu Hamil, Balita &amp; Remaja</span>
        </div>
        <h1>Pendampingan kesehatan keluarga, <em>lebih terpantau.</em></h1>
      </div>
      <div class="col-lg-5">
        <p class="lede">
          Catat perkembangan kesehatan warga bersama kader padukuhan dan akses edukasi farmasi, gizi, kebidanan, serta etnomedisin yang aman.
        </p>
        <div class="d-flex flex-wrap gap-2">
          <button type="button" class="btn-enamel" data-open-wa>
            <i class="bi bi-whatsapp"></i> Konsultasi Pakar
          </button>
          <a href="<?= base_url('kalkulator') ?>" class="btn-enamel-ghost">
            Kalkulator HPL &amp; IMT
          </a>
        </div>
      </div>
    </div>

    <!-- Quick Action Dock (Compact 3-column bar) -->
    <div class="hero-dock">
      <div class="dock-item">
        <span class="dock-label">Riwayat Monitoring</span>
        <?php if (session()->get('logged_in')): ?>
          <?php $dashUrl = in_array(session()->get('role'), ['admin', 'superadmin'], true) ? 'admin/dashboard' : 'pengguna/dashboard'; ?>
          <a href="<?= base_url($dashUrl) ?>" class="dock-action">
            Buka Dashboard <i class="bi bi-arrow-right"></i>
          </a>
          <small>Lihat catatan pemeriksaan dan unduh laporan PDF/Excel.</small>
        <?php else: ?>
          <a href="<?= base_url('login') ?>" class="dock-action">
            Masuk Akun Warga / Kader <i class="bi bi-arrow-right"></i>
          </a>
          <small>Masuk memakai nomor HP atau email terdaftar.</small>
        <?php endif; ?>
      </div>

      <div class="dock-item">
        <span class="dock-label">Panduan Etnomedisin</span>
        <a href="<?= base_url('etnomedisin') ?>" class="dock-action">
          Cek Herbal Aman <i class="bi bi-arrow-right"></i>
        </a>
        <small>Aturan pakai &amp; batas aman obat tradisional keluarga.</small>
      </div>

      <div class="dock-item">
        <span class="dock-label">Tanya Tenaga Kesehatan</span>
        <a href="#" class="dock-action" data-open-wa>
          Konsultasi WhatsApp <i class="bi bi-arrow-right"></i>
        </a>
        <small>Diarahkan ke Bidan, Ahli Gizi, atau Apoteker.</small>
      </div>
    </div>

    <!-- Clean Institutional Trust Strip -->
    <div class="partner-strip">
      <span>Didukung oleh:</span>
      <strong>Universitas Alma Ata</strong>
      <span>·</span>
      <strong>FKIK Alma Ata</strong>
      <span>·</span>
      <strong>Diktisaintek Berdampak</strong>
    </div>
  </div>
</section>

<!-- 2. EDITORIAL STATS STRIP (Pure Typography + Hairline Dividers, Zero Boxes) -->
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
  </div>
</section>

<!-- 3. ARTIKEL TERBARU (High Mobile Priority — Immediately Reachable!) -->
<section class="section">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
      <div class="section-title mb-0">
        <span class="kicker-label">Pustaka Kesehatan</span>
        <h2>Bacaan Terbaru</h2>
      </div>
      <a href="<?= base_url('artikel') ?>" class="btn-enamel-ghost btn-enamel-sm align-self-start align-self-md-end">
        Semua Artikel <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="filter-pills mb-4" id="homeArticleTabs" role="tablist" aria-label="Filter kategori artikel">
      <button type="button" class="filter-pill active" data-cat="semua">Semua</button>
      <?php if (!empty($artikelCategories)): ?>
        <?php foreach ($artikelCategories as $cat): ?>
          <button type="button" class="filter-pill" data-cat="<?= esc($cat['slug']) ?>">
            <?= esc($cat['name']) ?>
          </button>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div id="homeArticleGrid">
      <?php if (!empty($data)): ?>
        <?php
          $featured = $data[0];
          $sideList = array_slice($data, 1, 4);
          $fSlug = $featured->slug ?: $featured->id;
          $fImg  = !empty($featured->image) ? base_url('uploads/articles/' . $featured->image) : '';
          $fDate = !empty($featured->created_at) ? date('d M Y', strtotime($featured->created_at)) : '';
        ?>
        <div class="row g-4 align-items-stretch">
          <!-- Kiri: 1 Artikel Utama (Featured Story) -->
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
                  <?= esc(mb_strimwidth(strip_tags($featured->content ?? ''), 0, 155, '...')) ?>
                </p>
                <div class="mt-auto d-flex align-items-center justify-content-between gap-2 pt-3 border-top">
                  <a href="<?= base_url('artikel/baca/' . $fSlug) ?>" class="fw-bold small d-inline-flex align-items-center gap-1">
                    Baca Selengkapnya <i class="bi bi-arrow-right"></i>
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

          <!-- Kanan: 4 Artikel Pendamping (Daftar Editorial Horizontal Kompak) -->
          <div class="col-lg-6">
            <div class="home-art-stack h-100">
              <?php foreach ($sideList as $article): ?>
                <?php
                  $artSlug = $article->slug ?: $article->id;
                  $artImg  = !empty($article->image) ? base_url('uploads/articles/' . $article->image) : '';
                  $artDate = !empty($article->created_at) ? date('d M Y', strtotime($article->created_at)) : '';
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
                      <a href="<?= base_url('artikel/baca/' . $artSlug) ?>" class="fw-bold small d-inline-flex align-items-center gap-1">
                        Baca <i class="bi bi-arrow-right"></i>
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

        <div class="mt-4 text-center">
          <a href="<?= base_url('artikel') ?>" class="btn-enamel-ghost btn-enamel-sm">
            Jelajahi Semua <?= number_format((int) ($totalArtikel ?? 0)) ?> Artikel <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      <?php else: ?>
        <div class="empty-state">
          <i class="bi bi-journal-text"></i>
          <h5 class="mb-1">Belum ada artikel terpublikasi</h5>
          <p class="text-muted mb-0">Artikel kesehatan akan tampil di sini setelah diterbitkan.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<style>
.home-art-featured-media {
  aspect-ratio: 16 / 10;
}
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
@media (max-width: 575.98px) {
  .home-art-row {
    gap: 0.75rem;
    padding: 0.65rem;
  }
  .home-art-thumb {
    width: 88px;
    min-width: 88px;
  }
  .home-art-title {
    font-size: 0.9rem;
  }
}
</style>

<!-- 4. RUANG LINGKUP PENDAMPINGAN (Editorial Split: 1 Dark Anchor + Ruled List) -->
<section class="section light-background">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-5">
        <div class="bento-card bento-primary" style="grid-column: auto;">
          <div>
            <span class="bento-kicker">Program Utama</span>
            <h3>Pemantauan Tiga Sasaran Padukuhan</h3>
            <p class="opacity-75 mb-4">
              Setiap kunjungan dicatat oleh kader kesehatan dan riwayatnya dapat dilihat langsung oleh warga maupun diunduh dalam format PDF/Excel.
            </p>
          </div>
          <a href="<?= base_url('layanan') ?>" class="fw-bold d-inline-flex align-items-center gap-2">
            Lihat rincian parameter layanan <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="ruled-list">
          <div class="ruled-row">
            <span class="ruled-num">01</span>
            <div>
              <h3>Ibu Hamil &amp; Etnomedisin</h3>
              <p>Antropometri, tekanan darah, LILA, keluhan, suplementasi TTD, skrining persalinan, dan penggunaan obat tradisional yang aman.</p>
            </div>
          </div>
          <div class="ruled-row">
            <span class="ruled-num">02</span>
            <div>
              <h3>Balita &amp; Tumbuh Kembang</h3>
              <p>Berat &amp; tinggi badan, lingkar kepala, status gizi, Vitamin A, imunisasi, skrining KPSP, serta perilaku swamedikasi.</p>
            </div>
          </div>
          <div class="ruled-row">
            <span class="ruled-num">03</span>
            <div>
              <h3>Remaja &amp; Pencegahan Anemia</h3>
              <p>Gejala anemia, kepatuhan konsumsi tablet tambah darah, kesehatan menstruasi, kebiasaan sarapan, dan gaya hidup sehat.</p>
            </div>
          </div>
          <div class="ruled-row">
            <span class="ruled-num">04</span>
            <div>
              <h3>Alat Bantu &amp; Konsultasi Mandiri</h3>
              <p>Kalkulator HPL &amp; IMT Kemenkes RI, panduan etnomedisin aman, serta konsultasi WhatsApp terarah bersama tenaga kesehatan.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 5. POSTER, MODUL & SOROTAN PROGRAM -->
<section class="section">
  <div class="container">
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
            'type' => 'Poster',
            'title' => $p['title'],
            'link' => $p['link_drive'],
            'img' => !empty($p['thumbnail']) ? base_url('uploads/posters/' . $p['thumbnail']) : '',
        ];
    }
    foreach (array_slice($latestModuls ?? [], 0, 2) as $m) {
        $materiList[] = [
            'type' => 'Modul',
            'title' => $m['title'],
            'link' => $m['link_drive'],
            'img' => !empty($m['thumbnail']) ? base_url('uploads/moduls/' . $m['thumbnail']) : '',
        ];
    }
    ?>

    <?php if (!empty($materiList)): ?>
      <div class="row g-4 mb-5">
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
                   class="mt-auto fw-bold small d-inline-flex align-items-center gap-1">
                  Buka Materi <i class="bi bi-box-arrow-up-right"></i>
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Clean Infographic Showcase (Separated from Hero H1 so zero headline clash!) -->
    <div class="plate">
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
  </div>
</section>

<!-- 6. FAQ EDITORIAL SPOTLIGHT (Ringkas 4 Pertanyaan Bernomor + Pil Topik Cepat) -->
<?php if (!empty($faqs)): ?>
<section class="section light-background">
  <div class="container">
    <div class="row gy-4 align-items-start">
      <div class="col-lg-5">
        <div class="section-title mb-3">
          <span class="kicker-label">Tanya Jawab</span>
          <h2>Pertanyaan yang Sering Diajukan</h2>
          <p>Jawaban singkat dari Apoteker dan tenaga kesehatan E-Asfarm seputar obat, gizi, dan perawatan keluarga.</p>
        </div>

        <?php if (!empty($faqCategories)): ?>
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

        <div class="d-flex flex-wrap gap-2">
          <a href="<?= base_url($tanyaJawabLink ?? 'tanya-jawab/umum') ?>" class="btn-enamel btn-enamel-sm">
            Lihat Semua <?= !empty($totalFaqs) ? (int) $totalFaqs . ' ' : '' ?>Pertanyaan <i class="bi bi-arrow-right"></i>
          </a>
        </div>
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

<style>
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
.home-faq-list {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}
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
@media (max-width: 575.98px) {
  .home-faq-trigger {
    padding: 0.9rem 1rem;
    gap: 0.7rem;
  }
  .home-faq-q {
    font-size: 0.92rem;
  }
  .home-faq-answer {
    padding: 0 1rem 1rem 1rem;
  }
}
</style>
<?php endif; ?>

<!-- 7. FULL-BLEED EDITORIAL DARK BAND CTA (Varied Visual Rhythm) -->
<section class="editorial-band-dark">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-8">
        <span class="bento-kicker" style="color: var(--dark-accent);">Konsultasi Warga</span>
        <h2 class="h2 mb-2">Ada keluhan kesehatan ibu, balita, atau remaja?</h2>
        <p class="mb-0 opacity-75">
          Isi formulir singkat dan pesan Anda akan langsung diarahkan ke Bidan, Ahli Gizi, atau Apoteker melalui WhatsApp.
        </p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <button type="button" class="btn-enamel" data-open-wa>
          <i class="bi bi-whatsapp"></i> Mulai Konsultasi
        </button>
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
    div.innerHTML = html || '';
    return (div.textContent || div.innerText || '').trim();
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
        grid.innerHTML = '<div class="empty-state"><i class="bi bi-journal-x"></i><h5 class="mb-1">Belum ada artikel di kategori ini</h5><p class="text-muted mb-0">Silakan pilih kategori lain.</p></div>';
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
                <a href="${baseUrl}/artikel/baca/${encodeURIComponent(slug)}" class="fw-bold small d-inline-flex align-items-center gap-1">
                  Baca <i class="bi bi-arrow-right"></i>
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
                  <a href="${baseUrl}/artikel/baca/${encodeURIComponent(fSlug)}" class="fw-bold small d-inline-flex align-items-center gap-1">
                    Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
              </div>
            </article>
          </div>
          <div class="col-lg-6">
            <div class="home-art-stack h-100">${sideHtml}</div>
          </div>
        </div>
        <div class="mt-4 text-center">
          <a href="${baseUrl}/artikel" class="btn-enamel-ghost btn-enamel-sm">
            Jelajahi Semua Artikel <i class="bi bi-arrow-right"></i>
          </a>
        </div>`;
    } catch (err) {
      grid.innerHTML = '<div class="empty-state"><i class="bi bi-exclamation-circle"></i><h5 class="mb-1">Gagal memuat artikel</h5><p class="text-muted mb-0">Periksa koneksi internet Anda lalu coba lagi.</p></div>';
    }
  });
})();
</script>
<?= $this->endSection() ?>
