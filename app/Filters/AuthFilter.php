<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('auth');

        if (! is_logged_in()) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)
                    ->setJSON(['status' => 'error', 'success' => false, 'message' => 'Sesi berakhir. Silakan login kembali.', 'pesan' => 'Sesi berakhir. Silakan login kembali.']);
            }
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $role   = (string) session()->get('role');
        $userId = (int) session()->get('user_id');

        // Jika akses grup /pengguna oleh Admin/SuperAdmin, arahkan ke dashboard admin
        $path = trim($request->getUri()->getPath(), '/');
        if (str_starts_with($path, 'pengguna') && $role !== 'pengguna') {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)
                    ->setJSON(['status' => 'error', 'success' => false, 'message' => 'Halaman ini khusus akun Pasien.']);
            }
            return redirect()->to('/admin/dashboard');
        }

        // Pastikan akun pasien masih aktif di database (cegah stale session)
        if ($role === 'pengguna' && $userId > 0) {
            $row = (new UserModel())->select('id, active, padukuhan_id')->find($userId);
            if (! $row || (int) ($row['active'] ?? 0) !== 1) {
                session()->destroy();
                if ($request->isAJAX()) {
                    return service('response')->setStatusCode(401)
                        ->setJSON(['status' => 'error', 'success' => false, 'message' => 'Akun Anda sedang dinonaktifkan.', 'pesan' => 'Akun Anda sedang dinonaktifkan.']);
                }
                return redirect()->to('/login')->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi Admin Padukuhan.');
            }
            $freshPadId = $row['padukuhan_id'] !== null ? (int) $row['padukuhan_id'] : null;
            if (session()->get('padukuhan_id') !== $freshPadId) {
                session()->set('padukuhan_id', $freshPadId);
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
