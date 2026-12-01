# PANDUAN MENJALANKAN PROTOTYPE SIP-POSYANDU TERPADU
## Sistem Informasi Pelayanan Posyandu untuk Pemantauan Tumbuh Kembang Balita serta Manajemen Logistik Gizi dan Pelaporan SKDN Otomatis

---

### 1. Cara Menjalankan Aplikasi

Aplikasi dibangun menggunakan **Laravel 11 LTS** dan basis data **SQLite** (siap pakai tanpa konfigurasi tambahan di Laragon / PHP 8.3).

Buka terminal di folder `C:\laragon\www\posyandu`, lalu jalankan:

```bash
php artisan serve
```

Aplikasi dapat langsung diakses melalui browser pada alamat:
👉 **`http://127.0.0.1:8000`** (atau via virtual host Laragon: `http://posyandu.test`).

---

### 2. Fitur-Fitur Unggulan yang Telah Disempurnakan:

1. **Logika Medis Kritis "2T" (Tidak Naik 2 Kali Berturut-turut):**
   * Sesuai panduan IDAI & Buku KIA Kemenkes RI, balita yang berat badannya tidak naik 2 bulan beruntun langsung memicu **Badge Berkedip Merah: "KASUS 2T: WAJIB RUJUK KE PUSKESMAS!"**.
   * *Contoh Uji Coba Langsung:* Buka balita **Bagas Prasetyo** (`BLT-2026-0003`) di Meja 2/3 atau Meja 4. Sistem langsung menampilkan peringatan rujukan medis darurat.

2. **Skrining LILA (Lingkar Lengan Atas) di Meja 2:**
   * Deteksi cepat risiko *wasting* / gizi buruk akut untuk balita usia $\ge 6\text{ bulan}$:
     * $< 11,5\text{ cm}$: **Pita Merah** (Gizi Buruk Akut / SAM).
     * $11,5\text{ cm} - 12,4\text{ cm}$: **Pita Kuning** (Gizi Kurang / MAM).
     * $\ge 12,5\text{ cm}$: **Pita Hijau** (Normal).
   * Nilai LILA rendah secara otomatis menjadi pemicu rekomendasi intervensi PMT Pemulihan di Meja 4.

3. **Pencegahan Bentrok Stok FEFO (*Race Condition Locking*):**
   * Di `LogistikService.php`, penyaluran logistik telah dibungkus menggunakan `DB::transaction()` dan **`->lockForUpdate()`**.
   * Mengeliminasi risiko stok menjadi minus jika dua kader menekan tombol salurkan secara bersamaan di hari Posyandu.

4. **Dukungan Bayi Baru Lahir Tanpa NIK (`kode_balita`):**
   * Bayi usia 0–3 bulan yang belum terbit NIK di Kartu Keluarga tetap dapat didaftarkan di Meja 1.
   * Sistem otomatis membangkitkan **Kode Balita Unik** (misal: `BLT-2026-0001`).
   * Orang tua dapat mengecek KMS di portal publik menggunakan NIK maupun Kode Balita tersebut.

---

### 3. Skenario Demonstrasi 5 Meja untuk Dosen / Presentasi Tim

#### 1. Dashboard Utama (`http://127.0.0.1:8000`)
* Menampilkan metrik SKDN $S, K, D, N$, tingkat partisipasi $D/S$, indikasi stunting, dan target sweeping.
* Menampilkan **FEFO Alert** untuk batch barang yang mendekati masa kedaluwarsa (&le; 30 hari).

#### 2. Meja 1: Pendaftaran & Kehadiran (`http://127.0.0.1:8000/pelayanan`)
* Pencarian berdasarkan Nama Anak, Kode Balita, NIK, atau Nama Ibu.
* Tombol **"Tambah Balita Baru"** (bisa simpan tanpa NIK untuk bayi baru lahir).

#### 3. Meja 2 & 3: Timbang, LILA, & KMS Digital (`/pelayanan/timbang/{id}`)
* Masukkan BB, TB, Lingkar Kepala, dan **LILA (cm)**.
* Sistem otomatis menghitung Z-score asimetris WHO/Permenkes 2/2020.
* Jika terjadi $2T$ (seperti pada Bagas Prasetyo), sistem langsung memunculkan peringatan rujukan merah.
* **Grafik Interaktif KMS Digital (Chart.js):** Memplot titik timbangan pada kurva pita warna standar Kemenkes.

#### 4. Meja 4: Distribusi Logistik Gizi FEFO (`/pelayanan/meja4/{id}`)
* Sistem otomatis merekomendasikan PMT Pemulihan jika balita mengalami **2T**, status $T$, LILA $< 12,5\text{ cm}$, atau terindikasi stunting.
* Pemotongan stok otomatis mengambil batch kedaluwarsa paling dekat dengan proteksi *row-level locking*.

#### 5. Meja 5: Pelayanan Imunisasi (`/pelayanan/meja5/{id}`)
* Matriks jadwal vaksin wajib 0–18 bulan.
* Input batch vaksin oleh nakes dan tombol kirim pengingat **WhatsApp** via tautan `wa.me`.

#### 6. Target Sweeping Balita Absen (`/sweeping`)
* Menampilkan daftar balita $S \setminus D$ yang belum hadir bulan ini (misal: *Zahra Humaira*).
* Dilengkapi tombol WhatsApp langsung ke orang tua dan tombol input sweeping hasil kunjungan rumah.

#### 7. Laporan SKDN Resmi (`/laporan/skdn`)
* Format rekapitulasi standar Puskesmas lengkap dengan kop surat dan tombol **"Cetak / Simpan PDF"**.

#### 8. Portal Cek KMS Mandiri Orang Tua (`/cek-kms`)
* Akses publik tanpa perlu login atau registrasi akun.
* Coba masukkan:
  * **Kode Balita / NIK:** `BLT-2026-0003` (atau NIK: `3201011203260001`)
  * **Tanggal Lahir:** `2026-01-20` (atau `2026-03-12` untuk Rayyan)
* Menampilkan grafik KMS, riwayat penimbangan, LILA, dan status imunisasi secara aman.
