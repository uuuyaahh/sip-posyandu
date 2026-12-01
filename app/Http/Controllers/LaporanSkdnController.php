<?php

namespace App\Http\Controllers;

use App\Services\SkdnService;
use App\Models\Penimbangan;
use Illuminate\Http\Request;

class LaporanSkdnController extends Controller
{
    public function index(Request $request, SkdnService $skdnService)
    {
        $periode = $request->get('periode', date('Y-m'));
        $skdn = $skdnService->hitungLaporan($periode);

        $daftarPenimbangan = Penimbangan::with('balita')
            ->where('periode_bulan', $periode)
            ->orderBy('tanggal_ukur', 'asc')
            ->get();

        $isPrint = $request->has('print');

        return view('laporan.skdn', compact('skdn', 'periode', 'daftarPenimbangan', 'isPrint'));
    }
}

