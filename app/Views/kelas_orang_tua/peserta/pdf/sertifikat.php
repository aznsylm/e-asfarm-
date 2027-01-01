<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 18mm; }
  body { font-family: 'Times New Roman', Times, serif; color: #000000; margin: 0; }
  .frame { border: 5px double #000000; padding: 26px 36px; text-align: center; background: #ffffff; }
  .brand { font-size: 13pt; font-weight: bold; letter-spacing: 1.5px; color: #000000; text-transform: uppercase; }
  .subbrand { font-size: 10pt; color: #000000; margin-top: 4px; }
  .title { font-size: 26pt; font-weight: bold; color: #000000; margin: 16px 0 4px; letter-spacing: 1px; }
  .nomor { font-size: 10.5pt; color: #000000; margin-bottom: 16px; }
  .label { font-size: 11.5pt; color: #000000; margin: 6px 0; }
  .nama { font-size: 22pt; font-weight: bold; color: #000000; border-bottom: 1.5px solid #000000; display: inline-block; padding: 4px 28px; margin: 8px 0 14px; }
  .desc { font-size: 11.5pt; line-height: 1.6; max-width: 640px; margin: 0 auto 18px; color: #000000; }
  .stats { width: 100%; max-width: 540px; margin: 0 auto 22px; border-collapse: collapse; }
  .stats td { border: 1px solid #000000; padding: 7px 12px; font-size: 10.5pt; background: #ffffff; color: #000000; }
  .footer { width: 100%; margin-top: 16px; border-collapse: collapse; }
  .footer td { vertical-align: bottom; font-size: 10.5pt; color: #000000; }
  .sign-line { border-top: 1px solid #000000; width: 240px; margin: 44px auto 6px; }
  .verify { font-size: 9pt; color: #000000; text-align: left; }
</style>
</head>
<body>
  <div class="frame">
    <div class="brand">E-ASFARM &bull; FKIK UNIVERSITAS ALMA ATA</div>
    <div class="subbrand">Program Pendampingan Swamedikasi Rasional Anak &amp; Pencegahan Stunting</div>

    <div class="title">SERTIFIKAT KELULUSAN</div>
    <div class="nomor">Nomor: <?= esc($sertifikat['nomor_sertifikat']) ?></div>

    <div class="label">Diberikan dengan hormat kepada:</div>
    <div class="nama"><?= esc($ortu['nama_ortu']) ?></div>

    <div class="desc">
      Telah menyelesaikan seluruh rangkaian pembelajaran <strong>Kelas Orang Tua (<?= (int) $sertifikat['total_modul_selesai'] ?> Modul Mingguan)</strong>
      mengenai swamedikasi rasional obat kimia, praktik etnomedisin aman, prinsip Cek KLIK BPOM, serta pemantauan tumbuh kembang anak<?php if ($anak): ?> untuk pendampingan <strong><?= esc($anak['nama_anak']) ?></strong><?php endif; ?>.
    </div>

    <table class="stats">
      <tr>
        <td><strong>Total Modul Selesai</strong><br><?= (int) $sertifikat['total_modul_selesai'] ?> Modul</td>
        <td><strong>Rata-rata Skor Mini Quiz</strong><br><?= number_format((float) $sertifikat['rata_rata_skor'], 1) ?>%</td>
        <td><strong>Tanggal Kelulusan</strong><br><?= date('d F Y', strtotime($sertifikat['diterbitkan_pada'])) ?></td>
      </tr>
    </table>

    <table class="footer">
      <tr>
        <td style="width: 55%;" class="verify">
          <strong>Verifikasi Keaslian Sertifikat:</strong><br>
          Kode: <?= esc($sertifikat['kode_verifikasi']) ?><br>
          URL: <?= esc($urlVerifikasi) ?>
        </td>
        <td style="width: 45%; text-align: center;">
          Yogyakarta, <?= date('d M Y', strtotime($sertifikat['diterbitkan_pada'])) ?>
          <div class="sign-line"></div>
          <strong><?= esc($penandatangan) ?></strong><br>
          <span style="font-size: 9.5pt;"><?= esc($jabatan) ?></span>
        </td>
      </tr>
    </table>
  </div>
</body>
</html>
