<?php

namespace App\Controllers\Modul;

use App\Controllers\BaseController;
use App\Models\ModulModel;

class ModulController extends BaseController
{
    protected $modulModel;

    public function __construct()
    {
        $this->modulModel = new ModulModel();
    }

    public function publicIndex()
    {
        $categoryModel = new \App\Models\CategoryModel();
        $categories    = $categoryModel->where(['type' => 'modul', 'is_active' => 1])->orderBy('name', 'ASC')->findAll();

        $activeCatSlug = trim((string) $this->request->getGet('kategori'));
        $search        = trim((string) $this->request->getGet('q'));
        $activeCat     = null;

        if ($activeCatSlug !== '') {
            foreach ($categories as $c) {
                if (($c['slug'] ?? '') === $activeCatSlug) {
                    $activeCat = $c;
                    break;
                }
            }
        }

        $builder = $this->modulModel->select('moduls.*');
        if ($activeCat) {
            $builder->join('modul_categories', 'modul_categories.modul_id = moduls.id')
                ->where('modul_categories.category_id', (int) $activeCat['id'])
                ->groupBy('moduls.id');
        }
        if ($search !== '') {
            $builder->groupStart()
                ->like('moduls.title', $search)
                ->orLike('moduls.category', $search)
                ->groupEnd();
        }

        $moduls = $builder->orderBy('moduls.created_at', 'DESC')->paginate(12);
        $pager  = $this->modulModel->pager;

        return view('pages/modul', [
            'moduls'        => $moduls,
            'pager'         => $pager,
            'categories'    => $categories,
            'activeCatSlug' => $activeCat ? $activeCat['slug'] : '',
            'search'        => $search,
        ]);
    }

    public function index()
    {
        $moduls = $this->modulModel->orderBy('created_at', 'DESC')->paginate(10);
        
        // Load categories untuk setiap modul
        foreach($moduls as &$modul) {
            $categories = $this->modulModel->getCategories($modul['id']);
            $modul['categories'] = $categories;
            $modul['category_names'] = implode(', ', array_column($categories, 'name'));
        }
        
        $data = [
            'moduls' => $moduls,
            'pager' => $this->modulModel->pager,
            'users' => [],
            'articles' => [],
            'faqs' => [],
            'posters' => [],
            'title' => 'Kelola Modul',
            'breadcrumb' => 'Kelola Modul'
        ];

        return view('admin/kelola-modul', $data);
    }

    public function tambah()
    {
        $this->response->setContentType('application/json');

        $categories = $this->request->getPost('categories');
        if (empty($categories)) {
            return $this->response->setJSON(['success' => false, 'errors' => ['category' => 'Kategori wajib dipilih']]);
        }

        if (!$this->validate([
            'title' => 'required|min_length[5]',
            'link_drive' => 'required|valid_url',
            'thumbnail' => 'uploaded[thumbnail]|max_size[thumbnail,2048]|is_image[thumbnail]|mime_in[thumbnail,image/jpg,image/jpeg,image/png,image/webp]|ext_in[thumbnail,jpg,jpeg,png,webp]'
        ])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $thumbnail = $this->request->getFile('thumbnail');
        $thumbnailName = $thumbnail->getRandomName();
        $thumbnail->move(FCPATH . 'uploads/moduls', $thumbnailName);
        \App\Libraries\ImageOptimizer::optimize(FCPATH . 'uploads/moduls/' . $thumbnailName);

        $categoryModel = new \App\Models\CategoryModel();
        $firstCategory = $categoryModel->find($categories[0]);

        $data = [
            'title' => $this->request->getPost('title'),
            'category' => $firstCategory['name'],
            'link_drive' => $this->request->getPost('link_drive'),
            'thumbnail' => $thumbnailName
        ];

        if ($this->modulModel->insert($data)) {
            $modulId = $this->modulModel->getInsertID();
            $this->modulModel->syncCategories($modulId, $categories);
            return $this->response->setJSON(['success' => true, 'message' => 'Modul berhasil ditambahkan']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menambahkan modul']);
    }

    public function ubah($id)
    {
        $this->response->setContentType('application/json');

        $categories = $this->request->getPost('categories');
        if (empty($categories)) {
            return $this->response->setJSON(['success' => false, 'errors' => ['category' => 'Kategori wajib dipilih']]);
        }

        if (!$this->validate([
            'title' => 'required|min_length[5]',
            'link_drive' => 'required|valid_url'
        ])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $categoryModel = new \App\Models\CategoryModel();
        $firstCategory = $categoryModel->find($categories[0]);

        $data = [
            'title' => $this->request->getPost('title'),
            'category' => $firstCategory['name'],
            'link_drive' => $this->request->getPost('link_drive')
        ];

        $thumbnail = $this->request->getFile('thumbnail');
        if ($thumbnail && $thumbnail->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$this->validate([
                'thumbnail' => 'uploaded[thumbnail]|max_size[thumbnail,2048]|is_image[thumbnail]|mime_in[thumbnail,image/jpg,image/jpeg,image/png,image/webp]|ext_in[thumbnail,jpg,jpeg,png,webp]'
            ])) {
                return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
            }

            $modul = $this->modulModel->find($id);
            if ($modul && !empty($modul['thumbnail']) && file_exists(FCPATH . 'uploads/moduls/' . $modul['thumbnail'])) {
                unlink(FCPATH . 'uploads/moduls/' . $modul['thumbnail']);
            }

            $thumbnailName = $thumbnail->getRandomName();
            $thumbnail->move(FCPATH . 'uploads/moduls', $thumbnailName);
            \App\Libraries\ImageOptimizer::optimize(FCPATH . 'uploads/moduls/' . $thumbnailName);
            $data['thumbnail'] = $thumbnailName;
        }

        if ($this->modulModel->update($id, $data)) {
            $this->modulModel->syncCategories($id, $categories);
            return $this->response->setJSON(['success' => true, 'message' => 'Modul berhasil diubah']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengubah modul']);
    }

    public function hapus($id)
    {
        $this->response->setContentType('application/json');

        $modul = $this->modulModel->find($id);
        if (! $modul) {
            return $this->response->setJSON(['success' => false, 'message' => 'Modul tidak ditemukan']);
        }

        if ($this->modulModel->delete($id)) {
            // Bersihkan item running text orphan yang menunjuk modul ini
            (new \App\Models\RunningTextModel())
                ->where('item_type', 'modul')
                ->where('item_id', (int) $id)
                ->delete();

            if (! empty($modul['thumbnail'])) {
                $path = FCPATH . 'uploads/moduls/' . $modul['thumbnail'];
                if (is_file($path)) {
                    @unlink($path);
                }
            }
            return $this->response->setJSON(['success' => true, 'message' => 'Modul berhasil dihapus']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menghapus modul']);
    }
}
