<?php

namespace App\Models\KelasOrangTua;

use CodeIgniter\Model;

class ProfilAnakModel extends Model
{
    protected $table          = 'kot_profil_anak';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'dibuat_pada';
    protected $updatedField   = 'diubah_pada';
    protected $deletedField   = 'dihapus_pada';

    protected $allowedFields = [
        'orang_tua_id',
        'nama_anak',
        'tanggal_lahir',
        'jenis_kelamin',
        'riwayat_alergi',
        'anak_utama',
    ];

    public function getAnakUtama(int $orangTuaId): ?array
    {
        $anak = $this->where('orang_tua_id', $orangTuaId)
            ->orderBy('anak_utama', 'DESC')
            ->orderBy('id', 'ASC')
            ->first();

        return $anak ?: null;
    }

    public static function hitungUsiaBulan(string $tanggalLahir, ?string $padaTanggal = null): int
    {
        $lahir = new \DateTime($tanggalLahir);
        $acuan = new \DateTime($padaTanggal ?? date('Y-m-d'));
        if ($acuan < $lahir) {
            return 0;
        }
        $diff = $lahir->diff($acuan);
        return ($diff->y * 12) + $diff->m;
    }
}
