<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeder data dummy realistis & idempoten (AMAN: tidak menghapus data eksisting).
 * - Memperbarui password Admin Padukuhan Pertama (admin@e-asfarm.com) -> AdminPadukuhan1!
 * - Melengkapi akun easfarmalmaata@gmail.com (aktif 1 tahun, KOT 100% + sertifikat, Monitoring berkala, Artikel Saya)
 * - Menambahkan 10 pasien dummy untuk Padukuhan Pertama dengan skenario lapangan beragam.
 */
class DummyDemoSeeder extends Seeder
{
    public function run()
    {
        $db      = $this->db;
        $padId   = 1;
        $adminId = 22;

        // Pastikan Padukuhan #1 & Admin #1 valid
        $pad = $db->table('padukuhan')->orderBy('id', 'ASC')->get(1)->getRowArray();
        if ($pad) {
            $padId = (int) $pad['id'];
        }
        $adminRow = $db->table('users')
            ->where('role', 'admin')
            ->where('padukuhan_id', $padId)
            ->orderBy('id', 'ASC')
            ->get(1)
            ->getRowArray();
        if ($adminRow) {
            $adminId = (int) $adminRow['id'];
            $db->table('users')->where('id', $adminId)->update([
                'password' => password_hash('AdminPadukuhan1!', PASSWORD_BCRYPT),
                'active'   => 1,
            ]);
        }

        // Ambil modul aktif Kelas Orang Tua (1..12)
        $modulList = $db->table('kot_modul_mingguan')
            ->where('dihapus_pada', null)
            ->where('status_konten', 'aktif')
            ->orderBy('nomor_minggu', 'ASC')
            ->get()
            ->getResultArray();

        // 1. Lengkapi Akun Pengguna easfarmalmaata@gmail.com (1 Tahun Aktif, KOT 100%, Monitoring, Artikel)
        $mainUser = $db->table('users')->where('email', 'easfarmalmaata@gmail.com')->get()->getRowArray();
        $oneYearAgo = date('Y-m-d H:i:s', strtotime('-1 year'));
        if (! $mainUser) {
            $db->table('users')->insert([
                'username'      => 'easfarmalmaata',
                'full_name'     => 'Putri Kamela',
                'email'         => 'easfarmalmaata@gmail.com',
                'phone_number'  => '082255663123',
                'gender'        => 'Perempuan',
                'birth_date'    => '1994-06-14',
                'address'       => 'Dusun Ngrame RT 03/RW 02, Padukuhan Pertama',
                'padukuhan_id'  => $padId,
                'role'          => 'pengguna',
                'auth_provider' => 'google',
                'active'        => 1,
                'created_at'    => $oneYearAgo,
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
            $mainUserId = (int) $db->insertID();
        } else {
            $mainUserId = (int) $mainUser['id'];
            $db->table('users')->where('id', $mainUserId)->update([
                'full_name'    => $mainUser['full_name'] ?: 'Putri Kamela',
                'phone_number' => $mainUser['phone_number'] ?: '082255663123',
                'gender'       => 'Perempuan',
                'birth_date'   => '1994-06-14',
                'address'      => 'Dusun Ngrame RT 03/RW 02, Padukuhan Pertama',
                'padukuhan_id' => $padId,
                'active'       => 1,
                'created_at'   => $oneYearAgo,
            ]);
        }

        // KOT 100% + Sertifikat + 6 Tumbuh Kembang + 3 Swamedikasi untuk Putri Kamela
        $this->seedKotForUser(
            $mainUserId,
            'Putri Kamela',
            '082255663123',
            'Dusun Ngrame RT 03/RW 02, Padukuhan Pertama',
            'Arka Pratama',
            date('Y-m-d', strtotime('-22 months')),
            'L',
            $modulList,
            count($modulList),
            true,
            6,
            3
        );

        // Monitoring Ibu Hamil (4 kunjungan 1 tahun terakhir) + Balita (6 kunjungan berkala)
        $this->seedIbuHamil($mainUserId, $adminId, 'Putri Kamela', 'Budi Santoso', 31, 33, '082255663123', 32, 4, false);
        $this->seedBalita($mainUserId, 'Arka Pratama', date('Y-m-d', strtotime('-22 months')), 'Putri Kamela', '082255663123', 6, false);

        // 3 Artikel Saya (Terbit, Menunggu, Ditolak)
        $this->seedArticle($mainUserId, $padId, 'Putri Kamela', 'Pengalaman Menjaga Gizi Balita Selama 1 Tahun di Posyandu', 'Kesehatan Anak', 'approved', $adminId);
        $this->seedArticle($mainUserId, $padId, 'Putri Kamela', 'Tips Memberikan Obat Sirup Anak dengan Sendok Takar yang Tepat', 'Edukasi Obat', 'pending', null);
        $this->seedArticle($mainUserId, $padId, 'Putri Kamela', 'Catatan Harian MPASI Homemade Minggu Pertama', 'Gizi Keluarga', 'rejected', null);

        // 2. 10 Pasien Dummy Padukuhan Pertama (Skenario Lapangan Beragam)
        $dummyPw = password_hash('PasienDummy2027!', PASSWORD_BCRYPT);
        $dummies = [
            ['email' => 'pasien.dummy01@easfarm.local', 'user' => 'siti_aminah',     'nama' => 'Siti Aminah',     'hp' => '085100000001', 'jk' => 'Perempuan', 'tgl' => '1993-04-12', 'mon' => 'hamil',      'visits' => 3, 'risk' => false, 'kot_weeks' => count($modulList), 'cert' => true,  'anak' => 'Nayla Putri',    'anak_bln' => 18, 'tkb' => 4, 'swam' => 2],
            ['email' => 'pasien.dummy02@easfarm.local', 'user' => 'rina_wulandari',  'nama' => 'Rina Wulandari',  'hp' => '085100000002', 'jk' => 'Perempuan', 'tgl' => '1996-08-21', 'mon' => 'hamil',      'visits' => 2, 'risk' => true,  'kot_weeks' => 6,                 'cert' => false, 'anak' => 'Rafi Akbar',     'anak_bln' => 14, 'tkb' => 2, 'swam' => 1],
            ['email' => 'pasien.dummy03@easfarm.local', 'user' => 'dewi_anggraini',  'nama' => 'Dewi Anggraini',  'hp' => '085100000003', 'jk' => 'Perempuan', 'tgl' => '1995-01-19', 'mon' => 'balita',     'visits' => 4, 'risk' => false, 'kot_weeks' => 8,                 'cert' => false, 'anak' => 'Kania Zahra',    'anak_bln' => 26, 'tkb' => 3, 'swam' => 1],
            ['email' => 'pasien.dummy04@easfarm.local', 'user' => 'nurul_hidayah',   'nama' => 'Nurul Hidayah',   'hp' => '085100000004', 'jk' => 'Perempuan', 'tgl' => '1997-11-03', 'mon' => 'balita',     'visits' => 2, 'risk' => true,  'kot_weeks' => 2,                 'cert' => false, 'anak' => 'Fathan Malik',   'anak_bln' => 11, 'tkb' => 1, 'swam' => 1],
            ['email' => 'pasien.dummy05@easfarm.local', 'user' => 'fitri_handayani', 'nama' => 'Fitri Handayani', 'hp' => '085100000005', 'jk' => 'Perempuan', 'tgl' => '1994-09-28', 'mon' => 'balita',     'visits' => 3, 'risk' => true,  'kot_weeks' => 0,                 'cert' => false, 'anak' => 'Alya Rahma',     'anak_bln' => 20, 'tkb' => 1, 'swam' => 0],
            ['email' => 'pasien.dummy06@easfarm.local', 'user' => 'tri_wahyuni',     'nama' => 'Tri Wahyuni',     'hp' => '085100000006', 'jk' => 'Perempuan', 'tgl' => '1998-03-15', 'mon' => 'hamil',      'visits' => 1, 'risk' => false, 'kot_weeks' => 0,                 'cert' => false, 'anak' => 'Bima Sakti',     'anak_bln' => 9,  'tkb' => 0, 'swam' => 0],
            ['email' => 'pasien.dummy07@easfarm.local', 'user' => 'ayu_lestari',     'nama' => 'Ayu Lestari',     'hp' => '085100000007', 'jk' => 'Perempuan', 'tgl' => '2010-05-10', 'mon' => 'remaja',     'visits' => 3, 'risk' => false, 'kot_weeks' => -1,                'cert' => false, 'anak' => null,             'anak_bln' => 0,  'tkb' => 0, 'swam' => 0],
            ['email' => 'pasien.dummy08@easfarm.local', 'user' => 'nadia_kartika',   'nama' => 'Nadia Kartika',   'hp' => '085100000008', 'jk' => 'Perempuan', 'tgl' => '2011-07-24', 'mon' => 'remaja',     'visits' => 2, 'risk' => true,  'kot_weeks' => -1,                'cert' => false, 'anak' => null,             'anak_bln' => 0,  'tkb' => 0, 'swam' => 0],
            ['email' => 'pasien.dummy09@easfarm.local', 'user' => 'lina_marlina',    'nama' => 'Lina Marlina',    'hp' => '085100000009', 'jk' => 'Perempuan', 'tgl' => '1992-12-08', 'mon' => 'both',       'visits' => 3, 'risk' => false, 'kot_weeks' => count($modulList), 'cert' => true,  'anak' => 'Dafa Maulana',   'anak_bln' => 30, 'tkb' => 4, 'swam' => 2],
            ['email' => 'pasien.dummy10@easfarm.local', 'user' => 'wulan_sari',      'nama' => 'Wulan Sari',      'hp' => '085100000010', 'jk' => 'Perempuan', 'tgl' => '2012-02-18', 'mon' => 'remaja',     'visits' => 1, 'risk' => false, 'kot_weeks' => -1,                'cert' => false, 'anak' => null,             'anak_bln' => 0,  'tkb' => 0, 'swam' => 0],
        ];

        foreach ($dummies as $idx => $d) {
            $existing = $db->table('users')->where('email', $d['email'])->get()->getRowArray();
            if (! $existing) {
                $db->table('users')->insert([
                    'username'      => $d['user'],
                    'full_name'     => $d['nama'],
                    'email'         => $d['email'],
                    'password'      => $dummyPw,
                    'phone_number'  => $d['hp'],
                    'gender'        => $d['jk'],
                    'birth_date'    => $d['tgl'],
                    'address'       => 'RT 0' . (($idx % 5) + 1) . '/RW 01, Padukuhan Pertama',
                    'padukuhan_id'  => $padId,
                    'role'          => 'pengguna',
                    'auth_provider' => 'manual',
                    'active'        => 1,
                    'created_at'    => date('Y-m-d H:i:s', strtotime('-' . (11 - $idx) . ' months')),
                    'updated_at'    => date('Y-m-d H:i:s'),
                ]);
                $uid = (int) $db->insertID();
            } else {
                $uid = (int) $existing['id'];
            }

            $addr = 'RT 0' . (($idx % 5) + 1) . '/RW 01, Padukuhan Pertama';
            if ($d['mon'] === 'hamil' || $d['mon'] === 'both') {
                $this->seedIbuHamil($uid, $adminId, $d['nama'], 'Bpk. ' . explode(' ', $d['nama'])[0], 29 + ($idx % 5), 31 + ($idx % 5), $d['hp'], 24 + $idx, $d['visits'], $d['risk']);
            }
            if ($d['mon'] === 'balita' || $d['mon'] === 'both') {
                $this->seedBalita($uid, $d['anak'], date('Y-m-d', strtotime('-' . $d['anak_bln'] . ' months')), $d['nama'], $d['hp'], $d['visits'], $d['risk']);
            }
            if ($d['mon'] === 'remaja') {
                $this->seedRemaja($uid, $adminId, $d['nama'], $d['tgl'], $d['hp'], $d['visits'], $d['risk']);
            }
            if ($d['kot_weeks'] >= 0 && $d['anak']) {
                $this->seedKotForUser(
                    $uid,
                    $d['nama'],
                    $d['hp'],
                    $addr,
                    $d['anak'],
                    date('Y-m-d', strtotime('-' . $d['anak_bln'] . ' months')),
                    ($idx % 2 === 0 ? 'P' : 'L'),
                    $modulList,
                    $d['kot_weeks'],
                    $d['cert'],
                    $d['tkb'],
                    $d['swam']
                );
            }
            if ($d['user'] === 'ayu_lestari') {
                $this->seedArticle($uid, $padId, $d['nama'], 'Pentingnya Sarapan Pagi dan Tablet Tambah Darah bagi Remaja', 'Kesehatan Remaja', 'pending', null);
            }
            if ($d['user'] === 'wulan_sari') {
                $this->seedArticle($uid, $padId, $d['nama'], 'Cara Sederhana Mencegah Anemia di Usia Sekolah', 'Kesehatan Remaja', 'approved', $adminId);
            }
        }
    }

    private function seedKotForUser(
        int $userId,
        string $namaOrtu,
        string $noWa,
        string $alamat,
        string $namaAnak,
        string $tglLahirAnak,
        string $jkAnak,
        array $modulList,
        int $lulusWeeks,
        bool $issueCert,
        int $tkbCount,
        int $swamCount
    ): void {
        $db   = $this->db;
        $ortu = $db->table('kot_profil_orang_tua')->where('user_id', $userId)->get()->getRowArray();
        if (! $ortu) {
            $db->table('kot_profil_orang_tua')->insert([
                'user_id'         => $userId,
                'nama_ortu'       => $namaOrtu,
                'no_wa'           => $noWa,
                'alamat_domisili' => $alamat,
                'status_aktif'    => 1,
                'dibuat_oleh'     => $userId,
                'dibuat_pada'     => date('Y-m-d H:i:s', strtotime('-9 months')),
                'diubah_pada'     => date('Y-m-d H:i:s'),
            ]);
            $ortuId = (int) $db->insertID();
        } else {
            $ortuId = (int) $ortu['id'];
            $db->table('kot_profil_orang_tua')->where('id', $ortuId)->update([
                'dihapus_pada' => null,
                'status_aktif' => 1,
            ]);
        }

        $anak = $db->table('kot_profil_anak')->where('orang_tua_id', $ortuId)->where('anak_utama', 1)->get()->getRowArray();
        if (! $anak) {
            $db->table('kot_profil_anak')->insert([
                'orang_tua_id'   => $ortuId,
                'nama_anak'      => $namaAnak,
                'tanggal_lahir'  => $tglLahirAnak,
                'jenis_kelamin'  => $jkAnak,
                'riwayat_alergi' => 'Tidak ada',
                'anak_utama'     => 1,
                'dibuat_pada'    => date('Y-m-d H:i:s', strtotime('-9 months')),
                'diubah_pada'    => date('Y-m-d H:i:s'),
            ]);
            $anakId = (int) $db->insertID();
        } else {
            $anakId = (int) $anak['id'];
        }

        // Progres materi & kuis mingguan
        $skorTotal = 0.0;
        $selesaiCount = 0;
        foreach ($modulList as $idx => $m) {
            $weekNum = $idx + 1;
            if ($weekNum > $lulusWeeks) {
                break;
            }
            $modulId = (int) $m['id'];
            $doneAt  = date('Y-m-d H:i:s', strtotime('-' . max(1, (14 - $weekNum) * 7) . ' days'));

            foreach (['artikel', 'poster', 'video'] as $jenis) {
                $existsProg = $db->table('kot_progres_materi')
                    ->where(['orang_tua_id' => $ortuId, 'modul_id' => $modulId, 'jenis_materi' => $jenis])
                    ->countAllResults();
                if ($existsProg === 0) {
                    $db->table('kot_progres_materi')->insert([
                        'orang_tua_id' => $ortuId,
                        'modul_id'     => $modulId,
                        'jenis_materi' => $jenis,
                        'dibuka_pada'  => $doneAt,
                        'selesai_pada' => $doneAt,
                    ]);
                }
            }

            $existsQuiz = $db->table('kot_riwayat_kuis')
                ->where(['orang_tua_id' => $ortuId, 'modul_id' => $modulId, 'lulus' => 1])
                ->countAllResults();
            $skor = 85 + (($weekNum * 3) % 16); // 85..100
            if ($existsQuiz === 0) {
                $db->table('kot_riwayat_kuis')->insert([
                    'orang_tua_id'         => $ortuId,
                    'modul_id'             => $modulId,
                    'percobaan_ke'         => 1,
                    'total_soal'           => 2,
                    'jumlah_benar'         => 2,
                    'skor_persen'          => $skor,
                    'batas_lulus_saat_itu' => 70,
                    'lulus'                => 1,
                    'detail_jawaban_json'  => json_encode(['seeded' => true]),
                    'dikerjakan_pada'      => $doneAt,
                ]);
            }
            $skorTotal += $skor;
            $selesaiCount++;
        }

        // Sertifikat bila lulus 100%
        if ($issueCert && $selesaiCount > 0) {
            $hasCert = $db->table('kot_sertifikat')->where('orang_tua_id', $ortuId)->countAllResults();
            if ($hasCert === 0) {
                $avg = round($skorTotal / $selesaiCount, 2);
                $db->table('kot_sertifikat')->insert([
                    'orang_tua_id'        => $ortuId,
                    'nomor_sertifikat'    => 'EASFARM-KOT-' . date('Y') . '-' . str_pad((string) $ortuId, 4, '0', STR_PAD_LEFT),
                    'kode_verifikasi'     => bin2hex(random_bytes(16)),
                    'total_modul_selesai' => $selesaiCount,
                    'rata_rata_skor'      => $avg,
                    'diterbitkan_pada'    => date('Y-m-d H:i:s', strtotime('-5 days')),
                ]);
            }
        }

        // Catatan Tumbuh Kembang bulanan
        for ($i = $tkbCount; $i >= 1; $i--) {
            $tglUkur = date('Y-m-d', strtotime("-{$i} months"));
            $bulan   = date('Y-m', strtotime($tglUkur));
            $exists  = $db->table('kot_catatan_tumbuh_kembang')->where(['anak_id' => $anakId, 'bulan_pencatatan' => $bulan])->countAllResults();
            if ($exists === 0) {
                $db->table('kot_catatan_tumbuh_kembang')->insert([
                    'anak_id'              => $anakId,
                    'periode_pencatatan'   => $i === $tkbCount ? 'Baseline' : 'Bulan ' . ($tkbCount - $i + 1),
                    'bulan_pencatatan'     => $bulan,
                    'tanggal_pengukuran'   => $tglUkur,
                    'usia_saat_ukur_bulan' => max(1, 22 - $i),
                    'berat_badan_kg'       => round(9.8 + (($tkbCount - $i) * 0.35), 2),
                    'tinggi_badan_cm'      => round(78.5 + (($tkbCount - $i) * 1.1), 1),
                    'lingkar_kepala_cm'    => round(45.2 + (($tkbCount - $i) * 0.2), 1),
                    'frekuensi_ispa'       => $i % 3 === 0 ? '1x' : 'Tidak pernah',
                    'kondisi_nafsu_makan'  => 'Baik',
                    'catatan_tambahan'     => 'Pemantauan rutin di Posyandu Padukuhan Pertama.',
                    'dibuat_pada'          => $tglUkur . ' 09:00:00',
                    'diubah_pada'          => $tglUkur . ' 09:00:00',
                ]);
            }
        }

        // Catatan Swamedikasi
        $existingSwam = $db->table('kot_catatan_swamedikasi')->where('anak_id', $anakId)->countAllResults();
        if ($existingSwam === 0 && $swamCount > 0) {
            for ($s = 1; $s <= $swamCount; $s++) {
                $tglSwam = date('Y-m-d', strtotime('-' . ($s * 45) . ' days'));
                $db->table('kot_catatan_swamedikasi')->insert([
                    'anak_id'                 => $anakId,
                    'jenis_pengisian'         => 'Evaluasi',
                    'tanggal_pencatatan'      => $tglSwam,
                    'keluhan_json'            => json_encode(['Demam', 'Pilek']),
                    'keluhan_lainnya'         => null,
                    'lama_keluhan_hari'       => 2,
                    'obat_kimia'              => 'Paracetamol sirup 120 mg/5 ml',
                    'alat_takar'              => 'Sendok takar/spuit obat',
                    'status_antibiotik'       => 'Tidak pakai',
                    'etnomedisin_json'        => json_encode(['Kompres air hangat']),
                    'etnomedisin_lainnya'     => null,
                    'herbal_json'             => json_encode(['Madu murni (usia >1 tahun)']),
                    'herbal_lainnya'          => null,
                    'cek_klik_json'           => json_encode(['Kemasan', 'Label', 'Izin Edar', 'Kedaluwarsa']),
                    'perawatan_non_obat_json' => json_encode(['Perbanyak cairan', 'Istirahat cukup']),
                    'target_apoteker_kode'    => 'klinis',
                    'wa_dikirim_pada'         => $tglSwam . ' 10:15:00',
                    'dibuat_pada'             => $tglSwam . ' 10:00:00',
                    'diubah_pada'             => $tglSwam . ' 10:15:00',
                ]);
            }
        }
    }

    private function seedIbuHamil(int $userId, int $adminId, string $namaIbu, string $namaSuami, int $usiaIbu, int $usiaSuami, string $hp, int $usiaHamil, int $visits, bool $isRisk): void
    {
        $db  = $this->db;
        $mon = $db->table('monitoring_ibu_hamil')->where('user_id', $userId)->get()->getRowArray();
        if (! $mon) {
            $db->table('monitoring_ibu_hamil')->insert([
                'user_id'    => $userId,
                'admin_id'   => $adminId,
                'category'   => 'ibu_hamil',
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s', strtotime('-8 months')),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $monId = (int) $db->insertID();
        } else {
            $monId = (int) $mon['id'];
        }

        if ($db->table('monitoring_identitas')->where('monitoring_id', $monId)->countAllResults() === 0) {
            $db->table('monitoring_identitas')->insert([
                'monitoring_id'              => $monId,
                'nama_ibu'                   => $namaIbu,
                'nama_suami'                 => $namaSuami,
                'usia_ibu'                   => $usiaIbu,
                'usia_suami'                 => $usiaSuami,
                'alamat'                     => 'Padukuhan Pertama',
                'nomor_telepon'              => $hp,
                'usia_kehamilan'             => $usiaHamil,
                'rencana_tanggal_persalinan' => date('Y-m-d', strtotime('+45 days')),
                'created_at'                 => date('Y-m-d H:i:s', strtotime('-8 months')),
            ]);
        }

        $existingK = $db->table('kunjungan')->where('monitoring_id', $monId)->countAllResults();
        if ($existingK === 0) {
            for ($k = 1; $k <= $visits; $k++) {
                $tgl = date('Y-m-d', strtotime('-' . (($visits - $k + 1) * 30) . ' days'));
                $db->table('kunjungan')->insert([
                    'monitoring_id'     => $monId,
                    'kunjungan_ke'      => $k,
                    'tanggal_kunjungan' => $tgl,
                    'catatan'           => $isRisk && $k === $visits ? 'Perlu pantau tekanan darah & rujukan bidan.' : 'Kondisi ibu dan janin terpantau baik.',
                    'created_at'        => $tgl . ' 09:00:00',
                ]);
                $kId = (int) $db->insertID();

                $db->table('kunjungan_antropometri')->insert([
                    'kunjungan_id'  => $kId,
                    'tekanan_darah' => ($isRisk && $k === $visits) ? '145/92' : '118/76',
                    'berat_badan'   => 56.5 + ($k * 1.2),
                    'tinggi_badan'  => 158.0,
                    'lila'          => ($isRisk && $k === $visits) ? 22.8 : 25.4,
                    'created_at'    => $tgl . ' 09:00:00',
                ]);
                $db->table('kunjungan_keluhan')->insert([
                    'kunjungan_id' => $kId,
                    'keluhan'      => json_encode(($isRisk && $k === $visits) ? ['Pusing', 'Lemas'] : ['Tidak ada keluhan']),
                    'created_at'   => $tgl . ' 09:00:00',
                ]);
                $db->table('kunjungan_suplementasi')->insert([
                    'kunjungan_id'     => $kId,
                    'nama_suplemen'    => 'Tablet Tambah Darah (TTD) & Asam Folat',
                    'status_pemberian' => 'Diberikan',
                    'jumlah_tablet'    => 30,
                    'frekuensi'        => '1x sehari',
                    'efek_samping'     => 'Tidak ada',
                    'created_at'       => $tgl . ' 09:00:00',
                ]);
            }
        }
    }

    private function seedBalita(int $userId, string $namaAnak, string $tglLahir, string $namaWali, string $hpWali, int $visits, bool $isRisk): void
    {
        $db  = $this->db;
        $mon = $db->table('monitoring_balita')->where('user_id', $userId)->get()->getRowArray();
        if (! $mon) {
            $db->table('monitoring_balita')->insert([
                'user_id'    => $userId,
                'kategori'   => 'balita',
                'created_at' => date('Y-m-d H:i:s', strtotime('-9 months')),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $monId = (int) $db->insertID();
        } else {
            $monId = (int) $mon['id'];
        }

        if ($db->table('monitoring_balita_identitas')->where('monitoring_balita_id', $monId)->countAllResults() === 0) {
            $db->table('monitoring_balita_identitas')->insert([
                'monitoring_balita_id' => $monId,
                'nama_anak'            => $namaAnak,
                'tanggal_lahir'        => $tglLahir,
                'nama_wali'            => $namaWali,
                'no_hp_wali'           => $hpWali,
                'created_at'           => date('Y-m-d H:i:s', strtotime('-9 months')),
                'updated_at'           => date('Y-m-d H:i:s'),
            ]);
        }

        $existingK = $db->table('kunjungan_balita')->where('monitoring_balita_id', $monId)->countAllResults();
        if ($existingK === 0) {
            for ($k = 1; $k <= $visits; $k++) {
                $tgl = date('Y-m-d', strtotime('-' . (($visits - $k + 1) * 30) . ' days'));
                $db->table('kunjungan_balita')->insert([
                    'monitoring_balita_id' => $monId,
                    'tanggal_kunjungan'    => $tgl,
                    'kunjungan_ke'         => $k,
                    'created_at'           => $tgl . ' 09:00:00',
                    'updated_at'           => $tgl . ' 09:00:00',
                ]);
                $kId = (int) $db->insertID();

                $db->table('kunjungan_balita_antropometri')->insert([
                    'kunjungan_balita_id' => $kId,
                    'berat_badan'         => ($isRisk && $k === $visits) ? 9.1 : round(10.2 + ($k * 0.35), 2),
                    'tinggi_badan'        => round(77.0 + ($k * 1.1), 1),
                    'lingkar_kepala'      => round(45.0 + ($k * 0.2), 1),
                    'created_at'          => $tgl . ' 09:00:00',
                    'updated_at'          => $tgl . ' 09:00:00',
                ]);
                $db->table('kunjungan_balita_gizi')->insert([
                    'kunjungan_balita_id' => $kId,
                    'vitamin_a'           => ($isRisk && $k === $visits) ? '0' : '1',
                    'obat_cacing'         => '1',
                    'pola_makan'          => 'Teratur 3x sehari + selingan bergizi',
                    'created_at'          => $tgl . ' 09:00:00',
                    'updated_at'          => $tgl . ' 09:00:00',
                ]);
                $db->table('kunjungan_balita_imunisasi')->insert([
                    'kunjungan_balita_id' => $kId,
                    'riwayat_alergi'      => 'Tidak ada',
                    'status_imunisasi'    => ($isRisk && $k === $visits) ? 'Belum lengkap' : 'Lengkap sesuai usia',
                    'created_at'          => $tgl . ' 09:00:00',
                    'updated_at'          => $tgl . ' 09:00:00',
                ]);
                $db->table('kunjungan_balita_keluhan')->insert([
                    'kunjungan_balita_id' => $kId,
                    'batuk'               => 0,
                    'pilek'               => ($isRisk && $k === $visits) ? 1 : 0,
                    'demam'               => ($isRisk && $k === $visits) ? 1 : 0,
                    'diare'               => 0,
                    'sembelit'            => 0,
                    'gtm'                 => 0,
                    'lainnya'             => null,
                    'created_at'          => $tgl . ' 09:00:00',
                    'updated_at'          => $tgl . ' 09:00:00',
                ]);
            }
        }
    }

    private function seedRemaja(int $userId, int $adminId, string $nama, string $tglLahir, string $hpWali, int $visits, bool $isRisk): void
    {
        $db  = $this->db;
        $mon = $db->table('monitoring_remaja')->where('user_id', $userId)->get()->getRowArray();
        if (! $mon) {
            $db->table('monitoring_remaja')->insert([
                'user_id'    => $userId,
                'admin_id'   => $adminId,
                'category'   => 'remaja',
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s', strtotime('-6 months')),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $monId = (int) $db->insertID();
        } else {
            $monId = (int) $mon['id'];
        }

        if ($db->table('monitoring_remaja_identitas')->where('monitoring_id', $monId)->countAllResults() === 0) {
            $db->table('monitoring_remaja_identitas')->insert([
                'monitoring_id' => $monId,
                'nama_lengkap'  => $nama,
                'nik'           => '340201' . str_pad((string) $userId, 10, '0', STR_PAD_LEFT),
                'tanggal_lahir' => $tglLahir,
                'jenis_kelamin' => 'P',
                'nama_wali'     => 'Ibu ' . explode(' ', $nama)[0],
                'no_hp_wali'    => $hpWali,
                'created_at'    => date('Y-m-d H:i:s', strtotime('-6 months')),
            ]);
        }

        $existingK = $db->table('kunjungan_remaja')->where('monitoring_id', $monId)->countAllResults();
        if ($existingK === 0) {
            for ($k = 1; $k <= $visits; $k++) {
                $tgl = date('Y-m-d', strtotime('-' . (($visits - $k + 1) * 35) . ' days'));
                $db->table('kunjungan_remaja')->insert([
                    'monitoring_id'     => $monId,
                    'kunjungan_ke'      => $k,
                    'tanggal_kunjungan' => $tgl,
                    'catatan'           => $isRisk ? 'Edukasi konsumsi TTD rutin & sarapan bergizi.' : 'Kondisi remaja sehat dan aktif.',
                    'created_at'        => $tgl . ' 09:00:00',
                    'updated_at'        => $tgl . ' 09:00:00',
                ]);
                $kId = (int) $db->insertID();

                $db->table('kunjungan_remaja_antropometri')->insert([
                    'kunjungan_id'  => $kId,
                    'berat_badan'   => 46.5 + $k,
                    'tinggi_badan'  => 155.0,
                    'lingkar_perut' => 68.0,
                    'tekanan_darah' => '112/74',
                    'created_at'    => $tgl . ' 09:00:00',
                ]);
                $db->table('kunjungan_remaja_anemia')->insert([
                    'kunjungan_id'  => $kId,
                    'gejala_anemia' => json_encode($isRisk ? ['Lemas', 'Pusing'] : ['Tidak ada']),
                    'created_at'    => $tgl . ' 09:00:00',
                ]);
                $db->table('kunjungan_remaja_suplementasi')->insert([
                    'kunjungan_id'      => $kId,
                    'dapat_ttd'         => 1,
                    'minum_ttd'         => $isRisk ? 0 : 1,
                    'kebiasaan_sarapan' => $isRisk ? 'Jarang' : 'Setiap hari',
                    'created_at'        => $tgl . ' 09:00:00',
                ]);
                $db->table('kunjungan_remaja_haid')->insert([
                    'kunjungan_id'     => $kId,
                    'sudah_menstruasi' => 'ya',
                    'keteraturan_haid' => 'Teratur',
                    'nyeri_haid'       => 'Ringan',
                    'created_at'       => $tgl . ' 09:00:00',
                ]);
            }
        }
    }

    private function seedArticle(int $authorId, int $padId, string $authorName, string $title, string $category, string $status, ?int $approvedBy): void
    {
        $db   = $this->db;
        $slug = url_title($title, '-', true);
        if ($db->table('articles')->where('slug', $slug)->countAllResults() > 0) {
            return;
        }
        $db->table('articles')->insert([
            'title'            => $title,
            'slug'             => $slug,
            'seo_title'        => $title,
            'meta_description' => $title,
            'content'          => '<p>' . esc($title) . '. Catatan pendampingan kesehatan keluarga bersama kader Padukuhan Pertama dan apoteker E-Asfarm untuk membantu orang tua memantau tumbuh kembang serta pemakaian obat secara aman di rumah.</p>',
            'category'         => $category,
            'image'            => 'default-article.jpg',
            'author_id'        => $authorId,
            'padukuhan_id'     => $padId,
            'author_name'      => $authorName,
            'status'           => $status,
            'views'            => $status === 'approved' ? 42 : 0,
            'approved_by'      => $approvedBy,
            'approved_at'      => $status === 'approved' ? date('Y-m-d H:i:s', strtotime('-15 days')) : null,
            'created_at'       => date('Y-m-d H:i:s', strtotime('-20 days')),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);
    }
}
