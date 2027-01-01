<?php

namespace App\Models\KelasOrangTua;

use CodeIgniter\Model;

class SoalKuisModel extends Model
{
    protected $table         = 'kot_soal_kuis';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'dibuat_pada';
    protected $updatedField  = 'diubah_pada';

    protected $allowedFields = [
        'modul_id',
        'kode_soal',
        'urutan',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'kunci_jawaban',
        'pembahasan',
        'bobot',
        'aktif',
    ];
}
