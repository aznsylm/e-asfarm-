<?php

namespace App\Controllers\KelasOrangTua;

use App\Controllers\BaseController;
use App\Models\KelasOrangTua\ModulMingguanModel;
use App\Models\KelasOrangTua\PengaturanModel;
use App\Models\KelasOrangTua\ProfilAnakModel;
use App\Models\KelasOrangTua\ProfilOrangTuaModel;
use App\Models\KelasOrangTua\SertifikatModel;
use App\Services\KelasOrangTua\WhatsappService;

class PublikController extends BaseController
{
    public function index()
    {
        $modulModel = new ModulMingguanModel();
        $modulList  = $modulModel
            ->where('status_konten', 'aktif')
            ->orderBy('nomor_minggu', 'ASC')
            ->findAll();

        $tahapList = [];
        foreach ($modulList as $m) {
            $t = (int) $m['nomor_tahap'];
            if (! isset($tahapList[$t])) {
                $tahapList[$t] = [
                    'nomor_tahap' => $t,
                    'nama_tahap'  => $m['nama_tahap'],
                    'fokus_tahap' => $m['fokus_tahap'],
                    'minggu'      => [],
                ];
            }
            $tahapList[$t]['minggu'][] = $m;
        }

        $cfg       = (new PengaturanModel())->getAllMap();
        $apoteker  = (new WhatsappService())->getDaftarApoteker();

        return view('kelas_orang_tua/publik/index', [
            'tahapList'       => array_values($tahapList),
            'totalMinggu'     => count($modulList),
            'skorMinimal'     => (float) ($cfg['skor_minimal_lulus'] ?? 70),
            'apotekerList'    => $apoteker,
            'isLoggedIn'      => session()->get('logged_in') === true,
            'userRole'        => session()->get('role') ?? null,
        ]);
    }

    public function verifikasiSertifikat(string $kode)
    {
        $kodeClean  = preg_replace('/[^a-fA-F0-9]/', '', $kode) ?? '';
        $sertifikat = null;
        $ortu       = null;
        $anak       = null;

        if ($kodeClean !== '') {
            $sertifikat = (new SertifikatModel())->where('kode_verifikasi', $kodeClean)->first();
            if ($sertifikat) {
                $ortu = (new ProfilOrangTuaModel())->withDeleted()->find((int) $sertifikat['orang_tua_id']);
                if ($ortu) {
                    $anak = (new ProfilAnakModel())->withDeleted()->getAnakUtama((int) $ortu['id']);
                }
            }
        }

        return view('kelas_orang_tua/publik/verifikasi', [
            'kode'       => $kode,
            'sertifikat' => $sertifikat,
            'ortu'       => $ortu,
            'anak'       => $anak,
        ]);
    }
}
