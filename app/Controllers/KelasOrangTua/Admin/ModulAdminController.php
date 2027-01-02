<?php

namespace App\Controllers\KelasOrangTua\Admin;

use App\Controllers\BaseController;
use App\Libraries\ImageOptimizer;
use App\Models\KelasOrangTua\ModulMingguanModel;
use App\Models\KelasOrangTua\PengaturanModel;
use App\Models\KelasOrangTua\SoalKuisModel;
use App\Services\KelasOrangTua\KurikulumService;

class ModulAdminController extends BaseController
{
    public function index()
    {
        $isSuperAdmin = session()->get('role') === 'superadmin';
        $modulList    = (new ModulMingguanModel())->orderBy('nomor_minggu', 'ASC')->findAll();
        $skorDefault  = (float) (new PengaturanModel())->getNilai('skor_minimal_lulus', '70');

        $soalCounts = [];
        $rows       = (new SoalKuisModel())->select('modul_id, COUNT(id) as jml')->where('aktif', 1)->groupBy('modul_id')->findAll();
        foreach ($rows as $r) {
            $soalCounts[(int) $r['modul_id']] = (int) $r['jml'];
        }

        return view('kelas_orang_tua/admin/kelola_modul', [
            'title'        => 'Kelola Modul Kurikulum 12 Minggu',
            'breadcrumb'   => 'Modul Kurikulum',
            'isSuperAdmin' => $isSuperAdmin,
            'modulList'    => $modulList,
            'soalCounts'   => $soalCounts,
            'skorDefault'  => $skorDefault,
        ]);
    }

    public function simpan()
    {
        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Hanya SuperAdmin yang dapat menambah modul kurikulum.']);
        }

        $validation = $this->validateModulInput();
        if ($validation !== true) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => $validation]);
        }

        $model   = new ModulMingguanModel();
        $minggu  = (int) $this->request->getPost('nomor_minggu');
        $softRow = $model->withDeleted()->where('nomor_minggu', $minggu)->first();
        if ($softRow && empty($softRow['dihapus_pada'])) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => "Modul untuk Minggu {$minggu} sudah ada."]);
        }

        $payload = $this->extractModulPayload();

        // Guard integritas: modul baru belum punya soal kuis, arahkan simpan sebagai Draft/Siap Unggah dulu
        if ($payload['status_konten'] === 'aktif') {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'pesan'  => 'Modul baru belum memiliki soal Mini Quiz. Simpan sebagai Draft atau Siap Unggah terlebih dahulu, lalu tambahkan minimal 1 soal aktif.',
            ]);
        }

        $fileArtikel = null;
        $filePoster  = null;
        try {
            $fileArtikel = $this->handleUploadImage('file_artikel', 'artikel', 'Gambar artikel');
            $filePoster  = $this->handleUploadImage('file_poster', 'poster', 'Gambar poster');
        } catch (\Throwable $e) {
            if ($fileArtikel) {
                $this->deleteOldFile('artikel', $fileArtikel);
            }
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => $e->getMessage()]);
        }

        $actorId                 = (int) session()->get('user_id');
        $payload['file_artikel'] = $fileArtikel;
        $payload['file_poster']  = $filePoster;
        $payload['dibuat_oleh']  = $actorId > 0 ? $actorId : null;

        try {
            if ($softRow) {
                $payload['dihapus_pada'] = null;
                $model->withDeleted()->update((int) $softRow['id'], $payload);
            } else {
                $model->insert($payload);
            }
        } catch (\Throwable $e) {
            if ($fileArtikel) {
                $this->deleteOldFile('artikel', $fileArtikel);
            }
            if ($filePoster) {
                $this->deleteOldFile('poster', $filePoster);
            }
            return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'pesan' => 'Gagal menyimpan modul kurikulum.']);
        }
        return $this->response->setJSON(['status' => 'sukses', 'pesan' => 'Modul kurikulum berhasil ditambahkan.']);
    }

    public function ubah(int $id)
    {
        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Hanya SuperAdmin yang dapat mengubah modul kurikulum.']);
        }

        $model = new ModulMingguanModel();
        $modul = $model->find($id);
        if (! $modul) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'pesan' => 'Modul tidak ditemukan.']);
        }

        $validation = $this->validateModulInput();
        if ($validation !== true) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => $validation]);
        }

        $minggu   = (int) $this->request->getPost('nomor_minggu');
        $duplikat = $model->withDeleted()->where('nomor_minggu', $minggu)->where('id !=', $id)->first();
        if ($duplikat) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => "Nomor Minggu {$minggu} sudah dipakai modul lain."]);
        }

        $newArtikel = null;
        $newPoster  = null;
        try {
            $newArtikel = $this->handleUploadImage('file_artikel', 'artikel', 'Gambar artikel');
            $newPoster  = $this->handleUploadImage('file_poster', 'poster', 'Gambar poster');
        } catch (\Throwable $e) {
            if ($newArtikel) {
                $this->deleteOldFile('artikel', $newArtikel);
            }
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => $e->getMessage()]);
        }

        $payload        = $this->extractModulPayload();
        $hapusArtikel   = $this->request->getPost('hapus_file_artikel') === '1';
        $hapusPoster    = $this->request->getPost('hapus_file_poster') === '1';
        $effArtikel     = $newArtikel ?? ($hapusArtikel ? null : ($modul['file_artikel'] ?? null));
        $effPoster      = $newPoster ?? ($hapusPoster ? null : ($modul['file_poster'] ?? null));

        // Guard integritas: modul berstatus 'aktif' wajib punya minimal 1 materi & minimal 1 soal kuis aktif
        if ($payload['status_konten'] === 'aktif') {
            $hasMateri = ! empty($payload['konten_artikel']) || ! empty($effArtikel) || ! empty($effPoster) || ! empty($payload['url_video']);
            if (! $hasMateri) {
                if ($newArtikel) {
                    $this->deleteOldFile('artikel', $newArtikel);
                }
                if ($newPoster) {
                    $this->deleteOldFile('poster', $newPoster);
                }
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'pesan'  => 'Modul tidak dapat diaktifkan tanpa minimal 1 materi (artikel, poster, atau video).',
                ]);
            }
            $soalAktifCount = (new SoalKuisModel())
                ->where(['modul_id' => $id, 'aktif' => 1])
                ->countAllResults();
            if ($soalAktifCount < 1) {
                if ($newArtikel) {
                    $this->deleteOldFile('artikel', $newArtikel);
                }
                if ($newPoster) {
                    $this->deleteOldFile('poster', $newPoster);
                }
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'pesan'  => 'Modul tidak dapat diaktifkan sebelum memiliki minimal 1 soal Mini Quiz aktif.',
                ]);
            }
        }

        if ($newArtikel !== null) {
            $this->deleteOldFile('artikel', $modul['file_artikel'] ?? null);
            $payload['file_artikel'] = $newArtikel;
        } elseif ($hapusArtikel) {
            $this->deleteOldFile('artikel', $modul['file_artikel'] ?? null);
            $payload['file_artikel'] = null;
        }

        if ($newPoster !== null) {
            $this->deleteOldFile('poster', $modul['file_poster'] ?? null);
            $payload['file_poster'] = $newPoster;
        } elseif ($hapusPoster) {
            $this->deleteOldFile('poster', $modul['file_poster'] ?? null);
            $payload['file_poster'] = null;
        }

        $model->update($id, $payload);
        return $this->response->setJSON(['status' => 'sukses', 'pesan' => 'Modul kurikulum berhasil diperbarui.']);
    }

    public function hapus(int $id)
    {
        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Hanya SuperAdmin yang dapat menghapus modul kurikulum.']);
        }

        $model = new ModulMingguanModel();
        if (! $model->find($id)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'pesan' => 'Modul tidak ditemukan.']);
        }

        $model->delete($id);
        return $this->response->setJSON(['status' => 'sukses', 'pesan' => 'Modul berhasil dihapus (soft delete).']);
    }

    private function validateModulInput(): bool|string
    {
        $rules = [
            'nomor_minggu'       => 'required|is_natural_no_zero|less_than_equal_to[52]',
            'nomor_tahap'        => 'required|is_natural_no_zero|less_than_equal_to[10]',
            'nama_tahap'         => 'required|min_length[3]|max_length[100]',
            'judul_artikel'      => 'required|min_length[5]|max_length[150]',
            'judul_poster'       => 'required|min_length[5]|max_length[150]',
            'judul_video'        => 'required|min_length[5]|max_length[150]',
            'url_video'          => 'permit_empty|valid_url_strict|max_length[500]',
            'skor_minimal_lulus' => 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            'status_konten'      => 'required|in_list[draft,siap_unggah,aktif]',
        ];

        $messages = [
            'judul_artikel' => [
                'required'   => 'Judul artikel wajib diisi.',
                'min_length' => 'Judul artikel minimal 5 karakter.',
                'max_length' => 'Judul artikel maksimal 150 karakter.',
            ],
            'judul_poster' => [
                'required'   => 'Judul poster wajib diisi.',
                'min_length' => 'Judul poster minimal 5 karakter.',
                'max_length' => 'Judul poster maksimal 150 karakter.',
            ],
            'judul_video' => [
                'required'   => 'Judul video wajib diisi.',
                'min_length' => 'Judul video minimal 5 karakter.',
                'max_length' => 'Judul video maksimal 150 karakter.',
            ],
            'url_video' => [
                'valid_url_strict' => 'URL video harus berupa tautan yang valid (diawali https://).',
            ],
            'skor_minimal_lulus' => [
                'decimal'               => 'Skor minimal lulus harus berupa angka.',
                'greater_than_equal_to' => 'Skor minimal lulus harus antara 0 (default) sampai 100.',
                'less_than_equal_to'    => 'Skor minimal lulus maksimal 100.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return implode(' ', $this->validator->getErrors());
        }

        // Validasi format URL video (YouTube atau tautan video langsung .mp4/.webm)
        $urlVideo = trim((string) $this->request->getPost('url_video'));
        if ($urlVideo !== '' && KurikulumService::parseVideoEmbed($urlVideo) === null) {
            return 'URL video harus berupa tautan YouTube (youtube.com / youtu.be) atau file video langsung (.mp4 / .webm).';
        }

        return true;
    }

    private function extractModulPayload(): array
    {
        $skorRaw = trim((string) $this->request->getPost('skor_minimal_lulus'));
        $skorVal = null;
        if ($skorRaw !== '') {
            $num     = (float) $skorRaw;
            $skorVal = $num > 0 ? $num : null; // 0 = gunakan nilai standar default global
        }

        $konten = KurikulumService::sanitizeArtikelHtml((string) $this->request->getPost('konten_artikel'));

        return [
            'nomor_minggu'       => (int) $this->request->getPost('nomor_minggu'),
            'nomor_tahap'        => (int) $this->request->getPost('nomor_tahap'),
            'nama_tahap'         => trim((string) $this->request->getPost('nama_tahap')),
            'fokus_tahap'        => trim((string) $this->request->getPost('fokus_tahap')),
            'judul_artikel'      => trim((string) $this->request->getPost('judul_artikel')),
            'konten_artikel'     => $konten !== '' ? $konten : null,
            'judul_poster'       => trim((string) $this->request->getPost('judul_poster')),
            'judul_video'        => trim((string) $this->request->getPost('judul_video')),
            'url_video'          => trim((string) $this->request->getPost('url_video')) ?: null,
            'penanda_utama'      => $this->request->getPost('penanda_utama') ? 1 : 0,
            'keterangan_utama'   => trim((string) $this->request->getPost('keterangan_utama')) ?: null,
            'skor_minimal_lulus' => $skorVal,
            'status_konten'      => (string) $this->request->getPost('status_konten'),
        ];
    }

    private function handleUploadImage(string $field, string $folder, string $label): ?string
    {
        $file = $this->request->getFile($field);
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (! $file->isValid()) {
            throw new \RuntimeException("{$label} tidak valid atau gagal diunggah.");
        }
        if ($file->getSize() > 2 * 1024 * 1024) {
            throw new \RuntimeException("Ukuran {$label} maksimal 2 MB.");
        }
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        $allowedExts  = ['jpg', 'jpeg', 'png', 'webp'];
        $ext          = strtolower($file->getClientExtension() ?: $file->getExtension());
        if (! in_array($file->getMimeType(), $allowedMimes, true) || ! in_array($ext, $allowedExts, true)) {
            throw new \RuntimeException("{$label} harus berformat JPG, PNG, atau WebP.");
        }

        $targetDir = FCPATH . 'uploads/kelas_orang_tua/' . $folder;
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $newName = $file->getRandomName();
        $file->move($targetDir, $newName);

        $fullPath = $targetDir . DIRECTORY_SEPARATOR . $newName;
        if (class_exists(ImageOptimizer::class)) {
            ImageOptimizer::optimize($fullPath, 1400, 82);
        }
        return $newName;
    }

    private function deleteOldFile(string $folder, ?string $filename): void
    {
        if (! $filename) {
            return;
        }
        $path = FCPATH . 'uploads/kelas_orang_tua/' . $folder . '/' . basename($filename);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
