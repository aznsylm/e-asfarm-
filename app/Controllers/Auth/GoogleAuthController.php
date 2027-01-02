<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Services\Auth\GoogleOAuthService;

class GoogleAuthController extends BaseController
{
    public function redirect()
    {
        if (session()->get('logged_in')) {
            $role = session()->get('role');
            return redirect()->to(in_array($role, ['admin', 'superadmin'], true) ? '/admin/dashboard' : '/pengguna/dashboard');
        }

        $oauth = new GoogleOAuthService();
        if (! $oauth->isConfigured()) {
            return redirect()->to('/login')
                ->with('error', 'Login dengan Google belum dikonfigurasi. Lengkapi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET pada file .env.');
        }

        $authReq  = $oauth->createAuthorizationRequest();
        $redirect = $this->sanitizePatientRedirect((string) $this->request->getGet('redirect'));

        session()->set([
            'google_oauth_state'    => $authReq['state'],
            'google_oauth_verifier' => $authReq['verifier'],
            'google_oauth_expires'  => time() + 600, // berlaku 10 menit
            'google_oauth_redirect' => $redirect,
        ]);

        return redirect()->to($authReq['url']);
    }

    public function callback()
    {
        $error = trim((string) $this->request->getGet('error'));
        if ($error !== '') {
            $this->clearOAuthSession();
            if ($error === 'access_denied') {
                return redirect()->to('/login')->with('error', 'Login dengan Google dibatalkan.');
            }
            log_message('warning', 'Google OAuth callback error param: ' . $error);
            return redirect()->to('/login')->with('error', 'Proses masuk dengan Google gagal. Silakan coba lagi.');
        }

        $incomingState  = (string) $this->request->getGet('state');
        $incomingCode   = trim((string) $this->request->getGet('code'));
        $expectedState  = (string) session()->get('google_oauth_state');
        $codeVerifier   = (string) session()->get('google_oauth_verifier');
        $expiresAt      = (int) session()->get('google_oauth_expires');
        $targetRedirect = $this->sanitizePatientRedirect((string) session()->get('google_oauth_redirect'));

        // Hapus state OAuth segera (one-time use)
        $this->clearOAuthSession();

        if (
            $incomingCode === ''
            || $expectedState === ''
            || $codeVerifier === ''
            || ! hash_equals($expectedState, $incomingState)
            || time() > $expiresAt
        ) {
            return redirect()->to('/login')
                ->with('error', 'Sesi otorisasi Google tidak valid atau kedaluwarsa. Silakan ulangi login.');
        }

        try {
            $profile = (new GoogleOAuthService())->exchangeCodeForProfile($incomingCode, $codeVerifier);
        } catch (\Throwable $e) {
            log_message('error', 'Google OAuth callback error: ' . $e->getMessage());
            return redirect()->to('/login')
                ->with('error', 'Gagal memverifikasi akun Google Anda. Silakan coba lagi.');
        }

        // Guard 1: Blokir email SuperAdmin masuk melalui Google
        $superAdminEmail = strtolower(trim((string) env('SUPERADMIN_EMAIL', '')));
        if ($superAdminEmail !== '' && $profile['email'] === $superAdminEmail) {
            return redirect()->to('/login')
                ->with('error', 'Akun SuperAdmin wajib masuk menggunakan form Email dan Password.');
        }

        $userModel = new UserModel();
        $user      = $userModel->where('google_id', $profile['sub'])->first();
        if (! $user) {
            $user = $userModel->where('email', $profile['email'])->first();
        }

        $isNewAccount = false;

        if ($user) {
            // Guard 2: Blokir akun Admin / SuperAdmin masuk melalui Google
            if (($user['role'] ?? 'pengguna') !== 'pengguna') {
                return redirect()->to('/login')
                    ->with('error', 'Akun Admin wajib masuk menggunakan form Email dan Password.');
            }

            // Guard 3: Tolak akun yang dinonaktifkan Admin
            if (isset($user['active']) && (int) $user['active'] !== 1) {
                return redirect()->to('/login')
                    ->with('error', 'Akun Anda sedang dinonaktifkan. Silakan hubungi Admin Padukuhan.');
            }

            $updateData = [
                'google_id'     => $profile['sub'],
                'auth_provider' => 'google',
                'last_active'   => date('Y-m-d H:i:s'),
            ];
            if (! empty($profile['picture'])) {
                $updateData['avatar_url'] = $profile['picture'];
            }
            if (empty($user['full_name']) && ! empty($profile['name'])) {
                $updateData['full_name'] = mb_substr($profile['name'], 0, 100);
            }

            $userModel->update((int) $user['id'], $updateData);
            $user = $userModel->find((int) $user['id']);
        } else {
            // Pasien baru via Google -> otomatis buat akun aktif (tanpa halaman register)
            $isNewAccount = true;
            $username     = $this->generateUniqueUsername($userModel, $profile['name'], $profile['email']);

            $newId = (int) $userModel->insert([
                'username'      => $username,
                'full_name'     => mb_substr($profile['name'], 0, 100),
                'email'         => $profile['email'],
                'google_id'     => $profile['sub'],
                'avatar_url'    => $profile['picture'],
                'password'      => null,
                'role'          => 'pengguna',
                'auth_provider' => 'google',
                'padukuhan_id'  => null,
                'active'        => 1,
                'last_active'   => date('Y-m-d H:i:s'),
            ], true);

            $user = $newId > 0 ? $userModel->find($newId) : null;
            if (! $user) {
                log_message('error', 'Google OAuth gagal membuat akun pasien: ' . json_encode($userModel->errors()));
                return redirect()->to('/login')
                    ->with('error', 'Gagal membuat akun pasien dari Google. Silakan coba lagi.');
            }
        }

        session()->regenerate(true);
        session()->set([
            'user_id'       => (int) $user['id'],
            'username'      => $user['full_name'] ?: $user['username'],
            'email'         => $user['email'],
            'role'          => 'pengguna',
            'auth_provider' => 'google',
            'avatar_url'    => $user['avatar_url'] ?? null,
            'padukuhan_id'  => $user['padukuhan_id'] ?? null,
            'logged_in'     => true,
            'last_activity' => time(),
        ]);

        // Login pertama kali -> arahkan ke halaman profil; login berikutnya -> dashboard / tujuan awal
        if ($isNewAccount) {
            $profilUrl = '/pengguna/profil';
            if ($targetRedirect !== null && $targetRedirect !== '/pengguna/profil') {
                $profilUrl .= '?next=' . urlencode($targetRedirect);
            }

            return redirect()->to($profilUrl)
                ->with('success', 'Berhasil masuk dengan Google. Lengkapi profil singkat Anda terlebih dahulu.');
        }

        if ($targetRedirect !== null) {
            return redirect()->to($targetRedirect);
        }

        return redirect()->to('/pengguna/dashboard')
            ->with('success', 'Selamat datang kembali, ' . ($user['full_name'] ?: $user['username']) . '!');
    }

    private function clearOAuthSession(): void
    {
        session()->remove([
            'google_oauth_state',
            'google_oauth_verifier',
            'google_oauth_expires',
            'google_oauth_redirect',
        ]);
    }

    private function sanitizePatientRedirect(?string $target): ?string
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

    private function generateUniqueUsername(UserModel $userModel, string $name, string $email): string
    {
        $base = preg_replace('/[^a-z0-9_]+/', '', strtolower($name ?: strstr($email, '@', true))) ?? '';
        if (strlen($base) < 3) {
            $base = 'pasien';
        }
        $base = substr($base, 0, 22);

        $candidate = $base;
        for ($i = 0; $i < 10; $i++) {
            if (! $userModel->where('username', $candidate)->first()) {
                return $candidate;
            }
            $candidate = substr($base, 0, 22) . '_' . random_int(100, 9999);
        }

        return 'pasien_' . bin2hex(random_bytes(4));
    }
}
