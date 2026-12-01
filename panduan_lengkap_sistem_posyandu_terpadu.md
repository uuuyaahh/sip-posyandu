# PANDUAN LENGKAP & BEDAH SISTEM UNTUK TIM DEVELOPER
## SISTEM INFORMASI PELAYANAN POSYANDU TERPADU
**(Pemantauan Balita, KMS Digital, Logistik Gizi FEFO, & Pelaporan SKDN + e-PPGBM Otomatis)**

Halo gaes!  
Dokumen ini sengaja dibuat seringkas, sejelas, dan se-enak mungkin dibaca kayak kita lagi ngobrol santai di warkop. Tujuannya biar semua anggota tim kita satu frekuensi: paham masalah aslinya apa, kenapa sistem ini **HARUS** kita bikin, apa bedanya sama sistem yang udah ada sekarang, gimana alur teknis 7 fitur utamanya, sampai ke rumus medis, arsitektur database *anti-bug*, dan riset ilmiah yang bakal bikin dosen pembimbing atau penguji kagum pas sidang nanti.

Yuk kita bedah satu per satu!

---

## 1. KENAPA KITA HARUS BIKIN SISTEM INI? (LATAR BELAKANG & MASALAH RIIL)

Bayangin siklus bulanan Posyandu di tingkat RW atau desa:  
Ibu-ibu kader Posyandu itu statusnya sukarelawan. Tiap sebulan sekali (Hari Buka Posyandu), puluhan sampai ratusan ibu bawa balitanya datang. Suasananya ramai, anak-anak nangis, dan ibu-ibu kader harus kerja serba cepat.

**Masalah fatal yang terjadi di lapangan sampai hari ini:**
1. **Ribetnya 7 Buku Register Kertas & Buku KIA Fisik:**  
   Kader harus nyatat manual di buku-buku besar yang tebal. Orang tua balita juga sering banget lupa bawa buku KIA/KMS fisik, atau bukunya hilang. Akibatnya, riwayat timbangan anak bulan lalu hilang entah ke mana.
2. **Salah Baca Grafik KMS Manual & Terlambat Sadar Stunting:**  
   Kader harus nge-plot titik berat badan balita pakai pulpen di secarik kertas grafik KMS. Kalau pulpennya geser dikit atau salah narik garis umur, anak yang sebenarnya mengalami *"gagal tumbuh"* (*growth faltering*) atau status **2T** (Tidak Naik 2 bulan berturut-turut) nggak ketahuan. Sadar-sadar beberapa bulan kemudian anaknya udah divonis stunting kronis.
3. **Logistik Gizi Nggak Jelas & Rawan Basi (Kedaluwarsa):**  
   Puskesmas ngedrop bantuan biskuit PMT (Pemberian Makanan Tambahan) dan kapsul Vitamin A. Tapi kader bingung siapa anak yang paling berhak dapet. Sering kali PMT dibagi rata karena nggak enak sama warga, padahal harusnya khusus buat anak yang berat badannya nggak naik, LILA merah/kuning, atau gizi kurang. Parahnya lagi, nggak ada pencatatan tanggal kedaluwarsa yang bener, jadi sering ada kasus PMT menumpuk di gudang sampai jamuran/kedaluwarsa.
4. **Kader Lembur Ngitung Laporan SKDN & Puskesmas Ketik Ulang e-PPGBM:**  
   Selesai hari posyandu, kader harus ngitung manual rumus SKDN buat disetor ke Puskesmas. Sampai di Puskesmas, petugas gizi harus ketik ulang lagi ratusan data anak itu ke aplikasi pusat **e-PPGBM**. Kerja dua kali dan rawan salah hitung!
5. **Anak yang "Bolos" Susah Dilacak (Sweeping Macet):**  
   Kalau ada anak yang nggak hadir, kader harus buka satu-satu lembar buku register ratusan nama buat nyari siapa yang belum ditimbang. Akhirnya *sweeping* (kunjungan rumah) sering terlewat, dan anak-anak yang berisiko gizi buruk malah luput dari pantauan.

> **SOLUSI KITA:**  
> Kita bikin web apps yang ngubah semua kerepotan manual tadi jadi otomatis, cerdas, dan instan, tetap jalan lancar meskipun sinyal internet di posko RW lagi kembang-kempis, serta gampang dipakai sama ibu-ibu kader lewat HP atau laptop!

---

## 2. PERBANDINGAN: SISTEM SAAT INI VS SISTEM YANG KITA BIKIN

| Aspek | Sistem Saat Ini (Manual & Konvensional) | Sistem yang Kita Bangun |
| :--- | :--- | :--- |
| **Metode Pencatatan** | Manual di 7 buku register kertas dan kartu KMS fisik. | **Paperless & Digital Terpadu.** Sekali input, data mengalir dari Meja 1 sampai Meja 5 + simpan draf lokal (*LocalStorage*) kalau sinyal drop. |
| **Penentuan Status Gizi & Stunting** | Plot manual pakai penggaris/pulpen di kertas KMS warna. Rawan *human error*. | **Otomatis & Presisi.** Sistem hitung Z-Score asimetris WHO, cek LILA, deteksi dini status **2T**, Stunting, & BGM. |
| **Distribusi PMT & Vitamin A** | Manual & kira-kira. Sering dibagi rata/salah sasaran. Stok rawan kadaluarsa di pojok gudang. | **Otomatis Terseleksi & FEFO.** Sistem filter balita yang berhak (status T/2T, LILA $< 12,5\text{ cm}$, Gizi Kurang) & potong stok *batch* paling dekat ED dengan *database locking*. |
| **Sinergi Aplikasi Pemerintah (e-PPGBM)** | e-PPGBM hanya dipegang petugas Puskesmas; petugas harus ketik ulang laporan kertas dari kader. | **Real-Time & Siap Impor!** Kader pakai langsung di Hari Posyandu, hasilnya bisa diekspor langsung ke **Format CSV/Excel Template e-PPGBM** tanpa ketik ulang. |
| **Pelaporan SKDN ke Puskesmas** | Kader hitung manual pakai kalkulator, berjam-jam/hari. Rawan salah pembagi karena anak pindah/lulus. | **Sekali Klik Jadi!** Otomatis mengeluarkan anak yang sudah *Lulus ($>60\text{ bln}$)* atau *Pindah* dari variabel $S$. Ekspor instan ke PDF & Excel. |
| **Pelacakan Balita Absen (Sweeping)** | Kader bongkar-bongkar lembar buku satu per satu buat ngecek siapa anak yang bolos. | **Otomatis Masuk Daftar Sweeping!** Sistem otomatis hitung $(S_{\text{aktif}} - D)$. Nama anak, alamat, dan nomor WA ibu langsung muncul. |
| **Akses Orang Tua** | Wajib bawa buku fisik KIA. Kalau buku hilang/tertinggal, ortu buta riwayat gizi anak. | **Portal Mandiri Aman Tanpa Akun!** Cukup masukkan **NIK/Kode Balita + 4 Digit Terakhir WA Ibu**, grafik KMS langsung terbuka & aman sesuai UU PDP. |
| **Pengingat Jadwal & Imunisasi** | Broadcast manual satu per satu atau bikin selebaran kertas. | **Tombol Klik `wa.me` Otomatis!** Generate pesan WA personal langsung dari browser kader tanpa biaya langganan API gateway. |

---

## 3. ALUR NYATA SISTEM KITA: DIGITALISASI "SISTEM 5 MEJA" POSYANDU

Aplikasi kita mengikuti alur standar nasional **"Sistem 5 Meja"** ditambah fleksibilitas **Mode Input Cepat 1 Layar** (kalau kader cuma bawa 1-2 HP/Laptop):

* **MEJA 1 (Pendaftaran & Antrean):**
  * Kader cari nama/NIK/Kode Balita $\rightarrow$ klik **"Hadir"**.
  * *Efek sistem:* Buat *record* sesi penimbangan bulan berjalan dengan `status_antrean = 'Meja 2'` dan otomatis terhitung di variabel **$D$ (Datang)**. Bagi bayi baru lahir yang belum punya NIK, sistem otomatis men-generate `kode_balita` unik.
* **MEJA 2 (Penimbangan & Pengukuran):**
  * Kader input **Berat Badan (BB)**, **Tinggi/Panjang Badan (TB/PB)**, **Lingkar Kepala (LK)**, **Lingkar Lengan Atas (LILA)**, dan **Cara Ukur** (Telentang / Berdiri).
  * *Pengaman Input (Hard-Limit Validation):* Sistem menolak angka *typo* ekstrem (misal BB harus di rentang $1,5\text{ kg} - 35,0\text{ kg}$, TB di rentang $40\text{ cm} - 130\text{ cm}$, LILA $7\text{ cm} - 25\text{ cm}$). Data sementara juga tersimpan di `LocalStorage` browser kalau sinyal tiba-tiba putus.
* **MEJA 3 (Pencatatan, Kalkulasi Z-Score & KMS Digital):**
  * Sistem bekerja otomatis di balik layar:
    1. Koreksi otomatis $\pm 0,7\text{ cm}$ jika cara ukur tidak sesuai standar umur ($< 24\text{ bln}$ wajib telentang, $\ge 24\text{ bln}$ wajib berdiri).
    2. Hitung Z-Score ($BB/U$, $TB/U$, $BB/TB$) berdasarkan jenis kelamin dan acuan tabel Permenkes 2/2020.
    3. Tentukan status KBM: **Naik ($N$)**, **Tidak Naik ($T$)**, **Baru ($B$)**, atau **Absen bulan lalu ($O$)**.
    4. Cek riwayat bulan lalu: Jika bulan lalu $= T$ dan bulan ini $= T$, aktifkan *alert* merah **"2T - Rujuk ke Puskesmas!"**.
    5. Plot titik ke grafik pita warna KMS & tampilkan *badge* status gizi (Normal, Risiko Stunting, BGM, atau Gizi Buruk jika $\text{LILA} < 11,5\text{ cm}$).
* **MEJA 4 (Penyuluhan & Logistik Gizi FEFO):**
  * Sistem membaca hasil Meja 3:
    * Jika status **$T$ / $2T$**, **BGM**, atau **$\text{LILA} < 12,5\text{ cm}$** $\rightarrow$ Sistem merekomendasikan **"Berikan PMT Pemulihan"**.
    * Jika bulan **Februari atau Agustus** $\rightarrow$ Sistem merekomendasikan **Vitamin A Biru** ($6-11\text{ bln}$) atau **Vitamin A Merah** ($12-59\text{ bln}$).
  * Kader klik tombol **"Salurkan"** $\rightarrow$ Stok logistik otomatis terpotong dari *batch* dengan tanggal kedaluwarsa terdekat (**FEFO**) menggunakan penguncian transaksi database (*row-level locking*).
* **MEJA 5 (Pelayanan Imunisasi):**
  * Bidan desa / perawat Puskesmas cek matriks vaksin anak sesuai umur (BCG, Polio, DPT-HB-Hib, PCV, Campak-Rubella, dll), input nomor *batch* vaksin, dan simpan riwayat.

**SELESAI POSYANDU:**  
Kader tinggal klik menu **"Laporan Bulanan"** $\rightarrow$ unduh **Laporan SKDN (PDF/Excel)** atau **Template Impor e-PPGBM (CSV/Excel)** $\rightarrow$ kirim ke Puskesmas. Beres tanpa lembur!

---

## 4. PENJELASAN RINCI 7 FITUR UTAMA APLIKASI

### [FITUR PILAR 1] KMS Digital, Z-Score Asimetris, & Deteksi Dini Stunting / 2T
* Menampilkan kurva pertumbuhan interaktif sesuai pita warna KMS Kemenkes.
* Menghitung 3 indeks antropometri sekaligus ($BB/U$, $TB/U$ atau $PB/U$, dan $BB/TB$ atau $BB/PB$) serta indikator LILA.
* Memberi peringatan berlapis: Kuning untuk *Growth Faltering* ($1\times T$), Merah untuk **Stunting** ($TB/U < -2\text{ SD}$), **BGM**, **Gizi Buruk** ($\text{LILA} < 11,5\text{ cm}$), atau **2T** ($2\times$ berturut-turut tidak naik).

### [FITUR PILAR 2] Manajemen Logistik Gizi + Seleksi Penerima Otomatis
* Mencatat stok awal, stok sisa, dan riwayat barang rusak/ditarik.
* Di Meja 4, sistem otomatis menyaring balita yang berhak menerima PMT dan Vitamin A berdasarkan indikasi medis, sehingga kader terhindar dari konflik sosial dengan warga.

### [FITUR PILAR 3] Generator Laporan SKDN & Ekspor Template e-PPGBM Otomatis
* Menghitung otomatis variabel **SKDN** dari balita yang berstatus `'Aktif'` (balita yang sudah berumur $> 60\text{ bulan}$ otomatis diubah menjadi `'Lulus'` dan anak yang `'Pindah'` tidak merusak pembagi rasio):
  * $\text{Cakupan Program} = \frac{K}{S} \times 100\%$
  * $\text{Partisipasi Masyarakat} = \frac{D}{S} \times 100\%$
  * $\text{Keberhasilan Penimbangan} = \frac{N}{D} \times 100\%$
* Menyediakan tombol **"Export CSV/Excel Standar e-PPGBM"** agar petugas Puskesmas bisa langsung mengunggah data timbangan desa ke aplikasi Kemenkes tanpa ketik ulang.

### [FITUR PELENGKAP 4] Otomatisasi Target Sweeping (Kunjungan Rumah Balita Absen)
* Begitu sesi posyandu selesai, sistem menjalankan operasi selisih himpunan:
  $$\text{Target Sweeping} = S_{\text{aktif}} - D_{\text{hadir}}$$
* Menampilkan daftar anak yang belum ditimbang lengkap dengan nama ibu, alamat RT/RW, dan tombol kontak WA. Hasil timbangan *sweeping* dapat disusulkan dan ditandai dengan `jenis_kunjungan = 'Sweeping'`.

### [FITUR PELENGKAP 5] Portal Cek KMS Mandiri Orang Tua (Aman & Sesuai UU PDP)
* Mengatasi masalah orang tua yang malas membuat akun/lupa *password*, sekaligus menutup celah privasi NIK.
* **Mekanisme Akses:** Orang tua memasukkan **NIK Anak (atau Kode Balita)** + **4 Digit Terakhir Nomor WA Ibu** (dilengkapi *rate-limiting* maksimal 5 kali percobaan gagal per 15 menit).
* Menampilkan grafik KMS, status gizi dengan bahasa yang ramah orang tua, dan jadwal imunisasi berikutnya.

### [FITUR PELENGKAP 6] Pengendalian Kedaluwarsa Logistik Berbasis FEFO
* Setiap *batch* PMT/Vitamin A yang masuk wajib mencantumkan *Expired Date* (ED).
* Sistem memotong stok secara otomatis dari *batch* dengan ED paling dekat (**First Expired, First Out**).
* Indikator visual: **Kuning** (sisa $\le 30\text{ hari}$), **Merah** (sisa $\le 7\text{ hari}$), dan **Terkunci Otomatis** jika sudah melewati tanggal ED.

### [FITUR PELENGKAP 7] Matriks Imunisasi Dasar & Pengingat Tautan `wa.me`
* Matriks visual status imunisasi anak (Hijau: Sudah, Kuning: Jadwal Bulan Ini, Merah: Terlewat, Abu-abu: Belum Waktunya).
* Tombol **"Kirim Pengingat WA"** yang langsung membuka tautan `https://wa.me/628xxx?text=...` dengan teks otomatis berisi nama ibu, nama anak, dan jenis vaksin yang dijadwalkan bulan ini.

---

## 5. RUMUS MEDIS, ALGORITMA KUNCI, & REGULASI RESMI (SENJATA SIDANG)

Bagian ini wajib dipahami tim *backend* untuk dikoding dan wajib dikuasai semua anggota tim saat sesi tanya-jawab sidang:

### A. Aturan Koreksi Cara Ukur Tinggi/Panjang Badan (Permenkes No. 2 Tahun 2020)
* Anak usia $< 24\text{ bulan}$ wajib diukur **Telentang (Panjang Badan / PB)**. Jika di lapangan diukur **Berdiri**, maka nilai ukur harus **ditambah $0,7\text{ cm}$** sebelum dihitung Z-Score-nya:
  $$PB_{\text{koreksi}} = TB_{\text{ukur}} + 0,7\text{ cm}$$
* Anak usia $\ge 24\text{ bulan}$ wajib diukur **Berdiri (Tinggi Badan / TB)**. Jika di lapangan diukur **Telentang**, maka nilai ukur harus **dikurangi $0,7\text{ cm}$**:
  $$TB_{\text{koreksi}} = PB_{\text{ukur}} - 0,7\text{ cm}$$

### B. Rumus Matematis Z-Score Asimetris (WHO MGRS 2006 & Permenkes 2/2020)
Karena distribusi berat badan anak bersifat menceng (*skewed*), jarak antara Median ke $\text{SD}_{+1}$ berbeda dengan jarak Median ke $\text{SD}_{-1}$. Rumus yang wajib dikoding di *backend*:
* **Jika Nilai Ukur Anak ($Y$) $\ge$ Nilai Median ($M$):**
  $$Z\text{-Score} = \frac{Y - M}{\text{SD}_{+1} - M}$$
* **Jika Nilai Ukur Anak ($Y$) $<$ Nilai Median ($M$):**
  $$Z\text{-Score} = \frac{Y - M}{M - \text{SD}_{-1}}$$

### C. Logika Status KBM ($N, T, B, O$) & Deteksi Dini $2T$ (Buku KIA Kemenkes & IDAI)
* **Standar KBM (Kenaikan Berat Minimal):**
  * Usia $1\text{ bln}: \ge 800\text{ gr}$ | Usia $2\text{ bln}: \ge 900\text{ gr}$ | Usia $3\text{ bln}: \ge 800\text{ gr}$
  * Usia $4\text{ bln}: \ge 600\text{ gr}$ | Usia $5\text{ bln}: \ge 500\text{ gr}$ | Usia $6-7\text{ bln}: \ge 400\text{ gr}$
  * Usia $8-11\text{ bln}: \ge 300\text{ gr}$ | Usia $12-60\text{ bln}: \ge 200\text{ gr}$
* **Aturan Penentuan Status:**
  * **$B$ (Baru):** Pertama kali ditimbang di Posyandu.
  * **$O$ (Absen Bulan Lalu):** Bulan $(t-1)$ tidak ditimbang, sehingga bulan $(t)$ tidak bisa dibandingkan KBM-nya.
  * **$N$ (Naik):** Ditimbang bulan $(t-1)$ dan $(t)$, serta $\Delta BB = BB_t - BB_{t-1} \ge \text{KBM}$ (dan grafik tidak memotong garis pertumbuhan ke bawah).
  * **$T$ (Tidak Naik):** Ditimbang bulan $(t-1)$ dan $(t)$, tetapi $\Delta BB < \text{KBM}$.
  * **Alert $2T$:** Jika `status_kbm` pada $(t-1) = \text{'T'}$ **DAN** `status_kbm` pada $(t) = \text{'T'}$, sistem wajib memberi peringatan rujukan Puskesmas.

### D. Referensi Ilmiah & Regulasi Pendukung Lainnya
1. **Metode FEFO Logistik:** *WHO Technical Report Series No. 908*, *Permenkes No. 74 Tahun 2016*, & riset *Silver et al. (2016)* (FEFO menekan *waste rate* komoditas medis hingga $> 90\%$).
2. **Intervensi Gizi Terarah (PMT & LILA):** *Perpres RI No. 72 Tahun 2021* & riset *The Lancet (Bhutta et al., 2013)*.
3. **Pengingat Imunisasi Seluler:** *Kazi et al. (2018, Jurnal Vaccine)* (meningkatkan ketepatan waktu imunisasi hingga $32\%$).
4. **Keamanan Data & Autentikasi:** *UU No. 27 Tahun 2022 tentang Perlindungan Data Pribadi (Pasal 4 ayat 2: Data Kesehatan adalah Data Pribadi Spesifik)* & riset *Schiza et al. (2018, IEEE)*.

---

## 6. RANCANGAN DATABASE (9 TABEL - STANDAR 3NF) & SPRINT PLAN

Struktur database kita sudah dinormalisasi ke **Third Normal Form (3NF)** dengan memisahkan tabel `orang_tua` dari `balita` agar tidak terjadi duplikasi data saat satu ibu memiliki lebih dari satu anak balita:

1. **`users`**  
   `(id, nama_lengkap, username, password_hash, role ENUM['admin','kader','bidan'], no_hp, is_active)`
2. **`orang_tua`**  
   `(id, no_kk, nik_ibu, nama_ibu, nama_ayah, no_wa, alamat, rt, rw)`
3. **`balita`**  
   `(id, orang_tua_id, kode_balita UNIQUE, nik_anak NULLABLE, nama_anak, tgl_lahir, jenis_kelamin ENUM['L','P'], bb_lahir, tb_lahir, punya_kms BOOLEAN, status_anak ENUM['Aktif','Lulus','Pindah','Meninggal'])`
4. **`standar_antropometri`**  
   `(id, jenis_kelamin ENUM['L','P'], tipe_indeks ENUM['BB_U','PB_U','TB_U','BB_PB','BB_TB'], nilai_acuan DECIMAL(5,1), sd_min_3, sd_min_2, sd_min_1, median, sd_plus_1, sd_plus_2, sd_plus_3)`
5. **`jadwal_posyandu`**  
   `(id, periode_bulan CHAR(7), tgl_pelaksanaan, lokasi_pos, status_sesi ENUM['Buka','Sweeping','Tutup'])`
6. **`penimbangan`**  
   `(id, jadwal_id, balita_id, tgl_timbang, usia_bulan INT, bb DECIMAL(4,2), tb DECIMAL(5,2), lk DECIMAL(4,1), lila DECIMAL(4,1) NULLABLE, cara_ukur ENUM['Telentang','Berdiri'], z_score_bb_u, z_score_tb_u, z_score_bb_tb, status_kbm ENUM['N','T','B','O'], is_2t BOOLEAN, is_bgm BOOLEAN, status_antrean ENUM['Meja 1','Meja 2','Meja 3','Meja 4','Meja 5','Selesai'], jenis_kunjungan ENUM['Rutin','Sweeping'])`
7. **`logistik_gizi`**  
   `(id, nama_item, kategori ENUM['PMT','Vit_A_Biru','Vit_A_Merah'], no_batch, stok_awal INT, stok_sisa INT, satuan, tgl_masuk, tgl_expired, status_batch ENUM['Tersedia','Habis','Kedaluwarsa'])`
8. **`distribusi_gizi`**  
   `(id, penimbangan_id, balita_id, logistik_id, jumlah INT, alasan_distribusi, petugas_id, waktu_serah)`
9. **`master_imunisasi` & `riwayat_imunisasi`**  
   * `master_imunisasi`: `(id, kode_vaksin, nama_vaksin, usia_wajib_bulan INT, batas_maks_bulan INT)`  
   * `riwayat_imunisasi`: `(id, balita_id, master_imunisasi_id, tgl_suntik, no_batch_vaksin, tempat_pelayanan, petugas_id)`

### Rencana Pembagian Kerja (Sprint Plan)
* **SPRINT 1 (Pondasi & Data Master):** Setup skema 9 tabel MySQL, *seeder* tabel `standar_antropometri` (Permenkes 2/2020) & `master_imunisasi`, autentikasi *multi-role*, serta CRUD `orang_tua` dan `balita` (termasuk *auto-generate* `kode_balita` & *auto-status* `'Lulus'` jika umur $> 60\text{ bulan}$).
* **SPRINT 2 (Mesin Antropometri & Meja 1–3):** Buat alur pendaftaran Meja 1, form Meja 2 (dengan *hard-limit validation* & *fallback* `LocalStorage`), mesin hitung Z-Score asimetris + koreksi $0,7\text{ cm}$, logika KBM ($N/T/B/O$) + deteksi $2T$, serta visualisasi grafik KMS warna interaktif.
* **SPRINT 3 (Logistik FEFO, Meja 4, & Sweeping):** Buat manajemen stok logistik, algoritma rekomendasi PMT/Vit A di Meja 4, pemotongan stok FEFO dengan *database transaction* (`SELECT ... FOR UPDATE`), serta generator daftar *Sweeping* otomatis.
* **SPRINT 4 (Imunisasi, Pelaporan SKDN/e-PPGBM, & Portal Ortu):** Buat matriks imunisasi Meja 5 + generator tautan `wa.me`, laporan SKDN otomatis (PDF/Excel), fitur **Export CSV/Excel Template e-PPGBM**, dan Portal Publik Cek KMS (`NIK/Kode Balita + 4 Digit WA Ibu` + *rate-limiting*).

---

## 7. KESIMPULAN & SEMANGAT BUAT TIM!

Sistem ini bukan sekadar aplikasi CRUD biasa gaes, tapi punya:
1. **Dampak Sosial Nyata:** Membantu deteksi dini *stunting* dan memangkas beban administrasi kader Posyandu serta petugas Puskesmas.
2. **Ketajaman Logika & Medis:** Menggabungkan rumus Z-Score asimetris, aturan koreksi cara ukur, deteksi $2T$, indikator LILA, rumus SKDN, dan algoritma *supply chain* FEFO.
3. **Kesiapan Lapangan (Production-Ready):** Database sudah 3NF, aman dari bentrok stok (*race condition*), tahan gangguan sinyal, patuh UU PDP, dan kompatibel dengan format e-PPGBM Kemenkes.

Semua konsep, rumus, dan arsitekturnya sudah matang 100%. Sekarang giliran kita buat gas ngoding! Kalau ada bagian yang masih bingung, langsung obrolin di grup ya. *Let's make it happen!*