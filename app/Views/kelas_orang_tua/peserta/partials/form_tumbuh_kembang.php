<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <h3 class="card-title mb-0">Tumbuh Kembang Bulanan</h3>
        <span class="mz-badge mz-badge-neutral">1x / Bulan</span>
    </div>
    <form id="formTumbuhKembang">
        <input type="hidden" name="anak_id" value="<?= (int) $anak['id'] ?>">
        <div class="card-body">
            <div id="tkbAlertBox"></div>
            <p class="small text-muted mb-3">Salin hasil timbang dari Posyandu atau Buku KIA. Pengisian di bulan yang sama akan memperbarui data bulan tersebut.</p>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Periode Pencatatan <span class="text-danger">*</span></label>
                    <select name="periode_pencatatan" class="form-select form-select-sm" required>
                        <?php foreach (($opsiForm['periode_tkb'] ?? []) as $op): ?>
                            <option value="<?= esc($op['label_opsi']) ?>"><?= esc($op['label_opsi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Tanggal Pengukuran <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_pengukuran" class="form-control form-control-sm"
                           min="<?= esc($anak['tanggal_lahir']) ?>" max="<?= date('Y-m-d') ?>"
                           value="<?= date('Y-m-d') ?>" required>
                    <div class="form-text">Salin dari tanggal Posyandu / KIA.</div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-6 col-sm-4">
                    <label class="form-label small fw-semibold">Berat Badan (kg) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="1.5" max="40" name="berat_badan_kg" class="form-control form-control-sm" placeholder="Contoh: 11.4" required>
                    <div class="form-text">Rentang 1,5–40 kg.</div>
                </div>
                <div class="col-6 col-sm-4">
                    <label class="form-label small fw-semibold">Tinggi / PB (cm) <span class="text-danger">*</span></label>
                    <input type="number" step="0.1" min="40" max="150" name="tinggi_badan_cm" class="form-control form-control-sm" placeholder="Contoh: 84.5" required>
                    <div class="form-text">Rentang 40–150 cm.</div>
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label small fw-semibold">Lingkar Kepala (cm)</label>
                    <input type="number" step="0.1" min="25" max="65" name="lingkar_kepala_cm" class="form-control form-control-sm" placeholder="Opsional">
                    <div class="form-text">Boleh dikosongkan.</div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Frekuensi Batuk Pilek <span class="text-danger">*</span></label>
                    <select name="frekuensi_ispa" class="form-select form-select-sm" required>
                        <?php foreach (($opsiForm['frekuensi_ispa'] ?? []) as $op): ?>
                            <option value="<?= esc($op['label_opsi']) ?>"><?= esc($op['label_opsi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Kondisi Nafsu Makan <span class="text-danger">*</span></label>
                    <select name="kondisi_nafsu_makan" class="form-select form-select-sm" required>
                        <?php foreach (($opsiForm['nafsu_makan'] ?? []) as $op): ?>
                            <option value="<?= esc($op['label_opsi']) ?>"><?= esc($op['label_opsi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label class="form-label small fw-semibold">Catatan Tambahan</label>
                <textarea name="catatan_tambahan" rows="2" maxlength="500" class="form-control form-control-sm" placeholder="Opsional: catatan kader Posyandu atau keluhan lain"></textarea>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary btn-sm w-100" id="btnSimpanTkb">
                Simpan Catatan Tumbuh Kembang
            </button>
        </div>
    </form>
</div>
