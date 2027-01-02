<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 15mm 14mm; }
  body { font-family: 'Times New Roman', Times, serif; font-size: 10pt; color: #000000; margin: 0; line-height: 1.38; }
  .header { text-align: center; border-bottom: 2px solid #000000; padding-bottom: 8px; margin-bottom: 12px; }
  .header .org { font-size: 9.5pt; letter-spacing: 0.4px; margin-bottom: 2px; text-transform: uppercase; }
  .header h1 { margin: 0; font-size: 13.5pt; font-weight: bold; }
  .header p { margin: 3px 0 0; font-size: 9.5pt; }
  .meta { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
  .meta td { padding: 4px 7px; border: 1px solid #000000; font-size: 9.5pt; vertical-align: top; }
  .meta .lbl { font-weight: bold; width: 22%; background: #f4f4f4; }
  .summary-row { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
  .summary-row td { border: 1px solid #000000; padding: 5px 8px; font-size: 9.5pt; text-align: center; background: #fafafa; }
  h2 { font-size: 10.5pt; margin: 12px 0 6px; border-bottom: 1px solid #000000; padding-bottom: 3px; text-transform: uppercase; }
  table.data { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
  table.data th { background: #efefef; border: 1px solid #000000; text-align: left; padding: 4px 5px; font-size: 9pt; font-weight: bold; }
  table.data td { border: 1px solid #000000; padding: 4px 5px; font-size: 9pt; vertical-align: top; }
  .sign-box { width: 100%; border-collapse: collapse; margin-top: 14px; }
  .sign-box td { width: 50%; border: 1px solid #000000; padding: 8px 10px; font-size: 9pt; vertical-align: top; height: 64px; }
  .foot { margin-top: 12px; font-size: 8.5pt; border-top: 1px solid #000000; padding-top: 5px; text-align: center; }
</style>
</head>
<body>
  <?php
    $tglLahirFmt = ! empty($anak['tanggal_lahir']) ? date('d/m/Y', strtotime((string) $anak['tanggal_lahir'])) : '-';
    $usiaLabel   = $usiaBulan !== null ? ((int) $usiaBulan . ' bulan') : '-';
    $tkbTerakhir = ! empty($riwayatTkb) ? $riwayatTkb[0] : null;
  ?>
  <div class="header">
    <div class="org">Program Kelas Orang Tua E-Asfarm &bull; FKIK Universitas Alma Ata</div>
    <h1>KARTU KONTROL TUMBUH KEMBANG &amp; OBAT ANAK</h1>
    <p>Dokumen Pendamping Keluarga &bull; Dicetak pada <?= esc($tanggalCetak) ?> WIB</p>
  </div>

  <table class="meta">
    <tr>
      <td class="lbl">Nama Orang Tua</td>
      <td><?= esc($ortu['nama_ortu']) ?></td>
      <td class="lbl">No. WhatsApp</td>
      <td><?= esc($ortu['no_wa']) ?></td>
    </tr>
    <tr>
      <td class="lbl">Nama Anak</td>
      <td><?= esc($anak['nama_anak']) ?> (<?= esc($anak['jenis_kelamin']) ?>)</td>
      <td class="lbl">Tgl Lahir / Usia</td>
      <td><?= esc($tglLahirFmt) ?> (<?= esc($usiaLabel) ?>)</td>
    </tr>
    <tr>
      <td class="lbl">Padukuhan</td>
      <td><?= esc($padukuhanNama ?: 'Belum dipilih') ?></td>
      <td class="lbl">Riwayat Alergi</td>
      <td><?= esc($anak['riwayat_alergi'] ?: 'Tidak ada') ?></td>
    </tr>
  </table>

  <table class="summary-row">
    <tr>
      <td><strong>Total Catatan Tumbuh Kembang:</strong> <?= count($riwayatTkb) ?> kali</td>
      <td><strong>BB / TB Terakhir:</strong> <?= $tkbTerakhir ? (esc($tkbTerakhir['berat_badan_kg']) . ' kg / ' . esc($tkbTerakhir['tinggi_badan_cm']) . ' cm') : '-' ?></td>
      <td><strong>Total Catatan Obat &amp; Herbal:</strong> <?= count($riwayatSwamedikasi) ?> kali</td>
    </tr>
  </table>

  <h2>1. Riwayat Tumbuh Kembang Bulanan</h2>
  <table class="data">
    <thead>
      <tr>
        <th>Bulan</th>
        <th>Tanggal Ukur</th>
        <th>Usia</th>
        <th>BB (kg)</th>
        <th>TB (cm)</th>
        <th>LK (cm)</th>
        <th>Batuk Pilek</th>
        <th>Nafsu Makan</th>
        <th>Catatan</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($riwayatTkb)): ?>
        <tr><td colspan="9" style="text-align:center;">Belum ada catatan tumbuh kembang.</td></tr>
      <?php else: ?>
        <?php foreach ($riwayatTkb as $t): ?>
          <tr>
            <td><?= esc($t['bulan_pencatatan']) ?></td>
            <td><?= esc(date('d/m/Y', strtotime((string) $t['tanggal_pengukuran']))) ?></td>
            <td><?= (int) $t['usia_saat_ukur_bulan'] ?> bln</td>
            <td><?= esc($t['berat_badan_kg']) ?></td>
            <td><?= esc($t['tinggi_badan_cm']) ?></td>
            <td><?= esc($t['lingkar_kepala_cm'] ?? '-') ?></td>
            <td><?= esc($t['frekuensi_ispa']) ?></td>
            <td><?= esc($t['kondisi_nafsu_makan']) ?></td>
            <td><?= esc($t['catatan_tambahan'] ?: '-') ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <h2>2. Riwayat Obat, Herbal &amp; Konsultasi Apoteker</h2>
  <table class="data">
    <thead>
      <tr>
        <th>Tanggal &amp; Jenis</th>
        <th>Keluhan (Lama)</th>
        <th>Obat &amp; Alat Takar</th>
        <th>Antibiotik</th>
        <th>Tradisional &amp; Herbal</th>
        <th>Cek KLIK / Non-Obat</th>
        <th>Status WA</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($riwayatSwamedikasi)): ?>
        <tr><td colspan="7" style="text-align:center;">Belum ada catatan obat &amp; herbal di rumah.</td></tr>
      <?php else: ?>
        <?php foreach ($riwayatSwamedikasi as $s): ?>
          <?php
            $keluhan = json_decode((string) $s['keluhan_json'], true) ?: [];
            if (! empty($s['keluhan_lainnya'])) {
                $keluhan[] = $s['keluhan_lainnya'];
            }
            $etno   = json_decode((string) $s['etnomedisin_json'], true) ?: [];
            if (! empty($s['etnomedisin_lainnya'])) {
                $etno[] = $s['etnomedisin_lainnya'];
            }
            $herbal = json_decode((string) $s['herbal_json'], true) ?: [];
            if (! empty($s['herbal_lainnya'])) {
                $herbal[] = $s['herbal_lainnya'];
            }
            $klik = json_decode((string) ($s['cek_klik_json'] ?? '[]'), true) ?: [];
            $non  = json_decode((string) ($s['perawatan_non_obat_json'] ?? '[]'), true) ?: [];
          ?>
          <tr>
            <td><?= esc(date('d/m/Y', strtotime((string) $s['tanggal_pencatatan']))) ?><br><small><?= esc($s['jenis_pengisian']) ?></small></td>
            <td><?= esc(implode(', ', $keluhan)) ?> (<?= (int) $s['lama_keluhan_hari'] ?> hari)</td>
            <td><?= esc($s['obat_kimia']) ?><br><small>Takar: <?= esc($s['alat_takar']) ?></small></td>
            <td><?= esc($s['status_antibiotik']) ?></td>
            <td>
              <strong>Luar:</strong> <?= esc(implode(', ', $etno) ?: '-') ?><br>
              <strong>Minum:</strong> <?= esc(implode(', ', $herbal) ?: '-') ?>
            </td>
            <td>
              <strong>KLIK:</strong> <?= esc(implode(', ', $klik) ?: '-') ?><br>
              <strong>Rumah:</strong> <?= esc(implode(', ', $non) ?: '-') ?>
            </td>
            <td><?= ! empty($s['wa_dikirim_pada']) ? esc(date('d/m/Y H:i', strtotime((string) $s['wa_dikirim_pada']))) : 'Belum' ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <table class="sign-box">
    <tr>
      <td><strong>Catatan / Paraf Kader Posyandu / Puskesmas:</strong></td>
      <td><strong>Catatan / Paraf Apoteker E-Asfarm:</strong></td>
    </tr>
  </table>

  <div class="foot">
    Kartu kontrol ini merupakan dokumen pendamping keluarga di rumah untuk dibawa ke Posyandu, Puskesmas, atau saat konsultasi Apoteker E-Asfarm.
  </div>
</body>
</html>
