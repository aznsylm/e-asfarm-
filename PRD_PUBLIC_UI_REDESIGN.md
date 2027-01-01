# PRD: Pembaruan Tampilan (UI/UX Redesign) Seluruh Halaman Publik E-Asfarm

**Versi:** 3.0 (Final — Disetujui User)  
**Tanggal:** 24 Desember 2026  
**Referensi Visual:** BootstrapMade — **Enamel** (File ZIP referensi tersedia di workspace)  
**Prioritas Utama:** Mobile-First & Performa Ringan (Target Pengguna Dominan via HP)  
**Status:** Final — Siap Eksekusi (Fase 1–6)

---

## 1. Latar Belakang & Tujuan

### Masalah Saat Ini (Berdasarkan Audit Teknis & Aset)
- Tampilan halaman publik terasa kaku, kurang *full-width*, inkonsisten (`border-radius: 0` bercampur elemen rounded), dan CSS/JS tersebar inline di banyak file.
- **Beban halaman sangat berat untuk pengguna HP:**
  - `public/assets/css/styles.css` berukuran **926 KB** (hampir 1 MB CSS saja).
  - Memuat **3 library ikon sekaligus** (Font Awesome + Tabler Icons + Iconify) dan 6+ file JS template lama (`vendor.min.js`, `app.init.js`, `app.min.js`, dll.).
  - Aset gambar statis terlalu besar (`Aizan-Syalim.png` **20 MB**, `hero2.jpg` **1.6 MB**, `Logo-Tut-Wuri.png` **1.4 MB**, `hero1.jpg` **912 KB**).
  - Gambar upload artikel/poster mencapai **1.3–1.7 MB/file** tanpa kompresi otomatis.
  - Preloader layar penuh memperlambat persepsi muat (*First Contentful Paint*).
- Tombol melayang WhatsApp terlalu besar di mobile (`120px × 150px`), menutupi konten layar HP.
- Ditemukan bug link di `Home.php` (`artikel/kategori/$slug` padahal route yang benar adalah `artikel/$slug`), 10+ query berulang di `Home::beranda()`, `/kontak` belum memiliki view, dan `public/sw.js` meng-cache file mati.

### Tujuan Redesign
1. Mengadopsi **sistem visual Enamel secara presisi** (tipografi editorial, *porcelain-white*, *whitespace* lega, garis batas tipis `1px`, Bento Grid, ritme layout full-width) yang disesuaikan penuh dengan domain **E-Asfarm**.
2. Menjadikan halaman publik **sangat ringan, cepat, dan nyaman di HP (`360px+`)** dengan memangkas beban aset secara agresif.
3. Menulis **copywriting yang lugas, hangat, dan membumi** untuk warga, ibu hamil, dan kader — tanpa narasi berlebihan.
4. Merapikan **struktur file, folder, CSS, dan JS publik** agar bersih, modular, dan mudah dirawat.
5. Membuat **Favicon & set ikon PWA** yang selaras, plus **Open Graph (preview link WhatsApp)** dan tombol bagikan ke WA.
6. **Mempertahankan 100% AdminLTE** untuk Dashboard Admin & Pengguna serta seluruh fungsi keamanan (CSRF, XSS sanitizer, IDOR fix, PWA, konsultasi WA).

---

## 2. Ruang Lingkup (Scope)

### ✅ Masuk Ruang Lingkup (In-Scope)
- **Design System & Aset Publik:** CSS/JS baru yang ringan, lepas total CSS/JS template lama (`styles.css`, `vendor.min.js`, dll.) dari halaman publik, Favicon baru (`svg`, `ico`, `apple-touch-icon`), sinkronisasi ikon PWA (`manifest.json`), optimasi gambar statis, dan perbaikan cache `public/sw.js`.
- **Optimasi Backend Ringan:**
  - Merapikan query `Home::beranda()` (pangkas query duplikat + tambah statistik real) dan memperbaiki bug link `$artikelLink` (`artikel/$slug`).
  - Auto-resize & kompresi gambar saat upload artikel/poster/modul menggunakan CI4 Image Manipulation (GD) agar ukuran file tetap kecil.
- **Master Layout & Partials Publik:** `app/Views/layouts/app.php` dan komponen modular di `app/Views/layouts/partials/`.
- **Seluruh Halaman Publik:**
  1. Beranda (`app/Views/home.php`)
  2. Layanan (`app/Views/pages/layanan.php`)
  3. Tentang Kami (`app/Views/pages/tentang-kami.php`)
  4. Kontak (`app/Views/pages/kontak.php` — *baru*)
  5. Poster Edukasi (`app/Views/pages/poster.php`)
  6. Modul Pembelajaran (`app/Views/pages/modul.php`)
  7. Tanya Jawab / FAQ (`app/Views/pages/tanya-jawab.php`)
  8. Daftar & Kategori Artikel (`app/Views/post/category.php`)
  9. Baca Artikel (`app/Views/post/single.php`)
  10. Hasil Pencarian Global (`app/Views/search/results.php`)
  11. Login (`app/Views/auth/login.php`)
  12. Halaman 404 Publik (`app/Views/errors/html/error_404.php` — *diselaraskan*)

### ❌ Di Luar Ruang Lingkup (Out-of-Scope)
- Dashboard Admin (`adminlte_layout.php` & `app/Views/admin/*`) — **tetap AdminLTE**.
- Dashboard Pengguna (`user_layout.php` & `app/Views/users/*`) — **tetap AdminLTE**.
- Perubahan skema database dan logika bisnis monitoring.
- Section komersial milik Enamel yang tidak relevan dengan E-Asfarm (tabel tarif/Fee Schedule, daftar asuransi, 32-tooth chart, testimoni fiktif).

---

## 3. Aturan Visual, Copywriting & Anti-Pattern

### 3.1 Bahasa Visual Enamel
- **Latar & Permukaan:** Porcelain White (`#FAF8F5`) dan Pure White (`#FFFFFF`) dengan section bergantian bernuansa sangat lembut (`#F2F5F4`).
- **Garis & Kedalaman:** Utamakan *hairline border* (`1px solid rgba(22, 38, 37, 0.10)`) dan *whitespace* lega — bukan shadow tebal.
- **Tipografi Editorial:**
  - Heading: `Red Hat Display` (weight `600`, `700`; letter-spacing `-0.02em`).
  - Body & UI: `Nunito Sans` (weight `400`, `600`, `700`; body minimal `15px–16px`, `line-height: 1.65`).
- **Warna Aksen (Final):** **Mulberry `#6B2D48`** (persis demo Enamel) + Porcelain `#FAF8F5` + Ink `#1B1918` + Muted `#5A5557`.
- **Radius Konsisten:** Card `20px`, Bento container `24px`, Input `12px`, Button utama `999px` (pill) atau `10px`.
- **Animasi:** AOS ringan (`fade-up`, `500ms`, `once: true`) dengan dukungan `prefers-reduced-motion`.

### 3.2 Anti-Pattern "AI Slop" (DILARANG)
- ❌ Gradient ungu/biru/neon atau background blob warna-warni generik.
- ❌ Glassmorphism blur berlebihan dan drop-shadow tebal pada semua card.
- ❌ Emoji di judul section, navbar, atau tombol (`🚀`, `✨`, `💡`, dll.).
- ❌ Layout 3-kolom seragam dengan ikon bulat warna-warni di setiap kartu.
- ❌ Angka statistik palsu, testimoni fiktif, atau klaim medis tanpa data.

### 3.3 Standar Copywriting (Kontekstual & Membumi)
- **Nada bicara:** Tenang, jelas, ramah, dan praktis (mudah dipahami ibu hamil, warga desa, dan kader).
- **Dilarang:** Kalimat hiperbolis seperti *"revolusioner"*, *"transformasi digital"*, *"solusi terbaik masa depan"*.
- **Aturan panjang teks:**
  - Judul section: **3–6 kata** (contoh: *"Layanan Pendampingan"*, *"Artikel Terbaru"*, *"Pertanyaan Umum"*).
  - Subjudul: **maksimal 1 kalimat fungsional** (atau dihilangkan jika judul sudah jelas).
  - Label tombol: langsung ke aksi (*"Konsultasi Pakar"*, *"Masuk Akun"*, *"Baca Artikel"*, *"Unduh Modul"*).

---

## 4. Strategi Mobile-First & Optimasi Performa (Prioritas Utama)

### 4.1 Bagian yang Dimaksimalkan untuk Kecepatan
1. **Pangkas Total Aset CSS & JS Publik (Hemat > 1 MB!):**
   - Lepas `assets/css/styles.css` (926 KB), `vendor.min.js`, `app.init.js`, `app.min.js`, `sidebarmenu-default.js`, `homepage.js`, `iconify-icon`, dan `tabler-icons`.
   - Gunakan **Bootstrap 5 CSS/JS** + CSS Enamel modular (~20 KB) + **1 library ikon saja** (Bootstrap Icons) + **Vanilla JS** (tanpa jQuery di halaman publik).
   - **Hapus Preloader layar penuh** agar konten langsung tampil (*instant first paint*).
2. **Optimasi Gambar (Penyumbang 80%+ Berat Halaman di Mobile):**
   - Kompres & konversi aset statis raksasa (`Aizan-Syalim.png` 20 MB, `hero1/hero2.jpg`, `Logo-Tut-Wuri.png`) ke format **WebP** ukuran ideal (< 120 KB untuk hero, < 30 KB untuk logo/foto profil).
   - Tambahkan **auto-resize & kompresi WebP/JPEG** (max width `1200px`, quality `80%`) pada proses upload artikel, poster, dan modul agar gambar baru tidak lagi > 1 MB.
   - Wajib atribut `loading="lazy"` & `decoding="async"` untuk semua gambar di bawah layar pertama, serta `fetchpriority="high"` khusus gambar hero utama.
3. **Optimasi Font & Caching:**
   - Google Fonts hanya memuat weight yang dipakai (`Red Hat Display: 600,700` & `Nunito Sans: 400,600,700`) dengan `display=swap` + `<link rel="preconnect">`.
   - Aktifkan kompresi Gzip/Deflate dan `Expires` cache header di `public/.htaccess`.
   - Bersihkan & perbarui `public/sw.js` agar PWA hanya meng-cache aset ringan yang benar-benar ada.
4. **Optimasi Backend (`Home::beranda()`):**
   - Pangkas 10+ query berulang menjadi ~4–5 query terstruktur (artikel terbaru, kategori aktif, statistik real, running text, FAQ preview).

### 4.2 UX Mobile-First (`360px – 430px`)
- **Thumb-Friendly:** Semua tombol, link menu, dan tab memiliki area sentuh minimal `44px × 44px`.
- **Filter Kategori Horizontal Scroll:** Tab kategori di mobile dapat digeser ke samping (`overflow-x: auto; white-space: nowrap`) agar tidak menumpuk berbaris-baris ke bawah.
- **Floating WA Proporsional:** Ukuran `52px × 52px` bulat di pojok kanan bawah mobile (tidak menutupi teks/tombol), dan pill ringkas *"Konsultasi"* di desktop.
- **Pintu Install PWA Halus:** Tombol ringan *"Pasang di HP"* muncul otomatis di menu mobile/footer hanya jika browser mendukung `beforeinstallprompt` (tanpa popup mengganggu).
- **Zero Horizontal Overflow:** Wajib lulus uji di lebar layar `360px`.

### 4.3 Target Performance Budget
- **Total Transfer Awal (HTML + CSS + JS + Font):** `< 250 KB` (turun dari `> 2.5 MB`).
- **Gambar Hero Utama (LCP):** `< 150 KB` (WebP).
- **Target Google PageSpeed Insights (Mobile):** `85 – 95+`.

---

## 5. SEO, Open Graph (WhatsApp Share) & Aksesibilitas

- **Open Graph Meta Tags (`app.php` & `single.php`):** Memanfaatkan kolom `seo_title`, `meta_description`, dan thumbnail `image` dari database untuk `og:title`, `og:description`, `og:image`, dan `og:url` agar link artikel yang dibagikan ke **grup WhatsApp** tampil rapi dengan gambar & ringkasan.
- **Tombol Bagikan Artikel (`single.php`):** Tombol cepat **Bagikan ke WhatsApp** & **Salin Link** + estimasi waktu baca.
- **Aksesibilitas (WCAG AA):** Kontras teks minimal `4.5:1`, indikator `focus-visible` yang jelas (menghapus `outline: none !important`), dan dukungan `prefers-reduced-motion`.

---

## 6. Perbaikan PWA & Konsultasi WhatsApp (Hasil Audit Teknis)

### 6.1 Perbaikan PWA (`public/sw.js`, `manifest.json`, `public/offline.html`)
- **Hapus URL 404 dari `urlsToCache`:** Buang `/home`, `/assets/css/style.css`, dan `/assets/js/main.js` yang selama ini membuat `cache.addAll()` gagal total saat install Service Worker.
- **Ubah Strategi Cache Halaman HTML ke Network-First:** Halaman `/` dan halaman publik lain wajib **Network-First** (ambil konten & token CSRF terbaru dari server; gunakan cache hanya saat benar-benar offline). Strategi **Cache-First** hanya dipakai untuk aset statis (CSS, JS, gambar, font).
- **Kecualikan Rute Privat:** Tambahkan `/pengguna`, `/login`, dan `/logout` ke daftar pengecualian (selain `/admin`, `/api`, `/auth/`) agar halaman privat tidak pernah di-cache.
- **Tambahkan `public/offline.html`:** Halaman fallback offline ringan & rapi bergaya Enamel saat user offline membuka halaman yang belum pernah di-cache.

### 6.2 Perbaikan Button & Logika Konsultasi WhatsApp (`wa-consult.js` & `wa_widget.php`)
- **Fix Nomor WA Bidan:** Perbaiki format nomor dari `62088233780554` (invalid karena ada angka `0` setelah `62`) menjadi **`6288233780554`**.
- **Fix Logika Penentuan Pakar (Exact Match):** Ganti pencocokan substring `allText.includes(keyword)` (yang menyebabkan kasus *"Mual muntah berat"* salah arah ke Farmasi karena cocok dengan `"mual"` dan `"muntah"`) menjadi **pemetaan exact per item (`value → expert`)** sehingga kasus darurat/kehamilan tidak pernah salah arah.
- **Filter Keluhan Sesuai Kategori (Step 2 → Step 3):** Hanya tampilkan keluhan yang relevan dengan kategori yang dipilih (mis. keluhan *gerakan janin / persiapan persalinan* hanya muncul untuk *Kehamilan*, tidak muncul saat memilih *Balita* atau *Remaja*), agar daftar jauh lebih ringkas di HP.
- **UX Mobile & Navigasi Form:**
  - Cegah tombol `Enter` di Step 1–3 men-submit form sebelum Step 4.
  - Tutup modal saat klik di luar area modal atau menekan `Escape`.
  - Ganti `alert()` setelah `window.open` dengan layar ringkasan singkat (menampilkan nama pakar tujuan + tombol langsung *"Buka WhatsApp"* agar tidak terblokir popup blocker HP).
  - Pisahkan konfigurasi nomor pakar ke struktur data rapi di `public/assets/js/public/wa-consult.js`.

### 6.3 Perbaikan Login & Auth (`AuthController.php`, `LoginAttemptModel.php`, `UserModel.php`, `auth_helper.php`, `login.php`)
- **Cek Status Akun Aktif:** Tolak login jika `$user['active'] != 1` dengan pesan yang jelas.
- **Fix Reset Lockout 15 Menit (`LoginAttemptModel.php`):** Saat `locked_until` sudah lewat (`<= time()`), otomatis reset `attempts` ke `0` dan `locked_until` ke `null` agar user tidak langsung terkunci lagi setelah 1x salah pasca masa tunggu.
- **Normalisasi Input Ramah Mobile (`AuthController.php`):**
  - `trim()` input email/nomor HP dan validasi server-side jika kosong (jangan catat ke `login_attempts`).
  - Perbandingan email SuperAdmin dibuat *case-insensitive* (`strtolower()`).
  - Normalisasi nomor HP: ubah `+62...`, `62...`, serta hapus spasi/strip (`-`) menjadi format `08...` sebelum dicocokkan ke database.
- **UX Halaman Login (`login.php`):**
  - Gunakan `old('email')` (`withInput()`) agar user tidak mengetik ulang saat salah password.
  - Tambahkan `autocomplete="username"` dan `autocomplete="current-password"`, serta `action="<?= base_url('auth/login') ?>"`.
  - Hapus pembatasan `minlength` yang tidak perlu pada form login (cukup `required`).
- **Kebersihan Kode Auth:**
  - Hapus sisa rule validasi kolom `'village'` yang sudah tidak ada di `UserModel.php`.
  - Tambahkan `padukuhan_id` pada `current_user()` di `auth_helper.php`.
  - Catat pengaktifan `Cookie::$secure = true` saat deploy HTTPS di production.

---

## 7. Struktur File, Folder & Code yang Bersih

```text
public/
├── favicon.svg                          # Favicon vektor utama
├── favicon.ico                          # Fallback browser lama
├── manifest.json                        # Sinkron dengan ikon PWA baru
├── offline.html                         # Halaman fallback offline gaya Enamel
├── sw.js                                # Cache bersih hanya aset aktif
└── assets/
    ├── css/public/
    │   ├── tokens.css                   # CSS Variables (warna, font, radius, spacing)
    │   ├── base.css                     # Reset ringan, tipografi, .article-prose (CKEditor)
    │   ├── components.css               # Navbar, Footer, Card, Bento, Accordion, Modal WA
    │   └── pages.css                    # Styling spesifik Beranda, Login, Detail Artikel
    ├── js/public/
    │   ├── main.js                      # Sticky header, search modal, counter, PWA install
    │   └── wa-consult.js                # Logika konsultasi WA 4-step (dipisah dari app.php)
    └── images/icons/
        ├── icon-152x152.png             # PWA icon (selaras favicon)
        ├── icon-192x192.png             # PWA icon + apple-touch-icon
        └── icon-512x512.png             # PWA splash icon

app/Views/layouts/
├── app.php                              # Master layout ramping (0 CSS/JS inline panjang)
└── partials/
    ├── announcement_bar.php             # Tampilan halus untuk RunningTextModel SuperAdmin
    ├── navbar.php                       # Sticky header + mobile offcanvas
    ├── search_modal.php                 # Modal pencarian global
    ├── wa_widget.php                    # Floating button WA proporsional + modal 4-step
    ├── footer.php                       # Footer 4 kolom bersih
    └── page_header.php                  # Header seragam untuk semua sub-halaman
```

---

## 8. Rancangan Halaman & Penanganan Edge Cases

### 8.1 Beranda (`home.php`)
1. **Announcement Bar** *(dari `RunningTextModel`)*: 1 baris tipis & tenang di atas navbar (bukan ticker cepat ala TV), bisa diklik ke poster/modul terkait.
2. **Hero Full-Width + Quick Action Dock:** Headline singkat, 1 kalimat pengantar, 2 tombol aksi, visual utama (WebP terkompresi), dan 3 pintasan cepat (*Masuk / Pantau Riwayat*, *Konsultasi WhatsApp*, *Cari Materi*).
3. **Bento Grid — Ruang Lingkup Pendampingan:** Ibu Hamil & Etnomedisin (kartu utama), Balita & Tumbuh Kembang, Remaja & Anemia, serta pintasan Poster & Modul.
4. **Statistik Real (Data Database):** Total Artikel, Padukuhan, Poster & Modul, dan Peserta Terpantau.
5. **Alur Pendampingan (4 Langkah Singkat):** `01 Pendataan Kader` → `02 Pemeriksaan Rutin` → `03 Edukasi & Konsultasi` → `04 Riwayat & Laporan`.
6. **Artikel Terbaru (Tab Kategori AJAX):** Tab pill scrollable di mobile, loading state halus saat ganti tab, empty state rapi jika kategori kosong.
7. **Poster & Modul Pilihan:** Grid rasio seragam + tautan ke halaman lengkap.
8. **Tanya Jawab (Accordion):** 4–5 FAQ terbaru dari database + tautan semua FAQ.

### 8.2 Halaman Lainnya & Edge Cases
- **Artikel (`category.php`, `single.php`):** Rasio gambar seragam (`aspect-ratio: 16/10`, `object-fit: cover`) + fallback placeholder bersih jika gambar kosong/rusak. Halaman baca memakai `.article-prose` (`max-width: 720px`) agar gambar & tabel dari CKEditor rapi di HP, plus sanitasi XSS `DOMDocument` tetap aktif.
- **Poster, Modul, FAQ, Pencarian, Layanan, Tentang Kami, Kontak, Login, 404:** Seluruhnya menggunakan `page_header.php`, empty state terstandar, dan konsisten 1 Design System.

---

## 9. Tahapan Eksekusi & Checklist Pengujian

- **Git Branch Terpisah:** Seluruh pengerjaan dilakukan di branch `redesign/public-enamel` agar `main` tetap aman sampai disetujui.

| Fase | Ruang Lingkup Pekerjaan |
|---|---|
| **Fase 1** | Setup branch, perbaikan Backend Auth (`AuthController`, `LoginAttemptModel`, `UserModel`, `auth_helper`), optimasi query & bug link di `Home.php`, serta auto-kompresi gambar upload |
| **Fase 2** | Buat Favicon + sinkronisasi ikon PWA (`manifest.json`), perbaiki `public/sw.js` & `public/offline.html`, serta optimasi Gzip/Cache di `public/.htaccess` |
| **Fase 3** | Bangun Design System (`tokens.css`, `base.css`, `components.css`, `pages.css`), `main.js`, `wa-consult.js` (fix nomor Bidan & exact match), dan Master Layout + Partials (`app.php`, `navbar`, `footer`, `wa_widget`, dll.) |
| **Fase 4** | Rombak total Beranda (`home.php`) + kompres aset gambar statis besar ke WebP |
| **Fase 5** | Rombak seluruh sub-halaman publik (`category`, `single`, `poster`, `modul`, `tanya-jawab`, `results`, `layanan`, `tentang-kami`, `kontak`, `login`, `404`) |
| **Fase 6** | Uji responsivitas (`1440px`, `768px`, `360px`), verifikasi fungsi (Login, AJAX, WA, CSRF, PWA, AdminLTE), dan `php -l` seluruh file |

### Checklist Pengujian Wajib
- [ ] Tampilan & interaksi di `1440px` (Desktop), `768px` (Tablet), dan `360px` (Mobile — 0 horizontal scroll).
- [ ] Semua fitur berfungsi: Login (Email/No. HP), Filter Artikel AJAX, Pencarian Global, Konsultasi WA 4-step, Share WA, CSRF, dan PWA.
- [ ] Console Browser: `0 JS errors` & `0 404 assets`.
- [ ] Dashboard Admin & Pengguna (AdminLTE) tetap berjalan normal tanpa perubahan.

---

## 10. Keputusan Final User (Terkunci)

1. **Referensi Piksel Enamel:** Menggunakan file ZIP Enamel yang sudah tersedia di project sebagai referensi desain & token CSS.
2. **Warna Aksen:** **Opsi B — Mulberry `#6B2D48`** (persis referensi Enamel).
3. **Hero Visual Beranda:** Visual baru yang bersih & modern, tetap selaras dengan tema banner lama (disimpan dalam format WebP ringan).
4. **Konsep Favicon:** Simbol **kesehatan (daun/hati + medis)** dalam format SVG, ICO, dan ikon PWA (152/192/512px).
5. **Lupa Password (Modal Login):** **Dihilangkan** dari halaman login.
