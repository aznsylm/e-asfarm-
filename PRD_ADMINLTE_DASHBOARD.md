# PRD: Audit Kritis & Penyempurnaan Dashboard AdminLTE (Pengguna, Admin/Kader & SuperAdmin)

**Versi:** 1.2 (Audit Lengkap Pengguna, Admin & SuperAdmin — Menunggu Instruksi Eksekusi)  
**Tanggal:** 24 Desember 2026  
**Framework UI:** Tetap **AdminLTE 3 (Bootstrap 4)** — Selaras Warna **Deep Navy (`#13253A`) + Cerulean Blue (`#0E7AE6`)**  
**Fokus Utama:** Perbaikan Bug Kritis Dashboard Pengguna, Keamanan Aksi Hapus, Pemecahan File Raksasa, dan Kemudahan Akses Mobile

---

## 1. Hasil Audit Kritis (Temuan Nyata dari Kode)

Audit dilakukan langsung pada seluruh 45 file view AdminLTE serta controller terkait (`UsersController.php`, `Admin\Dashboard.php`, `Monitoring*Controller.php`). Berikut masalah nyata yang ditemukan:

### A. Bug Kritis pada Dashboard Pengguna (`UsersController.php` & `app/Views/users/*`)
1. **Salah Logika Medis pada Alert Berat Badan Balita (`UsersController.php:89`):**
   - Kode mengecek `berat_badan < 10` **tanpa mempertimbangkan usia anak**. Bayi sehat usia 0–12 bulan (normal 5–9 kg) akan selalu menerima peringatan merah *"Berat badan kurang"*.
2. **Alert Vitamin A Balita & Hampir Seluruh Alert Remaja Mati Total (`UsersController.php:92, 127-135`):**
   - `vitamin_a == 'tidak'` tidak cocok dengan kolom DB (`0`/`1`), sehingga alert Vitamin A tidak pernah muncul.
   - Alert Remaja mengecek `dapat_ttd == 'ya'`, `minum_ttd == 'tidak'`, `ada_gejala_anemia == 'ya'`, dan `$gayaHidup['frekuensi_sarapan']` — padahal di DB kolomnya bertipe `0`/`1`, `gejala_anemia` (JSON), dan `kebiasaan_sarapan` berada di tabel `suplementasi`, bukan `gaya_hidup`. Akibatnya alert remaja **tidak pernah berjalan**.
3. **Bug Nomor WA Bidan Silvia (`users/hubungi-kami.php:92`):**
   - Link masih tertulis `https://wa.me/62088233780554` (ada angka `0` setelah `62`) → ditolak WhatsApp.
   - Format nomor HP Admin Padukuhan (`ltrim(..., '0')`) juga belum menangani format `+62`, `62`, atau spasi/strip.
4. **Bug `padukuhan_id` & Kategori saat Pengguna Kirim Artikel (`UsersController.php:440-455`):**
   - `tambahArtikel()` tidak mengisi `padukuhan_id` milik pengguna dan tidak menyinkronkan tabel `article_categories`, sehingga artikel kiriman warga berisiko **tidak muncul di daftar moderasi Admin Padukuhan** dan tidak tampil di filter kategori publik.
5. **Bug `lastVisit` Tidak Mengambil Tanggal Terbaru (`UsersController.php:75, 112`):**
   - Menggunakan `if (!$lastVisit)` sehingga jika warga punya lebih dari 1 kategori (mis. Ibu Hamil + Balita), tanggal kunjungan yang lebih baru bisa tertimpa tanggal lama.
6. **Tidak Ada Fitur Profil & Ganti Password Mandiri:**
   - Warga maupun Admin tidak memiliki halaman untuk mengubah password atau memperbarui profil dasar secara mandiri.
7. **Bug jQuery Ganda, Ikon Hilang & Class Bootstrap 5 di `users/artikel-saya.php`:**
   - Memuat `jquery-3.6.0.min.js` di dalam `@section('content')` padahal `user_layout.php` sudah memuat jQuery di bawah — menyebabkan jQuery dimuat 2x dan menimpa instance Bootstrap/CSRF.
   - Memakai `<i class="bi bi-plus-circle">` (Bootstrap Icons tidak dimuat di AdminLTE, seharusnya Font Awesome `fas fa-plus-circle`) dan `class="form-select"` (Bootstrap 5, tidak ada di Bootstrap 4 AdminLTE → dropdown tampil polos).
   - Tombol **Hapus** hanya muncul saat status `rejected` (warga tidak bisa membatalkan/menghapus artikel berstatus `pending`).
   - CDN `ckeditor 4.22.1` memunculkan banner merah peringatan versi EOL.
8. **Bug Accordion Bootstrap 5 di `users/monitoring-remaja.php`:**
   - Memakai `accordion-item`, `accordion-header`, `accordion-body`, `data-bs-parent`, dan `badge bg-success` (sintaks Bootstrap 5) di dalam AdminLTE Bootstrap 4 → accordion kehilangan border/padding dan collapse parent tidak bekerja.
9. **Data KPSP & Swamedikasi Tidak Ditampilkan di `users/monitoring-balita.php`:**
   - `UsersController::monitoringBalita()` sudah mengambil data `kpsp` dan `swamedikasi`, tetapi view `monitoring-balita.php` lupa merendernya sehingga orang tua tidak bisa melihat hasil skrining KPSP & swamedikasi anaknya.
   - `monitoring-balita.php` & `monitoring-remaja.php` juga hanya menampilkan 1 kartu lebar penuh "Total Kunjungan" (tidak ada kartu ringkasan BB/TB/LK/TD terakhir seperti di `monitoring.php` Ibu Hamil), dan empty state ketiga halaman monitoring tidak seragam.

### B. Bug & Celah pada Dashboard Admin & SuperAdmin
7. **Bug `Dashboard::getAuthUser()` untuk Super Admin (`Admin/Dashboard.php:391-400`):**
   - Masih memanggil `auth()->user()` (Shield — selalu `null`) lalu `userModel->find(0)` yang hasilnya `null`, sehingga artikel yang dibuat Super Admin tercatat atas nama fallback `'Admin'` (`id = 1`), bukan `'Nurul | Super Admin'`.
8. **6 Aksi Hapus Monitoring Masih Memakai HTTP `GET` (Tanpa Proteksi CSRF):**
   - `ibu-hamil.php`, `balita.php`, `remaja.php` (`delete-monitoring`) dan `riwayat.php`, `riwayat-balita.php`, `riwayat-remaja.php` (`delete-kunjungan`) masih menggunakan `<a href="...">`.
9. **XSS Minor di Navbar (`user_layout.php:62`):**
   - `<?= session()->get('username') ?>` belum dibungkus `esc(...)`.

### C. Masalah Struktur File, UX & Kerapian AdminLTE
10. **File Monolitik Terlalu Besar:**
    - `app/Views/admin/modals.php` (**33.1 KB**) menggabungkan semua modal (Pengguna, Artikel, FAQ, Poster, Modul) dalam 1 file dan di-`include` di semua halaman `kelola-*` — memuat HTML & JS yang tidak dibutuhkan di setiap halaman.
    - `user-detail.php` (**35.2 KB**) dan form `input-*.php` (**25–28 KB**) terlalu panjang dan sulit dirawat.
11. **Dashboard Pengguna Kurang Informatif & Ada Area Kosong:**
    - Kartu `small-box` hanya menampilkan ikon `✓` atau `✗` tanpa ringkasan data nyata (usia kehamilan, jumlah kunjungan, status artikel).
    - Baris bawah hanya berisi 1 kartu `col-lg-6` ("Informasi Kesehatan" statis), menyisakan separuh kanan layar kosong.
12. **Logo Sidebar Kebesaran & Rusak saat Mini-Collapse:**
    - `adminlte_layout.php:84` & `user_layout.php:81` memaksa logo `200px × 120px` dengan kotak putih besar — terlalu tinggi dan terpotong saat sidebar di-collapse.
13. **Notifikasi & Kode Debug Berantakan:**
    - Terdapat **21 `alert()` bawaan browser** dan **15 `console.log()` debug** di seluruh halaman kelola AdminLTE.
14. **Ketidakselarasan Visual Ringan:**
    - Favicon di kedua layout AdminLTE masih memakai `E-Asfarm-Logo.png` (belum `favicon.svg`), dan warna `user_layout.php` masih teal lama (`#047d78`).

---

## 2. Ruang Lingkup Perbaikan (Tetap 100% AdminLTE 3)

### 2.1 Penyempurnaan Dashboard Pengguna (`/pengguna/*`)
1. **Perbaikan Logika Alert Kesehatan (`UsersController::dashboard()`):**
   - **Ibu Hamil:** Pertahankan cek TD (`>= 140/90`), LILA (`< 23.5`), keluhan anemia, dan HPL `<= 14 hari` (perbaiki pembacaan data agar null-safe).
   - **Balita:** Perbaiki cek `vitamin_a` (`(int) $gizi['vitamin_a'] === 0`), imunisasi, dan keluhan demam/diare. **Hapus aturan keliru `berat_badan < 10`** (ganti dengan informasi ringkas BB terakhir + saran cek KMS/kurva pertumbuhan bersama kader agar tidak menyesatkan orang tua bayi).
   - **Remaja:** Cocokkan dengan skema DB asli (`dapat_ttd == 1 && minum_ttd == 0`, `gejala_anemia` JSON non-kosong, `kebiasaan_sarapan` di tabel suplementasi, TD `>= 140/90`).
   - **Kunjungan Terakhir (`$lastVisit`):** Ambil tanggal paling baru (`max`) di antara ketiga kategori.
2. **Dashboard Pengguna yang Lebih Informatif (`users/dashboard.php`):**
   - Kartu status monitoring menampilkan **ringkasan nyata** (contoh: *"4 Kunjungan · Terakhir 12 Des"* atau *"Belum terdaftar"*), bukan sekadar ikon `✓`/`✗`.
   - Isi area kanan yang sebelumnya kosong dengan **Ringkasan Artikel Saya** (total draft/pending/disetujui + tombol *"Tulis Artikel"*) dan **Pintasan Cepat** (Kalkulator HPL/IMT, Panduan Etnomedisin, Hubungi Kader).
3. **Fitur Baru: Profil & Ganti Password Mandiri (`/pengguna/profil` & `/admin/profil`):**
   - Memungkinkan pengguna & admin mengubah nama lengkap, nomor HP, dan mengganti password sendiri (dengan validasi password lama + minimal 8 karakter + CSRF).
   - *Siap untuk Google OAuth (Tahap Berikutnya):* Logika profil & ganti password dirancang modular sehingga saat fitur Login/Register Google ditambahkan nanti, akun berbasis Google tetap kompatibel (mis. dapat mengatur password lokal tanpa bentrok dengan autentikasi Google).
4. **Perbaikan Artikel Pengguna (`UsersController::tambahArtikel()` & `ubahArtikel()`):**
   - Otomatis mengisi `padukuhan_id` dari profil user dan melakukan `syncCategories()` agar sinkron dengan moderasi Admin Padukuhan dan filter kategori publik.
5. **Perbaikan `users/hubungi-kami.php`:**
   - Perbaiki nomor WA Bidan Silvia (`6288233780554`) dan buat helper normalisasi nomor WA (`format_wa_phone()`) agar semua link WA Admin Padukuhan tidak pernah rusak.
6. **Perbaikan `users/artikel-saya.php`, `users/monitoring-balita.php`, & `users/monitoring-remaja.php`:**
   - `artikel-saya.php`: hapus jQuery ganda (pindahkan script ke `@section('scripts')`), ganti `bi-plus-circle` → `fas fa-plus-circle`, ganti `form-select` → `form-control`, izinkan hapus artikel berstatus `pending` & `rejected`, dan ganti `alert()` ke Toast AdminLTE.
   - `monitoring-remaja.php`: perbaiki struktur accordion & badge ke Bootstrap 4 (`.card`, `.card-body`, `data-parent`, `badge-success`) + tambahkan 4 kartu ringkasan parameter terakhir (BB, TB, TD, Total Kunjungan).
   - `monitoring-balita.php`: tampilkan data **Skrining KPSP** dan **Swamedikasi** yang selama ini tersembunyi + tambahkan 4 kartu ringkasan parameter terakhir (BB, TB, Lingkar Kepala, Total Kunjungan).
   - Seragamkan empty state & ubah tombol export PDF/Excel dari `<button onclick>` menjadi `<a href>` yang aksesibel.

### 2.2 Penyempurnaan Dashboard Admin & SuperAdmin (`/admin/*`)
1. **Fix `Dashboard::getAuthUser()`:** Baca langsung dari `session()` (`user_id`, `username`, `email`, `role`) — hapus seluruh sisa panggilan `auth()->user()` / `auth()->id()` dari Shield di semua controller Admin & Monitoring.
2. **Ubah 6 Route & Tombol Hapus Monitoring ke `POST` (+ CSRF):**
   - `Routes.php` + 6 view monitoring (`ibu-hamil.php`, `balita.php`, `remaja.php`, `riwayat.php`, `riwayat-balita.php`, `riwayat-remaja.php`) diubah dari `<a href>` (`GET`) menjadi form `POST` (atau modal konfirmasi + `POST`) agar terlindungi penuh oleh CSRF.
3. **Pecah `app/Views/admin/modals.php` (33 KB) menjadi Partials Modular:**
   - `app/Views/admin/partials/modal_pengguna.php`
   - `app/Views/admin/partials/modal_artikel.php`
   - `app/Views/admin/partials/modal_faq.php`
   - `app/Views/admin/partials/modal_poster.php`
   - `app/Views/admin/partials/modal_modul.php`
   - Setiap halaman `kelola-*.php` hanya memuat modal yang memang digunakannya.
4. **Ganti `alert()` & Hapus `console.log()` Debug:**
   - Ganti 21 `alert()` bawaan browser menjadi notifikasi toast AdminLTE (`$(document).Toasts('create', ...)`) atau alert inline yang rapi, dan hapus seluruh `console.log()` debug.
5. **Quick Action & Navigasi AdminLTE Lebih Rapi:**
   - Rapikan logo sidebar di `adminlte_layout.php` & `user_layout.php` (`height: 52px`, otomatis menyusut rapi saat `.sidebar-collapse`).
   - Escape seluruh output `username` dengan `esc()`.
   - Sinkronkan favicon ke `favicon.svg` + `favicon.ico`.
   - Selaraskan aksen warna `user_layout.php` & `adminlte_layout.php` dengan **Deep Navy (`#13253A`) + Cerulean Blue (`#0E7AE6`)** (tetap 100% komponen & layout standar AdminLTE 3!).
   - Tambahkan breadcrumb konsisten & tombol **Kembali ke Situs Publik** yang jelas di navbar.

---

## 3. Rencana Eksekusi Bertahap

| Fase | Ruang Lingkup | File Utama |
|---|---|---|
| **Fase A** | Perbaikan Bug Kritis Backend (Alert Pengguna, `lastVisit`, `tambahArtikel` padukuhan/kategori, `Dashboard::getAuthUser()`, hapus sisa Shield `auth()`, helper WA) | `UsersController.php`, `Admin/Dashboard.php`, `Monitoring*Controller.php`, `auth_helper.php` |
| **Fase B** | Keamanan Hapus `POST` + CSRF pada 6 halaman monitoring + Fitur **Profil & Ganti Password** untuk Pengguna & Admin | `Routes.php`, 6 view monitoring, `ProfileController.php` *(baru)*, view profil |
| **Fase C** | Rapikan Layout AdminLTE (`adminlte_layout.php`, `user_layout.php` — logo sidebar, collapse, favicon, `esc()`, warna selaras, Toast helper) & upgrade `users/dashboard.php` + `users/hubungi-kami.php` | `layouts/adminlte_layout.php`, `layouts/user_layout.php`, `users/*` |
| **Fase D** | Pecah `admin/modals.php` menjadi 5 partial modular, ganti `alert()` ke Toast AdminLTE, dan bersihkan 15 `console.log()` debug | `admin/partials/modal_*.php`, `admin/kelola-*.php` |
| **Fase E** | Uji penuh seluruh file (`php -l`), cek 3 role (SuperAdmin, Admin Padukuhan, Pengguna), dan verifikasi mobile responsiveness | Semua file terkait |

---

## 4. Kriteria Keberhasilan
- [ ] Alert kesehatan di Dashboard Pengguna akurat sesuai skema DB (tidak ada lagi false alarm BB < 10 kg untuk bayi, alert Vitamin A & Remaja benar-benar berfungsi).
- [ ] Artikel kiriman pengguna otomatis tercatat `padukuhan_id` & kategorinya sehingga bisa dimoderasi Admin Padukuhan.
- [ ] SuperAdmin bisa membuat artikel dengan identitas author yang benar (`Nurul | Super Admin`).
- [ ] Seluruh aksi hapus monitoring menggunakan `POST` + CSRF (0 aksi delete via `GET`).
- [ ] Pengguna & Admin bisa mengganti password secara mandiri.
- [ ] Sidebar AdminLTE rapi saat terbuka maupun mini-collapse di desktop & mobile, 0 `console.log()` debug, dan 0 `php -l` error.

---

## 5. Keputusan Final User & Catatan Roadmap

### Keputusan Terkonfirmasi
1. **Warna Aksen AdminLTE:** Navbar, sidebar aktif, dan tombol utama `adminlte_layout.php` & `user_layout.php` diselaraskan ke **Deep Navy (`#13253A`) + Cerulean Blue (`#0E7AE6`)** agar menyatu dengan halaman publik (tetap 100% komponen standar AdminLTE 3).
2. **Profil & Ganti Password Mandiri:** Disetujui untuk Pengguna & Admin (tidak berlaku untuk SuperAdmin yang kredensialnya dikelola via `.env`).

### Catatan Roadmap Tahap Berikutnya (Di Luar Eksekusi Sekarang)
- **Login & Register dengan Google (Google OAuth 2.0):** Direncanakan untuk pengembangan selanjutnya. Pada tahap PRD ini belum dieksekusi, namun struktur autentikasi & halaman profil dijaga tetap bersih agar siap diintegrasikan (penambahan kolom `google_id` / `avatar` / `auth_provider` dan pendaftaran warga mandiri via Google di fase terpisah).
