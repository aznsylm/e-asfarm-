<?php

namespace App\Controllers\Posts;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\PosterModel;

class PostsController extends BaseController
{
    public function index()
    {
        $articles = new ArticleModel();
        $title    = 'Semua Artikel';
        $search   = trim((string) $this->request->getGet('q'));

        $builder = $articles->select('id, title, slug, category, image, author_name, views, created_at, LEFT(content, 360) as content')
            ->where('status', 'approved');
        if ($search !== '') {
            $builder->groupStart()
                ->like('title', $search)
                ->orLike('category', $search)
                ->orLike('author_name', $search)
                ->groupEnd();
        }
        $cArtikel    = $builder->orderBy('id', 'DESC')->paginate(13);
        $pager       = $articles->pager;
        $name        = 'semua';
        $currentSlug = '';

        return view('post/category', compact('cArtikel', 'name', 'currentSlug', 'search', 'title', 'pager'));
    }

    public function category($slug)
    {
        $categoryModel = new \App\Models\CategoryModel();
        $category      = $categoryModel->where('slug', $slug)->where('type', 'artikel')->first();

        if (! $category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $articles     = new ArticleModel();
        $title        = 'Kategori';
        $categoryName = $category['name'];
        $search       = trim((string) $this->request->getGet('q'));

        $builder = $articles
            ->distinct()
            ->select('articles.id, articles.title, articles.slug, articles.category, articles.image, articles.author_name, articles.views, articles.created_at, LEFT(articles.content, 360) as content')
            ->join('article_categories', 'article_categories.article_id = articles.id')
            ->where('article_categories.category_id', $category['id'])
            ->where('articles.status', 'approved');

        if ($search !== '') {
            $builder->groupStart()
                ->like('articles.title', $search)
                ->orLike('articles.author_name', $search)
                ->groupEnd();
        }

        $cArtikel    = $builder->groupBy('articles.id')->orderBy('articles.created_at', 'DESC')->paginate(13);
        $pager       = $articles->pager;
        $name        = $categoryName;
        $currentSlug = $slug;

        return view('post/category', compact('cArtikel', 'name', 'currentSlug', 'search', 'title', 'pager'));
    }

    public function singlePost($slugOrId)
    {
        $articleModel = new ArticleModel();
        $title = 'Artikel';

        // Cek apakah slug atau ID (hanya tampilkan artikel berstatus approved untuk publik)
        if (is_numeric($slugOrId)) {
            $artikel = $articleModel->where('status', 'approved')->find($slugOrId);
        } else {
            $artikel = $articleModel->where(['slug' => $slugOrId, 'status' => 'approved'])->first();
        }
        
        if (!$artikel) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Track views dengan session (unique per session)
        $session = session();
        $viewedArticles = $session->get('viewed_articles') ?? [];
        
        if (!in_array($artikel['id'], $viewedArticles)) {
            // Increment views
            $articleModel->set('views', 'views + 1', false)
                        ->where('id', $artikel['id'])
                        ->update();
            
            // Simpan ke session
            $viewedArticles[] = $artikel['id'];
            $session->set('viewed_articles', $viewedArticles);
            
            // Refresh data artikel untuk mendapatkan views terbaru
            $artikel = $articleModel->find($artikel['id']);
        }

        $numCategories = [
            ['name' => 'Farmasi', 'id' => 1, 'count_posts' => (new ArticleModel())->where(['category' => 'Farmasi', 'status' => 'approved'])->countAllResults()],
            ['name' => 'Gizi', 'id' => 2, 'count_posts' => (new ArticleModel())->where(['category' => 'Gizi', 'status' => 'approved'])->countAllResults()],
            ['name' => 'Bidan', 'id' => 3, 'count_posts' => (new ArticleModel())->where(['category' => 'Bidan', 'status' => 'approved'])->countAllResults()],
        ];

        $popPosts = (new ArticleModel())->where('status', 'approved')->orderBy('id', 'DESC')->findAll(3);
        $moreBlogPosts = (new ArticleModel())->where(['id !=' => $artikel['id'], 'status' => 'approved'])->orderBy('id', 'DESC')->findAll(4);
        
        // Artikel terkait (kategori sama, exclude artikel saat ini, batas 5)
        $relatedArticles = (new ArticleModel())->where(['category' => $artikel['category'], 'id !=' => $artikel['id'], 'status' => 'approved'])->orderBy('id', 'DESC')->findAll(5);
        
        // 2 Poster terbaru
        $posterModel = new PosterModel();
        $latestPosters = $posterModel->orderBy('id', 'DESC')->findAll(2);

        return view('post/single',  compact('title', 'artikel', 'numCategories', 'popPosts', 'moreBlogPosts', 'relatedArticles', 'latestPosters'));
    }

    public function kategori($name)
    {
        return $this->category($name);
    }

    public function bacaArtikel($id)
    {
        return $this->singlePost($id);
    }
}
