<?php

namespace App\Controllers\KelasOrangTua\Admin;

use App\Controllers\BaseController;
use App\Models\KelasOrangTua\OpsiFormulirModel;

class OpsiFormulirAdminController extends BaseController
{
    private const GRUP_LABELS = [
        'periode_tkb'    => 'Periode Tumbuh Kembang',
        'frekuensi_ispa' => 'Frekuensi Batuk Pilek / ISPA',
        'nafsu_makan'    => 'Kondisi Nafsu Makan',
        'keluhan'        => 'Keluhan Anak',
        'alat_takar'     => 'Alat Takar Obat Cair',
        'antibiotik'     => 'Status Antibiotik',
        'etnomedisin'    => 'Praktik Etnomedisin',
        'herbal'         => 'Penggunaan Herbal / Bahan Alam',
        'cek_klik'       => 'Pengecekan Cek KLIK & BPOM',
        'non_obat'       => 'Perawatan Tanpa Obat (Suportif)',
    ];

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
        $label = trim((string) $this->request->getPost('label_opsi'));
        $kode  = trim((string) $this->request->getPost('kode_opsi'));
        $urut  = max(1, (int) ($this->request->getPost('urutan') ?: 1));

        if (! isset(self::GRUP_LABELS[$grup]) || $label === '') {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Grup opsi dan label wajib diisi.']);
        }

        $model = new OpsiFormulirModel();

        // Cegah duplikasi label (case-insensitive) pada grup yang sama
        $dupLabel = $model->where('grup_opsi', $grup)
            ->where('LOWER(label_opsi)', strtolower($label))
            ->first();
        if ($dupLabel) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Opsi dengan label yang sama sudah ada di grup ini.']);
        }

        if ($kode === '') {
            $kode = $grup . '_' . substr(preg_replace('/[^a-z0-9]+/', '_', strtolower($label)), 0, 30) . '_' . random_int(10, 99);
        }

        if ($model->where(['grup_opsi' => $grup, 'kode_opsi' => $kode])->first()) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Kode opsi sudah digunakan di grup tersebut.']);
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

        // Cegah menonaktifkan opsi aktif terakhir pada grup wajib
        $grupWajib = ['periode_tkb', 'frekuensi_ispa', 'nafsu_makan', 'alat_takar', 'antibiotik'];
        if ($next === 0 && in_array($opsi['grup_opsi'], $grupWajib, true)) {
            $sisaAktif = $model->where('grup_opsi', $opsi['grup_opsi'])
                ->where('aktif', 1)
                ->where('id !=', $id)
                ->countAllResults();
            if ($sisaAktif === 0) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'pesan'  => 'Minimal harus ada 1 opsi aktif pada grup wajib ini.',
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
}
