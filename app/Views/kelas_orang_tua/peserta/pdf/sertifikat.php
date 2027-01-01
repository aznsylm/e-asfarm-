<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 14mm 16mm; }
  body {
    font-family: 'Times New Roman', Times, serif;
    color: #000000;
    margin: 0;
    padding: 0;
    font-size: 10.5pt;
  }

  /* ==================== HALAMAN 1: SERTIFIKAT RESMI ==================== */
  .cert-outer {
    border: 3px solid #000000;
    padding: 5px;
    background: #ffffff;
  }
  .cert-inner {
    border: 1px solid #000000;
    padding: 20px 34px 18px;
    text-align: center;
  }
  .inst-top {
    font-size: 11.5pt;
    font-weight: bold;
    letter-spacing: 1.2px;
    text-transform: uppercase;
  }
  .inst-sub {
    font-size: 9.5pt;
    margin-top: 3px;
  }
  .divider {
    border: 0;
    border-top: 1.5px solid #000000;
    margin: 10px auto 14px;
    width: 78%;
  }
  .cert-title {
    font-size: 25pt;
    font-weight: bold;
    letter-spacing: 2.5px;
    margin: 0;
  }
  .cert-subtitle {
    font-size: 10.5pt;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-top: 2px;
  }
  .cert-nomor {
    font-size: 10.5pt;
    margin: 8px 0 14px;
  }
  .cert-label {
    font-size: 11pt;
    margin: 0 0 6px;
  }
  .cert-nama {
    font-size: 21pt;
    font-weight: bold;
    border-bottom: 1.5px solid #000000;
    display: inline-block;
    padding: 2px 32px 4px;
    margin: 0 0 12px;
  }
  .cert-desc {
    font-size: 11pt;
    line-height: 1.55;
    max-width: 680px;
    margin: 0 auto 16px;
  }
  .stats-table {
    width: 84%;
    margin: 0 auto 18px;
    border-collapse: collapse;
  }
  .stats-table td {
    border: 1px solid #000000;
    padding: 6px 10px;
    font-size: 9.8pt;
    width: 33.33%;
    text-align: center;
  }
  .footer-table {
    width: 100%;
    margin-top: 10px;
    border-collapse: collapse;
  }
  .footer-table td {
    vertical-align: bottom;
    font-size: 10pt;
  }
  .verify-box {
    text-align: left;
    font-size: 8.8pt;
    line-height: 1.45;
  }
  .sign-box {
    text-align: center;
  }
  .sign-line {
    border-top: 1px solid #000000;
    width: 230px;
    margin: 42px auto 5px;
  }

  /* ==================== HALAMAN 2: TRANSKRIP KURIKULUM ==================== */
  .page-break {
    page-break-before: always;
  }
  .trans-header {
    text-align: center;
    border-bottom: 2px solid #000000;
    padding-bottom: 8px;
    margin-bottom: 10px;
  }
  .trans-title {
    font-size: 13.5pt;
    font-weight: bold;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    margin: 0;
  }
  .trans-sub {
    font-size: 9.5pt;
    margin-top: 3px;
  }
  .meta-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 10px;
    font-size: 9.5pt;
  }
  .meta-table td {
    padding: 2px 6px;
    vertical-align: top;
  }
  .curr-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 8.8pt;
    margin-bottom: 10px;
  }
  .curr-table th,
  .curr-table td {
    border: 1px solid #000000;
    padding: 4px 6px;
  }
  .curr-table th {
    background: #f2f2f2;
    font-weight: bold;
    text-align: center;
  }
  .text-center { text-align: center; }
  .text-right { text-align: right; }
  .fw-bold { font-weight: bold; }
  .trans-footer {
    width: 100%;
    border-collapse: collapse;
    margin-top: 6px;
    font-size: 8.8pt;
  }
  .trans-footer td {
    vertical-align: top;
  }
  .valid-note {
    border: 1px solid #000000;
    padding: 6px 8px;
    line-height: 1.4;
  }
</style>
</head>
<body>
<?php
$totalModul   = (int) ($sertifikat['total_modul_selesai'] ?? 12);
$rataSkor     = (float) ($sertifikat['rata_rata_skor'] ?? 0);
$predikatText = $predikat ?? ($rataSkor >= 90 ? 'Sangat Baik' : ($rataSkor >= 80 ? 'Baik' : 'Cukup Baik'));
$tglId        = $tanggalTerbitId ?? date('d/m/Y', strtotime((string) ($sertifikat['diterbitkan_pada'] ?? 'now')));
$daftarModul  = $ringkasan['daftar_modul'] ?? [];
$padukuhanStr = $namaPadukuhan ?? '-';
?>

<!-- ==================== HALAMAN 1: SERTIFIKAT KELULUSAN ==================== -->
<div class="cert-outer">
  <div class="cert-inner">
    <div class="inst-top">PROGRAM PENDAMPINGAN KESEHATAN KELUARGA E-ASFARM</div>
    <div class="inst-sub">Fakultas Ilmu-Ilmu Kesehatan (FKIK) Universitas Alma Ata Yogyakarta</div>
    <hr class="divider">

    <div class="cert-title">SERTIFIKAT KELULUSAN</div>
    <div class="cert-subtitle">Kelas Orang Tua &mdash; Swamedikasi Rasional Anak &amp; Pencegahan Stunting</div>
    <div class="cert-nomor">Nomor: <strong><?= esc($sertifikat['nomor_sertifikat']) ?></strong></div>

    <div class="cert-label">Diberikan dengan hormat kepada:</div>
    <div class="cert-nama"><?= esc($ortu['nama_ortu']) ?></div>

    <div class="cert-desc">
      Telah mengikuti dan menyelesaikan seluruh rangkaian pembelajaran <strong>Kelas Orang Tua (<?= $totalModul ?> Modul Mingguan / <?= $totalModul ?> Jam Pelajaran)</strong>
      yang mencakup edukasi swamedikasi rasional obat kimia, pemanfaatan etnomedisin yang aman, prinsip Cek KLIK BPOM, serta pemantauan tumbuh kembang anak<?php if (! empty($anak['nama_anak'])): ?> untuk pendampingan <strong><?= esc($anak['nama_anak']) ?></strong><?php endif; ?>.
    </div>

    <table class="stats-table">
      <tr>
        <td><strong>Beban Belajar</strong><br><?= $totalModul ?> Modul / <?= $totalModul ?> JP</td>
        <td><strong>Capaian &amp; Predikat</strong><br><?= number_format($rataSkor, 1, ',', '.') ?>% (<?= esc($predikatText) ?>)</td>
        <td><strong>Tanggal Kelulusan</strong><br><?= esc($tglId) ?></td>
      </tr>
    </table>

    <table class="footer-table">
      <tr>
        <td style="width: 56%;" class="verify-box">
          <strong>Validasi Keaslian Sertifikat Elektronik:</strong><br>
          Kode Verifikasi: <?= esc($sertifikat['kode_verifikasi']) ?><br>
          Tautan Validasi: <?= esc($urlVerifikasi) ?><br>
          <em>Transkrip kurikulum &amp; capaian tercantum pada halaman 2.</em>
        </td>
        <td style="width: 44%;" class="sign-box">
          Yogyakarta, <?= esc($tglId) ?>
          <div class="sign-line"></div>
          <strong><?= esc($penandatangan) ?></strong><br>
          <span style="font-size: 9pt;"><?= esc($jabatan) ?></span>
        </td>
      </tr>
    </table>
  </div>
</div>

<!-- ==================== HALAMAN 2: TRANSKRIP KURIKULUM RESMI ==================== -->
<div class="page-break">
  <div class="trans-header">
    <div class="trans-title">TRANSKRIP KURIKULUM &amp; REKAP CAPAIAN PEMBELAJARAN</div>
    <div class="trans-sub">Lampiran Resmi Sertifikat Nomor: <strong><?= esc($sertifikat['nomor_sertifikat']) ?></strong> &bull; Program Kelas Orang Tua E-Asfarm</div>
  </div>

  <table class="meta-table">
    <tr>
      <td style="width: 17%;">Nama Peserta</td>
      <td style="width: 35%;">: <strong><?= esc($ortu['nama_ortu']) ?></strong></td>
      <td style="width: 18%;">Tanggal Terbit</td>
      <td style="width: 30%;">: <?= esc($tglId) ?></td>
    </tr>
    <tr>
      <td>Nama Anak</td>
      <td>: <?= ! empty($anak['nama_anak']) ? esc($anak['nama_anak']) : '-' ?></td>
      <td>Total Beban Belajar</td>
      <td>: <?= $totalModul ?> Modul Mingguan (<?= $totalModul ?> Jam Pelajaran)</td>
    </tr>
    <tr>
      <td>Wilayah Padukuhan</td>
      <td>: <?= esc($padukuhanStr) ?></td>
      <td>Predikat Kelulusan</td>
      <td>: <strong><?= esc($predikatText) ?> (Rata-rata <?= number_format($rataSkor, 1, ',', '.') ?>%)</strong></td>
    </tr>
  </table>

  <table class="curr-table">
    <thead>
      <tr>
        <th style="width: 8%;">Pekan</th>
        <th style="width: 24%;">Tahap Pendampingan</th>
        <th style="width: 40%;">Topik Modul Pembelajaran</th>
        <th style="width: 8%;">Beban</th>
        <th style="width: 10%;">Status</th>
        <th style="width: 10%;">Nilai Kuis</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $modulLulusList = array_values(array_filter($daftarModul, static fn ($m) => ! empty($m['kuis_lulus'])));
      ?>
      <?php if (! empty($modulLulusList)): ?>
        <?php foreach ($modulLulusList as $m): ?>
          <tr>
            <td class="text-center">Minggu <?= (int) $m['nomor_minggu'] ?></td>
            <td><?= esc($m['nama_tahap']) ?></td>
            <td><?= esc($m['judul_bacaan']) ?></td>
            <td class="text-center">1 JP</td>
            <td class="text-center">Lulus</td>
            <td class="text-center"><?= $m['skor_terbaik'] !== null ? number_format((float) $m['skor_terbaik'], 1, ',', '.') . '%' : '-' ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="6" class="text-center">Seluruh <?= $totalModul ?> modul mingguan Kelas Orang Tua telah diselesaikan dengan status Lulus.</td>
        </tr>
      <?php endif; ?>
      <tr class="fw-bold">
        <td colspan="3" class="text-right">TOTAL BEBAN BELAJAR &amp; RATA-RATA CAPAIAN</td>
        <td class="text-center"><?= $totalModul ?> JP</td>
        <td class="text-center">Lulus</td>
        <td class="text-center"><?= number_format($rataSkor, 1, ',', '.') ?>%</td>
      </tr>
    </tbody>
  </table>

  <table class="trans-footer">
    <tr>
      <td style="width: 62%; padding-right: 12px;">
        <div class="valid-note">
          <strong>Keterangan Validasi &amp; Standar Kelulusan:</strong><br>
          1. Setiap modul mingguan setara 1 Jam Pelajaran (JP) terdiri atas bahan bacaan, poster edukasi, video pendampingan, dan evaluasi Mini Quiz.<br>
          2. Kelulusan ditetapkan setelah peserta menuntaskan seluruh <?= $totalModul ?> modul aktif dan memenuhi batas nilai kelulusan Mini Quiz pada setiap pekan.<br>
          3. Keabsahan sertifikat ini dapat diverifikasi secara daring pada <strong><?= esc($urlVerifikasi) ?></strong> dengan kode <strong><?= esc($sertifikat['kode_verifikasi']) ?></strong>.
        </div>
      </td>
      <td style="width: 38%; text-align: center;">
        Yogyakarta, <?= esc($tglId) ?><br>
        Penyelenggara Program,<br><br><br>
        <strong><?= esc($penandatangan) ?></strong><br>
        <span><?= esc($jabatan) ?></span>
      </td>
    </tr>
  </table>
</div>

</body>
</html>