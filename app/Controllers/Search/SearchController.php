<?php

namespace App\Controllers\Search;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\Faq\FaqModel;
use App\Models\PosterModel;
use App\Models\ModulModel;

class SearchController extends BaseController
{
    public function index()
    {
        $keyword = trim((string) ($this->request->getGet('q') ?? $this->request->getPost('q') ?? ''));
        $results = [];

        if ($keyword !== '') {
            $results = $this->search($keyword, 12);
        }

        return view('search/results', [
            'keyword' => $keyword,
            'results' => $results,
        ]);
    }

    public function handlePost()
    {
        $keyword = trim((string) $this->request->getPost('q'));
        return redirect()->to('/cari' . ($keyword !== '' ? '?q=' . urlencode($keyword) : ''));
    }

    public function live()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        if (mb_strlen($keyword) < 2) {
            return $this->response->setJSON(['total' => 0, 'results' => []]);
        }

        $all = $this->search($keyword, 4);
        return $this->response->setJSON([
            'total'   => count($all),
            'results' => array_slice($all, 0, 8),
        ]);
    }

    private function search($keyword, int $perGroupLimit = 12)
    {
        $results = [];
        $keyword = strtolower($keyword);
        
        // Cari halaman/menu berdasarkan keyword
        $pages = [
            'tanya jawab' => [
                'type' => 'Halaman',
                'title' => 'Tanya Jawab - FAQ Kesehatan Ibu dan Anak',
                'excerpt' => 'Temukan jawaban untuk pertanyaan seputar kehamilan, persalinan, menyusui, vaksin, dan nutrisi.',
                'url' => base_url('tanya-jawab/kehamilan'),
                'category' => 'Menu'
            ],
            'artikel' => [
                'type' => 'Halaman',
                'title' => 'Artikel Kesehatan - Farmasi, Kebidanan, Gizi',
                'excerpt' => 'Baca artikel kesehatan terpercaya dari para ahli farmasi, kebidanan, dan gizi.',
                'url' => base_url('artikel/farmasi'),
                'category' => 'Menu'
            ]
        ];
        
        // Cek apakah keyword cocok dengan nama halaman
        foreach ($pages as $pageKey => $pageData) {
            if (strpos($pageKey, $keyword) !== false || strpos($keyword, $pageKey) !== false) {
                $results[] = $pageData;
            }
        }
        
        // Cari artikel (dibatasi limit & hanya ambil cuplikan 220 char)
        $articleModel = new ArticleModel();
        $articles     = $articleModel->select('id, title, slug, category, LEFT(content, 220) as content')
            ->where('status', 'approved')
            ->groupStart()
            ->like('title', $keyword)
            ->orLike('content', $keyword)
            ->groupEnd()
            ->orderBy('id', 'DESC')
            ->findAll($perGroupLimit);

        foreach ($articles as $article) {
            $slug      = $article['slug'] ?: $article['id'];
            $excerpt   = trim(preg_replace('/\s+/', ' ', strip_tags(str_replace('<', ' <', (string) ($article['content'] ?? '')))));
            $results[] = [
                'type'     => 'Artikel',
                'title'    => $article['title'],
                'excerpt'  => mb_strimwidth($excerpt, 0, 150, '...'),
                'url'      => base_url('artikel/baca/' . $slug),
                'category' => ucfirst((string) $article['category']),
            ];
        }

        // Cari FAQ/Tanya Jawab
        $faqModel = new FaqModel();
        $faqs     = $faqModel->select('id, pertanyaan, LEFT(jawaban, 220) as jawaban')
            ->groupStart()
            ->like('pertanyaan', $keyword)
            ->orLike('jawaban', $keyword)
            ->groupEnd()
            ->orderBy('id', 'DESC')
            ->findAll($perGroupLimit);

        foreach ($faqs as $faq) {
            $results[] = [
                'type'     => 'Tanya Jawab',
                'title'    => $faq['pertanyaan'],
                'excerpt'  => mb_strimwidth(trim(strip_tags((string) $faq['jawaban'])), 0, 150, '...'),
                'url'      => base_url('tanya-jawab/kehamilan'),
                'category' => 'FAQ',
            ];
        }

        // Cari Poster
        $posterModel = new PosterModel();
        $posters     = $posterModel->select('id, title, category')
            ->like('title', $keyword)
            ->orderBy('id', 'DESC')
            ->findAll($perGroupLimit);

        foreach ($posters as $poster) {
            $results[] = [
                'type'     => 'Poster',
                'title'    => $poster['title'],
                'excerpt'  => 'Poster kesehatan: ' . $poster['title'],
                'url'      => base_url('poster?q=' . urlencode((string) $poster['title'])),
                'category' => ucfirst((string) $poster['category']),
            ];
        }

        // Cari Modul
        $modulModel = new ModulModel();
        $moduls     = $modulModel->select('id, title, category')
            ->like('title', $keyword)
            ->orderBy('id', 'DESC')
            ->findAll($perGroupLimit);

        foreach ($moduls as $modul) {
            $results[] = [
                'type'     => 'Modul',
                'title'    => $modul['title'],
                'excerpt'  => 'Modul edukasi: ' . $modul['title'],
                'url'      => base_url('modul?q=' . urlencode((string) $modul['title'])),
                'category' => ucfirst((string) $modul['category']),
            ];
        }
        
        return $results;
    }
}