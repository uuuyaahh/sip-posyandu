# NASKAH PRESENTASI KELOMPOK (13 SLIDE + PANDUAN DEMO & Q&A)
## PROYEK REKAYASA PERANGKAT LUNAK: SIP-POSYANDU TERPADU

**Dokumen Acuan:** `PPT_PRESENTASI_PROYEK_RPL_SIP_POSYANDU.pptx` (13 Slide)  
**Estimasi Total Durasi:** 10 – 12 Menit (Belum termasuk sesi demo aplikasi & tanya jawab)

---

## Panduan Pembagian Pembicara (Opsi 4 Orang atau 5 Orang)

Agar presentasi terasa dinamis dan semua anggota menguasai materi, berikut rekomendasi pembagian giliran bicara:

* **Pembicara 1 — Leader / Project Manager (Kamu):**
  * Membuka presentasi, **Slide 1** (Judul & Tim), **Slide 6** (Struktur WBS), **Slide 7** (Jadwal 4 Pekan), **Slide 8** (RAB), dan **Slide 13** (Kesimpulan, Saran, Penutup & Moderator Q&A).
* **Pembicara 2 — Sistem Analis (Medis, Kebutuhan & Desain DB/UI):**
  * **Slide 2** (Latar Belakang), **Slide 3** (5 Masalah Pokok), **Slide 4** (Tujuan & Manfaat), dan **Slide 9** (Pemodelan Aktor & Basis Data 3NF).
* **Pembicara 3 — Programmer 1 (Backend & Algoritma):**
  * **Slide 5** (Ruang Lingkup & Tech Stack) dan **Slide 12** (Implementasi Algoritma Medis, `lockForUpdate`, & Uji Black Box).
* **Pembicara 4 — Programmer 2 (Frontend & Demo Aplikasi):**
  * **Slide 10** (Alur Operasional 5 Meja) dan **Slide 11** (Showcase Prototype Laravel 11 + Demo Langsung jika diminta dosen).

*(Catatan: Jika tim berjumlah 5 orang sesuai pembagian 2 Analis, pembagian di atas tinggal membagi Slide 2–4 ke Analis 1 dan Slide 9 ke Analis 2.)*

---

## Naskah Lengkap Per Slide

### SLIDE 1 — Cover: SIP-POSYANDU TERPADU *(Durasi: ±30 detik)*
**Pembicara 1 (Leader / PM):**
> "Assalamu’alaikum warahmatullahi wabarakatuh, selamat pagi/siang Bapak/Ibu Dosen pengampu mata kuliah Proyek Rekayasa Perangkat Lunak serta rekan-rekan sekalian.  
>
> Perkenalkan, kami dari kelompok pengembang proyek **SIP-Posyandu Terpadu**, yaitu *Sistem Informasi Pelayanan Posyandu untuk Pemantauan Tumbuh Kembang Balita serta Manajemen Logistik Gizi dan Pelaporan SKDN Otomatis*.  
>
> Saya **[Nama Kamu]** selaku Manajer Proyek & QA, bersama rekan-rekan tim saya: **[Sebutkan nama anggota dan perannya masing-masing]**. Baik, untuk mengefisienkan waktu, pemaparan pertama mengenai latar belakang dan identifikasi masalah akan disampaikan oleh rekan kami **[Nama Pembicara 2]**."

---

### SLIDE 2 — Latar Belakang: Kesenjangan Operasional Posyandu *(Durasi: ±50 detik)*
**Pembicara 2 (Sistem Analis):**
> "Terima kasih. Bapak/Ibu, berdasarkan **Peraturan Presiden Nomor 72 Tahun 2021 tentang Percepatan Penurunan Stunting**, Posyandu adalah garda terdepan masyarakat untuk mengawal masa krusial *1000 Hari Pertama Kehidupan*. Setiap bulan pada hari buka Posyandu, kader sukarelawan dan bidan desa melayani balita melalui mekanisme baku **Sistem 5 Meja**, mulai dari Meja 1 Pendaftaran hingga Meja 5 Imunisasi.
>
> Namun pada kondisi eksisting di lapangan, sebagian besar Posyandu masih mencatat manual menggunakan **7 buku register kertas tebal dan KMS fisik**. Di sisi lain, sistem pelaporan pemerintah seperti *e-PPGBM* dan *ASIK* umumnya baru diisi oleh tenaga gizi Puskesmas di akhir bulan untuk rekap daerah—bukan dirancang untuk mendukung pelayanan *real-time* meja-ke-meja oleh kader. Celah inilah yang melatarbelakangi proyek kami."

---

### SLIDE 3 — Identifikasi Masalah: Lima Masalah Pokok *(Durasi: ±50 detik)*
**Pembicara 2 (Sistem Analis):**
> "Dari celah operasional tersebut, kami mengidentifikasi lima masalah pokok di lapangan:
> 1. **Pertama, *Human Error* KMS & Kasus 2T:** Menggambar titik pertumbuhan secara manual di kertas rawan meleset, sehingga keterlambatan tumbuh atau kasus kritis **2T**—berat badan tidak naik dua kali berturut-turut—sering terlambat disadari sebelum anak telanjur *stunting*.
> 2. **Kedua, Skrining LILA Terlewat:** Pengukuran Lingkar Lengan Atas sering terabaikan, padahal itu skrining tercepat untuk gizi buruk akut (*wasting*).
> 3. **Ketiga, Logistik Tanpa FEFO:** Bantuan PMT kerap dibagi rata tanpa indikasi medis, sementara stok di gudang tidak terkontrol masa kedaluwarsanya.
> 4. **Keempat, Beban Hitung SKDN:** Kader harus menghitung manual indikator S, K, D, N memakai kalkulator selama berhari-hari dan rawan selisih.
> 5. **Kelima, *Sweeping* & Buku KIA Hilang:** Kader kesulitan melacak anak yang absen dari ratusan baris buku register, dan orang tua kehilangan rekam tumbuh kembang saat buku fisiknya tertinggal atau rusak."

---

### SLIDE 4 — Tujuan & Manfaat Proyek *(Durasi: ±45 detik)*
**Pembicara 2 (Sistem Analis):**
> "Oleh sebab itu, proyek kami memiliki lima tujuan utama: mendigitalkan Sistem 5 Meja secara *real-time*, mengotomasi perhitungan medis standar WHO/Permenkes termasuk alarm 2T dan LILA, mengamankan stok logistik dengan algoritma FEFO, menghasilkan laporan SKDN siap cetak PDF, serta menyediakan modul *sweeping* dan portal cek KMS mandiri bagi orang tua.
>
> Dampak nyatanya dirasakan oleh tiga pihak: **Kader** terbebas dari hitungan manual dan mendapat peringatan dini otomatis; **Bidan dan Puskesmas** mendapat data gizi wilayah yang valid tanpa inkonsistensi SKDN; dan **Orang Tua** bisa memantau grafik KMS serta jadwal imunisasi anaknya langsung dari HP kapan saja."

---

### SLIDE 5 — Ruang Lingkup & Tech Stack *(Durasi: ±50 detik)*
**Pembicara 3 (Programmer 1):**
> "Baik, saya lanjutkan ke batasan ruang lingkup dan arsitektur teknologi yang kami gunakan.
>
> Secara lingkup (*in-scope*), sistem kami berfokus penuh pada pelayanan balita usia **0 sampai 59 bulan**—mencakup pengukuran BB, TB dengan koreksi posisi 0,7 cm, Lingkar Kepala, LILA, tata kelola logistik PMT dan Vitamin A, hingga laporan SKDN dan Portal Publik. Sedangkan Posyandu Lansia, integrasi API langsung ke server pusat e-PPGBM, serta penggunaan WhatsApp API berbayar kami tetapkan di luar lingkup (*out-of-scope*) rilis ini—di mana pengingat WhatsApp kami selesaikan secara efisien menggunakan tautan langsung `wa.me`.
>
> Untuk teknologi yang terpasang pada prototype kami di sebelah kanan: backend dibangun memakai **Laravel 11 LTS** di atas PHP 8.3/8.4 dengan basis data **8 tabel relasional SQLite/MySQL**, antarmuka responsif menggunakan **Tailwind CSS dan Chart.js** untuk kurva KMS, serta berjalan di lingkungan **Laragon**."

---

### SLIDE 6 — Struktur Organisasi & WBS *(Durasi: ±45 detik)*
**Pembicara 1 (Leader / PM):**
> "Selanjutnya mengenai tata kelola proyek. Sesuai struktur organisasi pada bagan di layar, pekerjaan kami bagi ke dalam lima peran fungsional:
> - Di puncak ada **Manajer Proyek & QA** yang bertanggung jawab atas kontrol ruang lingkup, linimasa empat pekan, anggaran, dan pengujian mutu *Black Box*.
> - Di bawahnya, **Sistem Analis 1** menangani studi regulasi Permenkes dan WHO, dokumen SRS, UML, serta rumus medis; sedangkan **Sistem Analis 2** merancang ERD 8 tabel, kamus data, desain UI/UX, dan *test case*.
> - Di sisi konstruksi, **Programmer 1** membangun logika backend Laravel, service Z-Score, 2T, LILA, serta transaksi FEFO; dan **Programmer 2** merangkai antarmuka Tailwind, kurva KMS Chart.js, Portal KMS Mandiri, serta cetak PDF SKDN."

---

### SLIDE 7 — Jadwal Kegiatan Proyek (Gantt Chart) *(Durasi: ±40 detik)*
**Pembicara 1 (Leader / PM):**
> "Linimasa pengerjaan kami rancang selama **empat pekan** mulai 10 November hingga tenggat pengumpulan tanggal **2 Desember 2026**.
>
> Pada **Pekan 1**, fokus pada observasi dan penyusunan spesifikasi SRS. Pada **Pekan 2**, perancangan UML, ERD, dan desain UI berjalan paralel dengan *setup* awal Laravel 11 dan seeder standar WHO. Pada **Pekan 3**, seluruh modul utama mulai dari kalkulator Z-Score, deteksi 2T, logistik FEFO, laporan SKDN, hingga portal orang tua rampung dikoding. Dan di **Pekan 4**, kami melakukan pengujian 10 skenario *Black Box*, perbaikan kompatibilitas PHP 8.3 di Laragon, serta finalisasi makalah dan presentasi ini."

---

### SLIDE 8 — Rencana Anggaran Proyek (RAB) *(Durasi: ±45 detik)*
**Pembicara 1 (Leader / PM):**
> "Untuk Rencana Anggaran Biaya selama satu bulan pengembangan penuh, total estimasi anggaran proyek ini adalah **Rp 25.515.000,-**.
>
> Seperti terlihat pada tabel dan grafik donat di sebelah kanan, proporsi terbesar yaitu **76,4%** atau Rp 19,5 juta dialokasikan untuk honorarium lima peran tenaga ahli; **10,0%** atau Rp 2,55 juta untuk operasional riset lapangan, rapat mingguan, dan komunikasi tim; serta **13,6%** sisanya mencakup penyewaan Cloud VPS dan domain tahunan, pelatihan kader Posyandu, pencetakan laporan, dan dana cadangan risiko sebesar 5%."

---

### SLIDE 9 — Analisa & Model Perancangan Sistem *(Durasi: ±50 detik)*
**Pembicara 2 (Sistem Analis):**
> "Masuk ke pemodelan sistem. Kami memetakan **tiga aktor utama**—Kader Posyandu, Bidan Desa/Puskesmas, dan Orang Tua Balita—yang terhubung dengan **10 Use Case inti**.
>
> Di sisi basis data, kami merancang **8 tabel relasional yang telah dinormalisasi** menjadi tiga kelompok: Master Data (`users`, `balita`, `standar_antropometri`, `master_imunisasi`), Transaksi Pelayanan (`penimbangan`, `riwayat_imunisasi`), dan Logistik Gizi (`logistik_gizi`, `distribusi_gizi`).
>
> Ada beberapa penyempurnaan kritis pada struktur tabel kami: pertama, kolom `nik_anak` dibuat opsional dan sistem otomatis membangkitkan **`kode_balita` unik** (`BLT-2026-0001`) bagi bayi baru lahir yang NIK-nya belum terbit. Kedua, tabel `penimbangan` dilengkapi kolom `lila_cm`, `is_2t`, **`is_edema`**, dan **`status_asi_eksklusif`**. Ketiga, tabel imunisasi mendukung **`lokasi_suntik`** (untuk vaksin dari RS/klinik luar) serta status **`Ditunda_Sakit`**."

---

### SLIDE 10 — Alur Operasional: Digitalisasi Sistem 5 Meja *(Durasi: ±60 detik)*
**Pembicara 4 (Programmer 2):**
> "Sekarang kita lihat bagaimana sistem ini bekerja persis mengikuti alur **Sistem 5 Meja** secara *real-time*:
> - **Di Meja 1**, kader mencari nama atau kode balita untuk presensi masuk variabel $D$, atau mendaftarkan bayi baru lahir.
> - **Di Meja 2**, kader menginput BB, TB—yang otomatis dikoreksi 0,7 cm bila posisi ukur tidak sesuai usia—LILA, status ASI Eksklusif untuk bayi 0–6 bulan, serta opsi **Edema Bilateral**. Sistem juga langsung mencegah salah ketik lewat validasi **WHO BIV ($\pm 6\text{ SD}$)** dan peringatan bila tinggi badan menyusut dari bulan lalu.
> - **Di Meja 3**, sistem menghitung Z-Score asimetris, memetakan titik di kurva KMS, menentukan KBM (N/T/B/O), memantau *Catch-up Weight* serta perpindahan jalur pita KMS, dan menyalakan alarm merah jika terjadi **kasus 2T**.
> - **Di Meja 4**, balita penerima PMT direkomendasikan otomatis lengkap dengan **Evaluasi Efektivitas PMT (*Before-After*)** bulan sebelumnya, pengecekan **interval 6 bulan Vitamin A** agar tidak overdosis, serta pemotongan stok lintas batch (**Partial Batch FEFO**) yang aman.
> - **Di Meja 5**, bidan memantau matriks 20 vaksin dengan validasi **interval minimal 28 hari** dan batas usia vaksin seperti Rotavirus (> 6 bulan dilarang), mencatat suntikan dari RS luar atau tunda sakit, serta mengirim pengingat `wa.me`. Ditambah lagi, menu *Sweeping* kami sudah diurutkan per **rute RT/RW** dan menggabungkan pesan WA jika seorang ibu punya lebih dari satu balita yang absen."

---

### SLIDE 11 — Showcase Prototype Riil Laravel 11 LTS *(Durasi: ±60 detik)*
**Pembicara 4 (Programmer 2):**
> "Bapak/Ibu, proyek kami bukan sekadar rancangan di kertas, melainkan sudah memiliki **prototype web Laravel 11 yang berjalan nyata**. Pada layar ini kami tampilkan tiga cuplikan langsung dari aplikasi kami:
> - **Di sebelah kiri** adalah halaman **Dashboard Operasional** pada periode sampel `2026-11`: terlihat langsung metrik sasaran $S=5$, ditimbang $D=3$ dengan partisipasi 60%, indikasi stunting, target *sweeping*, serta kotak kuning **FEFO Alert** yang memperingatkan adanya stok biskuit PMT yang mendekati kedaluwarsa.
> - **Di kanan atas** adalah halaman **Meja 2–3** milik balita sampel *Bagas Prasetyo*. Terlihat grafik pita warna **Chart.js** memplot posisi anak, form pencatatan lengkap dengan **cek Edema Bilateral & Konfirmasi TB**, disertai skrining **LILA 11,2 cm (Pita Merah)** dan badge merah berkedip **2T (Rujuk!)**.
> - **Di kanan bawah** adalah halaman **Laporan Bulanan SKDN** berformat resmi Puskesmas yang siap dicetak atau disimpan menjadi PDF dalam satu klik. *(Opsional saat presentasi: Jika Bapak/Ibu berkenan, kami juga siap mendemokan aplikasi ini secara langsung di browser lewat `localhost:8000`.)*"

---

### SLIDE 12 — Implementasi Algoritma & Uji Black Box *(Durasi: ±55 detik)*
**Pembicara 3 (Programmer 1):**
> "Pada tahap konstruksi kode, empat paket logika klinis dan arsitektur database telah kami terapkan di Laravel 11: pertama, rumus **Z-Score asimetris** dan **guard WHO BIV ($\pm 6\text{ SD}$)** serta deteksi tinggi menyusut di `AntropometriService.php`; kedua, **alarm 2T** serta **bypass Edema Bilateral** agar kasus Kwashiorkor tidak pernah tertipu berat cairan dan langsung dilabeli Gizi Buruk Klinis; ketiga, **skrining LILA, interval Vitamin A 6 bulan, serta aturan interval vaksin 28 hari dan batas usia**; dan keempat, algoritma **Partial Batch FEFO di `LogistikService.php`** dengan `DB::transaction()` dan `lockForUpdate()` yang mampu menghabiskan sisa batch terdekat dan melanjutkan ke batch berikutnya dalam satu transaksi aman.
>
> Dari hasil **pengujian *Black Box* pada 10 skenario uji** (`TC-01` hingga `TC-10`), mulai dari pendaftaran bayi tanpa NIK, guard WHO BIV, bypass Edema, deteksi 2T, Partial Batch FEFO, validasi vaksin 28 hari & RS luar, hingga *sweeping* urut RT/RW dan Portal Cek KMS Mandiri, seluruhnya terbukti **100% VALID**."

---

### SLIDE 13 — Kesimpulan & Saran Pengembangan *(Durasi: ±45 detik)*
**Pembicara 1 (Leader / PM):**
> "Sebagai penutup, dapat kami simpulkan bahwa proyek **SIP-Posyandu Terpadu** telah berhasil mendigitalkan alur kerja 5 Meja Posyandu secara menyeluruh, meningkatkan akurasi deteksi dini *stunting* dan kegawatan medis 2T, mengamankan rantai pasok gizi berbasis FEFO, serta mempercepat pelaporan SKDN ke Puskesmas sekaligus menghadirkan transparansi lewat Portal KMS Mandiri.
>
> Untuk pengembangan selanjutnya, kami menyarankan penambahan fitur **ekspor template CSV standar impor e-PPGBM** agar petugas Puskesmas tidak perlu menginput ulang ke sistem kementerian, serta penerapan **PWA *Offline-First*** untuk mendukung Posyandu di daerah yang sinyalnya belum stabil.
>
> Demikian presentasi dari kelompok kami. Prototype aplikasi siap kami demokan secara langsung, dan kami buka sesi tanya jawab apabila ada pertanyaan atau masukan dari Bapak/Ibu Dosen serta rekan-rekan. Terima kasih, wassalamu’alaikum warahmatullahi wabarakatuh."

---

## Panduan Q&A Cepat (Antisipasi Pertanyaan Dosen Penguji)

1. **Tanya:** *"Kenapa di aplikasi kalian tidak langsung terhubung ke e-PPGBM atau ASIK milik Kemenkes?"*  
   **Jawab:** Karena sampai saat ini e-PPGBM dan ASIK belum membuka *public REST API* bebas untuk integrasi pihak ketiga tingkat desa. Sistem kami mengisi celah operasional di hari buka Posyandu (real-time di meja kader), dan pada tahap pengembangan berikutnya kami merekomendasikan fitur ekspor format CSV/Excel sesuai template impor e-PPGBM agar petugas Puskesmas tinggal mengunggahnya.

2. **Tanya:** *"Bagaimana kalau di daerah Posyandu sinyalnya susah? Dan bagaimana kalau ada 2 kader yang membagikan PMT bersamaan?"*  
   **Jawab:** Untuk masalah bentrok stok (*race condition*), backend kami sudah menerapkan *database transaction* dengan `lockForUpdate()` di `LogistikService.php` sehingga stok tidak mungkin minus. Sedangkan untuk kendala sinyal, di versi pengembangan berikutnya kami merekomendasikan arsitektur PWA *Offline-First* dengan *background sync*.

3. **Tanya:** *"Apa bedanya sistem kalian saat menentukan status 'Naik (N)' dibanding aplikasi biasa?"*  
   **Jawab:** Banyak aplikasi sederhana hanya mengecek `BB bulan ini > BB bulan lalu`. Itu keliru secara medis. Sistem kami mengacu pada tabel resmi **Kenaikan Berat Badan Minimal (KBM) Kemenkes RI** sesuai usia (misal bayi 2 bulan minimal naik `0,9 kg`). Jika naik kurang dari KBM, statusnya tetap **Tidak Naik (T)**, dan bila terjadi dua bulan berturut-turut, sistem langsung menyalakan peringatan rujukan medis **2T**.

4. **Tanya:** *"Kenapa di Portal Orang Tua tidak pakai login email dan password? Bukannya data anak sensitif?"*  
   **Jawab:** Berdasarkan riset adopsi *mHealth*, mewajibkan pendaftaran akun dan kata sandi di tingkat masyarakat desa menurunkan partisipasi pengguna secara drastis. Untuk menjaga keseimbangan kemudahan dan keamanan UU PDP, orang tua cukup memasukkan kombinasi **NIK Anak atau Kode Balita Unik** ditambah **Tanggal Lahir**, serta pada tampilan publik nomor NIK disamarkan (*masking*).

5. **Tanya:** *"Kenapa Posyandu Lansia tidak ikut dimasukkan ke aplikasi ini?"*  
   **Jawab:** Sesuai ruang lingkup judul proyek kami, aplikasi difokuskan untuk pemantauan tumbuh kembang balita 0–59 bulan karena indikator SKDN dan kurva KMS WHO secara regulasi khusus diperuntukkan bagi balita. Posyandu Lansia memiliki indikator pemeriksaan berbeda (tensi, gula darah, indeks kemandirian), sehingga kami batasi agar proyek terfokus dan mendalam.

6. **Tanya:** *"Bagaimana jika di lapangan ada anak gizi buruk yang bengkak cairan (Kwashiorkor), salah ketik tinggi badan lebih pendek, atau imunisasi di RS swasta?"*  
   **Jawab:** Ketiga *edge-case* klinis itu sudah kami proteksi di sistem: (1) terdapat opsi **Edema Bilateral** di Meja 2 yang otomatis me-*bypass* Z-Score dan melabeli **Gizi Buruk Klinis**; (2) sistem memblokir nilai mustahil biologis (**WHO BIV $\pm 6\text{ SD}$**) serta memperingatkan jika tinggi badan menyusut dari bulan lalu; dan (3) di Meja 5 tersedia pilihan lokasi suntik **`RS / Klinik Luar`** serta status **`Ditunda (Sakit)`** lengkap dengan cek interval 28 hari dan batas usia vaksin (misal Rotavirus $>6\text{ bulan}$).

---

## Checklist Cepat Demo Aplikasi Langsung (Jika Diminta Dosen)

1. Jalankan di terminal: `php artisan serve`
2. Buka **`http://127.0.0.1:8000/?periode=2026-11`** &rarr; Tunjukkan Dashboard SKDN (`D=3`, `D/S=60%`) & kotak peringatan kuning **FEFO Alert**.
3. Masuk menu **5 Meja Pelayanan** &rarr; Klik **Meja 2-3** pada **Bagas Prasetyo (`BLT-2026-0003`)** &rarr; Tunjukkan Grafik KMS Chart.js, LILA Pita Merah (`11.2 cm`), banner merah **KASUS 2T (Wajib Rujuk)**, serta checkbox **Edema Bilateral** & validasi *Height Shrinkage* / WHO BIV.
4. Klik **Logistik &rarr; (Meja 4)** &rarr; Tunjukkan rekomendasi otomatis PMT, kontrol **interval 6 bulan Vitamin A**, evaluasi *Before-After*, dan input jumlah **Partial Batch FEFO**.
5. Buka **Meja 5** &rarr; Tunjukkan matriks 20 vaksin dengan peringatan batas usia (Rotavirus/BCG), pilihan **RS/Klinik Luar**, dan status **Tunda Sakit**.
6. Buka menu **Sweeping** &rarr; Tunjukkan daftar sasaran $S \setminus D$ terurut per **RT/RW** dan tombol **WhatsApp (`wa.me`)** yang menggabungkan pesan saudara kandung.
7. Buka menu **Laporan SKDN** (`?periode=2026-11`) &rarr; Klik **Cetak / Simpan PDF**.
8. Buka **Portal Cek KMS Ortu** (`/cek-kms`) &rarr; Masukkan `BLT-2026-0003` dan tanggal lahir `2026-01-20`.
