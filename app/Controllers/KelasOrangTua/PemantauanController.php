<?php

namespace App\Controllers\KelasOrangTua;

use App\Controllers\BaseController;
use App\Models\KelasOrangTua\CatatanSwamedikasiModel;
use App\Models\KelasOrangTua\CatatanTumbuhKembangModel;
use App\Models\KelasOrangTua\ModulMingguanModel;
use App\Models\KelasOrangTua\ProfilAnakModel;
use App\Models\KelasOrangTua\ProfilOrangTuaModel;
use App\Models\KelasOrangTua\RiwayatKuisModel;
use App\Services\KelasOrangTua\EksporKelasService;
use App\Services\KelasOrangTua\SertifikatService;
use App\Services\KelasOrangTua\WhatsappService;

class PemantauanController extends BaseController
{
    public function simpanTumbuhKembang()
    {
        $ortu = $this->getProfilAktif();
        if (! $ortu) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Profil peserta tidak ditemukan.']);
        }

        $anakId = (int) $this->request->getPost('anak_id');
        $anak   = (new ProfilAnakModel())
            ->where(['id' => $anakId, 'orang_tua_id' => (int) $ortu['id']])
            ->first();

        if (! $anak) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Data anak tidak valid.']);
        }

        $rules = [
            'periode_pencatatan'  => 'required|max_length[60]',
            'tanggal_pengukuran'  => 'required|valid_date[Y-m-d]',
            'berat_badan_kg'      => 'required|numeric|greater_than_equal_to[1.5]|less_than_equal_to[40]',
            'tinggi_badan_cm'     => 'required|numeric|greater_than_equal_to[40]|less_than_equal_to[150]',
            'lingkar_kepala_cm'   => 'permit_empty|numeric|greater_than_equal_to[25]|less_than_equal_to[65]',
            'frekuensi_ispa'      => 'required|max_length[60]',
            'kondisi_nafsu_makan' => 'required|max_length[80]',
            'catatan_tambahan'    => 'permit_empty|max_length[500]',
        ];

        $messages = [
            'tanggal_pengukuran' => [
                'required'   => 'Tanggal pengukuran wajib diisi.',
                'valid_date' => 'Format tanggal pengukuran tidak valid.',
            ],
            'berat_badan_kg' => [
                'required'              => 'Berat badan anak wajib diisi.',
                'numeric'               => 'Berat badan harus berupa angka (contoh: 11.4).',
                'greater_than_equal_to' => 'Berat badan minimal 1,5 kg.',
                'less_than_equal_to'    => 'Berat badan maksimal 40 kg.',
            ],
            'tinggi_badan_cm' => [
                'required'              => 'Tinggi/panjang badan anak wajib diisi.',
                'numeric'               => 'Tinggi badan harus berupa angka (contoh: 84.5).',
                'greater_than_equal_to' => 'Tinggi badan minimal 40 cm.',
                'less_than_equal_to'    => 'Tinggi badan maksimal 150 cm.',
            ],
            'lingkar_kepala_cm' => [
                'numeric'               => 'Lingkar kepala harus berupa angka.',
                'greater_than_equal_to' => 'Lingkar kepala minimal 25 cm.',
                'less_than_equal_to'    => 'Lingkar kepala maksimal 65 cm.',
            ],
            'catatan_tambahan' => [
                'max_length' => 'Catatan tambahan maksimal 500 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            $errors = $this->validator->getErrors();
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'pesan'  => implode(' ', array_values($errors)),
                'errors' => $errors,
            ]);
        }

        $tglUkur  = (string) $this->request->getPost('tanggal_pengukuran');
        $tglLahir = (string) $anak['tanggal_lahir'];

        if ($tglUkur < $tglLahir) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'pesan'  => 'Tanggal pengukuran tidak boleh lebih awal dari tanggal lahir anak (' . $tglLahir . ').',
            ]);
        }
        if ($tglUkur > date('Y-m-d')) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'pesan'  => 'Tanggal pengukuran tidak boleh melebihi tanggal hari ini.',
            ]);
        }

        $bulanKey  = substr($tglUkur, 0, 7);
        $usiaBulan = ProfilAnakModel::hitungUsiaBulan($tglLahir, $tglUkur);

        $model    = new CatatanTumbuhKembangModel();
        $sudahAda = $model->where(['anak_id' => $anakId, 'bulan_pencatatan' => $bulanKey])->first();

        $lkRaw   = trim((string) $this->request->getPost('lingkar_kepala_cm'));
        $payload = [
            'anak_id'              => $anakId,
            'periode_pencatatan'   => trim((string) $this->request->getPost('periode_pencatatan')),
            'bulan_pencatatan'     => $bulanKey,
            'tanggal_pengukuran'   => $tglUkur,
            'usia_saat_ukur_bulan' => min(255, max(0, $usiaBulan)),
            'berat_badan_kg'       => (float) $this->request->getPost('berat_badan_kg'),
            'tinggi_badan_cm'      => (float) $this->request->getPost('tinggi_badan_cm'),
            'lingkar_kepala_cm'    => $lkRaw !== '' ? (float) $lkRaw : null,
            'frekuensi_ispa'       => trim((string) $this->request->getPost('frekuensi_ispa')),
            'kondisi_nafsu_makan'  => trim((string) $this->request->getPost('kondisi_nafsu_makan')),
            'catatan_tambahan'     => trim(strip_tags((string) $this->request->getPost('catatan_tambahan'))),
        ];

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $db->query('SELECT id FROM kot_profil_anak WHERE id = ? FOR UPDATE', [$anakId]);
            $sudahAda = $model->where(['anak_id' => $anakId, 'bulan_pencatatan' => $bulanKey])->first();

            if ($sudahAda) {
                $model->update($sudahAda['id'], $payload);
                $recordId = (int) $sudahAda['id'];
                $pesan    = "Catatan tumbuh kembang bulan {$bulanKey} berhasil diperbarui (aturan 1x/bulan).";
            } else {
                $recordId = (int) $model->insert($payload, true);
                $pesan    = "Catatan tumbuh kembang bulan {$bulanKey} berhasil disimpan.";
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            $fallback = $model->where(['anak_id' => $anakId, 'bulan_pencatatan' => $bulanKey])->first();
            if ($fallback) {
                $model->update($fallback['id'], $payload);
                $recordId = (int) $fallback['id'];
                $pesan    = "Catatan tumbuh kembang bulan {$bulanKey} berhasil diperbarui (aturan 1x/bulan).";
            } else {
                log_message('error', 'simpanTumbuhKembang error: ' . $e->getMessage());
                return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'pesan' => 'Gagal menyimpan catatan tumbuh kembang. Silakan coba lagi.']);
            }
        }

        return $this->response->setJSON([
            'status' => 'sukses',
            'pesan'  => $pesan,
            'data'   => $model->find($recordId),
        ]);
    }

    public function simpanSwamedikasi()
    {
        $ortu = $this->getProfilAktif();
        if (! $ortu) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Profil peserta tidak ditemukan.']);
        }

        $anakId = (int) $this->request->getPost('anak_id');
        $anak   = (new ProfilAnakModel())
            ->where(['id' => $anakId, 'orang_tua_id' => (int) $ortu['id']])
            ->first();

        if (! $anak) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Data anak tidak valid.']);
        }

        $rules = [
            'jenis_pengisian'     => 'required|in_list[Pengisian Awal,Pengisian Awal (Baseline),Pemantauan Bulanan,Saat Anak Sakit]',
            'tanggal_pencatatan'  => 'required|valid_date[Y-m-d]',
            'lama_keluhan_hari'   => 'required|is_natural|less_than_equal_to[60]',
            'obat_kimia'          => 'required|min_length[2]|max_length[500]',
            'alat_takar'          => 'required|max_length[100]',
            'status_antibiotik'   => 'required|max_length[100]',
            'target_apoteker'     => 'required|in_list[klinis,etnomedisin]',
            'keluhan_lainnya'     => 'permit_empty|max_length[250]',
            'etnomedisin_lainnya' => 'permit_empty|max_length[250]',
            'herbal_lainnya'      => 'permit_empty|max_length[250]',
        ];

        $messages = [
            'tanggal_pencatatan' => [
                'required'   => 'Tanggal pencatatan wajib diisi.',
                'valid_date' => 'Format tanggal pencatatan tidak valid.',
            ],
            'lama_keluhan_hari' => [
                'required'           => 'Lama keluhan wajib diisi.',
                'is_natural'         => 'Lama keluhan harus berupa angka bulat (minimal 0 hari).',
                'less_than_equal_to' => 'Lama keluhan maksimal 60 hari.',
            ],
            'obat_kimia' => [
                'required'   => 'Kolom obat dari apotek/dokter wajib diisi (tulis "Tidak ada" jika tidak menggunakan obat).',
                'min_length' => 'Isian obat terlalu singkat (minimal 2 karakter).',
                'max_length' => 'Isian obat maksimal 500 karakter.',
            ],
            'keluhan_lainnya'     => ['max_length' => 'Keluhan lainnya maksimal 250 karakter.'],
            'etnomedisin_lainnya' => ['max_length' => 'Perawatan tradisional lainnya maksimal 250 karakter.'],
            'herbal_lainnya'      => ['max_length' => 'Herbal lainnya maksimal 250 karakter.'],
        ];

        if (! $this->validate($rules, $messages)) {
            $errors = $this->validator->getErrors();
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'pesan'  => implode(' ', array_values($errors)),
                'errors' => $errors,
            ]);
        }

        $tglCatat = (string) $this->request->getPost('tanggal_pencatatan');
        $tglLahir = (string) $anak['tanggal_lahir'];
        if ($tglCatat < $tglLahir) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'pesan'  => 'Tanggal pencatatan tidak boleh lebih awal dari tanggal lahir anak (' . $tglLahir . ').',
            ]);
        }
        if ($tglCatat > date('Y-m-d')) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'pesan'  => 'Tanggal pencatatan tidak boleh melebihi tanggal hari ini.',
            ]);
        }

        $jenisPengisian = (string) $this->request->getPost('jenis_pengisian');
        $lamaHari       = (int) $this->request->getPost('lama_keluhan_hari');
        if ($jenisPengisian === 'Saat Anak Sakit' && $lamaHari < 1) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'pesan'  => 'Untuk laporan Saat Anak Sakit, lama keluhan minimal 1 hari.',
            ]);
        }

        $keluhan        = $this->cleanArrayInput($this->request->getPost('keluhan'));
        $keluhanLainnya = trim(strip_tags((string) $this->request->getPost('keluhan_lainnya')));
        if (empty($keluhan) && $keluhanLainnya === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'pesan'  => 'Pilih minimal 1 keluhan anak atau isi kolom keluhan lainnya.',
            ]);
        }

        $etnomedisin        = $this->cleanArrayInput($this->request->getPost('etnomedisin'));
        $etnomedisinLainnya = trim(strip_tags((string) $this->request->getPost('etnomedisin_lainnya')));
        $herbal             = $this->cleanArrayInput($this->request->getPost('herbal'));
        $herbalLainnya      = trim(strip_tags((string) $this->request->getPost('herbal_lainnya')));
        $cekKlik            = $this->cleanArrayInput($this->request->getPost('cek_klik'));
        $nonObat            = $this->cleanArrayInput($this->request->getPost('perawatan_non_obat'));

        $kirimWa     = $this->request->getPost('kirim_wa') === '1';
        $now         = date('Y-m-d H:i:s');
        $lamaHari    = (int) $this->request->getPost('lama_keluhan_hari');
        $statusAb    = trim((string) $this->request->getPost('status_antibiotik'));
        $tglCatat    = (string) $this->request->getPost('tanggal_pencatatan');
        $usiaBulan   = ProfilAnakModel::hitungUsiaBulan($anak['tanggal_lahir'], $tglCatat);

        $model   = new CatatanSwamedikasiModel();
        $payload = [
            'anak_id'                 => $anakId,
            'jenis_pengisian'         => (string) $this->request->getPost('jenis_pengisian'),
            'tanggal_pencatatan'      => $tglCatat,
            'keluhan_json'            => json_encode($keluhan, JSON_UNESCAPED_UNICODE),
            'keluhan_lainnya'         => $keluhanLainnya !== '' ? $keluhanLainnya : null,
            'lama_keluhan_hari'       => $lamaHari,
            'obat_kimia'              => trim(strip_tags((string) $this->request->getPost('obat_kimia'))),
            'alat_takar'              => trim((string) $this->request->getPost('alat_takar')),
            'status_antibiotik'       => $statusAb,
            'etnomedisin_json'        => json_encode($etnomedisin, JSON_UNESCAPED_UNICODE),
            'etnomedisin_lainnya'     => $etnomedisinLainnya !== '' ? $etnomedisinLainnya : null,
            'herbal_json'             => json_encode($herbal, JSON_UNESCAPED_UNICODE),
            'herbal_lainnya'          => $herbalLainnya !== '' ? $herbalLainnya : null,
            'cek_klik_json'           => json_encode($cekKlik, JSON_UNESCAPED_UNICODE),
            'perawatan_non_obat_json' => json_encode($nonObat, JSON_UNESCAPED_UNICODE),
            'target_apoteker_kode'    => (string) $this->request->getPost('target_apoteker'),
            'wa_dikirim_pada'         => $kirimWa ? $now : null,
        ];

        // Anti-double-submit (idempotency 10 detik untuk payload identik)
        $recentDup = $model
            ->where('anak_id', $anakId)
            ->where('tanggal_pencatatan', $tglCatat)
            ->where('obat_kimia', $payload['obat_kimia'])
            ->where('keluhan_json', $payload['keluhan_json'])
            ->where('dibuat_pada >=', date('Y-m-d H:i:s', time() - 10))
            ->orderBy('id', 'DESC')
            ->first();

        if ($recentDup) {
            $id      = (int) $recentDup['id'];
            $catatan = $recentDup;
        } else {
            $id      = (int) $model->insert($payload, true);
            $catatan = $model->find($id);
        }

        // Peringatan edukatif berbasis kondisi klinis (cek kode_opsi + kata kunci agar tahan perubahan label)
        $peringatan   = [];
        $opsiModel    = new \App\Models\KelasOrangTua\OpsiFormulirModel();
        $abOpt        = $opsiModel->where(['grup_opsi' => 'antibiotik', 'label_opsi' => $statusAb])->first();
        $isTanpaResep = (stripos($statusAb, 'tanpa resep') !== false)
            || ($abOpt && stripos((string) ($abOpt['kode_opsi'] ?? ''), 'tanpa_resep') !== false);

        if ($lamaHari >= 7) {
            $peringatan[] = 'Keluhan sudah berlangsung ' . $lamaHari . ' hari. Segera periksakan anak ke Puskesmas/dokter jika gejala belum membaik atau muncul napas cepat/lemas.';
        }
        if ($isTanpaResep) {
            $peringatan[] = 'Pemberian antibiotik tanpa resep dokter berisiko memicu resistensi bakteri. Konsultasikan segera dengan Apoteker atau dokter.';
        }
        if ($usiaBulan < 12) {
            $herbalGabung = implode(' ', $herbal) . ' ' . $herbalLainnya;
            $hasMaduCode  = false;
            if (! empty($herbal)) {
                $matchedHerbal = $opsiModel->where('grup_opsi', 'herbal')->whereIn('label_opsi', $herbal)->findAll();
                foreach ($matchedHerbal as $mh) {
                    if (stripos((string) ($mh['kode_opsi'] ?? ''), 'madu') !== false) {
                        $hasMaduCode = true;
                        break;
                    }
                }
            }
            if ($hasMaduCode || stripos($herbalGabung, 'madu') !== false) {
                $peringatan[] = 'Perhatian: Usia anak di bawah 12 bulan. Madu tidak dianjurkan untuk bayi < 1 tahun karena risiko botulisme.';
            }
        }

        $waInfo = null;
        if ($kirimWa) {
            $waInfo = (new WhatsappService())->buatTautanKonsultasi($ortu, $anak, $catatan);
        }

        return $this->response->setJSON([
            'status'     => 'sukses',
            'pesan'      => $kirimWa ? 'Catatan tersimpan. Membuka WhatsApp Apoteker E-Asfarm...' : 'Catatan swamedikasi & etnomedisin berhasil disimpan.',
            'data'       => $catatan,
            'peringatan' => $peringatan,
            'wa'         => $waInfo,
        ]);
    }

    public function buatTautanWa(int $catatanId)
    {
        $ortu = $this->getProfilAktif();
        if (! $ortu) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Profil peserta tidak ditemukan.']);
        }

        $model   = new CatatanSwamedikasiModel();
        $catatan = $model->find($catatanId);
        if (! $catatan) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'pesan' => 'Catatan tidak ditemukan.']);
        }

        $anak = (new ProfilAnakModel())
            ->where(['id' => (int) $catatan['anak_id'], 'orang_tua_id' => (int) $ortu['id']])
            ->first();

        if (! $anak) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Akses ditolak.']);
        }

        $now = date('Y-m-d H:i:s');
        $model->update($catatanId, ['wa_dikirim_pada' => $now]);
        $catatan['wa_dikirim_pada'] = $now;

        $waInfo = (new WhatsappService())->buatTautanKonsultasi($ortu, $anak, $catatan);

        return $this->response->setJSON([
            'status' => 'sukses',
            'wa'     => $waInfo,
        ]);
    }

    public function ekspor(string $jenis)
    {
        $ortu = $this->getProfilAktif();
        $anak = $ortu ? (new ProfilAnakModel())->getAnakUtama((int) $ortu['id']) : null;

        if (! $ortu || ! $anak) {
            return redirect()->to('/pengguna/kelas-orang-tua')->with('error', 'Data peserta belum lengkap.');
        }

        $eksporService = new EksporKelasService();

        if ($jenis === 'kuis') {
            $moduls   = (new ModulMingguanModel())->where('status_konten', 'aktif')->orderBy('nomor_minggu', 'ASC')->findAll();
            $riwayats = (new RiwayatKuisModel())->where('orang_tua_id', (int) $ortu['id'])->orderBy('dikerjakan_pada', 'DESC')->findAll();

            $bestByModul = [];
            foreach ($riwayats as $r) {
                $mid = (int) $r['modul_id'];
                if (! isset($bestByModul[$mid]) || (float) $r['skor_persen'] > (float) $bestByModul[$mid]['skor_persen']) {
                    $bestByModul[$mid] = $r;
                }
            }

            $rows = [];
            foreach ($moduls as $m) {
                $r      = $bestByModul[(int) $m['id']] ?? null;
                $rows[] = [
                    'Minggu ' . $m['nomor_minggu'],
                    $m['nama_tahap'],
                    $m['judul_artikel'],
                    $r ? $r['skor_persen'] . '%' : '-',
                    $r ? ((int) $r['lulus'] === 1 ? 'Lulus' : 'Belum Lulus') : 'Belum Dikerjakan',
                    $r ? $r['dikerjakan_pada'] : '-',
                ];
            }

            $csv = $eksporService->buildCsv(['Minggu', 'Tahap', 'Topik', 'Skor Terbaik', 'Status', 'Tanggal'], $rows);
            return $this->response
                ->setHeader('Content-Type', 'text/csv; charset=utf-8')
                ->setHeader('Content-Disposition', 'attachment; filename="Rekap_Mini_Quiz_' . date('Ymd') . '.csv"')
                ->setBody($csv);
        }

        if ($jenis === 'anak') {
            $tkbList = (new CatatanTumbuhKembangModel())
                ->where('anak_id', (int) $anak['id'])
                ->orderBy('tanggal_pengukuran', 'DESC')
                ->findAll();
            $swList = (new CatatanSwamedikasiModel())
                ->where('anak_id', (int) $anak['id'])
                ->orderBy('tanggal_pencatatan', 'DESC')
                ->findAll();

            $padukuhanNama = $this->resolvePadukuhanNama((int) ($ortu['user_id'] ?? 0));
            $usiaSekarang  = ProfilAnakModel::hitungUsiaBulan((string) $anak['tanggal_lahir']);

            $rows = [];
            $rows[] = ['Nama Orang Tua', $ortu['nama_ortu'], 'No. WhatsApp', $ortu['no_wa']];
            $rows[] = ['Nama Anak', $anak['nama_anak'] . ' (' . $anak['jenis_kelamin'] . ')', 'Tanggal Lahir / Usia', date('d/m/Y', strtotime((string) $anak['tanggal_lahir'])) . ' (' . $usiaSekarang . ' bulan)'];
            $rows[] = ['Padukuhan', $padukuhanNama ?: '-', 'Riwayat Alergi', $anak['riwayat_alergi'] ?: 'Tidak ada'];
            $rows[] = [];
            $rows[] = ['=== BAGIAN 1: CATATAN TUMBUH KEMBANG BULANAN ==='];
            $rows[] = ['Periode', 'Bulan', 'Tanggal Ukur', 'Usia (Bln)', 'BB (kg)', 'TB (cm)', 'LK (cm)', 'Frekuensi Batuk Pilek', 'Nafsu Makan', 'Catatan Tambahan'];

            if (empty($tkbList)) {
                $rows[] = ['Belum ada catatan tumbuh kembang.'];
            } else {
                foreach ($tkbList as $t) {
                    $rows[] = [
                        $t['periode_pencatatan'],
                        $t['bulan_pencatatan'],
                        date('d/m/Y', strtotime((string) $t['tanggal_pengukuran'])),
                        $t['usia_saat_ukur_bulan'],
                        $t['berat_badan_kg'],
                        $t['tinggi_badan_cm'],
                        $t['lingkar_kepala_cm'] ?? '-',
                        $t['frekuensi_ispa'],
                        $t['kondisi_nafsu_makan'],
                        $t['catatan_tambahan'] ?? '-',
                    ];
                }
            }

            $rows[] = [];
            $rows[] = ['=== BAGIAN 2: CATATAN OBAT, HERBAL & KONSULTASI ==='];
            $rows[] = ['Tanggal', 'Jenis Pengisian', 'Keluhan', 'Lama (Hari)', 'Obat Apotek/Dokter', 'Alat Takar', 'Antibiotik', 'Perawatan Tradisional', 'Herbal Diminum', 'Cek KLIK & Non-Obat', 'Status WA'];

            if (empty($swList)) {
                $rows[] = ['Belum ada catatan obat & herbal.'];
            } else {
                foreach ($swList as $s) {
                    $kel = json_decode((string) $s['keluhan_json'], true) ?: [];
                    if (! empty($s['keluhan_lainnya'])) {
                        $kel[] = $s['keluhan_lainnya'];
                    }
                    $etn = json_decode((string) $s['etnomedisin_json'], true) ?: [];
                    if (! empty($s['etnomedisin_lainnya'])) {
                        $etn[] = $s['etnomedisin_lainnya'];
                    }
                    $hrb = json_decode((string) $s['herbal_json'], true) ?: [];
                    if (! empty($s['herbal_lainnya'])) {
                        $hrb[] = $s['herbal_lainnya'];
                    }
                    $klik = json_decode((string) ($s['cek_klik_json'] ?? '[]'), true) ?: [];
                    $non  = json_decode((string) ($s['perawatan_non_obat_json'] ?? '[]'), true) ?: [];
                    $cekGabung = array_filter([
                        ! empty($klik) ? 'Cek KLIK: ' . implode(', ', $klik) : '',
                        ! empty($non) ? 'Non-Obat: ' . implode(', ', $non) : '',
                    ]);

                    $rows[] = [
                        date('d/m/Y', strtotime((string) $s['tanggal_pencatatan'])),
                        $s['jenis_pengisian'],
                        implode(', ', $kel) ?: '-',
                        (int) $s['lama_keluhan_hari'],
                        $s['obat_kimia'],
                        $s['alat_takar'],
                        $s['status_antibiotik'],
                        implode(', ', $etn) ?: '-',
                        implode(', ', $hrb) ?: '-',
                        implode(' | ', $cekGabung) ?: '-',
                        ! empty($s['wa_dikirim_pada']) ? 'Terkirim (' . date('d/m/Y H:i', strtotime((string) $s['wa_dikirim_pada'])) . ')' : 'Belum',
                    ];
                }
            }

            $csv = $eksporService->buildCsv(['LAPORAN PANTAU ANAK & OBAT — E-ASFARM', 'Dicetak: ' . date('d/m/Y H:i') . ' WIB'], $rows);
            $safeAnak = preg_replace('/[^A-Za-z0-9]+/', '_', (string) $anak['nama_anak']) ?: 'Anak';
            return $this->response
                ->setHeader('Content-Type', 'text/csv; charset=utf-8')
                ->setHeader('Content-Disposition', 'attachment; filename="Pantau_Anak_' . trim($safeAnak, '_') . '_' . date('Ymd') . '.csv"')
                ->setBody($csv);
        }

        if ($jenis === 'kartu-kontrol') {
            $tkbList = (new CatatanTumbuhKembangModel())
                ->where('anak_id', (int) $anak['id'])
                ->orderBy('tanggal_pengukuran', 'DESC')
                ->findAll();
            $swList = (new CatatanSwamedikasiModel())
                ->where('anak_id', (int) $anak['id'])
                ->orderBy('tanggal_pencatatan', 'DESC')
                ->findAll();

            $padukuhanNama = $this->resolvePadukuhanNama((int) ($ortu['user_id'] ?? 0));
            $usiaSekarang  = ProfilAnakModel::hitungUsiaBulan((string) $anak['tanggal_lahir']);

            $pdf = (new SertifikatService())->renderKartuKontrolPdf($ortu, $anak, $tkbList, $swList, $padukuhanNama, $usiaSekarang);
            $safeAnak = preg_replace('/[^A-Za-z0-9]+/', '_', (string) $anak['nama_anak']) ?: 'Anak';
            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'attachment; filename="Kartu_Kontrol_' . trim($safeAnak, '_') . '_' . date('Ymd') . '.pdf"')
                ->setBody($pdf);
        }

        return redirect()->to('/pengguna/kelas-orang-tua')->with('error', 'Format ekspor tidak dikenali.');
    }

    private function getProfilAktif(): ?array
    {
        $userId = (int) session()->get('user_id');
        if ($userId <= 0) {
            return null;
        }
        return (new ProfilOrangTuaModel())->where('user_id', $userId)->first();
    }

    private function resolvePadukuhanNama(int $userId): ?string
    {
        if ($userId <= 0) {
            return null;
        }
        $user = (new \App\Models\UserModel())->select('padukuhan_id')->find($userId);
        if (! $user || empty($user['padukuhan_id'])) {
            return null;
        }
        $pad = (new \App\Models\PadukuhanModel())->find((int) $user['padukuhan_id']);
        return $pad['nama_padukuhan'] ?? null;
    }

    private function cleanArrayInput(mixed $input): array
    {
        if (! is_array($input)) {
            return [];
        }
        $clean = [];
        foreach ($input as $item) {
            $val = trim(strip_tags((string) $item));
            if ($val !== '') {
                $clean[] = $val;
            }
        }
        return array_values(array_unique($clean));
    }
}
