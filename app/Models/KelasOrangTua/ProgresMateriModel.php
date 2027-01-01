<?php

namespace App\Models\KelasOrangTua;

use CodeIgniter\Model;

class ProgresMateriModel extends Model
{
    protected $table         = 'kot_progres_materi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'orang_tua_id',
        'modul_id',
        'jenis_materi',
        'dibuka_pada',
        'selesai_pada',
    ];
}
