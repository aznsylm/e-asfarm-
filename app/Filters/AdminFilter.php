<?php

namespace App\Filters;

use App\Models\PadukuhanModel;
use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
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

        $role = user_role();
        if ($role !== 'admin' && $role !== 'superadmin') {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)
                    ->setJSON(['status' => 'error', 'success' => false, 'message' => 'Akses ditolak.', 'pesan' => 'Akses ditolak.']);
            }
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        // Sinkronkan status aktif & padukuhan_id Admin Padukuhan dari DB (cegah stale session)
        if ($role === 'admin') {
            $userId = (int) session()->get('user_id');
            $row    = $userId > 0
                ? (new UserModel())->select('id, role, padukuhan_id, active')->find($userId)
                : null;

            if (! $row || (int) ($row['active'] ?? 0) !== 1 || ($row['role'] ?? '') !== 'admin') {
                session()->destroy();
                if ($request->isAJAX()) {
                    return service('response')->setStatusCode(401)
                        ->setJSON(['status' => 'error', 'success' => false, 'message' => 'Akun admin Anda tidak aktif atau berubah hak akses.', 'pesan' => 'Akun admin Anda tidak aktif atau berubah hak akses.']);
                }
                return redirect()->to('/login')->with('error', 'Akun Anda sedang dinonaktifkan atau hak akses berubah.');
            }

            $freshPadId = $row['padukuhan_id'] !== null ? (int) $row['padukuhan_id'] : null;
            if (session()->get('padukuhan_id') !== $freshPadId || ! session()->has('padukuhan_nama')) {
                $padNama = null;
                if ($freshPadId && $freshPadId > 0) {
                    $pad     = (new PadukuhanModel())->select('nama_padukuhan')->find($freshPadId);
                    $padNama = $pad['nama_padukuhan'] ?? null;
                }
                session()->set([
                    'padukuhan_id'   => $freshPadId,
                    'padukuhan_nama' => $padNama,
                ]);
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
