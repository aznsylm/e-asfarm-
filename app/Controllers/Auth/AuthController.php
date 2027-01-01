<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\LoginAttemptModel;
use App\Models\UserModel;
use App\Services\Auth\GoogleOAuthService;

class AuthController extends BaseController
{
    protected $userModel;
    protected $loginAttemptModel;
    protected $maxAttempts = 5;
    protected $lockoutTime = 15; // menit

    public function __construct()
    {
        $this->userModel         = new UserModel();
        $this->loginAttemptModel = new LoginAttemptModel();
    }

    public function login()
    {
        $redirect = $this->sanitizeRedirect((string) $this->request->getGet('redirect'));
        if (session()->get('logged_in')) {
            return $this->redirectToDashboard($redirect);
        }

        $googleConfigured = (new GoogleOAuthService())->isConfigured();

        return view('auth/login', [
            'redirect'         => $redirect,
            'googleConfigured' => $googleConfigured,
        ]);
    }

    private function sanitizeRedirect(?string $target): ?string
    {
        $target = trim((string) $target);
        if ($target === '' || ! str_starts_with($target, '/') || str_starts_with($target, '//')) {
            return null;
        }
        if (preg_match('/[\r\n]/', $target) || str_contains($target, '://') || str_contains($target, '@')) {
            return null;
        }
        $allowedPrefixes = ['/pengguna/', '/admin/', '/kelas-orang-tua'];
        foreach ($allowedPrefixes as $prefix) {
            if (str_starts_with($target, $prefix)) {
                return $target;
            }
        }
        return null;
    }

    private function redirectToDashboard(?string $redirect = null)
    {
        $role = session()->get('role');
        if ($redirect !== null) {
            if (in_array($role, ['superadmin', 'admin'], true)) {
                if (str_starts_with($redirect, '/admin/')) {
                    return redirect()->to($redirect);
                }
                if (str_starts_with($redirect, '/pengguna/kelas-orang-tua')) {
                    return redirect()->to('/admin/kelola-kelas');
                }
            } elseif ($role === 'pengguna' && (str_starts_with($redirect, '/pengguna/') || str_starts_with($redirect, '/kelas-orang-tua'))) {
                return redirect()->to($redirect);
            }
        }

        return match ($role) {
            'superadmin', 'admin' => redirect()->to('/admin/dashboard'),
            default               => redirect()->to('/pengguna/dashboard'),
        };
    }

    public function attemptLogin()
    {
        $email     = strtolower(trim((string) $this->request->getPost('email')));
        $password  = (string) $this->request->getPost('password');
        $redirect  = $this->sanitizeRedirect((string) $this->request->getPost('redirect'));
        $ipAddress = $this->request->getIPAddress();
        $loginUrl  = $redirect ? '/login?redirect=' . urlencode($redirect) : '/login';

        // Validasi input ketat & to the point khusus login manual (Email & Password)
        $rules = [
            'email' => [
                'rules'  => 'required|valid_email|max_length[100]',
                'errors' => [
                    'required'    => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'max_length'  => 'Email maksimal 100 karakter.',
                ],
            ],
            'password' => [
                'rules'  => 'required|min_length[8]|max_length[128]',
                'errors' => [
                    'required'   => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 8 karakter.',
                    'max_length' => 'Password maksimal 128 karakter.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to($loginUrl)
                ->withInput()
                ->with('validation_errors', $this->validator->getErrors());
        }

        // Cek lockout brute-force
        if ($this->loginAttemptModel->isLocked($email, $ipAddress)) {
            $remainingTime = $this->loginAttemptModel->getRemainingLockTime($email, $ipAddress);
            return redirect()->to($loginUrl)
                ->withInput()
                ->with('error', "Terlalu banyak percobaan login gagal. Coba lagi dalam {$remainingTime} menit.");
        }

        // 1. Cek akun tunggal SuperAdmin dari .env (disimpan dalam bentuk hash, bukan DB)
        $superAdminEmail = strtolower(trim((string) env('SUPERADMIN_EMAIL', '')));
        $superAdminHash  = trim((string) env('SUPERADMIN_PASSWORD', ''));

        if ($superAdminEmail !== '' && $superAdminHash !== '' && hash_equals($superAdminEmail, $email)) {
            if (password_verify($password, $superAdminHash)) {
                $this->loginAttemptModel->resetAttempts($email, $ipAddress);
                session()->regenerate(true);
                session()->set([
                    'user_id'       => 0,
                    'username'      => env('SUPERADMIN_USERNAME', 'SuperAdmin'),
                    'email'         => $superAdminEmail,
                    'role'          => 'superadmin',
                    'auth_provider' => 'manual',
                    'padukuhan_id'  => null,
                    'logged_in'     => true,
                    'last_activity' => time(),
                ]);
                return $this->redirectToDashboard($redirect);
            }

            return $this->handleFailedAttempt($email, $ipAddress, $loginUrl);
        }

        // 2. Cek Admin (atau Pasien jika emergency fallback diaktifkan) dari database
        $user = $this->userModel->where('email', $email)->first();

        if ($user) {
            $role                = (string) ($user['role'] ?? 'pengguna');
            $allowManualPatient  = filter_var(env('AUTH_ALLOW_MANUAL_PATIENT_LOGIN', false), FILTER_VALIDATE_BOOLEAN);

            // Pasien wajib masuk melalui Google OAuth
            if ($role === 'pengguna' && ! $allowManualPatient) {
                return redirect()->to($loginUrl)
                    ->withInput()
                    ->with('error', 'Akun pasien masuk menggunakan tombol Masuk dengan Google di atas.');
            }

            if (! empty($user['password']) && password_verify($password, $user['password'])) {
                if (isset($user['active']) && (int) $user['active'] !== 1) {
                    return redirect()->to($loginUrl)
                        ->withInput()
                        ->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi SuperAdmin.');
                }

                $this->loginAttemptModel->resetAttempts($email, $ipAddress);
                $this->userModel->update((int) $user['id'], ['last_active' => date('Y-m-d H:i:s')]);

                $padNama = null;
                if (! empty($user['padukuhan_id'])) {
                    $pad     = (new \App\Models\PadukuhanModel())->select('nama_padukuhan')->find((int) $user['padukuhan_id']);
                    $padNama = $pad['nama_padukuhan'] ?? null;
                }

                session()->regenerate(true);
                session()->set([
                    'user_id'        => (int) $user['id'],
                    'username'       => $user['username'],
                    'email'          => $user['email'],
                    'role'           => $role,
                    'auth_provider'  => 'manual',
                    'padukuhan_id'   => $user['padukuhan_id'],
                    'padukuhan_nama' => $padNama,
                    'logged_in'      => true,
                    'last_activity'  => time(),
                ]);

                return $this->redirectToDashboard($redirect);
            }
        }

        return $this->handleFailedAttempt($email, $ipAddress, $loginUrl);
    }

    private function handleFailedAttempt(string $attemptKey, string $ipAddress, string $loginUrl)
    {
        $attempts = $this->loginAttemptModel->recordAttempt($attemptKey, $ipAddress);

        if ($attempts >= $this->maxAttempts) {
            $this->loginAttemptModel->lockAccount($attemptKey, $ipAddress, $this->lockoutTime);
            return redirect()->to($loginUrl)
                ->withInput()
                ->with('error', "Akun dikunci {$this->lockoutTime} menit karena {$this->maxAttempts}x gagal login.");
        }

        $remainingAttempts = $this->maxAttempts - $attempts;
        return redirect()->to($loginUrl)
            ->withInput()
            ->with('error', "Email atau password salah. Sisa percobaan: {$remainingAttempts}.");
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Anda berhasil keluar dari sistem.');
    }
}
