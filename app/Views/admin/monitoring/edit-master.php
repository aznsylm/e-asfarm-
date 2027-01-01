<?= $this->extend('layouts/adminlte_layout') ?>
<?= $this->section('content') ?>

<div class="mb-3">
    <a href="<?= base_url('admin/monitoring/riwayat/'.$monitoring['id']) ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

    <div class="row">
        <div class="col-12">
            <form method="POST" action="<?= base_url('admin/monitoring/update-master/'.$monitoring['id']) ?>">
                <?= csrf_field() ?>

                <!-- Identitas -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5>Data Identitas</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Ibu *</label>
                                <input type="text" name="nama_ibu" class="form-control" value="<?= esc($identitas['nama_ibu']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Suami *</label>
                                <input type="text" name="nama_suami" class="form-control" value="<?= esc($identitas['nama_suami']) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Usia Ibu (tahun) *</label>
                                <input type="number" name="usia_ibu" class="form-control" value="<?= esc($identitas['usia_ibu']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Usia Suami (tahun) *</label>
                                <input type="number" name="usia_suami" class="form-control" value="<?= esc($identitas['usia_suami']) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Alamat *</label>
                                <textarea name="alamat" class="form-control" rows="3" required><?= esc($identitas['alamat']) ?></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor Telepon *</label>
                                <input type="tel" name="nomor_telepon" class="form-control" value="<?= esc($identitas['nomor_telepon']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Usia Kehamilan (minggu) *</label>
                                <input type="number" name="usia_kehamilan" class="form-control" min="1" max="42" value="<?= esc($identitas['usia_kehamilan']) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Rencana Tanggal Persalinan *</label>
                                <input type="date" name="rencana_tanggal_persalinan" class="form-control" value="<?= esc($identitas['rencana_tanggal_persalinan']) ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Penyakit -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5>Riwayat Penyakit</h5>
                    </div>
                    <div class="card-body">
                        <?php 
                        $riwayat = json_decode($riwayatPenyakit['riwayat_penyakit'] ?? '[]', true);
                        $riwayat = is_array($riwayat) ? $riwayat : [];
                        ?>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="riwayat_penyakit[]" value="Jantung" id="r1" <?= in_array('Jantung', $riwayat, true) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="r1">Jantung</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="riwayat_penyakit[]" value="Hipertensi" id="r2" <?= in_array('Hipertensi', $riwayat, true) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="r2">Hipertensi</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="riwayat_penyakit[]" value="Diabetes" id="r3" <?= in_array('Diabetes', $riwayat, true) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="r3">Diabetes</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="riwayat_penyakit[]" value="Hiperkolesterol" id="r4" <?= in_array('Hiperkolesterol', $riwayat, true) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="r4">Hiperkolesterol</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="riwayat_penyakit[]" value="Asma" id="r5" <?= in_array('Asma', $riwayat, true) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="r5">Asma</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="tidak_ada_riwayat" value="1" id="tidakAda" <?= ($riwayatPenyakit['tidak_ada_riwayat'] ?? '0') == '1' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="tidakAda">Tidak ada riwayat penyakit</label>
                        </div>
                    </div>
                </div>

                <!-- Skrining -->
                <?php
                $tempatVal   = (string) ($skrining['tempat_persalinan'] ?? '');
                $penolongVal = (string) ($skrining['penolong_persalinan'] ?? '');
                $tempatOpts  = [
                    'Puskesmas atau Klinik Kesehatan',
                    'Rumah Sakit (RS) terdekat',
                    'Bidan Praktik Mandiri di Desa',
                    'Rumah Bersalin (RB) atau Klinik Bersalin',
                ];
                if ($tempatVal !== '' && ! in_array($tempatVal, $tempatOpts, true)) {
                    $tempatOpts[] = $tempatVal;
                }
                $penolongOpts = [
                    'Dokter Spesialis Kandungan',
                    'Bidan Bersertifikat',
                    'Dokter Umum yang bertugas di Puskesmas',
                    'Tenaga Kesehatan Terlatih',
                    'Dukun Beranak/Tradisional',
                ];
                if ($penolongVal !== '' && ! in_array($penolongVal, $penolongOpts, true)) {
                    $penolongOpts[] = $penolongVal;
                }
                ?>
                <div class="card mb-3">
                    <div class="card-header">
                        <h5>Skrining Rencana Persalinan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Persalinan *</label>
                                <select name="tempat_persalinan" class="form-control" required>
                                    <option value="">-- Pilih Tempat --</option>
                                    <?php foreach ($tempatOpts as $opt): ?>
                                        <option value="<?= esc($opt) ?>" <?= $tempatVal === $opt ? 'selected' : '' ?>><?= esc($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Penolong Persalinan *</label>
                                <select name="penolong_persalinan" class="form-control" required>
                                    <option value="">-- Pilih Penolong --</option>
                                    <?php foreach ($penolongOpts as $opt): ?>
                                        <option value="<?= esc($opt) ?>" <?= $penolongVal === $opt ? 'selected' : '' ?>><?= esc($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-right">
                    <a href="<?= base_url('admin/monitoring/riwayat/'.$monitoring['id']) ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
