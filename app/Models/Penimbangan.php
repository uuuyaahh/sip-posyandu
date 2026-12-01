<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penimbangan extends Model
{
    use HasFactory;

    protected $table = 'penimbangan';

    protected $fillable = [
        'balita_id',
        'periode_bulan',
        'tanggal_ukur',
        'usia_bulan',
        'berat_badan_kg',
        'tinggi_badan_cm',
        'lingkar_kepala_cm',
        'lila_cm',
        'status_lila',
        'cara_ukur',
        'z_score_bb_u',
        'z_score_tb_u',
        'z_score_bb_tb',
        'status_stunting',
        'status_gizi',
        'status_kbm',
        'is_2t',
        'is_bgm',
        'is_edema',
        'status_asi_eksklusif',
        'jenis_kunjungan',
        'petugas_id',
    ];

    protected $casts = [
        'tanggal_ukur' => 'date',
        'is_bgm' => 'boolean',
        'is_2t' => 'boolean',
        'is_edema' => 'boolean',
        'status_asi_eksklusif' => 'boolean',
    ];

    public function balita()
    {
        return $this->belongsTo(Balita::class, 'balita_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function distribusiGizi()
    {
        return $this->hasMany(DistribusiGizi::class, 'penimbangan_id');
    }
}
