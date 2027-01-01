<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KelasOrangTua\ModulMingguanModel;
use App\Models\KelasOrangTua\ProfilAnakModel;
use App\Models\KelasOrangTua\ProfilOrangTuaModel;
use App\Models\KelasOrangTua\SertifikatModel;
use App\Models\Monitoring\KunjunganModel;
use App\Models\Monitoring\MonitoringIbuHamilModel;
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
use App\Models\MonitoringBalita\MonitoringBalitaModel;
use App\Models\MonitoringRemaja\KunjunganRemajaAnemiaModel;
use App\Models\MonitoringRemaja\KunjunganRemajaAntropometriModel;
use App\Models\MonitoringRemaja\KunjunganRemajaGayaHidupModel;
use App\Models\MonitoringRemaja\KunjunganRemajaHaidModel;
use App\Models\MonitoringRemaja\KunjunganRemajaModel;
use App\Models\MonitoringRemaja\KunjunganRemajaSuplementasiModel;
use App\Models\MonitoringRemaja\KunjunganRemajaSwamedikasModel;
use App\Models\MonitoringRemaja\MonitoringRemajaIdentitasModel;
use App\Models\MonitoringRemaja\MonitoringRemajaModel;
use App\Models\PadukuhanModel;
use App\Models\UserModel;
use App\Services\Monitoring\UserExportService;

class UserDetailController extends BaseController
{
    private function canAccessUser(?array $user): bool
    {
        if (! $user) {
            return false;
        }
        if (session()->get('role') === 'superadmin') {
            return true;
        }
        $adminPadId = (int) session()->get('padukuhan_id');
        return $adminPadId > 0
            && ($user['role'] ?? '') === 'pengguna'
            && (int) ($user['padukuhan_id'] ?? 0) === $adminPadId;
    }

    private function resolveExportAdminInfo(array $patient): array
    {
        $db      = \Config\Database::connect();
        $padNama = '-';
        if (! empty($patient['padukuhan_id'])) {
            $pad     = $db->table('padukuhan')->where('id', (int) $patient['padukuhan_id'])->get()->getRowArray();
            $padNama = $pad['nama_padukuhan'] ?? '-';
        }
        $sessionUserId = (int) (session()->get('user_id') ?? 0);
        if ($sessionUserId > 0) {
            $adm = (new UserModel())->find($sessionUserId);
            return [
                'username'       => $adm['username'] ?? (session()->get('username') ?? 'Admin'),
                'phone_number'   => $adm['phone_number'] ?? '-',
                'nama_padukuhan' => $padNama,
            ];
        }
        return [
            'username'       => session()->get('username') ?? 'SuperAdmin',
            'phone_number'   => '-',
            'nama_padukuhan' => $padNama,
        ];
    }

    public function index($userId)
    {
        $user = (new UserModel())->find($userId);
        if (! $this->canAccessUser($user)) {
            return redirect()->to('/admin/dashboard')->with('error', 'User tidak ditemukan atau akses ditolak');
        }

        $padukuhan = ! empty($user['padukuhan_id']) ? (new PadukuhanModel())->find($user['padukuhan_id']) : null;

        // Ibu Hamil
        $monitoringIbuHamil = (new MonitoringIbuHamilModel())->getByUserId($userId);
        $identitasIbuHamil  = null;
        $riwayatIbuHamil    = null;
        $skriningIbuHamil   = null;
        $kunjunganIbuHamil  = [];
        if ($monitoringIbuHamil) {
            $identitasIbuHamil = (new MonitoringIdentitasModel())->where('monitoring_id', $monitoringIbuHamil['id'])->first();
            $riwayatIbuHamil   = (new MonitoringRiwayatPenyakitModel())->where('monitoring_id', $monitoringIbuHamil['id'])->first();
            $skriningIbuHamil  = (new MonitoringSkriningModel())->where('monitoring_id', $monitoringIbuHamil['id'])->first();
            $kunjunganIbuHamil = (new KunjunganModel())->getWithDetails($monitoringIbuHamil['id']);
        }

        // Balita & Anak
        $monitoringBalita = (new MonitoringBalitaModel())->where('user_id', $userId)->first();
        $identitasBalita  = null;
        $kunjunganBalita  = [];
        if ($monitoringBalita) {
            $identitasBalita = (new MonitoringBalitaIdentitasModel())->where('monitoring_balita_id', $monitoringBalita['id'])->first();
            $kunjunganBalita = (new KunjunganBalitaModel())->where('monitoring_balita_id', $monitoringBalita['id'])->orderBy('kunjungan_ke', 'ASC')->findAll();
            foreach ($kunjunganBalita as &$k) {
                $k['keluhan']      = (new KunjunganBalitaKeluhanModel())->where('kunjungan_balita_id', $k['id'])->first();
                $k['gizi']         = (new KunjunganBalitaGiziModel())->where('kunjungan_balita_id', $k['id'])->first();
                $k['kpsp']         = (new KunjunganBalitaKpspModel())->where('kunjungan_balita_id', $k['id'])->first();
                $k['antropometri'] = (new KunjunganBalitaAntropometriModel())->where('kunjungan_balita_id', $k['id'])->first();
                $k['imunisasi']    = (new KunjunganBalitaImunisasiModel())->where('kunjungan_balita_id', $k['id'])->first();
                $k['swamedikasi']  = (new KunjunganBalitaSwamedikasModel())->where('kunjungan_balita_id', $k['id'])->first();
            }
            unset($k);
        }

        // Remaja
        $monitoringRemaja = (new MonitoringRemajaModel())->where('user_id', $userId)->first();
        $identitasRemaja  = null;
        $kunjunganRemaja  = [];
        if ($monitoringRemaja) {
            $identitasRemaja = (new MonitoringRemajaIdentitasModel())->where('monitoring_id', $monitoringRemaja['id'])->first();
            $kunjunganRemaja = (new KunjunganRemajaModel())->where('monitoring_id', $monitoringRemaja['id'])->orderBy('kunjungan_ke', 'ASC')->findAll();
            foreach ($kunjunganRemaja as &$k) {
                $k['anemia']       = (new KunjunganRemajaAnemiaModel())->where('kunjungan_id', $k['id'])->first();
                $k['haid']         = (new KunjunganRemajaHaidModel())->where('kunjungan_id', $k['id'])->first();
                $k['suplementasi'] = (new KunjunganRemajaSuplementasiModel())->where('kunjungan_id', $k['id'])->first();
                $k['antropometri'] = (new KunjunganRemajaAntropometriModel())->where('kunjungan_id', $k['id'])->first();
                $k['gaya_hidup']   = (new KunjunganRemajaGayaHidupModel())->where('kunjungan_id', $k['id'])->first();
                $k['swamedikasi']  = (new KunjunganRemajaSwamedikasModel())->where('kunjungan_id', $k['id'])->first();
            }
            unset($k);
        }

        // Kelas Orang Tua
        $kotRingkasan = null;
        $kotOrtu      = (new ProfilOrangTuaModel())->where('user_id', (int) $userId)->first();
        if ($kotOrtu) {
            $kotAnak    = (new ProfilAnakModel())->getAnakUtama((int) $kotOrtu['id']);
            $kotSert    = (new SertifikatModel())->where('orang_tua_id', (int) $kotOrtu['id'])->first();
            $db         = \Config\Database::connect();
            $lulusCount = (int) $db->table('kot_riwayat_kuis rk')
                ->select('COUNT(DISTINCT rk.modul_id) as jml')
                ->join('kot_modul_mingguan m', 'm.id = rk.modul_id')
                ->where('m.status_konten', 'aktif')
                ->where('m.dihapus_pada IS NULL', null, false)
                ->where('rk.orang_tua_id', (int) $kotOrtu['id'])
                ->where('rk.lulus', 1)
                ->get()->getRow('jml');
            $totalModul = (int) (new ModulMingguanModel())->where('status_konten', 'aktif')->countAllResults();

            $kotRingkasan = [
                'status_aktif'     => (int) ($kotOrtu['status_aktif'] ?? 1),
                'nama_anak'        => $kotAnak['nama_anak'] ?? '-',
                'modul_lulus'      => $lulusCount,
                'total_modul'      => $totalModul,
                'nomor_sertifikat' => $kotSert['nomor_sertifikat'] ?? null,
            ];
        }

        return view('admin/user-detail', [
            'title'            => 'Detail Pasien',
            'user'             => $user,
            'padukuhan'        => $padukuhan,
            'kotRingkasan'     => $kotRingkasan,
            'monitoring'       => $monitoringIbuHamil,
            'identitas'        => $identitasIbuHamil,
            'riwayat'          => $riwayatIbuHamil,
            'skrining'         => $skriningIbuHamil,
            'kunjunganList'    => $kunjunganIbuHamil,
            'monitoringBalita' => $monitoringBalita,
            'identitasBalita'  => $identitasBalita,
            'kunjunganBalita'  => $kunjunganBalita,
            'monitoringRemaja' => $monitoringRemaja,
            'identitasRemaja'  => $identitasRemaja,
            'kunjunganRemaja'  => $kunjunganRemaja,
        ]);
    }

    public function exportPdf($userId)
    {
        $user = (new UserModel())->find($userId);
        if (! $this->canAccessUser($user)) {
            return redirect()->to('/admin/dashboard')->with('error', 'User tidak ditemukan atau akses ditolak');
        }
        $padukuhan = ! empty($user['padukuhan_id']) ? (new PadukuhanModel())->find($user['padukuhan_id']) : null;
        (new UserExportService())->streamLastVisitPdf($user, $padukuhan);
    }

    public function exportExcel($userId)
    {
        $user = (new UserModel())->find($userId);
        if (! $this->canAccessUser($user)) {
            return redirect()->to('/admin/dashboard')->with('error', 'User tidak ditemukan atau akses ditolak');
        }
        $padukuhan = ! empty($user['padukuhan_id']) ? (new PadukuhanModel())->find($user['padukuhan_id']) : null;
        (new UserExportService())->streamLastVisitExcel($user, $padukuhan);
    }

    public function exportAllCategoriesPdf($userId)
    {
        $user = (new UserModel())->find($userId);
        if (! $this->canAccessUser($user)) {
            return redirect()->to('/admin/dashboard')->with('error', 'User tidak ditemukan atau akses ditolak');
        }
        (new UserExportService())->streamAllCategoriesPdf($user, $this->resolveExportAdminInfo($user));
    }

    public function exportAllCategoriesExcel($userId)
    {
        $user = (new UserModel())->find($userId);
        if (! $this->canAccessUser($user)) {
            return redirect()->to('/admin/dashboard')->with('error', 'User tidak ditemukan atau akses ditolak');
        }
        (new UserExportService())->streamAllCategoriesExcel($user, $this->resolveExportAdminInfo($user));
    }
}
