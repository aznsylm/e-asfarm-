<?php

namespace App\Services\KelasOrangTua;

use App\Models\KelasOrangTua\PengaturanModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class SertifikatService
{
    public function __construct(
        private PengaturanModel $pengaturanModel = new PengaturanModel(),
    ) {
    }

    /** Render Sertifikat Kelulusan Resmi 2 Halaman ke binary PDF (A4 Landscape) */
    public function renderSertifikatPdf(array $sertifikat, array $ortu, ?array $anak): string
    {
        $cfg       = $this->pengaturanModel->getAllMap();
        $ringkasan = (new KurikulumService())->getRingkasanKurikulum((int) ($ortu['id'] ?? 0));

        // Ambil nama padukuhan peserta jika tersedia
        $namaPadukuhan = '-';
        if (! empty($ortu['user_id'])) {
            $db     = \Config\Database::connect();
            $padRow = $db->table('users u')
                ->select('p.nama_padukuhan')
                ->join('padukuhan p', 'p.id = u.padukuhan_id', 'left')
                ->where('u.id', (int) $ortu['user_id'])
                ->get()->getRowArray();
            if (! empty($padRow['nama_padukuhan'])) {
                $namaPadukuhan = (string) $padRow['nama_padukuhan'];
            }
        }

        $rataSkor = (float) ($sertifikat['rata_rata_skor'] ?? 0);
        if ($rataSkor >= 90) {
            $predikat = 'Sangat Baik';
        } elseif ($rataSkor >= 80) {
            $predikat = 'Baik';
        } else {
            $predikat = 'Cukup Baik';
        }

        $html = view('kelas_orang_tua/peserta/pdf/sertifikat', [
            'sertifikat'      => $sertifikat,
            'ortu'            => $ortu,
            'anak'            => $anak,
            'namaPadukuhan'   => $namaPadukuhan,
            'ringkasan'       => $ringkasan,
            'predikat'        => $predikat,
            'tanggalTerbitId' => $this->formatTanggalIndonesia((string) ($sertifikat['diterbitkan_pada'] ?? date('Y-m-d'))),
            'penandatangan'   => $cfg['penandatangan_sertifikat'] ?? 'Tim E-Asfarm FKIK Universitas Alma Ata',
            'jabatan'         => $cfg['jabatan_penandatangan'] ?? 'Koordinator Program Edukasi Kesehatan Keluarga',
            'urlVerifikasi'   => base_url('kelas-orang-tua/verifikasi/' . $sertifikat['kode_verifikasi']),
        ]);

        return $this->generatePdf($html, 'A4', 'landscape');
    }

    private function formatTanggalIndonesia(string $datetime): string
    {
        $ts = strtotime($datetime);
        if ($ts === false) {
            return $datetime;
        }
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return date('d', $ts) . ' ' . ($bulan[(int) date('n', $ts)] ?? date('F', $ts)) . ' ' . date('Y', $ts);
    }

    /** Render Kartu Kontrol Tumbuh Kembang & Swamedikasi ke PDF (A4 Portrait) */
    public function renderKartuKontrolPdf(
        array $ortu,
        array $anak,
        array $riwayatTkb,
        array $riwayatSwamedikasi,
        ?string $padukuhanNama = null,
        ?int $usiaBulan = null
    ): string {
        $html = view('kelas_orang_tua/peserta/pdf/kartu_kontrol', [
            'ortu'               => $ortu,
            'anak'               => $anak,
            'riwayatTkb'         => $riwayatTkb,
            'riwayatSwamedikasi' => $riwayatSwamedikasi,
            'padukuhanNama'      => $padukuhanNama,
            'usiaBulan'          => $usiaBulan,
            'tanggalCetak'       => date('d/m/Y H:i'),
        ]);

        return $this->generatePdf($html, 'A4', 'portrait');
    }

    private function generatePdf(string $html, string $paper, string $orientation): string
    {
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'Times');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();

        return $dompdf->output();
    }
}
