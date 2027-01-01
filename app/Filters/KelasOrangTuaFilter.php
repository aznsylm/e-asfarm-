<?php

namespace App\Filters;

use App\Models\KelasOrangTua\ProfilOrangTuaModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class KelasOrangTuaFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logged_in')) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)
                    ->setJSON(['status' => 'error', 'pesan' => 'Sesi Anda telah berakhir. Silakan masuk kembali.']);
            }
            $target = '/' . ltrim($request->getUri()->getPath(), '/');
            return redirect()->to('/login?redirect=' . urlencode($target))
                ->with('error', 'Silakan masuk untuk mengakses Kelas Orang Tua.');
        }

        $role   = session()->get('role');
        $userId = (int) session()->get('user_id');

        if ($role !== 'pengguna' || $userId <= 0) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)
                    ->setJSON(['status' => 'error', 'pesan' => 'Akun Admin/SuperAdmin mengelola Kelas Orang Tua melalui Panel Admin.']);
            }
            return redirect()->to('/admin/kelola-kelas')
                ->with('info', 'Akun Admin/SuperAdmin mengelola Kelas Orang Tua melalui Panel Admin.');
        }

        // Pastikan akun utama di tabel users masih aktif
        $userRow = (new \App\Models\UserModel())->select('id, active')->find($userId);
        if (! $userRow || (isset($userRow['active']) && (int) $userRow['active'] !== 1)) {
            session()->destroy();
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)
                    ->setJSON(['status' => 'error', 'pesan' => 'Akun Anda sedang dinonaktifkan Admin.']);
            }
            return redirect()->to('/login')
                ->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi Admin Padukuhan.');
        }

        $profil = (new ProfilOrangTuaModel())->where('user_id', $userId)->first();
        $uri    = trim($request->getUri()->getPath(), '/');

        // Izinkan halaman onboarding profil jika belum terdaftar
        if (! $profil && str_contains($uri, 'kelas-orang-tua/profil')) {
            return null;
        }

        if ($profil && (int) $profil['status_aktif'] === 0) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)
                    ->setJSON(['status' => 'error', 'pesan' => 'Akses Kelas Orang Tua Anda sedang dinonaktifkan Admin.']);
            }
            return redirect()->to('/pengguna/dashboard')
                ->with('error', 'Akses Kelas Orang Tua Anda sedang dinonaktifkan. Hubungi Apoteker E-Asfarm.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
