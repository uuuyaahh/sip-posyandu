<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatImunisasi extends Model
{
    use HasFactory;

    protected $table = 'riwayat_imunisasi';

    protected $fillable = [
        'balita_id',
        'master_imunisasi_id',
        'tanggal_suntik',
        'nomor_batch_vaksin',
        'lokasi_suntik',
        'status_tindakan',
        'petugas_id',
    ];

    protected $casts = [
        'tanggal_suntik' => 'date',
    ];

    public function balita()
    {
        return $this->belongsTo(Balita::class, 'balita_id');
    }

    public function masterImunisasi()
    {
        return $this->belongsTo(MasterImunisasi::class, 'master_imunisasi_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
