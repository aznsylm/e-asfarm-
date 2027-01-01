<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\Faq\FaqModel;

class FaqAdminController extends BaseController
{
    protected FaqModel $faqModel;

    public function __construct()
    {
        $this->faqModel = new FaqModel();
    }

    public function kelolaFaq()
    {
        $faqs = $this->faqModel->orderBy('created_at', 'DESC')->paginate(10);
        foreach ($faqs as &$faq) {
            $faq['categories'] = $this->faqModel->getCategories($faq['id']);
        }
        unset($faq);

        return view('admin/kelola-faq', [
            'faqs'       => $faqs,
            'pager'      => $this->faqModel->pager,
            'users'      => [],
            'articles'   => [],
            'posters'    => [],
            'title'      => 'Kelola Tanya Jawab',
            'breadcrumb' => 'Kelola Tanya Jawab',
        ]);
    }

    public function tambahFaq()
    {
        $this->response->setContentType('application/json');

        $categories = $this->request->getPost('categories');
        if (empty($categories)) {
            return $this->response->setJSON(['success' => false, 'errors' => ['category' => 'Kategori wajib dipilih']]);
        }

        if (! $this->validate([
            'pertanyaan' => 'required|min_length[10]',
            'jawaban'    => 'required|min_length[10]',
        ])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $firstCategory = (new CategoryModel())->find($categories[0]);
        if (! $firstCategory) {
            return $this->response->setJSON(['success' => false, 'message' => 'Kategori tidak ditemukan']);
        }

        $data = [
            'pertanyaan' => $this->request->getPost('pertanyaan'),
            'jawaban'    => $this->request->getPost('jawaban'),
            'category'   => $firstCategory['slug'],
        ];

        if ($this->faqModel->insert($data)) {
            $faqId = $this->faqModel->getInsertID();
            $this->faqModel->syncCategories($faqId, $categories);
            return $this->response->setJSON(['success' => true, 'message' => 'FAQ berhasil ditambahkan']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menambahkan FAQ']);
    }

    public function ubahFaq($id)
    {
        $this->response->setContentType('application/json');

        $categories = $this->request->getPost('categories');
        if (empty($categories)) {
            return $this->response->setJSON(['success' => false, 'errors' => ['category' => 'Kategori wajib dipilih']]);
        }

        if (! $this->validate([
            'pertanyaan' => 'required|min_length[10]',
            'jawaban'    => 'required|min_length[10]',
        ])) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $firstCategory = (new CategoryModel())->find($categories[0]);
        if (! $firstCategory) {
            return $this->response->setJSON(['success' => false, 'message' => 'Kategori tidak ditemukan']);
        }

        $data = [
            'pertanyaan' => $this->request->getPost('pertanyaan'),
            'jawaban'    => $this->request->getPost('jawaban'),
            'category'   => $firstCategory['slug'],
        ];

        if ($this->faqModel->update($id, $data)) {
            $this->faqModel->syncCategories($id, $categories);
            return $this->response->setJSON(['success' => true, 'message' => 'FAQ berhasil diubah']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengubah FAQ']);
    }

    public function hapusFaq($id)
    {
        $this->response->setContentType('application/json');

        if ($this->faqModel->delete($id)) {
            return $this->response->setJSON(['success' => true, 'message' => 'FAQ berhasil dihapus']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menghapus FAQ']);
    }
}
