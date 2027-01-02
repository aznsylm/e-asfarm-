<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ImageOptimizer;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use App\Models\UserModel;
use App\Services\KelasOrangTua\KurikulumService;

class ArtikelAdminController extends BaseController
{
    use AdminAuthTrait;

    protected ArticleModel $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
    }

    public function kelolaArtikel()
    {
        $userRole    = session()->get('role') ?? 'admin';
        $padukuhanId = session()->get('padukuhan_id');

        if ($userRole === 'admin') {
            $adminPadId = (int) $padukuhanId;
            if ($adminPadId > 0) {
                $approvedArticles = $this->articleModel->select('articles.*')
                    ->join('users', 'users.id = articles.author_id')
                    ->where('articles.status', 'approved')
                    ->where('users.padukuhan_id', $adminPadId)
                    ->orderBy('articles.created_at', 'DESC')
                    ->paginate(10, 'approved');
                $pagerApproved = $this->articleModel->pager;

                $pendingArticles = $this->articleModel->select('articles.*')
                    ->join('users', 'users.id = articles.author_id')
                    ->where('articles.status', 'pending')
                    ->where('users.padukuhan_id', $adminPadId)
                    ->orderBy('articles.created_at', 'DESC')
                    ->paginate(10, 'pending');
                $pagerPending = $this->articleModel->pager;

                $rejectedArticles = $this->articleModel->select('articles.*')
                    ->join('users', 'users.id = articles.author_id')
                    ->where('articles.status', 'rejected')
                    ->where('users.padukuhan_id', $adminPadId)
                    ->orderBy('articles.created_at', 'DESC')
                    ->paginate(10, 'rejected');
                $pagerRejected = $this->articleModel->pager;
            } else {
                $approvedArticles = [];
                $pendingArticles  = [];
                $rejectedArticles = [];
                $pagerApproved    = $this->articleModel->pager;
                $pagerPending     = $this->articleModel->pager;
                $pagerRejected    = $this->articleModel->pager;
            }
        } else {
            $approvedArticles = $this->articleModel->where('status', 'approved')->orderBy('created_at', 'DESC')->paginate(10, 'approved');
            $pagerApproved    = $this->articleModel->pager;

            $pendingArticles = $this->articleModel->where('status', 'pending')->orderBy('created_at', 'DESC')->paginate(10, 'pending');
            $pagerPending    = $this->articleModel->pager;

            $rejectedArticles = $this->articleModel->where('status', 'rejected')->orderBy('created_at', 'DESC')->paginate(10, 'rejected');
            $pagerRejected    = $this->articleModel->pager;
        }

        foreach ($approvedArticles as &$article) {
            $article['categories'] = $this->articleModel->getCategories($article['id']);
        }
        foreach ($pendingArticles as &$article) {
            $article['categories'] = $this->articleModel->getCategories($article['id']);
        }
        foreach ($rejectedArticles as &$article) {
            $article['categories'] = $this->articleModel->getCategories($article['id']);
        }
        unset($article);

        $allArticles = array_merge($approvedArticles, $pendingArticles, $rejectedArticles);

        return view('admin/kelola-artikel', [
            'approvedArticles' => $approvedArticles,
            'pagerApproved'    => $pagerApproved,
            'pendingArticles'  => $pendingArticles,
            'pagerPending'     => $pagerPending,
            'rejectedArticles' => $rejectedArticles,
            'pagerRejected'    => $pagerRejected,
            'users'            => [],
            'articles'         => $allArticles,
            'faqs'             => [],
            'posters'          => [],
            'title'            => 'Kelola Artikel',
            'breadcrumb'       => 'Kelola Artikel',
            'userRole'         => $userRole,
            'adminPadukuhanId' => $padukuhanId,
        ]);
    }

    public function tambahArtikel()
    {
        $this->response->setContentType('application/json');

        $categories = $this->request->getPost('categories');
        if (empty($categories)) {
            return $this->response->setJSON(['success' => false, 'errors' => ['category' => 'Kategori wajib dipilih']]);
        }

        if (! $this->validate([
            'title'   => 'required|min_length[5]|max_length[150]',
            'content' => 'required',
            'image'   => 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|ext_in[image,jpg,jpeg,png,webp]',
        ])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $cleanContent = KurikulumService::sanitizeArtikelHtml((string) $this->request->getPost('content'));
        $plainContent = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($cleanContent), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
        if (mb_strlen($plainContent) < 20) {
            return $this->response->setJSON(['success' => false, 'errors' => ['content' => 'Konten artikel minimal 20 karakter teks.']]);
        }

        $firstCategory = (new CategoryModel())->find($categories[0]);
        if (! $firstCategory) {
            return $this->response->setJSON(['success' => false, 'message' => 'Kategori tidak ditemukan']);
        }

        $user      = $this->getAuthUser();
        $image     = $this->request->getFile('image');
        $imageName = $image->getRandomName();
        $image->move(FCPATH . 'uploads/articles', $imageName);
        ImageOptimizer::optimize(FCPATH . 'uploads/articles/' . $imageName);

        $status   = in_array($user->role, ['admin', 'superadmin'], true) ? 'approved' : 'pending';
        $title    = trim((string) $this->request->getPost('title'));
        $slug     = $this->articleModel->generateSlug($title);
        $seoTitle = $this->request->getPost('seo_title') ?: $title;
        $metaDesc = $this->request->getPost('meta_description') ?: mb_substr($plainContent, 0, 160);

        $padukuhanId = null;
        if ($user->role === 'admin') {
            $padukuhanId = $user->padukuhan_id ?? session()->get('padukuhan_id');
        } elseif ($user->role === 'pengguna') {
            $userData    = (new UserModel())->find($user->id);
            $padukuhanId = $userData['padukuhan_id'] ?? null;
        }

        $data = [
            'title'            => $title,
            'slug'             => $slug,
            'seo_title'        => $seoTitle,
            'meta_description' => $metaDesc,
            'content'          => $cleanContent,
            'category'         => $firstCategory['name'],
            'image'            => $imageName,
            'author_id'        => ((int) $user->id > 0) ? (int) $user->id : null,
            'author_name'      => $user->username,
            'padukuhan_id'     => $padukuhanId,
            'status'           => $status,
            'approved_by'      => ($status === 'approved' && (int) $user->id > 0) ? (int) $user->id : null,
            'approved_at'      => ($status === 'approved') ? date('Y-m-d H:i:s') : null,
        ];

        if ($this->articleModel->insert($data)) {
            $articleId = $this->articleModel->getInsertID();
            $this->articleModel->syncCategories($articleId, $categories);
            $message = ($status === 'approved') ? 'Artikel berhasil dipublish' : 'Artikel berhasil dibuat, menunggu persetujuan admin';
            return $this->response->setJSON(['success' => true, 'message' => $message]);
        }

        if (is_file(FCPATH . 'uploads/articles/' . $imageName)) {
            @unlink(FCPATH . 'uploads/articles/' . $imageName);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menambahkan artikel']);
    }

    public function ubahArtikel($id)
    {
        $this->response->setContentType('application/json');

        $userRole    = session()->get('role') ?? 'admin';
        $padukuhanId = session()->get('padukuhan_id');

        if (! $this->articleModel->canAdminManage($id, $padukuhanId, $userRole)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Anda hanya bisa mengedit artikel dari pengguna di padukuhan Anda']);
        }

        $categories = $this->request->getPost('categories');
        if (empty($categories)) {
            return $this->response->setJSON(['success' => false, 'errors' => ['category' => 'Kategori wajib dipilih']]);
        }

        if (! $this->validate([
            'title'   => 'required|min_length[5]|max_length[150]',
            'content' => 'required',
        ])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $cleanContent = KurikulumService::sanitizeArtikelHtml((string) $this->request->getPost('content'));
        $plainContent = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($cleanContent), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
        if (mb_strlen($plainContent) < 20) {
            return $this->response->setJSON(['success' => false, 'errors' => ['content' => 'Konten artikel minimal 20 karakter teks.']]);
        }

        $article       = $this->articleModel->find($id);
        $firstCategory = (new CategoryModel())->find($categories[0]);
        if (! $article || ! $firstCategory) {
            return $this->response->setJSON(['success' => false, 'message' => 'Artikel atau kategori tidak ditemukan']);
        }

        $title = trim((string) $this->request->getPost('title'));
        $data  = [
            'title'            => $title,
            'slug'             => $this->articleModel->generateSlug($title, $id),
            'seo_title'        => $this->request->getPost('seo_title') ?: $title,
            'meta_description' => $this->request->getPost('meta_description') ?: mb_substr($plainContent, 0, 160),
            'content'          => $cleanContent,
            'category'         => $firstCategory['name'],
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

        if ($this->articleModel->update($id, $data)) {
            $this->articleModel->syncCategories($id, $categories);
            if ($newImageName !== null && ! empty($oldImageName)) {
                $oldPath = FCPATH . 'uploads/articles/' . $oldImageName;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            return $this->response->setJSON(['success' => true, 'message' => 'Artikel berhasil diubah']);
        }

        if ($newImageName !== null && is_file(FCPATH . 'uploads/articles/' . $newImageName)) {
            @unlink(FCPATH . 'uploads/articles/' . $newImageName);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengubah artikel']);
    }

    public function hapusArtikel($id)
    {
        $this->response->setContentType('application/json');

        $userRole    = session()->get('role') ?? 'admin';
        $padukuhanId = session()->get('padukuhan_id');

        if (! $this->articleModel->canAdminManage($id, $padukuhanId, $userRole)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Anda hanya bisa menghapus artikel dari pengguna di padukuhan Anda']);
        }

        $article = $this->articleModel->find($id);
        if (! $article) {
            return $this->response->setJSON(['success' => false, 'message' => 'Artikel tidak ditemukan']);
        }

        if ($this->articleModel->delete($id)) {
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

    public function setujuiArtikel($id)
    {
        $this->response->setContentType('application/json');
        $user        = $this->getAuthUser();
        $userRole    = session()->get('role') ?? 'admin';
        $padukuhanId = session()->get('padukuhan_id');

        if (! $this->articleModel->canAdminManage($id, $padukuhanId, $userRole)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Anda hanya bisa approve artikel dari pengguna di padukuhan Anda']);
        }

        if ($this->articleModel->approveArticle($id, $user->id > 0 ? $user->id : null)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Artikel berhasil disetujui']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menyetujui artikel']);
    }

    public function tolakArtikel($id)
    {
        $this->response->setContentType('application/json');
        $userRole    = session()->get('role') ?? 'admin';
        $padukuhanId = session()->get('padukuhan_id');

        if (! $this->articleModel->canAdminManage($id, $padukuhanId, $userRole)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Anda hanya bisa reject artikel dari pengguna di padukuhan Anda']);
        }

        if ($this->articleModel->rejectArticle($id)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Artikel berhasil ditolak']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menolak artikel']);
    }

    public function updateStatusArtikel($id)
    {
        $this->response->setContentType('application/json');
        $userRole    = session()->get('role') ?? 'admin';
        $padukuhanId = session()->get('padukuhan_id');
        $status      = $this->request->getPost('status');

        if (! $this->articleModel->canAdminManage($id, $padukuhanId, $userRole)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Anda hanya bisa mengubah status artikel dari pengguna di padukuhan Anda']);
        }

        if (! in_array($status, ['pending', 'approved', 'rejected'], true)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Status tidak valid']);
        }

        $data = ['status' => $status];
        if ($status === 'approved') {
            $user                = $this->getAuthUser();
            $data['approved_by'] = $user->id > 0 ? $user->id : null;
            $data['approved_at'] = date('Y-m-d H:i:s');
        } else {
            $data['approved_by'] = null;
            $data['approved_at'] = null;
        }

        if ($this->articleModel->update($id, $data)) {
            $statusText = [
                'pending'  => 'Pending',
                'approved' => 'Approved & Published',
                'rejected' => 'Rejected',
            ];
            return $this->response->setJSON(['success' => true, 'message' => 'Status artikel berhasil diubah menjadi ' . $statusText[$status]]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengubah status artikel']);
    }
}
