<?php

namespace App\Controllers\Users;

use App\Controllers\BaseController;
use App\Models\KelasOrangTua\ModulMingguanModel;
use App\Models\KelasOrangTua\ProfilOrangTuaModel;
use App\Models\KelasOrangTua\RiwayatKuisModel;
use App\Models\KelasOrangTua\SertifikatModel;
use App\Models\Monitoring\KunjunganAntropometriModel;
use App\Models\Monitoring\KunjunganKeluhanModel;
use App\Models\Monitoring\KunjunganModel;
use App\Models\Monitoring\MonitoringIbuHamilModel;
use App\Models\Monitoring\MonitoringIdentitasModel;
use App\Models\MonitoringBalita\KunjunganBalitaGiziModel;
use App\Models\MonitoringBalita\KunjunganBalitaImunisasiModel;
use App\Models\MonitoringBalita\KunjunganBalitaKeluhanModel;
use App\Models\MonitoringBalita\KunjunganBalitaModel;
use App\Models\MonitoringBalita\MonitoringBalitaModel;
use App\Models\MonitoringRemaja\KunjunganRemajaAnemiaModel;
use App\Models\MonitoringRemaja\KunjunganRemajaAntropometriModel;
use App\Models\MonitoringRemaja\KunjunganRemajaModel;
use App\Models\MonitoringRemaja\KunjunganRemajaSuplementasiModel;
use App\Models\MonitoringRemaja\MonitoringRemajaModel;
use App\Models\PadukuhanModel;
use App\Models\UserModel;
use App\Services\KelasOrangTua\WhatsappService;

class DashboardController extends BaseController
{
    public function dashboard()
    {
        helper('auth');
        $user    = current_user();
        $userRow = (new UserModel())->select('id, full_name, username, padukuhan_id')->find((int) $user->id);

        $padukuhanName = null;
        if (! empty($userRow['padukuhan_id'])) {
            $pad           = (new PadukuhanModel())->select('nama_padukuhan')->find((int) $userRow['padukuhan_id']);
            $padukuhanName = $pad['nama_padukuhan'] ?? null;
        }

        $dataIbuHamil = (new MonitoringIbuHamilModel())->where('user_id', $user->id)->where('status', 'active')->first();
        $dataBalita   = (new MonitoringBalitaModel())->where('user_id', $user->id)->first();
        $dataRemaja   = (new MonitoringRemajaModel())->where('user_id', $user->id)->where('status', 'active')->first();

        $alerts     = [];
        $visitDates = [];

        // 1. Alert Ibu Hamil
        if ($dataIbuHamil) {
            $lastKunjungan = (new KunjunganModel())->where('monitoring_id', $dataIbuHamil['id'])->orderBy('tanggal_kunjungan', 'DESC')->first();
            $identitas     = (new MonitoringIdentitasModel())->where('monitoring_id', $dataIbuHamil['id'])->first();

            if ($lastKunjungan) {
                $visitDates[] = $lastKunjungan['tanggal_kunjungan'];
                $antropometri = (new KunjunganAntropometriModel())->where('kunjungan_id', $lastKunjungan['id'])->first();
                $keluhan      = (new KunjunganKeluhanModel())->where('kunjungan_id', $lastKunjungan['id'])->first();

                if ($antropometri) {
                    $td = explode('/', (string) $antropometri['tekanan_darah']);
                    if (count($td) === 2 && ((int) $td[0] >= 140 || (int) $td[1] >= 90)) {
                        $alerts[] = ['type' => 'danger', 'message' => 'Tekanan darah tinggi: ' . $antropometri['tekanan_darah'] . ' mmHg. Segera konsultasi dengan tenaga kesehatan.'];
                    }
                    if (! empty($antropometri['lila']) && (float) $antropometri['lila'] < 23.5) {
                        $alerts[] = ['type' => 'warning', 'message' => 'Lingkar lengan atas (LILA) ' . $antropometri['lila'] . ' cm, perlu pemantauan gizi ibu.'];
                    }
                }

                if ($keluhan && ! empty($keluhan['keluhan'])) {
                    $keluhanArray = json_decode((string) $keluhan['keluhan'], true);
                    if (is_array($keluhanArray) && (in_array('Pucat', $keluhanArray, true) || in_array('Pusing', $keluhanArray, true) || in_array('Lemas', $keluhanArray, true))) {
                        $alerts[] = ['type' => 'warning', 'message' => 'Terdapat keluhan yang mengarah ke anemia. Konsultasikan dengan bidan atau dokter.'];
                    }
                }

                if ($identitas && ! empty($identitas['rencana_tanggal_persalinan'])) {
                    $diff = (strtotime($identitas['rencana_tanggal_persalinan']) - strtotime(date('Y-m-d'))) / 86400;
                    if ($diff > 0 && $diff <= 14) {
                        $alerts[] = ['type' => 'info', 'message' => 'Perkiraan tanggal persalinan (HPL) tinggal ' . round($diff) . ' hari lagi.'];
                    }
                }
            }
        }

        // 2. Alert Balita
        if ($dataBalita) {
            $lastKunjunganBalita = (new KunjunganBalitaModel())->where('monitoring_balita_id', $dataBalita['id'])->orderBy('tanggal_kunjungan', 'DESC')->first();

            if ($lastKunjunganBalita) {
                $visitDates[]  = $lastKunjunganBalita['tanggal_kunjungan'];
                $imunisasi     = (new KunjunganBalitaImunisasiModel())->where('kunjungan_balita_id', $lastKunjunganBalita['id'])->first();
                $gizi          = (new KunjunganBalitaGiziModel())->where('kunjungan_balita_id', $lastKunjunganBalita['id'])->first();
                $keluhanBalita = (new KunjunganBalitaKeluhanModel())->where('kunjungan_balita_id', $lastKunjunganBalita['id'])->first();

                if ($imunisasi && isset($imunisasi['status_imunisasi']) && preg_match('/belum|terlewat/i', (string) $imunisasi['status_imunisasi'])) {
                    $alerts[] = ['type' => 'warning', 'message' => 'Imunisasi balita belum lengkap. Jadwalkan ke Posyandu atau Puskesmas.'];
                }
                if ($gizi && isset($gizi['vitamin_a']) && ((string) $gizi['vitamin_a'] === '0' || strtolower((string) $gizi['vitamin_a']) === 'tidak')) {
                    $alerts[] = ['type' => 'warning', 'message' => 'Balita belum tercatat menerima Vitamin A pada kunjungan terakhir.'];
                }
                if ($keluhanBalita && ($keluhanBalita['demam'] || $keluhanBalita['diare'])) {
                    $keluhan = [];
                    if ($keluhanBalita['demam']) {
                        $keluhan[] = 'demam';
                    }
                    if ($keluhanBalita['diare']) {
                        $keluhan[] = 'diare';
                    }
                    $alerts[] = ['type' => 'danger', 'message' => 'Keluhan balita perlu dipantau: ' . implode(', ', $keluhan) . '.'];
                }
            }
        }

        // 3. Alert Remaja
        if ($dataRemaja) {
            $lastKunjunganRemaja = (new KunjunganRemajaModel())->where('monitoring_id', $dataRemaja['id'])->orderBy('tanggal_kunjungan', 'DESC')->first();

            if ($lastKunjunganRemaja) {
                $visitDates[] = $lastKunjunganRemaja['tanggal_kunjungan'];
                $antropometri = (new KunjunganRemajaAntropometriModel())->where('kunjungan_id', $lastKunjunganRemaja['id'])->first();
                $anemia       = (new KunjunganRemajaAnemiaModel())->where('kunjungan_id', $lastKunjunganRemaja['id'])->first();
                $suplementasi = (new KunjunganRemajaSuplementasiModel())->where('kunjungan_id', $lastKunjunganRemaja['id'])->first();

                if ($antropometri && ! empty($antropometri['tekanan_darah'])) {
                    $td = explode('/', (string) $antropometri['tekanan_darah']);
                    if (count($td) === 2 && ((int) $td[0] >= 140 || (int) $td[1] >= 90)) {
                        $alerts[] = ['type' => 'danger', 'message' => 'Tekanan darah tinggi: ' . $antropometri['tekanan_darah'] . ' mmHg.'];
                    }
                }
                if ($suplementasi && ! empty($suplementasi['dapat_ttd']) && (string) ($suplementasi['minum_ttd'] ?? '') === '0') {
                    $alerts[] = ['type' => 'warning', 'message' => 'Tablet Tambah Darah (TTD) belum diminum rutin.'];
                }
                if ($anemia && ! empty($anemia['gejala_anemia'])) {
                    $gejalaList = json_decode((string) $anemia['gejala_anemia'], true);
                    if (is_array($gejalaList)) {
                        $gejalaAktif = array_values(array_filter($gejalaList, static function ($g) {
                            $v = strtolower(trim((string) $g));
                            return $v !== '' && $v !== 'tidak ada';
                        }));
                        if (count($gejalaAktif) > 0) {
                            $alerts[] = ['type' => 'warning', 'message' => 'Terdeteksi gejala anemia pada kunjungan terakhir.'];
                        }
                    }
                }
                if ($suplementasi && isset($suplementasi['kebiasaan_sarapan']) && preg_match('/tidak pernah|jarang/i', (string) $suplementasi['kebiasaan_sarapan'])) {
                    $alerts[] = ['type' => 'info', 'message' => 'Kebiasaan sarapan masih kurang rutin.'];
                }
            }
        }

        // Ambil tanggal kunjungan paling baru dari semua kategori
        $lastVisit = null;
        if (! empty($visitDates)) {
            rsort($visitDates);
            $lastVisit = $visitDates[0];
        }

        // 4. Ringkasan Kelas Orang Tua (12 Minggu)
        $kotProfil     = (new ProfilOrangTuaModel())->where('user_id', (int) $user->id)->first();
        $kotTotalModul = (new ModulMingguanModel())->where('status_konten', 'aktif')->countAllResults();
        $kotLulusCount = 0;
        $kotSertifikat = null;

        if ($kotProfil) {
            $kotLulusCount = count(\Config\Database::connect()->table('kot_riwayat_kuis rk')
                ->select('rk.modul_id')
                ->join('kot_modul_mingguan m', 'm.id = rk.modul_id')
                ->where('m.status_konten', 'aktif')
                ->where('m.dihapus_pada IS NULL', null, false)
                ->where('rk.orang_tua_id', (int) $kotProfil['id'])
                ->where('rk.lulus', 1)
                ->groupBy('rk.modul_id')
                ->get()->getResultArray());

            $kotSertifikat = (new SertifikatModel())
                ->where('orang_tua_id', (int) $kotProfil['id'])
                ->first();
        }

        return view('users/dashboard', [
            'title'         => 'Beranda',
            'breadcrumb'    => '',
            'user'          => $user,
            'displayName'   => trim((string) ($userRow['full_name'] ?? '')) ?: (string) $user->username,
            'padukuhanId'   => $userRow['padukuhan_id'] ?? null,
            'padukuhanName' => $padukuhanName,
            'hasIbuHamil'   => ! empty($dataIbuHamil),
            'hasBalita'     => ! empty($dataBalita),
            'hasRemaja'     => ! empty($dataRemaja),
            'alerts'        => $alerts,
            'lastVisit'     => $lastVisit,
            'kotProfil'     => $kotProfil,
            'kotTotalModul' => $kotTotalModul > 0 ? $kotTotalModul : 12,
            'kotLulusCount' => $kotLulusCount,
            'kotSertifikat' => $kotSertifikat,
        ]);
    }

    public function hubungiKami()
    {
        if (session()->get('role') !== 'pengguna') {
            return redirect()->to('/admin/dashboard');
        }

        helper('auth');
        $currentUser = current_user();
        $userModel   = new UserModel();
        $user        = ($currentUser && (int) $currentUser->id > 0) ? $userModel->find($currentUser->id) : null;

        $adminContacts = [];
        $padukuhanName = null;
        $hasPadukuhan  = ! empty($user['padukuhan_id']);
        if ($user && $hasPadukuhan) {
            $adminContacts = $userModel->where('padukuhan_id', $user['padukuhan_id'])
                ->where('role', 'admin')
                ->where('active', 1)
                ->findAll();

            $padukuhan     = (new PadukuhanModel())->find($user['padukuhan_id']);
            $padukuhanName = $padukuhan['nama_padukuhan'] ?? null;
        }

        $displayName = trim((string) ($user['full_name'] ?? '')) ?: (string) ($currentUser->username ?? 'Peserta');

        return view('users/hubungi-kami', [
            'user'          => $currentUser,
            'displayName'   => $displayName,
            'title'         => 'Hubungi Kami',
            'breadcrumb'    => 'Hubungi Kami',
            'hasPadukuhan'  => $hasPadukuhan,
            'adminContacts' => $adminContacts,
            'padukuhanName' => $padukuhanName,
            'apotekerList'  => (new WhatsappService())->getDaftarApoteker(),
        ]);
    }
}
