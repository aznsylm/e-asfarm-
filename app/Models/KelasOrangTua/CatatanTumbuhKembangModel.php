<?php

namespace App\Models\KelasOrangTua;

use CodeIgniter\Model;

class CatatanTumbuhKembangModel extends Model
{
    protected $table         = 'kot_catatan_tumbuh_kembang';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'dibuat_pada';
    protected $updatedField  = 'diubah_pada';

    protected $allowedFields = [
        'anak_id',
        'periode_pencatatan',
        'bulan_pencatatan',
        'tanggal_pengukuran',
        'usia_saat_ukur_bulan',
        'berat_badan_kg',
        'tinggi_badan_cm',
        'lingkar_kepala_cm',
        'frekuensi_ispa',
        'kondisi_nafsu_makan',
        'catatan_tambahan',
    ];
}
