<?php

namespace App\Models\KelasOrangTua;

use CodeIgniter\Model;

class OpsiFormulirModel extends Model
{
    protected $table         = 'kot_opsi_formulir';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'grup_opsi',
        'kode_opsi',
        'label_opsi',
        'urutan',
        'aktif',
    ];

    public function getByGrup(string $grup, bool $onlyActive = true): array
    {
        $builder = $this->where('grup_opsi', $grup);
        if ($onlyActive) {
            $builder->where('aktif', 1);
        }
        return $builder->orderBy('urutan', 'ASC')->orderBy('id', 'ASC')->findAll();
    }

    public function getAllGrouped(bool $onlyActive = true): array
    {
        $builder = $this->orderBy('grup_opsi', 'ASC')->orderBy('urutan', 'ASC')->orderBy('id', 'ASC');
        if ($onlyActive) {
            $builder->where('aktif', 1);
        }
        $rows = $builder->findAll();
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[$row['grup_opsi']][] = $row;
        }
        return $grouped;
    }
}
