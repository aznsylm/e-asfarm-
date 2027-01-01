<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<?php
$posterMap = [];
foreach ($posters ?? [] as $p) {
    $posterMap[(int) $p['id']] = $p['title'];
}
$modulMap = [];
foreach ($moduls ?? [] as $m) {
    $modulMap[(int) $m['id']] = $m['title'];
}
?>

<div class="row g-3">
    <!-- Item Terpilih -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Item Terpilih (<span id="selected-count"><?= count($selectedItems ?? []) ?></span>/5)</h2>
                    <div class="small text-muted">Seret untuk mengubah urutan tampil di beranda publik.</div>
                </div>
            </div>
            <div class="card-body p-0">
                <div id="selected-items" class="list-group list-group-flush" style="min-height: 220px;">
                    <?php if (empty($selectedItems)): ?>
                        <div class="list-group-item text-center text-muted py-5" id="empty-placeholder">
                            Belum ada item terpilih. Pilih dari daftar di samping.
                        </div>
                    <?php else: ?>
                        <?php foreach ($selectedItems as $item):
                            $iType = (string) $item['item_type'];
                            $iId   = (int) $item['item_id'];
                            $label = $iType === 'poster'
                                ? ($posterMap[$iId] ?? 'Poster tidak ditemukan')
                                : ($modulMap[$iId] ?? 'Modul tidak ditemukan');
                        ?>
                        <div class="list-group-item d-flex align-items-center gap-2" data-type="<?= esc($iType) ?>" data-id="<?= $iId ?>">
                            <i class="bi bi-grip-vertical text-muted" style="cursor: move;"></i>
                            <span class="mz-badge mz-badge-neutral"><?= strtoupper(esc($iType)) ?></span>
                            <span class="flex-grow-1 small fw-semibold"><?= esc($label) ?></span>
                            <button type="button" class="btn btn-light btn-sm border text-danger remove-item" aria-label="Hapus item">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-footer">
                <button type="button" id="save-btn" class="btn btn-primary btn-sm w-100">Simpan Perubahan</button>
            </div>
        </div>
    </div>

    <!-- Daftar Poster & Modul -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title">Daftar Poster &amp; Modul</h2>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <input type="text" id="search-items" class="form-control form-control-sm" placeholder="Cari poster atau modul...">
                </div>
                <div id="available-items" style="max-height: 430px; overflow-y: auto;">
                    <div class="small fw-bold text-muted text-uppercase mb-2">Poster</div>
                    <?php if (empty($posters)): ?>
                        <p class="text-muted small py-2">Tidak ada poster tersedia.</p>
                    <?php else: ?>
                        <div class="list-group mb-3">
                            <?php foreach ($posters as $poster): ?>
                            <div class="list-group-item available-item d-flex align-items-center gap-2" data-type="poster" data-id="<?= (int) $poster['id'] ?>" data-title="<?= esc($poster['title']) ?>">
                                <span class="mz-badge mz-badge-neutral">POSTER</span>
                                <span class="flex-grow-1 small"><?= esc($poster['title']) ?></span>
                                <button type="button" class="btn btn-light btn-sm border add-item" aria-label="Tambahkan">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="small fw-bold text-muted text-uppercase mb-2">Modul Publik</div>
                    <?php if (empty($moduls)): ?>
                        <p class="text-muted small py-2">Tidak ada modul tersedia.</p>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($moduls as $modul): ?>
                            <div class="list-group-item available-item d-flex align-items-center gap-2" data-type="modul" data-id="<?= (int) $modul['id'] ?>" data-title="<?= esc($modul['title']) ?>">
                                <span class="mz-badge mz-badge-neutral">MODUL</span>
                                <span class="flex-grow-1 small"><?= esc($modul['title']) ?></span>
                                <button type="button" class="btn btn-light btn-sm border add-item" aria-label="Tambahkan">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectedContainer = document.getElementById('selected-items');
    const availableContainer = document.getElementById('available-items');
    const searchInput = document.getElementById('search-items');
    const countEl = document.getElementById('selected-count');
    const saveBtn = document.getElementById('save-btn');

    new Sortable(selectedContainer, {
        animation: 150,
        handle: '.bi-grip-vertical',
        ghostClass: 'bg-light'
    });

    function getSelectedEls() {
        return Array.from(selectedContainer.querySelectorAll('.list-group-item[data-type][data-id]'));
    }

    function syncCounter() {
        const els = getSelectedEls();
        if (countEl) countEl.textContent = String(els.length);
        if (els.length === 0 && !document.getElementById('empty-placeholder')) {
            const ph = document.createElement('div');
            ph.id = 'empty-placeholder';
            ph.className = 'list-group-item text-center text-muted py-5';
            ph.textContent = 'Belum ada item terpilih. Pilih dari daftar di samping.';
            selectedContainer.appendChild(ph);
        }
    }

    availableContainer.addEventListener('click', function(e) {
        if (!e.target.closest('.add-item')) return;
        const item = e.target.closest('.available-item');
        const selectedEls = getSelectedEls();

        if (selectedEls.length >= 5) {
            window.showToast('warning', 'Maksimal 5 item info berjalan.');
            return;
        }

        const type  = item.dataset.type;
        const id    = item.dataset.id;
        const title = item.dataset.title;

        if (selectedEls.some(el => el.dataset.type === type && el.dataset.id === id)) {
            window.showToast('info', 'Item ini sudah ada di daftar terpilih.');
            return;
        }

        const emptyPh = document.getElementById('empty-placeholder');
        if (emptyPh) emptyPh.remove();

        const newItem = document.createElement('div');
        newItem.className = 'list-group-item d-flex align-items-center gap-2';
        newItem.dataset.type = type;
        newItem.dataset.id   = id;
        newItem.innerHTML = `
            <i class="bi bi-grip-vertical text-muted" style="cursor: move;"></i>
            <span class="mz-badge mz-badge-neutral">${type.toUpperCase()}</span>
            <span class="flex-grow-1 small fw-semibold"></span>
            <button type="button" class="btn btn-light btn-sm border text-danger remove-item" aria-label="Hapus item">
                <i class="bi bi-x-lg"></i>
            </button>
        `;
        newItem.querySelector('.flex-grow-1').textContent = title;
        selectedContainer.appendChild(newItem);
        syncCounter();
    });

    selectedContainer.addEventListener('click', function(e) {
        if (!e.target.closest('.remove-item')) return;
        e.target.closest('.list-group-item').remove();
        syncCounter();
    });

    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.available-item').forEach(item => {
            item.style.display = item.dataset.title.toLowerCase().includes(query) ? '' : 'none';
        });
    });

    let isSaving = false;
    saveBtn.addEventListener('click', function() {
        if (isSaving) return;
        const items = getSelectedEls().map(el => ({ type: el.dataset.type, id: el.dataset.id }));
        if (items.length === 0) {
            window.showToast('warning', 'Pilih minimal 1 item terlebih dahulu.');
            return;
        }

        isSaving = true;
        const origText = saveBtn.textContent;
        saveBtn.disabled = true;
        saveBtn.textContent = 'Menyimpan...';

        fetch('<?= base_url('admin/kelola-running-text/save') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'items=' + encodeURIComponent(JSON.stringify(items))
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.showToast('success', data.message || 'Info berjalan disimpan.');
                setTimeout(() => location.reload(), 650);
            } else {
                isSaving = false;
                saveBtn.disabled = false;
                saveBtn.textContent = origText;
                window.showToast('error', data.message || 'Gagal menyimpan.');
            }
        })
        .catch(() => {
            isSaving = false;
            saveBtn.disabled = false;
            saveBtn.textContent = origText;
            window.showToast('error', 'Gagal menghubungi server.');
        });
    });
});
</script>
<?= $this->endSection() ?>
