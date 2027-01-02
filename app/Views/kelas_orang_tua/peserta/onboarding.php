<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('info')): ?>
    <div class="alert alert-info small mb-3"><?= esc(session()->getFlashdata('info')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger small mb-3"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<?php if ($errors = session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger small mb-3">
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php
$initialAlergiRaw = (string) old('riwayat_alergi', $anak['riwayat_alergi'] ?? '');
$initialAlergiLow = mb_strtolower(trim($initialAlergiRaw));
if ($initialAlergiLow === 'tidak ada' || $initialAlergiLow === '-') {
    $initialAlergiRaw = '';
}
?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-semibold">Profil Orang Tua &amp; Anak — Kelas Orang Tua</h5>
                <div class="small text-muted mt-1">Data anak otomatis disinkronkan dengan pemantauan balita di wilayah Anda.</div>
            </div>
            <form action="<?= base_url('pengguna/kelas-orang-tua/profil') ?>" method="post" id="formOnboardingKot">
                <?= csrf_field() ?>
                <input type="hidden" name="padukuhan_submitted" value="1">
                <div class="card-body">
                    <h6 class="fw-semibold text-primary mb-3">1. Data Peserta &amp; Padukuhan</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="nama_ortu" class="form-label small fw-semibold">Nama Orang Tua / Ibu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_ortu" name="nama_ortu"
                                   minlength="3" maxlength="100"
                                   value="<?= esc(old('nama_ortu', $ortu['nama_ortu'] ?? ($user['full_name'] ?: $user['username'] ?? ''))) ?>"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label for="no_wa" class="form-label small fw-semibold">Nomor WhatsApp Orang Tua <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="no_wa" name="no_wa"
                                   minlength="10" maxlength="20" inputmode="tel"
                                   value="<?= esc(old('no_wa', $ortu['no_wa'] ?? ($user['phone_number'] ?? ''))) ?>"
                                   placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div class="col-md-6">
                            <label for="padukuhan_id" class="form-label small fw-semibold">Padukuhan</label>
                            <select class="form-select" id="padukuhan_id" name="padukuhan_id">
                                <option value="">-- Belum tahu / Pilih nanti --</option>
                                <?php $selectedPad = old('padukuhan_id', $user['padukuhan_id'] ?? ''); ?>
                                <?php foreach ($padukuhanList as $p): ?>
                                    <option value="<?= (int) $p['id'] ?>" <?= (string) $selectedPad === (string) $p['id'] ? 'selected' : '' ?>>
                                        <?= esc($p['nama_padukuhan']) ?><?= ! empty($p['kode_padukuhan']) ? ' (' . esc($p['kode_padukuhan']) . ')' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Otomatis tersimpan ke profil akun Anda. Boleh dilewati jika belum tahu.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="alamat_domisili" class="form-label small fw-semibold">Alamat Domisili</label>
                            <input type="text" class="form-control" id="alamat_domisili" name="alamat_domisili"
                                   maxlength="255"
                                   value="<?= esc(old('alamat_domisili', $ortu['alamat_domisili'] ?? ($user['address'] ?? ''))) ?>"
                                   placeholder="Contoh: Kalurahan Guwosari, Bantul">
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-semibold text-primary mb-3">2. Data Anak (Acuan Usia, Dosis &amp; Tumbuh Kembang)</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="nama_anak" class="form-label small fw-semibold">Nama Anak <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_anak" name="nama_anak"
                                   minlength="2" maxlength="100"
                                   value="<?= esc(old('nama_anak', $anak['nama_anak'] ?? '')) ?>"
                                   placeholder="Nama panggilan atau nama lengkap anak" required>
                        </div>
                        <div class="col-md-3">
                            <label for="tanggal_lahir" class="form-label small fw-semibold">Tanggal Lahir Anak <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                                   min="2000-01-01" max="<?= date('Y-m-d') ?>"
                                   value="<?= esc(old('tanggal_lahir', $anak['tanggal_lahir'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label for="jenis_kelamin" class="form-label small fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                <?php $selJk = old('jenis_kelamin', $anak['jenis_kelamin'] ?? ''); ?>
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki" <?= $selJk === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="Perempuan" <?= $selJk === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-0">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="alergiChipInput" class="form-label small fw-semibold mb-0">Riwayat Alergi Obat / Herbal <span class="text-muted fw-normal">(Opsional)</span></label>
                            <span class="small text-muted" id="alergiChipCounter">0 / 10</span>
                        </div>
                        <input type="hidden" id="riwayat_alergi" name="riwayat_alergi" value="<?= esc($initialAlergiRaw) ?>">
                        <div class="border rounded p-2 bg-white" id="alergiChipBox">
                            <div class="d-flex flex-wrap gap-2 mb-2" id="alergiChipList"></div>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control border-0 shadow-none px-1" id="alergiChipInput"
                                       maxlength="60"
                                       placeholder="Ketik nama obat/herbal (mis. Paracetamol Sirup), lalu tekan Enter...">
                                <button type="button" class="btn btn-light border" id="btnAddAlergiChip">Tambah</button>
                            </div>
                        </div>
                        <div class="small text-danger mt-1 d-none" id="alergiChipError"></div>
                        <div class="form-text">Kosongkan jika tidak ada alergi. Boleh lebih dari 1 kata per item, maksimal 10 data.</div>
                    </div>
                </div>
                <div class="card-footer bg-white border-top d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                    <a href="<?= base_url($ortu ? 'pengguna/kelas-orang-tua' : 'pengguna/dashboard') ?>" class="btn btn-light border">Kembali</a>
                    <button type="submit" class="btn btn-primary">
                        <?= $ortu ? 'Simpan Perubahan' : 'Simpan & Masuk Kelas' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    var MAX_ITEMS = 10;
    var hiddenEl  = document.getElementById('riwayat_alergi');
    var inputEl   = document.getElementById('alergiChipInput');
    var listEl    = document.getElementById('alergiChipList');
    var counterEl = document.getElementById('alergiChipCounter');
    var errorEl   = document.getElementById('alergiChipError');
    var addBtn    = document.getElementById('btnAddAlergiChip');
    var formEl    = document.getElementById('formOnboardingKot');
    if (!hiddenEl || !inputEl || !listEl) return;

    var tags = [];

    function showErr(msg) {
        if (!errorEl) return;
        if (!msg) {
            errorEl.textContent = '';
            errorEl.classList.add('d-none');
        } else {
            errorEl.textContent = msg;
            errorEl.classList.remove('d-none');
        }
    }

    function syncHidden() {
        hiddenEl.value = tags.join(', ');
        if (counterEl) counterEl.textContent = tags.length + ' / ' + MAX_ITEMS;
        inputEl.disabled = tags.length >= MAX_ITEMS;
        if (addBtn) addBtn.disabled = tags.length >= MAX_ITEMS;
        inputEl.placeholder = tags.length >= MAX_ITEMS
            ? 'Batas maksimal 10 item tercapai'
            : 'Ketik nama obat/herbal (mis. Paracetamol Sirup), lalu tekan Enter...';
    }

    function render() {
        listEl.innerHTML = '';
        if (tags.length === 0) {
            listEl.classList.add('d-none');
        } else {
            listEl.classList.remove('d-none');
            tags.forEach(function (label, idx) {
                var chip = document.createElement('span');
                chip.className = 'badge text-bg-light border text-dark fw-normal d-inline-flex align-items-center gap-2 py-2 px-2 text-wrap text-break text-start';
                chip.style.fontSize = '0.85rem';
                chip.style.maxWidth = '100%';
                var txt = document.createElement('span');
                txt.textContent = label;
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'btn-close';
                btn.style.fontSize = '0.6rem';
                btn.setAttribute('aria-label', 'Hapus ' + label);
                btn.addEventListener('click', function () {
                    tags.splice(idx, 1);
                    showErr('');
                    render();
                });
                chip.appendChild(txt);
                chip.appendChild(btn);
                listEl.appendChild(chip);
            });
        }
        syncHidden();
    }

    function addTag(raw) {
        var clean = String(raw || '').replace(/,/g, ' ').replace(/\s+/g, ' ').trim();
        if (!clean) return;
        var low = clean.toLowerCase();
        if (low === 'tidak ada' || low === '-') {
            inputEl.value = '';
            showErr('');
            return;
        }
        if (tags.length >= MAX_ITEMS) {
            showErr('Maksimal 10 data obat atau herbal.');
            return;
        }
        if (tags.some(function (t) { return t.toLowerCase() === low; })) {
            showErr('"' + clean + '" sudah ada di daftar.');
            return;
        }
        var candidate = tags.concat([clean]).join(', ');
        if (candidate.length > 255) {
            showErr('Total panjang daftar alergi melebihi 255 karakter.');
            return;
        }
        tags.push(clean);
        inputEl.value = '';
        showErr('');
        render();
    }

    // Inisialisasi dari nilai awal
    if (hiddenEl.value.trim() !== '') {
        hiddenEl.value.split(',').forEach(function (part) {
            if (tags.length < MAX_ITEMS) {
                var c = part.replace(/\s+/g, ' ').trim();
                var l = c.toLowerCase();
                if (c && l !== 'tidak ada' && l !== '-' && !tags.some(function (t) { return t.toLowerCase() === l; })) {
                    tags.push(c);
                }
            }
        });
    }
    render();

    inputEl.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            addTag(inputEl.value);
        } else if (e.key === 'Backspace' && inputEl.value === '' && tags.length > 0) {
            tags.pop();
            showErr('');
            render();
        }
    });

    if (addBtn) {
        addBtn.addEventListener('click', function () {
            addTag(inputEl.value);
            inputEl.focus();
        });
    }

    if (formEl) {
        formEl.addEventListener('submit', function () {
            if (inputEl.value.trim() !== '' && tags.length < MAX_ITEMS) {
                addTag(inputEl.value);
            }
            syncHidden();
        });
    }
})();
</script>

<?= $this->endSection() ?>
