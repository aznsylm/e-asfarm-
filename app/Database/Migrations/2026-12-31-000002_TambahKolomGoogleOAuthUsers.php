<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TambahKolomGoogleOAuthUsers extends Migration
{
    public function up(): void
    {
        $fields = [];

        if (! $this->db->fieldExists('google_id', 'users')) {
            $fields['google_id'] = [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'email',
            ];
        }

        if (! $this->db->fieldExists('avatar_url', 'users')) {
            $fields['avatar_url'] = [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
                'after'      => 'google_id',
            ];
        }

        if (! $this->db->fieldExists('auth_provider', 'users')) {
            $fields['auth_provider'] = [
                'type'       => 'ENUM',
                'constraint' => ['manual', 'google'],
                'default'    => 'manual',
                'null'       => false,
                'after'      => 'role',
            ];
        }

        if (! empty($fields)) {
            $this->forge->addColumn('users', $fields);
        }

        // Tambah unique index google_id jika belum ada
        $indexes = $this->db->getIndexData('users');
        if (! isset($indexes['uq_users_google_id'])) {
            $this->db->query('ALTER TABLE `users` ADD UNIQUE KEY `uq_users_google_id` (`google_id`)');
        }
    }

    public function down(): void
    {
        $indexes = $this->db->getIndexData('users');
        if (isset($indexes['uq_users_google_id'])) {
            $this->db->query('ALTER TABLE `users` DROP INDEX `uq_users_google_id`');
        }

        foreach (['auth_provider', 'avatar_url', 'google_id'] as $col) {
            if ($this->db->fieldExists($col, 'users')) {
                $this->forge->dropColumn('users', $col);
            }
        }
    }
}
