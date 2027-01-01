<?php

namespace App\Controllers\Users;

use App\Controllers\BaseController;
use App\Models\KelasOrangTua\ProfilOrangTuaModel;
use App\Models\PadukuhanModel;
use App\Models\UserModel;

class ProfilController extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'pengguna') {
            return redirect()->to('/admin/dashboard');
        }

        $userId = (int) session()->get('user_id');
        $user   = (new UserModel())->find($userId);

        if (! $user) {
            return redirect()->to('/logout');
        }

        $padukuhanList = (new PadukuhanModel())->orderBy('nama_padukuhan', 'ASC')->findAll();
        $nextUrl       = $this->sanitizeNext((string) $this->request->getGet('next'));
        $isFirstSetup  = empty(trim((string) ($user['phone_number'] ?? '')));

        return view('users/profil', [
            'title'         => 'Profil Saya',
            'breadcrumb'    => 'Profil Saya',
            'user'          => $user,
            'padukuhanList' => $padukuhanList,
            'nextUrl'       => $nextUrl,
            'isFirstSetup'  => $isFirstSetup,
        ]);
    }

    public function update()
    {
        if (session()->get('role') !== 'pengguna') {
            return redirect()->to('/admin/dashboard');
        }

        $userId    = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        if (! $user) {
            return redirect()->to('/logout');
        }

        $wasFirstSetup = empty(trim((string) ($user['phone_number'] ?? '')));
        $nextUrl       = $this->sanitizeNext((string) $this->request->getPost('next'));

        // Normalisasi input sebelum validasi agar format seperti "+62 812-3456-7890" diterima rapi
        $fullName  = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('full_name'))) ?? '';
        $rawPhone  = self::normalizeIndonesianPhone((string) $this->request->getPost('phone_number'));
        $gender    = trim((string) $this->request->getPost('gender'));
        $birthDate = trim((string) $this->request->getPost('birth_date'));
        $address   = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('address'))) ?? '';
        $padInput  = trim((string) $this->request->getPost('padukuhan_id'));

        $errors = [];

        // 1. Nama Lengkap
        if ($fullName === '') {
            $errors['full_name'] = 'Nama lengkap wajib diisi.';
        } elseif (mb_strlen($fullName) < 3 || mb_strlen($fullName) > 100) {
            $errors['full_name'] = 'Nama lengkap harus 3–100 karakter.';
        } elseif (! preg_match("/^[\p{L}\s.,'\-]+$/u", $fullName)) {
            $errors['full_name'] = 'Nama lengkap hanya boleh berisi huruf, spasi, titik, koma, atau tanda hubung.';
        }

        // 2. Nomor WhatsApp / HP Indonesia (08xxxxxxxxxx, 10-15 digit, unik 1 akun)
        if ($rawPhone === '') {
            $errors['phone_number'] = 'Nomor WhatsApp wajib diisi.';
        } elseif (! preg_match('/^08[0-9]{8,13}$/', $rawPhone)) {
            $errors['phone_number'] = 'Format nomor tidak valid. Gunakan 10–15 digit diawali 08 (contoh: 081234567890).';
        } elseif ($userModel->where('phone_number', $rawPhone)->where('id !=', $userId)->first()) {
            $errors['phone_number'] = 'Nomor WhatsApp ini sudah digunakan akun lain.';
        }

        // 3. Padukuhan (opsional; jika diisi harus valid di DB)
        $padukuhanId = null;
        if ($padInput !== '') {
            if (! ctype_digit($padInput) || (int) $padInput <= 0) {
                $errors['padukuhan_id'] = 'Pilihan Padukuhan tidak valid.';
            } else {
                $cekWilayah = (new PadukuhanModel())->find((int) $padInput);
                if (! $cekWilayah) {
                    $errors['padukuhan_id'] = 'Padukuhan yang dipilih tidak ditemukan.';
                } else {
                    $padukuhanId = (int) $padInput;
                }
            }
        }

        // 4. Jenis Kelamin (opsional)
        if ($gender !== '' && ! in_array($gender, ['Laki-laki', 'Perempuan'], true)) {
            $errors['gender'] = 'Pilih Laki-laki atau Perempuan.';
        }

        // 5. Tanggal Lahir (opsional, tidak boleh masa depan / sebelum 1920)
        if ($birthDate !== '') {
            $dt = \DateTime::createFromFormat('Y-m-d', $birthDate);
            $validFormat = $dt && $dt->format('Y-m-d') === $birthDate;
            if (! $validFormat) {
                $errors['birth_date'] = 'Format tanggal lahir tidak valid.';
            } elseif ($birthDate > date('Y-m-d')) {
                $errors['birth_date'] = 'Tanggal lahir tidak boleh melebihi hari ini.';
            } elseif ($birthDate < '1920-01-01') {
                $errors['birth_date'] = 'Tanggal lahir tidak valid (minimal tahun 1920).';
            }
        }

        // 6. Alamat (opsional, maks 255 karakter)
        if ($address !== '' && mb_strlen($address) > 255) {
            $errors['address'] = 'Alamat maksimal 255 karakter.';
        }

        // 7. Ubah Password (khusus akun non-Google)
        $newPass = (string) $this->request->getPost('new_password');
        $confirm = (string) $this->request->getPost('confirm_password');
        $newHash = null;
        if (($user['auth_provider'] ?? 'manual') !== 'google' && $newPass !== '') {
            if (strlen($newPass) < 8 || strlen($newPass) > 128) {
                $errors['new_password'] = 'Password baru harus 8–128 karakter.';
            } elseif ($newPass !== $confirm) {
                $errors['confirm_password'] = 'Konfirmasi password tidak cocok.';
            } else {
                $newHash = password_hash($newPass, PASSWORD_DEFAULT);
            }
        }

        if (! empty($errors)) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $payload = [
            'full_name'    => $fullName,
            'phone_number' => $rawPhone,
            'address'      => $address !== '' ? $address : null,
            'gender'       => $gender !== '' ? $gender : null,
            'birth_date'   => $birthDate !== '' ? $birthDate : null,
            'padukuhan_id' => $padukuhanId,
        ];

        if ($newHash !== null) {
            $payload['password'] = $newHash;
        }

        $userModel->update($userId, $payload);

        // Segarkan session agar nama & padukuhan di navbar/dashboard langsung ter-update
        session()->set([
            'username'     => $fullName,
            'padukuhan_id' => $padukuhanId,
        ]);

        // Sinkronkan padukuhan artikel milik pasien ini agar tidak terjadi split-brain
        (new \App\Models\ArticleModel())->where('author_id', $userId)->set(['padukuhan_id' => $padukuhanId])->update();

        // Sinkronkan penuh dengan profil Kelas Orang Tua jika sudah ada
        $ortuModel = new ProfilOrangTuaModel();
        $ortu      = $ortuModel->where('user_id', $userId)->first();
        if ($ortu) {
            $ortuModel->update($ortu['id'], [
                'nama_ortu'       => $fullName,
                'no_wa'           => $rawPhone,
                'alamat_domisili' => $address !== '' ? $address : null,
            ]);
        }

        if ($nextUrl !== null) {
            return redirect()->to($nextUrl)->with('success', 'Profil berhasil disimpan.');
        }

        if ($wasFirstSetup) {
            return redirect()->to('/pengguna/dashboard')->with('success', 'Profil berhasil disimpan. Selamat datang di E-Asfarm!');
        }

        return redirect()->to('/pengguna/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public static function normalizeIndonesianPhone(string $input): string
    {
        $digits = preg_replace('/[^0-9]/', '', trim($input)) ?? '';
        if (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        }
        return $digits;
    }

    private function sanitizeNext(?string $target): ?string
    {
        $target = trim((string) $target);
        if ($target === '' || ! str_starts_with($target, '/') || str_starts_with($target, '//')) {
            return null;
        }
        if (preg_match('/[\r\n]/', $target) || str_contains($target, '://') || str_contains($target, '@')) {
            return null;
        }
        if (str_starts_with($target, '/pengguna/') || str_starts_with($target, '/kelas-orang-tua')) {
            return $target;
        }
        return null;
    }
}
