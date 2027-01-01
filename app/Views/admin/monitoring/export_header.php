<!-- Header Formal Standar untuk Semua Export PDF E-Asfarm -->
<div style="text-align: center; margin-bottom: 16px; border-bottom: 2px solid #000000; padding-bottom: 10px; font-family: 'Times New Roman', Times, serif; color: #000000;">
    <h1 style="color: #000000; margin: 0; font-size: 15pt; font-weight: bold; letter-spacing: 0.5px;">SISTEM MONITORING KESEHATAN E-ASFARM</h1>
    <h2 style="color: #000000; margin: 4px 0 0; font-size: 12.5pt; font-weight: bold;"><?= esc($title) ?></h2>
    <?php if (isset($subtitle) && $subtitle !== ''): ?>
    <p style="color: #000000; margin: 4px 0 0; font-size: 10.5pt;"><?= esc($subtitle) ?></p>
    <?php endif; ?>
</div>

<table style="width: 100%; border-collapse: collapse; margin-bottom: 16px; font-family: 'Times New Roman', Times, serif; font-size: 10pt; color: #000000; border: 1px solid #000000;">
    <tr>
        <td style="width: 20%; font-weight: bold; padding: 5px 8px; border: 1px solid #000000;">Padukuhan</td>
        <td style="width: 30%; padding: 5px 8px; border: 1px solid #000000;"><?= esc($adminPadukuhan ?? '-') ?></td>
        <td style="width: 20%; font-weight: bold; padding: 5px 8px; border: 1px solid #000000;">Dicetak Oleh</td>
        <td style="width: 30%; padding: 5px 8px; border: 1px solid #000000;"><?= esc($adminName ?? session()->get('username')) ?></td>
    </tr>
    <tr>
        <td style="font-weight: bold; padding: 5px 8px; border: 1px solid #000000;">No. HP Admin</td>
        <td style="padding: 5px 8px; border: 1px solid #000000;"><?= esc($adminPhone ?? '-') ?></td>
        <td style="font-weight: bold; padding: 5px 8px; border: 1px solid #000000;">Tanggal Cetak</td>
        <td style="padding: 5px 8px; border: 1px solid #000000;"><?= date('d/m/Y H:i') ?> WIB</td>
    </tr>
</table>
