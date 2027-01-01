<?php

namespace App\Services\Monitoring;

use App\Models\Monitoring\KunjunganModel;
use App\Models\Monitoring\MonitoringIdentitasModel;
use App\Models\Monitoring\MonitoringRiwayatPenyakitModel;
use App\Models\Monitoring\MonitoringSkriningModel;
use App\Models\MonitoringBalita\KunjunganBalitaAntropometriModel;
use App\Models\MonitoringBalita\KunjunganBalitaGiziModel;
use App\Models\MonitoringBalita\KunjunganBalitaImunisasiModel;
use App\Models\MonitoringBalita\KunjunganBalitaKeluhanModel;
use App\Models\MonitoringBalita\KunjunganBalitaKpspModel;
use App\Models\MonitoringBalita\KunjunganBalitaModel;
use App\Models\MonitoringBalita\KunjunganBalitaSwamedikasModel;
use App\Models\MonitoringBalita\MonitoringBalitaIdentitasModel;
use App\Models\MonitoringRemaja\KunjunganRemajaAnemiaModel;
use App\Models\MonitoringRemaja\KunjunganRemajaAntropometriModel;
use App\Models\MonitoringRemaja\KunjunganRemajaGayaHidupModel;
use App\Models\MonitoringRemaja\KunjunganRemajaHaidModel;
use App\Models\MonitoringRemaja\KunjunganRemajaModel;
use App\Models\MonitoringRemaja\KunjunganRemajaSuplementasiModel;
use App\Models\MonitoringRemaja\KunjunganRemajaSwamedikasModel;
use App\Models\MonitoringRemaja\MonitoringRemajaIdentitasModel;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanExportService
{
    private static function namaBulanId(string $bulan): string
    {
        $map = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return $map[(int) $bulan] ?? $bulan;
    }

    public function streamAllExcel(array $dataIbuHamil, array $dataBalita, array $dataRemaja, array $adminInfo, string $bulan, string $tahun, string $search = ''): void
    {
        $adminPadukuhan = $adminInfo['adminPadukuhan'] ?? 'Semua Padukuhan';
        $adminName      = $adminInfo['adminName'] ?? 'Admin';
        $adminPhone     = $adminInfo['adminPhone'] ?? '-';

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Info Admin');

        $sheet->setCellValue('A1', 'LAPORAN MONITORING KESEHATAN - SEMUA KATEGORI');
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        $periodeLabel = 'Periode: ' . self::namaBulanId($bulan) . ' ' . $tahun;
        if ($search !== '') {
            $periodeLabel .= ' | Filter Pencarian: "' . $search . '"';
        }
        $sheet->setCellValue('A2', $periodeLabel);
        $sheet->mergeCells('A2:G2');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        $row = 4;
        $sheet->setCellValue('A' . $row, 'Padukuhan:');
        $sheet->setCellValue('B' . $row, $adminPadukuhan);
        $sheet->setCellValue('D' . $row, 'Admin:');
        $sheet->setCellValue('E' . $row, $adminName);
        $row++;
        $sheet->setCellValue('A' . $row, 'No. Telepon:');
        $sheet->setCellValue('B' . $row, $adminPhone);
        $sheet->setCellValue('D' . $row, 'Tanggal Export:');
        $sheet->setCellValue('E' . $row, date('d-m-Y'));
        $sheet->getStyle('A4:A5')->getFont()->setBold(true);
        $sheet->getStyle('D4:D5')->getFont()->setBold(true);

        // Sheet Ibu Hamil
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Ibu Hamil');
        $sheet->setCellValue('A1', 'DATA IBU HAMIL & MENYUSUI');
        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
        $row = 3;
        foreach (['A' => 'No', 'B' => 'Nama Ibu', 'C' => 'Usia Kehamilan', 'D' => 'Trimester', 'E' => 'HPL', 'F' => 'Kunjungan Bulan Ini', 'G' => 'Total Kunjungan', 'H' => 'Status'] as $col => $hdr) {
            $sheet->setCellValue($col . $row, $hdr);
        }
        $sheet->getStyle('A3:H3')->getFont()->setBold(true);
        $row++;
        $no             = 1;
        $kunjunganModel = new KunjunganModel();
        foreach ($dataIbuHamil as $d) {
            $totalKunjungan    = $kunjunganModel->where('monitoring_id', $d['id'])->countAllResults();
            $kunjunganBulanIni = $kunjunganModel->where('monitoring_id', $d['id'])->where('MONTH(tanggal_kunjungan)', $bulan)->where('YEAR(tanggal_kunjungan)', $tahun)->countAllResults();
            $usiaKehamilan     = $d['usia_kehamilan'] ?? 0;
            $trimester         = $usiaKehamilan <= 13 ? 1 : ($usiaKehamilan <= 27 ? 2 : 3);
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $d['nama_ibu'] ?? '-');
            $sheet->setCellValue('C' . $row, $usiaKehamilan . ' minggu');
            $sheet->setCellValue('D' . $row, 'Trimester ' . $trimester);
            $sheet->setCellValue('E' . $row, isset($d['rencana_tanggal_persalinan']) ? date('d/m/Y', strtotime($d['rencana_tanggal_persalinan'])) : '-');
            $sheet->setCellValue('F' . $row, $kunjunganBulanIni);
            $sheet->setCellValue('G' . $row, $totalKunjungan);
            $sheet->setCellValue('H' . $row, $totalKunjungan < 4 ? 'Perlu Perhatian' : 'Aktif');
            $row++;
        }
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Sheet Balita
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Balita');
        $sheet->setCellValue('A1', 'DATA BALITA & ANAK');
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
        $row = 3;
        foreach (['A' => 'No', 'B' => 'Nama Anak', 'C' => 'Usia', 'D' => 'Kunjungan Bulan Ini', 'E' => 'Total Kunjungan', 'F' => 'Status Gizi'] as $col => $hdr) {
            $sheet->setCellValue($col . $row, $hdr);
        }
        $sheet->getStyle('A3:F3')->getFont()->setBold(true);
        $row++;
        $no                   = 1;
        $kunjunganBalitaModel = new KunjunganBalitaModel();
        foreach ($dataBalita as $d) {
            $totalKunjungan    = $kunjunganBalitaModel->where('monitoring_balita_id', $d['id'])->countAllResults();
            $kunjunganBulanIni = $kunjunganBalitaModel->where('monitoring_balita_id', $d['id'])->where('MONTH(tanggal_kunjungan)', $bulan)->where('YEAR(tanggal_kunjungan)', $tahun)->countAllResults();
            $usia              = '-';
            if (isset($d['tanggal_lahir'])) {
                $diff = (new \DateTime())->diff(new \DateTime($d['tanggal_lahir']));
                $usia = $diff->y . ' thn ' . $diff->m . ' bln';
            }
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $d['nama_anak'] ?? '-');
            $sheet->setCellValue('C' . $row, $usia);
            $sheet->setCellValue('D' . $row, $kunjunganBulanIni);
            $sheet->setCellValue('E' . $row, $totalKunjungan);
            $sheet->setCellValue('F' . $row, $totalKunjungan < 6 ? 'Perlu Pemantauan' : 'Normal');
            $row++;
        }
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Sheet Remaja
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Remaja');
        $sheet->setCellValue('A1', 'DATA REMAJA');
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
        $row = 3;
        foreach (['A' => 'No', 'B' => 'Nama', 'C' => 'Usia', 'D' => 'Jenis Kelamin', 'E' => 'Kunjungan Bulan Ini', 'F' => 'Total Kunjungan', 'G' => 'Status Anemia'] as $col => $hdr) {
            $sheet->setCellValue($col . $row, $hdr);
        }
        $sheet->getStyle('A3:G3')->getFont()->setBold(true);
        $row++;
        $no                   = 1;
        $kunjunganRemajaModel = new KunjunganRemajaModel();
        foreach ($dataRemaja as $d) {
            $totalKunjungan    = $kunjunganRemajaModel->where('monitoring_id', $d['id'])->countAllResults();
            $kunjunganBulanIni = $kunjunganRemajaModel->where('monitoring_id', $d['id'])->where('MONTH(tanggal_kunjungan)', $bulan)->where('YEAR(tanggal_kunjungan)', $tahun)->countAllResults();
            $usia              = isset($d['tanggal_lahir']) ? ((new \DateTime())->diff(new \DateTime($d['tanggal_lahir']))->y . ' tahun') : '-';
            $jenisKelamin      = isset($d['jenis_kelamin']) ? ($d['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan') : '-';
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $d['nama_lengkap'] ?? '-');
            $sheet->setCellValue('C' . $row, $usia);
            $sheet->setCellValue('D' . $row, $jenisKelamin);
            $sheet->setCellValue('E' . $row, $kunjunganBulanIni);
            $sheet->setCellValue('F' . $row, $totalKunjungan);
            $sheet->setCellValue('G' . $row, $totalKunjungan < 4 ? 'Perlu Pemeriksaan' : 'Normal');
            $row++;
        }
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0);
        $bulanSlug = self::namaBulanId($bulan);
        $this->outputSpreadsheet($spreadsheet, 'Laporan_Monitoring_Semua_Kategori_' . $bulanSlug . '_' . $tahun . '.xlsx');
    }

    public function streamAllPdf(array $dataIbuHamil, array $dataBalita, array $dataRemaja, array $adminInfo, string $bulan, string $tahun, string $search = ''): void
    {
        $bulanNama = self::namaBulanId($bulan);
        $html      = view('admin/monitoring/laporan_all_pdf', [
            'bulan'          => $bulan,
            'bulanNama'      => $bulanNama,
            'tahun'          => $tahun,
            'search'         => $search,
            'dataIbuHamil'   => $dataIbuHamil,
            'dataBalita'     => $dataBalita,
            'dataRemaja'     => $dataRemaja,
            'adminName'      => $adminInfo['adminName'] ?? 'Admin',
            'adminPhone'     => $adminInfo['adminPhone'] ?? '-',
            'adminPadukuhan' => $adminInfo['adminPadukuhan'] ?? 'Semua Padukuhan',
        ]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('Laporan_Monitoring_Semua_Kategori_' . $bulanNama . '_' . $tahun . '.pdf', ['Attachment' => true]);
    }

    public function streamDetailExcel(string $tab, int $id, array $adminInfo): void
    {
        $adminPadukuhan = $adminInfo['adminPadukuhan'] ?? 'Semua Padukuhan';
        $adminName      = $adminInfo['adminName'] ?? 'Admin';
        $adminPhone     = $adminInfo['adminPhone'] ?? '-';
        $detail         = $this->loadDetailData($tab, $id);
        $identitas      = $detail['identitas'];
        $riwayat        = $detail['riwayat'];
        $skrining       = $detail['skrining'];
        $kunjunganList  = $detail['kunjunganList'];

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();

        $judulMap = [
            'ibu-hamil' => 'LAPORAN DETAIL MONITORING IBU HAMIL',
            'balita'    => 'LAPORAN DETAIL MONITORING BALITA & ANAK',
            'remaja'    => 'LAPORAN DETAIL MONITORING REMAJA',
        ];
        $sheet->setCellValue('A1', 'SISTEM MONITORING KESEHATAN E-ASFARM');
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->setCellValue('A2', $judulMap[$tab] ?? 'LAPORAN DETAIL MONITORING');
        $sheet->mergeCells('A2:F2');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        $row = 4;
        $sheet->setCellValue('A' . $row, 'Padukuhan:');
        $sheet->setCellValue('B' . $row, $adminPadukuhan);
        $sheet->setCellValue('D' . $row, 'Dicetak oleh:');
        $sheet->setCellValue('E' . $row, $adminName);
        $row++;
        $sheet->setCellValue('A' . $row, 'No. HP Admin:');
        $sheet->setCellValue('B' . $row, $adminPhone);
        $sheet->setCellValue('D' . $row, 'Tanggal:');
        $sheet->setCellValue('E' . $row, date('d/m/Y H:i:s'));
        $sheet->getStyle('A4:A5')->getFont()->setBold(true);
        $sheet->getStyle('D4:D5')->getFont()->setBold(true);

        if ($tab === 'ibu-hamil') {
            $row += 2;
            $sheet->setCellValue('A' . $row, 'DATA IDENTITAS');
            $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(12);
            $row++;
            $sheet->setCellValue('A' . $row, 'Nama Ibu');
            $sheet->setCellValue('B' . $row, $identitas['nama_ibu'] ?? '-');
            $sheet->setCellValue('D' . $row, 'Nama Suami');
            $sheet->setCellValue('E' . $row++, $identitas['nama_suami'] ?? '-');
            $sheet->setCellValue('A' . $row, 'Usia Ibu');
            $sheet->setCellValue('B' . $row, ($identitas['usia_ibu'] ?? '-') . ' tahun');
            $sheet->setCellValue('D' . $row, 'Usia Suami');
            $sheet->setCellValue('E' . $row++, ($identitas['usia_suami'] ?? '-') . ' tahun');
            $sheet->setCellValue('A' . $row, 'Usia Kehamilan');
            $sheet->setCellValue('B' . $row, ($identitas['usia_kehamilan'] ?? '-') . ' minggu');
            $sheet->setCellValue('D' . $row, 'Alamat');
            $sheet->setCellValue('E' . $row++, $identitas['alamat'] ?? '-');
            $sheet->setCellValue('A' . $row, 'Nomor Telepon');
            $sheet->setCellValue('B' . $row, $identitas['nomor_telepon'] ?? '-');
            $sheet->setCellValue('D' . $row, 'Rencana Persalinan');
            $sheet->setCellValue('E' . $row, isset($identitas['rencana_tanggal_persalinan']) ? date('d/m/Y', strtotime($identitas['rencana_tanggal_persalinan'])) : '-');
            if ($skrining) {
                $row++;
                $sheet->setCellValue('A' . $row, 'Tempat Persalinan');
                $sheet->setCellValue('B' . $row, $skrining['tempat_persalinan'] ?? '-');
                $sheet->setCellValue('D' . $row, 'Penolong Persalinan');
                $sheet->setCellValue('E' . $row, $skrining['penolong_persalinan'] ?? '-');
            }
            if ($riwayat) {
                $row += 2;
                $sheet->setCellValue('A' . $row, 'RIWAYAT PENYAKIT');
                $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                $row++;
                $rDec = json_decode((string) ($riwayat['riwayat_penyakit'] ?? ''), true);
                $rTxt = ((string) ($riwayat['tidak_ada_riwayat'] ?? '0') === '1')
                    ? 'Tidak ada riwayat penyakit'
                    : (is_array($rDec) ? implode(', ', $rDec) : (string) ($riwayat['riwayat_penyakit'] ?? '-'));
                $sheet->setCellValue('A' . $row, $rTxt);
                $sheet->mergeCells('A' . $row . ':F' . $row);
            }
            $row += 2;
            $sheet->setCellValue('A' . $row, 'RIWAYAT KUNJUNGAN (' . count($kunjunganList) . ' Kunjungan)');
            $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(12);
            $row++;
            foreach ($kunjunganList as $k) {
                $sheet->setCellValue('A' . $row, 'Kunjungan ke-' . $k['kunjungan_ke'] . ' - ' . date('d/m/Y', strtotime($k['tanggal_kunjungan'])));
                $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                $sheet->mergeCells('A' . $row . ':F' . $row);
                $row++;
                if ($k['antropometri']) {
                    $sheet->setCellValue('A' . $row, 'Antropometri:');
                    $sheet->setCellValue('B' . $row, 'TD: ' . $k['antropometri']['tekanan_darah'] . ', BB: ' . $k['antropometri']['berat_badan'] . ' kg, TB: ' . $k['antropometri']['tinggi_badan'] . ' cm, LILA: ' . $k['antropometri']['lila'] . ' cm');
                    $sheet->mergeCells('B' . $row . ':F' . $row);
                    $row++;
                }
                if ($k['keluhan']) {
                    $kDec = json_decode((string) ($k['keluhan']['keluhan'] ?? '[]'), true);
                    $sheet->setCellValue('A' . $row, 'Keluhan:');
                    $sheet->setCellValue('B' . $row, is_array($kDec) ? (implode(', ', $kDec) ?: 'Tidak ada') : (string) $k['keluhan']['keluhan']);
                    $sheet->mergeCells('B' . $row . ':F' . $row);
                    $row++;
                }
                if ($k['suplementasi']) {
                    $sheet->setCellValue('A' . $row, 'Suplementasi:');
                    $sheet->setCellValue('B' . $row, $k['suplementasi']['nama_suplemen'] . ' - ' . $k['suplementasi']['status_pemberian'] . ' (' . $k['suplementasi']['jumlah_tablet'] . ' tablet, ' . $k['suplementasi']['frekuensi'] . ')');
                    $sheet->mergeCells('B' . $row . ':F' . $row);
                    $row++;
                }
                if ($k['etnomedisin']) {
                    $sheet->setCellValue('A' . $row, 'Etnomedisin:');
                    if (in_array(strtolower(trim((string) ($k['etnomedisin']['menggunakan_obat_tradisional'] ?? ''))), ['ya', '1'], true)) {
                        $jDec = json_decode((string) ($k['etnomedisin']['jenis_obat'] ?? '[]'), true);
                        $tDec = json_decode((string) ($k['etnomedisin']['tujuan_penggunaan'] ?? '[]'), true);
                        $jTxt = is_array($jDec) ? (implode(', ', $jDec) ?: '-') : (string) ($k['etnomedisin']['jenis_obat'] ?? '-');
                        $tTxt = is_array($tDec) ? (implode(', ', $tDec) ?: '-') : (string) ($k['etnomedisin']['tujuan_penggunaan'] ?? '-');
                        $sheet->setCellValue('B' . $row, 'Jenis: ' . $jTxt . ', Tujuan: ' . $tTxt);
                    } else {
                        $sheet->setCellValue('B' . $row, 'Tidak menggunakan obat tradisional');
                    }
                    $sheet->mergeCells('B' . $row . ':F' . $row);
                    $row++;
                }
                $row++;
            }
        } elseif ($tab === 'balita') {
            $row += 2;
            $sheet->setCellValue('A' . $row, 'DATA IDENTITAS');
            $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(12);
            $row++;
            $sheet->setCellValue('A' . $row, 'Nama Anak');
            $sheet->setCellValue('B' . $row, $identitas['nama_anak'] ?? '-');
            $sheet->setCellValue('D' . $row, 'Tanggal Lahir');
            $sheet->setCellValue('E' . $row++, isset($identitas['tanggal_lahir']) ? date('d/m/Y', strtotime($identitas['tanggal_lahir'])) : '-');
            $sheet->setCellValue('A' . $row, 'Nama Wali');
            $sheet->setCellValue('B' . $row, $identitas['nama_wali'] ?? '-');
            $sheet->setCellValue('D' . $row, 'No. HP Wali');
            $sheet->setCellValue('E' . $row, $identitas['no_hp_wali'] ?? '-');
            $row += 2;
            $sheet->setCellValue('A' . $row, 'RIWAYAT KUNJUNGAN (' . count($kunjunganList) . ' Kunjungan)');
            $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(12);
            $row++;
            foreach ($kunjunganList as $kb) {
                $sheet->setCellValue('A' . $row, 'Kunjungan ke-' . $kb['kunjungan_ke'] . ' - ' . date('d/m/Y', strtotime($kb['tanggal_kunjungan'])));
                $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                $sheet->mergeCells('A' . $row . ':F' . $row);
                $row++;
                if ($kb['antropometri']) {
                    $sheet->setCellValue('A' . $row, 'Antropometri:');
                    $sheet->setCellValue('B' . $row, 'BB: ' . $kb['antropometri']['berat_badan'] . ' kg, TB: ' . $kb['antropometri']['tinggi_badan'] . ' cm, LK: ' . ($kb['antropometri']['lingkar_kepala'] ?? '-') . ' cm');
                    $sheet->mergeCells('B' . $row . ':F' . $row);
                    $row++;
                }
                if ($kb['keluhan']) {
                    $kelList = [];
                    foreach (['batuk' => 'Batuk', 'pilek' => 'Pilek', 'demam' => 'Demam', 'diare' => 'Diare', 'sembelit' => 'Sembelit', 'gtm' => 'GTM'] as $kKey => $kLbl) {
                        if (! empty($kb['keluhan'][$kKey])) {
                            $kelList[] = $kLbl;
                        }
                    }
                    $sheet->setCellValue('A' . $row, 'Keluhan:');
                    $sheet->setCellValue('B' . $row, ! empty($kelList) ? implode(', ', $kelList) : 'Tidak ada');
                    $sheet->mergeCells('B' . $row . ':F' . $row);
                    $row++;
                }
                if ($kb['gizi']) {
                    $sheet->setCellValue('A' . $row, 'Data Gizi:');
                    $sheet->setCellValue('B' . $row, 'Vitamin A: ' . ($kb['gizi']['vitamin_a'] ? 'Ya' : 'Tidak') . ', Obat Cacing: ' . ($kb['gizi']['obat_cacing'] ? 'Ya' : 'Tidak'));
                    $sheet->mergeCells('B' . $row . ':F' . $row);
                    $row++;
                }
                $row++;
            }
        } elseif ($tab === 'remaja') {
            $row += 2;
            $sheet->setCellValue('A' . $row, 'DATA IDENTITAS');
            $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(12);
            $row++;
            $sheet->setCellValue('A' . $row, 'Nama Lengkap');
            $sheet->setCellValue('B' . $row, $identitas['nama_lengkap'] ?? '-');
            $sheet->setCellValue('D' . $row, 'NIK');
            $sheet->setCellValue('E' . $row++, $identitas['nik'] ?? '-');
            $sheet->setCellValue('A' . $row, 'Tanggal Lahir');
            $sheet->setCellValue('B' . $row, isset($identitas['tanggal_lahir']) ? date('d/m/Y', strtotime($identitas['tanggal_lahir'])) : '-');
            $sheet->setCellValue('D' . $row, 'Jenis Kelamin');
            $sheet->setCellValue('E' . $row++, isset($identitas['jenis_kelamin']) ? ($identitas['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan') : '-');
            $sheet->setCellValue('A' . $row, 'Nama Wali');
            $sheet->setCellValue('B' . $row, $identitas['nama_wali'] ?? '-');
            $sheet->setCellValue('D' . $row, 'No. HP Wali');
            $sheet->setCellValue('E' . $row, $identitas['no_hp_wali'] ?? '-');
            $row += 2;
            $sheet->setCellValue('A' . $row, 'RIWAYAT KUNJUNGAN (' . count($kunjunganList) . ' Kunjungan)');
            $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(12);
            $row++;
            foreach ($kunjunganList as $kr) {
                $sheet->setCellValue('A' . $row, 'Kunjungan ke-' . $kr['kunjungan_ke'] . ' - ' . date('d/m/Y', strtotime($kr['tanggal_kunjungan'])));
                $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                $sheet->mergeCells('A' . $row . ':F' . $row);
                $row++;
                if ($kr['antropometri']) {
                    $sheet->setCellValue('A' . $row, 'Antropometri:');
                    $sheet->setCellValue('B' . $row, 'BB: ' . $kr['antropometri']['berat_badan'] . ' kg, TB: ' . $kr['antropometri']['tinggi_badan'] . ' cm, TD: ' . $kr['antropometri']['tekanan_darah'] . ', LP: ' . ($kr['antropometri']['lingkar_perut'] ?? '-') . ' cm');
                    $sheet->mergeCells('B' . $row . ':F' . $row);
                    $row++;
                }
                if ($kr['anemia']) {
                    $aDec = json_decode((string) ($kr['anemia']['gejala_anemia'] ?? '[]'), true);
                    $sheet->setCellValue('A' . $row, 'Gejala Anemia:');
                    $sheet->setCellValue('B' . $row, is_array($aDec) ? (implode(', ', $aDec) ?: 'Tidak ada') : (string) ($kr['anemia']['gejala_anemia'] ?? 'Tidak ada'));
                    $sheet->mergeCells('B' . $row . ':F' . $row);
                    $row++;
                }
                if ($kr['suplementasi']) {
                    $sheet->setCellValue('A' . $row, 'Suplementasi:');
                    $sheet->setCellValue('B' . $row, 'Dapat TTD: ' . ($kr['suplementasi']['dapat_ttd'] ? 'Ya' : 'Tidak') . ', Minum TTD: ' . ($kr['suplementasi']['minum_ttd'] ? 'Ya' : 'Tidak') . ', Sarapan: ' . ($kr['suplementasi']['kebiasaan_sarapan'] ?? '-'));
                    $sheet->mergeCells('B' . $row . ':F' . $row);
                    $row++;
                }
                $row++;
            }
        }

        $row += 2;
        $sheet->setCellValue('A' . $row, 'Dokumen ini dicetak secara otomatis dari Sistem Monitoring Kesehatan E-Asfarm.');
        $sheet->mergeCells('A' . $row . ':F' . $row);
        $sheet->getStyle('A' . $row)->getFont()->setSize(9)->setItalic(true);
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $namaPasien = $identitas['nama_ibu'] ?? $identitas['nama_anak'] ?? $identitas['nama_lengkap'] ?? ('Pasien_' . $id);
        $safeNama   = trim((string) preg_replace('/[^A-Za-z0-9]+/', '_', (string) $namaPasien), '_') ?: ('Pasien_' . $id);
        $katLabel   = ucwords(str_replace('-', '_', $tab));
        $this->outputSpreadsheet($spreadsheet, 'Detail_Monitoring_' . $katLabel . '_' . $safeNama . '.xlsx');
    }

    public function streamDetailPdf(string $tab, int $id, array $adminInfo): void
    {
        $detail = $this->loadDetailData($tab, $id);
        $ident  = $detail['identitas'] ?? [];
        $html   = view('admin/monitoring/laporan_detail_pdf', [
            'tab'            => $tab,
            'identitas'      => $ident,
            'riwayat'        => $detail['riwayat'],
            'skrining'       => $detail['skrining'],
            'kunjunganList'  => $detail['kunjunganList'],
            'adminName'      => $adminInfo['adminName'] ?? 'Admin',
            'adminPhone'     => $adminInfo['adminPhone'] ?? '-',
            'adminPadukuhan' => $adminInfo['adminPadukuhan'] ?? 'Semua Padukuhan',
        ]);

        $namaPasien = $ident['nama_ibu'] ?? $ident['nama_anak'] ?? $ident['nama_lengkap'] ?? ('Pasien_' . $id);
        $safeNama   = trim((string) preg_replace('/[^A-Za-z0-9]+/', '_', (string) $namaPasien), '_') ?: ('Pasien_' . $id);
        $katLabel   = ucwords(str_replace('-', '_', $tab));

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('Detail_Monitoring_' . $katLabel . '_' . $safeNama . '.pdf', ['Attachment' => true]);
    }

    private function loadDetailData(string $tab, int $id): array
    {
        $identitas     = null;
        $riwayat       = null;
        $skrining      = null;
        $kunjunganList = [];

        if ($tab === 'ibu-hamil') {
            $identitas     = (new MonitoringIdentitasModel())->where('monitoring_id', $id)->first();
            $riwayat       = (new MonitoringRiwayatPenyakitModel())->where('monitoring_id', $id)->first();
            $skrining      = (new MonitoringSkriningModel())->where('monitoring_id', $id)->first();
            $kunjunganList = (new KunjunganModel())->getWithDetails($id);
        } elseif ($tab === 'balita') {
            $identitas     = (new MonitoringBalitaIdentitasModel())->where('monitoring_balita_id', $id)->first();
            $kunjunganList = (new KunjunganBalitaModel())->where('monitoring_balita_id', $id)->orderBy('kunjungan_ke', 'ASC')->findAll();
            foreach ($kunjunganList as &$k) {
                $k['keluhan']      = (new KunjunganBalitaKeluhanModel())->where('kunjungan_balita_id', $k['id'])->first();
                $k['gizi']         = (new KunjunganBalitaGiziModel())->where('kunjungan_balita_id', $k['id'])->first();
                $k['kpsp']         = (new KunjunganBalitaKpspModel())->where('kunjungan_balita_id', $k['id'])->first();
                $k['antropometri'] = (new KunjunganBalitaAntropometriModel())->where('kunjungan_balita_id', $k['id'])->first();
                $k['imunisasi']    = (new KunjunganBalitaImunisasiModel())->where('kunjungan_balita_id', $k['id'])->first();
                $k['swamedikasi']  = (new KunjunganBalitaSwamedikasModel())->where('kunjungan_balita_id', $k['id'])->first();
            }
            unset($k);
        } elseif ($tab === 'remaja') {
            $identitas     = (new MonitoringRemajaIdentitasModel())->where('monitoring_id', $id)->first();
            $kunjunganList = (new KunjunganRemajaModel())->where('monitoring_id', $id)->orderBy('kunjungan_ke', 'ASC')->findAll();
            foreach ($kunjunganList as &$k) {
                $k['anemia']       = (new KunjunganRemajaAnemiaModel())->where('kunjungan_id', $k['id'])->first();
                $k['haid']         = (new KunjunganRemajaHaidModel())->where('kunjungan_id', $k['id'])->first();
                $k['suplementasi'] = (new KunjunganRemajaSuplementasiModel())->where('kunjungan_id', $k['id'])->first();
                $k['antropometri'] = (new KunjunganRemajaAntropometriModel())->where('kunjungan_id', $k['id'])->first();
                $k['gaya_hidup']   = (new KunjunganRemajaGayaHidupModel())->where('kunjungan_id', $k['id'])->first();
                $k['swamedikasi']  = (new KunjunganRemajaSwamedikasModel())->where('kunjungan_id', $k['id'])->first();
            }
            unset($k);
        }

        return compact('identitas', 'riwayat', 'skrining', 'kunjunganList');
    }

    private function outputSpreadsheet(Spreadsheet $spreadsheet, string $filename): void
    {
        // Lindungi seluruh sel string dari Excel Formula Injection (=, +, -, @, tab, CR)
        foreach ($spreadsheet->getAllSheets() as $ws) {
            foreach ($ws->getRowIterator() as $r) {
                foreach ($r->getCellIterator() as $cell) {
                    $val = $cell->getValue();
                    if (is_string($val) && $val !== '' && preg_match('/^[=+\-@\t\r]/', $val)) {
                        $cell->setValueExplicit("'" . $val, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                    }
                }
            }
        }

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
}
