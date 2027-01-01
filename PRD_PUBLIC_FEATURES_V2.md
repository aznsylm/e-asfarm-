# PRD: Fitur Interaktif Publik E-Asfarm (Kalkulator, Etnomedisin, Bookmark & Aksesibilitas Baca)

**Versi:** 1.0 (Draft untuk Review)  
**Tanggal:** 24 Desember 2026  
**Desain:** Selaras dengan Design System Publik E-Asfarm (**Bright Cerulean Blue `#0E7AE6`** + Enamel Editorial, Mobile-First)  
**Prinsip Teknis:** Ringan (< 15 KB tambahan), Tanpa Migrasi Database, 100% Ramah HP (`360px+`), Tanpa Mengubah AdminLTE

---

## 1. Tujuan Pengembangan

Meningkatkan manfaat nyata halaman publik E-Asfarm bagi **ibu hamil, ibu menyusui, orang tua balita, remaja, dan kader** sehingga website tidak hanya menjadi tempat membaca artikel, tetapi juga alat bantu kesehatan harian yang ringan dan mudah diakses tanpa wajib login.

---

## 2. Ruang Lingkup (4 Fitur Terpilih)

| No | Fitur | Lokasi / Route | Kebutuhan DB |
|---|---|---|---|
| **1** | **Kalkulator Kesehatan Mandiri** (HPL Kehamilan & IMT Kemenkes RI) | `/kalkulator` + pintasan di Navbar & Quick Action Dock | Tidak (100% Client-Side JS) |
| **2** | **Panduan Etnomedisin Aman** (Filter Sasaran & Keluhan) | `/etnomedisin` + pintasan di Navbar & Bento Grid | Tidak (Data terstruktur di `app/Config/EtnomedisinData.php` agar mudah diperbarui tim Farmasi) |
| **3** | **Bookmark / Simpan Artikel Favorit** | Kartu Artikel, `single.php`, & Drawer "Tersimpan" di Navbar | Tidak (`localStorage` + ramah PWA offline) |
| **4** | **Pengatur Ukuran Teks (`A-` / `A` / `A+`)** | Halaman Baca Artikel (`single.php`) | Tidak (`localStorage`, tersimpan otomatis) |

*(Fitur Jadwal Posyandu sengaja tidak dimasukkan pada tahap ini sesuai arahan user.)*

---

## 3. Spesifikasi Detail Per Fitur

### 3.1 Fitur 1: Kalkulator Kesehatan Mandiri (`/kalkulator`)

Halaman publik baru (`app/Views/pages/kalkulator.php`) dengan 2 tab bersih yang dapat langsung dipakai di HP:

#### A. Kalkulator HPL & Usia Kehamilan
- **Input:**
  - Tanggal **HPHT** (Hari Pertama Haid Terakhir) — wajib.
  - Panjang siklus haid (hari) — opsional, default `28` hari (rentang `21–35`).
- **Perhitungan (Rumus Naegele + koreksi siklus):**
  - `HPL = HPHT + 280 hari + (siklus - 28) hari`.
  - `Usia Kehamilan = selisih hari dari HPHT hingga hari ini` → ditampilkan dalam format **X minggu Y hari**.
  - Validasi ramah: menolak tanggal HPHT di masa depan atau lebih dari 42 minggu yang lalu dengan pesan jelas.
- **Output:**
  - Tanggal Perkiraan Persalinan (**HPL**) dalam format Indonesia (contoh: *14 Agustus 2027*).
  - Usia kehamilan saat ini + label **Trimester 1 / 2 / 3** + progress bar visual (`0–40 minggu`).
  - Ringkasan fokus pemeriksaan sesuai trimester (mis. Trimester 1: asam folat & skrining awal; Trimester 2: pemantauan TD/LILA & TTD; Trimester 3: persiapan persalinan & tanda bahaya).
  - Tombol aksi: **Konsultasi Bidan (WA)** & **Baca Artikel Kehamilan**.

#### B. Kalkulator IMT / Status Gizi (Standar Kemenkes RI)
- **Input:** Berat Badan (`kg`) & Tinggi Badan (`cm`).
- **Perhitungan:** `IMT = BB / (TB_meter ^ 2)` (1 angka di belakang koma).
- **Kategori Standar Kemenkes RI:**
  - `< 17.0` : Kurus Tingkat Berat
  - `17.0 – 18.4` : Kurus Tingkat Ringan
  - `18.5 – 25.0` : **Normal**
  - `25.1 – 27.0` : Gemuk Tingkat Ringan
  - `> 27.0` : Gemuk Tingkat Berat (Obesitas)
- **Output:** Nilai IMT, badge kategori warna lembut (hijau/biru/amber/merah), indikator posisi pada bar skala, saran praktis 1–2 kalimat, serta tombol **Konsultasi Ahli Gizi (WA)**.

#### Disclaimer Medis (Wajib Tampil Ringkas)
> *"Hasil perhitungan bersifat estimasi edukatif dan tidak menggantikan pemeriksaan langsung oleh bidan, dokter, atau tenaga kesehatan."*

---

### 3.2 Fitur 2: Panduan Etnomedisin Aman (`/etnomedisin`)

Halaman publik baru (`app/Views/pages/etnomedisin.php`) yang menonjolkan ciri khas utama E-Asfarm (**etnomedisin berbasis keamanan farmasi**):

- **Filter Interaktif (Tanpa Reload, Scrollable di Mobile):**
  - Filter **Sasaran:** `Semua`, `Ibu Hamil`, `Ibu Menyusui`, `Balita`, `Remaja`.
  - Kotak **Saring Cepat** berdasarkan nama bahan atau keluhan (contoh: *jahe, daun katuk, mual, batuk, ASI, nyeri haid*).
- **Struktur Setiap Kartu Bahan Etnomedisin:**
  - **Nama Bahan** (contoh: *Jahe (Zingiber officinale)*, *Daun Katuk*, *Kunyit Asam*, *Kencur*, *Madu Murni*, *Daun Kelor*, *Temulawak*, *Bawang Merah*).
  - **Badge Sasaran Aman** (jelas membedakan mana yang aman untuk ibu hamil/menyusui dan mana yang punya batasan usia balita, misalnya madu **tidak untuk bayi < 1 tahun**!).
  - **Keluhan / Manfaat Utama** (ringkas, 1–2 baris).
  - **Cara Penyajian Sederhana** (praktis untuk rumah tangga).
  - **Catatan Kewaspadaan Farmasi** (batas dosis/kondisi pantangan & kapan harus segera ke tenaga kesehatan).
- **Sumber Data Terstruktur:** Disimpan di `app/Config/EtnomedisinData.php` (array PHP bersih) agar tim Farmasi mudah menambah/mengoreksi materi kapan saja tanpa menyentuh HTML.
- **CTA Bawah:** Tombol **Tanya Apoteker via WhatsApp** jika warga ragu tentang interaksi obat tradisional dengan obat modern.

---

### 3.3 Fitur 3: Bookmark / Simpan Artikel Favorit (LocalStorage)

- **Tombol Simpan:**
  - Tersedia di halaman baca artikel (`single.php`) sebagai tombol pill **Simpan / Tersimpan** (`bi-bookmark` / `bi-bookmark-fill`).
  - Tersedia juga ikon bookmark kecil (`36×36px`) di sudut kartu artikel pada `home.php` dan `post/category.php`.
- **Penyimpanan (`localStorage`):**
  - Key: `easfarm_bookmarks_v1` (menyimpan `{ slug, title, category, url, savedAt }`).
  - Tidak butuh akun/login dan tetap bisa dibuka daftarnya saat mode offline (PWA).
- **Drawer / Modal "Bacaan Tersimpan":**
  - Ikon bookmark kecil dengan angka jumlah (*badge*) di Navbar Desktop & Mobile Drawer.
  - Menampilkan daftar artikel tersimpan, tombol langsung **Baca**, tombol **Hapus**, serta empty state bersih jika belum ada bacaan disimpan.

---

### 3.4 Fitur 4: Pengatur Ukuran Teks di Halaman Baca Artikel (`single.php`)

- **Kontrol Ringkas** di atas konten `.article-prose`:
  - 3 tombol sentuh nyaman: **`A-`** (perkecil), **`A`** (reset normal), **`A+`** (perbesar) + label persentase/level (`Normal`, `Besar`, `Sangat Besar`).
  - Rentang ukuran font: `15px` (Kecil), `16.5px` (Normal — default), `18.5px` (Besar), `20.5px` (Sangat Besar), dengan `line-height` otomatis proporsional.
- **Persistensi:** Disimpan di `localStorage` (`easfarm_font_size`) agar preferensi warga otomatis berlaku di semua artikel berikutnya.

---

## 4. Rencana Perubahan File & Integrasi Navigasi

| File | Perubahan |
|---|---|
| `app/Config/Routes.php` | Tambah `GET /kalkulator` → `Home::kalkulator` & `GET /etnomedisin` → `Home::etnomedisin` |
| `app/Config/EtnomedisinData.php` | *(Baru)* Kumpulan data panduan etnomedisin terstruktur (8–10 bahan umum & aman) |
| `app/Controllers/Home.php` | Tambah method `kalkulator()` dan `etnomedisin()` |
| `app/Views/pages/kalkulator.php` | *(Baru)* Halaman Kalkulator HPL & IMT |
| `app/Views/pages/etnomedisin.php` | *(Baru)* Halaman Panduan Etnomedisin Aman |
| `app/Views/layouts/partials/navbar.php` | Tambah menu `Etnomedisin` & `Kalkulator` (di dropdown Edukasi/Layanan + mobile drawer) + tombol **Tersimpan** dengan badge jumlah |
| `app/Views/layouts/partials/bookmarks_modal.php` | *(Baru)* Modal/drawer daftar bacaan tersimpan |
| `app/Views/post/single.php` | Tambah kontrol **`A-` / `A` / `A+`** dan tombol **Simpan Artikel** |
| `app/Views/home.php` & `app/Views/post/category.php` | Tambah tombol ikon **Simpan** ringan di kartu artikel + pintasan ke Kalkulator/Etnomedisin |
| `public/assets/js/public/main.js` | Tambah logika ringan Bookmark (`localStorage`) & Pengatur Ukuran Teks |
| `public/assets/js/public/kalkulator.js` | *(Baru, hanya dimuat di `/kalkulator`)* Logika hitung HPL & IMT |
| `public/sw.js` | Bump cache version agar aset baru langsung aktif |

---

## 5. Kriteria Keberhasilan & Uji
- [ ] Kalkulator HPL & IMT menghitung akurat + validasi input berjalan rapi di HP `360px`.
- [ ] Filter sasaran & pencarian cepat di `/etnomedisin` berjalan instan tanpa reload.
- [ ] Bookmark artikel tersimpan saat halaman di-refresh & dapat dihapus dari modal Tersimpan.
- [ ] Pengatur ukuran teks (`A-` / `A` / `A+`) mengubah ukuran `.article-prose` dan tetap diingat di artikel lain.
- [ ] Semua file lolos `php -l`, `0` error di Console Browser, dan AdminLTE tetap tidak terganggu.

---

## 6. Konfirmasi Sebelum Eksekusi
1. Untuk **Panduan Etnomedisin (`/etnomedisin`)**, apakah setuju kita mulai dengan **8–10 bahan etnomedisin paling umum di masyarakat Indonesia** (Jahe, Daun Katuk, Daun Kelor, Kunyit, Kencur, Temulawak, Madu Murni dengan peringatan <1 tahun, Bawang Merah) yang mudah diedit tim Farmasi di `app/Config/EtnomedisinData.php`?
2. Untuk penempatan di **Navbar**, lebih suka **`Kalkulator`** & **`Etnomedisin`** masuk di dalam dropdown **Edukasi** (agar navbar desktop tetap ringkas 1 baris), atau berdiri sebagai menu utama terpisah?
