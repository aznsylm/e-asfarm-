<?php

namespace App\Controllers\Poster;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\PosterModel;

class Poster extends BaseController
{
    protected PosterModel $posterModel;

    public function __construct()
    {
        $this->posterModel = new PosterModel();
    }

    public function index()
    {
        $categoryModel = new CategoryModel();
        $categories    = $categoryModel->where(['type' => 'poster', 'is_active' => 1])->orderBy('name', 'ASC')->findAll();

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

        $builder = $this->posterModel->select('posters.*');
        if ($activeCat) {
            $builder->join('poster_categories', 'poster_categories.poster_id = posters.id')
                ->where('poster_categories.category_id', (int) $activeCat['id'])
                ->groupBy('posters.id');
        }
        if ($search !== '') {
            $builder->groupStart()
                ->like('posters.title', $search)
                ->orLike('posters.category', $search)
                ->groupEnd();
        }

        $posters = $builder->orderBy('posters.created_at', 'DESC')->paginate(12);
        $pager   = $this->posterModel->pager;

        return view('pages/poster', [
            'posters'       => $posters,
            'pager'         => $pager,
            'categories'    => $categories,
            'activeCatSlug' => $activeCat ? $activeCat['slug'] : '',
            'search'        => $search,
        ]);
    }
}
