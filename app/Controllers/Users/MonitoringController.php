<?php

namespace App\Controllers\Users;

use App\Controllers\BaseController;
use App\Models\Monitoring\KunjunganAntropometriModel;
use App\Models\Monitoring\KunjunganEtnomedisinModel;
use App\Models\Monitoring\KunjunganKeluhanModel;
use App\Models\Monitoring\KunjunganModel;
use App\Models\Monitoring\KunjunganSuplementasiModel;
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

class MonitoringController extends BaseController
{
    public function monitoring($category = 'ibu_hamil')
    {
        helper('auth');
        $user = current_user();

        $monitoring = (new MonitoringIbuHamilModel())
            ->where('user_id', $user->id)
            ->where('category', $category)
            ->where('status', 'active')
            ->first();

        if (! $monitoring) {
            return view('users/monitoring', [
                'user'          => $user,
                'title'         => 'Monitoring Kesehatan Ibu Hamil & Menyusui',
                'category'      => $category,
                'hasMonitoring' => false,
            ]);
        }

        $identitas       = (new MonitoringIdentitasModel())->where('monitoring_id', $monitoring['id'])->first();
        $riwayatPenyakit = (new MonitoringRiwayatPenyakitModel())->where('monitoring_id', $monitoring['id'])->first();
        $skrining        = (new MonitoringSkriningModel())->where('monitoring_id', $monitoring['id'])->first();
        $kunjunganList   = (new KunjunganModel())->where('monitoring_id', $monitoring['id'])->orderBy('kunjungan_ke', 'DESC')->findAll();

        $antroModel = new KunjunganAntropometriModel();
        $kelModel   = new KunjunganKeluhanModel();
        $suplModel  = new KunjunganSuplementasiModel();
        $etnoModel  = new KunjunganEtnomedisinModel();

        $allKunjungan      = [];
        $kunjunganTerakhir = null;

        foreach ($kunjunganList as $index => $kunjungan) {
            $detail = [
                'kunjungan'    => $kunjungan,
                'antropometri' => $antroModel->where('kunjungan_id', $kunjungan['id'])->first(),
                'keluhan'      => $kelModel->where('kunjungan_id', $kunjungan['id'])->first(),
                'suplementasi' => $suplModel->where('kunjungan_id', $kunjungan['id'])->first(),
                'etnomedisin'  => $etnoModel->where('kunjungan_id', $kunjungan['id'])->first(),
            ];

            if (! empty($detail['keluhan']['keluhan'])) {
                $detail['keluhan']['keluhan_array'] = json_decode((string) $detail['keluhan']['keluhan'], true) ?? [];
            }
            if (! empty($detail['suplementasi']['efek_samping'])) {
                $detail['suplementasi']['efek_samping_array'] = json_decode((string) $detail['suplementasi']['efek_samping'], true) ?? [];
            }
            if (! empty($detail['etnomedisin']['jenis_obat'])) {
                $detail['etnomedisin']['jenis_obat_array'] = json_decode((string) $detail['etnomedisin']['jenis_obat'], true) ?? [];
            }
            if (! empty($detail['etnomedisin']['tujuan_penggunaan'])) {
                $detail['etnomedisin']['tujuan_penggunaan_array'] = json_decode((string) $detail['etnomedisin']['tujuan_penggunaan'], true) ?? [];
            }

            $allKunjungan[] = $detail;
            if ($index === 0) {
                $kunjunganTerakhir = $detail;
            }
        }

        if ($riwayatPenyakit && ! empty($riwayatPenyakit['riwayat_penyakit'])) {
            $riwayatPenyakit['riwayat_penyakit_array'] = json_decode((string) $riwayatPenyakit['riwayat_penyakit'], true) ?? [];
        }

        return view('users/monitoring', [
            'user'              => $user,
            'title'             => 'Monitoring Kesehatan Ibu Hamil & Menyusui',
            'category'          => $category,
            'hasMonitoring'     => true,
            'monitoring'        => $monitoring,
            'identitas'         => $identitas,
            'riwayatPenyakit'   => $riwayatPenyakit,
            'skrining'          => $skrining,
            'kunjunganTerakhir' => $kunjunganTerakhir,
            'allKunjungan'      => $allKunjungan,
            'totalKunjungan'    => count($kunjunganList),
        ]);
    }

    public function monitoringRemaja()
    {
        helper('auth');
        $user = current_user();

        $monitoring = (new MonitoringRemajaModel())
            ->where('user_id', $user->id)
            ->where('category', 'remaja')
            ->where('status', 'active')
            ->first();

        if (! $monitoring) {
            return view('users/monitoring-remaja', [
                'user'          => $user,
                'title'         => 'Monitoring Kesehatan Remaja',
                'hasMonitoring' => false,
            ]);
        }

        $identitas     = (new MonitoringRemajaIdentitasModel())->where('monitoring_id', $monitoring['id'])->first();
        $kunjunganList = (new KunjunganRemajaModel())->where('monitoring_id', $monitoring['id'])->orderBy('kunjungan_ke', 'DESC')->findAll();

        $antroModel  = new KunjunganRemajaAntropometriModel();
        $anemiaModel = new KunjunganRemajaAnemiaModel();
        $haidModel   = new KunjunganRemajaHaidModel();
        $gayaModel   = new KunjunganRemajaGayaHidupModel();
        $suplModel   = new KunjunganRemajaSuplementasiModel();
        $swamModel   = new KunjunganRemajaSwamedikasModel();

        $allKunjungan = [];
        foreach ($kunjunganList as $kunjungan) {
            $allKunjungan[] = [
                'kunjungan'    => $kunjungan,
                'antropometri' => $antroModel->where('kunjungan_id', $kunjungan['id'])->first(),
                'anemia'       => $anemiaModel->where('kunjungan_id', $kunjungan['id'])->first(),
                'haid'         => $haidModel->where('kunjungan_id', $kunjungan['id'])->first(),
                'gaya_hidup'   => $gayaModel->where('kunjungan_id', $kunjungan['id'])->first(),
                'suplementasi' => $suplModel->where('kunjungan_id', $kunjungan['id'])->first(),
                'swamedikasi'  => $swamModel->where('kunjungan_id', $kunjungan['id'])->first(),
            ];
        }

        return view('users/monitoring-remaja', [
            'user'           => $user,
            'title'          => 'Monitoring Kesehatan Remaja',
            'hasMonitoring'  => true,
            'monitoring'     => $monitoring,
            'identitas'      => $identitas,
            'allKunjungan'   => $allKunjungan,
            'totalKunjungan' => count($kunjunganList),
        ]);
    }

    public function monitoringBalita()
    {
        helper('auth');
        $user = current_user();

        $monitoring = (new MonitoringBalitaModel())->where('user_id', $user->id)->first();

        if (! $monitoring) {
            return view('users/monitoring-balita', [
                'user'          => $user,
                'title'         => 'Monitoring Kesehatan Balita & Anak',
                'hasMonitoring' => false,
            ]);
        }

        $identitas     = (new MonitoringBalitaIdentitasModel())->where('monitoring_balita_id', $monitoring['id'])->first();
        $kunjunganList = (new KunjunganBalitaModel())->where('monitoring_balita_id', $monitoring['id'])->orderBy('kunjungan_ke', 'DESC')->findAll();

        $antroModel = new KunjunganBalitaAntropometriModel();
        $kelModel   = new KunjunganBalitaKeluhanModel();
        $imunModel  = new KunjunganBalitaImunisasiModel();
        $swamModel  = new KunjunganBalitaSwamedikasModel();
        $giziModel  = new KunjunganBalitaGiziModel();
        $kpspModel  = new KunjunganBalitaKpspModel();

        $allKunjungan = [];
        foreach ($kunjunganList as $kunjungan) {
            $allKunjungan[] = [
                'kunjungan'    => $kunjungan,
                'antropometri' => $antroModel->where('kunjungan_balita_id', $kunjungan['id'])->first(),
                'keluhan'      => $kelModel->where('kunjungan_balita_id', $kunjungan['id'])->first(),
                'imunisasi'    => $imunModel->where('kunjungan_balita_id', $kunjungan['id'])->first(),
                'swamedikasi'  => $swamModel->where('kunjungan_balita_id', $kunjungan['id'])->first(),
                'gizi'         => $giziModel->where('kunjungan_balita_id', $kunjungan['id'])->first(),
                'kpsp'         => $kpspModel->where('kunjungan_balita_id', $kunjungan['id'])->first(),
            ];
        }

        return view('users/monitoring-balita', [
            'user'           => $user,
            'title'          => 'Monitoring Kesehatan Balita & Anak',
            'hasMonitoring'  => true,
            'monitoring'     => $monitoring,
            'identitas'      => $identitas,
            'allKunjungan'   => $allKunjungan,
            'totalKunjungan' => count($kunjunganList),
        ]);
    }
}
