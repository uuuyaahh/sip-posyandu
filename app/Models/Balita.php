<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Balita extends Model
{
    use HasFactory;

    protected $table = 'balita';

    protected $fillable = [
        'kode_balita',
        'nik_anak',
        'nama_anak',
        'jenis_kelamin',
        'tanggal_lahir',
        'berat_lahir_kg',
        'panjang_lahir_cm',
        'nama_ibu',
        'no_wa_ortu',
        'alamat_rt_rw',
        'punya_kms',
        'status_aktif',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'punya_kms' => 'boolean',
    ];

    protected static function booted()
    {
        static::created(function ($balita) {
            if (empty($balita->kode_balita)) {
                $balita->kode_balita = 'BLT-' . date('Y') . '-' . str_pad($balita->id, 4, '0', STR_PAD_LEFT);
                $balita->saveQuietly();
            }
        });
    }

    public function penimbangan()
    {
        return $this->hasMany(Penimbangan::class, 'balita_id')->orderBy('tanggal_ukur', 'desc');
    }

    public function riwayatImunisasi()
    {
        return $this->hasMany(RiwayatImunisasi::class, 'balita_id');
    }

    public function getUsiaBulanAttribute()
    {
        return (int) floor(Carbon::parse($this->tanggal_lahir)->diffInMonths(Carbon::now()));
    }

    public function penimbanganTerbaru()
    {
        return $this->hasOne(Penimbangan::class, 'balita_id')->latestOfMany('tanggal_ukur');
    }
}
