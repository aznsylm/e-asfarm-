<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <h3 class="card-title mb-0">Catatan Obat &amp; Herbal Anak</h3>
        <span class="mz-badge mz-badge-neutral">Kapan Saja</span>
    </div>
    <form id="formSwamedikasi">
        <input type="hidden" name="anak_id" value="<?= (int) $anak['id'] ?>">
        <input type="hidden" name="kirim_wa" id="inputKirimWa" value="0">
        <div class="card-body">
            <div id="swamedikasiAlertBox"></div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Jenis Pengisian <span class="text-danger">*</span></label>
                    <select name="jenis_pengisian" class="form-select form-select-sm" required>
                        <option value="Pengisian Awal">Pengisian Awal</option>
                        <option value="Pemantauan Bulanan">Pemantauan Bulanan</option>
                        <option value="Saat Anak Sakit" selected>Saat Anak Sakit</option>
                    </select>
                </div>
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Tanggal Pencatatan <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_pencatatan" class="form-control form-control-sm"
                           min="<?= esc($anak['tanggal_lahir']) ?>" max="<?= date('Y-m-d') ?>"
                           value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Keluhan Anak <span class="text-danger">*</span></label>
                <div class="row g-2">
                    <?php foreach (($opsiForm['keluhan'] ?? []) as $op): ?>
                        <div class="col-sm-6">
                            <label class="kot-choice-item" for="klh_<?= (int) $op['id'] ?>">
                                <input class="form-check-input" type="checkbox" id="klh_<?= (int) $op['id'] ?>" name="keluhan[]" value="<?= esc($op['label_opsi']) ?>">
                                <span class="form-check-label"><?= esc($op['label_opsi']) ?></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <input type="text" name="keluhan_lainnya" maxlength="250" class="form-control form-control-sm mt-2" placeholder="Keluhan lainnya jika ada (opsional)...">
                <div class="form-text">Pilih semua keluhan yang dialami anak.</div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-4">
                    <label class="form-label small fw-semibold">Lama Keluhan (Hari) <span class="text-danger">*</span></label>
                    <input type="number" min="1" max="60" name="lama_keluhan_hari" class="form-control form-control-sm" value="1" required>
                    <div class="form-text">Maks. 60 hari.</div>
                </div>
                <div class="col-sm-8">
                    <label class="form-label small fw-semibold">Obat dari Apotek / Dokter <span class="text-danger">*</span></label>
                    <input type="text" name="obat_kimia" minlength="2" maxlength="500" class="form-control form-control-sm" placeholder="Contoh: Parasetamol sirup 3x5 ml" required>
                    <div class="form-text">Tulis nama &amp; dosis, atau isi "Tidak ada".</div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Alat Takar Obat Cair <span class="text-danger">*</span></label>
                    <select name="alat_takar" class="form-select form-select-sm" required>
                        <?php foreach (($opsiForm['alat_takar'] ?? []) as $op): ?>
                            <option value="<?= esc($op['label_opsi']) ?>"><?= esc($op['label_opsi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Penggunaan Antibiotik <span class="text-danger">*</span></label>
                    <select name="status_antibiotik" class="form-select form-select-sm" required>
                        <?php foreach (($opsiForm['antibiotik'] ?? []) as $op): ?>
                            <option value="<?= esc($op['label_opsi']) ?>"><?= esc($op['label_opsi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="p-3 rounded bg-light border mb-3">
                <label class="form-label small fw-semibold text-dark mb-2">Perawatan Tradisional — Luar Tubuh <span class="text-muted fw-normal">(Opsional)</span></label>
                <div class="row g-2">
                    <?php foreach (($opsiForm['etnomedisin'] ?? []) as $op): ?>
                        <div class="col-sm-6">
                            <label class="kot-choice-item" for="etn_<?= (int) $op['id'] ?>">
                                <input class="form-check-input" type="checkbox" id="etn_<?= (int) $op['id'] ?>" name="etnomedisin[]" value="<?= esc($op['label_opsi']) ?>">
                                <span class="form-check-label"><?= esc($op['label_opsi']) ?></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <input type="text" name="etnomedisin_lainnya" maxlength="250" class="form-control form-control-sm mt-2" placeholder="Perawatan tradisional lainnya (opsional)...">
            </div>

            <div class="p-3 rounded bg-light border mb-3">
                <label class="form-label small fw-semibold text-dark mb-2">Herbal / Bahan Alami — Diminum <span class="text-muted fw-normal">(Opsional)</span></label>
                <div class="row g-2">
                    <?php foreach (($opsiForm['herbal'] ?? []) as $op): ?>
                        <div class="col-sm-6">
                            <label class="kot-choice-item" for="hrb_<?= (int) $op['id'] ?>">
                                <input class="form-check-input" type="checkbox" id="hrb_<?= (int) $op['id'] ?>" name="herbal[]" value="<?= esc($op['label_opsi']) ?>">
                                <span class="form-check-label"><?= esc($op['label_opsi']) ?></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <input type="text" name="herbal_lainnya" maxlength="250" class="form-control form-control-sm mt-2" placeholder="Nama produk/ramuan herbal &amp; takaran (opsional)...">
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Pengecekan Cek KLIK &amp; BPOM</label>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach (($opsiForm['cek_klik'] ?? []) as $op): ?>
                            <label class="kot-choice-item" for="klik_<?= (int) $op['id'] ?>">
                                <input class="form-check-input" type="checkbox" id="klik_<?= (int) $op['id'] ?>" name="cek_klik[]" value="<?= esc($op['label_opsi']) ?>">
                                <span class="form-check-label"><?= esc($op['label_opsi']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Perawatan Pendukung di Rumah</label>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach (($opsiForm['non_obat'] ?? []) as $op): ?>
                            <label class="kot-choice-item" for="non_<?= (int) $op['id'] ?>">
                                <input class="form-check-input" type="checkbox" id="non_<?= (int) $op['id'] ?>" name="perawatan_non_obat[]" value="<?= esc($op['label_opsi']) ?>">
                                <span class="form-check-label"><?= esc($op['label_opsi']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div>
                <label class="form-label small fw-semibold">Konsultasi ke Apoteker (WhatsApp)</label>
                <select name="target_apoteker" class="form-select form-select-sm">
                    <?php foreach ($apotekerList as $ap): ?>
                        <option value="<?= esc($ap['kode']) ?>"><?= esc($ap['peran']) ?> — <?= esc($ap['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="card-footer">
            <div class="row g-2">
                <div class="col-sm-6">
                    <button type="submit" class="btn btn-light border btn-sm w-100" id="btnSimpanSaja">
                        Simpan Catatan Saja
                    </button>
                </div>
                <div class="col-sm-6">
                    <button type="button" class="btn btn-success btn-sm w-100" id="btnSimpanWa">
                        <i class="bi bi-whatsapp me-1"></i> Simpan &amp; Tanya Apoteker
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
