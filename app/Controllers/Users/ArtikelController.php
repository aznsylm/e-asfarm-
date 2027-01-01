<?php

namespace App\Controllers\Users;

use App\Controllers\BaseController;
use App\Libraries\ImageOptimizer;
use App\Models\ArticleModel;
use App\Models\CategoryModel;

class ArtikelController extends BaseController
{
    public function artikelSaya()
    {
        helper('auth');
        $user         = current_user();
        $articleModel = new ArticleModel();

        $artikelSaya       = $articleModel->where('author_id', $user->id)->orderBy('created_at', 'DESC')->paginate(10);
        $artikelCategories = (new CategoryModel())->getByType('artikel');

        return view('users/artikel-saya', [
            'user'              => $user,
            'artikelSaya'       => $artikelSaya,
            'artikelCategories' => $artikelCategories,
            'pager'             => $articleModel->pager,
        ]);
    }

    public function tambahArtikel()
    {
        $this->response->setContentType('application/json');
        helper('auth');
        $user = current_user();

        if (! $user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User tidak terautentikasi']);
        }

        if (! $this->validate([
            'title'    => 'required|min_length[5]',
            'content'  => 'required|min_length[20]',
            'category' => 'required',
            'image'    => 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|ext_in[image,jpg,jpeg,png,webp]',
        ])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $image = $this->request->getFile('image');
        if (! $image || ! $image->isValid()) {
            return $this->response->setJSON(['success' => false, 'message' => 'File gambar tidak valid']);
        }

        $imageName = $image->getRandomName();
        if (! $image->move(FCPATH . 'uploads/articles', $imageName)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengupload gambar']);
        }
        ImageOptimizer::optimize(FCPATH . 'uploads/articles/' . $imageName);

        $articleModel = new ArticleModel();
        $title        = (string) $this->request->getPost('title');
        $content      = (string) $this->request->getPost('content');
        $categoryName = trim((string) $this->request->getPost('category'));

        $data = [
            'title'            => $title,
            'slug'             => $articleModel->generateSlug($title),
            'seo_title'        => $this->request->getPost('seo_title') ?: $title,
            'meta_description' => $this->request->getPost('meta_description') ?: substr(strip_tags($content), 0, 160),
            'content'          => $content,
            'category'         => $categoryName,
            'image'            => $imageName,
            'author_id'        => $user->id,
            'author_name'      => $user->username,
            'padukuhan_id'     => $user->padukuhan_id ?? session()->get('padukuhan_id'),
            'status'           => 'pending',
        ];

        if ($articleModel->insert($data)) {
            $articleId = $articleModel->getInsertID();
            $catRow    = (new CategoryModel())->where(['type' => 'artikel', 'name' => $categoryName])->first();
            if ($catRow) {
                $articleModel->syncCategories($articleId, [$catRow['id']]);
            }
            return $this->response->setJSON(['success' => true, 'message' => 'Artikel berhasil dibuat dan menunggu persetujuan admin']);
        }

        if (is_file(FCPATH . 'uploads/articles/' . $imageName)) {
            @unlink(FCPATH . 'uploads/articles/' . $imageName);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menambahkan artikel']);
    }

    public function ubahArtikel($id)
    {
        $this->response->setContentType('application/json');
        helper('auth');
        $user         = current_user();
        $articleModel = new ArticleModel();
        $article      = $articleModel->find($id);

        if (! $article || $article['author_id'] != $user->id) {
            return $this->response->setJSON(['success' => false, 'message' => 'Artikel tidak ditemukan atau Anda tidak memiliki akses']);
        }

        if (! $this->validate([
            'title'    => 'required|min_length[5]',
            'content'  => 'required|min_length[20]',
            'category' => 'required',
        ])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $title   = (string) $this->request->getPost('title');
        $content = (string) $this->request->getPost('content');
        $data    = [
            'title'            => $title,
            'slug'             => $articleModel->generateSlug($title, $id),
            'seo_title'        => $this->request->getPost('seo_title') ?: $title,
            'meta_description' => $this->request->getPost('meta_description') ?: substr(strip_tags($content), 0, 160),
            'content'          => $content,
            'category'         => trim((string) $this->request->getPost('category')),
            'status'           => 'pending',
        ];

        $newImageName = null;
        $oldImageName = $article['image'] ?? null;
        $image        = $this->request->getFile('image');
        if ($image && $image->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $this->validate([
                'image' => 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|ext_in[image,jpg,jpeg,png,webp]',
            ])) {
                return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
            }

            $newImageName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/articles', $newImageName);
            ImageOptimizer::optimize(FCPATH . 'uploads/articles/' . $newImageName);
            $data['image'] = $newImageName;
        }

        if ($articleModel->update($id, $data)) {
            $catRow = (new CategoryModel())->where(['type' => 'artikel', 'name' => $data['category']])->first();
            if ($catRow) {
                $articleModel->syncCategories($id, [$catRow['id']]);
            }
            if ($newImageName !== null && ! empty($oldImageName)) {
                $oldPath = FCPATH . 'uploads/articles/' . $oldImageName;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            return $this->response->setJSON(['success' => true, 'message' => 'Artikel berhasil diubah dan menunggu persetujuan admin']);
        }

        if ($newImageName !== null && is_file(FCPATH . 'uploads/articles/' . $newImageName)) {
            @unlink(FCPATH . 'uploads/articles/' . $newImageName);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengubah artikel']);
    }

    public function hapusArtikel($id)
    {
        $this->response->setContentType('application/json');
        helper('auth');
        $user         = current_user();
        $articleModel = new ArticleModel();
        $article      = $articleModel->find($id);

        if (! $article || $article['author_id'] != $user->id) {
            return $this->response->setJSON(['success' => false, 'message' => 'Artikel tidak ditemukan atau Anda tidak memiliki akses']);
        }

        if ($articleModel->delete($id)) {
            if (! empty($article['image'])) {
                $path = FCPATH . 'uploads/articles/' . $article['image'];
                if (is_file($path)) {
                    @unlink($path);
                }
            }
            return $this->response->setJSON(['success' => true, 'message' => 'Artikel berhasil dihapus']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menghapus artikel']);
    }
}
