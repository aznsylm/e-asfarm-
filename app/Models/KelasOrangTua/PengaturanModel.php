<?php

namespace App\Models\KelasOrangTua;

use CodeIgniter\Model;

class PengaturanModel extends Model
{
    protected $table            = 'kot_pengaturan';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = ['kunci', 'nilai', 'keterangan', 'diubah_oleh', 'diubah_pada'];

    public function getNilai(string $kunci, ?string $default = null): ?string
    {
        $row = $this->where('kunci', $kunci)->first();
        if (! $row || $row['nilai'] === null || $row['nilai'] === '') {
            return $default;
        }
        return (string) $row['nilai'];
    }

    public function getAllMap(): array
    {
        $rows = $this->findAll();
        $map = [];
        foreach ($rows as $row) {
            $map[$row['kunci']] = $row['nilai'];
        }
        return $map;
    }

    public function setNilai(string $kunci, ?string $nilai, ?int $actorId = null, ?string $keterangan = null): void
    {
        $existing = $this->where('kunci', $kunci)->first();
        $cleanActor = ($actorId !== null && $actorId > 0) ? $actorId : null;
        $payload = [
            'nilai'       => $nilai,
            'diubah_oleh' => $cleanActor,
            'diubah_pada' => date('Y-m-d H:i:s'),
        ];
        if ($keterangan !== null) {
            $payload['keterangan'] = $keterangan;
        }

        if ($existing) {
            $this->update($existing['id'], $payload);
        } else {
            $payload['kunci'] = $kunci;
            $this->insert($payload);
        }
    }
}
