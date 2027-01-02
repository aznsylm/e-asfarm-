<?php

namespace App\Controllers\KelasOrangTua;

use App\Controllers\BaseController;
use App\Models\KelasOrangTua\CatatanSwamedikasiModel;
use App\Models\KelasOrangTua\CatatanTumbuhKembangModel;
use App\Models\KelasOrangTua\ModulMingguanModel;
use App\Models\KelasOrangTua\OpsiFormulirModel;
use App\Models\KelasOrangTua\PengaturanModel;
use App\Models\KelasOrangTua\ProfilAnakModel;
use App\Models\KelasOrangTua\ProfilOrangTuaModel;
use App\Models\KelasOrangTua\ProgresMateriModel;
use App\Models\KelasOrangTua\RiwayatKuisModel;
use App\Models\KelasOrangTua\SertifikatModel;
use App\Models\KelasOrangTua\SoalKuisModel;
use App\Models\PadukuhanModel;
use App\Models\UserModel;
use App\Services\KelasOrangTua\KurikulumService;
use App\Services\KelasOrangTua\SertifikatService;
use App\Services\KelasOrangTua\WhatsappService;

class PesertaController extends BaseController
{
    public function index()
    {
        return $this->renderPesertaPage('jadwal');
    }

    public function rekapKuis()
    {
        return $this->renderPesertaPage('rekap');
    }

    public function pantauAnak()
    {
        return $this->renderPesertaPage('pantau');
    }

    private function renderPesertaPage(string $activeSection)
    {
        $userId    = (int) session()->get('user_id');
        $ortuModel = new ProfilOrangTuaModel();
        $anakModel = new ProfilAnakModel();

        $ortu = $ortuModel->where('user_id', $userId)->first();
        $anak = $ortu ? $anakModel->getAnakUtama((int) $ortu['id']) : null;

        if (! $ortu || ! $anak) {
            $izinkanDaftar = (new PengaturanModel())->getNilai('izinkan_daftar_mandiri', '1');
            if (! $ortu && $izinkanDaftar !== '1') {
                return redirect()->to('/pengguna/dashboard')
                    ->with('error', 'Pendaftaran mandiri Kelas Orang Tua sedang ditutup. Hubungi Admin wilayah Anda.');
            }
            return redirect()->to('/pengguna/kelas-orang-tua/profil')
                ->with('info', 'Lengkapi profil Orang Tua dan Anak terlebih dahulu untuk mulai belajar.');
        }

        $kurikulumService = new KurikulumService();
        $ringkasan        = $kurikulumService->getRingkasanKurikulum((int) $ortu['id']);

        $anakList           = [];
        $riwayatTkb         = [];
        $riwayatSwamedikasi = [];
        $opsiForm           = [];
        $apotekerList       = [];

        if ($activeSection === 'pantau') {
            $anakList = $anakModel->where('orang_tua_id', (int) $ortu['id'])
                ->orderBy('anak_utama', 'DESC')
                ->orderBy('id', 'ASC')
                ->findAll();

            $riwayatTkb = (new CatatanTumbuhKembangModel())
                ->where('anak_id', (int) $anak['id'])
                ->orderBy('tanggal_pengukuran', 'DESC')
                ->findAll();

            $riwayatSwamedikasi = (new CatatanSwamedikasiModel())
                ->where('anak_id', (int) $anak['id'])
                ->orderBy('tanggal_pencatatan', 'DESC')
                ->orderBy('id', 'DESC')
                ->findAll();

            $opsiForm     = (new OpsiFormulirModel())->getAllGrouped(true);
            $apotekerList = (new WhatsappService())->getDaftarApoteker();
        }

        $user          = (new UserModel())->find($userId);
        $padukuhanNama = null;
        if (! empty($user['padukuhan_id'])) {
            $pad           = (new PadukuhanModel())->find((int) $user['padukuhan_id']);
            $padukuhanNama = $pad['nama_padukuhan'] ?? null;
        }

        $meta = match ($activeSection) {
            'rekap'  => ['title' => 'Rekap Kuis', 'breadcrumb' => 'Kelas Orang Tua · Rekap Kuis'],
            'pantau' => ['title' => 'Pantau Anak & Obat', 'breadcrumb' => 'Kelas Orang Tua · Pantau Anak'],
            default  => ['title' => 'Jadwal Belajar', 'breadcrumb' => 'Kelas Orang Tua · Jadwal Belajar'],
        };

        return view('kelas_orang_tua/peserta/dashboard', [
            'title'              => $meta['title'],
            'breadcrumb'         => $meta['breadcrumb'],
            'activeSection'      => $activeSection,
            'ortu'               => $ortu,
            'anak'               => $anak,
            'anakList'           => $anakList,
            'usiaBulan'          => ProfilAnakModel::hitungUsiaBulan($anak['tanggal_lahir']),
            'padukuhanNama'      => $padukuhanNama,
            'padukuhanKosong'    => empty($user['padukuhan_id']),
            'ringkasan'          => $ringkasan,
            'riwayatTkb'         => $riwayatTkb,
            'riwayatSwamedikasi' => $riwayatSwamedikasi,
            'opsiForm'           => $opsiForm,
            'apotekerList'       => $apotekerList,
        ]);
    }

    public function simpanProfil()
    {
        $userId        = (int) session()->get('user_id');
        $userModel     = new UserModel();
        $ortuModel     = new ProfilOrangTuaModel();
        $anakModel     = new ProfilAnakModel();
        $padukuhanList = (new PadukuhanModel())->orderBy('nama_padukuhan', 'ASC')->findAll();

        $user     = $userModel->find($userId);
        $ortuSoft = $ortuModel->withDeleted()->where('user_id', $userId)->first();
        $ortu     = ($ortuSoft && empty($ortuSoft['dihapus_pada'])) ? $ortuSoft : null;
        $anak     = $ortu ? $anakModel->getAnakUtama((int) $ortu['id']) : null;

        if (! $ortu) {
            $izinkanDaftar = (new PengaturanModel())->getNilai('izinkan_daftar_mandiri', '1');
            if ($izinkanDaftar !== '1') {
                return redirect()->to('/pengguna/dashboard')
                    ->with('error', 'Pendaftaran mandiri Kelas Orang Tua sedang ditutup. Hubungi Admin wilayah Anda.');
            }
        }

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'nama_ortu'      => 'required|min_length[3]|max_length[100]',
                'no_wa'          => 'required|min_length[10]|max_length[20]',
                'nama_anak'      => 'required|min_length[2]|max_length[100]',
                'tanggal_lahir'  => 'required|valid_date[Y-m-d]',
                'jenis_kelamin'  => 'required|in_list[Laki-laki,Perempuan]',
                'riwayat_alergi' => 'permit_empty|max_length[255]',
                'padukuhan_id'   => 'permit_empty|is_natural_no_zero',
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $tglLahir = (string) $this->request->getPost('tanggal_lahir');
            if ($tglLahir > date('Y-m-d') || $tglLahir < '2000-01-01') {
                return redirect()->back()->withInput()->with('error', 'Tanggal lahir anak tidak valid.');
            }

            $rawWa = \App\Controllers\Users\ProfilController::normalizeIndonesianPhone((string) $this->request->getPost('no_wa'));
            if (! preg_match('/^08[0-9]{8,13}$/', $rawWa)) {
                return redirect()->back()->withInput()->with('error', 'Nomor WhatsApp harus 10–15 digit diawali 08.');
            }
            if ($userModel->where('phone_number', $rawWa)->where('id !=', $userId)->first()) {
                return redirect()->back()->withInput()->with('error', 'Nomor WhatsApp ini sudah terdaftar di akun lain.');
            }

            $padukuhanInput = trim((string) $this->request->getPost('padukuhan_id'));
            $padukuhanId    = $user['padukuhan_id'] ?? null;
            if ($padukuhanInput !== '') {
                $cekPad = (new PadukuhanModel())->find((int) $padukuhanInput);
                if (! $cekPad) {
                    return redirect()->back()->withInput()->with('error', 'Pilihan Padukuhan tidak valid.');
                }
                $padukuhanId = (int) $padukuhanInput;
            } elseif ($this->request->getPost('padukuhan_submitted') === '1') {
                $padukuhanId = null;
            }

            $namaOrtu = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('nama_ortu'))) ?? '';
            $alamat   = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('alamat_domisili'))) ?? '';

            $rawAlergi   = (string) $this->request->getPost('riwayat_alergi');
            $alergiParts = array_filter(array_map(static function (string $item): string {
                $clean = preg_replace('/\s+/u', ' ', trim(strip_tags($item))) ?? '';
                return $clean;
            }, explode(',', $rawAlergi)), static function (string $item): bool {
                $low = mb_strtolower($item);
                return $item !== '' && $low !== 'tidak ada' && $low !== '-';
            });

            $alergiUnique = [];
            $seenLower    = [];
            foreach ($alergiParts as $item) {
                $low = mb_strtolower($item);
                if (! isset($seenLower[$low])) {
                    $seenLower[$low] = true;
                    $alergiUnique[]  = $item;
                }
            }

            if (count($alergiUnique) > 10) {
                return redirect()->back()->withInput()->with('error', 'Riwayat alergi obat atau herbal maksimal 10 item.');
            }

            $alergiFinal = ! empty($alergiUnique) ? implode(', ', $alergiUnique) : 'Tidak ada';
            if (mb_strlen($alergiFinal) > 255) {
                return redirect()->back()->withInput()->with('error', 'Total panjang teks riwayat alergi maksimal 255 karakter.');
            }

            $db = \Config\Database::connect();
            $db->transStart();

            $ortuPayload = [
                'user_id'         => $userId,
                'nama_ortu'       => $namaOrtu,
                'no_wa'           => $rawWa,
                'alamat_domisili' => $alamat !== '' ? $alamat : null,
            ];

            if ($ortu) {
                $ortuModel->update($ortu['id'], $ortuPayload);
                $ortuId = (int) $ortu['id'];
            } elseif ($ortuSoft) {
                $ortuId                      = (int) $ortuSoft['id'];
                $ortuPayload['status_aktif'] = 1;
                $ortuPayload['dihapus_pada'] = null;
                $ortuModel->withDeleted()->update($ortuId, $ortuPayload);
            } else {
                $ortuPayload['status_aktif'] = 1;
                $ortuPayload['dibuat_oleh']  = $userId;
                $ortuId                      = (int) $ortuModel->insert($ortuPayload, true);
            }

            $namaAnak    = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('nama_anak'))) ?? '';
            $anakPayload = [
                'orang_tua_id'   => $ortuId,
                'nama_anak'      => $namaAnak,
                'tanggal_lahir'  => $tglLahir,
                'jenis_kelamin'  => (string) $this->request->getPost('jenis_kelamin'),
                'riwayat_alergi' => $alergiFinal,
                'anak_utama'     => 1,
            ];

            if ($anak) {
                $anakModel->update($anak['id'], $anakPayload);
            } else {
                $anakModel->insert($anakPayload);
            }

            // Sinkronkan identitas dasar & wilayah ke tabel users
            $userModel->update($userId, [
                'full_name'    => $namaOrtu,
                'phone_number' => $rawWa,
                'address'      => $alamat !== '' ? $alamat : null,
                'padukuhan_id' => $padukuhanId,
            ]);

            // Sinkronkan otomatis data anak ke Monitoring Balita (/admin/monitoring/balita)
            $monBalitaModel = new \App\Models\MonitoringBalita\MonitoringBalitaModel();
            $monBalita      = $monBalitaModel->getByUserIdAndCategory($userId, 'balita');
            if ($monBalita) {
                $monBalitaId = (int) $monBalita['id'];
            } else {
                $monBalitaId = (int) $monBalitaModel->insert([
                    'user_id'  => $userId,
                    'kategori' => 'balita',
                ], true);
            }

            if ($monBalitaId > 0) {
                $nowStr    = date('Y-m-d H:i:s');
                $identTbl  = $db->table('monitoring_balita_identitas');
                $existing  = $identTbl->where('monitoring_balita_id', $monBalitaId)->get()->getRowArray();
                $identData = [
                    'nama_anak'     => $namaAnak,
                    'tanggal_lahir' => $tglLahir,
                    'nama_wali'     => $namaOrtu,
                    'no_hp_wali'    => $rawWa,
                    'updated_at'    => $nowStr,
                ];
                if ($existing) {
                    $identTbl->where('id', (int) $existing['id'])->update($identData);
                } else {
                    $identData['monitoring_balita_id'] = $monBalitaId;
                    $identData['created_at']           = $nowStr;
                    $identTbl->insert($identData);
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->back()->withInput()->with('error', 'Gagal menyimpan profil. Silakan coba lagi.');
            }

            session()->set([
                'username'     => $namaOrtu,
                'padukuhan_id' => $padukuhanId,
            ]);

            return redirect()->to('/pengguna/kelas-orang-tua')
                ->with('success', 'Profil Orang Tua & Anak berhasil disimpan. Selamat mengikuti Kelas Orang Tua!');
        }

        return view('kelas_orang_tua/peserta/onboarding', [
            'title'         => $ortu ? 'Ubah Profil Peserta Kelas' : 'Lengkapi Profil Kelas Orang Tua',
            'breadcrumb'    => 'Profil Peserta',
            'user'          => $user,
            'ortu'          => $ortu,
            'anak'          => $anak,
            'padukuhanList' => $padukuhanList,
        ]);
    }

    public function detailModul(int $modulId)
    {
        $ortu = $this->getProfilAktif();
        if (! $ortu) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Lengkapi profil peserta terlebih dahulu.']);
        }

        $service = new KurikulumService();
        $modul   = (new ModulMingguanModel())->where('status_konten', 'aktif')->find($modulId);

        if (! $modul) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'pesan' => 'Modul tidak ditemukan.']);
        }

        if (! $service->apakahModulTerbuka((int) $ortu['id'], $modulId)) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Minggu ini masih terkunci. Selesaikan dan lulus Mini Quiz minggu sebelumnya terlebih dahulu.']);
        }

        $progresRows = (new ProgresMateriModel())
            ->where(['orang_tua_id' => (int) $ortu['id'], 'modul_id' => $modulId])
            ->findAll();

        $progresMap = [];
        foreach ($progresRows as $p) {
            $progresMap[$p['jenis_materi']] = [
                'dibuka_pada'  => $p['dibuka_pada'],
                'selesai_pada' => $p['selesai_pada'],
            ];
        }

        // Ambil soal kuis aktif TANPA kunci_jawaban & pembahasan (keamanan ujian)
        $soalList = (new SoalKuisModel())
            ->select('id, kode_soal, urutan, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d')
            ->where(['modul_id' => $modulId, 'aktif' => 1])
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $riwayatTerakhir = (new RiwayatKuisModel())
            ->where(['orang_tua_id' => (int) $ortu['id'], 'modul_id' => $modulId])
            ->orderBy('dikerjakan_pada', 'DESC')
            ->first();

        $materiWajib = $service->getMateriWajib($modul);
        $youtubeId   = KurikulumService::extractYoutubeId($modul['url_video'] ?? null);
        $kontenAman  = KurikulumService::sanitizeArtikelHtml((string) ($modul['konten_artikel'] ?? ''));

        return $this->response->setJSON([
            'status' => 'sukses',
            'data'   => [
                'id'                   => (int) $modul['id'],
                'nomor_minggu'         => (int) $modul['nomor_minggu'],
                'nama_tahap'           => $modul['nama_tahap'],
                'fokus_tahap'          => $modul['fokus_tahap'],
                'penanda_utama'        => (bool) $modul['penanda_utama'],
                'keterangan_utama'     => $modul['keterangan_utama'],
                'judul_artikel'        => $modul['judul_artikel'],
                'konten_artikel'       => $kontenAman !== '' ? $kontenAman : null,
                'file_artikel_url'     => ! empty($modul['file_artikel']) ? base_url('uploads/kelas_orang_tua/artikel/' . $modul['file_artikel']) : null,
                'judul_poster'         => $modul['judul_poster'],
                'file_poster_url'      => ! empty($modul['file_poster']) ? base_url('uploads/kelas_orang_tua/poster/' . $modul['file_poster']) : null,
                'judul_video'          => $modul['judul_video'],
                'url_video'            => $modul['url_video'],
                'youtube_id'           => $youtubeId,
                'video_thumbnail_url'  => $youtubeId ? 'https://i.ytimg.com/vi/' . $youtubeId . '/hqdefault.jpg' : null,
                'video_embed_url'      => KurikulumService::parseVideoEmbed($modul['url_video'] ?? null),
                'materi_wajib'         => $materiWajib,
                'progres'              => $progresMap,
                'semua_materi_selesai' => $service->apakahSemuaMateriSelesai((int) $ortu['id'], $modulId),
                'batas_lulus'          => $service->getBatasLulusEfektif($modul),
                'soal'                 => $soalList,
                'riwayat_terakhir'     => $riwayatTerakhir ? [
                    'skor_persen' => (float) $riwayatTerakhir['skor_persen'],
                    'lulus'       => (bool) $riwayatTerakhir['lulus'],
                    'percobaan'   => (int) $riwayatTerakhir['percobaan_ke'],
                    'tanggal'     => $riwayatTerakhir['dikerjakan_pada'],
                ] : null,
            ],
        ]);
    }

    public function catatBukaMateri()
    {
        $ortu = $this->getProfilAktif();
        if (! $ortu) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Profil tidak ditemukan.']);
        }

        $modulId     = (int) $this->request->getPost('modul_id');
        $jenisMateri = (string) $this->request->getPost('jenis_materi');

        try {
            $res = (new KurikulumService())->catatBukaMateri((int) $ortu['id'], $modulId, $jenisMateri);
            return $this->response->setJSON(['status' => 'sukses', 'data' => $res]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'pesan' => $e->getMessage()]);
        }
    }

    public function tandaiSelesaiMateri()
    {
        $ortu = $this->getProfilAktif();
        if (! $ortu) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Profil tidak ditemukan.']);
        }

        $modulId     = (int) $this->request->getPost('modul_id');
        $jenisMateri = (string) $this->request->getPost('jenis_materi');

        try {
            $res = (new KurikulumService())->tandaiSelesaiMateri((int) $ortu['id'], $modulId, $jenisMateri);
            return $this->response->setJSON(['status' => 'sukses', 'data' => $res]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'pesan' => $e->getMessage()]);
        }
    }

    public function kirimKuis()
    {
        $ortu = $this->getProfilAktif();
        if (! $ortu) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Profil tidak ditemukan.']);
        }

        $modulId = (int) $this->request->getPost('modul_id');
        $jawaban = $this->request->getPost('jawaban');
        if (! is_array($jawaban)) {
            $jsonBody = $this->request->getJSON(true);
            if (is_array($jsonBody)) {
                $modulId = (int) ($jsonBody['modul_id'] ?? $modulId);
                $jawaban = is_array($jsonBody['jawaban'] ?? null) ? $jsonBody['jawaban'] : [];
            } else {
                $jawaban = [];
            }
        }

        try {
            $hasil = (new KurikulumService())->evaluasiDanSimpanKuis((int) $ortu['id'], $modulId, $jawaban);
            return $this->response->setJSON(['status' => 'sukses', 'data' => $hasil]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'pesan' => $e->getMessage()]);
        }
    }

    public function unduhSertifikat()
    {
        $ortu = $this->getProfilAktif();
        if (! $ortu) {
            return redirect()->to('/pengguna/kelas-orang-tua')->with('error', 'Profil peserta tidak ditemukan.');
        }

        $sertifikat = (new SertifikatModel())->where('orang_tua_id', (int) $ortu['id'])->first();
        if (! $sertifikat) {
            // Cek ulang kalau-kalau baru menyelesaikan semua modul aktif
            (new KurikulumService())->cekDanTerbitkanSertifikat((int) $ortu['id']);
            $sertifikat = (new SertifikatModel())->where('orang_tua_id', (int) $ortu['id'])->first();
        }

        if (! $sertifikat) {
            return redirect()->to('/pengguna/kelas-orang-tua')
                ->with('error', 'Sertifikat belum tersedia. Selesaikan seluruh modul aktif terlebih dahulu.');
        }

        $anak = (new ProfilAnakModel())->getAnakUtama((int) $ortu['id']);
        $pdf  = (new SertifikatService())->renderSertifikatPdf($sertifikat, $ortu, $anak);

        $safeNama = preg_replace('/[^A-Za-z0-9]+/', '_', trim((string) ($ortu['nama_ortu'] ?? 'Peserta')));
        $safeNama = trim((string) $safeNama, '_') ?: 'Peserta';
        $filename = 'Sertifikat_Kelas_Orang_Tua_' . $safeNama . '.pdf';
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($pdf);
    }

    private function getProfilAktif(): ?array
    {
        $userId = (int) session()->get('user_id');
        if ($userId <= 0) {
            return null;
        }
        return (new ProfilOrangTuaModel())->where('user_id', $userId)->first();
    }
}
