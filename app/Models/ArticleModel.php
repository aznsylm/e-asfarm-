<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table = 'articles';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['title', 'slug', 'seo_title', 'meta_description', 'content', 'category', 'image', 'author_id', 'author_name', 'padukuhan_id', 'status', 'views', 'approved_by', 'approved_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getByStatus($status)
    {
        return $this->where('status', $status)->orderBy('created_at', 'DESC')->findAll();
    }

    public function approveArticle($id, $adminId)
    {
        return $this->update($id, [
            'status' => 'approved',
            'approved_by' => $adminId,
            'approved_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function rejectArticle($id)
    {
        return $this->update($id, ['status' => 'rejected']);
    }

    public function generateSlug($title, $id = null)
    {
        $slug = url_title($title, '-', true);
        $originalSlug = $slug;
        $counter = 1;

        while (true) {
            $builder = $this->builder();
            $builder->where('slug', $slug);
            if ($id) {
                $builder->where('id !=', $id);
            }
            $exists = $builder->countAllResults() > 0;

            if (!$exists) {
                break;
            }
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function getBySlug($slug)
    {
        return $this->where('slug', $slug)->first();
    }

    public function getArticleWithPadukuhan($articleId)
    {
        return $this->select('articles.*, users.padukuhan_id as author_padukuhan_id')
                    ->join('users', 'users.id = articles.author_id', 'left')
                    ->where('articles.id', $articleId)
                    ->first();
    }

    public function canAdminManage($articleId, $adminPadukuhanId, $adminRole)
    {
        if ($adminRole === 'superadmin') {
            return true;
        }

        $adminPadId = (int) $adminPadukuhanId;
        if ($adminPadId <= 0) {
            return false;
        }

        $article = $this->getArticleWithPadukuhan($articleId);
        if (! $article) {
            return false;
        }

        // Admin padukuhan hanya boleh mengelola artikel milik padukuhannya sendiri (prioritaskan padukuhan terkini author)
        $artikelPadId = (int) ($article['author_padukuhan_id'] ?? $article['padukuhan_id'] ?? 0);
        if ($artikelPadId <= 0) {
            return false;
        }

        return $artikelPadId === $adminPadId;
    }

    public function getAllWithPadukuhan()
    {
        return $this->select('articles.*, users.padukuhan_id as author_padukuhan_id, padukuhan.nama_padukuhan')
                    ->join('users', 'users.id = articles.author_id', 'left')
                    ->join('padukuhan', 'padukuhan.id = users.padukuhan_id', 'left')
                    ->orderBy('articles.created_at', 'DESC')
                    ->findAll();
    }

    public function getCategories($articleId)
    {
        return $this->db->table('article_categories')
            ->select('categories.*')
            ->join('categories', 'categories.id = article_categories.category_id')
            ->where('article_categories.article_id', $articleId)
            ->get()->getResultArray();
    }

    public function syncCategories($articleId, $categoryIds)
    {
        $uniqueIds = array_values(array_unique(array_filter(array_map('intval', (array) $categoryIds), static fn($v) => $v > 0)));
        $this->db->transStart();
        $this->db->table('article_categories')->where('article_id', $articleId)->delete();
        if (! empty($uniqueIds)) {
            $data = array_map(static fn($catId) => ['article_id' => (int) $articleId, 'category_id' => $catId], $uniqueIds);
            $this->db->table('article_categories')->insertBatch($data);
        }
        $this->db->transComplete();
    }
}
