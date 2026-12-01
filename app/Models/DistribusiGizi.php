<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistribusiGizi extends Model
{
    use HasFactory;

    protected $table = 'distribusi_gizi';

    protected $fillable = [
        'penimbangan_id',
        'balita_id',
        'logistik_id',
        'jumlah_diberikan',
        'tanggal_distribusi',
        'alasan_pemberian',
    ];

    protected $casts = [
        'tanggal_distribusi' => 'date',
    ];

    public function penimbangan()
    {
        return $this->belongsTo(Penimbangan::class, 'penimbangan_id');
    }

    public function balita()
    {
        return $this->belongsTo(Balita::class, 'balita_id');
    }

    public function logistik()
    {
        return $this->belongsTo(LogistikGizi::class, 'logistik_id');
    }
}

