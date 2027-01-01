<?php
$waAdminPhone = '6285839719974';
$waAdminText  = "Assalamualaikum / Halo Admin E-Asfarm,\n\n"
    . "Saya ingin menghubungi Admin terkait layanan dan informasi pada platform E-Asfarm.\n"
    . "Nama: \n"
    . "Keperluan / Pertanyaan: \n\n"
    . "Terima kasih atas bantuannya.";
$waAdminUrl   = 'https://wa.me/' . $waAdminPhone . '?text=' . rawurlencode($waAdminText);
?>

<!-- Floating WhatsApp Direct Admin Trigger -->
<a href="<?= esc($waAdminUrl) ?>"
   target="_blank"
   rel="noopener noreferrer"
   class="wa-fab"
   aria-label="Hubungi Admin E-Asfarm via WhatsApp">
  <span class="wa-fab-pulse" aria-hidden="true"></span>
  <i class="bi bi-whatsapp"></i>
  <span class="wa-fab-label">Hubungi Admin</span>
</a>

<!-- WhatsApp 4-Step Consultation Modal -->
<div class="wa-backdrop" id="waBackdrop" role="dialog" aria-modal="true" aria-labelledby="waModalTitle">
  <div class="wa-dialog">
    <div class="wa-dialog-head">
      <div>
        <h5 id="waModalTitle">Kirim Pawartos / Konsultasi</h5>
        <small class="text-muted">Akan diarahkan ke Bidan, Ahli Gizi, atau Apoteker</small>
      </div>
      <button type="button" class="btn-close" id="waCloseBtn" aria-label="Tutup"></button>
    </div>

    <div class="wa-dialog-body">
      <div class="wa-steps" aria-hidden="true">
        <span class="active" data-wa-bar="1"></span>
        <span data-wa-bar="2"></span>
        <span data-wa-bar="3"></span>
        <span data-wa-bar="4"></span>
      </div>

      <div id="waErrorBox" class="alert alert-danger py-2 px-3 small d-none" role="alert"></div>

      <form id="whatsappForm" novalidate>
        <!-- Step 1: Identitas -->
        <div class="wa-step-pane active" id="waStep1">
          <div class="mb-3">
            <label for="waFullName" class="form-label small fw-semibold">Asmanipun / Nama Lengkap</label>
            <input type="text" class="form-control" id="waFullName" placeholder="Nama Anda" required>
          </div>
          <div class="mb-3">
            <label for="waAge" class="form-label small fw-semibold">Yuswo / Usia (tahun)</label>
            <input type="number" class="form-control" id="waAge" min="1" max="120" placeholder="Contoh: 26" required>
          </div>
          <div class="mb-3">
            <label for="waGender" class="form-label small fw-semibold">Jinis Kelamin / Jenis Kelamin</label>
            <select class="form-select" id="waGender" required>
              <option value="">Pilih</option>
              <option value="Estri / Perempuan">Estri / Perempuan</option>
              <option value="Kakung / Laki-laki">Kakung / Laki-laki</option>
            </select>
          </div>
          <button type="button" class="btn-enamel w-100" data-wa-next="2">Lajengaken / Lanjut</button>
        </div>

        <!-- Step 2: Kategori -->
        <div class="wa-step-pane" id="waStep2">
          <div class="mb-3">
            <label for="waCategory" class="form-label small fw-semibold">Kategori Konsultasi</label>
            <select class="form-select" id="waCategory" required>
              <option value="">Pilih kategori</option>
              <option value="Lare / Balita / Anak">Lare / Balita / Anak</option>
              <option value="Ngandhut / Kehamilan">Ngandhut / Kehamilan</option>
              <option value="Nyusoni / Menyusui">Nyusoni / Menyusui</option>
              <option value="Enom / Remaja">Enom / Remaja</option>
            </select>
          </div>
          <div class="d-flex gap-2">
            <button type="button" class="btn-enamel-ghost flex-fill" data-wa-prev="1">Wangsul / Kembali</button>
            <button type="button" class="btn-enamel flex-fill" data-wa-next="3">Lajengaken / Lanjut</button>
          </div>
        </div>

        <!-- Step 3: Keluhan (otomatis difilter sesuai Step 2) -->
        <div class="wa-step-pane" id="waStep3">
          <label class="form-label small fw-semibold">Menopo ingkang diraosaken? / Pilih Keluhan</label>
          <div class="wa-chip-list mb-3">
            <?php
            $keluhanItems = [
              ['Pilek', 'Pilek / Flu'],
              ['Batuk', 'Watuk / Batuk'],
              ['Pusing', 'Mumet / Pusing'],
              ['Sariawan', 'Sariawan'],
              ['Diare', 'Mencret / Diare'],
              ['Sembelit', 'Bebelen / Sembelit'],
              ['Anak tidak mau makan', 'Lare mboten purun maem / Anak tidak mau makan'],
              ['Mual', 'Mual'],
              ['Muntah', 'Muntah'],
              ['Gatal', 'Gatelen / Gatal'],
              ['Demam', 'Benter / Demam'],
              ['Pusing kepala', 'Mumet ingkang dhagu / Pusing di kepala'],
              ['Anyang-anyangan', 'Anyang-anyangen / Sering kencing'],
              ['Jantung berdebar', 'Jantung berdebar'],
              ['Tekanan darah tinggi', 'Tensi dhuwur / Tekanan darah tinggi'],
              ['Lemas', 'Gringgingen / Lemas'],
              ['Kram', 'Kram'],
              ['Gerakan janin keras', 'Gerakan janin keras'],
              ['Mual muntah berat', 'Mual lan muntah abot / Mual muntah berat'],
              ['Tidak nafsu makan', 'Ora napsu maem / Tidak nafsu makan'],
              ['Flek darah', 'Metu rah / Flek darah'],
              ['Janin kurang gerak', 'Janin kurang gerak'],
              ['Persiapan persalinan', 'Arep nyiapke babaran / Persiapan persalinan'],
              ['Makan setelah melahirkan', 'Dhaharan bibar babaran / Makan setelah melahirkan'],
              ['Tinggi berat badan stabil', 'Dhuwure lan bobote ajeg / Tinggi & berat badan'],
              ['Makanan sehat', 'Dhaharan sehat / Makanan sehat'],
              ['Pola makan tidak teratur', 'Pola makan tidak teratur'],
              ['Dehidrasi', 'Dehidrasi'],
            ];
            foreach ($keluhanItems as $idx => [$val, $label]): ?>
              <label class="wa-chip" data-symptom-item="<?= esc($val) ?>">
                <input type="checkbox" name="keluhan" value="<?= esc($val) ?>">
                <span><?= esc($label) ?></span>
              </label>
            <?php endforeach; ?>
          </div>
          <div class="d-flex gap-2">
            <button type="button" class="btn-enamel-ghost flex-fill" data-wa-prev="2">Kembali</button>
            <button type="button" class="btn-enamel flex-fill" data-wa-next="4">Lanjut</button>
          </div>
        </div>

        <!-- Step 4: Kebutuhan & Pesan -->
        <div class="wa-step-pane" id="waStep4">
          <label class="form-label small fw-semibold">Pilih Kabutuhan / Kebutuhan Konsultasi</label>
          <div class="wa-chip-list mb-3">
            <?php
            $kebutuhanItems = [
              ['Obat habis', 'Obate entek / Obat habis'],
              ['Dosis obat', 'Takon dosis obat / Dosis obat'],
              ['Anak susah minum obat', 'Lare angel ngombe obat / Anak susah minum obat'],
              ['Fungsi obat', 'Fungsi obat'],
              ['Efek samping obat', 'Efek samping obat'],
              ['Obat tidak cocok', 'Obat ora cocok / Obat tidak cocok'],
              ['Beli obat bingung', 'Pengin tuku obat nanging bingung'],
              ['Obat untuk ibu menyusui', 'Obat untuk ibu menyusui'],
              ['Susu formula', 'Susu formula'],
              ['Cara menyimpan ASI', 'Nyimpen ASI / Cara menyimpan ASI'],
              ['Makanan untuk ASI', 'Panganan kanggo nambah ASI / Makanan untuk ASI'],
            ];
            foreach ($kebutuhanItems as [$val, $label]): ?>
              <label class="wa-chip">
                <input type="checkbox" name="kebutuhan" value="<?= esc($val) ?>">
                <span><?= esc($label) ?></span>
              </label>
            <?php endforeach; ?>
          </div>

          <div class="mb-3">
            <label for="waAdditional" class="form-label small fw-semibold">Pesen Tambahan / Pesan Tambahan (opsional)</label>
            <textarea class="form-control" id="waAdditional" rows="2" maxlength="500" placeholder="Tulis keterangan tambahan..."></textarea>
          </div>

          <div class="d-flex gap-2">
            <button type="button" class="btn-enamel-ghost flex-fill" data-wa-prev="3">Kembali</button>
            <button type="submit" class="btn-enamel flex-fill">Siapkan Pesan</button>
          </div>
        </div>
      </form>

      <!-- Summary Screen (Mobile Popup-Blocker Safe) -->
      <div id="waSummaryPane" class="d-none text-center py-2">
        <div class="mb-3">
          <span class="tag-pill"><i class="bi bi-check-circle-fill"></i> Pesan Siap Dikirim</span>
        </div>
        <p class="small text-muted mb-1">Konsultasi Anda diarahkan ke:</p>
        <h6 id="waExpertName" class="fw-bold mb-3"></h6>
        <p class="small text-muted mb-4">Klik tombol di bawah untuk membuka WhatsApp, lalu tekan kirim. Balasan maksimal 1×24 jam.</p>
        <a id="waDirectLink" href="#" target="_blank" rel="noopener noreferrer" class="btn-enamel w-100 mb-2">
          <i class="bi bi-whatsapp"></i> Buka WhatsApp Sekarang
        </a>
        <button type="button" id="waResetBtn" class="btn-enamel-ghost w-100 btn-enamel-sm">Isi Ulang Formulir</button>
      </div>
    </div>
  </div>
</div>
