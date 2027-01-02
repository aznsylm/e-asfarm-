<?php

namespace App\Controllers\KelasOrangTua\Admin;

use App\Controllers\BaseController;
use App\Models\KelasOrangTua\OpsiFormulirModel;

class OpsiFormulirAdminController extends BaseController
{
    private const GRUP_LABELS = [
        'periode_tkb'    => 'Periode Tumbuh Kembang',
        'frekuensi_ispa' => 'Frekuensi Batuk Pilek',
        'nafsu_makan'    => 'Kondisi Nafsu Makan',
        'keluhan'        => 'Keluhan Anak',
        'alat_takar'     => 'Alat Takar Obat Cair',
        'antibiotik'     => 'Status Antibiotik',
        'etnomedisin'    => 'Perawatan Tradisional (Luar)',
        'herbal'         => 'Herbal / Bahan Alam (Minum)',
        'cek_klik'       => 'Pengecekan Cek KLIK & BPOM',
        'non_obat'       => 'Perawatan Pendukung di Rumah',
    ];

    private const GRUP_WAJIB = ['periode_tkb', 'frekuensi_ispa', 'nafsu_makan', 'alat_takar', 'antibiotik'];

    public function index()
    {
        if (session()->get('role') !== 'superadmin') {
            return redirect()->to('/admin/kelola-kelas')
                ->with('error', 'Kelola Opsi Formulir hanya dapat diakses oleh SuperAdmin.');
        }

        $opsiGrouped = (new OpsiFormulirModel())->getAllGrouped(false);

        return view('kelas_orang_tua/admin/kelola_opsi', [
            'title'       => 'Kelola Opsi Formulir Kelas Orang Tua',
            'breadcrumb'  => 'Opsi Formulir',
            'grupLabels'  => self::GRUP_LABELS,
            'opsiGrouped' => $opsiGrouped,
        ]);
    }

    public function simpan()
    {
        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Akses khusus SuperAdmin.']);
        }

        $grup  = trim((string) $this->request->getPost('grup_opsi'));
        $label = preg_replace('/\s+/u', ' ', trim(strip_tags((string) $this->request->getPost('label_opsi')))) ?? '';
        $kode  = trim((string) $this->request->getPost('kode_opsi'));
        $urut  = max(1, min(999, (int) ($this->request->getPost('urutan') ?: 1)));

        if (! isset(self::GRUP_LABELS[$grup]) || mb_strlen($label) < 2 || mb_strlen($label) > 255) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Grup opsi valid dan label (2–255 karakter) wajib diisi.']);
        }

        $model    = new OpsiFormulirModel();
        $dupLabel = $model->where('grup_opsi', $grup)
            ->where('LOWER(label_opsi)', mb_strtolower($label))
            ->first();
        if ($dupLabel) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Opsi dengan label yang sama sudah ada di kategori ini.']);
        }

        if ($kode === '') {
            $slug = trim(preg_replace('/[^a-z0-9]+/', '_', strtolower($label)) ?? '', '_');
            $kode = substr($grup . '_' . ($slug ?: 'opsi'), 0, 54) . '_' . random_int(10, 99);
        } else {
            $kode = trim(preg_replace('/[^a-z0-9_]+/', '_', strtolower($kode)) ?? '', '_');
            if ($kode === '' || strlen($kode) > 60) {
                return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Kode opsi hanya boleh huruf kecil, angka, garis bawah (maks. 60 karakter).']);
            }
        }

        if ($model->where(['grup_opsi' => $grup, 'kode_opsi' => $kode])->first()) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Kode opsi sudah digunakan di kategori tersebut.']);
        }

        $model->insert([
            'grup_opsi'  => $grup,
            'kode_opsi'  => $kode,
            'label_opsi' => $label,
            'urutan'     => $urut,
            'aktif'      => 1,
        ]);

        return $this->response->setJSON(['status' => 'sukses', 'pesan' => 'Opsi formulir berhasil ditambahkan.']);
    }

    public function ubah(int $id)
    {
        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Akses khusus SuperAdmin.']);
        }

        $model = new OpsiFormulirModel();
        $opsi  = $model->find($id);
        if (! $opsi) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'pesan' => 'Opsi tidak ditemukan.']);
        }

        $label = preg_replace('/\s+/u', ' ', trim(strip_tags((string) $this->request->getPost('label_opsi')))) ?? '';
        $urut  = max(1, min(999, (int) ($this->request->getPost('urutan') ?: $opsi['urutan'])));

        if (mb_strlen($label) < 2 || mb_strlen($label) > 255) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Label opsi harus 2–255 karakter.']);
        }

        $dupLabel = $model->where('grup_opsi', $opsi['grup_opsi'])
            ->where('LOWER(label_opsi)', mb_strtolower($label))
            ->where('id !=', $id)
            ->first();
        if ($dupLabel) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Label tersebut sudah dipakai opsi lain di kategori ini.']);
        }

        $model->update($id, [
            'label_opsi' => $label,
            'urutan'     => $urut,
        ]);

        return $this->response->setJSON(['status' => 'sukses', 'pesan' => 'Opsi formulir berhasil diperbarui.']);
    }

    public function toggle(int $id)
    {
        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Akses khusus SuperAdmin.']);
        }

        $model = new OpsiFormulirModel();
        $opsi  = $model->find($id);
        if (! $opsi) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'pesan' => 'Opsi tidak ditemukan.']);
        }

        $next = (int) $opsi['aktif'] === 1 ? 0 : 1;

        if ($next === 0 && in_array($opsi['grup_opsi'], self::GRUP_WAJIB, true)) {
            $sisaAktif = $model->where('grup_opsi', $opsi['grup_opsi'])
                ->where('aktif', 1)
                ->where('id !=', $id)
                ->countAllResults();
            if ($sisaAktif === 0) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'pesan'  => 'Minimal harus ada 1 opsi aktif pada kategori wajib ini.',
                ]);
            }
        }

        $model->update($id, ['aktif' => $next]);

        return $this->response->setJSON([
            'status' => 'sukses',
            'aktif'  => $next,
            'pesan'  => $next === 1 ? 'Opsi diaktifkan.' : 'Opsi dinonaktifkan.',
        ]);
    }

    public function hapus(int $id)
    {
        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Akses khusus SuperAdmin.']);
        }

        $model = new OpsiFormulirModel();
        $opsi  = $model->find($id);
        if (! $opsi) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'pesan' => 'Opsi tidak ditemukan.']);
        }

        // Cegah menghapus opsi aktif terakhir pada grup wajib
        if ((int) $opsi['aktif'] === 1 && in_array($opsi['grup_opsi'], self::GRUP_WAJIB, true)) {
            $sisaAktif = $model->where('grup_opsi', $opsi['grup_opsi'])
                ->where('aktif', 1)
                ->where('id !=', $id)
                ->countAllResults();
            if ($sisaAktif === 0) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'pesan'  => 'Tidak dapat menghapus opsi aktif terakhir pada kategori wajib ini.',
                ]);
            }
        }

        // Safe Delete: cek apakah label sudah pernah dipakai pada catatan pasien
        if ($this->apakahOpsiDipakai((string) $opsi['grup_opsi'], (string) $opsi['label_opsi'])) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'pesan'  => 'Opsi ini sudah tercatat pada riwayat pasien. Gunakan tombol Nonaktifkan agar data riwayat tetap konsisten.',
            ]);
        }

        $model->delete($id);
        return $this->response->setJSON(['status' => 'sukses', 'pesan' => 'Opsi formulir berhasil dihapus.']);
    }

    private function apakahOpsiDipakai(string $grup, string $label): bool
    {
        $db = \Config\Database::connect();

        $tkbMap = [
            'periode_tkb'    => 'periode_pencatatan',
            'frekuensi_ispa' => 'frekuensi_ispa',
            'nafsu_makan'    => 'kondisi_nafsu_makan',
        ];
        if (isset($tkbMap[$grup])) {
            return $db->table('kot_catatan_tumbuh_kembang')->where($tkbMap[$grup], $label)->countAllResults() > 0;
        }

        $swScalarMap = [
            'alat_takar' => 'alat_takar',
            'antibiotik' => 'status_antibiotik',
        ];
        if (isset($swScalarMap[$grup])) {
            return $db->table('kot_catatan_swamedikasi')->where($swScalarMap[$grup], $label)->countAllResults() > 0;
        }

        $swJsonMap = [
            'keluhan'     => 'keluhan_json',
            'etnomedisin' => 'etnomedisin_json',
            'herbal'      => 'herbal_json',
            'cek_klik'    => 'cek_klik_json',
            'non_obat'    => 'perawatan_non_obat_json',
        ];
        if (isset($swJsonMap[$grup])) {
            $needle = json_encode($label, JSON_UNESCAPED_UNICODE);
            return $db->table('kot_catatan_swamedikasi')
                ->like($swJsonMap[$grup], (string) $needle)
                ->countAllResults() > 0;
        }

        return false;
    }
}
