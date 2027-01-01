<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Detail Monitoring</title>
    <style>
        @page { margin: 18mm 15mm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 10.5pt; color: #000000; margin: 0; line-height: 1.35; }
        h2 { color: #000000; border-bottom: 1.5px solid #000000; padding-bottom: 4px; margin-top: 18px; margin-bottom: 8px; font-size: 11.5pt; font-weight: bold; }
        h3 { color: #000000; font-size: 10.5pt; margin-top: 12px; margin-bottom: 6px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; margin-bottom: 14px; }
        th { background-color: #f2f2f2; color: #000000; border: 1px solid #000000; padding: 6px 7px; text-align: left; font-size: 9.5pt; font-weight: bold; }
        td { padding: 5px 7px; border: 1px solid #000000; font-size: 9.5pt; color: #000000; vertical-align: top; }
        .info-table td { border: 1px solid #000000; }
        .kunjungan-box { border: 1px solid #000000; padding: 8px 10px; margin-bottom: 10px; page-break-inside: avoid; }
        .footer { margin-top: 20px; font-size: 9pt; color: #000000; border-top: 1px solid #000000; padding-top: 8px; text-align: center; }
    </style>
</head>
<body>
    <?php if($tab === 'ibu-hamil'): ?>
        <?php 
        $title = 'LAPORAN DETAIL MONITORING IBU HAMIL';
        $subtitle = esc($identitas['nama_ibu'] ?? '-');
        echo view('admin/monitoring/export_header', compact('title', 'subtitle', 'adminPadukuhan', 'adminName', 'adminPhone'));
        ?>
        <h2>DATA IDENTITAS</h2>
        <table class="info-table">
            <tr>
                <td width="25%"><strong>Nama Ibu</strong></td>
                <td width="25%"><?= esc($identitas['nama_ibu'] ?? '-') ?></td>
                <td width="25%"><strong>Nama Suami</strong></td>
                <td width="25%"><?= esc($identitas['nama_suami'] ?? '-') ?></td>
            </tr>
            <tr>
                <td><strong>Usia Ibu</strong></td>
                <td><?= esc($identitas['usia_ibu'] ?? '-') ?> tahun</td>
                <td><strong>Usia Suami</strong></td>
                <td><?= esc($identitas['usia_suami'] ?? '-') ?> tahun</td>
            </tr>
            <tr>
                <td><strong>Usia Kehamilan</strong></td>
                <td><?= esc($identitas['usia_kehamilan'] ?? '-') ?> minggu</td>
                <td><strong>Alamat</strong></td>
                <td><?= esc($identitas['alamat'] ?? '-') ?></td>
            </tr>
            <tr>
                <td><strong>Nomor Telepon</strong></td>
                <td><?= esc($identitas['nomor_telepon'] ?? '-') ?></td>
                <td><strong>Rencana Persalinan</strong></td>
                <td><?= isset($identitas['rencana_tanggal_persalinan']) ? date('d/m/Y', strtotime($identitas['rencana_tanggal_persalinan'])) : '-' ?></td>
            </tr>
            <?php if($skrining): ?>
            <tr>
                <td><strong>Tempat Persalinan</strong></td>
                <td><?= esc($skrining['tempat_persalinan'] ?? '-') ?></td>
                <td><strong>Penolong Persalinan</strong></td>
                <td><?= esc($skrining['penolong_persalinan'] ?? '-') ?></td>
            </tr>
            <?php endif; ?>
        </table>
        
        <?php
        $fmtJson = static function (?string $raw, string $empty = '-'): string {
            if ($raw === null || trim($raw) === '') {
                return $empty;
            }
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $clean = array_values(array_filter(array_map('trim', $decoded), static fn($v) => $v !== ''));
                return ! empty($clean) ? implode(', ', $clean) : $empty;
            }
            return trim($raw);
        };
        ?>
        <?php if($riwayat): ?>
        <h2>RIWAYAT PENYAKIT</h2>
        <p style="margin: 5px 0; padding: 8px; background-color: #f9f9f9;">
            <?php if((string) ($riwayat['tidak_ada_riwayat'] ?? '0') === '1'): ?>
                <em>Tidak ada riwayat penyakit</em>
            <?php else: ?>
                <?= esc($fmtJson($riwayat['riwayat_penyakit'] ?? null, 'Tidak ada riwayat penyakit')) ?>
            <?php endif; ?>
        </p>
        <?php endif; ?>
        
        <h2>RIWAYAT KUNJUNGAN (<?= count($kunjunganList) ?> Kunjungan)</h2>
        <?php foreach($kunjunganList as $idx => $k): ?>
        <div class="kunjungan-box">
            <h3>Kunjungan ke-<?= $k['kunjungan_ke'] ?> - <?= date('d/m/Y', strtotime($k['tanggal_kunjungan'])) ?></h3>
            
            <?php if($k['antropometri']): ?>
            <p style="margin: 5px 0;"><strong>Antropometri:</strong> 
                TD: <?= esc($k['antropometri']['tekanan_darah']) ?>, 
                BB: <?= esc($k['antropometri']['berat_badan']) ?> kg, 
                TB: <?= esc($k['antropometri']['tinggi_badan']) ?> cm, 
                LILA: <?= esc($k['antropometri']['lila']) ?> cm
            </p>
            <?php endif; ?>
            
            <?php if($k['keluhan']): ?>
            <p style="margin: 5px 0;"><strong>Keluhan:</strong> 
                <?= esc($fmtJson($k['keluhan']['keluhan'] ?? null, 'Tidak ada keluhan')) ?>
            </p>
            <?php endif; ?>
            
            <?php if($k['suplementasi']): ?>
            <p style="margin: 5px 0;"><strong>Suplementasi:</strong> 
                <?= esc($k['suplementasi']['nama_suplemen']) ?> - 
                <?= esc($k['suplementasi']['status_pemberian']) ?> 
                (<?= esc($k['suplementasi']['jumlah_tablet']) ?> tablet, <?= esc($k['suplementasi']['frekuensi']) ?>)
            </p>
            <?php endif; ?>
            
            <?php if($k['etnomedisin']): ?>
            <p style="margin: 5px 0;"><strong>Etnomedisin:</strong> 
                <?php if(in_array(strtolower(trim((string) ($k['etnomedisin']['menggunakan_obat_tradisional'] ?? ''))), ['ya', '1'], true)): ?>
                    Jenis: <?= esc($fmtJson($k['etnomedisin']['jenis_obat'] ?? null)) ?>, 
                    Tujuan: <?= esc($fmtJson($k['etnomedisin']['tujuan_penggunaan'] ?? null)) ?>
                <?php else: ?>
                    Tidak menggunakan obat tradisional
                <?php endif; ?>
            </p>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
        
    <?php elseif($tab === 'balita'): ?>
        <?php 
        $title = 'LAPORAN DETAIL MONITORING BALITA & ANAK';
        $subtitle = isset($identitas['nama_anak']) ? esc($identitas['nama_anak']) : '-';
        echo view('admin/monitoring/export_header', compact('title', 'subtitle', 'adminPadukuhan', 'adminName', 'adminPhone'));
        ?>
        
        <h2>DATA IDENTITAS</h2>
        <table class="info-table">
            <tr>
                <td width="25%"><strong>Nama Anak</strong></td>
                <td width="25%"><?= esc($identitas['nama_anak'] ?? '-') ?></td>
                <td width="25%"><strong>Tanggal Lahir</strong></td>
                <td width="25%"><?= isset($identitas['tanggal_lahir']) ? date('d/m/Y', strtotime($identitas['tanggal_lahir'])) : '-' ?></td>
            </tr>
            <tr>
                <td><strong>Jenis Kelamin</strong></td>
                <td><?= isset($identitas['jenis_kelamin']) ? ($identitas['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan') : '-' ?></td>
                <td><strong>Nama Wali</strong></td>
                <td><?= esc($identitas['nama_wali'] ?? '-') ?></td>
            </tr>
            <tr>
                <td><strong>No. HP Wali</strong></td>
                <td colspan="3"><?= esc($identitas['no_hp_wali'] ?? '-') ?></td>
            </tr>
        </table>
        
        <h2>RIWAYAT KUNJUNGAN (<?= count($kunjunganList) ?> Kunjungan)</h2>
        <?php foreach($kunjunganList as $idx => $kb): ?>
        <div class="kunjungan-box">
            <h3>Kunjungan ke-<?= $kb['kunjungan_ke'] ?> - <?= date('d/m/Y', strtotime($kb['tanggal_kunjungan'])) ?></h3>
            
            <?php if($kb['antropometri']): ?>
            <p style="margin: 5px 0;"><strong>Antropometri:</strong> 
                BB: <?= esc($kb['antropometri']['berat_badan']) ?> kg, 
                TB: <?= esc($kb['antropometri']['tinggi_badan']) ?> cm, 
                LK: <?= esc($kb['antropometri']['lingkar_kepala'] ?? '-') ?> cm
            </p>
            <?php endif; ?>
            
            <?php if($kb['keluhan']): ?>
            <p style="margin: 5px 0;"><strong>Keluhan:</strong> 
                <?php 
                $keluhanList = [];
                if($kb['keluhan']['batuk']) $keluhanList[] = 'Batuk';
                if($kb['keluhan']['pilek']) $keluhanList[] = 'Pilek';
                if($kb['keluhan']['demam']) $keluhanList[] = 'Demam';
                if($kb['keluhan']['diare']) $keluhanList[] = 'Diare';
                if($kb['keluhan']['sembelit']) $keluhanList[] = 'Sembelit';
                if($kb['keluhan']['gtm']) $keluhanList[] = 'GTM';
                if($kb['keluhan']['lainnya']) $keluhanList[] = esc($kb['keluhan']['lainnya']);
                echo !empty($keluhanList) ? implode(', ', $keluhanList) : 'Tidak ada keluhan';
                ?>
            </p>
            <?php endif; ?>
            
            <?php if($kb['imunisasi']): ?>
            <p style="margin: 5px 0;"><strong>Imunisasi & Alergi:</strong> 
                Status: <?= esc($kb['imunisasi']['status_imunisasi'] ?? '-') ?>, 
                Alergi: <?= esc($kb['imunisasi']['riwayat_alergi'] ?? '-') ?>
            </p>
            <?php endif; ?>
            
            <?php if($kb['swamedikasi']): ?>
            <p style="margin: 5px 0;"><strong>Swamedikasi:</strong> 
                <?php 
                $swamed = [];
                if($kb['swamedikasi']['ke_nakes']) $swamed[] = 'Ke Nakes';
                if($kb['swamedikasi']['obat_modern']) $swamed[] = 'Obat Modern';
                if($kb['swamedikasi']['antibiotik']) $swamed[] = 'Antibiotik';
                if($kb['swamedikasi']['etnomedisin']) $swamed[] = 'Etnomedisin';
                echo !empty($swamed) ? implode(', ', $swamed) : 'Tidak ada';
                ?>
            </p>
            <?php endif; ?>
            
            <?php if($kb['gizi']): ?>
            <p style="margin: 5px 0;"><strong>Data Gizi:</strong> 
                Vitamin A: <?= $kb['gizi']['vitamin_a'] ? 'Ya' : 'Tidak' ?>, 
                Obat Cacing: <?= $kb['gizi']['obat_cacing'] ? 'Ya' : 'Tidak' ?>
                <?php if($kb['gizi']['pola_makan']): ?>
                , Pola Makan: <?= esc(str_replace(['[', ']', '"'], '', $kb['gizi']['pola_makan'])) ?>
                <?php endif; ?>
            </p>
            <?php endif; ?>
            
            <?php if($kb['kpsp']): ?>
            <p style="margin: 5px 0;"><strong>Hasil KPSP:</strong> <?= esc($kb['kpsp']['hasil_skrining']) ?></p>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
        
    <?php elseif($tab === 'remaja'): ?>
        <?php 
        $title = 'LAPORAN DETAIL MONITORING REMAJA';
        $subtitle = isset($identitas['nama_lengkap']) ? esc($identitas['nama_lengkap']) : '-';
        echo view('admin/monitoring/export_header', compact('title', 'subtitle', 'adminPadukuhan', 'adminName', 'adminPhone'));
        ?>
        
        <h2>DATA IDENTITAS</h2>
        <table class="info-table">
            <tr>
                <td width="25%"><strong>Nama Lengkap</strong></td>
                <td width="25%"><?= esc($identitas['nama_lengkap'] ?? '-') ?></td>
                <td width="25%"><strong>NIK</strong></td>
                <td width="25%"><?= esc($identitas['nik'] ?? '-') ?></td>
            </tr>
            <tr>
                <td><strong>Tanggal Lahir</strong></td>
                <td><?= isset($identitas['tanggal_lahir']) ? date('d/m/Y', strtotime($identitas['tanggal_lahir'])) : '-' ?></td>
                <td><strong>Jenis Kelamin</strong></td>
                <td><?= isset($identitas['jenis_kelamin']) ? ($identitas['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan') : '-' ?></td>
            </tr>
            <tr>
                <td><strong>Nama Wali</strong></td>
                <td><?= esc($identitas['nama_wali'] ?? '-') ?></td>
                <td><strong>No. HP Wali</strong></td>
                <td><?= esc($identitas['no_hp_wali'] ?? '-') ?></td>
            </tr>
        </table>
        
        <h2>RIWAYAT KUNJUNGAN (<?= count($kunjunganList) ?> Kunjungan)</h2>
        <?php foreach($kunjunganList as $idx => $kr): ?>
        <div class="kunjungan-box">
            <h3>Kunjungan ke-<?= $kr['kunjungan_ke'] ?> - <?= date('d/m/Y', strtotime($kr['tanggal_kunjungan'])) ?></h3>
            
            <?php if($kr['antropometri']): ?>
            <p style="margin: 5px 0;"><strong>Antropometri:</strong> 
                BB: <?= esc($kr['antropometri']['berat_badan']) ?> kg, 
                TB: <?= esc($kr['antropometri']['tinggi_badan']) ?> cm, 
                TD: <?= esc($kr['antropometri']['tekanan_darah']) ?>, 
                LP: <?= esc($kr['antropometri']['lingkar_perut'] ?? '-') ?> cm
            </p>
            <?php endif; ?>
            
            <?php
            $fmtJsonR = static function (?string $raw, string $empty = 'Tidak ada'): string {
                if ($raw === null || trim($raw) === '') {
                    return $empty;
                }
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $clean = array_values(array_filter(array_map('trim', $decoded), static fn($v) => $v !== ''));
                    return ! empty($clean) ? implode(', ', $clean) : $empty;
                }
                return trim($raw);
            };
            ?>
            <?php if($kr['anemia']): ?>
            <p style="margin: 5px 0;"><strong>Gejala Anemia:</strong> 
                <?= esc($fmtJsonR($kr['anemia']['gejala_anemia'] ?? null)) ?>
            </p>
            <?php endif; ?>
            
            <?php if($kr['haid']): ?>
            <?php
            $sudahHaidPdf = strtolower(trim((string) ($kr['haid']['sudah_menstruasi'] ?? ''))) === 'ya';
            $nyeriHaidPdf = strtolower(trim((string) ($kr['haid']['nyeri_haid'] ?? ''))) === 'ya';
            ?>
            <p style="margin: 5px 0;"><strong>Data Menstruasi:</strong> 
                Sudah Menstruasi: <?= $sudahHaidPdf ? 'Ya' : 'Tidak' ?>
                <?php if($sudahHaidPdf): ?>
                , Keteraturan: <?= esc($kr['haid']['keteraturan_haid'] ?? '-') ?>
                , Nyeri: <?= $nyeriHaidPdf ? 'Ya' : 'Tidak' ?>
                <?php endif; ?>
            </p>
            <?php endif; ?>
            
            <?php if($kr['suplementasi']): ?>
            <p style="margin: 5px 0;"><strong>Suplementasi:</strong> 
                Dapat TTD: <?= $kr['suplementasi']['dapat_ttd'] ? 'Ya' : 'Tidak' ?>, 
                Minum TTD: <?= $kr['suplementasi']['minum_ttd'] ? 'Ya' : 'Tidak' ?>, 
                Sarapan: <?= esc($kr['suplementasi']['kebiasaan_sarapan'] ?? '-') ?>
            </p>
            <?php endif; ?>
            
            <?php if($kr['gaya_hidup']): ?>
            <p style="margin: 5px 0;"><strong>Risiko PTM:</strong> 
                <?= esc($fmtJsonR($kr['gaya_hidup']['risiko_ptm'] ?? null)) ?>
            </p>
            <?php endif; ?>
            
            <?php if($kr['swamedikasi']): ?>
            <p style="margin: 5px 0;"><strong>Perilaku Swamedikasi:</strong> 
                <?= esc($fmtJsonR($kr['swamedikasi']['perilaku_swamedikasi'] ?? null)) ?>
            </p>
            <?php endif; ?>
            
            <?php if(!empty($kr['catatan'])): ?>
            <p style="margin: 5px 0;"><strong>Catatan:</strong> <?= esc($kr['catatan']) ?></p>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis dari Sistem Monitoring Kesehatan E-Asfarm.<br>
        Untuk informasi lebih lanjut, hubungi admin yang tertera di atas.</p>
    </div>
</body>
</html>
