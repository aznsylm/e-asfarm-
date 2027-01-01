<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class HardeningIntegritasDatabase extends Migration
{
    public function up(): void
    {
        $db = $this->db;
        $db->query('SET FOREIGN_KEY_CHECKS = 0');

        try {
            // ------------------------------------------------------------------
            // 1. Hapus 10 tabel legacy mati peninggalan Shield & CI Settings
            // ------------------------------------------------------------------
            $legacyTables = [
                'auth_groups_permissions',
                'auth_groups_users',
                'auth_permissions_users',
                'auth_identities',
                'auth_logins',
                'auth_remember_tokens',
                'auth_token_logins',
                'auth_groups',
                'auth_permissions',
                'settings',
            ];
            foreach ($legacyTables as $tbl) {
                $db->query("DROP TABLE IF EXISTS `{$tbl}`");
            }

            // ------------------------------------------------------------------
            // 2. Standarisasi charset/collation seluruh tabel aplikasi ke utf8mb4_unicode_ci
            // ------------------------------------------------------------------
            $dbName = $db->getDatabase();
            $utf8mb3Tables = $db->query(
                "SELECT TABLE_NAME FROM information_schema.TABLES
                 WHERE TABLE_SCHEMA = ? AND TABLE_TYPE = 'BASE TABLE'
                   AND TABLE_NAME != 'migrations'
                   AND TABLE_COLLATION != 'utf8mb4_unicode_ci'",
                [$dbName]
            )->getResultArray();

            foreach ($utf8mb3Tables as $row) {
                $t = $row['TABLE_NAME'];
                $db->query("ALTER TABLE `{$t}` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            }

            // ------------------------------------------------------------------
            // 3. Rekonsiliasi data orphan & duplikat aktual sebelum pasang constraint
            // ------------------------------------------------------------------
            // 3a. articles.author_id & approved_by -> INT UNSIGNED NULL + bersihkan orphan
            if ($db->tableExists('articles')) {
                $db->query('ALTER TABLE `articles` MODIFY `author_id` INT UNSIGNED NULL DEFAULT NULL');
                if ($db->fieldExists('approved_by', 'articles')) {
                    $db->query('ALTER TABLE `articles` MODIFY `approved_by` INT UNSIGNED NULL DEFAULT NULL');
                }
                if ($db->fieldExists('padukuhan_id', 'articles')) {
                    $db->query('ALTER TABLE `articles` MODIFY `padukuhan_id` INT UNSIGNED NULL DEFAULT NULL');
                }
                $db->query('UPDATE `articles` SET `author_id` = NULL WHERE `author_id` IS NOT NULL AND `author_id` NOT IN (SELECT `id` FROM `users`)');
                if ($db->fieldExists('approved_by', 'articles')) {
                    $db->query('UPDATE `articles` SET `approved_by` = NULL WHERE `approved_by` IS NOT NULL AND `approved_by` NOT IN (SELECT `id` FROM `users`)');
                }
                if ($db->fieldExists('padukuhan_id', 'articles')) {
                    $db->query('UPDATE `articles` SET `padukuhan_id` = NULL WHERE `padukuhan_id` IS NOT NULL AND `padukuhan_id` NOT IN (SELECT `id` FROM `padukuhan`)');
                }
                // Ubah ENUM category kaku menjadi VARCHAR(100) agar tidak korup saat kategori baru dipakai
                if ($db->fieldExists('category', 'articles')) {
                    $db->query("ALTER TABLE `articles` MODIFY `category` VARCHAR(100) NULL DEFAULT ''");
                }
                // Pastikan slug unik & NOT NULL
                $db->query("UPDATE `articles` SET `slug` = CONCAT('artikel-', `id`) WHERE `slug` IS NULL OR TRIM(`slug`) = ''");
                $dupSlugs = $db->query('SELECT `slug`, MIN(`id`) AS keep_id FROM `articles` GROUP BY `slug` HAVING COUNT(*) > 1')->getResultArray();
                foreach ($dupSlugs as $d) {
                    $db->query("UPDATE `articles` SET `slug` = CONCAT(`slug`, '-', `id`) WHERE `slug` = ? AND `id` != ?", [$d['slug'], $d['keep_id']]);
                }
                $db->query('ALTER TABLE `articles` MODIFY `slug` VARCHAR(255) NOT NULL');
            }

            if ($db->tableExists('posters') && $db->fieldExists('category', 'posters')) {
                $db->query("ALTER TABLE `posters` MODIFY `category` VARCHAR(100) NULL DEFAULT ''");
            }

            // 3b. Bersihkan audit ID orphan di Kelas Orang Tua
            if ($db->tableExists('kot_modul_mingguan') && $db->fieldExists('dibuat_oleh', 'kot_modul_mingguan')) {
                $db->query('ALTER TABLE `kot_modul_mingguan` MODIFY `dibuat_oleh` INT UNSIGNED NULL DEFAULT NULL');
                $db->query('UPDATE `kot_modul_mingguan` SET `dibuat_oleh` = NULL WHERE `dibuat_oleh` IS NOT NULL AND `dibuat_oleh` NOT IN (SELECT `id` FROM `users`)');
            }
            if ($db->tableExists('kot_pengaturan') && $db->fieldExists('diubah_oleh', 'kot_pengaturan')) {
                $db->query('ALTER TABLE `kot_pengaturan` MODIFY `diubah_oleh` INT UNSIGNED NULL DEFAULT NULL');
                $db->query('UPDATE `kot_pengaturan` SET `diubah_oleh` = NULL WHERE `diubah_oleh` IS NOT NULL AND `diubah_oleh` NOT IN (SELECT `id` FROM `users`)');
            }
            if ($db->tableExists('kot_profil_orang_tua') && $db->fieldExists('dibuat_oleh', 'kot_profil_orang_tua')) {
                $db->query('ALTER TABLE `kot_profil_orang_tua` MODIFY `dibuat_oleh` INT UNSIGNED NULL DEFAULT NULL');
                $db->query('UPDATE `kot_profil_orang_tua` SET `dibuat_oleh` = NULL WHERE `dibuat_oleh` IS NOT NULL AND `dibuat_oleh` NOT IN (SELECT `id` FROM `users`)');
            }

            // 3c. users.phone_number -> VARCHAR(20) NULL, dedup duplikat lama (simpan akun terlama, kosongkan sisanya)
            if ($db->tableExists('users')) {
                $db->query('ALTER TABLE `users` MODIFY `phone_number` VARCHAR(20) NULL DEFAULT NULL');
                $db->query("UPDATE `users` SET `phone_number` = NULL WHERE TRIM(COALESCE(`phone_number`, '')) = ''");
                $dupPhones = $db->query('SELECT `phone_number`, MIN(`id`) AS keep_id FROM `users` WHERE `phone_number` IS NOT NULL GROUP BY `phone_number` HAVING COUNT(*) > 1')->getResultArray();
                foreach ($dupPhones as $d) {
                    $db->query('UPDATE `users` SET `phone_number` = NULL WHERE `phone_number` = ? AND `id` != ?', [$d['phone_number'], $d['keep_id']]);
                }
                $db->query('UPDATE `users` SET `padukuhan_id` = NULL WHERE `padukuhan_id` IS NOT NULL AND `padukuhan_id` NOT IN (SELECT `id` FROM `padukuhan`)');
            }

            // 3d. padukuhan -> pastikan kode_padukuhan & nama_padukuhan unik
            if ($db->tableExists('padukuhan')) {
                $pads = $db->query('SELECT `id`, `nama_padukuhan`, `kode_padukuhan` FROM `padukuhan` ORDER BY `id` ASC')->getResultArray();
                $seenKode = [];
                foreach ($pads as $p) {
                    $kode = trim((string) ($p['kode_padukuhan'] ?? ''));
                    if ($kode === '' || isset($seenKode[strtolower($kode)])) {
                        $kode = sprintf('PDK%03d', (int) $p['id']);
                        $db->query('UPDATE `padukuhan` SET `kode_padukuhan` = ? WHERE `id` = ?', [$kode, (int) $p['id']]);
                    }
                    $seenKode[strtolower($kode)] = true;
                }
            }

            // 3e. monitoring_remaja_identitas.nik -> ubah '' ke NULL & selesaikan duplikat NIK
            if ($db->tableExists('monitoring_remaja_identitas')) {
                $db->query("UPDATE `monitoring_remaja_identitas` SET `nik` = NULL WHERE TRIM(COALESCE(`nik`, '')) = ''");
                $dupNiks = $db->query('SELECT `nik`, MIN(`id`) AS keep_id FROM `monitoring_remaja_identitas` WHERE `nik` IS NOT NULL GROUP BY `nik` HAVING COUNT(*) > 1')->getResultArray();
                foreach ($dupNiks as $d) {
                    $db->query('UPDATE `monitoring_remaja_identitas` SET `nik` = NULL WHERE `nik` = ? AND `id` != ?', [$d['nik'], $d['keep_id']]);
                }
            }

            // 3f. Bersihkan baris sampah vaksin '[""]' pada kunjungan_balita_imunisasi_detail
            if ($db->tableExists('kunjungan_balita_imunisasi_detail')) {
                $db->query("DELETE FROM `kunjungan_balita_imunisasi_detail` WHERE `waktu_pemberian` IN ('[\"\"]', '[]', '')");
            }

            // 3g. Bersihkan duplikat login_attempts (email, ip_address)
            if ($db->tableExists('login_attempts')) {
                $dupLA = $db->query('SELECT `email`, `ip_address`, MAX(`id`) AS keep_id FROM `login_attempts` GROUP BY `email`, `ip_address` HAVING COUNT(*) > 1')->getResultArray();
                foreach ($dupLA as $d) {
                    $db->query('DELETE FROM `login_attempts` WHERE `email` = ? AND `ip_address` = ? AND `id` != ?', [$d['email'], $d['ip_address'], $d['keep_id']]);
                }
            }

            // 3h. Bersihkan orphan di modul Monitoring Remaja sebelum pasang FK
            if ($db->tableExists('monitoring_remaja')) {
                $db->query('DELETE FROM `monitoring_remaja` WHERE `user_id` NOT IN (SELECT `id` FROM `users`)');
                $db->query('DELETE FROM `monitoring_remaja_identitas` WHERE `monitoring_id` NOT IN (SELECT `id` FROM `monitoring_remaja`)');
                $db->query('DELETE FROM `kunjungan_remaja` WHERE `monitoring_id` NOT IN (SELECT `id` FROM `monitoring_remaja`)');
                foreach (['kunjungan_remaja_antropometri', 'kunjungan_remaja_anemia', 'kunjungan_remaja_haid', 'kunjungan_remaja_gaya_hidup', 'kunjungan_remaja_suplementasi', 'kunjungan_remaja_swamedikasi'] as $rt) {
                    if ($db->tableExists($rt)) {
                        $db->query("DELETE FROM `{$rt}` WHERE `kunjungan_id` NOT IN (SELECT `id` FROM `kunjungan_remaja`)");
                    }
                }
            }

            // 3i. Ubah tipe kunjungan_antropometri (Ibu Hamil) dari VARCHAR(10) ke DECIMAL(5,2)
            if ($db->tableExists('kunjungan_antropometri')) {
                foreach (['berat_badan', 'tinggi_badan', 'lila'] as $col) {
                    if ($db->fieldExists($col, 'kunjungan_antropometri')) {
                        $db->query("UPDATE `kunjungan_antropometri` SET `{$col}` = REPLACE(TRIM(`{$col}`), ',', '.') WHERE `{$col}` IS NOT NULL");
                        $db->query("UPDATE `kunjungan_antropometri` SET `{$col}` = NULL WHERE `{$col}` IS NOT NULL AND `{$col}` NOT REGEXP '^[0-9]+(\\.[0-9]+)?$'");
                        $db->query("ALTER TABLE `kunjungan_antropometri` MODIFY `{$col}` DECIMAL(5,2) NULL DEFAULT NULL");
                    }
                }
            }

            // ------------------------------------------------------------------
            // 4. Tambah UNIQUE Constraints pada Natural Keys & 1-to-1 Tables
            // ------------------------------------------------------------------
            $uniqueSpecs = [
                ['users', 'uq_users_phone_number', '`phone_number`'],
                ['articles', 'uq_articles_slug', '`slug`'],
                ['padukuhan', 'uq_padukuhan_nama', '`nama_padukuhan`'],
                ['padukuhan', 'uq_padukuhan_kode', '`kode_padukuhan`'],
                ['categories', 'uq_categories_name_type', '`name`, `type`'],
                ['login_attempts', 'uq_login_attempts_email_ip', '`email`(191), `ip_address`'],
                // Master monitoring (1 aktif per user)
                ['monitoring_ibu_hamil', 'uq_mon_ibu_hamil_user', '`user_id`'],
                ['monitoring_balita', 'uq_mon_balita_user', '`user_id`'],
                ['monitoring_remaja', 'uq_mon_remaja_user', '`user_id`'],
                // Master detail 1-to-1
                ['monitoring_identitas', 'uq_mon_identitas_mon_id', '`monitoring_id`'],
                ['monitoring_riwayat_penyakit', 'uq_mon_riwayat_mon_id', '`monitoring_id`'],
                ['monitoring_skrining', 'uq_mon_skrining_mon_id', '`monitoring_id`'],
                ['monitoring_balita_identitas', 'uq_mon_balita_id_mon_id', '`monitoring_balita_id`'],
                ['monitoring_remaja_identitas', 'uq_mon_remaja_id_mon_id', '`monitoring_id`'],
                ['monitoring_remaja_identitas', 'uq_mon_remaja_nik', '`nik`'],
                // Kunjungan (anti nomor kunjungan ganda)
                ['kunjungan', 'uq_kunjungan_mon_ke', '`monitoring_id`, `kunjungan_ke`'],
                ['kunjungan_balita', 'uq_kunjungan_balita_mon_ke', '`monitoring_balita_id`, `kunjungan_ke`'],
                ['kunjungan_remaja', 'uq_kunjungan_remaja_mon_ke', '`monitoring_id`, `kunjungan_ke`'],
                // 16 Tabel detail kunjungan 1-to-1
                ['kunjungan_antropometri', 'uq_kj_antro_kj_id', '`kunjungan_id`'],
                ['kunjungan_keluhan', 'uq_kj_keluhan_kj_id', '`kunjungan_id`'],
                ['kunjungan_suplementasi', 'uq_kj_supl_kj_id', '`kunjungan_id`'],
                ['kunjungan_etnomedisin', 'uq_kj_etno_kj_id', '`kunjungan_id`'],
                ['kunjungan_balita_antropometri', 'uq_kjb_antro_id', '`kunjungan_balita_id`'],
                ['kunjungan_balita_gizi', 'uq_kjb_gizi_id', '`kunjungan_balita_id`'],
                ['kunjungan_balita_imunisasi', 'uq_kjb_imun_id', '`kunjungan_balita_id`'],
                ['kunjungan_balita_keluhan', 'uq_kjb_keluhan_id', '`kunjungan_balita_id`'],
                ['kunjungan_balita_kpsp', 'uq_kjb_kpsp_id', '`kunjungan_balita_id`'],
                ['kunjungan_balita_swamedikasi', 'uq_kjb_swam_id', '`kunjungan_balita_id`'],
                ['kunjungan_remaja_antropometri', 'uq_kjr_antro_id', '`kunjungan_id`'],
                ['kunjungan_remaja_anemia', 'uq_kjr_anemia_id', '`kunjungan_id`'],
                ['kunjungan_remaja_haid', 'uq_kjr_haid_id', '`kunjungan_id`'],
                ['kunjungan_remaja_gaya_hidup', 'uq_kjr_gaya_id', '`kunjungan_id`'],
                ['kunjungan_remaja_suplementasi', 'uq_kjr_supl_id', '`kunjungan_id`'],
                ['kunjungan_remaja_swamedikasi', 'uq_kjr_swam_id', '`kunjungan_id`'],
            ];

            foreach ($uniqueSpecs as [$table, $idxName, $cols]) {
                if (! $db->tableExists($table)) {
                    continue;
                }
                if (! $this->indexExists($dbName, $table, $idxName)) {
                    $db->query("ALTER TABLE `{$table}` ADD UNIQUE KEY `{$idxName}` ({$cols})");
                }
            }

            // ------------------------------------------------------------------
            // 5. Tambah Foreign Keys pada seluruh 9 Tabel Monitoring Remaja + users/articles
            // ------------------------------------------------------------------
            $fkSpecs = [
                ['users', 'fk_users_padukuhan_id', 'padukuhan_id', 'padukuhan', 'id', 'SET NULL', 'CASCADE'],
                ['articles', 'fk_articles_author_id', 'author_id', 'users', 'id', 'SET NULL', 'CASCADE'],
                ['articles', 'fk_articles_padukuhan_id', 'padukuhan_id', 'padukuhan', 'id', 'SET NULL', 'CASCADE'],
                ['monitoring_remaja', 'fk_mon_remaja_user', 'user_id', 'users', 'id', 'CASCADE', 'CASCADE'],
                ['monitoring_remaja_identitas', 'fk_mon_remaja_identitas_mon', 'monitoring_id', 'monitoring_remaja', 'id', 'CASCADE', 'CASCADE'],
                ['kunjungan_remaja', 'fk_kj_remaja_mon', 'monitoring_id', 'monitoring_remaja', 'id', 'CASCADE', 'CASCADE'],
                ['kunjungan_remaja_antropometri', 'fk_kjr_antro_kj', 'kunjungan_id', 'kunjungan_remaja', 'id', 'CASCADE', 'CASCADE'],
                ['kunjungan_remaja_anemia', 'fk_kjr_anemia_kj', 'kunjungan_id', 'kunjungan_remaja', 'id', 'CASCADE', 'CASCADE'],
                ['kunjungan_remaja_haid', 'fk_kjr_haid_kj', 'kunjungan_id', 'kunjungan_remaja', 'id', 'CASCADE', 'CASCADE'],
                ['kunjungan_remaja_gaya_hidup', 'fk_kjr_gaya_kj', 'kunjungan_id', 'kunjungan_remaja', 'id', 'CASCADE', 'CASCADE'],
                ['kunjungan_remaja_suplementasi', 'fk_kjr_supl_kj', 'kunjungan_id', 'kunjungan_remaja', 'id', 'CASCADE', 'CASCADE'],
                ['kunjungan_remaja_swamedikasi', 'fk_kjr_swam_kj', 'kunjungan_id', 'kunjungan_remaja', 'id', 'CASCADE', 'CASCADE'],
            ];

            foreach ($fkSpecs as [$table, $fkName, $col, $refTable, $refCol, $onDelete, $onUpdate]) {
                if (! $db->tableExists($table) || ! $db->tableExists($refTable)) {
                    continue;
                }
                if (! $this->fkExists($dbName, $table, $fkName)) {
                    $db->query(
                        "ALTER TABLE `{$table}` ADD CONSTRAINT `{$fkName}` FOREIGN KEY (`{$col}`) REFERENCES `{$refTable}` (`{$refCol}`) ON DELETE {$onDelete} ON UPDATE {$onUpdate}"
                    );
                }
            }
        } finally {
            $db->query('SET FOREIGN_KEY_CHECKS = 1');
        }
    }

    public function down(): void
    {
        $db     = $this->db;
        $dbName = $db->getDatabase();
        $db->query('SET FOREIGN_KEY_CHECKS = 0');

        try {
            $fks = [
                ['users', 'fk_users_padukuhan_id'],
                ['articles', 'fk_articles_author_id'],
                ['articles', 'fk_articles_padukuhan_id'],
                ['monitoring_remaja', 'fk_mon_remaja_user'],
                ['monitoring_remaja_identitas', 'fk_mon_remaja_identitas_mon'],
                ['kunjungan_remaja', 'fk_kj_remaja_mon'],
                ['kunjungan_remaja_antropometri', 'fk_kjr_antro_kj'],
                ['kunjungan_remaja_anemia', 'fk_kjr_anemia_kj'],
                ['kunjungan_remaja_haid', 'fk_kjr_haid_kj'],
                ['kunjungan_remaja_gaya_hidup', 'fk_kjr_gaya_kj'],
                ['kunjungan_remaja_suplementasi', 'fk_kjr_supl_kj'],
                ['kunjungan_remaja_swamedikasi', 'fk_kjr_swam_kj'],
            ];
            foreach ($fks as [$table, $fkName]) {
                if ($db->tableExists($table) && $this->fkExists($dbName, $table, $fkName)) {
                    $db->query("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$fkName}`");
                }
            }
        } finally {
            $db->query('SET FOREIGN_KEY_CHECKS = 1');
        }
    }

    private function indexExists(string $dbName, string $table, string $indexName): bool
    {
        $row = $this->db->query(
            'SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
            [$dbName, $table, $indexName]
        )->getRowArray();
        return ! empty($row);
    }

    private function fkExists(string $dbName, string $table, string $fkName): bool
    {
        $row = $this->db->query(
            "SELECT 1 FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = 'FOREIGN KEY' LIMIT 1",
            [$dbName, $table, $fkName]
        )->getRowArray();
        return ! empty($row);
    }
}
