<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\Faq\FaqModel;
use App\Models\ModulModel;
use App\Models\Monitoring\MonitoringIbuHamilModel;
use App\Models\MonitoringBalita\MonitoringBalitaModel;
use App\Models\MonitoringRemaja\MonitoringRemajaModel;
use App\Models\PosterModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $userRole    = session()->get('role') ?? 'admin';
        $padukuhanId = (int) (session()->get('padukuhan_id') ?? 0);

        $userModel    = new UserModel();
        $articleModel = new ArticleModel();
        $totalFaq     = (new FaqModel())->countAll();
        $totalPoster  = (new PosterModel())->countAll();
        $totalModul   = (new ModulModel())->countAll();

        $monIbuHamil = new MonitoringIbuHamilModel();
        $monBalita   = new MonitoringBalitaModel();
        $monRemaja   = new MonitoringRemajaModel();

        if ($userRole === 'admin') {
            if ($padukuhanId > 0) {
                $totalArtikel = $articleModel
                    ->join('users', 'users.id = articles.author_id')
                    ->where('users.padukuhan_id', $padukuhanId)
                    ->countAllResults();

                $totalPengguna = $userModel
                    ->where('padukuhan_id', $padukuhanId)
                    ->where('role', 'pengguna')
                    ->countAllResults();

                $totalIbuHamil = $monIbuHamil
                    ->join('users', 'users.id = monitoring_ibu_hamil.user_id')
                    ->where('users.padukuhan_id', $padukuhanId)
                    ->countAllResults();

                $totalBalita = $monBalita
                    ->join('users', 'users.id = monitoring_balita.user_id')
                    ->where('users.padukuhan_id', $padukuhanId)
                    ->countAllResults();

                $totalRemaja = $monRemaja
                    ->join('users', 'users.id = monitoring_remaja.user_id')
                    ->where('users.padukuhan_id', $padukuhanId)
                    ->countAllResults();
            } else {
                $totalArtikel  = 0;
                $totalPengguna = 0;
                $totalIbuHamil = 0;
                $totalBalita   = 0;
                $totalRemaja   = 0;
            }
            $totalAdmin = 0;
        } else {
            $totalArtikel  = $articleModel->countAll();
            $totalPengguna = $userModel->where('role', 'pengguna')->countAllResults();
            $totalAdmin    = $userModel->where('role', 'admin')->countAllResults();
            $totalIbuHamil = $monIbuHamil->countAll();
            $totalBalita   = $monBalita->countAll();
            $totalRemaja   = $monRemaja->countAll();
        }

        return view('admin/dashboard', [
            'title'         => 'Dashboard',
            'breadcrumb'    => 'Dashboard',
            'totalArtikel'  => $totalArtikel,
            'totalFaq'      => $totalFaq,
            'totalPoster'   => $totalPoster,
            'totalModul'    => $totalModul,
            'totalPengguna' => $totalPengguna,
            'totalAdmin'    => $totalAdmin,
            'totalIbuHamil' => $totalIbuHamil,
            'totalBalita'   => $totalBalita,
            'totalRemaja'   => $totalRemaja,
            'userRole'      => $userRole,
        ]);
    }
}
