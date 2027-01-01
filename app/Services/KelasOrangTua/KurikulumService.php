<?php

namespace App\Services\KelasOrangTua;

use App\Models\KelasOrangTua\ModulMingguanModel;
use App\Models\KelasOrangTua\PengaturanModel;
use App\Models\KelasOrangTua\ProgresMateriModel;
use App\Models\KelasOrangTua\RiwayatKuisModel;
use App\Models\KelasOrangTua\SertifikatModel;
use App\Models\KelasOrangTua\SoalKuisModel;

class KurikulumService
{
    public function __construct(
        private ModulMingguanModel $modulModel = new ModulMingguanModel(),
        private ProgresMateriModel $progresModel = new ProgresMateriModel(),
        private SoalKuisModel $soalModel = new SoalKuisModel(),
        private RiwayatKuisModel $riwayatModel = new RiwayatKuisModel(),
        private PengaturanModel $pengaturanModel = new PengaturanModel(),
        private SertifikatModel $sertifikatModel = new SertifikatModel(),
    ) {
    }

    /**
     * Tentukan daftar jenis materi yang tersedia & wajib diselesaikan pada suatu modul.
     * Media opsional yang belum diunggah Admin tidak menghalangi peserta.
     *
     * @return list<string>
     */
    public function getMateriWajib(array $modul): array
    {
        $wajib = [];

        if (trim((string) ($modul['konten_artikel'] ?? '')) !== '' || trim((string) ($modul['file_artikel'] ?? '')) !== '') {
            $wajib[] = 'artikel';
        }
        if (trim((string) ($modul['file_poster'] ?? '')) !== '') {
            $wajib[] = 'poster';
        }
        if (trim((string) ($modul['url_video'] ?? '')) !== '') {
            $wajib[] = 'video';
        }

        return $wajib;
    }

    /** Cek apakah modul ke-N terbuka untuk orang tua (server-side sequential locking) */
    public function apakahModulTerbuka(int $orangTuaId, int $modulId): bool
    {
        $semuaModul = $this->modulModel
            ->where('status_konten', 'aktif')
            ->orderBy('nomor_minggu', 'ASC')
            ->findAll();

        $indexTarget = null;
        foreach ($semuaModul as $idx => $m) {
            if ((int) $m['id'] === $modulId) {
                $indexTarget = $idx;
                break;
            }
        }

        if ($indexTarget === null) {
            return false;
        }
        if ($indexTarget === 0) {
            return true;
        }

        $modulSebelumnyaId = (int) $semuaModul[$indexTarget - 1]['id'];
        return $this->riwayatModel
            ->where('orang_tua_id', $orangTuaId)
            ->where('modul_id', $modulSebelumnyaId)
            ->where('lulus', 1)
            ->countAllResults() > 0;
    }

    /** Cek apakah seluruh materi yang tersedia pada modul sudah ditandai selesai */
    public function apakahSemuaMateriSelesai(int $orangTuaId, int $modulId): bool
    {
        $modul = $this->modulModel->find($modulId);
        if (! $modul) {
            return false;
        }

        $materiWajib = $this->getMateriWajib($modul);
        if (empty($materiWajib)) {
            return false;
        }

        $selesaiRows = $this->progresModel
            ->select('jenis_materi')
            ->where('orang_tua_id', $orangTuaId)
            ->where('modul_id', $modulId)
            ->where('selesai_pada IS NOT NULL', null, false)
            ->whereIn('jenis_materi', $materiWajib)
            ->findAll();

        return count($selesaiRows) >= count($materiWajib);
    }

    /** Ambil batas lulus efektif: override modul -> global setting -> default 70 */
    public function getBatasLulusEfektif(array $modul): float
    {
        if (isset($modul['skor_minimal_lulus']) && $modul['skor_minimal_lulus'] !== null && $modul['skor_minimal_lulus'] !== '') {
            return (float) $modul['skor_minimal_lulus'];
        }
        return (float) $this->pengaturanModel->getNilai('skor_minimal_lulus', '70');
    }

    /** Catat peserta membuka konten (wajib sebelum tandai selesai) */
    public function catatBukaMateri(int $orangTuaId, int $modulId, string $jenisMateri): array
    {
        if (! in_array($jenisMateri, ['artikel', 'poster', 'video'], true)) {
            throw new \InvalidArgumentException('Jenis materi tidak valid.');
        }

        $modul = $this->modulModel->where('status_konten', 'aktif')->find($modulId);
        if (! $modul || ! $this->apakahModulTerbuka($orangTuaId, $modulId)) {
            throw new \RuntimeException('Modul masih terkunci atau tidak aktif.');
        }

        $existing = $this->progresModel->where([
            'orang_tua_id' => $orangTuaId,
            'modul_id'     => $modulId,
            'jenis_materi' => $jenisMateri,
        ])->first();

        $now = date('Y-m-d H:i:s');
        if (! $existing) {
            try {
                $this->progresModel->insert([
                    'orang_tua_id' => $orangTuaId,
                    'modul_id'     => $modulId,
                    'jenis_materi' => $jenisMateri,
                    'dibuka_pada'  => $now,
                    'selesai_pada' => null,
                ]);
                return ['dibuka_pada' => $now, 'selesai_pada' => null];
            } catch (\Throwable $e) {
                // Request paralel telah lebih dulu menyisipkan baris progres
                $existing = $this->progresModel->where([
                    'orang_tua_id' => $orangTuaId,
                    'modul_id'     => $modulId,
                    'jenis_materi' => $jenisMateri,
                ])->first();
                if (! $existing) {
                    throw $e;
                }
            }
        }

        return [
            'dibuka_pada'  => $existing['dibuka_pada'],
            'selesai_pada' => $existing['selesai_pada'],
        ];
    }

    /** Tandai materi selesai setelah dibuka_pada terisi */
    public function tandaiSelesaiMateri(int $orangTuaId, int $modulId, string $jenisMateri): array
    {
        if (! in_array($jenisMateri, ['artikel', 'poster', 'video'], true)) {
            throw new \InvalidArgumentException('Jenis materi tidak valid.');
        }

        $modul = $this->modulModel->where('status_konten', 'aktif')->find($modulId);
        if (! $modul || ! $this->apakahModulTerbuka($orangTuaId, $modulId)) {
            throw new \RuntimeException('Modul masih terkunci atau tidak aktif.');
        }

        $existing = $this->progresModel->where([
            'orang_tua_id' => $orangTuaId,
            'modul_id'     => $modulId,
            'jenis_materi' => $jenisMateri,
        ])->first();

        if (! $existing || empty($existing['dibuka_pada'])) {
            throw new \RuntimeException('Anda harus membuka dan mempelajari materi terlebih dahulu sebelum menandainya selesai.');
        }

        $now = date('Y-m-d H:i:s');
        if (empty($existing['selesai_pada'])) {
            $this->progresModel->update($existing['id'], ['selesai_pada' => $now]);
        } else {
            $now = $existing['selesai_pada'];
        }

        return [
            'selesai_pada'        => $now,
            'semua_materi_selesai' => $this->apakahSemuaMateriSelesai($orangTuaId, $modulId),
        ];
    }

    /** Evaluasi jawaban kuis fleksibel (dinamis 1..N soal & bobot otomatis/custom) */
    public function evaluasiDanSimpanKuis(int $orangTuaId, int $modulId, array $jawabanUser): array
    {
        $modul = $this->modulModel->where('status_konten', 'aktif')->find($modulId);
        if (! $modul || ! $this->apakahModulTerbuka($orangTuaId, $modulId)) {
            throw new \RuntimeException('Modul terkunci atau tidak ditemukan.');
        }

        if (! $this->apakahSemuaMateriSelesai($orangTuaId, $modulId)) {
            throw new \RuntimeException('Selesaikan seluruh materi yang tersedia pada minggu ini terlebih dahulu.');
        }

        $daftarSoal = $this->soalModel
            ->where('modul_id', $modulId)
            ->where('aktif', 1)
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        if (empty($daftarSoal)) {
            throw new \RuntimeException('Soal kuis belum tersedia untuk minggu ini.');
        }

        $pakaiBobotCustom = array_reduce($daftarSoal, static fn ($c, $s) => $c || ($s['bobot'] !== null && $s['bobot'] !== ''), false);
        $totalBobot       = 0.0;
        $bobotBenar       = 0.0;
        $jumlahBenar      = 0;
        $detail           = [];

        foreach ($daftarSoal as $soal) {
            $sid     = (int) $soal['id'];
            $bobot   = $pakaiBobotCustom ? (float) ($soal['bobot'] ?? 0) : 1.0;
            $dipilih = strtoupper(trim((string) ($jawabanUser[$sid] ?? '')));
            $benar   = ($dipilih === $soal['kunci_jawaban']);

            $totalBobot += $bobot;
            if ($benar) {
                $jumlahBenar++;
                $bobotBenar += $bobot;
            }

            $detail[] = [
                'soal_id'       => $sid,
                'kode_soal'     => $soal['kode_soal'],
                'jawaban_user'  => $dipilih,
                'kunci_jawaban' => $soal['kunci_jawaban'],
                'benar'         => $benar,
                'pembahasan'    => $soal['pembahasan'],
            ];
        }

        $skorPersen = $totalBobot > 0 ? round(($bobotBenar / $totalBobot) * 100, 2) : 0.0;
        $batasLulus = $this->getBatasLulusEfektif($modul);
        $isLulus    = $skorPersen >= $batasLulus ? 1 : 0;

        $db = \Config\Database::connect();
        $db->transStart();

        // Kunci baris peserta agar percobaan_ke & penerbitan sertifikat aman dari submit paralel
        $db->query('SELECT id FROM kot_profil_orang_tua WHERE id = ? FOR UPDATE', [$orangTuaId]);

        $percobaanKe = $this->riwayatModel
            ->where('orang_tua_id', $orangTuaId)
            ->where('modul_id', $modulId)
            ->countAllResults() + 1;

        $this->riwayatModel->insert([
            'orang_tua_id'         => $orangTuaId,
            'modul_id'             => $modulId,
            'percobaan_ke'         => $percobaanKe,
            'total_soal'           => count($daftarSoal),
            'jumlah_benar'         => $jumlahBenar,
            'skor_persen'          => $skorPersen,
            'batas_lulus_saat_itu' => $batasLulus,
            'lulus'                => $isLulus,
            'detail_jawaban_json'  => json_encode($detail, JSON_UNESCAPED_UNICODE),
            'dikerjakan_pada'      => date('Y-m-d H:i:s'),
        ]);

        $sertifikatBaru = false;
        if ($isLulus === 1) {
            $sertifikatBaru = $this->cekDanTerbitkanSertifikat($orangTuaId);
        }

        $db->transComplete();

        return [
            'skor_persen'     => $skorPersen,
            'batas_lulus'     => $batasLulus,
            'lulus'           => (bool) $isLulus,
            'benar'           => $jumlahBenar,
            'total_soal'      => count($daftarSoal),
            'percobaan_ke'    => $percobaanKe,
            'sertifikat_baru' => $sertifikatBaru,
            'pembahasan'      => $detail,
        ];
    }

    /** Terbitkan sertifikat kelulusan otomatis (idempoten, aman terhadap penghapusan baris) */
    public function cekDanTerbitkanSertifikat(int $orangTuaId): bool
    {
        if ($this->sertifikatModel->where('orang_tua_id', $orangTuaId)->first()) {
            return false;
        }

        $modulAktifIds = array_column(
            $this->modulModel->select('id')->where('status_konten', 'aktif')->findAll(),
            'id'
        );

        if (empty($modulAktifIds)) {
            return false;
        }

        $lulusRows = $this->riwayatModel
            ->select('modul_id, MAX(skor_persen) AS skor_terbaik')
            ->where('orang_tua_id', $orangTuaId)
            ->where('lulus', 1)
            ->whereIn('modul_id', $modulAktifIds)
            ->groupBy('modul_id')
            ->findAll();

        if (count($lulusRows) < count($modulAktifIds)) {
            return false;
        }

        $avg = round(array_sum(array_column($lulusRows, 'skor_terbaik')) / count($lulusRows), 2);

        // Gunakan AUTO_INCREMENT ID untuk nomor sertifikat agar bebas race condition & tidak pernah terpakai ulang
        try {
            $tempNomor = 'TMP-' . bin2hex(random_bytes(8));
            $newId     = (int) $this->sertifikatModel->insert([
                'orang_tua_id'        => $orangTuaId,
                'nomor_sertifikat'    => $tempNomor,
                'kode_verifikasi'     => bin2hex(random_bytes(16)),
                'total_modul_selesai' => count($modulAktifIds),
                'rata_rata_skor'      => $avg,
                'diterbitkan_pada'    => date('Y-m-d H:i:s'),
            ], true);

            if ($newId > 0) {
                $this->sertifikatModel->update($newId, [
                    'nomor_sertifikat' => sprintf('EASFARM-KOT-%s-%04d', date('Y'), $newId),
                ]);
                return true;
            }
        } catch (\Throwable $e) {
            // Jika request paralel sudah menerbitkan sertifikat untuk orang_tua_id ini, perlakukan idempoten
            if ($this->sertifikatModel->where('orang_tua_id', $orangTuaId)->first()) {
                return false;
            }
            throw $e;
        }

        return false;
    }

    /** Bangun ringkasan status 12 minggu & tahap untuk dashboard peserta */
    public function getRingkasanKurikulum(int $orangTuaId): array
    {
        $modulList = $this->modulModel
            ->where('status_konten', 'aktif')
            ->orderBy('nomor_minggu', 'ASC')
            ->findAll();

        $progresRows = $this->progresModel->where('orang_tua_id', $orangTuaId)->findAll();
        $progresMap  = [];
        foreach ($progresRows as $p) {
            $progresMap[(int) $p['modul_id']][$p['jenis_materi']] = $p;
        }

        $riwayatRows = $this->riwayatModel
            ->where('orang_tua_id', $orangTuaId)
            ->orderBy('dikerjakan_pada', 'DESC')
            ->findAll();

        $riwayatMap = [];
        foreach ($riwayatRows as $r) {
            $mid = (int) $r['modul_id'];
            if (! isset($riwayatMap[$mid])) {
                $riwayatMap[$mid] = [
                    'lulus'            => false,
                    'skor_terbaik'     => 0.0,
                    'total_percobaan'  => 0,
                    'tanggal_terakhir' => $r['dikerjakan_pada'],
                ];
            }
            $riwayatMap[$mid]['total_percobaan']++;
            if ((float) $r['skor_persen'] > $riwayatMap[$mid]['skor_terbaik']) {
                $riwayatMap[$mid]['skor_terbaik'] = (float) $r['skor_persen'];
            }
            if ((int) $r['lulus'] === 1) {
                $riwayatMap[$mid]['lulus'] = true;
            }
        }

        $soalCounts = [];
        $soalRows   = $this->soalModel->select('modul_id, COUNT(id) as jml')->where('aktif', 1)->groupBy('modul_id')->findAll();
        foreach ($soalRows as $sr) {
            $soalCounts[(int) $sr['modul_id']] = (int) $sr['jml'];
        }

        $tahapGrouped  = [];
        $jumlahLulus   = 0;
        $totalSkor     = 0.0;
        $prevLulus     = true;
        $tahapAktif    = 'Belum ada modul aktif';

        foreach ($modulList as $idx => $m) {
            $mid        = (int) $m['id'];
            $terbuka    = ($idx === 0) ? true : $prevLulus;
            $wajib      = $this->getMateriWajib($m);
            $progModul  = $progresMap[$mid] ?? [];
            $jmlSelesai = 0;

            foreach ($wajib as $jenis) {
                if (! empty($progModul[$jenis]['selesai_pada'])) {
                    $jmlSelesai++;
                }
            }

            $kuisInfo = $riwayatMap[$mid] ?? [
                'lulus'            => false,
                'skor_terbaik'     => null,
                'total_percobaan'  => 0,
                'tanggal_terakhir' => null,
            ];

            if ($kuisInfo['lulus']) {
                $jumlahLulus++;
                $totalSkor += (float) $kuisInfo['skor_terbaik'];
            } elseif ($terbuka && $tahapAktif === 'Belum ada modul aktif') {
                $tahapAktif = $m['nama_tahap'];
            }

            $item = [
                'modul'                => $m,
                'terbuka'              => $terbuka,
                'materi_wajib'         => $wajib,
                'materi_selesai'       => $jmlSelesai,
                'materi_total'         => count($wajib),
                'semua_materi_selesai' => count($wajib) > 0 && $jmlSelesai >= count($wajib),
                'progres'              => $progModul,
                'kuis'                 => $kuisInfo,
                'jumlah_soal'          => $soalCounts[$mid] ?? 0,
                'batas_lulus'          => $this->getBatasLulusEfektif($m),
            ];

            $tahapKey = (int) $m['nomor_tahap'];
            if (! isset($tahapGrouped[$tahapKey])) {
                $tahapGrouped[$tahapKey] = [
                    'nomor_tahap' => $tahapKey,
                    'nama_tahap'  => $m['nama_tahap'],
                    'fokus_tahap' => $m['fokus_tahap'],
                    'minggu'      => [],
                ];
            }
            $tahapGrouped[$tahapKey]['minggu'][] = $item;
            $prevLulus = $kuisInfo['lulus'];
        }

        $totalModul = count($modulList);
        if ($totalModul > 0 && $jumlahLulus === $totalModul) {
            $tahapAktif = 'Program 12 Minggu Selesai';
        } elseif ($totalModul > 0 && $tahapAktif === 'Belum ada modul aktif') {
            $tahapAktif = $modulList[0]['nama_tahap'];
        }

        return [
            'tahap_list'      => array_values($tahapGrouped),
            'total_modul'     => $totalModul,
            'modul_lulus'     => $jumlahLulus,
            'persen_progres'  => $totalModul > 0 ? round(($jumlahLulus / $totalModul) * 100) : 0,
            'rata_rata_skor'  => $jumlahLulus > 0 ? round($totalSkor / $jumlahLulus, 1) : 0,
            'tahap_aktif'     => $tahapAktif,
            'sertifikat'      => $this->sertifikatModel->where('orang_tua_id', $orangTuaId)->first(),
        ];
    }

    /** Ubah URL YouTube/Vimeo biasa menjadi URL embed aman */
    public static function parseVideoEmbed(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1] . '?rel=0';
        }
        if (preg_match('~^https?://.+\.(mp4|webm)(\?.*)?$~i', $url)) {
            return $url;
        }
        return null;
    }
}
