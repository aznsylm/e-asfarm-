<?php

namespace App\Config;

/**
 * Data terstruktur Panduan Etnomedisin Aman E-Asfarm.
 * Mudah diperbarui oleh tim Farmasi tanpa mengubah tampilan HTML.
 */
class EtnomedisinData
{
    public static function all(): array
    {
        return [
            [
                'nama'       => 'Jahe',
                'latin'      => 'Zingiber officinale',
                'sasaran'    => ['Ibu Hamil', 'Ibu Menyusui', 'Remaja'],
                'keluhan'    => 'Mual ringan (morning sickness), masuk angin, perut kembung',
                'penyajian'  => 'Seduh 1–2 iris jahe segar (±1–2 gram) dalam 1 gelas air hangat, dapat ditambah sedikit madu. Minum 1–2 kali sehari.',
                'peringatan' => 'Pada ibu hamil, batasi konsumsi tidak melebihi 1 gram jahe kering/hari. Hentikan jika muncul rasa panas di ulu hati atau bila mual muntah berat — segera hubungi bidan.',
            ],
            [
                'nama'       => 'Daun Katuk',
                'latin'      => 'Sauropus androgynus',
                'sasaran'    => ['Ibu Menyusui'],
                'keluhan'    => 'Mendukung kelancaran produksi ASI',
                'penyajian'  => 'Olah sebagai sayur bening atau tumisan matang secukupnya sebagai bagian dari menu harian.',
                'peringatan' => 'Selalu masak hingga matang sempurna; hindari konsumsi mentah atau dalam bentuk jus pekat berlebihan karena dapat memengaruhi saluran napas.',
            ],
            [
                'nama'       => 'Daun Kelor',
                'latin'      => 'Moringa oleifera',
                'sasaran'    => ['Ibu Hamil', 'Ibu Menyusui', 'Balita', 'Remaja'],
                'keluhan'    => 'Mendukung asupan zat besi, pencegahan anemia, dan nutrisi harian',
                'penyajian'  => 'Masak daun kelor segar menjadi sayur bening atau campuran MPASI/lauk matang.',
                'peringatan' => 'Gunakan hanya bagian daun; hindari bagian akar atau kulit batang terutama pada ibu hamil. Tidak menggantikan Tablet Tambah Darah (TTD) dari tenaga kesehatan.',
            ],
            [
                'nama'       => 'Kunyit',
                'latin'      => 'Curcuma longa',
                'sasaran'    => ['Remaja', 'Ibu Menyusui'],
                'keluhan'    => 'Nyeri haid ringan (dismenore), menjaga daya tahan tubuh',
                'penyajian'  => 'Rebus 1 ruas kunyit segar yang sudah dicuci dan diiris tipis dalam 1 gelas air, saring, minum hangat saat nyeri haid.',
                'peringatan' => 'Ibu hamil sebaiknya membatasi kunyit hanya sebagai bumbu masakan wajar, bukan jamu dosis pekat. Hati-hati bila memiliki riwayat gangguan lambung berat.',
            ],
            [
                'nama'       => 'Kencur',
                'latin'      => 'Kaempferia galanga',
                'sasaran'    => ['Remaja', 'Ibu Menyusui', 'Balita'],
                'keluhan'    => 'Batuk ringan, tenggorokan gatal, pegal ringan',
                'penyajian'  => 'Seduh parutan 1 ruas kecil kencur dengan air hangat lalu saring (beras kencur encer untuk anak > 2 tahun dan dewasa).',
                'peringatan' => 'Untuk balita, berikan hanya pada usia di atas 2 tahun dalam jumlah kecil. Jika batuk disertai demam tinggi atau sesak, segera periksa ke puskesmas.',
            ],
            [
                'nama'       => 'Temulawak',
                'latin'      => 'Curcuma xanthorrhiza',
                'sasaran'    => ['Balita', 'Remaja'],
                'keluhan'    => 'Membantu menambah nafsu makan secara alami',
                'penyajian'  => 'Rebus 2–3 iris tipis temulawak segar dengan 1 gelas air hingga hangat, saring, dapat ditambah sedikit gula aren.',
                'peringatan' => 'Untuk balita disarankan usia di atas 2 tahun. Tetap utamakan variasi menu bergizi seimbang; konsultasikan ke ahli gizi jika berat badan anak tidak naik.',
            ],
            [
                'nama'       => 'Madu Murni',
                'latin'      => 'Mel depuratum',
                'sasaran'    => ['Ibu Hamil', 'Ibu Menyusui', 'Balita', 'Remaja'],
                'keluhan'    => 'Meredakan batuk malam ringan dan membantu menjaga stamina',
                'penyajian'  => 'Konsumsi ½–1 sendok teh madu murni atau campurkan ke air hangat (bukan air mendidih).',
                'peringatan' => 'DILARANG diberikan kepada bayi di bawah usia 1 tahun (risiko botulisme). Pastikan madu asli dan bukan produk bercampur pemanis buatan.',
            ],
            [
                'nama'       => 'Bawang Merah (Balur Luar)',
                'latin'      => 'Allium cepa',
                'sasaran'    => ['Balita', 'Remaja'],
                'keluhan'    => 'Membantu kenyamanan saat anak demam ringan atau perut kembung',
                'penyajian'  => 'Pemakaian luar saja: iris/gerus 1–2 siung bawang merah, campur sedikit minyak telon/kelapa, balurkan tipis di punggung atau telapak kaki.',
                'peringatan' => 'Hanya untuk pemakaian luar. Hentikan segera jika kulit tampak merah/iritasi. Bila demam > 38,5°C atau berlangsung lebih dari 2 hari, segera periksa ke tenaga kesehatan.',
            ],
        ];
    }
}
