<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PadukuhanModel;
use App\Models\UserModel;

class PadukuhanController extends BaseController
{
    protected $padukuhanModel;
    protected $userModel;

    public function __construct()
    {
        $this->padukuhanModel = new PadukuhanModel();
        $this->userModel = new UserModel();
    }

    private function denyNonSuperAdmin(bool $json = true)
    {
        if (session()->get('role') === 'superadmin') {
            return null;
        }
        if ($json) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Akses ditolak. Kelola Padukuhan khusus SuperAdmin.',
            ]);
        }
        return redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak. Kelola Padukuhan khusus SuperAdmin.');
    }

    public function index()
    {
        if ($denied = $this->denyNonSuperAdmin(false)) {
            return $denied;
        }

        $search = trim((string) $this->request->getGet('q'));
        $query  = $this->padukuhanModel;
        if ($search !== '') {
            $query = $query->like('nama_padukuhan', $search);
        }

        $data = [
            'title'      => 'Kelola Padukuhan',
            'breadcrumb' => 'Kelola Padukuhan',
            'padukuhan'  => $query->orderBy('nama_padukuhan', 'ASC')->paginate(10),
            'pager'      => $this->padukuhanModel->pager,
            'search'     => $search,
        ];
        return view('admin/kelola-padukuhan', $data);
    }

    public function store()
    {
        if ($denied = $this->denyNonSuperAdmin(true)) {
            return $denied;
        }

        $this->response->setContentType('application/json');

        if (! $this->validate(['nama_padukuhan' => 'required|min_length[3]|max_length[100]'])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $nama = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('nama_padukuhan'))) ?? '';
        if ($this->padukuhanModel->where('LOWER(nama_padukuhan)', strtolower($nama))->first()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Nama Padukuhan sudah terdaftar.']);
        }

        $kode = strtoupper(trim((string) $this->request->getPost('kode_padukuhan')));
        if ($kode === '') {
            $maxRow = $this->padukuhanModel->selectMax('id', 'max_id')->first();
            $kode   = sprintf('PDK%03d', ((int) ($maxRow['max_id'] ?? 0)) + 1);
        }

        if ($this->padukuhanModel->insert(['nama_padukuhan' => $nama, 'kode_padukuhan' => $kode])) {
            return $this->response->setJSON(['success' => true, 'message' => 'Padukuhan berhasil ditambahkan']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menambahkan padukuhan']);
    }

    public function update($id)
    {
        if ($denied = $this->denyNonSuperAdmin(true)) {
            return $denied;
        }

        $this->response->setContentType('application/json');

        if (! $this->validate(['nama_padukuhan' => 'required|min_length[3]|max_length[100]'])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $nama = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('nama_padukuhan'))) ?? '';
        if ($this->padukuhanModel->where('LOWER(nama_padukuhan)', strtolower($nama))->where('id !=', (int) $id)->first()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Nama Padukuhan sudah digunakan.']);
        }

        if ($this->padukuhanModel->update($id, ['nama_padukuhan' => $nama])) {
            return $this->response->setJSON(['success' => true, 'message' => 'Padukuhan berhasil diubah']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengubah padukuhan']);
    }

    public function delete($id)
    {
        if ($denied = $this->denyNonSuperAdmin(true)) {
            return $denied;
        }

        $this->response->setContentType('application/json');

        $userCount = $this->userModel->where('padukuhan_id', $id)->countAllResults();
        if ($userCount > 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tidak dapat menghapus padukuhan yang masih memiliki pasien/admin']);
        }

        $articleCount = (new \App\Models\ArticleModel())->where('padukuhan_id', $id)->countAllResults();
        if ($articleCount > 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tidak dapat menghapus padukuhan yang masih terhubung dengan artikel']);
        }

        if ($this->padukuhanModel->delete($id)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Padukuhan berhasil dihapus']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menghapus padukuhan']);
    }

    public function get($id)
    {
        if ($denied = $this->denyNonSuperAdmin(true)) {
            return $denied;
        }

        $this->response->setContentType('application/json');
        $padukuhan = $this->padukuhanModel->find($id);

        if ($padukuhan) {
            return $this->response->setJSON(['success' => true, 'data' => $padukuhan]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Padukuhan tidak ditemukan']);
    }
}
