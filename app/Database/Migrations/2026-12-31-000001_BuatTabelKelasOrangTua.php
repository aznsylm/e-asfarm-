<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BuatTabelKelasOrangTua extends Migration
{
    private array $tableAttrs = [
        'ENGINE'  => 'InnoDB',
        'CHARSET' => 'utf8mb4',
        'COLLATE' => 'utf8mb4_unicode_ci',
    ];

    public function up(): void
    {
        // 1. kot_pengaturan
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kunci'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'nilai'       => ['type' => 'TEXT', 'null' => true],
            'keterangan'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'diubah_oleh' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'diubah_pada' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kunci', 'uq_kot_pengaturan_kunci');
        $this->forge->createTable('kot_pengaturan', true, $this->tableAttrs);

        // 2. kot_profil_orang_tua (FK ke users.id bertipe INT UNSIGNED)
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nama_ortu'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'no_wa'           => ['type' => 'VARCHAR', 'constraint' => 20],
            'alamat_domisili' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status_aktif'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'dibuat_oleh'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'dibuat_pada'     => ['type' => 'DATETIME', 'null' => true],
            'diubah_pada'     => ['type' => 'DATETIME', 'null' => true],
            'dihapus_pada'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('user_id', 'uq_kot_ortu_user');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE', 'fk_kot_ortu_user');
        $this->forge->createTable('kot_profil_orang_tua', true, $this->tableAttrs);

        // 3. kot_profil_anak
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'orang_tua_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nama_anak'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'tanggal_lahir'  => ['type' => 'DATE'],
            'jenis_kelamin'  => ['type' => 'ENUM', 'constraint' => ['Laki-laki', 'Perempuan']],
            'riwayat_alergi' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => 'Tidak ada'],
            'anak_utama'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'dibuat_pada'    => ['type' => 'DATETIME', 'null' => true],
            'diubah_pada'    => ['type' => 'DATETIME', 'null' => true],
            'dihapus_pada'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('orang_tua_id', false, false, 'idx_kot_anak_ortu');
        $this->forge->addForeignKey('orang_tua_id', 'kot_profil_orang_tua', 'id', 'CASCADE', 'CASCADE', 'fk_kot_anak_ortu');
        $this->forge->createTable('kot_profil_anak', true, $this->tableAttrs);

        // 4. kot_modul_mingguan
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nomor_minggu'       => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true],
            'nomor_tahap'        => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true, 'default' => 1],
            'nama_tahap'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'fokus_tahap'        => ['type' => 'TEXT', 'null' => true],
            'judul_artikel'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'konten_artikel'     => ['type' => 'LONGTEXT', 'null' => true],
            'file_artikel'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'judul_poster'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'file_poster'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'judul_video'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'url_video'          => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'penanda_utama'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'keterangan_utama'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'skor_minimal_lulus' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'status_konten'      => ['type' => 'ENUM', 'constraint' => ['draft', 'siap_unggah', 'aktif'], 'default' => 'draft'],
            'dibuat_oleh'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'dibuat_pada'        => ['type' => 'DATETIME', 'null' => true],
            'diubah_pada'        => ['type' => 'DATETIME', 'null' => true],
            'dihapus_pada'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nomor_minggu', 'uq_kot_modul_minggu');
        $this->forge->createTable('kot_modul_mingguan', true, $this->tableAttrs);

        // 5. kot_progres_materi
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'orang_tua_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'modul_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jenis_materi' => ['type' => 'ENUM', 'constraint' => ['artikel', 'poster', 'video']],
            'dibuka_pada'  => ['type' => 'DATETIME'],
            'selesai_pada' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['orang_tua_id', 'modul_id', 'jenis_materi'], 'uq_kot_progres_materi');
        $this->forge->addForeignKey('orang_tua_id', 'kot_profil_orang_tua', 'id', 'CASCADE', 'CASCADE', 'fk_kot_progres_ortu');
        $this->forge->addForeignKey('modul_id', 'kot_modul_mingguan', 'id', 'CASCADE', 'CASCADE', 'fk_kot_progres_modul');
        $this->forge->createTable('kot_progres_materi', true, $this->tableAttrs);

        // 6. kot_soal_kuis
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'modul_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kode_soal'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'urutan'        => ['type' => 'SMALLINT', 'constraint' => 5, 'unsigned' => true, 'default' => 1],
            'pertanyaan'    => ['type' => 'TEXT'],
            'opsi_a'        => ['type' => 'VARCHAR', 'constraint' => 500],
            'opsi_b'        => ['type' => 'VARCHAR', 'constraint' => 500],
            'opsi_c'        => ['type' => 'VARCHAR', 'constraint' => 500],
            'opsi_d'        => ['type' => 'VARCHAR', 'constraint' => 500],
            'kunci_jawaban' => ['type' => 'ENUM', 'constraint' => ['A', 'B', 'C', 'D']],
            'pembahasan'    => ['type' => 'TEXT', 'null' => true],
            'bobot'         => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'aktif'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'dibuat_pada'   => ['type' => 'DATETIME', 'null' => true],
            'diubah_pada'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['modul_id', 'aktif'], false, false, 'idx_kot_soal_modul_aktif');
        $this->forge->addForeignKey('modul_id', 'kot_modul_mingguan', 'id', 'CASCADE', 'CASCADE', 'fk_kot_soal_modul');
        $this->forge->createTable('kot_soal_kuis', true, $this->tableAttrs);

        // 7. kot_riwayat_kuis
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'orang_tua_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'modul_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'percobaan_ke'         => ['type' => 'SMALLINT', 'constraint' => 5, 'unsigned' => true, 'default' => 1],
            'total_soal'           => ['type' => 'SMALLINT', 'constraint' => 5, 'unsigned' => true],
            'jumlah_benar'         => ['type' => 'SMALLINT', 'constraint' => 5, 'unsigned' => true],
            'skor_persen'          => ['type' => 'DECIMAL', 'constraint' => '5,2'],
            'batas_lulus_saat_itu' => ['type' => 'DECIMAL', 'constraint' => '5,2'],
            'lulus'                => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'detail_jawaban_json'  => ['type' => 'JSON', 'null' => true],
            'dikerjakan_pada'      => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['orang_tua_id', 'modul_id', 'lulus'], false, false, 'idx_kot_riwayat_lulus');
        $this->forge->addForeignKey('orang_tua_id', 'kot_profil_orang_tua', 'id', 'CASCADE', 'CASCADE', 'fk_kot_riwayat_ortu');
        $this->forge->addForeignKey('modul_id', 'kot_modul_mingguan', 'id', 'CASCADE', 'CASCADE', 'fk_kot_riwayat_modul');
        $this->forge->createTable('kot_riwayat_kuis', true, $this->tableAttrs);

        // 8. kot_catatan_tumbuh_kembang (UNIQUE 1x/bulan per anak)
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'anak_id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'periode_pencatatan'   => ['type' => 'VARCHAR', 'constraint' => 60],
            'bulan_pencatatan'     => ['type' => 'CHAR', 'constraint' => 7],
            'tanggal_pengukuran'   => ['type' => 'DATE'],
            'usia_saat_ukur_bulan' => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true],
            'berat_badan_kg'       => ['type' => 'DECIMAL', 'constraint' => '5,2'],
            'tinggi_badan_cm'      => ['type' => 'DECIMAL', 'constraint' => '5,2'],
            'lingkar_kepala_cm'    => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'frekuensi_ispa'       => ['type' => 'VARCHAR', 'constraint' => 60],
            'kondisi_nafsu_makan'  => ['type' => 'VARCHAR', 'constraint' => 80],
            'catatan_tambahan'     => ['type' => 'TEXT', 'null' => true],
            'dibuat_pada'          => ['type' => 'DATETIME', 'null' => true],
            'diubah_pada'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['anak_id', 'bulan_pencatatan'], 'uq_kot_tkb_anak_bulan');
        $this->forge->addForeignKey('anak_id', 'kot_profil_anak', 'id', 'CASCADE', 'CASCADE', 'fk_kot_tkb_anak');
        $this->forge->createTable('kot_catatan_tumbuh_kembang', true, $this->tableAttrs);

        // 9. kot_catatan_swamedikasi (bebas berkali-kali per bulan)
        $this->forge->addField([
            'id'                      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'anak_id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jenis_pengisian'         => ['type' => 'ENUM', 'constraint' => ['Pengisian Awal (Baseline)', 'Pemantauan Bulanan', 'Saat Anak Sakit']],
            'tanggal_pencatatan'      => ['type' => 'DATE'],
            'keluhan_json'            => ['type' => 'JSON'],
            'keluhan_lainnya'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'lama_keluhan_hari'       => ['type' => 'SMALLINT', 'constraint' => 5, 'unsigned' => true, 'default' => 0],
            'obat_kimia'              => ['type' => 'TEXT'],
            'alat_takar'              => ['type' => 'VARCHAR', 'constraint' => 100],
            'status_antibiotik'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'etnomedisin_json'        => ['type' => 'JSON'],
            'etnomedisin_lainnya'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'herbal_json'             => ['type' => 'JSON'],
            'herbal_lainnya'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'cek_klik_json'           => ['type' => 'JSON'],
            'perawatan_non_obat_json' => ['type' => 'JSON', 'null' => true],
            'target_apoteker_kode'    => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'klinis'],
            'wa_dikirim_pada'         => ['type' => 'DATETIME', 'null' => true],
            'dibuat_pada'             => ['type' => 'DATETIME', 'null' => true],
            'diubah_pada'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['anak_id', 'tanggal_pencatatan'], false, false, 'idx_kot_swamedikasi_anak_tgl');
        $this->forge->addForeignKey('anak_id', 'kot_profil_anak', 'id', 'CASCADE', 'CASCADE', 'fk_kot_swamedikasi_anak');
        $this->forge->createTable('kot_catatan_swamedikasi', true, $this->tableAttrs);

        // 10. kot_opsi_formulir
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'grup_opsi'  => ['type' => 'VARCHAR', 'constraint' => 50],
            'kode_opsi'  => ['type' => 'VARCHAR', 'constraint' => 60],
            'label_opsi' => ['type' => 'VARCHAR', 'constraint' => 255],
            'urutan'     => ['type' => 'SMALLINT', 'constraint' => 5, 'unsigned' => true, 'default' => 1],
            'aktif'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['grup_opsi', 'kode_opsi'], 'uq_kot_opsi_grup_kode');
        $this->forge->createTable('kot_opsi_formulir', true, $this->tableAttrs);

        // 11. kot_sertifikat
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'orang_tua_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nomor_sertifikat'    => ['type' => 'VARCHAR', 'constraint' => 60],
            'kode_verifikasi'     => ['type' => 'CHAR', 'constraint' => 32],
            'total_modul_selesai' => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true],
            'rata_rata_skor'      => ['type' => 'DECIMAL', 'constraint' => '5,2'],
            'diterbitkan_pada'    => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('orang_tua_id', 'uq_kot_sertifikat_ortu');
        $this->forge->addUniqueKey('nomor_sertifikat', 'uq_kot_sertifikat_nomor');
        $this->forge->addUniqueKey('kode_verifikasi', 'uq_kot_sertifikat_kode');
        $this->forge->addForeignKey('orang_tua_id', 'kot_profil_orang_tua', 'id', 'CASCADE', 'CASCADE', 'fk_kot_sertifikat_ortu');
        $this->forge->createTable('kot_sertifikat', true, $this->tableAttrs);
    }

    public function down(): void
    {
        $tables = [
            'kot_sertifikat',
            'kot_opsi_formulir',
            'kot_catatan_swamedikasi',
            'kot_catatan_tumbuh_kembang',
            'kot_riwayat_kuis',
            'kot_soal_kuis',
            'kot_progres_materi',
            'kot_modul_mingguan',
            'kot_profil_anak',
            'kot_profil_orang_tua',
            'kot_pengaturan',
        ];
        foreach ($tables as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
