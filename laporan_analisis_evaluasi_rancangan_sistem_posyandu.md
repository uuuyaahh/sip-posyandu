# LAPORAN ANALISIS & EVALUASI TEKNIS
## RANCANGAN SISTEM INFORMASI PELAYANAN POSYANDU TERPADU

Dokumen ini berisi hasil bedah kritis (evaluasi arsitektur, medis, regulasi, dan teknis lapangan) terhadap draf awal panduan sistem Posyandu. Analisis ini dibagi menjadi **7 Celah Utama (Major Gaps)** dan **4 Kasus Tepi (Edge-Cases)** beserta alasan ilmiah/regulasi dan solusi perbaikannya.

---

## BAGIAN A: 7 CELAH UTAMA (MAJOR GAPS) PADA DRAF AWAL

### 1. Celah Normalisasi Database (Belum 3NF) & Ketiadaan Tabel Sesi Kehadiran
* **Temuan di Draf Awal:** Atribut `nama_ibu`, `no_wa`, dan `alamat` digabung langsung di dalam tabel `balita`. Selain itu, alur Meja 1 menyebutkan balita dicentang hadir untuk masuk ke variabel $D$ (Datang), tetapi tidak ada tabel yang menampung sesi/antrean sebelum masuk ke tabel `penimbangan`.
* **Alasan & Data Teknis:** 
  * Jika satu ibu memiliki $\ge 2$ anak balita (kakak-adik atau kembar), penggabungan data ibu di tabel `balita` memicu redundansi data dan *update anomaly* (melanggar *Third Normal Form* / 3NF).
  * Tanpa tabel jadwal/sesi dan status antrean, perpindahan *real-time* dari Meja 1 (Pendaftaran) ke Meja 2 (Penimbangan) tidak memiliki penampung status di database.
* **Solusi Perbaikan:** 
  * Pecah menjadi tabel `orang_tua` (`id, no_kk, nik_ibu, nama_ibu, no_wa, alamat`) yang berelasi *One-to-Many* ke tabel `balita`.
  * Tambahkan tabel `jadwal_posyandu` dan kolom `status_antrean` (`Meja 1` s.d. `Selesai`) pada tabel `penimbangan`.

---

### 2. Kekurangan Atribut Kunci pada Tabel `standar_antropometri`
* **Temuan di Draf Awal:** Struktur tabel `standar_antropometri` hanya mencantumkan `(indeks BB_U, TB_U, BB_TB, median, SD-3 s.d. SD+3)` tanpa kolom jenis kelamin dan nilai acuan (*reference value*).
* **Alasan & Data Regulasi:** 
  * Berdasarkan **Permenkes RI No. 2 Tahun 2020 tentang Standar Antropometri Anak**, kurva pertumbuhan WHO memisahkan secara mutlak standar **Laki-laki (L)** dan **Perempuan (P)**.
  * Indeks $BB/U$, $PB/U$, dan $TB/U$ menggunakan acuan **Umur ($0 - 60\text{ bulan}$)**, sedangkan $BB/PB$ ($0 - 24\text{ bulan}$) dan $BB/TB$ ($24 - 60\text{ bulan}$) menggunakan acuan **Panjang/Tinggi Badan ($45,0\text{ cm} - 120,0\text{ cm}$ dengan interval $0,5\text{ cm}$)**. Tanpa kolom ini, *query* SQL tidak dapat melakukan *lookup* nilai Median dan Standar Deviasi.
* **Solusi Perbaikan:** 
  * Lengkapi struktur tabel menjadi: `(id, jenis_kelamin ENUM['L','P'], tipe_indeks ENUM['BB_U','PB_U','TB_U','BB_PB','BB_TB'], nilai_acuan DECIMAL(5,1), sd_min_3, sd_min_2, sd_min_1, median, sd_plus_1, sd_plus_2, sd_plus_3)`.

---

### 3. Rumus Asimetris Z-Score & Aturan "2T" Belum Tertulis Eksplisit
* **Temuan di Draf Awal:** Dokumen menyebut metode LMS Cole & Green (1992) serta KBM, namun belum menuliskan rumus matematis eksplisit untuk dikoding oleh programmer, serta belum menyertakan logika rujukan **2T**.
* **Alasan & Data Medis:** 
  * Distribusi berat badan populasi anak bersifat menceng (*skewed*), sehingga jarak antara Median ke $\text{SD}_{+1}$ tidak sama dengan jarak Median ke $\text{SD}_{-1}$. Permenkes No. 2 Tahun 2020 menetapkan rumus Z-Score asimetris:
    * Jika **Nilai Individu ($Y$) $\ge$ Median ($M$)**:
      $$Z\text{-Score} = \frac{Y - M}{\text{SD}_{+1} - M}$$
    * Jika **Nilai Individu ($Y$) $<$ Median ($M$)**:
      $$Z\text{-Score} = \frac{Y - M}{M - \text{SD}_{-1}}$$
  * Dalam Buku KIA Kemenkes & pedoman IDAI, intervensi rujukan ke Puskesmas bukan hanya saat anak berada di Bawah Garis Merah (BGM), tetapi wajib dilakukan saat anak mengalami **2T** (berat badan **Tidak Naik 2 bulan berturut-turut**).
* **Solusi Perbaikan:** 
  * Cantumkan rumus Z-Score asimetris di panduan *coding* Sprint 2.
  * Tambahkan pengecekan riwayat bulan $(t-1)$: jika `status_kbm` bulan $(t-1) = \text{'T'}$ dan bulan $(t) = \text{'T'}$, aktifkan *flag* `is_2t = TRUE` dan munculkan peringatan merah **"Rujuk ke Puskesmas (2T)"**.

---

### 4. Celah Privasi (UU PDP) & *Edge-Case* Bayi Baru Lahir pada Portal Publik
* **Temuan di Draf Awal:** Portal Mandiri Orang Tua menggunakan autentikasi **NIK Anak + Tanggal Lahir** dan diklaim aman sesuai UU No. 27 Tahun 2022 (UU PDP). Kolom `nik_anak` juga diasumsikan selalu terisi.
* **Alasan & Data Regulasi:** 
  * Format 16 digit NIK di Indonesia memuat tanggal lahir secara terbuka pada digit ke-7 sampai ke-12 (`DDMMYY`, di mana untuk perempuan tanggal ditambah $40$). Artinya, jika seseorang mengetahui NIK anak, ia otomatis mengetahui tanggal lahirnya (hanya 1 faktor autentikasi yang sama). Padahal, **Pasal 4 ayat (2) UU PDP** mengategorikan data kesehatan sebagai **Data Pribadi Spesifik/Sensitif**.
  * Berdasarkan realita administrasi kependudukan di desa, bayi usia $0 - 3\text{ bulan}$ sering kali **belum memiliki NIK** karena masih dalam proses pembuatan Akta Kelahiran dan pembaruan Kartu Keluarga (KK).
* **Solusi Perbaikan:** 
  * Ubah kombinasi akses Portal Orang Tua menjadi: **`NIK Anak / Kode Balita` + `4 Digit Terakhir Nomor WA Ibu`** ditambah *rate-limiting* (maksimal 5 kali percobaan gagal).
  * Set kolom `nik_anak` menjadi `NULLABLE` dan tambahkan kolom `kode_balita` unik yang di-*generate* otomatis oleh sistem untuk bayi baru lahir.

---

### 5. Parameter LILA (Lingkar Lengan Atas) Terlewat di Meja 2
* **Temuan di Draf Awal:** Tabel `penimbangan` hanya mencatat `BB`, `TB`, dan `LK` (Lingkar Kepala).
* **Alasan & Data Medis:** 
  * Dalam standar **e-PPGBM Kemenkes** dan pedoman tata laksana gizi buruk, balita usia $6 - 59\text{ bulan}$ wajib diukur **LILA (Lingkar Lengan Atas)** sebagai indikator skrining cepat *Wasting* / Gizi Buruk Akut:
    * $\text{LILA} < 11,5\text{ cm}$ = Pita Merah (Gizi Buruk / *Severe Acute Malnutrition*).
    * $\text{LILA } 11,5\text{ cm} - 12,4\text{ cm}$ = Pita Kuning (Gizi Kurang / *Moderate Acute Malnutrition*).
  * LILA juga menjadi syarat utama seleksi penerima PMT Pemulihan di Meja 4.
* **Solusi Perbaikan:** 
  * Tambahkan kolom `lila DECIMAL(4,1) NULLABLE` pada tabel `penimbangan` dan masukkan ke dalam logika filter rekomendasi PMT di Meja 4.

---

### 6. Risiko Gangguan Sinyal (*Blankspot*) & Bentrok Stok FEFO (*Race Condition*)
* **Temuan di Draf Awal:** Sistem dirancang beroperasi secara *real-time* di 5 meja sekaligus dan memotong stok logistik FEFO saat tombol diklik.
* **Alasan & Data Teknis Lapangan:** 
  * Posyandu sering diadakan di balai RW atau teras warga dengan kualitas sinyal seluler tidak stabil. Jika koneksi terputus saat kader mengetik hasil timbangan di Meja 2, data yang belum tersimpan bisa hilang dan antrean Meja 3 macet.
  * Jika 2 kader mengakses Meja 4 secara bersamaan dan menekan tombol "Salurkan PMT" pada *batch* FEFO yang sisa stoknya tinggal 1, tanpa penguncian transaksi, stok di database bisa menjadi minus ($-1$).
* **Solusi Perbaikan:** 
  * Gunakan penyimpanan sementara di browser (`LocalStorage` *fallback*) pada form Meja 2 dan sediakan opsi **Input Cepat 1 Layar (Single-Page Rapid Entry)**.
  * Gunakan **Database Transaction dengan Row-Level Locking (`SELECT ... FOR UPDATE`)** pada saat pemotongan stok FEFO di *backend*.

---

### 7. Ketidaksinkronan dengan Format Impor Aplikasi Puskesmas (e-PPGBM)
* **Temuan di Draf Awal:** Laporan akhir hanya diekspor ke format PDF dan Excel rekapitulasi SKDN biasa.
* **Alasan & Data Operasional Puskesmas:** 
  * Petugas gizi Puskesmas memiliki kewajiban nasional menginput data penimbangan individu balita ke aplikasi **SIGIZI TERPADU (e-PPGBM)** milik Kemenkes. Jika sistem Posyandu hanya mengeluarkan rekap SKDN, petugas Puskesmas tetap harus mengetik ulang ratusan baris data balita ke e-PPGBM.
* **Solusi Perbaikan:** 
  * Tambahkan fitur **"Export CSV/Excel Standar Template e-PPGBM"** di Sprint 4, sehingga file unduhan dari sistem Posyandu bisa langsung di-*upload* (impor) ke dalam e-PPGBM Puskesmas tanpa ketik ulang.

---

## BAGIAN B: 4 PENYEMPURNAAN KASUS TEPI (EDGE-CASES)

| No | Kasus Tepi (Edge-Case) | Masalah Jika Dibiarkan | Solusi Teknis yang Diterapkan |
| :--- | :--- | :--- | :--- |
| **1** | **Balita Berusia $> 60\text{ Bulan}$ (Lulus Posyandu)** | Anak usia $> 5\text{ tahun}$ tetap dihitung dalam variabel $S$ (Semua Balita) dan terus masuk daftar *Sweeping* bulanan. | Buat pengecekan otomatis (*cron/trigger* saat buka sesi): jika usia anak $> 60\text{ bulan}$, ubah `status_anak` menjadi `'Lulus'` sehingga dikeluarkan dari pembagi $S$. |
| **2** | **Salah Ketik (*Typo*) Ekstrem oleh Kader di Meja 2** | Kader mengetik cepat di layar HP (misal mau ketik BB `8.5` kg tapi terketik `85` kg) yang merusak grafik KMS dan Z-Score. | Terapkan *Hard-Limit Validation* pada form input: BB wajib di rentang $1,5 - 35,0\text{ kg}$, TB di rentang $40 - 130\text{ cm}$, dan LILA di rentang $7 - 25\text{ cm}$. |
| **3** | **Balita Pindah Domisili atau Meninggal** | Kolom `status_aktif` yang hanya berupa *Boolean* (`True/False`) tidak bisa membedakan alasan anak keluar dari perhitungan rasio $D/S$. | Ubah kolom menjadi `status_anak ENUM('Aktif', 'Lulus', 'Pindah', 'Meninggal')` agar audit jumlah sasaran Posyandu ke Puskesmas akurat. |
| **4** | **Audit Stok Awal vs Stok Kedaluwarsa Logistik** | Tabel `logistik_gizi` yang hanya menyimpan `stok_sisa` menyulitkan kader saat ditanya berapa jumlah total barang yang diterima dari Puskesmas di awal bulan. | Pisahkan kolom `stok_awal` dan `stok_sisa`, serta tambahkan `status_batch ENUM('Tersedia', 'Habis', 'Kedaluwarsa')` untuk transparansi laporan stok. |