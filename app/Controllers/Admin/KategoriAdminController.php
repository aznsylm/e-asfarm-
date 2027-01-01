<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class KategoriAdminController extends BaseController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function kelolaKategori()
    {
        if (session()->get('role') !== 'superadmin') {
            return redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak. Kelola Kategori khusus SuperAdmin.');
        }

        return view('admin/kelola-kategori', [
            'title'              => 'Kelola Kategori',
            'breadcrumb'         => 'Kelola Kategori',
            'kategoriartikel'    => $this->categoryModel->getByType('artikel'),
            'kategoritanyajawab' => $this->categoryModel->getByType('tanya_jawab'),
            'kategoriposter'     => $this->categoryModel->getByType('poster'),
            'kategorimodul'      => $this->categoryModel->getByType('modul'),
        ]);
    }

    public function tambahKategori()
    {
        $this->response->setContentType('application/json');

        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $name = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('name'))) ?? '';
        $type = trim((string) $this->request->getPost('type'));

        if (! $this->validate([
            'name' => 'required|min_length[3]|max_length[100]',
            'type' => 'required|in_list[artikel,tanya_jawab,poster,modul]',
        ])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        if ($this->categoryModel->where('type', $type)->where('LOWER(name)', strtolower($name))->first()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Kategori dengan nama tersebut sudah ada di tipe ini.']);
        }

        $data = [
            'name'      => $name,
            'type'      => $type,
            'slug'      => $this->categoryModel->generateSlug($name),
            'is_active' => 1,
        ];

        if ($this->categoryModel->insert($data)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Kategori berhasil ditambahkan']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menambahkan kategori']);
    }

    public function ubahKategori($id)
    {
        $this->response->setContentType('application/json');

        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        if (! $this->validate([
            'name' => 'required|min_length[3]|max_length[100]',
            'type' => 'required|in_list[artikel,tanya_jawab,poster,modul]',
        ])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $name = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('name'))) ?? '';
        $type = trim((string) $this->request->getPost('type'));

        if ($this->categoryModel->where('type', $type)->where('LOWER(name)', strtolower($name))->where('id !=', (int) $id)->first()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Kategori dengan nama tersebut sudah ada di tipe ini.']);
        }

        $data = [
            'name'      => $name,
            'type'      => $type,
            'slug'      => $this->categoryModel->generateSlug($name, $id),
            'is_active' => $this->request->getPost('is_active') ?? 1,
        ];

        if ($this->categoryModel->update($id, $data)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Kategori berhasil diubah']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengubah kategori']);
    }

    public function hapusKategori($id)
    {
        $this->response->setContentType('application/json');

        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $db   = \Config\Database::connect();
        $used = (int) $db->table('article_categories')->where('category_id', (int) $id)->countAllResults()
              + (int) $db->table('faq_categories')->where('category_id', (int) $id)->countAllResults()
              + (int) $db->table('poster_categories')->where('category_id', (int) $id)->countAllResults()
              + (int) $db->table('modul_categories')->where('category_id', (int) $id)->countAllResults();

        if ($used > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Kategori tidak dapat dihapus karena masih digunakan oleh {$used} konten.",
            ]);
        }

        if ($this->categoryModel->delete($id)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Kategori berhasil dihapus']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menghapus kategori']);
    }

    public function getKategori($id)
    {
        $this->response->setContentType('application/json');
        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }
        $kategori = $this->categoryModel->find($id);

        if ($kategori) {
            return $this->response->setJSON(['success' => true, 'data' => $kategori]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Kategori tidak ditemukan']);
    }
}
