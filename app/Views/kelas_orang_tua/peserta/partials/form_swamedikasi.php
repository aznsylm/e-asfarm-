<div class="card card-outline card-success h-100">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-pills mr-2 text-success"></i>2. Swamedikasi, Etnomedisin &amp; Cek WA</h3>
        <div class="card-tools"><span class="badge badge-light">Bebas Diisi</span></div>
    </div>
    <form id="formSwamedikasi">
        <input type="hidden" name="anak_id" value="<?= (int) $anak['id'] ?>">
        <input type="hidden" name="kirim_wa" id="inputKirimWa" value="0">
        <div class="card-body">
            <div id="swamedikasiAlertBox"></div>

            <div class="row">
                <div class="col-sm-6 form-group">
                    <label class="small font-weight-bold">Jenis Pengisian <span class="text-danger">*</span></label>
                    <select name="jenis_pengisian" class="form-control form-control-sm" required>
                        <option value="Pengisian Awal (Baseline)">Pengisian Awal (Baseline)</option>
                        <option value="Pemantauan Bulanan">Pemantauan Bulanan</option>
                        <option value="Saat Anak Sakit" selected>Saat Anak Sakit</option>
                    </select>
                </div>
                <div class="col-sm-6 form-group">
                    <label class="small font-weight-bold">Tanggal Pencatatan <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_pencatatan" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label class="small font-weight-bold">Keluhan Anak <span class="text-danger">*</span></label>
                <div class="row">
                    <?php foreach (($opsiForm['keluhan'] ?? []) as $op): ?>
                        <div class="col-sm-6">
                            <div class="custom-control custom-checkbox kot-choice-item">
                                <input class="custom-control-input" type="checkbox" id="klh_<?= (int) $op['id'] ?>" name="keluhan[]" value="<?= esc($op['label_opsi']) ?>">
                                <label for="klh_<?= (int) $op['id'] ?>" class="custom-control-label"><?= esc($op['label_opsi']) ?></label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <input type="text" name="keluhan_lainnya" class="form-control form-control-sm mt-2" placeholder="Keluhan lainnya (isi sendiri jika ada)...">
            </div>

            <div class="row">
                <div class="col-sm-4 form-group">
                    <label class="small font-weight-bold">Lama Keluhan (Hari) <span class="text-danger">*</span></label>
                    <input type="number" min="0" max="365" name="lama_keluhan_hari" class="form-control form-control-sm" value="1" required>
                </div>
                <div class="col-sm-8 form-group">
                    <label class="small font-weight-bold">Obat Kimia / Konvensional <span class="text-danger">*</span></label>
                    <input type="text" name="obat_kimia" class="form-control form-control-sm" placeholder="cth: Parasetamol sirup 120mg/5ml 3x5ml atau 'Tidak menggunakan obat kimia'" required>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6 form-group">
                    <label class="small font-weight-bold">Alat Takar Obat Cair <span class="text-danger">*</span></label>
                    <select name="alat_takar" class="form-control form-control-sm" required>
                        <?php foreach (($opsiForm['alat_takar'] ?? []) as $op): ?>
                            <option value="<?= esc($op['label_opsi']) ?>"><?= esc($op['label_opsi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-6 form-group">
                    <label class="small font-weight-bold">Penggunaan Antibiotik <span class="text-danger">*</span></label>
                    <select name="status_antibiotik" class="form-control form-control-sm" required>
                        <?php foreach (($opsiForm['antibiotik'] ?? []) as $op): ?>
                            <option value="<?= esc($op['label_opsi']) ?>"><?= esc($op['label_opsi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="p-2 rounded bg-light border mb-2">
                <label class="small font-weight-bold text-primary mb-1">Praktik Etnomedisin (Non-Oral / Tradisional)</label>
                <div class="row">
                    <?php foreach (($opsiForm['etnomedisin'] ?? []) as $op): ?>
                        <div class="col-sm-6">
                            <div class="custom-control custom-checkbox kot-choice-item">
                                <input class="custom-control-input" type="checkbox" id="etn_<?= (int) $op['id'] ?>" name="etnomedisin[]" value="<?= esc($op['label_opsi']) ?>">
                                <label for="etn_<?= (int) $op['id'] ?>" class="custom-control-label"><?= esc($op['label_opsi']) ?></label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <input type="text" name="etnomedisin_lainnya" class="form-control form-control-sm mt-2" placeholder="Praktik etnomedisin lainnya (opsional)...">
            </div>

            <div class="p-2 rounded bg-light border mb-2">
                <label class="small font-weight-bold text-primary mb-1">Penggunaan Herbal / Bahan Alam</label>
                <div class="row">
                    <?php foreach (($opsiForm['herbal'] ?? []) as $op): ?>
                        <div class="col-sm-6">
                            <div class="custom-control custom-checkbox kot-choice-item">
                                <input class="custom-control-input" type="checkbox" id="hrb_<?= (int) $op['id'] ?>" name="herbal[]" value="<?= esc($op['label_opsi']) ?>">
                                <label for="hrb_<?= (int) $op['id'] ?>" class="custom-control-label"><?= esc($op['label_opsi']) ?></label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <input type="text" name="herbal_lainnya" class="form-control form-control-sm mt-2" placeholder="Nama produk/ramuan herbal, merek &amp; takaran (opsional)...">
            </div>

            <div class="row">
                <div class="col-sm-6 form-group mb-2">
                    <label class="small font-weight-bold">Pengecekan Cek KLIK &amp; BPOM</label>
                    <?php foreach (($opsiForm['cek_klik'] ?? []) as $op): ?>
                        <div class="custom-control custom-checkbox kot-choice-item">
                            <input class="custom-control-input" type="checkbox" id="klik_<?= (int) $op['id'] ?>" name="cek_klik[]" value="<?= esc($op['label_opsi']) ?>">
                            <label for="klik_<?= (int) $op['id'] ?>" class="custom-control-label"><?= esc($op['label_opsi']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="col-sm-6 form-group mb-2">
                    <label class="small font-weight-bold">Perawatan Tanpa Obat (Suportif)</label>
                    <?php foreach (($opsiForm['non_obat'] ?? []) as $op): ?>
                        <div class="custom-control custom-checkbox kot-choice-item">
                            <input class="custom-control-input" type="checkbox" id="non_<?= (int) $op['id'] ?>" name="perawatan_non_obat[]" value="<?= esc($op['label_opsi']) ?>">
                            <label for="non_<?= (int) $op['id'] ?>" class="custom-control-label"><?= esc($op['label_opsi']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group mb-0">
                <label class="small font-weight-bold">Pilih Apoteker Tujuan Cek Rasionalitas via WA</label>
                <select name="target_apoteker" class="form-control form-control-sm">
                    <?php foreach ($apotekerList as $ap): ?>
                        <option value="<?= esc($ap['kode']) ?>"><?= esc($ap['peran']) ?> — <?= esc($ap['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="card-footer">
            <div class="row">
                <div class="col-sm-6 mb-2 mb-sm-0">
                    <button type="submit" class="btn btn-outline-primary btn-sm btn-block" id="btnSimpanSaja">
                        <i class="fas fa-save mr-1"></i> Simpan Catatan Saja
                    </button>
                </div>
                <div class="col-sm-6">
                    <button type="button" class="btn btn-success btn-sm btn-block" id="btnSimpanWa">
                        <i class="fab fa-whatsapp mr-1"></i> Simpan &amp; Cek via WA
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
