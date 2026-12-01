<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Penimbangan;
use App\Models\LogistikGizi;
use App\Services\SkdnService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, SkdnService $skdnService)
    {
        $periode = $request->get('periode', date('Y-m'));

        $totalBalita = Balita::where('status_aktif', 'aktif')->count();
        $ditimbangBulanIni = Penimbangan::where('periode_bulan', $periode)->distinct('balita_id')->count('balita_id');
        $balitaStunting = Penimbangan::where('periode_bulan', $periode)->whereIn('status_stunting', ['Pendek', 'Sangat Pendek'])->count();
        $balitaBgm = Penimbangan::where('periode_bulan', $periode)->where('is_bgm', true)->count();
        $targetSweeping = max(0, $totalBalita - $ditimbangBulanIni);

        // Notifikasi FEFO Logistik
        $logistikKritis = LogistikGizi::where('stok_sisa', '>', 0)
            ->whereDate('tanggal_kedaluwarsa', '<=', now()->addDays(30))
            ->get();

        $skdn = $skdnService->hitungLaporan($periode);
        $penimbanganTerbaru = Penimbangan::with('balita')->orderBy('tanggal_ukur', 'desc')->take(6)->get();

        return view('dashboard', compact(
            'periode',
            'totalBalita',
            'ditimbangBulanIni',
            'balitaStunting',
            'balitaBgm',
            'targetSweeping',
            'logistikKritis',
            'skdn',
            'penimbanganTerbaru'
        ));
    }
}

