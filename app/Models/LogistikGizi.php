<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogistikGizi extends Model
{
    use HasFactory;

    protected $table = 'logistik_gizi';

    protected $fillable = [
        'nama_item',
        'kategori',
        'nomor_batch',
        'stok_awal',
        'stok_sisa',
        'satuan',
        'tanggal_masuk',
        'tanggal_kedaluwarsa',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_kedaluwarsa' => 'date',
    ];

    public function distribusi()
    {
        return $this->hasMany(DistribusiGizi::class, 'logistik_id');
    }

    public function getHariMenujuExpiredAttribute()
    {
        return now()->diffInDays($this->tanggal_kedaluwarsa, false);
    }

    public function getStatusExpiredAttribute()
    {
        $selisih = $this->hari_menuju_expired;
        if ($selisih < 0) return 'expired';
        if ($selisih <= 7) return 'merah';
        if ($selisih <= 30) return 'kuning';
        return 'aman';
    }
}
