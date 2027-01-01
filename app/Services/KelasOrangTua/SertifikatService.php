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

    /** Render Sertifikat Kelulusan ke binary PDF (A4 Landscape) */
    public function renderSertifikatPdf(array $sertifikat, array $ortu, ?array $anak): string
    {
        $cfg = $this->pengaturanModel->getAllMap();

        $html = view('kelas_orang_tua/peserta/pdf/sertifikat', [
            'sertifikat'    => $sertifikat,
            'ortu'          => $ortu,
            'anak'          => $anak,
            'penandatangan' => $cfg['penandatangan_sertifikat'] ?? 'Tim E-Asfarm FKIK Universitas Alma Ata',
            'jabatan'       => $cfg['jabatan_penandatangan'] ?? 'Koordinator Program Edukasi Kesehatan Keluarga',
            'urlVerifikasi' => base_url('kelas-orang-tua/verifikasi/' . $sertifikat['kode_verifikasi']),
        ]);

        return $this->generatePdf($html, 'A4', 'landscape');
    }

    /** Render Kartu Kontrol Tumbuh Kembang & Swamedikasi ke PDF (A4 Portrait) */
    public function renderKartuKontrolPdf(array $ortu, array $anak, array $riwayatTkb, array $riwayatSwamedikasi): string
    {
        $html = view('kelas_orang_tua/peserta/pdf/kartu_kontrol', [
            'ortu'               => $ortu,
            'anak'               => $anak,
            'riwayatTkb'         => $riwayatTkb,
            'riwayatSwamedikasi' => $riwayatSwamedikasi,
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
