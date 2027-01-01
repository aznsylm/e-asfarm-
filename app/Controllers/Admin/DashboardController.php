<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\Faq\FaqModel;
use App\Models\KelasOrangTua\ProfilOrangTuaModel;
use App\Models\KelasOrangTua\SertifikatModel;
use App\Models\ModulModel;
use App\Models\Monitoring\MonitoringIbuHamilModel;
use App\Models\MonitoringBalita\MonitoringBalitaModel;
use App\Models\MonitoringRemaja\MonitoringRemajaModel;
use App\Models\PadukuhanModel;
use App\Models\PosterModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $userRole    = (string) (session()->get('role') ?? 'admin');
        $padukuhanId = (int) (session()->get('padukuhan_id') ?? 0);

        $userModel    = new UserModel();
        $articleModel = new ArticleModel();
        $monIbuHamil  = new MonitoringIbuHamilModel();
        $monBalita    = new MonitoringBalitaModel();
        $monRemaja    = new MonitoringRemajaModel();
        $db           = \Config\Database::connect();

        $totalFaq         = 0;
        $totalPoster      = 0;
        $totalModul       = 0;
        $totalAdmin       = 0;
        $totalPadukuhan   = 0;
        $unassignedPasien = 0;
        $padukuhanNama    = session()->get('padukuhan_nama');
        $recentPatients   = [];

        if ($userRole === 'admin') {
            if ($padukuhanId > 0) {
                if (! $padukuhanNama) {
                    $pad           = (new PadukuhanModel())->select('nama_padukuhan')->find($padukuhanId);
                    $padukuhanNama = $pad['nama_padukuhan'] ?? null;
                }

                $totalArtikel = $articleModel
                    ->join('users', 'users.id = articles.author_id')
                    ->where('users.padukuhan_id', $padukuhanId)
                    ->countAllResults();

                $pendingArtikel = (new ArticleModel())
                    ->join('users', 'users.id = articles.author_id')
                    ->where('users.padukuhan_id', $padukuhanId)
                    ->where('articles.status', 'pending')
                    ->countAllResults();

                $totalPengguna = $userModel
                    ->where('padukuhan_id', $padukuhanId)
                    ->where('role', 'pengguna')
                    ->countAllResults();

                $totalIbuHamil = $monIbuHamil
                    ->join('users', 'users.id = monitoring_ibu_hamil.user_id')
                    ->where('monitoring_ibu_hamil.status', 'active')
                    ->where('users.padukuhan_id', $padukuhanId)
                    ->countAllResults();

                $totalBalita = $monBalita
                    ->join('users', 'users.id = monitoring_balita.user_id')
                    ->where('users.padukuhan_id', $padukuhanId)
                    ->countAllResults();

                $totalRemaja = $monRemaja
                    ->join('users', 'users.id = monitoring_remaja.user_id')
                    ->where('monitoring_remaja.status', 'active')
                    ->where('users.padukuhan_id', $padukuhanId)
                    ->countAllResults();

                $kotPeserta = $db->table('kot_profil_orang_tua ko')
                    ->join('users u', 'u.id = ko.user_id')
                    ->where('u.role', 'pengguna')
                    ->where('ko.dihapus_pada IS NULL', null, false)
                    ->where('u.padukuhan_id', $padukuhanId)
                    ->countAllResults();

                $kotLulus = $db->table('kot_sertifikat ks')
                    ->join('kot_profil_orang_tua ko', 'ko.id = ks.orang_tua_id')
                    ->join('users u', 'u.id = ko.user_id')
                    ->where('u.role', 'pengguna')
                    ->where('ko.dihapus_pada IS NULL', null, false)
                    ->where('u.padukuhan_id', $padukuhanId)
                    ->countAllResults();

                $recentPatients = $db->table('users u')
                    ->select('u.id, u.full_name, u.username, u.phone_number, u.auth_provider, u.active, u.created_at, p.nama_padukuhan')
                    ->join('padukuhan p', 'p.id = u.padukuhan_id', 'left')
                    ->where('u.role', 'pengguna')
                    ->where('u.padukuhan_id', $padukuhanId)
                    ->orderBy('u.id', 'DESC')
                    ->limit(5)
                    ->get()
                    ->getResultArray();
            } else {
                $totalArtikel   = 0;
                $pendingArtikel = 0;
                $totalPengguna  = 0;
                $totalIbuHamil  = 0;
                $totalBalita    = 0;
                $totalRemaja    = 0;
                $kotPeserta     = 0;
                $kotLulus       = 0;
            }
        } else {
            $totalFaq       = (new FaqModel())->countAll();
            $totalPoster    = (new PosterModel())->countAll();
            $totalModul     = (new ModulModel())->countAll();
            $totalArtikel   = $articleModel->countAll();
            $pendingArtikel = (new ArticleModel())->where('status', 'pending')->countAllResults();
            $totalPengguna  = $userModel->where('role', 'pengguna')->countAllResults();
            $totalAdmin     = (new UserModel())->where('role', 'admin')->countAllResults();
            $totalPadukuhan = (new PadukuhanModel())->countAll();
            $totalIbuHamil  = $monIbuHamil
                ->join('users', 'users.id = monitoring_ibu_hamil.user_id')
                ->where('monitoring_ibu_hamil.status', 'active')
                ->countAllResults();
            $totalBalita    = $monBalita
                ->join('users', 'users.id = monitoring_balita.user_id')
                ->countAllResults();
            $totalRemaja    = $monRemaja
                ->join('users', 'users.id = monitoring_remaja.user_id')
                ->where('monitoring_remaja.status', 'active')
                ->countAllResults();

            $unassignedPasien = (new UserModel())
                ->where('role', 'pengguna')
                ->where('padukuhan_id', null)
                ->countAllResults();

            $kotPeserta = $db->table('kot_profil_orang_tua ko')
                ->join('users u', 'u.id = ko.user_id')
                ->where('u.role', 'pengguna')
                ->where('ko.dihapus_pada IS NULL', null, false)
                ->countAllResults();
            $kotLulus   = $db->table('kot_sertifikat ks')
                ->join('kot_profil_orang_tua ko', 'ko.id = ks.orang_tua_id')
                ->join('users u', 'u.id = ko.user_id')
                ->where('u.role', 'pengguna')
                ->where('ko.dihapus_pada IS NULL', null, false)
                ->countAllResults();

            $recentPatients = $db->table('users u')
                ->select('u.id, u.full_name, u.username, u.phone_number, u.auth_provider, u.active, u.created_at, p.nama_padukuhan')
                ->join('padukuhan p', 'p.id = u.padukuhan_id', 'left')
                ->where('u.role', 'pengguna')
                ->orderBy('u.padukuhan_id IS NULL', 'DESC', false)
                ->orderBy('u.id', 'DESC')
                ->limit(5)
                ->get()
                ->getResultArray();
        }

        return view('admin/dashboard', [
            'title'            => 'Dashboard',
            'breadcrumb'       => '',
            'totalArtikel'     => $totalArtikel,
            'pendingArtikel'   => $pendingArtikel,
            'totalFaq'         => $totalFaq,
            'totalPoster'      => $totalPoster,
            'totalModul'       => $totalModul,
            'totalPengguna'    => $totalPengguna,
            'unassignedPasien' => $unassignedPasien,
            'totalAdmin'       => $totalAdmin,
            'totalPadukuhan'   => $totalPadukuhan,
            'totalIbuHamil'    => $totalIbuHamil,
            'totalBalita'      => $totalBalita,
            'totalRemaja'      => $totalRemaja,
            'kotPeserta'       => $kotPeserta,
            'kotLulus'         => $kotLulus,
            'padukuhanId'      => $padukuhanId,
            'padukuhanNama'    => $padukuhanNama,
            'recentPatients'   => $recentPatients,
            'userRole'         => $userRole,
        ]);
    }
}
