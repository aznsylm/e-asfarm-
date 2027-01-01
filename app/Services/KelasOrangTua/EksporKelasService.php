<?php

namespace App\Services\KelasOrangTua;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class EksporKelasService
{
    /** Lindungi sel CSV/Excel dari Formula Injection (=, +, -, @, tab, CR) */
    public static function sanitizeCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str)) {
            return "'" . $str;
        }
        return $str;
    }

    /** Generate konten CSV (UTF-8 BOM agar rapi dibuka di Excel Indonesia) */
    public function buildCsv(array $headers, array $rows): string
    {
        $fp = fopen('php://temp', 'r+');
        fwrite($fp, "\xEF\xBB\xBF");
        fputcsv($fp, array_map([self::class, 'sanitizeCell'], $headers));
        foreach ($rows as $row) {
            fputcsv($fp, array_map([self::class, 'sanitizeCell'], $row));
        }
        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);
        return (string) $csv;
    }

    /** Generate Workbook XLSX 4 Sheet untuk Panel Admin (Model A: terfilter wilayah untuk Admin) */
    public function buildMonitoringXlsx(array $pesertaRows, array $kuisRows, array $tkbRows, array $swamedikasiRows): string
    {
        $spreadsheet = new Spreadsheet();

        // Sheet 1: Rekap Peserta & Progres
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Rekap Peserta');
        $this->fillSheet($sheet1, [
            'No', 'Nama Orang Tua', 'No WA', 'Wilayah/Padukuhan', 'Nama Anak',
            'Usia Anak (Bln)', 'Status Akun', 'Status Keaktifan', 'Modul Lulus', 'Rata-rata Skor', 'Sertifikat', 'Tanggal Daftar',
        ], $pesertaRows);

        // Sheet 2: Riwayat Mini Quiz
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Riwayat Mini Quiz');
        $this->fillSheet($sheet2, [
            'No', 'Nama Orang Tua', 'Wilayah/Padukuhan', 'Minggu', 'Tahap',
            'Percobaan Ke', 'Benar / Total', 'Skor (%)', 'Batas Lulus (%)', 'Status', 'Waktu Kerjakan',
        ], $kuisRows);

        // Sheet 3: Catatan Tumbuh Kembang
        $sheet3 = $spreadsheet->createSheet();
        $sheet3->setTitle('Tumbuh Kembang');
        $this->fillSheet($sheet3, [
            'No', 'Nama Orang Tua', 'Wilayah/Padukuhan', 'Nama Anak', 'Periode', 'Bulan',
            'Tanggal Ukur', 'Usia (Bln)', 'BB (kg)', 'TB (cm)', 'LK (cm)', 'Frekuensi ISPA', 'Nafsu Makan', 'Catatan',
        ], $tkbRows);

        // Sheet 4: Swamedikasi & WA
        $sheet4 = $spreadsheet->createSheet();
        $sheet4->setTitle('Swamedikasi & WA');
        $this->fillSheet($sheet4, [
            'No', 'Nama Orang Tua', 'Wilayah/Padukuhan', 'Nama Anak', 'Jenis Pengisian', 'Tanggal',
            'Keluhan', 'Lama (Hari)', 'Obat Kimia', 'Alat Takar', 'Antibiotik',
            'Etnomedisin', 'Herbal', 'Cek KLIK', 'Target Apoteker', 'Waktu Kirim WA',
        ], $swamedikasiRows);

        $spreadsheet->setActiveSheetIndex(0);

        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        return (string) ob_get_clean();
    }

    private function fillSheet($sheet, array $headers, array $rows): void
    {
        $colIdx = 1;
        foreach ($headers as $h) {
            $coord = Coordinate::stringFromColumnIndex($colIdx) . '1';
            $sheet->getCell($coord)->setValue(self::sanitizeCell($h));
            $sheet->getStyle($coord)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $sheet->getStyle($coord)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('0E7AE6');
            $colIdx++;
        }

        $rowIdx = 2;
        foreach ($rows as $row) {
            $c = 1;
            foreach ($row as $val) {
                $coord = Coordinate::stringFromColumnIndex($c) . $rowIdx;
                $sheet->getCell($coord)->setValue(self::sanitizeCell($val));
                $c++;
            }
            $rowIdx++;
        }

        for ($i = 1; $i <= count($headers); $i++) {
            $colLetter = Coordinate::stringFromColumnIndex($i);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }
    }
}
