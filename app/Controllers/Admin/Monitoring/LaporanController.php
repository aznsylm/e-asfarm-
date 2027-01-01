<?php

namespace App\Controllers\Admin\Monitoring;

use App\Controllers\BaseController;
use App\Models\Monitoring\MonitoringIbuHamilModel;
use App\Models\MonitoringBalita\MonitoringBalitaModel;
use App\Models\MonitoringRemaja\MonitoringRemajaModel;
use App\Models\UserModel;
use App\Services\Monitoring\LaporanExportService;

class LaporanController extends BaseController
{
    protected MonitoringIbuHamilModel $monitoringModel;
    protected MonitoringBalitaModel $balitaModel;
    protected MonitoringRemajaModel $remajaModel;

    public function __construct()
    {
        $this->monitoringModel = new MonitoringIbuHamilModel();
        $this->balitaModel     = new MonitoringBalitaModel();
        $this->remajaModel     = new MonitoringRemajaModel();
    }

    private function getAdminInfo(): array
    {
        $userModel      = new UserModel();
        $currentUser    = $userModel->select('users.*, padukuhan.nama_padukuhan')
            ->join('padukuhan', 'padukuhan.id = users.padukuhan_id', 'left')
            ->find(session()->get('user_id'));

        return [
            'adminName'      => $currentUser['username'] ?? (session()->get('username') ?? 'SuperAdmin'),
            'adminPhone'     => $currentUser['phone_number'] ?? '-',
            'adminPadukuhan' => $currentUser['nama_padukuhan'] ?? 'Semua Padukuhan',
        ];
    }

    private function resolveScopePadukuhanId(): ?int
    {
        if (session()->get('role') === 'admin') {
            $padId = (int) (session()->get('padukuhan_id') ?? 0);
            return $padId > 0 ? $padId : -1;
        }
        return null;
    }

    public function index()
    {
        $padukuhanId = $this->resolveScopePadukuhanId();
        $tab         = (string) ($this->request->getGet('tab') ?? 'ibu-hamil');
        $bulan       = (string) ($this->request->getGet('bulan') ?? date('m'));
        $tahun       = (string) ($this->request->getGet('tahun') ?? date('Y'));
        $search      = (string) ($this->request->getGet('search') ?? '');

        return view('admin/monitoring/laporan', [
            'title'         => 'Data Statistik & Laporan',
            'tab'           => $tab,
            'bulan'         => $bulan,
            'tahun'         => $tahun,
            'search'        => $search,
            'totalIbuHamil' => $this->getTotalIbuHamil($padukuhanId),
            'totalBalita'   => $this->getTotalBalita($padukuhanId),
            'totalRemaja'   => $this->getTotalRemaja($padukuhanId),
            'dataList'      => $this->getDataByTab($tab, $padukuhanId, $search),
            'pager'         => $this->getPager($tab),
        ]);
    }

    public function exportExcel()
    {
        $padukuhanId = $this->resolveScopePadukuhanId();
        $bulan       = (string) ($this->request->getGet('bulan') ?? date('m'));
        $tahun       = (string) ($this->request->getGet('tahun') ?? date('Y'));
        $search      = (string) ($this->request->getGet('search') ?? '');

        (new LaporanExportService())->streamAllExcel(
            $this->getAllDataForExport('ibu-hamil', $padukuhanId, $search),
            $this->getAllDataForExport('balita', $padukuhanId, $search),
            $this->getAllDataForExport('remaja', $padukuhanId, $search),
            $this->getAdminInfo(),
            $bulan,
            $tahun,
            $search
        );
    }

    public function exportPdf()
    {
        $padukuhanId = $this->resolveScopePadukuhanId();
        $bulan       = (string) ($this->request->getGet('bulan') ?? date('m'));
        $tahun       = (string) ($this->request->getGet('tahun') ?? date('Y'));
        $search      = (string) ($this->request->getGet('search') ?? '');

        (new LaporanExportService())->streamAllPdf(
            $this->getAllDataForExport('ibu-hamil', $padukuhanId, $search),
            $this->getAllDataForExport('balita', $padukuhanId, $search),
            $this->getAllDataForExport('remaja', $padukuhanId, $search),
            $this->getAdminInfo(),
            $bulan,
            $tahun,
            $search
        );
    }

    public function exportDetailExcel($tab, $id)
    {
        if (! $this->authorizeDetailAccess((string) $tab, $id)) {
            return $this->response->setStatusCode(403)->setBody('Akses ditolak');
        }
        (new LaporanExportService())->streamDetailExcel((string) $tab, (int) $id, $this->getAdminInfo());
    }

    public function exportDetailPdf($tab, $id)
    {
        if (! $this->authorizeDetailAccess((string) $tab, $id)) {
            return $this->response->setStatusCode(403)->setBody('Akses ditolak');
        }
        (new LaporanExportService())->streamDetailPdf((string) $tab, (int) $id, $this->getAdminInfo());
    }

    private function getTotalIbuHamil(?int $padukuhanId): int
    {
        $builder = $this->monitoringModel->join('users', 'users.id = monitoring_ibu_hamil.user_id')->where('monitoring_ibu_hamil.status', 'active');
        if ($padukuhanId !== null) {
            $builder->where('users.padukuhan_id', $padukuhanId);
        }
        return $builder->countAllResults();
    }

    private function getTotalBalita(?int $padukuhanId): int
    {
        $builder = $this->balitaModel->join('users', 'users.id = monitoring_balita.user_id');
        if ($padukuhanId !== null) {
            $builder->where('users.padukuhan_id', $padukuhanId);
        }
        return $builder->countAllResults();
    }

    private function getTotalRemaja(?int $padukuhanId): int
    {
        $builder = $this->remajaModel->join('users', 'users.id = monitoring_remaja.user_id')->where('monitoring_remaja.status', 'active');
        if ($padukuhanId !== null) {
            $builder->where('users.padukuhan_id', $padukuhanId);
        }
        return $builder->countAllResults();
    }

    private function getDataByTab(string $tab, ?int $padukuhanId, string $search, int $perPage = 10): array
    {
        if ($tab === 'ibu-hamil') {
            $builder = $this->monitoringModel->select('monitoring_ibu_hamil.*, monitoring_identitas.nama_ibu, monitoring_identitas.usia_kehamilan, monitoring_identitas.rencana_tanggal_persalinan, users.username')
                ->join('users', 'users.id = monitoring_ibu_hamil.user_id')
                ->join('monitoring_identitas', 'monitoring_identitas.monitoring_id = monitoring_ibu_hamil.id', 'left')
                ->where('monitoring_ibu_hamil.status', 'active');
            if ($padukuhanId !== null) {
                $builder->where('users.padukuhan_id', $padukuhanId);
            }
            if ($search !== '') {
                $builder->like('monitoring_identitas.nama_ibu', $search);
            }
            return $builder->paginate($perPage);
        }

        if ($tab === 'balita') {
            $builder = $this->balitaModel->select('monitoring_balita.*, monitoring_balita_identitas.nama_anak, monitoring_balita_identitas.tanggal_lahir, users.username')
                ->join('users', 'users.id = monitoring_balita.user_id')
                ->join('monitoring_balita_identitas', 'monitoring_balita_identitas.monitoring_balita_id = monitoring_balita.id', 'left');
            if ($padukuhanId !== null) {
                $builder->where('users.padukuhan_id', $padukuhanId);
            }
            if ($search !== '') {
                $builder->like('monitoring_balita_identitas.nama_anak', $search);
            }
            return $builder->paginate($perPage);
        }

        if ($tab === 'remaja') {
            $builder = $this->remajaModel->select('monitoring_remaja.*, monitoring_remaja_identitas.nama_lengkap, monitoring_remaja_identitas.tanggal_lahir, monitoring_remaja_identitas.jenis_kelamin, users.username')
                ->join('users', 'users.id = monitoring_remaja.user_id')
                ->join('monitoring_remaja_identitas', 'monitoring_remaja_identitas.monitoring_id = monitoring_remaja.id', 'left')
                ->where('monitoring_remaja.status', 'active');
            if ($padukuhanId !== null) {
                $builder->where('users.padukuhan_id', $padukuhanId);
            }
            if ($search !== '') {
                $builder->like('monitoring_remaja_identitas.nama_lengkap', $search);
            }
            return $builder->paginate($perPage);
        }

        return [];
    }

    private function getPager(string $tab)
    {
        return match ($tab) {
            'ibu-hamil' => $this->monitoringModel->pager,
            'balita'    => $this->balitaModel->pager,
            'remaja'    => $this->remajaModel->pager,
            default     => null,
        };
    }

    private function getAllDataForExport(string $tab, ?int $padukuhanId, string $search): array
    {
        if ($tab === 'ibu-hamil') {
            $builder = $this->monitoringModel->select('monitoring_ibu_hamil.*, monitoring_identitas.nama_ibu, monitoring_identitas.usia_kehamilan, monitoring_identitas.rencana_tanggal_persalinan, users.username')
                ->join('users', 'users.id = monitoring_ibu_hamil.user_id')
                ->join('monitoring_identitas', 'monitoring_identitas.monitoring_id = monitoring_ibu_hamil.id', 'left')
                ->where('monitoring_ibu_hamil.status', 'active');
            if ($padukuhanId !== null) {
                $builder->where('users.padukuhan_id', $padukuhanId);
            }
            if ($search !== '') {
                $builder->like('monitoring_identitas.nama_ibu', $search);
            }
            return $builder->findAll();
        }

        if ($tab === 'balita') {
            $builder = $this->balitaModel->select('monitoring_balita.*, monitoring_balita_identitas.nama_anak, monitoring_balita_identitas.tanggal_lahir, users.username')
                ->join('users', 'users.id = monitoring_balita.user_id')
                ->join('monitoring_balita_identitas', 'monitoring_balita_identitas.monitoring_balita_id = monitoring_balita.id', 'left');
            if ($padukuhanId !== null) {
                $builder->where('users.padukuhan_id', $padukuhanId);
            }
            if ($search !== '') {
                $builder->like('monitoring_balita_identitas.nama_anak', $search);
            }
            return $builder->findAll();
        }

        if ($tab === 'remaja') {
            $builder = $this->remajaModel->select('monitoring_remaja.*, monitoring_remaja_identitas.nama_lengkap, monitoring_remaja_identitas.tanggal_lahir, monitoring_remaja_identitas.jenis_kelamin, users.username')
                ->join('users', 'users.id = monitoring_remaja.user_id')
                ->join('monitoring_remaja_identitas', 'monitoring_remaja_identitas.monitoring_id = monitoring_remaja.id', 'left')
                ->where('monitoring_remaja.status', 'active');
            if ($padukuhanId !== null) {
                $builder->where('users.padukuhan_id', $padukuhanId);
            }
            if ($search !== '') {
                $builder->like('monitoring_remaja_identitas.nama_lengkap', $search);
            }
            return $builder->findAll();
        }

        return [];
    }

    private function authorizeDetailAccess(string $tab, $id): bool
    {
        $role = session()->get('role');
        if ($role === 'superadmin') {
            return true;
        }

        $record = match ($tab) {
            'ibu-hamil' => $this->monitoringModel->find($id),
            'balita'    => $this->balitaModel->find($id),
            'remaja'    => $this->remajaModel->find($id),
            default     => null,
        };

        if (! $record || empty($record['user_id'])) {
            return false;
        }

        if ($role === 'admin') {
            $adminPadId = (int) session()->get('padukuhan_id');
            if ($adminPadId <= 0) {
                return false;
            }
            $patient = (new UserModel())->find($record['user_id']);
            return $patient && (int) ($patient['padukuhan_id'] ?? 0) === $adminPadId;
        }

        return (int) $record['user_id'] === (int) session()->get('user_id');
    }
}
