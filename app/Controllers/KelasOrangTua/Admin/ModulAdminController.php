<?php

namespace App\Controllers\KelasOrangTua\Admin;

use App\Controllers\BaseController;
use App\Libraries\ImageOptimizer;
use App\Models\KelasOrangTua\ModulMingguanModel;
use App\Models\KelasOrangTua\SoalKuisModel;

class ModulAdminController extends BaseController
{
    public function index()
    {
        $isSuperAdmin = session()->get('role') === 'superadmin';
        $modulList    = (new ModulMingguanModel())->orderBy('nomor_minggu', 'ASC')->findAll();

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

        $fileArtikel = null;
        $filePoster  = null;
        try {
            $fileArtikel = $this->handleUploadPdf('file_artikel');
            $filePoster  = $this->handleUploadPoster('file_poster');
        } catch (\Throwable $e) {
            if ($fileArtikel) {
                $this->deleteOldFile('artikel', $fileArtikel);
            }
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => $e->getMessage()]);
        }

        $actorId                 = (int) session()->get('user_id');
        $payload                 = $this->extractModulPayload();
        $payload['file_artikel'] = $fileArtikel;
        $payload['file_poster']  = $filePoster;
        $payload['dibuat_oleh']  = $actorId > 0 ? $actorId : null;

        try {
            if ($softRow) {
                // Pulihkan & timpa baris soft-deleted agar tidak menabrak UNIQUE(nomor_minggu)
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

        $minggu = (int) $this->request->getPost('nomor_minggu');
        $duplikat = $model->withDeleted()->where('nomor_minggu', $minggu)->where('id !=', $id)->first();
        if ($duplikat) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => "Nomor Minggu {$minggu} sudah dipakai modul lain."]);
        }

        try {
            $newArtikel = $this->handleUploadPdf('file_artikel');
            $newPoster  = $this->handleUploadPoster('file_poster');
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => $e->getMessage()]);
        }

        $payload = $this->extractModulPayload();
        if ($newArtikel !== null) {
            $this->deleteOldFile('artikel', $modul['file_artikel'] ?? null);
            $payload['file_artikel'] = $newArtikel;
        }
        if ($newPoster !== null) {
            $this->deleteOldFile('poster', $modul['file_poster'] ?? null);
            $payload['file_poster'] = $newPoster;
        }

        // Guard integritas: modul berstatus 'aktif' wajib punya minimal 1 materi & minimal 1 soal kuis aktif
        if ($payload['status_konten'] === 'aktif') {
            $effArtikel = $payload['file_artikel'] ?? ($modul['file_artikel'] ?? null);
            $effPoster  = $payload['file_poster'] ?? ($modul['file_poster'] ?? null);
            $hasMateri  = ! empty($payload['konten_artikel']) || ! empty($effArtikel) || ! empty($effPoster) || ! empty($payload['url_video']);
            if (! $hasMateri) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'pesan'  => 'Modul tidak dapat diaktifkan tanpa minimal 1 materi (artikel, poster, atau video).',
                ]);
            }
            $soalAktifCount = (new \App\Models\KelasOrangTua\SoalKuisModel())
                ->where(['modul_id' => $id, 'aktif' => 1])
                ->countAllResults();
            if ($soalAktifCount < 1) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'pesan'  => 'Modul tidak dapat diaktifkan sebelum memiliki minimal 1 soal Mini Quiz aktif.',
                ]);
            }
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
            'nama_tahap'         => 'required|max_length[100]',
            'judul_artikel'      => 'required|max_length[255]',
            'judul_poster'       => 'required|max_length[255]',
            'judul_video'        => 'required|max_length[255]',
            'url_video'          => 'permit_empty|valid_url_strict|max_length[500]',
            'skor_minimal_lulus' => 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            'status_konten'      => 'required|in_list[draft,siap_unggah,aktif]',
        ];

        if (! $this->validate($rules)) {
            return implode(' ', $this->validator->getErrors());
        }
        return true;
    }

    private function extractModulPayload(): array
    {
        $skorRaw = trim((string) $this->request->getPost('skor_minimal_lulus'));
        $konten  = (string) $this->request->getPost('konten_artikel');
        $konten  = $this->sanitizeHtml($konten);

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
            'skor_minimal_lulus' => $skorRaw !== '' ? (float) $skorRaw : null,
            'status_konten'      => (string) $this->request->getPost('status_konten'),
        ];
    }

    private function handleUploadPdf(string $field): ?string
    {
        $file = $this->request->getFile($field);
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (! $file->isValid()) {
            throw new \RuntimeException('File PDF artikel tidak valid.');
        }
        if ($file->getSize() > 5 * 1024 * 1024) {
            throw new \RuntimeException('Ukuran file PDF artikel maksimal 5 MB.');
        }
        if ($file->getMimeType() !== 'application/pdf' || strtolower($file->getExtension()) !== 'pdf') {
            throw new \RuntimeException('File artikel harus berformat PDF.');
        }

        $targetDir = FCPATH . 'uploads/kelas_orang_tua/artikel';
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $newName = $file->getRandomName();
        $file->move($targetDir, $newName);
        return $newName;
    }

    private function handleUploadPoster(string $field): ?string
    {
        $file = $this->request->getFile($field);
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (! $file->isValid()) {
            throw new \RuntimeException('File gambar poster tidak valid.');
        }
        if ($file->getSize() > 4 * 1024 * 1024) {
            throw new \RuntimeException('Ukuran file poster maksimal 4 MB.');
        }
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (! in_array($file->getMimeType(), $allowedMimes, true)) {
            throw new \RuntimeException('File poster harus berupa gambar JPG, PNG, atau WebP.');
        }

        $targetDir = FCPATH . 'uploads/kelas_orang_tua/poster';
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

    private function sanitizeHtml(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }

        $allowedTags = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'h3', 'h4', 'h5', 'blockquote', 'a', 'code'];

        $dom = new \DOMDocument('1.0', 'UTF-8');
        $prevUseErrors = libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div id="kot-root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($prevUseErrors);

        // Buang elemen berbahaya beserta seluruh isinya
        foreach (['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math'] as $dangerTag) {
            $nodes = $dom->getElementsByTagName($dangerTag);
            while ($nodes->length > 0) {
                $node = $nodes->item(0);
                if ($node && $node->parentNode) {
                    $node->parentNode->removeChild($node);
                }
            }
        }

        $root = $dom->getElementById('kot-root');
        if (! $root) {
            return strip_tags($html);
        }

        $sanitizeNode = static function (\DOMNode $node) use (&$sanitizeNode, $allowedTags): void {
            if ($node->hasChildNodes()) {
                $children = [];
                foreach ($node->childNodes as $child) {
                    $children[] = $child;
                }
                foreach ($children as $child) {
                    if ($child instanceof \DOMElement) {
                        $tag = strtolower($child->tagName);
                        if (! in_array($tag, $allowedTags, true)) {
                            // Unwrap tag tidak diizinkan (pertahankan teks aman)
                            $sanitizeNode($child);
                            while ($child->firstChild) {
                                $node->insertBefore($child->firstChild, $child);
                            }
                            $node->removeChild($child);
                            continue;
                        }

                        // Bersihkan seluruh atribut berbahaya (on*, style, javascript:, data:)
                        $attrsToRemove = [];
                        foreach ($child->attributes as $attr) {
                            $name = strtolower($attr->name);
                            if ($tag === 'a' && $name === 'href') {
                                $href = trim(html_entity_decode($attr->value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                                $hrefCheck = preg_replace('/[\x00-\x20]+/', '', $href) ?? '';
                                if (! preg_match('#^(https?://|/|mailto:)#i', $hrefCheck)) {
                                    $attrsToRemove[] = $attr->name;
                                }
                            } elseif ($tag === 'a' && $name === 'target') {
                                if ($attr->value !== '_blank') {
                                    $attrsToRemove[] = $attr->name;
                                }
                            } else {
                                $attrsToRemove[] = $attr->name;
                            }
                        }
                        foreach ($attrsToRemove as $attrName) {
                            $child->removeAttribute($attrName);
                        }
                        if ($tag === 'a' && $child->getAttribute('target') === '_blank') {
                            $child->setAttribute('rel', 'noopener noreferrer');
                        }

                        $sanitizeNode($child);
                    }
                }
            }
        };

        $sanitizeNode($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }
        return trim($out);
    }
}
