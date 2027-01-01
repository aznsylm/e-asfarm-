<?php

namespace App\Controllers\KelasOrangTua\Admin;

use App\Controllers\BaseController;
use App\Models\KelasOrangTua\ModulMingguanModel;
use App\Models\KelasOrangTua\ProfilAnakModel;
use App\Models\PadukuhanModel;
use App\Services\KelasOrangTua\EksporKelasService;

class DashboardKelasController extends BaseController
{
    public function index()
    {
        $role          = session()->get('role');
        $isSuperAdmin  = ($role === 'superadmin');
        $padukuhanId   = $isSuperAdmin
            ? ($this->request->getGet('padukuhan_id') !== null && $this->request->getGet('padukuhan_id') !== '' ? $this->request->getGet('padukuhan_id') : null)
            : (int) session()->get('padukuhan_id');
        $statusFilter    = (string) ($this->request->getGet('status') ?? '');
        $keaktifanFilter = (string) ($this->request->getGet('keaktifan') ?? '');
        $search          = trim((string) ($this->request->getGet('q') ?? ''));

        $totalModulAktif = (new ModulMingguanModel())->where('status_konten', 'aktif')->countAllResults();
        $allPeserta      = $this->queryPesertaMonitoring($isSuperAdmin, $padukuhanId, $statusFilter, $totalModulAktif, $search, $keaktifanFilter);

        $totalPeserta  = count($allPeserta);
        $totalLulus    = 0;
        $sumSkor       = 0.0;
        $countWithSkor = 0;

        foreach ($allPeserta as $p) {
            if (($p['status_keaktifan'] ?? '') === 'lulus') {
                $totalLulus++;
            }
            if ($p['rata_skor'] !== null) {
                $sumSkor += (float) $p['rata_skor'];
                $countWithSkor++;
            }
        }

        $perPage     = 10;
        $totalPages  = max(1, (int) ceil($totalPeserta / $perPage));
        $currentPage = min($totalPages, max(1, (int) ($this->request->getGet('page') ?? 1)));
        $pesertaList = array_slice($allPeserta, ($currentPage - 1) * $perPage, $perPage);
        $pagerLinks  = $totalPeserta > $perPage ? \Config\Services::pager()->makeLinks($currentPage, $perPage, $totalPeserta, 'bootstrap_pagination') : '';

        $padukuhanList = $isSuperAdmin
            ? (new PadukuhanModel())->orderBy('nama_padukuhan', 'ASC')->findAll()
            : [];

        return view('kelas_orang_tua/admin/monitoring', [
            'title'           => 'Monitoring Kelas Orang Tua',
            'breadcrumb'      => 'Monitoring Kelas',
            'isSuperAdmin'    => $isSuperAdmin,
            'padukuhanList'   => $padukuhanList,
            'selectedPad'     => $padukuhanId,
            'statusFilter'    => $statusFilter,
            'keaktifanFilter' => $keaktifanFilter,
            'search'          => $search,
            'totalModulAktif' => $totalModulAktif,
            'pesertaList'     => $pesertaList,
            'currentPage'     => $currentPage,
            'pagerLinks'      => $pagerLinks,
            'stats'           => [
                'total_peserta' => $totalPeserta,
                'total_lulus'   => $totalLulus,
                'rata_skor'     => $countWithSkor > 0 ? round($sumSkor / $countWithSkor, 1) : 0,
            ],
        ]);
    }

    public function eksporExcel()
    {
        $role            = session()->get('role');
        $isSuperAdmin    = ($role === 'superadmin');
        $padukuhanId     = $isSuperAdmin
            ? ($this->request->getGet('padukuhan_id') !== null && $this->request->getGet('padukuhan_id') !== '' ? $this->request->getGet('padukuhan_id') : null)
            : (int) session()->get('padukuhan_id');
        $statusFilter    = (string) ($this->request->getGet('status') ?? '');
        $keaktifanFilter = (string) ($this->request->getGet('keaktifan') ?? '');
        $search          = trim((string) ($this->request->getGet('q') ?? ''));
        $totalModulAktif = (new ModulMingguanModel())->where('status_konten', 'aktif')->countAllResults();

        $pesertaData = $this->queryPesertaMonitoring($isSuperAdmin, $padukuhanId, $statusFilter, $totalModulAktif, $search, $keaktifanFilter);
        $ortuIds     = array_column($pesertaData, 'id');

        // Sheet 1 rows
        $sheet1Rows = [];
        foreach ($pesertaData as $i => $p) {
            $sheet1Rows[] = [
                $i + 1,
                $p['nama_ortu'],
                $p['no_wa'],
                $p['nama_padukuhan'] ?? 'Belum Memilih',
                $p['nama_anak'] ?? '-',
                $p['usia_bulan'] ?? '-',
                (int) $p['status_aktif'] === 1 ? 'Aktif' : 'Nonaktif',
                $p['status_keaktifan_label'] ?? '-',
                $p['modul_lulus'] . ' / ' . $totalModulAktif,
                $p['rata_skor'] !== null ? number_format((float) $p['rata_skor'], 1) . '%' : '-',
                $p['nomor_sertifikat'] ?? 'Belum',
                $p['dibuat_pada'] ?? '-',
            ];
        }

        $db          = \Config\Database::connect();
        $sheet2Rows  = [];
        $sheet3Rows  = [];
        $sheet4Rows  = [];

        if (! empty($ortuIds)) {
            // Sheet 2: Riwayat Kuis
            $kuisQ = $db->table('kot_riwayat_kuis rk')
                ->select('rk.*, o.nama_ortu, p.nama_padukuhan, m.nomor_minggu, m.nama_tahap')
                ->join('kot_profil_orang_tua o', 'o.id = rk.orang_tua_id')
                ->join('users u', 'u.id = o.user_id')
                ->join('padukuhan p', 'p.id = u.padukuhan_id', 'left')
                ->join('kot_modul_mingguan m', 'm.id = rk.modul_id')
                ->where('m.status_konten', 'aktif')
                ->where('m.dihapus_pada IS NULL', null, false)
                ->whereIn('rk.orang_tua_id', $ortuIds)
                ->orderBy('rk.dikerjakan_pada', 'DESC')
                ->get()->getResultArray();

            foreach ($kuisQ as $i => $k) {
                $sheet2Rows[] = [
                    $i + 1,
                    $k['nama_ortu'],
                    $k['nama_padukuhan'] ?? 'Belum Memilih',
                    'Minggu ' . $k['nomor_minggu'],
                    $k['nama_tahap'],
                    $k['percobaan_ke'],
                    $k['jumlah_benar'] . '/' . $k['total_soal'],
                    $k['skor_persen'],
                    $k['batas_lulus_saat_itu'],
                    (int) $k['lulus'] === 1 ? 'Lulus' : 'Belum Lulus',
                    $k['dikerjakan_pada'],
                ];
            }

            // Sheet 3: Tumbuh Kembang
            $tkbQ = $db->table('kot_catatan_tumbuh_kembang t')
                ->select('t.*, a.nama_anak, o.nama_ortu, p.nama_padukuhan')
                ->join('kot_profil_anak a', 'a.id = t.anak_id')
                ->join('kot_profil_orang_tua o', 'o.id = a.orang_tua_id')
                ->join('users u', 'u.id = o.user_id')
                ->join('padukuhan p', 'p.id = u.padukuhan_id', 'left')
                ->where('a.dihapus_pada IS NULL', null, false)
                ->whereIn('o.id', $ortuIds)
                ->orderBy('t.tanggal_pengukuran', 'DESC')
                ->get()->getResultArray();

            foreach ($tkbQ as $i => $t) {
                $sheet3Rows[] = [
                    $i + 1,
                    $t['nama_ortu'],
                    $t['nama_padukuhan'] ?? 'Belum Memilih',
                    $t['nama_anak'],
                    $t['periode_pencatatan'],
                    $t['bulan_pencatatan'],
                    $t['tanggal_pengukuran'],
                    $t['usia_saat_ukur_bulan'],
                    $t['berat_badan_kg'],
                    $t['tinggi_badan_cm'],
                    $t['lingkar_kepala_cm'] ?? '-',
                    $t['frekuensi_ispa'],
                    $t['kondisi_nafsu_makan'],
                    $t['catatan_tambahan'] ?? '',
                ];
            }

            // Sheet 4: Swamedikasi
            $swQ = $db->table('kot_catatan_swamedikasi s')
                ->select('s.*, a.nama_anak, o.nama_ortu, p.nama_padukuhan')
                ->join('kot_profil_anak a', 'a.id = s.anak_id')
                ->join('kot_profil_orang_tua o', 'o.id = a.orang_tua_id')
                ->join('users u', 'u.id = o.user_id')
                ->join('padukuhan p', 'p.id = u.padukuhan_id', 'left')
                ->where('a.dihapus_pada IS NULL', null, false)
                ->whereIn('o.id', $ortuIds)
                ->orderBy('s.tanggal_pencatatan', 'DESC')
                ->get()->getResultArray();

            foreach ($swQ as $i => $s) {
                $kel  = json_decode((string) $s['keluhan_json'], true) ?: [];
                if (! empty($s['keluhan_lainnya'])) {
                    $kel[] = $s['keluhan_lainnya'];
                }
                $etn  = json_decode((string) $s['etnomedisin_json'], true) ?: [];
                $hrb  = json_decode((string) $s['herbal_json'], true) ?: [];
                $klik = json_decode((string) $s['cek_klik_json'], true) ?: [];

                $sheet4Rows[] = [
                    $i + 1,
                    $s['nama_ortu'],
                    $s['nama_padukuhan'] ?? 'Belum Memilih',
                    $s['nama_anak'],
                    $s['jenis_pengisian'],
                    $s['tanggal_pencatatan'],
                    implode(', ', $kel),
                    $s['lama_keluhan_hari'],
                    $s['obat_kimia'],
                    $s['alat_takar'],
                    $s['status_antibiotik'],
                    trim(implode(', ', $etn) . ' ' . ($s['etnomedisin_lainnya'] ?? '')),
                    trim(implode(', ', $hrb) . ' ' . ($s['herbal_lainnya'] ?? '')),
                    implode(', ', $klik),
                    $s['target_apoteker_kode'],
                    $s['wa_dikirim_pada'] ?? 'Belum',
                ];
            }
        }

        $xlsx = (new EksporKelasService())->buildMonitoringXlsx($sheet1Rows, $sheet2Rows, $sheet3Rows, $sheet4Rows);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="Monitoring_Kelas_Orang_Tua_' . date('Ymd_His') . '.xlsx"')
            ->setBody($xlsx);
    }

    private function queryPesertaMonitoring(bool $isSuperAdmin, mixed $padukuhanId, string $statusFilter, int $totalModulAktif, string $search = '', string $keaktifanFilter = ''): array
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('kot_profil_orang_tua o')
            ->select('o.*, u.email, u.padukuhan_id, p.nama_padukuhan, s.nomor_sertifikat, s.diterbitkan_pada')
            ->join('users u', 'u.id = o.user_id')
            ->join('padukuhan p', 'p.id = u.padukuhan_id', 'left')
            ->join('kot_sertifikat s', 's.orang_tua_id = o.id', 'left')
            ->where('u.role', 'pengguna')
            ->where('o.dihapus_pada IS NULL', null, false);

        if (! $isSuperAdmin) {
            if ((int) $padukuhanId > 0) {
                $builder->where('u.padukuhan_id', (int) $padukuhanId);
            } else {
                $builder->where('1 = 0', null, false);
            }
        } elseif ($padukuhanId === 'unassigned') {
            $builder->where('u.padukuhan_id IS NULL', null, false);
        } elseif ($padukuhanId !== null && (int) $padukuhanId > 0) {
            $builder->where('u.padukuhan_id', (int) $padukuhanId);
        }

        $rows = $builder->orderBy('o.dibuat_pada', 'DESC')->get()->getResultArray();
        if (empty($rows)) {
            return [];
        }

        $ortuIds = array_column($rows, 'id');

        // Ambil anak utama
        $anakRows = $db->table('kot_profil_anak')
            ->whereIn('orang_tua_id', $ortuIds)
            ->where('dihapus_pada IS NULL', null, false)
            ->orderBy('anak_utama', 'DESC')
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();

        $anakMap = [];
        foreach ($anakRows as $a) {
            $oid = (int) $a['orang_tua_id'];
            if (! isset($anakMap[$oid])) {
                $anakMap[$oid] = $a;
            }
        }

        // Ambil agregasi kelulusan modul aktif (exclude soft-deleted modul agar progres tidak >100%)
        $lulusRows = $db->table('kot_riwayat_kuis rk')
            ->select('rk.orang_tua_id, rk.modul_id, MAX(rk.skor_persen) as skor_terbaik')
            ->join('kot_modul_mingguan m', 'm.id = rk.modul_id')
            ->where('m.status_konten', 'aktif')
            ->where('m.dihapus_pada IS NULL', null, false)
            ->where('rk.lulus', 1)
            ->whereIn('rk.orang_tua_id', $ortuIds)
            ->groupBy('rk.orang_tua_id, rk.modul_id')
            ->get()->getResultArray();

        $lulusMap = [];
        foreach ($lulusRows as $lr) {
            $oid = (int) $lr['orang_tua_id'];
            $lulusMap[$oid]['count'] = ($lulusMap[$oid]['count'] ?? 0) + 1;
            $lulusMap[$oid]['sum']   = ($lulusMap[$oid]['sum'] ?? 0.0) + (float) $lr['skor_terbaik'];
        }

        // Ambil aktivitas terakhir (kuis atau materi) untuk mendeteksi peserta tidak aktif >14 hari
        $lastActMap = [];
        $kuisLastRows = $db->table('kot_riwayat_kuis')
            ->select('orang_tua_id, MAX(dikerjakan_pada) AS last_at')
            ->whereIn('orang_tua_id', $ortuIds)
            ->groupBy('orang_tua_id')
            ->get()->getResultArray();
        foreach ($kuisLastRows as $kr) {
            $lastActMap[(int) $kr['orang_tua_id']] = strtotime((string) $kr['last_at']) ?: 0;
        }
        $progLastRows = $db->table('kot_progres_materi')
            ->select('orang_tua_id, MAX(COALESCE(selesai_pada, dibuka_pada)) AS last_at', false)
            ->whereIn('orang_tua_id', $ortuIds)
            ->groupBy('orang_tua_id')
            ->get()->getResultArray();
        foreach ($progLastRows as $pr) {
            $oid = (int) $pr['orang_tua_id'];
            $ts  = strtotime((string) $pr['last_at']) ?: 0;
            if ($ts > ($lastActMap[$oid] ?? 0)) {
                $lastActMap[$oid] = $ts;
            }
        }

        $searchLower = mb_strtolower($search);
        $nowTs       = time();
        $result      = [];
        foreach ($rows as $row) {
            $oid       = (int) $row['id'];
            $anak      = $anakMap[$oid] ?? null;
            $jmlLulus  = $lulusMap[$oid]['count'] ?? 0;
            $rataSkor  = $jmlLulus > 0 ? round($lulusMap[$oid]['sum'] / $jmlLulus, 1) : null;
            $persen    = $totalModulAktif > 0 ? round(($jmlLulus / $totalModulAktif) * 100) : 0;

            $anchorDate    = ! empty($row['tanggal_mulai_jadwal']) ? (string) $row['tanggal_mulai_jadwal'] : (string) ($row['dibuat_pada'] ?? 'now');
            $anchorTs      = strtotime($anchorDate) ?: $nowTs;
            $daysSinceJoin = max(0, (int) floor(($nowTs - $anchorTs) / 86400));
            $pekanBerjalan = $totalModulAktif > 0
                ? min($totalModulAktif, max(1, (int) floor($daysSinceJoin / 7) + 1))
                : 1;

            // Jika admin baru mengatur ulang jadwal, hitung ketidakaktifan dari max(lastActivity, resetDate)
            $resetTs        = ! empty($row['tanggal_mulai_jadwal']) ? (strtotime((string) ($row['diubah_pada'] ?? 'now')) ?: $anchorTs) : 0;
            $lastActivityTs = max($lastActMap[$oid] ?? 0, $resetTs, strtotime((string) ($row['dibuat_pada'] ?? 'now')) ?: $nowTs);
            $hariTidakAktif = max(0, (int) floor(($nowTs - $lastActivityTs) / 86400));

            $sudahSelesai = ! empty($row['nomor_sertifikat']) || ($totalModulAktif > 0 && $jmlLulus >= $totalModulAktif);
            if ($sudahSelesai) {
                $keaktifanKode  = 'lulus';
                $keaktifanLabel = 'Selesai (Lulus)';
            } elseif ($hariTidakAktif >= 14) {
                $keaktifanKode  = 'tidak_aktif';
                $keaktifanLabel = 'Tidak Aktif >14 Hari';
            } elseif ($jmlLulus < $pekanBerjalan) {
                $keaktifanKode  = 'tertinggal';
                $keaktifanLabel = 'Tertinggal';
            } else {
                $keaktifanKode  = 'tepat_waktu';
                $keaktifanLabel = 'Tepat Waktu';
            }

            $row['nama_anak']              = $anak['nama_anak'] ?? '-';
            $row['usia_bulan']             = $anak ? ProfilAnakModel::hitungUsiaBulan($anak['tanggal_lahir']) : null;
            $row['modul_lulus']            = $jmlLulus;
            $row['persen']                 = $persen;
            $row['rata_skor']              = $rataSkor;
            $row['pekan_berjalan']         = $pekanBerjalan;
            $row['hari_tidak_aktif']       = $hariTidakAktif;
            $row['status_keaktifan']       = $keaktifanKode;
            $row['status_keaktifan_label'] = $keaktifanLabel;

            if ($statusFilter === 'lulus' && ! $sudahSelesai) {
                continue;
            }
            if ($statusFilter === 'berjalan' && $sudahSelesai) {
                continue;
            }
            if ($keaktifanFilter !== '' && $keaktifanKode !== $keaktifanFilter) {
                continue;
            }

            if ($searchLower !== '') {
                $haystack = mb_strtolower(
                    (string) ($row['nama_ortu'] ?? '') . ' '
                    . (string) ($row['email'] ?? '') . ' '
                    . (string) ($row['no_wa'] ?? '') . ' '
                    . (string) ($row['nama_anak'] ?? '') . ' '
                    . (string) ($row['nama_padukuhan'] ?? '')
                );
                if (mb_strpos($haystack, $searchLower) === false) {
                    continue;
                }
            }

            $result[] = $row;
        }

        return $result;
    }
}
