<?php

namespace App\Models\KelasOrangTua;

use CodeIgniter\Model;

class ModulMingguanModel extends Model
{
    protected $table          = 'kot_modul_mingguan';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'dibuat_pada';
    protected $updatedField   = 'diubah_pada';
    protected $deletedField   = 'dihapus_pada';

    protected $allowedFields = [
        'nomor_minggu',
        'nomor_tahap',
        'nama_tahap',
        'fokus_tahap',
        'judul_artikel',
        'konten_artikel',
        'file_artikel',
        'judul_poster',
        'file_poster',
        'judul_video',
        'url_video',
        'penanda_utama',
        'keterangan_utama',
        'skor_minimal_lulus',
        'status_konten',
        'dibuat_oleh',
        'dihapus_pada',
    ];
}
