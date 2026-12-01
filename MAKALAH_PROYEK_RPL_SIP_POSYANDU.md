# MAKALAH PROYEK REKAYASA PERANGKAT LUNAK

# SISTEM INFORMASI PELAYANAN POSYANDU UNTUK PEMANTAUAN TUMBUH KEMBANG BALITA SERTA MANAJEMEN LOGISTIK GIZI DAN PELAPORAN SKDN OTOMATIS (SIP-POSYANDU TERPADU)

---

**Mata Kuliah:** Proyek Rekayasa Perangkat Lunak  
**Dosen Pengampu:** Dosen Pengampu Mata Kuliah Rekayasa Perangkat Lunak  
**Batas Pengumpulan:** 2 Desember 2026  
**Disusun Oleh Tim Pengembang Proyek:**
1. **Manajer Proyek (*Project Manager* & QA):** [Nama Ketua Kelompok / Kamu]
2. **Sistem Analis 1 (*Business & Medical Requirement Analyst*):** [Nama Anggota 1]
3. **Sistem Analis 2 (*Database Architect & UI/UX Designer*):** [Nama Anggota 2]
4. **Programmer 1 (*Backend & Algorithm Developer*):** [Nama Anggota 3]
5. **Programmer 2 (*Frontend & System Integration*):** [Nama Anggota 4]

---

## DAFTAR ISI
* [1. Judul Proyek Perangkat Lunak](#1-judul-proyek-perangkat-lunak)
* [2. Latar Belakang](#2-latar-belakang)
* [3. Identifikasi Masalah](#3-identifikasi-masalah)
* [4. Tujuan dan Manfaat Proyek](#4-tujuan-dan-manfaat-proyek)
* [5. Ruang Lingkup Proyek](#5-ruang-lingkup-proyek)
* [6. Kebutuhan Hardware dan Software Pendukung Proyek](#6-kebutuhan-hardware-dan-software-pendukung-proyek)
* [7. Rincian Pekerjaan Proyek (Work Breakdown Structure & Jobdesc Tim)](#7-rincian-pekerjaan-proyek)
* [8. Jadwal Kegiatan Proyek (Timeline & Gantt Chart)](#8-jadwal-kegiatan-proyek)
* [10. Rencana Anggaran Proyek (RAB)](#10-rencana-anggaran-proyek)
* [11. Analisa dan Model Perancangan Sistem](#11-analisa-dan-model-perancangan-sistem)
* [12. Implementasi Sistem](#12-implementasi-sistem)
* [13. Kesimpulan dan Saran](#13-kesimpulan-dan-saran)

---

## 1. Judul Proyek Perangkat Lunak
**"Sistem Informasi Pelayanan Posyandu untuk Pemantauan Tumbuh Kembang Balita serta Manajemen Logistik Gizi dan Pelaporan SKDN Otomatis (SIP-Posyandu Terpadu)"**

---

## 2. Latar Belakang
Pos Pelayanan Terpadu (Posyandu) merupakan garda terdepan Upaya Kesehatan Bersumberdaya Masyarakat (UKBM) yang bersentuhan langsung dengan masyarakat tingkat RW/dusun. Posyandu memiliki mandat vital dalam mengawal periode *1000 Hari Pertama Kehidupan (HPK)* guna menekan angka *stunting* (tengkes) nasional sesuai amanat **Peraturan Presiden Republik Indonesia Nomor 72 Tahun 2021 tentang Percepatan Penurunan Stunting**.

Operasional rutin Posyandu dilaksanakan sebulan sekali (*Hari Buka Posyandu*) melalui mekanisme kerja **Sistem 5 Meja**:
* **Meja 1 (Pendaftaran):** Registrasi kehadiran balita untuk menghitung variabel sasaran hadir ($D$).
* **Meja 2 (Penimbangan & Pengukuran):** Mengukur Berat Badan ($BB$), Panjang/Tinggi Badan ($PB/TB$), Lingkar Kepala ($LK$), dan Lingkar Lengan Atas ($LILA$).
* **Meja 3 (Pencatatan & KMS Digital):** Plotting grafik pertumbuhan pada Kartu Menuju Sehat (KMS), kalkulasi $Z$-score, dan penentuan status kenaikan berat badan (KBM: $N/T/B/O$).
* **Meja 4 (Penyuluhan & Distribusi Logistik Gizi):** Konseling gizi serta pemberian Pemberian Makanan Tambahan (PMT) pemulihan dan kapsul Vitamin A.
* **Meja 5 (Pelayanan Kesehatan & Imunisasi):** Pemeriksaan oleh Bidan Desa/Puskesmas serta imunisasi dasar lengkap.

Meskipun memegang peranan krusial, operasional sebagian besar Posyandu di Indonesia saat ini masih bertumpu pada **Sistem Informasi Posyandu (SIP) konvensional berbasis 7 buku register kertas** dan KMS fisik. Di sisi lain, aplikasi pelaporan tingkat kementerian seperti *e-PPGBM (Elektronik Pencatatan dan Pelaporan Gizi Berbasis Masyarakat)* dan *ASIK (Aplikasi Sehat IndonesiaKu)* hanya dioperasikan oleh tenaga gizi Puskesmas pada akhir bulan untuk kepentingan agregat daerah, bukan dirancang untuk operasional taktis meja-ke-meja kader di hari pelayanan.

Akibatnya, kader posyandu sukarelawan menghadapi beban administratif ganda, risiko salah membaca titik grafik pertumbuhan manual, logistik PMT yang menumpuk hingga kedaluwarsa, serta kesulitan melacak balita yang mangkir (*sweeping*). Oleh karena itu, dibangunlah **SIP-Posyandu Terpadu**, sebuah sistem informasi berbasis web yang mendigitalkan seluruh alur 5 Meja, menghitung antropometri WHO secara otomatis, mengunci transaksi logistik dengan metode FEFO (*First Expired, First Out*), serta menyajikan pelaporan SKDN bulanan instan siap serah ke Puskesmas.

---

## 3. Identifikasi Masalah
Berdasarkan telaah lapangan dan studi evaluasi operasional Posyandu, diidentifikasi 5 permasalahan pokok:
1. **Human Error Pembacaan KMS Manual & Keterlambatan Deteksi Dini Stunting:** Plotting titik manual pada kertas KMS rawan meleset. Akibatnya, kondisi gagal tumbuh (*growth faltering* / $T$) dan kasus kritis **2T (Tidak Naik 2 bulan berturut-turut)** sering terlambat disadari hingga balita mengalami retardasi pertumbuhan linier (*stunted*).
2. **Pengabaian Skrining LILA (*Wasting* Akut):** Pada pencatatan manual, pengukuran Lingkar Lengan Atas (LILA) sering terlewatkan, padahal LILA adalah indikator skrining tercepat untuk mendeteksi gizi buruk akut (*Severe Acute Malnutrition* / SAM).
3. **Pengelolaan Logistik PMT & Vitamin A yang Terisolasi serta Risiko Basi (Kedaluwarsa):** Distribusi PMT sering kali dibagi rata secara subjektif tanpa melihat data medis penimbangan. Selain itu, ketiadaan sistem kontrol kedaluwarsa berbasis batch menyebabkan stok bantuan Puskesmas rusak/kedaluwarsa di gudang simpan.
4. **Beban Rekapitulasi Manual Indikator SKDN untuk Puskesmas:** Kader harus meluangkan waktu berhari-hari setelah hari buka posyandu untuk menghitung manual variabel $S, K, D, N$ beserta rasionya menggunakan kalkulator, yang rentan menghasilkan kekeliruan matematis ($N > D$ atau $D > S$).
5. **Kesulitan Pelacakan Sasaran Kunjungan Rumah (*Sweeping*) & Privasi Orang Tua:** Mengidentifikasi anak yang tidak hadir dari ratusan lembar buku register sangat memakan waktu. Di sisi lain, orang tua sering kali kehilangan buku KMS/KIA fisik dan belum memiliki media transparan untuk melihat grafik tumbuh kembang anak secara mandiri tanpa login yang rumit.

---

## 4. Tujuan dan Manfaat Proyek

### 4.1 Tujuan Proyek
1. Merancang dan mengimplementasikan sistem informasi pelayanan Posyandu berbasis web yang mendigitalkan alur kerja Sistem 5 Meja secara *real-time*.
2. Mengotomasi perhitungan antropometri standar **WHO Child Growth Standards (2006)** dan **Permenkes RI No. 2 Tahun 2020** (Z-Score asimetris $BB/U$, $TB/U$, klasifikasi *stunting*, deteksi Bawah Garis Merah/BGM, dan peringatan kritis **2T**).
3. Membangun modul manajemen logistik gizi cerdas yang merekomendasikan penerima PMT/Vitamin A secara otomatis dan memotong stok menggunakan metode **FEFO (*First Expired, First Out*)** yang dilindungi transaksi *concurrency locking*.
4. Mengembangkan generator pelaporan bulanan SKDN otomatis dengan format rekapitulasi resmi siap cetak (PDF).
5. Mengintegrasikan modul pelacakan sasaran *sweeping* dengan tautan instan WhatsApp (`wa.me`) serta Portal Cek KMS Mandiri bagi orang tua tanpa keharusan mendaftar akun.

### 4.2 Manfaat Proyek
* **Bagi Kader Posyandu:** Menghilangkan beban perhitungan kalkulator manual, mempercepat antrean meja pelayanan, dan memberikan alarm otomatis jika balita wajib dirujuk ke Puskesmas.
* **Bagi Bidan Desa & Puskesmas Pembina:** Memperoleh data status gizi wilayah yang valid dan *real-time*, memudahkan verifikasi kasus gizi buruk/stunting, dan mempermudah sinkronisasi data ke e-PPGBM.
* **Bagi Orang Tua Balita:** Memberikan akses transparan terhadap rekam jejak pertumbuhan, status gizi, dan matriks kelengkapan imunisasi anak melalui perangkat seluler secara aman.
* **Bagi Institusi Akademik:** Menjadi artefak implementasi Rekayasa Perangkat Lunak (RPL) komprehensif yang mengintegrasikan model proses SDLC, analisis basis data normalisasi, pemodelan UML, hingga pengujian fungsional *Black Box*.

---

## 5. Ruang Lingkup Proyek

### 5.1 Batasan Sistem (*In-Scope*)
1. Sistem difokuskan secara khusus pada pelayanan balita rentang usia **$0 - 59\text{ bulan}$** pada Posyandu tingkat dusun/desa binaan Puskesmas.
2. Pengukuran antropometri mencakup Berat Badan ($BB$), Panjang/Tinggi Badan ($PB/TB$), Lingkar Kepala ($LK$), dan Lingkar Lengan Atas ($LILA$), dengan koreksi cara ukur telentang/berdiri sebesar $0,7\text{ cm}$.
3. Logika deteksi meliputi Z-Score asimetris, Kenaikan Berat Badan Minimal (KBM: $N/T/B/O$), deteksi BGM, klasifikasi *Stunting*, dan peringatan **2T (Rujukan Medis Puskesmas)**.
4. Tata kelola logistik mengelola stok masuk dan distribusi keluar untuk paket PMT Pemulihan, Vitamin A Kapsul Biru ($100.000\text{ IU}$), dan Kapsul Merah ($200.000\text{ IU}$) dengan metode FEFO.
5. Rekapitulasi laporan bulanan mengkalkulasi variabel SKDN ($S, K, D, N, T, B, O, BGM$) dan rasio efektivitas program ($K/S, D/S, N/D, N/S$).
6. Portal publik orang tua dapat diakses menggunakan kombinasi **16 digit NIK Anak ATAU Kode Balita Unik** (untuk bayi baru lahir yang NIK-nya belum terbit) ditambah verifikasi **Tanggal Lahir**.

### 5.2 Hal di Luar Ruang Lingkup (*Out-of-Scope*)
1. Sistem tidak mencakup pelayanan Posyandu Lansia dan pemeriksaan antenatal care (ANC) ibu hamil secara mendalam (fokus pada balita dan penanganan stunting).
2. Sistem tidak terhubung langsung melalui *direct live API sync* ke basis data server pusat e-PPGBM Kemenkes karena ketiadaan public gateway API resmi untuk umum.
3. Fitur pengingat WhatsApp memanfaatkan *deep link URI protocol* `wa.me/phone?text=...` melalui browser tanpa berlangganan *WhatsApp Business Cloud API* berbayar.

---

## 6. Kebutuhan Hardware dan Software Pendukung Proyek

### 6.1 Kebutuhan Perangkat Keras (*Hardware Requirements*)
* **Perangkat Pengembang (*Development Environment*):**
  * Processor: AMD Ryzen 5 / Intel Core i5 Generasi ke-10 atau lebih tinggi.
  * Memory (RAM): 16 GB DDR4.
  * Media Penyimpanan: SSD NVMe 512 GB.
* **Perangkat Pengguna (*Client Side*):**
  * Laptop / Komputer Kader di Meja Pendaftaran dan Meja Pelaporan (Processor Dual Core, RAM 4 GB).
  * Smartphone Android / iOS dengan peramban modern (Google Chrome, Safari, Firefox) untuk kader di meja penimbangan serta akses orang tua balita.

### 6.2 Kebutuhan Perangkat Lunak (*Software Requirements*)
* **Sistem Operasi:** Windows 10/11 64-bit / Linux Ubuntu 22.04 LTS.
* **Server & Environment:** Laragon / PHP versi 8.3 (dengan modul `pdo_sqlite`, `pdo_mysql`, `mbstring`, `openssl`).
* **Framework Backend:** **Laravel 11 LTS (v11.57.1)**.
* **Basis Data:** SQLite (Development / Portabel) & MySQL / MariaDB (Production Ready).
* **Frontend & Tampilan:** Blade Templating Engine, Tailwind CSS (via CDN Utility), FontAwesome Icons.
* **Pustaka Visualisasi & Grafik:** `Chart.js` (untuk visualisasi kurva pita warna KMS).
* **Tools Desain & Koding:** Visual Studio Code, Git & GitHub, Draw.io (UML Designer).

---

## 7. Rincian Pekerjaan Proyek (Work Breakdown Structure & Jobdesc Tim)

Struktur tim pengembang proyek terdiri dari 5 peran terkoordinasi:

```
                          ┌──────────────────────────┐
                          │     MANAJER PROYEK       │
                          │ (Project Manager & QA)   │
                          └─────────────┬────────────┘
                                        │
                 ┌──────────────────────┴──────────────────────┐
                 │                                             │
   ┌─────────────┴────────────┐                  ┌─────────────┴────────────┐
   │    SISTEM ANALIS 1       │                  │       PROGRAMMER 1       │
   │ (Kebutuhan & Alur Medis) │                  │    (Backend & Database)  │
   ├──────────────────────────┤                  ├──────────────────────────┤
   │    SISTEM ANALIS 2       │                  │       PROGRAMMER 2       │
   │ (Model DB & UI/UX Design)│                  │   (Frontend & Integrasi) │
   └──────────────────────────┘                  └──────────────────────────┘
```

### Rincian Tanggung Jawab Anggota Tim:

| No | Peran / Jabatan | Alokasi SDM | Rincian Tugas & *Deliverables* Nyata |
| :---: | :--- | :---: | :--- |
| 1 | **Manajer Proyek** (*Project Manager & QA*) | 1 Orang | <ul><li>Menyusun perencanaan lingkup (*scope management*), jadwal kerja (*timeline*), dan Rencana Anggaran Biaya (RAB).</li><li>Mengontrol integrasi antar modul dan memimpin *daily standup*.</li><li>Melakukan pengujian mutu sistem (*Quality Assurance*) menggunakan metode *Black Box Testing*.</li><li>Menyusun laporan akhir makalah dan slide presentasi (PPT) serah terima proyek.</li></ul> |
| 2 | **Sistem Analis 1** (*Medical & Requirement Analyst*) | 1 Orang | <ul><li>Mempelajari regulasi resmi Permenkes No. 2/2020, standar WHO 2006, dan Pedoman Posyandu.</li><li>Menyusun spesifikasi kebutuhan fungsional dan non-fungsional (SRS).</li><li>Merancang pemodelan UML (*Use Case Diagram*, skenario use case, dan *Activity Diagram* 5 Meja).</li><li>Merumuskan formula matematis Z-Score asimetris, KBM, algoritma FEFO, dan logika deteksi rujukan 2T.</li></ul> |
| 3 | **Sistem Analis 2** (*Database Architect & UI/UX Designer*) | 1 Orang | <ul><li>Merancang arsitektur basis data relasional (*Entity Relationship Diagram* / ERD).</li><li>Melakukan normalisasi tabel hingga Third Normal Form (3NF) dan menyusun kamus data.</li><li>Merancang tata letak antarmuka web responsif (*wireframe* & desain UI/UX Alur 5 Meja).</li><li>Menyusun matriks kasus pengujian (*test plan* & *test case*).</li></ul> |
| 4 | **Programmer 1** (*Backend Developer*) | 1 Orang | <ul><li>Inisialisasi Laravel 11 LTS, setup database migration, dan seeder master data.</li><li>Membangun logika bisnis: `AntropometriService.php`, `LogistikService.php`, dan `SkdnService.php`.</li><li>Mengimplementasikan proteksi *concurrency locking* (`lockForUpdate`) pada pemotongan stok FEFO.</li><li>Membangun endpoint API dan logika controller untuk Meja 1 hingga Meja 5.</li></ul> |
| 5 | **Programmer 2** (*Frontend Developer*) | 1 Orang | <ul><li>Mengonversi desain UI ke dalam Blade views dengan utility classes Tailwind CSS responsif.</li><li>Mengintegrasikan kurva pertumbuhan pita warna KMS digital menggunakan library *Chart.js*.</li><li>Membangun Portal Cek KMS Mandiri Orang Tua (pencarian via NIK/Kode Balita + Tanggal Lahir).</li><li>Mengimplementasikan generator tautan pesan pengingat WhatsApp `wa.me` dan tampilan cetak laporan SKDN.</li></ul> |

---

## 8. Jadwal Kegiatan Proyek (Timeline & Gantt Chart)

Proyek ini dilaksanakan selama 4 minggu terhitung sejak pertengahan November 2026 hingga batas akhir serah terima laporan dan presentasi pada **2 Desember 2026**.

### Matriks Jadwal Kegiatan Mingguan (Gantt Chart):

| Kode | Aktivitas Proyek | Penanggung Jawab | Pekan 1 (10-15 Nov) | Pekan 2 (16-21 Nov) | Pekan 3 (22-27 Nov) | Pekan 4 (28 Nov - 2 Des) |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: |
| **A** | **Tahap Inisiasi & Analisis** | | | | | |
| A.1 | Observasi Posyandu & studi literatur Permenkes 2/2020 | Analis 1, PM | [██████] | | | |
| A.2 | Penyusunan dokumen identifikasi masalah & spesifikasi SRS | Analis 1 | [██████] | | | |
| **B** | **Tahap Perancangan Sistem** | | | | | |
| B.1 | Pemodelan UML (Use Case, Activity Diagram 5 Meja) | Analis 1 | | [██████] | | |
| B.2 | Perancangan ERD Database 8 Tabel & Kamus Data | Analis 2 | | [██████] | | |
| B.3 | Desain Wireframe UI/UX Alur 5 Meja & Portal Ortu | Analis 2 | | [██████] | | |
| **C** | **Tahap Konstruksi / Koding** | | | | | |
| C.1 | Setup Laravel 11, Migration 8 Tabel, & Seeder WHO | Prog 1, Prog 2 | | [██████] | | |
| C.2 | Koding Kalkulator Z-Score, Deteksi 2T, & Skrining LILA | Prog 1 | | | [██████] | |
| C.3 | Koding Grafik KMS Chart.js & Antarmuka Meja 1 s.d Meja 5 | Prog 2 | | | [██████] | |
| C.4 | Koding Logistik FEFO (lockForUpdate) & Generator SKDN | Prog 1, Prog 2 | | | [██████] | |
| C.5 | Koding Portal Cek KMS Mandiri Orang Tua & Link wa.me | Prog 2 | | | [██████] | |
| **D** | **Tahap Pengujian & Integrasi** | | | | | |
| D.1 | Black Box Testing seluruh endpoint & validasi rumus medis | PM, Analis 2 | | | | [██████] |
| D.2 | Bug fixing (penanganan kompatibilitas PHP 8.3 Laragon) | Prog 1, PM | | | | [██████] |
| **E** | **Tahap Finalisasi & Serah Terima** | | | | | |
| E.1 | Penyusunan Makalah Lengkap Laporan Tugas Besar RPL | Seluruh Tim | | | | [██████] |
| E.2 | Pembuatan Slide Presentasi (PPT) & Panduan Demo | PM, Analis 1 | | | | [██████] |

---

## 10. Rencana Anggaran Proyek (RAB)

Rencana Anggaran Biaya disusun secara profesional mencerminkan nilai wajar proyek rekayasa perangkat lunak skala layanan kesehatan komunitas:

| No | Komponen Pengeluaran | Kuantitas / Volume | Satuan | Harga Satuan (Rp) | Total Biaya (Rp) |
| :---: | :--- | :---: | :---: | :---: | :---: |
| **A** | **Honorarium Tenaga Ahli (SDM Proyek)** | | | | |
| 1 | Manajer Proyek (*Project Manager & QA*) | 1 Orang | 1 Bulan | 4.500.000 | 4.500.000 |
| 2 | Sistem Analis 1 (*Medical & Requirement Analyst*) | 1 Orang | 1 Bulan | 3.500.000 | 3.500.000 |
| 3 | Sistem Analis 2 (*Database & UI/UX Designer*) | 1 Orang | 1 Bulan | 3.500.000 | 3.500.000 |
| 4 | Programmer 1 (*Backend Developer*) | 1 Orang | 1 Bulan | 4.000.000 | 4.000.000 |
| 5 | Programmer 2 (*Frontend Developer*) | 1 Orang | 1 Bulan | 4.000.000 | 4.000.000 |
| **B** | **Infrastruktur, Server & Perangkat Lunak** | | | | |
| 6 | Cloud VPS Hosting (SSD 50GB, RAM 4GB) | 1 Paket | 1 Tahun | 1.200.000 | 1.200.000 |
| 7 | Registrasi Domain Web Resmi (.id / .org) | 1 Domain | 1 Tahun | 250.000 | 250.000 |
| 8 | Sertifikat SSL Enkripsi (Let's Encrypt) | 1 Paket | 1 Tahun | 0 (Open Source) | 0 |
| **C** | **Operasional Riset, Observasi & Jaringan** | | | | |
| 9 | Transportasi & Observasi Lapangan Posyandu | 4 Sesi | Kegiatan | 200.000 | 800.000 |
| 10 | Konsumsi Rapat Koordinasi Mingguan (5 Orang) | 4 Pekan | Paket | 250.000 | 1.000.000 |
| 11 | Kuota Internet & Komunikasi Tim | 5 Paket | Bulan | 150.000 | 750.000 |
| **D** | **Dokumentasi, Pelatihan & Pelaporan** | | | | |
| 12 | Cetak & Penjilidan Hardcover Makalah Laporan | 3 Bundel | Eksemplar | 100.000 | 300.000 |
| 13 | Pelatihan Pengoperasian bagi Kader Posyandu | 1 Sesi | Paket | 500.000 | 500.000 |
| **E** | **Biaya Tak Terduga (*Contingency 5%*)** | 1 Alokasi | Paket | 1.215.000 | 1.215.000 |
| | **TOTAL KESELURUHAN RENCANA ANGGARAN BIAYA (RAB)** | | | | **Rp 25.515.000** |

*(Terbilang: Dua Puluh Lima Juta Lima Ratus Lima Belas Ribu Rupiah)*

---

## 11. Analisa dan Model Perancangan Sistem

### 11.1 Aktor Pengguna (*User Actors*)
Sistem berinteraksi dengan 3 aktor utama:
1. **Kader Posyandu (Admin Operasional):** Mengoperasikan Meja 1 (Pendaftaran), Meja 2 (Ukur), Meja 3 (KMS), Meja 4 (Gizi), mengelola stok FEFO, memantau *sweeping*, dan mencetak laporan SKDN.
2. **Bidan Desa / Petugas Puskesmas:** Mengoperasikan Meja 5 (Imunisasi), memverifikasi balita dengan status rujukan kritis **2T** dan *stunting*, serta mengawasi rekapitulasi data wilayah.
3. **Orang Tua Balita (Publik Tanpa Akun):** Mengakses portal mandiri untuk melihat grafik KMS dan kelengkapan imunisasi anak bermodalkan **NIK / Kode Balita + Tanggal Lahir**.

### 11.2 Use Case Diagram
```mermaid
flowchart LR
    subgraph Aktor
        K[Kader Posyandu]
        B[Bidan / Nakes]
        O[Orang Tua Balita]
    end

    subgraph "Sistem Informasi Posyandu (SIP-Posyandu)"
        UC1([Kelola Data Induk & Kode Balita])
        UC2([Input Antropometri BB, TB, LK, LILA])
        UC3([Kalkulasi Z-Score, Stunting & Deteksi 2T])
        UC4([Kelola Stok Logistik & Peringatan FEFO])
        UC5([Distribusi PMT/Vit A dengan lockForUpdate])
        UC6([Pencatatan Tindakan Imunisasi Meja 5])
        UC7([Generate Laporan SKDN PDF/Cetak])
        UC8([Otomasi Target Sweeping S \ D])
        UC9([Pembangkitan Pesan wa.me])
        UC10([Cek KMS Mandiri via NIK/Kode Balita])
    end

    K --> UC1
    K --> UC2
    K --> UC3
    K --> UC4
    K --> UC5
    K --> UC7
    K --> UC8
    K --> UC9

    B --> UC3
    B --> UC6
    B --> UC7

    O --> UC10
```

### 11.3 Activity Diagram Alur 5 Meja Posyandu
```mermaid
flowchart TD
    Start([Mulai Hari Buka Posyandu]) --> M1[Meja 1: Registrasi NIK/Kode Balita & Presensi Masuk Himpunan D]
    M1 --> M2[Meja 2: Pengukuran BB, TB/PB, LK, dan LILA]
    M2 --> M3[Meja 3: Sistem Hitung Z-Score Asimetris, Kurva KMS, Deteksi 2T, & Status KBM]
    M3 --> Cek2T{Apakah Balita Mengalami Kasus 2T?}
    Cek2T -- Ya --> Alert[Sistem Tampilkan Peringatan Kritis: Wajib Rujuk ke Puskesmas!]
    Cek2T -- Tidak --> CekPMT
    Alert --> CekPMT{Eligible PMT / Bulan Vitamin A?}
    CekPMT -- Ya --> M4[Meja 4: Sistem Rekomendasikan PMT & Potong Stok Metode FEFO lockForUpdate]
    CekPMT -- Tidak --> M5
    M4 --> M5[Meja 5: Bidan Periksa Matriks Vaksin & Catat Imunisasi]
    M5 --> SelesaiMeja{Ada Balita Berikutnya?}
    SelesaiMeja -- Ya --> M1
    SelesaiMeja -- Tidak --> Tutup[Selesai Pelayanan Hari Ini]
    Tutup --> Sweep[Sistem Generate Daftar Target Sweeping S \ D + Tautan wa.me]
    Sweep --> SKDN[Sistem Rekapitulasi Laporan Bulanan SKDN Siap Cetak PDF]
    SKDN --> End([Selesai])
```

### 11.4 Entity Relationship Diagram (ERD) & Struktur Basis Data
Aplikasi menerapkan rancangan 8 tabel relasional yang dinormalisasi:

```
┌─────────────────┐       ┌─────────────────┐       ┌────────────────────────┐
│      users      │       │     balita      │       │  standar_antropometri  │
├─────────────────┤       ├─────────────────┤       ├────────────────────────┤
│ id (PK)         │       │ id (PK)         │       │ id (PK)                │
│ name            │       │ kode_balita(UQ) │       │ indeks (BB_U/TB_U)     │
│ username (UQ)   │       │ nik_anak (NULL) │       │ jenis_kelamin (L/P)    │
│ password        │       │ nama_anak       │       │ parameter_ukur         │
│ role (kader/bdn)│       │ jenis_kelamin   │       │ sd_min_3 s.d sd_plus_3 │
│ no_hp           │       │ tanggal_lahir   │       └────────────────────────┘
└────────┬────────┘       │ nama_ibu        │
         │                │ no_wa_ortu      │
         │ 1..*           │ alamat_rt_rw    │
         │                │ punya_kms       │
         │                │ status_aktif    │
         │                └────────┬────────┘
         │                         │ 1..*
         │        ┌────────────────┴────────────────┐
         │        ▼                                 ▼
┌────────┴───────────────────┐            ┌────────────────────────┐
│        penimbangan         │            │   riwayat_imunisasi    │
├────────────────────────────┤            ├────────────────────────┤
│ id (PK)                    │            │ id (PK)                │
│ balita_id (FK)             │            │ balita_id (FK)         │
│ periode_bulan (YYYY-MM)    │            │ master_imunisasi_id(FK)│
│ berat_badan_kg             │            │ tanggal_suntik         │
│ tinggi_badan_cm            │            │ nomor_batch_vaksin     │
│ lingkar_kepala_cm          │            │ petugas_id (FK)        │
│ lila_cm                    │            └───────────┬────────────┘
│ status_lila                │                        │ *..1
│ cara_ukur (telentang/brdr) │                        ▼
│ z_score_bb_u, z_score_tb_u │            ┌────────────────────────┐
│ status_stunting            │            │    master_imunisasi    │
│ status_kbm (N/T/B/O)       │            ├────────────────────────┤
│ is_2t (BOOLEAN)            │            │ id (PK)                │
│ is_bgm (BOOLEAN)           │            │ kode_vaksin (UQ)       │
│ jenis_kunjungan            │            │ nama_vaksin            │
│ petugas_id (FK)            │            │ usia_wajib_bulan       │
└────────┬───────────────────┘            └────────────────────────┘
         │ 1
         │
         │ 1..*
┌────────┴───────────────────┐            ┌────────────────────────┐
│      distribusi_gizi       │            │     logistik_gizi      │
├────────────────────────────┤            ├────────────────────────┤
│ id (PK)                    │            │ id (PK)                │
│ penimbangan_id (FK)        │            │ nama_item              │
│ balita_id (FK)             │            │ kategori (PMT/Vit A)   │
│ logistik_id (FK) ──────────┼───────────►│ nomor_batch            │
│ jumlah_diberikan           │ *..1       │ stok_awal, stok_sisa   │
│ tanggal_distribusi         │            │ satuan                 │
│ alasan_pemberian           │            │ tanggal_kedaluwarsa    │
└────────────────────────────┘            └────────────────────────┘
```

---

## 12. Implementasi Sistem

### 12.1 Arsitektur Perangkat Lunak & Teknologi Terpasang
Sistem dibangun mengadopsi pola arsitektur **Model-View-Controller (MVC)** pada **Laravel 11 LTS**:
* **Backend:** PHP 8.3/8.4 dengan Eloquent ORM untuk pemetaan basis data relasional.
* **Frontend:** Blade Views dipadukan dengan Tailwind CSS Utility, didesain *mobile-responsive* agar kader dapat menginput data langsung dari smartphone di meja posyandu.
* **Library Grafik:** `Chart.js` untuk memetakan titik koordinat balita pada kurva standar WHO secara *client-side*.

### 12.2 Cuplikan Kode Algoritma Kunci yang Diimplementasikan

#### A. Mesin Hitung Z-Score Asimetris & Koreksi Posisi Ukur (`AntropometriService.php`):
```php
// 1. Koreksi Cara Ukur Standar Permenkes 2/2020
$tbKoreksi = $tinggiBadanCm;
if ($usiaBulan < 24 && $caraUkur === 'berdiri') {
    $tbKoreksi -= 0.7; // Dikurangi 0.7 cm jika anak < 2 th diukur berdiri
} elseif ($usiaBulan >= 24 && $caraUkur === 'telentang') {
    $tbKoreksi += 0.7; // Ditambah 0.7 cm jika anak >= 2 th diukur telentang
}

// 2. Formula Asimetris Z-Score
private function hitungZScore($indeks, $jk, $parameterUkur, $nilaiRiil) {
    $ref = StandarAntropometri::where('indeks', $indeks)
        ->where('jenis_kelamin', $jk)
        ->orderByRaw("ABS(parameter_ukur - ?)", [$parameterUkur])
        ->first();

    $median = (float) $ref->median;
    if ($nilaiRiil >= $median) {
        $deviasi = (float) ($ref->sd_plus_1 - $median);
        return round(($nilaiRiil - $median) / $deviasi, 2);
    } else {
        $deviasi = (float) ($median - $ref->sd_min_1);
        return round(($nilaiRiil - $median) / $deviasi, 2);
    }
}
```

#### B. Logika Deteksi Kritis "2T" (Rujukan Puskesmas):
```php
$statusKbm = ($deltaBb >= $kbmMinimal) ? 'N' : 'T';

// CEK ATURAN 2T: Jika bulan lalu sudah 'T' dan bulan ini kembali 'T'
if ($statusKbm === 'T' && $penimbanganTerakhir->status_kbm === 'T') {
    $is2t = true; // Picu alarm merah rujukan Puskesmas!
}
```

#### C. Distribusi FEFO Terproteksi Concurrency Locking (`LogistikService.php`):
```php
return DB::transaction(function () use ($penimbanganId, $balitaId, $kategori, $alasan) {
    // Penguncian tingkat baris (lockForUpdate) mencegah race condition
    $batch = LogistikGizi::where('kategori', $kategori)
        ->where('stok_sisa', '>', 0)
        ->where('tanggal_kedaluwarsa', '>', now())
        ->orderBy('tanggal_kedaluwarsa', 'asc')
        ->lockForUpdate()
        ->first();

    if (!$batch || $batch->stok_sisa <= 0) {
        return ['success' => false, 'message' => 'Stok kosong atau kedaluwarsa!'];
    }

    $batch->decrement('stok_sisa', 1);
    // Catat ke tabel distribusi_gizi...
});
```

### 12.3 Hasil Pengujian Sistem (*Black Box Testing*)
Pengujian fungsional dilakukan pada lingkungan pengujian riil (Laragon PHP 8.3 & SQLite/MySQL) mencakup seluruh skenario operasional:

| ID Uji | Fitur / Skenario Pengujian | Masukan (*Input*) | Hasil yang Diharapkan | Hasil Pengujian Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| **TC-01** | Pendaftaran Bayi Baru Lahir Tanpa NIK | Form Meja 1: `nik_anak = NULL`, `nama = Bayi X` | Sistem otomatis membentuk `kode_balita` (misal: `BLT-2026-0006`) | Balita tersimpan dengan kode unik | **VALID** |
| **TC-02** | Validasi Batas Angka (*Hard Limit*) | Input BB = `85` kg (salah ketik kader) | Sistem menolak input (validasi rentang $1,5 - 35$ kg) | Form menampilkan pesan error validasi | **VALID** |
| **TC-03** | Kalkulasi Z-Score TB/U & Stunting | Usia: 10 bln, TB: 67.8 cm ($Z < -2\text{ SD}$) | Muncul status "Pendek" & badge kuning risiko stunting | $Z = -2.40$, status terdeteksi "Pendek" | **VALID** |
| **TC-04** | Skrining LILA Balita Meja 2 | Usia: 10 bln, LILA: `11.2` cm ($< 11,5\text{ cm}$) | Status LILA otomatis "Merah (Gizi Buruk)" | Status LILA Merah tampil pada tabel | **VALID** |
| **TC-05** | Deteksi Kasus Kritis 2T | Balita bulan lalu 'T', bulan ini naik $< \text{KBM}$ | Sistem menetapkan `is_2t = true` & alarm rujukan merah | Muncul banner berkedip "KASUS 2T: RUJUK!" | **VALID** |
| **TC-06** | Distribusi Logistik Metode FEFO | Salurkan PMT pada balita terindikasi 2T | Sistem memotong stok dari batch dengan ED terdekat | Batch A (ED: Des 2026) terpotong lebih dulu | **VALID** |
| **TC-07** | Target Sweeping Otomatis ($S \setminus D$) | Balita aktif belum ditimbang pada bulan berjalan | Balita otomatis masuk tabel sasaran sweeping | Zahra Humaira tampil di daftar sweeping | **VALID** |
| **TC-08** | Pembangkitan Tautan WhatsApp | Klik tombol "WhatsApp" pada daftar sweeping | Terbuka URL `wa.me/62...` berisi draf pesan personal | Tab browser WhatsApp terbuka dengan teks | **VALID** |
| **TC-09** | Rekapitulasi Laporan SKDN | Generate laporan bulan berjalan | Terhitung otomatis nilai $S, K, D, N$ dan rasio capaian | Data SKDN akurat & siap cetak PDF | **VALID** |
| **TC-10** | Portal Cek KMS Mandiri Orang Tua | Input Kode `BLT-2026-0003` + Tgl Lahir `2026-01-20` | Data grafik KMS, status 2T, & imunisasi tampil publik | Halaman KMS terbuka tanpa login akun | **VALID** |

---

## 13. Kesimpulan dan Saran

### 13.1 Kesimpulan
1. Proyek Rekayasa Perangkat Lunak **SIP-Posyandu Terpadu** berhasil dirancang dan diimplementasikan secara utuh untuk mendigitalkan alur operasional Sistem 5 Meja Posyandu secara *real-time*.
2. Penerapan algoritma antropometri standar WHO dan Permenkes RI No. 2/2020 berhasil mengeliminasi kesalahan baca grafik manual, mempercepat penentuan status gizi, serta menghadirkan sistem deteksi dini kegawatan medis melalui peringatan **2T (Tidak Naik 2 Kali Berturut-turut)** dan skrining **LILA**.
3. Modul manajemen logistik gizi berbasis algoritma **FEFO (*First Expired, First Out*)** yang diamankan dengan *database transaction* dan *concurrency locking* (`lockForUpdate`) terbukti efektif mencegah kerugian akibat komoditas kedaluwarsa serta menghilangkan risiko stok minus saat hari pelayanan ramai.
4. Fitur pelaporan SKDN otomatis terbukti memangkas waktu kerja administratif kader dari berhari-hari menjadi hitungan detik siap cetak resmi ke Puskesmas, sementara Portal Cek KMS Mandiri memberikan transparansi pemantauan gizi kepada orang tua tanpa kendala buku fisik hilang.

### 13.2 Saran Pengembangan Selanjutnya
1. **Penyediaan Ekspor Format Template Impor e-PPGBM:** Pada pengembangan versi berikutnya, disarankan menambahkan modul *Export CSV Standar e-PPGBM/SIGIZI Terpadu* agar petugas gizi Puskesmas dapat langsung mengimpor data ke aplikasi kementerian tanpa entri ganda.
2. **Penerapan Arsitektur Progressive Web Apps (PWA) Offline-First:** Mengingat kondisi jaringan internet di balai dusun terpencil sering mengalami *blankspot*, penambahan *service worker caching* dan sinkronisasi data latar belakang (*background sync*) akan semakin menyempurnakan keandalan sistem saat luring.

---
*Makalah ini disusun sebagai laporan resmi Proyek Rekayasa Perangkat Lunak untuk dikumpulkan bersama berkas presentasi (PPT) pada tanggal 2 Desember 2026.*
