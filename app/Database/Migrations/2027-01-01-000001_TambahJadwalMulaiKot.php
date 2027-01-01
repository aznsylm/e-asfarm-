<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TambahJadwalMulaiKot extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('tanggal_mulai_jadwal', 'kot_profil_orang_tua')) {
            $this->forge->addColumn('kot_profil_orang_tua', [
                'tanggal_mulai_jadwal' => [
                    'type'  => 'DATETIME',
                    'null'  => true,
                    'after' => 'dibuat_pada',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('tanggal_mulai_jadwal', 'kot_profil_orang_tua')) {
            $this->forge->dropColumn('kot_profil_orang_tua', 'tanggal_mulai_jadwal');
        }
    }
}
