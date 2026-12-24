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
        if (!$session->get('logged_in')) {
            return;
        }

        $lastActivity = $session->get('last_activity');
        $timeout = (int) (env('app.sessionTimeout') ?: 1800); // default 30 menit

        // Jika last_activity ada dan sudah timeout
        if ($lastActivity && (time() - $lastActivity > $timeout)) {
            $session->destroy();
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
