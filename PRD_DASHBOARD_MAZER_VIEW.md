# PRD Pembaruan Tampilan Dashboard (Mazer Bootstrap 5) — E-Asfarm

**Status:** Finalisasi PRD (Belum Mulai Implementasi)  
**Target Pembaca:** Pemilik Project & AI Agent Pelaksana  
**Cakupan:** 100% lapisan View, Layout, Partial, CSS, dan JS UI Dashboard **SuperAdmin**, **Admin Padukuhan**, dan **Pasien (Pengguna)**  
**Batasan Keras (Zero Breaking Change):** **DILARANG** mengubah logika bisnis di `app/Controllers/`, `app/Models/`, `app/Services/`, `app/Filters/`, `app/Config/Routes.php`, autentikasi (Google OAuth & Manual), maupun skema database.

---

## 1. Tujuan & Keputusan Final

1. Mengganti tampilan dashboard lama (**AdminLTE 3 / Bootstrap 4**) menjadi **Mazer (Bootstrap 5.3)** agar menyatu dengan halaman publik E-Asfarm (`#0E7AE6` Cerulean Blue, `#13253A` Deep Navy, latar terang bersih `#F4F7FB`, font `Red Hat Display` + `Nunito Sans`).
2. **Keputusan Warna Sidebar (Terkonfirmasi):**
   - **SuperAdmin & Admin Padukuhan (`adminlte_layout.php`):** Sidebar **Deep Navy (`#13253A`)**, header logo putih bersih (`#FFFFFF`), item aktif **Cerulean Blue (`#0E7AE6`)** teks putih.
   - **Pasien / Pengguna (`user_layout.php`):** Sidebar **Putih Bersih (`#FFFFFF`)** dengan border kanan `1px solid #E5ECF5`, item aktif **Cerulean Blue (`#0E7AE6`)** teks putih.
3. **File Preview Sementara:** `public/preview-mazer.html` dan `public/preview-tabler.html` **dihapus pada awal Fase 1**.
4. **Antarmuka Tenang & Ramah Pengguna Awam:** pangkas warna mencolok, pangkas ikon dekoratif, gunakan narasi singkat Bahasa Indonesia yang jelas, dan seragamkan seluruh notifikasi ke **Toast** + **Modal Konfirmasi Global**.

---

## 2. Fakta Audit Codebase Saat Ini (Baseline)

| Komponen | Jumlah Eksisting | Catatan Kritis untuk Pelaksana |
|---|---:|---|
| Layout Utama | 2 | `app/Views/layouts/adminlte_layout.php` & `app/Views/layouts/user_layout.php` (**NAMA FILE WAJIB TETAP** agar 45 view tidak putus `$this->extend()`) |
| View Admin & SuperAdmin | 36 | 10 admin inti, 19 monitoring, 1 running text, 6 Kelas Orang Tua admin |
| View Pasien (Pengguna) | 9 | Dashboard, Profil, 3 Monitoring, Artikel Saya, Hubungi Kami, 2 Kelas Orang Tua peserta |
| Partial Modal Admin | 5 | `app/Views/admin/modals/{pengguna,artikel,faq,poster,modul}.php` |
| View Pager | 1 | `app/Views/Pagers/bootstrap_pagination.php` |
| File JS Dashboard | 6 | `admin-dashboard.js`, `admin-tab.js`, `modul-handler.js`, `kelas-orang-tua.js`, `monitoring-wizard.js`, `form-guard.js` |
| Atribut BS4 `data-toggle=` | 36 titik | Wajib migrasi ke `data-bs-toggle=` |
| Atribut BS4 `data-dismiss=` | 47 titik | Wajib migrasi ke `data-bs-dismiss=` |
| Tombol `class="close"` | 29 titik | Wajib migrasi ke `<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>` |
| Badge BS4 `badge-*` | 95 titik | Wajib dijembatani di `mazer-compat.css`, lalu dimigrasi ke soft badge Mazer |
| `input-group-append/prepend` | 6 titik | Hapus wrapper; letakkan tombol/ikon langsung di dalam `.input-group` |
| Editor `summernote-bs4` | 1 file | `app/Views/kelas_orang_tua/admin/kelola_modul.php` — wajib naik ke `summernote-bs5` |
| Pemanggilan jQuery `.modal()` | 17 titik | Tetap muat jQuery 3.6 **sebelum** `bootstrap.bundle.min.js` agar `.modal('show'/'hide')` tetap jalan |
| Blok `.alert.alert-*` inline | 48 titik | Seluruh flash/notifikasi aksi wajib pindah ke **Toast Terpusat** |
| Popup `alert()` / `Swal` JS | 27 titik | Wajib diganti ke `window.showToast(...)` dan `window.showConfirm(...)` |
| Ikon `<i class="fa*/bi*">` | 448 titik | Target akhir **< 120 ikon fungsional** dan 100% **Bootstrap Icons (`bi`)** |
| Inline `style="..."` | 173 titik | Pindahkan ke `public/assets/css/dashboard/mazer-easfarm.css` |

---

## 3. Spesifikasi Desain Ketat (Anti-AI-Slop & Ramah Pengguna)

### A. Design Tokens Warna (`public/assets/css/dashboard/mazer-easfarm.css`)
```css
:root {
  --mz-bg: #F4F7FB;           /* Latar halaman utama */
  --mz-surface: #FFFFFF;      /* Latar kartu & modal */
  --mz-border: #E5ECF5;       /* Hairline border kartu/tabel */
  --mz-navy: #13253A;         /* Sidebar Admin/SuperAdmin & heading */
  --mz-navy-hover: #1D3552;   /* Hover item sidebar Admin */
  --mz-primary: #0E7AE6;      /* Satu-satunya warna aksen utama */
  --mz-primary-hover: #0B63BE;
  --mz-primary-soft: #EAF3FE;
  --mz-text: #1E293B;         /* Teks utama & angka KPI (WAJIB netral gelap) */
  --mz-muted: #64748B;        /* Teks sekunder / caption */
  --mz-radius: 12px;
  --mz-sidebar-w: 268px;
}
```

### B. Aturan Ketat Warna Teks & Badge (Agar Tidak Memusingkan)
1. **Teks biasa, judul card, label form, dan angka KPI wajib berwarna gelap netral (`#1E293B`)** — dilarang memberi warna pelangi (`text-info`, `text-purple`, `text-warning`, `text-success`) pada teks/angka biasa.
2. **Dilarang memakai badge warna solid mencolok** (`bg-primary`, `bg-warning`, `bg-info`, `bg-danger` penuh) secara bertumpuk dalam 1 baris tabel.
3. **Gunakan 4 kelas Soft Badge standar di seluruh dashboard:**
   - `.mz-badge-neutral` (`bg: #F1F5F9`, `color: #334155`) -> kategori, role, metode login (`Google` / `Manual`), label informasi umum.
   - `.mz-badge-success` (`bg: #DCFCE7`, `color: #166534`) -> `Aktif`, `Terbit`, `Lulus`, `Selesai`.
   - `.mz-badge-warning` (`bg: #FEF3C7`, `color: #92400E`) -> `Menunggu`, `Belum Memilih Padukuhan`, `Perlu Pantau`.
   - `.mz-badge-danger` (`bg: #FEE2E2`, `color: #991B1B`) -> `Nonaktif`, `Ditolak`, `Risiko Tinggi`.
4. **Tanpa bayangan tebal & tanpa gradien AI:** kartu cukup `border: 1px solid var(--mz-border)` + `border-radius: 12px`, tanpa `box-shadow` tebal, tanpa `bg-gradient-*`, tanpa *glassmorphism*.

### C. Aturan Ketat Ikon (Target: 448 -> < 120 Ikon)
| Lokasi | Aturan |
|---|---|
| Menu utama Sidebar | **BOLEH** (1 ikon Bootstrap Icons per item utama) |
| Submenu Sidebar | **TANPA IKON** (cukup teks rapi dengan indentasi) |
| Tombol aksi kecil ikon-only di tabel (`Detail`, `Edit`, `Hapus`) | **BOLEH** (wajib punya `title` dan `aria-label`) |
| Burger menu mobile & tombol tutup modal | **BOLEH** |
| Judul Card / Header Section | **DILARANG** pakai ikon |
| Tombol teks jelas (`Simpan`, `Batal`, `Kembali`, `Cari`, `Reset`, `Terapkan`) | **DILARANG** pakai ikon |
| Label form, breadcrumb, badge status, empty state | **DILARANG** pakai ikon |
| Kartu KPI (angka ringkasan) | **TANPA KOTAK IKON WARNA-WARNI** — cukup label ringkas + angka besar gelap + keterangan pendek (atau maksimal 1 ikon monokrom abu halus jika benar-benar membantu) |
| Emoji (`🚀`, `✨`, `💡`, `🎉`) | **DILARANG KERAS** di seluruh UI |

> **Aturan Transisi Library Ikon (KRITIS):**  
> Selama **Fase 1, Fase 2, dan Fase 3A**, **Bootstrap Icons (`1.11.3`)** dimuat **berdampingan** dengan **Font Awesome 5** agar ikon pada halaman yang belum dimigrasi tidak hilang menjadi kotak kosong. **Font Awesome 5 baru boleh dicabut di akhir Fase 3B** setelah hasil grep `fa[srb]? fa-` di seluruh 45 view + 5 partial modal = **0**.

### D. Aturan Copywriting Bahasa Indonesia (Singkat & Jelas)
- **Judul halaman:** 2–4 kata langsung ke fungsi (`Kelola Pasien`, `Profil Saya`, `Laporan Monitoring`, `Kelas Orang Tua`).
- **Subjudul:** Maksimal 1 kalimat pendek fungsional; **hapus** jika judul sudah menjelaskan isinya.
- **Tombol aksi:** Kata kerja + objek (`Tambah Pasien`, `Simpan Perubahan`, `Unduh PDF`, `Atur Wilayah`).
- **Istilah wajib konsisten:** `Padukuhan`, `Pasien` (konteks layanan kesehatan), `Peserta` (khusus Kelas Orang Tua).
- **Dilarang:** bahasa promosi/AI (*"ekosistem terpadu"*, *"revolusioner"*, *"solusi cerdas"*), kalimat pembuka panjang 3–4 baris di atas tabel, dan tanda seru berlebihan.

---

## 4. Kontrak Sistem Toast & Modal Konfirmasi Global

### A. Komponen Toast (`app/Views/layouts/partials/toast.php`)
- Di-include di **kedua layout** (`adminlte_layout.php` & `user_layout.php`).
- Posisi: `position-fixed top-0 end-0 p-3` (`z-index: 1090`); pada layar `< 576px` lebar penuh di atas (`left: 0; right: 0;`).
- **Otomatis membaca CI4 Flashdata** saat halaman dimuat:
  - `session()->getFlashdata('success')` -> Toast hijau lembut
  - `session()->getFlashdata('error')` -> Toast merah lembut
  - `session()->getFlashdata('warning')` -> Toast kuning lembut
  - `session()->getFlashdata('info')` -> Toast biru lembut
  - `session()->getFlashdata('errors')` (array validasi) -> digabung ringkas ke Toast merah lembut
- **API JavaScript Global (`public/assets/js/dashboard-core.js`):**
  ```js
  window.showToast(type, message, options = { delay: 4500 })
  // type: 'success' | 'error' | 'warning' | 'info'
  ```
- **Pengecualian Inline Info (Terukur):**
  - Banner inline tipis 1 baris (latar lembut + garis kiri 3px, tanpa ikon ramai) **hanya** boleh dipakai untuk kondisi **persisten yang menuntut aksi user** (contoh: *"Padukuhan belum dipilih"* di `users/profil.php` atau error validasi tepat di bawah field input).
  - Seluruh `.alert` flashdata sukses/gagal di 45 view **wajib dihapus** karena sudah ditangani otomatis oleh `toast.php`.

### B. Modal Konfirmasi Global (`app/Views/layouts/partials/confirm_modal.php`)
- Menggantikan seluruh `window.confirm(...)` bawaan browser untuk aksi hapus, tolak artikel, atau nonaktifkan akun.
- **API JavaScript Global (`public/assets/js/dashboard-core.js`):**
  ```js
  window.showConfirm({
    title: 'Hapus Pasien?',
    message: 'Data akun ini akan dihapus permanen.',
    confirmText: 'Ya, Hapus',
    cancelText: 'Batal',
    variant: 'danger', // 'danger' | 'primary' | 'warning'
    onConfirm: async () => { ... }
  });
  ```

---

## 5. Kontrak Keamanan, CSRF, Kompatibilitas & Mobile

### A. `public/assets/js/dashboard-core.js` (Wajib Ada di Kedua Layout)
1. **CSRF Auto-Injector (WAJIB UTUH):**
   - Membaca `<meta name="csrf-name">` dan `<meta name="csrf-token">`.
   - Mendaftarkan `$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrfToken } })`.
   - Membungkus `window.fetch` untuk menyuntikkan header `X-CSRF-TOKEN` pada semua request selain `GET`/`HEAD`.
   - Listener `submit` (capture phase) yang menyuntikkan `<input type="hidden" name="{csrfName}" value="{csrfToken}">` pada setiap `<form method="post">` yang belum memilikinya.
2. **Double-Submit Guard Aman:**
   - Cek `if (!form.checkValidity()) return;` **sebelum** men-disable tombol submit, agar tombol tidak pernah macet saat validasi HTML5 gagal!
   - Nonaktifkan tombol submit selama request berlangsung dengan teks `"Menyimpan..."` (tanpa ikon spinner FA yang bisa hilang).
3. **Sidebar Mobile Drawer (`< 992px`):**
   - Toggle class `.open` pada `#mzSidebar` & `#mzBackdrop`, kunci `overflow` body saat terbuka, tutup saat klik backdrop atau tekan `Escape`.
4. **Helper `window.showToast` & `window.showConfirm`.**

### B. `public/assets/css/dashboard/mazer-compat.css` (Jembatan Anti-Rusak Fase 1–3A)
Wajib memetakan class BS4 & AdminLTE berikut agar **0 halaman rusak** saat `adminlte.min.css` dilepas di Fase 1:
- **AdminLTE:** `.small-box`, `.info-box`, `.info-box-icon`, `.info-box-content`, `.callout`, `.callout-info`, `.callout-warning`, `.callout-danger`, `.card-outline`, `.card-primary`, `.card-tools`, `.btn-xs`, `.elevation-*`.
- **Bootstrap 4:** `.form-group` (`margin-bottom: 1rem`), `.badge-primary/secondary/success/danger/warning/info/light/dark`, `.ml-*`/`.mr-*`, `.pl-*`/`.pr-*`, `.float-left`/`.float-right`, `.text-left`/`.text-right`, `.btn-block`, `.custom-control`, `.custom-switch`, `.close`, `.input-group-append`/`.input-group-prepend`.
- Pada **akhir Fase 3B**, seluruh class BS4/AdminLTE sudah dimigrasi sehingga `mazer-compat.css` dapat dipangkas habis atau dihapus.

### C. Keamanan Output & Role
- Semua variabel output tetap di-escape via `esc(...)`.
- `app/Views/admin/modals/pengguna.php` tetap memakai proyeksi `$safeUsers` (dilarang menampilkan `password` atau `google_id`).
- Pembatasan menu sidebar SuperAdmin vs Admin Padukuhan vs Pasien tetap identik 100% dengan `AdminFilter`, `AuthFilter`, dan `KelasOrangTuaFilter`.

### D. Standar Mobile (`360px+`)
- Input form minimal `font-size: 16px` di layar `< 576px` (mencegah auto-zoom iOS).
- Target sentuh tombol aksi minimal `38px × 38px`.
- Semua tabel dibungkus `.table-responsive`; tidak ada horizontal scroll pada `body`.

---

## 6. Rencana Eksekusi Bertahap (5 Sub-Tahap Terukur)

### Pra-Fase — Checkpoint Keamanan
- Cek `git status` dan pastikan ada titik aman sebelum mulai mengedit.
- Hapus file preview sementara: `public/preview-mazer.html` dan `public/preview-tabler.html`.

### Fase 1 — Pondasi Mazer BS5, Toast/Confirm & 3 Halaman Utama
**File Baru:**
1. `public/assets/css/dashboard/mazer-easfarm.css`
2. `public/assets/css/dashboard/mazer-compat.css`
3. `public/assets/js/dashboard-core.js`
4. `app/Views/layouts/partials/toast.php`
5. `app/Views/layouts/partials/confirm_modal.php`

**File Dimodifikasi:**
6. `app/Views/layouts/adminlte_layout.php` -> Mazer BS5 (Sidebar Deep Navy `#13253A`, Topbar ringkas, Toast + Confirm Modal, BS5 + jQuery 3.6 + Bootstrap Icons + FA5 sementara)
7. `app/Views/layouts/user_layout.php` -> Mazer BS5 (Sidebar Putih Bersih `#FFFFFF`, Topbar ringkas, Toast + Confirm Modal)
8. `app/Views/admin/dashboard.php` -> Tampilan Mazer tenang (SuperAdmin & Admin Padukuhan)
9. `app/Views/users/dashboard.php` -> Tampilan Mazer ramah HP (Pasien)
10. `app/Views/users/profil.php` -> Form Profil Saya Mazer BS5 (alert flash -> Toast, info Padukuhan belum dipilih tetap inline tipis)

**Definition of Done (Fase 1):**
- `php -l` 0 error; Login SuperAdmin, Admin Padukuhan, dan Pasien render bersih; Toast & CSRF bekerja; mobile drawer `360px` mulus; semua halaman lain tetap bisa dibuka tanpa cacat berkat `mazer-compat.css`.

---

### Fase 2 — Halaman Kelola Inti, 5 Partial Modal, Pager & JS Admin
**File View Dimodifikasi (10 View + 5 Partial + 1 Pager):**
1. `app/Views/admin/modals/pengguna.php` (BS5 `btn-close`, `data-bs-dismiss`, hapus `input-group-append`, pertahankan `$safeUsers`)
2. `app/Views/admin/modals/artikel.php` (BS5 + CKEditor tetap jalan)
3. `app/Views/admin/modals/faq.php` (BS5 + CKEditor tetap jalan)
4. `app/Views/admin/modals/poster.php` (BS5)
5. `app/Views/admin/modals/modul.php` (BS5)
6. `app/Views/admin/kelola-pengguna.php`
7. `app/Views/admin/kelola-admin.php`
8. `app/Views/admin/kelola-artikel.php` (termasuk Tab BS5 `data-bs-toggle="tab"` Approved/Pending/Rejected)
9. `app/Views/admin/kelola-faq.php`
10. `app/Views/admin/kelola-poster.php`
11. `app/Views/admin/kelola-modul.php`
12. `app/Views/admin/kelola-padukuhan.php`
13. `app/Views/admin/kelola-kategori.php`
14. `app/Views/admin/running-text/index.php`
15. `app/Views/admin/user-detail.php`
16. `app/Views/Pagers/bootstrap_pagination.php` (verifikasi BS5 pagination)

**File JS Dimodifikasi (3 JS):**
17. `public/assets/js/admin-dashboard.js` (ganti 19 `alert()`/`Swal` ke `window.showToast()`, konfirmasi hapus ke `window.showConfirm()`, pastikan 13 `.modal()` mulus di BS5)
18. `public/assets/js/admin-tab.js`
19. `public/assets/js/modul-handler.js` (ganti 4 `alert()` ke `window.showToast()` & `window.showConfirm()`)

**Definition of Done (Fase 2):**
- Seluruh CRUD modal (Pasien, Admin, Artikel + CKEditor + Tab + Preview, FAQ + CKEditor, Poster, Modul, Padukuhan, Kategori, Running Text) berfungsi 100% tanpa error console dan memakai Toast + Confirm Modal.

---

### Fase 3A — 19 Halaman Monitoring Admin & Laporan
**File View Dimodifikasi (19 View):**
1. `app/Views/admin/monitoring/dashboard.php`
2. `app/Views/admin/monitoring/ibu-hamil.php`
3. `app/Views/admin/monitoring/balita.php`
4. `app/Views/admin/monitoring/remaja.php`
5. `app/Views/admin/monitoring/laporan.php`
6. `app/Views/admin/monitoring/input.php`
7. `app/Views/admin/monitoring/edit-master.php`
8. `app/Views/admin/monitoring/input-kunjungan.php`
9. `app/Views/admin/monitoring/riwayat.php`
10. `app/Views/admin/monitoring/input-balita.php`
11. `app/Views/admin/monitoring/edit-balita.php`
12. `app/Views/admin/monitoring/input-kunjungan-balita.php`
13. `app/Views/admin/monitoring/edit-kunjungan-balita.php`
14. `app/Views/admin/monitoring/riwayat-balita.php`
15. `app/Views/admin/monitoring/input-remaja.php`
16. `app/Views/admin/monitoring/edit-master-remaja.php`
17. `app/Views/admin/monitoring/input-kunjungan-remaja.php`
18. `app/Views/admin/monitoring/edit-kunjungan-remaja.php`
19. `app/Views/admin/monitoring/riwayat-remaja.php`

**File JS Dimodifikasi (1 JS):**
20. `public/assets/js/monitoring-wizard.js` (ganti `alert()` ke `window.showToast()`)

**Definition of Done (Fase 3A):**
- Seluruh form input/edit/riwayat & ekspor PDF/Excel pada Ibu Hamil, Balita, Remaja, dan Laporan bekerja 100%, bebas `.alert` flash inline, badge status tenang, dan nyaman diisi di HP `360px+`.

---

### Fase 3B — Kelas Orang Tua (Admin & Peserta), Sisa View Pasien & Pembersihan Total
**File View Admin Kelas Orang Tua (6 View):**
1. `app/Views/kelas_orang_tua/admin/monitoring.php`
2. `app/Views/kelas_orang_tua/admin/kelola_peserta.php`
3. `app/Views/kelas_orang_tua/admin/kelola_modul.php` (**WAJIB upgrade `summernote-bs4` -> `summernote-bs5`**)
4. `app/Views/kelas_orang_tua/admin/kelola_soal.php`
5. `app/Views/kelas_orang_tua/admin/kelola_opsi.php`
6. `app/Views/kelas_orang_tua/admin/pengaturan.php`

**File View Pasien Sisanya (7 View):**
7. `app/Views/kelas_orang_tua/peserta/onboarding.php`
8. `app/Views/kelas_orang_tua/peserta/dashboard.php`
9. `app/Views/users/monitoring.php`
10. `app/Views/users/monitoring-balita.php`
11. `app/Views/users/monitoring-remaja.php`
12. `app/Views/users/artikel-saya.php`
13. `app/Views/users/hubungi-kami.php`

**File JS & Pembersihan Aset:**
14. `public/assets/js/kelas-orang-tua.js` (migrasi ke `window.showToast()` & BS5 modal)
15. Verifikasi scan `fa[srb]? fa-` di seluruh 45 view + 5 modal = `0`, lalu **cabut Font Awesome 5** dari `adminlte_layout.php` & `user_layout.php`.
16. Pangkas/hapus `mazer-compat.css` setelah seluruh class BS4/AdminLTE selesai dimigrasi.

**Definition of Done (Fase 3B):**
- Summernote BS5 di `kelola_modul.php` berjalan normal; seluruh alur Kelas Orang Tua (onboarding, modul, kuis, sertifikat) & halaman Pasien bersih 100% Mazer BS5; Font Awesome 5 tercabut.

---

### Fase 4 — Audit Anti-Slop, Keamanan & QA Menyeluruh
1. **PHP Syntax Lint:** `php -l` pada seluruh file `.php` di `app/` -> wajib **0 error**.
2. **Route & View Integrity:** `php spark routes` -> 157/157 route valid.
3. **Automated Static Scan (Target Wajib):**
   - `data-toggle=` / `data-dismiss=` / `class="close"` BS4 di dashboard views = **0**
   - `badge-(primary|secondary|success|danger|warning|info|light|dark)` = **0**
   - `fa[srb]? fa-` di dashboard views = **0**
   - `alert(` bawaan browser di JS dashboard = **0**
   - Kebocoran `$2y$` / `google_id` di output HTML modal pengguna = **0**
   - Total ikon di dashboard views turun signifikan dari 448 menjadi **< 120**.
4. **Live Browser QA (Desktop `1280px` & Mobile `375px`):**
   - Uji 3 POV (**SuperAdmin**, **Admin Padukuhan**, **Pasien**): sidebar drawer, dropdown user, modal tambah/edit, tab artikel, Toast notifikasi, modal konfirmasi hapus, dan form monitoring tanpa overflow horizontal.

---

## 7. Checklist Aturan Wajib untuk AI Agent Saat Eksekusi

- [ ] Jangan ubah file Controller, Model, Service, Route, atau Migration.
- [ ] Jangan ubah nama file `adminlte_layout.php` dan `user_layout.php`.
- [ ] Pertahankan 100% interceptor CSRF & double-submit guard di `dashboard-core.js`.
- [ ] Jangan cabut Font Awesome 5 sebelum Fase 3B selesai dan hasil scan = 0.
- [ ] Selalu jalankan `php -l` dan verifikasi di akhir setiap fase sebelum lanjut ke fase berikutnya.
- [ ] Terapkan standar **Anti-AI-Slop** & **Human Copywriting Indonesia** di setiap halaman yang disentuh.


---

## Hasil Audit Sistem V2 (POV Superadmin)

**Tanggal Audit:** 1 Januari 2027  
**Mode:** Read-Only Deep Codebase Audit (Routes, Filters, Controllers, Models, Views, Assets JS/CSS)  
**Cakupan:** `/admin/dashboard`, seluruh modul `/admin/kelola-kelas/*`, seluruh modul `/admin/monitoring/*`, `/admin/kelola-*`, `/admin/user-detail/*`, serta folder `public/`.

---

### 1. Ringkasan Eksekutif

- **Kondisi Sistem Saat Ini:** Secara arsitektur backend (MVC & 157 route) sudah rapi dan fungsional, namun secara tampilan **100% halaman dashboard masih menggunakan AdminLTE 3 (Bootstrap 4)** — belum bermigrasi ke Mazer (Bootstrap 5).
- **Temuan Kritis yang Wajib Dibereskan Sebelum / Bersamaan Update Mazer:**
  1. **2 skrip PHP tes sisa V1** masih aktif tanpa autentikasi di webroot (`public/test-kategori.php` & `public/assets/libs/jquery.repeater/test-post-parse.php`), ditambah **~55 MB aset V1 yatim**.
  2. **Celah RBAC & Tumpang Tindih Role:** Filter `superadmin` sudah ada namun belum dipasang di `Routes.php`; 3 daftar Monitoring memiliki celah *fail-open* lintas Padukuhan jika `padukuhan_id` kosong; konten global (FAQ, Poster, Modul) bisa dihapus oleh Admin Padukuhan mana pun termasuk menghapus `running_text`.
  3. **Bug Fungsional & Broken UI Aktif:** Tombol aksi di `kelola-artikel.php` **kosong tanpa ikon** (memakai `bi bi-*` tanpa Bootstrap Icons CSS); crash JS saat menutup `#modalPreviewArtikel`; bug *silent fail* saat restore soft-delete Modul & Peserta Kelas Orang Tua (`dihapus_pada` tidak ada di `$allowedFields`); beberapa bug tampilan medis (`user-detail.php`, `laporan.php`, `input_steps.php`).
  4. **Bottleneck Performa:** N+1 query berat pada detail/riwayat/laporan Monitoring (4–7 query per baris), `kelola-artikel`, `kelola-admin`, `running-text`, serta query tanpa pagination di `PesertaAdminController` dan `DashboardKelasController`.
- **Skor Kesiapan Update ke Mazer:** **62 / 100** *(Backend siap, tetapi **wajib** membersihkan skrip PHP sisa V1, menambal celah RBAC + bug restore/UI, dan menyiapkan `mazer-compat.css` + upgrade `summernote-bs5` sebelum eksekusi tampilan Mazer).*

---

### 2. Temuan Audit per Halaman / Kategori (6 Pilar)

| Severity | Halaman / File | Temuan Masalah | Rekomendasi Perbaikan |
|---|---|---|---|
| **Critical** | `public/test-kategori.php:1-24`<br>`public/assets/libs/jquery.repeater/test-post-parse.php:9` | **Skrip PHP Sisa V1 Aktif di Webroot:** `test-kategori.php` mengeksekusi `INSERT` ke tabel `categories` tanpa login/CSRF; `test-post-parse.php` mencetak `$_POST` mentah (*Reflected XSS*). | **Hapus permanen** kedua file ini (dan seluruh folder `public/assets/libs/` yang yatim) sebelum deploy/update Mazer. |
| **Critical** | `app/Views/admin/kelola-artikel.php:34-191`<br>`app/Views/admin/monitoring/input.php:232` | **Tombol Aksi Kosong Tanpa Ikon:** `kelola-artikel.php` memakai `bi bi-eye/pencil/trash/check/x`, tetapi `adminlte_layout.php` belum memuat Bootstrap Icons CSS. `input.php` memakai `ti ti-loader` yang tidak dimuat. | Muat **Bootstrap Icons** di layout Mazer (Fase 1) dan seragamkan seluruh ikon tombol aksi ke `bi bi-*`. |
| **Critical** | `public/assets/js/admin-dashboard.js:801-802` | **Crash JS Saat Menutup Modal Preview Artikel:** Handler `$('.modal').on('hidden.bs.modal')` memanggil `$(this).find('form')[0].reset()` tanpa cek eksistensi `<form>`, melempar `TypeError` saat `#modalPreviewArtikel` ditutup. | Tambahkan guard `const form = $(this).find('form')[0]; if (form) form.reset();` di `admin-dashboard.js`. |
| **Critical** | `app/Views/admin/user-detail.php:536-537`<br>`app/Views/admin/monitoring/input_steps.php:27,174,191,198` | **Bug Data Medis & Input Hilang Diam-diam:** (1) `sudah_menstruasi` menyimpan `'ya'`/`'tidak'`, tapi dicek boolean sehingga `'tidak'` tampil **"Ya"**; (2) Field `riwayat_penyakit_lainnya`, `jenis_obat_lainnya`, `tujuan_lainnya`, `dosis_frekuensi` tidak pernah disimpan di `MonitoringController::store()`; (3) Alert anemia Ibu Hamil mengecek keluhan `'Pucat'`/`'Pusing'`/`'Lemas'` yang tidak ada di checkbox form. | Perbaiki perbandingan `=== 'ya'` di `user-detail.php`, tangkap & simpan field "lainnya" di `MonitoringController::store()`, dan sinkronkan daftar keluhan anemia antara form & controller. |
| **High** | `app/Controllers/Admin/Monitoring/MonitoringController.php:58-67`<br>`MonitoringBalitaController.php:53-70`<br>`MonitoringRemajaController.php:48-65` | **Celah RBAC Fail-Open Lintas Padukuhan:** Jika akun `admin` memiliki `padukuhan_id = null/0`, filter `if ($padukuhanId)` di model & alert dilewati sehingga seluruh data pasien & nomor HP lintas Padukuhan terekspos. | Terapkan pola *fail-closed* seperti `LaporanController::resolveScopePadukuhanId()` (kembalikan `-1` / hasil kosong jika `role === 'admin'` dan `padukuhan_id <= 0`). |
| **High** | `app/Controllers/Admin/FaqAdminController.php`<br>`PosterAdminController.php`<br>`app/Controllers/Modul/ModulController.php` | **Tumpang Tindih Kewenangan Konten Global:** Admin Padukuhan mana pun dapat mengubah/menghapus FAQ, Poster, dan Modul global milik SuperAdmin — termasuk men-trigger hapus `RunningTextModel` (fitur khusus SuperAdmin). | Putuskan batas role: jadikan CRUD FAQ/Poster/Modul **SuperAdmin-only** (pasang filter `superadmin`), atau tambahkan kepemilikan `padukuhan_id`/`author_id` serta blokir hapus entri yang sedang dipakai `running_text`. |
| **High** | `app/Controllers/KelasOrangTua/Admin/ModulAdminController.php:68-71`<br>`PesertaAdminController.php:145-153` | **Bug Restore Soft-Delete Gagal Diam-diam:** Pengiriman `'dihapus_pada' => null` dibuang oleh `$allowedFields` pada `ModulMingguanModel` dan `ProfilOrangTuaModel`. Respons mengembalikan sukses, namun data tetap terhapus. | Tambahkan `'dihapus_pada'` ke `$allowedFields` (atau gunakan `protect(false)` terbatas saat restore) dan cegah duplikasi `anak_utama = 1` saat re-enroll peserta (`PesertaAdminController.php:166-173`). |
| **High** | `app/Views/kelas_orang_tua/admin/kelola_modul.php:4,212` | **Konflik Editor BS4 → BS5:** Menggunakan `summernote-bs4.min.css` & `summernote-bs4.min.js` yang dropdown & modalnya macet pada Bootstrap 5 (Mazer). | Upgrade ke `summernote-bs5.min.css` & `summernote-bs5.min.js` pada Fase 3B, dan bungkus pemuatan CSS/JS dalam `if ($isSuperAdmin)`. |
| **High** | `app/Controllers/Admin/UserDetailController.php:104-130`<br>`Monitoring*Controller::riwayat()`<br>`app/Views/admin/monitoring/{laporan,ibu-hamil,balita,remaja}.php` | **Bottleneck N+1 Query Berat:** Loop `foreach` menjalankan 4–7 query per kunjungan di controller dan menginstansiasi Model langsung di dalam View (`laporan.php`, `ibu-hamil.php`, `balita.php`, `remaja.php`, `kelola-admin.php`, `running-text/index.php`). | Batch-query dengan `whereIn(...)` di Controller/Service dan hentikan instansiasi Model di dalam file View. |
| **High** | `app/Controllers/KelasOrangTua/Admin/PesertaAdminController.php:34-75`<br>`DashboardKelasController.php:66-198` | **Unbounded Query Tanpa Pagination:** Memuat seluruh peserta + seluruh akun pasien belum terdaftar ke `<select>` HTML (`NOT IN`) tanpa pagination; ekspor 4 sheet memuat semua riwayat ke RAM sekaligus. | Tambahkan `paginate()` + pencarian server-side (AJAX/filter), dan batasi kolom `SELECT` (hindari menarik `konten_artikel` HTML pada dropdown). |
| **High** | `app/Views/admin/monitoring/laporan.php:79-93,232-304`<br>`LaporanController.php:52-66` | **Filter Periode & Status Klinis Menyesatkan:** Parameter `bulan`/`tahun` tidak memfilter data utama; kolom `Status Gizi` & `Status Anemia` ditentukan dari jumlah kunjungan (`< 6` / `< 4`), bukan hasil klinis; pindah tab menghapus filter aktif. | Terapkan filter periode ke query atau ubah label kolom menjadi akurat ("Kelengkapan Kunjungan"), tampilkan status klinis asli, dan pertahankan query string saat pindah tab. |
| **High** | `app/Views/admin/monitoring/{ibu-hamil,balita,remaja}.php:97-115`<br>`kelola-artikel.php:212` | **HTML Rusak (Extra `</div>`):** Tag penutup `</div>` berlebih menutup `.card` sebelum `.card-footer` sehingga pagination keluar dari kartu dan merusak grid Mazer. | Hapus extra `</div>` saat migrasi Fase 2 & 3A. |
| **High** | `app/Controllers/Admin/Monitoring/Monitoring*Controller::store()` | **Validasi Server-Side Lemah:** Form input Monitoring Ibu Hamil, Balita, dan Remaja belum memakai `$this->validate(...)` untuk rentang angka medis (BB, TB, TD, usia kehamilan, Hb). | Tambahkan aturan validasi server-side di controller dan perbaiki `monitoring-wizard.js` agar mengecek `input.checkValidity()`. |
| **Medium** | `app/Config/Routes.php:77,215`<br>`app/Filters/SuperAdminFilter.php` | **Filter `superadmin` Tidak Terpasang di Routes:** Filter sudah dibuat namun tidak dipakai di satu pun route, mengakibatkan celah manual seperti `KategoriAdminController::getKategori()` (`:133`) lupa cek `superadmin`. | Pasang sub-grup `['filter' => 'superadmin']` di `Routes.php` untuk seluruh endpoint khusus SuperAdmin (Kelola Admin, Kategori, Padukuhan, Running Text, Opsi, Pengaturan, serta CUD Modul/Soal Kelas Ortu). |
| **Medium** | `app/Controllers/KelasOrangTua/Admin/SoalAdminController.php:13-43` | **Kunci Jawaban Kuis Terbuka untuk Admin Padukuhan:** `GET /admin/kelola-kelas/soal/(:num)` dapat dibuka Admin Padukuhan beserta `kunci_jawaban` dan `pembahasan` tanpa banner "Mode Lihat Saja". | Konfirmasi kebijakan: jika bank soal bersifat rahasia, kunci route ke `superadmin`; jika read-only, sembunyikan kolom `kunci_jawaban` untuk non-superadmin dan tampilkan banner info tipis. |
| **Medium** | `app/Views/admin/dashboard.php:20-140` | **Dashboard SuperAdmin Penuh Warna & Tidak Sinkron V2:** Memakai 9 warna `small-box` AdminLTE yang kontras mencolok, label masih **"Total Pengguna"** (bukan **"Total Pasien"**), belum menampilkan metrik **Kelas Orang Tua**, **Artikel Pending**, maupun **Pasien Belum Pilih Padukuhan**. | Rombak total sesuai **Blueprint Section 3** di bawah. |
| **Medium** | `app/Views/kelas_orang_tua/admin/{kelola_opsi,kelola_soal,kelola_modul,kelola_peserta}.php`<br>`public/assets/js/admin-dashboard.js` | **Error AJAX Gagal Diam-diam & Stale Input:** (1) Handler `.js-toggle-opsi`, `.js-hapus-soal`, dan 7 fungsi `$.post()` di `admin-dashboard.js` tidak punya `.fail()`; (2) Modal Edit Modul tidak me-reset file input; (3) Flashdata `error` tidak dirender di 4 view Kelas Ortu; (4) `PengaturanKelasController` menerima nomor WA huruf (`"abc"` -> tersimpan `""`). | Tambahkan `.fail()` + `window.showToast('error', ...)`, panggil `form.reset()` sebelum populate modal, render flashdata via `toast.php`, dan perketat regex nomor WA (`08`/`62`). |
| **Medium** | `app/Views/admin/kelola-{admin,faq,poster,modul,padukuhan,kategori}.php`<br>`kelola_{modul,opsi}.php` | **Empty State Hilang:** 8 halaman admin menampilkan tabel kosong tanpa pesan panduan saat data berjumlah 0. | Tambahkan baris empty state singkat 1 kalimat di setiap tabel pada Fase 2 & 3B. |
| **Medium** | `app/Controllers/KelasOrangTua/Admin/ModulAdminController.php:153`<br>`SoalAdminController.php:58` | **Edge Case Kurikulum:** Modul bisa diaktifkan meski artikel/poster/video kosong (mengunci peserta agar tidak bisa ikut kuis); bobot soal parsial membuat soal lain yang `NULL` bernilai `0`. | Validasi minimal 1 materi wajib terisi sebelum `status_konten = 'aktif'`, dan beri peringatan jika bobot soal diisi sebagian. |
| **Low** | `public/ckeditor/` (8 MB)<br>`public/assets/{libs,fonts,css/styles*.css}` (~27 MB)<br>`public/assets/images/frontend-pages/Aizan-Syalim.png` (20.5 MB) | **~55+ MB Aset V1 Yatim & Gambar Mentah:** Membengkakkan ukuran repo/deploy tanpa dipakai oleh satu pun view V2. CKEditor di modal artikel/FAQ juga memakai CDN v4.22.1 (EOL). | Bersihkan aset V1 yatim, kompres `Aizan-Syalim.png` ke `.webp`, dan rencanakan migrasi CKEditor 4 EOL ke editor modern ringan. |
| **Low** | `app/Controllers/Admin/UserDetailController.php:39-48`<br>`app/Config/Routes.php:116-117`<br>`public/assets/js/admin-tab.js:45-47` | **Bug Minor & Kebersihan Kode:** (1) `UserDetailController::canAccessUser()` tidak cek `role === 'pengguna'`; (2) Duplikasi route `/admin/kelola-padukuhan` & `/admin/padukuhan`; (3) `admin-tab.js` menghapus `.active` dari semua `.nav-link` termasuk sidebar; (4) `kelola-kategori.php` hardcode status `"Aktif"`; (5) `adminlte_layout.php` menimpa `.btn-primary` dengan `!important`. | Perbaiki guard role di `UserDetailController`, hapus duplikasi route, batasi selector tab hanya ke `.nav-tabs .nav-link`, baca `$k['is_active']`, dan gunakan CSS variable Mazer. |

---

### 3. Blueprint Rombak `/admin/dashboard` (POV SuperAdmin — Gaya Mazer Bersih)

Berdasarkan evaluasi screenshot `/admin/dashboard` saat ini (9 kartu `small-box` warna-warni AdminLTE + kartu sambutan generik tanpa aksi prioritas), berikut rancangan ulang yang **tenang, anti-AI-slop, dan langsung membantu SuperAdmin mengambil keputusan**:

#### A. Elemen yang **DIBUANG**
1. **Kartu Sambutan Statis** (*"Selamat Datang di Dashboard E-Asfarm — Gunakan menu di sidebar..."*) -> memakan ruang layar HP tanpa informasi berguna.
2. **9 Kartu `small-box` Warna-Warni** (`bg-info`, `bg-success`, `bg-warning`, `bg-primary`, `bg-secondary`, `bg-danger`, `bg-dark`, `bg-teal`, `bg-indigo`) -> diganti kartu putih Mazer dengan border tipis `#E5ECF5` dan angka gelap netral `#1E293B`.
3. **Label Lama `"Manajemen Pengguna"` / `"Total Pengguna"`** -> diseragamkan menjadi **`Pasien`** dan **`Admin Padukuhan`**.
4. **Kartu Terpisah untuk Total FAQ / Poster / Modul Publik di Baris Utama** -> dipadatkan menjadi 1 ringkasan ringkas agar fokus SuperAdmin tetap pada operasional kesehatan & moderasi.

#### B. Struktur Layout & Widget Prioritas (3 Baris Ringkas)

**Baris 1 — 4 Kartu KPI Utama (Grid `col-6 col-xl-3`, Kartu Putih Border Tipis, Tanpa Kotak Ikon Warna-Warni)**
1. **Total Pasien** — Angka utama + sub-info actionable: `X belum pilih Padukuhan` (klik langsung ke `/admin/kelola-pengguna?padukuhan=belum` jika > 0).
2. **Monitoring Aktif** — Total pasien termonitoring (gabungan Ibu Hamil, Balita, Remaja) + rincian 1 baris: `Hamil X · Balita Y · Remaja Z`.
3. **Kelas Orang Tua** — Total peserta aktif + sub-info `X lulus sertifikat` (klik ke `/admin/kelola-kelas`).
4. **Perlu Tindakan** — Jumlah **Artikel Menunggu Persetujuan** (soft badge kuning jika > 0, klik langsung ke tab Pending `/admin/kelola-artikel#pending`).

**Baris 2 — 2 Kolom Operasional (`col-lg-7` + `col-lg-5`)**
- **Kiri — Ringkasan Layanan Kesehatan & Wilayah:**
  - Tabel/daftar ringkas 3 kategori Monitoring (**Ibu Hamil & Menyusui**, **Balita & Anak**, **Remaja**) beserta jumlah pasien dan tautan langsung `Lihat Data` (plus pintasan ke `Laporan Statistik`).
  - Ringkasan singkat **Padukuhan & Admin Aktif** (`X Padukuhan · Y Admin Padukuhan`, tautan ke Kelola Admin & Kelola Padukuhan).
- **Kanan — Ringkasan Konten Edukasi & Aksi Cepat:**
  - Daftar padat 4 baris tanpa ikon ramai: **Artikel** (`X terbit, Y pending`), **Tanya Jawab** (`X`), **Poster** (`X`), **Modul Publik** (`X`), masing-masing dengan tautan `Kelola`.
  - Maksimal **2 tombol aksi cepat** paling sering dipakai SuperAdmin: `Tambah Pasien` & `Kelola Kelas Orang Tua`.

**Baris 3 — Daftar Pasien Terbaru / Belum Pilih Padukuhan (`col-12`)**
- Tabel responsif maksimal **5 baris terbaru** (Nama Pasien, Padukuhan, Metode Login `Google`/`Manual`, Status, tombol `Detail`) agar SuperAdmin langsung melihat pendaftar Google baru yang belum memilih Padukuhan tanpa harus membuka 2–3 menu dulu.

*(Catatan untuk POV Admin Padukuhan di view yang sama: Baris 1 & 2 otomatis menampilkan angka wilayah Padukuhannya sendiri, menyembunyikan kartu Admin Padukuhan & ringkasan konten global yang tidak relevan.)*

---

### 4. Checklist Persiapan Sebelum Update Template Mazer (Urutan Eksekusi Aman)

Lakukan secara berurutan agar **nol fitur rusak** dan celah keamanan tertutup sebelum/bersamaan migrasi tampilan:

- [ ] **Langkah 0 — Checkpoint Git & Bersih-Bersih Kritis V1**
  - Commit kondisi kode saat ini sebagai *restore point*.
  - Hapus `public/test-kategori.php`, `public/assets/libs/jquery.repeater/test-post-parse.php`, `public/preview-mazer.html`, `public/preview-tabler.html`, dan aset V1 yatim (`public/ckeditor/`, `public/assets/libs/`, `public/assets/fonts/`).
- [ ] **Langkah 1 — Tambal Celah RBAC & Bug Data Kritis (Backend Ringan)**
  - Pasang `['filter' => 'superadmin']` di `Routes.php` untuk seluruh route khusus SuperAdmin (termasuk memperbaiki `KategoriAdminController::getKategori()`).
  - Perbaiki *fail-open* di `MonitoringController`, `MonitoringBalitaController`, `MonitoringRemajaController` + cek `role === 'pengguna'` di `UserDetailController`.
  - Perbaiki bug restore soft-delete (`dihapus_pada`) di `ModulMingguanModel` & `ProfilOrangTuaModel`, bug `sudah_menstruasi === 'ya'` di `user-detail.php`, dan crash `hidden.bs.modal` di `admin-dashboard.js`.
  - **Kebijakan Role Terkonfirmasi:**
    1. **FAQ, Poster, & Modul Publik:** **SuperAdmin-only** (pasang `['filter' => 'superadmin']` di `Routes.php` + sembunyikan dari sidebar Admin Padukuhan).
    2. **Bank Soal (`/admin/kelola-kelas/soal`):** Admin Padukuhan tetap boleh melihat dalam mode *read-only*, **dengan kolom `kunci_jawaban` disembunyikan** untuk non-SuperAdmin.
- [ ] **Langkah 2 — Eksekusi Fase 1 Mazer (Layout, Toast, Confirm Modal & 3 Dashboard Utama)**
  - Pasang `mazer-easfarm.css`, `mazer-compat.css` (BS4 + AdminLTE bridge), `dashboard-core.js` (CSRF + double-submit guard + `showToast` + `showConfirm`), `toast.php`, dan `confirm_modal.php`.
  - Terapkan **Blueprint `/admin/dashboard`** + rombak `adminlte_layout.php` (Deep Navy) & `user_layout.php` (Putih Bersih) dengan memuat Bootstrap Icons + Font Awesome 5 berdampingan.
- [ ] **Langkah 3 — Eksekusi Fase 2 (Kelola Inti, 5 Modal, Pager & JS Error Handling)**
  - Migrasi 10 view kelola + 5 modal partial + `bootstrap_pagination.php`; perbaiki extra `</div>`, tambahkan empty state, dan tambahkan `.fail()` + `window.showToast()`/`window.showConfirm()` di `admin-dashboard.js` & `modul-handler.js`.
- [ ] **Langkah 4 — Eksekusi Fase 3A & 3B (Monitoring + Kelas Orang Tua + Optimasi Query)**
  - Migrasi 19 view Monitoring (perbaiki extra `</div>`, filter laporan, dan N+1 query di controller/view).
  - Migrasi 6 view Kelas Orang Tua Admin (upgrade **`summernote-bs4` -> `summernote-bs5`**, perbaiki stale file input & validasi WA) + 7 view Pasien.
  - Setelah scan `fa[srb]? fa-` = `0`, cabut Font Awesome 5 dan bersihkan `mazer-compat.css`.
- [ ] **Langkah 5 — Fase 4 QA Akhir (Lint, Routes, Security Scan & Live Browser Desktop + Mobile 375px)**
  - Verifikasi 3 role (**SuperAdmin**, **Admin Padukuhan**, **Pasien**), pastikan 0 error console, 0 broken button/modal, 0 N+1 kritis di halaman utama, dan tampilan bersih tanpa overflow di layar 360px+.


---

## Hasil Audit Sistem V2 (POV Admin Padukuhan)

**Tanggal Audit:** 1 Januari 2027  
**Mode:** Read-Only Deep Codebase Audit (Isolasi Wilayah/IDOR, RBAC, UI/Mobile 360px+, Query/Index Wilayah, & Komponen Shared dengan SuperAdmin)  
**Cakupan:** Seluruh halaman yang dapat diakses `role === 'admin'`: `/admin/dashboard`, `/admin/monitoring/*`, `/admin/kelola-kelas` & `/peserta` & `/modul` & `/soal`, `/admin/kelola-pengguna`, `/admin/user-detail/*`, `/admin/kelola-artikel`, serta layout shared `adminlte_layout.php`.

---

### 1. Ringkasan Eksekutif

- **Isolasi Data Antar-Padukuhan (Kabar Baik):** Seluruh operasi CRUD & ekspor utama (`PenggunaAdminController`, `ArtikelAdminController`, `Monitoring*::store/update/delete`, `UserDetailController`, `LaporanController`, `DashboardKelasController`, `PesertaAdminController`) **sudah kuat dan *fail-closed*** untuk Admin yang memiliki `padukuhan_id` valid — tidak ditemukan celah IDOR lintas Padukuhan yang bisa dimanipulasi lewat URL/POST body.
- **Temuan Kritis Khusus POV Admin Padukuhan:**
  1. **Kebocoran Metrik & Menu Global SuperAdmin:** Pada screenshot `/admin/dashboard` Admin Padukuhan saat ini, 3 kartu global (**Total Tanya Jawab: 13**, **Total Poster: 11**, **Total Modul: 3**) beserta menu sidebar-nya masih tampil penuh ke Admin Padukuhan (melanggar kebijakan baru: ketiganya **SuperAdmin-only**).
  2. **Stale Session Scope (`AdminFilter`):** Jika SuperAdmin menonaktifkan akun Admin atau memindahkan Admin dari Padukuhan A ke Padukuhan B, sesi lama Admin tetap bisa mengakses/mengubah data Padukuhan A karena `AdminFilter` belum menyinkronkan `active` & `padukuhan_id` dari DB.
  3. **Identitas Wilayah Aktif Hilang & Ruang Mobile Terbuang:** Nama Padukuhan aktif tidak disimpan di session dan tidak tampil di navbar/sidebar/dashboard; sebaliknya kolom tabel `Padukuhan` yang nilainya selalu sama tetap dirender di 6 halaman tabel (mempersempit layar HP kader `360px`).
  4. **Broken UI & Performa Wilayah:** Tombol aksi `kelola-artikel.php` kosong tanpa ikon (`bi bi-*` tanpa CSS Bootstrap Icons), breadcrumb duplikat `Dashboard / Dashboard`, N+1 query di tabel/laporan monitoring & artikel, serta belum ada composite index `users(role, padukuhan_id)` dan `articles(status, created_at)`.
- **Skor Kesiapan Update ke Mazer (POV Admin Padukuhan):** **66 / 100** *(Isolasi data inti sudah solid, namun wajib mencabut menu/kartu global SuperAdmin, menambahkan sinkronisasi session di `AdminFilter`, dan merapikan komponen shared sebelum migrasi BS5).*

---

### 2. Temuan Audit per Halaman / Kategori (6 Pilar)

| Severity | Halaman / File | Temuan Masalah | Rekomendasi Perbaikan |
|---|---|---|---|
| **Critical** | `app/Views/admin/kelola-artikel.php:34-191` | **Seluruh Ikon Tombol Aksi Kosong:** Memakai kelas Bootstrap Icons (`bi bi-eye/pencil/trash/check/x`), sedangkan `adminlte_layout.php` belum memuat Bootstrap Icons CSS. Tombol aksi Admin Padukuhan tampil kosong tanpa ikon. | Muat Bootstrap Icons di layout Mazer (Fase 1) dan seragamkan seluruh ikon aksi ke `bi bi-*`. |
| **High** | `app/Views/admin/dashboard.php:74-108`<br>`app/Views/layouts/adminlte_layout.php:221-241`<br>`app/Controllers/Admin/DashboardController.php:25-27` | **Kebocoran Menu & Metrik Global SuperAdmin:** Admin Padukuhan masih melihat kartu **Total Tanya Jawab (13)**, **Total Poster (11)**, dan **Total Modul (3)** (angka global) serta menu sidebar-nya, padahal ketiganya sudah ditetapkan **SuperAdmin-only**. | Bungkus menu sidebar & kartu dashboard FAQ/Poster/Modul dalam `if (role === 'superadmin')`, lindungi route dengan `['filter' => 'superadmin']`, dan lewati 3 query `countAll()` tersebut untuk `role === 'admin'`. |
| **High** | `app/Controllers/Admin/ArtikelAdminController.php:71-79`<br>`app/Views/admin/monitoring/{ibu-hamil,balita,remaja,laporan}.php` | **N+1 Query Wilayah di Tabel & Laporan:** `kelolaArtikel()` mengeksekusi hingga 30 query kategori dalam loop; view `ibu-hamil/balita/remaja` menginstansiasi model di dalam loop (10 query ekstra); `laporan.php` menjalankan 20 query ekstra per halaman. | Batch-query kategori & rekap kunjungan di Controller menggunakan `whereIn(...)` / agregasi SQL, dan hentikan instansiasi Model di dalam View. |
| **Medium** | `app/Filters/AdminFilter.php:11-23`<br>`app/Controllers/Auth/AuthController.php:166-175` | **Stale Session Scope (`padukuhan_id` & `active`):** Jika SuperAdmin memindahkan Padukuhan atau menonaktifkan akun Admin, sesi lama Admin tetap valid dan dapat mengakses data Padukuhan lamanya sampai logout. | Di `AdminFilter::before()` (khusus `role === 'admin'`), lakukan lookup ringan `UserModel::select('role, padukuhan_id, active')->find($userId)`; paksa logout jika nonaktif/berubah role, dan sinkronkan `padukuhan_id` session. |
| **Medium** | `app/Controllers/Admin/Monitoring/Monitoring{,Balita,Remaja}Controller.php` | **Fail-Open Daftar & Health Alerts Jika `padukuhan_id` Kosong:** Pada `ibuHamil()`, `balita()`, `remaja()`, dan fungsi `get*Alerts()`, kondisi `if ($padukuhanId)` melewati filter wilayah jika `padukuhan_id` admin bernilai `null`/`0`. | Terapkan pola *fail-closed* (`$padukuhanId = $padId > 0 ? $padId : -1` dan ubah kondisi menjadi `if ($padukuhanId !== null)`). |
| **Medium** | `app/Controllers/Auth/AuthController.php:167-176`<br>`app/Views/layouts/adminlte_layout.php:75-81` | **Identitas Padukuhan Aktif Tidak Tampil:** Session tidak menyimpan `padukuhan_nama`, sehingga navbar/sidebar/dashboard Admin Padukuhan tidak pernah menampilkan nama Padukuhan yang sedang dikelola (hanya "Admin"). | Simpan `padukuhan_nama` di session saat login (dan sinkronkan saat lookup), lalu tampilkan badge ringkas nama Padukuhan aktif di sidebar/header Admin Padukuhan. |
| **Medium** | `app/Views/admin/monitoring/{ibu-hamil,balita,remaja}.php`<br>`app/Views/admin/kelola-pengguna.php`<br>`app/Views/kelas_orang_tua/admin/{monitoring,kelola_peserta}.php` | **Kolom `Padukuhan` Redundan di Layar HP Kader (`360px+`):** 6 tabel admin tetap merender kolom `Padukuhan` untuk `role === 'admin'` padahal 100% baris milik 1 Padukuhan yang sama — mempersempit ruang baca di HP/tablet. | Sembunyikan kolom `Padukuhan` secara kondisional saat `role === 'admin'`, cukup tampilkan konteks Padukuhan di header/badge wilayah. |
| **Medium** | `app/Views/admin/monitoring/{ibu-hamil,balita,remaja,laporan}.php`<br>`app/Views/admin/kelola-artikel.php:6-27,209`<br>`app/Views/kelas_orang_tua/admin/kelola_peserta.php:6` | **HTML Malformed & Mobile Overflow (`360px+`):** Extra `</div>` di 3 view monitoring & `kelola-artikel.php`; header tab `kelola-artikel.php` & `kelola_peserta.php` tanpa `flex-wrap` mendorong tombol `Tambah` keluar layar; `laporan.php` memakai `.form-inline` BS4 yang bertumpuk di HP. | Hapus extra `</div>`, tambahkan `flex-wrap gap-2`, dan ganti `.form-inline` dengan grid responsif Bootstrap 5 (`row g-2`). |
| **Medium** | `app/Views/kelas_orang_tua/admin/{kelola_peserta,kelola_modul,kelola_soal}.php`<br>`app/Views/admin/monitoring/{ibu-hamil,balita,remaja,laporan}.php` | **Empty State & Read-Only Kurang Jelas untuk Padukuhan Baru:** (1) `kelola_peserta` tidak memberi panduan saat 0 kandidat pasien di Padukuhan; (2) `kelola_soal.php` tidak punya banner "Mode Lihat Saja" & masih tampilkan `kunci_jawaban`; (3) Tabel monitoring tidak membedakan "Padukuhan belum punya data" vs "hasil pencarian kosong"; (4) `kelola_modul.php:4` tetap memuat CSS Summernote untuk Admin non-SuperAdmin. | Tambahkan empty state kontekstual (dengan CTA `Tambah Pasien` / `Reset Pencarian`), tampilkan banner Read-Only + sembunyikan `kunci_jawaban` di `kelola_soal.php`, dan bungkus CSS Summernote dalam `if ($isSuperAdmin)`. |
| **Medium** | `app/Views/admin/modals/pengguna.php:48-50`<br>`app/Controllers/KelasOrangTua/Admin/PesertaAdminController.php:51-55,73` | **Query Duplikat & Tidak Efisien Khusus Admin:** Modal pengguna meng-query `PadukuhanModel` ulang di view; `PesertaAdminController` tetap memuat `PadukuhanModel::findAll()` untuk non-SuperAdmin dan memakai `WHERE NOT IN` seluruh `user_id` lintas padukuhan. | Kirim data padukuhan dari controller (jangan query di view), batasi `PadukuhanModel` khusus SuperAdmin, dan ganti `NOT IN` menjadi `LEFT JOIN ... IS NULL` ter-scope `padukuhan_id`. |
| **Low** | `app/Controllers/Admin/Monitoring/Monitoring*Controller.php`<br>`app/Controllers/Admin/UserDetailController.php:40-50` | **Target `user_id` Belum Validasi `role === 'pengguna'`:** Admin Padukuhan tidak bisa lintas wilayah, tetapi secara teknis bisa mengirim `user_id` milik akun `admin` lain di Padukuhan yang sama pada `store()` monitoring atau `user-detail`. | Tambahkan pengecekan `($target['role'] ?? '') === 'pengguna'` pada `store()` monitoring dan `UserDetailController::canAccessUser()` untuk `role === 'admin'`. |
| **Low** | `app/Views/layouts/adminlte_layout.php:283-288`<br>`app/Views/admin/monitoring/dashboard.php:63`<br>`app/Views/admin/dashboard.php:145` | **Breadcrumb Duplikat & Inkonsistensi Istilah:** Breadcrumb tampil `Dashboard / Dashboard` (dan hilang di halaman monitoring); label masih campur `"Total Pengguna (Padukuhan Anda)"` & `"Kelola Pengguna"` alih-alih **`Pasien`**. | Hindari render item breadcrumb ke-2 jika sama dengan `'Dashboard'`, kirim `$breadcrumb` di semua halaman monitoring, dan seragamkan istilah ke **`Pasien`**. |
| **Low** | `app/Controllers/Admin/ArtikelAdminController.php:176-320`<br>`app/Database/Migrations/*` | **Status HTTP & Composite Index:** Penolakan `canAdminManage()` mengembalikan HTTP `200` alih-alih `403`; belum ada composite index `users(role, padukuhan_id)` dan `articles(status, created_at)` untuk mempercepat query wilayah. | Kembalikan HTTP `403` pada penolakan otorisasi dan jadwalkan penambahan composite index ringan di migrasi pemeliharaan berikutnya. |

---

### 3. Blueprint Rombak Dashboard Admin Padukuhan (Khusus Skala 1 Padukuhan — Gaya Mazer)

Mengacu pada screenshot dashboard Admin Padukuhan saat ini (masih memajang 3 kartu global SuperAdmin, kartu sambutan generik, breadcrumb `Dashboard / Dashboard`, dan 1 kartu "Total Pengguna" sendirian di baris bawah), berikut rancangan ulang yang **ringkas, ramah HP kader, dan 100% berfokus pada operasional Padukuhan aktif**:

#### A. Elemen yang **DIBUANG** dari Dashboard Admin Padukuhan
1. **3 Kartu Global SuperAdmin:** `Total Tanya Jawab`, `Total Poster`, dan `Total Modul` -> **dihapus total** (karena SuperAdmin-only).
2. **Kartu Sambutan Statis** (*"Selamat Datang di Dashboard E-Asfarm..."*) -> diganti **Header Konteks Wilayah** 1 baris ringkas: `Padukuhan [Nama Padukuhan]` + tombol aksi cepat `Input Kunjungan`.
3. **8 Kartu `small-box` Warna-Warni** & label `"Total Pengguna (Padukuhan Anda)"` -> diganti kartu putih Mazer border tipis `#E5ECF5`, angka gelap netral `#1E293B`, istilah **`Pasien`**.

#### B. Struktur Layout & Widget Prioritas (3 Baris Ringkas, Mobile-First)

**Baris 1 — 4 Kartu KPI Wilayah (Grid `col-6 col-xl-3`, Kartu Putih Border Tipis, Tanpa Ikon Warna-Warni)**
1. **Pasien Wilayah** — Total pasien terdaftar di Padukuhan ini (klik ke `/admin/kelola-pengguna`).
2. **Ibu Hamil & Menyusui** — Jumlah pasien aktif di Padukuhan ini (klik ke `/admin/monitoring/ibu-hamil`).
3. **Balita & Remaja** — Gabungan jumlah Balita & Remaja termonitoring (`Balita X · Remaja Y`, tautan ke masing-masing daftar).
4. **Peserta Kelas Ortu** — Total peserta Kelas Orang Tua di Padukuhan ini + sub-info `X lulus` (klik ke `/admin/kelola-kelas`).

*(Jika akun Admin belum ditautkan ke Padukuhan / `padukuhan_id <= 0`, tampilkan 1 banner peringatan inline tipis: `"Akun Anda belum ditautkan ke Padukuhan. Hubungi SuperAdmin untuk aktivasi wilayah."`)*

**Baris 2 — 2 Kolom Operasional Harian Kader (`col-lg-7` + `col-lg-5`)**
- **Kiri — Akses Cepat Monitoring & Laporan Wilayah:**
  - Daftar ringkas 3 kategori Monitoring (`Ibu Hamil & Menyusui`, `Balita & Anak`, `Remaja`) dengan jumlah pasien dan tautan langsung `Lihat Data` + `Tambah Kunjungan`.
  - Tombol pintasan `Laporan Bulanan Wilayah` (`/admin/monitoring/laporan`).
- **Kanan — Status Artikel Wilayah & Aksi Cepat:**
  - Ringkasan singkat artikel dari Padukuhan ini (`X terbit · Y menunggu persetujuan`, tautan ke `/admin/kelola-artikel`).
  - Maksimal **2 tombol aksi harian kader**: `Tambah Pasien` & `Kelola Peserta Kelas Ortu`.

**Baris 3 — Aktivitas / Kunjungan Terbaru di Padukuhan (`col-12`)**
- Tabel responsif maksimal **5 pasien / kunjungan terbaru** khusus Padukuhan ini (Nama Pasien, Kategori, Tanggal Kunjungan Terakhir, tombol `Detail`) — tanpa kolom `Padukuhan` yang redundan sehingga sangat lega dibaca di HP `360px+`.

---

### 4. Checklist Persiapan Sebelum Update Template Mazer (Khusus Shared Layout & POV Admin Padukuhan)

Karena **SuperAdmin** dan **Admin Padukuhan** berbagi layout (`adminlte_layout.php`), modal (`modals/pengguna.php`), dan JS (`admin-dashboard.js`), perhatikan urutan aman berikut:

- [ ] **Langkah 1 — Kunci Batasan Role & Sinkronisasi Session Dulu (Sebelum Sentuh CSS)**
  - Pasang `['filter' => 'superadmin']` di `Routes.php` untuk FAQ, Poster, dan Modul Publik + sembunyikan menu & kartunya dari `role === 'admin'`.
  - Tambahkan sinkronisasi `active`, `role`, `padukuhan_id`, dan `padukuhan_nama` di `AdminFilter` & `AuthController`.
  - Perbaiki *fail-open* di 3 controller monitoring + validasi `role === 'pengguna'` di `store()` & `UserDetailController` + HTTP `403` di `ArtikelAdminController`.
- [ ] **Langkah 2 — Pisahkan Percabangan Komponen Shared dengan Rapi Saat Migrasi Mazer**
  - **Layout `adminlte_layout.php`:** Sidebar tetap **Deep Navy (`#13253A`)** untuk keduanya, namun khusus `role === 'admin'` tampilkan blok identitas `Padukuhan Aktif: [Nama]` di bagian atas sidebar dan sembunyikan seluruh menu SuperAdmin-only. Perbaiki logika breadcrumb agar tidak pernah mencetak `Dashboard / Dashboard`.
  - **Dashboard `admin/dashboard.php`:** Pisahkan rendering widget SuperAdmin vs Admin Padukuhan secara bersih (atau ekstrak ke 2 partial `admin/partials/dashboard_superadmin.php` & `admin/partials/dashboard_padukuhan.php`) agar tidak ada metrik global yang bocor lagi.
  - **Shared Modal `admin/modals/pengguna.php` + `admin-dashboard.js`:** Saat migrasi atribut BS4 -> BS5 (`data-bs-dismiss`, `btn-close`), uji terpisah alur **Tambah/Edit Pasien** dari POV Admin Padukuhan (field Padukuhan readonly, tidak ada dropdown Role) **dan** dari POV SuperAdmin (dropdown Padukuhan + Role tampil).
- [ ] **Langkah 3 — Optimasi Mobile Kader (`360px+`) & Performa Wilayah**
  - Sembunyikan kolom `Padukuhan` yang redundan untuk `role === 'admin'` di 6 tabel (Pasien, 3 Monitoring, Monitoring KOT, Peserta KOT).
  - Hapus query `PadukuhanModel` di view modal & query `countAll()` global di `DashboardController` saat `role === 'admin'`; bereskan N+1 query di `ArtikelAdminController` dan 4 view Monitoring.
  - Perbaiki `kelola_soal.php` (sembunyikan `kunci_jawaban` + tampilkan banner Read-Only untuk Admin Padukuhan) dan bungkus CSS Summernote dalam `if ($isSuperAdmin)`.
- [ ] **Langkah 4 — Verifikasi Dual-Role QA Sebelum Selesai**
  - Uji setiap halaman shared (`dashboard`, `kelola-pengguna`, `kelola-artikel`, `monitoring/*`, `kelola-kelas/*`) dengan **2 akun berbeda** (SuperAdmin + Admin Padukuhan 1) di viewport Desktop (`1280px`) dan Mobile (`375px`), serta pastikan akses langsung URL SuperAdmin oleh Admin Padukuhan ditolak bersih (`403` / redirect).


---

## Hasil Audit Sistem V2 (POV Pengguna / Pasien)

**Tanggal Audit:** 1 Januari 2027  
**Mode:** Read-Only Deep Codebase Audit (Auth/Session, Privasi & Anti-IDOR, Alur Kelas Orang Tua, Mobile-First UX `360px+`, Performa Seluler, & Kesiapan Mazer BS5)  
**Cakupan:** `app/Views/layouts/user_layout.php`, 7 view `app/Views/users/*`, 8 view/partial `app/Views/kelas_orang_tua/peserta/*`, `app/Controllers/Users/*`, `app/Controllers/KelasOrangTua/{Peserta,Pemantauan,Publik}Controller.php`, `app/Filters/{Auth,KelasOrangTua,SessionTimeout}*.php`, serta `kelas-orang-tua.{js,css}`.

---

### 1. Ringkasan Eksekutif

- **Privasi & Anti-IDOR (Kabar Baik):** Seluruh endpoint pasien (`ProfilController`, `Users\MonitoringController`, `LaporanController::authorizeDetailAccess()`, `Users\ArtikelController`, `PesertaController`, `PemantauanController`, dan `PublikController::verifikasiSertifikat()`) **aman dari IDOR** — Pasien A tidak dapat mengintip atau mengubah profil, riwayat monitoring, artikel, data anak, kuis, maupun sertifikat milik Pasien B. Tidak ditemukan sisa route/view V1 untuk `/register` atau `/lupa-password`.
- **Temuan Kritis Khusus POV Pengguna / Pasien:**
  1. **False-Success Kehilangan Data Saat Sesi Habis (`High`):** Filter `SessionTimeout` mengembalikan redirect 302 HTML (bukan JSON `401`) pada request AJAX. Handler `.done()` di `kelas-orang-tua.js` tidak mengecek `res.status === 'sukses'`, sehingga jika pasien diam > 30 menit lalu menyimpan catatan Tumbuh Kembang/Swamedikasi, UI malah menampilkan pesan sukses lalu reload — **data hilang diam-diam**.
  2. **Stale Session di `AuthFilter` (`High`):** `AuthFilter` belum mengecek ulang `users.active = 1` ke DB (berbeda dengan `KelasOrangTuaFilter`) dan belum membatasi `role === 'pengguna'`.
  3. **DOM Rusak & Konflik BS4 → BS5 Berat (`Critical`):** `monitoring-remaja.php` memiliki **3 tag `</div>` berlebih**; seluruh tab, collapse, modal belajar, custom radio kuis (`custom-control`), dan video YouTube (`embed-responsive-16by9`) memakai syntax BS4 yang akan mati/kolaps di Mazer BS5.
  4. **Terasa Seperti "Panel Admin" & Kurang Ramah Awam:** `/pengguna/dashboard` masih memakai 3 `small-box` abu-abu dengan ikon silang besar (`X`) saat belum ada monitoring, **belum menampilkan progres Kelas Orang Tua**, menyapa dengan `username` (bukan `full_name`), dan validasi input Kelas Orang Tua/Artikel masih berbahasa Inggris mentah (*"The berat_badan_kg field must..."*).
- **Skor Kesiapan Update ke Mazer (POV Pengguna / Pasien):** **64 / 100** *(Privasi data sudah aman, tetapi wajib memperbaiki `SessionTimeout` AJAX + `AuthFilter`, menambal `esc()` + extra `</div>`, mengganti pesan validasi ke Bahasa Indonesia, dan merombak dashboard agar ramah HP & pengguna awam).*

---

### 2. Temuan Audit per Halaman / Kategori (6 Pilar)

| Severity | Halaman / File | Temuan Masalah | Rekomendasi Perbaikan |
|---|---|---|---|
| **Critical** | `app/Views/users/monitoring-remaja.php:188-191` | **Unmatched Closing `</div>` (3 Tag Berlebih):** Menutup `.container-fluid` & `.content-wrapper` milik `user_layout.php` secara prematur dan berisiko merusak layout Mazer. | Hapus 3 tag `</div>` berlebih saat migrasi Fase 3B. |
| **Critical** | `app/Views/kelas_orang_tua/peserta/dashboard.php:83-93,222,341,396`<br>`partials/{modal_belajar,form_swamedikasi}.php`<br>`public/assets/js/kelas-orang-tua.js:21,122,171-174`<br>`public/assets/css/kelas-orang-tua.css:173-191` | **Komponen Inti Kelas Orang Tua Memakai BS4 (Akan Mati di Mazer BS5):** 3 tab utama (`data-toggle="pill"`), 3 collapse, modal belajar (`class="close"`), custom radio/checkbox (`custom-control` dihapus di BS5), dan embed video YouTube (`embed-responsive-16by9` -> kolaps di BS5). | Migrasi ke BS5 (`data-bs-toggle`, `data-bs-target`, `btn-close`, `.form-check`, `.ratio.ratio-16x9`, `bootstrap.Modal.getOrCreateInstance`) secara bersamaan pada Fase 3B. |
| **Critical** | `app/Views/users/artikel-saya.php:11,92,106,136,147` | **CKEditor 4.22.1 EOL Berat di HP & Modal BS4:** Memuat CKEditor 4 EOL (~500 KB+) secara sinkron bahkan saat modal tidak dibuka; tombol modal & close memakai syntax BS4. | Lazy-load editor saat modal dibuka (atau ganti editor ringan yang kompatibel BS5) dan migrasi atribut modal ke `data-bs-*` + `btn-close`. |
| **High** | `app/Filters/SessionTimeout.php:24-27`<br>`public/assets/js/kelas-orang-tua.js:297-341` | **False-Success & Data Hilang Diam-Diam Saat Sesi Habis:** `SessionTimeout` merespons AJAX dengan redirect 302 HTML (diikuti browser jadi 200 OK). `.done()` di `kelas-orang-tua.js` tidak mengecek `res.status === 'sukses'`, sehingga menampilkan "Tersimpan" padahal data gagal masuk DB. | Di `SessionTimeout::before()` (dan `KelasOrangTuaFilter:13-17`), kembalikan JSON HTTP `401` jika `$request->isAJAX()`. Di `kelas-orang-tua.js`, wajib cek `res && res.status === 'sukses'` dan tangani `401/403` dengan Toast "Sesi habis, silakan masuk ulang". |
| **High** | `app/Filters/AuthFilter.php:10-18` | **Stale Session & Role Guard Belum Ketat:** `AuthFilter` tidak mengecek ulang `users.active = 1` ke DB (pasien yang dinonaktifkan tetap bisa akses dashboard/export sampai timeout), tidak membatasi `role === 'pengguna'`, dan tidak merespons JSON `401` untuk AJAX. | Tambahkan lookup `UserModel::select('id, role, active')` seperti di `KelasOrangTuaFilter`, paksa logout jika nonaktif, dan kembalikan JSON `401` untuk request AJAX. |
| **High** | `app/Views/users/monitoring.php:321,354,361`<br>`monitoring-balita.php:91-93`<br>`monitoring-remaja.php:96-99,122-124,149` | **Output Data Monitoring Tanpa `esc()`:** Beberapa nilai string/array langsung di-echo tanpa escaping HTML. | Bungkus seluruh output dengan `esc(...)`. |
| **High** | `app/Views/users/artikel-saya.php:93,150-239`<br>`public/assets/js/kelas-orang-tua.js:198-216,236,322,371,380` | **Broken Icon, Native `alert()`, & Missing Loading/Error State:** Ikon `bi-plus-circle` di empty state `artikel-saya.php` tidak tampil (layout hanya muat FA5); `artikel-saya.php` memakai `alert()`/`confirm()`, `console.log`, `JSON` tanpa `JSON_HEX_TAG`, dan tanpa tombol loading; `.js-buka-materi` tanpa `.fail()` sehingga tombol *Tandai Selesai* terkunci tanpa pesan saat sinyal HP putus. | Gunakan `window.showToast()` & `window.showConfirm()`, hapus `console.log`, tambahkan `JSON_HEX_TAG`, tambahkan `.fail()` & indikator loading pada semua aksi AJAX. |
| **High** | `app/Views/users/dashboard.php:43-77`<br>`app/Views/users/monitoring.php:4-8`<br>`app/Views/users/hubungi-kami.php:29` | **Empty State Pasien Baru Terkesan Error & Tidak Konsisten:** Pasien baru melihat 3 `small-box` abu-abu dengan ikon **`X` besar**, tidak ada kartu **Kelas Orang Tua** di dashboard, `monitoring.php` hanya tampilkan `alert-warning` tanpa tombol, dan `hubungi-kami.php` menyembunyikan kontak Padukuhan tanpa CTA ke Profil saat `padukuhan_id = NULL`. | Ganti ke empty state ramah dengan bahasa positif & CTA jelas (*"Mulai Kelas Orang Tua"*, *"Lengkapi Padukuhan di Profil"*). |
| **Medium** | `app/Controllers/Users/MonitoringController.php:68-203`<br>`app/Services/KelasOrangTua/KurikulumService.php:438` | **N+1 Query di Halaman Monitoring & Kelas Orang Tua:** `Users\MonitoringController` mengeksekusi `1+4N` (Ibu Hamil) dan `1+6N` (Balita/Remaja) query per kunjungan; `KurikulumService::getRingkasanKurikulum()` mengeksekusi **12 query identik** ke `kot_pengaturan` per load dashboard kelas. | Batch-query detail kunjungan dengan `whereIn('kunjungan_id', ...)` dan cache nilai `skor_minimal_lulus` sekali di luar loop `foreach`. |
| **Medium** | `app/Controllers/KelasOrangTua/{Peserta,Pemantauan}Controller.php`<br>`app/Controllers/Users/ArtikelController.php` | **Pesan Validasi Berbahasa Inggris Teknis:** `$defaultLocale = 'en'` tanpa custom `errors` Bahasa Indonesia membuat pasien melihat pesan seperti *"The berat_badan_kg field must contain..."* saat salah input. | Tambahkan custom `errors` Bahasa Indonesia yang sederhana & sopan di ketiga controller (atau aktifkan paket bahasa `id`). |
| **Medium** | `app/Views/users/dashboard.php:8,95,102`<br>`app/Controllers/Users/DashboardController.php:80,113` | **Bug `lastVisit`, Sapaan `username`, & Layout Desktop Pincang:** `lastVisit` hanya mengambil kategori pertama yang ada (bukan tanggal paling baru dari 3 kategori); menyapa pakai `username` (prefix email Google) bukan `full_name`; tanggal bulan Bahasa Inggris (`date('d F Y')`); kartu tips `col-lg-6` sendirian tanpa pasangan. | Ambil `max()` tanggal kunjungan terakhir, sapa dengan `full_name`, format tanggal Indonesia, dan rombak sesuai **Blueprint Section 3**. |
| **Medium** | `app/Views/users/monitoring.php:48-84,125-171,225-234`<br>`app/Views/users/artikel-saya.php:24-86,114-131`<br>`public/assets/css/kelas-orang-tua.css:33-43,196` | **Mobile UX `360px+` & Istilah Medis:** (1) Metrik Ibu Hamil (TD, BB, LILA) tampil dobel di `small-box` dan `info-box`; (2) Accordion memakai campuran class BS5/BS4 sehingga tanpa padding; (3) Tabel 7–9 kolom memaksa scroll lebar di HP; (4) `.kot-tabs` menyembunyikan scrollbar tanpa indikator geser; (5) Input `artikel-saya.php` `< 16px` memicu auto-zoom iOS; (6) Istilah medis (`Antropometri`, `LILA`, `OHT`, `Fitofarmaka`, `ISPA`) belum diberi keterangan singkat ramah awam. | Hapus duplikasi metrik, gunakan kartu ringkas/responsive table mobile, beri indikator geser tab, pastikan input `>= 16px` (`type="tel"` untuk WA), dan tambahkan keterangan singkat dalam tanda kurung untuk istilah medis. |
| **Medium** | `app/Views/layouts/user_layout.php:11-13,207-209`<br>`app/Views/kelas_orang_tua/peserta/dashboard.php:4,463`<br>`app/Views/users/hubungi-kami.php:124` | **Performa Aset Seluler:** 6 aset dari 4 domain CDN tanpa `preconnect`; `kelas-orang-tua.css`/`js` tanpa cache-busting `?v=`; foto `Adelia.webp` 156.5 KB untuk avatar 130×130px; gambar poster di `kelas-orang-tua.js:113` tanpa `loading="lazy"`; hardcoded `#fff` di `kelas-orang-tua.css`. | Tambahkan `preconnect`, pasang `?v=` (atau `filemtime`), perkecil resolusi avatar, tambahkan `loading="lazy"`, dan gunakan CSS variable Mazer. |
| **Low** | `app/Controllers/KelasOrangTua/PemantauanController.php:51-60,154-160`<br>`app/Views/users/profil.php:66`<br>`app/Views/users/kelas_orang_tua/peserta/onboarding.php:56` | **Edge Case Input & Copywriting:** (1) Tumbuh Kembang & Swamedikasi belum menolak tanggal masa depan (`> hari ini`); (2) `profil.php` pakai `novalidate` tapi JS tidak memvalidasi `new_password`; (3) Dropdown `onboarding.php` menampilkan teks internal *"Lewati / Diatur SuperAdmin"*; (4) `Users\ArtikelController` belum memakai strict `!==` & null-guard `$user`. | Tambahkan validasi tanggal `<= date('Y-m-d')`, lengkapi validasi password client-side, ubah teks opsi menjadi *"Belum tahu / Pilih nanti"*, dan perketat guard di `ArtikelController`. |

---

### 3. Blueprint Rombak Dashboard Pengguna / Pasien (Ramah HP & Pengguna Awam — Gaya Mazer Putih Bersih)

Mengacu pada kode [app/Views/users/dashboard.php](file:///c:/laragon/www/e-asfarm-/app/Views/users/dashboard.php) saat ini (banner biru tua kaku + 3 `small-box` abu-abu dengan ikon `X` besar + tanpa progres Kelas Orang Tua + kartu tips sendirian), berikut rancangan ulang yang **terasa seperti portal kesehatan pribadi, bukan panel admin**:

#### A. Elemen yang **DIBUANG / DISEDERHANAKAN**
1. **3 Kartu `small-box` AdminLTE dengan Ikon Silang (`X`)** -> diganti daftar status ringkas yang hangat (bila belum ada data, tampilkan label netral `"Belum dimulai"` tanpa ikon silang merah/abu besar).
2. **Kartu "Informasi Kesehatan" generik 5 poin** yang memakan 50% layar tanpa aksi -> diganti kartu **Aksi Cepat & Konsultasi** yang fungsional.
3. **Sapaan `username` & Tanggal Bulan Bahasa Inggris** -> diganti **Nama Lengkap (`full_name`)** & format tanggal Indonesia (`31 Desember 2026`).
4. **Sidebar Gelap AdminLTE** -> diganti **Sidebar Putih Bersih (`#FFFFFF`)** dengan border halus `#E5ECF5` dan navigasi sederhana (Beranda, Kelas Orang Tua, Riwayat Monitoring, Artikel Saya, Profil Saya, Hubungi Kami).

#### B. Struktur Layout & Widget Prioritas (Mobile-First, Ringan & Jelas)

**Bagian 1 — Header Sapaan Ringkas & Banner Pengingat (Hanya Jika Perlu)**
- Sapaan tenang (tanpa banner kotak biru raksasa): **`Halo, [Nama Lengkap]`** + subteks 1 baris: `Padukuhan [Nama]` (atau jika `padukuhan_id` masih kosong: 1 baris tipis *"Padukuhan belum dipilih — [Pilih di Profil]"*).
- **Peringatan Kesehatan Klinis** (hanya muncul jika `$alerts` tidak kosong): kartu tipis bernuansa lembut dengan kalimat sederhana + tombol langsung `Tanya Apoteker via WhatsApp`.

**Bagian 2 — Kartu Utama: Progres Kelas Orang Tua (`col-12` / `col-lg-8`)**
- **Jika sudah terdaftar:** Menampilkan Minggu aktif (`Minggu ke-X dari 12`), progress bar Cerulean Blue `#0E7AE6`, dan 1 tombol utama **`Lanjutkan Belajar`** (plus tautan status sertifikat).
- **Jika belum terdaftar (pasien baru):** Kartu ajakan ringan 2 kalimat + 1 tombol **`Ikuti Kelas Orang Tua (12 Minggu)`** — langsung menyoroti fitur unggulan V2 di layar pertama HP!

**Bagian 3 — Kartu Pendamping: Konsultasi & Kunjungan Terakhir (`col-lg-4`)**
- Menampilkan **Tanggal Kunjungan Terakhir** (diambil dari `max()` ketiga kategori, format Indonesia) atau `"Belum ada catatan kunjungan"`.
- 1 tombol ramah: **`Hubungi Kader / Apoteker`** (`/pengguna/hubungi-kami`).

**Bagian 4 — Ringkasan Riwayat Monitoring Kesehatan (`col-12`, 3 Kartu Netral Ringkas)**
- 3 kartu putih bersih sejajar (`col-md-4`, tumpuk rapi di HP): **Ibu Hamil & Menyusui**, **Balita & Anak**, dan **Remaja**.
- Jika ada data: tampilkan status `"Tercatat"` (soft badge hijau lembut) + tautan **`Lihat Riwayat`**.
- Jika belum ada data: tampilkan status `"Belum ada catatan"` (soft badge netral) tanpa ikon silang, dengan keterangan 1 baris singkat bahwa data dicatat oleh kader/tenaga kesehatan saat pemeriksaan.

---

### 4. Checklist Persiapan Sebelum Update Template Mazer (Pemisahan Sisi Pasien vs Admin)

- [ ] **Langkah 1 — Pemisahan Bersih Layout & Aset Pasien vs Admin**
  - `user_layout.php` (Sidebar **Putih Bersih `#FFFFFF`**) dan `adminlte_layout.php` (Sidebar **Deep Navy `#13253A`**) berbagi file inti ringan (`mazer-easfarm.css`, `dashboard-core.js`, `toast.php`, `confirm_modal.php`), **tetapi** `user_layout.php` tidak memuat JS/CSS admin (`admin-dashboard.js`, `modul-handler.js`, `Summernote`) agar beban halaman seluler Pasien seminimal mungkin.
  - Tambahkan `<link rel="preconnect">` untuk Google Fonts & jsDelivr, serta cache-busting `?v=` untuk `kelas-orang-tua.css` & `kelas-orang-tua.js`.
- [ ] **Langkah 2 — Tambal Bug Keamanan, Session AJAX & Validasi Bahasa Indonesia (Sebelum / Bersamaan Fase 1)**
  - Perbaiki `AuthFilter` (cek ulang `users.active = 1` + batasi role + JSON `401` untuk AJAX) dan `SessionTimeout` + `KelasOrangTuaFilter` (kembalikan JSON `401` untuk AJAX).
  - Perketat `.done()` & `.fail()` di `kelas-orang-tua.js` (wajib cek `res.status === 'sukses'`, tangani `401/403`, tambahkan loading state & `.fail()` pada `.js-buka-materi`).
  - Tambahkan `esc()` di 3 view monitoring pasien, hapus 3 extra `</div>` di `monitoring-remaja.php`, perbaiki `lastVisit` di `Users\DashboardController`, dan tambahkan custom pesan validasi Bahasa Indonesia di `PesertaController`, `PemantauanController`, & `Users\ArtikelController`.
- [ ] **Langkah 3 — Optimasi Performa Seluler & Kompatibilitas BS5 Pasien (Fase 1 & Fase 3B)**
  - Perbaiki N+1 query di `Users\MonitoringController` (`whereIn`) dan cache `skor_minimal_lulus` di `KurikulumService::getRingkasanKurikulum()`.
  - Migrasi seluruh komponen Kelas Orang Tua Peserta (`dashboard.php`, `onboarding.php`, `modal_belajar.php`, `form_swamedikasi.php`, `kelas-orang-tua.js`, `kelas-orang-tua.css`) ke Bootstrap 5 (`data-bs-*`, `.form-check`, `.ratio.ratio-16x9`, `bootstrap.Modal`) dan pastikan semua input mobile `>= 16px`.
  - Ganti seluruh `alert()`/`confirm()` di `artikel-saya.php` & `kelas-orang-tua.js` ke `window.showToast()` & `window.showConfirm()`.
- [ ] **Langkah 4 — QA Khusus Pasien di Smartphone (`360px`–`390px`)**
  - Uji 2 skenario akun pasien: **(A) Pasien Google Baru** (0 monitoring, 0 Kelas Ortu, `padukuhan_id = NULL`) dan **(B) Pasien Aktif** (punya monitoring + progres Kelas Ortu + artikel) — pastikan tidak ada horizontal scroll, video YouTube & kuis berjalan mulus, dan Toast muncul pada semua aksi.
