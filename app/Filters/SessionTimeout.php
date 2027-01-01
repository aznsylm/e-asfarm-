<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class SessionTimeout implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Cek apakah user sudah login (custom session auth)
        if (! $session->get('logged_in')) {
            return;
        }

        $lastActivity = $session->get('last_activity');
        $timeout      = (int) (env('app.sessionTimeout') ?: 1800); // default 30 menit

        // Jika last_activity ada dan sudah timeout
        if ($lastActivity && (time() - $lastActivity > $timeout)) {
            $session->destroy();
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)->setJSON([
                    'status'  => 'error',
                    'success' => false,
                    'message' => 'Sesi Anda telah berakhir. Silakan login kembali.',
                    'pesan'   => 'Sesi Anda telah berakhir. Silakan masuk kembali.',
                ]);
            }
            return redirect()->to('/login')->with('error', 'Sesi Anda telah berakhir karena tidak ada aktivitas. Silakan login kembali.');
        }

        // Update last activity time
        $session->set('last_activity', time());
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
