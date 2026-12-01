# STRUKTUR DAN NASKAH SLIDE PRESENTASI (PPT)
## PROYEK REKAYASA PERANGKAT LUNAK: SIP-POSYANDU TERPADU
*Batas Waktu Pengumpulan: 2 Desember 2026*  
*Format Tim: 1 Manajer Proyek, 2 Sistem Analis, 2 Programmer*

---

### SLIDE 1: JUDUL & IDENTITAS TIM (Cover Slide)
* **Judul:** Sistem Informasi Pelayanan Posyandu untuk Pemantauan Tumbuh Kembang Balita serta Manajemen Logistik Gizi dan Pelaporan SKDN Otomatis (SIP-Posyandu Terpadu)
* **Mata Kuliah:** Proyek Rekayasa Perangkat Lunak (RPL)
* **Susunan Tim Pengembang (5 Peran):**
  1. [Nama Ketua / Kamu] - Manajer Proyek (*Project Manager & QA*)
  2. [Nama Anggota 1] - Sistem Analis 1 (*Medical & Requirement Analyst*)
  3. [Nama Anggota 2] - Sistem Analis 2 (*Database Architect & UI/UX Designer*)
  4. [Nama Anggota 3] - Programmer 1 (*Backend & Algorithm Developer*)
  5. [Nama Anggota 4] - Programmer 2 (*Frontend & System Integration*)

---

### SLIDE 2: LATAR BELAKANG & URGENSI NASIONAL
* **Konteks:** Amanat Perpres No. 72 Tahun 2021 tentang Percepatan Penurunan Stunting (Fokus 1000 HPK).
* **Kondisi Eksisting:** Posyandu masih mengandalkan sistem konvensional 7 buku register kertas tebal dan KMS fisik.
* **Kesenjangan (Gap):** Aplikasi pusat kementerian (*e-PPGBM / ASIK*) hanya direkap di akhir bulan oleh petugas Puskesmas, belum ada sistem taktis operasional meja-ke-meja secara *real-time* bagi kader di balai posyandu.

---

### SLIDE 3: IDENTIFIKASI 5 MASALAH POKOK
1. **Human Error KMS Manual:** Kesalahan plot kurva menunda deteksi dini stunting dan kasus kritis **2T**.
2. **Pengabaian Skrining LILA:** Pengukuran Lingkar Lengan Atas untuk deteksi *wasting* sering terlewatkan.
3. **Logistik Gizi Terisolasi & Rawan Kedaluwarsa:** PMT dibagikan tanpa kriteria medis baku dan stok sering basi di gudang karena ketiadaan metode FEFO.
4. **Beban Rekapitulasi SKDN:** Kader menghitung manual indikator S, K, D, N berhari-hari setelah hari buka posyandu.
5. **Kesulitan Sweeping & Masalah Buku Hilang:** Susah melacak anak absen, dan orang tua kehilangan jejak riwayat gizi jika buku KIA fisik tertinggal/hilang.

---

### SLIDE 4: TUJUAN & MANFAAT PROYEK
* **Tujuan:**
  * Mendigitalkan alur operasional Sistem 5 Meja secara *real-time*.
  * Otomasi antropometri WHO 2006 & Permenkes No. 2/2020 (Z-Score asimetris, KBM, 2T, dan LILA).
  * Manajemen rantai pasok logistik gizi FEFO dengan proteksi *concurrency locking*.
  * Generator laporan bulanan SKDN siap cetak (PDF) ke Puskesmas.
  * Portal Cek KMS Mandiri Orang Tua tanpa login (menggunakan NIK / Kode Balita + Tanggal Lahir).
* **Manfaat:** Efisiensi kader 80%, nol kesalahan hitung SKDN, stok FEFO terkontrol, dan transparansi bagi orang tua.

---

### SLIDE 5: RUANG LINGKUP & TECH STACK TERPASANG
* **Ruang Lingkup:** Balita usia 0–59 bulan di Posyandu RW/Dusun binaan Puskesmas.
* **Tech Stack Implementasi Riil:**
  * Framework Backend: **Laravel 11 LTS** (PHP 8.3/8.4).
  * Basis Data: SQLite / MySQL dengan relasi 8 tabel normalisasi 3NF.
  * Frontend: Blade Templates + Tailwind CSS (Mobile-Responsive).
  * Visualisasi: *Chart.js* untuk kurva pertumbuhan pita warna KMS digital.
  * Komunikasi: Deep link protokol `wa.me` tanpa biaya vendor API.

---

### SLIDE 6: STRUKTUR ORGANISASI TIM & WBS (Work Breakdown Structure)
* **Manajer Proyek (1 orang):** Perencanaan ruang lingkup, timeline 4 pekan, RAB, kendali integrasi, dan pengujian mutu (QA).
* **Sistem Analis 1 (1 orang):** Bedah regulasi medis (Permenkes 2/2020), formula Z-Score, alur 2T, LILA, dan SRS.
* **Sistem Analis 2 (1 orang):** ERD 8 tabel, kamus data, perancangan wireframe UI/UX 5 Meja, dan skenario uji *test case*.
* **Programmer 1 (1 orang):** Database migration/seeder, mesin Z-Score, logika FEFO (`lockForUpdate`), dan generator SKDN.
* **Programmer 2 (1 orang):** Antarmuka responsif Tailwind, grafik KMS Chart.js, integrasi WhatsApp, dan Portal Mandiri Ortu.

---

### SLIDE 7: TIMELINE PROYEK & GANTT CHART (Target Serah Terima: 2 Des 2026)
* **Pekan 1 (Inisiasi & Analisis):** Observasi posyandu, studi pustaka regulasi medis, penyusunan dokumen SRS.
* **Pekan 2 (Perancangan):** Pemodelan UML, desain ERD 8 tabel, perancangan UI/UX, dan setup framework.
* **Pekan 3 (Konstruksi / Koding):** Koding mesin kalkulator Z-score, modul 5 meja, grafik KMS, logistik FEFO, dan SKDN.
* **Pekan 4 (Pengujian & Serah Terima):** Black-box testing, perbaikan bug kompatibilitas, cetak laporan makalah, dan presentasi.

---

### SLIDE 8: RENCANA ANGGARAN PROYEK (RAB)
* **Total Anggaran:** **Rp 25.515.000,-**
* **Rincian Alokasi Biaya:**
  1. Honorarium Tim SDM (5 orang pelaksana): Rp 19.500.000,-
  2. Cloud VPS Server & Domain Resmi (1 tahun): Rp 1.450.000,-
  3. Operasional Riset Lapangan & Internet: Rp 2.550.000,-
  4. Pelatihan Kader & Dokumentasi Penjilidan: Rp 800.000,-
  5. Biaya Tak Terduga (*Contingency 5%*): Rp 1.215.000,-

---

### SLIDE 9: PEMODELAN SISTEM (UML & BASIS DATA)
* **Aktor:** Kader Posyandu, Bidan Desa / Puskesmas, dan Orang Tua Balita.
* **Use Case:** 10 Use Case terintegrasi dari pendaftaran hingga rekap cetak SKDN.
* **Basis Data 8 Tabel Normalisasi:**
  `users`, `balita`, `standar_antropometri`, `penimbangan`, `logistik_gizi`, `distribusi_gizi`, `master_imunisasi`, `riwayat_imunisasi`.

---

### SLIDE 10: DEMO OPERASIONAL SISTEM 5 MEJA
* **Meja 1 (Pendaftaran):** Presensi masuk variabel $D$; dukungan pendaftaran bayi baru lahir tanpa NIK (`kode_balita`).
* **Meja 2 (Ukur):** Pengukuran BB, TB/PB (koreksi 0,7 cm), Lingkar Kepala, dan skrining **LILA**.
* **Meja 3 (KMS Digital):** Kalkulasi Z-score asimetris, grafik kurva pita warna KMS, dan alarm rujukan medis **KASUS 2T**.
* **Meja 4 (Gizi):** Rekomendasi otomatis PMT & Vitamin A + pemotongan stok FEFO dengan proteksi `lockForUpdate`.
* **Meja 5 (Imunisasi):** Matriks vaksin lengkap 0–18 bulan dan tombol pengingat jadwal via `wa.me`.

---

### SLIDE 11: IMPLEMENTASI FITUR UNGGULAN & UJI BLACK BOX
* **Fitur Unggulan:**
  * Deteksi Dini 2T (Tidak Naik 2x) & Rujukan Puskesmas.
  * Skrining LILA Wasting Akut (Pita Merah/Kuning/Hijau).
  * Concurrency Locking pada FEFO Logistik.
  * Modul Sweeping Otomatis ($S \setminus D$).
  * Laporan Bulanan SKDN Format Resmi Siap Cetak PDF.
  * Portal Publik KMS Mandiri (Aman & Zero-Friction).
* **Hasil Pengujian Black Box:** Seluruh 10 skenario pengujian utama berstatus **100% VALID**.

---

### SLIDE 12: KESIMPULAN & REKOMENDASI PENGEMBANGAN
* **Kesimpulan:** Sistem SIP-Posyandu Terpadu terbukti sukses mendigitalkan alur 5 meja posyandu, menghilangkan human error grafik manual, mengamankan rantai pasok PMT berbasis FEFO, dan memberi transparansi pemantauan gizi kepada masyarakat.
* **Rekomendasi Lanjutan:**
  1. Penambahan fitur ekspor template CSV standar impor e-PPGBM/SIGIZI Terpadu Kemenkes.
  2. Implementasi PWA *Offline-First* dengan *background sync* untuk posyandu balai dusun susah sinyal.
* **Sesi Diskusi & Tanya Jawab (Q&A):** Terima kasih.
