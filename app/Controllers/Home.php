<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\PosterModel;
use App\Models\ModulModel;
use App\Models\CategoryModel;
use App\Models\RunningTextModel;
use App\Models\PadukuhanModel;
use App\Models\Faq\FaqModel;
use App\Models\Monitoring\MonitoringIbuHamilModel;
use App\Models\MonitoringBalita\MonitoringBalitaModel;
use App\Models\MonitoringRemaja\MonitoringRemajaModel;

class Home extends BaseController
{
    /**
     * Menampilkan halaman utama dengan daftar posting terbaru dan sebagainya.
     *
     * @return string
     */
    public function beranda(): string
    {
        $articles = new ArticleModel();
        $posterModel = new PosterModel();
        $modulModel = new ModulModel();
        $categoryModel = new CategoryModel();
        $runningTextModel = new RunningTextModel();
        $faqModel = new FaqModel();
        $padukuhanModel = new PadukuhanModel();

        $title = 'Beranda';

        // 5 artikel terbaru untuk layout editorial asimetris Beranda (1 Utama + 4 Pendamping)
        $latestArticles = $articles
            ->select('id, title, slug, category, image, author_name, views, created_at, LEFT(content, 260) as content')
            ->where('status', 'approved')
            ->orderBy('id', 'DESC')
            ->findAll(5);
        $data = array_map(fn($item) => (object) $item, $latestArticles ?: []);
        $data1 = array_slice($data, 0, 1);
        $data3 = array_slice($data, 0, 2);
        $dataFourPosts = array_slice($data, 0, 4);

        // Statistik real dari database (cache ringan 5 menit agar Beranda cepat diakses)
        $stats = cache('pub_beranda_stats');
        if (! is_array($stats)) {
            $totalArtikel = $articles->where('status', 'approved')->countAllResults();
            $totalPadukuhan = $padukuhanModel->countAllResults();
            $totalPoster = $posterModel->countAllResults();
            $totalModul = $modulModel->countAllResults();
            $totalPeserta = (new MonitoringIbuHamilModel())->where('status', 'active')->countAllResults()
                + (new MonitoringBalitaModel())->countAllResults()
                + (new MonitoringRemajaModel())->countAllResults();

            $stats = [
                'artikel' => $totalArtikel,
                'padukuhan' => $totalPadukuhan,
                'materi' => $totalPoster + $totalModul,
                'peserta' => $totalPeserta,
            ];
            cache()->save('pub_beranda_stats', $stats, 300);
        }
        $totalArtikel = (int) ($stats['artikel'] ?? 0);

        // Running text / announcement bar
        $latestDownloads = $runningTextModel->getRunningTextItems();
        if (empty($latestDownloads)) {
            $fallbackPosters = $posterModel->orderBy('created_at', 'DESC')->findAll(5);
            $latestDownloads = array_map(function ($item) {
                return [
                    'item_type' => 'poster',
                    'poster_title' => $item['title'],
                    'poster_link' => $item['link_drive']
                ];
            }, $fallbackPosters);
        }

        // Poster, modul, dan 4 FAQ ringkas + daftar kategori FAQ untuk Beranda
        $latestPosters = $posterModel->orderBy('created_at', 'DESC')->findAll(4);
        $latestModuls  = $modulModel->orderBy('created_at', 'DESC')->findAll(4);
        $faqs          = $faqModel->orderBy('id', 'DESC')->findAll(4);
        $totalFaqs     = $faqModel->countAllResults();
        $faqCategories = $categoryModel->where(['type' => 'tanya_jawab', 'is_active' => 1])->orderBy('name', 'ASC')->findAll();

        // Kategori artikel aktif & link dinamis (fix: 'artikel/{slug}', bukan 'artikel/kategori/{slug}')
        $artikelCategories = $categoryModel->where(['type' => 'artikel', 'is_active' => 1])->findAll();
        $firstArtikelCategory = $artikelCategories[0] ?? null;
        $artikelLink = $firstArtikelCategory ? 'artikel/' . $firstArtikelCategory['slug'] : 'artikel';

        $firstTanyaJawabCategory = $faqCategories[0] ?? null;
        $tanyaJawabLink = $firstTanyaJawabCategory ? 'tanya-jawab/' . $firstTanyaJawabCategory['slug'] : 'tanya-jawab/umum';

        $categories = [['name' => 'Farmasi'], ['name' => 'Gizi'], ['name' => 'Bidan']];

        return view('home', compact(
            'title', 'data', 'data1', 'data3', 'dataFourPosts', 'categories',
            'totalArtikel', 'stats', 'latestDownloads', 'latestPosters', 'latestModuls',
            'faqs', 'totalFaqs', 'faqCategories', 'artikelCategories', 'artikelLink', 'tanyaJawabLink'
        ));
    }

    public function tentangKami()
    {
        return view('pages/tentang-kami');
    }

    public function kontak()
    {
        $padukuhanModel = new PadukuhanModel();
        return view('pages/kontak', [
            'title' => 'Kontak',
            'padukuhanList' => $padukuhanModel->orderBy('nama_padukuhan', 'ASC')->findAll()
        ]);
    }

    public function layanan()
    {
        $categoryModel = new CategoryModel();
        
        // Get first active artikel category
        $firstArtikelCategory = $categoryModel->where(['type' => 'artikel', 'is_active' => 1])->first();
        $artikelLink = $firstArtikelCategory ? 'artikel/' . $firstArtikelCategory['slug'] : 'artikel';
        
        // Get first active tanya_jawab category
        $firstTanyaJawabCategory = $categoryModel->where(['type' => 'tanya_jawab', 'is_active' => 1])->first();
        $tanyaJawabLink = $firstTanyaJawabCategory ? 'tanya-jawab/' . $firstTanyaJawabCategory['slug'] : 'tanya-jawab/umum';
        
        return view('pages/layanan', [
            'artikelLink' => $artikelLink,
            'tanyaJawabLink' => $tanyaJawabLink
        ]);
    }

    public function kalkulator()
    {
        return view('pages/kalkulator', [
            'title' => 'Kalkulator Kesehatan'
        ]);
    }

    public function etnomedisin()
    {
        $items = \App\Config\EtnomedisinData::all();
        return view('pages/etnomedisin', [
            'title' => 'Panduan Etnomedisin Aman',
            'items' => $items
        ]);
    }

    public function getArtikelByKategori()
    {
        $articles = new ArticleModel();
        $kategori = $this->request->getPost('kategori');
        
        if ($kategori === 'semua') {
            $data = $articles->where('status', 'approved')->orderBy('id', 'DESC')->findAll(5);
        } else {
            // Find category by slug
            $categoryModel = new CategoryModel();
            $cat = $categoryModel->where(['slug' => $kategori, 'type' => 'artikel'])->first();
            
            if ($cat) {
                $data = $articles
                    ->distinct()
                    ->select('articles.*')
                    ->join('article_categories', 'article_categories.article_id = articles.id')
                    ->where('article_categories.category_id', $cat['id'])
                    ->where('articles.status', 'approved')
                    ->groupBy('articles.id')
                    ->orderBy('articles.created_at', 'DESC')
                    ->findAll(5);
            } else {
                $data = [];
            }
        }
        
        return $this->response->setJSON($data ?: []);
    }

    // Method untuk backward compatibility
    public function index()
    {
        return $this->beranda();
    }

    // Method lama untuk backward compatibility
    public function aboutUs()
    {
        return $this->tentangKami();
    }


}

