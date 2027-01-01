<?php

namespace App\Models\KelasOrangTua;

use CodeIgniter\Model;

class SertifikatModel extends Model
{
    protected $table         = 'kot_sertifikat';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'orang_tua_id',
        'nomor_sertifikat',
        'kode_verifikasi',
        'total_modul_selesai',
        'rata_rata_skor',
        'diterbitkan_pada',
    ];
}
