# HTTPS Setup Guide

## Development (Localhost)
Saat development di localhost, HTTPS **TIDAK PERLU** diaktifkan.

Setting saat ini di `.env`:
```
app.forceGlobalSecureRequests = false
```

## Production (Hosting)

### Langkah 1: Install SSL Certificate
Pastikan hosting sudah punya SSL certificate. Pilihan:
- **Let's Encrypt** (Gratis) - biasanya ada di cPanel
- **Cloudflare SSL** (Gratis) - aktifkan di Cloudflare dashboard
- **SSL berbayar** dari provider hosting

### Langkah 2: Aktifkan HTTPS Enforcement
Edit file `.env` di server production:
```
app.forceGlobalSecureRequests = true
```

### Langkah 3: Update Base URL
Ganti `http://` jadi `https://` di `.env`:
```
app.baseURL = 'https://yourdomain.com/'
```

### Langkah 4: Clear Cache
Jalankan command di server:
```bash
php spark cache:clear
```

## Troubleshooting

### Mixed Content Warning
Jika ada warning "Mixed Content" di browser:
- Cek semua link gambar/CSS/JS
- Ganti `http://` jadi `https://`
- Atau pakai protocol-relative: `//domain.com/image.jpg`

### Redirect Loop
Jika terjadi redirect loop:
- Cek apakah hosting pakai reverse proxy (Cloudflare, nginx)
- Tambahkan di `.env`:
```
app.proxyIPs = ['CLOUDFLARE_IP_RANGES']
```

### SSL Not Working
- Pastikan SSL certificate sudah aktif di hosting
- Cek dengan: https://www.ssllabs.com/ssltest/
- Tunggu 5-10 menit setelah install SSL

## Keamanan Tambahan

### HTTP Strict Transport Security (HSTS)
CodeIgniter otomatis set HSTS header saat `forceGlobalSecureRequests = true`.

Browser akan:
- Selalu pakai HTTPS untuk domain ini
- Tidak bisa bypass SSL warning
- Cache setting ini selama 1 tahun

## Verifikasi
Setelah setup, cek:
1. Buka `http://yourdomain.com` → harus redirect ke `https://`
2. Cek icon gembok di browser
3. Coba login → harus tetap HTTPS
4. Cek semua halaman tidak ada mixed content warning

---

## Google OAuth 2.0 di Production (HTTPS)

### 1. Cookie Session Wajib `SameSite = Lax`
Alur redirect lintas-domain dari `accounts.google.com` kembali ke `/auth/google/callback` membutuhkan cookie session dengan `SameSite=Lax` agar `google_oauth_state` dan `PKCE verifier` tidak hilang.
- Pastikan di `.env` production:
  ```ini
  cookie.secure = true
  cookie.samesite = 'Lax'
  ```
- **Jangan** set `cookie.samesite = 'Strict'` karena akan memicu error *"Sesi otorisasi Google tidak valid atau kedaluwarsa"* saat login.

### 2. Konfigurasi `.env` Production untuk Google OAuth
Pastikan URL callback menggunakan HTTPS dan cocok persis dengan Google Auth Platform:
```ini
app.baseURL = 'https://yourdomain.com/'
GOOGLE_CLIENT_ID = 'your-client-id.apps.googleusercontent.com'
GOOGLE_CLIENT_SECRET = 'your-client-secret'
GOOGLE_REDIRECT_URI = 'https://yourdomain.com/auth/google/callback'
```

### 3. Checklist Google Auth Platform (Google Cloud Console)
1. **Authorized JavaScript origins:** tambahkan `https://yourdomain.com`
2. **Authorized redirect URIs:** tambahkan `https://yourdomain.com/auth/google/callback` (harus persis sama, termasuk `https://` dan tanpa trailing slash).
3. **Audience (Publishing Status):** ubah status aplikasi dari *Testing* ke **In Production (Published)** agar seluruh akun Gmail pasien dapat langsung login tanpa harus didaftarkan manual di *Test Users*.
4. **Mode Aplikasi:** pastikan `CI_ENVIRONMENT = production` di `.env` agar Debug Toolbar nonaktif dan performa halaman optimal.

