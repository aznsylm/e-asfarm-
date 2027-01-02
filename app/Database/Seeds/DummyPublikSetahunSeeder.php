<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DummyPublikSetahunSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // Hindari duplikasi jika seeder dijalankan ulang
        $alreadySeeded = $db->table('articles')->like('slug', 'edukasi-1th-', 'after')->countAllResults();
        if ($alreadySeeded > 0) {
            echo "DummyPublikSetahunSeeder sudah pernah dijalankan ({$alreadySeeded} artikel dummy terdeteksi). Dilewati.\n";
            return;
        }

        // Ambil akun nyata di DB untuk variasi sumber penulis (Admin Padukuhan & Pasien)
        $admins = $db->table('users')
            ->select('id, username, full_name, padukuhan_id')
            ->where('role', 'admin')
            ->where('active', 1)
            ->get()->getResultArray();

        $pasienList = $db->table('users')
            ->select('id, username, full_name, padukuhan_id')
            ->where('role', 'pengguna')
            ->where('active', 1)
            ->get()->getResultArray();

        $padukuhanIds = array_column(
            $db->table('padukuhan')->select('id')->get()->getResultArray(),
            'id'
        );

        $images = [
            'bumil'  => 'dummy-bumil.webp',
            'balita' => 'dummy-balita.webp',
            'remaja' => 'dummy-remaja.webp',
            'obat'   => 'dummy-obat.webp',
            'herbal' => 'dummy-herbal.webp',
        ];
        $allImages = array_values($images);

        // =====================================================================
        // 1. SEED 120 ARTIKEL PUBLIK (SEBARAN 1 TAHUN: JAN 2026 – JAN 2027)
        // =====================================================================
        $artikelCats = [
            ['id' => 1, 'name' => 'Kesehatan Ibu Hamil & Menyusui', 'imgPool' => [$images['bumil'], $images['obat'], $images['herbal']]],
            ['id' => 2, 'name' => 'Kesehatan Balita & Anak',        'imgPool' => [$images['balita'], $images['obat'], $images['herbal']]],
            ['id' => 3, 'name' => 'Kesehatan Remaja',               'imgPool' => [$images['remaja'], $images['obat'], $images['herbal']]],
        ];

        $artikelTemplates = [
            1 => [
                'Panduan Minum Tablet Tambah Darah Saat Hamil agar Tidak Mual',
                'Mengenali Tanda Bahaya Kehamilan Trimester Pertama hingga Ketiga',
                'Menu Gizi Seimbang Harian untuk Ibu Hamil di Rumah',
                'Keamanan Obat Pereda Nyeri dan Demam bagi Ibu Menyusui',
                'Tips Melancarkan Produksi ASI dengan Pijat dan Asupan Cairan',
                'Pencegahan Anemia pada Ibu Hamil Melalui Pola Makan Lokal',
                'Pentingnya Pemeriksaan Antenatal Rutin di Posyandu dan Puskesmas',
                'Cara Aman Mengatasi Keluhan Maag dan Mual saat Kehamilan',
                'Peran Suami dan Keluarga dalam Mendampingi Ibu Menyusui',
                'Mengenal Cek KLIK BPOM Sebelum Ibu Hamil Mengonsumsi Suplemen',
                'Manfaat Daun Katuk dan Pangan Lokal untuk Ibu Menyusui',
                'Persiapan Persalinan Aman dan Buku KIA yang Wajib Dibawa',
                'Pemantauan Tekanan Darah Rutin untuk Mencegah Preeklamsia',
                'Cara Menyimpan ASI Perah agar Kualitas Nutrisi Tetap Terjaga',
                'Kapan Ibu Hamil Harus Segera Berkonsultasi ke Apoteker atau Bidan',
                'Tips Tidur Nyaman dan Aktivitas Fisik Ringan bagi Ibu Hamil',
                'Panduan Konsumsi Asam Folat dan Kalsium Selama Masa Kehamilan',
                'Mengatasi Kaki Bengkak Secara Aman pada Trimester Akhir',
                'Edukasi Penggunaan Obat Herbal yang Aman dan Tidak Aman untuk Bumil',
                'Menjaga Kebersihan Gigi dan Mulut Selama Masa Kehamilan',
            ],
            2 => [
                'Cara Tepat Menakar Obat Sirup Anak Menggunakan Sendok Takar',
                'Pertolongan Pertama di Rumah saat Anak Mengalami Demam Ringan',
                'Mengenali Perbedaan Batuk Pilek Virus dan Kapan Butuh ke Dokter',
                'Panduan MPASI Bergizi Seimbang untuk Bayi Usia 6 sampai 12 Bulan',
                'Bahaya Membeli Antibiotik Tanpa Resep Dokter untuk Balita',
                'Mengapa Madu Tidak Boleh Diberikan kepada Bayi di Bawah 1 Tahun',
                'Cara Membaca Grafik KMS dan Buku KIA Setelah Timbang Posyandu',
                'Kompres Hangat yang Benar untuk Membantu Menurunkan Suhu Anak',
                'Mencegah Stunting Sejak 1000 Hari Pertama Kehidupan Anak',
                'Tips Mengatasi Gerakan Tutup Mulut (GTM) pada Balita Tanpa Stres',
                'Cek KLIK BPOM Sebelum Memberikan Produk Herbal Kemasan pada Anak',
                'Cara Menyimpan Obat Anak di Rumah agar Tidak Rusak atau Kadaluarsa',
                'Perawatan Pendukung Non-Obat saat Anak Batuk Pilek di Rumah',
                'Jadwal Imunisasi Dasar Lengkap dan Manfaatnya bagi Kekebalan Anak',
                'Mengenali Tanda Dehidrasi pada Balita saat Diare dan Cara Oralit',
                'Etnomedisin Aman: Perawatan Luar Tradisional yang Ramah Kulit Anak',
                'Pentingnya Vitamin A dan Obat Cacing Berkala di Posyandu',
                'Tips Memilih Pakaian dan Ventilasi Kamar yang Nyaman untuk Balita',
                'Stimulasi Tumbuh Kembang Motorik dan Bicara Anak Usia 1–3 Tahun',
                'Langkah Aman Berkonsultasi dengan Apoteker Sebelum Swamedikasi Anak',
            ],
            3 => [
                'Pentingnya Sarapan Pagi untuk Konsentrasi Belajar Remaja',
                'Cara Efektif Mencegah Anemia pada Remaja Putri dengan TTD Mingguan',
                'Mengurangi Minuman Manis Kemasan dan Memilih Camilan Sehat',
                'Tips Mengatasi Nyeri Haid Secara Aman dengan Kompres dan Istirahat',
                'Bahaya Begadang bagi Daya Tahan Tubuh dan Pertumbuhan Remaja',
                'Aktivitas Fisik 30 Menit Sehari untuk Kesehatan Jantung Remaja',
                'Cerdas Memilih Produk Perawatan Kulit yang Terdaftar di BPOM',
                'Mengenal Gejala Kurang Darah (5L) yang Sering Diabaikan Pelajar',
                'Panduan Penggunaan Obat Maag dan Pereda Nyeri Secara Rasional',
                'Peran Air Putih Cukup dalam Menjaga Fokus dan Mood Sehari-hari',
                'Membangun Kebiasaan Cuci Tangan Pakai Sabun di Lingkungan Sekolah',
                'Tips Mengelola Stres Ujian dengan Pola Tidur dan Relaksasi Sehat',
                'Bahaya Mengonsumsi Obat atau Suplemen Tanpa Aturan Pakai Jelas',
                'Memahami Label Informasi Nilai Gizi pada Kemasan Makanan Ringan',
                'Pentingnya Asupan Protein dan Zat Besi pada Masa Pertumbuhan Remaja',
                'Edukasi Kesehatan Reproduksi Dasar dan Kebersihan Diri Remaja',
                'Manfaat Olahraga Bersama di Padukuhan untuk Kesehatan Mental',
                'Mengenali Hoaks Kesehatan di Media Sosial dan Cara Memverifikasinya',
                'Cara Mengatur Waktu Layar Gawai agar Mata Tidak Cepat Lelah',
                'Kapan Remaja Perlu Memeriksakan Kadar Hemoglobin di Puskesmas',
            ],
        ];

        $nowTs      = strtotime('2027-01-02 20:00:00');
        $yearAgoTs  = strtotime('-360 days', $nowTs);
        $artCount   = 0;

        for ($i = 1; $i <= 120; $i++) {
            $catInfo   = $artikelCats[($i - 1) % 3];
            $catId     = $catInfo['id'];
            $catName   = $catInfo['name'];
            $baseTitle = $artikelTemplates[$catId][intdiv($i - 1, 3) % count($artikelTemplates[$catId])];
            $seriKe    = intdiv($i - 1, 60) + 1;
            $title     = $seriKe > 1 ? "{$baseTitle} (Bagian {$seriKe})" : $baseTitle;
            $slug      = 'edukasi-1th-' . $i . '-' . url_title($baseTitle, '-', true);
            $imgFile   = $catInfo['imgPool'][($i - 1) % count($catInfo['imgPool'])];

            // Distribusi tanggal realistis sepanjang 1 tahun terakhir
            $createdTs  = $yearAgoTs + (int) round((($nowTs - $yearAgoTs) / 120) * $i);
            $createdAt  = date('Y-m-d H:i:s', $createdTs);
            $approvedAt = date('Y-m-d H:i:s', min($nowTs, $createdTs + 7200));

            // Distribusi sumber penulis & status:
            // i 1..54  => Admin Padukuhan (approved)
            // i 55..72 => SuperAdmin / Tim Farmasi (approved)
            // i 73..105 => Pasien (approved)
            // i 106..115 => Pasien (pending - 10 antrean approval)
            // i 116..120 => Pasien (rejected - 5 ditolak)
            $authorId    = null;
            $authorName  = 'Tim Farmasi E-Asfarm';
            $padukuhanId = ! empty($padukuhanIds) ? (int) $padukuhanIds[($i - 1) % count($padukuhanIds)] : null;
            $status      = 'approved';
            $approvedBy  = null;

            if ($i <= 54 && ! empty($admins)) {
                $adm         = $admins[($i - 1) % count($admins)];
                $authorId    = (int) $adm['id'];
                $authorName  = trim((string) ($adm['full_name'] ?: $adm['username']));
                $padukuhanId = ! empty($adm['padukuhan_id']) ? (int) $adm['padukuhan_id'] : $padukuhanId;
                $status      = 'approved';
                $approvedBy  = $authorId;
            } elseif ($i <= 72) {
                $authorId    = null;
                $authorName  = ($i % 2 === 0) ? 'apt. Nurul Kusumawardani, M.Farm' : 'apt. Emelda, M.Farm';
                $padukuhanId = null;
                $status      = 'approved';
            } else {
                if (! empty($pasienList)) {
                    $p           = $pasienList[($i - 1) % count($pasienList)];
                    $authorId    = (int) $p['id'];
                    $authorName  = trim((string) ($p['full_name'] ?: $p['username']));
                    $padukuhanId = ! empty($p['padukuhan_id']) ? (int) $p['padukuhan_id'] : $padukuhanId;
                } else {
                    $authorName = 'Warga Peserta E-Asfarm';
                }

                if ($i <= 105) {
                    $status     = 'approved';
                    $approvedBy = ! empty($admins) ? (int) $admins[0]['id'] : null;
                } elseif ($i <= 115) {
                    $status     = 'pending';
                    $approvedAt = null;
                    $approvedBy = null;
                } else {
                    $status     = 'rejected';
                    $approvedAt = null;
                    $approvedBy = null;
                }
            }

            $views   = ($status === 'approved') ? (45 + (($i * 37) % 1650)) : (($status === 'pending') ? 0 : 3);
            $content = "<h3>Ringkasan Edukasi</h3>"
                . "<p>Artikel ini membahas <strong>{$title}</strong> sebagai bagian dari panduan praktis keluarga dalam program E-Asfarm FKIK Universitas Alma Ata. Pemahaman yang tepat di tingkat rumah tangga membantu mencegah kesalahan penggunaan obat serta mendukung pemantauan kesehatan rutin bersama kader Posyandu.</p>"
                . "<h4>Langkah Praktis yang Dapat Diterapkan</h4>"
                . "<ul>"
                . "<li>Selalu perhatikan kondisi umum anggota keluarga dan catat perkembangan gejala secara berkala.</li>"
                . "<li>Pastikan setiap obat maupun produk herbal kemasan telah melalui pengecekan <strong>Cek KLIK</strong> (Kemasan, Label, Izin Edar BPOM, dan Kedaluwarsa).</li>"
                . "<li>Gunakan alat takar resmi untuk obat cair dan hindari penggunaan antibiotik tanpa resep dokter.</li>"
                . "<li>Segera konsultasikan dengan Apoteker E-Asfarm atau Puskesmas terdekat apabila keluhan tidak membaik.</li>"
                . "</ul>"
                . "<blockquote>Catatan: Informasi ini bersifat edukatif sebagai pendamping keluarga dan tidak menggantikan pemeriksaan langsung tenaga medis.</blockquote>";

            $db->table('articles')->insert([
                'title'            => $title,
                'slug'             => $slug,
                'seo_title'        => $title . ' | E-Asfarm',
                'meta_description' => "Panduan praktis {$title} dari program edukasi kesehatan keluarga E-Asfarm untuk warga dan kader padukuhan.",
                'content'          => $content,
                'category'         => $catName,
                'image'            => $imgFile,
                'author_id'        => $authorId,
                'padukuhan_id'     => $padukuhanId,
                'author_name'      => $authorName,
                'status'           => $status,
                'views'            => $views,
                'approved_by'      => $approvedBy,
                'approved_at'      => $approvedAt,
                'created_at'       => $createdAt,
                'updated_at'       => $createdAt,
            ]);

            $artId = (int) $db->insertID();
            $db->table('article_categories')->insert([
                'article_id'  => $artId,
                'category_id' => $catId,
            ]);
            $artCount++;
        }

        // =====================================================================
        // 2. SEED 105 POSTER EDUKASI PUBLIK (SEBARAN 1 TAHUN)
        // =====================================================================
        $posterCats = [
            ['id' => 10, 'name' => 'Ibu Hamil & Menyusui', 'imgPool' => [$images['bumil'], $images['obat'], $images['herbal']]],
            ['id' => 11, 'name' => 'Balita & Anak',        'imgPool' => [$images['balita'], $images['obat'], $images['herbal']]],
            ['id' => 12, 'name' => 'Remaja',               'imgPool' => [$images['remaja'], $images['obat'], $images['herbal']]],
        ];

        $posterTopics = [
            10 => [
                'Poster Cek KLIK Obat Aman untuk Ibu Hamil',
                'Infografis Porsi Isi Piringku Ibu Hamil & Menyusui',
                'Poster Tanda Bahaya Kehamilan yang Wajib Diwaspadai',
                'Panduan Jadwal Minum Tablet Tambah Darah Bumil',
                'Infografis Cara Penyimpanan ASI Perah di Rumah',
                'Poster Posisi Pelekatan Menyusui yang Benar',
                'Panduan Aktivitas Fisik & Senam Ringan Ibu Hamil',
                'Infografis Pencegahan Preeklamsia Sejak Dini',
                'Poster Pangan Lokal Tinggi Zat Besi & Asam Folat',
                'Panduan Kunjungan Antenatal Minimal 6 Kali',
                'Infografis Herbal Aman dan Perlu Dihindari Saat Hamil',
                'Poster Persiapan Tas Bersalin & Buku KIA',
            ],
            11 => [
                'Poster Cara Menggunakan Sendok Takar Obat Sirup Anak',
                'Infografis 4 Langkah Cek KLIK BPOM Obat & Herbal Anak',
                'Poster Pertolongan Pertama Demam Anak di Rumah',
                'Infografis Kenali Bahaya Antibiotik Tanpa Resep',
                'Poster Larangan Madu untuk Bayi di Bawah 12 Bulan',
                'Panduan Tekstur & Porsi MPASI Usia 6–24 Bulan',
                'Infografis Tanda Bahaya Batuk Pilek yang Harus ke IGD',
                'Poster Jadwal Imunisasi Dasar Lengkap Balita',
                'Panduan Cara Membuat & Memberikan Oralit saat Diare',
                'Infografis Perawatan Kompres Hangat & Cairan Cukup',
                'Poster Cara Membaca Kurva Pertumbuhan KMS Posyandu',
                'Panduan Penyimpanan Obat Keluarga Aman dari Jangkauan Anak',
            ],
            12 => [
                'Poster Minum TTD Seminggu Sekali Cegah Anemia Remaja',
                'Infografis Kenali Gejala 5L (Lemah, Letih, Lesu, Lelah, Lalai)',
                'Poster Sarapan Sehat Sebelum Berangkat Sekolah',
                'Infografis Batas Aman Konsumsi Gula, Garam, dan Lemak',
                'Poster Cerdas Cek Izin BPOM Produk Skincare Remaja',
                'Panduan Mengatasi Nyeri Haid Tanpa Obat Berlebihan',
                'Infografis Bahaya Begadang dan Tips Tidur Berkualitas',
                'Poster 30 Menit Gerak Aktif Setiap Hari untuk Pelajar',
                'Panduan Membaca Label Nilai Gizi Kemasan Makanan',
                'Infografis Jaga Kesehatan Mata dari Layar Gawai',
                'Poster Bijak Menggunakan Obat Maag dan Pereda Nyeri',
                'Panduan Cuci Tangan Pakai Sabun 6 Langkah WHO',
            ],
        ];

        $posterCount = 0;
        for ($i = 1; $i <= 105; $i++) {
            $catInfo   = $posterCats[($i - 1) % 3];
            $catId     = $catInfo['id'];
            $catName   = $catInfo['name'];
            $baseTitle = $posterTopics[$catId][intdiv($i - 1, 3) % count($posterTopics[$catId])];
            $edisi     = intdiv($i - 1, 36) + 1;
            $title     = $edisi > 1 ? "{$baseTitle} — Edisi {$edisi}" : $baseTitle;
            $thumb     = $catInfo['imgPool'][($i - 1) % count($catInfo['imgPool'])];
            $createdTs = $yearAgoTs + (int) round((($nowTs - $yearAgoTs) / 105) * $i);
            $createdAt = date('Y-m-d H:i:s', $createdTs);

            $db->table('posters')->insert([
                'title'      => $title,
                'category'   => $catName,
                'link_drive' => 'https://drive.google.com/file/d/1DummyPosterEAsfarm' . str_pad((string) $i, 3, '0', STR_PAD_LEFT) . '/view',
                'thumbnail'  => $thumb,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $posterId = (int) $db->insertID();
            $db->table('poster_categories')->insert([
                'poster_id'   => $posterId,
                'category_id' => $catId,
            ]);
            $posterCount++;
        }

        // =====================================================================
        // 3. SEED 102 MODUL PEMBELAJARAN PUBLIK (SEBARAN 1 TAHUN)
        // =====================================================================
        $modulCats = [
            ['id' => 13, 'name' => 'Modul Kesehatan Ibu Hamil', 'imgPool' => [$images['bumil'], $images['obat'], $images['herbal']]],
            ['id' => 14, 'name' => 'Modul Kesehatan Anak',      'imgPool' => [$images['balita'], $images['obat'], $images['herbal']]],
            ['id' => 15, 'name' => 'Modul Gizi',                'imgPool' => [$images['remaja'], $images['balita'], $images['herbal']]],
        ];

        $modulTopics = [
            13 => [
                'Buku Saku Pemantauan Kehamilan Sehat Trimester 1–3',
                'Modul Edukasi Kepatuhan Tablet Tambah Darah Ibu Hamil',
                'Panduan Penggunaan Obat Rasional pada Ibu Hamil & Menyusui',
                'Modul Pencegahan Hipertensi dan Preeklamsia di Padukuhan',
                'Buku Saku Persiapan Menyusui Eksklusif 6 Bulan',
                'Modul Pendampingan Kader Posyandu untuk Ibu Nifas',
                'Panduan Etnomedisin Aman Masa Kehamilan & Pemulihan Nifas',
                'Modul Deteksi Dini Risiko Tinggi Kehamilan di Rumah',
                'Buku Saku Perawatan Payudara dan Manajemen ASI Perah',
                'Modul Konseling Farmasi Keluarga untuk Ibu Hamil',
            ],
            14 => [
                'Modul Swamedikasi Rasional Batuk Pilek Anak di Rumah',
                'Buku Saku Orang Tua: Penanganan Demam dan Kejang Demam',
                'Panduan Praktis Cek KLIK BPOM untuk Obat & Herbal Anak',
                'Modul Etnomedisin Aman dan Terbukti untuk Perawatan Balita',
                'Buku Saku Pemantauan Tumbuh Kembang & KPSP Balita',
                'Modul Pencegahan Resistensi Antibiotik di Tingkat Keluarga',
                'Panduan Lengkap Penanganan Diare dan Pencegahan Dehidrasi Anak',
                'Modul Imunisasi Dasar dan Pemantauan Pasca-Imunisasi',
                'Buku Saku Pertolongan Pertama Alergi Obat pada Anak',
                'Modul Pendampingan Kader untuk Pemantauan Balita Padukuhan',
            ],
            15 => [
                'Modul Gizi Seimbang 1000 Hari Pertama Kehidupan (HPK)',
                'Buku Saku Resep MPASI Pangan Lokal Kaya Protein Hewani',
                'Panduan Pencegahan Stunting dan Pemantauan Berat Badan',
                'Modul Gizi Remaja Putri dan Pencegahan Anemia Sekolah',
                'Buku Saku Menu Sehat Ibu Hamil Berbasis Bahan Desa',
                'Panduan Membaca Label Pangan & Membatasi Gula Harian',
                'Modul Pemanfaatan Tanaman Obat Keluarga (TOGA) & Gizi',
                'Buku Saku Atasi Balita Susah Makan (GTM) dengan Menu Variatif',
                'Modul Edukasi Cairan, Vitamin A, dan Suplementasi Mikronutrien',
                'Panduan Penyusunan Menu Keluarga Sehat Hemat di Rumah',
            ],
        ];

        $modulCount = 0;
        for ($i = 1; $i <= 102; $i++) {
            $catInfo   = $modulCats[($i - 1) % 3];
            $catId     = $catInfo['id'];
            $catName   = $catInfo['name'];
            $baseTitle = $modulTopics[$catId][intdiv($i - 1, 3) % count($modulTopics[$catId])];
            $seri      = intdiv($i - 1, 30) + 1;
            $title     = $seri > 1 ? "{$baseTitle} — Seri {$seri}" : $baseTitle;
            $thumb     = $catInfo['imgPool'][($i - 1) % count($catInfo['imgPool'])];
            $createdTs = $yearAgoTs + (int) round((($nowTs - $yearAgoTs) / 102) * $i);
            $createdAt = date('Y-m-d H:i:s', $createdTs);

            $db->table('moduls')->insert([
                'title'      => $title,
                'category'   => $catName,
                'link_drive' => 'https://drive.google.com/file/d/1DummyModulEAsfarm' . str_pad((string) $i, 3, '0', STR_PAD_LEFT) . '/view',
                'thumbnail'  => $thumb,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $modulId = (int) $db->insertID();
            $db->table('modul_categories')->insert([
                'modul_id'    => $modulId,
                'category_id' => $catId,
            ]);
            $modulCount++;
        }

        echo "SELESAI! Berhasil menambahkan: {$artCount} Artikel, {$posterCount} Poster, {$modulCount} Modul.\n";
    }
}
