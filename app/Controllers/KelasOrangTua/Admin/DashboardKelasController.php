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
        $statusFilter  = (string) ($this->request->getGet('status') ?? '');

        $totalModulAktif = (new ModulMingguanModel())->where('status_konten', 'aktif')->countAllResults();
        $pesertaList     = $this->queryPesertaMonitoring($isSuperAdmin, $padukuhanId, $statusFilter, $totalModulAktif);

        $totalPeserta  = count($pesertaList);
        $totalLulus    = 0;
        $sumSkor       = 0.0;
        $countWithSkor = 0;

        foreach ($pesertaList as $p) {
            if (! empty($p['nomor_sertifikat'])) {
                $totalLulus++;
            }
            if ($p['rata_skor'] !== null) {
                $sumSkor += (float) $p['rata_skor'];
                $countWithSkor++;
            }
        }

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
            'totalModulAktif' => $totalModulAktif,
            'pesertaList'     => $pesertaList,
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
        $totalModulAktif = (new ModulMingguanModel())->where('status_konten', 'aktif')->countAllResults();

        $pesertaData = $this->queryPesertaMonitoring($isSuperAdmin, $padukuhanId, '', $totalModulAktif);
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

    private function queryPesertaMonitoring(bool $isSuperAdmin, mixed $padukuhanId, string $statusFilter, int $totalModulAktif): array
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

        $result = [];
        foreach ($rows as $row) {
            $oid       = (int) $row['id'];
            $anak      = $anakMap[$oid] ?? null;
            $jmlLulus  = $lulusMap[$oid]['count'] ?? 0;
            $rataSkor  = $jmlLulus > 0 ? round($lulusMap[$oid]['sum'] / $jmlLulus, 1) : null;
            $persen    = $totalModulAktif > 0 ? round(($jmlLulus / $totalModulAktif) * 100) : 0;

            $row['nama_anak']   = $anak['nama_anak'] ?? '-';
            $row['usia_bulan']  = $anak ? ProfilAnakModel::hitungUsiaBulan($anak['tanggal_lahir']) : null;
            $row['modul_lulus'] = $jmlLulus;
            $row['persen']      = $persen;
            $row['rata_skor']   = $rataSkor;

            if ($statusFilter === 'lulus' && empty($row['nomor_sertifikat'])) {
                continue;
            }
            if ($statusFilter === 'berjalan' && ! empty($row['nomor_sertifikat'])) {
                continue;
            }

            $result[] = $row;
        }

        return $result;
    }
}
