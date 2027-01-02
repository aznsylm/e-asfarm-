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
                'skor_minimal_lulus'            => 'required|decimal|greater_than_equal_to[1]|less_than_equal_to[100]',
                'maks_modul_lulus_per_hari'     => 'required|is_natural_no_zero|less_than_equal_to[12]',
                'wa_apoteker_klinis_nama'       => 'required|min_length[3]|max_length[150]',
                'wa_apoteker_klinis_nomor'      => 'required|max_length[20]',
                'wa_apoteker_etnomedisin_nama'  => 'required|min_length[3]|max_length[150]',
                'wa_apoteker_etnomedisin_nomor' => 'required|max_length[20]',
                'template_pesan_wa'             => 'required|min_length[20]|max_length[1500]',
                'penandatangan_sertifikat'      => 'required|min_length[3]|max_length[150]',
                'jabatan_penandatangan'         => 'permit_empty|max_length[150]',
            ];

            $messages = [
                'skor_minimal_lulus' => [
                    'greater_than_equal_to' => 'Batas lulus global minimal 1%.',
                    'less_than_equal_to'    => 'Batas lulus global maksimal 100%.',
                ],
                'maks_modul_lulus_per_hari' => [
                    'is_natural_no_zero' => 'Batas modul lulus per hari minimal 1 modul.',
                    'less_than_equal_to' => 'Batas modul lulus per hari maksimal 12 modul.',
                ],
                'template_pesan_wa' => [
                    'min_length' => 'Template pesan WhatsApp minimal 20 karakter.',
                    'max_length' => 'Template pesan WhatsApp maksimal 1.500 karakter agar tautan WhatsApp tetap valid.',
                ],
            ];

            if (! $this->validate($rules, $messages)) {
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
            if (! preg_match('/^628[0-9]{7,12}$/', $waKlinis) || ! preg_match('/^628[0-9]{7,12}$/', $waEtno)) {
                return redirect()->back()->withInput()->with('error', 'Nomor WhatsApp Apoteker harus 10–15 digit nomor seluler Indonesia (contoh: 62819xxxx atau 0819xxxx).');
            }

            $actorId = (int) session()->get('user_id');
            $fields  = [
                'skor_minimal_lulus'            => trim((string) $this->request->getPost('skor_minimal_lulus')),
                'maks_modul_lulus_per_hari'     => (string) (int) $this->request->getPost('maks_modul_lulus_per_hari'),
                'izinkan_daftar_mandiri'        => $this->request->getPost('izinkan_daftar_mandiri') === '1' ? '1' : '0',
                'wa_apoteker_klinis_nama'       => trim((string) $this->request->getPost('wa_apoteker_klinis_nama')),
                'wa_apoteker_klinis_nomor'      => $waKlinis,
                'wa_apoteker_etnomedisin_nama'  => trim((string) $this->request->getPost('wa_apoteker_etnomedisin_nama')),
                'wa_apoteker_etnomedisin_nomor' => $waEtno,
                'template_pesan_wa'             => trim((string) $this->request->getPost('template_pesan_wa')),
                'penandatangan_sertifikat'      => trim((string) $this->request->getPost('penandatangan_sertifikat')),
                'jabatan_penandatangan'         => trim((string) $this->request->getPost('jabatan_penandatangan')),
            ];

            foreach ($fields as $kunci => $nilai) {
                $model->setNilai($kunci, $nilai, $actorId > 0 ? $actorId : null);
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
