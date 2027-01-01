<?php

namespace App\Services\KelasOrangTua;

use App\Models\KelasOrangTua\CatatanTumbuhKembangModel;
use App\Models\KelasOrangTua\PengaturanModel;
use App\Models\KelasOrangTua\ProfilAnakModel;

class WhatsappService
{
    public function __construct(
        private PengaturanModel $pengaturanModel = new PengaturanModel(),
        private CatatanTumbuhKembangModel $tkbModel = new CatatanTumbuhKembangModel(),
    ) {
    }

    /** Ambil daftar Apoteker tujuan WA dari kot_pengaturan */
    public function getDaftarApoteker(): array
    {
        $cfg = $this->pengaturanModel->getAllMap();
        return [
            'klinis' => [
                'kode'  => 'klinis',
                'peran' => 'Apoteker Klinis',
                'nama'  => $cfg['wa_apoteker_klinis_nama'] ?? 'apt. Nurul Kusumawardani, M.Farm',
                'nomor' => $this->normalizeWa($cfg['wa_apoteker_klinis_nomor'] ?? '6281902808231'),
            ],
            'etnomedisin' => [
                'kode'  => 'etnomedisin',
                'peran' => 'Apoteker Etnomedisin',
                'nama'  => $cfg['wa_apoteker_etnomedisin_nama'] ?? 'apt. Emelda, M.Farm',
                'nomor' => $this->normalizeWa($cfg['wa_apoteker_etnomedisin_nomor'] ?? '6285752334536'),
            ],
        ];
    }

    /** Bangun pesan teks dan URL wa.me terenkode dari catatan swamedikasi */
    public function buatTautanKonsultasi(array $ortu, array $anak, array $catatan): array
    {
        $apotekerMap = $this->getDaftarApoteker();
        $kode        = $catatan['target_apoteker_kode'] ?? 'klinis';
        $target      = $apotekerMap[$kode] ?? $apotekerMap['klinis'];

        $tkbTerakhir = $this->tkbModel
            ->where('anak_id', (int) $anak['id'])
            ->orderBy('tanggal_pengukuran', 'DESC')
            ->first();

        $usiaBulan = ProfilAnakModel::hitungUsiaBulan($anak['tanggal_lahir'], $catatan['tanggal_pencatatan'] ?? null);

        $keluhan = $this->decodeList($catatan['keluhan_json'] ?? '[]');
        if (! empty($catatan['keluhan_lainnya'])) {
            $keluhan[] = $catatan['keluhan_lainnya'];
        }

        $etno     = $this->decodeList($catatan['etnomedisin_json'] ?? '[]');
        $herbal   = $this->decodeList($catatan['herbal_json'] ?? '[]');
        $cekKlik  = $this->decodeList($catatan['cek_klik_json'] ?? '[]');

        $etnoLengkap = $etno;
        if (! empty($catatan['etnomedisin_lainnya'])) {
            $etnoLengkap[] = trim((string) $catatan['etnomedisin_lainnya']);
        }
        $herbalLengkap = $herbal;
        if (! empty($catatan['herbal_lainnya'])) {
            $herbalLengkap[] = trim((string) $catatan['herbal_lainnya']);
        }

        $defaultTemplate = "Assalamualaikum / Selamat pagi Apoteker E-Asfarm,\n\n"
            . "Saya ingin berkonsultasi mengenai penggunaan obat dan perawatan anak dari Kelas Orang Tua E-Asfarm:\n\n"
            . "Data Anak\n"
            . "- Nama Orang Tua : {nama_ortu}\n"
            . "- Nama Anak : {nama_anak} ({usia_bulan} bulan)\n"
            . "- Riwayat Alergi : {riwayat_alergi}\n"
            . "- BB / TB Terakhir : {bb_kg} kg / {tb_cm} cm\n\n"
            . "Catatan Keluhan & Terapi ({tanggal})\n"
            . "- Jenis Laporan : {periode_laporan}\n"
            . "- Keluhan : {keluhan_dipilih} (selama {lama_hari} hari)\n"
            . "- Obat Apotek : {obat_kimia}\n"
            . "- Alat Takar : {alat_takar}\n"
            . "- Antibiotik : {status_antibiotik}\n"
            . "- Perawatan Luar : {etnomedisin_lengkap}\n"
            . "- Herbal Diminum : {herbal_lengkap}\n"
            . "- Status Cek KLIK : {cek_klik_status}\n\n"
            . "Mohon arahan apakah penggunaan obat dan perawatan tersebut sudah aman dan tepat untuk anak saya. Terima kasih.";

        $savedTemplate = trim((string) $this->pengaturanModel->getNilai('template_pesan_wa', ''));
        $template      = $savedTemplate !== '' ? $savedTemplate : $defaultTemplate;

        $replacements = [
            '{nama_ortu}'           => $ortu['nama_ortu'] ?? '-',
            '{nama_anak}'           => $anak['nama_anak'] ?? '-',
            '{usia_bulan}'          => (string) $usiaBulan,
            '{riwayat_alergi}'      => ! empty($anak['riwayat_alergi']) ? $anak['riwayat_alergi'] : 'Tidak ada',
            '{periode_laporan}'     => $catatan['jenis_pengisian'] ?? '-',
            '{tanggal}'             => $catatan['tanggal_pencatatan'] ?? date('Y-m-d'),
            '{bb_kg}'               => $tkbTerakhir ? (string) $tkbTerakhir['berat_badan_kg'] : '-',
            '{tb_cm}'               => $tkbTerakhir ? (string) $tkbTerakhir['tinggi_badan_cm'] : '-',
            '{lama_hari}'           => (string) ($catatan['lama_keluhan_hari'] ?? 0),
            '{keluhan_dipilih}'     => ! empty($keluhan) ? implode(', ', $keluhan) : '-',
            '{obat_kimia}'          => trim((string) ($catatan['obat_kimia'] ?? 'Tidak ada')),
            '{alat_takar}'          => $catatan['alat_takar'] ?? '-',
            '{status_antibiotik}'   => $catatan['status_antibiotik'] ?? '-',
            '{etnomedisin_lengkap}' => ! empty($etnoLengkap) ? implode(', ', $etnoLengkap) : 'Tidak ada',
            '{herbal_lengkap}'      => ! empty($herbalLengkap) ? implode(', ', $herbalLengkap) : 'Tidak ada',
            '{etnomedisin_dipilih}' => ! empty($etno) ? implode(', ', $etno) : 'Tidak ada',
            '{etnomedisin_lainnya}' => ! empty($catatan['etnomedisin_lainnya']) ? '(' . $catatan['etnomedisin_lainnya'] . ')' : '',
            '{herbal_dipilih}'      => ! empty($herbal) ? implode(', ', $herbal) : 'Tidak ada',
            '{herbal_lainnya}'      => ! empty($catatan['herbal_lainnya']) ? '(' . $catatan['herbal_lainnya'] . ')' : '',
            '{cek_klik_status}'     => ! empty($cekKlik) ? implode(', ', $cekKlik) : 'Belum dicek',
        ];

        $pesan = strtr($template, $replacements);
        $url   = 'https://wa.me/' . $target['nomor'] . '?text=' . rawurlencode($pesan);

        return [
            'url'            => $url,
            'pesan'          => $pesan,
            'apoteker_nama'  => $target['nama'],
            'apoteker_nomor' => $target['nomor'],
        ];
    }

    private function decodeList(string|array $json): array
    {
        if (is_array($json)) {
            return $json;
        }
        $decoded = json_decode($json, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function normalizeWa(string $nomor): string
    {
        $digits = preg_replace('/[^0-9]/', '', $nomor) ?? '';
        if (str_starts_with($digits, '6208')) {
            return '628' . substr($digits, 4);
        }
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        if ($digits !== '' && ! str_starts_with($digits, '62')) {
            return '62' . $digits;
        }
        return $digits;
    }
}
