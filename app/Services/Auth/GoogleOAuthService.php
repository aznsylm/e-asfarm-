<?php

namespace App\Services\Auth;

class GoogleOAuthService
{
    private const AUTH_ENDPOINT     = 'https://accounts.google.com/o/oauth2/v2/auth';
    private const TOKEN_ENDPOINT    = 'https://oauth2.googleapis.com/token';
    private const USERINFO_ENDPOINT = 'https://openidconnect.googleapis.com/v1/userinfo';

    private string $clientId;
    private string $clientSecret;
    private string $redirectUri;

    public function __construct()
    {
        $this->clientId     = trim((string) env('GOOGLE_CLIENT_ID', ''));
        $this->clientSecret = trim((string) env('GOOGLE_CLIENT_SECRET', ''));

        $envRedirect = trim((string) env('GOOGLE_REDIRECT_URI', ''));
        $this->redirectUri = $envRedirect !== ''
            ? $envRedirect
            : rtrim(base_url('auth/google/callback'), '/');
    }

    public function isConfigured(): bool
    {
        return $this->clientId !== '' && $this->clientSecret !== '';
    }

    public function getRedirectUri(): string
    {
        return $this->redirectUri;
    }

    /**
     * Buat URL otorisasi Google OAuth 2.0 dengan proteksi CSRF state & PKCE S256.
     *
     * @return array{url: string, state: string, verifier: string}
     */
    public function createAuthorizationRequest(): array
    {
        if (! $this->isConfigured()) {
            throw new \RuntimeException('Konfigurasi Google OAuth belum lengkap.');
        }

        $state     = bin2hex(random_bytes(24));
        $verifier  = self::base64UrlEncode(random_bytes(32));
        $challenge = self::base64UrlEncode(hash('sha256', $verifier, true));

        $params = [
            'client_id'             => $this->clientId,
            'redirect_uri'          => $this->redirectUri,
            'response_type'         => 'code',
            'scope'                 => 'openid email profile',
            'state'                 => $state,
            'code_challenge'        => $challenge,
            'code_challenge_method' => 'S256',
            'prompt'                => 'select_account',
            'access_type'           => 'online',
        ];

        return [
            'url'      => self::AUTH_ENDPOINT . '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986),
            'state'    => $state,
            'verifier' => $verifier,
        ];
    }

    /**
     * Tukar authorization code dengan access token lalu ambil profil terverifikasi dari Google.
     *
     * @return array{sub: string, email: string, name: string, picture: ?string, email_verified: bool}
     */
    public function exchangeCodeForProfile(string $code, string $codeVerifier): array
    {
        if (! $this->isConfigured()) {
            throw new \RuntimeException('Konfigurasi Google OAuth belum lengkap.');
        }

        $tokenResp = $this->httpPostForm(self::TOKEN_ENDPOINT, [
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret,
            'code'          => $code,
            'code_verifier' => $codeVerifier,
            'grant_type'    => 'authorization_code',
            'redirect_uri'  => $this->redirectUri,
        ]);

        $accessToken = trim((string) ($tokenResp['access_token'] ?? ''));
        if ($accessToken === '') {
            $errDesc = (string) ($tokenResp['error_description'] ?? $tokenResp['error'] ?? 'Gagal memperoleh access token dari Google.');
            throw new \RuntimeException($errDesc);
        }

        $userInfo = $this->httpGetJson(self::USERINFO_ENDPOINT, $accessToken);

        $sub           = trim((string) ($userInfo['sub'] ?? ''));
        $email         = strtolower(trim((string) ($userInfo['email'] ?? '')));
        $emailVerified = filter_var($userInfo['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $name          = trim((string) ($userInfo['name'] ?? ''));
        $picture       = trim((string) ($userInfo['picture'] ?? ''));

        if ($sub === '' || $email === '') {
            throw new \RuntimeException('Profil Google tidak menyertakan identitas email yang valid.');
        }

        if (! $emailVerified) {
            throw new \RuntimeException('Email akun Google Anda belum terverifikasi. Gunakan akun Google yang sudah terverifikasi.');
        }

        return [
            'sub'            => $sub,
            'email'          => $email,
            'name'           => $name !== '' ? $name : strstr($email, '@', true),
            'picture'        => $picture !== '' ? $picture : null,
            'email_verified' => true,
        ];
    }

    private function httpPostForm(string $url, array $payload): array
    {
        $ch = curl_init($url);
        if ($ch === false) {
            throw new \RuntimeException('Ekstensi cURL gagal diinisialisasi.');
        }

        $opts = [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/x-www-form-urlencoded',
                'Accept: application/json',
            ],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ];

        $caBundle = $this->resolveCaBundle();
        if ($caBundle !== null) {
            $opts[CURLOPT_CAINFO] = $caBundle;
        }

        curl_setopt_array($ch, $opts);
        $body      = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($body === false || $curlError !== '') {
            throw new \RuntimeException('Koneksi ke server Google gagal: ' . $curlError);
        }

        $decoded = json_decode((string) $body, true);
        if (! is_array($decoded)) {
            throw new \RuntimeException('Respons token Google tidak valid (HTTP ' . $httpCode . ').');
        }

        if ($httpCode >= 400) {
            $msg = (string) ($decoded['error_description'] ?? $decoded['error'] ?? 'HTTP ' . $httpCode);
            throw new \RuntimeException('Otorisasi Google ditolak: ' . $msg);
        }

        return $decoded;
    }

    private function httpGetJson(string $url, string $bearerToken): array
    {
        $ch = curl_init($url);
        if ($ch === false) {
            throw new \RuntimeException('Ekstensi cURL gagal diinisialisasi.');
        }

        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $bearerToken,
                'Accept: application/json',
            ],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ];

        $caBundle = $this->resolveCaBundle();
        if ($caBundle !== null) {
            $opts[CURLOPT_CAINFO] = $caBundle;
        }

        curl_setopt_array($ch, $opts);
        $body      = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($body === false || $curlError !== '') {
            throw new \RuntimeException('Gagal mengambil profil Google: ' . $curlError);
        }

        $decoded = json_decode((string) $body, true);
        if (! is_array($decoded) || $httpCode >= 400) {
            throw new \RuntimeException('Gagal membaca profil pengguna Google (HTTP ' . $httpCode . ').');
        }

        return $decoded;
    }

    /** Deteksi sertifikat CA di Windows/Laragon jika php.ini belum menyetel curl.cainfo */
    private function resolveCaBundle(): ?string
    {
        $iniCa = trim((string) ini_get('curl.cainfo'));
        if ($iniCa !== '' && is_file($iniCa)) {
            return $iniCa;
        }
        $envCa = trim((string) env('CURL_CAINFO', ''));
        if ($envCa !== '' && is_file($envCa)) {
            return $envCa;
        }
        $candidates = [
            'C:/laragon/etc/ssl/cacert.pem',
            'C:/laragon/bin/php/cacert.pem',
            '/etc/ssl/certs/ca-certificates.crt',
        ];
        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }
        return null;
    }

    private static function base64UrlEncode(string $binary): string
    {
        return rtrim(strtr(base64_encode($binary), '+/', '-_'), '=');
    }
}
