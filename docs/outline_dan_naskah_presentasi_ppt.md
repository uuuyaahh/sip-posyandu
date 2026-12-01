# STRUKTUR DAN NASKAH SLIDE PRESENTASI (PPT)
## PROYEK REKAYASA PERANGKAT LUNAK: SIP-POSYANDU TERPADU
*Batas Waktu Pengumpulan: 2 Desember 2026*
*Format Tim: 1 Project Manager, 2 Sistem Analis, 2 Programmer*

---

### SLIDE 1: JUDUL & IDENTITAS TIM (Cover Slide)
* **Judul:** Sistem Informasi Pelayanan Posyandu untuk Pemantauan Tumbuh Kembang Balita serta Manajemen Logistik Gizi dan Pelaporan SKDN Otomatis (SIP-Posyandu Terpadu)
* **Sub-Judul:** Makalah & Presentasi Proyek Rekayasa Perangkat Lunak
* **Susunan Tim Pengembang (5 Orang):**
  1. [Nama Mahasiswa 1] - Manajer Proyek (Project Manager)
  2. [Nama Mahasiswa 2] - Sistem Analis 1 (Requirement & Business Rule)
  3. [Nama Mahasiswa 3] - Sistem Analis 2 (Database & UI/UX Designer)
  4. [Nama Mahasiswa 4] - Programmer 1 (Backend & Database Developer)
  5. [Nama Mahasiswa 5] - Programmer 2 (Frontend & Integration Developer)

---

### SLIDE 2: LATAR BELAKANG & URGENSI
* **Konteks:** Posyandu sebagai garda terdepan pencegahan stunting nasional (Perpres No. 72 Tahun 2021).
* **Kondisi Eksisting:** Masih mengandalkan 7 buku register kertas tebal dan kartu KMS manual.
* **Kesenjangan:** Aplikasi pusat pemerintah (e-PPGBM/ASIK) hanya direkap di akhir bulan oleh petugas Puskesmas, belum ada sistem *real-time* di meja pelayanan kader saat Hari Buka Posyandu.

---

### SLIDE 3: IDENTIFIKASI MASALAH
1. **Human Error KMS Manual:** Kesalahan plot grafik pertumbuhan menunda deteksi dini stunting.
2. **Logistik Gizi Terisolasi:** Pembagian PMT & Vitamin A manual, sering salah sasaran atau menumpuk di gudang hingga kedaluwarsa.
3. **Beban Rekapitulasi SKDN:** Kader lembur berhari-hari menghitung manual indikator S, K, D, N untuk Puskesmas.
4. **Pelacakan Sweeping Lemah:** Sulit mencari data balita yang absen dari tumpukan ratusan lembar buku register.
5. **Akses Orang Tua Tertutup:** Orang tua buta riwayat gizi jika buku KIA fisik tertinggal atau hilang.

---

### SLIDE 4: TUJUAN & MANFAAT PROYEK
* **Tujuan Utama:**
  * Mendigitalkan Sistem 5 Meja Posyandu secara *real-time*.
  * Otomasi perhitungan antropometri Z-Score (Permenkes 2/2020 & WHO 2006).
  * Manajemen stok logistik gizi berbasis metode FEFO (*First Expired, First Out*).
  * Generator laporan bulanan SKDN siap cetak (PDF & Excel).
  * Portal Cek KMS Mandiri orang tua via NIK + Tanggal Lahir (tanpa registrasi akun).
* **Manfaat:** Efisiensi kader 80%, transparansi bagi orang tua, akurasi data bagi Puskesmas.

---

### SLIDE 5: RUANG LINGKUP & TEKNOLOGI PENDUKUNG
* **Ruang Lingkup:** Balita 0–59 bulan di Posyandu RW/Desa binaan Puskesmas.
* **Tech Stack:**
  * Backend: PHP 8.2 + Framework Laravel 11.
  * Frontend: Blade + Tailwind CSS + Chart.js.
  * Database: MySQL / MariaDB (Laragon).
  * Deployment: Web-based responsif (Desktop & Mobile).

---

### SLIDE 6: STRUKTUR ORGANISASI TIM & WBS (Work Breakdown Structure)
* **Manajer Proyek (1 orang):** Perencanaan, alokasi anggaran, timeline, koordinasi, mitigasi risiko.
* **Sistem Analis 1 (1 orang):** Regulasi medis (WHO/Permenkes), SRS, pemodelan UML (Use Case, Activity).
* **Sistem Analis 2 (1 orang):** Perancangan ERD (8 tabel), kamus data, UI/UX Wireframe, test case.
* **Programmer 1 (1 orang):** Database migration/seeder, mesin Z-Score, logika KBM, modul SKDN & FEFO.
* **Programmer 2 (1 orang):** Tampilan antarmuka Tailwind, grafik kurva KMS Chart.js, integrasi wa.me, testing.

---

### SLIDE 7: JADWAL KEGIATAN & TIMELINE (Target Selesai: 2 Desember 2026)
* **Minggu 1 (Inisiasi & Analisis):** Observasi posyandu, studi pustaka regulasi, penyusunan SRS.
* **Minggu 2 (Perancangan Sistem):** Desain UML, ERD 8 tabel, wireframe UI, setup environment.
* **Minggu 3 (Konstruksi / Coding):** Pemrograman modul 5 Meja, mesin Z-score, logistik FEFO, SKDN.
* **Minggu 4 (Pengujian & Penutupan):** Black-box testing, finalisasi laporan makalah, pembuatan PPT.

---

### SLIDE 8: RENCANA ANGGARAN PROYEK (RAB)
* **Total Anggaran:** Rp 25.515.000,-
* **Alokasi Biaya:**
  1. Honorarium SDM (5 orang tim): Rp 19.500.000,-
  2. Cloud VPS Hosting & Domain (1 tahun): Rp 1.450.000,-
  3. Operasional, Observasi Lapangan & Internet: Rp 2.550.000,-
  4. Pelatihan Kader & Penjilidan Laporan: Rp 800.000,-
  5. Dana Tak Terduga (Contingency 5%): Rp 1.215.000,-

---

### SLIDE 9: ANALISIS & PEMODELAN SISTEM (UML & DATABASE)
* **Aktor:** Kader Posyandu, Bidan/Nakes Puskesmas, Orang Tua Balita.
* **Use Case Diagram:** 10 Use Case terintegrasi dari pendaftaran hingga cetak SKDN.
* **Arsitektur Database:** 8 Tabel Relasional (`users`, `balita`, `standar_antropometri`, `penimbangan`, `logistik_gizi`, `distribusi_gizi`, `master_imunisasi`, `riwayat_imunisasi`).

---

### SLIDE 10: ALUR OPERASIONAL 5 MEJA DIGITAL
* **Meja 1 (Pendaftaran):** Input kehadiran balita -> otomatis masuk variabel $D$.
* **Meja 2 (Ukur):** Input BB, TB, LK, cara ukur (telentang/berdiri).
* **Meja 3 (KMS Digital):** Sistem otomatis hitung Z-Score, plotting kurva KMS, status stunting, dan status kenaikan KBM ($N/T/B/O$).
* **Meja 4 (Distribusi Gizi):** Rekomendasi otomatis PMT & Vitamin A + pemotongan stok FEFO.
* **Meja 5 (Pelayanan Imunisasi):** Cek matriks vaksin & input riwayat imunisasi oleh Bidan.

---

### SLIDE 11: IMPLEMENTASI & HASIL PENGUJIAN (Black Box Testing)
* Tampilkan cuplikan kode kalkulator Z-score & logika FEFO di Laravel.
* Tampilkan screenshot antarmuka (Dashboard, Grafik KMS Chart.js, Laporan SKDN).
* **Hasil Pengujian Black Box:** Semua 7 skenario pengujian utama (Otentikasi, KMS, KBM, FEFO, SKDN, Portal Ortu, WA Link) berstatus **VALID (100% Berhasil)**.

---

### SLIDE 12: KESIMPULAN & REKOMENDASI
* **Kesimpulan:** Sistem SIP-Posyandu Terpadu sukses mendigitalkan Sistem 5 Meja, menghilangkan kesalahan perhitungan manual, mengoptimalkan tata kelola logistik gizi berbasis FEFO, dan memberi transparansi kepada masyarakat.
* **Rekomendasi Masa Depan:** Integrasi API langsung ke SatuSehat Kemenkes dan implementasi PWA Offline-First untuk daerah susah sinyal.
* **Sesi Tanya Jawab (Q&A):** "Terima Kasih, silakan jika ada pertanyaan dari Dosen Penguji dan Rekan Mahasiswa."

