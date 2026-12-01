# ANALISIS MENDALAM SYSTEM ANALYST

## REKOMENDASI TAMBAHAN & LOGIKA KRITIS DOMAIN BALITA & ANAK (0–72 BULAN)

Dokumen ini merupakan lampiran analisis lanjutan dari sudut pandang *System Analyst* yang membedah spesifikasi domain khusus anak (0–72 bulan), integritas algoritma koding, logika klinis Kemenkes, dan skenario penanganan data ekstrem di lapangan.

---

## BAGIAN C: 8 CELAH SPESIFIK DOMAIN BALITA & ANAK PRA-SEKOLAH (0–72 BULAN)

### 1. Transisi Indeks Antropometri Anak Pra-Sekolah (Usia 60–72 Bulan / 5–6 Tahun)
* **Konteks Lapangan:** Di Posyandu Indonesia, anak usia 60–72 bulan (sebelum masuk SD) masih rutin dibawa ke pos. Namun berdasarkan **Permenkes RI No. 2 Tahun 2020**, indeks `BB/U` dan `BB/TB` berhenti pada usia 60 bulan dan wajib digantikan oleh **IMT/U (Indeks Massa Tubuh menurut Umur)**.
* **Solusi Teknis:** Tambahkan `'IMT_U'` ke dalam `ENUM` kolom `tipe_indeks` pada tabel `standar_antropometri` dengan rumus:
  $$\text{IMT} = \frac{\text{BB (kg)}}{\text{TB (m)}^2}$$
  Ubah batas otomatis status `'Lulus'` dari $>60$ bulan menjadi $>72$ bulan, atau pisahkan kategori **Balita (0–59 bulan)** untuk laporan SKDN dan **Anak Pra-Sekolah (60–72 bulan)**.

### 2. Perhitungan Umur Bulan Penuh (*Completed Months*) & Koreksi Bayi Prematur
* **Konteks Medis:** Umur anak di KMS dihitung berdasarkan bulan penuh (dibulatkan ke bawah). Selain itu, bayi yang lahir prematur ($<37$ minggu) hingga usia 24 bulan wajib menggunakan **Umur Koreksi** agar tidak memicu *false positive* stunting/BGM.
* **Solusi Teknis:** 
  * Gunakan fungsi `TIMESTAMPDIFF(MONTH, tgl_lahir, tgl_ukur)` di MySQL.
  * Tambahkan kolom `is_prematur BOOLEAN` dan `usia_gestasi_minggu INT` (default 40) pada tabel `balita`. Gunakan rumus koreksi: $\text{Umur Koreksi} = \text{Umur Kronologis} - (40 - \text{usia\_gestasi\_minggu})$.

### 3. Deteksi "Pita KMS Pindah Jalur" & Risiko Gizi Lebih (Obesitas)
* **Konteks Klinis:** Anak yang berat badannya naik memenuhi KBM tetapi arah kurvanya memotong turun ke pita warna di bawahnya, atau anak dengan status **Obesitas** ($Z\text{-Score} > +2\text{ SD}$) yang beratnya terus melonjak, tetap memerlukan intervensi khusus di Meja 4.
* **Solusi Teknis:** Tambahkan pengecekan delta perubahan $Z\text{-Score}$. Jika terjadi penurunan $\Delta Z\text{-Score} > 0,5\text{ SD}$ dalam satu bulan atau $Z\text{-Score BB/TB} > +2\text{ SD}$, munculkan *badge* peringatan khusus di Meja 4.

### 4. Aturan Interval Minimal 28 Hari & Status Tunda Sakit pada Imunisasi (Meja 5)
* **Konteks Medis:** Berdasarkan **Permenkes No. 12 Tahun 2017**, vaksin berurutan (DPT-HB-Hib, Polio) wajib berjarak minimal **4 minggu (28 hari)** dari dosis sebelumnya. Anak yang sedang demam tinggi ($\ge 38^\circ\text{C}$) saat hari posyandu wajib ditunda imunisasinya.
* **Solusi Teknis:** Tambahkan kolom `vaksin_prasyarat_id` dan `interval_min_hari` (28) di tabel `master_imunisasi`, serta opsi status `Ditunda_Sakit` di Meja 5.

### 5. Evaluasi Efektivitas Intervensi PMT (*Before-After Tracking*)
* **Konteks Analisis Data:** Puskesmas membutuhkan laporan evaluasi apakah anak gizi kurang yang diberi PMT bulan lalu mengalami kenaikan berat badan pada bulan berjalan.
* **Solusi Teknis:** Buat relasi otomatis di Meja 3 & 4: jika anak tercatat menerima PMT di tabel `distribusi_gizi` pada bulan $(t-1)$, maka saat ditimbang pada bulan $(t)$, sistem menyematkan status: **"Intervensi PMT Berhasil"** atau **"Intervensi PMT Gagal / Rujuk"**.

### 6. Penanganan Balita "Tamu / Non-Domisili"
* **Konteks Operasional:** Balita pendatang sementara (menginap di rumah kerabat) yang menimbang di posyandu dapat membengkak rasio $S$ dan $D$, serta mengotori daftar *sweeping* bulan depan.
* **Solusi Teknis:** Tambahkan kolom `status_domisili ENUM('Warga_Tetap', 'Tamu_Sementara')` di tabel `balita`. Balita tamu tetap mendapat perhitungan Z-Score dan KMS, tetapi **dikecualikan** dari query laporan SKDN dan daftar *Sweeping*.

### 7. *Cut-Off Lock* (Kunci Tutup Buku Bulanan) & *Audit Trail*
* **Konteks Integritas Data:** Mencegah perubahan data penimbangan historis masa lalu yang dapat merusak arsip laporan SKDN yang sudah disetor ke Puskesmas.
* **Solusi Teknis:** Tambahkan kolom `is_locked BOOLEAN` pada tabel `jadwal_posyandu` (otomatis terkunci setelah $H+7$ hari posyandu), di mana pembukaan kunci hanya dapat dilakukan oleh akun Bidan/Admin.

### 8. Pengelompokan Rute *Sweeping* RT/RW & Penggabungan WA Kakak-Adik
* **Konteks UX Kader:** Urutan daftar *Sweeping* harus efisien untuk rute jalan kaki kader di lapangan, dan pengingat WA untuk satu ibu yang memiliki dua balita harus digabung dalam satu pesan.
* **Solusi Teknis:** Urutkan *Sweeping* menggunakan `ORDER BY rw ASC, rt ASC`, dan lakukan `GROUP BY orang_tua_id` pada generator tautan `wa.me`.

---

## BAGIAN D: 10 CELAH ARSITEKTURAL & LOGIKA KODING TINGKAT LANJUT

| No | Nama Celah Teknis / Klinis | Risiko Fatal Jika Tidak Ditutup | Solusi Algoritma & Database |
| :--- | :--- | :--- | :--- |
| **1** | **Edema Bilateral (Bengkak Cairan Gizi Buruk)** | Berat cairan bengkak *Kwashiorkor* membuat BB terlihat normal sehingga Z-Score salah melabeli "Gizi Baik". | Tambahkan *checkbox* `is_edema` di Meja 2. Jika `True`, *bypass* Z-Score dan set status **"Gizi Buruk Klinis (Wajib Rujuk)"**. |
| **2** | **Gagal *Lookup* SQL Tinggi Badan Desimal ($0,1\text{ cm}$)** | Tabel WHO `BB/PB` & `BB/TB` hanya kelipatan $0,5\text{ cm}$. Input $73,3\text{ cm}$ menghasilkan `NULL` pada *query*. | Bulatkan TB/PB ke kelipatan $0,5$ terdekat di *backend* sebelum *query*: `ROUND(tb_terkoreksi * 2) / 2`. |
| **3** | **Paradoks Umur Tepat 24 Bulan (`PB` vs `TB`)** | Angka 24 bulan ada di tabel `PB/U` dan `TB/U` dengan selisih median berbeda yang memicu *ambiguous query*. | Tetapkan aturan kode tegas: usia $0 - 23\text{ bulan}$ (`<24`) masuk tabel `PB`, dan usia $\ge24\text{ bulan}$ masuk tabel `TB`. |
| **4** | **Anomali Tinggi Badan Menyusut (*Height Shrinkage*)** | Salah ukur membuat tinggi bulan ini tercatat lebih pendek dari bulan lalu (mustahil secara biologis). | Bandingkan $TB_t$ dengan $TB_{t-1}$ saat input di Meja 2. Munculkan peringatan konfirmasi jika $TB_t < TB_{t-1}$. |
| **5** | **Input Susulan (*Backdated*) Merusak Status KBM** | Jika data Maret diinput setelah April, status KBM bulan April (`O`) menjadi tidak valid. | Buat fungsi *trigger* `recalculateKBM` yang otomatis menghitung ulang status KBM bulan $(t+1)$ saat data $(t)$ disisipkan. |
| **6** | **Anomali $D > K$ pada Rumus SKDN KMS Digital** | Anak yang belum punya KIA fisik ($K=0$) tapi ditimbang ($D=1$) melanggar aturan Puskesmas $S \ge K \ge D \ge N$. | Otomatis set status $K = \text{True}$ begitu balita diaktifkan KMS Digital dan ditimbang pertama kali. |
| **7** | **Batas Usia Maksimal Vaksin Kejar (*Catch-Up*)** | Vaksin seperti BCG ($>3\text{ bulan}$ wajib uji Mantoux) dan Rotavirus ($>6\text{ bulan}$ dilarang) berbahaya jika lewat umur. | Tambahkan kolom `usia_batas_maks_bulan` dan `peringatan_medis` di tabel `master_imunisasi`. |
| **8** | **Pemotongan Stok FEFO Lintas *Batch* (*Partial Batch*)** | Jika anak butuh 3 PMT, sedangkan `Batch A` sisa 1 dan `Batch B` sisa 50, *query* `LIMIT 1` akan gagal atau minus. | Gunakan algoritma *looping deduction*: habiskan sisa `Batch A` (1), lalu ambil kekurangan (2) dari `Batch B` dalam satu transaksi. |
| **9** | **Duplikasi Bayi Baru Lahir ("Bayi Ny. X")** | Bayi yang didaftarkan tanpa nama resmi/NIK rawan diinput ulang sebagai anak baru bulan depannya. | Pasang *fuzzy check* saat tambah balita: beri peringatan jika `orang_tua_id` terpilih sudah memiliki anak dengan `tgl_lahir` sama. |
| **10** | **Format Nomor HP Lokal Merusak Tautan `wa.me`** | Input nomor `0812-3456-7890` atau `+62...` membuat link `https://wa.me/` gagal dibuka di browser. | Buat *sanitizer* otomatis sebelum simpan: hapus karakter non-angka dan ubah awalan `0` menjadi `62`. |

---

## BAGIAN E: 7 CELAH KRITIS INTEGRITAS DATA LAPANGAN

### 1. Anomali KBM pada Kasus "Anak Baru Sembuh Diare" (*Catch-Up Weight*)
* **Masalah Medis:** Anak turun berat badan karena sakit di bulan lalu, lalu naik di bulan ini (memenuhi KBM dari bulan lalu). Namun, beratnya **belum kembali ke titik puncak tertingginya sebelum sakit**. 
* **Solusi Sistem:** Simpan nilai `bb_tertinggi_sebelumnya`. Jika berat naik dari bulan lalu tetapi masih di bawah puncak sebelumnya, status SKDN tetap `N`, namun Meja 4 memunculkan *alert*: **"BB naik dari bulan lalu, namun belum kembali ke berat puncak sebelumnya. Tetap pantau asupan gizi!"**.

### 2. *Blind Spot* Parameter "ASI Eksklusif" Bayi 0–6 Bulan
* **Masalah Pelaporan:** Lembar KMS dan aplikasi pusat e-PPGBM mewajibkan pencatatan status ASI Eksklusif (`Ya / Tidak`) setiap bulan untuk bayi usia 0 sampai 6 bulan.
* **Solusi Sistem:** Tambahkan kolom `status_asi_eksklusif BOOLEAN NULLABLE` pada tabel `penimbangan` yang otomatis muncul di form Meja 2/4 khusus untuk bayi $\le 6$ bulan.

### 3. Pemberian Vitamin A Dosis Terapi (Diluar Februari & Agustus)
* **Masalah Medis:** Anak yang absen di bulan Februari/Agustus atau anak yang terdiagnosis gizi buruk/campak di bulan lain wajib diberikan Vitamin A (*sweeping* atau dosis terapi).
* **Solusi Sistem:** Jangan mengunci rekomendasi Vitamin A berdasarkan bulan kalender, melainkan cek di tabel `distribusi_gizi`: **"Apakah anak ini sudah menerima Vitamin A dalam rentang 6 bulan terakhir?"**.

### 4. Batasan Hak Akses (*RBAC*) Kader vs Bidan di Meja 5
* **Masalah Hukum/Medis:** Kader posyandu (sukarelawan) tidak memiliki kewenangan medis menginput penyuntikan vaksin atau memvalidasi diagnosis rujukan.
* **Solusi Sistem:** Kunci hak akses input `riwayat_imunisasi` (Meja 5) dan *unlock* laporan SKDN khusus untuk `role = 'Bidan'` atau `'Admin_Puskesmas'`.

### 5. Penanganan Imunisasi dari RS Swasta / Klinik Luar
* **Masalah Operasional:** Anak yang disuntik di luar posyandu (RS/Klinik) akan terus berstatus merah (drop-out) jika sistem mewajibkan nomor *batch* stok posyandu.
* **Solusi Sistem:** Tambahkan opsi `lokasi_suntik` (`Posyandu_Ini`, `Puskesmas`, `RS_Klinik_Luar`) dengan nomor *batch* dan petugas yang dapat dikosongkan jika dari luar.

### 6. Koreksi Ekstrem Nilai Z-Score (*WHO Biologically Implausible Values*)
* **Masalah Validitas:** Kesalahan ketik ekstrem (misal bayi 2 bulan beratnya diketik $15\text{ kg}$) dapat meloloskan nilai $Z\text{-Score} > +9\text{ SD}$ yang mustahil secara biologis.
* **Solusi Sistem:** Blokir penyimpanan jika Z-Score melampaui ambang batas WHO (*BIV*: $\pm 5\text{ SD}$ atau $\pm 6\text{ SD}$) dan tampilkan peringatan galat input.

### 7. Pencegahan Input Ganda di Bulan yang Sama (*Composite Unique Key*)
* **Masalah Database:** Kader atau admin dapat tidak sengaja menginput balita dua kali pada bulan yang sama, merusak rumus SKDN.
* **Solusi Sistem:** Pasang `UNIQUE KEY unik_timbang_bulanan (balita_id, periode_bulan)` pada tabel `penimbangan` di tingkat basis data MySQL.