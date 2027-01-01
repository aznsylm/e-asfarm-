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
            'berat_badan_kg'      => 'required|decimal|greater_than_equal_to[2]|less_than_equal_to[40]',
            'tinggi_badan_cm'     => 'required|decimal|greater_than_equal_to[40]|less_than_equal_to[150]',
            'lingkar_kepala_cm'   => 'permit_empty|decimal|greater_than_equal_to[25]|less_than_equal_to[65]',
            'frekuensi_ispa'      => 'required|max_length[60]',
            'kondisi_nafsu_makan' => 'required|max_length[80]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'pesan'  => 'Mohon periksa kembali data input tumbuh kembang.',
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $tglUkur  = (string) $this->request->getPost('tanggal_pengukuran');
        $tglLahir = (string) $anak['tanggal_lahir'];

        // Perbaikan Bug PRD #2: tolak tanggal pengukuran lebih awal dari tanggal lahir anak
        if ($tglUkur < $tglLahir) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'pesan'  => 'Tanggal pengukuran tidak boleh lebih awal dari tanggal lahir anak (' . $tglLahir . ').',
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

        if ($sudahAda) {
            $model->update($sudahAda['id'], $payload);
            $recordId = (int) $sudahAda['id'];
            $pesan    = "Catatan tumbuh kembang bulan {$bulanKey} berhasil diperbarui (aturan 1x/bulan).";
        } else {
            $recordId = (int) $model->insert($payload, true);
            $pesan    = "Catatan tumbuh kembang bulan {$bulanKey} berhasil disimpan.";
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
            'jenis_pengisian'    => 'required|in_list[Pengisian Awal (Baseline),Pemantauan Bulanan,Saat Anak Sakit]',
            'tanggal_pencatatan' => 'required|valid_date[Y-m-d]',
            'lama_keluhan_hari'  => 'required|is_natural|less_than_equal_to[365]',
            'obat_kimia'         => 'required|max_length[1000]',
            'alat_takar'         => 'required|max_length[100]',
            'status_antibiotik'  => 'required|max_length[100]',
            'target_apoteker'    => 'required|in_list[klinis,etnomedisin]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'pesan'  => 'Mohon lengkapi seluruh kolom wajib pada formulir swamedikasi.',
                'errors' => $this->validator->getErrors(),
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

        $id      = (int) $model->insert($payload, true);
        $catatan = $model->find($id);

        // Peringatan edukatif berbasis kondisi klinis
        $peringatan = [];
        if ($lamaHari >= 7) {
            $peringatan[] = 'Keluhan sudah berlangsung ' . $lamaHari . ' hari. Segera periksakan anak ke Puskesmas/dokter jika gejala belum membaik atau muncul napas cepat/lemas.';
        }
        if (stripos($statusAb, 'tanpa resep') !== false) {
            $peringatan[] = 'Pemberian antibiotik tanpa resep dokter berisiko memicu resistensi bakteri. Konsultasikan segera dengan Apoteker atau dokter.';
        }
        if ($usiaBulan < 12) {
            $herbalGabung = implode(' ', $herbal) . ' ' . $herbalLainnya;
            if (stripos($herbalGabung, 'madu') !== false) {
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

            $rows = [];
            foreach ($tkbList as $t) {
                $rows[] = [
                    $t['periode_pencatatan'],
                    $t['bulan_pencatatan'],
                    $t['tanggal_pengukuran'],
                    $t['usia_saat_ukur_bulan'],
                    $t['berat_badan_kg'],
                    $t['tinggi_badan_cm'],
                    $t['lingkar_kepala_cm'] ?? '-',
                    $t['frekuensi_ispa'],
                    $t['kondisi_nafsu_makan'],
                    $t['catatan_tambahan'] ?? '',
                ];
            }

            $csv = $eksporService->buildCsv(
                ['Periode', 'Bulan', 'Tanggal Ukur', 'Usia (Bln)', 'BB (kg)', 'TB (cm)', 'LK (cm)', 'Frekuensi ISPA', 'Nafsu Makan', 'Catatan'],
                $rows
            );
            return $this->response
                ->setHeader('Content-Type', 'text/csv; charset=utf-8')
                ->setHeader('Content-Disposition', 'attachment; filename="Catatan_Tumbuh_Kembang_' . date('Ymd') . '.csv"')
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

            $pdf = (new SertifikatService())->renderKartuKontrolPdf($ortu, $anak, $tkbList, $swList);
            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'attachment; filename="Kartu_Kontrol_Anak_' . date('Ymd') . '.pdf"')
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
