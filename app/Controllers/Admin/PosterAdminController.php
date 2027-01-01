<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ImageOptimizer;
use App\Models\CategoryModel;
use App\Models\PosterModel;
use App\Models\RunningTextModel;

class PosterAdminController extends BaseController
{
    protected PosterModel $posterModel;

    public function __construct()
    {
        $this->posterModel = new PosterModel();
    }

    public function kelolaPoster()
    {
        $posters = $this->posterModel->orderBy('created_at', 'DESC')->paginate(10);
        foreach ($posters as &$poster) {
            $poster['categories'] = $this->posterModel->getCategories($poster['id']);
        }
        unset($poster);

        return view('admin/kelola-poster', [
            'posters'    => $posters,
            'pager'      => $this->posterModel->pager,
            'users'      => [],
            'articles'   => [],
            'faqs'       => [],
            'title'      => 'Kelola Poster',
            'breadcrumb' => 'Kelola Poster',
        ]);
    }

    public function tambahPoster()
    {
        $this->response->setContentType('application/json');

        $categories = $this->request->getPost('categories');
        if (empty($categories)) {
            return $this->response->setJSON(['success' => false, 'errors' => ['category' => 'Kategori wajib dipilih']]);
        }

        if (! $this->validate([
            'title'      => 'required|min_length[5]',
            'link_drive' => 'required|valid_url',
            'thumbnail'  => 'uploaded[thumbnail]|max_size[thumbnail,2048]|is_image[thumbnail]|mime_in[thumbnail,image/jpg,image/jpeg,image/png,image/webp]|ext_in[thumbnail,jpg,jpeg,png,webp]',
        ])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $firstCategory = (new CategoryModel())->find($categories[0]);
        if (! $firstCategory) {
            return $this->response->setJSON(['success' => false, 'message' => 'Kategori tidak ditemukan']);
        }

        $thumbnail     = $this->request->getFile('thumbnail');
        $thumbnailName = $thumbnail->getRandomName();
        $thumbnail->move(FCPATH . 'uploads/posters', $thumbnailName);
        ImageOptimizer::optimize(FCPATH . 'uploads/posters/' . $thumbnailName);

        $data = [
            'title'      => $this->request->getPost('title'),
            'category'   => $firstCategory['name'],
            'link_drive' => $this->request->getPost('link_drive'),
            'thumbnail'  => $thumbnailName,
        ];

        if ($this->posterModel->insert($data)) {
            $posterId = $this->posterModel->getInsertID();
            $this->posterModel->syncCategories($posterId, $categories);
            return $this->response->setJSON(['success' => true, 'message' => 'Poster berhasil ditambahkan']);
        }

        if (is_file(FCPATH . 'uploads/posters/' . $thumbnailName)) {
            @unlink(FCPATH . 'uploads/posters/' . $thumbnailName);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menambahkan poster']);
    }

    public function ubahPoster($id)
    {
        $this->response->setContentType('application/json');

        $categories = $this->request->getPost('categories');
        if (empty($categories)) {
            return $this->response->setJSON(['success' => false, 'errors' => ['category' => 'Kategori wajib dipilih']]);
        }

        if (! $this->validate([
            'title'      => 'required|min_length[5]',
            'link_drive' => 'required|valid_url',
        ])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $poster        = $this->posterModel->find($id);
        $firstCategory = (new CategoryModel())->find($categories[0]);
        if (! $poster || ! $firstCategory) {
            return $this->response->setJSON(['success' => false, 'message' => 'Poster atau kategori tidak ditemukan']);
        }

        $data = [
            'title'      => $this->request->getPost('title'),
            'category'   => $firstCategory['name'],
            'link_drive' => $this->request->getPost('link_drive'),
        ];

        $newThumbName = null;
        $oldThumbName = $poster['thumbnail'] ?? null;
        $thumbnail    = $this->request->getFile('thumbnail');
        if ($thumbnail && $thumbnail->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $this->validate([
                'thumbnail' => 'uploaded[thumbnail]|max_size[thumbnail,2048]|is_image[thumbnail]|mime_in[thumbnail,image/jpg,image/jpeg,image/png,image/webp]|ext_in[thumbnail,jpg,jpeg,png,webp]',
            ])) {
                return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
            }

            $newThumbName = $thumbnail->getRandomName();
            $thumbnail->move(FCPATH . 'uploads/posters', $newThumbName);
            ImageOptimizer::optimize(FCPATH . 'uploads/posters/' . $newThumbName);
            $data['thumbnail'] = $newThumbName;
        }

        if ($this->posterModel->update($id, $data)) {
            $this->posterModel->syncCategories($id, $categories);
            if ($newThumbName !== null && ! empty($oldThumbName)) {
                $oldPath = FCPATH . 'uploads/posters/' . $oldThumbName;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            return $this->response->setJSON(['success' => true, 'message' => 'Poster berhasil diubah']);
        }

        if ($newThumbName !== null && is_file(FCPATH . 'uploads/posters/' . $newThumbName)) {
            @unlink(FCPATH . 'uploads/posters/' . $newThumbName);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengubah poster']);
    }

    public function hapusPoster($id)
    {
        $this->response->setContentType('application/json');

        $poster = $this->posterModel->find($id);
        if (! $poster) {
            return $this->response->setJSON(['success' => false, 'message' => 'Poster tidak ditemukan']);
        }

        if ($this->posterModel->delete($id)) {
            (new RunningTextModel())
                ->where('item_type', 'poster')
                ->where('item_id', (int) $id)
                ->delete();

            if (! empty($poster['thumbnail'])) {
                $path = FCPATH . 'uploads/posters/' . $poster['thumbnail'];
                if (is_file($path)) {
                    @unlink($path);
                }
            }
            return $this->response->setJSON(['success' => true, 'message' => 'Poster berhasil dihapus']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menghapus poster']);
    }
}
