<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penimbangan', function (Blueprint $table) {
            $table->boolean('is_edema')->default(false)->after('is_bgm');
            $table->boolean('status_asi_eksklusif')->nullable()->after('is_edema');
        });

        Schema::table('master_imunisasi', function (Blueprint $table) {
            $table->integer('interval_min_hari')->default(28)->after('usia_wajib_bulan');
            $table->integer('usia_batas_maks_bulan')->nullable()->after('interval_min_hari');
            $table->string('peringatan_medis')->nullable()->after('usia_batas_maks_bulan');
        });

        Schema::table('riwayat_imunisasi', function (Blueprint $table) {
            $table->string('lokasi_suntik', 30)->default('Posyandu_Ini')->after('nomor_batch_vaksin');
            $table->string('status_tindakan', 20)->default('Selesai')->after('lokasi_suntik');
        });
    }

    public function down(): void
    {
        Schema::table('penimbangan', function (Blueprint $table) {
            $table->dropColumn(['is_edema', 'status_asi_eksklusif']);
        });

        Schema::table('master_imunisasi', function (Blueprint $table) {
            $table->dropColumn(['interval_min_hari', 'usia_batas_maks_bulan', 'peringatan_medis']);
        });

        Schema::table('riwayat_imunisasi', function (Blueprint $table) {
            $table->dropColumn(['lokasi_suntik', 'status_tindakan']);
        });
    }
};
