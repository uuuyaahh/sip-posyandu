<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterImunisasi extends Model
{
    use HasFactory;

    protected $table = 'master_imunisasi';

    protected $fillable = [
        'kode_vaksin',
        'nama_vaksin',
        'usia_wajib_bulan',
        'interval_min_hari',
        'usia_batas_maks_bulan',
        'peringatan_medis',
        'keterangan',
    ];

    public function riwayat()
    {
        return $this->hasMany(RiwayatImunisasi::class, 'master_imunisasi_id');
    }
}
