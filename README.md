# SIP-Posyandu Terpadu
**Sistem Informasi Pelayanan Posyandu untuk Pemantauan Tumbuh Kembang Balita serta Manajemen Logistik Gizi dan Pelaporan SKDN Otomatis**

Aplikasi web berbasis **Laravel 11 LTS** yang mendigitalkan alur kerja **Sistem 5 Meja Posyandu** secara *real-time*, mengotomasi perhitungan antropometri standar **WHO (2006) & Permenkes RI No. 2 Tahun 2020**, mengendalikan stok gizi berbasis **FEFO (*First Expired, First Out*)**, serta menghasilkan laporan bulanan **SKDN** siap cetak.

---

## ✨ Fitur Utama Sistem

1. **Digitalisasi Alur Sistem 5 Meja Posyandu:**
   * **Meja 1 (Pendaftaran):** Presensi sasaran ($D$), pencarian NIK/Nama/Kode Balita, serta dukungan pendaftaran bayi baru lahir yang belum memiliki NIK via kode unik otomatis (`BLT-YYYY-XXXX`).
   * **Meja 2 (Penimbangan & Pengukuran):** Input BB, TB/PB (koreksi otomatis $0,7\text{ cm}$ telentang vs berdiri), Lingkar Kepala, LILA, status ASI Eksklusif ($0-6\text{ bulan}$), dan pemeriksaan **Edema Bilateral** (*Kwashiorkor*). Dilengkapi *guard* **WHO BIV ($\pm 6\text{ SD}$)** & peringatan tinggi badan menyusut.
   * **Meja 3 (KMS Digital & Deteksi Dini):** Kalkulasi $Z$-Score asimetris, kurva interaktif pita warna KMS (**Chart.js**), status KBM ($N/T/B/O$), pemantauan *Catch-Up Weight*, serta alarm merah otomatis untuk kasus kritis **2T (Tidak Naik 2 Bulan Berturut-turut)**.
   * **Meja 4 (Logistik Gizi & FEFO):** Rekomendasi otomatis penerima PMT Pemulihan & Vitamin A, evaluasi efektivitas PMT (*Before-After*), cek interval minimal 6 bulan Vitamin A, serta pemotongan stok lintas *batch* (*Partial Batch FEFO*) dengan `DB::transaction()` dan `lockForUpdate()`.
   * **Meja 5 (Pelayanan Imunisasi):** Matriks 20 vaksin wajib ($0-18\text{ bulan}$), validasi interval minimal 28 hari antar-dosis, batas usia vaksin (Rotavirus/BCG), pencatatan suntik luar (`RS/Klinik Luar`), dan status `Ditunda (Sakit)`.
2. **Otomatisasi Target *Sweeping* ($S \setminus D$) & Pengingat WhatsApp:**
   * Menyaring balita aktif yang belum menimbang pada bulan berjalan, diurutkan per rute `RT/RW`, lengkap dengan tautan langsung `wa.me` (otomatis menggabung pesan untuk saudara kandung).
3. **Laporan Bulanan SKDN Otomatis:**
   * Rekap instan $S, K, D, N, T, B, O, BGM$, *Stunting*, dan rasio program ($K/S, D/S, N/D, N/S$) format resmi Puskesmas siap cetak PDF.
4. **Portal Cek KMS Mandiri Orang Tua (Tanpa Akun):**
   * Dapat diakses publik melalui `/cek-kms` menggunakan **16 digit NIK Anak atau Kode Balita** ditambah **Tanggal Lahir**.

---

## 💻 Prasyarat Sistem (Untuk Laptop Lain)

Pastikan laptop yang akan menjalankan proyek ini sudah terpasang:
* **PHP** versi `8.2` atau `8.3` (ekstensi `pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd` aktif) — *sangat direkomendasikan memakai **Laragon** atau **Laravel Herd***.
* **Composer** (`v2.x`).
* **Git**.

---

## 🚀 Cara Instalasi & Menjalankan di Laptop Lain

Ikuti langkah-langkah berikut setelah melakukan *clone* repositori ini:

### 1. Clone Repositori & Masuk ke Folder Proyek
```bash
git clone https://github.com/uuuyaahh/sip-posyandu.git
cd sip-posyandu
```

### 2. Install Dependensi PHP (Laravel)
```bash
composer install
```

### 3. Salin File Konfigurasi `.env` & Generate App Key
* **Windows (PowerShell / CMD):**
  ```powershell
  copy .env.example .env
  php artisan key:generate
  ```
* **macOS / Linux / Git Bash:**
  ```bash
  cp .env.example .env
  php artisan key:generate
  ```

### 4. Siapkan Database SQLite & Jalankan Migrasi + Seeder
Secara *default*, aplikasi menggunakan **SQLite** agar praktis dijalankan di laptop mana pun tanpa perlu setup MySQL:

* **Windows (PowerShell):**
  ```powershell
  New-Item -ItemType File -Path "database\database.sqlite" -Force
  php artisan migrate --seed
  ```
* **macOS / Linux / Git Bash:**
  ```bash
  touch database/database.sqlite
  php artisan migrate --seed
  ```

> **Opsional (Jika ingin memakai MySQL di Laragon/XAMPP):**  
> Buat database kosong bernama `posyandu` di phpMyAdmin/HeidiSQL, lalu ubah bagian `DB_CONNECTION` di file `.env`:
> ```env
> DB_CONNECTION=mysql
> DB_HOST=127.0.0.1
> DB_PORT=3306
> DB_DATABASE=posyandu
> DB_USERNAME=root
> DB_PASSWORD=
> ```
> Setelah itu jalankan `php artisan migrate --seed`.

### 5. Jalankan Server Lokal
```bash
php artisan serve
```

Buka browser dan kunjungi:
* **Dashboard Utama (Data Sampel Lengkap):** `http://127.0.0.1:8000/?periode=2026-11`
* **Portal Cek KMS Mandiri Orang Tua:** `http://127.0.0.1:8000/cek-kms`

---

## 🧪 Data Sampel Uji Coba (Otomatis dari Seeder)

| Nama Balita | Kode Balita | NIK Anak | Tanggal Lahir | Skenario Pengujian |
| :--- | :--- | :--- | :--- | :--- |
| **Muhammad Rayyan Al-Fatih** | `BLT-2026-0001` | `3201011203260001` | `2026-03-12` | Pertumbuhan Normal & Naik ($N$) |
| **Aisyah Putri Azzahra** | `BLT-2026-0002` | `3201011505260002` | `2026-05-15` | Balita Baru ($B$) & ASI Eksklusif |
| **Bagas Prasetyo** | `BLT-2026-0003` | `3201012001260003` | `2026-01-20` | **Kasus Kritis 2T**, Stunting, & LILA Merah (`11.2 cm`) |
| **Kenzo Alvaro** | `BLT-2026-0004` | `3201011007260004` | `2026-07-10` | Target *Sweeping* (Belum Timbang) |
| **Zahra Humaira** | `BLT-2026-0005` | `3201010502260005` | `2026-02-05` | Target *Sweeping* (Belum Timbang) |

* **Akun Default (Seed):**
  * Kader: `kader@posyandu.test` / password: `password`
  * Bidan: `bidan@posyandu.test` / password: `password`

---

## 📂 Berkas Dokumentasi Tugas Proyek RPL
Di dalam repositori ini juga disertakan seluruh dokumen pelengkap tugas Proyek Rekayasa Perangkat Lunak:
* `MAKALAH_PROYEK_RPL_SIP_POSYANDU.docx` & `.md` — Makalah lengkap laporan proyek.
* `PPT_PRESENTASI_PROYEK_RPL_SIP_POSYANDU.pptx` — Slide presentasi 13 halaman lengkap dengan tangkapan layar aplikasi & *Speaker Notes*.
* `NASKAH_PRESENTASI_PROYEK_RPL_SIP_POSYANDU.md` — Naskah bicara presenter, pembagian tim, & panduan Q&A.
* `PANDUAN_MENJALANKAN_PROTOTYPE.md` — Skenario demo langsung di hadapan dosen penguji.
