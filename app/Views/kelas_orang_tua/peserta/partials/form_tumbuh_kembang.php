<div class="card card-outline card-primary h-100">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-weight mr-2 text-primary"></i>1. Catatan Tumbuh Kembang Bulanan</h3>
        <div class="card-tools"><span class="badge badge-light">1x / Bulan</span></div>
    </div>
    <form id="formTumbuhKembang">
        <input type="hidden" name="anak_id" value="<?= (int) $anak['id'] ?>">
        <div class="card-body">
            <div id="tkbAlertBox"></div>
            <p class="small text-muted mb-3">Diisi rutin 1 kali per bulan (salin dari buku KIA / Posyandu). Pengisian ulang di bulan kalender yang sama akan memperbarui catatan bulan tersebut.</p>

            <div class="row">
                <div class="col-sm-6 form-group">
                    <label class="small font-weight-bold">Periode Pencatatan <span class="text-danger">*</span></label>
                    <select name="periode_pencatatan" class="form-control form-control-sm" required>
                        <?php foreach (($opsiForm['periode_tkb'] ?? []) as $op): ?>
                            <option value="<?= esc($op['label_opsi']) ?>"><?= esc($op['label_opsi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-6 form-group">
                    <label class="small font-weight-bold">Tanggal Pengukuran <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_pengukuran" class="form-control form-control-sm"
                           min="<?= esc($anak['tanggal_lahir']) ?>" max="<?= date('Y-m-d') ?>"
                           value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-4 form-group">
                    <label class="small font-weight-bold">Berat Badan (kg) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="2" max="40" name="berat_badan_kg" class="form-control form-control-sm" placeholder="cth: 11.4" required>
                </div>
                <div class="col-sm-4 form-group">
                    <label class="small font-weight-bold">Tinggi / PB (cm) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="40" max="150" name="tinggi_badan_cm" class="form-control form-control-sm" placeholder="cth: 84.5" required>
                </div>
                <div class="col-sm-4 form-group">
                    <label class="small font-weight-bold">Lingkar Kepala (cm)</label>
                    <input type="number" step="0.01" min="25" max="65" name="lingkar_kepala_cm" class="form-control form-control-sm" placeholder="Opsional">
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6 form-group">
                    <label class="small font-weight-bold">Frekuensi Batuk Pilek / ISPA <span class="text-danger">*</span></label>
                    <select name="frekuensi_ispa" class="form-control form-control-sm" required>
                        <?php foreach (($opsiForm['frekuensi_ispa'] ?? []) as $op): ?>
                            <option value="<?= esc($op['label_opsi']) ?>"><?= esc($op['label_opsi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-6 form-group">
                    <label class="small font-weight-bold">Kondisi Nafsu Makan <span class="text-danger">*</span></label>
                    <select name="kondisi_nafsu_makan" class="form-control form-control-sm" required>
                        <?php foreach (($opsiForm['nafsu_makan'] ?? []) as $op): ?>
                            <option value="<?= esc($op['label_opsi']) ?>"><?= esc($op['label_opsi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group mb-0">
                <label class="small font-weight-bold">Catatan Tambahan Orang Tua / Posyandu</label>
                <textarea name="catatan_tambahan" rows="2" class="form-control form-control-sm" placeholder="Opsional: catatan kader Posyandu atau keluhan lain"></textarea>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary btn-block btn-sm" id="btnSimpanTkb">
                <i class="fas fa-save mr-1"></i> Simpan Catatan Tumbuh Kembang
            </button>
        </div>
    </form>
</div>
