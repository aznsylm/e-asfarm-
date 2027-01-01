<?= $this->extend('layouts/app') ?>

<?php
$seoTitle = $artikel['seo_title'] ?: $artikel['title'];
$metaDesc = $artikel['meta_description'] ?: mb_strimwidth(strip_tags($artikel['content'] ?? ''), 0, 155, '...');
$ogImage  = !empty($artikel['image']) ? base_url('uploads/articles/' . $artikel['image']) : base_url('assets/images/icons/icon-512x512.png');
$wordCount = str_word_count(strip_tags($artikel['content'] ?? ''));
$readMin = max(1, (int) ceil($wordCount / 200));
$shareUrl = current_url();
$waShareLink = 'https://wa.me/?text=' . rawurlencode($artikel['title'] . ' — ' . $shareUrl);
?>

<?= $this->section('title') ?><?= esc($seoTitle) ?><?= $this->endSection() ?>
<?= $this->section('meta_description') ?><?= esc($metaDesc) ?><?= $this->endSection() ?>
<?= $this->section('og_image') ?><?= esc($ogImage) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<div id="readingProgressBar" class="reading-progress" aria-hidden="true"></div>

<section class="page-title">
  <div class="container">
    <nav class="breadcrumbs mb-3" aria-label="Breadcrumb">
      <ol>
        <li><a href="<?= base_url('/') ?>">Beranda</a></li>
        <li><a href="<?= base_url('artikel') ?>">Artikel</a></li>
        <li class="current" aria-current="page"><?= esc($artikel['category'] ?? 'Detail') ?></li>
      </ol>
    </nav>
    <div class="meta-line mb-2"><span><?= esc($artikel['category'] ?? 'Umum') ?></span></div>
    <h1 class="mb-3" style="max-width: 820px;"><?= esc($artikel['title']) ?></h1>
    <div class="d-flex flex-wrap align-items-center gap-3 small text-muted">
      <span><i class="bi bi-person me-1"></i><?= esc($artikel['author_name'] ?? 'Tim E-Asfarm') ?></span>
      <span><i class="bi bi-calendar3 me-1"></i><?= !empty($artikel['created_at']) ? date('d M Y', strtotime($artikel['created_at'])) : '-' ?></span>
      <span><i class="bi bi-clock me-1"></i><?= $readMin ?> menit baca</span>
      <span><i class="bi bi-eye me-1"></i><?= (int) ($artikel['views'] ?? 0) ?> dibaca</span>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-5">
      <!-- Main Article Column -->
      <div class="col-lg-8">
        <!-- Reader Toolbar: Font Size A- / A / A+ & Bookmark -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-4 border-bottom">
          <div class="d-flex align-items-center gap-2">
            <span class="small text-muted fw-semibold">Ukuran Teks:</span>
            <div class="btn-group btn-group-sm" role="group" aria-label="Atur ukuran teks artikel">
              <button type="button" class="btn btn-outline-secondary" data-font-action="dec" title="Perkecil teks">A-</button>
              <button type="button" class="btn btn-outline-secondary" data-font-action="reset" title="Ukuran normal">A</button>
              <button type="button" class="btn btn-outline-secondary" data-font-action="inc" title="Perbesar teks">A+</button>
            </div>
            <small class="text-muted" id="fontSizeLabel">Normal</small>
          </div>

          <button type="button"
                  class="btn-enamel-ghost btn-enamel-sm"
                  data-bookmark-toggle
                  data-bm-slug="<?= esc($artikel['slug'] ?: $artikel['id']) ?>"
                  data-bm-title="<?= esc($artikel['title']) ?>"
                  data-bm-category="<?= esc($artikel['category'] ?? 'Umum') ?>"
                  data-bm-url="<?= esc($shareUrl) ?>">
            <i class="bi bi-bookmark"></i> <span>Simpan</span>
          </button>
        </div>

        <?php if (!empty($artikel['image'])): ?>
          <figure class="mb-4">
            <img src="<?= base_url('uploads/articles/' . $artikel['image']) ?>"
                 alt="<?= esc($artikel['title']) ?>"
                 class="w-100"
                 style="border-radius: 16px; max-height: 440px; object-fit: cover;"
                 fetchpriority="high"
                 onerror="this.closest('figure').remove()">
          </figure>
        <?php endif; ?>

        <div class="article-prose" id="articleProse">
          <?php
          $content = $artikel['content'] ?? $artikel['body'] ?? '';
          $content = strip_tags($content, '<p><strong><em><u><a><ol><ul><li><br><h1><h2><h3><h4><h5><h6><img><blockquote><pre><code><table><thead><tbody><tr><th><td>');
          if (trim($content) !== '' && class_exists('DOMDocument')) {
              $dom = new \DOMDocument('1.0', 'UTF-8');
              libxml_use_internal_errors(true);
              $dom->loadHTML('<?xml encoding="utf-8" ?><div>' . $content . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
              libxml_clear_errors();
              $allowedAttrs = [
                  'a'   => ['href', 'title', 'target', 'rel'],
                  'img' => ['src', 'alt', 'title', 'width', 'height'],
              ];
              foreach ($dom->getElementsByTagName('*') as $node) {
                  $tag = strtolower($node->nodeName);
                  $allowed = $allowedAttrs[$tag] ?? [];
                  if ($node->hasAttributes()) {
                      $toRemove = [];
                      foreach ($node->attributes as $attr) {
                          $name = strtolower($attr->nodeName);
                          $val = trim($attr->nodeValue);
                          if (!in_array($name, $allowed, true)) {
                              $toRemove[] = $attr->nodeName;
                          } elseif (in_array($name, ['href', 'src'], true) && preg_match('/^\s*(javascript|vbscript|data):/i', $val)) {
                              $toRemove[] = $attr->nodeName;
                          }
                      }
                      foreach ($toRemove as $attrName) {
                          $node->removeAttribute($attrName);
                      }
                  }
                  if ($tag === 'a' && $node->getAttribute('target') === '_blank') {
                      $node->setAttribute('rel', 'noopener noreferrer');
                  }
              }
              $wrapper = $dom->getElementsByTagName('div')->item(0);
              $sanitized = '';
              if ($wrapper) {
                  foreach ($wrapper->childNodes as $child) {
                      $sanitized .= $dom->saveHTML($child);
                  }
              }
              echo $sanitized;
          } else {
              echo esc($content);
          }
          ?>
        </div>

        <!-- Share & Author Actions -->
        <div class="mt-5 pt-4 border-top d-flex flex-wrap align-items-center justify-content-between gap-3">
          <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="small fw-bold text-muted me-1">Bagikan:</span>
            <a href="<?= esc($waShareLink) ?>" target="_blank" rel="noopener noreferrer" class="btn-enamel btn-enamel-sm">
              <i class="bi bi-whatsapp"></i> WhatsApp
            </a>
            <button type="button" class="btn-enamel-ghost btn-enamel-sm" data-copy-url="<?= esc($shareUrl) ?>">
              <i class="bi bi-link-45deg"></i> Salin Link
            </button>
          </div>

          <?php if (session()->get('logged_in') && (int) ($artikel['author_id'] ?? 0) === (int) session()->get('user_id')): ?>
            <a href="<?= base_url('pengguna/artikel-saya') ?>" class="btn-enamel-ghost btn-enamel-sm">
              <i class="bi bi-pencil-square"></i> Kelola Artikel Saya
            </a>
          <?php endif; ?>
        </div>
      </div>

      <!-- Sidebar -->
      <aside class="col-lg-4">
        <?php if (!empty($relatedArticles)): ?>
          <div class="enamel-card p-4 mb-4" style="height: auto;">
            <h2 class="h5 mb-3">Artikel Terkait</h2>
            <ul class="list-unstyled d-flex flex-column gap-3 m-0">
              <?php foreach ($relatedArticles as $rel): ?>
                <?php $rSlug = $rel['slug'] ?: $rel['id']; ?>
                <li class="pb-3 border-bottom">
                  <a href="<?= base_url('artikel/baca/' . $rSlug) ?>" class="fw-bold text-dark d-block mb-1">
                    <?= esc($rel['title']) ?>
                  </a>
                  <small class="text-muted"><?= !empty($rel['created_at']) ? date('d M Y', strtotime($rel['created_at'])) : '' ?></small>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php if (!empty($latestPosters)): ?>
          <div class="enamel-card p-4" style="height: auto;">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h2 class="h5 m-0">Poster Terbaru</h2>
              <a href="<?= base_url('poster') ?>" class="small fw-bold">Semua</a>
            </div>
            <div class="d-flex flex-column gap-3">
              <?php foreach ($latestPosters as $p): ?>
                <a href="<?= esc($p['link_drive']) ?>" target="_blank" rel="noopener noreferrer" class="d-flex gap-3 align-items-center text-dark">
                  <?php if (!empty($p['thumbnail'])): ?>
                    <img src="<?= base_url('uploads/posters/' . $p['thumbnail']) ?>" alt="<?= esc($p['title']) ?>"
                         style="width: 64px; height: 64px; object-fit: cover; border-radius: 12px; flex-shrink: 0;" loading="lazy">
                  <?php endif; ?>
                  <span class="small fw-bold"><?= esc($p['title']) ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </aside>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
