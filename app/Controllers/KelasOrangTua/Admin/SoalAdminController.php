<?php

namespace App\Controllers\KelasOrangTua\Admin;

use App\Controllers\BaseController;
use App\Models\KelasOrangTua\ModulMingguanModel;
use App\Models\KelasOrangTua\SoalKuisModel;
use App\Services\KelasOrangTua\KurikulumService;

class SoalAdminController extends BaseController
{
    public function index(int $modulId)
    {
        $isSuperAdmin = session()->get('role') === 'superadmin';
        $modulModel   = new ModulMingguanModel();
        $modul        = $modulModel->find($modulId);

        if (! $modul) {
            return redirect()->to('/admin/kelola-kelas/modul')->with('error', 'Modul tidak ditemukan.');
        }

        $semuaModul = $modulModel->orderBy('nomor_minggu', 'ASC')->findAll();
        $soalList   = (new SoalKuisModel())
            ->where('modul_id', $modulId)
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $batasLulus = (new KurikulumService())->getBatasLulusEfektif($modul);
        $aktifCount = count(array_filter($soalList, static fn ($s) => (int) $s['aktif'] === 1));

        return view('kelas_orang_tua/admin/kelola_soal', [
            'title'        => 'Bank Soal Mini Quiz — Minggu ' . $modul['nomor_minggu'],
            'breadcrumb'   => 'Bank Soal Kuis',
            'isSuperAdmin' => $isSuperAdmin,
            'modul'        => $modul,
            'semuaModul'   => $semuaModul,
            'soalList'     => $soalList,
            'batasLulus'   => $batasLulus,
            'aktifCount'   => $aktifCount,
        ]);
    }

    public function simpan()
    {
        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Hanya SuperAdmin yang dapat menambah soal kuis.']);
        }

        $rules = [
            'modul_id'      => 'required|is_natural_no_zero',
            'kode_soal'     => 'permit_empty|max_length[20]',
            'pertanyaan'    => 'required',
            'opsi_a'        => 'required|max_length[500]',
            'opsi_b'        => 'required|max_length[500]',
            'opsi_c'        => 'required|max_length[500]',
            'opsi_d'        => 'required|max_length[500]',
            'kunci_jawaban' => 'required|in_list[A,B,C,D]',
            'bobot'         => 'permit_empty|decimal|greater_than[0]|less_than_equal_to[100]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => implode(' ', $this->validator->getErrors())]);
        }

        $modulId    = (int) $this->request->getPost('modul_id');
        $kodeSoal   = trim((string) $this->request->getPost('kode_soal'));
        $pertanyaan = trim((string) $this->request->getPost('pertanyaan'));

        if (! (new ModulMingguanModel())->find($modulId)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Modul tujuan tidak ditemukan.']);
        }

        $soalModel = new SoalKuisModel();
        if ($kodeSoal !== '' && $soalModel->where('modul_id', $modulId)->where('kode_soal', $kodeSoal)->first()) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Kode soal sudah digunakan pada modul ini.']);
        }
        if ($soalModel->where('modul_id', $modulId)->where('LOWER(pertanyaan)', strtolower($pertanyaan))->first()) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Pertanyaan yang sama sudah ada di modul ini.']);
        }

        $bobotRaw = trim((string) $this->request->getPost('bobot'));
        $soalModel->insert([
            'modul_id'      => $modulId,
            'kode_soal'     => $kodeSoal !== '' ? $kodeSoal : null,
            'urutan'        => max(1, (int) ($this->request->getPost('urutan') ?: 1)),
            'pertanyaan'    => $pertanyaan,
            'opsi_a'        => trim((string) $this->request->getPost('opsi_a')),
            'opsi_b'        => trim((string) $this->request->getPost('opsi_b')),
            'opsi_c'        => trim((string) $this->request->getPost('opsi_c')),
            'opsi_d'        => trim((string) $this->request->getPost('opsi_d')),
            'kunci_jawaban' => strtoupper((string) $this->request->getPost('kunci_jawaban')),
            'pembahasan'    => trim((string) $this->request->getPost('pembahasan')) ?: null,
            'bobot'         => $bobotRaw !== '' ? (float) $bobotRaw : null,
            'aktif'         => $this->request->getPost('aktif') !== '0' ? 1 : 0,
        ]);

        return $this->response->setJSON(['status' => 'sukses', 'pesan' => 'Soal kuis berhasil ditambahkan.']);
    }

    public function ubah(int $id)
    {
        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Hanya SuperAdmin yang dapat mengubah soal kuis.']);
        }

        $model = new SoalKuisModel();
        $existing = $model->find($id);
        if (! $existing) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'pesan' => 'Soal tidak ditemukan.']);
        }

        $rules = [
            'kode_soal'     => 'permit_empty|max_length[20]',
            'pertanyaan'    => 'required',
            'opsi_a'        => 'required|max_length[500]',
            'opsi_b'        => 'required|max_length[500]',
            'opsi_c'        => 'required|max_length[500]',
            'opsi_d'        => 'required|max_length[500]',
            'kunci_jawaban' => 'required|in_list[A,B,C,D]',
            'bobot'         => 'permit_empty|decimal|greater_than[0]|less_than_equal_to[100]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => implode(' ', $this->validator->getErrors())]);
        }

        $kodeSoal   = trim((string) $this->request->getPost('kode_soal'));
        $pertanyaan = trim((string) $this->request->getPost('pertanyaan'));
        if ($kodeSoal !== '' && $model->where('modul_id', (int) $existing['modul_id'])->where('kode_soal', $kodeSoal)->where('id !=', $id)->first()) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Kode soal sudah digunakan di modul ini.']);
        }
        if ($model->where('modul_id', (int) $existing['modul_id'])->where('LOWER(pertanyaan)', strtolower($pertanyaan))->where('id !=', $id)->first()) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Pertanyaan yang sama sudah ada di modul ini.']);
        }

        $nextAktif = $this->request->getPost('aktif') !== '0' ? 1 : 0;
        if ($nextAktif === 0 && (int) $existing['aktif'] === 1) {
            $modul = (new ModulMingguanModel())->find((int) $existing['modul_id']);
            if ($modul && ($modul['status_konten'] ?? '') === 'aktif') {
                $sisaAktif = $model->where(['modul_id' => (int) $existing['modul_id'], 'aktif' => 1])->where('id !=', $id)->countAllResults();
                if ($sisaAktif < 1) {
                    return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Tidak dapat menonaktifkan soal aktif terakhir pada modul yang sedang aktif.']);
                }
            }
        }

        $bobotRaw = trim((string) $this->request->getPost('bobot'));
        $model->update($id, [
            'kode_soal'     => $kodeSoal !== '' ? $kodeSoal : null,
            'urutan'        => max(1, (int) ($this->request->getPost('urutan') ?: 1)),
            'pertanyaan'    => $pertanyaan,
            'opsi_a'        => trim((string) $this->request->getPost('opsi_a')),
            'opsi_b'        => trim((string) $this->request->getPost('opsi_b')),
            'opsi_c'        => trim((string) $this->request->getPost('opsi_c')),
            'opsi_d'        => trim((string) $this->request->getPost('opsi_d')),
            'kunci_jawaban' => strtoupper((string) $this->request->getPost('kunci_jawaban')),
            'pembahasan'    => trim((string) $this->request->getPost('pembahasan')) ?: null,
            'bobot'         => $bobotRaw !== '' ? (float) $bobotRaw : null,
            'aktif'         => $nextAktif,
        ]);

        return $this->response->setJSON(['status' => 'sukses', 'pesan' => 'Soal kuis berhasil diperbarui.']);
    }

    public function hapus(int $id)
    {
        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Hanya SuperAdmin yang dapat menghapus soal kuis.']);
        }

        $model    = new SoalKuisModel();
        $existing = $model->find($id);
        if (! $existing) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'pesan' => 'Soal tidak ditemukan.']);
        }

        if ((int) ($existing['aktif'] ?? 0) === 1) {
            $modul = (new ModulMingguanModel())->find((int) $existing['modul_id']);
            if ($modul && ($modul['status_konten'] ?? '') === 'aktif') {
                $sisaAktif = $model->where(['modul_id' => (int) $existing['modul_id'], 'aktif' => 1])->where('id !=', $id)->countAllResults();
                if ($sisaAktif < 1) {
                    return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Tidak dapat menghapus soal aktif terakhir pada modul yang sedang aktif.']);
                }
            }
        }

        $model->delete($id);
        return $this->response->setJSON(['status' => 'sukses', 'pesan' => 'Soal kuis berhasil dihapus.']);
    }
}
