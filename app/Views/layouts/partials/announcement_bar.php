<?php
$annItems = $latestDownloads ?? [];
if (empty($annItems)) {
    try {
        $rtModel = new \App\Models\RunningTextModel();
        $annItems = $rtModel->getRunningTextItems();
    } catch (\Throwable $e) {
        $annItems = [];
    }
}
?>
<?php if (!empty($annItems)): ?>
<div id="announcementBar" class="announcement-bar">
  <div class="container">
    <div class="ann-inner">
      <div class="d-flex align-items-center gap-2 overflow-hidden">
        <span class="ann-badge"><span class="ann-dot" aria-hidden="true"></span> Info</span>
        <?php $shownIdx = 0; foreach ($annItems as $item): ?>
          <?php
            $itemTitle = trim((string) ($item['poster_title'] ?? $item['modul_title'] ?? $item['title'] ?? ''));
            $itemLink  = $item['poster_link'] ?? $item['modul_link'] ?? $item['link_drive'] ?? '#';
            if ($itemTitle === '') continue;
          ?>
          <a href="<?= esc($itemLink) ?>" target="_blank" rel="noopener noreferrer"
             class="ann-link <?= $shownIdx > 0 ? 'd-none' : '' ?>" data-ann-item>
            <?= esc($itemTitle) ?> <i class="bi bi-arrow-up-right ms-1"></i>
          </a>
          <?php $shownIdx++; ?>
        <?php endforeach; ?>
      </div>
      <span class="d-none d-lg-inline small opacity-75 flex-shrink-0">Pendampingan Tepat, Generasi Hebat</span>
    </div>
  </div>
</div>
<?php endif; ?>
