<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-name" content="<?= csrf_token() ?>">
  <meta name="csrf-token" content="<?= csrf_hash() ?>">

  <?php
    ob_start();
    $this->renderSection('title');
    $pageTitle = trim((string) ob_get_clean());

    ob_start();
    $this->renderSection('meta_description');
    $metaDescRaw = trim((string) ob_get_clean());

    ob_start();
    $this->renderSection('og_image');
    $ogImageRaw = trim((string) ob_get_clean());

    $fullTitle = $pageTitle !== '' ? $pageTitle . ' — E-Asfarm' : 'E-Asfarm — Monitoring & Edukasi Kesehatan';
    $metaDesc  = $metaDescRaw !== '' ? $metaDescRaw : 'Platform pemantauan kesehatan ibu hamil, balita, dan remaja serta edukasi kesehatan berbasis etnomedisin.';
    $ogImage   = $ogImageRaw !== '' ? $ogImageRaw : base_url('assets/images/icons/icon-512x512.png');
  ?>
  <title><?= esc($fullTitle) ?></title>
  <meta name="description" content="<?= esc($metaDesc) ?>">

  <!-- Open Graph (WhatsApp / Social Share Preview) -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="E-Asfarm">
  <meta property="og:title" content="<?= esc($fullTitle) ?>">
  <meta property="og:description" content="<?= esc($metaDesc) ?>">
  <meta property="og:image" content="<?= esc($ogImage) ?>">
  <meta property="og:url" content="<?= esc(current_url()) ?>">

  <!-- Favicon & PWA -->
  <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
  <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>">
  <link rel="apple-touch-icon" href="<?= base_url('assets/images/icons/icon-192x192.png') ?>">
  <link rel="manifest" href="<?= base_url('manifest.json') ?>">
  <meta name="theme-color" content="#0E7AE6">
  <meta name="mobile-web-app-capable" content="yes">

  <!-- Fonts: Red Hat Display + Nunito Sans (Enamel Typography, optimized weights) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700&family=Red+Hat+Display:wght@600;700;800&display=swap" rel="stylesheet">

  <!-- Lightweight Vendor CSS (Bootstrap 5 + Bootstrap Icons) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- E-Asfarm Modular Enamel Design System -->
  <link rel="stylesheet" href="<?= base_url('assets/css/public/tokens.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/public/base.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/public/components.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/public/pages.css') ?>">

  <?= $this->renderSection('head') ?>
</head>
<body>

  <?= $this->include('layouts/partials/announcement_bar') ?>
  <?= $this->include('layouts/partials/navbar') ?>

  <main id="mainContent">
    <?= $this->renderSection('content') ?>
  </main>

  <?= $this->include('layouts/partials/footer') ?>
  <?= $this->include('layouts/partials/search_modal') ?>
  <?= $this->include('layouts/partials/bookmarks_modal') ?>
  <?= $this->include('layouts/partials/wa_widget') ?>

  <a href="#top" id="scrollTopBtn" class="scroll-top-btn" aria-label="Kembali ke atas">
    <i class="bi bi-arrow-up"></i>
  </a>

  <!-- Lightweight Vendor JS (Bootstrap 5 + GSAP + ScrollTrigger + Lenis) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js" defer></script>

  <!-- E-Asfarm Modular Vanilla JS -->
  <script src="<?= base_url('assets/js/public/main.js') ?>" defer></script>
  <script src="<?= base_url('assets/js/public/wa-consult.js') ?>" defer></script>

  <?= $this->renderSection('scripts') ?>
</body>
</html>
