<?php

namespace App\Models\KelasOrangTua;

use CodeIgniter\Model;

class ProfilOrangTuaModel extends Model
{
    protected $table          = 'kot_profil_orang_tua';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'dibuat_pada';
    protected $updatedField   = 'diubah_pada';
    protected $deletedField   = 'dihapus_pada';

    protected $allowedFields = [
        'user_id',
        'nama_ortu',
        'no_wa',
        'alamat_domisili',
        'status_aktif',
        'dibuat_oleh',
        'tanggal_mulai_jadwal',
        'dihapus_pada',
    ];
}
