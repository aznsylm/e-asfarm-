<?php

namespace App\Controllers\Users;

use App\Controllers\BaseController;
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
        $user = current_user();

        $dataIbuHamil = (new MonitoringIbuHamilModel())->where('user_id', $user->id)->where('status', 'active')->first();
        $dataBalita   = (new MonitoringBalitaModel())->where('user_id', $user->id)->first();
        $dataRemaja   = (new MonitoringRemajaModel())->where('user_id', $user->id)->where('status', 'active')->first();

        $alerts    = [];
        $lastVisit = null;

        // 1. Alert Ibu Hamil
        if ($dataIbuHamil) {
            $lastKunjungan = (new KunjunganModel())->where('monitoring_id', $dataIbuHamil['id'])->orderBy('tanggal_kunjungan', 'DESC')->first();
            $identitas     = (new MonitoringIdentitasModel())->where('monitoring_id', $dataIbuHamil['id'])->first();

            if ($lastKunjungan) {
                $lastVisit    = $lastKunjungan['tanggal_kunjungan'];
                $antropometri = (new KunjunganAntropometriModel())->where('kunjungan_id', $lastKunjungan['id'])->first();
                $keluhan      = (new KunjunganKeluhanModel())->where('kunjungan_id', $lastKunjungan['id'])->first();

                if ($antropometri) {
                    $td = explode('/', (string) $antropometri['tekanan_darah']);
                    if (count($td) === 2 && ((int) $td[0] >= 140 || (int) $td[1] >= 90)) {
                        $alerts[] = ['type' => 'danger', 'icon' => 'heartbeat', 'message' => 'Tekanan darah tinggi: ' . $antropometri['tekanan_darah'] . ' mmHg. Segera konsultasi!'];
                    }
                    if (! empty($antropometri['lila']) && (float) $antropometri['lila'] < 23.5) {
                        $alerts[] = ['type' => 'warning', 'icon' => 'ruler', 'message' => 'LILA rendah: ' . $antropometri['lila'] . ' cm. Risiko KEK!'];
                    }
                }

                if ($keluhan && ! empty($keluhan['keluhan'])) {
                    $keluhanArray = json_decode((string) $keluhan['keluhan'], true);
                    if (is_array($keluhanArray) && (in_array('Pucat', $keluhanArray, true) || in_array('Pusing', $keluhanArray, true) || in_array('Lemas', $keluhanArray, true))) {
                        $alerts[] = ['type' => 'warning', 'icon' => 'exclamation-circle', 'message' => 'Gejala anemia terdeteksi. Konsultasi dengan tenaga kesehatan!'];
                    }
                }

                if ($identitas && ! empty($identitas['rencana_tanggal_persalinan'])) {
                    $diff = (strtotime($identitas['rencana_tanggal_persalinan']) - strtotime(date('Y-m-d'))) / 86400;
                    if ($diff > 0 && $diff <= 14) {
                        $alerts[] = ['type' => 'info', 'icon' => 'calendar-check', 'message' => 'HPL tinggal ' . round($diff) . ' hari lagi!'];
                    }
                }
            }
        }

        // 2. Alert Balita
        if ($dataBalita) {
            $lastKunjunganBalita = (new KunjunganBalitaModel())->where('monitoring_balita_id', $dataBalita['id'])->orderBy('tanggal_kunjungan', 'DESC')->first();

            if ($lastKunjunganBalita) {
                if (! $lastVisit) {
                    $lastVisit = $lastKunjunganBalita['tanggal_kunjungan'];
                }

                $imunisasi     = (new KunjunganBalitaImunisasiModel())->where('kunjungan_balita_id', $lastKunjunganBalita['id'])->first();
                $gizi          = (new KunjunganBalitaGiziModel())->where('kunjungan_balita_id', $lastKunjunganBalita['id'])->first();
                $keluhanBalita = (new KunjunganBalitaKeluhanModel())->where('kunjungan_balita_id', $lastKunjunganBalita['id'])->first();

                if ($imunisasi && isset($imunisasi['status_imunisasi']) && preg_match('/belum|terlewat/i', (string) $imunisasi['status_imunisasi'])) {
                    $alerts[] = ['type' => 'warning', 'icon' => 'syringe', 'message' => 'Imunisasi balita belum lengkap. Segera jadwalkan ke Posyandu atau Puskesmas.'];
                }
                if ($gizi && isset($gizi['vitamin_a']) && ((string) $gizi['vitamin_a'] === '0' || strtolower((string) $gizi['vitamin_a']) === 'tidak')) {
                    $alerts[] = ['type' => 'warning', 'icon' => 'capsules', 'message' => 'Balita belum tercatat menerima Vitamin A pada kunjungan terakhir.'];
                }
                if ($keluhanBalita && ($keluhanBalita['demam'] || $keluhanBalita['diare'])) {
                    $keluhan = [];
                    if ($keluhanBalita['demam']) {
                        $keluhan[] = 'demam';
                    }
                    if ($keluhanBalita['diare']) {
                        $keluhan[] = 'diare';
                    }
                    $alerts[] = ['type' => 'danger', 'icon' => 'thermometer-half', 'message' => 'Keluhan perlu dipantau: ' . implode(', ', $keluhan) . '.'];
                }
            }
        }

        // 3. Alert Remaja
        if ($dataRemaja) {
            $lastKunjunganRemaja = (new KunjunganRemajaModel())->where('monitoring_id', $dataRemaja['id'])->orderBy('tanggal_kunjungan', 'DESC')->first();

            if ($lastKunjunganRemaja) {
                if (! $lastVisit) {
                    $lastVisit = $lastKunjunganRemaja['tanggal_kunjungan'];
                }

                $antropometri = (new KunjunganRemajaAntropometriModel())->where('kunjungan_id', $lastKunjunganRemaja['id'])->first();
                $anemia       = (new KunjunganRemajaAnemiaModel())->where('kunjungan_id', $lastKunjunganRemaja['id'])->first();
                $suplementasi = (new KunjunganRemajaSuplementasiModel())->where('kunjungan_id', $lastKunjunganRemaja['id'])->first();

                if ($antropometri && ! empty($antropometri['tekanan_darah'])) {
                    $td = explode('/', (string) $antropometri['tekanan_darah']);
                    if (count($td) === 2 && ((int) $td[0] >= 140 || (int) $td[1] >= 90)) {
                        $alerts[] = ['type' => 'danger', 'icon' => 'heartbeat', 'message' => 'Tekanan darah tinggi: ' . $antropometri['tekanan_darah'] . ' mmHg.'];
                    }
                }
                if ($suplementasi && ! empty($suplementasi['dapat_ttd']) && (string) ($suplementasi['minum_ttd'] ?? '') === '0') {
                    $alerts[] = ['type' => 'warning', 'icon' => 'pills', 'message' => 'Tablet Tambah Darah (TTD) belum diminum rutin.'];
                }
                if ($anemia && ! empty($anemia['gejala_anemia'])) {
                    $gejalaList = json_decode((string) $anemia['gejala_anemia'], true);
                    if (is_array($gejalaList)) {
                        $gejalaAktif = array_values(array_filter($gejalaList, static function ($g) {
                            $v = strtolower(trim((string) $g));
                            return $v !== '' && $v !== 'tidak ada';
                        }));
                        if (count($gejalaAktif) > 0) {
                            $alerts[] = ['type' => 'warning', 'icon' => 'exclamation-triangle', 'message' => 'Terdeteksi gejala anemia pada kunjungan terakhir.'];
                        }
                    }
                }
                if ($suplementasi && isset($suplementasi['kebiasaan_sarapan']) && preg_match('/tidak pernah|jarang/i', (string) $suplementasi['kebiasaan_sarapan'])) {
                    $alerts[] = ['type' => 'info', 'icon' => 'utensils', 'message' => 'Kebiasaan sarapan masih kurang rutin.'];
                }
            }
        }

        return view('users/dashboard', [
            'user'        => $user,
            'hasIbuHamil' => ! empty($dataIbuHamil),
            'hasBalita'   => ! empty($dataBalita),
            'hasRemaja'   => ! empty($dataRemaja),
            'alerts'      => $alerts,
            'lastVisit'   => $lastVisit,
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
        if ($user && ! empty($user['padukuhan_id'])) {
            $adminContacts = $userModel->where('padukuhan_id', $user['padukuhan_id'])
                ->where('role', 'admin')
                ->findAll();

            $padukuhan     = (new PadukuhanModel())->find($user['padukuhan_id']);
            $padukuhanName = $padukuhan['nama_padukuhan'] ?? null;
        }

        return view('users/hubungi-kami', [
            'user'          => $currentUser,
            'title'         => 'Hubungi Kami',
            'adminContacts' => $adminContacts,
            'padukuhanName' => $padukuhanName,
            'apotekerList'  => (new WhatsappService())->getDaftarApoteker(),
        ]);
    }
}
