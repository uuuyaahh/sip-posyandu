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
        // 1. Tambah kode_balita di tabel balita dan jadikan nik_anak nullable (untuk bayi baru lahir)
        Schema::table('balita', function (Blueprint $table) {
            $table->string('kode_balita', 20)->nullable()->unique()->after('id');
            $table->string('nik_anak', 16)->nullable()->change();
        });

        // 2. Tambah parameter LILA dan Flag 2T di tabel penimbangan
        Schema::table('penimbangan', function (Blueprint $table) {
            $table->decimal('lila_cm', 4, 1)->nullable()->after('lingkar_kepala_cm');
            $table->string('status_lila', 20)->nullable()->after('lila_cm'); // Normal (Hijau), Gizi Kurang (Kuning), Gizi Buruk (Merah)
            $table->boolean('is_2t')->default(false)->after('status_kbm'); // Tidak naik 2x berturut-turut (Rujuk Puskesmas)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penimbangan', function (Blueprint $table) {
            $table->dropColumn(['lila_cm', 'status_lila', 'is_2t']);
        });

        Schema::table('balita', function (Blueprint $table) {
            $table->dropColumn('kode_balita');
        });
    }
};

