# Spesifikasi Sistem & Dokumen Perancangan Perangkat Lunak
## Sistem Informasi Pelayanan Posyandu untuk Pemantauan Tumbuh Kembang Balita serta Manajemen Logistik Gizi dan Pelaporan SKDN Otomatis

---

## 1. Ringkasan Eksekutif & Konteks Operasional

### 1.1 Latar Belakang Masalah
Kegiatan pelayanan Posyandu di tingkat RW/dusun dilaksanakan secara rutin **sebulan sekali** (*Hari Buka Posyandu*) dengan mekanisme **Sistem 5 Meja** yang dijalankan oleh kader sukarelawan bersama bidan desa/petugas Puskesmas. Selama ini, operasional pencatatan di meja pelayanan masih bertumpu pada **Sistem Informasi Posyandu (SIP) konvensional berbasis 7 buku register kertas** serta pengisian Kartu Menuju Sehat (KMS) secara manual.

Meskipun pemerintah telah menyediakan aplikasi pelaporan tingkat pusat (seperti *e-PPGBM* dan *ASIK*), penginputannya umumnya baru dilakukan di akhir bulan oleh tenaga kesehatan Puskesmas. Akibatnya, di tingkat Posyandu lokal masih terjadi berbagai kendala:
1. Risiko kesalahan pembacaan grafik KMS manual dan keterlambatan deteksi dini *stunting*.
2. Belum adanya pencatatan stok logistik gizi (PMT dan Vitamin A) yang terintegrasi dengan hasil penimbangan balita.
3. Beban kerja administratif kader yang tinggi untuk menghitung manual indikator bulanan **SKDN** bagi Puskesmas.
4. Sulitnya melacak daftar balita yang absen untuk kunjungan rumah (*sweeping*) serta sering tertinggalnya buku KIA/KMS fisik milik orang tua.

### 1.2 Pemetaan Sistem 5 Meja Posyandu ke dalam Aplikasi
* **Meja 1 (Pendaftaran):** Kader mencatat kehadiran balita untuk menghitung cakupan partisipasi ($D$).
* **Meja 2 (Penimbangan & Pengukuran):** Kader mengukur berat badan ($BB$), panjang/tinggi badan ($PB/TB$), dan lingkar kepala ($LK$).
* **Meja 3 (Pencatatan & KMS Digital):** Sistem otomatis memetakan titik pertumbuhan ke kurva KMS digital, menghitung *Z-Score* antropometri, dan mendeteksi risiko *stunting*.
* **Meja 4 (Penyuluhan & Distribusi Gizi):** Sistem otomatis menyaring balita yang berhak menerima Pemberian Makanan Tambahan (PMT) dan Vitamin A sekaligus memotong stok dengan metode *FEFO*.
* **Meja 5 (Pelayanan Kesehatan):** Pencatatan riwayat imunisasi dasar dan pembaruan jadwal imunisasi berikutnya.

---

## 2. Aktor Pengguna (*User Roles*)

| Peran Pengguna | Autentikasi | Hak Akses & Tanggung Jawab Utama |
| :--- | :--- | :--- |
| **Kader Posyandu (Admin Operasional)** | Login (Username & Password) | Mengelola data induk balita, menginput hasil penimbangan bulanan, mencatat distribusi PMT/Vitamin A, mengelola stok masuk/keluar, memantau daftar *sweeping*, mengirim pengingat jadwal via tautan `wa.me`, dan mencetak laporan SKDN. |
| **Bidan Desa / Petugas Puskesmas** | Login (Username & Password) | Memvalidasi status gizi berisiko (*stunting* / gizi buruk), mencatat tindakan imunisasi pada Meja 5, memantau dashboard agregat status gizi wilayah, dan mengunduh rekap laporan SKDN bulanan. |
| **Orang Tua Balita (Publik)** | Tanpa Akun (Verifikasi NIK Anak + Tanggal Lahir) | Mengakses Portal Cek KMS Mandiri untuk melihat kurva pertumbuhan anak, status gizi terkini, riwayat imunisasi, dan jadwal buka Posyandu berikutnya. |

---

## 3. Spesifikasi Lengkap 7 Fitur Utama

### A. Tiga Fitur Pilar Utama
1. **Pemantauan Tumbuh Kembang Balita, KMS Digital, dan Deteksi Dini Risiko Stunting**
   * Input antropometri bulanan ($BB$, $TB/PB$, $LK$, serta cara ukur: telentang atau berdiri).
   * Visualisasi kurva pertumbuhan interaktif mengikuti standar warna pita KMS Kemenkes RI.
   * Kalkulasi otomatis status gizi berdasarkan indeks $BB/U$, $TB/U$, dan $BB/TB$ serta penentuan status kenaikan berat badan ($N$ atau $T$).
   * Peringatan visual (*early warning badge*) apabila balita terindikasi pendek (*stunted*), sangat pendek (*severely stunted*), atau berada di Bawah Garis Merah ($BGM$).

2. **Manajemen Logistik Gizi (PMT & Vitamin A) dan Seleksi Penerima Otomatis**
   * Pencatatan inventaris masuk dan keluar untuk paket PMT pemulihan serta kapsul Vitamin A (Kapsul Biru $100.000\text{ IU}$ dan Kapsul Merah $200.000\text{ IU}$).
   * **Penyaringan Sasaran Otomatis:** Sistem otomatis merekomendasikan daftar penerima PMT bagi balita dengan status berat badan tidak naik ($T$) atau gizi kurang, serta menyaring penerima Vitamin A secara otomatis pada bulan **Februari** dan **Agustus** sesuai kelompok usia.
   * Setiap penyaluran otomatis mengurangi saldo stok barang yang tersedia.

3. **Pelaporan Bulanan SKDN Otomatis**
   * Rekapitulasi otomatis indikator wajib Posyandu (**S, K, D, N, T, O, B, BGM**) berdasarkan data transaksi penimbangan pada periode bulan terpilih.
   * Kalkulasi otomatis persentase capaian program ($K/S$, $D/S$, $N/D$, dan $N/S$).
   * Fitur ekspor laporan siap cetak dalam format **PDF** dan **Excel (.xlsx)** sesuai format standar pelaporan Puskesmas.

### B. Empat Fitur Pelengkap Operasional
4. **Otomatisasi Daftar *Sweeping* (Kunjungan Rumah Balita Absen)**
   * Sistem membandingkan daftar seluruh balita aktif terdaftar ($S$) dengan balita yang sudah ditimbang pada bulan berjalan ($D$).
   * Balita yang belum hadir otomatis masuk ke daftar **"Target Sweeping"** lengkap dengan alamat RT/RW dan nomor kontak orang tua.
   * Hasil penimbangan susulan saat kunjungan rumah dapat diinput dengan penanda *Jenis Kunjungan: Sweeping* sehingga tetap terhitung dalam capaian $D/S$ bulan berjalan.

5. **Portal Cek KMS Mandiri untuk Orang Tua (Tanpa Akun)**
   * Halaman publik tanpa mekanisme pendaftaran akun atau kata sandi.
   * Orang tua cukup memasukkan kombinasi **16 digit NIK Anak** dan **Tanggal Lahir** sebagai kunci validasi untuk menampilkan riwayat penimbangan, grafik KMS digital, serta status imunisasi anak.

6. **Peringatan Kedaluwarsa (*FEFO Alert*) pada Manajemen Logistik Gizi**
   * Setiap pencatatan stok masuk wajib menyertakan **Nomor Batch** dan **Tanggal Kedaluwarsa (*Expired Date*)**.
   * Algoritma pengeluaran barang menerapkan prinsip **FEFO (*First Expired, First Out*)**, yaitu memprioritaskan distribusi stok dengan tanggal kedaluwarsa paling dekat.
   * Notifikasi peringatan bertingkat: **Kuning** ($\le 30\text{ hari}$ sebelum kedaluwarsa), **Merah** ($\le 7\text{ hari}$ sebelum kedaluwarsa), dan **Terkunci Otomatis** jika sudah melewati tanggal kedaluwarsa.

7. **Matriks Jadwal Imunisasi Dasar & Tautan Pengingat `wa.me` Tanpa API**
   * Tabel matriks otomatis yang memetakan jadwal imunisasi wajib berdasarkan usia bulan anak dengan status: *Sudah*, *Jadwal Bulan Ini*, *Terlewat*, dan *Akan Datang*.
   * Tombol **"Kirim Pengingat"** yang membangkitkan tautan standar `https://wa.me/628xxx?text=...` berisi pesan otomatis jadwal Posyandu dan jenis imunisasi, sehingga kader dapat mengirim pesan lewat WhatsApp pribadi tanpa memerlukan integrasi API berbayar.

---

## 4. Landasan Riset Ilmiah, Regulasi & Spesifikasi Algoritma

Bagian ini menjadi acuan baku bagi *programmer* dalam menulis logika kode (*business logic*) agar hasil perhitungan sistem sesuai dengan standar kesehatan resmi.

### 4.1 Standar Antropometri & Algoritma Perhitungan *Z-Score*
* **Landasan Regulasi & Riset:**
  * *Permenkes RI Nomor 2 Tahun 2020 tentang Standar Antropometri Anak*.
  * *WHO Child Growth Standards (2006)* — Metode transformasi Box-Cox *LMS (Lambda-Mu-Sigma)*.
* **Algoritma Kalkulasi *Z-Score* (Metode Tabel Rujukan Kemenkes):**
  Untuk setiap pengukuran nilai subjek $X$ (berat badan dalam $\text{kg}$ atau tinggi badan dalam $\text{cm}$) berdasarkan jenis kelamin dan usia dalam bulan penuh:
  $$Z\text{-Score} = \begin{cases} \dfrac{X - \text{Median}}{\text{SD}_{+1} - \text{Median}}, & \text{jika } X \ge \text{Median} \\[10pt] \dfrac{X - \text{Median}}{\text{Median} - \text{SD}_{-1}}, & \text{jika } X < \text{Median} \end{cases}$$
* **Alternatif Metode Kontinu (*WHO LMS Method*):**
  $$Z\text{-Score} = \frac{(X / M)^L - 1}{L \times S}$$
  *(dengan $L$ adalah koefisien kemencengan Box-Cox, $M$ adalah nilai median rujukan, dan $S$ adalah koefisien variasi)*.
* **Ambang Batas (*Cut-Off Point*) Klasifikasi Status Gizi:**
  1. **Indeks Tinggi Badan menurut Umur ($TB/U$ — Deteksi Stunting):**
     * $Z < -3\text{ SD}$ : **Sangat Pendek (*Severely Stunted*)**
     * $-3\text{ SD} \le Z < -2\text{ SD}$ : **Pendek (*Stunted*)**
     * $-2\text{ SD} \le Z \le +3\text{ SD}$ : **Normal**
     * $Z > +3\text{ SD}$ : **Tinggi**
  2. **Indeks Berat Badan menurut Umur ($BB/U$):**
     * $Z < -3\text{ SD}$ : **Berat Badan Sangat Kurang** (Indikasi Bawah Garis Merah / $BGM$)
     * $-3\text{ SD} \le Z < -2\text{ SD}$ : **Berat Badan Kurang**
     * $-2\text{ SD} \le Z \le +1\text{ SD}$ : **Berat Badan Normal**
     * $Z > +1\text{ SD}$ : **Risiko Berat Badan Lebih**
  3. **Indeks Berat Badan menurut Tinggi Badan ($BB/TB$ — Deteksi Wasting):**
     * $Z < -3\text{ SD}$ : **Gizi Buruk (*Severely Wasted*)**
     * $-3\text{ SD} \le Z < -2\text{ SD}$ : **Gizi Kurang (*Wasted*)**
     * $-2\text{ SD} \le Z \le +1\text{ SD}$ : **Gizi Baik (Normal)**
     * $+1\text{ SD} < Z \le +2\text{ SD}$ : **Berisiko Gizi Lebih**
     * $+2\text{ SD} < Z \le +3\text{ SD}$ : **Gizi Lebih (*Overweight*)**
     * $Z > +3\text{ SD}$ : **Obesitas**

### 4.2 Algoritma Status Kenaikan Berat Badan ($N$ vs $T$) & Tabel KBM
* **Landasan Regulasi:** *Buku Kesehatan Ibu dan Anak (KIA) & Pedoman Pemantauan Pertumbuhan Kemenkes RI*.
* **Logika Penentuan Status:**
  Sebuah penimbangan dinyatakan **Naik ($N$)** apabila balita memiliki catatan timbangan bulan lalu ($t - 1$), grafik mengikuti/memotong pita warna di atasnya, DAN selisih kenaikan berat badan $\Delta BB = BB_t - BB_{t-1}$ memenuhi syarat **Kenaikan Berat Badan Minimal (KBM)**:
  $$\text{Status} = \begin{cases} N \text{ (Naik)}, & \text{jika } (BB_t - BB_{t-1}) \ge \text{KBM}_{\text{usia}} \\ T \text{ (Tidak Naik)}, & \text{jika } (BB_t - BB_{t-1}) < \text{KBM}_{\text{usia}} \\ B \text{ (Baru)}, & \text{jika balita baru pertama kali ditimbang} \\ O \text{ (Absen Bulan Lalu)}, & \text{jika tidak ada data pada } (t - 1) \end{cases}$$
* **Tabel Rujukan KBM Kemenkes RI:**
  * Usia $1\text{ bulan}$ : $\ge 800\text{ gram}$ ($0,8\text{ kg}$)
  * Usia $2\text{ bulan}$ : $\ge 900\text{ gram}$ ($0,9\text{ kg}$)
  * Usia $3\text{ bulan}$ : $\ge 800\text{ gram}$ ($0,8\text{ kg}$)
  * Usia $4\text{ bulan}$ : $\ge 600\text{ gram}$ ($0,6\text{ kg}$)
  * Usia $5\text{ bulan}$ : $\ge 500\text{ gram}$ ($0,5\text{ kg}$)
  * Usia $6\text{ bulan}$ : $\ge 400\text{ gram}$ ($0,4\text{ kg}$)
  * Usia $7\text{ s.d. } 11\text{ bulan}$ : $\ge 300\text{ gram}$ ($0,3\text{ kg}$)
  * Usia $12\text{ s.d. } 60\text{ bulan}$ : $\ge 200\text{ gram}$ ($0,2\text{ kg}$)

### 4.3 Algoritma Pelaporan Bulanan SKDN
* **Landasan Regulasi:** *Pedoman Umum Pengelolaan Posyandu, Kementerian Kesehatan RI*.
* **Definisi Variabel & Formula Agregasi:**
  * $S$ = Jumlah seluruh balita usia $0\text{--}59\text{ bulan}$ berstatus aktif di wilayah Posyandu.
  * $K$ = Jumlah balita pada himpunan $S$ yang memiliki KMS/Buku KIA ($K \le S$).
  * $D$ = Jumlah balita yang datang ditimbang pada bulan berjalan (Meja 2 + Kunjungan *Sweeping*).
  * $N$ = Jumlah balita ditimbang yang berat badannya naik sesuai KBM ($N \le D$).
* **Formula Indikator Kinerja Posyandu:**
  $$\text{Liputan Program} = \frac{K}{S} \times 100\%$$
  $$\text{Partisipasi Masyarakat} = \frac{D}{S} \times 100\%$$
  $$\text{Keberhasilan Penimbangan} = \frac{N}{D} \times 100\%$$
  $$\text{Pencapaian Program} = \frac{N}{S} \times 100\%$$

### 4.4 Algoritma Seleksi Logistik Gizi & FEFO
* **Landasan Regulasi:** *Perpres RI Nomor 72 Tahun 2021 tentang Percepatan Penurunan Stunting* & *Permenkes RI Nomor 21 Tahun 2015 tentang Standar Kapsul Vitamin A*.
* **Aturan Rekomendasi Otomatis:**
  1. **Penerima PMT Pemulihan:** Balita dengan kondisi `status_kenaikan == 'T'` ATAU `z_score_bb_u < -2` ATAU `z_score_bb_tb < -2`.
  2. **Penerima Vitamin A (Hanya aktif pada `bulan == 2` atau `bulan == 8`):**
     * Usia $6\text{--}11\text{ bulan}$ $\rightarrow$ Rekomendasi **Kapsul Vitamin A Biru ($100.000\text{ IU}$)**.
     * Usia $12\text{--}59\text{ bulan}$ $\rightarrow$ Rekomendasi **Kapsul Vitamin A Merah ($200.000\text{ IU}$)**.
* **Algoritma Pengurangan Stok (FEFO):**
  Saat distribusi dikonfirmasi, sistem memilih batch logistik aktif dengan kueri pengurutan `expired_date ASC` di mana `expired_date > CURRENT_DATE` dan `stok_sisa > 0`.

### 4.5 Algoritma *Sweeping* & Matriks Jadwal Imunisasi
* **Algoritma Daftar *Sweeping* (Operasi Selisih Himpunan):**
  $$\text{Target Sweeping}_{m} = S_{\text{aktif}} \setminus D_{m}$$
  *(Seluruh balita dengan status `aktif` yang tidak memiliki catatan penimbangan pada periode bulan $m$)*.
* **Matriks Imunisasi Dasar Lengkap (*Permenkes RI Nomor 12 Tahun 2017*):**
  * **Usia $0\text{ bulan}$ ($0\text{--}7\text{ hari}$):** HB-0
  * **Usia $1\text{ bulan}$:** BCG, Polio Tetes 1 (OPV 1)
  * **Usia $2\text{ bulan}$:** DPT-HB-Hib 1, Polio Tetes 2 (OPV 2), PCV 1, Rotavirus 1
  * **Usia $3\text{ bulan}$:** DPT-HB-Hib 2, Polio Tetes 3 (OPV 3), PCV 2, Rotavirus 2
  * **Usia $4\text{ bulan}$:** DPT-HB-Hib 3, Polio Tetes 4 (OPV 4), Polio Suntik 1 (IPV 1), Rotavirus 3
  * **Usia $9\text{ bulan}$:** Campak-Rubella (MR), Polio Suntik 2 (IPV 2)
  * **Usia $12\text{ bulan}$:** PCV 3
  * **Usia $18\text{ bulan}$:** DPT-HB-Hib Lanjutan, Campak-Rubella (MR) Lanjutan

---

## 5. Alur Kerja Sistem (*End-to-End Workflow*)

```mermaid
flowchart TD
    Start([Mulai Siklus Bulanan]) --> Prep[Pra-Posyandu: Kader Input Stok Logistik PMT & Vitamin A + Tanggal Kedaluwarsa]
    Prep --> Open[Hari Buka Posyandu: Meja 1 Pendaftaran Balita]
    Open --> Measure[Meja 2 & 3: Input BB, TB, LK & Cara Ukur]
    Measure --> Calc[Sistem Hitung Otomatis Usia Bulan, Z-Score WHO/Kemenkes & Status KBM N/T/B/O]
    Calc --> KMS[Tampilkan Grafik KMS Digital & Peringatan Dini Stunting]
    KMS --> Gizi{Memenuhi Kriteria PMT / Bulan Vitamin A?}
    Gizi -- Ya --> Dist[Meja 4: Rekomendasi Penerima & Potong Stok Metode FEFO]
    Gizi -- Tidak --> Imun
    Dist --> Imun[Meja 5: Cek Matriks Imunisasi & Catat Tindakan]
    Imun --> Post{Hari Buka Selesai?}
    Post -- Belum --> Open
    Post -- Ya --> Sweep[Sistem Generate Daftar Target Sweeping S - D]
    Sweep --> Report[Rekap Otomatis Laporan SKDN & Ekspor PDF/Excel ke Puskesmas]
    Report --> Parent([Orang Tua Cek KMS Mandiri via NIK + Tgl Lahir])
```

---

## 6. Rancangan Skema Basis Data (*Database Blueprint*)

Struktur tabel relasional ini dirancang agar langsung dapat diimplementasikan oleh tim *programmer* menggunakan MySQL, PostgreSQL, atau SQLite:

1. **`users`**
   * `id` (PK), `nama_lengkap`, `username` (UNIQUE), `password_hash`, `role` (`ENUM('kader', 'bidan')`), `no_hp`, `created_at`
2. **`balita`**
   * `id` (PK), `nik_anak` (VARCHAR 16, UNIQUE), `nama_anak`, `jenis_kelamin` (`ENUM('L', 'P')`), `tanggal_lahir` (DATE), `berat_lahir_kg` (DECIMAL), `panjang_lahir_cm` (DECIMAL), `nama_ibu`, `no_wa_ortu`, `alamat_rt_rw`, `punya_kms` (BOOLEAN), `status_aktif` (`ENUM('aktif', 'lulus_5th', 'pindah', 'meninggal')`)
3. **`standar_antropometri`** *(Tabel Referensi WHO/Kemenkes)*
   * `id` (PK), `indeks` (`ENUM('BB_U', 'TB_U', 'BB_TB')`), `jenis_kelamin` (`ENUM('L', 'P')`), `parameter_ukur` (DECIMAL — usia dalam bulan atau tinggi badan dalam $\text{cm}$), `sd_min_3`, `sd_min_2`, `sd_min_1`, `median`, `sd_plus_1`, `sd_plus_2`, `sd_plus_3`
4. **`penimbangan`**
   * `id` (PK), `balita_id` (FK $\rightarrow$ `balita.id`), `periode_bulan` (VARCHAR 7 — format `YYYY-MM`), `tanggal_ukur` (DATE), `usia_bulan` (INT), `berat_badan_kg` (DECIMAL), `tinggi_badan_cm` (DECIMAL), `lingkar_kepala_cm` (DECIMAL), `cara_ukur` (`ENUM('telentang', 'berdiri')`), `z_score_bb_u` (DECIMAL), `z_score_tb_u` (DECIMAL), `z_score_bb_tb` (DECIMAL), `status_stunting` (VARCHAR), `status_gizi` (VARCHAR), `status_kbm` (`ENUM('N', 'T', 'B', 'O')`), `is_bgm` (BOOLEAN), `jenis_kunjungan` (`ENUM('posyandu', 'sweeping')`), `petugas_id` (FK $\rightarrow$ `users.id`)
5. **`logistik_gizi`**
   * `id` (PK), `nama_item` (VARCHAR), `kategori` (`ENUM('PMT', 'VIT_A_BIRU', 'VIT_A_MERAH')`), `nomor_batch` (VARCHAR), `stok_awal` (INT), `stok_sisa` (INT), `satuan` (VARCHAR), `tanggal_masuk` (DATE), `tanggal_kedaluwarsa` (DATE)
6. **`distribusi_gizi`**
   * `id` (PK), `penimbangan_id` (FK $\rightarrow$ `penimbangan.id`), `balita_id` (FK $\rightarrow$ `balita.id`), `logistik_id` (FK $\rightarrow$ `logistik_gizi.id`), `jumlah_diberikan` (INT), `tanggal_distribusi` (DATE), `alasan_pemberian` (VARCHAR)
7. **`master_imunisasi`**
   * `id` (PK), `kode_vaksin` (VARCHAR), `nama_vaksin` (VARCHAR), `usia_wajib_bulan` (INT), `keterangan` (TEXT)
8. **`riwayat_imunisasi`**
   * `id` (PK), `balita_id` (FK $\rightarrow$ `balita.id`), `master_imunisasi_id` (FK $\rightarrow$ `master_imunisasi.id`), `tanggal_suntik` (DATE), `nomor_batch_vaksin` (VARCHAR), `petugas_id` (FK $\rightarrow$ `users.id`)

---

## 7. Panduan Eksekusi Pengembangan di Antigravity

Untuk mempercepat proses *coding* bagi 2 orang *programmer* sebelum tenggat waktu proyek:
1. **Rekomendasi *Tech Stack* Ringan & Cepat:**
   * **Fullstack Web:** Laravel (PHP) + Blade/Tailwind CSS + MySQL **atau** Next.js / Express.js + SQLite/PostgreSQL.
   * **Library Grafik KMS:** `Chart.js` atau `ApexCharts` (untuk memplot garis pita hijau-kuning-merah KMS serta titik pertumbuhan balita).
   * **Library Ekspor Laporan SKDN:** `DomPDF` / `jsPDF` (untuk PDF) dan `SheetJS / Laravel Excel` (untuk Excel).
2. **Urutan Implementasi (*Sprint*):**
   * *Sprint 1:* Inisialisasi database, seeding tabel `standar_antropometri` & `master_imunisasi`, serta CRUD data `balita`.
   * *Sprint 2:* Modul Meja 2 & 3 (kalkulator *Z-Score*, logika $N/T/B/O$, dan grafik KMS).
   * *Sprint 3:* Modul Logistik FEFO, seleksi otomatis PMT/Vitamin A, dan Daftar *Sweeping*.
   * *Sprint 4:* Generator Laporan SKDN Otomatis (PDF/Excel), Matriks Imunisasi + tautan `wa.me`, dan Portal Cek KMS Mandiri Orang Tua.