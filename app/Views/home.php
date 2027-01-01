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

    <div class="row g-4" id="homeArticleGrid">
      <?php if (!empty($data)): ?>
        <?php foreach ($data as $article): ?>
          <?php
            $artSlug = $article->slug ?: $article->id;
            $artImg  = !empty($article->image) ? base_url('uploads/articles/' . $article->image) : '';
            $artDate = !empty($article->created_at) ? date('d M Y', strtotime($article->created_at)) : '';
          ?>
          <div class="col-md-6 col-lg-4">
            <article class="enamel-card">
              <a href="<?= base_url('artikel/baca/' . $artSlug) ?>" class="card-media d-block">
                <?php if ($artImg): ?>
                  <img src="<?= esc($artImg) ?>" alt="<?= esc($article->title) ?>" loading="lazy" decoding="async"
                       onerror="this.outerHTML='<div class=\'media-fallback\'><i class=\'bi bi-journal-medical\'></i></div>'">
                <?php else: ?>
                  <div class="media-fallback"><i class="bi bi-journal-medical"></i></div>
                <?php endif; ?>
              </a>
              <div class="card-inner">
                <div class="meta-line mb-2">
                  <span><?= esc($article->category ?? 'Umum') ?></span>
                  <?php if ($artDate): ?>
                    <span class="meta-dot">·</span>
                    <span class="meta-muted"><?= esc($artDate) ?></span>
                  <?php endif; ?>
                </div>
                <h3 class="h5 mb-2">
                  <a href="<?= base_url('artikel/baca/' . $artSlug) ?>" class="text-dark">
                    <?= esc($article->title) ?>
                  </a>
                </h3>
                <p class="small text-muted mb-3">
                  <?= esc(mb_strimwidth(strip_tags($article->content ?? ''), 0, 105, '...')) ?>
                </p>
                <div class="mt-auto d-flex align-items-center justify-content-between gap-2 pt-2 border-top">
                  <a href="<?= base_url('artikel/baca/' . $artSlug) ?>" class="fw-bold small d-inline-flex align-items-center gap-1">
                    Baca <i class="bi bi-arrow-right"></i>
                  </a>
                  <button type="button"
                          class="btn btn-sm btn-link text-muted p-1"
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
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="empty-state">
            <i class="bi bi-journal-text"></i>
            <h5 class="mb-1">Belum ada artikel terpublikasi</h5>
            <p class="text-muted mb-0">Artikel kesehatan akan tampil di sini setelah diterbitkan.</p>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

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

<!-- 6. FAQ ACCORDION -->
<?php if (!empty($faqs)): ?>
<section class="section light-background">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4">
        <div class="section-title mb-3">
          <span class="kicker-label">Tanya Jawab</span>
          <h2>Pertanyaan Umum</h2>
          <p>Jawaban singkat seputar penggunaan obat, gizi, dan pendampingan kesehatan.</p>
        </div>
        <a href="<?= base_url($tanyaJawabLink ?? 'tanya-jawab/umum') ?>" class="btn-enamel-ghost btn-enamel-sm">
          Semua Pertanyaan <i class="bi bi-arrow-right"></i>
        </a>
      </div>

      <div class="col-lg-8">
        <div class="accordion enamel-accordion" id="homeFaqAccordion">
          <?php foreach ($faqs as $idx => $faq): ?>
            <div class="accordion-item">
              <h3 class="accordion-header" id="faqHead<?= $idx ?>">
                <button class="accordion-button <?= $idx > 0 ? 'collapsed' : '' ?>" type="button"
                        data-bs-toggle="collapse" data-bs-target="#faqBody<?= $idx ?>"
                        aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>" aria-controls="faqBody<?= $idx ?>">
                  <?= esc($faq['pertanyaan'] ?? $faq['question'] ?? '') ?>
                </button>
              </h3>
              <div id="faqBody<?= $idx ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>"
                   aria-labelledby="faqHead<?= $idx ?>" data-bs-parent="#homeFaqAccordion">
                <div class="accordion-body">
                  <?= nl2br(esc(strip_tags($faq['jawaban'] ?? $faq['answer'] ?? ''))) ?>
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

    const skeletonItem = `
      <div class="col-md-6 col-lg-4">
        <div class="skeleton-card">
          <div class="skeleton-media skeleton-shimmer"></div>
          <div class="p-4">
            <div class="skeleton-line skeleton-shimmer" style="width: 32%;"></div>
            <div class="skeleton-line skeleton-shimmer" style="width: 90%; height: 18px;"></div>
            <div class="skeleton-line skeleton-shimmer" style="width: 75%;"></div>
          </div>
        </div>
      </div>`;
    grid.innerHTML = skeletonItem + skeletonItem + skeletonItem;

    try {
      const formData = new FormData();
      formData.append('kategori', btn.dataset.cat);

      const res = await fetch(baseUrl + '/artikel-kategori', {
        method: 'POST',
        body: formData
      });
      const items = await res.json();

      if (!Array.isArray(items) || items.length === 0) {
        grid.innerHTML = '<div class="col-12"><div class="empty-state"><i class="bi bi-journal-x"></i><h5 class="mb-1">Belum ada artikel di kategori ini</h5><p class="text-muted mb-0">Silakan pilih kategori lain.</p></div></div>';
        return;
      }

      grid.innerHTML = items.map((art) => {
        const slug = art.slug || art.id;
        const imgHtml = art.image
          ? `<img src="${baseUrl}/uploads/articles/${encodeURIComponent(art.image)}" alt="${escHtml(art.title)}" loading="lazy" decoding="async" onerror="this.outerHTML='<div class=\\'media-fallback\\'><i class=\\'bi bi-journal-medical\\'></i></div>'">`
          : `<div class="media-fallback"><i class="bi bi-journal-medical"></i></div>`;
        const excerpt = stripTags(art.content).slice(0, 105);
        return `
          <div class="col-md-6 col-lg-4">
            <article class="enamel-card">
              <a href="${baseUrl}/artikel/baca/${encodeURIComponent(slug)}" class="card-media d-block">${imgHtml}</a>
              <div class="card-inner">
                <div class="meta-line mb-2"><span>${escHtml(art.category || 'Umum')}</span></div>
                <h3 class="h5 mb-2">
                  <a href="${baseUrl}/artikel/baca/${encodeURIComponent(slug)}" class="text-dark">${escHtml(art.title)}</a>
                </h3>
                <p class="small text-muted mb-3">${escHtml(excerpt)}${excerpt.length >= 105 ? '...' : ''}</p>
                <div class="mt-auto d-flex align-items-center justify-content-between gap-2 pt-2 border-top">
                  <a href="${baseUrl}/artikel/baca/${encodeURIComponent(slug)}" class="fw-bold small d-inline-flex align-items-center gap-1">
                    Baca <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
              </div>
            </article>
          </div>`;
      }).join('');
    } catch (err) {
      grid.innerHTML = '<div class="col-12"><div class="empty-state"><i class="bi bi-exclamation-circle"></i><h5 class="mb-1">Gagal memuat artikel</h5><p class="text-muted mb-0">Periksa koneksi internet Anda lalu coba lagi.</p></div></div>';
    }
  });
})();
</script>
<?= $this->endSection() ?>
