# MAKALAH PROYEK REKAYASA PERANGKAT LUNAK

## SISTEM INFORMASI PELAYANAN POSYANDU UNTUK PEMANTAUAN TUMBUH KEMBANG BALITA SERTA MANAJEMEN LOGISTIK GIZI DAN PELAPORAN SKDN OTOMATIS (SIP-POSYANDU)

---

### Disusun Oleh Tim Pengembang Proyek:
* **Manajer Proyek (Project Manager):** 1 Orang
* **Sistem Analis / Desain Sistem (System Analyst & Designer):** 2 Orang
* **Pengembang Perangkat Lunak (Programmer):** 2 Orang

---

## DAFTAR ISI
1. [Judul Proyek Perangkat Lunak](#1-judul-proyek-perangkat-lunak)
2. [Latar Belakang](#2-latar-belakang)
3. [Identifikasi Masalah](#3-identifikasi-masalah)
4. [Tujuan dan Manfaat Proyek](#4-tujuan-dan-manfaat-proyek)
5. [Ruang Lingkup Proyek](#5-ruang-lingkup-proyek)
6. [Kebutuhan Hardware dan Software Pendukung Proyek](#6-kebutuhan-hardware-dan-software-pendukung-proyek)
7. [Rincian Pekerjaan Proyek (Work Breakdown Structure & Jobdesc)](#7-rincian-pekerjaan-proyek)
8. [Jadwal Kegiatan Proyek (Project Timeline & Gantt Chart)](#8-jadwal-kegiatan-proyek)
9. [Rencana Anggaran Proyek (RAB)](#9-rencana-anggaran-proyek)
10. [Analisa dan Model Perancangan Sistem](#10-analisa-dan-model-perancangan-sistem)
11. [Implementasi Sistem](#11-implementasi-sistem)
12. [Kesimpulan dan Saran](#12-kesimpulan-dan-saran)

---

## 1. Judul Proyek Perangkat Lunak
**"Sistem Informasi Pelayanan Posyandu untuk Pemantauan Tumbuh Kembang Balita serta Manajemen Logistik Gizi dan Pelaporan SKDN Otomatis (SIP-Posyandu Terpadu)"**

---

## 2. Latar Belakang
Pos Pelayanan Terpadu (Posyandu) merupakan salah satu bentuk Upaya Kesehatan Bersumberdaya Masyarakat (UKBM) yang dikelola dan diselenggarakan dari, oleh, untuk, dan bersama masyarakat dalam penyelenggaraan pembangunan kesehatan, guna memberdayakan masyarakat dan memberikan kemudahan kepada masyarakat dalam memperoleh pelayanan kesehatan dasar, utamanya percepatan penurunan angka kematian ibu dan bayi serta penanganan *stunting*.

Berdasarkan *Peraturan Presiden Republik Indonesia Nomor 72 Tahun 2021 tentang Percepatan Penurunan Stunting*, pemerintah menargetkan penurunan prevalensi stunting nasional secara signifikan. Posyandu memegang peranan krusial pada garis depan melalui kegiatan pemantauan tumbuh kembang bulanan (*Hari Buka Posyandu*) yang menerapkan mekanisme kerja **Sistem 5 Meja**: Meja 1 (Pendaftaran), Meja 2 (Penimbangan & Pengukuran), Meja 3 (Pencatatan), Meja 4 (Penyuluhan & Pelayanan Gizi), dan Meja 5 (Pelayanan Kesehatan & Imunisasi).

Namun, pada realitas operasional di tingkat Posyandu desa/kelurahan, sebagian besar administrasi pelayanan masih mengandalkan sistem konvensional berbasis **7 buku register kertas** dan Kartu Menuju Sehat (KMS) fisik. Meskipun Kementerian Kesehatan telah mengembangkan sistem pelaporan digital di tingkat pusat seperti *e-PPGBM* (Elektronik Pencatatan dan Pelaporan Gizi Berbasis Masyarakat) dan *ASIK* (Aplikasi Sehat IndonesiaKu), aplikasi tersebut umumnya hanya diakses oleh tenaga kesehatan di tingkat Puskesmas pada akhir periode pelaporan bulanan, bukan dirancang untuk operasional taktis meja-ke-meja oleh kader sukarelawan di hari pelayanan.

Kondisi tersebut menyebabkan kesenjangan operasional: kader terbebani dengan pencatatan ganda, risiko kesalahan pembacaan grafik pertumbuhan manual, penumpukan stok makanan tambahan (PMT) yang kedaluwarsa akibat tidak adanya tata kelola inventaris, serta keterlambatan pelaporan SKDN bulanan kepada pihak Puskesmas. Oleh sebab itu, diperlukan sebuah proyek rekayasa perangkat lunak berupa sistem informasi terintegrasi yang mampu mendigitalkan alur 5 Meja, menghitung indikator antropometri dan SKDN secara otomatis, mengelola logistik berbasis FEFO (*First Expired, First Out*), serta menyediakan portal pemantauan mandiri bagi orang tua balita.

---

## 3. Identifikasi Masalah
Berdasarkan analisis situasi di lapangan, diidentifikasi beberapa permasalahan utama:
1. **Tingginya Risiko Human Error pada Pembacaan KMS Manual:** Pengisian titik koordinat manual pada lembaran kertas KMS rawan bergeser atau keliru, sehingga *growth faltering* (gagal tumbuh) terlambat terdeteksi sebelum balita jatuh pada kondisi *stunting* kronis.
2. **Pengelolaan Logistik Gizi yang Terisolasi:** Distribusi Pemberian Makanan Tambahan (PMT) pemulihan dan Vitamin A sering tidak tepat sasaran karena tidak terhubung langsung dengan riwayat status gizi penimbangan. Selain itu, ketiadaan sistem kontrol kedaluwarsa menyebabkan kerugian akibat stok rusak/kedaluwarsa di tempat penyimpanan.
3. **Beban Administratif Perhitungan Laporan SKDN:** Kader Posyandu harus meluangkan waktu berhari-hari setelah hari buka pelayanan untuk merekapitulasi indikator $S, K, D, N$ secara manual dengan kalkulator, yang rentan menghasilkan inkonsistensi matematis ($N > D$ atau $D > S$).
4. **Ketidakefisienan Pelacakan Sasaran Kunjungan Rumah (*Sweeping*):** Sulitnya mengidentifikasi balita yang tidak hadir dari tumpukan ratusan lembar buku register menyebabkan kegiatan kunjungan rumah (*sweeping*) sering terlambat atau tidak tepat sasaran.
5. **Keterbatasan Akses Informasi bagi Orang Tua:** Buku KIA/KMS fisik yang sering tertinggal, rusak, atau hilang membuat orang tua balita kehilangan rekam jejak tumbuh kembang dan riwayat imunisasi anaknya.

---

## 4. Tujuan dan Manfaat Proyek

### 4.1 Tujuan Proyek
1. Merancang dan membangun aplikasi web Sistem Informasi Pelayanan Posyandu yang mengadopsi alur operasional Sistem 5 Meja secara *real-time*.
2. Mengimplementasikan algoritma standar baku *WHO Child Growth Standards (2006)* dan *Permenkes No. 2 Tahun 2020* untuk otomasi kalkulasi $Z$-score antropometri serta peringatan dini *stunting* dan BGM (*Bawah Garis Merah*).
3. Mengembangkan modul manajemen logistik gizi (PMT dan Vitamin A) dengan mekanisme seleksi penerima otomatis berbasis status gizi serta pengendalian stok metode FEFO (*First Expired, First Out*).
4. Menyediakan fitur rekapitulasi pelaporan SKDN otomatis dengan fungsi ekspor ke format PDF dan Excel (.xlsx) siap serah ke Puskesmas.
5. Mengembangkan modul pelacakan *sweeping* otomatis, matriks pemantauan imunisasi dasar dengan tautan pengingat `wa.me`, serta portal cek KMS mandiri bagi orang tua balita berbasis verifikasi NIK dan tanggal lahir tanpa keharusan membuat akun.

### 4.2 Manfaat Proyek
* **Bagi Kader Posyandu:** Mengurangi beban administrasi pencatatan manual, menghilangkan kebutuhan menghitung manual indikator SKDN, dan mempermudah pendataan balita yang mangkir untuk kunjungan rumah.
* **Bagi Bidan Desa & Puskesmas:** Memperoleh data status gizi wilayah yang akurat dan *real-time*, memudahkan validasi kasus gizi buruk/stunting, serta mempercepat konsolidasi laporan bulanan.
* **Bagi Orang Tua Balita:** Memudahkan pemantauan grafik tumbuh kembang anak secara transparan kapan saja dan di mana saja melalui perangkat seluler tanpa khawatir buku fisik hilang.
* **Bagi Peneliti & Tim Pengembang:** Mengaplikasikan metodologi rekayasa perangkat lunak secara utuh mulai dari inisiasi, perancangan arsitektur, implementasi basis data, hingga pengujian sistem.

---

## 5. Ruang Lingkup Proyek

### 5.1 Batasan Sistem (*In-Scope*)
1. Sistem mencakup operasional Sistem 5 Meja Posyandu: Pendaftaran, Pengukuran/Penimbangan, KMS Digital & Analisis Gizi, Distribusi Logistik Gizi, dan Pencatatan Imunisasi.
2. Penilaian status gizi mengacu pada tiga indeks antropometri Kemenkes RI: $BB/U$ (Berat Badan menurut Umur), $TB/U$ (Tinggi/Panjang Badan menurut Umur), dan $BB/TB$ (Berat Badan menurut Tinggi Badan) beserta logika Kenaikan Berat Badan Minimal (KBM).
3. Pengelolaan logistik dibatasi pada PMT balita serta Vitamin A Kapsul Biru ($100.000\text{ IU}$) dan Merah ($200.000\text{ IU}$).
4. Modul pelaporan mengkalkulasi agregasi bulanan $S, K, D, N, T, O, B, BGM$ beserta rasio kinerja program ($K/S, D/S, N/D, N/S$).
5. Aksesibilitas terbagi menjadi tiga tingkatan pengguna: Kader Posyandu (Admin Operasional), Bidan Desa/Puskesmas (Verifikator & Nakes), dan Orang Tua Balita (Publik / Tanpa Akun).

### 5.2 Hal di Luar Ruang Lingkup (*Out-of-Scope*)
1. Sistem tidak mencakup pelayanan kesehatan lansia (*Posyandu Lansia*) dan ibu hamil risiko tinggi secara mendalam (fokus pada balita usia $0\text{--}59\text{ bulan}$).
2. Pengiriman pesan WhatsApp menggunakan tautan langsung *deep link* `wa.me`, bukan menggunakan *WhatsApp Business Cloud API* berbayar pihak ketiga.
3. Sistem tidak terintegrasi secara *direct live database sync* ke server pusat *e-PPGBM* Kemenkes karena keterbatasan *endpoint public API* resmi dari kementerian.

---

## 6. Kebutuhan Hardware dan Software Pendukung Proyek

### 6.1 Kebutuhan Perangkat Keras (*Hardware Requirements*)
* **Lingkungan Pengembangan (Development Server & Workstation):**
  * Processor: Intel Core i5 / AMD Ryzen 5 generasi setara atau lebih tinggi.
  * Memory (RAM): Minimal 8 GB (Direkomendasikan 16 GB).
  * Storage: SSD minimal 256 GB.
  * Koneksi Jaringan: Akses Internet untuk package manager (Composer, NPM) dan Git repository.
* **Lingkungan Pengguna Akhir (Client Side):**
  * Laptop/PC untuk Meja Pendaftaran dan Pelaporan (Processor dual core, RAM 4 GB).
  * Smartphone/Tablet Android/iOS dengan browser modern (Google Chrome, Safari, Mozilla Firefox) untuk kader di meja penimbangan serta akses orang tua balita.

### 6.2 Kebutuhan Perangkat Lunak (*Software Requirements*)
* **Sistem Operasi:** Windows 10/11 / Linux Ubuntu 22.04 LTS / macOS.
* **Web Server & Environment:** Laragon / XAMPP (Apache 2.4, PHP versi 8.2 ke atas).
* **Database Management System (DBMS):** MySQL versi 8.0 atau MariaDB 10.4+.
* **Bahasa Pemrograman & Framework:**
  * Backend: PHP 8.2+ dengan Framework **Laravel 11**.
  * Frontend: Blade Templating Engine, Tailwind CSS, JavaScript (ES6+).
* **Pustaka Pendukung (*Libraries*):**
  * `Chart.js` / `ApexCharts`: Visualisasi kurva pertumbuhan pita warna KMS.
  * `Barryvdh/laravel-dompdf`: Ekspor dokumen laporan SKDN ke format PDF.
  * `Maatwebsite/excel`: Ekspor rekapitulasi data ke format Microsoft Excel (.xlsx).
* **Tools Pengembangan & Desain:**
  * IDE: Visual Studio Code.
  * Database Client: DBeaver / HeidiSQL / phpMyAdmin.
  * Modeling Tools: Draw.io / PlantUML (Use Case, Activity, Class Diagram, ERD).
  * Version Control: Git dan GitHub.

---

## 7. Rincian Pekerjaan Proyek (Work Breakdown Structure & Jobdesc)

Struktur tim pengembang proyek terdiri dari 5 orang dengan pembagian peran kerja yang jelas:

```
                          ┌──────────────────────────┐
                          │     MANAJER PROYEK       │
                          │   (Project Manager - 1)  │
                          └─────────────┬────────────┘
                                        │
                 ┌──────────────────────┴──────────────────────┐
                 │                                             │
   ┌─────────────┴────────────┐                  ┌─────────────┴────────────┐
   │    SISTEM ANALIS 1       │                  │       PROGRAMMER 1       │
   │ (Kebutuhan & Alur Kerja) │                  │    (Backend & Database)  │
   ├──────────────────────────┤                  ├──────────────────────────┤
   │    SISTEM ANALIS 2       │                  │       PROGRAMMER 2       │
   │ (Model DB & UI/UX Design)│                  │   (Frontend & Integrasi) │
   └──────────────────────────┘                  └──────────────────────────┘
```

### Rincian Tanggung Jawab Anggota Tim:

| No | Peran / Jabatan | Alokasi SDM | Tanggung Jawab & Rincian Tugas |
| :---: | :--- | :---: | :--- |
| 1 | **Manajer Proyek** (*Project Manager*) | 1 Orang | <ul><li>Memimpin perencanaan proyek, menetapkan sasaran, dan mengontrol ruang lingkup.</li><li>Menyusun alokasi anggaran proyek dan jadwal kerja tim (*timeline*).</li><li>Melakukan koordinasi harian (*daily standup*) dan mitigasi risiko keterlambatan.</li><li>Menyusun dokumen laporan akhir, presentasi (PPT), dan memimpin serah terima sistem.</li></ul> |
| 2 | **Sistem Analis 1** (*Requirement Analyst*) | 1 Orang | <ul><li>Melakukan studi literatur regulasi (*Permenkes 2/2020*, standar WHO, juknis Posyandu).</li><li>Menyusun spesifikasi kebutuhan fungsional dan non-fungsional (SRS).</li><li>Merancang diagram UML: *Use Case Diagram*, skenario use case, dan *Activity Diagram* alur 5 Meja.</li><li>Menyusun formula matematis kalkulator Z-score, aturan KBM, dan logika SKDN.</li></ul> |
| 3 | **Sistem Analis 2** (*Data & UI/UX Designer*) | 1 Orang | <ul><li>Merancang arsitektur basis data relasional (*Entity Relationship Diagram / ERD* & kamus data).</li><li>Merancang skema normalisasi tabel (1NF hingga 3NF).</li><li>Merancang *wireframe*, purwarupa (*mockup* UI/UX) untuk antarmuka web responsif dan mobile-friendly.</li><li>Menyusun skenario pengujian fungsional sistem (*Test Plan & Test Case*).</li></ul> |
| 4 | **Programmer 1** (*Backend Developer*) | 1 Orang | <ul><li>Melakukan inisialisasi framework Laravel, konfigurasi database, dan pembuatan skrip *migration*.</li><li>Mengimplementasikan logika *seeder* tabel referensi standar antropometri WHO dan imunisasi.</li><li>Mengembangkan logika kalkulasi *business logic*: mesin hitung Z-score, status KBM ($N/T/B/O$), dan algoritma FEFO.</li><li>Membangun modul generator laporan SKDN dan mekanisme ekspor dokumen PDF/Excel.</li></ul> |
| 5 | **Programmer 2** (*Frontend Developer*) | 1 Orang | <ul><li>Membangun antarmuka pengguna berbasis Tailwind CSS yang responsif untuk desktop dan mobile.</li><li>Mengintegrasikan grafik interaktif KMS menggunakan *Chart.js*.</li><li>Mengembangkan modul interaksi Meja 1 hingga Meja 5 serta portal mandiri orang tua.</li><li>Mengimplementasikan generator tautan pesan WhatsApp `wa.me` dan melakukan pengujian *Black Box*.</li></ul> |

---

## 8. Jadwal Kegiatan Proyek (Project Timeline & Gantt Chart)

Proyek ini dilaksanakan selama 4 minggu terhitung sejak pertengahan November 2026 sampai dengan tenggat serah terima laporan dan presentasi pada **2 Desember 2026**.

### Matriks Jadwal Kegiatan Mingguan:

| Kode | Tahapan / Kegiatan Proyek | Penanggung Jawab | Minggu 1 (10-15 Nov) | Minggu 2 (16-21 Nov) | Minggu 3 (22-27 Nov) | Minggu 4 (28 Nov - 2 Des) |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: |
| **A** | **Tahap Inisiasi & Analisis** | | | | | |
| A.1 | Studi regulasi (Permenkes & WHO) dan observasi Posyandu | Analis 1, PM | [██████] | | | |
| A.2 | Penyusunan dokumen identifikasi masalah & spesifikasi SRS | Analis 1 | [██████] | | | |
| **B** | **Tahap Perancangan Sistem** | | | | | |
| B.1 | Pemodelan UML (Use Case, Activity Diagram) | Analis 1 | | [██████] | | |
| B.2 | Perancangan Database (ERD, Relasi Tabel, Data Dictionary) | Analis 2 | | [██████] | | |
| B.3 | Desain Wireframe & Mockup UI/UX Alur 5 Meja | Analis 2 | | [██████] | | |
| **C** | **Tahap Konstruksi / Pemrograman** | | | | | |
| C.1 | Setup Laravel, Migration, Seeder Antropometri & Auth | Prog 1, Prog 2 | | [██████] | | |
| C.2 | Modul Meja 1, Meja 2, dan Mesin Kalkulator Z-Score KMS | Prog 1, Prog 2 | | | [██████] | |
| C.3 | Modul Logistik FEFO & Seleksi Otomatis PMT/Vit A | Prog 1 | | | [██████] | |
| C.4 | Modul Laporan SKDN, Matriks Imunisasi, & Portal Orang Tua | Prog 1, Prog 2 | | | [██████] | |
| **D** | **Tahap Pengujian & Deployment** | | | | | |
| D.1 | Pengujian Black Box & Validasi Rumus Medis | Analis 2, Prog 1 | | | | [██████] |
| D.2 | Deployment ke Local Server (Laragon) / Cloud Demo | Prog 2, PM | | | | [██████] |
| **E** | **Tahap Penutupan & Laporan** | | | | | |
| E.1 | Penyusunan Laporan Lengkap Makalah RPL | Tim Lengkap | | | | [██████] |
| E.2 | Pembuatan Slide Presentasi (PPT) & Demo Sistem | PM, Analis 1 | | | | [██████] |

---

## 9. Rencana Anggaran Proyek (RAB)

Estimasi Rencana Anggaran Biaya dirancang secara profesional untuk proyek rekayasa perangkat lunak skala layanan kesehatan tingkat komunitas dengan durasi 1 bulan:

### Tabel Rincian Anggaran:

| No | Komponen Pengeluaran | Kuantitas / Volume | Satuan | Harga Satuan (Rp) | Total Biaya (Rp) |
| :---: | :--- | :---: | :---: | :---: | :---: |
| **A** | **Honorarium Tenaga Ahli (SDM Proyek)** | | | | |
| 1 | Manajer Proyek (*Project Manager*) | 1 Orang | 1 Bulan | 4.500.000 | 4.500.000 |
| 2 | Sistem Analis 1 (*Business & Medical Rule*) | 1 Orang | 1 Bulan | 3.500.000 | 3.500.000 |
| 3 | Sistem Analis 2 (*Database & UI/UX Designer*) | 1 Orang | 1 Bulan | 3.500.000 | 3.500.000 |
| 4 | Programmer 1 (*Backend & Logic Developer*) | 1 Orang | 1 Bulan | 4.000.000 | 4.000.000 |
| 5 | Programmer 2 (*Frontend & Integration*) | 1 Orang | 1 Bulan | 4.000.000 | 4.000.000 |
| **B** | **Infrastruktur, Perangkat Lunak & Hosting** | | | | |
| 6 | Cloud VPS Hosting (SSD 50GB, RAM 4GB) | 1 Paket | 1 Tahun | 1.200.000 | 1.200.000 |
| 7 | Registrasi Domain Web (.id / .org) | 1 Domain | 1 Tahun | 250.000 | 250.000 |
| 8 | Sertifikat SSL / Enkripsi Keamanan Data | 1 Paket | 1 Tahun | 0 (Let's Encrypt) | 0 |
| **C** | **Operasional, Riset Lapangan & Konsumsi** | | | | |
| 9 | Transportasi & Observasi ke Posyandu Binaan | 4 Sesi | Kegiatan | 200.000 | 800.000 |
| 10 | Konsumsi Rapat Koordinasi Mingguan (5 Orang) | 4 Pekan | Paket | 250.000 | 1.000.000 |
| 11 | Kuota Data Internet Tim Pengembang | 5 Paket | Bulan | 150.000 | 750.000 |
| **D** | **Dokumentasi, Pelatihan & Pelaporan** | | | | |
| 12 | Pencetakan & Penjilidan Makalah/Laporan Akhir | 3 Bundel | Eksemplar | 100.000 | 300.000 |
| 13 | Biaya Pelatihan Operasional Kader (User Training) | 1 Sesi | Paket | 500.000 | 500.000 |
| **E** | **Biaya Tak Terduga (Contingency 5%)** | 1 Alokasi | Paket | 1.215.000 | 1.215.000 |
| | **TOTAL KESELURUHAN RENCANA ANGGARAN BIAYA (RAB)** | | | | **Rp 25.515.000** |

*(Terbilang: Dua Puluh Lima Juta Lima Ratus Lima Belas Ribu Rupiah)*

---

## 10. Analisa dan Model Perancangan Sistem

### 10.1 Aktor Pengguna (*User Actors*)
Sistem berinteraksi dengan tiga kategori aktor:
1. **Kader Posyandu:** Mengoperasikan Meja 1, Meja 2, Meja 3, Meja 4, mencatat stok logistik masuk/keluar, memantau *sweeping*, mengirim pengingat WA, dan mengunduh laporan bulanan SKDN.
2. **Bidan Desa / Tenaga Kesehatan Puskesmas:** Mengoperasikan Meja 5 (imunisasi), memvalidasi kasus balita berisiko stunting/gizi buruk, dan memonitor data agregat wilayah.
3. **Orang Tua Balita:** Mengakses portal publik untuk melihat riwayat pertumbuhan anak dan jadwal posyandu secara mandiri.

### 10.2 Use Case Diagram
```mermaid
flowchart LR
    subgraph Aktor
        K[Kader Posyandu]
        B[Bidan / Nakes]
        O[Orang Tua Balita]
    end

    subgraph "Sistem Informasi Posyandu (SIP)"
        UC1([Kelola Data Induk Balita])
        UC2([Input Penimbangan & Ukur Antropometri])
        UC3([Lihat KMS Digital & Status Stunting])
        UC4([Kelola Stok Logistik PMT & Vit A])
        UC5([Distribusi Logistik Gizi FEFO])
        UC6([Catat Riwayat Imunisasi Meja 5])
        UC7([Generate Laporan SKDN PDF/Excel])
        UC8([Lihat Target Sweeping S - D])
        UC9([Kirim Notifikasi Pengingat wa.me])
        UC10([Cek KMS Mandiri via NIK & Tgl Lahir])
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

### 10.3 Activity Diagram Alur Pelayanan 5 Meja
```mermaid
flowchart TD
    A([Mulai Pelayanan]) --> B[Meja 1: Verifikasi NIK & Kehadiran Balita]
    B --> C[Meja 2: Pengukuran BB, TB/PB, LK & Posisi Ukur]
    C --> D[Meja 3: Sistem Hitung Z-Score, Kurva KMS, dan Status KBM]
    D --> E{Apakah Butuh PMT / Jadwal Vitamin A?}
    E -- Ya --> F[Meja 4: Sistem Filter Penerima & Potong Stok FEFO]
    E -- Tidak --> G[Meja 5: Bidan Periksa Jadwal Imunisasi]
    F --> G
    G --> H[Catat Tindakan Vaksinasi & Nomor Batch]
    H --> I{Apakah Pelayanan Hari Ini Selesai?}
    I -- Belum --> B
    I -- Ya --> J[Sistem Bentuk Daftar Target Sweeping S - D]
    J --> K[Sistem Kalkulasi Laporan Bulanan SKDN]
    K --> L([Ekspor Laporan PDF/Excel Siap Kirim])
```

### 10.4 Entity Relationship Diagram (ERD) & Struktur Tabel Basis Data
Basis data dinormalisasi menjadi 8 tabel relasional yang saling terhubung:

1. **`users`:** Menyimpan akun kader dan nakes (`id`, `nama_lengkap`, `username`, `password_hash`, `role`, `no_hp`).
2. **`balita`:** Menyimpan data induk balita (`id`, `nik_anak`, `nama_anak`, `jenis_kelamin`, `tanggal_lahir`, `berat_lahir_kg`, `panjang_lahir_cm`, `nama_ibu`, `no_wa_ortu`, `alamat_rt_rw`, `punya_kms`, `status_aktif`).
3. **`standar_antropometri`:** Master baku WHO/Permenkes 2/2020 (`id`, `indeks`, `jenis_kelamin`, `parameter_ukur`, `sd_min_3` s.d. `sd_plus_3`).
4. **`penimbangan`:** Transaksi bulanan penimbangan (`id`, `balita_id`, `periode_bulan`, `tanggal_ukur`, `usia_bulan`, `berat_badan_kg`, `tinggi_badan_cm`, `lingkar_kepala_cm`, `cara_ukur`, `z_score_bb_u`, `z_score_tb_u`, `z_score_bb_tb`, `status_stunting`, `status_kbm`, `is_bgm`, `jenis_kunjungan`, `petugas_id`).
5. **`logistik_gizi`:** Inventaris stok logistik (`id`, `nama_item`, `kategori`, `nomor_batch`, `stok_awal`, `stok_sisa`, `satuan`, `tanggal_masuk`, `tanggal_kedaluwarsa`).
6. **`distribusi_gizi`:** Transaksi pembagian logistik Meja 4 (`id`, `penimbangan_id`, `balita_id`, `logistik_id`, `jumlah_diberikan`, `tanggal_distribusi`, `alasan_pemberian`).
7. **`master_imunisasi`:** Katalog vaksin wajib nasional (`id`, `kode_vaksin`, `nama_vaksin`, `usia_wajib_bulan`, `keterangan`).
8. **`riwayat_imunisasi`:** Rekam medis suntik Meja 5 (`id`, `balita_id`, `master_imunisasi_id`, `tanggal_suntik`, `nomor_batch_vaksin`, `petugas_id`).

---

## 11. Implementasi Sistem

### 11.1 Arsitektur Perangkat Lunak
Sistem dibangun mengadopsi pola arsitektur **Model-View-Controller (MVC)** yang disediakan oleh framework Laravel:
* **Model:** Mengatur relasi *Eloquent ORM*, validasi logika bisnis, dan operasi kueri database.
* **View:** Antarmuka responsif menggunakan Blade Template yang dikombinasikan dengan utility Tailwind CSS dan visualisasi *Chart.js*.
* **Controller:** Menangani *HTTP Request*, mengeksekusi rumus matematis Z-Score, logika seleksi FEFO, dan orkestrasi data.

### 11.2 Implementasi Rumus dan Logika Kunci pada Kode

#### A. Implementasi Algoritma Kalkulasi Z-Score Antropometri (PHP):
```php
public function hitungZScore($nilaiUkur, $median, $sdPositif1, $sdNegatif1)
{
    if ($nilaiUkur >= $median) {
        $deviasi = $sdPositif1 - $median;
        return round(($nilaiUkur - $median) / $deviasi, 2);
    } else {
        $deviasi = $median - $sdNegatif1;
        return round(($nilaiUkur - $median) / $deviasi, 2);
    }
}
```

#### B. Implementasi Logika Status KBM ($N / T / B / O$):
```php
public function tentukanStatusKBM($usiaBulan, $bbSekarang, $bbBulanLalu, $isBaru)
{
    if ($isBaru) return 'B'; // Balita Baru
    if ($bbBulanLalu === null) return 'O'; // Bulan lalu tidak hadir

    $tabelKBM = [
        1 => 0.8, 2 => 0.9, 3 => 0.8, 4 => 0.6,
        5 => 0.5, 6 => 0.4, 7 => 0.3, 8 => 0.3,
        9 => 0.3, 10 => 0.3, 11 => 0.3
    ];
    $kbmMinimal = $tabelKBM[$usiaBulan] ?? 0.2; // Usia >= 12 bulan minimal 0.2 kg

    $kenaikan = $bbSekarang - $bbBulanLalu;
    return ($kenaikan >= $kbmMinimal) ? 'N' : 'T';
}
```

#### C. Implementasi Pemotongan Stok Berbasis FEFO:
```php
$batchLogistik = LogistikGizi::where('kategori', $kategori)
    ->where('stok_sisa', '>', 0)
    ->where('tanggal_kedaluwarsa', '>', now())
    ->orderBy('tanggal_kedaluwarsa', 'asc')
    ->first();

if ($batchLogistik) {
    $batchLogistik->decrement('stok_sisa', 1);
}
```

### 11.3 Hasil Pengujian Sistem (*Black Box Testing*)
Pengujian fungsional dilakukan pada semua modul utama untuk memastikan kesesuaian sistem terhadap spesifikasi:

| Modul Diuji | Skenario Uji | Hasil yang Diharapkan | Hasil Pengujian | Status |
| :--- | :--- | :--- | :--- | :---: |
| **Otentikasi** | Login kader dengan kredensial valid | Masuk ke dashboard operasional kader | Berhasil login & redirect | **VALID** |
| **KMS Digital** | Input balita usia 10 bln, TB 65 cm ($Z < -2\text{ SD}$) | Sistem menampilkan badge kuning "Risiko Stunting" | Badge dan Z-Score presisi muncul | **VALID** |
| **Logika KBM** | Bayi usia 2 bln naik 0.5 kg (KBM standar 0.9 kg) | Status kenaikan ditetapkan 'T' (Tidak Naik) | Sistem menandai status 'T' | **VALID** |
| **Logistik FEFO** | Mengeluarkan 1 paket PMT dari 2 batch berbeda ED | Stok terpotong pada batch dengan ED paling dekat | Batch terdekat terpotong otomatis | **VALID** |
| **Laporan SKDN** | Generate rekap bulanan Posyandu | Terhitung otomatis nilai S, K, D, N dan persentase | Hasil kalkulasi akurat & exportable | **VALID** |
| **Portal Ortu** | Input NIK valid + Tanggal lahir anak cocok | Riwayat penimbangan & grafik KMS tampil | Data KMS terbuka tanpa login akun | **VALID** |
| **Pengingat WA** | Klik tombol "Kirim Pengingat" pada jadwal imunisasi | Membuka tautan `wa.me` dengan draf teks terisi | Tautan WhatsApp terbuka di tab baru | **VALID** |

---

## 12. Kesimpulan dan Saran

### 12.1 Kesimpulan
1. Proyek rekayasa perangkat lunak Sistem Informasi Pelayanan Posyandu (SIP-Posyandu Terpadu) berhasil dirancang dan dikembangkan untuk menyelesaikan permasalahan mendasar pada pencatatan Posyandu konvensional.
2. Digitalisasi Sistem 5 Meja terbukti memangkas waktu pelayanan di meja pencatatan dan pelaporan, mengeliminasi risiko kesalahan perhitungan manual melalui otomasi standar antropometri WHO/Permenkes No. 2 Tahun 2020.
3. Penerapan metode FEFO pada logistik gizi mampu memprioritaskan stok yang mendekati masa kedaluwarsa serta menghubungkan kriteria penerima PMT/Vitamin A secara objektif berbasis data medis anak.
4. Portal Cek KMS Mandiri tanpa akun memberikan solusi praktis bagi orang tua dalam memantau rekam jejak pertumbuhan anak secara transparan, aman, dan mudah diakses.

### 12.2 Saran Pengembangan Selanjutnya
1. **Integrasi API Resmi Kemenkes:** Di masa mendatang diharapkan dapat dikembangkan jembatan data (API interoperabilitas) langsung ke *SatuSehat* / *e-PPGBM* apabila akses resmi telah dibuka untuk pengembang tingkat daerah.
2. **Implementasi Progressive Web Apps (PWA) Offline-First:** Mengingat koneksi internet di sebagian pedesaan sering tidak stabil, penerapan fitur *offline caching* dan sinkronisasi otomatis (*background sync*) saat jaringan kembali pulih sangat disarankan pada iterasi berikutnya.

---
*Makalah ini disusun untuk memenuhi tugas besar mata kuliah Proyek Rekayasa Perangkat Lunak, dikumpulkan bersama dokumen presentasi (PPT) pada tanggal 2 Desember 2026.*

