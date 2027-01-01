<?php
$pageKicker = $pageKicker ?? 'E-Asfarm';
$pageHeading = $pageHeading ?? ($title ?? 'Halaman');
$pageDesc = $pageDesc ?? '';
$breadcrumbs = $breadcrumbs ?? [['label' => $pageHeading]];
?>
<section class="page-title">
  <div class="container">
    <span class="subtitle"><?= esc($pageKicker) ?></span>
    <h1><?= esc($pageHeading) ?></h1>
    <?php if ($pageDesc !== ''): ?>
      <p><?= esc($pageDesc) ?></p>
    <?php endif; ?>
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <ol>
        <li><a href="<?= base_url('/') ?>">Beranda</a></li>
        <?php foreach ($breadcrumbs as $i => $crumb): ?>
          <?php if ($i === array_key_last($breadcrumbs) || empty($crumb['url'])): ?>
            <li class="current" aria-current="page"><?= esc($crumb['label']) ?></li>
          <?php else: ?>
            <li><a href="<?= esc($crumb['url']) ?>"><?= esc($crumb['label']) ?></a></li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ol>
    </nav>
  </div>
</section>
