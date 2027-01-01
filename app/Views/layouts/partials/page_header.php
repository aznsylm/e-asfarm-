<?php
$pageKicker    = $pageKicker ?? 'E-Asfarm';
$pageHeading   = $pageHeading ?? ($title ?? 'Halaman');
$pageDesc      = $pageDesc ?? '';
$breadcrumbs   = $breadcrumbs ?? [['label' => $pageHeading]];
$headerVariant = $headerVariant ?? 'default';
$headerChips   = $headerChips ?? [];
$headerAction  = $headerAction ?? null;
$headerSearch  = (bool) ($headerSearch ?? false);
$headerIcon    = $headerIcon ?? '';

$variantClass = $headerVariant !== 'default' ? ' ph-variant ph-' . preg_replace('/[^a-z0-9\-]/', '', $headerVariant) : '';
$isCentered   = ($headerVariant === 'centered-editorial');
?>
<section class="page-title<?= esc($variantClass) ?>">
  <div class="container">
    <?php if ($headerVariant === 'media-showcase'): ?>
      <div class="ph-media-card">
    <?php endif; ?>

    <div class="ph-grid <?= $isCentered ? 'ph-grid-center' : '' ?>">
      <div class="ph-main">
        <nav class="breadcrumbs ph-crumbs" aria-label="Breadcrumb">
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

        <span class="subtitle ph-kicker">
          <?php if ($headerIcon !== ''): ?><i class="bi <?= esc($headerIcon) ?>"></i><?php endif; ?>
          <?= esc($pageKicker) ?>
        </span>
        <h1><?= esc($pageHeading) ?></h1>
        <?php if ($pageDesc !== ''): ?>
          <p class="ph-desc"><?= esc($pageDesc) ?></p>
        <?php endif; ?>

        <?php if ($isCentered && $headerSearch): ?>
          <div class="ph-search-wrap">
            <button type="button" class="ph-search-trigger" data-bs-toggle="modal" data-bs-target="#searchModal">
              <i class="bi bi-search"></i>
              <span>Cari artikel, topik kesehatan, atau tanya jawab...</span>
            </button>
          </div>
        <?php endif; ?>
      </div>

      <?php if (! $isCentered && (! empty($headerChips) || ! empty($headerAction))): ?>
        <div class="ph-aside">
          <?php if (! empty($headerChips)): ?>
            <div class="ph-chips">
              <?php foreach ($headerChips as $chip): ?>
                <span class="ph-chip"><?= esc($chip) ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <?php if (! empty($headerAction['label']) && ! empty($headerAction['url'])): ?>
            <a href="<?= esc($headerAction['url']) ?>"
               class="ph-cta <?= ! empty($headerAction['external']) ? '' : '' ?>"
               <?= ! empty($headerAction['external']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
              <?php if (! empty($headerAction['icon'])): ?>
                <i class="bi <?= esc($headerAction['icon']) ?>"></i>
              <?php endif; ?>
              <span><?= esc($headerAction['label']) ?></span>
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php if ($headerVariant === 'media-showcase'): ?>
      </div>
    <?php endif; ?>
  </div>
</section>
