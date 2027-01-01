<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 16mm 15mm; }
  body { font-family: 'Times New Roman', Times, serif; font-size: 10.5pt; color: #000000; margin: 0; line-height: 1.35; }
  .header { text-align: center; border-bottom: 2px solid #000000; padding-bottom: 10px; margin-bottom: 14px; }
  .header h1 { margin: 0; font-size: 14pt; font-weight: bold; color: #000000; }
  .header p { margin: 4px 0 0; font-size: 10pt; color: #000000; }
  .meta { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
  .meta td { padding: 5px 8px; border: 1px solid #000000; font-size: 10pt; }
  h2 { font-size: 11pt; color: #000000; margin: 14px 0 6px; border-bottom: 1.5px solid #000000; padding-bottom: 3px; text-transform: uppercase; }
  table.data { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
  table.data th { background: #f2f2f2; color: #000000; border: 1px solid #000000; text-align: left; padding: 5px 6px; font-size: 9.5pt; font-weight: bold; }
  table.data td { border: 1px solid #000000; padding: 5px 6px; font-size: 9.5pt; vertical-align: top; color: #000000; }
  .foot { margin-top: 18px; font-size: 9pt; color: #000000; border-top: 1px solid #000000; padding-top: 6px; text-align: center; }
</style>
</head>
<body>
  <div class="header">
    <h1>KARTU KONTROL TUMBUH KEMBANG &amp; SWAMEDIKASI ANAK — E-ASFARM</h1>
    <p>Program Kelas Orang Tua &bull; Dicetak pada <?= esc($tanggalCetak) ?> WIB</p>
  </div>

  <table class="meta">
    <tr>
      <td><strong>Nama Peserta (Orang Tua):</strong> <?= esc($ortu['nama_ortu']) ?></td>
      <td><strong>No. WhatsApp:</strong> <?= esc($ortu['no_wa']) ?></td>
    </tr>
    <tr>
      <td><strong>Nama Anak:</strong> <?= esc($anak['nama_anak']) ?> (<?= esc($anak['jenis_kelamin']) ?>)</td>
      <td><strong>Tanggal Lahir:</strong> <?= esc($anak['tanggal_lahir']) ?></td>
    </tr>
    <tr>
      <td colspan="2"><strong>Riwayat Alergi Obat / Herbal:</strong> <?= esc($anak['riwayat_alergi'] ?: 'Tidak ada') ?></td>
    </tr>
  </table>

  <h2>1. Riwayat Pemantauan Tumbuh Kembang Bulanan</h2>
  <table class="data">
    <thead>
      <tr>
        <th>Bulan</th>
        <th>Periode</th>
        <th>Tanggal Ukur</th>
        <th>Usia (Bln)</th>
        <th>BB (kg)</th>
        <th>TB (cm)</th>
        <th>LK (cm)</th>
        <th>Frekuensi ISPA</th>
        <th>Nafsu Makan</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($riwayatTkb)): ?>
        <tr><td colspan="9" style="text-align:center;">Belum ada catatan tumbuh kembang.</td></tr>
      <?php else: ?>
        <?php foreach ($riwayatTkb as $t): ?>
          <tr>
            <td><?= esc($t['bulan_pencatatan']) ?></td>
            <td><?= esc($t['periode_pencatatan']) ?></td>
            <td><?= esc($t['tanggal_pengukuran']) ?></td>
            <td><?= (int) $t['usia_saat_ukur_bulan'] ?></td>
            <td><?= esc($t['berat_badan_kg']) ?></td>
            <td><?= esc($t['tinggi_badan_cm']) ?></td>
            <td><?= esc($t['lingkar_kepala_cm'] ?? '-') ?></td>
            <td><?= esc($t['frekuensi_ispa']) ?></td>
            <td><?= esc($t['kondisi_nafsu_makan']) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <h2>2. Riwayat Swamedikasi, Praktik Etnomedisin &amp; Konsultasi Apoteker</h2>
  <table class="data">
    <thead>
      <tr>
        <th>Tanggal &amp; Jenis</th>
        <th>Keluhan (Lama)</th>
        <th>Obat Kimia &amp; Takar</th>
        <th>Antibiotik</th>
        <th>Etnomedisin &amp; Herbal</th>
        <th>Kirim WA</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($riwayatSwamedikasi)): ?>
        <tr><td colspan="6" style="text-align:center;">Belum ada catatan swamedikasi.</td></tr>
      <?php else: ?>
        <?php foreach ($riwayatSwamedikasi as $s): ?>
          <?php
            $keluhan = json_decode((string) $s['keluhan_json'], true) ?: [];
            if (! empty($s['keluhan_lainnya'])) {
                $keluhan[] = $s['keluhan_lainnya'];
            }
            $etno   = json_decode((string) $s['etnomedisin_json'], true) ?: [];
            $herbal = json_decode((string) $s['herbal_json'], true) ?: [];
          ?>
          <tr>
            <td><?= esc($s['tanggal_pencatatan']) ?><br><small><?= esc($s['jenis_pengisian']) ?></small></td>
            <td><?= esc(implode(', ', $keluhan)) ?> (<?= (int) $s['lama_keluhan_hari'] ?> hr)</td>
            <td><?= esc($s['obat_kimia']) ?><br><small>Takar: <?= esc($s['alat_takar']) ?></small></td>
            <td><?= esc($s['status_antibiotik']) ?></td>
            <td>
              <strong>Etno:</strong> <?= esc(implode(', ', $etno) ?: '-') ?> <?= ! empty($s['etnomedisin_lainnya']) ? '(' . esc($s['etnomedisin_lainnya']) . ')' : '' ?><br>
              <strong>Herbal:</strong> <?= esc(implode(', ', $herbal) ?: '-') ?> <?= ! empty($s['herbal_lainnya']) ? '(' . esc($s['herbal_lainnya']) . ')' : '' ?>
            </td>
            <td><?= ! empty($s['wa_dikirim_pada']) ? esc($s['wa_dikirim_pada']) : 'Belum' ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="foot">
    Catatan: Kartu kontrol ini adalah dokumen pendamping keluarga di rumah untuk dibawa ke Posyandu, Puskesmas, atau konsultasi Apoteker E-Asfarm.
  </div>
</body>
</html>
