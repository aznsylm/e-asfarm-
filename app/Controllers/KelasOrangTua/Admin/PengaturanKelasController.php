<?php

namespace App\Controllers\KelasOrangTua\Admin;

use App\Controllers\BaseController;
use App\Models\KelasOrangTua\PengaturanModel;

class PengaturanKelasController extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'superadmin') {
            return redirect()->to('/admin/kelola-kelas')
                ->with('error', 'Pengaturan Global Kelas Orang Tua hanya dapat diubah oleh SuperAdmin.');
        }

        $model = new PengaturanModel();

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'skor_minimal_lulus'           => 'required|decimal|greater_than_equal_to[1]|less_than_equal_to[100]',
                'wa_apoteker_klinis_nama'      => 'required|max_length[150]',
                'wa_apoteker_klinis_nomor'     => 'required|max_length[20]',
                'wa_apoteker_etnomedisin_nama' => 'required|max_length[150]',
                'wa_apoteker_etnomedisin_nomor'=> 'required|max_length[20]',
                'template_pesan_wa'            => 'required',
                'penandatangan_sertifikat'     => 'required|max_length[150]',
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $normalizeWa = static function (string $raw): string {
                $digits = preg_replace('/[^0-9]/', '', $raw) ?? '';
                if (str_starts_with($digits, '6208')) {
                    $digits = '628' . substr($digits, 4);
                } elseif (str_starts_with($digits, '0')) {
                    $digits = '62' . substr($digits, 1);
                } elseif ($digits !== '' && ! str_starts_with($digits, '62')) {
                    $digits = '62' . $digits;
                }
                return $digits;
            };

            $waKlinis = $normalizeWa((string) $this->request->getPost('wa_apoteker_klinis_nomor'));
            $waEtno   = $normalizeWa((string) $this->request->getPost('wa_apoteker_etnomedisin_nomor'));
            if (strlen($waKlinis) < 10 || strlen($waKlinis) > 15 || strlen($waEtno) < 10 || strlen($waEtno) > 15) {
                return redirect()->back()->withInput()->with('error', 'Nomor WhatsApp Apoteker harus berisi 10–15 digit angka valid (contoh: 62819xxxx atau 0819xxxx).');
            }

            $actorId = (int) session()->get('user_id');
            $fields  = [
                'skor_minimal_lulus'            => trim((string) $this->request->getPost('skor_minimal_lulus')),
                'izinkan_daftar_mandiri'        => $this->request->getPost('izinkan_daftar_mandiri') ? '1' : '0',
                'wa_apoteker_klinis_nama'       => trim((string) $this->request->getPost('wa_apoteker_klinis_nama')),
                'wa_apoteker_klinis_nomor'      => $waKlinis,
                'wa_apoteker_etnomedisin_nama'  => trim((string) $this->request->getPost('wa_apoteker_etnomedisin_nama')),
                'wa_apoteker_etnomedisin_nomor' => $waEtno,
                'template_pesan_wa'             => trim((string) $this->request->getPost('template_pesan_wa')),
                'penandatangan_sertifikat'      => trim((string) $this->request->getPost('penandatangan_sertifikat')),
                'jabatan_penandatangan'         => trim((string) $this->request->getPost('jabatan_penandatangan')),
            ];

            foreach ($fields as $kunci => $nilai) {
                $model->setNilai($kunci, $nilai, $actorId);
            }

            return redirect()->to('/admin/kelola-kelas/pengaturan')
                ->with('success', 'Pengaturan Kelas Orang Tua berhasil disimpan.');
        }

        return view('kelas_orang_tua/admin/pengaturan', [
            'title'      => 'Pengaturan Kelas Orang Tua',
            'breadcrumb' => 'Pengaturan Kelas',
            'cfg'        => $model->getAllMap(),
        ]);
    }
}
