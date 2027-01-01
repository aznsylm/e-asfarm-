<?php

namespace App\Models\KelasOrangTua;

use CodeIgniter\Model;

class RiwayatKuisModel extends Model
{
    protected $table         = 'kot_riwayat_kuis';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'orang_tua_id',
        'modul_id',
        'percobaan_ke',
        'total_soal',
        'jumlah_benar',
        'skor_persen',
        'batas_lulus_saat_itu',
        'lulus',
        'detail_jawaban_json',
        'dikerjakan_pada',
    ];
}
