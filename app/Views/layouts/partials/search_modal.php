<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0" style="border-radius: 20px; overflow: hidden;">
      <div class="modal-header border-bottom">
        <h5 class="modal-title fw-bold" id="searchModalLabel">Cari Materi Kesehatan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-4">
        <form action="<?= base_url('cari') ?>" method="get" id="liveSearchForm">
          <div class="input-group mb-3">
            <span class="input-group-text bg-white" style="border-radius: 12px 0 0 12px; border-color: var(--border-strong);">
              <i class="bi bi-search text-muted"></i>
            </span>
            <input type="search" id="globalSearchInput" name="q" class="form-control"
                   style="border-left: 0;"
                   data-live-url="<?= base_url('cari/live') ?>"
                   data-search-page="<?= base_url('cari') ?>"
                   placeholder="Ketik minimal 2 huruf: anemia, imunisasi, demam, ASI..."
                   autocomplete="off" required>
            <button type="submit" class="btn-enamel px-4" style="border-radius: 0 12px 12px 0;">Cari</button>
          </div>
        </form>

        <!-- Quick topic suggestions -->
        <div id="liveSearchHints" class="d-flex flex-wrap align-items-center gap-2 mb-2">
          <span class="small text-muted">Populer:</span>
          <?php foreach (['Anemia', 'Imunisasi', 'ASI', 'Etnomedisin', 'Kehamilan'] as $topic): ?>
            <button type="button" class="filter-pill" style="min-height: 40px; padding: 6px 14px; font-size: 13.5px;" data-search-chip="<?= esc($topic) ?>">
              <?= esc($topic) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <!-- Live Search Results Container -->
        <div id="liveSearchResults" class="mt-3" style="max-height: 52vh; overflow-y: auto;"></div>
      </div>
    </div>
  </div>
</div>
