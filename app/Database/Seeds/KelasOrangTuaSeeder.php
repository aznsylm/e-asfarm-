<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KelasOrangTuaSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        $this->seedPengaturan($now);
        $modulMap = $this->seedModulMingguan($now);
        $this->seedSoalKuis($modulMap, $now);
        $this->seedOpsiFormulir();
    }

    private function seedPengaturan(string $now): void
    {
        $templateWa = "Halo Apoteker E-Asfarm, saya ingin cek rasionalitas terapi anak dari fitur *Kelas Orang Tua*:\n"
            . "• Orang Tua / Anak : {nama_ortu} / {nama_anak} ({usia_bulan} bln)\n"
            . "• Riwayat Alergi   : {riwayat_alergi}\n"
            . "• Periode Laporan  : {periode_laporan} ({tanggal})\n"
            . "• BB / TB Terakhir : {bb_kg} kg / {tb_cm} cm\n"
            . "• Keluhan ({lama_hari} hari) : {keluhan_dipilih}\n"
            . "• Obat Kimia       : {obat_kimia} | Alat Takar: {alat_takar} | Antibiotik: {status_antibiotik}\n"
            . "• Praktik Etnomedisin : {etnomedisin_dipilih} {etnomedisin_lainnya}\n"
            . "• Herbal / Bahan Alam : {herbal_dipilih} {herbal_lainnya}\n"
            . "• Cek KLIK & BPOM  : {cek_klik_status}\n"
            . "Mohon arahan rasionalitas terapinya. Terima kasih.";

        $pengaturan = [
            ['kunci' => 'skor_minimal_lulus', 'nilai' => '70', 'keterangan' => 'Batas lulus global Mini Quiz dalam persen (0-100)'],
            ['kunci' => 'izinkan_daftar_mandiri', 'nilai' => '1', 'keterangan' => '1 = Pengguna terdaftar bisa langsung onboarding mandiri, 0 = Hanya didaftarkan Admin'],
            ['kunci' => 'wa_apoteker_klinis_nama', 'nilai' => 'apt. Nurul Kusumawardani, M.Farm', 'keterangan' => 'Nama Apoteker Klinis tujuan konsultasi WA'],
            ['kunci' => 'wa_apoteker_klinis_nomor', 'nilai' => '6281902808231', 'keterangan' => 'Nomor WhatsApp Apoteker Klinis (format 628xxx)'],
            ['kunci' => 'wa_apoteker_etnomedisin_nama', 'nilai' => 'apt. Emelda, M.Farm', 'keterangan' => 'Nama Apoteker Etnomedisin tujuan konsultasi WA'],
            ['kunci' => 'wa_apoteker_etnomedisin_nomor', 'nilai' => '6285752334536', 'keterangan' => 'Nomor WhatsApp Apoteker Etnomedisin E-Asfarm (format 628xxx)'],
            ['kunci' => 'template_pesan_wa', 'nilai' => $templateWa, 'keterangan' => 'Template pesan WhatsApp otomatis cek rasionalitas terapi'],
            ['kunci' => 'penandatangan_sertifikat', 'nilai' => 'Tim E-Asfarm FKIK Universitas Alma Ata', 'keterangan' => 'Nama penanda tangan pada Sertifikat Kelulusan PDF'],
            ['kunci' => 'jabatan_penandatangan', 'nilai' => 'Koordinator Program Edukasi Kesehatan Keluarga', 'keterangan' => 'Jabatan penanda tangan pada Sertifikat Kelulusan PDF'],
        ];

        $builder = $this->db->table('kot_pengaturan');
        foreach ($pengaturan as $row) {
            $exists = $builder->where('kunci', $row['kunci'])->get()->getRowArray();
            if (! $exists) {
                $builder->insert([
                    'kunci'       => $row['kunci'],
                    'nilai'       => $row['nilai'],
                    'keterangan'  => $row['keterangan'],
                    'diubah_oleh' => 0,
                    'diubah_pada' => $now,
                ]);
            }
        }
    }

    /**
     * @return array<int, int> Map nomor_minggu => modul_id
     */
    private function seedModulMingguan(string $now): array
    {
        $modulList = [
            [
                'nomor_minggu'     => 1,
                'nomor_tahap'      => 1,
                'nama_tahap'       => 'Tahap 1 - Prekontemplasi',
                'fokus_tahap'      => 'Menumbuhkan kesadaran bahwa batuk pilek umumnya ringan dan perlu ditangani dengan tepat.',
                'judul_artikel'    => 'Batuk Pilek pada Anak: Kenali Penyebab dan Perjalanannya',
                'konten_artikel'   => '<p>Sebagian besar batuk pilek biasa (<em>common cold</em>) pada anak disebabkan oleh infeksi virus saluran pernapasan atas, bukan bakteri. Kondisi ini umumnya bersifat ringan dan dapat membaik sendiri dalam <strong>7–10 hari</strong> dengan perawatan suportif yang tepat di rumah.</p><p>Langkah awal yang paling bijak adalah memantau gejala anak (suhu tubuh, pola makan/minum, frekuensi napas), memastikan asupan cairan yang cukup, menjaga istirahat anak, serta mengenali tanda bahaya yang memerlukan pemeriksaan ke Puskesmas.</p>',
                'judul_poster'     => 'Batuk Pilek Anak Umumnya Membaik dalam 7-10 Hari',
                'judul_video'      => 'Mengenal Batuk Pilek pada Anak',
                'penanda_utama'    => 0,
                'keterangan_utama' => null,
            ],
            [
                'nomor_minggu'     => 2,
                'nomor_tahap'      => 1,
                'nama_tahap'       => 'Tahap 1 - Prekontemplasi',
                'fokus_tahap'      => 'Menumbuhkan kesadaran bahwa batuk pilek umumnya ringan dan perlu ditangani dengan tepat.',
                'judul_artikel'    => 'Obat Kimia dan Herbal untuk Batuk Pilek Anak: Apa Bedanya?',
                'konten_artikel'   => '<p>Obat konvensional (kimia) dan obat bahan alam (herbal) memiliki sumber bahan aktif, standar uji, serta aturan penggunaan yang berbeda. Obat batuk pilek konvensional bertujuan meredakan gejala agar anak merasa lebih nyaman.</p><p>Penting dipahami bahwa <strong>bahan alami belum tentu otomatis aman</strong> untuk semua usia anak. Orang tua tetap wajib memperhatikan batas usia, takaran, riwayat alergi, serta mengecek komposisi obat yang ada di rumah agar tidak terjadi dosis ganda dari zat aktif yang sama.</p>',
                'judul_poster'     => 'Obat Konvensional dan Bahan Alam: Alami Belum Tentu Aman',
                'judul_video'      => 'Mengenal Obat Batuk Pilek yang Ada di Rumah',
                'penanda_utama'    => 0,
                'keterangan_utama' => null,
            ],
            [
                'nomor_minggu'     => 3,
                'nomor_tahap'      => 2,
                'nama_tahap'       => 'Tahap 2 - Kontemplasi',
                'fokus_tahap'      => 'Menimbang manfaat cara yang tepat dan meluruskan anggapan yang keliru.',
                'judul_artikel'    => 'Antibiotik Tidak Selalu Dibutuhkan untuk Batuk Pilek',
                'konten_artikel'   => '<p>Antibiotik bekerja melawan bakteri, <strong>bukan virus</strong>. Karena mayoritas batuk pilek anak disebabkan oleh virus, pemberian antibiotik tidak akan mempercepat kesembuhan.</p><p>Membeli atau memberikan antibiotik tanpa resep dokter—termasuk memakai sisa resep lama—berisiko tinggi memicu <strong>resistensi antibiotik</strong> (bakteri menjadi kebal) dan mengganggu keseimbangan flora baik tubuh anak. Hanya dokter setelah pemeriksaan langsung yang berwenang meresepkan antibiotik.</p>',
                'judul_poster'     => 'Batuk Pilek Umumnya karena Virus, Tidak Perlu Antibiotik',
                'judul_video'      => 'Kapan Anak Memerlukan Antibiotik?',
                'penanda_utama'    => 1,
                'keterangan_utama' => '★ Video Utama',
            ],
            [
                'nomor_minggu'     => 4,
                'nomor_tahap'      => 2,
                'nama_tahap'       => 'Tahap 2 - Kontemplasi',
                'fokus_tahap'      => 'Menimbang manfaat cara yang tepat dan meluruskan anggapan yang keliru.',
                'judul_artikel'    => 'Herbal untuk Anak: Alami Tetap Ada Aturannya',
                'konten_artikel'   => '<p>Di Indonesia, obat bahan alam resmi dikelompokkan dalam 3 tingkatan: <strong>Jamu</strong> (bukti empiris), <strong>Obat Herbal Terstandar / OHT</strong> (bahan terstandar & uji praklinik), dan <strong>Fitofarmaka</strong> (uji praklinik & uji klinik pada manusia).</p><p>Saat memanfaatkan bahan dapur seperti madu, jahe, atau jeruk nipis, perhatikan aturan usia secara ketat: <strong>madu dilarang diberikan kepada bayi di bawah 1 tahun (&lt;12 bulan)</strong> karena risiko botulisme. Untuk produk herbal kemasan, pastikan selalu memiliki izin edar BPOM.</p>',
                'judul_poster'     => 'Memilih Produk Herbal Anak: Jamu, OHT, dan Fitofarmaka',
                'judul_video'      => 'Madu, Jahe, dan Jeruk Nipis: Cara Tepat Memberikannya untuk Anak',
                'penanda_utama'    => 0,
                'keterangan_utama' => null,
            ],
            [
                'nomor_minggu'     => 5,
                'nomor_tahap'      => 3,
                'nama_tahap'       => 'Tahap 3 - Persiapan',
                'fokus_tahap'      => 'Membekali ibu dengan keterampilan sebelum mempraktikkan.',
                'judul_artikel'    => 'Membaca Label dan Brosur Obat Anak dengan Benar',
                'konten_artikel'   => '<p>Sebelum membeli atau memberikan obat kimia maupun herbal kemasan untuk anak, terapkan prinsip <strong>Cek KLIK</strong> dari BPOM: <strong>K</strong>emasan (utuh & tersegel), <strong>L</strong>abel (baca zat aktif, dosis sesuai usia/berat badan, peringatan), <strong>I</strong>zin Edar (verifikasi nomor registrasi di <code>cekbpom.pom.go.id</code>), dan <strong>K</strong>edaluwarsa (belum lewat tanggal EXP).</p><p>Kenali juga kode registrasi BPOM: TR/TI (Jamu), HT (OHT), FF (Fitofarmaka), DBL/DTL (Obat Bebas / Bebas Terbatas), dan DKL (Obat Keras—wajib resep dokter).</p>',
                'judul_poster'     => 'Cek KLIK Sebelum Membeli Obat (Kemasan, Label, Izin Edar, Kedaluwarsa)',
                'judul_video'      => 'Cara Membaca Label Obat Anak',
                'penanda_utama'    => 0,
                'keterangan_utama' => null,
            ],
            [
                'nomor_minggu'     => 6,
                'nomor_tahap'      => 3,
                'nama_tahap'       => 'Tahap 3 - Persiapan',
                'fokus_tahap'      => 'Membekali ibu dengan keterampilan sebelum mempraktikkan.',
                'judul_artikel'    => 'Menyiapkan Kotak Obat Keluarga',
                'konten_artikel'   => '<p>Kotak obat keluarga yang tertata rapi memudahkan penanganan awal saat anak sakit. Perlengkapan penting untuk anak meliputi: <strong>termometer digital, sendok takar/pipet/spuit oral berangka ml, oralit, cairan saline (NaCl 0,9%), serta buku/catatan sakit anak</strong>.</p><p>Simpan kotak obat di tempat kering, sejuk, terlindung cahaya matahari langsung, dan <strong>jauh dari jangkauan anak</strong>. Jangan menyimpan sisa antibiotik tanpa label atau obat yang sudah berubah warna/bau.</p>',
                'judul_poster'     => 'Isi Kotak Obat Keluarga untuk Anak',
                'judul_video'      => 'Menyiapkan Kotak Obat dan Catatan Sakit Anak',
                'penanda_utama'    => 0,
                'keterangan_utama' => null,
            ],
            [
                'nomor_minggu'     => 7,
                'nomor_tahap'      => 4,
                'nama_tahap'       => 'Tahap 4 - Aksi',
                'fokus_tahap'      => 'Praktik langsung, dengan penekanan pada video demonstrasi.',
                'judul_artikel'    => 'Takaran Obat Anak Berdasarkan Berat Badan',
                'konten_artikel'   => '<p>Penentuan dosis obat anak yang paling akurat didasarkan pada <strong>berat badan aktual anak (kg)</strong>, bukan semata-mata usia atau perkiraan. Karena itu, rutin menimbang anak di Posyandu atau rumah sangat membantu keamanan terapi.</p><p>Saat memberikan obat cair/sirup, <strong>selalu gunakan sendok takar bawaan, pipet tetes, atau spuit oral yang memiliki skala mililiter (ml)</strong>. Hindari sendok teh atau sendok makan dapur karena volumenya tidak seragam sehingga berisiko dosis kurang atau berlebih.</p>',
                'judul_poster'     => 'Takar Obat Cair dengan Tepat: Gunakan Sendok Takar, Bukan Sendok Makan',
                'judul_video'      => 'Praktik Menakar Obat Sirup',
                'penanda_utama'    => 0,
                'keterangan_utama' => null,
            ],
            [
                'nomor_minggu'     => 8,
                'nomor_tahap'      => 4,
                'nama_tahap'       => 'Tahap 4 - Aksi',
                'fokus_tahap'      => 'Praktik langsung, dengan penekanan pada video demonstrasi.',
                'judul_artikel'    => 'Merawat Demam yang Menyertai Batuk Pilek',
                'konten_artikel'   => '<p>Demam adalah respons alami tubuh melawan infeksi. Langkah utama merawat anak demam di rumah: berikan cairan yang cukup (ASI lebih sering atau air putih hangat), kenakan pakaian tipis yang menyerap keringat, pantau suhu dengan termometer, dan berikan penurun panas sesuai dosis berat badan bila anak tampak tidak nyaman.</p><p>Untuk membantu kenyamanan, gunakan <strong>kompres air hangat</strong> pada lipatan tubuh (ketiak/selangkangan) atau dahi. <strong>Hindari kompres air es, alkohol, atau menyelimuti anak dengan selimut sangat tebal.</strong></p>',
                'judul_poster'     => 'Langkah Merawat Anak Demam di Rumah',
                'judul_video'      => 'Cairan, Istirahat, dan Penurun Panas: Langkah yang Tepat',
                'penanda_utama'    => 0,
                'keterangan_utama' => null,
            ],
            [
                'nomor_minggu'     => 9,
                'nomor_tahap'      => 4,
                'nama_tahap'       => 'Tahap 4 - Aksi',
                'fokus_tahap'      => 'Praktik langsung, dengan penekanan pada video demonstrasi.',
                'judul_artikel'    => 'Perawatan Tanpa Obat: Cairan, Istirahat, dan Hidung Lega',
                'konten_artikel'   => '<p>Perawatan non-obat (suportif) merupakan fondasi utama penanganan batuk pilek ringan pada anak: perbanyak ASI/cairan hangat, pastikan istirahat cukup, jaga rumah bebas asap rokok, serta gunakan uap air hangat yang aman.</p><p>Untuk membantu melegakan hidung tersumbat secara aman tanpa efek samping sistemik, orang tua dapat menggunakan <strong>tetes/semprot cairan saline (NaCl 0,9% steril)</strong> guna mengencerkan lendir sehingga anak lebih nyaman bernapas, menyusu, dan makan.</p>',
                'judul_poster'     => '5 Cara Meringankan Batuk Pilek Anak di Rumah',
                'judul_video'      => 'Membersihkan Hidung Anak dengan Cairan Saline',
                'penanda_utama'    => 0,
                'keterangan_utama' => null,
            ],
            [
                'nomor_minggu'     => 10,
                'nomor_tahap'      => 4,
                'nama_tahap'       => 'Tahap 4 - Aksi',
                'fokus_tahap'      => 'Praktik langsung, dengan penekanan pada video demonstrasi.',
                'judul_artikel'    => 'Kapan Anak Perlu Dibawa ke Puskesmas?',
                'konten_artikel'   => '<p>Orang tua wajib segera membawa anak ke Puskesmas atau fasilitas kesehatan jika muncul <strong>tanda bahaya</strong> berikut: napas cepat, tampak tarikan dinding dada bagian bawah ke dalam saat menarik napas, anak sangat lemas/sulit dibangunkan, menolak minum/menyusu, kejang, atau keluhan tidak membaik lebih dari 7–10 hari.</p><p>Untuk menilai napas cepat secara akurat, <strong>hitung tarikan napas anak selama 1 menit penuh (60 detik) dalam kondisi anak tenang</strong> (tidak sedang menangis).</p>',
                'judul_poster'     => 'Kapan Anak Perlu Dibawa ke Puskesmas?',
                'judul_video'      => 'Menghitung Napas Anak: Panduan Sederhana untuk Orang Tua',
                'penanda_utama'    => 0,
                'keterangan_utama' => null,
            ],
            [
                'nomor_minggu'     => 11,
                'nomor_tahap'      => 5,
                'nama_tahap'       => 'Tahap 5 - Menuju Pemeliharaan',
                'fokus_tahap'      => 'Menjadikan perilaku tepat sebagai kebiasaan dan memperkuat dukungan sosial.',
                'judul_artikel'    => 'DAGUSIBU: Dapatkan, Gunakan, Simpan, Buang Obat dengan Benar',
                'konten_artikel'   => '<p><strong>DAGUSIBU</strong> adalah prinsip pengelolaan obat keluarga yang aman: <strong>Da</strong>patkan obat hanya di sarana resmi (apotek/faskes), <strong>Gu</strong>nakan sesuai aturan pakai dan dosis, <strong>Si</strong>mpan sesuai petunjuk label (perhatikan <em>Beyond Use Date / BUD</em> setelah segel sirup dibuka), dan <strong>Bu</strong>ang obat rusak/kedaluwarsa dengan merusak kemasan/label agar tidak disalahgunakan.</p>',
                'judul_poster'     => 'DAGUSIBU Obat di Rumah',
                'judul_video'      => 'Mengelola Obat di Rumah',
                'penanda_utama'    => 0,
                'keterangan_utama' => null,
            ],
            [
                'nomor_minggu'     => 12,
                'nomor_tahap'      => 5,
                'nama_tahap'       => 'Tahap 5 - Menuju Pemeliharaan',
                'fokus_tahap'      => 'Menjadikan perilaku tepat sebagai kebiasaan dan memperkuat dukungan sosial.',
                'judul_artikel'    => 'Kebiasaan Sehat Keluarga untuk Mencegah Batuk Pilek Berulang',
                'konten_artikel'   => '<p>Infeksi saluran pernapasan berulang disertai penanganan yang tidak rasional dapat menurunkan nafsu makan anak dan mengganggu penyerapan gizi, sehingga meningkatkan risiko gagal tumbuh (<strong>stunting</strong>).</p><p>Jadikan kebiasaan sehat sebagai budaya keluarga: cuci tangan pakai sabun, penuhi gizi seimbang dan imunisasi lengkap, jaga ventilasi udara rumah, serta pastikan <strong>rumah 100% bebas asap rokok</strong>. Bila ragu mengenai obat kimia maupun herbal anak, konsultasikan bersama Apoteker E-Asfarm.</p>',
                'judul_poster'     => 'Kebiasaan Sehat Keluarga untuk Mencegah Batuk Pilek Berulang',
                'judul_video'      => 'Cerita Ibu: Pengalaman Merawat Anak Batuk Pilek dengan Tepat',
                'penanda_utama'    => 0,
                'keterangan_utama' => null,
            ],
        ];

        $builder = $this->db->table('kot_modul_mingguan');
        $map = [];

        foreach ($modulList as $m) {
            $existing = $builder->where('nomor_minggu', $m['nomor_minggu'])->get()->getRowArray();
            if ($existing) {
                $map[$m['nomor_minggu']] = (int) $existing['id'];
                continue;
            }
            $builder->insert([
                'nomor_minggu'       => $m['nomor_minggu'],
                'nomor_tahap'        => $m['nomor_tahap'],
                'nama_tahap'         => $m['nama_tahap'],
                'fokus_tahap'        => $m['fokus_tahap'],
                'judul_artikel'      => $m['judul_artikel'],
                'konten_artikel'     => $m['konten_artikel'],
                'file_artikel'       => null,
                'judul_poster'       => $m['judul_poster'],
                'file_poster'        => null,
                'judul_video'        => $m['judul_video'],
                'url_video'          => null,
                'penanda_utama'      => $m['penanda_utama'],
                'keterangan_utama'   => $m['keterangan_utama'],
                'skor_minimal_lulus' => null,
                'status_konten'      => 'aktif',
                'dibuat_oleh'        => 0,
                'dibuat_pada'        => $now,
                'diubah_pada'        => $now,
            ]);
            $map[$m['nomor_minggu']] = (int) $this->db->insertID();
        }

        return $map;
    }

    /**
     * 24 Soal Resmi dari Acuan_Input_Sistem_E-Asfarm_Kelas_Orang_Tua.xlsx (Tab 03_Bank_Soal_Mini_Quiz)
     * @param array<int, int> $modulMap
     */
    private function seedSoalKuis(array $modulMap, string $now): void
    {
        $soalList = [
            // Minggu 1
            ['minggu' => 1, 'kode' => 'Q01-1', 'urutan' => 1, 'pertanyaan' => 'Berapa lama umumnya batuk pilek ringan pada anak dapat membaik dengan perawatan yang tepat?', 'a' => '1-2 hari', 'b' => '7-10 hari', 'c' => '1 bulan', 'd' => 'Harus selalu rawat inap', 'kunci' => 'B', 'pembahasan' => 'Batuk pilek ringan akibat virus umumnya membaik dalam 7-10 hari.'],
            ['minggu' => 1, 'kode' => 'Q01-2', 'urutan' => 2, 'pertanyaan' => 'Penyebab tersering batuk pilek biasa (common cold) pada anak adalah...', 'a' => 'Virus', 'b' => 'Bakteri berat', 'c' => 'Alergi obat', 'd' => 'Kekurangan vitamin C saja', 'kunci' => 'A', 'pembahasan' => 'Sebagian besar batuk pilek pada anak disebabkan oleh infeksi virus.'],
            // Minggu 2
            ['minggu' => 2, 'kode' => 'Q02-1', 'urutan' => 1, 'pertanyaan' => 'Manakah pernyataan yang paling tepat mengenai obat bahan alam/herbal untuk anak?', 'a' => 'Semua herbal pasti aman tanpa batas dosis', 'b' => 'Alami belum tentu aman; tetap perlu aturan usia dan dosis', 'c' => 'Herbal boleh dicampur sembarang obat kimia', 'd' => 'Herbal bisa menggantikan semua obat dokter', 'kunci' => 'B', 'pembahasan' => 'Bahan alami tetap memiliki aturan pakai, batas usia, dan potensi efek samping.'],
            ['minggu' => 2, 'kode' => 'Q02-2', 'urutan' => 2, 'pertanyaan' => 'Perbedaan utama obat konvensional (kimia) dan obat bahan alam terletak pada...', 'a' => 'Warna kemasannya saja', 'b' => 'Sumber bahan aktif, standar uji, dan aturan penggunaannya', 'c' => 'Harga jual di apotek', 'd' => 'Bentuk botolnya', 'kunci' => 'B', 'pembahasan' => 'Keduanya memiliki sumber bahan aktif dan regulasi standar keamanan tersendiri.'],
            // Minggu 3
            ['minggu' => 3, 'kode' => 'Q03-1', 'urutan' => 1, 'pertanyaan' => 'Apakah batuk pilek biasa yang disebabkan oleh virus memerlukan antibiotik?', 'a' => 'Ya, agar cepat sembuh', 'b' => 'Tidak, antibiotik hanya untuk infeksi bakteri atas resep dokter', 'c' => 'Ya, cukup beli sisa resep lama', 'd' => 'Ya, setengah dosis saja', 'kunci' => 'B', 'pembahasan' => 'Antibiotik tidak membunuh virus dan penggunaan sembarangan memicu resistensi.'],
            ['minggu' => 3, 'kode' => 'Q03-2', 'urutan' => 2, 'pertanyaan' => 'Risiko utama jika anak terlalu sering diberi antibiotik tanpa resep dokter adalah...', 'a' => 'Anak menjadi kebal bakteri (resistensi antibiotik)', 'b' => 'Anak langsung bertambah berat badan', 'c' => 'Virus langsung mati dalam 1 hari', 'd' => 'Tidak ada risiko apa pun', 'kunci' => 'A', 'pembahasan' => 'Resistensi membuat infeksi bakteri di masa depan lebih sulit diobati.'],
            // Minggu 4
            ['minggu' => 4, 'kode' => 'Q04-1', 'urutan' => 1, 'pertanyaan' => 'Pada usia berapa madu aman mulai diberikan kepada anak untuk membantu meredakan batuk?', 'a' => 'Usia 3 bulan', 'b' => 'Usia 6 bulan', 'c' => 'Di atas 1 tahun (>12 bulan)', 'd' => 'Baru lahir', 'kunci' => 'C', 'pembahasan' => 'Madu dilarang untuk bayi di bawah 1 tahun karena risiko botulisme.'],
            ['minggu' => 4, 'kode' => 'Q04-2', 'urutan' => 2, 'pertanyaan' => 'Urutan kategori obat bahan alam di Indonesia dari uji empiris hingga uji klinis pada manusia adalah...', 'a' => 'Jamu -> OHT -> Fitofarmaka', 'b' => 'Fitofarmaka -> Jamu -> OHT', 'c' => 'OHT -> Jamu -> Fitofarmaka', 'd' => 'Semua sama saja', 'kunci' => 'A', 'pembahasan' => 'Jamu (empiris), OHT (uji praklinik), Fitofarmaka (uji klinik).'],
            // Minggu 5
            ['minggu' => 5, 'kode' => 'Q05-1', 'urutan' => 1, 'pertanyaan' => 'Apa kepanjangan dari prinsip Cek KLIK sebelum membeli obat anak?', 'a' => 'Kemasan, Label, Izin Edar, Kedaluwarsa', 'b' => 'Kualitas, Lokasi, Isi, Khasiat', 'c' => 'Kemasan, Lengkap, Indah, Kuat', 'd' => 'Kandungan, Lama, Izin, Khusus', 'kunci' => 'A', 'pembahasan' => 'Selalu pastikan Kemasan baik, baca Label, cek Izin Edar BPOM, dan tanggal Kedaluwarsa.'],
            ['minggu' => 5, 'kode' => 'Q05-2', 'urutan' => 2, 'pertanyaan' => 'Di mana orang tua dapat memverifikasi keaslian nomor izin edar produk obat/herbal secara resmi?', 'a' => 'Media sosial', 'b' => 'Portal resmi BPOM (cekbpom.pom.go.id)', 'c' => 'Tebakan dari warna kemasan', 'd' => 'Tidak perlu dicek', 'kunci' => 'B', 'pembahasan' => 'Keaslian produk dapat dicek gratis di https://cekbpom.pom.go.id/.'],
            // Minggu 6
            ['minggu' => 6, 'kode' => 'Q06-1', 'urutan' => 1, 'pertanyaan' => 'Manakah perlengkapan penting yang sebaiknya ada di kotak obat keluarga untuk anak?', 'a' => 'Termometer, sendok takar obat, oralit, cairan saline', 'b' => 'Sisa antibiotik tanpa label', 'c' => 'Obat dewasa yang dipotong sembarangan', 'd' => 'Obat yang sudah berubah warna', 'kunci' => 'A', 'pembahasan' => 'Kotak obat anak harus berisi alat ukur suhu, alat takar akurat, dan catatan sakit.'],
            ['minggu' => 6, 'kode' => 'Q06-2', 'urutan' => 2, 'pertanyaan' => 'Mengapa orang tua perlu membuat catatan sakit anak?', 'a' => 'Untuk memantau frekuensi sakit, respon terapi, dan info ke tenaga kesehatan', 'b' => 'Hanya untuk hiasan', 'c' => 'Agar tidak perlu ke Puskesmas', 'd' => 'Untuk menyimpan resep orang lain', 'kunci' => 'A', 'pembahasan' => 'Catatan sakit membantu dokter/apoteker mengevaluasi terapi dan tumbuh kembang anak.'],
            // Minggu 7
            ['minggu' => 7, 'kode' => 'Q07-1', 'urutan' => 1, 'pertanyaan' => 'Alat takar manakah yang PALING TEPAT digunakan untuk memberikan obat sirup pada anak?', 'a' => 'Sendok makan dapur', 'b' => 'Sendok teh dapur', 'c' => 'Sendok takar bawaan / pipet / spuit obat berangka ml', 'd' => 'Tutup botol obat biasa', 'kunci' => 'C', 'pembahasan' => 'Ukuran sendok dapur tidak standar sehingga berisiko dosis kurang atau berlebih.'],
            ['minggu' => 7, 'kode' => 'Q07-2', 'urutan' => 2, 'pertanyaan' => 'Penentuan dosis obat anak yang paling akurat didasarkan pada...', 'a' => 'Berat badan anak (kg)', 'b' => 'Tinggi badan orang tua', 'c' => 'Perkiraan saja', 'd' => 'Rasa sirupnya', 'kunci' => 'A', 'pembahasan' => 'Dosis pediatri paling akurat dihitung berdasarkan berat badan aktual anak.'],
            // Minggu 8
            ['minggu' => 8, 'kode' => 'Q08-1', 'urutan' => 1, 'pertanyaan' => 'Langkah pertama yang tepat saat anak mengalami demam disertai batuk pilek di rumah adalah...', 'a' => 'Berikan cairan cukup, pakaian tipis, pantau suhu, dan penurun panas sesuai dosis BB', 'b' => 'Selimuti anak dengan selimut sangat tebal', 'c' => 'Kompres menggunakan alkohol', 'd' => 'Langsung beri antibiotik', 'kunci' => 'A', 'pembahasan' => 'Cairan cukup, istirahat, pakaian nyaman, dan antipiretik sesuai berat badan adalah kunci perawatan demam.'],
            ['minggu' => 8, 'kode' => 'Q08-2', 'urutan' => 2, 'pertanyaan' => 'Kompres demam yang dianjurkan untuk anak adalah...', 'a' => 'Kompres air hangat di lipatan tubuh/dahi', 'b' => 'Kompres es batu langsung ke kulit', 'c' => 'Kompres alkohol', 'd' => 'Tidak perlu dipantau suhunya', 'kunci' => 'A', 'pembahasan' => 'Kompres hangat membantu pelebaran pembuluh darah sehingga panas tubuh keluar.'],
            // Minggu 9
            ['minggu' => 9, 'kode' => 'Q09-1', 'urutan' => 1, 'pertanyaan' => 'Perawatan tanpa obat berikut ini efektif membantu melegakan hidung tersumbat pada anak, KECUALI...', 'a' => 'Tetes/semprot cairan saline (NaCl 0,9%)', 'b' => 'Cairan hangat dan istirahat cukup', 'c' => 'Paparan asap rokok di dalam rumah', 'd' => 'Uap air hangat yang aman', 'kunci' => 'C', 'pembahasan' => 'Asap rokok justru mengiritasi saluran napas dan memperberat batuk pilek.'],
            ['minggu' => 9, 'kode' => 'Q09-2', 'urutan' => 2, 'pertanyaan' => 'Fungsi utama membersihkan hidung anak dengan cairan saline adalah...', 'a' => 'Mengencerkan lendir dan membantu anak bernapas serta menyusu/makan lebih nyaman', 'b' => 'Menggantikan ASI sepenuhnya', 'c' => 'Sebagai antibiotik hidung', 'd' => 'Menurunkan berat badan', 'kunci' => 'A', 'pembahasan' => 'Saline membantu mengeluarkan mukus secara aman tanpa efek samping obat sistemik.'],
            // Minggu 10
            ['minggu' => 10, 'kode' => 'Q10-1', 'urutan' => 1, 'pertanyaan' => 'Manakah tanda bahaya yang mengharuskan anak SEGERA dibawa ke Puskesmas/fasilitas kesehatan?', 'a' => 'Napas cepat, tarikan dinding dada ke dalam, anak tampak sangat lemas/tidak mau minum', 'b' => 'Anak masih aktif bermain dan mau makan', 'c' => 'Pilek bening hari pertama tanpa demam tinggi', 'd' => 'Batuk ringan sesekali saat malam', 'kunci' => 'A', 'pembahasan' => 'Napas cepat dan tarikan dinding dada adalah tanda bahaya pneumonia/ISPA berat.'],
            ['minggu' => 10, 'kode' => 'Q10-2', 'urutan' => 2, 'pertanyaan' => 'Cara menghitung napas anak yang benar adalah menghitung tarikan napas selama...', 'a' => '10 detik', 'b' => '1 menit penuh saat anak tenang/tidak menangis', 'c' => '5 detik lalu ditebak', 'd' => 'Saat anak sedang menangis kencang', 'kunci' => 'B', 'pembahasan' => 'Hitung napas selama 60 detik penuh dalam kondisi anak tenang agar akurat.'],
            // Minggu 11
            ['minggu' => 11, 'kode' => 'Q11-1', 'urutan' => 1, 'pertanyaan' => 'Apa kepanjangan dari DAGUSIBU dalam pengelolaan obat di rumah?', 'a' => 'Dapatkan, Gunakan, Simpan, Buang', 'b' => 'Daftar, Ambil, Ganti, Simpan, Beli', 'c' => 'Dapatkan, Gabungkan, Simpan, Bawa', 'd' => 'Dosis, Aturan, Guna, Simpan, Buang', 'kunci' => 'A', 'pembahasan' => 'DAGUSIBU memastikan obat aman sejak dibeli hingga dibuang agar tidak disalahgunakan.'],
            ['minggu' => 11, 'kode' => 'Q11-2', 'urutan' => 2, 'pertanyaan' => 'Bagaimana cara menyimpan obat sirup anak yang benar di rumah?', 'a' => 'Sesuai petunjuk label, jauh dari jangkauan anak, terhindar dari panas/sinar matahari langsung', 'b' => 'Di dashboard mobil agar mudah dibawa', 'c' => 'Di tempat lembap dekat kompor', 'd' => 'Boleh disimpan bertahun-tahun meski segel sudah dibuka', 'kunci' => 'A', 'pembahasan' => 'Perhatikan suhu penyimpanan dan Beyond Use Date (BUD) setelah segel botol dibuka.'],
            // Minggu 12
            ['minggu' => 12, 'kode' => 'Q12-1', 'urutan' => 1, 'pertanyaan' => 'Mengapa swamedikasi yang rasional dan pencegahan batuk pilek berulang penting bagi tumbuh kembang anak?', 'a' => 'Infeksi berulang & terapi tidak tepat mengganggu nafsu makan/gizi sehingga meningkatkan risiko stunting', 'b' => 'Tidak ada hubungannya dengan berat badan anak', 'c' => 'Hanya berpengaruh pada tinggi orang tua', 'd' => 'Agar anak tidak perlu ke Posyandu', 'kunci' => 'A', 'pembahasan' => 'Infeksi ISPA berulang berdampak pada asupan gizi dan pertumbuhan linier (pencegahan stunting).'],
            ['minggu' => 12, 'kode' => 'Q12-2', 'urutan' => 2, 'pertanyaan' => 'Kebiasaan keluarga berikut membantu mencegah batuk pilek berulang pada anak, KECUALI...', 'a' => 'Cuci tangan pakai sabun & rumah bebas asap rokok', 'b' => 'Gizi seimbang & imunisasi lengkap', 'c' => 'Merokok di dekat anak saat di rumah', 'd' => 'Ventilasi udara rumah yang baik', 'kunci' => 'C', 'pembahasan' => 'Lingkungan bebas asap rokok sangat krusial melindungi saluran napas anak.'],
        ];

        $builder = $this->db->table('kot_soal_kuis');
        foreach ($soalList as $s) {
            $modulId = $modulMap[$s['minggu']] ?? null;
            if (! $modulId) {
                continue;
            }
            $exists = $builder->where(['modul_id' => $modulId, 'kode_soal' => $s['kode']])->get()->getRowArray();
            if ($exists) {
                continue;
            }
            $builder->insert([
                'modul_id'      => $modulId,
                'kode_soal'     => $s['kode'],
                'urutan'        => $s['urutan'],
                'pertanyaan'    => $s['pertanyaan'],
                'opsi_a'        => $s['a'],
                'opsi_b'        => $s['b'],
                'opsi_c'        => $s['c'],
                'opsi_d'        => $s['d'],
                'kunci_jawaban' => $s['kunci'],
                'pembahasan'    => $s['pembahasan'],
                'bobot'         => null,
                'aktif'         => 1,
                'dibuat_pada'   => $now,
                'diubah_pada'   => $now,
            ]);
        }
    }

    /**
     * Seluruh pilihan eksak dari Excel Tab 04_Master_Input_dan_Pilihan
     */
    private function seedOpsiFormulir(): void
    {
        $opsiGroups = [
            'periode_tkb' => [
                ['tkb_baseline', 'Awal Program (Baseline)'],
                ['tkb_bulan_1', 'Bulan ke-1'],
                ['tkb_bulan_2', 'Bulan ke-2'],
                ['tkb_bulan_3', 'Bulan ke-3'],
                ['tkb_rutin', 'Pemantauan Bulanan Rutin'],
            ],
            'frekuensi_ispa' => [
                ['ispa_0', '0 kali (Tidak sakit)'],
                ['ispa_1', '1 kali'],
                ['ispa_2', '2 kali'],
                ['ispa_3plus', '≥ 3 kali (Berulang)'],
            ],
            'nafsu_makan' => [
                ['nafsu_baik', 'Baik / Normal'],
                ['nafsu_menurun', 'Menurun ringan'],
                ['nafsu_sulit', 'Sulit makan / Sangat menurun'],
            ],
            'keluhan' => [
                ['klh_batuk_dahak', 'Batuk berdahak'],
                ['klh_batuk_kering', 'Batuk kering'],
                ['klh_pilek', 'Pilek / hidung tersumbat'],
                ['klh_demam', 'Demam'],
                ['klh_rewel', 'Rewel / sulit tidur'],
                ['klh_nafsu_turun', 'Nafsu makan turun'],
            ],
            'alat_takar' => [
                ['takar_tepat', 'Sendok takar bawaan / Pipet / Spuit obat (Tepat)'],
                ['takar_dapur', 'Sendok teh / Sendok makan dapur (Kurang tepat)'],
                ['takar_tidak', 'Tidak menggunakan obat cair'],
            ],
            'antibiotik' => [
                ['ab_tidak', 'Tidak menggunakan antibiotik'],
                ['ab_resep', 'Ya, dengan resep dokter'],
                ['ab_tanpa_resep', 'Ya, beli sendiri tanpa resep dokter'],
            ],
            'etnomedisin' => [
                ['etn_bawang', 'Balur bawang merah + minyak telon/kelapa'],
                ['etn_pijat', 'Pijat bayi / pijat tradisional'],
                ['etn_uap', 'Terapi uap hangat / inhalasi sederhana'],
                ['etn_kompres', 'Kompres hangat / kompres daun tradisional (dadap serep/bunga sepatu)'],
                ['etn_kerokan', 'Kerokan / parem / bobok tradisional'],
                ['etn_jemur', 'Jemur pagi / pengaturan sirkulasi udara'],
                ['etn_tidak', 'Tidak melakukan praktik etnomedisin'],
            ],
            'herbal' => [
                ['hrb_madu', 'Madu (khusus anak > 1 tahun)'],
                ['hrb_rimpang', 'Olahan jahe / kencur / temulawak / kunyit'],
                ['hrb_jeruk', 'Jeruk nipis + kecap / madu'],
                ['hrb_kelor', 'Daun kelor / sayur bening pendukung gizi'],
                ['hrb_jamu', 'Jamu tradisional / jamu gendong / seduhan lokal'],
                ['hrb_bpom', 'Produk herbal anak berizin BPOM (Jamu/OHT/Fitofarmaka)'],
                ['hrb_tidak', 'Tidak menggunakan herbal'],
            ],
            'cek_klik' => [
                ['klik_kemasan', 'Kemasan utuh & tidak rusak'],
                ['klik_label', 'Label & aturan pakai sudah dibaca'],
                ['klik_izin', 'Izin Edar dicek di cekbpom.pom.go.id'],
                ['klik_exp', 'Tanggal Kedaluwarsa masih aman'],
            ],
            'non_obat' => [
                ['non_cairan', 'Perbanyak ASI / cairan hangat'],
                ['non_istirahat', 'Istirahat cukup'],
                ['non_saline', 'Cuci / tetes hidung saline'],
                ['non_rokok', 'Jauhkan dari asap rokok'],
            ],
        ];

        $builder = $this->db->table('kot_opsi_formulir');
        foreach ($opsiGroups as $grup => $items) {
            foreach ($items as $idx => [$kode, $label]) {
                $exists = $builder->where(['grup_opsi' => $grup, 'kode_opsi' => $kode])->get()->getRowArray();
                if ($exists) {
                    continue;
                }
                $builder->insert([
                    'grup_opsi'  => $grup,
                    'kode_opsi'  => $kode,
                    'label_opsi' => $label,
                    'urutan'     => $idx + 1,
                    'aktif'      => 1,
                ]);
            }
        }
    }
}
