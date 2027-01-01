<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class SuperAdminFilter implements FilterInterface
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

        if (user_role() !== 'superadmin') {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)
                    ->setJSON(['status' => 'error', 'success' => false, 'message' => 'Akses khusus SuperAdmin.', 'pesan' => 'Akses khusus SuperAdmin.']);
            }
            return redirect()->to('/admin/dashboard')->with('error', 'Akses khusus SuperAdmin.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
