<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Data Induk Balita
        Schema::create('balita', function (Blueprint $table) {
            $table->id();
            $table->string('nik_anak', 16)->unique();
            $table->string('nama_anak');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir');
            $table->decimal('berat_lahir_kg', 4, 2)->nullable();
            $table->decimal('panjang_lahir_cm', 4, 2)->nullable();
            $table->string('nama_ibu');
            $table->string('no_wa_ortu', 20)->nullable();
            $table->string('alamat_rt_rw');
            $table->boolean('punya_kms')->default(true);
            $table->enum('status_aktif', ['aktif', 'lulus_5th', 'pindah', 'meninggal'])->default('aktif');
            $table->timestamps();
        });

        // 2. Standar Antropometri WHO / Permenkes 2/2020
        Schema::create('standar_antropometri', function (Blueprint $table) {
            $table->id();
            $table->string('indeks', 10); // 'BB_U', 'TB_U', 'BB_TB'
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->decimal('parameter_ukur', 5, 2); // usia bulan atau TB cm
            $table->decimal('sd_min_3', 5, 2);
            $table->decimal('sd_min_2', 5, 2);
            $table->decimal('sd_min_1', 5, 2);
            $table->decimal('median', 5, 2);
            $table->decimal('sd_plus_1', 5, 2);
            $table->decimal('sd_plus_2', 5, 2);
            $table->decimal('sd_plus_3', 5, 2);
            $table->timestamps();

            $table->index(['indeks', 'jenis_kelamin', 'parameter_ukur']);
        });

        // 3. Transaksi Penimbangan & Pengukuran Bulanan (Meja 2 & 3)
        Schema::create('penimbangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita')->onDelete('cascade');
            $table->string('periode_bulan', 7); // YYYY-MM
            $table->date('tanggal_ukur');
            $table->integer('usia_bulan');
            $table->decimal('berat_badan_kg', 5, 2);
            $table->decimal('tinggi_badan_cm', 5, 2);
            $table->decimal('lingkar_kepala_cm', 5, 2)->nullable();
            $table->enum('cara_ukur', ['telentang', 'berdiri'])->default('berdiri');
            $table->decimal('z_score_bb_u', 4, 2)->nullable();
            $table->decimal('z_score_tb_u', 4, 2)->nullable();
            $table->decimal('z_score_bb_tb', 4, 2)->nullable();
            $table->string('status_stunting')->default('Normal'); // Sangat Pendek, Pendek, Normal, Tinggi
            $table->string('status_gizi')->default('Gizi Baik'); // Gizi Buruk, Gizi Kurang, Gizi Baik, Gizi Lebih, Obesitas
            $table->enum('status_kbm', ['N', 'T', 'B', 'O'])->default('B'); // Naik, Tidak Naik, Baru, Absen bulan lalu
            $table->boolean('is_bgm')->default(false); // Bawah Garis Merah
            $table->enum('jenis_kunjungan', ['posyandu', 'sweeping'])->default('posyandu');
            $table->foreignId('petugas_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // 4. Logistik Gizi (PMT & Vitamin A)
        Schema::create('logistik_gizi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_item');
            $table->enum('kategori', ['PMT', 'VIT_A_BIRU', 'VIT_A_MERAH']);
            $table->string('nomor_batch');
            $table->integer('stok_awal')->default(0);
            $table->integer('stok_sisa')->default(0);
            $table->string('satuan')->default('paket');
            $table->date('tanggal_masuk');
            $table->date('tanggal_kedaluwarsa');
            $table->timestamps();
        });

        // 5. Distribusi Logistik Gizi (Meja 4)
        Schema::create('distribusi_gizi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penimbangan_id')->nullable()->constrained('penimbangan')->onDelete('cascade');
            $table->foreignId('balita_id')->constrained('balita')->onDelete('cascade');
            $table->foreignId('logistik_id')->constrained('logistik_gizi')->onDelete('cascade');
            $table->integer('jumlah_diberikan')->default(1);
            $table->date('tanggal_distribusi');
            $table->string('alasan_pemberian')->nullable(); // misal: 'BB Tidak Naik (T)', 'Gizi Kurang', 'Bulan Vitamin A'
            $table->timestamps();
        });

        // 6. Master Imunisasi Nasional
        Schema::create('master_imunisasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_vaksin', 20)->unique();
            $table->string('nama_vaksin');
            $table->integer('usia_wajib_bulan'); // usia wajib bulan
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // 7. Riwayat Imunisasi Balita (Meja 5)
        Schema::create('riwayat_imunisasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita')->onDelete('cascade');
            $table->foreignId('master_imunisasi_id')->constrained('master_imunisasi')->onDelete('cascade');
            $table->date('tanggal_suntik');
            $table->string('nomor_batch_vaksin')->nullable();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_imunisasi');
        Schema::dropIfExists('master_imunisasi');
        Schema::dropIfExists('distribusi_gizi');
        Schema::dropIfExists('logistik_gizi');
        Schema::dropIfExists('penimbangan');
        Schema::dropIfExists('standar_antropometri');
        Schema::dropIfExists('balita');
    }
};
