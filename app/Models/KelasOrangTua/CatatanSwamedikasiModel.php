<?php

namespace App\Models\KelasOrangTua;

use CodeIgniter\Model;

class CatatanSwamedikasiModel extends Model
{
    protected $table         = 'kot_catatan_swamedikasi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'dibuat_pada';
    protected $updatedField  = 'diubah_pada';

    protected $allowedFields = [
        'anak_id',
        'jenis_pengisian',
        'tanggal_pencatatan',
        'keluhan_json',
        'keluhan_lainnya',
        'lama_keluhan_hari',
        'obat_kimia',
        'alat_takar',
        'status_antibiotik',
        'etnomedisin_json',
        'etnomedisin_lainnya',
        'herbal_json',
        'herbal_lainnya',
        'cek_klik_json',
        'perawatan_non_obat_json',
        'target_apoteker_kode',
        'wa_dikirim_pada',
    ];
}
